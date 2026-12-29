<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['tenant_id']);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('tenant_id')->nullable(false)->change();
            $table->string('email')->nullable()->change();
            $table->string('password')->nullable()->change();

            $table->boolean('is_owner')->default(false)->after('password');
            $table->string('login_token', 32)->nullable()->unique()->after('is_owner');
            $table->string('pin_hash')->nullable()->after('login_token');
            $table->boolean('is_active')->default(true)->after('pin_hash');

            $table->string('active_session_id')->nullable()->after('is_active');
            $table->string('active_device_id', 64)->nullable()->after('active_session_id');
            $table->string('active_device_name', 120)->nullable()->after('active_device_id');
            $table->timestamp('last_active_at')->nullable()->after('active_device_name');

            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
            $table->index(['tenant_id', 'is_owner', 'is_active'], 'users_tenant_owner_active_idx');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_tenant_owner_active_idx');
            $table->dropForeign(['tenant_id']);
            $table->dropUnique(['login_token']);
            $table->dropColumn([
                'is_owner',
                'login_token',
                'pin_hash',
                'is_active',
                'active_session_id',
                'active_device_id',
                'active_device_name',
                'last_active_at',
            ]);
            $table->unsignedBigInteger('tenant_id')->nullable()->change();
            $table->string('email')->nullable(false)->change();
            $table->string('password')->nullable(false)->change();
            $table->foreign('tenant_id')->references('id')->on('tenants')->cascadeOnDelete();
        });
    }
};
