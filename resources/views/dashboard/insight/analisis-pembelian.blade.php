@extends('layouts.app')

@section('title', 'Analisis Pola Pembelian')

@section('content')
<!-- Alert Notification -->
<div id="alertContainer" class="fixed top-4 right-4 z-50 space-y-3 w-80">
    <!-- Alert will appear here dynamically -->
</div>

<!-- Card: Outlet Info -->
<div class="bg-white rounded-md p-4 shadow-md mb-6 flex flex-col md:flex-row md:items-center md:justify-between border border-gray-200">
    <div class="mb-3 md:mb-0 flex items-start gap-3">
        <div class="bg-green-100 p-2 rounded-lg">
            <i data-lucide="store" class="w-6 h-6 text-green-600"></i>
        </div>
        <div>
            <h2 class="text-lg font-semibold text-gray-800 flex items-center gap-2">
                <span>Outlet Aktif:</span>
                <span id="outletName" class="text-green-700">Memuat...</span>
            </h2>
            <p class="text-sm text-gray-600">
                Data riwayat transaksi kas untuk outlet 
                <span id="outletLocation" class="font-medium">-</span>
            </p>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <div class="hidden md:block border-l border-gray-300 h-8"></div>
        <button onclick="changeOutlet()" class="px-4 py-2 bg-gray-100 text-gray-700 hover:bg-gray-200 rounded-lg flex items-center gap-2 transition-colors text-sm font-medium">
            <i data-lucide="store" class="w-4 h-4"></i>
            Ganti Outlet
        </button>
    </div>
</div>

<!-- Date Range Selector -->
<div class="bg-white rounded-md p-4 shadow-md mb-6 border border-gray-200">
    <div class="flex flex-col md:flex-row md:items-center gap-4">
        <div class="flex items-start gap-3">
            <div class="bg-green-100 p-2 rounded-lg">
                <i data-lucide="calendar" class="w-6 h-6 text-green-600"></i>
            </div>
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-1">Pilih Periode Analisis</h4>
                <p class="text-sm text-gray-600">Pilih rentang tanggal untuk analisis pola pembelian</p>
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

<!-- Page Title + Action -->
<div class="mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <h1 class="text-4xl font-bold text-gray-800">Analisis Pola Pembelian</h1>
        <div class="flex gap-2">
            <button onclick="refreshAnalysis()" class="px-4 py-2 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] flex items-center gap-2 transition-colors">
                <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                Refresh Analisis
            </button>
            <button onclick="exportAnalysis()" class="px-4 py-2 bg-white text-green-500 border border-green-500 rounded-lg hover:bg-green-50 flex items-center gap-2 transition-colors">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                Ekspor
            </button>
        </div>
    </div>
</div>

<!-- Card: Period Info -->
<div class="bg-white rounded-md p-4 shadow-md mb-6 border border-gray-200">
    <div class="flex items-start gap-3">
        <div class="bg-green-100 p-2 rounded-lg">
            <i data-lucide="calendar" class="w-6 h-6 text-green-600"></i>
        </div>
        <div class="flex-1">
            <h4 class="text-lg font-semibold text-gray-800 mb-1">Periode Analisis</h4>
            <div class="flex flex-col md:flex-row md:items-center gap-2 md:gap-6">
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Rentang:</span>
                    <span id="periodRange" class="font-medium text-gray-800">Pilih tanggal di atas</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Total Bundle:</span>
                    <span id="totalBundles" class="font-medium text-gray-800">-</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Outlet:</span>
                    <span id="outletInfo" class="font-medium text-gray-800">-</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Analisis Pola Pembelian -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-6 h-6 text-green-600"></i>
                Rekomendasi Bundle
            </h2>
            <p class="text-sm text-gray-600">Kombinasi produk yang sering dibeli bersama dalam satu transaksi</p>
        </div>
        
        <!-- Filter Controls -->
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative">
                <select id="confidenceFilter" class="pl-10 pr-8 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] focus:border-transparent appearance-none bg-white">
                    <option value="all">Semua Confidence</option>
                    <option value="high">Confidence Tinggi (≥ 50%)</option>
                    <option value="medium">Confidence Sedang (30-49%)</option>
                    <option value="low">Confidence Rendah (< 30%)</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
            
            <div class="relative">
                <select id="liftFilter" class="pl-10 pr-8 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] focus:border-transparent appearance-none bg-white">
                    <option value="all">Semua Lift</option>
                    <option value="high">Lift Tinggi (≥ 15)</option>
                    <option value="medium">Lift Sedang (10-14)</option>
                    <option value="low">Lift Rendah (< 10)</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="trending-up" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Rekomendasi Bundle -->
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-700 bg-gray-50">
                <tr>
                    <th class="py-3 px-4 font-bold border-b">No</th>
                    <th class="py-3 px-4 font-bold border-b">Produk 1 → Produk 2</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Frekuensi</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Confidence</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Lift</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Harga Bundle</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Rekomendasi</th>
                </tr>
            </thead>
            <tbody id="bundleTableBody" class="text-gray-700 divide-y divide-gray-200">
                <tr id="loadingRow">
                    <td colspan="7" class="py-8 text-center text-gray-500">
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

<!-- Grid for Statistics and Top Combinations -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <!-- Statistics -->
    <div class="lg:col-span-2 bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-5 h-5 text-green-600"></i>
            Statistik Analisis
        </h3>
        <p class="text-sm text-gray-600 mb-6">Ringkasan hasil analisis pola pembelian</p>
        
        <div class="space-y-4" id="statisticsContent">
            <div class="text-center py-8 text-gray-500">
                <i data-lucide="calendar" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
                <p class="font-medium">Pilih periode tanggal terlebih dahulu</p>
                <p class="text-sm text-gray-400 mt-1">Data akan muncul setelah memilih rentang tanggal</p>
            </div>
        </div>
        <div id="statisticsNoData" class="hidden text-center py-8 text-gray-500">
            <i data-lucide="bar-chart-3" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
            <p class="font-medium">Tidak ada data statistik</p>
        </div>
    </div>

    <!-- Top Combinations -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="star" class="w-5 h-5 text-yellow-600"></i>
            Kombinasi Teratas
        </h3>
        <p class="text-sm text-gray-600 mb-4">Kombinasi produk paling sering dibeli bersama</p>
        
        <div class="space-y-4" id="topCombinationsContent">
            <div class="text-center py-8 text-gray-500">
                <i data-lucide="calendar" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
                <p class="font-medium">Pilih periode tanggal terlebih dahulu</p>
                <p class="text-sm text-gray-400 mt-1">Data akan muncul setelah memilih rentang tanggal</p>
            </div>
        </div>
        <div id="topCombinationsNoData" class="hidden text-center py-8 text-gray-500">
            <i data-lucide="star" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
            <p class="font-medium">Tidak ada data kombinasi</p>
        </div>
    </div>
</div>

<!-- Peak Hours -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
        <i data-lucide="clock" class="w-5 h-5 text-blue-600"></i>
        Jam Sibuk (Peak Hours)
    </h3>
    <p class="text-sm text-gray-600 mb-4">Distribusi transaksi berdasarkan waktu</p>
    
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-700 bg-gray-50">
                <tr>
                    <th class="py-3 px-4 font-bold border-b">Rentang Waktu</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Jumlah Transaksi</th>
                </tr>
            </thead>
            <tbody id="peakHoursTableBody" class="text-gray-700 divide-y divide-gray-200">
                <tr>
                    <td colspan="2" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <i data-lucide="calendar" class="w-8 h-8 text-gray-400"></i>
                            <span>Pilih periode tanggal terlebih dahulu</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
    <div id="peakHoursNoData" class="hidden text-center py-8 text-gray-500">
        <i data-lucide="clock" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
        <p class="font-medium">Tidak ada data jam sibuk</p>
    </div>
</div>

<!-- Insights & Recommendations -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="lightbulb" class="w-6 h-6 text-yellow-600"></i>
        Insights & Rekomendasi
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-1 gap-6">
        <!-- Insights from API -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-5">
            <h4 class="font-bold text-lg text-yellow-800 mb-3 flex items-center gap-2">
                <i data-lucide="zap" class="w-5 h-5"></i>
                Insights Analisis
            </h4>
            <div class="space-y-3" id="insightsContent">
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="calendar" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Pilih periode tanggal terlebih dahulu</p>
                </div>
            </div>
            <div id="insightsNoData" class="hidden text-center py-4 text-gray-500">
                <i data-lucide="zap" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                <p class="text-sm font-medium">Tidak ada insights</p>
            </div>
        </div>
    </div>
</div>

<!-- Modal Pilih Outlet -->
<div id="outletModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 w-full max-w-md mx-4">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-bold text-gray-800">Pilih Outlet</h3>
            <button onclick="closeOutletModal()" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        
        <div class="mb-4">
            <p class="text-sm text-gray-600 mb-3">Pilih outlet untuk melihat analisis data:</p>
            <div id="outletList" class="space-y-2 max-h-64 overflow-y-auto">
                <!-- Outlet list will be loaded here -->
                <div class="text-center py-4 text-gray-500">
                    <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-green-600 mx-auto"></div>
                    <p class="text-sm mt-2">Memuat daftar outlet...</p>
                </div>
            </div>
        </div>
        
        <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
            <button onclick="closeOutletModal()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                Batal
            </button>
        </div>
    </div>
</div>

<!-- Loading Overlay -->
<div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white rounded-lg p-6 flex flex-col items-center gap-3">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-green-600"></div>
        <p class="text-gray-700 font-medium">Memuat data analisis...</p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Global variables
    let analysisData = null;
    let isLoading = false;
    let currentOutletId = null;
    let outlets = [];

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lucide icons
        if (window.lucide) {
            lucide.createIcons();
        }
        
        // Get selected outlet ID and load data
        currentOutletId = getSelectedOutletId();
        updateOutletInfo();
        
        // Set default dates (last 30 days)
        const endDate = new Date();
        const startDate = new Date();
        startDate.setDate(startDate.getDate() - 30);
        
        document.getElementById('startDate').value = formatDateForInput(startDate);
        document.getElementById('endDate').value = formatDateForInput(endDate);
        
        // Auto-fetch data on page load
        fetchDataWithDates();
        
        setupEventListeners();
    });

    // Function to get currently selected outlet ID
    function getSelectedOutletId() {
        // First check URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const outletIdFromUrl = urlParams.get('outlet_id');
        
        if (outletIdFromUrl) {
            localStorage.setItem('selectedOutletId', outletIdFromUrl);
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

    // Function to get current outlet name
    function getCurrentOutletName() {
        const outlet = outlets.find(o => o.id == currentOutletId);
        return outlet ? outlet.name : 'Outlet';
    }

    // Function to get current outlet location
    function getCurrentOutletLocation() {
        const outlet = outlets.find(o => o.id == currentOutletId);
        return outlet ? outlet.location : 'Lokasi tidak tersedia';
    }

    // Update outlet information in the UI
    function updateOutletInfo() {
        // Update outlet card
        document.getElementById('outletName').textContent = getCurrentOutletName();
        document.getElementById('outletLocation').textContent = getCurrentOutletLocation();
        
        // Update outlet info in period card
        document.getElementById('outletInfo').textContent = getCurrentOutletName();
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

    // Format currency
    function formatCurrency(amount) {
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0
        }).format(amount);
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
        showAlert('info', 'Memuat data analisis pola pembelian...');
        
        try {
            await fetchAnalysisData(startDate, endDate);
        } catch (error) {
            console.error('Gagal memuat data:', error);
            showAlert('error', 'Gagal memuat data analisis');
            showLoading(false);
        }
    }

    // Fetch data from backend API
    async function fetchAnalysisData(startDate, endDate) {
        if (isLoading) return;
        
        isLoading = true;
        showLoading(true);
        
        try {
            // Get CSRF token for Laravel
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            // Prepare headers
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            };
            
            // Add CSRF token if available
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            
            // Add Authorization token if using API authentication
            const authToken = localStorage.getItem('token') || document.querySelector('meta[name="api-token"]')?.getAttribute('content');
            if (authToken) {
                headers['Authorization'] = `Bearer ${authToken}`;
            }

            // Include outlet_id, start_date, and end_date in the request
            const url = `/api/menu-analysis/basket-menus?outlet_id=${currentOutletId}&start_date=${startDate}&end_date=${endDate}`;
            const response = await axios.get(url, { headers });
            
            if (response.data.success) {
                analysisData = response.data.data;
                updateAnalysisUI();
                showAlert('success', '✅ Data analisis berhasil dimuat!');
            } else {
                throw new Error(response.data.message || 'Gagal memuat data');
            }
        } catch (error) {
            console.error('Error fetching analysis data:', error);
            
            let errorMessage = 'Gagal memuat data analisis';
            
            if (error.response) {
                // Server responded with error status
                const status = error.response.status;
                const data = error.response.data;
                
                if (status === 401) {
                    errorMessage = 'Sesi login telah berakhir. Silakan login kembali.';
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 3000);
                } else if (status === 403) {
                    errorMessage = 'Anda tidak memiliki izin untuk mengakses data ini.';
                } else if (status === 404) {
                    errorMessage = 'Endpoint API tidak ditemukan. Periksa konfigurasi.';
                } else if (status === 422) {
                    // Validation error
                    if (data.errors) {
                        errorMessage = 'Validasi gagal: ';
                        Object.values(data.errors).forEach(err => {
                            errorMessage += err.join(', ') + ' ';
                        });
                    }
                } else if (status === 500) {
                    errorMessage = 'Terjadi kesalahan pada server. Silakan coba lagi nanti.';
                } else if (data && data.message) {
                    errorMessage = data.message;
                }
            } else if (error.request) {
                // Request made but no response
                errorMessage = 'Tidak dapat terhubung ke server. Periksa koneksi internet Anda.';
            } else {
                // Something else happened
                errorMessage = error.message;
            }
            
            showAlert('error', `❌ ${errorMessage}`);
            showEmptyStates();
        } finally {
            isLoading = false;
            showLoading(false);
        }
    }

    // Update UI with analysis data
    function updateAnalysisUI() {
        if (!analysisData) {
            showEmptyStates();
            return;
        }

        // Update period info
        const period = analysisData.period || {};
        if (period.start && period.end) {
            document.getElementById('periodRange').textContent = 
                `${formatDateDisplay(period.start)} - ${formatDateDisplay(period.end)}`;
        }
        
        // Update total bundles
        if (analysisData.bundling_opportunities) {
            document.getElementById('totalBundles').textContent = 
                analysisData.bundling_opportunities.length;
        }

        // Update outlet info
        document.getElementById('outletInfo').textContent = getCurrentOutletName();

        // Update bundle table
        renderBundleTable();

        // Update statistics
        renderStatistics();

        // Update top combinations
        renderTopCombinations();

        // Update peak hours
        renderPeakHours();

        // Update insights
        renderInsights();
    }

    // Render bundle table
    function renderBundleTable() {
        const tableBody = document.getElementById('bundleTableBody');
        const loadingRow = document.getElementById('loadingRow');
        
        if (!analysisData?.bundling_opportunities || 
            analysisData.bundling_opportunities.length === 0) {
            
            if (loadingRow) loadingRow.remove();
            
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <i data-lucide="package" class="w-8 h-8 text-gray-400"></i>
                            <span class="font-medium">Tidak ada data rekomendasi bundle</span>
                            <p class="text-sm text-gray-400">Tambah data transaksi untuk mendapatkan analisis bundle</p>
                        </div>
                    </td>
                </tr>
            `;
            
            // Reinitialize icons
            if (window.lucide) {
                lucide.createIcons();
            }
            return;
        }

        const bundles = analysisData.bundling_opportunities;
        
        let html = '';
        bundles.forEach((bundle, index) => {
            const confidence = bundle.confidence || 0;
            const lift = bundle.lift || 0;
            const frequency = bundle.frequency || 0;
            
            // Determine confidence level and color
            let confidenceLevel = 'low';
            let confidenceColor = 'bg-red-100 text-red-700';
            
            if (confidence >= 50) {
                confidenceLevel = 'high';
                confidenceColor = 'bg-green-100 text-green-700';
            } else if (confidence >= 30) {
                confidenceLevel = 'medium';
                confidenceColor = 'bg-yellow-100 text-yellow-700';
            }
            
            // Determine lift level
            let liftLevel = 'low';
            let liftColor = 'bg-gray-100 text-gray-700';
            
            if (lift >= 15) {
                liftLevel = 'high';
                liftColor = 'bg-purple-100 text-purple-700';
            } else if (lift >= 10) {
                liftLevel = 'medium';
                liftColor = 'bg-blue-100 text-blue-700';
            }
            
            // Determine recommendation color
            let recommendationColor = 'bg-gray-100 text-gray-700';
            let recommendationIcon = 'info';
            if (bundle.recommendation && bundle.recommendation.includes('SANGAT DIREKOMENDASIKAN')) {
                recommendationColor = 'bg-green-100 text-green-700';
                recommendationIcon = 'check-circle';
            } else if (bundle.recommendation && bundle.recommendation.includes('Pertimbangkan')) {
                recommendationColor = 'bg-yellow-100 text-yellow-700';
                recommendationIcon = 'alert-circle';
            }

            html += `
                <tr class="hover:bg-gray-50 transition-colors duration-200" 
                    data-confidence="${confidenceLevel}" 
                    data-lift="${liftLevel}"
                    data-confidence-value="${confidence}"
                    data-lift-value="${lift}">
                    <td class="py-4 px-4 text-center font-medium">${index + 1}</td>
                    <td class="py-4 px-4">
                        <div class="font-medium text-gray-800 mb-1">
                            <span class="text-green-600">${bundle.product_1 || bundle.products?.slice(0, 3)?.join(', ') || '-'}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 inline mx-2 text-gray-400"></i>
                            <span class="text-blue-600">${bundle.product_2 || bundle.products?.slice(3)?.join(', ') || '-'}</span>
                        </div>
                        <div class="text-xs text-gray-500">
                            ${bundle.products?.join(' → ') || 'Produk tidak tersedia'}
                        </div>
                    </td>
                    <td class="py-4 px-4 text-center font-bold">${frequency}</td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-1 ${confidenceColor} rounded text-xs font-medium">
                            ${confidence}%
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-1 ${liftColor} rounded text-xs font-medium">
                            ${lift.toFixed(1)}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center font-medium">
                        ${formatCurrency(bundle.bundle_price || 0)}
                    </td>
                    <td class="py-4 px-4 text-center">
                        <div class="flex items-center gap-1 ${recommendationColor} px-2 py-1 rounded text-xs font-medium">
                            <i data-lucide="${recommendationIcon}" class="w-3 h-3"></i>
                            ${bundle.recommendation || 'Tidak ada rekomendasi'}
                        </div>
                    </td>
                </tr>
            `;
        });

        if (loadingRow) loadingRow.remove();
        tableBody.innerHTML = html;
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Render statistics
    function renderStatistics() {
        const statsContent = document.getElementById('statisticsContent');
        const noDataElement = document.getElementById('statisticsNoData');
        
        if (!analysisData?.statistics) {
            statsContent.classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const stats = analysisData.statistics;
        
        noDataElement.classList.add('hidden');
        statsContent.classList.remove('hidden');
        
        const html = `
            <div class="space-y-4">
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="text-sm text-gray-600 mb-1">Total Transaksi</div>
                        <div class="text-2xl font-bold text-gray-800">${stats.total_transactions || 0}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="text-sm text-gray-600 mb-1">Produk Terjual</div>
                        <div class="text-2xl font-bold text-gray-800">${stats.total_products_sold || 0}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="text-sm text-gray-600 mb-1">Produk Unik</div>
                        <div class="text-2xl font-bold text-gray-800">${stats.unique_products || 0}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="text-sm text-gray-600 mb-1">Rata-rata Item/Transaksi</div>
                        <div class="text-2xl font-bold text-gray-800">${stats.avg_items_per_transaction?.toFixed(2) || 0}</div>
                    </div>
                </div>
                
                <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                    <div class="text-sm text-green-600 mb-1">Periode Analisis</div>
                    <div class="flex items-center gap-2">
                        <div class="text-lg font-bold text-green-700">
                            ${formatDateDisplay(analysisData.period?.start || '')} - ${formatDateDisplay(analysisData.period?.end || '')}
                        </div>
                        <div class="text-sm text-green-600">
                            (${analysisData.bundling_opportunities?.length || 0} bundle ditemukan)
                        </div>
                    </div>
                </div>
            </div>
        `;

        statsContent.innerHTML = html;
    }

    // Render top combinations
    function renderTopCombinations() {
        const topCombinationsContent = document.getElementById('topCombinationsContent');
        const noDataElement = document.getElementById('topCombinationsNoData');
        
        if (!analysisData?.top_combinations || analysisData.top_combinations.length === 0) {
            topCombinationsContent.classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const combinations = analysisData.top_combinations;
        
        noDataElement.classList.add('hidden');
        topCombinationsContent.classList.remove('hidden');
        
        let html = '';
        combinations.forEach((combo, index) => {
            const support = combo.support || 0;
            
            // Determine support color
            let supportColor = 'bg-gray-100 text-gray-700';
            if (support >= 15) {
                supportColor = 'bg-green-100 text-green-700';
            } else if (support >= 10) {
                supportColor = 'bg-yellow-100 text-yellow-700';
            }
            
            html += `
                <div class="border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors">
                    <div class="flex items-start justify-between mb-2">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-medium">
                                    #${index + 1}
                                </span>
                            </div>
                            <h4 class="font-bold text-gray-800 mb-1">Kombinasi ${index + 1}</h4>
                            <div class="text-sm text-gray-600 mb-3">
                                ${combo.products?.join(' + ') || 'Produk tidak tersedia'}
                            </div>
                        </div>
                    </div>
                    
                    <div class="flex items-center justify-between">
                        <div>
                            <div class="text-sm text-gray-500">Frekuensi</div>
                            <div class="font-bold text-gray-800">${combo.frequency || 0}</div>
                        </div>
                        <div>
                            <div class="text-sm text-gray-500">Support</div>
                            <div class="font-bold">
                                <span class="px-2 py-1 ${supportColor} rounded text-xs">
                                    ${support}%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        });

        topCombinationsContent.innerHTML = html;
    }

    // Render peak hours
    function renderPeakHours() {
        const tableBody = document.getElementById('peakHoursTableBody');
        const noDataElement = document.getElementById('peakHoursNoData');
        
        if (!analysisData?.peak_hours || analysisData.peak_hours.length === 0) {
            tableBody.innerHTML = '';
            noDataElement.classList.remove('hidden');
            return;
        }

        const peakHours = analysisData.peak_hours;
        
        noDataElement.classList.add('hidden');
        
        let html = '';
        peakHours.forEach((hour, index) => {
            // Determine intensity color
            let intensityColor = 'bg-gray-100 text-gray-700';
            let intensityBg = 'bg-gray-50';
            if (hour.transaction_count >= 30) {
                intensityColor = 'bg-red-100 text-red-700';
                intensityBg = 'bg-red-50';
            } else if (hour.transaction_count >= 20) {
                intensityColor = 'bg-orange-100 text-orange-700';
                intensityBg = 'bg-orange-50';
            } else if (hour.transaction_count >= 10) {
                intensityColor = 'bg-yellow-100 text-yellow-700';
                intensityBg = 'bg-yellow-50';
            }

            html += `
                <tr class="${intensityBg}">
                    <td class="py-3 px-4 font-medium">${hour.time_range || '00:00-00:00'}</td>
                    <td class="py-3 px-4 text-center">
                        <span class="px-3 py-1 ${intensityColor} rounded-full text-sm font-medium">
                            ${hour.transaction_count || 0} transaksi
                        </span>
                    </td>
                </tr>
            `;
        });

        tableBody.innerHTML = html;
    }

    // Render insights
    function renderInsights() {
        const insightsContent = document.getElementById('insightsContent');
        const noDataElement = document.getElementById('insightsNoData');
        
        if (!analysisData?.insights || analysisData.insights.length === 0) {
            insightsContent.classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const insights = analysisData.insights;
        
        noDataElement.classList.add('hidden');
        insightsContent.classList.remove('hidden');
        
        let html = '';
        insights.forEach((insight, index) => {
            // Determine icon based on insight content
            let icon = 'lightbulb';
            let iconColor = 'text-yellow-600';
            let bgColor = 'bg-yellow-100';
            
            if (insight.includes('Kombinasi terbaik') || insight.includes('SANGAT DIREKOMENDASIKAN')) {
                icon = 'star';
                iconColor = 'text-yellow-500';
                bgColor = 'bg-yellow-50';
            } else if (insight.includes('Potensi revenue') || insight.includes('Rp')) {
                icon = 'dollar-sign';
                iconColor = 'text-green-600';
                bgColor = 'bg-green-50';
            } else if (insight.includes('kombinasi memiliki lift')) {
                icon = 'trending-up';
                iconColor = 'text-blue-600';
                bgColor = 'bg-blue-50';
            }

            html += `
                <div class="flex items-start gap-3">
                    <div class="${bgColor} p-2 rounded-lg flex-shrink-0">
                        <i data-lucide="${icon}" class="w-4 h-4 ${iconColor}"></i>
                    </div>
                    <div class="flex-1">
                        <div class="text-sm font-medium text-gray-800">${insight}</div>
                    </div>
                </div>
            `;
        });

        insightsContent.innerHTML = html;
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Setup event listeners
    function setupEventListeners() {
        // Filter confidence
        const confidenceFilter = document.getElementById('confidenceFilter');
        if (confidenceFilter) {
            confidenceFilter.addEventListener('change', function() {
                filterBundleTable();
            });
        }
        
        // Filter lift
        const liftFilter = document.getElementById('liftFilter');
        if (liftFilter) {
            liftFilter.addEventListener('change', function() {
                filterBundleTable();
            });
        }
    }

    // Filter bundle table
    function filterBundleTable() {
        const confidenceFilter = document.getElementById('confidenceFilter').value;
        const liftFilter = document.getElementById('liftFilter').value;
        const tableRows = document.querySelectorAll('#bundleTableBody tr[data-confidence]');
        
        if (tableRows.length === 0) return;
        
        let visibleCount = 0;
        
        tableRows.forEach(row => {
            const confidenceLevel = row.getAttribute('data-confidence');
            const liftLevel = row.getAttribute('data-lift');
            const confidenceValue = parseFloat(row.getAttribute('data-confidence-value'));
            const liftValue = parseFloat(row.getAttribute('data-lift-value'));
            
            let shouldShow = true;
            
            // Apply confidence filter
            if (confidenceFilter !== 'all') {
                switch(confidenceFilter) {
                    case 'high':
                        shouldShow = shouldShow && confidenceValue >= 50;
                        break;
                    case 'medium':
                        shouldShow = shouldShow && confidenceValue >= 30 && confidenceValue < 50;
                        break;
                    case 'low':
                        shouldShow = shouldShow && confidenceValue < 30;
                        break;
                }
            }
            
            // Apply lift filter
            if (liftFilter !== 'all') {
                switch(liftFilter) {
                    case 'high':
                        shouldShow = shouldShow && liftValue >= 15;
                        break;
                    case 'medium':
                        shouldShow = shouldShow && liftValue >= 10 && liftValue < 15;
                        break;
                    case 'low':
                        shouldShow = shouldShow && liftValue < 10;
                        break;
                }
            }
            
            row.style.display = shouldShow ? '' : 'none';
            if (shouldShow) visibleCount++;
        });
        
        if (visibleCount === 0) {
            showAlert('info', `Tidak ada bundle yang sesuai dengan filter yang dipilih`);
        }
    }

    // Fetch outlet list
    async function fetchOutletList() {
        try {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            
            const headers = {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
            };
            
            if (csrfToken) {
                headers['X-CSRF-TOKEN'] = csrfToken;
            }
            
            const authToken = localStorage.getItem('token') || document.querySelector('meta[name="api-token"]')?.getAttribute('content');
            if (authToken) {
                headers['Authorization'] = `Bearer ${authToken}`;
            }

            const response = await axios.get('/api/outlets', { headers });
            
            if (response.data.success) {
                outlets = response.data.data;
                renderOutletList();
            } else {
                throw new Error('Gagal memuat daftar outlet');
            }
        } catch (error) {
            console.error('Error fetching outlets:', error);
            showAlert('error', '❌ Gagal memuat daftar outlet');
        }
    }

    // Render outlet list in modal
    function renderOutletList() {
        const outletList = document.getElementById('outletList');
        
        if (!outlets || outlets.length === 0) {
            outletList.innerHTML = `
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="store" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm">Tidak ada outlet tersedia</p>
                </div>
            `;
            return;
        }

        let html = '';
        outlets.forEach(outlet => {
            const isActive = outlet.id == currentOutletId;
            
            html += `
                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer ${isActive ? 'bg-green-50 border-green-200' : ''}"
                     onclick="selectOutlet(${outlet.id}, '${outlet.name}')">
                    <div class="flex items-center gap-3">
                        <div class="${isActive ? 'bg-green-100 text-green-600' : 'bg-gray-100 text-gray-600'} p-2 rounded-lg">
                            <i data-lucide="store" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="font-medium text-gray-800">${outlet.name}</div>
                            <div class="text-xs text-gray-500">${outlet.location || 'Lokasi tidak tersedia'}</div>
                        </div>
                    </div>
                    ${isActive ? 
                        '<div class="flex items-center gap-2 text-green-600 text-sm font-medium">' +
                            '<i data-lucide="check" class="w-4 h-4"></i>' +
                            '<span>Aktif</span>' +
                        '</div>' : 
                        '<button class="px-3 py-1 text-sm bg-gray-100 text-gray-600 hover:bg-gray-200 rounded">Pilih</button>'
                    }
                </div>
            `;
        });

        outletList.innerHTML = html;
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Select outlet function
    function selectOutlet(outletId, outletName) {
        currentOutletId = outletId;
        localStorage.setItem('selectedOutletId', outletId);
        
        // Update URL without reloading page
        const url = new URL(window.location);
        url.searchParams.set('outlet_id', outletId);
        window.history.pushState({}, '', url);
        
        // Update UI
        updateOutletInfo();
        
        // Close modal
        closeOutletModal();
        
        // Show confirmation
        showAlert('success', `✅ Beralih ke outlet: ${outletName}`);
        
        // Refresh data with current dates
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (startDate && endDate) {
            fetchAnalysisData(startDate, endDate);
        }
    }

    // Change outlet modal
    function changeOutlet() {
        fetchOutletList();
        document.getElementById('outletModal').classList.remove('hidden');
    }

    // Close outlet modal
    function closeOutletModal() {
        document.getElementById('outletModal').classList.add('hidden');
    }

    // Refresh analysis
    function refreshAnalysis() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            showAlert('error', 'Harap pilih tanggal mulai dan tanggal akhir terlebih dahulu');
            return;
        }
        
        fetchDataWithDates();
    }

    // Export analysis
    function exportAnalysis() {
        if (!analysisData) {
            showAlert('error', '❌ Tidak ada data untuk diekspor');
            return;
        }

        showAlert('info', '📊 Menyiapkan ekspor data analisis...');
        
        // Prepare CSV data
        let csv = 'ANALISIS POLA PEMBELIAN - REKOMENDASI BUNDLE\n\n';
        csv += 'Tanggal Ekspor,' + new Date().toLocaleDateString('id-ID') + '\n';
        
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        csv += 'Periode Analisis,' + formatDateDisplay(startDate) + ' - ' + formatDateDisplay(endDate) + '\n';
        csv += 'Total Bundle,' + (analysisData.bundling_opportunities?.length || 0) + '\n';
        csv += 'Outlet,' + getCurrentOutletName() + '\n\n';
        
        // Bundle recommendations
        csv += 'REKOMENDASI BUNDLE\n';
        csv += 'No,Produk 1,Produk 2,Produk Lengkap,Frekuensi,Confidence (%),Lift,Harga Bundle,Rekomendasi\n';
        
        if (analysisData.bundling_opportunities) {
            analysisData.bundling_opportunities.forEach((bundle, index) => {
                csv += `${index + 1},"${bundle.product_1 || ''}","${bundle.product_2 || ''}","${bundle.products?.join(', ') || ''}",${bundle.frequency || 0},${bundle.confidence || 0},${bundle.lift || 0},${bundle.bundle_price || 0},"${bundle.recommendation || ''}"\n`;
            });
        }
        
        csv += '\nSTATISTIK\n';
        csv += 'Metrik,Nilai\n';
        
        if (analysisData.statistics) {
            Object.entries(analysisData.statistics).forEach(([key, value]) => {
                csv += `${key},${value}\n`;
            });
        }
        
        csv += '\nKOMBINASI TERATAS\n';
        csv += 'No,Produk,Frekuensi,Support (%)\n';
        
        if (analysisData.top_combinations) {
            analysisData.top_combinations.forEach((combo, index) => {
                csv += `${index + 1},"${combo.products?.join(', ') || ''}",${combo.frequency || 0},${combo.support || 0}\n`;
            });
        }
        
        csv += '\nJAM SIBUK\n';
        csv += 'Rentang Waktu,Jumlah Transaksi\n';
        
        if (analysisData.peak_hours) {
            analysisData.peak_hours.forEach((hour) => {
                csv += `"${hour.time_range || ''}",${hour.transaction_count || 0}\n`;
            });
        }
        
        csv += '\nINSIGHTS\n';
        csv += 'No,Insight\n';
        
        if (analysisData.insights) {
            analysisData.insights.forEach((insight, index) => {
                csv += `${index + 1},"${insight}"\n`;
            });
        }
        
        // Create and download CSV
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        const outletName = getCurrentOutletName().replace(/\s+/g, '-');
        
        link.setAttribute('href', url);
        link.setAttribute('download', `analisis-pola-pembelian-${outletName}-${startDate}-${endDate}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showAlert('success', '✅ Data analisis berhasil diekspor!');
    }

    // Show empty states
    function showEmptyStates() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (startDate && endDate) {
            document.getElementById('periodRange').textContent = 
                `${formatDateDisplay(startDate)} - ${formatDateDisplay(endDate)}`;
        }
        
        document.getElementById('totalBundles').textContent = '-';
        document.getElementById('outletInfo').textContent = getCurrentOutletName();
        
        // Show empty states for each section
        const tableBody = document.getElementById('bundleTableBody');
        const loadingRow = document.getElementById('loadingRow');
        if (loadingRow) loadingRow.remove();
        
        tableBody.innerHTML = `
            <tr>
                <td colspan="7" class="py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center gap-2">
                        <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400"></i>
                        <span class="font-medium">Tidak ada data yang tersedia</span>
                        <p class="text-sm text-gray-400">Tidak ada data untuk periode yang dipilih</p>
                    </div>
                </td>
            </tr>
        `;
        
        document.getElementById('statisticsContent').classList.add('hidden');
        document.getElementById('statisticsNoData').classList.remove('hidden');
        
        document.getElementById('topCombinationsContent').classList.add('hidden');
        document.getElementById('topCombinationsNoData').classList.remove('hidden');
        
        document.getElementById('peakHoursTableBody').innerHTML = `
            <tr>
                <td colspan="2" class="py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center gap-2">
                        <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400"></i>
                        <span class="font-medium">Tidak ada data jam sibuk</span>
                    </div>
                </td>
            </tr>
        `;
        
        document.getElementById('insightsContent').classList.add('hidden');
        document.getElementById('insightsNoData').classList.remove('hidden');
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    // Show loading overlay
    function showLoading(show) {
        const overlay = document.getElementById('loadingOverlay');
        if (show) {
            overlay.classList.remove('hidden');
        } else {
            overlay.classList.add('hidden');
        }
    }

    // Show alert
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