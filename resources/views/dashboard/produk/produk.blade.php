@extends('layouts.app')

@section('title', 'Manajemen Produk')

@section('content')

{{-- Alert container --}}
<div id="alertContainer" class="fixed top-4 right-4 z-[1000] space-y-3 w-80 pointer-events-none">
    {{-- Alerts injected by JS --}}
</div>

@include('partials.produk.modal-konfirmasi-hapus')
@include('partials.produk.modal-tambah-produk')
@include('partials.produk.modal-edit-produk')

{{-- ===== Page Header ===== --}}
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Produk</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola seluruh produk yang tersedia di outlet.</p>
    </div>
    <button
        onclick="ProductManager.openModal('modalTambahProduk')"
        class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white
               bg-[#3b6b0d] hover:bg-[#2f5609] active:bg-[#274a07]
               rounded-lg shadow transition-colors">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Produk
    </button>
</div>

{{-- ===== Outlet Info + Actions ===== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5
            flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex items-start gap-3">
        <div class="p-2 bg-orange-50 rounded-lg shrink-0">
            <i data-lucide="store" class="w-5 h-5 text-orange-500"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-800">
                Outlet Aktif:
                <span id="currentOutletName" class="text-orange-600">Memuat&hellip;</span>
            </p>
            <p class="text-xs text-gray-500 mt-0.5">
                Menampilkan produk untuk outlet
                <span id="outletNamePlaceholder" class="font-medium text-gray-700">ini</span>.
            </p>
        </div>
    </div>

    <div class="flex items-center gap-2 shrink-0">
        <button
            onclick="ProductManager.printProductReport()"
            class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium
                   bg-white border border-gray-200 rounded-lg shadow-sm
                   hover:bg-gray-50 transition-colors text-gray-700">
            <i data-lucide="printer" class="w-4 h-4 text-gray-500"></i>
            Cetak
        </button>
        <button
            onclick="ProductManager.exportProductsToCSV()"
            class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium
                   bg-white border border-gray-200 rounded-lg shadow-sm
                   hover:bg-gray-50 transition-colors text-gray-700">
            <i data-lucide="download" class="w-4 h-4 text-gray-500"></i>
            Ekspor CSV
        </button>
    </div>
</div>

{{-- ===== Tabel Produk ===== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm" id="productCard">

    {{-- Search bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between
                gap-3 px-4 py-3 border-b border-gray-100">
        <div class="relative w-full sm:w-80">
            <i data-lucide="search"
               class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input
                type="text"
                id="searchProduk"
                placeholder="Cari nama produk, SKU, atau barcode&hellip;"
                class="w-full pl-9 pr-9 py-2 border border-gray-200 rounded-lg text-sm
                       focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-400
                       transition placeholder:text-gray-400"
                autocomplete="off"
            />
            {{-- Spinner shown while debounce is active (set via JS) --}}
            <span id="searchSpinner"
                  class="hidden absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="animate-spin w-4 h-4 text-orange-400"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
            </span>
        </div>
        {{-- <p class="hidden sm:block text-xs text-gray-400 select-none">
            Ketik untuk mencari &mdash; filter tetap aktif saat pindah halaman.
        </p> --}}
    </div>

    {{-- Table wrapper with loading overlay --}}
    <div id="tableWrapper" class="overflow-x-auto relative min-h-[260px]">

        {{-- Loading overlay — shown on every page/search transition --}}
        <div id="tableLoadingOverlay"
             class="hidden absolute inset-0 z-20 bg-white/75 backdrop-blur-[1px]
                    flex items-center justify-center">
            <div class="inline-flex items-center gap-2.5 bg-white border border-gray-200
                        rounded-xl px-5 py-3 shadow-lg">
                <svg class="animate-spin w-5 h-5 text-orange-500 shrink-0"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10"
                            stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor"
                          d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                </svg>
                <span class="text-sm font-medium text-gray-600">Memuat data&hellip;</span>
            </div>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-600">
                <tr>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap w-12">No.</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Nama Produk</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Barcode</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">SKU</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Kategori</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Harga</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Stok</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Status</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700" id="produkTableBody">
                {{-- Skeleton loader (tampil sebelum JS me-render data) --}}
                @for ($i = 0; $i < 6; $i++)
                <tr class="animate-pulse">
                    <td class="py-3 px-4">
                        <div class="h-3.5 w-5 bg-gray-200 rounded"></div>
                    </td>
                    <td class="py-3 px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gray-200 rounded shrink-0"></div>
                            <div class="space-y-1.5">
                                <div class="h-3.5 w-32 bg-gray-200 rounded"></div>
                                <div class="h-3 w-20 bg-gray-100 rounded"></div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 px-4"><div class="h-7 w-24 bg-gray-200 rounded"></div></td>
                    <td class="py-3 px-4"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td>
                    <td class="py-3 px-4"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td>
                    <td class="py-3 px-4"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td>
                    <td class="py-3 px-4">
                        <div class="space-y-1.5">
                            <div class="h-3.5 w-12 bg-gray-200 rounded"></div>
                            <div class="h-3 w-16 bg-gray-100 rounded"></div>
                        </div>
                    </td>
                    <td class="py-3 px-4"><div class="h-5 w-14 bg-gray-200 rounded-full"></div></td>
                    <td class="py-3 px-4 text-center"><div class="h-8 w-8 bg-gray-200 rounded-lg mx-auto"></div></td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>

    {{-- ===== Pagination footer — diisi oleh renderPagination() di produk.js ===== --}}
    <div id="productPagination"
         class="flex flex-wrap items-center justify-between gap-3
                px-4 py-3 border-t border-gray-100 rounded-b-xl bg-gray-50/60 text-sm">
        {{-- Placeholder saat JS belum berjalan --}}
        <div class="text-xs text-gray-400 animate-pulse">Memuat info halaman&hellip;</div>
    </div>

</div>

{{-- ===== Styles ===== --}}
<style>
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    @keyframes fadeOut {
        from { opacity: 1; }
        to   { opacity: 0; transform: translateY(6px); }
    }
    .animate-fade-in-up { animation: fadeInUp 0.25s ease-out forwards; }
    .animate-fade-out   { animation: fadeOut  0.2s  ease-in  forwards; }

    /* Pastikan overlay menutupi seluruh table wrapper */
    #tableWrapper { isolation: isolate; }

    /* Per-page select di pagination — consistent styling */
    #perPageSelect {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        padding-right: 1.75rem !important;
    }

    /* Disable pointer saat loading */
    #productPagination.is-loading {
        pointer-events: none;
        opacity: 0.5;
    }
    #searchProduk:disabled { opacity: 0.6; cursor: not-allowed; }
</style>

{{-- ===== Scripts ===== --}}
<script src="https://cdn.jsdelivr.net/npm/jsbarcode@3.11.5/dist/JsBarcode.all.min.js"></script>
<script src="{{ asset('js/produk/barcodePrinter.js') }}"></script>
<script src="{{ asset('js/produk/produk.js') }}"></script>

@endsection
