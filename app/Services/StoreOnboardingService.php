<?php

namespace App\Services;

use App\Models\Tenant;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class StoreOnboardingService
{
    /**
     * Template kategori dan satuan awal berdasarkan jenis usaha.
     *
     * @return array<string, array{categories: list<string>, units: list<array{name: string, symbol: string}>}>
     */
    public static function businessTemplates(): array
    {
        return [
            'Warung Kelontong' => [
                'categories' => ['Sembako', 'Minuman', 'Makanan Ringan', 'Kebutuhan Rumah Tangga', 'Bumbu Dapur'],
                'units' => [
                    ['name' => 'Pcs', 'symbol' => 'pcs'],
                    ['name' => 'Renteng', 'symbol' => 'rtg'],
                    ['name' => 'Kilogram', 'symbol' => 'kg'],
                    ['name' => 'Dus', 'symbol' => 'dus'],
                    ['name' => 'Pack', 'symbol' => 'pack'],
                ],
            ],
            'Minimarket' => [
                'categories' => ['Makanan', 'Minuman', 'Perawatan Diri', 'Kebutuhan Rumah', 'ATK'],
                'units' => [
                    ['name' => 'Pcs', 'symbol' => 'pcs'],
                    ['name' => 'Botol', 'symbol' => 'btl'],
                    ['name' => 'Box', 'symbol' => 'box'],
                    ['name' => 'Pack', 'symbol' => 'pack'],
                    ['name' => 'Karton', 'symbol' => 'ktn'],
                ],
            ],
            'Apotek' => [
                'categories' => ['Obat Bebas', 'Obat Keras', 'Vitamin & Suplemen', 'Alat Kesehatan', 'Perawatan Luka'],
                'units' => [
                    ['name' => 'Strip', 'symbol' => 'str'],
                    ['name' => 'Box', 'symbol' => 'box'],
                    ['name' => 'Botol', 'symbol' => 'btl'],
                    ['name' => 'Tube', 'symbol' => 'tube'],
                    ['name' => 'Tablet', 'symbol' => 'tab'],
                ],
            ],
            'Toko Pakaian' => [
                'categories' => ['Atasan', 'Bawahan', 'Outerwear', 'Aksesoris', 'Pakaian Anak'],
                'units' => [
                    ['name' => 'Pcs', 'symbol' => 'pcs'],
                    ['name' => 'Pasang', 'symbol' => 'psg'],
                    ['name' => 'Lusin', 'symbol' => 'lsn'],
                    ['name' => 'Kodi', 'symbol' => 'kodi'],
                ],
            ],
            'Toko Bangunan' => [
                'categories' => ['Material Dasar', 'Cat & Pelapis', 'Perkakas', 'Listrik & Pipa', 'Besi & Kayu'],
                'units' => [
                    ['name' => 'Sak', 'symbol' => 'sak'],
                    ['name' => 'Batang', 'symbol' => 'btg'],
                    ['name' => 'Meter', 'symbol' => 'm'],
                    ['name' => 'Kaleng', 'symbol' => 'klg'],
                    ['name' => 'Pcs', 'symbol' => 'pcs'],
                ],
            ],
        ];
    }

    /**
     * Daftarkan toko baru beserta CEO/Manager, template kategori/satuan, dan peran bawaan toko.
     */
    public function registerStoreOwner(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $businessType = $data['business_type'] === 'Lainnya'
                ? trim((string) ($data['custom_business_type'] ?? 'Usaha Umum'))
                : $data['business_type'];

            $tenant = Tenant::create([
                'name' => trim($data['tenant_name']),
                'code' => $this->generateUniqueTenantCode($data['tenant_name']),
                'business_type' => $businessType,
                'plan' => 'free',
                'subscription_status' => 'active',
            ]);

            $this->seedTemplatesForTenant($tenant, $businessType);
            $this->ensureGlobalPermissionsExist();
            $this->seedDefaultRolesForTenant($tenant);

            $owner = $tenant->users()->create([
                'name' => trim($data['name']),
                'email' => strtolower(trim($data['email'])),
                'password' => Hash::make($data['password']),
                'is_owner' => true,
                'is_active' => true,
            ]);

            app(PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);
            $owner->assignRole('Manajer');

            return $owner;
        });
    }

    protected function generateUniqueTenantCode(string $storeName): string
    {
        $prefix = Str::upper(Str::substr(preg_replace('/[^A-Za-z]/', '', $storeName) ?: 'TK', 0, 2));
        if (strlen($prefix) < 2) {
            $prefix = str_pad($prefix, 2, 'X');
        }

        do {
            $code = $prefix . random_int(10, 99);
        } while (Tenant::where('code', $code)->exists());

        return $code;
    }

    protected function seedTemplatesForTenant(Tenant $tenant, string $businessType): void
    {
        $templates = self::businessTemplates();
        $selected = $templates[$businessType] ?? [
            'categories' => ['Produk Utama', 'Produk Pendukung', 'Lain-lain'],
            'units' => [
                ['name' => 'Pcs', 'symbol' => 'pcs'],
                ['name' => 'Pack', 'symbol' => 'pack'],
                ['name' => 'Box', 'symbol' => 'box'],
            ],
        ];

        $now = now();

        $tenant->categories()->insert(
            array_map(fn (string $name) => [
                'tenant_id' => $tenant->id,
                'name' => $name,
                'created_at' => $now,
                'updated_at' => $now,
            ], $selected['categories'])
        );

        $tenant->units()->insert(
            array_map(fn (array $unit) => [
                'tenant_id' => $tenant->id,
                'name' => $unit['name'],
                'symbol' => $unit['symbol'],
                'created_at' => $now,
                'updated_at' => $now,
            ], $selected['units'])
        );
    }

    protected function ensureGlobalPermissionsExist(): void
    {
        foreach (Permissions::all() as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }
    }

    protected function seedDefaultRolesForTenant(Tenant $tenant): void
    {
        app(PermissionRegistrar::class)->setPermissionsTeamId($tenant->id);

        $managerRole = Role::firstOrCreate([
            'tenant_id' => $tenant->id,
            'name' => 'Manajer',
            'guard_name' => 'web',
        ]);
        $managerRole->syncPermissions(Permissions::all());

        foreach (['Kasir', 'Staf Gudang'] as $defaultRole) {
            $role = Role::firstOrCreate([
                'tenant_id' => $tenant->id,
                'name' => $defaultRole,
                'guard_name' => 'web',
            ]);
            $role->syncPermissions(Permissions::rolePresets()[$defaultRole]);
        }
    }
}