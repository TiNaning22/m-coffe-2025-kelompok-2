<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\Category;
use App\Models\Outlet;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $defaultCategoryId = Category::value('id');
        $outletIds = Outlet::pluck('id')->all();

        $products = [
            'Coffee Latte', 'Coffee Butterscoth', 'Coffee Caramel', 'Green Tea', 'Peach Tea',
            'Matcha Oat Milk', 'Cheese Milk', '3 Shot Espresso', '4 Shot Espresso', '5 Shot Espresso',
            '7 Shot Espresso', 'Cokies Milk', 'Berry Milk Cokies', 'Coffee Butterscoth+Cokies',
            'Coffee Caramel+Cokies', 'Coffee Aren+Cokies', 'Coffee Hazelnut+Cokies', 'Coffee Almond+Cokies',
            'Coffee Mocca+Cokies', 'Coffee Pandan+Cokies', 'Skripsi Latte', 'Coffee BAB 1',
            'Coffee BaAB 3', 'Coffee Final Skripsi', 'Coffee Aren', 'Coffee Hazelnut',
            'Coffee Almound', 'Coffe Mocca', 'Coffee Pandan', 'Best Coffee', 'Double Coffee',
            'Best Tea', 'Paket Rame Latte', 'Best Choice', 'Paket Cheese', 'Paket Matcha Cokies',
            'Coffee SKM', 'Choco Signature', 'Matcha Coconut', 'Matcha Berry', 'Americano',
            'Mintcano', 'Mini Cokies', 'Your Cokies', 'Rosella Tea', 'Chamonile Tea',
            'Butterfly Pea Tea', 'Premium tea', 'Fruit Tea', 'Pasision Tea', 'Soursop Tea',
            'Pome Tea', 'Lemon Tea'
        ];

        foreach ($products as $productName) {
            $slug = strtoupper(Str::slug($productName));

            $product = Product::firstOrCreate(
                ['sku' => 'SKU-' . $slug],
                [
                    'name'        => $productName,
                    'barcode'     => rand(100000000000, 999999999999),
                    'description' => 'Deskripsi untuk ' . $productName,
                    'category_id' => $defaultCategoryId,
                    'price'       => 25000,
                    'unit'        => 'cup',
                    'is_active'   => true,
                ]
            );

            $attachData = [];
            foreach ($outletIds as $outletId) {
                $attachData[$outletId] = ['quantity' => 50, 'min_stock' => 5];
            }
            $product->outlets()->syncWithoutDetaching($attachData);
        }
    }
}
