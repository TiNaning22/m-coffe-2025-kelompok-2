<?php

namespace Database\Seeders;

use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Inventory;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar Menu M-Coffee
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

        // ID Kategori Default (Ganti sesuai kebutuhan, misal ambil Category pertama)
        $defaultCategoryId = 1; 
        
        // ID Outlet Default (Ganti sesuai kebutuhan jika inventory terhubung ke outlet)
        $defaultOutletId = 1;

        foreach ($products as $productName) {
            // 1. Buat Produk
            $product = Product::create([
                'name'        => $productName,
                'sku'         => 'SKU-' . strtoupper(Str::slug($productName)) . '-' . rand(100, 999), // Generate SKU random
                'barcode'     => rand(100000000000, 999999999999), // Generate dummy barcode
                'description' => 'Deskripsi untuk ' . $productName,
                'category_id' => $defaultCategoryId, // Pastikan ID ini ada di tabel categories
                'price'       => 25000, // Harga default dummy
                'unit'        => 'cup',
                'is_active'   => true,
            ]);

            // 2. Buat Inventory (Quantity 50)
            // Cek relasi di model Product, jika menggunakan hasOne 'inventory'
            if ($product) {
                // OPSI B: Jika menggunakan pivot table via outlets()
                $product->outlets()->attach($defaultOutletId, [
                    'quantity'  => 50,
                    'min_stock' => 5
                ]);
            }
        }
    }
}
