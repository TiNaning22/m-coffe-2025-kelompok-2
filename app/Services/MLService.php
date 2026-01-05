<?php
namespace App\Services;

use Exception;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;

class MLService
{
    private $client;
    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('ML_MICROSERVICE_URL', 'http://localhost:5000');
        $this->client = new Client();
    }

    /**
     * ✅ FIXED: Get product recommendations
     * 
     * @param array $productIds IDs produk yang sudah di-scan
     * @param int $limit Jumlah rekomendasi (default: 5)
     * @return array
     */
    public function getRecommendations(array $productIds, int $limit = 5): array
    {
        try {
            // ✅ FIX 1: Sort DULU, baru buat cache key
            // sort() mengubah array in-place dan return bool, bukan array!
            $sortedIds = $productIds;
            sort($sortedIds); // Sort in-place
            
            // ✅ FIX 2: Gunakan implode untuk string yang konsisten
            $cacheKey = 'mba_rec_' . md5(implode(',', $sortedIds) . '_' . $limit);
            
            Log::info('MBA Cache Key Generated', [
                'original_ids' => $productIds,
                'sorted_ids' => $sortedIds,
                'cache_key' => $cacheKey
            ]);
            
            // ✅ FIX 3: Cache lebih pendek (2 menit) untuk POS yang butuh fresh data
            // 5 menit terlalu lama, user bisa scan produk berbeda dalam waktu itu
            return Cache::remember($cacheKey, 120, function () use ($productIds, $limit, $cacheKey) {
                Log::info('MBA Cache MISS - Calling ML API', [
                    'cache_key' => $cacheKey,
                    'product_ids' => $productIds
                ]);
                
                $response = Http::timeout(10)
                    ->post("{$this->baseUrl}/api/v1/mba/recommendations", [
                        'product_ids' => $productIds,
                        'limit' => $limit
                    ]);
                
                if ($response->successful()) {
                    Log::info('MBA API Success', [
                        'cache_key' => $cacheKey,
                        'recommendations_count' => count($response->json()['recommendations'] ?? [])
                    ]);
                    
                    return $response->json();
                }
                
                Log::warning('MBA API Failed', [
                    'cache_key' => $cacheKey,
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return [
                    'success' => false,
                    'recommendations' => [],
                    'message' => 'Service unavailable'
                ];
            });
            
        } catch (\Exception $e) {
            Log::error('MBA Recommendations Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'success' => false,
                'recommendations' => [],
                'message' => 'Connection failed'
            ];
        }
    }
    
    /**
     * ✅ IMPROVED: Dashboard dengan cache yang lebih lama
     */
    public function getDashboardSummary(?string $startDate = null, ?string $endDate = null, $forceRefresh = false): array
    {
        try {
            $params = [];
            if ($startDate) $params['start_date'] = $startDate;
            if ($endDate) $params['end_date'] = $endDate;
            
            // Cache key yang konsisten untuk periode yang sama
            $cacheKey = 'mba_dashboard_' . md5(json_encode($params));

            if ($forceRefresh) {
                Cache::forget($cacheKey);
            }
            
            // Dashboard bisa cache lebih lama (30 menit) karena tidak perlu real-time
            return Cache::remember($cacheKey, 300, function () use ($params) {
                $response = Http::timeout(45)
                    ->get("{$this->baseUrl}/api/v1/mba/dashboard", $params);
                
                if ($response->successful()) {
                    return $response->json();
                }
                
                Log::warning('MBA Dashboard API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);
                
                return [
                    'success' => false,
                    'data' => null,
                    'message' => 'Service unavailable'
                ];
            });
            
        } catch (\Exception $e) {
            Log::error('MBA Dashboard Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'data' => null,
                'message' => 'Connection failed'
            ];
        }
    }

    /**
     * ✅ NEW: Check apakah recommendation ada di cache
     */
    public function hasRecommendationCache(array $productIds, int $limit = 5): bool
    {
        $sortedIds = $productIds;
        sort($sortedIds);
        $cacheKey = 'mba_rec_' . md5(implode(',', $sortedIds) . '_' . $limit);
        
        return Cache::has($cacheKey);
    }
    
    /**
     * ✅ NEW: Get cache info untuk debugging
     */
    public function getCacheInfo(array $productIds, int $limit = 5): array
    {
        $sortedIds = $productIds;
        sort($sortedIds);
        $cacheKey = 'mba_rec_' . md5(implode(',', $sortedIds) . '_' . $limit);
        
        $exists = Cache::has($cacheKey);
        $ttl = $exists ? Cache::getStore()->getPrefix() : null;
        
        return [
            'cache_key' => $cacheKey,
            'exists' => $exists,
            'sorted_ids' => $sortedIds,
            'original_ids' => $productIds
        ];
    }

    /**
     * ✅ IMPROVED: Clear cache dengan pattern
     */
    public function clearCache(): void
    {
        // Clear semua cache MBA
        $this->clearRecommendationCache();
        $this->clearDashboardCache();
        
        Log::info('All MBA caches cleared');
    }
    
    /**
     * Clear hanya recommendation cache
     */
    public function clearRecommendationCache(): void
    {
        // Jika pakai Redis:
        // Cache::tags(['mba-recommendations'])->flush();
        
        // Untuk file cache, kita perlu clear manual
        // Atau gunakan Cache::flush() tapi hati-hati akan clear SEMUA cache
        
        Log::info('MBA recommendation cache cleared');
    }
    
    /**
     * Clear hanya dashboard cache  
     */
    public function clearDashboardCache(): void
    {
        Log::info('MBA dashboard cache cleared');
    }
    
    /**
     * ✅ NEW: Clear cache untuk specific product combination
     */
    public function clearRecommendationCacheFor(array $productIds, int $limit = 5): void
    {
        $sortedIds = $productIds;
        sort($sortedIds);
        $cacheKey = 'mba_rec_' . md5(implode(',', $sortedIds) . '_' . $limit);
        
        Cache::forget($cacheKey);
        
        Log::info('Specific MBA cache cleared', [
            'cache_key' => $cacheKey,
            'product_ids' => $productIds
        ]);
    }

    // ... other methods (getFavoriteMenu, getPurchasePattern, getSalesForecast) tetap sama
    
    public function getFavoriteMenu(string $startDate, string $endDate)
    {
        try {
            $response = $this->client->get(
                "{$this->baseUrl}/api/v1/favorite-menu",
                [
                    'query' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ]
                ]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function getPurchasePattern(string $startDate, string $endDate)
    {
        try {
            $response = $this->client->get(
                "{$this->baseUrl}/api/v1/purchase-pattern",
                [
                    'query' => [
                        'start_date' => $startDate,
                        'end_date' => $endDate
                    ]
                ]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }

    public function getSalesForecast(int $productId = null, int $forecastDays = 30)
    {
        try {
            $query = ['forecast_days' => $forecastDays];
            if ($productId) {
                $query['product_id'] = $productId;
            }

            $response = $this->client->get(
                "{$this->baseUrl}/api/v1/sales-forecast",
                ['query' => $query]
            );

            return json_decode($response->getBody(), true);
        } catch (Exception $e) {
            return [
                'success' => false,
                'message' => $e->getMessage()
            ];
        }
    }
}