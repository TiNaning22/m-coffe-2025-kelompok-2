<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\RawMaterialPurchase;
use App\Models\RawMaterialPurchaseItem;
use App\Models\RawMaterialStock;
use App\Models\RawMaterialStockHistory;
use App\Support\TenantRule;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;

class RawMaterialPurchaseController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/material-purchase
     *
     * Query params:
     *   outlet_id  — filter per outlet
     *   search     — cari purchase_number atau notes
     *   date_from  — filter tanggal dari (Y-m-d)
     *   date_to    — filter tanggal sampai (Y-m-d)
     *   sort_dir   — asc | desc  (default: desc)
     *   per_page   — 1–100       (default: 10)
     *   page       — nomor halaman
     */
    public function index(Request $request)
    {
        try {
            $perPage  = max(1, min(100, (int) $request->query('per_page', 10)));
            $search   = trim((string) $request->query('search', ''));
            $outletId = $request->query('outlet_id');
            $dateFrom = $request->query('date_from');
            $dateTo   = $request->query('date_to');
            $sortDir  = $request->query('sort_dir') === 'asc' ? 'asc' : 'desc';

            $paginator = RawMaterialPurchase::query()
                ->with(['outlet:id,name', 'createdBy:id,name'])
                ->withCount('items')
                ->when($outletId, fn($q) => $q->where('outlet_id', $outletId))
                ->when($search, function ($q) use ($search) {
                    $lower = strtolower($search);
                    $q->where(function ($inner) use ($lower) {
                        $inner->whereRaw('LOWER(purchase_number) LIKE ?', ["%{$lower}%"])
                              ->orWhereRaw('LOWER(notes) LIKE ?', ["%{$lower}%"]);
                    });
                })
                ->when($dateFrom, fn($q) => $q->whereDate('purchase_date', '>=', $dateFrom))
                ->when($dateTo,   fn($q) => $q->whereDate('purchase_date', '<=', $dateTo))
                ->orderBy('purchase_date', $sortDir)
                ->orderBy('id', $sortDir)
                ->paginate($perPage);

            $paginator->getCollection()->transform(fn($p) => [
                'id'              => $p->id,
                'purchase_number' => $p->purchase_number,
                'outlet'          => $p->outlet ? ['id' => $p->outlet->id, 'name' => $p->outlet->name] : null,
                'purchase_date'   => $p->purchase_date,
                'total_amount'    => (float) $p->total_amount,
                'notes'           => $p->notes,
                'items_count'     => $p->items_count,
                'created_by'      => $p->createdBy
                    ? ['id' => $p->createdBy->id, 'name' => $p->createdBy->name]
                    : null,
                'created_at'      => $p->created_at,
            ]);

            return $this->successResponse($paginator, 'Pembelian bahan baku berhasil dimuat.');

        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * GET /api/material-purchase/{id}
     */
    public function show($id)
    {
        try {
            $purchase = RawMaterialPurchase::with([
                'outlet:id,name',
                'createdBy:id,name',
                'items.rawMaterial:id,name,unit,cost_per_unit',
            ])->findOrFail($id);

            return $this->successResponse($purchase, 'Detail pembelian berhasil dimuat.');

        } catch (ModelNotFoundException) {
            return $this->errorResponse("Pembelian dengan ID {$id} tidak ditemukan.", null, 404);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * POST /api/material-purchase
     *
     * Body:
     *   outlet_id      — required
     *   purchase_date  — required (Y-m-d)
     *   notes          — optional
     *   items[]        — required array
     *     .raw_material_id — required
     *     .quantity        — required, min: 0.01
     *     .unit_cost       — required, min: 0
     *
     * `created_by` diambil dari sesi auth, bukan dari request klien.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'outlet_id'               => ['required', TenantRule::exists('outlets')],
                'purchase_date'           => 'required|date',
                'notes'                   => 'nullable|string|max:500',
                'items'                   => 'required|array|min:1',
                'items.*.raw_material_id' => ['required', TenantRule::exists('raw_materials')],
                'items.*.quantity'        => 'required|numeric|min:0.01',
                'items.*.unit_cost'       => 'required|numeric|min:0',
            ]);

            $userId = auth()->id();

            DB::beginTransaction();

            // Generate nomor pembelian unik per hari
            $date  = date('Ymd');
            $count = RawMaterialPurchase::whereDate('created_at', today())->count();
            $purchaseNumber = 'RMP-' . $date . '-' . sprintf('%04d', $count + 1);

            while (RawMaterialPurchase::where('purchase_number', $purchaseNumber)->exists()) {
                $count++;
                $purchaseNumber = 'RMP-' . $date . '-' . sprintf('%04d', $count + 1);
            }

            $purchase = RawMaterialPurchase::create([
                'purchase_number' => $purchaseNumber,
                'outlet_id'       => $validated['outlet_id'],
                'purchase_date'   => $validated['purchase_date'],
                'total_amount'    => 0,
                'notes'           => $validated['notes'] ?? null,
                'created_by'      => $userId,
            ]);

            $totalAmount = 0;

            foreach ($validated['items'] as $item) {
                $itemTotal    = $item['quantity'] * $item['unit_cost'];
                $totalAmount += $itemTotal;

                RawMaterialPurchaseItem::create([
                    'purchase_id'     => $purchase->id,
                    'raw_material_id' => $item['raw_material_id'],
                    'quantity'        => $item['quantity'],
                    'unit_cost'       => $item['unit_cost'],
                    'total_cost'      => $itemTotal,
                ]);

                $this->updateStock(
                    $item['raw_material_id'],
                    $validated['outlet_id'],
                    $item['quantity'],
                    'in',
                    "Pembelian #{$purchaseNumber}",
                    $item['unit_cost'],
                    $userId
                );
            }

            $purchase->update(['total_amount' => $totalAmount]);

            DB::commit();

            return $this->successResponse(
                $purchase->load([
                    'outlet:id,name',
                    'createdBy:id,name',
                    'items.rawMaterial:id,name,unit',
                ]),
                'Pembelian bahan baku berhasil disimpan.',
                201
            );

        } catch (ValidationException $e) {
            DB::rollBack();
            return $this->errorResponse('Validasi gagal.', $e->errors(), 422);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * PUT /api/material-purchase/{id}
     *
     * Hanya mendukung update notes dan purchase_date.
     * Perubahan items memerlukan delete + create baru untuk menjaga integritas AVCO.
     */
    public function update(Request $request, $id)
    {
        try {
            $purchase = RawMaterialPurchase::findOrFail($id);

            $validated = $request->validate([
                'purchase_date' => 'sometimes|required|date',
                'notes'         => 'nullable|string|max:500',
            ]);

            $purchase->update($validated);

            return $this->successResponse(
                $purchase->fresh(['outlet:id,name', 'createdBy:id,name', 'items.rawMaterial:id,name,unit']),
                'Pembelian berhasil diperbarui.'
            );

        } catch (ModelNotFoundException) {
            return $this->errorResponse("Pembelian dengan ID {$id} tidak ditemukan.", null, 404);
        } catch (ValidationException $e) {
            return $this->errorResponse('Validasi gagal.', $e->errors(), 422);
        } catch (\Throwable $th) {
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * DELETE /api/material-purchase/{id}
     *
     * Membalik semua perubahan stok sebelum menghapus.
     * Item pembelian di-hard-delete (bukan soft delete) karena tidak pakai SoftDeletes.
     * History stok reversal tetap dicatat untuk keperluan audit.
     */
    public function destroy($id)
    {
        try {
            $purchase = RawMaterialPurchase::with('items')->findOrFail($id);
            $userId   = auth()->id();

            DB::beginTransaction();

            foreach ($purchase->items as $item) {
                $this->updateStock(
                    $item->raw_material_id,
                    $purchase->outlet_id,
                    $item->quantity,
                    'out',
                    "Pembatalan Pembelian #{$purchase->purchase_number}",
                    null,
                    $userId
                );
            }

            $purchase->items()->delete();
            $purchase->delete();

            DB::commit();

            return $this->successResponse(null, 'Pembelian berhasil dihapus dan stok telah dikembalikan.');

        } catch (ModelNotFoundException) {
            return $this->errorResponse("Pembelian dengan ID {$id} tidak ditemukan.", null, 404);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->errorResponse($th->getMessage(), null, 500);
        }
    }

    /**
     * Update stok raw material di outlet.
     *
     * type 'in'  → tambah stok, perbarui AVCO (cost_per_unit) dengan weighted average.
     * type 'out' → kurangi stok, kurangi nilai proporsional (tidak ubah AVCO).
     *
     * History hanya dicatat bila $userId disediakan.
     */
    private function updateStock(
        int $rawMaterialId,
        int $outletId,
        float $quantity,
        string $type = 'in',
        ?string $reference = null,
        ?float $unitCost = null,
        ?int $userId = null
    ): void {
        $rawMaterial = RawMaterial::findOrFail($rawMaterialId);

        $stock = RawMaterialStock::firstOrCreate(
            ['raw_material_id' => $rawMaterialId, 'outlet_id' => $outletId],
            ['current_stock' => 0, 'total_value' => 0]
        );

        $stockBefore = (float) $stock->current_stock;
        $valueBefore = (float) $stock->total_value;

        if ($type === 'in') {
            $actualUnitCost = $unitCost ?? (float) ($rawMaterial->cost_per_unit ?? 0);
            $addedValue     = $quantity * $actualUnitCost;
            $newStock       = $stockBefore + $quantity;
            $newTotalValue  = $valueBefore + $addedValue;

            $stock->update([
                'current_stock' => $newStock,
                'total_value'   => $newTotalValue,
            ]);

            // Perbarui weighted average cost_per_unit pada master bahan baku (AVCO)
            if ($newStock > 0) {
                $rawMaterial->update([
                    'cost_per_unit' => round($newTotalValue / $newStock, 2),
                ]);
            }
        } else {
            $valuePerUnit  = $stockBefore > 0 ? $valueBefore / $stockBefore : 0;
            $reducedValue  = $quantity * $valuePerUnit;
            $newStock      = max(0, $stockBefore - $quantity);
            $newTotalValue = max(0, $valueBefore - $reducedValue);

            $stock->update([
                'current_stock' => $newStock,
                'total_value'   => $newTotalValue,
            ]);
        }

        if ($userId !== null) {
            RawMaterialStockHistory::create([
                'outlet_id'       => $outletId,
                'raw_material_id' => $rawMaterialId,
                'stock_before'    => $stockBefore,
                'stock_after'     => $newStock,
                'quantity_change' => $type === 'in' ? $quantity : -$quantity,
                'type'            => $type === 'in' ? 'purchase' : 'adjustment',
                'notes'           => $reference,
                'user_id'         => $userId,
            ]);
        }
    }
}
