<?php

namespace App\Http\Controllers;

use App\Services\MLService;
use App\Support\TenantRule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Inertia\Response as InertiaResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use Illuminate\Support\Facades\Validator;

class MLAnalyticsController extends Controller
{
    private $mlService;

    public function __construct(MLService $mlService)
    {
        $this->mlService = $mlService;
    }

    public function favoriteMenu(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d'
        ]);

        $startTime = microtime(true);
        \Log::info('Calling ML Service...');
        
        $result = $this->mlService->getFavoriteMenu(
            $validated['start_date'],
            $validated['end_date']
        );
        
        $endTime = microtime(true);
        $executionTime = round($endTime - $startTime, 2);
        \Log::info("ML Service responded in {$executionTime} seconds");

        return response()->json($result);
    }

    public function purchasePattern(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date_format:Y-m-d',
            'end_date' => 'required|date_format:Y-m-d'
        ]);

        $result = $this->mlService->getPurchasePattern(
            $validated['start_date'],
            $validated['end_date']
        );

        return response()->json($result);
    }

    public function salesForecast(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'nullable|exists:products,id',
            'forecast_days' => 'nullable|integer|min:1|max:365'
        ]);

        $result = $this->mlService->getSalesForecast(
            $validated['product_id'] ??  null,
            $validated['forecast_days'] ?? 30
        );

        return response()->json($result);
    }


    //get recommendations for POS
    public function getRecommendations(Request $request): JsonResponse
    {
        try {
            // Validasi input
            $validator = Validator::make($request->all(), [
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => ['required', 'integer', TenantRule::exists('products')],
                'limit' => 'nullable|integer|min:1|max:10'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productIds = $request->input('product_ids');
            $limit = $request->input('limit', 5);

            // Call ML Service
            $result = $this->mlService->getRecommendations($productIds, $limit);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal mendapatkan rekomendasi',
                    'recommendations' => []
                ], 200);
            }

            // Format response untuk POS
            $recommendations = collect($result['recommendations'])->map(function ($item) {
                return [
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'confidence' => $item['confidence'], // dalam persen
                    'lift' => $item['lift'],
                    'reason' => $item['reason'],
                    // 'badge' => $this->getBadge($item['confidence'], $item['lift'])
                ];
            })->toArray();

            return response()->json([
                'success' => true,
                'message' => $result['message'],
                'recommendations' => $recommendations,
                'meta' => [
                    'cart_size' => count($productIds),
                    'recommendations_found' => count($recommendations)
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('POS Recommendations Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem',
                'recommendations' => []
            ], 500);
        }
    }

    /**
     * Get recommendations with product details
     * 
     * Endpoint: POST /api/pos/recommendations/detailed
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getDetailedRecommendationsOld(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => ['required', 'integer', TenantRule::exists('products')],
                'limit' => 'nullable|integer|min:1|max:10'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productIds = $request->input('product_ids');
            $limit = $request->input('limit', 5);

            // Get recommendations from ML
            $result = $this->mlService->getRecommendations($productIds, $limit);

            Log::info('ML Result', [
                'success' => $result['success'],
                'recommendations_count' => count($result['recommendations'] ?? []),
                'recommendations' => $result['recommendations'] ?? []
            ]);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal mendapatkan rekomendasi',
                    'recommendations' => []
                ], 200);
            }

            // Enrich with product details from database
            $recommendedIds = collect($result['recommendations'])->pluck('product_id')->toArray();

            // Setelah query database
            // Log::info('Products Found', [
            //     'recommended_ids' => $recommendedIds,
            //     'products_found' => $products->count(),
            //     'product_ids' => $products->pluck('id')->toArray()
            // ]);
            
            $products = \App\Models\Product::with(['category'])
                ->whereIn('id', $recommendedIds)
                ->where('is_active', DB::raw('true'))
                ->get()
                ->keyBy('id');

            $detailedRecommendations = collect($result['recommendations'])->map(function ($item) use ($products) {
                $product = $products->get($item['product_id']);
                
                if (!$product) {
                    Log::warning('Product not found in database', [
                        'product_id' => $item['product_id']
                    ]);
                    return null;
                }

                return [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'category' => $product->category->name ?? 'Uncategorized',
                    'price' => (float) $product->price,
                    'formatted_price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
                    'image_url' => $product->image_url,
                    'stock' => $product->quantity,
                    'is_available' => $product->stock > 0,
                    'ml_metrics' => [
                        'confidence' => $item['confidence'],
                        'lift' => $item['lift'],
                        'support' => $item['support'] ?? null,
                        'reason' => $item['reason']
                    ],
                    // 'badge' => $this->getBadge($item['confidence'], $item['lift'])
                ];
            })->filter()->values()->toArray();

            return response()->json([
                'success' => true,
                'message' => 'Rekomendasi berhasil diambil',
                'recommendations' => $detailedRecommendations,
                'meta' => [
                    'cart_size' => count($productIds),
                    'recommendations_found' => count($detailedRecommendations),
                    'ml_model' => 'Market Basket Analysis (Apriori)'
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Detailed Recommendations Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem',
                'recommendations' => []
            ], 500);
        }
    }

    public function getDetailedRecommendations(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => ['required', 'integer', TenantRule::exists('products')],
                'limit' => 'nullable|integer|min:1|max:10',
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')] // ✅ TAMBAH outlet_id
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validasi gagal',
                    'errors' => $validator->errors()
                ], 422);
            }

            $productIds = $request->input('product_ids');
            $limit = $request->input('limit', 5);
            $outletId = $request->input('outlet_id'); // ✅ GET outlet_id

            // Get recommendations from ML
            $result = $this->mlService->getRecommendations($productIds, $limit);

            Log::info('ML Result', [
                'success' => $result['success'],
                'recommendations_count' => count($result['recommendations'] ?? []),
                'recommendations' => $result['recommendations'] ?? []
            ]);

            if (!$result['success']) {
                return response()->json([
                    'success' => false,
                    'message' => $result['message'] ?? 'Gagal mendapatkan rekomendasi',
                    'recommendations' => []
                ], 200);
            }

            // Enrich with product details from database
            $recommendedIds = collect($result['recommendations'])->pluck('product_id')->toArray();
            
            $outlet = \App\Models\Outlet::findOrFail($outletId);
            
            $products = $outlet->products()
                ->with(['category'])
                ->whereIn('products.id', $recommendedIds)
                ->where('products.is_active', DB::raw('true'))
                ->get()
                ->keyBy('id');

            Log::info('Products Found', [
                'outlet_id' => $outletId,
                'recommended_ids' => $recommendedIds,
                'products_found' => $products->count(),
                'product_ids' => $products->pluck('id')->toArray()
            ]);

            $detailedRecommendations = collect($result['recommendations'])->map(function ($item) use ($products) {
                $product = $products->get($item['product_id']);
                
                if (!$product) {
                    Log::warning('Product not found in outlet', [
                        'product_id' => $item['product_id']
                    ]);
                    return null;
                }

                $quantity = $product->pivot->quantity ?? 0;
                $isAvailable = $quantity > 0;

                return [
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'category' => $product->category->name ?? 'Uncategorized',
                    'price' => (float) $product->price,
                    'formatted_price' => 'Rp ' . number_format($product->price, 0, ',', '.'),
                    'image_url' => $product->image ? asset('storage/' . $product->image) : null,
                    'stock' => $quantity,
                    'is_available' => $isAvailable,
                    'ml_metrics' => [
                        'confidence' => $item['confidence'],
                        'lift' => $item['lift'],
                        'support' => $item['support'] ?? null,
                        'reason' => $item['reason']
                    ],
                    // 'badge' => $this->getBadge($item['confidence'], $item['lift'])
                ];
            })->filter()->values()->toArray();

            return response()->json([
                'success' => true,
                'message' => 'Rekomendasi berhasil diambil',
                'recommendations' => $detailedRecommendations,
                'meta' => [
                    'outlet_id' => $outletId,
                    'cart_size' => count($productIds),
                    'recommendations_found' => count($detailedRecommendations),
                    'ml_model' => 'Market Basket Analysis (Apriori)'
                ]
            ], 200);

        } catch (\Exception $e) {
            Log::error('Detailed Recommendations Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem',
                'recommendations' => []
            ], 500);
        }
    }

    /**
     * Quick check if recommendations available
     * 
     * Endpoint: POST /api/pos/recommendations/check
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function checkRecommendations(Request $request): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'product_ids' => 'required|array|min:1',
                'product_ids.*' => 'required|integer'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'has_recommendations' => false
                ], 422);
            }

            $productIds = $request->input('product_ids');
            $result = $this->mlService->getRecommendations($productIds, 1);

            return response()->json([
                'success' => true,
                'has_recommendations' => $result['success'] && count($result['recommendations']) > 0,
                'count' => count($result['recommendations'] ?? [])
            ], 200);

        } catch (\Exception $e) {
            Log::error('Check Recommendations Error', [
                'error' => $e->getMessage()
            ]);

            return response()->json([
                'success' => false,
                'has_recommendations' => false
            ], 500);
        }
    }

       /**
     * Tampilkan halaman MBA Dashboard
     * 
     * GET /dashboard/mba
     */
    public function index(Request $request): InertiaResponse
    {
        // Default 30 hari terakhir
        $startDate = $request->input('start_date', now()->subDays(30)->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        
        $result = $this->mlService->getDashboardSummary($startDate, $endDate);
        
        if (!$result['success']) {
            return Inertia::render('Dashboard/MBA/Index', [
                'error' => $result['message'],
                'data' => null
            ]);
        }
        
        $data = $result['data'];
        
        // Transform data untuk chart/visualization
        $bundlingChart = $this->prepareBundlingChart($data['bundling_opportunities'] ?? []);
        $peakHoursChart = $this->preparePeakHoursChart($data['peak_hours'] ?? []);
        
        return Inertia::render('Dashboard/MBA/Index', [
            'period' => $data['period'],
            'statistics' => $data['statistics'],
            'bundlingOpportunities' => $data['bundling_opportunities'],
            'topCombinations' => $data['top_combinations'],
            'peakHours' => $data['peak_hours'],
            'insights' => $data['insights'],
            'charts' => [
                'bundling' => $bundlingChart,
                'peakHours' => $peakHoursChart
            ]
        ]);
    }
    
    /**
     * API endpoint untuk AJAX request
     * 
     * GET /api/dashboard/mba
     */
    public function getData(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date|date_format:Y-m-d',
            'end_date' => 'nullable|date|date_format:Y-m-d|after_or_equal:start_date'
        ]);
        
        $result = $this->mlService->getDashboardSummary(
            $validated['start_date'] ?? null,
            $validated['end_date'] ?? null
        );
        
        return response()->json($result);
    }
    
    /**
     * Export MBA data ke Excel/CSV
     */
    public function export(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date',
            'format' => 'in:xlsx,csv'
        ]);
        
        $result = $this->mlService->getDashboardSummary(
            $validated['start_date'] ?? null,
            $validated['end_date'] ?? null
        );
        
        if (!$result['success']) {
            return back()->with('error', 'Failed to export data');
        }
        
        // Gunakan Laravel Excel untuk export
        // return Excel::download(new MBAExport($result['data']), 'mba-analysis.xlsx');
        
        return response()->json(['message' => 'Export feature coming soon']);
    }
    
    /**
     * Helper: Prepare data untuk bundling chart
     */
    private function prepareBundlingChart(array $bundlingOpportunities): array
    {
        return [
            'labels' => array_map(function ($item) {
                return $item['product_1'] . ' + ' . $item['product_2'];
            }, array_slice($bundlingOpportunities, 0, 10)),
            'datasets' => [
                [
                    'label' => 'Confidence (%)',
                    'data' => array_column(array_slice($bundlingOpportunities, 0, 10), 'confidence'),
                    'backgroundColor' => 'rgba(54, 162, 235, 0.5)'
                ],
                [
                    'label' => 'Lift',
                    'data' => array_column(array_slice($bundlingOpportunities, 0, 10), 'lift'),
                    'backgroundColor' => 'rgba(255, 99, 132, 0.5)'
                ]
            ]
        ];
    }
    
    /**
     * Helper: Prepare data untuk peak hours chart
     */
    private function preparePeakHoursChart(array $peakHours): array
    {
        return [
            'labels' => array_column($peakHours, 'time_range'),
            'datasets' => [
                [
                    'label' => 'Transaksi',
                    'data' => array_column($peakHours, 'transaction_count'),
                    'backgroundColor' => 'rgba(75, 192, 192, 0.5)'
                ]
            ]
        ];
    }


}