<?php

namespace App\Policies;

use App\Models\DeviceTransferRequest;
use App\Models\User;

class DeviceTransferRequestPolicy
{
    public function review(User $actor, DeviceTransferRequest $transferRequest): bool
    {
        return (bool) $actor->is_owner
            && (int) $actor->tenant_id === (int) $transferRequest->tenant_id;
    }
}