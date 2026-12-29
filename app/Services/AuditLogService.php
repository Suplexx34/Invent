<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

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

        AuditLog::withoutGlobalScopes()->create([
            'tenant_id' => $user->tenant_id,
            'user_id' => $user->id,
            'actor_name' => $user->name,
            'role_name' => $user->primaryRoleName(),
            'action' => $action,
            'target_type' => $target ? class_basename($target) : null,
            'target_id' => $target?->getKey(),
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => request()?->ip(),
            'created_at' => now(),
        ]);
    }
}