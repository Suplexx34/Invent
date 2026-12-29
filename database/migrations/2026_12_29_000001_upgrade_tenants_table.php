<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('code', 12)->unique()->after('name');
            $table->string('business_type', 60)->default('Warung Kelontong')->after('code');
            $table->string('plan', 30)->default('free')->after('business_type');
            $table->string('subscription_status', 20)->default('active')->after('plan');
        });
    }

    public function down(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->dropColumn(['code', 'business_type', 'plan', 'subscription_status']);
        });
    }
};
