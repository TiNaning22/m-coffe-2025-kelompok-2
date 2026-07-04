<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Outlet;
use App\Models\Product;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\RawMaterial;
use App\Support\TenantContext;
use Illuminate\Database\Seeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\OutletSeeder;
use Database\Seeders\TenantSeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\CategorySeeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tenant default harus ada lebih dulu.
        $this->call(TenantSeeder::class);

        // Superadmin platform (tanpa tenant) — dibuat di luar konteks tenant
        // agar tenant_id tetap null.
        User::firstOrCreate(
            ['email' => 'superadmin@platform.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'role' => 'superadmin',
                'tenant_id' => null,
                'outlet_id' => null,
            ]
        );

        // Seluruh seeder berikut dijalankan dalam konteks tenant #1 sehingga
        // trait BelongsToTenant otomatis mengisi tenant_id.
        TenantContext::runAs(1, function () {
            $this->call([
                OutletSeeder::class,
                UserSeeder::class,
                CategorySeeder::class,
                ProductSeeder::class,
                OrderSeeder::class,
                RawMaterialSeeder::class,
                RawMaterialPurchaseSeeder::class,
                RawMaterialStockSeeder::class,
                ProductRecipeSeeder::class,
            ]);
        });
    }
}
