<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('name', 80);
            $table->timestamps();

            $table->unique(['tenant_id', 'name']);
        });

        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('name', 40);
            $table->string('symbol', 16)->nullable();
            $table->timestamps();

            $table->unique(['tenant_id', 'name']);
        });

        Schema::table('items', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->after('tenant_id')->constrained('categories')->nullOnDelete();
            $table->foreignId('unit_id')->nullable()->after('category_id')->constrained('units')->nullOnDelete();
            $table->unsignedInteger('min_stock')->default(5)->after('quantity');

            $table->index(['tenant_id', 'category_id'], 'items_tenant_category_idx');
            $table->index(['tenant_id', 'quantity'], 'items_tenant_quantity_idx');
        });
    }

    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            $table->dropIndex('items_tenant_category_idx');
            $table->dropIndex('items_tenant_quantity_idx');
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('unit_id');
            $table->dropColumn('min_stock');
        });

        Schema::dropIfExists('units');
        Schema::dropIfExists('categories');
    }
};
