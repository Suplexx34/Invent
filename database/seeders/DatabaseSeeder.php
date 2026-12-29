<?php

namespace Database\Seeders;

use App\Services\StoreOnboardingService;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        app(StoreOnboardingService::class)->registerStoreOwner([
            'tenant_name' => 'Warung Berkah Demo',
            'business_type' => 'Warung Kelontong',
            'name' => 'Pemilik Demo',
            'email' => 'owner@demo.test',
            'password' => 'password123',
        ]);
    }
}