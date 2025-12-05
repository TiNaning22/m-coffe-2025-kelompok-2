<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Log;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class MenuAnalysisService
{
    /**
     * Analisis Menu Favorit dengan metrik lengkap
     * 
     * @param int $outletId
     * @param int $days - jumlah hari ke belakang untuk analisis
     * @param int $limit - jumlah top menu yang ditampilkan
     * @return array
     */
public function getFavoriteMenus($outletId, $days = 30, $limit = 10)
{
    $cacheKey = "favorite_menus_{$outletId}_{$days}_{$limit}";
    
    return Cache::remember($cacheKey, 3600, function () use ($outletId, $days, $limit) {
        $startDate = Carbon::now()->subDays($days);
        
        // Get favorite menus
        $favoriteMenus = OrderItem::select(
            'products.id',
            'products.name',
            'products.price',
            'categories.id as category_id',
            'categories.name as category_name',
            DB::raw('COUNT(order_items.id) as order_count'),
            DB::raw('SUM(order_items.quantity) as total_quantity'),
            DB::raw('SUM(order_items.subtotal) as total_revenue'),
            DB::raw('AVG(order_items.quantity) as avg_quantity_per_order'),
            DB::raw('COUNT(DISTINCT order_items.order_id) as unique_orders')
        )
        ->join('orders', 'order_items.order_id', '=', 'orders.id')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->join('categories', 'products.category_id', '=', 'categories.id')
        ->where('orders.outlet_id', $outletId)
        ->where('orders.status', 'completed')
        ->where('orders.created_at', '>=', $startDate)
        ->groupBy('products.id', 'products.name', 'products.price', 'categories.id', 'categories.name')
        ->orderBy('total_quantity', 'DESC')
        ->limit($limit)
        ->get();

        // Hitung total untuk persentase
        $totalOrders = Order::where('outlet_id', $outletId)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->count();

        // Tambahkan metrik tambahan
        $favoriteMenus = $favoriteMenus->map(function ($menu) use ($totalOrders) {
            $menu->order_frequency = $totalOrders > 0 
                ? round(($menu->unique_orders / $totalOrders) * 100, 2) 
                : 0;
            $menu->avg_revenue_per_order = $menu->unique_orders > 0 
                ? round($menu->total_revenue / $menu->unique_orders, 2) 
                : 0;
            
            return $menu;
        });

        // Get ALL categories from database (tidak terikat dengan order)
        $allCategories = \App\Models\Category::select('id', 'name')
            ->orderBy('name')
            ->get()
            ->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => strtolower(str_replace(' ', '-', $category->name))
                ];
            });

        return [
            'period' => [
                'start_date' => $startDate->format('Y-m-d'),
                'end_date' => Carbon::now()->format('Y-m-d'),
                'days' => $days
            ],
            'total_orders' => $totalOrders,
            'categories' => $allCategories, // Semua kategori dari database
            'favorite_menus' => $favoriteMenus
        ];
    });
}

    /**
     * Market Basket Analysis - Identifikasi pola pembelian
     * Menggunakan Association Rules Mining
     * 
     * @param int $outletId
     * @param int $days
     * @param float $minSupport - minimum support threshold (0-1)
     * @param float $minConfidence - minimum confidence threshold (0-1)
     * @param int $limit
     * @return array
     */
    public function getMarketBasketAnalysisOld2($outletId, $days = 30, $minSupport = 0.01, $minConfidence = 0.3, $limit = 20)
    {
        Log::info("[MBA] Start analysis", [
            'outlet_id' => $outletId,
            'days' => $days,
            'min_support' => $minSupport,
            'min_confidence' => $minConfidence,
            'limit' => $limit
        ]);

        $cacheKey = "market_basket_{$outletId}_{$days}_{$minSupport}_{$minConfidence}_{$limit}";
        Log::info("[MBA] Cache key generated: {$cacheKey}");

        return Cache::remember($cacheKey, 3600, function () use ($outletId, $days, $minSupport, $minConfidence, $limit) {

            $startDate = Carbon::now()->subDays($days);

            Log::info("[MBA] Fetching total transactions", [
                'outlet_id' => $outletId,
                'start_date' => $startDate
            ]);

            $totalTransactions = Order::where('outlet_id', $outletId)
                ->where('status', 'completed')
                ->where('created_at', '>=', $startDate)
                ->count();

            Log::info("[MBA] Total transactions found: {$totalTransactions}");

            if ($totalTransactions == 0) {
                Log::warning("[MBA] No transactions found. Skip analysis.");

                return [
                    'period' => [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => Carbon::now()->format('Y-m-d'),
                        'days' => $days
                    ],
                    'total_transactions' => 0,
                    'associations' => []
                ];
            }

            Log::info("[MBA] Running pair association SQL...");

            $associations = DB::select("
                SELECT 
                    p1.id as product_a_id,
                    p1.name as product_a_name,
                    p2.id as product_b_id,
                    p2.name as product_b_name,
                    COUNT(DISTINCT oi1.order_id) as support_count,
                    ROUND((COUNT(DISTINCT oi1.order_id) / ?) * 100, 2) as support_percentage,
                    (
                        SELECT COUNT(DISTINCT order_id) 
                        FROM order_items 
                        WHERE product_id = p1.id 
                        AND order_id IN (
                            SELECT order_id 
                            FROM orders 
                            WHERE outlet_id = ? 
                            AND status = 'completed'
                            AND created_at >= ?
                        )
                    ) as product_a_count
                FROM order_items oi1
                JOIN order_items oi2 ON oi1.order_id = oi2.order_id AND oi1.product_id < oi2.product_id
                JOIN orders o ON oi1.order_id = o.id
                JOIN products p1 ON oi1.product_id = p1.id
                JOIN products p2 ON oi2.product_id = p2.id
                WHERE o.outlet_id = ?
                AND o.status = 'completed'
                AND o.created_at >= ?
                GROUP BY p1.id, p1.name, p2.id, p2.name
                HAVING support_count >= ?
                ORDER BY support_count DESC
                LIMIT ?
            ", [
                $totalTransactions, 
                $outletId, 
                $startDate,
                $outletId, 
                $startDate, 
                $minSupport * $totalTransactions,
                $limit
            ]);

            Log::info("[MBA] SQL result count: " . count($associations));

            // Step 3: Metrics
            $associations = collect($associations)->map(function ($assoc) use ($totalTransactions) {

                $confidence = $assoc->product_a_count > 0 
                    ? round(($assoc->support_count / $assoc->product_a_count) * 100, 2)
                    : 0;

                $lift = $assoc->product_a_count > 0
                    ? round($assoc->support_count / ($assoc->product_a_count * ($assoc->support_count / $totalTransactions)), 2)
                    : 0;

                Log::info("[MBA] Calculated metrics", [
                    'A' => $assoc->product_a_name,
                    'B' => $assoc->product_b_name,
                    'support' => $assoc->support_count,
                    'confidence' => $confidence,
                    'lift' => $lift
                ]);

                return [
                    'product_a' => [
                        'id' => $assoc->product_a_id,
                        'name' => $assoc->product_a_name
                    ],
                    'product_b' => [
                        'id' => $assoc->product_b_id,
                        'name' => $assoc->product_b_name
                    ],
                    'metrics' => [
                        'support_count' => $assoc->support_count,
                        'support_percentage' => $assoc->support_percentage,
                        'confidence_percentage' => $confidence,
                        'lift' => $lift
                    ],
                    'recommendation' => $this->getRecommendation($confidence, $lift, $assoc->support_percentage)
                ];
            })->filter(function ($assoc) use ($minConfidence) {

                $passed = $assoc['metrics']['confidence_percentage'] >= ($minConfidence * 100);
                Log::info("[MBA] Filter confidence check", [
                    'product_a' => $assoc['product_a']['name'],
                    'product_b' => $assoc['product_b']['name'],
                    'confidence' => $assoc['metrics']['confidence_percentage'],
                    'passed' => $passed
                ]);

                return $passed;

            })->values();

            Log::info("[MBA] Final association count: " . count($associations));

            Log::info("[MBA] Analysis finished", [
                'outlet_id' => $outletId
            ]);

            return [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => Carbon::now()->format('Y-m-d'),
                    'days' => $days
                ],
                'parameters' => [
                    'min_support' => $minSupport,
                    'min_confidence' => $minConfidence
                ],
                'total_transactions' => $totalTransactions,
                'associations' => $associations
            ];
        });
    }

    public function getMarketBasketAnalysis($outletId, $days = 30, $minSupport = 0.01, $minConfidence = 0.3, $limit = 20)
    {
        Log::info("[MBA] Start analysis", [
            'outlet_id' => $outletId,
            'days' => $days,
            'min_support' => $minSupport,
            'min_confidence' => $minConfidence,
            'limit' => $limit
        ]);

        $cacheKey = "market_basket_{$outletId}_{$days}_{$minSupport}_{$minConfidence}_{$limit}";
        
        return Cache::remember($cacheKey, 3600, function () use ($outletId, $days, $minSupport, $minConfidence, $limit) {
            $startDate = Carbon::now()->subDays($days);

            $totalTransactions = Order::where('outlet_id', $outletId)
                ->where('status', 'completed')
                ->where('created_at', '>=', $startDate)
                ->count();

            if ($totalTransactions == 0) {
                return [
                    'period' => [
                        'start_date' => $startDate->format('Y-m-d'),
                        'end_date' => Carbon::now()->format('Y-m-d'),
                        'days' => $days
                    ],
                    'total_transactions' => 0,
                    'top_associations' => [],
                    'popular_packages' => []
                ];
            }

            // Get associations data
            $associations = DB::select("
                SELECT 
                    p1.id as product_a_id,
                    p1.name as product_a_name,
                    p1.price as product_a_price,
                    p1.category_id as product_a_category,
                    p2.id as product_b_id,
                    p2.name as product_b_name,
                    p2.price as product_b_price,
                    p2.category_id as product_b_category,
                    COUNT(DISTINCT oi1.order_id) as support_count,
                    ROUND((COUNT(DISTINCT oi1.order_id) / ?) * 100, 2) as support_percentage,
                    (
                        SELECT COUNT(DISTINCT order_id) 
                        FROM order_items 
                        WHERE product_id = p1.id 
                        AND order_id IN (
                            SELECT order_id 
                            FROM orders 
                            WHERE outlet_id = ? 
                            AND status = 'completed'
                            AND created_at >= ?
                        )
                    ) as product_a_count
                FROM order_items oi1
                JOIN order_items oi2 ON oi1.order_id = oi2.order_id AND oi1.product_id < oi2.product_id
                JOIN orders o ON oi1.order_id = o.id
                JOIN products p1 ON oi1.product_id = p1.id
                JOIN products p2 ON oi2.product_id = p2.id
                WHERE o.outlet_id = ?
                AND o.status = 'completed'
                AND o.created_at >= ?
                GROUP BY p1.id, p1.name, p1.price, p1.category_id, p2.id, p2.name, p2.price, p2.category_id
                HAVING support_count >= ?
                ORDER BY support_count DESC
                LIMIT ?
            ", [
                $totalTransactions, 
                $outletId, 
                $startDate,
                $outletId, 
                $startDate, 
                $minSupport * $totalTransactions,
                $limit
            ]);

            // Transform ke Top Associations dengan bundle info
            $topAssociations = collect($associations)->map(function ($assoc) use ($totalTransactions) {
                $confidence = $assoc->product_a_count > 0 
                    ? round(($assoc->support_count / $assoc->product_a_count) * 100, 2)
                    : 0;

                $lift = $assoc->product_a_count > 0
                    ? round($assoc->support_count / ($assoc->product_a_count * ($assoc->support_count / $totalTransactions)), 2)
                    : 0;

                // Generate bundle info
                $bundleInfo = $this->generateBundleInfo([
                    'product_a' => [
                        'id' => $assoc->product_a_id,
                        'name' => $assoc->product_a_name,
                        'price' => $assoc->product_a_price,
                        'category_id' => $assoc->product_a_category
                    ],
                    'product_b' => [
                        'id' => $assoc->product_b_id,
                        'name' => $assoc->product_b_name,
                        'price' => $assoc->product_b_price,
                        'category_id' => $assoc->product_b_category
                    ]
                ], $confidence, $lift, $assoc->support_percentage);

                return array_merge($bundleInfo, [
                    'metrics' => [
                        'support_count' => $assoc->support_count,
                        'support_percentage' => $assoc->support_percentage,
                        'confidence_percentage' => $confidence,
                        'lift' => $lift
                    ],
                    'recommendation' => $this->getRecommendation($confidence, $lift, $assoc->support_percentage),
                    'popularity_score' => $this->calculatePopularityScore($confidence, $lift, $assoc->support_percentage)
                ]);
            })->filter(function ($assoc) use ($minConfidence) {
                return $assoc['metrics']['confidence_percentage'] >= ($minConfidence * 100);
            })->values();

            // Generate Popular Packages (Top 5 berdasarkan popularity_score)
            $popularPackages = $topAssociations
                ->sortByDesc('popularity_score')
                ->take(5)
                ->values()
                ->map(function ($package) {
                    return [
                        'package_name' => $package['bundle']['package_name'],
                        'package_type' => $package['bundle']['type'],
                        'products' => $package['bundle']['products'],
                        'original_price' => $package['bundle']['original_price'],
                        'discounted_price' => $package['bundle']['discounted_price'],
                        'discount_percentage' => $package['bundle']['discount_percentage'],
                        'popularity_score' => $package['popularity_score'],
                        'sales_count' => $package['metrics']['support_count'],
                        'reason' => $package['bundle']['reason']
                    ];
                });

            return [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => Carbon::now()->format('Y-m-d'),
                    'days' => $days
                ],
                'parameters' => [
                    'min_support' => $minSupport,
                    'min_confidence' => $minConfidence
                ],
                'total_transactions' => $totalTransactions,
                'top_associations' => $topAssociations,
                'popular_packages' => $popularPackages
            ];
        });
    }

    /**
     * Generate rekomendasi paket berdasarkan asosiasi
     */
    private function generatePackageRecommendations($associations, $totalTransactions)
    {
        $strongAssociations = collect($associations)
            ->filter(function ($assoc) {
                return $assoc['metrics']['lift'] >= 1.5 
                    && $assoc['metrics']['confidence_percentage'] >= 40
                    && $assoc['metrics']['support_percentage'] >= 2;
            })
            ->sortByDesc('metrics.lift')
            ->take(10);

        $packages = [];

        // Paket Hemat - kombinasi dengan diskon besar
        $hematPackages = $strongAssociations
            ->filter(function ($assoc) {
                $totalPrice = $assoc['product_a']['price'] + $assoc['product_b']['price'];
                return $totalPrice <= 50000; // Paket murah
            })
            ->take(3)
            ->map(function ($assoc) {
                $totalPrice = $assoc['product_a']['price'] + $assoc['product_b']['price'];
                $discountedPrice = $totalPrice * 0.8; // 20% discount
                
                return [
                    'package_name' => 'Paket Hemat ' . $assoc['product_a']['name'] . ' + ' . $assoc['product_b']['name'],
                    'products' => [
                        $assoc['product_a'],
                        $assoc['product_b']
                    ],
                    'original_price' => $totalPrice,
                    'discounted_price' => round($discountedPrice),
                    'discount_percentage' => 20,
                    'type' => 'hemat',
                    'reason' => 'Kombinasi populer dengan harga terjangkau',
                    'popularity_score' => $assoc['metrics']['support_percentage']
                ];
            });

        $packages = array_merge($packages, $hematPackages->toArray());

        // Paket Lengkap - kombinasi menu utama + minuman + dessert
        $mainDessertPairs = $strongAssociations
            ->filter(function ($assoc) {
                // Asumsi category_id 1 = main course, 2 = minuman, 3 = dessert
                return ($assoc['product_a']['category_id'] == 1 && $assoc['product_b']['category_id'] == 3) 
                    || ($assoc['product_a']['category_id'] == 3 && $assoc['product_b']['category_id'] == 1);
            })
            ->take(2);

        foreach ($mainDessertPairs as $pair) {
            $mainProduct = $pair['product_a']['category_id'] == 1 ? $pair['product_a'] : $pair['product_b'];
            $dessertProduct = $pair['product_a']['category_id'] == 3 ? $pair['product_a'] : $pair['product_b'];
            
            // Cari minuman yang sering dipasangkan dengan main product
            $beveragePair = $strongAssociations
                ->filter(function ($assoc) use ($mainProduct) {
                    return ($assoc['product_a']['id'] == $mainProduct['id'] && $assoc['product_b']['category_id'] == 2)
                        || ($assoc['product_b']['id'] == $mainProduct['id'] && $assoc['product_a']['category_id'] == 2);
                })
                ->first();

            if ($beveragePair) {
                $beverageProduct = $beveragePair['product_a']['category_id'] == 2 ? $beveragePair['product_a'] : $beveragePair['product_b'];
                
                $totalPrice = $mainProduct['price'] + $dessertProduct['price'] + $beverageProduct['price'];
                $discountedPrice = $totalPrice * 0.85; // 15% discount
                
                $packages[] = [
                    'package_name' => 'Paket Lengkap ' . $mainProduct['name'],
                    'products' => [$mainProduct, $dessertProduct, $beverageProduct],
                    'original_price' => $totalPrice,
                    'discounted_price' => round($discountedPrice),
                    'discount_percentage' => 15,
                    'type' => 'lengkap',
                    'reason' => 'Paket komplit dengan menu utama, dessert, dan minuman',
                    'popularity_score' => $pair['metrics']['support_percentage']
                ];
            }
        }

        // Paket Keluarga - kombinasi 4 item atau lebih
        $familyPackages = $strongAssociations
            ->take(5)
            ->map(function ($assoc, $index) {
                // Simulasi paket keluarga dengan multiple items
                $products = [$assoc['product_a'], $assoc['product_b']];
                $totalPrice = $assoc['product_a']['price'] + $assoc['product_b']['price'];
                
                // Tambahkan item bonus untuk paket keluarga
                $bonusItems = [
                    [
                        'id' => 999,
                        'name' => 'Kerupuk / Es Teh',
                        'price' => 5000,
                        'category_id' => 4
                    ]
                ];
                
                $products = array_merge($products, $bonusItems);
                $totalPrice += 5000;
                $discountedPrice = $totalPrice * 0.75; // 25% discount untuk paket keluarga
                
                return [
                    'package_name' => 'Paket Keluarga ' . ($index + 1),
                    'products' => $products,
                    'original_price' => $totalPrice,
                    'discounted_price' => round($discountedPrice),
                    'discount_percentage' => 25,
                    'type' => 'keluarga',
                    'reason' => 'Cocok untuk konsumsi keluarga dengan harga spesial',
                    'popularity_score' => $assoc['metrics']['support_percentage']
                ];
            });

        $packages = array_merge($packages, $familyPackages->toArray());

        // Urutkan berdasarkan popularity score
        usort($packages, function ($a, $b) {
            return $b['popularity_score'] <=> $a['popularity_score'];
        });

        return array_slice($packages, 0, 5); // Return top 5 packages
    }


    /**
     * Generate rekomendasi berdasarkan metrik
     */
    private function getRecommendation($confidence, $lift, $support)
    {
        if ($lift >= 2 && $confidence >= 50) {
            return "Sangat direkomendasikan untuk bundle promo - hubungan sangat kuat";
        } elseif ($lift >= 1.5 && $confidence >= 40) {
            return "Cocok untuk paket combo - sering dibeli bersamaan";
        } elseif ($lift >= 1.2 && $support >= 5) {
            return "Pertimbangkan untuk cross-selling di kasir";
        } elseif ($confidence >= 30) {
            return "Bisa dipertimbangkan untuk promosi bundling";
        } else {
            return "Hubungan lemah - tidak disarankan untuk bundle";
        }
    }

    /**
     * Analisis Trend Menu (Bonus Feature)
     * Membandingkan performa menu periode sekarang vs periode sebelumnya
     */
    public function getMenuTrends($outletId, $days = 30)
    {
        $cacheKey = "menu_trends_{$outletId}_{$days}";
        
        return Cache::remember($cacheKey, 3600, function () use ($outletId, $days) {
            $currentPeriodStart = Carbon::now()->subDays($days);
            $previousPeriodStart = Carbon::now()->subDays($days * 2);
            $previousPeriodEnd = $currentPeriodStart;

            // Current period data
            $currentData = OrderItem::select(
                'product_id',
                DB::raw('SUM(quantity) as quantity')
            )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.outlet_id', $outletId)
            ->where('orders.status', 'completed')
            ->where('orders.created_at', '>=', $currentPeriodStart)
            ->groupBy('product_id')
            ->pluck('quantity', 'product_id');

            // Previous period data
            $previousData = OrderItem::select(
                'product_id',
                DB::raw('SUM(quantity) as quantity')
            )
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->where('orders.outlet_id', $outletId)
            ->where('orders.status', 'completed')
            ->whereBetween('orders.created_at', [$previousPeriodStart, $previousPeriodEnd])
            ->groupBy('product_id')
            ->pluck('quantity', 'product_id');

            // Calculate trends
            $trends = [];
            foreach ($currentData as $productId => $currentQty) {
                $previousQty = $previousData[$productId] ?? 0;
                
                if ($previousQty > 0) {
                    $growth = round((($currentQty - $previousQty) / $previousQty) * 100, 2);
                } else {
                    $growth = 100; // New product
                }

                $product = Product::find($productId);
                
                $trends[] = [
                    'product_id' => $productId,
                    'product_name' => $product->name,
                    'current_period_qty' => $currentQty,
                    'previous_period_qty' => $previousQty,
                    'growth_percentage' => $growth,
                    'trend' => $growth > 10 ? 'trending_up' : ($growth < -10 ? 'trending_down' : 'stable')
                ];
            }

            // Sort by growth
            usort($trends, function ($a, $b) {
                return $b['growth_percentage'] <=> $a['growth_percentage'];
            });

            return [
                'period' => [
                    'current' => [
                        'start' => $currentPeriodStart->format('Y-m-d'),
                        'end' => Carbon::now()->format('Y-m-d')
                    ],
                    'previous' => [
                        'start' => $previousPeriodStart->format('Y-m-d'),
                        'end' => $previousPeriodEnd->format('Y-m-d')
                    ]
                ],
                'trends' => $trends
            ];
        });
    }

    /**
     * Analisis pola pembelian per jam
     */
    public function getHourlyPurchasePattern($outletId, $days = 30)
    {
        $cacheKey = "hourly_pattern_{$outletId}_{$days}";
        
        return Cache::remember($cacheKey, 3600, function () use ($outletId, $days) {
            $startDate = Carbon::now()->subDays($days);
            
            $hourlyData = Order::select(
                DB::raw('HOUR(created_at) as hour'),
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total) as total_revenue'),
                DB::raw('AVG(total) as avg_transaction_value')
            )
            ->where('outlet_id', $outletId)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->groupBy(DB::raw('HOUR(created_at)'))
            ->orderBy(DB::raw('HOUR(created_at)'))
            ->get();

            // Format data untuk semua jam (0-23)
            $formattedData = [];
            for ($hour = 0; $hour < 24; $hour++) {
                $hourData = $hourlyData->firstWhere('hour', $hour);
                
                $formattedData[] = [
                    'hour' => $hour,
                    'hour_display' => sprintf('%02d:00', $hour),
                    'transaction_count' => $hourData ? $hourData->transaction_count : 0,
                    'total_revenue' => $hourData ? $hourData->total_revenue : 0,
                    'avg_transaction_value' => $hourData ? round($hourData->avg_transaction_value, 2) : 0,
                    'intensity' => $this->getHourIntensity($hourData ? $hourData->transaction_count : 0)
                ];
            }

            return $formattedData;
        });
    }

    /**
     * Mendapatkan rata-rata transaksi per hari dalam seminggu
     */
    public function getWeeklyTransactionAverage($outletId, $days = 30)
    {
        $cacheKey = "weekly_avg_{$outletId}_{$days}";
        
        return Cache::remember($cacheKey, 3600, function () use ($outletId, $days) {
            $startDate = Carbon::now()->subDays($days);
            
            $weeklyData = Order::select(
                DB::raw('DAYOFWEEK(created_at) as day_of_week'),
                DB::raw('COUNT(*) as transaction_count'),
                DB::raw('SUM(total) as total_revenue'),
                DB::raw('AVG(total) as avg_transaction_value')
            )
            ->where('outlet_id', $outletId)
            ->where('status', 'completed')
            ->where('created_at', '>=', $startDate)
            ->groupBy(DB::raw('DAYOFWEEK(created_at)'))
            ->orderBy(DB::raw('DAYOFWEEK(created_at)'))
            ->get();

            $daysOfWeek = [
                1 => 'Minggu',
                2 => 'Senin', 
                3 => 'Selasa',
                4 => 'Rabu',
                5 => 'Kamis',
                6 => 'Jumat',
                7 => 'Sabtu'
            ];

            $formattedData = [];
            foreach ($daysOfWeek as $dayNumber => $dayName) {
                $dayData = $weeklyData->firstWhere('day_of_week', $dayNumber);
                
                $formattedData[] = [
                    'day_number' => $dayNumber,
                    'day_name' => $dayName,
                    'transaction_count' => $dayData ? $dayData->transaction_count : 0,
                    'total_revenue' => $dayData ? $dayData->total_revenue : 0,
                    'avg_transaction_value' => $dayData ? round($dayData->avg_transaction_value, 2) : 0,
                    'daily_average' => $dayData ? round($dayData->transaction_count / ($days / 7), 2) : 0
                ];
            }

            return $formattedData;
        });
    }

    /**
     * Mendapatkan rekomendasi paket paling populer
     */
    public function getPopularPackageRecommendations($outletId, $days = 30)
    {
        $marketBasket = $this->getMarketBasketAnalysis($outletId, $days, 0.02, 0.4, 15);
        
        return $marketBasket['package_recommendations'] ?? [];
    }

    /**
     * Helper method untuk menentukan intensitas jam
     */
    private function getHourIntensity($transactionCount)
    {
        if ($transactionCount >= 20) return 'very_high';
        if ($transactionCount >= 15) return 'high';
        if ($transactionCount >= 10) return 'medium';
        if ($transactionCount >= 5) return 'low';
        return 'very_low';
    }

    /**
     * Helper method untuk mendapatkan peak hours
     */
    private function getPeakHours($hourlyPattern)
    {
        $sortedHours = collect($hourlyPattern)
            ->sortByDesc('transaction_count')
            ->take(3)
            ->values();

        return [
            'peak_hours' => $sortedHours->pluck('hour_display')->toArray(),
            'highest_traffic' => $sortedHours->first()['transaction_count'] ?? 0,
            'recommendation' => $this->getPeakHourRecommendation($sortedHours)
        ];
    }

    /**
     * Rekomendasi berdasarkan peak hours
     */
    private function getPeakHourRecommendation($peakHours)
    {
        $peakTimes = $peakHours->pluck('hour')->toArray();
        
        if (in_array(12, $peakTimes) || in_array(13, $peakTimes)) {
            return "Tingkatkan staf pada jam makan siang (12:00-13:00)";
        } elseif (in_array(18, $peakTimes) || in_array(19, $peakTimes)) {
            return "Siapkan promo khusus untuk jam makan malam (18:00-19:00)";
        } else {
            return "Optimalkan operasional pada jam sibuk";
        }
    }

    /**
     * Clear cache untuk outlet tertentu
     */
    public function clearCache($outletId)
    {
        $patterns = [
            "favorite_menus_{$outletId}_*",
            "market_basket_{$outletId}_*",
            "menu_trends_{$outletId}_*"
        ];

        foreach ($patterns as $pattern) {
            Cache::forget($pattern);
        }
    }

    /**
     * Generate bundle info untuk setiap asosiasi
     */
    private function generateBundleInfo($products, $confidence, $lift, $supportPercentage)
    {
        $productA = $products['product_a'];
        $productB = $products['product_b'];
        
        $originalPrice = $productA['price'] + $productB['price'];
        
        // Tentukan tipe bundle dan diskon berdasarkan kriteria
        $bundleType = $this->determineBundleType($productA, $productB, $originalPrice);
        $discountPercentage = $this->determineDiscountPercentage($bundleType, $lift, $confidence);
        $discountedPrice = round($originalPrice * (1 - $discountPercentage / 100));
        
        // Generate nama paket yang menarik
        $packageName = $this->generatePackageName($bundleType, $productA, $productB);
        
        return [
            'bundle' => [
                'package_name' => $packageName,
                'type' => $bundleType,
                'products' => [$productA, $productB],
                'original_price' => $originalPrice,
                'discounted_price' => $discountedPrice,
                'discount_percentage' => $discountPercentage,
                'savings' => $originalPrice - $discountedPrice,
                'reason' => $this->getBundleReason($bundleType, $lift, $confidence, $supportPercentage)
            ]
        ];
    }

    /**
     * Tentukan tipe bundle
     */
    private function determineBundleType($productA, $productB, $totalPrice)
    {
        // Category mapping untuk Coffee Shop
        // 1 = Coffee/Main Drinks, 2 = Non-Coffee Beverages, 3 = Food/Pastries, 4 = Add-ons
        
        $categoryA = $productA['category_id'];
        $categoryB = $productB['category_id'];
        
        // Paket Lengkap: Coffee + Food
        if (($categoryA == 1 && $categoryB == 3) || ($categoryA == 3 && $categoryB == 1)) {
            return 'lengkap';
        }
        
        // Paket Hemat: Total harga murah (< 50k)
        if ($totalPrice <= 50000) {
            return 'hemat';
        }
        
        // Paket Premium: Total harga tinggi
        if ($totalPrice > 70000) {
            return 'premium';
        }
        
        // Default: Paket Combo
        return 'combo';
    }

    /**
     * Tentukan persentase diskon berdasarkan tipe dan metrik
     */
    private function determineDiscountPercentage($bundleType, $lift, $confidence)
    {
        $baseDiscount = [
            'hemat' => 20,
            'lengkap' => 15,
            'premium' => 10,
            'combo' => 12
        ];
        
        $discount = $baseDiscount[$bundleType] ?? 15;
        
        // Bonus diskon untuk asosiasi sangat kuat
        if ($lift >= 2.5 && $confidence >= 60) {
            $discount += 5; // Extra 5%
        } elseif ($lift >= 2.0 && $confidence >= 50) {
            $discount += 3; // Extra 3%
        }
        
        return min($discount, 30); // Max 30% discount
    }

    /**
     * Generate nama paket yang menarik untuk Coffee Shop
     */
    private function generatePackageName($type, $productA, $productB)
    {
        $typeNames = [
            'hemat' => 'Paket Hemat',
            'lengkap' => 'Paket Lengkap',
            'premium' => 'Paket Premium',
            'combo' => 'Paket Combo'
        ];
        
        $baseName = $typeNames[$type] ?? 'Paket Spesial';
        
        // Gunakan nama produk utama (coffee biasanya)
        $mainProduct = $productA['category_id'] == 1 ? $productA['name'] : $productB['name'];
        
        return $baseName . ' ' . $mainProduct;
    }

    /**
     * Generate alasan/marketing message untuk bundle
     */
    private function getBundleReason($type, $lift, $confidence, $support)
    {
        if ($lift >= 2.5 && $confidence >= 60) {
            return "Kombinasi paling populer - sering dibeli bersamaan oleh pelanggan";
        }
        
        $reasons = [
            'hemat' => "Hemat hingga 20% untuk kombinasi favorit pelanggan",
            'lengkap' => "Paket lengkap coffee & food untuk pengalaman maksimal",
            'premium' => "Paket premium dengan produk pilihan berkualitas tinggi",
            'combo' => "Combo spesial yang direkomendasikan"
        ];
        
        return $reasons[$type] ?? "Paket rekomendasi berdasarkan data penjualan";
    }

    /**
     * Hitung popularity score untuk ranking
     */
    private function calculatePopularityScore($confidence, $lift, $support)
    {
        // Formula: weighted average dari ketiga metrik
        // Support: 40%, Confidence: 35%, Lift: 25%
        return round(
            ($support * 0.4) + 
            ($confidence * 0.35) + 
            ($lift * 10 * 0.25), // Lift dikali 10 untuk normalisasi
            2
        );
    }
}