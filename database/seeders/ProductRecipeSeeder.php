<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\ProductRecipe;
use Illuminate\Database\Seeder;

class ProductRecipeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Mapping raw materials untuk kemudahan
        $rm = [
            // Coffee & Tea Base
            'arabika' => RawMaterial::where('code', 'RM-COFFEE-001')->first()?->id,
            'robusta' => RawMaterial::where('code', 'RM-COFFEE-002')->first()?->id,
            'green_tea' => RawMaterial::where('code', 'RM-TEA-001')->first()?->id,
            'matcha' => RawMaterial::where('code', 'RM-TEA-002')->first()?->id,
            'peach_tea' => RawMaterial::where('code', 'RM-TEA-003')->first()?->id,
            'rosella' => RawMaterial::where('code', 'RM-TEA-004')->first()?->id,
            'chamomile' => RawMaterial::where('code', 'RM-TEA-005')->first()?->id,
            'butterfly' => RawMaterial::where('code', 'RM-TEA-006')->first()?->id,
            
            // Milk
            'susu_uht' => RawMaterial::where('code', 'RM-MILK-001')->first()?->id,
            'oat_milk' => RawMaterial::where('code', 'RM-MILK-002')->first()?->id,
            'skm' => RawMaterial::where('code', 'RM-MILK-003')->first()?->id,
            'cheese' => RawMaterial::where('code', 'RM-MILK-004')->first()?->id,
            
            // Syrups
            'butterscotch' => RawMaterial::where('code', 'RM-SYRUP-001')->first()?->id,
            'caramel' => RawMaterial::where('code', 'RM-SYRUP-002')->first()?->id,
            'hazelnut' => RawMaterial::where('code', 'RM-SYRUP-003')->first()?->id,
            'almond' => RawMaterial::where('code', 'RM-SYRUP-004')->first()?->id,
            'mocca' => RawMaterial::where('code', 'RM-SYRUP-005')->first()?->id,
            'pandan' => RawMaterial::where('code', 'RM-SYRUP-006')->first()?->id,
            'aren' => RawMaterial::where('code', 'RM-SYRUP-007')->first()?->id,
            'mint' => RawMaterial::where('code', 'RM-SYRUP-008')->first()?->id,
            
            // Toppings
            'cookies' => RawMaterial::where('code', 'RM-TOPPING-001')->first()?->id,
            'berry' => RawMaterial::where('code', 'RM-TOPPING-002')->first()?->id,
            'coconut' => RawMaterial::where('code', 'RM-TOPPING-003')->first()?->id,
            'whipped' => RawMaterial::where('code', 'RM-TOPPING-004')->first()?->id,
            'cokelat' => RawMaterial::where('code', 'RM-TOPPING-005')->first()?->id,
            
            // Fruits
            'passion' => RawMaterial::where('code', 'RM-FRUIT-001')->first()?->id,
            'soursop' => RawMaterial::where('code', 'RM-FRUIT-002')->first()?->id,
            'pomegranate' => RawMaterial::where('code', 'RM-FRUIT-003')->first()?->id,
            'lemon' => RawMaterial::where('code', 'RM-FRUIT-004')->first()?->id,
            
            // Base
            'gula' => RawMaterial::where('code', 'RM-BASE-001')->first()?->id,
            'gula_aren' => RawMaterial::where('code', 'RM-BASE-002')->first()?->id,
            'es' => RawMaterial::where('code', 'RM-BASE-003')->first()?->id,
            'air' => RawMaterial::where('code', 'RM-BASE-004')->first()?->id,
            
            // Packaging
            'cup_medium' => RawMaterial::where('code', 'RM-PKG-001')->first()?->id,
            'cup_large' => RawMaterial::where('code', 'RM-PKG-002')->first()?->id,
            'sedotan' => RawMaterial::where('code', 'RM-PKG-003')->first()?->id,
            'lid' => RawMaterial::where('code', 'RM-PKG-004')->first()?->id,
        ];

        // Resep untuk setiap produk
        $recipes = [
            // COFFEE LATTE
            'Coffee Latte' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso (double shot)'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.20, 'notes' => '200ml susu'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup medium'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE BUTTERSCOTCH
            'Coffee Butterscoth' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['butterscotch'], 'quantity' => 0.03, 'notes' => '30ml sirup butterscotch'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE CARAMEL
            'Coffee Caramel' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['caramel'], 'quantity' => 0.03, 'notes' => '30ml sirup caramel'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // GREEN TEA
            'Green Tea' => [
                ['raw_material_id' => $rm['green_tea'], 'quantity' => 0.008, 'notes' => '8g green tea bubuk'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.25, 'notes' => '250ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // PEACH TEA
            'Peach Tea' => [
                ['raw_material_id' => $rm['peach_tea'], 'quantity' => 0.01, 'notes' => '1 sachet peach tea'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.30, 'notes' => '300ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // MATCHA OAT MILK
            'Matcha Oat Milk' => [
                ['raw_material_id' => $rm['matcha'], 'quantity' => 0.005, 'notes' => '5g matcha powder'],
                ['raw_material_id' => $rm['oat_milk'], 'quantity' => 0.20, 'notes' => '200ml oat milk'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // CHEESE MILK
            'Cheese Milk' => [
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.22, 'notes' => '220ml susu'],
                ['raw_material_id' => $rm['cheese'], 'quantity' => 0.030, 'notes' => '30g cheese cream topping'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // 3 SHOT ESPRESSO
            '3 Shot Espresso' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.027, 'notes' => '27g espresso (3 shots)'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.10, 'notes' => '100ml air panas'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.010, 'notes' => '10g gula'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // 4 SHOT ESPRESSO
            '4 Shot Espresso' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.036, 'notes' => '36g espresso (4 shots)'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.12, 'notes' => '120ml air panas'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.010, 'notes' => '10g gula'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // 5 SHOT ESPRESSO
            '5 Shot Espresso' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.045, 'notes' => '45g espresso (5 shots)'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.15, 'notes' => '150ml air panas'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.012, 'notes' => '12g gula'],
                ['raw_material_id' => $rm['cup_large'], 'quantity' => 1, 'notes' => '1 cup large'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // 7 SHOT ESPRESSO
            '7 Shot Espresso' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.063, 'notes' => '63g espresso (7 shots)'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.18, 'notes' => '180ml air panas'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['cup_large'], 'quantity' => 1, 'notes' => '1 cup large'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COKIES MILK
            'Cokies Milk' => [
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.22, 'notes' => '220ml susu'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo (crushed)'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['whipped'], 'quantity' => 0.02, 'notes' => 'Whipped cream topping'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // BERRY MILK COKIES
            'Berry Milk Cokies' => [
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.20, 'notes' => '200ml susu'],
                ['raw_material_id' => $rm['berry'], 'quantity' => 0.050, 'notes' => '50g berry mix'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE BUTTERSCOTCH+COKIES
            'Coffee Butterscoth+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['butterscotch'], 'quantity' => 0.03, 'notes' => '30ml sirup'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE CARAMEL+COKIES
            'Coffee Caramel+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['caramel'], 'quantity' => 0.03, 'notes' => '30ml sirup caramel'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE AREN+COKIES
            'Coffee Aren+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['aren'], 'quantity' => 0.03, 'notes' => '30ml sirup aren'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE HAZELNUT+COKIES
            'Coffee Hazelnut+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['hazelnut'], 'quantity' => 0.03, 'notes' => '30ml sirup hazelnut'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE ALMOND+COKIES
            'Coffee Almond+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['almond'], 'quantity' => 0.03, 'notes' => '30ml sirup almond'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE MOCCA+COKIES
            'Coffee Mocca+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['mocca'], 'quantity' => 0.03, 'notes' => '30ml sirup mocca'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE PANDAN+COKIES
            'Coffee Pandan+Cokies' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['pandan'], 'quantity' => 0.03, 'notes' => '30ml sirup pandan'],
                ['raw_material_id' => $rm['cookies'], 'quantity' => 0.05, 'notes' => '5 keping oreo'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // SKRIPSI LATTE (Premium Coffee - Extra Shot)
            'Skripsi Latte' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.027, 'notes' => '27g espresso (3 shots)'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.22, 'notes' => '220ml susu'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.18, 'notes' => '180g es batu'],
                ['raw_material_id' => $rm['cup_large'], 'quantity' => 1, 'notes' => '1 cup large'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE BAB 1 (4 Shot)
            'Coffee BAB 1' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.036, 'notes' => '36g espresso (4 shots)'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.20, 'notes' => '200ml susu'],
                ['raw_material_id' => $rm['caramel'], 'quantity' => 0.025, 'notes' => '25ml sirup caramel'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.18, 'notes' => '180g es batu'],
                ['raw_material_id' => $rm['cup_large'], 'quantity' => 1, 'notes' => '1 cup large'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE BAB 3 (5 Shot)
            'Coffee BaAB 3' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.045, 'notes' => '45g espresso (5 shots)'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.20, 'notes' => '200ml susu'],
                ['raw_material_id' => $rm['hazelnut'], 'quantity' => 0.025, 'notes' => '25ml sirup hazelnut'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.18, 'notes' => '180g es batu'],
                ['raw_material_id' => $rm['cup_large'], 'quantity' => 1, 'notes' => '1 cup large'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE FINAL SKRIPSI (7 Shot Extreme!)
            'Coffee Final Skripsi' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.063, 'notes' => '63g espresso (7 shots)'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.22, 'notes' => '220ml susu'],
                ['raw_material_id' => $rm['aren'], 'quantity' => 0.030, 'notes' => '30ml sirup aren'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.20, 'notes' => '200g es batu'],
                ['raw_material_id' => $rm['cup_large'], 'quantity' => 1, 'notes' => '1 cup large'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE AREN
            'Coffee Aren' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['aren'], 'quantity' => 0.03, 'notes' => '30ml sirup aren'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE HAZELNUT
            'Coffee Hazelnut' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['hazelnut'], 'quantity' => 0.03, 'notes' => '30ml sirup hazelnut'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE ALMOND
            'Coffee Almound' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['almond'], 'quantity' => 0.03, 'notes' => '30ml sirup almond'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE MOCCA
            'Coffe Mocca' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['mocca'], 'quantity' => 0.03, 'notes' => '30ml sirup mocca'],
                ['raw_material_id' => $rm['cokelat'], 'quantity' => 0.010, 'notes' => '10g cokelat bubuk'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE PANDAN
            'Coffee Pandan' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['pandan'], 'quantity' => 0.03, 'notes' => '30ml sirup pandan'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // AMERICANO
            'Americano' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso (double shot)'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.25, 'notes' => '250ml air panas'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.10, 'notes' => '100g es batu (optional)'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // MINTCANO
            'Mintcano' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.20, 'notes' => '200ml air'],
                ['raw_material_id' => $rm['mint'], 'quantity' => 0.03, 'notes' => '30ml sirup mint'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // COFFEE SKM
            'Coffee SKM' => [
                ['raw_material_id' => $rm['arabika'], 'quantity' => 0.018, 'notes' => '18g espresso'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.15, 'notes' => '150ml susu'],
                ['raw_material_id' => $rm['skm'], 'quantity' => 0.50, 'notes' => '0.5 kaleng SKM'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // CHOCO SIGNATURE
            'Choco Signature' => [
                ['raw_material_id' => $rm['cokelat'], 'quantity' => 0.025, 'notes' => '25g cokelat bubuk premium'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.22, 'notes' => '220ml susu'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['whipped'], 'quantity' => 0.02, 'notes' => 'Whipped cream topping'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // MATCHA COCONUT
            'Matcha Coconut' => [
                ['raw_material_id' => $rm['matcha'], 'quantity' => 0.005, 'notes' => '5g matcha powder'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['coconut'], 'quantity' => 0.030, 'notes' => '30g kelapa parut'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // MATCHA BERRY
            'Matcha Berry' => [
                ['raw_material_id' => $rm['matcha'], 'quantity' => 0.005, 'notes' => '5g matcha powder'],
                ['raw_material_id' => $rm['susu_uht'], 'quantity' => 0.18, 'notes' => '180ml susu'],
                ['raw_material_id' => $rm['berry'], 'quantity' => 0.050, 'notes' => '50g berry mix'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // ROSELLA TEA
            'Rosella Tea' => [
                ['raw_material_id' => $rm['rosella'], 'quantity' => 0.010, 'notes' => '10g rosella kering'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.30, 'notes' => '300ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // CHAMOMILE TEA
            'Chamonile Tea' => [
                ['raw_material_id' => $rm['chamomile'], 'quantity' => 0.01, 'notes' => '1 sachet chamomile'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.28, 'notes' => '280ml air panas'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // BUTTERFLY PEA TEA
            'Butterfly Pea Tea' => [
                ['raw_material_id' => $rm['butterfly'], 'quantity' => 0.008, 'notes' => '8g butterfly pea'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.30, 'notes' => '300ml air'],
                ['raw_material_id' => $rm['lemon'], 'quantity' => 0.020, 'notes' => '20g lemon (color change)'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // PASSION TEA
            'Pasision Tea' => [
                ['raw_material_id' => $rm['passion'], 'quantity' => 0.050, 'notes' => '50g passion fruit puree'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.25, 'notes' => '250ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // SOURSOP TEA
            'Soursop Tea' => [
                ['raw_material_id' => $rm['soursop'], 'quantity' => 0.050, 'notes' => '50g soursop puree'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.25, 'notes' => '250ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // POMEGRANATE TEA
            'Pome Tea' => [
                ['raw_material_id' => $rm['pomegranate'], 'quantity' => 0.035, 'notes' => '35ml pomegranate syrup'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.26, 'notes' => '260ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.015, 'notes' => '15g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],

            // LEMON TEA
            'Lemon Tea' => [
                ['raw_material_id' => $rm['green_tea'], 'quantity' => 0.006, 'notes' => '6g green tea'],
                ['raw_material_id' => $rm['lemon'], 'quantity' => 0.040, 'notes' => '40g lemon fresh'],
                ['raw_material_id' => $rm['air'], 'quantity' => 0.26, 'notes' => '260ml air'],
                ['raw_material_id' => $rm['gula'], 'quantity' => 0.020, 'notes' => '20g gula'],
                ['raw_material_id' => $rm['es'], 'quantity' => 0.15, 'notes' => '150g es batu'],
                ['raw_material_id' => $rm['cup_medium'], 'quantity' => 1, 'notes' => '1 cup'],
                ['raw_material_id' => $rm['sedotan'], 'quantity' => 0.01, 'notes' => '1 sedotan'],
                ['raw_material_id' => $rm['lid'], 'quantity' => 0.01, 'notes' => '1 lid'],
            ],
        ];

        // Insert recipes ke database
        foreach ($recipes as $productName => $recipeItems) {
            $product = Product::where('name', $productName)->first();
            
            if ($product) {
                foreach ($recipeItems as $item) {
                    ProductRecipe::create([
                        'product_id' => $product->id,
                        'raw_material_id' => $item['raw_material_id'],
                        'quantity' => $item['quantity'],
                        'notes' => $item['notes'],
                    ]);
                }
            }
        }

        // $this->command->info('✅ Product recipes berhasil di-seed untuk ' . count($recipes) . ' produk!');
    }
}