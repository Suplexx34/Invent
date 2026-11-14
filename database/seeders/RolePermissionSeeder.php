<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Bersihkan cache izin Spatie supaya perubahan langsung terbaca.
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $all = ['items.view', 'items.create', 'items.update', 'items.delete'];

        foreach ($all as $name) {
            Permission::findOrCreate($name, 'web');
        }

        // syncPermissions membuat seeder aman dijalankan berulang kali.
        Role::findOrCreate('Kasir', 'web')->syncPermissions(['items.view']);
        Role::findOrCreate('Staf Gudang', 'web')->syncPermissions(['items.view', 'items.create', 'items.update']);
        Role::findOrCreate('Manajer', 'web')->syncPermissions($all);
    }
}