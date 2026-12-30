<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\DeviceTransferRequest;
use App\Models\User;
use App\Services\OperationalAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Spatie\Permission\Models\Role;

class EmployeeController extends Controller
{
    public function __construct(
        private readonly OperationalAuditLogger $auditLogger
    ) {}

    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $tenantId = $request->user()->tenant_id;

        $employees = User::query()
            ->where('tenant_id', $tenantId)
            ->where('is_owner', false)
            ->with('roles')
            ->latest()
            ->get();

        $roles = Role::query()
            ->where('tenant_id', $tenantId)
            ->orderBy('name')
            ->get();

        $pendingRequests = DeviceTransferRequest::query()
            ->where('tenant_id', $tenantId)
            ->where('status', 'pending')
            ->with(['user.roles'])
            ->latest()
            ->get();

        $recentRequests = DeviceTransferRequest::query()
            ->where('tenant_id', $tenantId)
            ->whereIn('status', ['approved', 'rejected'])
            ->with(['user', 'reviewer'])
            ->latest('reviewed_at')
            ->limit(10)
            ->get();

        return view('manager.employees.index', compact(
            'employees',
            'roles',
            'pendingRequests',
            'recentRequests'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $owner = $request->user();
        $tenant = $owner->tenant;

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'role_id' => [
                'required',
                Rule::exists('roles', 'id')->where('tenant_id', $tenant->id),
            ],
        ], [
            'name.required' => 'Nama karyawan wajib diisi.',
            'role_id.required' => 'Peran karyawan wajib dipilih.',
            'role_id.exists' => 'Peran yang dipilih tidak valid untuk toko ini.',
        ]);

        $role = Role::query()
            ->where('tenant_id', $tenant->id)
            ->findOrFail($validated['role_id']);

        $token = $this->generateUniqueToken($tenant->code, $role->name);

        DB::transaction(function () use ($request, $tenant, $validated, $role, $token) {
            $employee = new User();
            $employee->forceFill([
                'tenant_id' => $tenant->id,
                'name' => $validated['name'],
                'email' => null,
                'password' => null,
                'is_owner' => false,
                'login_token' => $token,
                'is_active' => true,
            ])->save();

            $employee->assignRole($role);

            $this->auditLogger->log(
                $request,
                'employee.created',
                "Menambahkan karyawan {$employee->name} dengan peran {$role->name}.",
                'User',
                $employee->id,
                null,
                ['name' => $employee->name, 'role' => $role->name]
            );
        });

        return back()->with('success', "Karyawan {$validated['name']} berhasil dibuat dengan token: {$token}");
    }

    public function toggleActive(Request $request, User $employee): RedirectResponse
    {
        Gate::authorize('manageEmployee', $employee);

        $oldStatus = (bool) $employee->is_active;
        $newStatus = ! $oldStatus;

        DB::transaction(function () use ($request, $employee, $oldStatus, $newStatus) {
            if (! $newStatus) {
                $this->terminateSession($employee);
            }

            $employee->forceFill([
                'is_active' => $newStatus,
                'active_session_id' => $newStatus ? $employee->active_session_id : null,
            ])->save();

            $this->auditLogger->log(
                $request,
                $newStatus ? 'employee.activated' : 'employee.revoked',
                ($newStatus ? 'Mengaktifkan kembali' : 'Mencabut/menonaktifkan')." token karyawan {$employee->name}.",
                'User',
                $employee->id,
                ['is_active' => $oldStatus],
                ['is_active' => $newStatus]
            );
        });

        $message = $newStatus
            ? "Token karyawan {$employee->name} berhasil diaktifkan kembali."
            : "Token karyawan {$employee->name} dinonaktifkan dan sesi aktif langsung diputus.";

        return back()->with('success', $message);
    }

    public function regenerateToken(Request $request, User $employee): RedirectResponse
    {
        Gate::authorize('manageEmployee', $employee);

        $tenant = $request->user()->tenant;
        $roleName = $employee->roles->first()?->name ?? 'STF';
        $newToken = $this->generateUniqueToken($tenant->code, $roleName);

        DB::transaction(function () use ($request, $employee, $newToken) {
            $oldDevice = $employee->active_device_name;
            $this->terminateSession($employee);

            $employee->forceFill([
                'login_token' => $newToken,
                'is_active' => true,
                'active_session_id' => null,
                'active_device_id' => null,
                'active_device_name' => null,
            ])->save();

            $this->auditLogger->log(
                $request,
                'employee.token_regenerated',
                "Membuat ulang token untuk karyawan {$employee->name} dan memutus sesi perangkat lama.",
                'User',
                $employee->id,
                ['active_device_name' => $oldDevice],
                ['active_device_name' => null]
            );
        });

        return back()->with('success', "Token baru untuk {$employee->name}: {$newToken}. Sesi perangkat lama telah diputus.");
    }

    public function resetDevice(Request $request, User $employee): RedirectResponse
    {
        Gate::authorize('manageEmployee', $employee);

        DB::transaction(function () use ($request, $employee) {
            $oldDevice = $employee->active_device_name;
            $this->terminateSession($employee);

            $employee->forceFill([
                'active_session_id' => null,
                'active_device_id' => null,
                'active_device_name' => null,
            ])->save();

            $this->auditLogger->log(
                $request,
                'employee.device_reset',
                "Mereset perangkat aktif karyawan {$employee->name}.",
                'User',
                $employee->id,
                ['active_device_name' => $oldDevice],
                ['active_device_name' => null]
            );
        });

        return back()->with('success', "Perangkat {$employee->name} berhasil dilepas. Karyawan kini bisa langsung login di perangkat baru.");
    }

    private function terminateSession(User $employee): void
    {
        if ($employee->active_session_id) {
            DB::table('sessions')
                ->where('id', $employee->active_session_id)
                ->delete();
        }
    }

    private function generateUniqueToken(string $tenantCode, string $roleName): string
    {
        $cleanTenant = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $tenantCode)) ?: 'TK';
        $cleanRole = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $roleName), 0, 3)) ?: 'STF';

        do {
            $random = str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
            $token = "{$cleanTenant}-{$cleanRole}-{$random}";
        } while (User::where('login_token', $token)->exists());

        return $token;
    }
}