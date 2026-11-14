<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;

class ItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, 'items.view');
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, 'items.create');
    }

    public function update(User $user, Item $item): bool
    {
        return $this->allowed($user, 'items.update');
    }

    public function delete(User $user, Item $item): bool
    {
        return $this->allowed($user, 'items.delete');
    }

    // User tanpa toko atau tanpa izin otomatis ditolak (fail-closed).
    private function allowed(User $user, string $permission): bool
    {
        return $user->tenant_id !== null && $user->checkPermissionTo($permission);
    }
}