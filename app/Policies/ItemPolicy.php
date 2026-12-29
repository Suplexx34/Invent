<?php

namespace App\Policies;

use App\Models\Item;
use App\Models\User;
use App\Support\Permissions;

class ItemPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->allowed($user, Permissions::ITEMS_VIEW);
    }

    public function view(User $user, Item $item): bool
    {
        return $this->sameTenant($user, $item)
            && $this->allowed($user, Permissions::ITEMS_VIEW);
    }

    public function create(User $user): bool
    {
        return $this->allowed($user, Permissions::ITEMS_MANAGE);
    }

    public function update(User $user, Item $item): bool
    {
        return $this->sameTenant($user, $item)
            && $this->allowed($user, Permissions::ITEMS_MANAGE);
    }

    public function delete(User $user, Item $item): bool
    {
        return $this->sameTenant($user, $item)
            && $this->allowed($user, Permissions::ITEMS_MANAGE);
    }

    private function sameTenant(User $user, Item $item): bool
    {
        return $user->tenant_id !== null
            && (int) $user->tenant_id === (int) $item->tenant_id;
    }

    private function allowed(User $user, string $permission): bool
    {
        if ($user->tenant_id === null) {
            return false;
        }

        if ($user->isOwner()) {
            return true;
        }

        return $user->checkPermissionTo($permission);
    }
}