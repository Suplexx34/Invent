<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Owner otomatis lolos 5 permission operasional tanpa melewati Policy anti-IDOR (tenant_id)
        Gate::before(function (User $user, string $ability): ?bool {
            if ($user->is_owner && in_array($ability, [
                'items.view',
                'items.manage',
                'pos.operate',
                'warehouse.operate',
                'reports.view',
            ], true)) {
                return true;
            }

            return null;
        });
    }
}