@extends('layouts.app')

@section('title', 'Prediksi Tren Penjualan')

@section('content')

<!-- Alert Notification -->
<div id="alertContainer" class="fixed top-4 right-4 z-50 space-y-3 w-80">
    <!-- Alert will appear here dynamically -->
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg p-6 flex items-center gap-3">
        <div class="animate-spin rounded-full h-8 w-8 border-t-2 border-b-2 border-[#3b6b0d]"></div>
        <span class="text-gray-700 font-medium">Memuat data prediksi...</span>
    </div>
</div>

<!-- Page Title + Action -->
<div class="mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <h1 class="text-4xl font-bold text-gray-800">Prediksi Tren Penjualan</h1>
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

<!-- Date Range Selector -->
<div class="bg-white rounded-md p-4 shadow-md mb-4">
    <div class="flex flex-col md:flex-row md:items-center gap-4">
        <div class="flex items-start gap-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i data-lucide="calendar" class="w-6 h-6 text-green-600"></i>
            </div>
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-1">Pilih Periode Analisis</h4>
                <p class="text-sm text-gray-600">Pilih rentang tanggal untuk analisis prediksi</p>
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
            <h4 class="text-lg font-semibold text-gray-800">Menampilkan prediksi untuk: <span id="outletName">Loading...</span></h4>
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

<!-- Product Info Card -->
<div id="productInfoCard" class="bg-white rounded-md p-4 shadow-md mb-4 hidden">
    <!-- Product info will be loaded here -->
</div>

<!-- Summary Statistics -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Produk</p>
                <p id="productName" class="text-lg font-bold text-gray-800">-</p>
            </div>
            <i data-lucide="package" class="w-8 h-8 text-green-600"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Rata-rata Harian</p>
                <p id="meanDailySales" class="text-lg font-bold text-gray-800">-</p>
            </div>
            <i data-lucide="trending-up" class="w-8 h-8 text-blue-600"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Maksimal Harian</p>
                <p id="maxDailySales" class="text-lg font-bold text-gray-800">-</p>
            </div>
            <i data-lucide="arrow-up" class="w-8 h-8 text-red-600"></i>
        </div>
    </div>
    
    <div class="bg-white rounded-lg shadow p-4">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Hari Data</p>
                <p id="totalDays" class="text-lg font-bold text-gray-800">-</p>
            </div>
            <i data-lucide="calendar" class="w-8 h-8 text-orange-600"></i>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <!-- Header + Filter -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-800 mb-2">Grafik Prediksi Kuantitas Penjualan</h2>
            <p class="text-sm text-gray-600" id="chartSubtitle">Pilih periode tanggal untuk melihat prediksi</p>
        </div>
        
        <!-- Model Info -->
        <div class="flex items-center gap-2 bg-gray-100 text-gray-700 px-4 py-2 rounded-lg border">
            <i data-lucide="brain" class="w-5 h-5 text-[#3b6b0d]"></i>
            <span id="modelMethod" class="text-sm font-medium">-</span>
            <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>
        </div>
    </div>

    <!-- Chart Container -->
    <div class="h-96 bg-gray-50 rounded-lg p-4 mb-6">
        <canvas id="forecastChart"></canvas>
        <div id="chartNoData" class="hidden h-full flex flex-col items-center justify-center">
            <i data-lucide="bar-chart-3" class="w-12 h-12 text-gray-400 mb-3"></i>
            <p class="text-gray-500 text-center">Pilih periode tanggal untuk melihat grafik prediksi</p>
        </div>
    </div>

    <!-- Forecast Table -->
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-700 bg-gray-50">
                <tr>
                    <th class="py-3 px-4 font-bold border-b">Tanggal</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Prediksi Kuantitas</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Interval Keyakinan (Bawah)</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Interval Keyakinan (Atas)</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Rentang</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="forecastTableBody" class="text-gray-700 divide-y divide-gray-200">
                <tr id="loadingRow">
                    <td colspan="6" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600"></div>
                            <span>Pilih periode tanggal terlebih dahulu</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Model Information -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">ℹInformasi Model Prediksi</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="cpu" class="w-5 h-5 text-blue-600"></i>
                <h4 class="font-semibold text-blue-800">Metode</h4>
            </div>
            <p id="modelMethodDetail" class="text-sm text-blue-700">-</p>
        </div>
        
        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="bar-chart-3" class="w-5 h-5 text-green-600"></i>
                <h4 class="font-semibold text-green-800">AIC Score</h4>
            </div>
            <p id="aicScore" class="text-sm text-green-700">-</p>
        </div>
        
        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
            <div class="flex items-center gap-2 mb-2">
                <i data-lucide="activity" class="w-5 h-5 text-purple-600"></i>
                <h4 class="font-semibold text-purple-800">BIC Score</h4>
            </div>
            <p id="bicScore" class="text-sm text-purple-700">-</p>
        </div>
    </div>
</div>

<!-- Insights & Recommendations -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6">
    <h3 class="text-lg font-bold text-gray-800 mb-4">Insights & Rekomendasi</h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-green-50 border border-green-200 rounded-xl p-5">
            <h4 class="font-bold text-lg text-green-800 mb-3 flex items-center gap-2">
                <i data-lucide="lightbulb" class="w-5 h-5"></i>
                Analisis Prediksi
            </h4>
            <div class="space-y-3" id="predictionInsights">
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="calendar" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Pilih periode tanggal terlebih dahulu</p>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
            <h4 class="font-bold text-lg text-blue-800 mb-3 flex items-center gap-2">
                <i data-lucide="package" class="w-5 h-5"></i>
                Rekomendasi Stok
            </h4>
            <div class="space-y-3" id="stockRecommendations">
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="calendar" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Pilih periode tanggal terlebih dahulu</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    let forecastData = null;
    let forecastChart = null;

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lucide icons
        if (window.lucide) {
            lucide.createIcons();
        }
        
        // Set default dates (last 30 days)
        const endDate = new Date();
        const startDate = new Date();
        startDate.setDate(startDate.getDate() - 30);
        
        document.getElementById('startDate').value = formatDateForInput(startDate);
        document.getElementById('endDate').value = formatDateForInput(endDate);
        
        // Update outlet info on load
        updateOutletInfoFromSelection();
        
        // Setup event listeners
        setupEventListeners();
    });

    // Function to get currently selected outlet ID
    function getSelectedOutletId() {
        // First check URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const outletIdFromUrl = urlParams.get('outlet_id');
        
        if (outletIdFromUrl) {
            return outletIdFromUrl;
        }
        
        // Then check localStorage
        const savedOutletId = localStorage.getItem('selectedOutletId');
        
        if (savedOutletId) {
            return savedOutletId;
        }
        
        // Default to outlet ID 1 if nothing is found
        return 1;
    }

    // Connect to outlet selection dropdown
    function connectOutletSelectionToForecast() {
        // Listen for outlet changes in localStorage
        window.addEventListener('storage', function(event) {
            if (event.key === 'selectedOutletId') {
                updateOutletInfoFromSelection();
                fetchDataWithDates();
            }
        });
        
        // Also watch for clicks on outlet items in dropdown
        const outletListContainer = document.getElementById('outletListContainer');
        if (outletListContainer) {
            outletListContainer.addEventListener('click', function(event) {
                // Find the clicked li element
                let targetElement = event.target;
                while (targetElement && targetElement !== outletListContainer && targetElement.tagName !== 'LI') {
                    targetElement = targetElement.parentElement;
                }
                
                // If we clicked on an outlet list item
                if (targetElement && targetElement.tagName === 'LI') {
                    setTimeout(() => {
                        updateOutletInfoFromSelection();
                        fetchDataWithDates();
                    }, 100);
                }
            });
        }
    }

    // Update outlet info from selection
    async function updateOutletInfoFromSelection() {
        try {
            const outletId = getSelectedOutletId();
            const response = await fetch(`/api/outlets/${outletId}`, {
                headers: {
                    'Authorization': `Bearer ${localStorage.getItem('token')}`,
                    'Accept': 'application/json'
                }
            });
            
            const { data, success } = await response.json();
            
            if (success && data) {
                const outletNameElement = document.getElementById('outletName');
                if (outletNameElement) {
                    outletNameElement.textContent = `${data.name}`;
                }
            }
        } catch (error) {
            console.error('Failed to fetch outlet details:', error);
        }
    }

    // Format date for input field (YYYY-MM-DD)
    function formatDateForInput(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    // Format date for display
    function formatDateDisplay(dateString) {
        if (!dateString) return '-';
        try {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'short',
                year: 'numeric'
            });
        } catch (e) {
            return dateString;
        }
    }

    // Setup event listeners
    function setupEventListeners() {
        connectOutletSelectionToForecast();
    }

    // Fetch data with selected dates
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
        showAlert('info', 'Memuat data prediksi tren penjualan...');
        
        try {
            await loadForecastData(startDate, endDate);
        } catch (error) {
            console.error('Gagal memuat data:', error);
            showAlert('error', 'Gagal memuat data prediksi');
            showLoading(false);
        }
    }

    // Load forecast data from API
    async function loadForecastData(startDate, endDate) {
        try {
            const token = localStorage.getItem('token');
            if (!token) {
                showAlert('error', 'Token tidak ditemukan. Silakan login kembali.');
                window.location.href = '/login';
                return;
            }

            // Get selected outlet ID
            const outletId = getSelectedOutletId();
            
            // Build URL with parameters
            const url = `/api/menu-analysis/forecast?outlet_id=${outletId}&start_date=${startDate}&end_date=${endDate}`;
            
            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                }
            });

            if (response.status === 401) {
                showAlert('error', 'Sesi Anda telah berakhir. Silakan login kembali.');
                localStorage.removeItem('token');
                window.location.href = '/login';
                return;
            }

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.message || `HTTP error! status: ${response.status}`);
            }

            const result = await response.json();
            
            if (result.success) {
                forecastData = result;
                updateUI();
                showAlert('success', '✅ Data prediksi berhasil dimuat!');
            } else {
                throw new Error(result.message || 'Gagal memuat data');
            }
        } catch (error) {
            console.error('Error loading forecast data:', error);
            showAlert('error', 'Gagal memuat data prediksi: ' + error.message);
            showEmptyStates();
        } finally {
            showLoading(false);
        }
    }

    // Update UI with forecast data
    function updateUI() {
        if (!forecastData) {
            showEmptyStates();
            return;
        }

        // Update product info
        updateProductInfo();
        
        // Update statistics
        updateStatistics();
        
        // Update model info
        updateModelInfo();
        
        // Render forecast chart
        renderForecastChart();
        
        // Render forecast table
        renderForecastTable();
        
        // Render insights
        renderInsights();
    }

    // Update product info
    function updateProductInfo() {
        const productInfo = forecastData.product_info;
        
        if (productInfo && productInfo.product_name) {
            document.getElementById('productName').textContent = productInfo.product_name;
            
            const unit = productInfo.unit || 'unit';
            const productId = productInfo.product_id || 'N/A';
            
            const productCard = document.getElementById('productInfoCard');
            productCard.innerHTML = `
                <div class="flex items-start gap-3">
                    <div class="bg-green-100 p-2 rounded-lg">
                        <i data-lucide="package" class="w-6 h-6 text-green-600"></i>
                    </div>
                    <div class="flex-1">
                        <h4 class="text-lg font-semibold text-gray-800 mb-1">${productInfo.product_name}</h4>
                        <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-6 text-sm text-gray-600">
                            <div class="flex items-center gap-2">
                                <i data-lucide="hash" class="w-4 h-4"></i>
                                <span>ID: ${productId}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="ruler" class="w-4 h-4"></i>
                                <span>Unit: ${unit}</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <i data-lucide="calendar" class="w-4 h-4"></i>
                                <span>Periode Prediksi: ${forecastData.forecast_period} hari</span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            productCard.classList.remove('hidden');
        }
    }

    // Update statistics from API response
    function updateStatistics() {
        const stats = forecastData.historical_stats;
        
        if (stats) {
            document.getElementById('meanDailySales').textContent = 
                `${stats.mean_daily_sales.toFixed(2)} ${forecastData.product_info?.unit || 'unit'}`;
            document.getElementById('maxDailySales').textContent = 
                `${stats.max_daily_sales} ${forecastData.product_info?.unit || 'unit'}`;
            document.getElementById('totalDays').textContent = 
                `${stats.total_days} hari`;
        }
        
        // Update chart subtitle
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        document.getElementById('chartSubtitle').textContent = 
            `Prediksi kuantitas penjualan untuk ${formatDateDisplay(startDate)} hingga ${formatDateDisplay(endDate)}`;
    }

    // Update model information from API response
    function updateModelInfo() {
        const modelInfo = forecastData.model_info;
        
        if (modelInfo) {
            document.getElementById('modelMethod').textContent = modelInfo.method;
            document.getElementById('modelMethodDetail').textContent = 
                `Menggunakan metode ${modelInfo.method} untuk prediksi time series dengan order [${modelInfo.order.join(',')}]`;
            document.getElementById('aicScore').textContent = 
                `AIC: ${modelInfo.aic.toFixed(2)}`;
            document.getElementById('bicScore').textContent = 
                `BIC: ${modelInfo.bic.toFixed(2)}`;
        }
    }

    // Render forecast chart using chart_data from API
    function renderForecastChart() {
        const ctx = document.getElementById('forecastChart');
        const noDataElement = document.getElementById('chartNoData');
        
        if (!forecastData?.chart_data || !forecastData.chart_data.labels) {
            ctx.closest('div').classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const chartData = forecastData.chart_data;
        
        // Destroy existing chart if exists
        if (forecastChart) {
            forecastChart.destroy();
        }

        ctx.closest('div').classList.remove('hidden');
        noDataElement.classList.add('hidden');
        
        // Prepare data from API response
        const labels = chartData.labels.slice(-60); // Show last 60 days for better visibility
        const historicalData = chartData.datasets.historical.slice(-60);
        const forecastDataPoints = chartData.datasets.forecast.slice(-60);
        const confidenceUpper = chartData.datasets.confidence_upper.slice(-60);
        const confidenceLower = chartData.datasets.confidence_lower.slice(-60);
        
        const chartCtx = ctx.getContext('2d');
        forecastChart = new Chart(chartCtx, {
            type: 'line',
            data: {
                labels: labels.map(label => formatDateDisplay(label)),
                datasets: [
                    {
                        label: 'Data Historis',
                        data: historicalData,
                        borderColor: '#3b82f6',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.2,
                        pointRadius: 2,
                        pointHoverRadius: 4
                    },
                    {
                        label: 'Prediksi',
                        data: forecastDataPoints,
                        borderColor: '#10b981',
                        backgroundColor: 'rgba(16, 185, 129, 0.1)',
                        borderWidth: 3,
                        fill: false,
                        tension: 0.4,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Interval Keyakinan (Atas)',
                        data: confidenceUpper,
                        borderColor: 'rgba(239, 68, 68, 0.5)',
                        backgroundColor: 'rgba(239, 68, 68, 0.1)',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: '+1',
                        tension: 0.4,
                        pointRadius: 2
                    },
                    {
                        label: 'Interval Keyakinan (Bawah)',
                        data: confidenceLower,
                        borderColor: 'rgba(59, 130, 246, 0.5)',
                        backgroundColor: 'rgba(59, 130, 246, 0.1)',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        fill: false,
                        tension: 0.4,
                        pointRadius: 2
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            usePointStyle: true,
                        }
                    },
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += `${context.parsed.y.toFixed(2)} ${forecastData.product_info?.unit || 'unit'}`;
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        title: {
                            display: true,
                            text: `Kuantitas (${forecastData.product_info?.unit || 'unit'})`,
                            font: {
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            callback: function(value) {
                                return `${value} ${forecastData.product_info?.unit || 'unit'}`;
                            }
                        }
                    },
                    x: {
                        title: {
                            display: true,
                            text: 'Tanggal',
                            font: {
                                weight: 'bold'
                            }
                        },
                        ticks: {
                            maxRotation: 45,
                            minRotation: 45
                        }
                    }
                }
            }
        });
    }

    // Render forecast table
    function renderForecastTable() {
        const tbody = document.getElementById('forecastTableBody');
        const loadingRow = document.getElementById('loadingRow');
        const forecasts = forecastData.forecast_data || forecastData.data;
        
        if (!forecasts || forecasts.length === 0) {
            if (loadingRow) loadingRow.remove();
            
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400"></i>
                            <span class="font-medium">Tidak ada data prediksi</span>
                        </div>
                    </td>
                </tr>
            `;
            return;
        }

        if (loadingRow) loadingRow.remove();
        
        tbody.innerHTML = forecasts.map((forecast, index) => {
            const predictedQty = parseFloat(forecast.predicted_quantity);
            const lowerBound = parseFloat(forecast.confidence_interval_lower);
            const upperBound = parseFloat(forecast.confidence_interval_upper);
            const range = upperBound - lowerBound;
            
            // Determine confidence level based on range
            let confidenceColor = 'bg-green-100 text-green-700';
            let confidenceText = 'Tinggi';
            
            if (range > 30) {
                confidenceColor = 'bg-red-100 text-red-700';
                confidenceText = 'Rendah';
            } else if (range > 20) {
                confidenceColor = 'bg-yellow-100 text-yellow-700';
                confidenceText = 'Sedang';
            }
            
            // Check if today's date
            const today = new Date().toISOString().split('T')[0];
            const isToday = forecast.date === today;
            const rowClass = isToday ? 'bg-blue-50' : 'hover:bg-gray-50';

            return `
                <tr class="${rowClass} transition-colors duration-200">
                    <td class="py-4 px-4">
                        <div class="font-medium text-gray-800">${formatDateDisplay(forecast.date)}</div>
                        ${isToday ? '<span class="text-xs bg-blue-100 text-blue-700 px-2 py-1 rounded">Hari Ini</span>' : ''}
                    </td>
                    <td class="py-4 px-4 text-center">
                        <div class="font-bold text-lg text-gray-800">${predictedQty.toFixed(2)}</div>
                        <div class="text-xs text-gray-500">${forecastData.product_info?.unit || 'unit'}</div>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-3 py-1 bg-blue-100 text-blue-700 rounded-full text-xs font-medium">
                            ${lowerBound.toFixed(2)} ${forecastData.product_info?.unit || 'unit'}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-medium">
                            ${upperBound.toFixed(2)} ${forecastData.product_info?.unit || 'unit'}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-3 py-1 ${confidenceColor} rounded-full text-xs font-medium">
                            ${range.toFixed(2)} ${forecastData.product_info?.unit || 'unit'} (${confidenceText})
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <button onclick="setStockReminder('${forecast.date}', ${predictedQty.toFixed(2)})" 
                                class="px-3 py-1 text-xs bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] flex items-center gap-1">
                            <i data-lucide="bell" class="w-3 h-3"></i>
                            Set Reminder
                        </button>
                    </td>
                </tr>
            `;
        }).join('');
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Render insights from API response
    function renderInsights() {
        const insightsContainer = document.getElementById('predictionInsights');
        const stockContainer = document.getElementById('stockRecommendations');
        
        if (!forecastData?.analysis || !forecastData?.stock_recommendations) {
            insightsContainer.innerHTML = `
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Tidak ada data untuk analisis</p>
                </div>
            `;
            stockContainer.innerHTML = `
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Tidak ada data untuk rekomendasi</p>
                </div>
            `;
            return;
        }

        const analysis = forecastData.analysis;
        const stockRec = forecastData.stock_recommendations;
        const unit = forecastData.product_info?.unit || 'unit';
        
        // Generate insights HTML from API analysis
        let insightsHtml = '';
        
        // Trend analysis
        const trend = analysis.trend_analysis;
        insightsHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="trending-up" class="w-4 h-4 text-green-600"></i>
                </div>
                <div>
                    <div class="font-medium text-green-800 mb-1">Analisis Tren</div>
                    <div class="text-sm text-green-700">
                        ${trend.interpretation}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Arah: ${trend.direction}, Perubahan: ${trend.change_percentage}%
                    </div>
                </div>
            </div>
        `;
        
        // Forecast comparison
        const comparison = analysis.forecast_comparison;
        insightsHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-blue-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 text-blue-600"></i>
                </div>
                <div>
                    <div class="font-medium text-blue-800 mb-1">Perbandingan Prediksi</div>
                    <div class="text-sm text-blue-700">
                        ${comparison.interpretation}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Prediksi: ${comparison.average_forecast.toFixed(2)} ${unit} vs Historis: ${comparison.average_historical.toFixed(2)} ${unit}
                    </div>
                </div>
            </div>
        `;
        
        // Volatility
        const volatility = analysis.volatility;
        insightsHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-purple-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="activity" class="w-4 h-4 text-purple-600"></i>
                </div>
                <div>
                    <div class="font-medium text-purple-800 mb-1">Volatilitas</div>
                    <div class="text-sm text-purple-700">
                        ${volatility.interpretation}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Standar Deviasi: ${volatility.standard_deviation.toFixed(2)}, Koefisien Variasi: ${volatility.coefficient_of_variation.toFixed(2)}
                    </div>
                </div>
            </div>
        `;
        
        insightsContainer.innerHTML = insightsHtml;
        
        // Generate stock recommendations from API
        let stockHtml = '';
        
        // Daily stock
        const dailyStock = stockRec.daily_stock;
        stockHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-orange-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="package" class="w-4 h-4 text-orange-600"></i>
                </div>
                <div>
                    <div class="font-medium text-orange-800 mb-1">Persediaan Harian</div>
                    <div class="text-sm text-orange-700">
                        ${dailyStock.interpretation}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Minimal: ${dailyStock.minimum} ${unit}, Direkomendasikan: ${dailyStock.recommended} ${unit}
                    </div>
                </div>
            </div>
        `;
        
        // Peak period stock
        const peakStock = stockRec.peak_period_stock;
        stockHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-red-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="alert-triangle" class="w-4 h-4 text-red-600"></i>
                </div>
                <div>
                    <div class="font-medium text-red-800 mb-1">Stok Puncak</div>
                    <div class="text-sm text-red-700">
                        ${peakStock.interpretation}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Tanggal: ${formatDateDisplay(peakStock.date)}, Minimal: ${peakStock.minimum} ${unit}
                    </div>
                </div>
            </div>
        `;
        
        // Reorder point
        const reorderPoint = stockRec.reorder_point;
        stockHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="truck" class="w-4 h-4 text-green-600"></i>
                </div>
                <div>
                    <div class="font-medium text-green-800 mb-1">Titik Pemesanan Ulang</div>
                    <div class="text-sm text-green-700">
                        ${reorderPoint.interpretation}
                    </div>
                    <div class="text-xs text-gray-500 mt-1">
                        Kuantitas: ${reorderPoint.quantity} ${unit}, Lead Time: ${reorderPoint.lead_time_days} hari
                    </div>
                </div>
            </div>
        `;
        
        stockContainer.innerHTML = stockHtml;
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Set stock reminder
    function setStockReminder(date, predictedQuantity) {
        const productName = forecastData.product_info?.product_name || 'Produk';
        const unit = forecastData.product_info?.unit || 'unit';
        const formattedDate = formatDateDisplay(date);
        
        showAlert('success', `🔔 Reminder stok diset untuk ${formattedDate}: ${predictedQuantity} ${unit}`);
        
        // You can implement actual reminder functionality here
        setTimeout(() => {
            showAlert('info', `Ingatkan stok ${productName} untuk ${formattedDate} - Prediksi: ${predictedQuantity} ${unit}`);
        }, 1500);
    }

    function refreshPredictions() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            showAlert('error', 'Harap pilih tanggal mulai dan tanggal akhir terlebih dahulu');
            return;
        }
        
        fetchDataWithDates();
    }

    function exportPredictions() {
        if (!forecastData) {
            showAlert('error', '❌ Tidak ada data untuk diekspor');
            return;
        }

        showAlert('info', '📊 Menyiapkan ekspor data prediksi...');
        
        setTimeout(() => {
            const productName = forecastData.product_info?.product_name || 'Produk';
            const unit = forecastData.product_info?.unit || 'unit';
            const forecasts = forecastData.forecast_data || forecastData.data;
            
            let csv = `PREDIKSI TREN PENJUALAN - ${productName}\n\n`;
            csv += 'Tanggal Ekspor,' + new Date().toLocaleDateString('id-ID') + '\n';
            csv += 'Outlet,' + document.getElementById('outletName').textContent + '\n';
            csv += 'Model,' + forecastData.model_info?.method + '\n';
            csv += 'Order,' + forecastData.model_info?.order?.join(',') + '\n';
            csv += 'AIC,' + forecastData.model_info?.aic + '\n';
            csv += 'BIC,' + forecastData.model_info?.bic + '\n';
            csv += 'Periode Prediksi,' + forecastData.forecast_period + ' hari\n';
            csv += 'Rata-rata Historis,' + forecastData.historical_stats?.mean_daily_sales + ' ' + unit + '/hari\n';
            csv += 'Maksimal Historis,' + forecastData.historical_stats?.max_daily_sales + ' ' + unit + '\n';
            csv += 'Total Data Historis,' + forecastData.historical_stats?.total_days + ' hari\n';
            csv += 'Total Penjualan Historis,' + forecastData.historical_stats?.total_sales + ' ' + unit + '\n\n';
            
            csv += 'PREDIKSI HARIAN\n';
            csv += 'Tanggal,Prediksi Kuantitas,Interval Keyakinan (Bawah),Interval Keyakinan (Atas),Rentang\n';
            
            forecasts.forEach(f => {
                const predictedQty = parseFloat(f.predicted_quantity);
                const lowerBound = parseFloat(f.confidence_interval_lower);
                const upperBound = parseFloat(f.confidence_interval_upper);
                const range = upperBound - lowerBound;
                
                csv += `"${formatDateDisplay(f.date)}",${predictedQty.toFixed(2)},${lowerBound.toFixed(2)},${upperBound.toFixed(2)},${range.toFixed(2)}\n`;
            });
            
            csv += '\nANALISIS TREN\n';
            csv += 'Metrik,Nilai\n';
            csv += 'Arah Tren,' + forecastData.analysis?.trend_analysis?.direction + '\n';
            csv += 'Perubahan Persentase,' + forecastData.analysis?.trend_analysis?.change_percentage + '%\n';
            csv += 'Rata-rata Minggu Pertama,' + forecastData.analysis?.trend_analysis?.first_week_average + '\n';
            csv += 'Rata-rata Minggu Terakhir,' + forecastData.analysis?.trend_analysis?.last_week_average + '\n';
            
            csv += '\nREKOMENDASI STOK\n';
            csv += 'Kategori,Nilai\n';
            csv += 'Persediaan Harian Minimal,' + forecastData.stock_recommendations?.daily_stock?.minimum + ' ' + unit + '\n';
            csv += 'Persediaan Harian Direkomendasikan,' + forecastData.stock_recommendations?.daily_stock?.recommended + ' ' + unit + '\n';
            csv += 'Safety Stock,' + forecastData.stock_recommendations?.safety_stock?.quantity + ' ' + unit + '\n';
            csv += 'Reorder Point,' + forecastData.stock_recommendations?.reorder_point?.quantity + ' ' + unit + '\n';
            csv += 'Total Stok Periode,' + forecastData.stock_recommendations?.total_period_stock?.recommended + ' ' + unit + '\n';
            
            // Create and download CSV
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            
            const startDate = document.getElementById('startDate').value;
            const safeProductName = productName.replace(/\s+/g, '-');
            
            link.setAttribute('href', url);
            link.setAttribute('download', `prediksi-${safeProductName}-${startDate}.csv`);
            link.style.visibility = 'hidden';
            
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            
            showAlert('success', '✅ Data prediksi berhasil diekspor!');
        }, 1000);
    }

    function showEmptyStates() {
        document.getElementById('productName').textContent = '-';
        document.getElementById('meanDailySales').textContent = '-';
        document.getElementById('maxDailySales').textContent = '-';
        document.getElementById('totalDays').textContent = '-';
        
        document.getElementById('productInfoCard').classList.add('hidden');
        
        document.getElementById('modelMethod').textContent = '-';
        document.getElementById('modelMethodDetail').textContent = '-';
        document.getElementById('aicScore').textContent = '-';
        document.getElementById('bicScore').textContent = '-';
        
        const tbody = document.getElementById('forecastTableBody');
        const loadingRow = document.getElementById('loadingRow');
        if (loadingRow) loadingRow.remove();
        
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center gap-2">
                        <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400"></i>
                        <span class="font-medium">Tidak ada data yang tersedia</span>
                        <p class="text-sm text-gray-400">Pilih periode tanggal dan tekan "Terapkan"</p>
                    </div>
                </td>
            </tr>
        `;
        
        document.getElementById('predictionInsights').innerHTML = `
            <div class="text-center py-4 text-gray-500">
                <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                <p class="text-sm font-medium">Tidak ada data untuk analisis</p>
            </div>
        `;
        
        document.getElementById('stockRecommendations').innerHTML = `
            <div class="text-center py-4 text-gray-500">
                <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                <p class="text-sm font-medium">Tidak ada data untuk rekomendasi</p>
            </div>
        `;
        
        // Hide chart and show no data message
        const chartDiv = document.getElementById('forecastChart').closest('div');
        chartDiv.classList.add('hidden');
        document.getElementById('chartNoData').classList.remove('hidden');
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function showLoading(show) {
        const overlay = document.getElementById('loadingOverlay');
        if (show) {
            overlay.classList.remove('hidden');
        } else {
            overlay.classList.add('hidden');
        }
    }

    function showAlert(type, message) {
        const alertContainer = document.getElementById('alertContainer');
        
        // Remove existing alerts after 5 seconds
        const alerts = alertContainer.querySelectorAll('div');
        if (alerts.length > 3) {
            alerts[0].remove();
        }
        
        const alert = document.createElement('div');
        alert.className = `px-4 py-3 rounded-lg shadow-lg transform transition-all duration-300 animate-slideIn ${
            type === 'error' ? 'bg-red-50 text-red-800 border-l-4 border-red-500' : 
            type === 'success' ? 'bg-green-50 text-green-800 border-l-4 border-green-500' : 
            'bg-orange-50 text-orange-800 border-l-4 border-orange-500'
        }`;
        
        const icon = type === 'error' ? 'alert-circle' : 
                    type === 'success' ? 'check-circle' : 'info';
        
        alert.innerHTML = `
            <div class="flex items-start gap-3">
                <i data-lucide="${icon}" class="w-5 h-5 mt-0.5 flex-shrink-0"></i>
                <div class="flex-1">
                    <div class="font-medium">${message}</div>
                </div>
                <button onclick="this.parentElement.parentElement.remove()" 
                        class="text-gray-400 hover:text-gray-600 transition-colors">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </div>
        `;
        
        alertContainer.appendChild(alert);
        
        // Initialize icons in alert
        if (window.lucide) {
            lucide.createIcons();
        }
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (alert.parentNode) {
                alert.style.opacity = '0';
                alert.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    if (alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    }

    // Add CSS animation for alerts
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        .animate-slideIn {
            animation: slideIn 0.3s ease-out;
        }
    `;
    document.head.appendChild(style);
</script>

@endsection