<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->string('atas_nama_bank')->nullable();
            $table->string('nama_bank')->nullable();
            $table->integer('nomor_transaksi_bank')->nullable();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_payment_method_check');
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_payment_method_check CHECK (payment_method IN ('cash', 'qris', 'transfer'))");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->enum('payment_method', ['cash', 'qris', 'transfer'])->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->dropColumn(['atas_nama_bank', 'nama_bank', 'nomor_transaksi_bank']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE orders DROP CONSTRAINT IF EXISTS orders_payment_method_check');
            DB::statement("ALTER TABLE orders ADD CONSTRAINT orders_payment_method_check CHECK (payment_method IN ('cash', 'qris'))");
        } else {
            Schema::table('orders', function (Blueprint $table) {
                $table->enum('payment_method', ['cash', 'qris'])->change();
            });
        }
    }
};
