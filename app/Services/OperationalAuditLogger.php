<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OperationalAuditLogger
{
    public function log(
        Request $request,
        string $action,
        string $description,
        ?string $targetType = null,
        ?int $targetId = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $actor = null
    ): AuditLog {
        $user = $actor ?? $request->user();
        $roleName = $user?->is_owner
            ? 'CEO / Manager'
            : ($user?->roles()->pluck('name')->join(', ') ?: 'Karyawan');

        $log = new AuditLog();
        $log->forceFill([
            'tenant_id' => $user->tenant_id,
            'user_id' => $user->id,
            'actor_name' => Str::limit($user->name, 100, ''),
            'role_name' => Str::limit($roleName, 80, ''),
            'action' => Str::limit($action, 60, ''),
            'target_type' => $targetType ? Str::limit($targetType, 80, '') : null,
            'target_id' => $targetId,
            'description' => Str::limit($description, 255, ''),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'created_at' => now(),
        ])->save();

        return $log;
    }
}