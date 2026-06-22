<div class="sidebar bg-white text-gray-800 flex flex-col fixed h-full z-50" id="sidebar">
    <!-- Logo & Desktop Collapse Toggle -->
    <div class="flex items-center justify-between px-4 py-4 border-b flex-shrink-0">
        <div class="flex items-center min-w-0">
            <img src="/images/m-coffe.png" alt="M-Coffee" class="w-9 h-9 object-contain flex-shrink-0" />
            <span class="ml-2 font-bold text-lg whitespace-nowrap sidebar-text sidebar-logo-text">M-Coffee</span>
        </div>
        <button data-sidebar-toggle id="toggleSidebarBtn"
            class="hidden md:flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors flex-shrink-0 ml-2"
            title="Collapse sidebar">
            <i data-lucide="chevrons-left" class="w-4 h-4 sidebar-toggle-icon transition-transform duration-300"></i>
        </button>
    </div>

    <!-- Outlet Selector -->
    <div class="px-3 py-3 border-b flex-shrink-0">
        <div class="relative">
            <button id="outletDropdownButton"
                class="w-full flex items-center justify-between px-3 py-2 bg-gray-50 border border-gray-200 rounded-lg hover:bg-gray-100 transition-colors text-left">
                <div class="flex items-center min-w-0">
                    <i data-lucide="store" class="w-4 h-4 text-green-700 flex-shrink-0"></i>
                    <span class="ml-2 text-sm font-medium text-gray-700 truncate sidebar-text">Memuat...</span>
                </div>
                <i data-lucide="chevron-down"
                    class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow sidebar-text transition-transform duration-200"
                    id="outletDropdownArrow"></i>
            </button>

            <div id="outletDropdown"
                class="hidden absolute left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-xl z-50 max-h-56 overflow-hidden flex flex-col">
                <div class="p-2 border-b flex-shrink-0">
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-2.5 top-2.5 w-3.5 h-3.5 text-gray-400"></i>
                        <input type="text" id="outletSearch" placeholder="Cari outlet..."
                            class="w-full pl-8 pr-3 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-1 focus:ring-green-600 focus:border-green-600">
                    </div>
                </div>
                <ul id="outletListContainer" class="overflow-y-auto divide-y divide-gray-50 p-1"></ul>
            </div>
        </div>
    </div>

    <!-- Navigation -->
    <nav class="flex-1 overflow-y-auto py-3 sidebar-nav">
        <ul class="px-2 space-y-0.5">

            {{-- Dashboard --}}
            <li>
                <a href="/dashboard"
                    class="menu-subitem flex items-center px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                    <i data-lucide="layout-dashboard"
                        class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                    <span class="ml-3 text-sm font-medium sidebar-text">Dashboard</span>
                </a>
            </li>

            @if(auth()->check() && auth()->user()->role !== 'supervisor')
            {{-- Produk --}}
            <li class="menu-item" data-dropdown="productDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="productDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="package"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Produk</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="productDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/list-produk"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="list"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Daftar Produk</span>
                    </a>
                    <a href="/kategori"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="tag"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Kategori</span>
                    </a>
                </div>
            </li>

            {{-- Outlet --}}
            <li class="menu-item" data-dropdown="outletManagementDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="outletManagementDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="building-2"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Outlet</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="outletManagementDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/outlet"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="list"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Daftar Outlet</span>
                    </a>
                </div>
            </li>
            @endif

            {{-- Stok --}}
            <li class="menu-item" data-dropdown="stockDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="stockDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="package-open"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Stok</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="stockDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/bahan-baku"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="beaker"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Bahan Baku</span>
                    </a>
                    <a href="/riwayat-stok"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="history"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Riwayat Stok</span>
                    </a>
                    <a href="/stok-per-tanggal"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="calendar"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Stok Pertanggal</span>
                    </a>
                    @if(auth()->check() && auth()->user()->role !== 'supervisor')
                    <a href="/penyesuaian-stok"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="edit"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Penyesuaian Stok</span>
                    </a>
                    @endif
                </div>
            </li>

            {{-- User --}}
            <li class="menu-item" data-dropdown="userDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="userDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="users"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">User</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="userDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/member"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="user"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Member</span>
                    </a>
                    @if(auth()->check() && auth()->user()->role !== 'supervisor')
                    <a href="/staff"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="users"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Staff</span>
                    </a>
                    @endif
                </div>
            </li>

            {{-- Closing --}}
            <li class="menu-item" data-dropdown="closingDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="closingDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="clock"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Closing</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="closingDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/riwayat-kas"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="wallet"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Riwayat Kas</span>
                    </a>
                    <a href="/riwayat-transaksi"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="receipt"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Riwayat Transaksi</span>
                    </a>
                </div>
            </li>

            {{-- Insight Penjualan --}}
            {{-- <li class="menu-item" data-dropdown="insightSalesDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="insightSalesDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="brain"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Insight Penjualan</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="insightSalesDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/menu-favorit"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="trending-up"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Prediksi Menu Favorit</span>
                    </a>
                    <a href="/prediksi-penjualan"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="bar-chart-3"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Prediksi Penjualan</span>
                    </a>
                    <a href="/analisis-pembelian"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="shopping-cart"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Analisis Pembelian</span>
                    </a>
                </div>
            </li> --}}

            {{-- Laporan --}}
            <li class="menu-item" data-dropdown="reportDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="reportDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="file-text"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Laporan</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="reportDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/perhari"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="calendar"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Perhari</span>
                    </a>
                    <a href="/per-item"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="box"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Per Item</span>
                    </a>
                    <a href="/per-kategori"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="tag"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Per Kategori</span>
                    </a>
                    <a href="/per-member"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="user"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Per Member</span>
                    </a>
                    <a href="/laporan-laba"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="trending-up"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Laba</span>
                    </a>
                    <a href="/laporan-bahan-baku"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="beaker"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Bahan Baku</span>
                    </a>
                </div>
            </li>

            @if(auth()->check() && auth()->user()->role !== 'supervisor')
            {{-- Pengaturan --}}
            <li class="menu-item" data-dropdown="settingsDropdown">
                <button class="sidebar-dropdown-trigger w-full flex items-center justify-between px-3 py-2.5 rounded-lg text-gray-700 hover:bg-gray-100 hover:text-green-700 transition-colors group"
                    aria-expanded="false" aria-controls="settingsDropdown">
                    <div class="flex items-center min-w-0">
                        <i data-lucide="settings"
                            class="w-5 h-5 text-gray-500 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-3 text-sm font-medium sidebar-text">Pengaturan</span>
                    </div>
                    <i data-lucide="chevron-down"
                        class="w-4 h-4 text-gray-400 flex-shrink-0 sidebar-arrow transition-transform duration-200"></i>
                </button>
                <div id="settingsDropdown"
                    class="sidebar-dropdown hidden overflow-hidden mt-0.5 ml-4 pl-4 border-l-2 border-gray-100 space-y-0.5">
                    <a href="/template-print"
                        class="menu-subitem flex items-center px-3 py-2 rounded-lg text-gray-600 hover:bg-gray-100 hover:text-green-700 transition-colors group">
                        <i data-lucide="printer"
                            class="w-4 h-4 text-gray-400 group-hover:text-green-700 flex-shrink-0 sidebar-icon"></i>
                        <span class="ml-2.5 text-sm sidebar-text">Template Print</span>
                    </a>
                </div>
            </li>
            @endif

        </ul>
    </nav>

    <!-- Bottom collapse toggle (desktop only) -->
    <div class="p-3 border-t flex-shrink-0 hidden md:flex justify-center">
        <button data-sidebar-toggle id="toggleSidebar"
            class="flex items-center justify-center w-8 h-8 rounded-lg text-gray-400 hover:text-gray-700 hover:bg-gray-100 transition-colors"
            title="Collapse sidebar">
            <i data-lucide="chevrons-left" class="w-4 h-4 sidebar-toggle-icon transition-transform duration-300"></i>
        </button>
    </div>
</div>

<style>
/* ===========================================
   SIDEBAR — Core
   =========================================== */
.sidebar {
    width: 280px;
    left: 0;
    top: 0;
    border-right: 1px solid #e5e7eb;
    box-shadow: 1px 0 4px rgba(0,0,0,0.04);
    transition: width 0.3s ease, transform 0.3s ease;
}

/* ===========================================
   SIDEBAR — Collapsed (desktop only)
   =========================================== */
.sidebar.collapsed {
    width: 68px;
}

.sidebar.collapsed .sidebar-text,
.sidebar.collapsed .sidebar-logo-text,
.sidebar.collapsed .sidebar-arrow {
    display: none !important;
}

.sidebar.collapsed .sidebar-toggle-icon {
    transform: rotate(180deg);
}

/* Center icons when collapsed */
.sidebar.collapsed nav ul li > a,
.sidebar.collapsed .sidebar-dropdown-trigger > div {
    justify-content: center;
    padding-left: 0;
    padding-right: 0;
}

.sidebar.collapsed .sidebar-icon {
    margin-left: auto;
    margin-right: auto;
}

/* Outlet button collapsed */
.sidebar.collapsed #outletDropdownButton {
    justify-content: center;
    padding: 0.5rem;
}

/* Collapsed fly-out dropdown */
.sidebar.collapsed .sidebar-dropdown:not(.hidden) {
    position: fixed;
    left: 68px;
    width: 200px;
    background: white;
    box-shadow: 4px 0 16px rgba(0,0,0,0.12);
    border: 1px solid #e5e7eb;
    border-left: none;
    border-radius: 0 8px 8px 0;
    padding: 0.5rem;
    margin: 0;
    border-left-width: 0;
    z-index: 200;
}

/* ===========================================
   SIDEBAR — Mobile (≤768px)
   =========================================== */
@media (max-width: 768px) {
    .sidebar {
        transform: translateX(-100%);
        width: 280px !important;
        z-index: 60;
        box-shadow: none;
    }

    .sidebar.mobile-show {
        transform: translateX(0);
        box-shadow: 4px 0 24px rgba(0,0,0,0.18);
    }

    /* Never apply desktop-collapsed behaviour on mobile */
    .sidebar.collapsed {
        width: 280px !important;
        transform: translateX(-100%);
    }

    .sidebar.collapsed.mobile-show {
        transform: translateX(0);
    }

    /* Restore all hidden text on mobile regardless of collapsed state */
    .sidebar .sidebar-text,
    .sidebar .sidebar-logo-text,
    .sidebar .sidebar-arrow,
    .sidebar.collapsed .sidebar-text,
    .sidebar.collapsed .sidebar-logo-text,
    .sidebar.collapsed .sidebar-arrow {
        display: revert !important;
    }

    /* Restore normal icon alignment on mobile */
    .sidebar.collapsed nav ul li > a,
    .sidebar.collapsed .sidebar-dropdown-trigger > div {
        justify-content: flex-start;
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }

    .sidebar.collapsed .sidebar-icon {
        margin-left: 0;
        margin-right: 0;
    }

    .sidebar.collapsed #outletDropdownButton {
        justify-content: space-between;
        padding: 0.5rem 0.75rem;
    }

    /* No fly-out on mobile — static dropdown */
    .sidebar.collapsed .sidebar-dropdown:not(.hidden) {
        position: static;
        width: auto;
        box-shadow: none;
        border: none;
        border-left: 2px solid #f3f4f6;
        border-radius: 0;
        padding: 0;
    }

    /* Restore collapsed toggle icon on mobile */
    .sidebar.collapsed .sidebar-toggle-icon {
        transform: none;
    }
}

/* ===========================================
   MAIN CONTENT — Margin sync with sidebar
   =========================================== */
#mainContent {
    margin-left: 280px;
    transition: margin-left 0.3s ease;
}

#mainContent.collapsed {
    margin-left: 68px;
}

@media (max-width: 768px) {
    #mainContent,
    #mainContent.collapsed {
        margin-left: 0 !important;
        width: 100% !important;
    }
}

/* ===========================================
   MENU — Active States
   =========================================== */
.menu-subitem.active {
    background-color: #f0fdf4 !important;
}

.menu-subitem.active i,
.menu-subitem.active span {
    color: #16a34a !important;
    font-weight: 600;
}

.menu-item.active-parent > .sidebar-dropdown-trigger {
    background-color: #f0fdf4;
}

.menu-item.active-parent > .sidebar-dropdown-trigger i,
.menu-item.active-parent > .sidebar-dropdown-trigger span {
    color: #16a34a;
    font-weight: 600;
}

/* Chevron open state */
.sidebar-arrow.open {
    transform: rotate(180deg);
}

/* ===========================================
   SCROLLBAR — Thin for nav area
   =========================================== */
.sidebar-nav::-webkit-scrollbar { width: 3px; }
.sidebar-nav::-webkit-scrollbar-track { background: transparent; }
.sidebar-nav::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 3px; }
</style>

<script>
'use strict';

class SidebarManager {
    constructor() {
        this._sidebar     = document.getElementById('sidebar');
        this._main        = document.getElementById('mainContent');
        this._overlay     = document.getElementById('sidebarOverlay');
        this._mobileTrigger = document.getElementById('mobileMenuBtn');
        this._toggleBtns  = document.querySelectorAll('[data-sidebar-toggle]');

        this._collapsed   = localStorage.getItem('sidebarCollapsed') === 'true';
        this._mobileOpen  = false;
        this._ev          = []; // tracked event listeners for cleanup

        this._init();
    }

    /* ------------------------------------------
       Init
    ------------------------------------------ */
    _init() {
        if (typeof lucide !== 'undefined') lucide.createIcons();

        // Apply saved desktop collapsed state
        if (this._collapsed && window.innerWidth > 768) {
            this._sidebar.classList.add('collapsed');
            this._main?.classList.add('collapsed');
        }

        this._bindEvents();
        this._setupDropdowns();
        this._setActiveMenu();
        this._loadData();
    }

    /* ------------------------------------------
       Events
    ------------------------------------------ */
    _bindEvents() {
        // Desktop collapse buttons
        this._toggleBtns.forEach(btn => {
            this._on(btn, 'click', () => this._toggleCollapse());
        });

        // Mobile hamburger (defined in navbar.blade.php)
        if (this._mobileTrigger) {
            this._on(this._mobileTrigger, 'click', () => this._openMobile());
        }

        // Overlay — close mobile sidebar
        if (this._overlay) {
            this._on(this._overlay, 'click', () => this._closeMobile());
        }

        // Any sidebar link click on mobile → close sidebar
        this._sidebar.querySelectorAll('a').forEach(link => {
            this._on(link, 'click', () => {
                if (window.innerWidth <= 768) this._closeMobile();
            });
        });

        // Resize handler (debounced)
        let t;
        this._on(window, 'resize', () => { clearTimeout(t); t = setTimeout(() => this._onResize(), 200); });
    }

    /* ------------------------------------------
       Collapse (desktop)
    ------------------------------------------ */
    _toggleCollapse() {
        if (window.innerWidth <= 768) return;

        this._collapsed = !this._collapsed;
        this._sidebar.classList.toggle('collapsed', this._collapsed);
        this._main?.classList.toggle('collapsed', this._collapsed);
        localStorage.setItem('sidebarCollapsed', this._collapsed);
    }

    /* ------------------------------------------
       Mobile drawer
    ------------------------------------------ */
    _openMobile() {
        this._sidebar.classList.add('mobile-show');
        this._overlay?.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        this._mobileOpen = true;
    }

    _closeMobile() {
        this._sidebar.classList.remove('mobile-show');
        this._overlay?.classList.add('hidden');
        document.body.style.overflow = '';
        this._mobileOpen = false;
    }

    /* ------------------------------------------
       Resize
    ------------------------------------------ */
    _onResize() {
        if (window.innerWidth > 768) {
            // Transitioning to desktop: clean mobile state
            this._sidebar.classList.remove('mobile-show');
            this._overlay?.classList.add('hidden');
            document.body.style.overflow = '';
            this._mobileOpen = false;

            // Re-apply desktop collapse
            this._sidebar.classList.toggle('collapsed', this._collapsed);
            this._main?.classList.toggle('collapsed', this._collapsed);
        } else {
            // Transitioning to mobile: remove desktop collapse, close drawer
            this._sidebar.classList.remove('collapsed');
            this._main?.classList.remove('collapsed');
            this._closeMobile();
        }
    }

    /* ------------------------------------------
       Dropdowns
    ------------------------------------------ */
    _setupDropdowns() {
        document.querySelectorAll('.menu-item[data-dropdown]').forEach(item => {
            const id       = item.getAttribute('data-dropdown');
            const dropdown = document.getElementById(id);
            const trigger  = item.querySelector('.sidebar-dropdown-trigger');
            const arrow    = item.querySelector('.sidebar-arrow');

            if (!trigger || !dropdown) return;

            this._on(trigger, 'click', (e) => {
                e.stopPropagation();
                const wasOpen = !dropdown.classList.contains('hidden');

                // Close all others first
                this._closeAllDropdowns(id);

                // Toggle this one
                const nowOpen = !wasOpen;
                dropdown.classList.toggle('hidden', !nowOpen);
                arrow?.classList.toggle('open', nowOpen);
                trigger.setAttribute('aria-expanded', String(nowOpen));
            });
        });
    }

    _closeAllDropdowns(exceptId = null) {
        document.querySelectorAll('.menu-item[data-dropdown]').forEach(item => {
            const id = item.getAttribute('data-dropdown');
            if (id === exceptId) return;

            const dropdown = document.getElementById(id);
            const trigger  = item.querySelector('.sidebar-dropdown-trigger');
            const arrow    = item.querySelector('.sidebar-arrow');

            dropdown?.classList.add('hidden');
            arrow?.classList.remove('open');
            trigger?.setAttribute('aria-expanded', 'false');
        });
    }

    /* ------------------------------------------
       Active menu detection
    ------------------------------------------ */
    _setActiveMenu() {
        const path = window.location.pathname;
        let bestLink = null, bestLen = 0;

        // Find the most specific matching href (longest prefix)
        document.querySelectorAll('a.menu-subitem[href]').forEach(a => {
            const href = a.getAttribute('href');
            if (!href || href === '#') return;
            if ((path === href || path.startsWith(href + '/')) && href.length > bestLen) {
                bestLen = href.length;
                bestLink = a;
            }
        });

        if (!bestLink) return;

        bestLink.classList.add('active');

        const parentItem = bestLink.closest('.menu-item[data-dropdown]');
        if (!parentItem) return;

        const id       = parentItem.getAttribute('data-dropdown');
        const dropdown = document.getElementById(id);
        const trigger  = parentItem.querySelector('.sidebar-dropdown-trigger');
        const arrow    = parentItem.querySelector('.sidebar-arrow');

        parentItem.classList.add('active-parent');
        dropdown?.classList.remove('hidden');
        arrow?.classList.add('open');
        trigger?.setAttribute('aria-expanded', 'true');
    }

    /* ------------------------------------------
       Data loading (user + outlets)
    ------------------------------------------ */
    async _loadData() {
        try {
            const me = await this._fetch('/api/me');
            this._userOutletId = me.data?.outlet_id ?? null;
            this._userOutlet   = me.data?.outlet   ?? null;
        } catch (e) {
            this._userOutletId = null;
            this._userOutlet   = null;
        }

        await this._loadOutlets();
        this._setupOutletDropdown();
    }

    async _loadOutlets() {
        const container = document.getElementById('outletListContainer');
        const display   = document.querySelector('#outletDropdownButton span.sidebar-text');
        if (!container || !display) return;

        display.textContent = 'Memuat...';

        try {
            const res    = await this._fetch('/api/outlets');
            const active = (res.data || []).filter(o => o.is_active);

            if (!active.length) {
                display.textContent = 'Tidak Ada Outlet';
                container.innerHTML = '<li class="px-3 py-2 text-sm text-gray-400">Tidak ada outlet aktif</li>';
                return;
            }

            if (this._userOutletId !== null && this._userOutletId !== undefined) {
                // User locked to one outlet
                const o = this._userOutlet || active.find(x => x.id === this._userOutletId);
                if (o) {
                    this._applyOutlet(o, display);
                    const btn = document.getElementById('outletDropdownButton');
                    if (btn) {
                        btn.style.pointerEvents = 'none';
                        btn.style.cursor = 'default';
                    }
                    const arrow = document.getElementById('outletDropdownArrow');
                    if (arrow) arrow.style.display = 'none';

                    container.innerHTML = `
                        <li class="px-3 py-2 text-xs text-gray-500 flex items-center gap-1.5">
                            <i data-lucide="lock" class="w-3 h-3 flex-shrink-0"></i>
                            <span>${this._esc(o.name)}</span>
                        </li>`;
                }
            } else {
                // Multi-outlet user
                active.forEach(o => {
                    const li = document.createElement('li');
                    li.className = 'px-3 py-2 hover:bg-green-50 cursor-pointer text-sm flex items-center gap-2 rounded-md transition-colors';
                    li.innerHTML = `<i data-lucide="store" class="w-4 h-4 text-green-600 flex-shrink-0"></i><span>${this._esc(o.name)}</span>`;
                    li.addEventListener('click', (e) => { e.stopPropagation(); this._selectOutlet(o, display); });
                    container.appendChild(li);
                });

                // Search filter
                const search = document.getElementById('outletSearch');
                if (search) {
                    search.addEventListener('input', e => {
                        const term = e.target.value.toLowerCase();
                        container.querySelectorAll('li').forEach(li => {
                            li.style.display = li.textContent.toLowerCase().includes(term) ? '' : 'none';
                        });
                    });
                    search.addEventListener('click', e => e.stopPropagation());
                }

                const savedId = localStorage.getItem('selectedOutletId');
                const def = active.find(o => String(o.id) === savedId) || active[0];
                this._applyOutlet(def, display);
            }

            if (typeof lucide !== 'undefined') lucide.createIcons();
        } catch (e) {
            console.error('loadOutlets:', e);
            display.textContent = 'Error';
        }
    }

    _setupOutletDropdown() {
        const btn      = document.getElementById('outletDropdownButton');
        const dropdown = document.getElementById('outletDropdown');
        const arrow    = document.getElementById('outletDropdownArrow');
        if (!btn || !dropdown) return;

        this._on(btn, 'click', (e) => {
            e.stopPropagation();
            if (btn.style.pointerEvents === 'none') return;
            const open = dropdown.classList.toggle('hidden');
            arrow?.classList.toggle('open', !open);
        });

        this._on(document, 'click', (e) => {
            if (!btn.contains(e.target) && !dropdown.contains(e.target)) {
                dropdown.classList.add('hidden');
                arrow?.classList.remove('open');
            }
        });

        this._on(dropdown, 'click', e => e.stopPropagation());
    }

    _selectOutlet(outlet, display) {
        const dropdown = document.getElementById('outletDropdown');
        const arrow    = document.getElementById('outletDropdownArrow');

        this._applyOutlet(outlet, display);
        dropdown?.classList.add('hidden');
        arrow?.classList.remove('open');

        window.dispatchEvent(new CustomEvent('outletChanged', { detail: { outlet } }));

        const reloadOn = ['/dashboard','/riwayat-kas','/riwayat-transaksi','/perhari','/per-item','/per-kategori','/laporan-laba','/riwayat-stok','/penyesuaian-stok','/staff','/menu-favorit','/prediksi-penjualan','/analisis-pembelian','/per-member','/laporan-bahan-baku','/template-print'];
        if (reloadOn.some(p => window.location.pathname.includes(p))) {
            setTimeout(() => location.reload(), 400);
        }
    }

    _applyOutlet(outlet, display) {
        if (display) display.textContent = outlet.name;
        localStorage.setItem('selectedOutletId',   String(outlet.id));
        localStorage.setItem('selectedOutletName', outlet.name);
    }

    /* ------------------------------------------
       Helpers
    ------------------------------------------ */
    async _fetch(url, opts = {}) {
        const token    = localStorage.getItem('token');
        const outletId = localStorage.getItem('selectedOutletId');

        opts.headers = {
            'Accept':       'application/json',
            'Content-Type': 'application/json',
            ...(token && { 'Authorization': `Bearer ${token}` }),
            ...opts.headers,
        };

        if (outletId && url.includes('/api/') && (!opts.method || opts.method === 'GET')) {
            url += (url.includes('?') ? '&' : '?') + `outlet_id=${outletId}`;
        }

        const res = await fetch(url, opts);
        if (!res.ok) throw new Error(`HTTP ${res.status}`);
        return res.json();
    }

    _esc(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }

    _on(el, event, fn) {
        el.addEventListener(event, fn);
        this._ev.push({ el, event, fn });
    }

    destroy() {
        this._ev.forEach(({ el, event, fn }) => el.removeEventListener(event, fn));
        this._ev = [];
    }
}

document.addEventListener('DOMContentLoaded', () => {
    window.sidebarManager = new SidebarManager();
});

window.addEventListener('beforeunload', () => {
    window.sidebarManager?.destroy();
});
</script>
