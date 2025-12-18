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
                    <option value="all">Semua Bundle</option>
                    <option value="high">Kepercayaan Tinggi (≥ 0.3)</option>
                    <option value="medium">Kepercayaan Sedang (0.2-0.29)</option>
                    <option value="low">Kepercayaan Rendah (< 0.2)</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
            
            <div class="relative">
                <select id="liftFilter" class="pl-10 pr-8 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] focus:border-transparent appearance-none bg-white">
                    <option value="all">Semua Lift</option>
                    <option value="high">Lift Tinggi (≥ 4)</option>
                    <option value="medium">Lift Sedang (3-3.9)</option>
                    <option value="low">Lift Rendah (< 3)</option>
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
                    <th class="py-3 px-4 font-bold border-b text-center">Support</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Confidence</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Lift</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Waktu Terbaik</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Aksi</th>
                </tr>
            </thead>
            <tbody id="bundleTableBody" class="text-gray-700 divide-y divide-gray-200">
                <tr id="loadingRow">
                    <td colspan="8" class="py-8 text-center text-gray-500">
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

<!-- Grid for Charts and Peak Hours -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Peak Hours Chart -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="clock" class="w-5 h-5 text-blue-600"></i>
            Jam Sibuk (Peak Hours)
        </h3>
        <p class="text-sm text-gray-600 mb-4">Distribusi transaksi berdasarkan waktu</p>
        <div class="h-80 bg-gray-50 rounded-lg p-4 border border-gray-200">
            <canvas id="peakHoursChart"></canvas>
            <div id="peakHoursNoData" class="hidden h-full flex flex-col items-center justify-center">
                <i data-lucide="clock" class="w-12 h-12 text-gray-400 mb-3"></i>
                <p class="text-gray-500 text-center">Pilih periode tanggal untuk melihat data</p>
            </div>
        </div>
    </div>

    <!-- Summary Statistics -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-5 h-5 text-green-600"></i>
            Statistik Analisis
        </h3>
        <p class="text-sm text-gray-600 mb-4">Ringkasan hasil analisis pola pembelian</p>
        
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
</div>

<!-- Top Bundle Recommendations -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="package" class="w-6 h-6 text-purple-600"></i>
        Top 5 Rekomendasi Bundle
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="topBundleCards">
        <div class="text-center py-8 text-gray-500 col-span-3">
            <i data-lucide="calendar" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
            <p class="font-medium">Pilih periode tanggal terlebih dahulu</p>
            <p class="text-sm text-gray-400 mt-1">Data akan muncul setelah memilih rentang tanggal</p>
        </div>
    </div>
    <div id="topBundleNoData" class="hidden text-center py-8 text-gray-500">
        <i data-lucide="package" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
        <p class="font-medium">Tidak ada rekomendasi bundle</p>
        <p class="text-sm text-gray-400 mt-1">Tambah data transaksi untuk mendapatkan rekomendasi</p>
    </div>
</div>

<!-- Insights & Recommendations -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="lightbulb" class="w-6 h-6 text-yellow-600"></i>
        Insights & Rekomendasi Bisnis
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Strategy Recommendations -->
        <div class="bg-green-50 border border-green-200 rounded-xl p-5">
            <h4 class="font-bold text-lg text-green-800 mb-3 flex items-center gap-2">
                <i data-lucide="target" class="w-5 h-5"></i>
                Strategi Promosi
            </h4>
            <div class="space-y-3" id="strategyInsights">
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="calendar" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Pilih periode tanggal terlebih dahulu</p>
                </div>
            </div>
            <div id="strategyNoData" class="hidden text-center py-4 text-gray-500">
                <i data-lucide="target" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                <p class="text-sm font-medium">Tidak ada data strategi</p>
            </div>
        </div>
        
        <!-- Operational Recommendations -->
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-5">
            <h4 class="font-bold text-lg text-blue-800 mb-3 flex items-center gap-2">
                <i data-lucide="settings" class="w-5 h-5"></i>
                Rekomendasi Operasional
            </h4>
            <div class="space-y-3" id="operationalInsights">
                <div class="text-center py-4 text-gray-500">
                    <i data-lucide="calendar" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Pilih periode tanggal terlebih dahulu</p>
                </div>
            </div>
            <div id="operationalNoData" class="hidden text-center py-4 text-gray-500">
                <i data-lucide="settings" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                <p class="text-sm font-medium">Tidak ada data operasional</p>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Global variables
    let analysisData = null;
    let peakHoursChart = null;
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
                analysisData = response.data;
                updateAnalysisUI();
                initializePeakHoursChart();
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

    function updateAnalysisUI() {
        if (!analysisData) {
            showEmptyStates();
            return;
        }

        // Update period info
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (startDate && endDate) {
            document.getElementById('periodRange').textContent = 
                `${formatDateDisplay(startDate)} - ${formatDateDisplay(endDate)}`;
        }
        
        // Update total bundles
        if (analysisData.bundling_recommendations) {
            document.getElementById('totalBundles').textContent = 
                analysisData.bundling_recommendations.length;
        }

        // Update outlet info
        document.getElementById('outletInfo').textContent = getCurrentOutletName();

        // Update bundle table
        renderBundleTable();

        // Update statistics
        renderStatistics();

        // Update top bundle cards
        renderTopBundleCards();

        // Update insights
        renderInsights();
    }

    function renderBundleTable() {
        const tableBody = document.getElementById('bundleTableBody');
        const loadingRow = document.getElementById('loadingRow');
        
        if (!analysisData?.bundling_recommendations || 
            analysisData.bundling_recommendations.length === 0) {
            
            if (loadingRow) loadingRow.remove();
            
            tableBody.innerHTML = `
                <tr>
                    <td colspan="8" class="py-8 text-center text-gray-500">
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

        const bundles = analysisData.bundling_recommendations;
        
        let html = '';
        bundles.forEach((bundle, index) => {
            const confidence = bundle.confidence;
            const lift = bundle.lift;
            const support = bundle.support;
            
            // Determine confidence level and color
            let confidenceLevel = 'low';
            let confidenceColor = 'bg-red-100 text-red-700';
            
            if (confidence >= 0.3) {
                confidenceLevel = 'high';
                confidenceColor = 'bg-green-100 text-green-700';
            } else if (confidence >= 0.2) {
                confidenceLevel = 'medium';
                confidenceColor = 'bg-yellow-100 text-yellow-700';
            }
            
            // Determine lift level
            let liftLevel = 'low';
            let liftColor = 'bg-gray-100 text-gray-700';
            
            if (lift >= 4) {
                liftLevel = 'high';
                liftColor = 'bg-purple-100 text-purple-700';
            } else if (lift >= 3) {
                liftLevel = 'medium';
                liftColor = 'bg-blue-100 text-blue-700';
            }
            
            // Determine best time color
            let timeColor = 'bg-gray-100 text-gray-700';
            if (bundle.best_time === 'peak hours') {
                timeColor = 'bg-red-100 text-red-700';
            }

            html += `
                <tr class="hover:bg-gray-50 transition-colors duration-200" 
                    data-confidence="${confidenceLevel}" 
                    data-lift="${liftLevel}"
                    data-confidence-value="${confidence}"
                    data-lift-value="${lift}">
                    <td class="py-4 px-4 text-center font-medium">${index + 1}</td>
                    <td class="py-4 px-4">
                        <div class="font-medium text-gray-800">
                            <span class="text-green-600">${bundle.product_1}</span>
                            <i data-lucide="arrow-right" class="w-4 h-4 inline mx-2 text-gray-400"></i>
                            <span class="text-blue-600">${bundle.product_2}</span>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">
                            Jika membeli ${bundle.product_1.split(',').length} produk pertama, 
                            cenderung membeli ${bundle.product_2.split(',').length} produk kedua
                        </div>
                    </td>
                    <td class="py-4 px-4 text-center font-bold">${bundle.frequency}</td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-medium">
                            ${(support * 100).toFixed(2)}%
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-1 ${confidenceColor} rounded text-xs font-medium">
                            ${(confidence * 100).toFixed(1)}%
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-1 ${liftColor} rounded text-xs font-medium">
                            ${lift.toFixed(2)}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-2 py-1 ${timeColor} rounded text-xs font-medium">
                            <i data-lucide="clock" class="w-3 h-3 inline mr-1"></i>
                            ${getBestTimeText(bundle.best_time)}
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <button onclick="createBundlePromo(${index})" 
                                class="px-3 py-1 text-xs bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] flex items-center gap-1">
                            <i data-lucide="tag" class="w-3 h-3"></i>
                            Promo
                        </button>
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

    function getBestTimeText(bestTime) {
        const timeMap = {
            'peak hours': 'Jam Sibuk',
            'morning': 'Pagi',
            'afternoon': 'Siang',
            'evening': 'Sore',
            'night': 'Malam'
        };
        return timeMap[bestTime] || bestTime;
    }

    function renderStatistics() {
        const statsContent = document.getElementById('statisticsContent');
        const noDataElement = document.getElementById('statisticsNoData');
        
        if (!analysisData?.bundling_recommendations || 
            analysisData.bundling_recommendations.length === 0) {
            statsContent.classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const bundles = analysisData.bundling_recommendations;
        
        // Calculate statistics
        const totalBundles = bundles.length;
        const avgConfidence = bundles.reduce((sum, b) => sum + b.confidence, 0) / totalBundles;
        const avgLift = bundles.reduce((sum, b) => sum + b.lift, 0) / totalBundles;
        const maxFrequency = Math.max(...bundles.map(b => b.frequency));
        const highConfidenceBundles = bundles.filter(b => b.confidence >= 0.3).length;
        const highLiftBundles = bundles.filter(b => b.lift >= 4).length;
        
        const peakHours = analysisData.peak_hours || {};
        const peakHourTime = Object.keys(peakHours)[0] || '00:00-01:00';
        const peakHourValue = peakHours[peakHourTime] || 0;

        noDataElement.classList.add('hidden');
        statsContent.classList.remove('hidden');
        
        const html = `
            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="text-sm text-gray-600 mb-1">Total Bundle</div>
                        <div class="text-2xl font-bold text-gray-800">${totalBundles}</div>
                    </div>
                    <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                        <div class="text-sm text-gray-600 mb-1">Frekuensi Tertinggi</div>
                        <div class="text-2xl font-bold text-gray-800">${maxFrequency}</div>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="text-sm text-gray-600 mb-1">Rata-rata Confidence</div>
                    <div class="flex items-center gap-2">
                        <div class="text-2xl font-bold text-gray-800">${(avgConfidence * 100).toFixed(1)}%</div>
                        <div class="text-sm ${avgConfidence >= 0.3 ? 'text-green-600' : avgConfidence >= 0.2 ? 'text-yellow-600' : 'text-red-600'}">
                            ${avgConfidence >= 0.3 ? 'Tinggi' : avgConfidence >= 0.2 ? 'Sedang' : 'Rendah'}
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="text-sm text-gray-600 mb-1">Rata-rata Lift</div>
                    <div class="flex items-center gap-2">
                        <div class="text-2xl font-bold text-gray-800">${avgLift.toFixed(2)}</div>
                        <div class="text-sm ${avgLift >= 4 ? 'text-purple-600' : avgLift >= 3 ? 'text-blue-600' : 'text-gray-600'}">
                            ${avgLift >= 4 ? 'Tinggi' : avgLift >= 3 ? 'Sedang' : 'Rendah'}
                        </div>
                    </div>
                </div>
                
                <div class="bg-gray-50 p-4 rounded-lg border border-gray-200">
                    <div class="text-sm text-gray-600 mb-1">Jam Sibuk Terbaik</div>
                    <div class="flex items-center justify-between">
                        <div class="text-lg font-bold text-gray-800">${peakHourTime}</div>
                        <div class="text-sm text-gray-600">${peakHourValue} transaksi</div>
                    </div>
                </div>
                
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                        <div class="text-sm text-green-600 mb-1">Bundle Confidence Tinggi</div>
                        <div class="text-xl font-bold text-green-700">${highConfidenceBundles}</div>
                    </div>
                    <div class="bg-purple-50 p-4 rounded-lg border border-purple-200">
                        <div class="text-sm text-purple-600 mb-1">Bundle Lift Tinggi</div>
                        <div class="text-xl font-bold text-purple-700">${highLiftBundles}</div>
                    </div>
                </div>
            </div>
        `;

        statsContent.innerHTML = html;
    }

    function renderTopBundleCards() {
        const bundleCards = document.getElementById('topBundleCards');
        const noDataElement = document.getElementById('topBundleNoData');
        
        if (!analysisData?.bundling_recommendations || 
            analysisData.bundling_recommendations.length === 0) {
            bundleCards.classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const bundles = [...analysisData.bundling_recommendations]
            .sort((a, b) => b.confidence - a.confidence)
            .slice(0, 6); // Get top 6 bundles
        
        noDataElement.classList.add('hidden');
        bundleCards.classList.remove('hidden');
        
        let html = '';
        bundles.forEach((bundle, index) => {
            const confidencePercent = (bundle.confidence * 100).toFixed(1);
            const supportPercent = (bundle.support * 100).toFixed(2);
            
            // Determine rating based on confidence
            let rating = '⭐⭐⭐';
            let ratingColor = 'text-green-600';
            
            if (bundle.confidence >= 0.4) {
                rating = '⭐⭐⭐⭐⭐';
                ratingColor = 'text-yellow-500';
            } else if (bundle.confidence >= 0.3) {
                rating = '⭐⭐⭐⭐';
                ratingColor = 'text-yellow-400';
            } else if (bundle.confidence >= 0.2) {
                rating = '⭐⭐⭐';
                ratingColor = 'text-yellow-300';
            }
            
            html += `
                <div class="border border-gray-200 rounded-xl p-5 hover:shadow-lg transition-all duration-300 bg-white">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2">
                                <span class="px-2 py-1 bg-gray-100 text-gray-700 rounded text-xs font-medium">
                                    #${index + 1}
                                </span>
                                <span class="${ratingColor} text-sm">${rating}</span>
                            </div>
                            <h4 class="font-bold text-lg text-gray-800 mb-2">Bundle ${index + 1}</h4>
                        </div>
                        <div class="text-right">
                            <div class="text-xl font-bold ${bundle.confidence >= 0.3 ? 'text-green-600' : 'text-yellow-600'}">
                                ${confidencePercent}%
                            </div>
                            <div class="text-xs text-gray-500">Confidence</div>
                        </div>
                    </div>
                    
                    <div class="mb-4">
                        <div class="text-sm font-medium text-gray-700 mb-1">Jika membeli:</div>
                        <div class="text-sm text-gray-600 bg-gray-50 p-3 rounded-lg mb-2">
                            ${bundle.product_1}
                        </div>
                        
                        <div class="text-sm font-medium text-gray-700 mb-1">Maka cenderung membeli:</div>
                        <div class="text-sm text-gray-600 bg-blue-50 p-3 rounded-lg">
                            ${bundle.product_2}
                        </div>
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200">
                        <div class="grid grid-cols-2 gap-4 mb-4">
                            <div>
                                <div class="text-sm text-gray-500">Frekuensi</div>
                                <div class="font-bold text-gray-800">${bundle.frequency}</div>
                            </div>
                            <div>
                                <div class="text-sm text-gray-500">Lift</div>
                                <div class="font-bold ${bundle.lift >= 4 ? 'text-purple-600' : 'text-blue-600'}">
                                    ${bundle.lift.toFixed(2)}
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-sm text-gray-500 mb-1">Waktu Terbaik:</div>
                        <div class="flex items-center justify-between">
                            <span class="px-2 py-1 bg-red-100 text-red-700 rounded text-xs">
                                ${getBestTimeText(bundle.best_time)}
                            </span>
                            <button onclick="createBundlePromo(${index})" 
                                    class="px-3 py-1 text-xs bg-[#3b6b0d] text-white rounded hover:bg-[#2d550a]">
                                Buat Promo
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        bundleCards.innerHTML = html;
    }

    function renderInsights() {
        const strategyInsights = document.getElementById('strategyInsights');
        const operationalInsights = document.getElementById('operationalInsights');
        const strategyNoData = document.getElementById('strategyNoData');
        const operationalNoData = document.getElementById('operationalNoData');

        if (!analysisData?.bundling_recommendations || 
            analysisData.bundling_recommendations.length === 0) {
            strategyInsights.classList.add('hidden');
            operationalInsights.classList.add('hidden');
            strategyNoData.classList.remove('hidden');
            operationalNoData.classList.remove('hidden');
            return;
        }

        const bundles = analysisData.bundling_recommendations;
        const peakHours = analysisData.peak_hours || {};
        
        // Generate strategy insights
        const topBundle = bundles.sort((a, b) => b.confidence - a.confidence)[0];
        const highConfidenceBundles = bundles.filter(b => b.confidence >= 0.3);
        const peakHourTime = Object.keys(peakHours)[0] || '00:00-01:00';
        
        let strategyHtml = '';
        if (topBundle) {
            strategyHtml += `
                <div class="flex items-start gap-3">
                    <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                        <i data-lucide="target" class="w-4 h-4 text-green-600"></i>
                    </div>
                    <div>
                        <div class="font-medium text-green-800 mb-1">Fokus pada Bundle Terbaik</div>
                        <div class="text-sm text-green-700">
                            "${topBundle.product_1} → ${topBundle.product_2}" memiliki confidence tertinggi (${(topBundle.confidence * 100).toFixed(1)}%)
                        </div>
                    </div>
                </div>
            `;
        }
        
        if (highConfidenceBundles.length > 0) {
            strategyHtml += `
                <div class="flex items-start gap-3">
                    <div class="bg-blue-100 p-2 rounded-lg flex-shrink-0">
                        <i data-lucide="tag" class="w-4 h-4 text-blue-600"></i>
                    </div>
                    <div>
                        <div class="font-medium text-blue-800 mb-1">Buat Promo Bundle</div>
                        <div class="text-sm text-blue-700">
                            ${highConfidenceBundles.length} bundle memiliki confidence tinggi (≥30%) - ideal untuk promo paket
                        </div>
                    </div>
                </div>
            `;
        }
        
        strategyHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-purple-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="clock" class="w-4 h-4 text-purple-600"></i>
                </div>
                <div>
                    <div class="font-medium text-purple-800 mb-1">Waktu Promosi Optimal</div>
                    <div class="text-sm text-purple-700">
                        Jalankan promosi bundle pada ${peakHourTime} (jam sibuk)
                    </div>
                </div>
            </div>
        `;
        
        strategyInsights.innerHTML = strategyHtml;
        strategyInsights.classList.remove('hidden');
        strategyNoData.classList.add('hidden');
        
        // Generate operational insights
        const avgLift = bundles.reduce((sum, b) => sum + b.lift, 0) / bundles.length;
        const bundlesWithPeakHours = bundles.filter(b => b.best_time === 'peak hours').length;
        
        let operationalHtml = '';
        
        operationalHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-orange-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="package" class="w-4 h-4 text-orange-600"></i>
                </div>
                <div>
                    <div class="font-medium text-orange-800 mb-1">Persiapan Stok</div>
                    <div class="text-sm text-orange-700">
                        Siapkan stok ekstra untuk produk dalam ${bundlesWithPeakHours} bundle yang populer di jam sibuk
                    </div>
                </div>
            </div>
        `;
        
        if (avgLift >= 4) {
            operationalHtml += `
                <div class="flex items-start gap-3">
                    <div class="bg-green-100 p-2 rounded-lg flex-shrink-0">
                        <i data-lucide="trending-up" class="w-4 h-4 text-green-600"></i>
                    </div>
                    <div>
                        <div class="font-medium text-green-800 mb-1">Potensi Penjualan Tinggi</div>
                        <div class="text-sm text-green-700">
                            Rata-rata lift ${avgLift.toFixed(2)} menunjukkan bundle ini dapat meningkatkan penjualan signifikan
                        </div>
                    </div>
                </div>
            `;
        }
        
        operationalHtml += `
            <div class="flex items-start gap-3">
                <div class="bg-red-100 p-2 rounded-lg flex-shrink-0">
                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                </div>
                <div>
                    <div class="font-medium text-red-800 mb-1">Monitor Performa</div>
                    <div class="text-sm text-red-700">
                        Pantau konversi dari ${bundles.length} bundle rekomendasi dan sesuaikan strategi
                    </div>
                </div>
            </div>
        `;
        
        operationalInsights.innerHTML = operationalHtml;
        operationalInsights.classList.remove('hidden');
        operationalNoData.classList.add('hidden');
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function initializePeakHoursChart() {
        // Destroy existing chart if exists
        if (peakHoursChart) {
            peakHoursChart.destroy();
        }

        // Check if we have peak hours data
        const hasPeakHoursData = analysisData?.peak_hours && 
                                Object.keys(analysisData.peak_hours).length > 0;

        // Peak Hours Chart
        const peakHoursCanvas = document.getElementById('peakHoursChart');
        const peakHoursNoData = document.getElementById('peakHoursNoData');
        
        if (hasPeakHoursData) {
            peakHoursCanvas.closest('div').classList.remove('hidden');
            peakHoursNoData.classList.add('hidden');
            
            const peakHoursCtx = peakHoursCanvas.getContext('2d');
            const peakHoursData = preparePeakHoursChartData();
            
            peakHoursChart = new Chart(peakHoursCtx, {
                type: 'bar',
                data: {
                    labels: peakHoursData.labels,
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: peakHoursData.data,
                        backgroundColor: peakHoursData.colors,
                        borderColor: peakHoursData.borderColors,
                        borderWidth: 1,
                        borderRadius: 4,
                        borderSkipped: false,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return `Transaksi: ${context.raw}`;
                                }
                            }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: {
                                drawBorder: false
                            },
                            ticks: {
                                stepSize: 10,
                                precision: 0
                            },
                            title: {
                                display: true,
                                text: 'Jumlah Transaksi',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        },
                        x: {
                            grid: {
                                display: false
                            },
                            title: {
                                display: true,
                                text: 'Rentang Waktu',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        } else {
            peakHoursCanvas.closest('div').classList.add('hidden');
            peakHoursNoData.classList.remove('hidden');
        }
    }

    function preparePeakHoursChartData() {
        if (!analysisData?.peak_hours) {
            return { labels: [], data: [], colors: [], borderColors: [] };
        }

        const peakHours = analysisData.peak_hours;
        
        // Convert object to arrays
        const labels = Object.keys(peakHours);
        const data = Object.values(peakHours);
        
        // Sort by hour
        const sortedIndices = labels.map((label, index) => ({ label, index }))
            .sort((a, b) => {
                const timeA = a.label.split('-')[0];
                const timeB = b.label.split('-')[0];
                return timeA.localeCompare(timeB);
            });
        
        const sortedLabels = sortedIndices.map(item => labels[item.index]);
        const sortedData = sortedIndices.map(item => data[item.index]);
        
        // Generate gradient colors based on intensity
        const maxValue = Math.max(...sortedData);
        const colors = sortedData.map(value => {
            const intensity = value / maxValue;
            if (intensity > 0.8) return 'rgba(220, 38, 38, 0.8)'; // Red
            if (intensity > 0.6) return 'rgba(234, 88, 12, 0.8)'; // Orange
            if (intensity > 0.4) return 'rgba(59, 130, 246, 0.8)'; // Blue
            if (intensity > 0.2) return 'rgba(16, 185, 129, 0.8)'; // Green
            return 'rgba(156, 163, 175, 0.8)'; // Gray
        });
        
        const borderColors = colors.map(color => color.replace('0.8', '1'));

        return { labels: sortedLabels, data: sortedData, colors, borderColors };
    }

    function setupEventListeners() {
        // Filter tingkat kepercayaan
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
                        shouldShow = shouldShow && confidenceValue >= 0.3;
                        break;
                    case 'medium':
                        shouldShow = shouldShow && confidenceValue >= 0.2 && confidenceValue < 0.3;
                        break;
                    case 'low':
                        shouldShow = shouldShow && confidenceValue < 0.2;
                        break;
                }
            }
            
            // Apply lift filter
            if (liftFilter !== 'all') {
                switch(liftFilter) {
                    case 'high':
                        shouldShow = shouldShow && liftValue >= 4;
                        break;
                    case 'medium':
                        shouldShow = shouldShow && liftValue >= 3 && liftValue < 4;
                        break;
                    case 'low':
                        shouldShow = shouldShow && liftValue < 3;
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

    function createBundlePromo(bundleIndex) {
        if (!analysisData?.bundling_recommendations?.[bundleIndex]) {
            showAlert('error', 'Bundle tidak ditemukan');
            return;
        }
        
        const bundle = analysisData.bundling_recommendations[bundleIndex];
        const product1 = bundle.product_1;
        const product2 = bundle.product_2;
        const confidence = (bundle.confidence * 100).toFixed(1);
        
        showAlert('success', `🚀 Membuat promo untuk bundle: ${product1} → ${product2} (Confidence: ${confidence}%)`);
        
        // You can implement modal or form to create promotion here
        const promoName = `Promo Bundle: ${product1.split(',')[0].trim()} + ${product2.split(',')[0].trim()}`;
        
        // Simulate API call to create promotion
        setTimeout(() => {
            showAlert('info', `Promo "${promoName}" berhasil dibuat!`);
        }, 1500);
    }

    function refreshAnalysis() {
        const startDate = document.getElementById('startDate').value;
        const endDate = document.getElementById('endDate').value;
        
        if (!startDate || !endDate) {
            showAlert('error', 'Harap pilih tanggal mulai dan tanggal akhir terlebih dahulu');
            return;
        }
        
        fetchDataWithDates();
    }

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
        csv += 'Total Bundle,' + (analysisData.bundling_recommendations?.length || 0) + '\n';
        csv += 'Outlet,' + getCurrentOutletName() + '\n\n';
        
        // Bundle recommendations
        csv += 'REKOMENDASI BUNDLE\n';
        csv += 'No,Produk 1,Produk 2,Frekuensi,Support,Confidence,Lift,Waktu Terbaik\n';
        
        if (analysisData.bundling_recommendations) {
            analysisData.bundling_recommendations.forEach((bundle, index) => {
                csv += `${index + 1},"${bundle.product_1}","${bundle.product_2}",${bundle.frequency},${bundle.support.toFixed(4)},${bundle.confidence.toFixed(4)},${bundle.lift.toFixed(2)},"${bundle.best_time}"\n`;
            });
        }
        
        csv += '\nJAM SIBUK (PEAK HOURS)\n';
        csv += 'Waktu,Transaksi\n';
        
        if (analysisData.peak_hours) {
            Object.entries(analysisData.peak_hours).forEach(([time, count]) => {
                csv += `"${time}",${count}\n`;
            });
        }
        
        csv += '\nSTATISTIK ANALISIS\n';
        csv += 'Metrik,Nilai\n';
        
        if (analysisData.bundling_recommendations) {
            const totalBundles = analysisData.bundling_recommendations.length;
            const avgConfidence = analysisData.bundling_recommendations.reduce((sum, b) => sum + b.confidence, 0) / totalBundles;
            const avgLift = analysisData.bundling_recommendations.reduce((sum, b) => sum + b.lift, 0) / totalBundles;
            const maxFrequency = Math.max(...analysisData.bundling_recommendations.map(b => b.frequency));
            
            csv += `Total Bundle,${totalBundles}\n`;
            csv += `Rata-rata Confidence,${avgConfidence.toFixed(4)}\n`;
            csv += `Rata-rata Lift,${avgLift.toFixed(2)}\n`;
            csv += `Frekuensi Tertinggi,${maxFrequency}\n`;
        }
        
        // Create and download CSV
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        const outletName = getCurrentOutletName().replace(/\s+/g, '-');
        
        link.setAttribute('href', url);
        link.setAttribute('download', `analisis-pola-pembelian-bundle-${outletName}-${startDate}-${endDate}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showAlert('success', '✅ Data analisis berhasil diekspor!');
    }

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
                <td colspan="8" class="py-8 text-center text-gray-500">
                    <div class="flex flex-col items-center gap-2">
                        <i data-lucide="alert-circle" class="w-8 h-8 text-gray-400"></i>
                        <span class="font-medium">Tidak ada data yang tersedia</span>
                        <p class="text-sm text-gray-400">Refresh halaman atau coba lagi nanti</p>
                    </div>
                </td>
            </tr>
        `;
        
        document.getElementById('statisticsContent').classList.add('hidden');
        document.getElementById('statisticsNoData').classList.remove('hidden');
        
        document.getElementById('topBundleCards').classList.add('hidden');
        document.getElementById('topBundleNoData').classList.remove('hidden');
        
        document.getElementById('strategyInsights').classList.add('hidden');
        document.getElementById('strategyNoData').classList.remove('hidden');
        document.getElementById('operationalInsights').classList.add('hidden');
        document.getElementById('operationalNoData').classList.remove('hidden');
        
        // Hide chart and show no data message
        const peakHoursDiv = document.getElementById('peakHoursChart').closest('div');
        peakHoursDiv.classList.add('hidden');
        document.getElementById('peakHoursNoData').classList.remove('hidden');
        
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

    // Helper functions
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