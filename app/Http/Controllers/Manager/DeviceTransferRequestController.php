<?php

namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;
use App\Models\DeviceTransferRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class DeviceTransferRequestController extends Controller
{
    public function approve(Request $request, DeviceTransferRequest $deviceTransferRequest): RedirectResponse
    {
        Gate::authorize('review', $deviceTransferRequest);

        if ($deviceTransferRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        DB::transaction(function () use ($request, $deviceTransferRequest) {
            $employee = $deviceTransferRequest->user;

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
        });

        return back()->with('success', "Permintaan pindah perangkat untuk {$deviceTransferRequest->user?->name} telah DISETUJUI. Sesi perangkat lama diputus.");
    }

    public function reject(Request $request, DeviceTransferRequest $deviceTransferRequest): RedirectResponse
    {
        Gate::authorize('review', $deviceTransferRequest);

        if ($deviceTransferRequest->status !== 'pending') {
            return back()->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $deviceTransferRequest->forceFill([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ])->save();

        return back()->with('success', "Permintaan pindah perangkat untuk {$deviceTransferRequest->user?->name} telah DITOLAK. Perangkat lama tetap aktif.");
    }
}