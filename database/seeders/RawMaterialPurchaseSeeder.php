<?php

namespace Database\Seeders;

use App\Models\Outlet;
use App\Models\RawMaterial;
use Illuminate\Support\Carbon;
use Illuminate\Database\Seeder;
use App\Models\RawMaterialPurchase;
use Illuminate\Foundation\Auth\User;
use App\Models\RawMaterialPurchaseItem;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RawMaterialPurchaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $outlet = Outlet::first();
        $user = User::first();

        if (!$outlet || !$user) {
            $this->command->warn('⚠️ Outlet atau User tidak ditemukan. Pastikan seeder Outlet dan User sudah dijalankan terlebih dahulu.');
            return;
        }

        $materials = RawMaterial::all();

        if ($materials->isEmpty()) {
            $this->command->warn('⚠️ Raw materials tidak ditemukan. Jalankan RawMaterialSeeder terlebih dahulu.');
            return;
        }

        // Create 5 realistic purchases dengan kategori berbeda
        $purchaseScenarios = [
            [
                'date' => Carbon::now()->subDays(25),
                'category' => 'COFFEE',
                'description' => 'Pembelian stock kopi bulanan',
                'item_count' => 2,
            ],
            [
                'date' => Carbon::now()->subDays(20),
                'category' => 'SYRUP',
                'description' => 'Restock sirup flavor lengkap',
                'item_count' => 8,
            ],
            [
                'date' => Carbon::now()->subDays(15),
                'category' => 'PKG',
                'description' => 'Pembelian packaging bulanan',
                'item_count' => 4,
            ],
            [
                'date' => Carbon::now()->subDays(10),
                'category' => 'TEA',
                'description' => 'Restock tea dan matcha',
                'item_count' => 6,
            ],
            [
                'date' => Carbon::now()->subDays(3),
                'category' => 'MIX',
                'description' => 'Pembelian bahan baku harian (mixed items)',
                'item_count' => 10,
            ],
        ];

        $purchaseNumber = 1;

        foreach ($purchaseScenarios as $scenario) {
            $purchaseDate = $scenario['date'];
            
            $purchase = RawMaterialPurchase::create([
                'purchase_number' => 'PUR-' . $purchaseDate->format('Ymd') . '-' . str_pad($purchaseNumber, 4, '0', STR_PAD_LEFT),
                'outlet_id' => $outlet->id,
                'purchase_date' => $purchaseDate,
                'total_amount' => 0,
                'notes' => $scenario['description'],
                'created_by' => $user->id,
            ]);

            $totalAmount = 0;

            // Filter materials berdasarkan kategori
            if ($scenario['category'] === 'MIX') {
                // Ambil random dari berbagai kategori
                $selectedMaterials = $materials->random(min($scenario['item_count'], $materials->count()));
            } else {
                // Filter by category code
                $filteredMaterials = $materials->filter(function($material) use ($scenario) {
                    return str_contains($material->code, $scenario['category']);
                });
                
                if ($filteredMaterials->isEmpty()) {
                    $selectedMaterials = $materials->random(min($scenario['item_count'], $materials->count()));
                } else {
                    $selectedMaterials = $filteredMaterials->random(min($scenario['item_count'], $filteredMaterials->count()));
                }
            }

            foreach ($selectedMaterials as $material) {
                // Tentukan quantity berdasarkan tipe material
                $quantity = match(true) {
                    str_contains($material->code, 'COFFEE') => rand(20, 50), // Kopi dalam kg
                    str_contains($material->code, 'MILK-001') => rand(40, 80), // Susu UHT dalam liter
                    str_contains($material->code, 'PKG') => rand(500, 1000), // Packaging dalam pcs/pack
                    str_contains($material->code, 'BASE-003') => rand(100, 200), // Es batu dalam kg
                    str_contains($material->code, 'BASE-004') => rand(50, 100), // Air mineral dalam liter
                    str_contains($material->code, 'SYRUP') => rand(10, 25), // Sirup dalam botol
                    str_contains($material->code, 'TEA') => rand(5, 20), // Tea dalam kg/box
                    str_contains($material->code, 'TOPPING') => rand(15, 35), // Topping
                    str_contains($material->code, 'FRUIT') => rand(10, 20), // Fruit (perishable)
                    default => rand(10, 30),
                };

                $unitCost = $material->cost_per_unit;
                $totalCost = $quantity * $unitCost;
                $totalAmount += $totalCost;

                RawMaterialPurchaseItem::create([
                    'purchase_id' => $purchase->id,
                    'raw_material_id' => $material->id,
                    'quantity' => $quantity,
                    'unit_cost' => $unitCost,
                    'total_cost' => $totalCost,
                ]);
            }

            // Update total amount
            $purchase->update(['total_amount' => $totalAmount]);

            $this->command->info("✅ Purchase #{$purchaseNumber}: {$scenario['description']} - Rp " . number_format($totalAmount, 0, ',', '.'));
            $purchaseNumber++;
        }

        // $grandTotal = RawMaterialPurchase::sum('total_amount');
        // $this->command->info("💰 Total pembelian keseluruhan: Rp " . number_format($grandTotal, 0, ',', '.'));
    }
}