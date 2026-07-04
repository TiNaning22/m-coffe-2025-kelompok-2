<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Inventory;
use App\Models\Outlet;
use App\Models\Product;
use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        TenantContext::clear();
        parent::tearDown();
    }

    /**
     * Membuat satu set data (outlet + category + product + inventory) milik tenant tertentu.
     */
    private function seedTenantData(int $tenantId): array
    {
        return TenantContext::runAs($tenantId, function () use ($tenantId) {
            $outlet = Outlet::create([
                'name' => "Outlet T{$tenantId}",
                'address' => 'Jl. Test',
                'phone' => '0800000000',
            ]);

            $category = Category::create(['name' => "Kategori T{$tenantId}"]);

            $product = Product::create([
                'name' => "Produk T{$tenantId}",
                'sku' => "SKU-T{$tenantId}-".uniqid(),
                'price' => 10000,
                'category_id' => $category->id,
                'is_active' => true,
            ]);

            $inventory = Inventory::create([
                'product_id' => $product->id,
                'outlet_id' => $outlet->id,
                'quantity' => 50,
                'min_stock' => 5,
            ]);

            return compact('outlet', 'category', 'product', 'inventory');
        });
    }

    public function test_creating_model_autofills_tenant_id_from_context(): void
    {
        $a = Tenant::create(['name' => 'A', 'slug' => 'a']);

        $data = $this->seedTenantData($a->id);

        $this->assertSame($a->id, $data['product']->tenant_id);
        $this->assertSame($a->id, $data['outlet']->tenant_id);
        $this->assertSame($a->id, $data['inventory']->tenant_id);
    }

    public function test_queries_are_scoped_to_active_tenant(): void
    {
        $a = Tenant::create(['name' => 'A', 'slug' => 'a']);
        $b = Tenant::create(['name' => 'B', 'slug' => 'b']);

        $this->seedTenantData($a->id);
        $this->seedTenantData($b->id);

        TenantContext::runAs($a->id, function () use ($a) {
            $this->assertSame(1, Product::count());
            $this->assertSame(1, Outlet::count());
            $this->assertSame($a->id, Product::first()->tenant_id);
        });

        TenantContext::runAs($b->id, function () use ($b) {
            $this->assertSame(1, Product::count());
            $this->assertSame($b->id, Product::first()->tenant_id);
        });
    }

    public function test_cannot_read_other_tenant_via_explicit_foreign_id(): void
    {
        $a = Tenant::create(['name' => 'A', 'slug' => 'a']);
        $b = Tenant::create(['name' => 'B', 'slug' => 'b']);

        $this->seedTenantData($a->id);
        $dataB = $this->seedTenantData($b->id);

        // Tenant A mencoba mengakses outlet & inventory milik tenant B (skenario IDOR).
        TenantContext::runAs($a->id, function () use ($dataB) {
            $this->assertNull(Outlet::find($dataB['outlet']->id));

            $leaked = Inventory::where('outlet_id', $dataB['outlet']->id)->get();
            $this->assertCount(0, $leaked);
        });
    }

    public function test_superadmin_context_bypasses_scope_and_sees_all(): void
    {
        $a = Tenant::create(['name' => 'A', 'slug' => 'a']);
        $b = Tenant::create(['name' => 'B', 'slug' => 'b']);

        $this->seedTenantData($a->id);
        $this->seedTenantData($b->id);

        // Tanpa tenant aktif (mis. superadmin / console) -> scope non-aktif.
        TenantContext::clear();

        $this->assertSame(2, Product::count());
        $this->assertSame(2, Outlet::count());
    }
}
