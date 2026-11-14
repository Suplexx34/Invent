<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoStaffSeeder extends Seeder
{
    public function run(): void
    {
        // Akun uji dimasukkan ke toko yang sama dengan nuha@test.com (Toko C).
        $tenantId = User::where('email', 'nuha@test.com')->value('tenant_id');

        if (! $tenantId) {
            $this->command->error('Akun nuha@test.com tidak ditemukan.');

            return;
        }

        $accounts = [
            ['kasir@test.com', 'Kasir Uji', 'Kasir'],
            ['gudang@test.com', 'Staf Gudang Uji', 'Staf Gudang'],
        ];

        foreach ($accounts as [$email, $name, $role]) {
            $user = User::firstOrNew(['email' => $email]);
            $user->name = $name;
            $user->password = Hash::make('password');
            $user->tenant_id = $tenantId;
            $user->email_verified_at = now();
            $user->save();

            $user->syncRoles($role);
        }
    }
}