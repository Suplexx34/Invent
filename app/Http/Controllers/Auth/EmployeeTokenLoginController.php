<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\DeviceTransferRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EmployeeTokenLoginController extends Controller
{
    public function create(Request $request): View
    {
        return view('auth.employee-login', [
            'deviceConflict' => $request->session()->get('device_conflict'),
        ]);
    }

    public function verifyToken(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login_token' => ['required', 'string', 'max:32'],
        ], [
            'login_token.required' => 'Kode token wajib diisi.',
        ]);

        $token = strtoupper(trim($validated['login_token']));

        $employee = User::query()
            ->where('login_token', $token)
            ->where('is_owner', false)
            ->first();

        if (! $employee) {
            return back()
                ->withInput()
                ->with('error', 'Token tidak ditemukan. Periksa kembali kode token dari Manager Anda.');
        }

        if (! $employee->is_active) {
            return back()
                ->withInput()
                ->with('error', 'Token Anda sedang dinonaktifkan oleh Manager.');
        }

        if ($this->hasActiveOtherSession($employee, $request->session()->getId())) {
            $hasPending = DeviceTransferRequest::withoutGlobalScopes()
                ->where('tenant_id', $employee->tenant_id)
                ->where('user_id', $employee->id)
                ->where('status', 'pending')
                ->exists();

            $wasRejectedRecently = DeviceTransferRequest::withoutGlobalScopes()
                ->where('tenant_id', $employee->tenant_id)
                ->where('user_id', $employee->id)
                ->where('status', 'rejected')
                ->where('reviewed_at', '>=', now()->subMinutes(15))
                ->exists();

            $request->session()->put('employee_transfer_user_id', $employee->id);

            return redirect()
                ->route('employee.login')
                ->with('device_conflict', [
                    'token' => $token,
                    'employee_name' => $employee->name,
                    'active_device_name' => $employee->active_device_name ?: 'Perangkat lain',
                    'has_pending_request' => $hasPending,
                    'was_rejected_recently' => $wasRejectedRecently,
                ]);
        }

        // Token aman & tidak bentrok perangkat -> lanjut ke langkah PIN (opsional / verifikasi)
        $request->session()->forget('employee_transfer_user_id');
        $request->session()->put('employee_pending_login_user_id', $employee->id);

        return redirect()->route('employee.pin.show');
    }

    public function showPin(Request $request): View|RedirectResponse
    {
        $employee = $this->resolvePendingEmployee($request);

        if (! $employee) {
            return redirect()
                ->route('employee.login')
                ->with('error', 'Silakan masukkan kode token terlebih dahulu.');
        }

        return view('auth.employee-pin', [
            'employee' => $employee,
            'hasPin' => ! empty($employee->pin_hash),
        ]);
    }

    public function submitPin(Request $request): RedirectResponse
    {
        $employee = $this->resolvePendingEmployee($request);

        if (! $employee) {
            return redirect()
                ->route('employee.login')
                ->with('error', 'Sesi verifikasi token berakhir. Silakan masukkan token kembali.');
        }

        // Kasus 1: Karyawan SUDAH punya PIN -> wajib verifikasi
        if (! empty($employee->pin_hash)) {
            $validated = $request->validate([
                'pin' => ['required', 'digits_between:4,6'],
            ], [
                'pin.required' => 'PIN wajib diisi.',
                'pin.digits_between' => 'PIN harus berupa 4 sampai 6 angka.',
            ]);

            if (! Hash::check($validated['pin'], $employee->pin_hash)) {
                return back()->with('error', 'PIN salah. Silakan coba lagi.');
            }

            return $this->completeLogin($request, $employee);
        }

        // Kasus 2: Karyawan BELUM punya PIN -> opsional (boleh lewati atau buat baru)
        if ($request->boolean('skip_pin')) {
            return $this->completeLogin($request, $employee);
        }

        $validated = $request->validate([
            'pin' => ['required', 'digits_between:4,6', 'confirmed'],
        ], [
            'pin.required' => 'PIN wajib diisi jika Anda ingin mengaktifkan PIN.',
            'pin.digits_between' => 'PIN harus berupa 4 sampai 6 angka.',
            'pin.confirmed' => 'Konfirmasi PIN tidak cocok.',
        ]);

        $employee->forceFill([
            'pin_hash' => Hash::make($validated['pin']),
        ])->save();

        return $this->completeLogin($request, $employee);
    }

    public function requestTransfer(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('employee_transfer_user_id');

        if (! $userId) {
            return redirect()
                ->route('employee.login')
                ->with('error', 'Silakan masukkan token Anda terlebih dahulu.');
        }

        $employee = User::query()
            ->where('id', $userId)
            ->where('is_owner', false)
            ->where('is_active', true)
            ->first();

        if (! $employee) {
            $request->session()->forget('employee_transfer_user_id');
            return redirect()
                ->route('employee.login')
                ->with('error', 'Akun karyawan tidak ditemukan atau sedang dinonaktifkan.');
        }

        $validated = $request->validate([
            'reason' => ['nullable', 'string', 'max:255'],
        ], [
            'reason.max' => 'Alasan maksimal 255 karakter.',
        ]);

        $hasPending = DeviceTransferRequest::withoutGlobalScopes()
            ->where('tenant_id', $employee->tenant_id)
            ->where('user_id', $employee->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()
                ->route('employee.login')
                ->with('device_conflict', [
                    'token' => $employee->login_token,
                    'employee_name' => $employee->name,
                    'active_device_name' => $employee->active_device_name ?: 'Perangkat lain',
                    'has_pending_request' => true,
                    'was_rejected_recently' => false,
                ])
                ->with('error', 'Permintaan pindah perangkat Anda masih menunggu persetujuan Manager.');
        }

        $deviceId = $this->resolveDeviceId($request);

        $transferRequest = new DeviceTransferRequest();
        $transferRequest->forceFill([
            'tenant_id' => $employee->tenant_id,
            'user_id' => $employee->id,
            'requested_device_id' => $deviceId,
            'requested_device_name' => $this->parseDeviceName($request->userAgent()),
            'requested_ip' => $request->ip(),
            'reason' => $validated['reason'] ?: null,
            'status' => 'pending',
        ])->save();

        return redirect()
            ->route('employee.login')
            ->with('device_conflict', [
                'token' => $employee->login_token,
                'employee_name' => $employee->name,
                'active_device_name' => $employee->active_device_name ?: 'Perangkat lain',
                'has_pending_request' => true,
                'was_rejected_recently' => false,
            ])
            ->with('success', 'Permintaan pindah perangkat berhasil dikirim. Tunggu persetujuan Manager.');
    }

    private function completeLogin(Request $request, User $employee): RedirectResponse
    {
        // Re-check bentrok perangkat sesaat sebelum login final (anti race-condition)
        if ($this->hasActiveOtherSession($employee, $request->session()->getId())) {
            $request->session()->forget('employee_pending_login_user_id');
            return redirect()
                ->route('employee.login')
                ->with('error', 'Token baru saja aktif di perangkat lain. Silakan masukkan token ulang.');
        }

        $deviceId = $this->resolveDeviceId($request);
        $deviceName = $this->parseDeviceName($request->userAgent());

        $request->session()->forget(['employee_pending_login_user_id', 'employee_transfer_user_id']);

        Auth::login($employee);
        $request->session()->regenerate();

        $employee->forceFill([
            'active_session_id' => $request->session()->getId(),
            'active_device_id' => $deviceId,
            'active_device_name' => $deviceName,
            'last_active_at' => now(),
        ])->save();

        return redirect()
            ->intended(route('dashboard'))
            ->with('success', "Selamat datang, {$employee->name}!");
    }

    private function resolvePendingEmployee(Request $request): ?User
    {
        $userId = $request->session()->get('employee_pending_login_user_id');

        if (! $userId) {
            return null;
        }

        return User::query()
            ->where('id', $userId)
            ->where('is_owner', false)
            ->where('is_active', true)
            ->first();
    }

    private function hasActiveOtherSession(User $employee, string $currentSessionId): bool
    {
        if (! $employee->active_session_id || $employee->active_session_id === $currentSessionId) {
            return false;
        }

        $lifetimeMinutes = (int) config('session.lifetime', 120);
        $cutoff = now()->subMinutes($lifetimeMinutes)->timestamp;

        $activeSession = DB::table('sessions')
            ->where('id', $employee->active_session_id)
            ->first();

        if (! $activeSession) {
            return false;
        }

        if ($activeSession->last_activity < $cutoff) {
            DB::table('sessions')->where('id', $employee->active_session_id)->delete();
            return false;
        }

        return true;
    }

    private function resolveDeviceId(Request $request): string
    {
        $existing = $request->cookie('invent_device_id');

        if (is_string($existing) && strlen($existing) >= 16) {
            return substr($existing, 0, 64);
        }

        $newId = Str::random(40);
        Cookie::queue('invent_device_id', $newId, 60 * 24 * 365);

        return $newId;
    }

    private function parseDeviceName(?string $userAgent): string
    {
        $ua = $userAgent ?? '';

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Chrome/') => 'Chrome',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Browser',
        };

        $os = match (true) {
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'iPhone') || str_contains($ua, 'iPad') => 'iOS',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Perangkat',
        };

        return substr("{$browser} di {$os}", 0, 120);
    }
}