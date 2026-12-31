<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AuditLogService
{
    public static function record(
        string $action,
        string $description,
        ?Model $target = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?User $actor = null
    ): void {
        $user = $actor ?? Auth::user();
        if (! $user || ! $user->tenant_id) {
            return;
        }

        $roleName = method_exists($user, 'primaryRoleName')
            ? $user->primaryRoleName()
            : ($user->is_owner ? 'CEO / Manager' : ($user->roles()->pluck('name')->join(', ') ?: 'Karyawan'));

        $log = new AuditLog();
        $log->forceFill([
            'tenant_id' => $user->tenant_id,
            'user_id' => $user->id,
            'actor_name' => Str::limit($user->name, 100, ''),
            'role_name' => Str::limit($roleName, 80, ''),
            'action' => Str::limit($action, 60, ''),
            'target_type' => $target ? Str::limit(class_basename($target), 80, '') : null,
            'target_id' => $target?->getKey(),
            'description' => Str::limit($description, 255, ''),
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ])->save();
    }
}