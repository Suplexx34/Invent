<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $actor): bool
    {
        return (bool) $actor->is_owner;
    }

    public function create(User $actor): bool
    {
        return (bool) $actor->is_owner;
    }

    public function manageEmployee(User $actor, User $employee): bool
    {
        return (bool) $actor->is_owner
            && ! $employee->is_owner
            && (int) $actor->tenant_id === (int) $employee->tenant_id;
    }
}