<div class="sidebar bg-white text-gray-800 flex flex-col fixed h-full z-50 transition-all duration-300 ease-in-out" id="sidebar">
    <!-- Logo -->
    <div class="p-4 flex items-center justify-between border-b">
        <div class="flex items-center">
            <img src="/images/m-coffe.png" alt="Kifa Bakery Logo" class="w-10 h-10 object-contain" />
            <span class="ml-2 font-bold text-xl whitespace-nowrap sidebar-logo-text">M-Coffee</span>
        </div>
        <button id="toggleSidebarBtn" class="text-gray-500 hover:text-black hidden md:block transition-all">
            <i data-lucide="chevrons-left" class="w-5 h-5 text-black" id="toggleIcon"></i>
        </button>
    </div>

    <!-- Outlet Dropdown -->
    <div class="px-4 py-3 border-b">
        <div class="relative">
            <button id="outletDropdownButton" class="w-full flex items-center justify-between px-3 py-2 bg-gray-50 rounded-lg hover:bg-gray-100 transition-all">
                <div class="flex items-center">
                    <i data-lucide="store" class="w-5 h-5 text-black"></i>
                    <span class="ml-3 font-medium truncate sidebar-text">Loading outlets...</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500 transition-transform text-black" id="outletDropdownArrow"></i>
            </button>
            
            <!-- Outlet Dropdown Menu -->
            <div id="outletDropdown" class="hidden absolute left-0 right-0 mt-1 bg-white rounded-lg shadow-lg z-50 border border-gray-200 max-h-60 overflow-y-auto">
                <!-- Search Box -->
                <div class="p-2 border-b">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-2.5 w-4 h-4 text-gray-400"></i>
                        <input type="text" placeholder="Cari outlet..." class="w-full pl-9 pr-3 py-2 text-sm border rounded-lg focus:ring-1 focus:ring-green-700 focus:border-green-700">
                    </div>
                </div>
                
                <!-- Outlet List -->
                <div class="p-2">
                    <ul id="outletListContainer" class="divide-y divide-gray-100"></ul>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Menu -->
    <nav class="flex-1 overflow-y-auto py-4">
        <div class="px-4 py-2 group rounded-lg transition-all menu-item">
           <a href="/dashboard" class="flex items-center py-2 hover:text-green-700 transition-all menu-subitem">
                <i data-lucide="layout-dashboard" class="w-5 h-5 mr-3 text-black sidebar-icon"></i>
                <span class="sidebar-text">Dashboard</span>
            </a>
        </div>

        <!-- Product Dropdown -->
        @if(auth()->check() && auth()->user()->role !== 'supervisor')
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="productDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="package" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Produk</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="productDropdownArrow"></i>
            </div>
            <div id="productDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/list-produk" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="list" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Daftar Produk</span>
                </a>
                <a href="/kategori" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="tag" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Kategori</span>
                </a>
            </div>
        </div>

        <!-- Outlet Management Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="outletManagementDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="building-2" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Outlet</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="outletManagementDropdownArrow"></i>
            </div>
            <div id="outletManagementDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/outlet" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="list" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Daftar Outlet</span>
                </a>
            </div>
        </div>
        @endif

        <!-- Stock Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="stockDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="package-open" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Stok</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="stockDropdownArrow"></i>
            </div>
            <div id="stockDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/bahan-baku" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="beaker" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Bahan Baku</span>
                </a>

                <a href="/riwayat-stok" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="history" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Riwayat Stok</span>
                </a>
                <a href="/stok-per-tanggal" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="calendar" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Stok Pertanggal</span>
                </a>
                @if(auth()->check() && auth()->user()->role !== 'supervisor')
                <a href="/penyesuaian-stok" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="edit" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Penyesuaian Stok</span>
                </a>
                {{-- <a href="/transfer-stok" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="truck" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Transfer Stok</span>
                </a>
                <a href="/approve-stok" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Approve Stok</span>
                </a> --}}
                @endif
            </div>
        </div>

        <!-- User Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="userDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="users" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">User</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="userDropdownArrow"></i>
            </div>
            <div id="userDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/member" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="user" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Member</span>
                </a>
                @if(auth()->check() && auth()->user()->role !== 'supervisor')
                <a href="/staff" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="users" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Staff</span>
                </a>
                @endif
            </div>
        </div>

        <!-- Closing Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="closingDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="clock" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Closing</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="closingDropdownArrow"></i>
            </div>
            <div id="closingDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/riwayat-kas" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="wallet" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Riwayat Kas</span>
                </a>
                <a href="/riwayat-transaksi" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="receipt" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Riwayat Transaksi</span>
                </a>
            </div>
        </div>

        <!-- Insight Sales Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="insightSalesDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="brain" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Insight Penjualan</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="insightSalesDropdownArrow"></i>
            </div>
            <div id="insightSalesDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/menu-favorit" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="trending-up" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Prediksi Menu Favorit</span>
                </a>
                <a href="/prediksi-penjualan" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="bar-chart-3" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Prediksi Penjualan</span>
                </a>
                <!-- Tambahan menu Analisis Pembelian -->
                <a href="/analisis-pembelian" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="shopping-cart" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Analisis Pembelian</span>
                </a>
            </div>
        </div>


        <!-- Report Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="reportDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="file-text" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Laporan</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="reportDropdownArrow"></i>
            </div>
            <div id="reportDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/perhari" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="calendar" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Perhari</span>
                </a>
                <a href="/per-item" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="box" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Per Item</span>
                </a>
                <a href="/per-kategori" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="tag" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Per Kategori</span>
                </a>
                <a href="/per-member" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="user" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Per Member</span>
                </a>
                {{-- <a href="/stok" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="package" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Stock</span>
                </a> --}}
                {{-- <a href="/laporan-riwayat-stok" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="history" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Riwayat Stok</span>
                </a>
                <a href="/laporan-approve" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Approve</span>
                </a> --}}
                 <a href="/laporan-laba" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="check-circle" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Laba</span>
                </a>
                <a href="/laporan-bahan-baku" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="beaker" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">bahan baku</span>
                </a>
            </div>
        </div>

        @if(auth()->check() && auth()->user()->role !== 'supervisor')
        <!-- Settings Dropdown -->
        <div class="menu-item px-4 py-2 group rounded-lg transition-all" data-dropdown="settingsDropdown">
            <div class="flex items-center justify-between w-full cursor-pointer">
                <div class="flex items-center">
                    <i data-lucide="settings" class="w-5 h-5 sidebar-icon"></i>
                    <span class="ml-3 sidebar-text">Pengaturan</span>
                </div>
                <i data-lucide="chevron-down" class="w-4 h-4 transition-transform sidebar-arrow" id="settingsDropdownArrow"></i>
            </div>
            <div id="settingsDropdown" class="hidden pl-12 mt-2 sidebar-dropdown">
                <a href="/template-print" class="menu-subitem flex items-center py-2 transition-all w-full">
                    <i data-lucide="printer" class="w-4 h-4 mr-3 sidebar-icon"></i>
                    <span class="sidebar-text">Template Print</span>
                </a>
            </div>
        </div>
        @endif
    </nav>
    
    <!-- Collapse Button for Desktop -->
    <div class="p-4 border-t flex justify-center">
        <button id="toggleSidebar" class="text-gray-500 hover:text-black transition-all">
            <i data-lucide="chevrons-left" class="w-5 h-5 text-black" id="bottomToggleIcon"></i>
        </button>
    </div>
</div>

<!-- Mobile overlay for clicking outside to close -->
<div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 hidden md:hidden"></div>

<!-- Mobile toggle button (hamburger) -->
<button id="mobileSidebarToggle" class="fixed bottom-4 right-4 md:hidden bg-green-700 text-white p-3 rounded-full shadow-lg z-30">
    <i data-lucide="menu" class="w-6 h-6"></i>
</button>

<style>
    /* Sidebar responsive styles */
    .sidebar {
        width: 280px;
        left: 0;
        top: 0;
        bottom: 0;
        transform: translateX(0);
        transition: transform 0.3s ease, width 0.3s ease;
    }
    
    .sidebar.collapsed {
        width: 80px;
    }
    
    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .sidebar-logo-text,
    .sidebar.collapsed .sidebar-arrow {
        display: none;
    }
    
    .sidebar.collapsed .sidebar-icon {
        margin-right: 0;
    }
    
    .sidebar.collapsed .menu-item > div > div {
        justify-content: center;
    }
    
    .sidebar.collapsed .sidebar-dropdown {
        position: absolute;
        left: 80px;
        width: 200px;
        background: white;
        box-shadow: 2px 2px 5px rgba(0,0,0,0.1);
        border-radius: 0 8px 8px 0;
        padding-left: 0;
        margin-left: 0;
    }
    
    /* Mobile styles */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
            width: 280px;
        }
        
        .sidebar.mobile-open {
            transform: translateX(0);
            box-shadow: 4px 0 15px rgba(0,0,0,0.1);
        }
        
        .sidebar.collapsed {
            width: 280px;
        }
        
        #mainContent {
            margin-left: 0 !important;
        }
    }
    
    /* Main content adjust with sidebar */
    #mainContent {
        margin-left: 280px;
        transition: margin-left 0.3s ease;
    }
    
    #mainContent.collapsed {
        margin-left: 80px;
    }
    
    /* Hover effect menu item and subitem */
    .sidebar .menu-item:hover > .flex.items-center,
    .sidebar .menu-subitem:hover {
        background-color: #f3f4f6;
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        margin-left: -0.5rem;
        margin-right: -0.5rem;
    }

    /* Active menu parent */
    .menu-item.active-parent > .flex.items-center.justify-between {
        background-color: #dcfce7; /* Changed from orange to green */
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        margin-left: -0.5rem;
        margin-right: -0.5rem;
    }

    /* Active menu subitem */
    .menu-subitem.active {
        background-color: #dcfce7; /* Changed from orange to green */
        border-radius: 0.5rem;
        padding: 0.5rem 1rem;
        margin-left: -0.5rem;
        margin-right: -0.5rem;
    }

    /* Text color and font weight for active items */
    .menu-subitem.active i,
    .menu-subitem.active span,
    .menu-item.active-parent > .flex.items-center.justify-between i,
    .menu-item.active-parent > .flex.items-center.justify-between span {
        color: #3b6b0d; /* Changed from orange to green */
        font-weight: 500;
    }

    /* Dropdown styles */
    .sidebar-dropdown {
        transition: all 0.3s ease;
    }

    /* Icon rotation animation */
    .rotate-180 {
        transform: rotate(180deg);
        transition: transform 0.3s ease;
    }

    /* Cursor for clickable items */
    .cursor-pointer {
        cursor: pointer;
    }
</style>

<script>
/**
 * Sidebar Manager - Fixed Version
 * Fixed outlet dropdown functionality
 */

class SidebarManager {
    constructor() {
        this.elements = {
            sidebar: document.getElementById('sidebar'),
            mainContent: document.getElementById('mainContent'),
            toggleBtns: document.querySelectorAll('[data-sidebar-toggle]'),
            mobileTrigger: document.getElementById('mobileSidebarToggle'),
            overlay: document.getElementById('sidebarOverlay')
        };
        
        this.state = {
            collapsed: localStorage.getItem('sidebarCollapsed') === 'true',
            mobileOpen: false,
            currentOutlet: null,
            userPermissions: null
        };
        
        this.listeners = [];
        this.init();
    }

    async init() {
        try {
            // Initialize icons
            if (typeof lucide !== 'undefined') {
                lucide.createIcons();
            }

            // Load user permissions
            await this.loadUserPermissions();

            // Setup UI
            this.setupSidebarState();
            this.setupEventListeners();
            this.setupDropdowns();
            
            // Load outlets
            await this.loadOutlets();
            
            // Setup outlet dropdown AFTER loading outlets
            this.setupOutletDropdown();
            
            // Set active menu
            this.setActiveMenu();
            
        } catch (error) {
            console.error('Sidebar initialization failed:', error);
            this.showNotification('error', 'Gagal menginisialisasi sidebar');
        }
    }

    /**
     * Load user permissions from API
     */
    async loadUserPermissions() {
        try {
            const response = await this.apiFetch('/api/me');
            this.state.userPermissions = response.data;
            
            // Store user outlet info
            this.state.userOutletId = response.data.outlet_id;
            this.state.userOutlet = response.data.outlet;
            
            this.updateMenuVisibility();
        } catch (error) {
            console.error('Failed to load permissions:', error);
        }
    }

    /**
     * Custom fetch wrapper with outlet ID injection
     */
    async apiFetch(url, options = {}) {
        const outletId = localStorage.getItem('selectedOutletId');
        const token = localStorage.getItem('token');

        // Setup headers
        options.headers = {
            'Accept': 'application/json',
            'Content-Type': 'application/json',
            ...(token && { 'Authorization': `Bearer ${token}` }),
            ...options.headers
        };

        // Add outlet_id for authenticated requests
        if (outletId && url.includes('/api/')) {
            if (!options.method || options.method === 'GET') {
                const separator = url.includes('?') ? '&' : '?';
                url = `${url}${separator}outlet_id=${outletId}`;
            } else if (options.body) {
                const body = JSON.parse(options.body);
                body.outlet_id = outletId;
                options.body = JSON.stringify(body);
            }
        }

        const response = await fetch(url, options);

        if (!response.ok) {
            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
        }

        return response.json();
    }

    /**
     * Setup sidebar initial state
     */
    setupSidebarState() {
        const { sidebar, mainContent } = this.elements;
        
        if (this.state.collapsed) {
            sidebar.classList.add('collapsed');
            mainContent.classList.add('collapsed');
        }
    }

    /**
     * Setup all event listeners
     */
    setupEventListeners() {
        // Toggle buttons
        this.elements.toggleBtns.forEach(btn => {
            this.addEventListener(btn, 'click', () => this.toggleCollapse());
        });

        // Mobile trigger
        if (this.elements.mobileTrigger) {
            this.addEventListener(this.elements.mobileTrigger, 'click', 
                () => this.toggleMobile());
        }

        // Overlay
        if (this.elements.overlay) {
            this.addEventListener(this.elements.overlay, 'click', 
                () => this.toggleMobile());
        }

        // Window resize with debounce
        let resizeTimer;
        this.addEventListener(window, 'resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => this.handleResize(), 250);
        });

        // Close mobile sidebar on link click
        const links = document.querySelectorAll('.sidebar a');
        links.forEach(link => {
            this.addEventListener(link, 'click', () => {
                if (window.innerWidth <= 768) {
                    this.toggleMobile();
                }
            });
        });

        // Initial resize check
        this.handleResize();
    }

    /**
     * Setup dropdown menus
     */
    setupDropdowns() {
        const menuItems = document.querySelectorAll('.menu-item[data-dropdown]');

        menuItems.forEach(item => {
            const dropdownId = item.getAttribute('data-dropdown');
            const dropdown = document.getElementById(dropdownId);
            const trigger = item.querySelector('.flex.items-center.justify-between');
            const arrow = item.querySelector('[data-lucide="chevron-down"]');

            if (trigger && dropdown) {
                // Add ARIA attributes
                trigger.setAttribute('aria-expanded', 'false');
                trigger.setAttribute('aria-controls', dropdownId);
                dropdown.setAttribute('role', 'menu');

                this.addEventListener(trigger, 'click', (e) => {
                    e.stopPropagation();
                    const isOpen = !dropdown.classList.contains('hidden');
                    
                    // Close other dropdowns
                    this.closeAllDropdowns(dropdown);
                    
                    // Toggle current dropdown
                    dropdown.classList.toggle('hidden');
                    arrow?.classList.toggle('rotate-180');
                    trigger.setAttribute('aria-expanded', !isOpen);
                });

                // Setup submenu active states
                const subitems = item.querySelectorAll('.menu-subitem');
                subitems.forEach(subitem => {
                    this.addEventListener(subitem, 'click', () => {
                        this.setActiveMenuItem(subitem, item);
                    });
                });
            }
        });
    }

    /**
     * Setup outlet dropdown toggle
     */
    setupOutletDropdown() {
        const button = document.getElementById('outletDropdownButton');
        const dropdown = document.getElementById('outletDropdown');
        const arrow = document.getElementById('outletDropdownArrow');

        if (!button || !dropdown) {
            console.warn('Outlet dropdown elements not found');
            return;
        }

        // Toggle dropdown on button click
        this.addEventListener(button, 'click', (e) => {
            e.stopPropagation();
            
            // Check if dropdown is disabled
            if (button.style.pointerEvents === 'none') {
                return;
            }

            const isHidden = dropdown.classList.contains('hidden');
            dropdown.classList.toggle('hidden');
            
            if (arrow) {
                arrow.classList.toggle('rotate-180');
            }
        });

        // Close dropdown when clicking outside
        this.addEventListener(document, 'click', (e) => {
            if (!button.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                if (arrow) {
                    arrow.classList.remove('rotate-180');
                }
            }
        });

        // Prevent dropdown from closing when clicking inside (except on items)
        this.addEventListener(dropdown, 'click', (e) => {
            e.stopPropagation();
        });
    }

    /**
     * Load outlets from API
     */
    async loadOutlets() {
        const container = document.getElementById('outletListContainer');
        const display = document.querySelector('#outletDropdownButton span');

        if (!container || !display) return;

        try {
            display.textContent = 'Memuat...';

            const response = await this.apiFetch('/api/outlets');
            const outlets = response.data;

            const activeOutlets = outlets.filter(o => o.is_active);

            if (activeOutlets.length === 0) {
                this.showNoOutletsMessage(container, display);
                return;
            }

            // Check if user has specific outlet_id
            const userOutletId = this.state.userOutletId;

            if (userOutletId !== null && userOutletId !== undefined) {
                // User terkunci ke outlet tertentu
                const userOutlet = this.state.userOutlet || activeOutlets.find(o => o.id === userOutletId);
                
                if (userOutlet) {
                    this.setDefaultOutlet(userOutlet, display);
                    this.disableOutletDropdown(userOutlet.name);
                    this.showLockedOutletList(container, userOutlet);
                } else {
                    this.showNotification('error', 'Outlet Anda tidak ditemukan atau tidak aktif');
                }
            } else {
                // User bebas pilih outlet (outlet_id = null)
                this.populateOutletDropdown(activeOutlets, container);
                this.setupOutletSearch(container);
                
                // Set active outlet
                const savedId = localStorage.getItem('selectedOutletId');
                const defaultOutlet = activeOutlets.find(o => o.id.toString() === savedId) 
                    || activeOutlets[0];
                this.setDefaultOutlet(defaultOutlet, display);
                
                // Enable dropdown
                this.enableOutletDropdown();
            }

        } catch (error) {
            console.error('Failed to load outlets:', error);
            container.innerHTML = '<li class="px-4 py-2 text-sm text-red-500">Gagal memuat outlet</li>';
            display.textContent = 'Error';
            this.showNotification('error', 'Gagal memuat daftar outlet');
        }
    }

    /**
     * Show locked outlet list (for users with specific outlet_id)
     */
    showLockedOutletList(container, outlet) {
        container.innerHTML = `
            <li class="px-4 py-2 text-sm">
                <div class="flex items-center gap-2 text-gray-600">
                    <i data-lucide="store" class="w-4 h-4 text-green-500"></i>
                    <span>${this.escapeHtml(outlet.name)}</span>
                </div>
            </li>
            <li class="px-4 py-2 text-xs text-gray-500 border-t">
                <div class="flex items-center gap-1">
                    <i data-lucide="lock" class="w-3 h-3"></i>
                    <span>Anda hanya dapat mengakses outlet ini</span>
                </div>
            </li>
        `;
        lucide.createIcons();
    }

    /**
     * Populate outlet dropdown
     */
    populateOutletDropdown(outlets, container) {
        container.innerHTML = '';

        outlets.forEach(outlet => {
            const li = document.createElement('li');
            li.className = 'px-4 py-2 hover:bg-green-50 cursor-pointer text-sm flex items-center gap-2 transition-colors';
            li.setAttribute('role', 'menuitem');
            li.setAttribute('data-outlet-id', outlet.id);
            li.innerHTML = `
                <i data-lucide="store" class="w-4 h-4 text-green-500"></i>
                <span>${this.escapeHtml(outlet.name)}</span>
            `;

            this.addEventListener(li, 'click', (e) => {
                e.stopPropagation();
                this.selectOutlet(outlet);
            });

            container.appendChild(li);
        });

        lucide.createIcons();
    }

    /**
     * Select an outlet
     */
    selectOutlet(outlet) {
        const display = document.querySelector('#outletDropdownButton span');
        const dropdown = document.getElementById('outletDropdown');
        const arrow = document.getElementById('outletDropdownArrow');

        if (display) display.textContent = outlet.name;
        if (dropdown) dropdown.classList.add('hidden');
        if (arrow) arrow.classList.remove('rotate-180');

        // Save previous outlet for comparison
        const previousOutletId = localStorage.getItem('selectedOutletId');

        localStorage.setItem('selectedOutletId', outlet.id);
        localStorage.setItem('selectedOutletName', outlet.name);
        this.state.currentOutlet = outlet;

        this.showNotification('success', `Beralih ke ${outlet.name}`);
        
        // Emit custom event untuk notify komponen lain
        window.dispatchEvent(new CustomEvent('outletChanged', {
            detail: {
                outlet: outlet,
                previousOutletId: previousOutletId
            }
        }));

        // Reload hanya di halaman yang memerlukan
        const pagesNeedReload = [
            '/dashboard',
            '/riwayat-kas',
            '/riwayat-transaksi',
            '/perhari',
            '/per-item',
            '/per-kategori',
            '/laporan-laba',
            '/riwayat-stok',
            '/penyesuaian-stok',
            '/staff',
            '/prediksi-menu-favorit',
            '/prediksi-tren-penjualan',
            '/analisis-pembelian',
            '/per-member',
            '/laporan-bahan-baku',
            '/template-print'
        ];
        
        const currentPath = window.location.pathname;
        const needsReload = pagesNeedReload.some(path => currentPath.includes(path));
        
        if (needsReload) {
            setTimeout(() => window.location.reload(), 500);
        }
    }

    /**
     * Setup outlet search
     */
    setupOutletSearch(container) {
        const searchInput = document.querySelector('#outletDropdown input[type="text"]');
        if (!searchInput) return;

        this.addEventListener(searchInput, 'input', (e) => {
            const term = e.target.value.toLowerCase();
            const items = container.querySelectorAll('li');

            items.forEach(item => {
                const text = item.textContent.toLowerCase();
                item.style.display = text.includes(term) ? 'flex' : 'none';
            });
        });

        // Prevent dropdown close when typing in search
        this.addEventListener(searchInput, 'click', (e) => {
            e.stopPropagation();
        });
    }

    /**
     * Set default outlet
     */
    setDefaultOutlet(outlet, display) {
        if (display) {
            display.textContent = outlet.name;
        }
        localStorage.setItem('selectedOutletId', outlet.id);
        localStorage.setItem('selectedOutletName', outlet.name);
        this.state.currentOutlet = outlet;
    }

    /**
     * Disable outlet dropdown
     */
    disableOutletDropdown(outletName = '') {
        const btn = document.getElementById('outletDropdownButton');
        const arrow = document.getElementById('outletDropdownArrow');

        if (btn) {
            btn.style.pointerEvents = 'none';
            btn.style.cursor = 'not-allowed';
            btn.classList.add('opacity-75');
            btn.title = outletName ? `Outlet Anda: ${outletName}` : 'Outlet terkunci';
        }

        if (arrow) {
            arrow.style.display = 'none';
        }
    }

    /**
     * Enable outlet dropdown
     */
    enableOutletDropdown() {
        const btn = document.getElementById('outletDropdownButton');
        const arrow = document.getElementById('outletDropdownArrow');

        if (btn) {
            btn.style.pointerEvents = '';
            btn.style.cursor = 'pointer';
            btn.classList.remove('opacity-75');
            btn.title = 'Klik untuk memilih outlet';
        }

        if (arrow) {
            arrow.style.display = '';
        }
    }

    /**
     * Show no outlets message
     */
    showNoOutletsMessage(container, display) {
        container.innerHTML = `
            <li class="px-4 py-2 text-sm text-gray-500">
                Tidak ada outlet aktif
            </li>
        `;
        display.textContent = 'Tidak Ada Outlet';
        localStorage.removeItem('selectedOutletId');
    }

    /**
     * Toggle sidebar collapse (desktop)
     */
    toggleCollapse() {
        const { sidebar, mainContent } = this.elements;
        
        sidebar.classList.toggle('collapsed');
        mainContent.classList.toggle('collapsed');
        
        this.state.collapsed = sidebar.classList.contains('collapsed');
        localStorage.setItem('sidebarCollapsed', this.state.collapsed);

        // Rotate icons
        const icons = document.querySelectorAll('[id$="ToggleIcon"]');
        icons.forEach(icon => icon.classList.toggle('rotate-180'));
    }

    /**
     * Toggle mobile sidebar
     */
    toggleMobile() {
        const { sidebar, overlay } = this.elements;
        
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('hidden');
        document.body.classList.toggle('overflow-hidden');
        
        this.state.mobileOpen = sidebar.classList.contains('mobile-open');
    }

    /**
     * Handle window resize
     */
    handleResize() {
        const { sidebar, overlay } = this.elements;
        
        if (window.innerWidth > 768) {
            // Desktop mode
            sidebar.classList.remove('mobile-open');
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
            
            // Apply saved collapsed state
            if (this.state.collapsed) {
                sidebar.classList.add('collapsed');
            }
        } else {
            // Mobile mode - ensure sidebar starts closed
            sidebar.classList.remove('mobile-open');
            overlay.classList.add('hidden');
            document.body.classList.remove('overflow-hidden');
        }
    }

    /**
     * Close all dropdowns except specified
     */
    closeAllDropdowns(except = null) {
        document.querySelectorAll('.sidebar-dropdown').forEach(dropdown => {
            if (dropdown !== except && !dropdown.classList.contains('hidden')) {
                dropdown.classList.add('hidden');
                const trigger = dropdown.closest('.menu-item')
                    ?.querySelector('.flex.items-center.justify-between');
                if (trigger) {
                    trigger.setAttribute('aria-expanded', 'false');
                }
                const arrow = dropdown.closest('.menu-item')
                    ?.querySelector('[data-lucide="chevron-down"]');
                if (arrow) {
                    arrow.classList.remove('rotate-180');
                }
            }
        });
    }

    /**
     * Set active menu item
     */
    setActiveMenuItem(subitem, parentItem) {
        // Remove all active states
        document.querySelectorAll('.menu-subitem').forEach(el => 
            el.classList.remove('active'));
        document.querySelectorAll('.menu-item').forEach(el => 
            el.classList.remove('active-parent'));

        // Set new active states
        subitem.classList.add('active');
        parentItem.classList.add('active-parent');
    }

    /**
     * Set active menu based on current URL
     */
    setActiveMenu() {
        const currentPath = window.location.pathname;

        // Find matching menu item
        const allLinks = document.querySelectorAll('.menu-link, .menu-subitem');
        const activeLink = Array.from(allLinks).find(link => {
            const href = link.getAttribute('href');
            return href && (currentPath === href || currentPath.startsWith(href + '/'));
        });

        if (activeLink) {
            activeLink.classList.add('active');
            
            // Open parent dropdown if it's a submenu
            const parentItem = activeLink.closest('.menu-item');
            if (parentItem && activeLink.classList.contains('menu-subitem')) {
                parentItem.classList.add('active-parent');
                
                const dropdownId = parentItem.getAttribute('data-dropdown');
                const dropdown = document.getElementById(dropdownId);
                if (dropdown) {
                    dropdown.classList.remove('hidden');
                    const arrow = parentItem.querySelector('[data-lucide="chevron-down"]');
                    if (arrow) arrow.classList.add('rotate-180');
                }
            }
        }
    }

    /**
     * Update menu visibility based on permissions
     */
    updateMenuVisibility() {
        const perms = this.state.userPermissions;
        if (!perms) return;

        // Hide certain menus for supervisors
        if (perms.role === 'supervisor') {
            const restrictedMenus = [
                'productDropdown',
                'outletManagementDropdown',
                'settingsDropdown'
            ];

            restrictedMenus.forEach(menuId => {
                const menu = document.querySelector(`[data-dropdown="${menuId}"]`);
                if (menu) menu.style.display = 'none';
            });
        }
    }

    /**
     * Show notification
     */
    showNotification(type, message, duration = 5000) {
        const colors = {
            success: 'bg-green-100 border-green-500 text-green-700',
            error: 'bg-red-100 border-red-500 text-red-700',
            info: 'bg-blue-100 border-blue-500 text-blue-700'
        };

        const notification = document.createElement('div');
        notification.className = `fixed bottom-4 right-4 ${colors[type]} border-l-4 p-4 rounded shadow-lg z-50 max-w-sm`;
        notification.innerHTML = `
            <div class="flex items-start">
                <i data-lucide="${type === 'error' ? 'alert-circle' : type === 'success' ? 'check-circle' : 'info'}" 
                   class="w-5 h-5 mr-2 mt-0.5 flex-shrink-0"></i>
                <p class="text-sm">${this.escapeHtml(message)}</p>
            </div>
        `;

        document.body.appendChild(notification);
        lucide.createIcons();

        setTimeout(() => {
            notification.remove();
        }, duration);
    }

    /**
     * Escape HTML to prevent XSS
     */
    escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    /**
     * Add event listener with tracking for cleanup
     */
    addEventListener(element, event, handler) {
        element.addEventListener(event, handler);
        this.listeners.push({ element, event, handler });
    }

    /**
     * Cleanup all event listeners
     */
    destroy() {
        this.listeners.forEach(({ element, event, handler }) => {
            element.removeEventListener(event, handler);
        });
        this.listeners = [];
    }
}

// Initialize on DOM ready
document.addEventListener('DOMContentLoaded', () => {
    window.sidebarManager = new SidebarManager();
});

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (window.sidebarManager) {
        window.sidebarManager.destroy();
    }
});
</script>