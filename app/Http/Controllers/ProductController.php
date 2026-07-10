<?php

namespace App\Http\Controllers;

use App\Models\Outlet;
use App\Services\ProductService;
use App\Models\Product;
use Milon\Barcode\DNS1D;
use App\Models\Inventory;
use App\Support\TenantRule;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use App\Models\ProductRecipe;
use Illuminate\Validation\Rule;
use App\Models\InventoryHistory;
use App\Models\RawMaterialStock;
use Illuminate\Routing\Controller;
// use Illuminate\Container\Attributes\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\File;
use App\Models\RawMaterialStockHistory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductController extends Controller
{

    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    use ApiResponse;
    /**
     * Display a listing of the resource.
     */
    public function indexOld()
    {
        try {
            $products = Product::with('outlets')->get();
            return $this->successResponse($products, 'Products retrieved successfully');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }

    public function index()
    {
        try {
            $products = Product::with([
                'category:id,name',
                'inventory',
                'inventory.outlet:id,name'
            ])->get();
    
            return response()->json([
                'status' => true,
                'message' => 'Daftar produk dengan kategori dan inventory',
                'data' => $products
            ]);
        } catch (\Throwable $th) {
            Log::error('Product index error: '.$th->getMessage());
            return response()->json([
                'status' => false,
                'message' => 'Terjadi kesalahan saat memuat data produk'
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function storeOld(Request $request)
    {

        if ($request->has('image') && $request->image === null) {
            $request->request->remove('image');
        }

        // dd($request->all);

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'sku' => 'required|string|max:255',
                'description' => 'nullable|string|max:255',
                'price' => 'required|numeric',
                'category_id' => 'required|exists:categories,id',
                'image' => 'nullable|sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:10048',
                'is_active' => 'required|boolean',
                'outlet_ids' => 'required|array',
                'outlet_ids.*' => 'exists:outlets,id',
                'quantity' => 'required|numeric',
                'min_stock' => 'required|numeric',
            ]);

            DB::beginTransaction();
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'uploads');
                $imagePath = $path;
            } else {
                $imagePath = null;
            }

            $product = Product::create([
                'name' => $request->name,
                'sku' => $request->sku,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $imagePath,
                'is_active' => $request->is_active,
            ]);

            foreach ($request->outlet_ids as $outletId) {
                Inventory::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outletId,
                    'quantity' => $request->quantity,
                    'min_stock' => $request->min_stock,
                ]);
                
                InventoryHistory::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outletId,
                    'quantity_change' => $request->quantity,
                    'quantity_before' => 0,
                    'quantity_after' => $request->quantity,
                    'type' => 'adjustment',
                    'notes' => 'Stok awal produk baru',
                    'user_id' => $request->user()->id,
                ]);
            }

            DB::commit();

            return $this->successResponse($product, 'Product created successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->errorResponse($th->getMessage());
        // } catch (\Illuminate\Validation\ValidationException $e) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Validasi gagal',
        //         'errors' => collect($e->errors())->map(function ($messages, $field) {
        //             return [
        //                 'field' => $field,
        //                 'messages' => $messages
        //             ];
        //         })->values()->all()
        //     ], 422);
        }
    }

    public function store(Request $request)
    {
        if ($request->has('image') && $request->image === null) {
            $request->request->remove('image');
        }

        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'sku' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('products', 'sku')->whereNull('deleted_at')
                ],
                'barcode' => [
                    'nullable',
                    'string',
                    'max:255',
                    Rule::unique('products', 'barcode')->whereNull('deleted_at')
                ],
                'description' => 'nullable|string|max:255',
                'price' => 'required|numeric',
                'category_id' => ['required', TenantRule::exists('categories')],
                'image' => 'nullable|sometimes|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
                'is_active' => 'required|boolean',
                'outlet_ids' => 'required|array',
                'outlet_ids.*' => [TenantRule::exists('outlets')],
                'quantity' => 'nullable|numeric',
                'min_stock' => 'nullable|numeric',
                // Validasi untuk resep produk
                'recipes' => 'nullable|array',
                'recipes.*.raw_material_id' => ['required_with:recipes', TenantRule::exists('raw_materials'), 'distinct'],
                'recipes.*.quantity' => 'required_with:recipes|numeric|min:0.01',
                'recipes.*.notes' => 'nullable|string'
            ]);

            // Validasi manual untuk SKU dan barcode
            // if ($request->sku && Product::where('sku', $request->sku)->exists()) {
            //     throw ValidationException::withMessages([
            //         'sku' => 'SKU sudah digunakan oleh produk aktif'
            //     ]);
            // }

            // if ($request->barcode && Product::where('barcode', $request->barcode)->exists()) {
            //     throw ValidationException::withMessages([
            //         'barcode' => 'Barcode sudah digunakan oleh produk aktif'
            //     ]);
            // }

            DB::beginTransaction();
            
            // Upload image
            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'uploads');
                $imagePath = $path;
            } else {
                $imagePath = null;
            }

            // Generate SKU dan barcode jika tidak diisi
            $sku = $request->sku ?? $this->generateUniqueSku();
            $barcode = $request->barcode ?? $this->generateUniqueBarcode();

            $product = Product::create([
                'name' => $request->name,
                'sku' => $sku,
                'barcode' => $barcode,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $imagePath,
                'is_active' => $request->is_active,
                'unit' => $request->unit ?? 'pcs',
            ]);

            // Create product recipes jika ada (PINDAH KE SINI SEBELUM INVENTORY)
            $hasRecipes = $request->has('recipes') && is_array($request->recipes) && count($request->recipes) > 0;
            
            if ($hasRecipes) {
                foreach ($request->recipes as $recipe) {
                    // Check if already exists
                    $exists = ProductRecipe::where('product_id', $product->id)
                        ->where('raw_material_id', $recipe['raw_material_id'])
                        ->exists();

                    if ($exists) {
                        DB::rollBack();
                        return $this->errorResponse(
                            "Recipe with raw material ID {$recipe['raw_material_id']} already exists for this product",
                            'Duplicate recipe found',
                            422
                        );
                    }

                    ProductRecipe::create([
                        'product_id' => $product->id,
                        'raw_material_id' => $recipe['raw_material_id'],
                        'quantity' => $recipe['quantity'],
                        'notes' => $recipe['notes'] ?? null
                    ]);
                }

                // Update product cost setelah semua recipe ditambahkan
                $this->updateProductCost($product->id);
            }

            // Create inventory untuk setiap outlet dan kurangi bahan baku
            $initialQuantity = $request->quantity ?? 0;
            
            foreach ($request->outlet_ids as $outletId) {
                // Create inventory produk jadi
                Inventory::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outletId,
                    'quantity' => $initialQuantity,
                    'min_stock' => $request->min_stock,
                ]);
                
                // Create history produk jadi
                InventoryHistory::create([
                    'product_id' => $product->id,
                    'outlet_id' => $outletId,
                    'quantity_change' => $initialQuantity,
                    'quantity_before' => 0,
                    'quantity_after' => $initialQuantity,
                    'type' => 'adjustment',
                    'notes' => 'Stok awal produk baru',
                    'user_id' => $request->user()->id,
                ]);

                // KALKULASI RESEP: Kurangi stok bahan baku jika ada resep dan quantity > 0
                if ($hasRecipes && $initialQuantity > 0) {
                    $this->productService->deductRawMaterialsForProduction(
                        $product->id,
                        $outletId,
                        $initialQuantity,
                        $request->user()->id,
                        'Produksi stok awal produk: ' . $product->name
                    );
                }
            }

            // Refresh product untuk mendapatkan data terbaru
            $product = $product->fresh(['recipes.rawMaterial', 'outlets']);

            DB::commit();

            return $this->successResponse($product, 'Product created successfully');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            if ($th instanceof \Illuminate\Validation\ValidationException) {
                return $this->errorResponse($th->errors(), 'Validation failed', 422);
            }
            return $this->errorResponse($th->getMessage());
        }
    }

    // private function deductRawMaterialsForProduction($productId, $outletId, $productQuantity, $userId, $notes = null)
    // {
    //     // Ambil semua resep produk
    //     $recipes = ProductRecipe::where('product_id', $productId)
    //         ->with('rawMaterial')
    //         ->get();

    //     if ($recipes->isEmpty()) {
    //         return true; // Tidak ada resep, skip
    //     }

    //     $insufficientMaterials = [];
        
    //     foreach ($recipes as $recipe) {
    //         // Quantity dalam resep sudah dalam satuan yang sama dengan unit bahan baku
    //         // Contoh: jika unit = kilogram, maka quantity = 0.8 artinya 0.8 kg
    //         $requiredQuantity = $recipe->quantity * $productQuantity;
            
    //         // Cek stok bahan baku di outlet ini
    //         $stock = RawMaterialStock::where('outlet_id', $outletId)
    //             ->where('raw_material_id', $recipe->raw_material_id)
    //             ->first();
            
    //         $currentStock = $stock ? floatval($stock->current_stock) : 0;
            
    //         // Debug log (bisa dihapus setelah testing)
    //         \Log::info('Stock Check', [
    //             'material' => $recipe->rawMaterial->name,
    //             'required' => $requiredQuantity,
    //             'available' => $currentStock,
    //             'unit' => $recipe->rawMaterial->unit
    //         ]);
            
    //         if ($currentStock < $requiredQuantity) {
    //             $insufficientMaterials[] = [
    //                 'name' => $recipe->rawMaterial->name,
    //                 'code' => $recipe->rawMaterial->code,
    //                 'required' => $requiredQuantity,
    //                 'available' => $currentStock,
    //                 'shortage' => $requiredQuantity - $currentStock,
    //                 'unit' => $recipe->rawMaterial->unit
    //             ];
    //         }
    //     }

    //     // Jika ada bahan baku yang kurang, throw exception
    //     if (!empty($insufficientMaterials)) {
    //         $errorMessage = "Stok bahan baku tidak mencukupi untuk produksi {$productQuantity} unit:\n\n";
    //         foreach ($insufficientMaterials as $material) {
    //             $errorMessage .= sprintf(
    //                 "• %s (%s)\n  Dibutuhkan: %s %s\n  Tersedia: %s %s\n  Kurang: %s %s\n\n",
    //                 $material['name'],
    //                 $material['code'],
    //                 number_format($material['required'], 2),
    //                 $material['unit'],
    //                 number_format($material['available'], 2),
    //                 $material['unit'],
    //                 number_format($material['shortage'], 2),
    //                 $material['unit']
    //             );
    //         }
    //         throw new \Exception($errorMessage);
    //     }

    //     // Kurangi stok bahan baku
    //     foreach ($recipes as $recipe) {
    //         $requiredQuantity = $recipe->quantity * $productQuantity;
            
    //         // Get or create stock
    //         $stock = RawMaterialStock::firstOrCreate(
    //             [
    //                 'outlet_id' => $outletId,
    //                 'raw_material_id' => $recipe->raw_material_id
    //             ],
    //             [
    //                 'current_stock' => 0,
    //                 'total_value' => 0
    //             ]
    //         );

    //         $stockBefore = floatval($stock->current_stock);
    //         $stockAfter = $stockBefore - $requiredQuantity;

    //         // Update stock
    //         $stock->update([
    //             'current_stock' => $stockAfter
    //         ]);

    //         // Create history
    //         RawMaterialStockHistory::create([
    //             'outlet_id' => $outletId,
    //             'raw_material_id' => $recipe->raw_material_id,
    //             'stock_before' => $stockBefore,
    //             'stock_after' => $stockAfter,
    //             'quantity_change' => -$requiredQuantity,
    //             'type' => 'production',
    //             'notes' => $notes ?? "Produksi {$productQuantity} unit produk",
    //             'user_id' => $userId,
    //             'product_id' => $productId
    //         ]);
    //     }

    //     return true;
    // }
    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        try {
            return $this->successResponse($product->load(['category', 'inventory']), 'Product retrieved successfully');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        try {
            $request->validate([
                'name' => 'required|string|max:255',
                'sku' => [
                    'required',
                    'string',
                    'max:255',
                    Rule::unique('products', 'sku')->ignore($product->id)->whereNull('deleted_at')
                ],
                'barcode' => [
                    'nullable',
                    'string',
                    'max:255',
                    Rule::unique('products', 'barcode')->ignore($product->id)->whereNull('deleted_at')
                ],
                'description' => 'nullable|string|max:255',
                'price' => 'required|numeric',
                'category_id' => ['required', TenantRule::exists('categories')],
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:10048',
                'is_active' => 'required|boolean',
                'outlet_ids' => 'required|array',
                'outlet_ids.*' => [TenantRule::exists('outlets')],
                'min_stock' => 'required|numeric',
                // Validasi untuk resep produk
                'recipes' => 'nullable|array',
                'recipes.*.id' => 'nullable|exists:product_recipes,id',
                'recipes.*.raw_material_id' => ['required_with:recipes', TenantRule::exists('raw_materials')],
                'recipes.*.quantity' => 'required_with:recipes|numeric|min:0.01',
                'recipes.*.notes' => 'nullable|string',
                'recipes.*.is_deleted' => 'nullable|boolean'
            ]);

            // Validasi manual untuk SKU dan barcode
            // if ($request->sku && Product::where('sku', $request->sku)->where('id', '!=', $product->id)->exists()) {
            //     throw ValidationException::withMessages([
            //         'sku' => 'SKU sudah digunakan oleh produk aktif'
            //     ]);
            // }

            // if ($request->barcode && Product::where('barcode', $request->barcode)->where('id', '!=', $product->id)->exists()) {
            //     throw ValidationException::withMessages([
            //         'barcode' => 'Barcode sudah digunakan oleh produk aktif'
            //     ]);
            // }

            // Validasi duplikat raw_material_id dalam request
            if ($request->has('recipes') && is_array($request->recipes)) {
                $rawMaterialIds = collect($request->recipes)
                    ->where('is_deleted', '!=', true)
                    ->pluck('raw_material_id')
                    ->filter();
                
                if ($rawMaterialIds->count() !== $rawMaterialIds->unique()->count()) {
                    throw ValidationException::withMessages([
                        'recipes' => 'Terdapat bahan baku yang duplikat dalam resep'
                    ]);
                }
            }

            DB::beginTransaction();
            
            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($product->image && Storage::disk('uploads')->exists($product->image)) {
                    Storage::disk('uploads')->delete($product->image);
                }
                $imagePath = $request->file('image')->store('products', 'uploads');
            } else {
                $imagePath = $product->image;
            }

            $product->update([
                'name' => $request->name,
                'sku' => $request->sku,
                'barcode' => $request->barcode,
                'description' => $request->description,
                'price' => $request->price,
                'category_id' => $request->category_id,
                'image' => $imagePath,
                'is_active' => $request->is_active,
                'unit' => $request->unit ?? $product->unit,
            ]);

            // Update inventory
            foreach ($request->outlet_ids as $outletId) {
                Inventory::updateOrCreate(
                    [
                        'product_id' => $product->id,
                        'outlet_id' => $outletId
                    ],
                    [
                        'quantity' => Inventory::where('product_id', $product->id)
                            ->where('outlet_id', $outletId)
                            ->value('quantity') ?? 0,
                        'min_stock' => $request->min_stock
                    ]
                );
            }

            // Hapus inventory yang tidak ada di outlet_ids
            Inventory::where('product_id', $product->id)
                ->whereNotIn('outlet_id', $request->outlet_ids)
                ->delete();

            // HANDLE RECIPE CHANGES dengan Stok Adjustment
            if ($request->has('recipes')) {
                $this->productService->handleRecipeChangesWithStockAdjustment(
                    $product,
                    $request->recipes,
                    $request->outlet_ids,
                    $request->user()->id
                );
            } elseif ($request->boolean('remove_recipes')) {
                ProductRecipe::where('product_id', $product->id)->delete();
            }

            DB::commit();

            // Load relations untuk response
            $product->load(['recipes.rawMaterial', 'inventory.outlet']);

            return $this->successResponse($product, 'Product updated successfully');
            
        } catch (\Throwable $th) {
            DB::rollBack();
            if ($th instanceof \Illuminate\Validation\ValidationException) {
                return $this->errorResponse($th->errors(), 'Validation failed', 422);
            }
            return $this->errorResponse($th->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        try {
            DB::beginTransaction();
            Inventory::where('product_id', $product->id)->delete();
            $product->delete();
            DB::commit();
            return $this->successResponse(null, 'Product deleted successfully');
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->errorResponse($th->getMessage());
        }
    }

   /**
     * Get product detail with all outlets for edit form
     */
    public function getProductDetail(Product $product)
    {
        try {
            $productData = $product->load([
                'category:id,name',
                'outlets:id,name',
                'inventory' => function($query) {
                    $query->select('id', 'product_id', 'outlet_id', 'quantity', 'min_stock');
                },
                'recipes.rawMaterial:id,name,unit',
            ]);

            // Ambil hanya outlet yang benar-benar memiliki produk ini
            $selectedOutletIds = $productData->outlets->pluck('id')->toArray();

            // Format response untuk frontend
            $response = [
                'id'          => $productData->id,
                'name'        => $productData->name,
                'sku'         => $productData->sku,
                'barcode'     => $productData->barcode,
                'description' => $productData->description,
                'price'       => $productData->price,
                'image'       => $productData->image,
                'image_url'   => $productData->image_url,
                'is_active'   => $productData->is_active,
                'unit'        => $productData->unit ?? 'pcs',
                'category'    => $productData->category,
                'outlets'     => $productData->outlets,
                'inventory'   => $productData->inventory,
                'outlet_ids'  => $selectedOutletIds,
                'quantity'    => $productData->inventory->first()->quantity  ?? 0,
                'min_stock'   => $productData->inventory->first()->min_stock ?? 0,
                'recipes'     => $productData->recipes->map(fn($r) => [
                    'id'              => $r->id,
                    'raw_material_id' => $r->raw_material_id,
                    'quantity'        => (float) $r->quantity,
                    'notes'           => $r->notes,
                    'raw_material'    => $r->rawMaterial ? [
                        'id'   => $r->rawMaterial->id,
                        'name' => $r->rawMaterial->name,
                        'unit' => $r->rawMaterial->unit,
                    ] : null,
                ]),
            ];

            Log::info('Product detail loaded', [
                'product_id' => $product->id,
                'selected_outlets' => $selectedOutletIds,
                'total_outlets_for_product' => count($selectedOutletIds)
            ]);

            return $this->successResponse($response, 'Product detail retrieved successfully');
        } catch (\Throwable $th) {
            Log::error('Error loading product detail', [
                'product_id' => $product->id,
                'error' => $th->getMessage()
            ]);
            return $this->errorResponse($th->getMessage());
        }
    }

    public function getOutletProducts(Request $request, $outletId)
    {
        try {
            $user      = $request->user();
            $outlet    = Outlet::findOrFail($outletId);
            $isCashier = strtolower($user->role) === 'kasir';
            $perPage   = max(1, (int) $request->query('per_page', 10));
            $search    = trim((string) $request->query('search', ''));

            $products = $outlet->products()
                ->with([
                    'category',
                    'outlets',
                    'inventoryHistory' => function ($query) {
                        $query->select('id', 'product_id', 'quantity_before', 'quantity_after', 'quantity_change', 'type')
                              ->latest()
                              ->limit(1);
                    },
                ])
                ->when($isCashier, fn($q) => $q->where('products.is_active', DB::raw('true')))
                ->when($search, function ($q) use ($search) {
                    $lower = strtolower($search);
                    $q->where(function ($inner) use ($lower) {
                        $inner->whereRaw('LOWER(products.name) LIKE ?', ["%{$lower}%"])
                              ->orWhereRaw('LOWER(products.sku) LIKE ?', ["%{$lower}%"])
                              ->orWhereRaw('LOWER(COALESCE(products.barcode,\'\')) LIKE ?', ["%{$lower}%"]);
                    });
                })
                ->paginate($perPage)
                ->through(function ($product) use ($outlet) {
                    return [
                        'id'          => $product->id,
                        'name'        => $product->name,
                        'sku'         => $product->sku,
                        'barcode'     => $product->barcode,
                        'description' => $product->description,
                        'price'       => $product->price,
                        'image_url'   => $product->image_url,
                        'is_active'   => $product->is_active,
                        'unit'        => $product->unit ?? 'pcs',
                        'category'    => [
                            'id'   => $product->category->id,
                            'name' => $product->category->name,
                        ],
                        'min_stock' => $product->pivot->min_stock ?? null,
                        'quantity'  => $product->pivot->quantity  ?? 0,
                        'outlets'   => $product->outlets
                            ->filter(fn($o) => $o->id === $outlet->id)
                            ->values()
                            ->map(fn($o) => [
                                'id'       => $o->id,
                                'name'     => $o->name,
                                'qris_url' => $o->qris_url,
                                'tax'      => $o->tax,
                            ]),
                        'inventory_history' => $product->inventoryHistory->map(fn($h) => [
                            'quantity_before' => $h->quantity_before,
                            'quantity_after'  => $h->quantity_after,
                            'quantity_change' => $h->quantity_change,
                            'type'            => $h->type,
                        ]),
                    ];
                });

            return $this->successResponse($products, 'Products retrieved successfully');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }
    
    public function getOutletProductsPOS(Request $request, $outletId)
    {
        try {
            $user = $request->user();
            $outlet = Outlet::with('cashRegisters')->findOrFail($outletId);

            $isCashier = strtolower($user->role) === 'kasir';

            $products = $outlet->products()
                ->with(['category', 'outlets'])
                ->when($isCashier, function ($query) {
                    $query->where('is_active', DB::raw('true'));
                })
                ->orderBy('name', 'asc')
                ->get()
                ->map(function ($product) use ($outlet) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'sku' => $product->sku,
                        'barcode' => $product->barcode,
                        'description' => $product->description,
                        'price' => $product->price,
                        'image' => asset('storage/' . $product->image),
                        'is_active' => $product->is_active,
                        'category' => [
                            'id' => $product->category->id,
                            'name' => $product->category->name,
                        ],
                        'min_stock' => $product->pivot->min_stock ?? null,
                        'quantity' => $product->pivot->quantity ?? 0,
                    ];
                });

            $outletData = [
                'id' => $outlet->id,
                'name' => $outlet->name,
                'address' => $outlet->address,
                'phone' => $outlet->phone,
                'email' => $outlet->email,
                'tax' => $outlet->tax,
                'qris_url' => $outlet->qris ? asset('storage/' . $outlet->qris) : null,
                'is_active' => $outlet->is_active,
            ];

            return $this->successResponse([
                'products' => $products,
                'outlet' => $outletData
            ], 'Products and outlet data retrieved successfully');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }

    public function findByBarcode(Request $request, $barcode)
    {
        try {

            $product = Product::with(['category', 'inventory'])
                ->where('barcode', $barcode)
                ->first();

            if (!$product) {
                return $this->errorResponse('Product not found', 404);
            }

            return $this->successResponse($product, 'Product found');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }
   
    public function posFindByBarcode(Request $request, $outletId, $barcode)
    {
        try {
            // Validasi barcode (opsional - bisa diaktifkan jika diperlukan)
            if (empty($barcode) || strlen($barcode) < 3) {
                return $this->errorResponse('Invalid barcode format', 400);
            }

            // Method 1: Menggunakan many-to-many dengan pivot table
            $product = Outlet::findOrFail($outletId)
                ->products()
                ->where('products.barcode', $barcode)
                ->where('products.is_active', DB::raw('true'))
                ->wherePivot('quantity', '>', 0)
                ->withPivot('quantity')
                ->with(['category'])
                ->first();

            // Jika Method 1 tidak berhasil, coba Method 2
            // if (!$product) {
            //     $product = Product::where('barcode', $barcode)
            //         ->where('is_active', true)
            //         ->whereHas('outlets', function($query) use ($outletId) {
            //             $query->where('outlets.id', $outletId)
            //                 ->where('outlet_product.quantity', '>', 0);
            //         })
            //         ->with(['category', 'outlets' => function($query) use ($outletId) {
            //             $query->where('outlets.id', $outletId);
            //         }])
            //         ->first();
            // }

            if (!$product) {
                // Log untuk debugging
                Log::warning('Product not found or out of stock', [
                    'barcode' => $barcode,
                    'outlet_id' => $outletId,
                    'user_id' => auth()->id()
                ]);
                
                return $this->errorResponse('Product not found or out of stock', 404);
            }

            // Ambil quantity dari pivot table
            $stock = 0;
            if ($product->pivot) {
                // Dari Method 1
                $stock = $product->pivot->quantity;
            } elseif ($product->outlets && $product->outlets->count() > 0) {
                // Dari Method 2
                $stock = $product->outlets->first()->pivot->quantity;
            }

            // Validasi stock
            if ($stock <= 0) {
                return $this->errorResponse('Product is out of stock', 404);
            }

            // Log sukses
            Log::info('Barcode scanned successfully', [
                'barcode' => $barcode,
                'product_id' => $product->id,
                'outlet_id' => $outletId,
                'stock' => $stock,
                'user_id' => auth()->id()
            ]);

            return $this->successResponse([
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'barcode' => $product->barcode,
                'stock' => $stock,
                'min_stock' => $product->min_stock,
                'is_active' => $product->is_active,
                'category' => $product->category ? $product->category->name : 'Uncategorized',
                'image_url' => $product->image_url ? asset('storage/'.$product->image_url) : null,
                'inventory' => [
                    'quantity' => $stock
                ]
            ], 'Product found');

        } catch (ModelNotFoundException $e) {
            Log::error('Outlet not found', [
                'outlet_id' => $outletId,
                'error' => $e->getMessage()
            ]);
            return $this->errorResponse('Outlet not found', 404);
        } catch (\Exception $e) {
            Log::error('Server error in posFindByBarcode', [
                'barcode' => $barcode,
                'outlet_id' => $outletId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return $this->errorResponse('Server error occurred', 500);
        }
    }

    public function generateBarcode()
    {
        try {
            $barcode = $this->generateUniqueBarcode();
            return $this->successResponse(['barcode' => $barcode], 'Barcode generated');
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }

    /**
     * Helper function to generate unique barcode
     */
    private function generateUniqueBarcode()
    {
        do {
            $barcode = rand(100000000, 999999999); // EAN-13 style
        } while (Product::where('barcode', $barcode)->exists());

        return $barcode;
    }

    public function generateBarcodeImage($code)
    {
        try {
            $barcode = new DNS1D();
            $barcode->setStorPath(public_path('barcodes'));

            $barcodeDir = public_path('barcodes');
            if (!File::exists($barcodeDir)) {
                File::makeDirectory($barcodeDir, 0755, true);
            }

            $barcodeImage = $barcode->getBarcodePNG($code, 'C39');
            $filePath = public_path("barcodes/{$code}.png");
            File::put($filePath, base64_decode($barcodeImage));
            
            return response()->json([
                'status' => true,
                'message' => 'Barcode image generated successfully',
                'image_url' => asset("barcodes/{$code}.png")
            ]);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage());
        }
    }

    private function updateProductCost($productId)
    {
        $product = Product::find($productId);
        
        if (!$product) {
            return;
        }

        // Hitung total cost dari semua recipe
        $totalCost = ProductRecipe::where('product_id', $productId)
            ->with('rawMaterial')
            ->get()
            ->sum(function ($recipe) {
                return $recipe->quantity * $recipe->rawMaterial->cost_per_unit;
            });

        // Update product cost (jika ada field cost di products table)
        // Uncomment jika table products punya field 'cost'
        // $product->update(['cost' => $totalCost]);
    }
}