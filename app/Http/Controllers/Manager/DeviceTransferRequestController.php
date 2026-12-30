<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\DeviceTransferRequest;
use App\Services\OperationalAuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class DeviceTransferRequestController extends Controller
{
    public function __construct(
        private readonly OperationalAuditLogger $auditLogger
    ) {}

    public function approve(Request $request, DeviceTransferRequest $deviceTransferRequest): RedirectResponse
    {
        Gate::authorize('review', $deviceTransferRequest);

        if ($deviceTransferRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($request, $deviceTransferRequest) {
            $employee = $deviceTransferRequest->user;
            $previousDevice = $employee?->active_device_name;

            if ($employee && $employee->active_session_id) {
                DB::table('sessions')
                    ->where('id', $employee->active_session_id)
                    ->delete();
            }

            if ($employee) {
                $employee->forceFill([
                    'active_session_id' => null,
                    'active_device_id' => null,
                    'active_device_name' => null,
                ])->save();
            }

            $deviceTransferRequest->forceFill([
                'status' => 'approved',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ])->save();

            $this->auditLogger->log(
                $request,
                'device_transfer.approved',
                "Menyetujui pindah perangkat untuk {$employee?->name} ke {$deviceTransferRequest->requested_device_name}.",
                'DeviceTransferRequest',
                $deviceTransferRequest->id,
                ['status' => 'pending', 'active_device_name' => $previousDevice],
                ['status' => 'approved', 'requested_device_name' => $deviceTransferRequest->requested_device_name]
            );
        });

        return back()->with('success', "Permintaan pindah perangkat untuk {$deviceTransferRequest->user?->name} telah DISETUJUI. Sesi perangkat lama diputus.");
    }

    public function reject(Request $request, DeviceTransferRequest $deviceTransferRequest): RedirectResponse
    {
        Gate::authorize('review', $deviceTransferRequest);

        if ($deviceTransferRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($request, $deviceTransferRequest) {
            $deviceTransferRequest->forceFill([
                'status' => 'rejected',
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
            ])->save();

            $this->auditLogger->log(
                $request,
                'device_transfer.rejected',
                "Menolak permintaan pindah perangkat untuk {$deviceTransferRequest->user?->name} ({$deviceTransferRequest->requested_device_name}).",
                'DeviceTransferRequest',
                $deviceTransferRequest->id,
                ['status' => 'pending'],
                ['status' => 'rejected']
            );
        });

        return back()->with('success', "Permintaan pindah perangkat untuk {$deviceTransferRequest->user?->name} telah DITOLAK. Perangkat lama tetap aktif.");
    }
}