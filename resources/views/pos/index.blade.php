<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kifa Bakery Pusat - POS System</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- SweetAlert2 -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        .empty-cart {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100%;
            color: #9CA3AF;
        }
        .empty-cart i {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .cart-items-container {
            overflow-y: auto;
            flex-grow: 1;
        }
        .cart-item-grid {
            display: grid;
            grid-template-columns: minmax(150px, 2fr) 120px 80px 100px 40px;
            gap: 10px;
            align-items: center;
            padding: 12px 16px;
            border-bottom: 1px solid #f3f4f6;
        }
        @media (max-width: 1024px) {
            .cart-item-grid {
                grid-template-columns: minmax(120px, 2fr) 100px 70px 90px 40px;
            }
        }
        .qty-control {
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .qty-input {
            width: 40px;
            text-align: center;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 4px;
        }
        .discount-input {
            width: 70px;
            text-align: right;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            padding: 4px;
        }
        /* New styles for sticky cart footer */
        .cart-section {
            display: flex;
            flex-direction: column;
            height: 100%;
        }
        .payment-section {
            margin-top: auto;
            background: white;
        }
        /* Scrollable products */
        .products-list-container {
            overflow-y: auto;
            flex-grow: 1;
            padding-bottom: 80px; /* Space for recommendation toast */
        }
        /* Payment method selection */
        .payment-method {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 8px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .payment-method:hover {
            border-color: #3b6b0d;
        }
        .payment-method.selected {
            border-color: #3b6b0d;
            background-color: #f0f9f0;
        }
        /* Print styles for invoice */
        @media print {
            body * {
                visibility: hidden;
            }
            #invoice-print, #invoice-print * {
                visibility: visible;
            }
            #invoice-print {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
            }
        }
        /* Member search dropdown */
        .member-search-container {
            position: relative;
        }
        .member-results {
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            border: 1px solid #d1d5db;
            border-radius: 4px;
            max-height: 200px;
            overflow-y: auto;
            z-index: 10;
            display: none;
        }
        .member-item {
            padding: 8px 12px;
            cursor: pointer;
            border-bottom: 1px solid #f3f4f6;
        }
        .member-item:hover {
            background-color: #f9fafb;
        }
        .member-item.active {
            background-color: #dcfce7;
            color: #166534;
        }
        /* Recommendation Toast Modal */
        .recommendation-toast {
            position: fixed;
            bottom: 20px;
            right: 20px;
            left: 20px;
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
            border: 1px solid #e5e7eb;
            z-index: 1000;
            animation: slideUp 0.3s ease-out;
            max-height: 70vh;
            display: flex;
            flex-direction: column;
        }
        @keyframes slideUp {
            from {
                transform: translateY(100px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        .recommendation-header {
            padding: 16px 20px;
            background: linear-gradient(135deg, #3b6b0d 0%, #4a7c14 100%);
            color: white;
            border-radius: 12px 12px 0 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .recommendation-content {
            padding: 0;
            overflow-y: auto;
            max-height: calc(70vh - 130px);
        }
        .recommendation-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 12px;
            padding: 16px;
        }
        .recommendation-item {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            padding: 14px;
            transition: all 0.2s;
            cursor: pointer;
            display: flex;
            flex-direction: column;
        }
        .recommendation-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            border-color: #3b6b0d;
        }
        .recommendation-badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 8px;
            background: #f0f9ff;
            color: #0369a1;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        .recommendation-name {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 4px;
            font-size: 14px;
            line-height: 1.4;
        }
        .recommendation-reason {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 8px;
            line-height: 1.3;
        }
        .recommendation-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: auto;
        }
        .confidence-badge {
            background: #fef3c7;
            color: #92400e;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 600;
        }
        .add-recommendation-btn {
            background: #3b6b0d;
            color: white;
            border: none;
            border-radius: 6px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s;
        }
        .add-recommendation-btn:hover {
            background: #335e0c;
        }
        .close-recommendation {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            padding: 4px;
        }
        .no-recommendations {
            text-align: center;
            padding: 40px 20px;
            color: #6b7280;
        }
    </style>
</head>
<body class="bg-white font-sans overflow-x-hidden">
    <div class="container-fluid p-0">
        <!-- Enhanced Navbar -->
        <nav class="navbar bg-white shadow-sm border-b py-4 px-5">
            <div class="flex flex-col md:flex-row md:justify-between md:items-center w-full gap-3">
                <a href="#" class="text-[#3b6b0d] font-bold text-xl md:text-2xl">
                    <span id="outletName">Loading ...</span>
                </a>
                <div class="flex flex-wrap gap-2 items-center">
                    <button id="btnIncomeModal" class="px-3 py-1.5 text-sm text-white font-bold bg-[#3b6b0d] border border-green-300 rounded-md hover:bg-[#335e0c] transition-colors">
                        <i class="fas fa-money-bill mr-1.5 text-white text-base"></i> Rp 0
                    </button>

                    <button id="btnCashierModal" class="px-3 py-1.5 text-sm text-white font-bold bg-[#3b6b0d] border border-green-300 rounded-md hover:bg-[#335e0c] transition-colors">
                        <i class="fas fa-cash-register mr-1.5 text-white text-base"></i> Kas kasir
                    </button>
                    
                    <button class="px-5 py-2.5 text-base text-[#3b6b0d] font-bold rounded-md hover:bg-green-50 transition-colors">
                        <i class="fas fa-user mr-2 text-[#3b6b0d] text-base"></i>
                        <span id="userLabel" class="font-medium">Loading...</span>
                    </button>

                    <button id="logoutButton" class="px-3 py-1.5 text-sm text-white font-bold bg-[#3b6b0d] border border-green-300 rounded-md hover:bg-[#335e0c] transition-colors">
                        <i class="fas fa-sign-out-alt mr-1.5 text-white text-lg"></i>
                    </button>
                </div>
            </div>
        </nav>

        <div class="main-container flex h-[calc(100vh-68px)] overflow-hidden">
            <!-- Products Section -->
            <div class="products-section w-2/3 bg-white flex flex-col border-r-2 border-green-200">
                <!-- Search and Categories Section -->
                <div class="p-4">
                    <div class="search-bar mb-3">
                        <input
                            id="searchInput"
                            type="text"
                            class="w-full px-3 py-2 text-sm rounded-md border border-[#335e0c] focus:outline-none focus:border-[#3b6b0d] focus:ring-1 focus:ring-[#3b6b0d] placeholder-gray-400 transition-all duration-200"
                            placeholder="Cari produk atau scan barcode..."
                            autofocus
                        >
                    </div>

                    <div class="category-container overflow-x-auto whitespace-nowrap pb-1 mb-2">
                        <ul id="categoryTabs" class="nav flex-nowrap">
                            <!-- Categories will be dynamically added here -->
                        </ul>
                    </div>
                </div>

                <hr class="border-t border-[#3b6b0d] opacity-30 my-0">

                <!-- Products List -->
                <div id="productsContainer" class="products-list-container p-4">
                    <div class="empty-cart p-8 text-center">
                        <i class="fas fa-spinner fa-spin text-gray-300"></i>
                        <p class="text-gray-500 text-lg font-medium">Memuat produk...</p>
                    </div>
                </div>
            </div>

            <!-- Cart Section -->
            <div class="cart-section w-1/3 bg-white flex flex-col overflow-hidden border-l-2 border-[#335e0c]">
                <div class="cart-header p-4 border-b-2 border-[#335e0c]">
                    <h4 class="text-lg m-0 flex items-center font-semibold">
                        <i class="fas fa-shopping-cart text-[#3b6b0d] mr-3"></i> Keranjang
                    </h4>
                </div>

                <div class="cart-column-headers p-4 text-sm font-semibold text-gray-600 bg-gray-50">
                    <div class="grid grid-cols-12">
                        <div class="col-span-5">Produk</div>
                        <div class="col-span-2 text-center">Qty</div>
                        <div class="col-span-3 text-center">Diskon</div>
                        <div class="col-span-2 text-right">Subtotal</div>
                    </div>
                </div>

                <div id="cartItems" class="cart-items-container">
                    <!-- Empty cart state -->
                    <div id="emptyCart" class="empty-cart p-8 text-center">
                        <i class="fas fa-shopping-cart text-gray-300"></i>
                        <p class="text-gray-500 text-lg font-medium">Keranjang kosong</p>
                        <p class="text-gray-400 text-sm mt-1">Tambahkan produk ke keranjang</p>
                    </div>
                </div>

                <!-- Payment Section - Now sticks to bottom -->
                <div class="payment-section p-5 border-t border-green-200">
                    <div class="flex justify-between mb-1">
                        <div class="summary-item text-base text-gray-700">Subtotal</div>
                        <div id="subtotal" class="summary-item text-base text-gray-700">Rp 0</div>
                    </div>
                    <div class="flex justify-between mb-1">
                        <div class="summary-item text-base text-gray-700">Diskon</div>
                        <div id="totalDiscount" class="summary-item text-base text-gray-700">Rp 0</div>
                    </div>
                    <div class="flex justify-between mb-1">
                        <div class="summary-item text-base text-gray-700">Subtotal Qty</div>
                        <div id="totalQty" class="summary-item text-base text-gray-700">0</div>
                    </div>
                    <div class="flex justify-between mb-3">
                        <div class="summary-item text-base text-gray-500">Pajak (0%)</div>
                        <div id="taxAmount" class="summary-item text-base text-gray-500">Rp 0</div>
                    </div>

                    <!-- Divider -->
                    <div class="border-t border-green-200 my-3"></div>

                    <div class="flex justify-between mb-5">
                        <div class="summary-item text-lg text-gray-800 font-bold">Total</div>
                        <div id="total" class="text-[#3b6b0d] font-extrabold text-2xl">Rp 0</div>
                    </div>
                    <div class="border-t border-green-200 my-3 mb-3"></div>
                    <!-- Tombol Pembayaran -->
                    <button id="btnPaymentModal" class="bg-[#3b6b0d] text-white border border-[#3b6b0d] w-full py-2 font-semibold rounded-md text-sm mb-3 hover:bg-[#335e0c] transition-colors">
                        <i class="fas fa-money-bill-wave mr-2"></i> Pembayaran
                    </button>

                    <!-- Tombol Riwayat Transaksi -->
                    <button id="btnHistoryModal" class="border border-gray-300 w-full py-2 text-sm rounded-md bg-white hover:bg-gray-50 transition-colors">
                        <i class="fas fa-history mr-2"></i> Riwayat Transaksi
                    </button>
                </div>
            </div>
            {{-- Cart section end --}}
        </div>
    </div>

    <!-- Recommendation Toast Modal -->
    <div id="recommendationToast" class="recommendation-toast hidden">
        <div class="recommendation-header">
            <div>
                <h3 class="text-lg font-bold flex items-center">
                    {{-- <i class="fas fa-lightbulb mr-2"></i> --}}
                    Rekomendasi Produk
                </h3>
                <p class="text-sm opacity-90 mt-1">Sering dibeli bersama dengan produk di keranjang Anda</p>
            </div>
            <button id="closeRecommendation" class="close-recommendation">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <div class="recommendation-content">
            <div id="recommendationGrid" class="recommendation-grid">
                <!-- Recommendations will be dynamically added here -->
            </div>
            <div id="noRecommendations" class="no-recommendations hidden">
                <i data-lucide="shopping-bag" class="w-12 h-12 mx-auto mb-3 text-gray-300"></i>
                <p class="font-medium">Belum ada rekomendasi</p>
                <p class="text-sm mt-1">Tambahkan lebih banyak produk ke keranjang</p>
            </div>
        </div>
    </div>

    <!-- Include other modals -->
    @include('partials.pos.payment-modal')
    @include('partials.pos.invoice-modal')
    @include('partials.pos.cashier-modal')
    @include('partials.pos.history-modal')
    @include('partials.pos.income-modal')
    @include('partials.pos.stock')

<script> 
    let processPaymentHandler;
    let currentRecommendations = [];

    document.addEventListener('DOMContentLoaded', function() {
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Initialize cart and product data
        let cart = [];
        let products = [];
        let categories = [];
        let outletInfo = {
            id: parseInt(localStorage.getItem('outlet_id')) || 1,
            tax: 0,
            qris: null,
            bank_account: null,
            shift_id: parseInt(localStorage.getItem('shift_id')) || null
        };
        let selectedMember = null;
        let scanTimeout;
        let lastScanTime = 0;
        const SCAN_THRESHOLD = 100;
        const MIN_BARCODE_LENGTH = 3;
        let barcodeScanInProgress = false;
        let barcodeBuffer = '';
        let barcodeCompleteTimeout = null;

        const outletName = localStorage.getItem('outlet_name') || 'Kifa Bakery Pusat';
        document.getElementById('outletName').textContent = outletName;
        
        // DOM elements
        const searchInput = document.getElementById('searchInput');
        const categoryTabs = document.getElementById('categoryTabs');
        const productsContainer = document.getElementById('productsContainer');
        const cartItemsContainer = document.getElementById('cartItems');
        const emptyCartElement = document.getElementById('emptyCart');
        const subtotalElement = document.getElementById('subtotal');
        const totalDiscountElement = document.getElementById('totalDiscount');
        const taxAmountElement = document.getElementById('taxAmount');
        const totalElement = document.getElementById('total');
        const recommendationToast = document.getElementById('recommendationToast');
        const recommendationGrid = document.getElementById('recommendationGrid');
        const noRecommendations = document.getElementById('noRecommendations');
        const closeRecommendationBtn = document.getElementById('closeRecommendation');
        
        // API Configuration
        const API_BASE_URL = 'https://new.tokokifa.com';
        const API_TOKEN = localStorage.getItem('token') || '';
        
        // Format currency
        function formatCurrency(num) {
            return 'Rp ' + num.toLocaleString('id-ID');
        }

        // Parse currency input to number
        function parseCurrencyInput(value) {
            return parseInt(value.replace(/[^0-9]/g, '')) || 0;
        }

        // Show SweetAlert notification
        function showNotification(message, type = 'success') {
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });
            
            let icon = 'check-circle';
            let background = '#F97316';
            
            if (type === 'error') {
                icon = 'x-circle';
                background = '#EF4444';
            } else if (type === 'warning') {
                icon = 'alert-circle';
                background = '#F59E0B';
            } else if (type === 'info') {
                icon = 'info';
                background = '#3B82F6';
            }
            
            Toast.fire({
                iconHtml: `<i data-lucide="${icon}" class="text-white"></i>`,
                title: message,
                background: background,
                color: 'white',
                iconColor: 'white'
            });
            
            lucide.createIcons();
        }
        
        // Modal functions
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }

        // Fungsi untuk menampilkan rekomendasi toast
        function showRecommendationToast() {
            recommendationToast.classList.remove('hidden');
        }

        function hideRecommendationToast() {
            recommendationToast.classList.add('hidden');
        }

        // Fungsi untuk mengambil rekomendasi produk
        async function fetchRecommendations() {
            if (cart.length === 0) {
                hideRecommendationToast();
                return;
            }

            const productIds = cart.map(item => item.id);
            
            console.log('Fetching recommendations for:', productIds);
            
            try {
                const outletId = window.currentOutletId || localStorage.getItem('outlet_id') || OUTLET_ID;
                
                if (!outletId) {
                    console.error('Outlet ID not found');
                    hideRecommendationToast();
                    return;
                }

                const response = await fetch('/api/menu-analysis/pos-recomendation/detailed', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_TOKEN}`,
                        'Accept': 'application/json'
                    },
                    credentials: 'include',
                    body: JSON.stringify({
                        product_ids: productIds,
                        outlet_id: parseInt(outletId),
                        limit: 5
                    })
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();
                
                // ✅ DEBUG: Cek structure response
                console.log('API Response:', data);
                console.log('Recommendations:', data.recommendations);
                console.log('Recommendations length:', data.recommendations?.length);
                
                // ✅ Cek apakah ada recommendations
                if (data.success && data.recommendations && data.recommendations.length > 0) {
                    currentRecommendations = data.recommendations;
                    console.log('Current recommendations set:', currentRecommendations);
                    renderRecommendations();
                    showRecommendationToast();
                } else {
                    console.log('No recommendations or empty');
                    hideRecommendationToast();
                }
            } catch (error) {
                console.error('Error fetching recommendations:', error);
                hideRecommendationToast();
            }
        }

        // Fungsi untuk merender rekomendasi di toast
        function renderRecommendations() {
            console.log('renderRecommendations called with:', currentRecommendations);
            
            if (!recommendationGrid) {
                console.error('recommendationGrid element not found!');
                return;
            }
            
            recommendationGrid.innerHTML = '';
            
            if (!currentRecommendations || currentRecommendations.length === 0) {
                console.log('No recommendations to render');
                if (noRecommendations) {
                    noRecommendations.classList.remove('hidden');
                }
                recommendationGrid.classList.add('hidden');
                return;
            }
            
            if (noRecommendations) {
                noRecommendations.classList.add('hidden');
            }
            recommendationGrid.classList.remove('hidden');
            
            currentRecommendations.forEach((rec, index) => {
                // ✅ Support both response structures
                const productName = rec.product_name || rec.name;
                const productId = rec.product_id || rec.id;
                const confidence = rec.confidence || rec.ml_metrics?.confidence || 0;
                const reason = rec.reason || rec.ml_metrics?.reason || 'Sering dibeli bersama';
                const badge = rec.badge || { icon: '', text: 'REKOMENDASI' };
                
                console.log(`Rendering rec ${index}:`, { productName, productId, confidence });
                
                const confidenceColor = confidence >= 60 ? 'bg-green-100 text-green-800' : 
                                    confidence >= 40 ? 'bg-yellow-100 text-yellow-800' : 
                                    'bg-blue-100 text-blue-800';
                
                const recItem = document.createElement('div');
                recItem.className = 'recommendation-item';
                recItem.innerHTML = `
                    <div class="recommendation-badge">
                        Rekomendasi
                    </div>
                    <div class="recommendation-name">${productName}</div>
                    <div class="recommendation-reason">${reason}</div>
                    <div class="recommendation-stats">
                        <span class="confidence-badge ${confidenceColor}">
                            ${confidence}% cocok
                        </span>
                        <button class="add-recommendation-btn" data-index="${index}" data-product-id="${productId}">
                            <i data-lucide="plus" class="w-3 h-3 mr-1"></i>
                            Tambah
                        </button>
                    </div>
                `;
                
                recommendationGrid.appendChild(recItem);
            });
            
            console.log('Recommendations rendered, reinitializing lucide icons...');
            lucide.createIcons();
            
            // Event listener untuk tombol tambah
            document.querySelectorAll('.add-recommendation-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.stopPropagation();
                    const index = parseInt(this.getAttribute('data-index'));
                    console.log('Add button clicked for index:', index);
                    addRecommendationToCart(index);
                });
            });
            
            // Event listener untuk klik item rekomendasi
            document.querySelectorAll('.recommendation-item').forEach((item, idx) => {
                item.addEventListener('click', function(e) {
                    if (!e.target.classList.contains('add-recommendation-btn') && 
                        !e.target.closest('.add-recommendation-btn')) {
                        console.log('Item clicked for index:', idx);
                        addRecommendationToCart(idx);
                    }
                });
            });
            
            console.log('Event listeners attached');
        }

        // Fungsi untuk menambahkan rekomendasi ke keranjang
        function addRecommendationToCart(index) {
            const rec = currentRecommendations[index];
            
            console.log('Adding recommendation to cart:', rec);
            
            // ✅ Support both response structures
            const productId = rec.product_id || rec.id;
            const productName = rec.product_name || rec.name;
            const price = rec.price || 0;
            const stock = rec.stock || 0;
            const isAvailable = rec.is_available !== undefined ? rec.is_available : true;
            
            // Validasi data
            if (!productId || !productName) {
                console.error('Invalid product data:', rec);
                showNotification('Data produk tidak lengkap', 'error');
                return;
            }
            
            // Cek ketersediaan
            if (!isAvailable) {
                showNotification('Stok produk habis', 'error');
                return;
            }

            // Cek stok di cart
            const cartItem = cart.find(item => item.id === productId);
            const reservedInCart = cartItem ? cartItem.quantity : 0;
            const availableStock = stock - reservedInCart;
            
            if (availableStock <= 0) {
                showNotification('Stok produk habis', 'error');
                return;
            }

            // Tambahkan ke keranjang
            if (cartItem) {
                if (cartItem.quantity + 1 > stock) {
                    showNotification('Stok tidak mencukupi', 'error');
                    return;
                }
                cartItem.quantity += 1;
                cartItem.subtotal = calculateItemSubtotal(cartItem);
                showNotification(`${productName} ditambahkan (${cartItem.quantity}x)`, 'success');
            } else {
                cart.push({
                    id: productId,
                    name: productName,
                    price: price,
                    quantity: 1,
                    stock: stock,
                    discount: 0,
                    subtotal: price,
                    is_active: true
                });
                showNotification(`${productName} ditambahkan ke keranjang`, 'success');
            }

            // Update tampilan
            syncProductStock();
            updateCart();
            fetchRecommendations(); // Refresh rekomendasi
        }

        // Event listener untuk tombol tutup rekomendasi
        closeRecommendationBtn.addEventListener('click', hideRecommendationToast);

        // Tutup rekomendasi ketika klik di luar area
        document.addEventListener('click', function(event) {
            if (!recommendationToast.contains(event.target) && !event.target.closest('.recommendation-toast')) {
                hideRecommendationToast();
            }
        });

        // Handle barcode scan
        async function handleBarcodeScan(barcode) {
            try {
                searchInput.value = '';
                
                const response = await fetch(`/api/outlets/${outletInfo.id}/products/barcode/${barcode}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_TOKEN}`,
                        'Accept': 'application/json'
                    },
                    credentials: 'include'
                });
                
                if (!response.ok) {
                    throw new Error('Produk tidak ditemukan');
                }
                
                const result = await response.json();
                
                if (!result.success || !result.data) {
                    throw new Error(result.message || 'Data produk tidak valid');
                }
                
                const product = result.data;
                
                if (!product.is_active) {
                    throw new Error('Produk ini tidak aktif dan tidak dapat dijual');
                }
                
                const productPrice = parseFloat(product.price) || 0;
                const productStock = product.inventory ? (parseInt(product.inventory.quantity) || 0) : 0;
                
                if (productStock <= 0) {
                    throw new Error('Stok produk habis');
                }
                
                const existingItem = cart.find(item => item.id === product.id);
                
                if (existingItem) {
                    if (existingItem.quantity + 1 > productStock) {
                        throw new Error('Stok tidak mencukupi');
                    }
                    existingItem.quantity += 1;
                    existingItem.subtotal = calculateItemSubtotal(existingItem);
                } else {
                    cart.push({
                        id: product.id,
                        name: product.name,
                        price: productPrice,
                        quantity: 1,
                        stock: productStock,
                        discount: 0,
                        subtotal: productPrice,
                        is_active: product.is_active
                    });
                }
                
                syncProductStock();
                updateCart();
                fetchRecommendations(); // Ambil rekomendasi setelah menambah produk
                searchInput.focus();
                showNotification(`${product.name} ditambahkan ke keranjang`, 'success');
                
            } catch (error) {
                console.error('Error handling barcode scan:', error);
                showNotification(error.message || 'Gagal memproses barcode', 'error');
                searchInput.focus();
            }
        }

        // Barcode scan detection
        searchInput.addEventListener('input', function(e) {
            const value = e.target.value.trim();
            const now = Date.now();
            const timeSinceLastChar = now - lastScanTime;
            
            clearTimeout(scanTimeout);
            clearTimeout(barcodeCompleteTimeout);
            
            if (!value) {
                barcodeScanInProgress = false;
                barcodeBuffer = '';
                return;
            }
            
            if (!barcodeScanInProgress && timeSinceLastChar < SCAN_THRESHOLD) {
                barcodeScanInProgress = true;
                barcodeBuffer = value;
            } else if (barcodeScanInProgress) {
                barcodeBuffer = value;
                
                barcodeCompleteTimeout = setTimeout(() => {
                    if (barcodeBuffer.length >= MIN_BARCODE_LENGTH) {
                        handleBarcodeScan(barcodeBuffer);
                        searchInput.value = '';
                    }
                    
                    barcodeScanInProgress = false;
                    barcodeBuffer = '';
                }, 50);
            } else {
                scanTimeout = setTimeout(() => {
                    const activeCategory = document.querySelector('#categoryTabs .nav-link.active')?.getAttribute('data-category') || 'all';
                    renderProducts(activeCategory, value);
                }, 300);
            }
            
            lastScanTime = now;
        });

        // Fetch outlet information
        async function fetchOutletInfo() {
            try {
                const response = await fetch(`/api/outlets/${outletInfo.id}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_TOKEN}`,
                        'Accept': 'application/json'
                    },
                    credentials: 'include'
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    outletInfo.tax = data.data.tax || 0;
                    outletInfo.qris = data.data.qris_url;
                    outletInfo.bank_account = {
                        atas_nama: data.data.atas_nama_bank,
                        bank: data.data.nama_bank,
                        nomor: data.data.nomor_transaksi_bank
                    };
                    
                    taxAmountElement.textContent = `Pajak (${outletInfo.tax}%)`;
                    
                    await fetchCurrentShift();
                }
            } catch (error) {
                console.error('Error fetching outlet info:', error);
            }
        }
    
        // Fetch current shift
        async function fetchCurrentShift() {
            try {
                const response = await fetch(`/api/shifts/${outletInfo.shift_id}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_TOKEN}`,
                        'Accept': 'application/json'
                    },
                    credentials: 'include'
                });
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success && data.data) {
                    outletInfo.shift_id = data.data.id;
                }
            } catch (error) {
                console.error('Error fetching current shift:', error);
            }
        }
        
        // Fetch products from API
        async function fetchProducts() {
            try {
                if (!API_TOKEN) {
                    throw new Error('Token tidak ditemukan');
                }
                
                const response = await fetch(`/api/products/outlet/${outletInfo.id}`, {
                    method: 'GET',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${API_TOKEN}`,
                        'Accept': 'application/json'
                    },
                    credentials: 'include'
                });
                
                if (response.status === 401) {
                    localStorage.removeItem('token');
                    window.location.href = '/login';
                    return;
                }
                
                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }
                
                const data = await response.json();
                
                if (data.success) {
                    products = data.data.map(product => ({
                        id: product.id,
                        name: product.name,
                        barcode: product.barcode,
                        price: parseFloat(product.price),
                        quantity: product.quantity,
                        min_stock: product.min_stock,
                        category: product.category || { name: 'uncategorized' },
                        outlets: product.outlets,
                        is_active: product.is_active !== undefined ? product.is_active : true
                    }));
                    
                    organizeProductsByCategory();
                    renderProducts();
                    renderCategories();
                    
                    // Store products in localStorage
                    const storageData = {
                        timestamp: new Date().getTime(),
                        products: products
                    };
                    localStorage.setItem('posProducts', JSON.stringify(storageData));
                } else {
                    throw new Error(data.message || 'Failed to load products');
                }
            } catch (error) {
                console.error('Error fetching products:', error);
                loadProductsFromLocalStorage();
            }
        }
        
        // Load products from localStorage
        function loadProductsFromLocalStorage() {
            try {
                const storedData = localStorage.getItem('posProducts');
                if (storedData) {
                    const parsedData = JSON.parse(storedData);
                    
                    if (parsedData.products && Array.isArray(parsedData.products)) {
                        products = parsedData.products;
                    } else if (Array.isArray(parsedData)) {
                        products = parsedData;
                    }
                    
                    if (products.length > 0) {
                        organizeProductsByCategory();
                        renderProducts();
                        renderCategories();
                        return true;
                    }
                }
                return false;
            } catch (error) {
                console.error('Error loading products from localStorage:', error);
                return false;
            }
        }
        
        // Organize products by category
        function organizeProductsByCategory() {
            const uniqueCategories = [...new Set(products.map(product => 
                product.category && product.category.name ? 
                product.category.name.toLowerCase() : 'uncategorized'
            ))];
            categories = ['all', ...uniqueCategories];
        }
        
        // Fungsi untuk sinkronkan stok produk
        function syncProductStock() {
            products.forEach(product => {
                const cartItem = cart.find(item => item.id === product.id);
                if (cartItem) {
                    product.availableStock = product.quantity - cartItem.quantity;
                } else {
                    product.availableStock = product.quantity;
                }
            });
            
            const activeCategory = document.querySelector('#categoryTabs .nav-link.active')?.getAttribute('data-category') || 'all';
            const searchTerm = searchInput.value;
            renderProducts(activeCategory, searchTerm);
        }

        // Fungsi untuk menambah quantity
        function increaseQuantity(index) {
            const item = cart[index];
            const product = products.find(p => p.id === item.id);
            
            if (!product) return;
            
            const availableStock = product.quantity - (item.quantity || 0);
            
            if (availableStock <= 0) {
                showNotification('Stok produk habis', 'error');
                return;
            }
            
            item.quantity += 1;
            item.subtotal = calculateItemSubtotal(item);
            
            syncProductStock();
            updateCart();
            fetchRecommendations(); // Refresh rekomendasi
        }

        // Fungsi untuk mengurangi quantity
        function decreaseQuantity(index) {
            const item = cart[index];
            
            if (item.quantity > 1) {
                item.quantity -= 1;
                item.subtotal = calculateItemSubtotal(item);
                
                syncProductStock();
                updateCart();
                fetchRecommendations(); // Refresh rekomendasi
            } else {
                cart.splice(index, 1);
                syncProductStock();
                updateCart();
                fetchRecommendations(); // Refresh rekomendasi
            }
        }

        // Render categories
        function renderCategories() {
            categoryTabs.innerHTML = '';
            
            categories.forEach(category => {
                const categoryName = category === 'all' ? 'Semua' : 
                                    category === 'uncategorized' ? 'Lainnya' : 
                                    category.charAt(0).toUpperCase() + category.slice(1);
                const isActive = category === 'all';
                
                const tabItem = document.createElement('li');
                tabItem.className = 'inline-flex';
                
                tabItem.innerHTML = `
                    <a href="#" data-category="${category}" class="nav-link ${isActive ? 'active' : ''} px-3 py-1.5 text-xs font-medium rounded-full mr-2 ${isActive ? 'bg-[#3b6b0d] text-white border-[#335e0c]' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-100'} border shadow-sm transition-all duration-200">
                        ${categoryName}
                    </a>
                `;
                
                categoryTabs.appendChild(tabItem);
            });
            
            document.querySelectorAll('#categoryTabs .nav-link').forEach(tab => {
                tab.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    document.querySelectorAll('#categoryTabs .nav-link').forEach(t => {
                        t.classList.remove('active', 'bg-[#3b6b0d]', 'text-white', 'border-[#335e0c]');
                        t.classList.add('bg-white', 'text-gray-700', 'border-gray-200');
                    });
                    
                    this.classList.remove('bg-white', 'text-gray-700', 'border-gray-200');
                    this.classList.add('active', 'bg-[#3b6b0d]', 'text-white', 'border-[#335e0c]');
                    
                    const category = this.getAttribute('data-category');
                    const searchTerm = searchInput.value;
                    renderProducts(category, searchTerm);
                });
            });
        }
        
        // Render products
        function renderProducts(filterCategory = 'all', searchTerm = '') {
            productsContainer.innerHTML = '';
            
            if (!products || products.length === 0) {
                productsContainer.innerHTML = `
                    <div class="empty-cart p-8 text-center">
                        <i data-lucide="package-x" class="w-12 h-12 mx-auto text-gray-300"></i>
                        <p class="text-gray-500 text-lg font-medium mt-4">Tidak ada produk tersedia</p>
                        <p class="text-gray-400 text-sm mt-1">Silakan perbarui data produk</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }
            
            const filteredProducts = products.filter(product => {
                const productCategory = product.category && product.category.name ? 
                                    product.category.name.toLowerCase() : 'uncategorized';
                
                const matchesCategory = filterCategory === 'all' || productCategory === filterCategory;
                const matchesSearch =
                    product.name.toLowerCase().includes(searchTerm.toLowerCase()) ||
                    (product.barcode && product.barcode.toLowerCase().includes(searchTerm.toLowerCase()));

                return matchesCategory && matchesSearch;
            });
            
            if (filteredProducts.length === 0) {
                productsContainer.innerHTML = `
                    <div class="empty-cart p-8 text-center">
                        <i data-lucide="search-x" class="w-12 h-12 mx-auto text-gray-300"></i>
                        <p class="text-gray-500 text-lg font-medium mt-4">Produk tidak ditemukan</p>
                        <p class="text-gray-400 text-sm mt-1">Coba kata kunci atau kategori lain</p>
                    </div>
                `;
                lucide.createIcons();
                return;
            }
            
            filteredProducts.forEach((product, index) => {
                const productElement = document.createElement('div');
                productElement.className = 'product-item mb-3';
                
                const categoryName = product.category && product.category.name ? 
                                    product.category.name : 'Uncategorized';
                
                productElement.setAttribute('data-category', categoryName.toLowerCase());
                productElement.setAttribute('data-name', product.name.toLowerCase());
                
                const cartItem = cart.find(item => item.id === product.id);
                const reservedInCart = cartItem ? cartItem.quantity : 0;
                const availableStock = (product.quantity || 0) - reservedInCart;

                // Produk tidak aktif
                if (product.is_active === false) {
                    productElement.innerHTML = `
                        <div class="product-card flex justify-between items-center p-4 bg-gray-100 border border-gray-300 rounded-lg opacity-75">
                            <div>
                                <div class="product-name text-base font-medium text-gray-500 line-through">${product.name}</div>
                                <div class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full mb-1 inline-block">TIDAK AKTIF</div>
                                <div class="product-price text-gray-500 font-semibold text-base">Rp ${parseFloat(product.price).toLocaleString('id-ID')}</div>
                            </div>
                            <button class="bg-gray-300 text-gray-600 border border-gray-400 rounded px-4 py-2 text-sm w-24 cursor-not-allowed" disabled>
                                <i data-lucide="x-circle" class="w-4 h-4 inline mr-1"></i> Tidak Aktif
                            </button>
                        </div>
                    `;
                    productsContainer.appendChild(productElement);
                    return;
                }
                
                const isOutOfStock = availableStock <= 0;
                const isLowStock = availableStock > 0 && availableStock <= (product.min_stock || 5);
                
                productElement.innerHTML = `
                    <div class="product-card flex justify-between items-center p-4 bg-white border border-gray-200 rounded-lg hover:shadow-sm transition-all">
                        <div>
                            <div class="product-name text-base font-medium">${product.name} (${availableStock})</div>
                            <div class="product-price text-[#3b6b0d] font-semibold text-base">Rp ${parseFloat(product.price).toLocaleString('id-ID')}</div>
                            ${isLowStock ? '<span class="low-stock bg-yellow-100 px-2 py-1 rounded text-sm text-yellow-800 font-medium mt-1 inline-block">Produk menipis</span>' : ''}
                        </div>
                        <div class="flex items-center">
                            <span class="product-category text-xs bg-gray-100 text-gray-600 px-2.5 py-1 rounded-full mr-3">
                                ${categoryName.toUpperCase()}
                            </span>
                            ${isOutOfStock ? 
                                '<button class="bg-gray-100 text-gray-500 border border-gray-300 rounded px-4 py-2 text-sm w-24">Habis</button>' : 
                                `<button class="btn-add-to-cart bg-[#3b6b0d] text-white border-none rounded px-4 py-2 text-sm flex items-center justify-center w-24 hover:bg-[#335e0c] transition-colors">
                                    <i data-lucide="plus" class="w-4 h-4 mr-1"></i> Tambah
                                </button>`
                            }
                        </div>
                    </div>
                `;
                
                productsContainer.appendChild(productElement);
            });
            
            lucide.createIcons();
            
            document.querySelectorAll('.btn-add-to-cart').forEach(button => {
                button.addEventListener('click', function() {
                    const productCard = this.closest('.product-card');
                    const productName = productCard.querySelector('.product-name').textContent.split(' (')[0];
                    const product = products.find(p => p.name === productName);
                    
                    if (!product || product.is_active === false) {
                        showNotification('Produk tidak tersedia', 'error');
                        return;
                    }
                    
                    const cartItem = cart.find(item => item.id === product.id);
                    const reservedInCart = cartItem ? cartItem.quantity : 0;
                    const availableStock = (product.quantity || 0) - reservedInCart;
                    
                    if (availableStock <= 0) {
                        showNotification('Stok produk habis', 'error');
                        return;
                    }

                    const existingItem = cart.find(item => item.id === product.id);
                    
                    if (existingItem) {
                        if (existingItem.quantity + 1 > product.quantity) {
                            showNotification('Stok tidak mencukupi', 'error');
                            return;
                        }
                        existingItem.quantity += 1;
                        existingItem.subtotal = calculateItemSubtotal(existingItem);
                    } else {
                        cart.push({
                            id: product.id,
                            name: product.name,
                            price: product.price,
                            quantity: 1,
                            stock: product.quantity,
                            discount: 0,
                            subtotal: product.price,
                            is_active: product.is_active
                        });
                    }
                    
                    syncProductStock();
                    updateCart();
                    fetchRecommendations(); // Ambil rekomendasi setelah menambah produk
                    
                    const activeFilter = document.querySelector('#categoryTabs .nav-link.active')?.getAttribute('data-category') || 'all';
                    const currentSearch = document.getElementById('searchProduct')?.value || '';
                    renderProducts(activeFilter, currentSearch);
                });
            });
        }

        // Fungsi untuk menghitung total quantity
        function calculateTotalQty() {
            return cart.reduce((total, item) => total + (item.quantity || 0), 0);
        }
        
        // Update cart display
        function updateCart() {
            cartItemsContainer.innerHTML = '';
        
            let rawSubtotal = 0;
            let totalDiscount = 0;
            let orderSubtotal = 0;
            let tax = 0;
            let grandTotal = 0;
            let totalQty = calculateTotalQty();
            
            if (cart.length === 0) {
                emptyCartElement.classList.remove('hidden');
                cartItemsContainer.appendChild(emptyCartElement);
                subtotalElement.textContent = 'Rp 0';
                totalDiscountElement.textContent = 'Rp 0';
                taxAmountElement.textContent = 'Rp 0';
                totalElement.textContent = 'Rp 0';
                document.getElementById('totalQty').textContent = '0';
                hideRecommendationToast(); // Sembunyikan rekomendasi jika keranjang kosong
                return;
            } else {
                emptyCartElement.classList.add('hidden');
            }
        
            cart.forEach((item, index) => {
                const itemPrice = item.price || 0;
                const itemQuantity = item.quantity || 0;
                const itemDiscount = item.discount || 0;
                
                const itemTotal = itemPrice * itemQuantity;
                const itemSubtotal = itemTotal - itemDiscount;
                
                rawSubtotal += itemTotal;
                totalDiscount += itemDiscount;
                orderSubtotal += itemSubtotal;
                
                item.subtotal = itemSubtotal;
                
                const cartItemElement = document.createElement('div');
                cartItemElement.className = 'cart-item hover:bg-gray-50';

                    
                    cartItemElement.innerHTML = `
                        <div class="cart-item-grid">
                            <div class="product-info">
                                <div class="product-name font-medium text-gray-800">${item.name}</div>
                                <div class="product-price text-sm text-gray-500">Rp ${item.price.toLocaleString('id-ID')}</div>
                            </div>
                            
                            <div class="quantity-control">
                                <div class="qty-control">
                                    <button class="btn-decrease px-2 py-1 border border-gray-300 bg-gray-100 rounded hover:bg-gray-200" data-index="${index}">
                                        <i data-lucide="minus" class="w-3 h-3"></i>
                                    </button>
                                    <input type="text" class="qty-input" value="${item.quantity}" data-index="${index}">
                                    <button class="btn-increase px-2 py-1 border border-gray-300 bg-gray-100 rounded hover:bg-gray-200" data-index="${index}">
                                        <i data-lucide="plus" class="w-3 h-3"></i>
                                    </button>
                                </div>
                            </div>
                            
                            <div class="discount-control">
                                <input type="text" class="discount-input" value="Rp ${item.discount.toLocaleString('id-ID')}" data-index="${index}" placeholder="Rp 0">
                            </div>
                            
                            <div class="subtotal text-right font-medium">
                                Rp ${itemSubtotal.toLocaleString('id-ID')}
                            </div>
                            
                            <div class="delete-btn">
                                <button class="btn-remove text-gray-400 hover:text-red-500" data-index="${index}">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </div>
                        </div>
                    `;
                    
                    cartItemsContainer.appendChild(cartItemElement);
                });
                
                document.getElementById('totalQty').textContent = totalQty.toString();

                tax = orderSubtotal * (outletInfo.tax / 100);
                grandTotal = orderSubtotal + tax;
                
                subtotalElement.textContent = `Rp ${rawSubtotal.toLocaleString('id-ID')}`;
                totalDiscountElement.textContent = `Rp ${totalDiscount.toLocaleString('id-ID')}`;
                taxAmountElement.textContent = `Rp ${tax.toLocaleString('id-ID')}`;
                totalElement.textContent = `Rp ${grandTotal.toLocaleString('id-ID')}`;
                
                lucide.createIcons();
                
                // Event listeners untuk quantity controls
                document.querySelectorAll('.qty-input').forEach(input => {
                    input.addEventListener('change', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const newQty = parseInt(this.value) || 1;
                        const item = cart[index];

                        if (newQty > item.stock) {
                            showNotification(`Stok hanya tersedia ${item.stock}`, 'error');
                            this.value = item.quantity;
                            return;
                        }
                        
                        cart[index].quantity = newQty;
                        cart[index].subtotal = calculateItemSubtotal(cart[index]);
                        
                        syncProductStock();
                        updateCart();
                        fetchRecommendations(); // Refresh rekomendasi
                    });
                });
                
                document.querySelectorAll('.btn-increase').forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const item = cart[index];
                        
                        if (item.quantity + 1 > item.stock) {
                            showNotification('Stok tidak mencukupi', 'error');
                            return;
                        }
                        
                        item.quantity += 1;
                        item.subtotal = calculateItemSubtotal(item);
                        
                        syncProductStock();
                        updateCart();
                        fetchRecommendations(); // Refresh rekomendasi
                    });
                });
                
                document.querySelectorAll('.btn-decrease').forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        if (cart[index].quantity > 1) {
                            cart[index].quantity -= 1;
                            cart[index].subtotal = calculateItemSubtotal(cart[index]);
                            
                            syncProductStock();
                            updateCart();
                            fetchRecommendations(); // Refresh rekomendasi
                        }
                    });
                });
                
                document.querySelectorAll('.btn-remove').forEach(button => {
                    button.addEventListener('click', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        cart.splice(index, 1);
                        
                        syncProductStock();
                        updateCart();
                        fetchRecommendations(); // Refresh rekomendasi
                    });
                });
                
                // Discount inputs
                document.querySelectorAll('.discount-input').forEach(input => {
                    input.addEventListener('blur', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const discount = parseCurrencyInput(this.value);
                        cart[index].discount = discount;
                        cart[index].subtotal = calculateItemSubtotal(cart[index]);
                        updateCart();
                    });
                    
                    input.addEventListener('change', function() {
                        const index = parseInt(this.getAttribute('data-index'));
                        const discount = parseCurrencyInput(this.value);
                        cart[index].discount = discount;
                        cart[index].subtotal = calculateItemSubtotal(cart[index]);
                        updateCart();
                    });
                });
            }
            
            function calculateItemSubtotal(item) {
                const basePrice = item.price * item.quantity;
                const discountAmount = item.discount || 0;
                return Math.max(0, basePrice - discountAmount);
            }

            // Payment button handler
            document.getElementById('btnPaymentModal').addEventListener('click', showPaymentModal);
            
            function showPaymentModal() {
                if (cart.length === 0) {
                    showNotification('Keranjang belanja kosong', 'warning');
                    return;
                }
                
                // Calculate totals
                const rawSubtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
                const totalDiscount = cart.reduce((sum, item) => sum + (item.discount || 0), 0);
                const orderSubtotal = rawSubtotal - totalDiscount;
                const tax = orderSubtotal * (outletInfo.tax / 100);
                const grandTotal = orderSubtotal + tax;
                
                // Update payment modal values
                // paymentGrandTotalElement.textContent = formatCurrency(grandTotal);
                
                openModal('paymentModal');
            }

            // History modal
            document.getElementById('btnHistoryModal').addEventListener('click', function() {
                openModal('historyModal');
            });

            // Income modal
            document.getElementById('btnIncomeModal').addEventListener('click', function() {
                openModal('incomeModal');
            });

            // Cashier modal
            document.getElementById('btnCashierModal').addEventListener('click', function() {
                openModal('cashierModal');
            });

            // Logout function
            document.getElementById('logoutButton').addEventListener('click', function() {
                fetch('/api/logout', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + localStorage.getItem('token')
                    },
                    credentials: 'include'
                })
                .then(res => {
                    if (!res.ok) {
                        throw new Error(`Logout failed with status ${res.status}`);
                    }
                    return res.json();
                })
                .then(() => {
                    localStorage.removeItem('token');
                    window.location.href = '/';
                })
                .catch(err => {
                    console.error('Logout error:', err);
                    showNotification('Gagal logout!', 'error');
                });
            });

            // Load user data
            const token = localStorage.getItem("token");
            const userLabel = document.getElementById("userLabel");

            if (!token) {
                console.warn("Token tidak ditemukan di localStorage.");
                userLabel.innerText = "Belum login";
                return;
            }

            fetch("/api/me", {
                method: "GET",
                headers: {
                    "Content-Type": "application/json",
                    "Authorization": `Bearer ${token}`
                },
                credentials: 'include'
            })
            .then(response => {
                if (response.status === 401) {
                    localStorage.removeItem('token');
                    window.location.href = '/login';
                    return;
                }
                
                if (!response.ok) {
                    throw new Error(`HTTP status ${response.status}`);
                }
                return response.json();
            })
            .then(data => {
                if (data.success && data.data) {
                    const user = data.data;
                    userLabel.innerText = user.name || user.email || "Pengguna";
                } else {
                    userLabel.innerText = "User tidak ditemukan";
                }
            })
            .catch(error => {
                console.error("Error saat ambil data user:", error);
                userLabel.innerText = "Gagal ambil user";
            });

            // Initialize
            window.clearCart = function() {
                cart = [];
                updateCart();
                showNotification('Keranjang telah dikosongkan', 'info');
            };
            
            window.refreshProducts = function() {
                fetchProducts();
            };
            
            // Load data
            fetchOutletInfo();
            updateCart();
            loadProductsFromLocalStorage();
            fetchProducts();
        });
</script>

</body>
</html>