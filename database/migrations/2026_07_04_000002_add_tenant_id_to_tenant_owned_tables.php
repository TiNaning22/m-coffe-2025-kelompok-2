<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Semua tabel milik-tenant. tenant_id ditambahkan sebagai nullable + index
     * (tanpa FK level-DB agar aman untuk ALTER di SQLite; integritas dijaga aplikasi
     * lewat trait BelongsToTenant). Denormalisasi penuh: termasuk tabel transaksional.
     */
    private array $tables = [
        'users',
        'outlets',
        'categories',
        'products',
        'raw_materials',
        'members',
        'sales_forecasts',
        'orders',
        'order_items',
        'inventories',
        'inventory_histories',
        'shifts',
        'cash_registers',
        'cash_register_transactions',
        'monthly_reports',
        'monthly_inventory_reports',
        'print_templates',
        'product_recipes',
        'raw_material_stocks',
        'raw_material_stock_histories',
        'raw_material_purchases',
        'raw_material_purchase_items',
    ];

    public function up(): void
    {
        foreach ($this->tables as $table) {
            if (! Schema::hasTable($table) || Schema::hasColumn($table, 'tenant_id')) {
                continue;
            }

            Schema::table($table, function (Blueprint $t) {
                $t->unsignedBigInteger('tenant_id')->nullable()->after('id')->index();
            });
        }

        // Backfill: seluruh data yang ada saat ini milik tenant default (M-Coffee = 1).
        foreach ($this->tables as $table) {
            if (Schema::hasColumn($table, 'tenant_id')) {
                DB::table($table)->whereNull('tenant_id')->update(['tenant_id' => 1]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $table) {
            if (Schema::hasTable($table) && Schema::hasColumn($table, 'tenant_id')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('tenant_id');
                });
            }
        }
    }
};
