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
            <button onclick="clearCache()" class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 flex items-center gap-2 transition-colors">
                <i data-lucide="trash-2" class="w-5 h-5"></i>
                Clear Cache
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
                    <span id="periodRange" class="font-medium text-gray-800">Memuat...</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Durasi:</span>
                    <span id="totalDays" class="font-medium text-gray-800">-</span>
                    <span class="text-sm text-gray-600">hari</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Total Transaksi:</span>
                    <span id="totalTransactions" class="font-medium text-gray-800">-</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-sm text-gray-600">Outlet:</span>
                    <span id="outletInfo" class="font-medium text-gray-800">-</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Analisis Keranjang Belanja -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
        <div class="flex-1">
            <h2 class="text-2xl font-bold text-gray-800 mb-2 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-6 h-6 text-green-600"></i>
                Analisis Keranjang Belanja
            </h2>
            <p class="text-sm text-gray-600">Kombinasi menu yang sering dibeli bersama dalam satu transaksi</p>
        </div>
        
        <!-- Filter Controls -->
        <div class="flex flex-col sm:flex-row gap-3">
            <div class="relative">
                <select id="confidenceFilter" class="pl-10 pr-8 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d] focus:border-transparent appearance-none bg-white">
                    <option value="all">Semua Rekomendasi</option>
                    <option value="high">Tingkat Kepercayaan Tinggi</option>
                    <option value="medium">Tingkat Kepercayaan Sedang</option>
                    <option value="low">Tingkat Kepercayaan Rendah</option>
                </select>
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="filter" class="w-4 h-4 text-gray-400"></i>
                </span>
            </div>
        </div>
    </div>

    <!-- Tabel Aturan Asosiasi -->
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full text-sm">
            <thead class="text-left text-gray-700 bg-gray-50">
                <tr>
                    <th class="py-3 px-4 font-bold border-b">Paket Bundle</th>
                    <th class="py-3 px-4 font-bold border-b">Produk</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Diskon</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Dukungan</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Kepercayaan</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Lift</th>
                    <th class="py-3 px-4 font-bold border-b text-center">Rekomendasi</th>
                </tr>
            </thead>
            <tbody id="bundleTableBody" class="text-gray-700 divide-y divide-gray-200">
                <tr id="loadingRow">
                    <td colspan="7" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600"></div>
                            <span>Memuat data bundle rekomendasi...</span>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Analisis Pola Waktu -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Pola per Jam -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="clock" class="w-5 h-5 text-blue-600"></i>
            Pola Pembelian per Jam
        </h3>
        <p class="text-sm text-gray-600 mb-4">Distribusi transaksi dalam satu hari</p>
        <div class="h-80 bg-gray-50 rounded-lg p-4 border border-gray-200">
            <canvas id="hourlyPatternChart"></canvas>
            <div id="hourlyChartNoData" class="hidden h-full flex flex-col items-center justify-center">
                <i data-lucide="clock" class="w-12 h-12 text-gray-400 mb-3"></i>
                <p class="text-gray-500 text-center">Tidak ada data transaksi per jam</p>
            </div>
        </div>
    </div>

    <!-- Pola per Hari -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
            <i data-lucide="calendar" class="w-5 h-5 text-green-600"></i>
            Pola Pembelian per Hari
        </h3>
        <p class="text-sm text-gray-600 mb-4">Rata-rata transaksi harian dalam seminggu</p>
        <div class="h-80 bg-gray-50 rounded-lg p-4 border border-gray-200">
            <canvas id="dailyPatternChart"></canvas>
            <div id="dailyChartNoData" class="hidden h-full flex flex-col items-center justify-center">
                <i data-lucide="calendar" class="w-12 h-12 text-gray-400 mb-3"></i>
                <p class="text-gray-500 text-center">Tidak ada data transaksi harian</p>
            </div>
        </div>
    </div>
</div>

<!-- Top Menu & Trend Analysis -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Top Menu -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i data-lucide="trophy" class="w-6 h-6 text-yellow-600"></i>
            Menu Terpopuler
        </h3>
        
        <div class="space-y-4" id="topMenuList">
            <div class="text-center py-8 text-gray-500">
                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600 mx-auto mb-2"></div>
                <span>Memuat data menu terpopuler...</span>
            </div>
        </div>
        <div id="topMenuNoData" class="hidden text-center py-8 text-gray-500">
            <i data-lucide="coffee" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
            <p class="font-medium">Tidak ada data menu terpopuler</p>
            <p class="text-sm text-gray-400 mt-1">Belum ada data transaksi untuk dianalisis</p>
        </div>
    </div>

    <!-- Trend Analysis -->
    <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200">
        <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
            <i data-lucide="trending-up" class="w-6 h-6 text-blue-600"></i>
            Analisis Trend
        </h3>
        
        <div class="space-y-6">
            <!-- Trending Up -->
            <div>
                <h4 class="font-semibold text-green-700 mb-3 flex items-center gap-2">
                    <i data-lucide="trending-up" class="w-5 h-5"></i>
                    Sedang Naik
                </h4>
                <div id="trendingUpList" class="space-y-2">
                    <div class="text-center py-4 text-gray-500">
                        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-green-600 mx-auto"></div>
                    </div>
                </div>
                <div id="trendingUpNoData" class="hidden text-center py-4 text-gray-500">
                    <i data-lucide="trending-up" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Tidak ada produk yang sedang naik</p>
                </div>
            </div>
            
            <!-- Trending Down -->
            <div>
                <h4 class="font-semibold text-red-700 mb-3 flex items-center gap-2">
                    <i data-lucide="trending-down" class="w-5 h-5"></i>
                    Sedang Turun
                </h4>
                <div id="trendingDownList" class="space-y-2">
                    <div class="text-center py-4 text-gray-500">
                        <div class="animate-spin rounded-full h-5 w-5 border-b-2 border-green-600 mx-auto"></div>
                    </div>
                </div>
                <div id="trendingDownNoData" class="hidden text-center py-4 text-gray-500">
                    <i data-lucide="trending-down" class="w-8 h-8 text-gray-400 mx-auto mb-2"></i>
                    <p class="text-sm font-medium">Tidak ada produk yang sedang turun</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Paket Bundle Populer -->
<div class="bg-white rounded-lg shadow-lg p-6 mb-6 border border-gray-200">
    <h3 class="text-2xl font-bold text-gray-800 mb-6 flex items-center gap-2">
        <i data-lucide="package" class="w-6 h-6 text-purple-600"></i>
        Paket Bundle Rekomendasi
    </h3>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6" id="bundleCards">
        <div class="text-center py-8 text-gray-500 col-span-3">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-green-600 mx-auto mb-2"></div>
            <span>Memuat data paket bundle...</span>
        </div>
    </div>
    <div id="bundleCardsNoData" class="hidden text-center py-8 text-gray-500">
        <i data-lucide="package" class="w-12 h-12 text-gray-400 mx-auto mb-3"></i>
        <p class="font-medium">Tidak ada paket bundle rekomendasi</p>
        <p class="text-sm text-gray-400 mt-1">Tambah data transaksi untuk mendapatkan rekomendasi bundle</p>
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
    let dashboardData = null;
    let hourlyChart = null;
    let dailyChart = null;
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
        fetchDashboardData();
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

    // Fetch data from backend API
    async function fetchDashboardData() {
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

            // Include outlet_id in the request
            const url = `/api/menu-analysis/dashboard?outlet_id=${currentOutletId}`;
            const response = await axios.get(url, { headers });
            
            if (response.data.success) {
                dashboardData = response.data.data;
                updateDashboardUI();
                initializeCharts();
                showAlert('success', '✅ Data analisis berhasil dimuat!');
            } else {
                throw new Error(response.data.message || 'Gagal memuat data');
            }
        } catch (error) {
            console.error('Error fetching dashboard data:', error);
            
            let errorMessage = 'Gagal memuat data analisis';
            
            if (error.response) {
                // Server responded with error status
                const status = error.response.status;
                const data = error.response.data;
                
                if (status === 401) {
                    errorMessage = 'Sesi login telah berakhir. Silakan login kembali.';
                    // Optionally redirect to login
                    setTimeout(() => {
                        window.location.href = '/login';
                    }, 3000);
                } else if (status === 403) {
                    errorMessage = 'Anda tidak memiliki izin untuk mengakses data ini.';
                } else if (status === 404) {
                    errorMessage = 'Endpoint API tidak ditemukan. Periksa konfigurasi.';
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
        
        // Refresh data
        refreshAnalysis();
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

    // Clear cache API
    async function clearCache() {
        if (!confirm('Apakah Anda yakin ingin membersihkan cache analisis? Data akan diperbarui dengan yang terbaru.')) {
            return;
        }

        showAlert('info', '🧹 Membersihkan cache analisis...');
        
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

            const response = await axios.post('/api/menu-analysis/clear-cache', {}, { headers });

            if (response.data.success) {
                showAlert('success', '✅ Cache berhasil dibersihkan! Memuat data terbaru...');
                // Refresh data after clearing cache
                setTimeout(() => {
                    fetchDashboardData();
                }, 1500);
            } else {
                throw new Error(response.data.message || 'Gagal membersihkan cache');
            }
        } catch (error) {
            console.error('Error clearing cache:', error);
            showAlert('error', `❌ Gagal membersihkan cache: ${error.response?.data?.message || error.message}`);
        }
    }

    function updateDashboardUI() {
        if (!dashboardData) {
            showEmptyStates();
            return;
        }

        // Update period info
        const period = dashboardData.period;
        const overview = dashboardData.overview;
        
        if (period && period.start_date && period.end_date) {
            document.getElementById('periodRange').textContent = 
                `${formatDate(period.start_date)} - ${formatDate(period.end_date)}`;
        }
        
        if (period && period.days) {
            document.getElementById('totalDays').textContent = period.days;
        }
        
        if (overview && overview.total_transactions !== undefined) {
            document.getElementById('totalTransactions').textContent = overview.total_transactions;
        }

        // Update outlet info
        document.getElementById('outletInfo').textContent = getCurrentOutletName();

        // Update bundle table
        renderBundleTable();

        // Update top menu list
        renderTopMenus();

        // Update trend analysis
        renderTrendAnalysis();

        // Update bundle cards
        renderBundleCards();
    }

    function renderBundleTable() {
        const tableBody = document.getElementById('bundleTableBody');
        const loadingRow = document.getElementById('loadingRow');
        
        if (!dashboardData?.bundle_recommendations?.top_associations || 
            dashboardData.bundle_recommendations.top_associations.length === 0) {
            
            if (loadingRow) loadingRow.remove();
            
            tableBody.innerHTML = `
                <tr>
                    <td colspan="7" class="py-8 text-center text-gray-500">
                        <div class="flex flex-col items-center gap-2">
                            <i data-lucide="package" class="w-8 h-8 text-gray-400"></i>
                            <span class="font-medium">Tidak ada data bundle rekomendasi</span>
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

        const associations = dashboardData.bundle_recommendations.top_associations;
        
        let html = '';
        associations.forEach(association => {
            const bundle = association.bundle;
            const metrics = association.metrics;
            const products = bundle.products.map(p => p.name).join(' + ');
            
            // Determine confidence level and color
            let confidenceLevel = 'low';
            let confidenceColor = 'bg-red-100 text-red-700';
            
            if (metrics.confidence_percentage >= 70) {
                confidenceLevel = 'high';
                confidenceColor = 'bg-green-100 text-green-700';
            } else if (metrics.confidence_percentage >= 40) {
                confidenceLevel = 'medium';
                confidenceColor = 'bg-yellow-100 text-yellow-700';
            }
            
            // Determine recommendation color
            let recommendationColor = 'bg-gray-100 text-gray-700';
            if (association.recommendation) {
                if (association.recommendation.includes('Sangat') || association.recommendation.includes('sangat')) {
                    recommendationColor = 'bg-green-100 text-green-700';
                } else if (association.recommendation.includes('direkomendasikan')) {
                    recommendationColor = 'bg-blue-100 text-blue-700';
                }
            }

            html += `
                <tr class="hover:bg-gray-50 transition-colors duration-200" data-confidence="${confidenceLevel}">
                    <td class="py-4 px-4">
                        <div class="font-medium text-gray-800">${bundle.package_name || 'Paket Bundle'}</div>
                        <div class="text-xs text-gray-500 mt-1">${bundle.reason || 'Kombinasi terbaik'}</div>
                    </td>
                    <td class="py-4 px-4">
                        <div class="text-sm text-gray-700">${products}</div>
                    </td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-full text-xs font-medium inline-block min-w-[60px]">
                            ${bundle.discount_percentage || 0}%
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center font-medium">${metrics.support_percentage || 0}%</td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-3 py-1 ${confidenceColor} rounded-full text-xs font-medium inline-block min-w-[70px]">
                            ${metrics.confidence_percentage || 0}%
                        </span>
                    </td>
                    <td class="py-4 px-4 text-center font-medium">${metrics.lift ? metrics.lift.toFixed(1) : '0.0'}</td>
                    <td class="py-4 px-4 text-center">
                        <span class="px-3 py-1 ${recommendationColor} rounded-lg text-xs font-medium inline-block">
                            ${association.recommendation || 'Direkomendasikan'}
                        </span>
                    </td>
                </tr>
            `;
        });

        if (loadingRow) loadingRow.remove();
        tableBody.innerHTML = html;
    }

    function renderTopMenus() {
        const topMenuList = document.getElementById('topMenuList');
        const noDataElement = document.getElementById('topMenuNoData');
        
        if (!dashboardData?.top_menus || dashboardData.top_menus.length === 0) {
            topMenuList.classList.add('hidden');
            noDataElement.classList.remove('hidden');
            return;
        }

        const topMenus = dashboardData.top_menus.slice(0, 5); // Limit to top 5
        
        noDataElement.classList.add('hidden');
        topMenuList.classList.remove('hidden');
        
        let html = '';
        topMenus.forEach((menu, index) => {
            // Rank badge colors
            const rankColors = [
                'bg-yellow-100 text-yellow-800 border border-yellow-200',
                'bg-gray-100 text-gray-800 border border-gray-200',
                'bg-orange-100 text-orange-800 border border-orange-200',
                'bg-blue-100 text-blue-800 border border-blue-200',
                'bg-purple-100 text-purple-800 border border-purple-200'
            ];
            const rankColor = rankColors[index] || 'bg-green-100 text-green-800 border border-green-200';
            
            const revenue = parseFloat(menu.total_revenue || 0);
            const quantity = parseInt(menu.total_quantity || 0);
            const avgQuantity = parseFloat(menu.avg_quantity_per_order || 0);
            
            html += `
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                    <div class="flex items-center gap-4">
                        <span class="px-3 py-1 text-sm font-bold rounded-lg ${rankColor}">
                            #${index + 1}
                        </span>
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">${menu.name || 'Menu'}</div>
                            <div class="flex items-center gap-3 mt-1">
                                <span class="text-xs px-2 py-1 bg-gray-100 text-gray-600 rounded">
                                    ${menu.category_name || 'Kategori'}
                                </span>
                                <span class="text-xs text-gray-500">${menu.order_count || 0} pesanan</span>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <div class="font-bold text-lg text-gray-800">${formatCurrency(revenue)}</div>
                        <div class="text-xs text-gray-500">
                            ${quantity} item • ${avgQuantity.toFixed(1)}/pesanan
                        </div>
                    </div>
                </div>
            `;
        });

        topMenuList.innerHTML = html;
    }

    function renderTrendAnalysis() {
        const trendingUpList = document.getElementById('trendingUpList');
        const trendingDownList = document.getElementById('trendingDownList');
        const trendingUpNoData = document.getElementById('trendingUpNoData');
        const trendingDownNoData = document.getElementById('trendingDownNoData');

        // Trending Up
        if (!dashboardData?.trending?.up || dashboardData.trending.up.length === 0) {
            trendingUpList.classList.add('hidden');
            trendingUpNoData.classList.remove('hidden');
        } else {
            const trendingUp = dashboardData.trending.up;
            let upHtml = '';
            
            trendingUp.forEach(item => {
                const growth = item.growth_percentage || 0;
                const currentQty = item.current_period_qty || 0;
                const previousQty = item.previous_period_qty || 0;
                
                upHtml += `
                    <div class="flex items-center justify-between p-3 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex-1">
                            <div class="font-medium text-gray-800">${item.product_name || 'Produk'}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                ${previousQty} → ${currentQty} unit
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="trending-up" class="w-4 h-4 text-green-600"></i>
                            <span class="font-bold text-green-700">
                                +${growth}%
                            </span>
                        </div>
                    </div>
                `;
            });
            
            trendingUpList.innerHTML = upHtml;
            trendingUpList.classList.remove('hidden');
            trendingUpNoData.classList.add('hidden');
            
            // Reinitialize icons
            if (window.lucide) {
                lucide.createIcons();
            }
        }

        // Trending Down
        if (!dashboardData?.trending?.down || dashboardData.trending.down.length === 0) {
            trendingDownList.classList.add('hidden');
            trendingDownNoData.classList.remove('hidden');
        } else {
            const trendingDown = dashboardData.trending.down;
            let downHtml = '';
            
            trendingDown.forEach(item => {
                const growth = item.growth_percentage || 0;
                const currentQty = item.current_period_qty || 0;
                const previousQty = item.previous_period_qty || 0;
                
                downHtml += `
                    <div class="flex items-center justify-between p-3 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex-1">
                            <div class="font-medium text-gray-800">${item.product_name || 'Produk'}</div>
                            <div class="text-xs text-gray-500 mt-1">
                                ${previousQty} → ${currentQty} unit
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="trending-down" class="w-4 h-4 text-red-600"></i>
                            <span class="font-bold text-red-700">
                                ${growth}%
                            </span>
                        </div>
                    </div>
                `;
            });
            
            trendingDownList.innerHTML = downHtml;
            trendingDownList.classList.remove('hidden');
            trendingDownNoData.classList.add('hidden');
            
            // Reinitialize icons
            if (window.lucide) {
                lucide.createIcons();
            }
        }
    }

    function renderBundleCards() {
        const bundleCards = document.getElementById('bundleCards');
        const bundleCardsNoData = document.getElementById('bundleCardsNoData');
        
        if (!dashboardData?.bundle_recommendations?.popular_packages || 
            dashboardData.bundle_recommendations.popular_packages.length === 0) {
            bundleCards.classList.add('hidden');
            bundleCardsNoData.classList.remove('hidden');
            return;
        }

        const packages = dashboardData.bundle_recommendations.popular_packages;
        
        bundleCards.classList.remove('hidden');
        bundleCardsNoData.classList.add('hidden');
        
        let html = '';
        packages.forEach(pkg => {
            const productsList = pkg.products.map(product => 
                `<div class="text-sm text-gray-600 flex items-center gap-2">
                    <div class="w-1.5 h-1.5 rounded-full bg-gray-400"></div>
                    ${product.name}
                </div>`
            ).join('');
            
            // Package type colors
            const typeColors = {
                'combo': 'bg-blue-100 text-blue-800 border border-blue-200',
                'hemat': 'bg-green-100 text-green-800 border border-green-200',
                'spesial': 'bg-purple-100 text-purple-800 border border-purple-200'
            };
            
            const typeColor = typeColors[pkg.package_type] || 'bg-gray-100 text-gray-800 border border-gray-200';
            
            const originalPrice = pkg.original_price || 0;
            const discountedPrice = pkg.discounted_price || 0;
            const savings = originalPrice - discountedPrice;

            html += `
                <div class="border border-gray-200 rounded-xl p-5 hover:shadow-lg transition-all duration-300 bg-white">
                    <div class="flex items-start justify-between mb-4">
                        <div class="flex-1">
                            <h4 class="font-bold text-lg text-gray-800 mb-2">${pkg.package_name}</h4>
                            <span class="px-3 py-1 ${typeColor} rounded-full text-xs font-medium">
                                ${pkg.package_type ? pkg.package_type.toUpperCase() : 'PAKET'}
                            </span>
                        </div>
                        <div class="text-right">
                            <div class="text-2xl font-bold text-green-600">${pkg.discount_percentage || 0}%</div>
                            <div class="text-xs text-gray-500">DISKON</div>
                        </div>
                    </div>
                    
                    <div class="mb-5 space-y-2">
                        ${productsList}
                    </div>
                    
                    <div class="pt-4 border-t border-gray-200 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="text-sm text-gray-500 line-through">${formatCurrency(originalPrice)}</div>
                                <div class="text-xl font-bold text-gray-800">${formatCurrency(discountedPrice)}</div>
                            </div>
                            <div class="text-right">
                                <div class="text-sm font-medium text-green-600">Hemat ${formatCurrency(savings)}</div>
                                <div class="text-xs text-gray-500">${pkg.sales_count || 0}x terjual</div>
                            </div>
                        </div>
                        
                        <button onclick="promoteBundle('${pkg.package_name}')" 
                                class="w-full py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">
                            <i data-lucide="tag" class="w-4 h-4 inline mr-2"></i>
                            Promosikan Bundle
                        </button>
                    </div>
                </div>
            `;
        });

        bundleCards.innerHTML = html;
        
        // Reinitialize icons
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function promoteBundle(packageName) {
        showAlert('info', `🚀 Mempromosikan bundle: ${packageName}`);
        // Implement promotion logic here
    }

    function initializeCharts() {
        // Destroy existing charts if they exist
        if (hourlyChart) {
            hourlyChart.destroy();
        }
        if (dailyChart) {
            dailyChart.destroy();
        }

        // Check if we have data for charts
        const hasHourlyData = dashboardData?.purchase_patterns?.hourly_distribution && 
                            dashboardData.purchase_patterns.hourly_distribution.some(h => h.transaction_count > 0);
        
        const hasDailyData = dashboardData?.overview?.weekly_transaction_average && 
                           dashboardData.overview.weekly_transaction_average.length > 0;

        // Hourly Pattern Chart
        const hourlyCanvas = document.getElementById('hourlyPatternChart');
        const hourlyNoData = document.getElementById('hourlyChartNoData');
        
        if (hasHourlyData) {
            hourlyCanvas.closest('div').classList.remove('hidden');
            hourlyNoData.classList.add('hidden');
            
            const hourlyCtx = hourlyCanvas.getContext('2d');
            const hourlyData = prepareHourlyChartData();
            
            hourlyChart = new Chart(hourlyCtx, {
                type: 'bar',
                data: {
                    labels: hourlyData.labels,
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: hourlyData.data,
                        backgroundColor: hourlyData.colors,
                        borderColor: hourlyData.borderColors,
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
                                stepSize: 1,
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
                                text: 'Waktu (Jam)',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        } else {
            hourlyCanvas.closest('div').classList.add('hidden');
            hourlyNoData.classList.remove('hidden');
        }

        // Daily Pattern Chart
        const dailyCanvas = document.getElementById('dailyPatternChart');
        const dailyNoData = document.getElementById('dailyChartNoData');
        
        if (hasDailyData) {
            dailyCanvas.closest('div').classList.remove('hidden');
            dailyNoData.classList.add('hidden');
            
            const dailyCtx = dailyCanvas.getContext('2d');
            const dailyData = prepareDailyChartData();
            
            dailyChart = new Chart(dailyCtx, {
                type: 'bar',
                data: {
                    labels: dailyData.labels,
                    datasets: [{
                        label: 'Jumlah Transaksi',
                        data: dailyData.data,
                        backgroundColor: dailyData.colors,
                        borderColor: dailyData.borderColors,
                        borderWidth: 2,
                        borderRadius: 6,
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
                                stepSize: 1,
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
                                text: 'Hari dalam Seminggu',
                                font: {
                                    weight: 'bold'
                                }
                            }
                        }
                    }
                }
            });
        } else {
            dailyCanvas.closest('div').classList.add('hidden');
            dailyNoData.classList.remove('hidden');
        }
    }

    function prepareHourlyChartData() {
        if (!dashboardData?.purchase_patterns?.hourly_distribution) {
            return { labels: [], data: [], colors: [], borderColors: [] };
        }

        const hourlyDist = dashboardData.purchase_patterns.hourly_distribution;
        
        // Filter only hours with transactions for better visualization
        const activeHours = hourlyDist.filter(hour => hour.transaction_count > 0);
        
        // Sort by hour
        activeHours.sort((a, b) => a.hour - b.hour);
        
        const labels = activeHours.map(hour => hour.hour_display);
        const data = activeHours.map(hour => hour.transaction_count);
        
        // Generate colors based on intensity
        const colors = activeHours.map(hour => {
            switch(hour.intensity) {
                case 'very_high': return 'rgba(220, 38, 38, 0.8)'; // Red
                case 'high': return 'rgba(234, 88, 12, 0.8)'; // Orange
                case 'medium': return 'rgba(59, 130, 246, 0.8)'; // Blue
                case 'low': return 'rgba(16, 185, 129, 0.8)'; // Green
                case 'very_low': return 'rgba(156, 163, 175, 0.8)'; // Gray
                default: return 'rgba(59, 107, 13, 0.8)'; // Default green
            }
        });
        
        const borderColors = colors.map(color => color.replace('0.8', '1'));

        return { labels, data, colors, borderColors };
    }

    function prepareDailyChartData() {
        if (!dashboardData?.overview?.weekly_transaction_average) {
            return { labels: [], data: [], colors: [], borderColors: [] };
        }

        const weeklyData = dashboardData.overview.weekly_transaction_average;
        
        // Sort by day_number to ensure correct order
        weeklyData.sort((a, b) => a.day_number - b.day_number);
        
        const labels = weeklyData.map(day => day.day_name);
        const data = weeklyData.map(day => day.transaction_count || day.daily_average || 0);
        
        // Color weekend days differently
        const colors = weeklyData.map(day => {
            // Weekend colors (Saturday and Sunday in Indonesian format)
            if (day.day_name === 'Sabtu' || day.day_name === 'Minggu') {
                return 'rgba(249, 115, 22, 0.8)'; // Orange for weekend
            }
            return 'rgba(59, 107, 13, 0.8)'; // Green for weekdays
        });
        
        const borderColors = colors.map(color => color.replace('0.8', '1'));

        return { labels, data, colors, borderColors };
    }

    function setupEventListeners() {
        // Filter tingkat kepercayaan
        const confidenceFilter = document.getElementById('confidenceFilter');
        if (confidenceFilter) {
            confidenceFilter.addEventListener('change', function() {
                filterBundleTable(this.value);
            });
        }
    }

    function filterBundleTable(filterValue) {
        const tableRows = document.querySelectorAll('#bundleTableBody tr[data-confidence]');
        
        if (tableRows.length === 0) return;
        
        tableRows.forEach(row => {
            const confidenceLevel = row.getAttribute('data-confidence');
            let shouldShow = true;
            
            switch(filterValue) {
                case 'high':
                    shouldShow = confidenceLevel === 'high';
                    break;
                case 'medium':
                    shouldShow = confidenceLevel === 'medium';
                    break;
                case 'low':
                    shouldShow = confidenceLevel === 'low';
                    break;
                default:
                    shouldShow = true;
            }
            
            row.style.display = shouldShow ? '' : 'none';
        });
        
        const visibleRows = document.querySelectorAll('#bundleTableBody tr[data-confidence][style=""]');
        if (visibleRows.length === 0 && filterValue !== 'all') {
            showAlert('info', `Tidak ada bundle dengan tingkat kepercayaan ${filterValue}`);
        }
    }

    function refreshAnalysis() {
        fetchDashboardData();
    }

    function exportAnalysis() {
        if (!dashboardData) {
            showAlert('error', '❌ Tidak ada data untuk diekspor');
            return;
        }

        showAlert('info', '📊 Menyiapkan ekspor data analisis...');
        
        // Prepare CSV data
        let csv = 'ANALISIS POLA PEMBELIAN\n\n';
        csv += 'Tanggal Ekspor,' + new Date().toLocaleDateString('id-ID') + '\n';
        csv += 'Periode Analisis,' + (document.getElementById('periodRange').textContent) + '\n';
        csv += 'Total Hari,' + (dashboardData.period?.days || 0) + '\n';
        csv += 'Total Transaksi,' + (dashboardData.overview?.total_transactions || 0) + '\n';
        csv += 'Outlet,' + getCurrentOutletName() + '\n\n';
        
        // Bundle recommendations
        csv += 'PAKET BUNDLE REKOMENDASI\n';
        csv += 'No,Nama Paket,Produk,Diskon%,Dukungan%,Kepercayaan%,Lift,Rekomendasi\n';
        
        if (dashboardData.bundle_recommendations?.top_associations) {
            dashboardData.bundle_recommendations.top_associations.forEach((association, index) => {
                const bundle = association.bundle;
                const products = bundle.products.map(p => p.name).join(' + ');
                csv += `${index + 1},"${bundle.package_name}","${products}",${bundle.discount_percentage},${association.metrics.support_percentage},${association.metrics.confidence_percentage},${association.metrics.lift},"${association.recommendation}"\n`;
            });
        }
        
        csv += '\nMENU TERPOPULER\n';
        csv += 'Peringkat,Nama Menu,Kategori,Harga,Jumlah Pesanan,Total Kuantitas,Total Revenue,Frekuensi Order\n';
        
        if (dashboardData.top_menus) {
            dashboardData.top_menus.forEach((menu, index) => {
                csv += `${index + 1},"${menu.name}","${menu.category_name}",${menu.price},${menu.order_count},${menu.total_quantity},${menu.total_revenue},${menu.order_frequency}%\n`;
            });
        }
        
        csv += '\nANALISIS TREND\n';
        csv += 'Status,Nama Produk,Kuantitas Periode Ini,Kuantitas Periode Sebelumnya,Pertumbuhan%\n';
        
        if (dashboardData.trending?.up) {
            dashboardData.trending.up.forEach(item => {
                csv += `Naik,"${item.product_name}",${item.current_period_qty},${item.previous_period_qty},${item.growth_percentage}\n`;
            });
        }
        
        if (dashboardData.trending?.down) {
            dashboardData.trending.down.forEach(item => {
                csv += `Turun,"${item.product_name}",${item.current_period_qty},${item.previous_period_qty},${item.growth_percentage}\n`;
            });
        }
        
        // Create and download CSV
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        const startDate = dashboardData.period?.start_date || 'start';
        const endDate = dashboardData.period?.end_date || 'end';
        const outletName = getCurrentOutletName().replace(/\s+/g, '-');
        
        link.setAttribute('href', url);
        link.setAttribute('download', `analisis-pola-pembelian-${outletName}-${startDate}-${endDate}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        showAlert('success', '✅ Data analisis berhasil diekspor!');
    }

    function showEmptyStates() {
        document.getElementById('periodRange').textContent = '-';
        document.getElementById('totalDays').textContent = '-';
        document.getElementById('totalTransactions').textContent = '-';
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
                        <p class="text-sm text-gray-400">Refresh halaman atau coba lagi nanti</p>
                    </div>
                </td>
            </tr>
        `;
        
        document.getElementById('topMenuList').classList.add('hidden');
        document.getElementById('topMenuNoData').classList.remove('hidden');
        
        document.getElementById('trendingUpList').classList.add('hidden');
        document.getElementById('trendingUpNoData').classList.remove('hidden');
        document.getElementById('trendingDownList').classList.add('hidden');
        document.getElementById('trendingDownNoData').classList.remove('hidden');
        
        document.getElementById('bundleCards').classList.add('hidden');
        document.getElementById('bundleCardsNoData').classList.remove('hidden');
        
        // Hide charts and show no data message
        const hourlyDiv = document.getElementById('hourlyPatternChart').closest('div');
        const dailyDiv = document.getElementById('dailyPatternChart').closest('div');
        
        hourlyDiv.classList.add('hidden');
        document.getElementById('hourlyChartNoData').classList.remove('hidden');
        dailyDiv.classList.add('hidden');
        document.getElementById('dailyChartNoData').classList.remove('hidden');
        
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
    function formatDate(dateString) {
        if (!dateString) return '-';
        try {
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        } catch (e) {
            return dateString;
        }
    }

    function formatCurrency(amount) {
        if (isNaN(amount)) amount = 0;
        return new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR',
            minimumFractionDigits: 0,
            maximumFractionDigits: 0
        }).format(amount);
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