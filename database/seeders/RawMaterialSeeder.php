<?php

namespace Database\Seeders;

use App\Models\RawMaterial;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class RawMaterialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rawMaterials = [
            // === BAHAN DASAR KOPI ===
            [
                'name' => 'Biji Kopi Arabika',
                'code' => 'RM-COFFEE-001',
                'unit' => 'kilogram',
                'cost_per_unit' => 120000,
                'min_stock' => 20,
                'description' => 'Biji kopi arabika premium untuk espresso dan kopi susu',
                'is_active' => true,
            ],
            [
                'name' => 'Biji Kopi Robusta',
                'code' => 'RM-COFFEE-002',
                'unit' => 'kilogram',
                'cost_per_unit' => 85000,
                'min_stock' => 15,
                'description' => 'Biji kopi robusta untuk blend kopi kuat',
                'is_active' => true,
            ],

            // === SUSU & DAIRY ===
            [
                'name' => 'Susu UHT Full Cream',
                'code' => 'RM-MILK-001',
                'unit' => 'liter',
                'cost_per_unit' => 18000,
                'min_stock' => 50,
                'description' => 'Susu UHT full cream untuk kopi latte dan minuman susu',
                'is_active' => true,
            ],
            [
                'name' => 'Oat Milk',
                'code' => 'RM-MILK-002',
                'unit' => 'liter',
                'cost_per_unit' => 35000,
                'min_stock' => 20,
                'description' => 'Oat milk untuk matcha oat milk dan varian non-dairy',
                'is_active' => true,
            ],
            [
                'name' => 'Susu Kental Manis (SKM)',
                'code' => 'RM-MILK-003',
                'unit' => 'kaleng',
                'cost_per_unit' => 12000,
                'min_stock' => 30,
                'description' => 'Susu kental manis untuk Coffee SKM',
                'is_active' => true,
            ],
            [
                'name' => 'Keju Cheddar (Cheese)',
                'code' => 'RM-MILK-004',
                'unit' => 'kilogram',
                'cost_per_unit' => 85000,
                'min_stock' => 10,
                'description' => 'Keju cheddar untuk cheese milk dan paket cheese',
                'is_active' => true,
            ],

            // === SIRUP & FLAVOR ===
            [
                'name' => 'Sirup Butterscotch',
                'code' => 'RM-SYRUP-001',
                'unit' => 'botol',
                'cost_per_unit' => 45000,
                'min_stock' => 15,
                'description' => 'Sirup butterscotch untuk coffee butterscotch',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Caramel',
                'code' => 'RM-SYRUP-002',
                'unit' => 'botol',
                'cost_per_unit' => 42000,
                'min_stock' => 15,
                'description' => 'Sirup caramel untuk coffee caramel',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Hazelnut',
                'code' => 'RM-SYRUP-003',
                'unit' => 'botol',
                'cost_per_unit' => 48000,
                'min_stock' => 10,
                'description' => 'Sirup hazelnut untuk coffee hazelnut',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Almond',
                'code' => 'RM-SYRUP-004',
                'unit' => 'botol',
                'cost_per_unit' => 50000,
                'min_stock' => 10,
                'description' => 'Sirup almond untuk coffee almond',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Mocca',
                'code' => 'RM-SYRUP-005',
                'unit' => 'botol',
                'cost_per_unit' => 43000,
                'min_stock' => 12,
                'description' => 'Sirup mocca untuk coffee mocca',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Pandan',
                'code' => 'RM-SYRUP-006',
                'unit' => 'botol',
                'cost_per_unit' => 38000,
                'min_stock' => 10,
                'description' => 'Sirup pandan untuk coffee pandan',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Aren',
                'code' => 'RM-SYRUP-007',
                'unit' => 'botol',
                'cost_per_unit' => 40000,
                'min_stock' => 15,
                'description' => 'Sirup aren (palm sugar) untuk coffee aren',
                'is_active' => true,
            ],
            [
                'name' => 'Sirup Mint',
                'code' => 'RM-SYRUP-008',
                'unit' => 'botol',
                'cost_per_unit' => 45000,
                'min_stock' => 8,
                'description' => 'Sirup mint untuk mintcano',
                'is_active' => true,
            ],

            // === TEA & MATCHA ===
            [
                'name' => 'Green Tea Bubuk',
                'code' => 'RM-TEA-001',
                'unit' => 'kilogram',
                'cost_per_unit' => 75000,
                'min_stock' => 10,
                'description' => 'Green tea bubuk untuk green tea',
                'is_active' => true,
            ],
            [
                'name' => 'Matcha Powder Premium',
                'code' => 'RM-TEA-002',
                'unit' => 'kilogram',
                'cost_per_unit' => 250000,
                'min_stock' => 5,
                'description' => 'Matcha powder premium untuk matcha oat milk, matcha coconut, matcha berry',
                'is_active' => true,
            ],
            [
                'name' => 'Peach Tea',
                'code' => 'RM-TEA-003',
                'unit' => 'box',
                'cost_per_unit' => 35000,
                'min_stock' => 10,
                'description' => 'Peach tea untuk peach tea',
                'is_active' => true,
            ],
            [
                'name' => 'Rosella Tea',
                'code' => 'RM-TEA-004',
                'unit' => 'kilogram',
                'cost_per_unit' => 55000,
                'min_stock' => 5,
                'description' => 'Rosella tea kering untuk rosella tea',
                'is_active' => true,
            ],
            [
                'name' => 'Chamomile Tea',
                'code' => 'RM-TEA-005',
                'unit' => 'box',
                'cost_per_unit' => 45000,
                'min_stock' => 5,
                'description' => 'Chamomile tea untuk chamonile tea',
                'is_active' => true,
            ],
            [
                'name' => 'Butterfly Pea Tea',
                'code' => 'RM-TEA-006',
                'unit' => 'kilogram',
                'cost_per_unit' => 65000,
                'min_stock' => 5,
                'description' => 'Butterfly pea tea untuk butterfly pea tea',
                'is_active' => true,
            ],

            // === TOPPING & COOKIES ===
            [
                'name' => 'Cookies Oreo (Cokies)',
                'code' => 'RM-TOPPING-001',
                'unit' => 'pack',
                'cost_per_unit' => 28000,
                'min_stock' => 20,
                'description' => 'Cookies oreo untuk topping cokies milk dan varian +cokies',
                'is_active' => true,
            ],
            [
                'name' => 'Berry Mix (Frozen)',
                'code' => 'RM-TOPPING-002',
                'unit' => 'kilogram',
                'cost_per_unit' => 95000,
                'min_stock' => 10,
                'description' => 'Berry mix frozen untuk berry milk cokies dan matcha berry',
                'is_active' => true,
            ],
            [
                'name' => 'Coconut (Kelapa Parut)',
                'code' => 'RM-TOPPING-003',
                'unit' => 'kilogram',
                'cost_per_unit' => 25000,
                'min_stock' => 8,
                'description' => 'Kelapa parut untuk matcha coconut',
                'is_active' => true,
            ],
            [
                'name' => 'Whipped Cream',
                'code' => 'RM-TOPPING-004',
                'unit' => 'kaleng',
                'cost_per_unit' => 35000,
                'min_stock' => 15,
                'description' => 'Whipped cream untuk topping minuman',
                'is_active' => true,
            ],
            [
                'name' => 'Cokelat Bubuk Premium',
                'code' => 'RM-TOPPING-005',
                'unit' => 'kilogram',
                'cost_per_unit' => 85000,
                'min_stock' => 10,
                'description' => 'Cokelat bubuk premium untuk choco signature dan topping',
                'is_active' => true,
            ],

            // === FRUIT & FLAVOR ===
            [
                'name' => 'Passion Fruit Puree',
                'code' => 'RM-FRUIT-001',
                'unit' => 'kilogram',
                'cost_per_unit' => 120000,
                'min_stock' => 8,
                'description' => 'Passion fruit puree untuk pasision tea',
                'is_active' => true,
            ],
            [
                'name' => 'Soursop Puree (Sirsak)',
                'code' => 'RM-FRUIT-002',
                'unit' => 'kilogram',
                'cost_per_unit' => 85000,
                'min_stock' => 8,
                'description' => 'Soursop puree untuk soursop tea',
                'is_active' => true,
            ],
            [
                'name' => 'Pomegranate Syrup (Delima)',
                'code' => 'RM-FRUIT-003',
                'unit' => 'botol',
                'cost_per_unit' => 55000,
                'min_stock' => 8,
                'description' => 'Pomegranate syrup untuk pome tea',
                'is_active' => true,
            ],
            [
                'name' => 'Lemon Fresh',
                'code' => 'RM-FRUIT-004',
                'unit' => 'kilogram',
                'cost_per_unit' => 35000,
                'min_stock' => 10,
                'description' => 'Lemon segar untuk lemon tea',
                'is_active' => true,
            ],

            // === BAHAN PELENGKAP ===
            [
                'name' => 'Gula Pasir',
                'code' => 'RM-BASE-001',
                'unit' => 'kilogram',
                'cost_per_unit' => 15000,
                'min_stock' => 50,
                'description' => 'Gula pasir putih untuk pemanis standar',
                'is_active' => true,
            ],
            [
                'name' => 'Gula Aren Bubuk',
                'code' => 'RM-BASE-002',
                'unit' => 'kilogram',
                'cost_per_unit' => 28000,
                'min_stock' => 20,
                'description' => 'Gula aren bubuk untuk pemanis alternatif',
                'is_active' => true,
            ],
            [
                'name' => 'Es Batu',
                'code' => 'RM-BASE-003',
                'unit' => 'kilogram',
                'cost_per_unit' => 5000,
                'min_stock' => 100,
                'description' => 'Es batu untuk minuman dingin',
                'is_active' => true,
            ],
            [
                'name' => 'Air Mineral',
                'code' => 'RM-BASE-004',
                'unit' => 'liter',
                'cost_per_unit' => 3000,
                'min_stock' => 100,
                'description' => 'Air mineral untuk base minuman',
                'is_active' => true,
            ],

            // === PACKAGING ===
            [
                'name' => 'Cup Plastik Medium (12oz)',
                'code' => 'RM-PKG-001',
                'unit' => 'pcs',
                'cost_per_unit' => 500,
                'min_stock' => 500,
                'description' => 'Cup plastik medium untuk minuman size medium',
                'is_active' => true,
            ],
            [
                'name' => 'Cup Plastik Large (16oz)',
                'code' => 'RM-PKG-002',
                'unit' => 'pcs',
                'cost_per_unit' => 700,
                'min_stock' => 500,
                'description' => 'Cup plastik large untuk minuman size large',
                'is_active' => true,
            ],
            [
                'name' => 'Sedotan Plastik',
                'code' => 'RM-PKG-003',
                'unit' => 'pack',
                'cost_per_unit' => 15000,
                'min_stock' => 50,
                'description' => 'Sedotan plastik per pack (100 pcs)',
                'is_active' => true,
            ],
            [
                'name' => 'Cup Sealer/Lid',
                'code' => 'RM-PKG-004',
                'unit' => 'pack',
                'cost_per_unit' => 25000,
                'min_stock' => 50,
                'description' => 'Cup sealer/lid per pack (100 pcs)',
                'is_active' => true,
            ],
        ];

        foreach ($rawMaterials as $material) {
            RawMaterial::create($material);
        }

        // $this->command->info('✅ ' . count($rawMaterials) . ' raw materials M-Coffee berhasil di-seed!');
    }
}