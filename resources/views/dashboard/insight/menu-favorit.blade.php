@extends('layouts.app')

@section('title', 'Prediksi Menu Favorit - AI Analysis')

@section('content')

<!-- Alert Notification -->
<div id="alertContainer" class="fixed top-4 right-4 z-50 space-y-3 w-80">
    <!-- Alert will appear here dynamically -->
</div>

<!-- Page Title + Action -->
<div class="mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <h1 class="text-4xl font-bold text-gray-800">Prediksi Menu Favorit</h1>
        <div class="flex gap-2">
            <button onclick="refreshPredictions()" class="px-4 py-2 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] flex items-center gap-2">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                Refresh Prediksi
            </button>
            <button onclick="exportPredictions()" class="px-4 py-2 bg-white text-green-500 border border-green-500 rounded-lg hover:bg-green-50 flex items-center gap-2">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                Ekspor
            </button>
        </div>
    </div>
</div>

<!-- Card: Outlet Info + AI Status -->
<div class="bg-white rounded-md p-4 shadow-md mb-4 flex flex-col md:flex-row md:items-center md:justify-between">
    <!-- Kiri: Outlet Info -->
    <div class="mb-3 md:mb-0 flex items-start gap-2">
        <i data-lucide="store" class="w-5 h-5 text-gray-600 mt-1"></i>
        <div>
            <h4 class="text-lg font-semibold text-gray-800">Menampilkan laporan untuk: <span id="outletName">MCoffee - Pusat</span></h4>
            <p class="text-sm text-gray-600">Data yang ditampilkan adalah khusus untuk outlet <span id="outletNameSub">MCoffee - Pusat</span>.</p>
        </div>
    </div>
    
    <!-- Kanan: AI Status -->
    <div class="flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg border">
        <i data-lucide="brain" class="w-5 h-5 text-[#3b6b0d]"></i>
        <span class="text-sm font-medium">AI Analysis Active</span>
        <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
    </div>
</div>


<!-- Main Content -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <!-- Header + Filter -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">🏆 Ranking Prediksi Menu Favorit</h2>
            <p class="text-sm text-gray-600">Analisis AI berdasarkan data penjualan 3 bulan terakhir</p>
        </div>
        
        <!-- Filter Controls -->
        <div class="flex flex-col sm:flex-row gap-3">
            <!-- Time Range Filter -->
            <div class="relative">
                <select id="timeRange" class="pl-10 pr-8 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] appearance-none bg-white">
                    <option value="weekly">Mingguan</option>
                    <option value="monthly" selected>Bulanan</option>
                    <option value="quarterly">3 Bulanan</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>

            <!-- Category Filter -->
            <div class="relative">
                <select id="categoryFilter" class="pl-10 pr-8 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] appearance-none bg-white">
                    <option value="all">Semua Kategori</option>
                    <option value="minuman">Minuman</option>
                    <option value="makanan">Makanan</option>
                    <option value="dessert">Dessert</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="tag" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Ranking Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-700 border-b-2">
                <tr>
                    <th class="py-3 font-bold text-center w-16">Rank</th>
                    <th class="py-3 font-bold">Menu</th>
                    <th class="py-3 font-bold">Kategori</th>
                    <th class="py-3 font-bold text-right">Penjualan Aktual</th>
                    {{-- <th class="py-3 font-bold text-right">Prediksi Bulan Depan</th> --}}
                    <th class="py-3 font-bold text-center">Tren</th>
                    <th class="py-3 font-bold text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y" id="predictionTableBody">
                <!-- Data will be populated by JavaScript -->
            </tbody>
        </table>
    </div>
</div>

<!-- Recommendation Section -->
<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">💡 Rekomendasi Berdasarkan AI</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="package" class="w-5 h-5 text-green-600"></i>
                <h4 class="font-semibold text-green-800">Manajemen Stok</h4>
            </div>
            <p id="stockRecommendation" class="text-sm text-green-700">
                Memuat rekomendasi stok...
            </p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="megaphone" class="w-5 h-5 text-blue-600"></i>
                <h4 class="font-semibold text-blue-800">Promosi</h4>
            </div>
            <p id="promoRecommendation" class="text-sm text-blue-700">
                Memuat rekomendasi promosi....
            </p>
        </div>
    </div>
</div>

<script>
    // Global variables
    let predictionData = null;
    let categories = [];
    let currentTimeRange = 'monthly';
    let currentCategory = 'all';
    let currentOutletId = null;

    document.addEventListener('DOMContentLoaded', function() {
        initializeOutletId();
        initializePage();
        setupEventListeners();
    });

    function initializeOutletId() {
        const urlParams = new URLSearchParams(window.location.search);
        const outletIdFromUrl = urlParams.get('outlet_id');
        
        const outletElement = document.querySelector('[data-outlet-id]');
        const outletIdFromData = outletElement ? outletElement.dataset.outletId : null;
        
        currentOutletId = outletIdFromUrl || outletIdFromData || 1;
        
        console.log('Outlet ID yang digunakan:', currentOutletId);
    }

    async function initializePage() {
    showAlert('info', '📊 Memuat data prediksi menu favorit...');
        
        try {
            await fetchFavoriteMenus();
        } catch (error) {
            console.error('Gagal memuat data:', error);

            // Hapus alert error agar tidak muncul tulisan yang ingin dihilangkan
            // showAlert('error', 'Gagal memuat data prediksi. Menggunakan data dummy.');

            predictionData = getDummyPredictionData();
            updateOutletInfo();
            updatePredictionTable(predictionData.menu_rankings);
        }
    }


    async function fetchFavoriteMenus(days = 30, limit = 10) {
        if (!currentOutletId) {
            throw new Error('Outlet ID tidak ditemukan');
        }

        const baseUrl = window.location.origin;
        const apiUrl = `${baseUrl}/api/menu-analysis/favorite-menus?outlet_id=${currentOutletId}&days=${days}&limit=${limit}`;
        
        console.log('Fetching from:', apiUrl);

        try {
            const response = await fetch(apiUrl, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                },
                credentials: 'include'
            });

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            
            if (result.success && result.data) {
                categories = result.data.favorite_menus.category_name || [];
                populateCategoryFilter(categories);
                
                predictionData = transformApiData(result.data);
                updateOutletInfo();
                updatePredictionTable(predictionData.menu_rankings);
                showAlert('success', '✅ Data berhasil dimuat!');
                
                return result.data;
            } else {
                throw new Error(result.message || 'Gagal mengambil data');
            }
        } catch (error) {
            console.error('Error fetching data:', error);
            throw error;
        }
    }

    function populateCategoryFilter(categories) {
        const categoryFilter = document.getElementById('categoryFilter');
        
        if (!categoryFilter) return;
        
        categoryFilter.innerHTML = '<option value="all">Semua Kategori</option>';
        
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.slug || category.name.toLowerCase();
            option.textContent = category.name;
            categoryFilter.appendChild(option);
        });
    }

    function transformApiData(apiData) {
        const menuRankings = apiData.favorite_menus.map((menu, index) => {
            const predictedSales = calculatePrediction(menu.total_quantity, menu.order_frequency);
            const categorySlug = menu.category_name 
                ? menu.category_name.toLowerCase().replace(/\s+/g, '-')
                : 'uncategorized';
            
            return {
                rank: index + 1,
                menu_name: menu.name,
                category: menu.category_name || 'Uncategorized',
                category_slug: categorySlug,
                actual_sales: menu.total_quantity,
                predicted_sales: predictedSales,
                trend: determineTrend(menu.order_frequency),
                trend_percentage: menu.order_frequency,
                description: generateDescription(menu),
                price: menu.price,
                total_revenue: menu.total_revenue,
                avg_quantity_per_order: menu.avg_quantity_per_order,
                order_count: menu.order_count
            };
        });

        return {
            summary: {
                outlet_name: `Outlet ${currentOutletId}`,
                period_days: apiData.period.days,
                total_orders: apiData.total_orders,
                start_date: apiData.period.start_date,
                end_date: apiData.period.end_date
            },
            menu_rankings: menuRankings,
            categories: apiData.categories || [],
            ai_insight: generateAiInsight(apiData)
        };
    }

    function calculatePrediction(totalQuantity, orderFrequency) {
        const growthFactor = orderFrequency > 15 ? 1.1 : 1.0;
        return Math.round(totalQuantity * growthFactor);
    }

    function determineTrend(orderFrequency) {
        if (orderFrequency > 20) return 'up';
        if (orderFrequency < 10) return 'down';
        return 'stable';
    }

    function generateDescription(menu) {
        const descParts = [];
        
        if (menu.total_quantity > 300) descParts.push('Penjualan sangat tinggi');
        else if (menu.total_quantity > 150) descParts.push('Penjualan tinggi');
        
        if (menu.order_frequency > 20) descParts.push('Sering dipesan');
        if (menu.avg_quantity_per_order > 2) descParts.push('Banyak pembelian per transaksi');
        
        return descParts.length > 0 ? descParts.join(', ') : 'Penjualan standar';
    }

    function generateAiInsight(apiData) {
        if (!apiData.favorite_menus || apiData.favorite_menus.length === 0) {
            return "Tidak ada data yang cukup untuk analisis AI.";
        }

        const topMenu = apiData.favorite_menus[0];
        const totalRevenue = apiData.favorite_menus.reduce((sum, menu) => sum + menu.total_revenue, 0);
        
        return `${topMenu.name} merupakan menu terlaris dengan ${topMenu.total_quantity} terjual (${topMenu.order_frequency}% dari total pesanan). 
                Total pendapatan dari ${apiData.favorite_menus.length} menu teratas: Rp ${totalRevenue.toLocaleString('id-ID')}. 
                Disarankan fokus pada manajemen stok untuk menu-menu teratas.`;
    }

    // function getDummyPredictionData() {
    //     return {
    //         summary: {
    //             outlet_name: "MCoffee - Pusat",
    //             period_days: 30,
    //             total_orders: 150,
    //             start_date: new Date(Date.now() - 30 * 24 * 60 * 60 * 1000).toISOString().split('T')[0],
    //             end_date: new Date().toISOString().split('T')[0]
    //         },
    //         menu_rankings: [
    //             {
    //                 rank: 1,
    //                 menu_name: 'Ice Coffee Latte',
    //                 category: 'Minuman',
    //                 actual_sales: 350,
    //                 predicted_sales: 380,
    //                 trend: 'up',
    //                 trend_percentage: 8.6,
    //                 description: 'Konsisten menjadi favorit'
    //             },
    //             {
    //                 rank: 2,
    //                 menu_name: 'Americano',
    //                 category: 'Minuman',
    //                 actual_sales: 290,
    //                 predicted_sales: 250,
    //                 trend: 'down',
    //                 trend_percentage: -13.8,
    //                 description: 'Sedikit penurunan tren'
    //             },
    //         ],
    //         categories: [
    //             { name: 'Minuman', slug: 'minuman' },
    //             { name: 'Makanan', slug: 'makanan' },
    //             { name: 'Dessert', slug: 'dessert' }
    //         ],
    //         ai_insight: "Data dari API tidak tersedia. Menampilkan data contoh."
    //     };
    // }

    function setupEventListeners() {
        document.getElementById('timeRange').addEventListener('change', async function(e) {
            currentTimeRange = e.target.value;
            
            const daysMap = {
                'weekly': 7,
                'monthly': 30,
                'quarterly': 90
            };
            
            const days = daysMap[currentTimeRange] || 30;
            
            showAlert('info', `Memuat data ${getTimeRangeText(currentTimeRange)}...`);
            await fetchFavoriteMenus(days);
        });

        document.getElementById('categoryFilter').addEventListener('change', function(e) {
            currentCategory = e.target.value;
            filterPredictionData();
            showAlert('info', `Filter kategori: ${getCategoryName(currentCategory)}`);
        });
    }

    function updateOutletInfo() {
        if (predictionData && predictionData.summary) {
            document.getElementById('outletName').textContent = predictionData.summary.outlet_name;
            document.getElementById('outletNameSub').textContent = predictionData.summary.outlet_name;
            
            const outletCard = document.querySelector('.bg-white.rounded-md.p-4.shadow-md');
            if (outletCard) {
                const periodInfo = outletCard.querySelector('.text-sm.text-gray-600');
                if (periodInfo) {
                    periodInfo.innerHTML = `Data periode: ${predictionData.summary.start_date} hingga ${predictionData.summary.end_date} (${predictionData.summary.period_days} hari). Total: ${predictionData.summary.total_orders} transaksi.`;
                }
            }
        }
    }

    function updatePredictionTable(rankings) {
        const tableBody = document.getElementById('predictionTableBody');
        tableBody.innerHTML = '';

        if (!rankings || rankings.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="py-8 text-center text-gray-500">
                        <i data-lucide="search" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                        <p>Tidak ada data untuk kategori "${getCategoryName(currentCategory)}"</p>
                    </td>
                </tr>
            `;
            return;
        }

        rankings.forEach(item => {
            const trendIcon = getTrendIcon(item.trend);
            const trendColor = getTrendColor(item.trend);
            const medal = getRankMedal(item.rank);

            const row = document.createElement('tr');
            row.className = 'hover:bg-gray-50 transition-colors duration-200';
            row.innerHTML = `
                <td class="py-4 text-center">
                    <div class="flex items-center justify-center">
                        ${medal}
                        <span class="font-bold ${medal ? 'text-white text-sm' : 'text-gray-700'}">${item.rank}</span>
                    </div>
                </td>
                <td class="py-4">
                    <div class="font-medium">${item.menu_name}</div>
                    <div class="text-xs text-gray-500">${item.description}</div>
                </td>
                <td class="py-4">
                    <span class="px-2 py-1 text-xs rounded-full ${getCategoryColor(item.category)}">
                        ${item.category}
                    </span>
                </td>
                <td class="py-4 text-right font-semibold">${item.actual_sales.toLocaleString('id-ID')}</td>
                <td class="py-4 text-center">
                    <div class="flex items-center justify-center gap-1 ${trendColor}">
                        ${trendIcon}
                        <span class="text-xs font-medium">${item.trend_percentage > 0 ? '+' : ''}${item.trend_percentage.toFixed(1)}%</span>
                    </div>
                </td>
                <td class="py-4 text-center">
                    <button onclick="viewMenuDetails('${item.menu_name}')" 
                            class="px-3 py-1 text-xs bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] transition-colors flex items-center gap-1">
                        <i data-lucide="bar-chart-3" class="w-3 h-3"></i>
                        Detail
                    </button>
                </td>
            `;
            tableBody.appendChild(row);
        });

        updateAiRecommendations(rankings);

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function updateAiRecommendations(rankings) {
        if (!rankings || rankings.length === 0) {
            // Jika tidak ada data
            document.getElementById('stockRecommendation').innerHTML = 
                'Belum ada data untuk memberikan rekomendasi stok.';
            document.getElementById('promoRecommendation').innerHTML = 
                'Belum ada data untuk memberikan rekomendasi promosi.';
            return;
        }

        // Ambil menu teratas
        const topMenu = rankings[0];
        const secondMenu = rankings[1];
        const thirdMenu = rankings[2];
        
        // Filter menu dengan tren naik
        const growingMenus = rankings.filter(m => m.trend === 'up' && m.trend_percentage > 5);
        
        // Ambil kategori dari top 3 menu
        const topCategories = [...new Set(rankings.slice(0, 3).map(m => m.category))];
        
        // ===== UPDATE MANAJEMEN STOK =====
        const stockElement = document.getElementById('stockRecommendation');
        if (stockElement) {
            // Buat daftar menu top untuk stok
            const topMenusForStock = rankings.slice(0, 2).map(m => m.menu_name);
            
            stockElement.innerHTML = `
                Tingkatkan stok bahan baku untuk <strong>${topMenusForStock[0]}</strong> 
                ${topMenusForStock[1] ? `dan <strong>${topMenusForStock[1]}</strong>` : ''}
                yang merupakan menu terlaris. 
                Fokus pada kategori <strong>${topCategories.join(', ')}</strong> 
                dengan total penjualan <strong>${topMenu.actual_sales.toLocaleString('id-ID')}</strong> unit.
            `;
        }

        // ===== UPDATE PROMOSI =====
        const promoElement = document.getElementById('promoRecommendation');
        if (promoElement) {
            if (growingMenus.length > 0) {
                // Jika ada menu dengan tren naik, promosikan menu tersebut
                const promoMenu1 = growingMenus[0];
                const promoMenu2 = growingMenus[1] || rankings[1]; // Fallback ke menu ranking 2
                
                promoElement.innerHTML = `
                    Fokus promosi pada <strong>${promoMenu1.menu_name}</strong> 
                    ${promoMenu2 ? `dan <strong>${promoMenu2.menu_name}</strong>` : ''} 
                    yang menunjukkan tren pertumbuhan 
                    <strong>${promoMenu1.trend === 'up' ? '+' : ''}${promoMenu1.trend_percentage.toFixed(1)}%</strong> 
                    untuk maksimalkan penjualan.
                `;
            } else {
                // Jika tidak ada menu trending up, promosikan top menu
                promoElement.innerHTML = `
                    Fokus promosi pada <strong>${topMenu.menu_name}</strong> 
                    ${secondMenu ? `dan <strong>${secondMenu.menu_name}</strong>` : ''} 
                    sebagai menu terlaris dengan total penjualan 
                    <strong>${topMenu.actual_sales.toLocaleString('id-ID')}</strong> unit 
                    untuk mempertahankan dominasi pasar.
                `;
            }
        }
    }

    function generateDetailedRecommendations(rankings) {
        if (!rankings || rankings.length === 0) return null;

        const topMenu = rankings[0];
        const growingMenus = rankings.filter(m => m.trend === 'up' && m.trend_percentage > 5);
        const decliningMenus = rankings.filter(m => m.trend === 'down' && m.trend_percentage < -5);
        
        // Hitung total revenue dari top 5 menu
        const topRevenue = rankings.slice(0, 5).reduce((sum, m) => sum + (m.total_revenue || 0), 0);
        
        // Analisis kategori terlaris
        const categoryStats = rankings.reduce((acc, menu) => {
            if (!acc[menu.category]) {
                acc[menu.category] = { count: 0, totalSales: 0, revenue: 0 };
            }
            acc[menu.category].count++;
            acc[menu.category].totalSales += menu.actual_sales;
            acc[menu.category].revenue += (menu.total_revenue || 0);
            return acc;
        }, {});
        
        const topCategory = Object.entries(categoryStats)
            .sort((a, b) => b[1].totalSales - a[1].totalSales)[0];

        return {
            stockManagement: {
                primaryFocus: topMenu.menu_name,
                secondaryFocus: rankings[1]?.menu_name,
                category: topCategory[0],
                estimatedDemand: topMenu.predicted_sales
            },
            promotion: {
                growingMenus: growingMenus.slice(0, 2),
                topPerformers: rankings.slice(0, 2),
                shouldFocusOnGrowth: growingMenus.length > 0
            },
            warnings: {
                decliningMenus: decliningMenus.slice(0, 2),
                needsAttention: decliningMenus.length > 0
            },
            financialInsight: {
                topRevenue: topRevenue,
                bestPerformer: topMenu.menu_name,
                revenueContribution: ((topMenu.total_revenue || 0) / topRevenue * 100).toFixed(1)
            }
        };
    }

    function displayDetailedInsights() {
        if (!predictionData || !predictionData.menu_rankings) return;
        
        const insights = generateDetailedRecommendations(predictionData.menu_rankings);
        
        console.log('Detail Insights:', insights);
        
        // Bisa ditampilkan di modal atau section tambahan
        return insights;
    }

    function filterPredictionData() {
        if (!predictionData || !predictionData.menu_rankings) return;
        
        let filteredData = [...predictionData.menu_rankings];

        if (currentCategory !== 'all') {
            filteredData = filteredData.filter(item => {
                const itemSlug = item.category_slug || item.category.toLowerCase().replace(/\s+/g, '-');
                return itemSlug === currentCategory;
            });
        }

        updatePredictionTable(filteredData);
    }

    function getCategoryName(slug) {
        if (slug === 'all') return 'Semua Kategori';
        
        const category = categories.find(cat => 
            (cat.slug === slug) || (cat.name.toLowerCase() === slug)
        );
        
        return category ? category.name : slug;
    }

    // Helper functions
    function getTrendIcon(trend) {
        switch(trend) {
            case 'up': return '<i data-lucide="trending-up" class="w-4 h-4"></i>';
            case 'down': return '<i data-lucide="trending-down" class="w-4 h-4"></i>';
            default: return '<i data-lucide="minus" class="w-4 h-4"></i>';
        }
    }

    function getTrendColor(trend) {
        switch(trend) {
            case 'up': return 'text-green-500';
            case 'down': return 'text-red-500';
            default: return 'text-gray-500';
        }
    }

    function getCategoryColor(category) {
        const colorMap = {
            'minuman': 'bg-blue-100 text-blue-700',
            'makanan': 'bg-orange-100 text-orange-700',
            'dessert': 'bg-purple-100 text-purple-700',
            'snack': 'bg-yellow-100 text-yellow-700',
            'kopi': 'bg-brown-100 text-brown-700',
            'tea': 'bg-green-100 text-green-700'
        };
        
        const key = category.toLowerCase();
        return colorMap[key] || 'bg-gray-100 text-gray-700';
    }

    function getRankMedal(rank) {
        switch(rank) {
            case 1: return '<div class="bg-yellow-500 text-white rounded-full w-6 h-6 flex items-center justify-center mr-1 text-xs">🥇</div>';
            case 2: return '<div class="bg-gray-400 text-white rounded-full w-6 h-6 flex items-center justify-center mr-1 text-xs">🥈</div>';
            case 3: return '<div class="bg-orange-500 text-white rounded-full w-6 h-6 flex items-center justify-center mr-1 text-xs">🥉</div>';
            default: return '';
        }
    }

    function getTimeRangeText(range) {
        switch(range) {
            case 'weekly': return 'Mingguan';
            case 'monthly': return 'Bulanan';
            case 'quarterly': return '3 Bulanan';
            default: return range;
        }
    }

    async function refreshPredictions() {
        showAlert('info', '🔄 Memperbarui analisis prediksi AI...');
        
        try {
            const daysMap = {
                'weekly': 7,
                'monthly': 30,
                'quarterly': 90
            };
            const days = daysMap[currentTimeRange] || 30;
            
            await fetchFavoriteMenus(days);
        } catch (error) {
            console.error('Gagal refresh:', error);
            showAlert('error', 'Gagal memperbarui data. Coba lagi nanti.');
        }
    }

    function exportPredictions() {
        if (!predictionData || !predictionData.menu_rankings) {
            showAlert('error', 'Tidak ada data untuk diekspor');
            return;
        }
        
        showAlert('info', '📊 Menyiapkan ekspor data prediksi...');
        
        setTimeout(() => {
            const outletName = document.getElementById('outletName').textContent;
            const date = new Date().toLocaleDateString('id-ID');
            
            const csvContent = generateCSVContent();
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            
            link.setAttribute('href', url);
            link.setAttribute('download', `prediksi-menu-${outletName.replace(/\s+/g, '-')}-${date}.csv`);
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            showAlert('success', '✅ Data prediksi berhasil diekspor!');
        }, 1000);
    }

    function generateCSVContent() {
        if (!predictionData || !predictionData.menu_rankings) return '';
        
        let csv = 'Rank,Menu,Kategori,Penjualan Aktual,Prediksi Bulan Depan,Tren,Persentase Tren,Harga,Total Pendapatan\n';
        
        predictionData.menu_rankings.forEach(item => {
            csv += `${item.rank},"${item.menu_name}","${item.category}",${item.actual_sales},${item.predicted_sales},${item.trend},${item.trend_percentage}%,${item.price || 0},${item.total_revenue || 0}\n`;
        });
        
        csv += `\nPeriode:,${predictionData.summary.start_date} hingga ${predictionData.summary.end_date}\n`;
        csv += `Total Transaksi:,${predictionData.summary.total_orders}\n`;
        
        return csv;
    }

    function viewMenuDetails(menuName) {
        if (!predictionData || !predictionData.menu_rankings) return;
        
        const menu = predictionData.menu_rankings.find(m => m.menu_name === menuName);
        if (menu) {
            showAlert('success', 
                `📈 ${menu.menu_name}<br>
                Kategori: ${menu.category}<br>
                Terjual: ${menu.actual_sales} unit<br>
                Prediksi: ${menu.predicted_sales} unit<br>
                Tren: ${menu.trend} (${menu.trend_percentage > 0 ? '+' : ''}${menu.trend_percentage}%)<br>
                Harga: Rp ${(menu.price || 0).toLocaleString('id-ID')}<br>
                Pendapatan: Rp ${(menu.total_revenue || 0).toLocaleString('id-ID')}`
            );
        }
    }

    function showAlert(type, message) {
        const alertContainer = document.getElementById('alertContainer');
        const alert = document.createElement('div');
        alert.className = `px-4 py-3 rounded-lg shadow-md transform transition-all duration-300 ${
            type === 'error' ? 'bg-red-100 text-red-700 border-l-4 border-red-500' : 
            type === 'success' ? 'bg-green-100 text-[#3b6b0d] border-l-4 border-green-500' : 
            'bg-orange-100 text-orange-700 border-l-4 border-orange-500'
        }`;
        alert.innerHTML = `
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="${type === 'error' ? 'alert-circle' : 
                                    type === 'success' ? 'check-circle' : 'info'}" 
                       class="w-5 h-5"></i>
                    <span>${message}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" class="hover:opacity-70 transition-opacity">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        `;
        alertContainer.appendChild(alert);
        
        if (window.lucide) {
            window.lucide.createIcons();
        }
        
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }
</script>

<style>
    /* Smooth animations */
    .transition-colors {
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    
    .transform {
        transform: translateX(0);
    }
    
    /* Custom scrollbar */
    .overflow-x-auto::-webkit-scrollbar {
        height: 6px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    .overflow-x-auto::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }
    
    /* Hover effects */
    .hover\\:bg-gray-50:hover {
        transition: background-color 0.2s ease;
    }
</style>

@endsection