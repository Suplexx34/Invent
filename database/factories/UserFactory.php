<?php

namespace Database\Factories;

use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    protected static int $tenantSeq = 0;

    public function definition(): array
    {
        return [
            'tenant_id' => function () {
                self::$tenantSeq++;
                $code = 'T' . str_pad((string) self::$tenantSeq, 3, '0', STR_PAD_LEFT) . strtoupper(Str::random(2));

                $attributes = ['name' => 'Toko Test ' . $code];

                if (Schema::hasColumn('tenants', 'code')) {
                    $attributes['code'] = $code;
                }
                if (Schema::hasColumn('tenants', 'slug')) {
                    $attributes['slug'] = strtolower($code);
                }
                if (Schema::hasColumn('tenants', 'business_type')) {
                    $attributes['business_type'] = 'Warung Kelontong';
                }
                if (Schema::hasColumn('tenants', 'plan')) {
                    $attributes['plan'] = 'starter';
                }
                if (Schema::hasColumn('tenants', 'subscription_status')) {
                    $attributes['subscription_status'] = 'active';
                }

                $tenant = new Tenant();
                $tenant->forceFill($attributes)->save();

                return $tenant->id;
            },
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'is_owner' => true,
            'is_active' => true,
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}