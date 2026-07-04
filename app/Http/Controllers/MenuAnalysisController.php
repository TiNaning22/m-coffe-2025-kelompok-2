<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Services\MenuAnalysisService;
use App\Support\TenantRule;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class MenuAnalysisController extends Controller
{
    protected $menuAnalysisService;

    public function __construct(MenuAnalysisService $menuAnalysisService)
    {
        $this->menuAnalysisService = $menuAnalysisService;
    }

    /**
     * GET /api/analysis/favorite-menus
     * 
     * Mendapatkan analisis menu favorit
     * 
     * Query Parameters:
     * - outlet_id (required): ID outlet
     * - days (optional, default: 30): Periode analisis dalam hari
     * - limit (optional, default: 10): Jumlah menu yang ditampilkan
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getFavoriteMenusOld(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365',
                'limit' => 'nullable|integer|min:1|max:50'
            ]);

            $result = $this->menuAnalysisService->getFavoriteMenus(
                $validated['outlet_id'],
                $validated['days'] ?? 30,
                $validated['limit'] ?? 10
            );

            return response()->json([
                'success' => true,
                'message' => 'Data menu favorit berhasil diambil',
                'data' => $result
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting favorite menus: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data menu favorit',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
    
    public function getFavoriteMenus(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365',
                'limit' => 'nullable|integer|min:1|max:50'
            ]);

            $result = $this->menuAnalysisService->getFavoriteMenus(
                $validated['outlet_id'],
                $validated['days'] ?? 30,
                $validated['limit'] ?? 10
            );

            return response()->json([
                'success' => true,
                'message' => 'Data menu favorit berhasil diambil',
                'data' => $result
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting favorite menus: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data menu favorit',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * GET /api/analysis/market-basket
     * 
     * Mendapatkan analisis pola pembelian (market basket analysis)
     * 
     * Query Parameters:
     * - outlet_id (required): ID outlet
     * - days (optional, default: 30): Periode analisis dalam hari
     * - min_support (optional, default: 0.01): Minimum support threshold (0-1)
     * - min_confidence (optional, default: 0.3): Minimum confidence threshold (0-1)
     * - limit (optional, default: 20): Jumlah asosiasi yang ditampilkan
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getMarketBasketAnalysis(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365',
                'min_support' => 'nullable|numeric|min:0|max:1',
                'min_confidence' => 'nullable|numeric|min:0|max:1',
                'limit' => 'nullable|integer|min:1|max:100'
            ]);

            $result = $this->menuAnalysisService->getMarketBasketAnalysis(
                $validated['outlet_id'],
                $validated['days'] ?? 30,
                $validated['min_support'] ?? 0.01,
                $validated['min_confidence'] ?? 0.3,
                $validated['limit'] ?? 20
            );

            return response()->json([
                'success' => true,
                'message' => 'Data market basket analysis berhasil diambil',
                'data' => $result
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting market basket analysis: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data market basket analysis',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * GET /api/analysis/menu-trends
     * 
     * Mendapatkan analisis trend menu (perbandingan periode)
     * 
     * Query Parameters:
     * - outlet_id (required): ID outlet
     * - days (optional, default: 30): Periode analisis dalam hari
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getMenuTrends(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365'
            ]);

            $result = $this->menuAnalysisService->getMenuTrends(
                $validated['outlet_id'],
                $validated['days'] ?? 30
            );

            return response()->json([
                'success' => true,
                'message' => 'Data trend menu berhasil diambil',
                'data' => $result
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting menu trends: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data trend menu',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * GET /api/analysis/bundle-recommendations
     * 
     * Mendapatkan rekomendasi bundle berdasarkan market basket analysis
     * dengan filtering untuk rekomendasi terbaik
     * 
     * Query Parameters:
     * - outlet_id (required): ID outlet
     * - days (optional, default: 30): Periode analisis dalam hari
     * - min_lift (optional, default: 1.5): Minimum lift untuk filter
     * - top (optional, default: 10): Jumlah top rekomendasi
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getBundleRecommendations(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365',
                'min_lift' => 'nullable|numeric|min:1',
                'top' => 'nullable|integer|min:1|max:20'
            ]);

            // Get market basket analysis with higher thresholds
            $result = $this->menuAnalysisService->getMarketBasketAnalysis(
                $validated['outlet_id'],
                $validated['days'] ?? 30,
                0.02, // Higher support
                0.4,  // Higher confidence
                50
            );

            // Filter for strong recommendations only
            $minLift = $validated['min_lift'] ?? 1.5;
            $recommendations = collect($result['associations'])
                ->filter(function ($assoc) use ($minLift) {
                    return $assoc['metrics']['lift'] >= $minLift 
                        && $assoc['metrics']['confidence_percentage'] >= 40;
                })
                ->sortByDesc('metrics.lift')
                ->take($validated['top'] ?? 10)
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Rekomendasi bundle berhasil diambil',
                'data' => [
                    'period' => $result['period'],
                    'total_transactions' => $result['total_transactions'],
                    'filter_applied' => [
                        'min_lift' => $minLift,
                        'min_confidence' => 40
                    ],
                    'recommendations' => $recommendations,
                    'recommendation_count' => $recommendations->count()
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting bundle recommendations: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil rekomendasi bundle',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * POST /api/analysis/clear-cache
     * 
     * Clear cache untuk outlet tertentu
     * 
     * Body:
     * - outlet_id (required): ID outlet
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function clearCache(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')]
            ]);

            $this->menuAnalysisService->clearCache($validated['outlet_id']);

            Log::info('Cache cleared for outlet', ['outlet_id' => $validated['outlet_id']]);

            return response()->json([
                'success' => true,
                'message' => 'Cache berhasil dibersihkan untuk outlet ID: ' . $validated['outlet_id']
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error clearing cache: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan cache',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * GET /api/analysis/dashboard-summary
     * 
     * Mendapatkan ringkasan dashboard untuk outlet
     * Menggabungkan semua metrik penting dalam satu endpoint
     * 
     * Query Parameters:
     * - outlet_id (required): ID outlet
     * - days (optional, default: 30): Periode analisis
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getDashboardSummaryOld(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365'
            ]);

            $days = $validated['days'] ?? 30;
            $outletId = $validated['outlet_id'];

            // Get all analysis data
            $favoriteMenus = $this->menuAnalysisService->getFavoriteMenus($outletId, $days, 5);
            $marketBasket = $this->menuAnalysisService->getMarketBasketAnalysis($outletId, $days, 0.02, 0.4, 10);
            $trends = $this->menuAnalysisService->getMenuTrends($outletId, $days);

            // Filter top bundle recommendations
            $topBundles = collect($marketBasket['associations'])
                ->filter(function ($assoc) {
                    return $assoc['metrics']['lift'] >= 1.5;
                })
                ->sortByDesc('metrics.lift')
                ->take(5)
                ->values();

            // Get trending up/down products
            $trendingUp = collect($trends['trends'])
                ->where('trend', 'trending_up')
                ->take(3)
                ->values();

            $trendingDown = collect($trends['trends'])
                ->where('trend', 'trending_down')
                ->take(3)
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Dashboard summary berhasil diambil',
                'data' => [
                    'period' => [
                        'days' => $days,
                        'start_date' => $favoriteMenus['period']['start_date'],
                        'end_date' => $favoriteMenus['period']['end_date']
                    ],
                    'overview' => [
                        'total_transactions' => $marketBasket['total_transactions']
                    ],
                    'top_menus' => $favoriteMenus['favorite_menus'],
                    'top_bundle_recommendations' => $topBundles,
                    'trending' => [
                        'up' => $trendingUp,
                        'down' => $trendingDown
                    ]
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting dashboard summary: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil dashboard summary',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
    
    public function getDashboardSummary(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'outlet_id' => ['required', 'integer', TenantRule::exists('outlets')],
                'days' => 'nullable|integer|min:1|max:365'
            ]);

            $days = $validated['days'] ?? 30;
            $outletId = $validated['outlet_id'];

            $favoriteMenus = $this->menuAnalysisService->getFavoriteMenus($outletId, $days, 5);
            $marketBasket = $this->menuAnalysisService->getMarketBasketAnalysis($outletId, $days, 0.02, 0.4, 20);
            $trends = $this->menuAnalysisService->getMenuTrends($outletId, $days);
            $hourlyPattern = $this->menuAnalysisService->getHourlyPurchasePattern($outletId, $days);
            $weeklyAverage = $this->menuAnalysisService->getWeeklyTransactionAverage($outletId, $days);

            // Trending products
            $trendingUp = collect($trends['trends'])
                ->where('trend', 'trending_up')
                ->take(3)
                ->values();

            $trendingDown = collect($trends['trends'])
                ->where('trend', 'trending_down')
                ->take(3)
                ->values();

            return response()->json([
                'success' => true,
                'message' => 'Dashboard summary berhasil diambil',
                'data' => [
                    'period' => [
                        'days' => $days,
                        'start_date' => $favoriteMenus['period']['start_date'],
                        'end_date' => $favoriteMenus['period']['end_date']
                    ],
                    'overview' => [
                        'total_transactions' => $marketBasket['total_transactions'],
                        'weekly_transaction_average' => $weeklyAverage
                    ],
                    'purchase_patterns' => [
                        'hourly_distribution' => $hourlyPattern
                    ],
                    'top_menus' => $favoriteMenus['favorite_menus'],
                    'bundle_recommendations' => [
                        'top_associations' => $marketBasket['top_associations'], // Semua bundle dengan detail lengkap
                        'popular_packages' => $marketBasket['popular_packages']  // Top 5 terlaris
                    ],
                    'trending' => [
                        'up' => $trendingUp,
                        'down' => $trendingDown
                    ]
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting dashboard summary: ' . $e->getMessage(), [
                'outlet_id' => $request->outlet_id,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil dashboard summary',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * GET /api/analysis/performance-comparison
     * 
     * Membandingkan performa antar outlet
     * 
     * Query Parameters:
     * - days (optional, default: 30): Periode analisis
     * - limit (optional, default: 10): Jumlah top menus per outlet
     * 
     * @param Request $request
     * @return JsonResponse
     */
    public function getPerformanceComparison(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'days' => 'nullable|integer|min:1|max:365',
                'limit' => 'nullable|integer|min:1|max:20'
            ]);

            $days = $validated['days'] ?? 30;
            $limit = $validated['limit'] ?? 10;

            $outlets = \App\Models\Outlet::all();
            $comparison = [];

            foreach ($outlets as $outlet) {
                $favoriteMenus = $this->menuAnalysisService->getFavoriteMenus($outlet->id, $days, $limit);
                
                $comparison[] = [
                    'outlet_id' => $outlet->id,
                    'outlet_name' => $outlet->name,
                    'total_orders' => $favoriteMenus['total_orders'],
                    'top_menu' => $favoriteMenus['favorite_menus']->first(),
                    'total_revenue' => $favoriteMenus['favorite_menus']->sum('total_revenue')
                ];
            }

            // Sort by total orders
            usort($comparison, function ($a, $b) {
                return $b['total_orders'] <=> $a['total_orders'];
            });

            return response()->json([
                'success' => true,
                'message' => 'Performance comparison berhasil diambil',
                'data' => [
                    'period' => [
                        'days' => $days
                    ],
                    'outlets' => $comparison
                ]
            ], 200);

        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal',
                'errors' => $e->errors()
            ], 422);

        } catch (\Exception $e) {
            Log::error('Error getting performance comparison: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil performance comparison',
                'error' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }
}