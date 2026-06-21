<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class RawMaterialController extends Controller
{
    use ApiResponse;

    // Satu sumber kebenaran untuk daftar unit yang valid
    private const VALID_UNITS = [
        'gram', 'kilogram', 'milliliter', 'liter',
        'piece', 'sachet', 'pack', 'botol', 'kaleng',
    ];

    /**
     * GET /api/raw-material
     *
     * Query params:
     *   search    — cari nama/kode (case-insensitive, partial match)
     *   is_active — "1" | "0"  (kosong = semua)
     *   sort_by   — name | code | created_at   (default: name)
     *   sort_dir  — asc | desc                 (default: asc)
     *   per_page  — 1–100                      (default: 10)
     *   page      — nomor halaman              (default: 1)
     */
    public function index(Request $request)
    {
        try {
            $perPage = max(1, min(100, (int) $request->query('per_page', 10)));
            $search  = trim((string) $request->query('search', ''));
            $sortBy  = in_array($request->query('sort_by'), ['name', 'code', 'created_at'])
                        ? $request->query('sort_by')
                        : 'name';
            $sortDir = $request->query('sort_dir') === 'desc' ? 'desc' : 'asc';

            // Scope stok ke outlet tertentu bila disediakan, agar is_low_stock akurat per outlet
            $outletId = $request->query('outlet_id');

            $stockSum = $outletId
                ? ['stocks' => fn($q) => $q->where('outlet_id', $outletId)]
                : 'stocks';

            $paginator = RawMaterial::query()
                ->withCount('productRecipes')
                ->withSum($stockSum, 'current_stock')
                ->when($search, function ($q) use ($search) {
                    $lower = strtolower($search);
                    $q->where(function ($inner) use ($lower) {
                        $inner->whereRaw('LOWER(name) LIKE ?', ["%{$lower}%"])
                              ->orWhereRaw('LOWER(code) LIKE ?', ["%{$lower}%"]);
                    });
                })
                ->when($request->query('is_active') !== null, function ($q) use ($request) {
                    $q->where('is_active', filter_var($request->query('is_active'), FILTER_VALIDATE_BOOLEAN));
                })
                ->orderBy($sortBy, $sortDir)
                ->paginate($perPage);

            $paginator->getCollection()->transform(fn($m) => [
                'id'            => $m->id,
                'name'          => $m->name,
                'code'          => $m->code,
                'unit'          => $m->unit,
                'cost_per_unit' => (float) $m->cost_per_unit,
                'min_stock'     => (float) $m->min_stock,
                'total_stock'   => (float) ($m->stocks_sum_current_stock ?? 0),
                'is_low_stock'  => (float) ($m->stocks_sum_current_stock ?? 0) < (float) $m->min_stock,
                'recipe_count'  => $m->product_recipes_count,
                'description'   => $m->description,
                'is_active'     => $m->is_active,
                'created_at'    => $m->created_at,
                'updated_at'    => $m->updated_at,
            ]);

            return $this->successResponse($paginator, 'Raw materials retrieved successfully');

        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * GET /api/raw-material/{id}
     */
    public function show($id)
    {
        try {
            $rawMaterial = RawMaterial::with([
                'stocks.outlet:id,name',
                'productRecipes.product:id,name',
            ])->findOrFail($id);

            return $this->successResponse($rawMaterial, 'Raw material retrieved successfully');

        } catch (ModelNotFoundException) {
            return $this->errorResponse("Bahan baku dengan ID {$id} tidak ditemukan.", null, 404);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * POST /api/raw-material
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name'          => 'required|string|max:255',
                'code'          => 'required|string|max:50|unique:raw_materials,code',
                'unit'          => ['required', Rule::in(self::VALID_UNITS)],
                'cost_per_unit' => 'nullable|numeric|min:0',
                'min_stock'     => 'required|numeric|min:0',
                'description'   => 'nullable|string|max:1000',
                'is_active'     => 'boolean',
            ]);

            $rawMaterial = RawMaterial::create($validated);

            return $this->successResponse($rawMaterial, 'Bahan baku berhasil ditambahkan.', 201);

        } catch (ValidationException $e) {
            return $this->errorResponse('Validasi gagal.', $e->errors(), 422);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * PUT /api/raw-material/{id}
     */
    public function update(Request $request, $id)
    {
        try {
            $rawMaterial = RawMaterial::findOrFail($id);

            $validated = $request->validate([
                'name'          => 'sometimes|required|string|max:255',
                'code'          => ['sometimes', 'required', 'string', 'max:50',
                                    Rule::unique('raw_materials', 'code')->ignore($rawMaterial->id)],
                'unit'          => ['sometimes', 'required', Rule::in(self::VALID_UNITS)],
                'cost_per_unit' => 'sometimes|nullable|numeric|min:0',
                'min_stock'     => 'sometimes|required|numeric|min:0',
                'description'   => 'nullable|string|max:1000',
                'is_active'     => 'sometimes|boolean',
            ]);

            $rawMaterial->update($validated);

            return $this->successResponse($rawMaterial->fresh(), 'Bahan baku berhasil diperbarui.');

        } catch (ModelNotFoundException) {
            return $this->errorResponse("Bahan baku dengan ID {$id} tidak ditemukan.", null, 404);
        } catch (ValidationException $e) {
            return $this->errorResponse('Validasi gagal.', $e->errors(), 422);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * DELETE /api/raw-material/{id}  (alias lama: /api/material-delete/{id})
     */
    public function destroy($id)
    {
        try {
            $rawMaterial = RawMaterial::withCount('productRecipes')
                ->withSum('stocks', 'current_stock')
                ->findOrFail($id);

            if ($rawMaterial->product_recipes_count > 0) {
                return $this->errorResponse(
                    'Bahan baku tidak dapat dihapus karena masih digunakan di resep produk.',
                    ['recipe_count' => $rawMaterial->product_recipes_count],
                    409
                );
            }

            $totalStock = (float) ($rawMaterial->stocks_sum_current_stock ?? 0);
            if ($totalStock > 0) {
                return $this->errorResponse(
                    'Bahan baku tidak dapat dihapus karena masih memiliki stok aktif.',
                    ['total_stock' => $totalStock, 'unit' => $rawMaterial->unit],
                    409
                );
            }

            $rawMaterial->delete();

            return $this->successResponse(null, 'Bahan baku berhasil dihapus.');

        } catch (ModelNotFoundException) {
            return $this->errorResponse("Bahan baku dengan ID {$id} tidak ditemukan.", null, 404);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }
}
