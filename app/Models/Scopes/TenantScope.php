<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! Auth::check()) {
            // Artisan/seeder/queue tidak punya user login: tidak difilter.
            // Di request web tanpa login: fail-closed, tidak ada baris yang lolos.
            if (! app()->runningInConsole()) {
                $builder->whereRaw('1 = 0');
            }

            return;
        }

        $tenantId = Auth::user()->tenant_id;

        if ($tenantId === null) {
            // User tanpa toko tidak boleh melihat data apa pun.
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($model->qualifyColumn('tenant_id'), $tenantId);
    }
}