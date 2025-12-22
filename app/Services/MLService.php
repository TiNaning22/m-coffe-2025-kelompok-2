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
     * Get Favorite Menu
     */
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

    /**
     * Get Purchase Pattern
     */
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

    /**
     * Get Sales Forecast
     */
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

       /**
     * UNTUK POS: Get product recommendations saat transaksi
     * 
     * @param array $productIds IDs produk yang sudah di-scan
     * @param int $limit Jumlah rekomendasi (default: 5)
     * @return array
     */
    public function getRecommendations(array $productIds, int $limit = 5): array
    {
        try {
            // Cache key berdasarkan produk di keranjang
            $cacheKey = 'mba_rec_' . md5(json_encode(sort($productIds)));
            
            // Cache 5 menit (karena data MBA update tidak terlalu sering)
            return Cache::remember($cacheKey, 300, function () use ($productIds, $limit) {
                $response = Http::timeout(10)
                    ->post("{$this->baseUrl}/api/v1/mba/recommendations", [
                        'product_ids' => $productIds,
                        'limit' => $limit
                    ]);
                
                if ($response->successful()) {
                    return $response->json();
                }
                
                Log::warning('MBA API failed', [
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
            Log::error('MBA Recommendations Error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'recommendations' => [],
                'message' => 'Connection failed'
            ];
        }
    }
    
    /**
     * UNTUK DASHBOARD: Get MBA summary untuk manajer
     * 
     * @param string|null $startDate Format: Y-m-d
     * @param string|null $endDate Format: Y-m-d
     * @return array
     */
    public function getDashboardSummary(?string $startDate = null, ?string $endDate = null): array
    {
        try {
            $params = [];
            if ($startDate) $params['start_date'] = $startDate;
            if ($endDate) $params['end_date'] = $endDate;
            
            // Cache key berdasarkan periode
            $cacheKey = 'mba_dashboard_' . md5(json_encode($params));
            
            // Cache 1 jam (karena dashboard tidak perlu real-time)
            return Cache::remember($cacheKey, 3600, function () use ($params) {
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
     * Clear cache MBA (panggil setelah ada transaksi baru yang signifikan)
     */
    public function clearCache(): void
    {
        // Clear semua cache yang dimulai dengan 'mba_'
        Cache::flush(); // Atau gunakan tag-based cache jika pakai Redis
    }
}