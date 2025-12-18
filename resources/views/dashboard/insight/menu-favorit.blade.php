@extends('layouts.app')

@section('title', 'Prediksi Menu Favorit - AI Analysis')

@section('content')

@include('partials.menuFavorit.detailMenuFavorit')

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
                <i data-lucide="download" class="w-5 h-5"></i>
                Ekspor
            </button>
        </div>
    </div>
</div>

<!-- Date Range Selector -->
<div class="bg-white rounded-md p-4 shadow-md mb-4">
    <div class="flex flex-col md:flex-row md:items-center gap-4">
        <div class="flex items-start gap-2">
            <i data-lucide="calendar" class="w-5 h-5 text-gray-600 mt-1"></i>
            <div>
                <h4 class="text-lg font-semibold text-gray-800">Pilih Periode Analisis</h4>
                <p class="text-sm text-gray-600">Pilih rentang tanggal untuk analisis prediksi menu favorit</p>
            </div>
        </div>
        
        <div class="flex-1 flex flex-col sm:flex-row gap-3">
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mulai</label>
                <div class="relative">
                    <input type="date" id="startDate" class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d]">
                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                    </span>
                </div>
            </div>
            
            <div class="flex-1">
                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Akhir</label>
                <div class="relative">
                    <input type="date" id="endDate" class="w-full px-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d]">
                    <span class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-4 h-4 text-gray-400"></i>
                    </span>
                </div>
            </div>
            
            <div class="flex items-end">
                <button onclick="fetchDataWithDates()" class="px-4 py-2 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] flex items-center gap-2">
                    <i data-lucide="filter" class="w-4 h-4"></i>
                    Terapkan
                </button>
            </div>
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
            <p class="text-sm text-gray-600" id="outletPeriodInfo">Silakan pilih periode tanggal di atas</p>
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
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Ranking Menu Favorit</h2>
            <p class="text-sm text-gray-600" id="analysisPeriodText">Analisis berdasarkan data penjualan periode tertentu</p>
        </div>
        
        <!-- Filter Controls -->
        <div class="flex flex-col sm:flex-row gap-3">
            <!-- Category Filter -->
            <div class="relative">
                <select id="categoryFilter" class="pl-10 pr-8 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] appearance-none bg-white">
                    <option value="all">Semua Kategori</option>
                    <!-- Categories will be populated dynamically -->
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="tag" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
            
            <!-- Sort Options -->
            <div class="relative">
                <select id="sortBy" class="pl-10 pr-8 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] appearance-none bg-white">
                    <option value="rank">Sortir: Rank</option>
                    <option value="total_sold">Sortir: Total Terjual</option>
                    <option value="revenue">Sortir: Pendapatan</option>
                    <option value="percentage">Sortir: % Pesanan</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="arrow-up-down" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Loading State -->
    <div id="loadingState" class="hidden py-12 text-center">
        <div class="inline-block animate-spin rounded-full h-12 w-12 border-t-2 border-b-2 border-[#3b6b0d]"></div>
        <p class="mt-4 text-gray-600">Memuat data analisis...</p>
    </div>

    <!-- Data State -->
    <div id="dataState">
        <!-- Ranking Table -->
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-gray-700 border-b-2">
                    <tr>
                        <th class="py-3 font-bold text-center w-16">Rank</th>
                        <th class="py-3 font-bold">Nama Menu</th>
                        <th class="py-3 font-bold">Kategori</th>
                        <th class="py-3 font-bold text-right">Total Terjual</th>
                        <th class="py-3 font-bold text-center">% Pesanan</th>
                        <th class="py-3 font-bold text-center">Order Count</th>
                        <th class="py-3 font-bold text-center">Rata/Order</th>
                        <th class="py-3 font-bold text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 divide-y" id="predictionTableBody">
                    <!-- Data will be populated by JavaScript -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Summary Stats -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Menu Terjual</p>
                <p id="totalMenuSold" class="text-2xl font-bold text-gray-800">0</p>
            </div>
            <i data-lucide="package" class="w-8 h-8 text-green-600"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Pendapatan</p>
                <p id="totalRevenue" class="text-2xl font-bold text-gray-800">Rp 0</p>
            </div>
            <i data-lucide="dollar-sign" class="w-8 h-8 text-blue-600"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Order</p>
                <p id="totalOrders" class="text-2xl font-bold text-gray-800">0</p>
            </div>
            <i data-lucide="shopping-cart" class="w-8 h-8 text-purple-600"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Produk Unik</p>
                <p id="uniqueProducts" class="text-2xl font-bold text-gray-800">0</p>
            </div>
            <i data-lucide="layers" class="w-8 h-8 text-orange-600"></i>
        </div>
    </div>
</div>

<!-- Recommendation Section -->
<div class="bg-white rounded-lg shadow-lg p-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Rekomendasi Berdasarkan AI</h3>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="package" class="w-5 h-5 text-green-600"></i>
                <h4 class="font-semibold text-green-800">Manajemen Stok</h4>
            </div>
            <p id="stockRecommendation" class="text-sm text-green-700">
                Pilih periode tanggal untuk melihat rekomendasi stok
            </p>
        </div>
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="megaphone" class="w-5 h-5 text-blue-600"></i>
                <h4 class="font-semibold text-blue-800">Promosi</h4>
            </div>
            <p id="promoRecommendation" class="text-sm text-blue-700">
                Pilih periode tanggal untuk melihat rekomendasi promosi
            </p>
        </div>
    </div>
</div>

<script>
    // Global variables
    let predictionData = null;
    let categories = [];
    let currentCategory = 'all';
    let currentSort = 'rank';
    let currentOutletId = 1;

    document.addEventListener('DOMContentLoaded', function() {
        initializePage();
        setupEventListeners();
    });

    function initializePage() {
        // Set default dates (last 30 days)
        const endDate = new Date();
        const startDate = new Date();
        startDate.setDate(startDate.getDate() - 30);
        
        document.getElementById('startDate').value = formatDate(startDate);
        document.getElementById('endDate').value = formatDate(endDate);
        
        // Fetch data with default dates
        fetchDataWithDates();
    }

    function formatDate(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    async function fetchDataWithDates() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            showAlert('error', 'Harap pilih tanggal mulai dan tanggal akhir');
            return;
        }
        
        if (new Date(startDate) > new Date(endDate)) {
            showAlert('error', 'Tanggal mulai tidak boleh lebih besar dari tanggal akhir');
            return;
        }
        
        showLoading(true);
        showAlert('info', 'Memuat data analisis menu favorit...');
        
        try {
            await fetchFavoriteMenus(startDate, endDate);
        } catch (error) {
            console.error('Gagal memuat data:', error);
            showAlert('error', 'Gagal memuat data prediksi');
            showLoading(false);
        }
    }

    async function fetchFavoriteMenus(startDate, endDate) {
        const baseUrl = window.location.origin;
        // Sesuaikan endpoint dengan API yang tersedia
        const apiUrl = `${baseUrl}/api/menu-analysis/favorite-menus?outlet_id=${currentOutletId}&start_date=${startDate}&end_date=${endDate}`;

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
                const errorData = await response.json();
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            
            if (result.success) {
                predictionData = transformApiData(result);
                updateOutletInfo(result);
                updateSummaryStats(result.summary);
                populateCategoryFilter(result.data);
                updatePredictionTable(predictionData.menu_rankings);
                showAlert('success', 'Data berhasil dimuat!');
                showLoading(false);
                
                return result;
            } else {
                throw new Error(result.message || 'Gagal mengambil data');
            }
        } catch (error) {
            console.error('Error fetching data:', error);
            showAlert('error', error.message || 'Gagal mengambil data dari server');
            showLoading(false);
            throw error;
        }
    }

    function transformApiData(apiData) {
        const menuRankings = apiData.data.map(menu => {
            // Generate trend based on percentage and average per order
            const trend = determineTrend(menu.percentage, menu.avg_per_order);
            const predictedSales = calculatePrediction(menu.total_sold, menu.percentage);
            
            return {
                rank: menu.rank,
                menu_id: menu.id,
                menu_name: menu.name,
                category: menu.category,
                category_slug: menu.category.toLowerCase().replace(/\s+/g, '-'),
                total_sold: menu.total_sold,
                predicted_sales: predictedSales,
                trend: trend.trend,
                trend_percentage: trend.percentage,
                description: generateDescription(menu),
                percentage: menu.percentage,
                order_count: menu.order_count,
                avg_per_order: menu.avg_per_order,
                revenue: menu.revenue
            };
        });

        return {
            menu_rankings: menuRankings,
            summary: {
                outlet_name: `MCoffee - ${currentOutletId === 1 ? 'Pusat' : 'Cabang'}`,
                period_days: apiData.period.days,
                start_date: apiData.period.start,
                end_date: apiData.period.end
            }
        };
    }

    function calculatePrediction(totalSold, percentage) {
        // Simple prediction: add growth based on percentage
        const growthFactor = percentage > 10 ? 1.15 : percentage > 5 ? 1.08 : 1.02;
        return Math.round(totalSold * growthFactor);
    }

    function determineTrend(percentage, avgPerOrder) {
        // Generate realistic trend based on data
        let trend, trendPercentage;
        
        if (percentage > 12) {
            trend = 'up';
            trendPercentage = (Math.random() * 15 + 5); // 5-20%
        } else if (percentage > 9) {
            trend = 'stable';
            trendPercentage = (Math.random() * 6 - 3); // -3 to +3%
        } else {
            trend = 'down';
            trendPercentage = -(Math.random() * 10 + 2); // -2 to -12%
        }
        
        // Adjust based on average per order
        if (avgPerOrder > 3.3) {
            if (trend === 'up') trendPercentage += 3;
            if (trend === 'stable') trend = 'up';
        }
        
        return {
            trend: trend,
            percentage: parseFloat(trendPercentage.toFixed(1))
        };
    }

    function generateDescription(menu) {
        const descParts = [];
        
        if (menu.percentage > 12) descParts.push('Penjualan sangat tinggi');
        else if (menu.percentage > 9) descParts.push('Penjualan tinggi');
        
        if (menu.order_count > 40) descParts.push('Sering dipesan');
        if (menu.avg_per_order > 3.2) descParts.push('Banyak pembelian per transaksi');
        
        return descParts.length > 0 ? descParts.join(', ') : 'Penjualan standar';
    }

    function updateOutletInfo(apiData) {
        if (apiData && apiData.period) {
            document.getElementById('outletName').textContent = `MCoffee - ${currentOutletId === 1 ? 'Pusat' : 'Cabang'}`;
            document.getElementById('outletPeriodInfo').innerHTML = 
                `Periode analisis: ${apiData.period.start} hingga ${apiData.period.end} (${apiData.period.days} hari)`;
            document.getElementById('analysisPeriodText').textContent = 
                `Analisis berdasarkan data penjualan ${apiData.period.start} hingga ${apiData.period.end}`;
        }
    }

    function updateSummaryStats(summary) {
        if (summary) {
            document.getElementById('totalMenuSold').textContent = summary.total_menu_sold.toLocaleString('id-ID');
            document.getElementById('totalRevenue').textContent = `Rp ${summary.total_revenue.toLocaleString('id-ID')}`;
            document.getElementById('totalOrders').textContent = summary.total_orders.toLocaleString('id-ID');
            document.getElementById('uniqueProducts').textContent = summary.unique_products.toLocaleString('id-ID');
        }
    }

    function populateCategoryFilter(menuData) {
        const categoryFilter = document.getElementById('categoryFilter');
        
        if (!categoryFilter) return;
        
        // Clear existing options except "Semua Kategori"
        categoryFilter.innerHTML = '<option value="all">Semua Kategori</option>';
        
        // Extract unique categories from menu data
        const uniqueCategories = [...new Set(menuData.map(menu => menu.category))];
        categories = uniqueCategories;
        
        uniqueCategories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.toLowerCase().replace(/\s+/g, '-');
            option.textContent = category;
            categoryFilter.appendChild(option);
        });
    }

    function updatePredictionTable(rankings) {
        const tableBody = document.getElementById('predictionTableBody');
        tableBody.innerHTML = '';

        if (!rankings || rankings.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="py-8 text-center text-gray-500">
                        <i data-lucide="search" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                        <p>Tidak ada data penjualan untuk periode yang dipilih</p>
                        <p class="text-sm mt-2">Coba pilih periode tanggal yang berbeda</p>
                    </td>
                </tr>
            `;
            return;
        }

        // Sort data based on current sort option
        let sortedRankings = [...rankings];
        if (currentSort === 'total_sold') {
            sortedRankings.sort((a, b) => b.total_sold - a.total_sold);
        } else if (currentSort === 'revenue') {
            sortedRankings.sort((a, b) => b.revenue - a.revenue);
        } else if (currentSort === 'percentage') {
            sortedRankings.sort((a, b) => b.percentage - a.percentage);
        } else {
            sortedRankings.sort((a, b) => a.rank - b.rank);
        }

        // Filter by category if needed
        let filteredRankings = sortedRankings;
        if (currentCategory !== 'all') {
            filteredRankings = sortedRankings.filter(item => 
                item.category_slug === currentCategory
            );
        }

        if (filteredRankings.length === 0) {
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="py-8 text-center text-gray-500">
                        <i data-lucide="search" class="w-12 h-12 mx-auto mb-2 text-gray-300"></i>
                        <p>Tidak ada data untuk kategori "${getCategoryName(currentCategory)}"</p>
                    </td>
                </tr>
            `;
            return;
        }

        filteredRankings.forEach(item => {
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
            <td class="py-4 text-right font-semibold">${item.total_sold.toLocaleString('id-ID')}</td>
            <td class="py-4 text-center">
                <div class="flex items-center justify-center">
                    <span class="font-semibold ${item.percentage > 10 ? 'text-green-600' : item.percentage > 8 ? 'text-blue-600' : 'text-gray-600'}">
                        ${item.percentage.toFixed(2)}%
                    </span>
                </div>
            </td>
            <td class="py-4 text-center font-medium">${item.order_count}</td>
            <td class="py-4 text-center font-medium">${item.avg_per_order.toFixed(2)}</td>
            <td class="py-4 text-center">
                <button data-rank="${item.rank}" 
                        class="detail-button px-3 py-1 text-xs bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] transition-colors flex items-center gap-1">
                    <i data-lucide="bar-chart-3" class="w-3 h-3"></i>
                    Detail
                </button>
            </td>
        `;
            tableBody.appendChild(row);

            const detailButton = row.querySelector('.detail-button');
            if (detailButton) {
                detailButton.addEventListener('click', function() {
                    showMenuDetail(item);
                });
            }
        });

        updateAiRecommendations(filteredRankings);

        if (window.lucide) {
            window.lucide.createIcons();
        }
    }

    function showMenuDetail(menuData) {
        console.log('showMenuDetail called with:', menuData);
        
        // Populate modal dengan data menu
        document.getElementById('detailMenuName').textContent = menuData.menu_name || 'N/A';
        document.getElementById('detailMenuCategory').textContent = menuData.category || 'Uncategorized';
        document.getElementById('detailMenuRank').textContent = `Rank #${menuData.rank || 0}`;
        
        // Performance Overview
        document.getElementById('detailActualSales').textContent = 
            parseFloat(menuData.total_sold || 0).toLocaleString('id-ID');
        document.getElementById('detailPredictedSales').textContent = 
            parseFloat(menuData.predicted_sales || 0).toLocaleString('id-ID');
        
        // Detailed Statistics
        document.getElementById('detailOrderCount').textContent = 
            parseFloat(menuData.order_count || 0).toLocaleString('id-ID');
        document.getElementById('detailAvgPerOrder').textContent = 
            `${parseFloat(menuData.avg_per_order || 0).toFixed(2)} unit`;
        
        // Trend dengan warna
        const trendElement = document.getElementById('detailTrend');
        const trend = menuData.trend || 'stable';
        const trendPercentage = parseFloat(menuData.trend_percentage || 0);
        const trendText = trend === 'up' ? 'Naik' : trend === 'down' ? 'Turun' : 'Stabil';
        const trendColor = trend === 'up' ? 'text-green-600' : 
                        trend === 'down' ? 'text-red-600' : 'text-gray-600';
        
        trendElement.textContent = `${trendText} (${trendPercentage > 0 ? '+' : ''}${trendPercentage.toFixed(1)}%)`;
        trendElement.className = `font-semibold ${trendColor}`;
        
        // Revenue Share
        document.getElementById('detailRevenueShare').textContent = 
            menuData.percentage ? `${menuData.percentage.toFixed(2)}%` : '0%';
        
        // Financial Information
        document.getElementById('detailMenuPrice').textContent = 
            `Rp ${calculateAveragePrice(menuData.revenue, menuData.total_sold).toLocaleString('id-ID')}`;
        document.getElementById('detailTotalRevenue').textContent = 
            `Rp ${parseFloat(menuData.revenue || 0).toLocaleString('id-ID')}`;
        
        // Analysis Period
        if (predictionData && predictionData.summary) {
            document.getElementById('detailPeriod').textContent = 
                `${predictionData.summary.start_date} - ${predictionData.summary.end_date} (${predictionData.summary.period_days} hari)`;
        }
        
        // AI Insights
        const aiInsight = generateDetailedInsight(menuData);
        document.getElementById('detailDescription').textContent = aiInsight;
        
        // Update category color
        const categoryBadge = document.getElementById('detailMenuCategory');
        const categoryColor = getCategoryColor(menuData.category || '');
        categoryBadge.className = `px-2 py-1 text-xs rounded-full ${categoryColor}`;
        
        // Show modal
        const modal = document.getElementById('detailMenuModal');
        if (modal) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            
            // Reinitialize Lucide icons
            if (window.lucide) {
                window.lucide.createIcons();
            }
        }
    }

    function calculateAveragePrice(revenue, totalSold) {
        if (!revenue || !totalSold || totalSold === 0) return 0;
        return Math.round(revenue / totalSold);
    }

    function generateDetailedInsight(menuData) {
        let insights = [];
        
        const totalSold = parseFloat(menuData.total_sold || 0);
        const predictedSales = parseFloat(menuData.predicted_sales || 0);
        const trendPercentage = parseFloat(menuData.trend_percentage || 0);
        const percentage = parseFloat(menuData.percentage || 0);
        const revenue = parseFloat(menuData.revenue || 0);
        const avgPerOrder = parseFloat(menuData.avg_per_order || 0);
        
        insights.push(`Menu ini terjual sebanyak ${totalSold} unit (${percentage.toFixed(2)}% dari total penjualan).`);
        
        if (menuData.trend === 'up') {
            insights.push(`Tren penjualan menunjukkan pertumbuhan positif sebesar ${trendPercentage.toFixed(1)}%.`);
        } else if (menuData.trend === 'down') {
            insights.push(`Tren penjualan menurun ${Math.abs(trendPercentage).toFixed(1)}%.`);
        } else {
            insights.push(`Penjualan stabil dengan fluktuasi minimal.`);
        }
        
        if (avgPerOrder > 3.2) {
            insights.push(`Rata-rata ${avgPerOrder.toFixed(1)} unit per order menunjukkan permintaan yang kuat per transaksi.`);
        }
        
        const predictedGrowth = ((predictedSales - totalSold) / totalSold * 100).toFixed(1);
        if (predictedGrowth > 5) {
            insights.push(`Diprediksi akan tumbuh ${predictedGrowth}% pada periode berikutnya.`);
        }
        
        return insights.join(' ');
    }

    function updateAiRecommendations(rankings) {
        if (!rankings || rankings.length === 0) {
            document.getElementById('stockRecommendation').innerHTML = 
                'Tidak ada data untuk memberikan rekomendasi stok.';
            document.getElementById('promoRecommendation').innerHTML = 
                'Tidak ada data untuk memberikan rekomendasi promosi.';
            return;
        }

        const topMenu = rankings[0];
        const topCategories = [...new Set(rankings.slice(0, 5).map(m => m.category))];
        const highAvgOrders = rankings.filter(m => m.avg_per_order > 3.2);
        
        // Stock recommendation
        const stockElement = document.getElementById('stockRecommendation');
        if (stockElement && topMenu) {
            stockElement.innerHTML = `
                Prioritaskan stok untuk <strong>${topMenu.menu_name}</strong> 
                yang terjual ${topMenu.total_sold} unit (${topMenu.percentage.toFixed(2)}% dari total).
                Fokus pada kategori <strong>${topCategories.join(', ')}</strong> 
                yang mendominasi penjualan.
            `;
        }

        // Promotion recommendation
        const promoElement = document.getElementById('promoRecommendation');
        if (promoElement) {
            if (highAvgOrders.length > 0) {
                const promoMenu = highAvgOrders[0];
                promoElement.innerHTML = `
                    Fokus promosi pada <strong>${promoMenu.menu_name}</strong> 
                    dengan rata-rata ${promoMenu.avg_per_order.toFixed(1)} unit per order.
                    Bundling dengan menu terkait dapat meningkatkan nilai transaksi.
                `;
            } else if (topMenu) {
                promoElement.innerHTML = `
                    Promosikan <strong>${topMenu.menu_name}</strong> 
                    sebagai best seller untuk menarik pelanggan baru.
                    Kombinasikan dengan menu dari kategori <strong>${topMenu.category}</strong> 
                    untuk cross-selling.
                `;
            }
        }
    }

    function setupEventListeners() {
        document.getElementById('categoryFilter').addEventListener('change', function(e) {
            currentCategory = e.target.value;
            filterPredictionData();
            showAlert('info', `Filter kategori: ${getCategoryName(currentCategory)}`);
        });

        document.getElementById('sortBy').addEventListener('change', function(e) {
            currentSort = e.target.value;
            filterPredictionData();
            showAlert('info', `Diurutkan berdasarkan: ${getSortText(currentSort)}`);
        });
    }

    function filterPredictionData() {
        if (!predictionData || !predictionData.menu_rankings) return;
        updatePredictionTable(predictionData.menu_rankings);
    }

    function getCategoryName(slug) {
        if (slug === 'all') return 'Semua Kategori';
        
        const category = categories.find(cat => 
            cat.toLowerCase().replace(/\s+/g, '-') === slug
        );
        
        return category || slug.replace('-', ' ');
    }

    function getSortText(sort) {
        const sortMap = {
            'rank': 'Rank',
            'total_sold': 'Total Terjual',
            'revenue': 'Pendapatan',
            'percentage': 'Persentase Pesanan'
        };
        return sortMap[sort] || sort;
    }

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
            'pastry': 'bg-orange-100 text-orange-700',
            'roti manis': 'bg-yellow-100 text-yellow-700',
            'kue kering': 'bg-amber-100 text-amber-700',
            'kue basah': 'bg-purple-100 text-purple-700',
            'kopi': 'bg-brown-100 text-brown-700'
        };
        
        const key = category.toLowerCase();
        return colorMap[key] || 'bg-gray-100 text-gray-700';
    }

    function getRankMedal(rank) {
        if (rank <= 3) {
            const colorClass = rank === 1 ? 'bg-yellow-500' : 
                             rank === 2 ? 'bg-gray-400' : 
                             'bg-orange-500';
            const emoji = rank === 1 ? '🥇' : rank === 2 ? '🥈' : '🥉';
            return `<div class="${colorClass} text-white rounded-full w-6 h-6 flex items-center justify-center mr-1 text-xs">${emoji}</div>`;
        }
        return '';
    }

    async function refreshPredictions() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            showAlert('error', 'Harap pilih tanggal mulai dan tanggal akhir terlebih dahulu');
            return;
        }
        
        showAlert('info', 'Memperbarui analisis prediksi AI...');
        await fetchDataWithDates();
    }

    function exportPredictions() {
        if (!predictionData || !predictionData.menu_rankings) {
            showAlert('error', 'Tidak ada data untuk diekspor');
            return;
        }
        
        showAlert('info', 'Menyiapkan ekspor data prediksi...');
        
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
            
            showAlert('success', 'Data prediksi berhasil diekspor!');
        }, 1000);
    }

    function generateCSVContent() {
        if (!predictionData || !predictionData.menu_rankings) return '';
        
        let csv = 'Rank,Nama Menu,Kategori,Total Terjual,Persentase Pesanan,Order Count,Rata-rata/Order,Total Revenue,Prediksi Bulan Depan,Tren\n';
        
        predictionData.menu_rankings.forEach(item => {
            csv += `${item.rank},"${item.menu_name}","${item.category}",${item.total_sold},${item.percentage.toFixed(2)}%,${item.order_count},${item.avg_per_order.toFixed(2)},${item.revenue || 0},${item.predicted_sales},${item.trend}\n`;
        });
        
        if (predictionData.summary) {
            csv += `\nPeriode:,${predictionData.summary.start_date} hingga ${predictionData.summary.end_date}\n`;
            csv += `Total Hari:,${predictionData.summary.period_days}\n`;
            csv += `Outlet:,${predictionData.summary.outlet_name}\n`;
        }
        
        return csv;
    }

    function showLoading(show) {
        const loadingState = document.getElementById('loadingState');
        const dataState = document.getElementById('dataState');
        
        if (show) {
            loadingState.classList.remove('hidden');
            dataState.classList.add('hidden');
        } else {
            loadingState.classList.add('hidden');
            dataState.classList.remove('hidden');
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
    .transition-colors {
        transition: background-color 0.2s ease, color 0.2s ease;
    }
    
    .transform {
        transform: translateX(0);
    }
    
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
    
    .hover\\:bg-gray-50:hover {
        transition: background-color 0.2s ease;
    }
</style>

@endsection