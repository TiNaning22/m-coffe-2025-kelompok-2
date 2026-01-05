<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\RawMaterial;
use Illuminate\Database\Seeder;
use App\Models\RawMaterialStock;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RawMaterialStockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $outlet = Outlet::first();

        if (!$outlet) {
            $this->command->warn('⚠️ Outlet tidak ditemukan. Pastikan seeder Outlet sudah dijalankan terlebih dahulu.');
            return;
        }

        $materials = RawMaterial::all();

        if ($materials->isEmpty()) {
            $this->command->warn('⚠️ Raw materials tidak ditemukan. Jalankan RawMaterialSeeder terlebih dahulu.');
            return;
        }

        foreach ($materials as $material) {
            // Tentukan stock awal berdasarkan kategori
            $currentStock = match(true) {
                // Bahan utama yang cepat habis - stock tinggi
                str_contains($material->code, 'COFFEE') => rand(50, 100),
                str_contains($material->code, 'MILK-001') => rand(80, 150), // Susu UHT
                str_contains($material->code, 'BASE') => rand(100, 200), // Gula, Es, Air
                
                // Packaging - stock sangat tinggi
                str_contains($material->code, 'PKG') => rand(300, 800),
                
                // Sirup dan flavor - stock sedang
                str_contains($material->code, 'SYRUP') => rand(20, 40),
                
                // Tea dan matcha - stock sedang
                str_contains($material->code, 'TEA') => rand(15, 35),
                
                // Topping - stock sedang
                str_contains($material->code, 'TOPPING') => rand(25, 50),
                
                // Fruit - stock rendah (perishable)
                str_contains($material->code, 'FRUIT') => rand(10, 25),
                
                // Default
                default => rand(30, 60),
            };

            $totalValue = $currentStock * $material->cost_per_unit;

            RawMaterialStock::create([
                'outlet_id' => $outlet->id,
                'raw_material_id' => $material->id,
                'current_stock' => $currentStock,
                'total_value' => $totalValue,
            ]);
        }

        // $this->command->info('✅ Stock untuk ' . $materials->count() . ' raw materials berhasil di-seed!');
        // $this->command->info('📦 Total nilai inventory: Rp ' . number_format(RawMaterialStock::sum('total_value'), 0, ',', '.'));
    }
}