<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Mengubah unique constraint global menjadi per-tenant agar dua perusahaan
 * boleh memakai nilai yang sama (order_number, code, barcode, dst).
 *
 * users.email SENGAJA dibiarkan unik global (keputusan §4.D: 1 email = 1 akun).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['order_number']);
            $table->unique(['tenant_id', 'order_number']);
        });

        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropUnique(['code']);
            $table->unique(['tenant_id', 'code']);
        });

        Schema::table('raw_material_purchases', function (Blueprint $table) {
            $table->dropUnique(['purchase_number']);
            $table->unique(['tenant_id', 'purchase_number']);
        });

        // Barcode saat ini unik pada (barcode, deleted_at) — lihat fix_barcode_unique_constraint.
        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['barcode', 'deleted_at']);
            $table->unique(['tenant_id', 'barcode', 'deleted_at']);
        });

        Schema::table('sales_forecasts', function (Blueprint $table) {
            $table->dropUnique(['forecast_date', 'period_type']);
            $table->unique(['tenant_id', 'forecast_date', 'period_type']);
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'order_number']);
            $table->unique(['order_number']);
        });

        Schema::table('raw_materials', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'code']);
            $table->unique(['code']);
        });

        Schema::table('raw_material_purchases', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'purchase_number']);
            $table->unique(['purchase_number']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'barcode', 'deleted_at']);
            $table->unique(['barcode', 'deleted_at']);
        });

        Schema::table('sales_forecasts', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'forecast_date', 'period_type']);
            $table->unique(['forecast_date', 'period_type']);
        });
    }
};
