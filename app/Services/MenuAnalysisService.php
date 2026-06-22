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
    public function getFavoriteMenusOld($outletId, $days = 30, $limit = 10)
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

    public function getFavoriteMenus($outletId, $days = 30, $limit = 10)
    {
        $cacheKey = "favorite_menus_{$outletId}_{$days}_{$limit}";
        
        return Cache::remember($cacheKey, 3600, function () use ($outletId, $days, $limit) {
            $startDate = Carbon::now()->subDays($days);
            
            // Get favorite menus with recipe cost calculation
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

            // Tambahkan metrik tambahan + cost dari resep
            $favoriteMenus = $favoriteMenus->map(function ($menu) use ($totalOrders) {
                $menu->order_frequency = $totalOrders > 0 
                    ? round(($menu->unique_orders / $totalOrders) * 100, 2) 
                    : 0;
                $menu->avg_revenue_per_order = $menu->unique_orders > 0 
                    ? round($menu->total_revenue / $menu->unique_orders, 2) 
                    : 0;
                
                // Hitung cost price dari resep bahan baku
                $recipeCost = $this->calculateRecipeCost($menu->id);
                $menu->cost_price = $recipeCost['total_cost'];
                $menu->recipe_details = $recipeCost['details'];
                
                // Hitung profit margin
                if ($menu->cost_price > 0) {
                    $menu->profit_per_unit = $menu->price - $menu->cost_price;
                    $menu->profit_margin = round(($menu->profit_per_unit / $menu->price) * 100, 2);
                    $menu->total_profit = $menu->profit_per_unit * $menu->total_quantity;
                } else {
                    $menu->profit_per_unit = 0;
                    $menu->profit_margin = 0;
                    $menu->total_profit = 0;
                }
                
                return $menu;
            });

            // Get ALL categories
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

            // Generate recommendations
            $recommendations = $this->generateRecommendations($favoriteMenus, $outletId, $days);

            return [
                'period' => [
                    'start_date' => $startDate->format('Y-m-d'),
                    'end_date' => Carbon::now()->format('Y-m-d'),
                    'days' => $days
                ],
                'total_orders' => $totalOrders,
                'categories' => $allCategories,
                'favorite_menus' => $favoriteMenus,
                'recommendations' => $recommendations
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

    private function calculateRecipeCost($productId)
    {
        $recipes = DB::table('product_recipes')
            ->join('raw_materials', 'product_recipes.raw_material_id', '=', 'raw_materials.id')
            ->where('product_recipes.product_id', $productId)
            ->where('raw_materials.is_active', DB::raw('true'))
            ->select(
                'raw_materials.id',
                'raw_materials.name',
                'raw_materials.unit',
                'raw_materials.cost_per_unit',
                'product_recipes.quantity'
            )
            ->get();

        $totalCost = 0;
        $details = [];

        foreach ($recipes as $recipe) {
            $cost = $recipe->cost_per_unit * $recipe->quantity;
            $totalCost += $cost;
            
            $details[] = [
                'raw_material_id' => $recipe->id,
                'raw_material_name' => $recipe->name,
                'quantity' => $recipe->quantity,
                'unit' => $recipe->unit,
                'cost_per_unit' => $recipe->cost_per_unit,
                'subtotal_cost' => round($cost, 2)
            ];
        }

        return [
            'total_cost' => round($totalCost, 2),
            'details' => $details,
            'has_recipe' => count($details) > 0
        ];
    }

    private function generateRecommendations($favoriteMenus, $outletId, $days)
    {
        $recommendations = [
            'promotion' => [],
            'stock_management' => [],
            'raw_materials' => [],
            'business_insights' => []
        ];

        // 1. REKOMENDASI PROMOSI
        foreach ($favoriteMenus as $index => $menu) {
            // Best Seller - Promosi Bundle
            if ($index < 3) {
                $recommendations['promotion'][] = [
                    'type' => 'bundle_promo',
                    'priority' => 'high',
                    'product_id' => $menu->id,
                    'product_name' => $menu->name,
                    'reason' => "Best seller #{" . ($index + 1) . "} dengan {$menu->total_quantity} pesanan",
                    'current_performance' => [
                        'total_sold' => $menu->total_quantity,
                        'revenue' => "Rp " . number_format($menu->total_revenue, 0, ',', '.'),
                        'profit' => "Rp " . number_format($menu->total_profit, 0, ',', '.'),
                        'margin' => "{$menu->profit_margin}%"
                    ],
                    'suggestion' => "Buat paket bundling dengan menu pelengkap untuk meningkatkan nilai transaksi",
                    'estimated_impact' => "Potensi peningkatan revenue 15-25%",
                    'action_items' => [
                        "Identifikasi menu yang sering dipesan bersamaan",
                        "Buat paket combo dengan diskon 10-15%",
                        "Promosikan di jam ramai (peak hours)",
                        "Target: +20% dari current revenue"
                    ]
                ];
            }

            // High Margin - Upselling
            if ($menu->profit_margin > 60) {
                $recommendations['promotion'][] = [
                    'type' => 'upselling',
                    'priority' => 'high',
                    'product_id' => $menu->id,
                    'product_name' => $menu->name,
                    'reason' => "Profit margin sangat tinggi ({$menu->profit_margin}%)",
                    'financial_data' => [
                        'cost_price' => "Rp " . number_format($menu->cost_price, 0, ',', '.'),
                        'selling_price' => "Rp " . number_format($menu->price, 0, ',', '.'),
                        'profit_per_unit' => "Rp " . number_format($menu->profit_per_unit, 0, ',', '.'),
                        'total_profit' => "Rp " . number_format($menu->total_profit, 0, ',', '.')
                    ],
                    'suggestion' => "Maksimalkan penjualan melalui upselling dan positioning premium",
                    'estimated_impact' => "Potensi profit tambahan Rp " . number_format($menu->total_profit * 0.25, 0, ',', '.'),
                    'action_items' => [
                        "Latih staff untuk recommend produk ini",
                        "Buat visual merchandising yang menarik",
                        "Tampilkan di menu rekomendasi kasir",
                        "Highlight sebagai 'Chef's Special'"
                    ]
                ];
            }

            // Medium Performance - Flash Sale
            if ($index >= 5 && $menu->order_frequency < 30) {
                $recommendations['promotion'][] = [
                    'type' => 'flash_sale',
                    'priority' => 'medium',
                    'product_id' => $menu->id,
                    'product_name' => $menu->name,
                    'reason' => "Performa sedang, perlu boost awareness",
                    'current_data' => [
                        'order_frequency' => "{$menu->order_frequency}%",
                        'daily_average' => round($menu->total_quantity / $days, 1) . " porsi/hari"
                    ],
                    'suggestion' => "Tingkatkan awareness melalui flash sale di jam sepi",
                    'promo_recommendation' => [
                        'discount_range' => '20-30%',
                        'timing' => 'Jam sepi (14:00-17:00 atau 22:00-closing)',
                        'duration' => '2-3 jam per hari',
                        'max_profit_safe' => $menu->profit_margin > 40 ? '30% discount' : '20% discount'
                    ],
                    'estimated_impact' => "Potensi peningkatan order 30-50%",
                    'action_items' => [
                        "Jalankan promo flash sale 3x/minggu",
                        "Promosikan via social media & WhatsApp",
                        "Monitor response rate",
                        "Adjust discount jika perlu"
                    ]
                ];
            }

            // Low Margin Warning
            if ($menu->profit_margin > 0 && $menu->profit_margin < 30) {
                $recommendations['promotion'][] = [
                    'type' => 'margin_review',
                    'priority' => 'urgent',
                    'product_id' => $menu->id,
                    'product_name' => $menu->name,
                    'reason' => "⚠️ Profit margin sangat rendah ({$menu->profit_margin}%)",
                    'financial_concern' => [
                        'cost_price' => "Rp " . number_format($menu->cost_price, 0, ',', '.'),
                        'selling_price' => "Rp " . number_format($menu->price, 0, ',', '.'),
                        'profit_per_unit' => "Rp " . number_format($menu->profit_per_unit, 0, ',', '.'),
                        'risk' => 'Margin tidak sustainable untuk operasional'
                    ],
                    'suggestion' => "Review pricing atau optimasi recipe untuk meningkatkan margin",
                    'action_items' => [
                        "URGENT: Review harga jual (naik 10-15%)",
                        "Atau: Optimasi resep untuk kurangi cost",
                        "Cari supplier alternatif dengan harga lebih baik",
                        "Pertimbangkan discontinue jika tidak profitable"
                    ]
                ];
            }
        }

        // 2. REKOMENDASI STOCK MANAGEMENT (Produk Level)
        $stockRecommendations = $this->generateStockRecommendations($favoriteMenus, $days);
        $recommendations['stock_management'] = $stockRecommendations;

        // 3. REKOMENDASI RAW MATERIALS (Bahan Baku Level)
        $rawMaterialRecommendations = $this->generateRawMaterialRecommendations($favoriteMenus, $days);
        $recommendations['raw_materials'] = $rawMaterialRecommendations;

        // 4. BUSINESS INSIGHTS
        $recommendations['business_insights'] = $this->generateBusinessInsights($favoriteMenus, $days);

        return $recommendations;
    }

    private function generateStockRecommendations($favoriteMenus, $days)
    {
        $stockRecommendations = [];

        foreach ($favoriteMenus as $menu) {
            $dailyAverage = round($menu->total_quantity / $days, 2);
            $weeklyEstimate = round($dailyAverage * 7);
            $monthlyEstimate = round($dailyAverage * 30);
            $safetyStock = round($weeklyEstimate * 1.2);

            $stockRecommendations[] = [
                'product_id' => $menu->id,
                'product_name' => $menu->name,
                'category' => $menu->category_name,
                'demand_analysis' => [
                    'total_sold' => $menu->total_quantity,
                    'daily_average' => $dailyAverage,
                    'weekly_estimate' => $weeklyEstimate,
                    'monthly_estimate' => $monthlyEstimate,
                    'peak_demand' => round($dailyAverage * 1.5),
                    'trend' => $dailyAverage > 20 ? 'High Demand' : ($dailyAverage > 10 ? 'Medium' : 'Normal')
                ],
                'stock_recommendation' => [
                    'minimum_stock' => $weeklyEstimate,
                    'safety_stock' => $safetyStock,
                    'reorder_point' => round($weeklyEstimate * 0.5),
                    'max_stock' => round($weeklyEstimate * 2),
                    'order_frequency' => $dailyAverage > 20 ? 'Daily' : 'Weekly'
                ],
                'priority' => $this->calculateStockPriority($dailyAverage),
                'financial_impact' => [
                    'revenue_per_day' => "Rp " . number_format(($menu->total_revenue / $days), 0, ',', '.'),
                    'profit_per_day' => "Rp " . number_format(($menu->total_profit / $days), 0, ',', '.'),
                    'stockout_risk' => "Loss Rp " . number_format(($menu->total_revenue / $days) * 3, 0, ',', '.') . " jika out of stock 3 hari"
                ],
                'action_items' => [
                    "Monitor stock setiap " . ($dailyAverage > 20 ? 'hari' : '2 hari'),
                    "Prepare {$dailyAverage} porsi untuk besok",
                    "Weekly prep: {$weeklyEstimate} porsi",
                    $dailyAverage > 20 ? "⚠️ CRITICAL - Jangan sampai out of stock!" : "Normal monitoring"
                ]
            ];
        }

        // Summary
        $totalDailyDemand = collect($stockRecommendations)->sum('demand_analysis.daily_average');
        $criticalCount = collect($stockRecommendations)->where('priority', 'critical')->count();
        
        array_unshift($stockRecommendations, [
            'summary' => [
                'total_products' => count($stockRecommendations) - 1,
                'total_daily_demand' => round($totalDailyDemand) . " porsi/hari",
                'total_weekly_demand' => round($totalDailyDemand * 7) . " porsi/minggu",
                'critical_products' => $criticalCount,
                'high_priority_products' => collect($stockRecommendations)->where('priority', 'high')->count(),
                'overall_status' => $totalDailyDemand > 100 ? '⚠️ HIGH VOLUME' : '✓ NORMAL VOLUME',
                'recommendation' => $totalDailyDemand > 100 
                    ? "High volume operations - backup supplier WAJIB, monitoring ketat daily" 
                    : "Maintain current SOP, weekly monitoring sudah cukup"
            ]
        ]);

        return $stockRecommendations;
    }

    private function generateRawMaterialRecommendations($favoriteMenus, $days)
    {
        $rawMaterialUsage = [];

        // Aggregate semua bahan baku dari semua menu favorit
        foreach ($favoriteMenus as $menu) {
            if (!empty($menu->recipe_details)) {
                $dailySales = $menu->total_quantity / $days;
                
                foreach ($menu->recipe_details as $ingredient) {
                    $materialId = $ingredient['raw_material_id'];
                    
                    if (!isset($rawMaterialUsage[$materialId])) {
                        $rawMaterialUsage[$materialId] = [
                            'raw_material_id' => $materialId,
                            'raw_material_name' => $ingredient['raw_material_name'],
                            'unit' => $ingredient['unit'],
                            'cost_per_unit' => $ingredient['cost_per_unit'],
                            'daily_usage' => 0,
                            'weekly_usage' => 0,
                            'monthly_usage' => 0,
                            'total_cost_per_day' => 0,
                            'used_in_products' => []
                        ];
                    }

                    $dailyQuantity = $ingredient['quantity'] * $dailySales;
                    $rawMaterialUsage[$materialId]['daily_usage'] += $dailyQuantity;
                    $rawMaterialUsage[$materialId]['weekly_usage'] = $rawMaterialUsage[$materialId]['daily_usage'] * 7;
                    $rawMaterialUsage[$materialId]['monthly_usage'] = $rawMaterialUsage[$materialId]['daily_usage'] * 30;
                    $rawMaterialUsage[$materialId]['total_cost_per_day'] += $ingredient['cost_per_unit'] * $dailyQuantity;
                    
                    $rawMaterialUsage[$materialId]['used_in_products'][] = [
                        'product_name' => $menu->name,
                        'quantity_per_portion' => $ingredient['quantity'],
                        'daily_portions' => round($dailySales, 1)
                    ];
                }
            }
        }

        // Sort by daily cost (most expensive first)
        $rawMaterialUsage = collect($rawMaterialUsage)->sortByDesc('total_cost_per_day')->values();

        // Get min_stock dari database
        $recommendations = $rawMaterialUsage->map(function ($material) {
            $dbMaterial = DB::table('raw_materials')->find($material['raw_material_id']);
            $minStock = $dbMaterial ? $dbMaterial->min_stock : 0;
            
            $dailyUsage = $material['daily_usage'];
            $weeklyUsage = $material['weekly_usage'];
            $safetyStock = $weeklyUsage * 1.3; // 30% buffer
            
            return [
                'raw_material_id' => $material['raw_material_id'],
                'raw_material_name' => $material['raw_material_name'],
                'unit' => $material['unit'],
                'usage_forecast' => [
                    'daily' => round($dailyUsage, 2),
                    'weekly' => round($weeklyUsage, 2),
                    'monthly' => round($material['monthly_usage'], 2),
                    'unit' => $material['unit']
                ],
                'financial_impact' => [
                    'cost_per_unit' => "Rp " . number_format($material['cost_per_unit'], 0, ',', '.'),
                    'daily_cost' => "Rp " . number_format($material['total_cost_per_day'], 0, ',', '.'),
                    'weekly_cost' => "Rp " . number_format($material['total_cost_per_day'] * 7, 0, ',', '.'),
                    'monthly_cost' => "Rp " . number_format($material['total_cost_per_day'] * 30, 0, ',', '.')
                ],
                'stock_recommendation' => [
                    'current_min_stock' => $minStock,
                    'recommended_min_stock' => round($weeklyUsage),
                    'safety_stock' => round($safetyStock),
                    'reorder_point' => round($weeklyUsage * 0.6),
                    'order_quantity' => round($weeklyUsage * 2),
                    'status' => $minStock < $weeklyUsage ? '⚠️ Min stock terlalu rendah' : '✓ Min stock adequate'
                ],
                'priority' => $this->calculateRawMaterialPriority($dailyUsage, $material['total_cost_per_day']),
                'used_in_products' => $material['used_in_products'],
                'products_count' => count($material['used_in_products']),
                'action_items' => $this->generateRawMaterialActions($dailyUsage, $weeklyUsage, $material['total_cost_per_day'])
            ];
        });

        // Summary
        $totalDailyCost = $recommendations->sum(function ($item) {
            return floatval(str_replace(['Rp ', '.', ','], '', $item['financial_impact']['daily_cost']));
        });

        $summary = [
            'summary' => [
                'total_raw_materials' => $recommendations->count(),
                'critical_materials' => $recommendations->where('priority', 'critical')->count(),
                'high_priority_materials' => $recommendations->where('priority', 'high')->count(),
                'total_daily_cost' => "Rp " . number_format($totalDailyCost, 0, ',', '.'),
                'total_weekly_cost' => "Rp " . number_format($totalDailyCost * 7, 0, ',', '.'),
                'total_monthly_cost' => "Rp " . number_format($totalDailyCost * 30, 0, ',', '.'),
                'recommendations' => [
                    "Review supplier pricing untuk top 5 bahan baku termahal",
                    "Set up automated reorder points di sistem",
                    "Backup supplier WAJIB untuk critical materials",
                    "Weekly stock audit untuk high-priority materials"
                ]
            ]
        ];

        return array_merge([$summary], $recommendations->toArray());
    }

    private function generateBusinessInsights($favoriteMenus, $days)
    {
        $totalRevenue = $favoriteMenus->sum('total_revenue');
        $totalProfit = $favoriteMenus->sum('total_profit');
        $avgMargin = $favoriteMenus->avg('profit_margin');
        $top3Revenue = $favoriteMenus->take(3)->sum('total_revenue');

        return [
            [
                'category' => 'Revenue Concentration',
                'metric' => round(($top3Revenue / $totalRevenue) * 100, 1) . "%",
                'insight' => "Top 3 menu menghasilkan " . round(($top3Revenue / $totalRevenue) * 100, 1) . "% dari total revenue",
                'status' => $top3Revenue / $totalRevenue > 0.5 ? 'warning' : 'good',
                'recommendation' => $top3Revenue / $totalRevenue > 0.5 
                    ? "⚠️ Terlalu bergantung pada few products - diversifikasi menu recommended"
                    : "✓ Revenue distribution sehat"
            ],
            [
                'category' => 'Profitability',
                'metric' => "Rp " . number_format($totalProfit, 0, ',', '.'),
                'insight' => "Total profit dari menu favorit dengan average margin " . round($avgMargin, 1) . "%",
                'status' => $avgMargin > 50 ? 'excellent' : ($avgMargin > 35 ? 'good' : 'concern'),
                'recommendation' => $avgMargin < 35 
                    ? "⚠️ Average margin rendah - review pricing atau optimasi cost"
                    : "✓ Margin sehat - maintain current strategy"
            ],
            [
                'category' => 'Product Mix',
                'metric' => $favoriteMenus->unique('category_id')->count() . " kategori",
                'insight' => "Menu favorit tersebar di " . $favoriteMenus->unique('category_id')->count() . " kategori",
                'recommendation' => "Pastikan stock dan bahan baku merata untuk semua kategori populer"
            ],
            [
                'category' => 'Recipe Completeness',
                'metric' => $favoriteMenus->where('recipe_details', '!=', [])->count() . "/" . $favoriteMenus->count(),
                'insight' => $favoriteMenus->where('recipe_details', '!=', [])->count() . " dari " . $favoriteMenus->count() . " menu punya resep lengkap",
                'status' => $favoriteMenus->where('recipe_details', '=', [])->count() > 0 ? 'warning' : 'good',
                'recommendation' => $favoriteMenus->where('recipe_details', '=', [])->count() > 0
                    ? "⚠️ Lengkapi resep untuk semua menu agar cost tracking akurat"
                    : "✓ Semua menu punya resep - cost tracking optimal"
            ],
            [
                'category' => 'Daily Operations',
                'metric' => round($favoriteMenus->sum('total_quantity') / $days, 1) . " porsi/hari",
                'insight' => "Average " . round($favoriteMenus->sum('total_quantity') / $days, 1) . " porsi menu favorit terjual per hari",
                'recommendation' => "Gunakan data ini untuk production planning harian"
            ]
        ];
    }

    private function calculateStockPriority($dailyAverage)
    {
        if ($dailyAverage > 30) return 'critical';
        if ($dailyAverage > 15) return 'high';
        if ($dailyAverage > 5) return 'medium';
        return 'low';
    }

    private function calculateRawMaterialPriority($dailyUsage, $dailyCost)
    {
        // Critical: High usage AND high cost
        if ($dailyUsage > 500 || $dailyCost > 100000) {
            return 'critical';
        }
        
        // High: Medium-high usage or medium-high cost
        if ($dailyUsage > 200 || $dailyCost > 50000) {
            return 'high';
        }
        
        // Medium
        if ($dailyUsage > 50 || $dailyCost > 20000) {
            return 'medium';
        }
        
        return 'low';
    }

    private function generateRawMaterialActions($dailyUsage, $weeklyUsage, $dailyCost)
    {
        $actions = [];
        
        if ($dailyUsage > 500 || $dailyCost > 100000) {
            $actions[] = "⚠️ CRITICAL - Monitor stock HARIAN";
            $actions[] = "Wajib punya backup supplier";
            $actions[] = "Set automated alert saat stock < reorder point";
        } elseif ($dailyUsage > 200 || $dailyCost > 50000) {
            $actions[] = "HIGH Priority - Check stock setiap 2 hari";
            $actions[] = "Maintain safety stock minimum";
        } else {
            $actions[] = "Normal monitoring - weekly check sudah cukup";
        }
        
        $actions[] = "Order quantity: " . round($weeklyUsage * 2) . " {unit}";
        $actions[] = "Budget allocation: Rp " . number_format($dailyCost * 30, 0, ',', '.') . "/bulan";
        
        return $actions;
    }
}