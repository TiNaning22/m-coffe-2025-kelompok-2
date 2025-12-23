@extends('layouts.app')

@section('title', 'Laporan Bahan Baku')

@section('content')

<!-- Alert Notification -->
<div id="alertContainer" class="fixed top-4 right-4 z-50 space-y-3 w-80">
    <!-- Alert will appear here dynamically -->
</div>

<!-- Page Title + Action -->
<div class="mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
        <h1 class="text-4xl font-bold text-gray-800">Laporan Bahan Baku</h1>
        <div class="flex gap-2">
            <button onclick="printReport()" class="px-4 py-2 bg-white text-orange-500 border border-orange-500 rounded-lg hover:bg-orange-50 flex items-center gap-2">
                <i data-lucide="printer" class="w-5 h-5"></i>
                Cetak
            </button>
            <button onclick="exportReport()" class="px-4 py-2 bg-white text-green-600 border border-green-600 rounded-lg hover:bg-green-50 flex items-center gap-2">
                <i data-lucide="file-text" class="w-5 h-5"></i>
                Ekspor
            </button>
        </div>
    </div>
</div>

<!-- Card: Info Outlet -->
<div class="bg-white rounded-md p-4 shadow-md mb-4 flex flex-col md:flex-row md:items-center md:justify-between">
    <div class="mb-3 md:mb-0 flex items-start gap-2">
        <i data-lucide="store" class="w-5 h-5 text-gray-600 mt-1"></i>
        <div>
            <h4 class="text-lg font-semibold text-gray-800">Menampilkan laporan untuk: <span id="outletName">Outlet 1</span></h4>
            <p class="text-sm text-gray-600">Periode: <span id="dateRangeDisplay">01 Mei 2025 - 14 Mei 2025</span></p>
        </div>
    </div>
</div>

<!-- Main Content -->
<div class="bg-white rounded-lg shadow p-6 mb-6">
    <h1 class="text-3xl font-bold text-gray-800">Laporan Bahan Baku</h1>
    <p class="text-sm text-gray-600">Penggunaan bahan baku berdasarkan order di <span id="outletName2">Outlet 1</span></p>
    
    <!-- Filter + Search -->
    <div class="flex flex-col md:flex-row md:items-end gap-4 mt-4 w-full">
        <!-- Filter Tanggal -->
        <div class="flex-1">
            <h2 class="text-sm font-medium text-gray-800 mb-1">Rentang Tanggal</h2>
            <div class="flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <i data-lucide="calendar" class="w-5 h-5 text-gray-400"></i>
                    </span>
                    <input type="text" id="dateRange" placeholder="Pilih rentang tanggal"
                        class="w-full pl-10 pr-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d]" />
                </div>
            </div>
        </div>
        <!-- Cari Order/Produk -->
        <div class="flex-1">
            <h2 class="text-sm font-medium text-gray-800 mb-1">Cari Order/Produk</h2>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="search" class="w-5 h-5 text-gray-400"></i>
                </span>
                <input type="text" id="searchInput" placeholder="Cari nomor order atau produk..."
                    class="w-full pl-10 pr-4 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-[#3b6b0d]" />
            </div>
        </div>
    </div>

    <!-- Loading state -->
    <div id="loadingState" class="py-12 flex flex-col items-center justify-center gap-2">
        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" 
             stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" 
             class="animate-spin text-[#3b6b0d]">
            <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
        </svg>
        <span class="text-gray-500">Memuat data...</span>
    </div>

    <!-- No data state -->
    <div id="noDataState" class="py-12 flex flex-col items-center justify-center hidden">
        <i data-lucide="package-x" class="w-16 h-16 text-gray-400"></i>
        <p class="mt-4 text-gray-600">Tidak ada data untuk periode yang dipilih</p>
    </div>

    <!-- Content area (tables will be inserted here) -->
    <div id="tablesContainer" class="mt-5 space-y-8 hidden">
        <!-- Table: Bahan Baku Pembelian -->
        <div id="purchaseContainer" class="hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="shopping-cart" class="w-5 h-5 text-purple-500"></i>
                Bahan Baku - Pembelian
            </h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-700 bg-gray-50">
                        <tr>
                            <th class="py-3 font-bold px-4">No. Order</th>
                            <th class="py-3 font-bold px-4">Produk</th>
                            <th class="py-3 font-bold px-4">Tanggal</th>
                            <th class="py-3 font-bold px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 divide-y" id="purchaseTable">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Table: Bahan Baku Produksi -->
        <div id="productionContainer" class="hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="factory" class="w-5 h-5 text-blue-500"></i>
                Bahan Baku - Produksi
            </h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-700 bg-gray-50">
                        <tr>
                            <th class="py-3 font-bold px-4">No. Order</th>
                            <th class="py-3 font-bold px-4">Produk</th>
                            <th class="py-3 font-bold px-4">Tanggal</th>
                            <th class="py-3 font-bold px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 divide-y" id="productionTable">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Table: Bahan Baku Waste -->
        <div id="wasteContainer" class="hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="trash-2" class="w-5 h-5 text-red-500"></i>
                Bahan Baku - Waste
            </h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-700 bg-gray-50">
                        <tr>
                            <th class="py-3 font-bold px-4">No. Order</th>
                            <th class="py-3 font-bold px-4">Produk</th>
                            <th class="py-3 font-bold px-4">Tanggal</th>
                            <th class="py-3 font-bold px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 divide-y" id="wasteTable">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Table: Bahan Baku Adjustment -->
        <div id="adjustmentContainer" class="hidden">
            <h2 class="text-xl font-bold text-gray-800 mb-4 flex items-center gap-2">
                <i data-lucide="settings" class="w-5 h-5 text-orange-500"></i>
                Bahan Baku - Penyesuaian
            </h2>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="text-left text-gray-700 bg-gray-50">
                        <tr>
                            <th class="py-3 font-bold px-4">No. Order</th>
                            <th class="py-3 font-bold px-4">Produk</th>
                            <th class="py-3 font-bold px-4">Tanggal</th>
                            <th class="py-3 font-bold px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-700 divide-y" id="adjustmentTable">
                        <!-- Data akan diisi oleh JavaScript -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Bahan Baku -->
<div id="materialDetailModal" class="fixed inset-0 z-50 flex items-center justify-center hidden">
    <div class="modal-overlay absolute inset-0 bg-gray-900 opacity-50"></div>
    
    <div class="modal-container bg-white w-11/12 md:max-w-4xl mx-auto rounded-xl shadow-lg z-50 overflow-y-auto max-h-[90vh]">
        <!-- Modal Header -->
        <div class="modal-header px-6 py-4 border-b flex justify-between items-center bg-gray-50 rounded-t-xl">
            <div>
                <h3 class="text-xl font-bold text-gray-800" id="modalOrderNumber">Detail Bahan Baku</h3>
                <p class="text-sm text-gray-600" id="modalProductName"></p>
            </div>
            <button onclick="closeMaterialModal()" class="text-gray-400 hover:text-gray-600 close-modal">
                <i data-lucide="x" class="w-6 h-6"></i>
            </button>
        </div>
        
        <!-- Modal Content -->
        <div class="modal-content px-6 py-4">
            <!-- Info Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6 p-4 bg-blue-50 rounded-lg">
                <div class="text-center">
                    <p class="text-sm text-gray-600">Jenis</p>
                    <p class="text-lg font-semibold text-gray-800" id="modalType">Produksi</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600">Tanggal</p>
                    <p class="text-lg font-semibold text-gray-800" id="modalDate">15 Mei 2025</p>
                </div>
                <div class="text-center">
                    <p class="text-sm text-gray-600">Total Bahan</p>
                    <p class="text-lg font-semibold text-gray-800" id="modalTotalMaterials">5 items</p>
                </div>
            </div>

            <!-- Detail Bahan Baku -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-3 flex items-center gap-2">
                    <i data-lucide="package" class="w-5 h-5 text-[#3b6b0d]"></i>
                    Detail Penggunaan Bahan Baku
                </h4>
                
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-gray-700 bg-gray-50">
                            <tr>
                                <th class="py-3 font-bold px-4">Bahan Baku</th>
                                <th class="py-3 font-bold px-4 text-right">Stok Sebelum</th>
                                <th class="py-3 font-bold px-4 text-right">Bahan Digunakan</th>
                                <th class="py-3 font-bold px-4 text-right">Stok Sesudah</th>
                                <th class="py-3 font-bold px-4">Satuan</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 divide-y" id="materialDetailTable">
                            <!-- Data akan diisi oleh JavaScript -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Catatan -->
            <div class="bg-yellow-50 p-4 rounded-lg border border-yellow-200">
                <h5 class="font-semibold text-gray-800 mb-2 flex items-center gap-2">
                    <i data-lucide="info" class="w-4 h-4 text-yellow-600"></i>
                    Catatan
                </h5>
                <p class="text-sm text-gray-600" id="modalNotes">- Tidak ada catatan khusus -</p>
            </div>
        </div>
        
        <!-- Modal Footer -->
        <div class="modal-footer px-6 py-4 border-t bg-gray-50 rounded-b-xl flex justify-end gap-2">
            <button onclick="closeMaterialModal()" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/flowbite/2.3.0/flowbite.min.js"></script>

<script>
    // Data storage
    let materialData = [];
    let groupedData = {
        purchase: {},
        production: {},
        waste: {},
        adjustment: {}
    };
    let currentStartDate;
    let currentEndDate;
    let currentOutletId;

    document.addEventListener('DOMContentLoaded', function() {
        initializePage();
    });

    function initializePage() {
        // Get selected outlet ID
        currentOutletId = getSelectedOutletId();
        
        // Set default dates
        const defaultDates = getDefaultDateRange();
        currentStartDate = formatDateForAPI(defaultDates[0]);
        currentEndDate = formatDateForAPI(defaultDates[1]);
        
        // Set display
        document.getElementById('dateRangeDisplay').textContent = 
            `${formatDateForDisplay(defaultDates[0])} - ${formatDateForDisplay(defaultDates[1])}`;
        
        // Update outlet name display
        updateOutletNameDisplay();
        
        // Initialize date picker
        initializeDatePicker();
        
        // Load initial data
        fetchMaterialData();
        
        // Initialize Lucide icons
        if (window.lucide) {
            lucide.createIcons();
        }
        
        // Listen for outlet changes
        setupOutletChangeListener();
    }

    // Function to get selected outlet ID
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

    // Function to get outlet name
    function getOutletName(outletId) {
        // Try to get from localStorage
        try {
            const outletData = JSON.parse(localStorage.getItem('outlets') || '[]');
            const outlet = outletData.find(o => o.id == outletId);
            return outlet ? outlet.name : `Outlet ${outletId}`;
        } catch (e) {
            console.log('Error getting outlet name:', e);
            return `Outlet ${outletId}`;
        }
    }

    // Update outlet name display
    function updateOutletNameDisplay() {
        const outletName = getOutletName(currentOutletId);
        document.getElementById('outletName').textContent = outletName;
        document.getElementById('outletName2').textContent = outletName;
    }

    // Function to get auth token
    function getAuthToken() {
        const token = localStorage.getItem('token');
        if (token && token !== 'undefined') {
            return token;
        }
        
        // Try sessionStorage as fallback
        const sessionToken = sessionStorage.getItem('token');
        if (sessionToken && sessionToken !== 'undefined') {
            return sessionToken;
        }
        
        return null;
    }

    function getDefaultDateRange() {
        const today = new Date();
        const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
        return [firstDay, today];
    }

    function formatDateForAPI(date) {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        return `${year}-${month}-${day}`;
    }

    function formatDateForDisplay(date) {
        return date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function formatDateTimeForDisplay(date) {
        return date.toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
    }

    function initializeDatePicker() {
        flatpickr("#dateRange", {
            mode: "range",
            dateFormat: "d M Y",
            defaultDate: getDefaultDateRange(),
            locale: "id",
            onChange: function(selectedDates, dateStr) {
                if (selectedDates.length === 2) {
                    currentStartDate = formatDateForAPI(selectedDates[0]);
                    currentEndDate = formatDateForAPI(selectedDates[1]);
                    
                    const displayStartDate = formatDateForDisplay(selectedDates[0]);
                    const displayEndDate = formatDateForDisplay(selectedDates[1]);
                    
                    document.getElementById('dateRangeDisplay').textContent = `${displayStartDate} - ${displayEndDate}`;
                    
                    // Fetch data dengan tanggal baru
                    fetchMaterialData();
                    
                    showAlert('info', `Memuat data dari ${displayStartDate} sampai ${displayEndDate}`);
                }
            }
        });
    }

    // Setup listener for outlet changes
    function setupOutletChangeListener() {
        // Listen for storage changes
        window.addEventListener('storage', function(event) {
            if (event.key === 'selectedOutletId') {
                const newOutletId = event.newValue;
                if (newOutletId && newOutletId !== currentOutletId) {
                    currentOutletId = newOutletId;
                    updateOutletNameDisplay();
                    fetchMaterialData();
                }
            }
        });

        // Also check for outlet changes periodically
        setInterval(() => {
            const savedOutletId = localStorage.getItem('selectedOutletId');
            if (savedOutletId && savedOutletId != currentOutletId) {
                currentOutletId = savedOutletId;
                updateOutletNameDisplay();
                fetchMaterialData();
            }
        }, 1000);
    }

    // Fetch data dari API
    function fetchMaterialData() {
        showLoading(true);
        
        // Get token from localStorage
        const token = getAuthToken();
        if (!token) {
            showAlert('error', 'Anda belum login. Silakan login terlebih dahulu.');
            setTimeout(() => {
                window.location.href = '/login';
            }, 2000);
            return;
        }
        
        // Build URL dengan parameter query string
        let url = '/api/get-stock-history';
        const params = new URLSearchParams();
        
        // Tambahkan semua parameter
        params.append('outlet_id', currentOutletId);
        params.append('date_from', currentStartDate);
        params.append('date_to', currentEndDate);
        params.append('per_page', 1000);
        
        // Tambahkan parameter ke URL
        url += `?${params.toString()}`;
        
        console.log('Fetching from:', url);
        
        fetch(url, {
            method: 'GET',
            headers: {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => {
            console.log('Response status:', response.status);
            
            if (response.status === 401) {
                localStorage.removeItem('token');
                showAlert('error', 'Sesi telah habis. Silakan login kembali.');
                setTimeout(() => {
                    window.location.href = '/login';
                }, 2000);
                throw new Error('Unauthorized');
            }
            
            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }
            
            return response.json();
        })
        .then(data => {
            console.log('Data received:', data);
            
            // Handle response structure
            if (data && data.data && Array.isArray(data.data)) {
                materialData = data.data;
                console.log(`Loaded ${materialData.length} items`);
                
                if (materialData.length > 0) {
                    processMaterialData(materialData);
                    showAlert('success', `Berhasil memuat ${materialData.length} data laporan`);
                } else {
                    showNoData(true);
                    showAlert('info', 'Tidak ada data untuk periode yang dipilih');
                }
            } else {
                materialData = [];
                showNoData(true);
                showAlert('info', 'Tidak ada data untuk periode yang dipilih');
            }
            
            showLoading(false);
        })
        .catch(error => {
            console.error('Error fetching material data:', error);
            showAlert('error', 'Gagal memuat data. Silakan coba lagi nanti.');
            showLoading(false);
            showNoData(true);
        });
    }

    // Process data
    function processMaterialData(data) {
        groupedData = {
            purchase: {},
            production: {},
            waste: {},
            adjustment: {}
        };

        console.log('Processing data count:', data.length);

        if (!Array.isArray(data) || data.length === 0) {
            showNoData(true);
            document.getElementById('tablesContainer').classList.add('hidden');
            return;
        }

        data.forEach((item, index) => {
            let type = (item.type || 'production').toString().toLowerCase();
            
            // Normalize type names
            const typeMapping = {
                'pembelian': 'purchase',
                'produksi': 'production',
                'waste': 'waste',
                'penyesuaian': 'adjustment'
            };
            
            if (typeMapping[type]) {
                type = typeMapping[type];
            }
            
            // Create unique key
            let orderKey;
            if (item.order_id) {
                orderKey = `order-${item.order_id}-${item.id || index}`;
            } else if (item.product_id) {
                orderKey = `product-${item.product_id}-${item.id || index}`;
            } else {
                orderKey = `item-${item.id || index}`;
            }

            // Initialize group if not exists
            if (!groupedData[type]) {
                groupedData[type] = {};
            }
            
            if (!groupedData[type][orderKey]) {
                groupedData[type][orderKey] = {
                    order_number: item.order?.order_number || 
                                 (item.order_number || `TRX-${item.id}`),
                    product_name: item.product?.name || 
                                 (item.product_name || 'Transaksi Umum'),
                    date: item.created_at,
                    notes: item.notes || '-',
                    materials: []
                };
            }
            
            // Add material
            if (item.raw_material) {
                groupedData[type][orderKey].materials.push({
                    name: item.raw_material.name || 'Bahan Tidak Diketahui',
                    stock_before: parseFloat(item.stock_before) || 0,
                    material_used: parseFloat(item.quantity_change) || 0,
                    stock_after: parseFloat(item.stock_after) || 0,
                    unit: item.raw_material.unit || 'pcs'
                });
            }
        });

        console.log('Grouped data:', {
            purchase: Object.keys(groupedData.purchase || {}).length,
            production: Object.keys(groupedData.production || {}).length,
            waste: Object.keys(groupedData.waste || {}).length,
            adjustment: Object.keys(groupedData.adjustment || {}).length
        });

        displayMaterialData();
    }

    // Display data
    function displayMaterialData() {
        document.getElementById('purchaseTable').innerHTML = '';
        document.getElementById('productionTable').innerHTML = '';
        document.getElementById('wasteTable').innerHTML = '';
        document.getElementById('adjustmentTable').innerHTML = '';
        
        const hasPurchaseData = groupedData.purchase && Object.keys(groupedData.purchase).length > 0;
        const hasProductionData = groupedData.production && Object.keys(groupedData.production).length > 0;
        const hasWasteData = groupedData.waste && Object.keys(groupedData.waste).length > 0;
        const hasAdjustmentData = groupedData.adjustment && Object.keys(groupedData.adjustment).length > 0;
        
        const hasAnyData = hasPurchaseData || hasProductionData || hasWasteData || hasAdjustmentData;
        
        if (!hasAnyData) {
            showNoData(true);
            document.getElementById('tablesContainer').classList.add('hidden');
            return;
        }
        
        // Display each type
        if (hasPurchaseData) {
            displayTable('purchase', 'purchaseTable', 'purchaseContainer');
        } else {
            document.getElementById('purchaseContainer').classList.add('hidden');
        }
        
        if (hasProductionData) {
            displayTable('production', 'productionTable', 'productionContainer');
        } else {
            document.getElementById('productionContainer').classList.add('hidden');
        }
        
        if (hasWasteData) {
            displayTable('waste', 'wasteTable', 'wasteContainer');
        } else {
            document.getElementById('wasteContainer').classList.add('hidden');
        }
        
        if (hasAdjustmentData) {
            displayTable('adjustment', 'adjustmentTable', 'adjustmentContainer');
        } else {
            document.getElementById('adjustmentContainer').classList.add('hidden');
        }
        
        document.getElementById('tablesContainer').classList.remove('hidden');
        showNoData(false);
        
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function displayTable(type, tableId, containerId) {
        const table = document.getElementById(tableId);
        const data = groupedData[type];
        
        if (!table || !data) return;
        
        Object.keys(data).forEach(key => {
            const group = data[key];
            const row = document.createElement('tr');
            
            let formattedDate;
            try {
                const date = new Date(group.date);
                formattedDate = date.toLocaleDateString('id-ID', {
                    day: 'numeric',
                    month: 'long',
                    year: 'numeric'
                });
            } catch (e) {
                formattedDate = 'Tanggal tidak valid';
            }
            
            row.innerHTML = `
                <td class="py-4 px-4 font-medium">${group.order_number}</td>
                <td class="py-4 px-4">${group.product_name}</td>
                <td class="py-4 px-4 text-gray-600">${formattedDate}</td>
                <td class="py-4 px-4 text-right">
                    <button onclick="showMaterialDetail('${type}', '${key}')" 
                            class="px-3 py-1 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d520a] flex items-center gap-1 justify-end ml-auto">
                        <i data-lucide="eye" class="w-4 h-4"></i>
                        Detail
                    </button>
                </td>
            `;
            table.appendChild(row);
        });
        
        document.getElementById(containerId).classList.remove('hidden');
    }

    function showMaterialDetail(type, key) {
        const data = groupedData[type];
        if (!data) return;
        
        const group = data[key];
        if (!group) {
            showAlert('error', 'Data detail tidak ditemukan');
            return;
        }
        
        document.getElementById('modalOrderNumber').textContent = group.order_number;
        document.getElementById('modalProductName').textContent = group.product_name;
        
        const typeLabels = {
            purchase: 'Pembelian',
            production: 'Produksi',
            waste: 'Waste',
            adjustment: 'Penyesuaian'
        };
        document.getElementById('modalType').textContent = typeLabels[type] || type;
        
        try {
            const date = new Date(group.date);
            document.getElementById('modalDate').textContent = date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        } catch (e) {
            document.getElementById('modalDate').textContent = group.date;
        }
        
        document.getElementById('modalTotalMaterials').textContent = `${group.materials.length} bahan`;
        document.getElementById('modalNotes').textContent = group.notes;
        
        const table = document.getElementById('materialDetailTable');
        table.innerHTML = '';
        
        if (group.materials && group.materials.length > 0) {
            group.materials.forEach(material => {
                const row = document.createElement('tr');
                const changeClass = material.material_used >= 0 ? 'text-green-600' : 'text-red-600';
                const changePrefix = material.material_used >= 0 ? '+' : '';
                
                row.innerHTML = `
                    <td class="py-3 px-4 border-b">${material.name}</td>
                    <td class="py-3 px-4 text-right border-b">${formatNumber(material.stock_before)}</td>
                    <td class="py-3 px-4 text-right border-b ${changeClass} font-medium">${changePrefix}${formatNumber(material.material_used)}</td>
                    <td class="py-3 px-4 text-right border-b">${formatNumber(material.stock_after)}</td>
                    <td class="py-3 px-4 border-b">${material.unit}</td>
                `;
                table.appendChild(row);
            });
        } else {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td colspan="5" class="py-4 px-4 text-center text-gray-500">
                    Tidak ada data bahan baku
                </td>
            `;
            table.appendChild(row);
        }
        
        document.getElementById('materialDetailModal').classList.remove('hidden');
        document.body.classList.add('overflow-hidden');
        
        if (window.lucide) {
            lucide.createIcons();
        }
    }

    function formatNumber(num) {
        if (isNaN(num)) return '0';
        return parseFloat(num).toLocaleString('id-ID');
    }

    function closeMaterialModal() {
        document.getElementById('materialDetailModal').classList.add('hidden');
        document.body.classList.remove('overflow-hidden');
    }

    // Search functionality
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        const searchTerm = this.value.toLowerCase();
        
        ['purchaseTable', 'productionTable', 'wasteTable', 'adjustmentTable'].forEach(tableId => {
            const table = document.getElementById(tableId);
            if (!table) return;
            
            const rows = table.querySelectorAll('tbody tr');
            let hasVisibleRows = false;
            
            rows.forEach(row => {
                const cells = row.querySelectorAll('td');
                if (cells.length >= 2) {
                    const orderText = cells[0].textContent.toLowerCase();
                    const productText = cells[1].textContent.toLowerCase();
                    
                    if (orderText.includes(searchTerm) || productText.includes(searchTerm)) {
                        row.style.display = '';
                        hasVisibleRows = true;
                    } else {
                        row.style.display = 'none';
                    }
                }
            });
            
            const containerId = tableId.replace('Table', 'Container');
            const container = document.getElementById(containerId);
            if (container) {
                container.classList.toggle('hidden', !hasVisibleRows);
            }
        });
    });

    function showLoading(show) {
        document.getElementById('loadingState').style.display = show ? 'flex' : 'none';
        if (show) {
            document.getElementById('tablesContainer').classList.add('hidden');
            document.getElementById('noDataState').classList.add('hidden');
        }
    }

    function showNoData(show) {
        const noData = document.getElementById('noDataState');
        if (show) {
            noData.style.display = 'flex';
            document.getElementById('tablesContainer').classList.add('hidden');
        } else {
            noData.style.display = 'none';
        }
    }

    // ============================
    // PRINT FUNCTION
    // ============================

    function printReport() {
        if (materialData.length === 0) {
            showAlert('error', 'Tidak ada data untuk dicetak');
            return;
        }

        showAlert('info', 'Mempersiapkan laporan untuk dicetak...');
        
        // Get outlet name and date range
        const outletName = getOutletName(currentOutletId);
        const startDateDisplay = formatDateForDisplay(new Date(currentStartDate));
        const endDateDisplay = formatDateForDisplay(new Date(currentEndDate));
        const printDate = new Date().toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        // Count total materials
        let totalMaterials = 0;
        Object.keys(groupedData).forEach(type => {
            const typeData = groupedData[type];
            if (typeData) {
                Object.keys(typeData).forEach(key => {
                    const group = typeData[key];
                    if (group.materials) {
                        totalMaterials += group.materials.length;
                    }
                });
            }
        });

        // Create print content
        let printContent = `
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Laporan Bahan Baku - ${outletName}</title>
                <style>
                    @media print {
                        @page {
                            margin: 20mm;
                        }
                        
                        body {
                            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                            font-size: 12px;
                            color: #333;
                            margin: 0;
                            padding: 0;
                        }
                        
                        .print-header {
                            text-align: center;
                            margin-bottom: 20px;
                            border-bottom: 2px solid #3b6b0d;
                            padding-bottom: 15px;
                        }
                        
                        .print-header h1 {
                            color: #3b6b0d;
                            margin: 0 0 10px 0;
                            font-size: 22px;
                        }
                        
                        .print-info {
                            display: flex;
                            justify-content: space-between;
                            margin-bottom: 20px;
                            padding: 10px;
                            background-color: #f8f9fa;
                            border-radius: 5px;
                        }
                        
                        .print-info div {
                            flex: 1;
                        }
                        
                        .print-info strong {
                            color: #3b6b0d;
                        }
                        
                        .print-summary {
                            display: grid;
                            grid-template-columns: repeat(4, 1fr);
                            gap: 10px;
                            margin-bottom: 20px;
                        }
                        
                        .summary-box {
                            padding: 15px;
                            border-radius: 5px;
                            text-align: center;
                            background-color: #f8f9fa;
                        }
                        
                        .summary-box.purchase { border-left: 4px solid #9333ea; }
                        .summary-box.production { border-left: 4px solid #3b82f6; }
                        .summary-box.waste { border-left: 4px solid #ef4444; }
                        .summary-box.adjustment { border-left: 4px solid #f59e0b; }
                        
                        .summary-box h3 {
                            margin: 0 0 5px 0;
                            font-size: 14px;
                            color: #555;
                        }
                        
                        .summary-box .count {
                            font-size: 24px;
                            font-weight: bold;
                            color: #333;
                        }
                        
                        .print-section {
                            margin-bottom: 25px;
                            page-break-inside: avoid;
                        }
                        
                        .print-section h2 {
                            color: #3b6b0d;
                            padding-bottom: 8px;
                            margin-bottom: 15px;
                            border-bottom: 1px solid #e5e7eb;
                            font-size: 16px;
                        }
                        
                        .print-table {
                            width: 100%;
                            border-collapse: collapse;
                            margin-bottom: 15px;
                        }
                        
                        .print-table th {
                            background-color: #3b6b0d;
                            color: white;
                            padding: 10px;
                            text-align: left;
                            font-weight: 600;
                            border: 1px solid #ddd;
                        }
                        
                        .print-table td {
                            padding: 10px;
                            border: 1px solid #ddd;
                        }
                        
                        .print-table tr:nth-child(even) {
                            background-color: #f8f9fa;
                        }
                        
                        .badge {
                            display: inline-block;
                            padding: 3px 8px;
                            border-radius: 12px;
                            font-size: 11px;
                            font-weight: 600;
                        }
                        
                        .badge-purchase { background-color: #9333ea; color: white; }
                        .badge-production { background-color: #3b82f6; color: white; }
                        .badge-waste { background-color: #ef4444; color: white; }
                        .badge-adjustment { background-color: #f59e0b; color: white; }
                        
                        .positive { color: #059669; }
                        .negative { color: #dc2626; }
                        
                        .print-footer {
                            margin-top: 30px;
                            padding-top: 20px;
                            border-top: 1px solid #e5e7eb;
                            text-align: center;
                            color: #6b7280;
                            font-size: 11px;
                        }
                        
                        .print-footer p {
                            margin: 5px 0;
                        }
                    }
                    
                    .no-print {
                        display: none;
                    }
                </style>
            </head>
            <body>
                <div class="print-header">
                    <h1>LAPORAN BAHAN BAKU</h1>
                    <p>Sistem Manajemen Inventori</p>
                </div>
                
                <div class="print-info">
                    <div>
                        <strong>Outlet:</strong> ${outletName}<br>
                        <strong>Outlet ID:</strong> ${currentOutletId}
                    </div>
                    <div>
                        <strong>Periode:</strong> ${startDateDisplay} s/d ${endDateDisplay}<br>
                        <strong>Total Data:</strong> ${materialData.length} transaksi
                    </div>
                    <div>
                        <strong>Tanggal Cetak:</strong> ${printDate}<br>
                        <strong>Total Bahan:</strong> ${totalMaterials} item
                    </div>
                </div>
                
                <div class="print-summary">
                    <div class="summary-box purchase">
                        <h3>PEMBELIAN</h3>
                        <div class="count">${Object.keys(groupedData.purchase || {}).length}</div>
                        <small>transaksi</small>
                    </div>
                    <div class="summary-box production">
                        <h3>PRODUKSI</h3>
                        <div class="count">${Object.keys(groupedData.production || {}).length}</div>
                        <small>transaksi</small>
                    </div>
                    <div class="summary-box waste">
                        <h3>WASTE</h3>
                        <div class="count">${Object.keys(groupedData.waste || {}).length}</div>
                        <small>transaksi</small>
                    </div>
                    <div class="summary-box adjustment">
                        <h3>PENYESUAIAN</h3>
                        <div class="count">${Object.keys(groupedData.adjustment || {}).length}</div>
                        <small>transaksi</small>
                    </div>
                </div>`;
        
        // Add each section
        const sections = [
            { type: 'purchase', title: 'PEMBELIAN BAHAN BAKU', color: 'purchase' },
            { type: 'production', title: 'PRODUKSI', color: 'production' },
            { type: 'waste', title: 'WASTE / BUANGAN', color: 'waste' },
            { type: 'adjustment', title: 'PENYESUAIAN STOK', color: 'adjustment' }
        ];
        
        sections.forEach(section => {
            const data = groupedData[section.type];
            if (data && Object.keys(data).length > 0) {
                printContent += `
                    <div class="print-section">
                        <h2>
                            <span class="badge badge-${section.color}">${section.title}</span>
                            (${Object.keys(data).length} transaksi)
                        </h2>
                        
                        <table class="print-table">
                            <thead>
                                <tr>
                                    <th>No. Order</th>
                                    <th>Produk/Deskripsi</th>
                                    <th>Tanggal</th>
                                    <th>Jumlah Bahan</th>
                                    <th>Catatan</th>
                                </tr>
                            </thead>
                            <tbody>`;
                
                Object.keys(data).forEach(key => {
                    const group = data[key];
                    printContent += `
                        <tr>
                            <td>${group.order_number}</td>
                            <td>${group.product_name}</td>
                            <td>${formatDateTimeForDisplay(new Date(group.date))}</td>
                            <td>${group.materials.length} bahan</td>
                            <td>${group.notes || '-'}</td>
                        </tr>`;
                });
                
                printContent += `
                            </tbody>
                        </table>
                    </div>`;
            }
        });
        
        // Add material details if any
        let hasMaterialDetails = false;
        let materialDetailsContent = '';
        
        Object.keys(groupedData).forEach(type => {
            const typeData = groupedData[type];
            if (typeData) {
                Object.keys(typeData).forEach(key => {
                    const group = typeData[key];
                    if (group.materials && group.materials.length > 0) {
                        hasMaterialDetails = true;
                        
                        const typeLabel = type === 'purchase' ? 'Pembelian' : 
                                        type === 'production' ? 'Produksi' : 
                                        type === 'waste' ? 'Waste' : 'Penyesuaian';
                        
                        materialDetailsContent += `
                            <div class="print-section">
                                <h3>${typeLabel}: ${group.order_number}</h3>
                                <p><strong>Produk:</strong> ${group.product_name}</p>
                                <p><strong>Tanggal:</strong> ${formatDateTimeForDisplay(new Date(group.date))}</p>
                                
                                <table class="print-table">
                                    <thead>
                                        <tr>
                                            <th>Bahan Baku</th>
                                            <th>Stok Sebelum</th>
                                            <th>Penggunaan</th>
                                            <th>Stok Sesudah</th>
                                            <th>Satuan</th>
                                        </tr>
                                    </thead>
                                    <tbody>`;
                        
                        group.materials.forEach(material => {
                            const changeClass = material.material_used >= 0 ? 'positive' : 'negative';
                            const changeSign = material.material_used >= 0 ? '+' : '';
                            
                            materialDetailsContent += `
                                <tr>
                                    <td>${material.name}</td>
                                    <td>${formatNumber(material.stock_before)}</td>
                                    <td class="${changeClass}">${changeSign}${formatNumber(material.material_used)}</td>
                                    <td>${formatNumber(material.stock_after)}</td>
                                    <td>${material.unit}</td>
                                </tr>`;
                        });
                        
                        materialDetailsContent += `
                                    </tbody>
                                </table>
                                <p><strong>Catatan:</strong> ${group.notes || '-'}</p>
                            </div>`;
                    }
                });
            }
        });
        
        if (hasMaterialDetails) {
            printContent += `
                <div class="print-section">
                    <h2>DETAIL BAHAN BAKU</h2>
                    ${materialDetailsContent}
                </div>`;
        }
        
        // Add footer
        printContent += `
                <div class="print-footer">
                    <p>Laporan ini dibuat secara otomatis oleh sistem.</p>
                    <p>© ${new Date().getFullYear()} - Sistem Manajemen Inventori</p>
                    <p>Halaman 1 dari 1</p>
                </div>
            </body>
            </html>`;
        
        // Open print window
        const printWindow = window.open('', '_blank');
        printWindow.document.write(printContent);
        printWindow.document.close();
        
        // Wait for content to load then print
        printWindow.onload = function() {
            setTimeout(() => {
                printWindow.focus();
                printWindow.print();
                printWindow.close();
                showAlert('success', 'Laporan berhasil dicetak');
            }, 500);
        };
    }

    // ============================
    // EXPORT CSV FUNCTION
    // ============================

    function exportReport() {
        if (materialData.length === 0) {
            showAlert('error', 'Tidak ada data untuk diekspor');
            return;
        }

        showAlert('info', 'Mempersiapkan laporan untuk diekspor...');
        
        // Generate CSV content
        const csvContent = generateCSVContent();
        
        // Create blob and download
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement("a");
        const url = URL.createObjectURL(blob);
        
        const outletName = getOutletName(currentOutletId).replace(/\s+/g, '-');
        const filename = `laporan-bahan-baku-${outletName}-${currentStartDate}-${currentEndDate}.csv`;
        link.setAttribute("href", url);
        link.setAttribute("download", filename);
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        URL.revokeObjectURL(url);
        
        showAlert('success', `Laporan berhasil diekspor (${materialData.length} data)`);
    }

    function generateCSVContent() {
        const outletName = getOutletName(currentOutletId);
        const startDateDisplay = formatDateForDisplay(new Date(currentStartDate));
        const endDateDisplay = formatDateForDisplay(new Date(currentEndDate));
        const exportDate = new Date().toLocaleDateString('id-ID', {
            day: 'numeric',
            month: 'long',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        let csv = '';
        
        // Header information
        csv += 'LAPORAN BAHAN BAKU\n';
        csv += `Outlet,${outletName}\n`;
        csv += `Outlet ID,${currentOutletId}\n`;
        csv += `Periode,${startDateDisplay} s/d ${endDateDisplay}\n`;
        csv += `Tanggal Ekspor,${exportDate}\n`;
        csv += `Total Transaksi,${materialData.length}\n\n`;
        
        // Summary section
        csv += 'RINGKASAN\n';
        csv += 'Jenis,Total Transaksi,Total Bahan\n';
        csv += `Pembelian,${Object.keys(groupedData.purchase || {}).length},${countTotalMaterials('purchase')}\n`;
        csv += `Produksi,${Object.keys(groupedData.production || {}).length},${countTotalMaterials('production')}\n`;
        csv += `Waste,${Object.keys(groupedData.waste || {}).length},${countTotalMaterials('waste')}\n`;
        csv += `Penyesuaian,${Object.keys(groupedData.adjustment || {}).length},${countTotalMaterials('adjustment')}\n\n`;
        
        // Transaction details
        csv += 'DETAIL TRANSAKSI\n';
        csv += 'No,Tipe,No. Order,Produk,Tanggal,Jumlah Bahan,Catatan\n';
        
        let rowNumber = 1;
        Object.keys(groupedData).forEach(type => {
            const typeData = groupedData[type];
            if (typeData) {
                const typeLabel = type === 'purchase' ? 'Pembelian' : 
                                type === 'production' ? 'Produksi' : 
                                type === 'waste' ? 'Waste' : 'Penyesuaian';
                
                Object.keys(typeData).forEach(key => {
                    const group = typeData[key];
                    const formattedDate = formatDateTimeForDisplay(new Date(group.date));
                    
                    csv += `${rowNumber},`;
                    csv += `${typeLabel},`;
                    csv += `"${group.order_number}",`;
                    csv += `"${group.product_name}",`;
                    csv += `${formattedDate},`;
                    csv += `${group.materials.length},`;
                    csv += `"${group.notes || '-'}"\n`;
                    
                    rowNumber++;
                });
            }
        });
        
        csv += '\n';
        
        // Material details
        csv += 'DETAIL BAHAN BAKU\n';
        csv += 'Tipe,No. Order,Bahan Baku,Stok Sebelum,Penggunaan,Stok Sesudah,Satuan\n';
        
        Object.keys(groupedData).forEach(type => {
            const typeData = groupedData[type];
            if (typeData) {
                const typeLabel = type === 'purchase' ? 'Pembelian' : 
                                type === 'production' ? 'Produksi' : 
                                type === 'waste' ? 'Waste' : 'Penyesuaian';
                
                Object.keys(typeData).forEach(key => {
                    const group = typeData[key];
                    
                    group.materials.forEach(material => {
                        csv += `${typeLabel},`;
                        csv += `"${group.order_number}",`;
                        csv += `"${material.name}",`;
                        csv += `${material.stock_before},`;
                        csv += `${material.material_used},`;
                        csv += `${material.stock_after},`;
                        csv += `${material.unit}\n`;
                    });
                });
            }
        });
        
        return csv;
    }

    function countTotalMaterials(type) {
        let total = 0;
        const typeData = groupedData[type];
        if (typeData) {
            Object.keys(typeData).forEach(key => {
                const group = typeData[key];
                if (group.materials) {
                    total += group.materials.length;
                }
            });
        }
        return total;
    }

    function convertToCSV(data) {
        const headers = Object.keys(data[0]);
        const rows = data.map(row => 
            headers.map(header => {
                const cell = row[header];
                if (cell === null || cell === undefined) return '';
                const cellStr = String(cell);
                return cellStr.includes(',') || cellStr.includes('"') || cellStr.includes('\n') 
                    ? `"${cellStr.replace(/"/g, '""')}"` 
                    : cellStr;
            }).join(',')
        );
        
        return [headers.join(','), ...rows].join('\n');
    }

    function showAlert(type, message) {
        const alertContainer = document.getElementById('alertContainer');
        const alert = document.createElement('div');
        alert.className = `px-4 py-3 rounded-lg shadow-md ${type === 'error' ? 'bg-red-100 text-red-700' : 
                        type === 'success' ? 'bg-green-100 text-[#3b6b0d]' : 
                        type === 'info' ? 'bg-blue-100 text-blue-700' : 'bg-yellow-100 text-yellow-700'}`;
        alert.innerHTML = `
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i data-lucide="${type === 'error' ? 'alert-circle' : 
                                    type === 'success' ? 'check-circle' : 
                                    'info'}" 
                    class="w-5 h-5"></i>
                    <span>${message}</span>
                </div>
                <button onclick="this.parentElement.parentElement.remove()">
                    <i data-lucide="x" class="w-5 h-5"></i>
                </button>
            </div>
        `;
        alertContainer.appendChild(alert);
        
        if (window.lucide) {
            lucide.createIcons();
        }
        
        setTimeout(() => {
            if (alert.parentNode) {
                alert.remove();
            }
        }, 5000);
    }
    
    // Debug commands
    window.debugMaterialReport = {
        getData: () => materialData,
        getGroupedData: () => groupedData,
        getOutletId: () => currentOutletId,
        getOutletName: () => getOutletName(currentOutletId),
        reload: () => fetchMaterialData(),
        testAPI: () => {
            const token = getAuthToken();
            const url = `/api/get-stock-history?outlet_id=${currentOutletId}&date_from=${currentStartDate}&date_to=${currentEndDate}&per_page=1000`;
            console.log('Testing API URL:', url);
            
            fetch(url, {
                headers: { 
                    'Authorization': `Bearer ${token}`,
                    'Accept': 'application/json'
                }
            })
            .then(r => {
                console.log('Test Response status:', r.status);
                return r.json();
            })
            .then(d => {
                console.log('Test Response data:', d);
                console.log('Response structure:', Object.keys(d));
                if (d.data) {
                    console.log('data array length:', d.data.length);
                    if (d.data.length > 0) {
                        console.log('First item:', d.data[0]);
                    }
                }
            })
            .catch(e => console.error('Test API Error:', e));
        },
        exportTestCSV: () => {
            if (materialData.length === 0) {
                console.log('No data to export');
                return;
            }
            
            const csvContent = generateCSVContent();
            console.log('Generated CSV content preview:');
            console.log(csvContent.substring(0, 500) + '...');
            
            const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            console.log('CSV Blob URL:', url);
        }
    };
</script>

<style>
    .flatpickr-day.selected,
    .flatpickr-day.startRange,
    .flatpickr-day.endRange {
        background-color: #3b6b0d;
        color: white;
        border-color: #3b6b0d;
    }

    .flatpickr-day.selected:hover,
    .flatpickr-day.startRange:hover,
    .flatpickr-day.endRange:hover {
        background-color: #335e0c;
        color: white;
        border-color: #335e0c;
    }

    .flatpickr-day.inRange {
        background-color: #dcfce7;
        color: #166534;
    }

    .flatpickr-day:hover {
        background-color: #bbf7d0;
        color: black;
    }

    .flatpickr-day:focus {
        outline: none;
        box-shadow: 0 0 0 2px #86efac;
    }

    .flatpickr-day.today:not(.selected):not(.inRange) {
        border: 1px solid #3b6b0d;
        background-color: #f0fdf4;
    }
</style>

@endsection