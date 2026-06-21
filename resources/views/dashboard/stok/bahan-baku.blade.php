@extends('layouts.app')

@section('title', 'Manajemen Bahan Baku')

@section('content')

{{-- Alert container --}}
<div id="alertContainer" class="fixed top-4 right-4 z-[1000] space-y-3 w-80 pointer-events-none">
</div>

{{-- Modals --}}
@include('partials.stok.modal-konfirmasi-hapus')
@include('partials.stok.modal-tambah-bahan-baku')
@include('partials.stok.modal-edit-bahan-baku')
@include('partials.stok.modal-tambah-stok')
@include('partials.stok.modal-riwayat-stok')

{{-- ===== Page Header ===== --}}
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Bahan Baku</h1>
        <p class="text-sm text-gray-500 mt-0.5">Kelola stok bahan baku dengan sistem average cost (AVCO).</p>
    </div>
    <button id="btnTambahBahanBaku"
            class="inline-flex items-center gap-2 px-5 py-2.5 text-sm font-semibold text-white
                   bg-green-600 hover:bg-green-700 active:bg-green-800
                   rounded-lg shadow transition-colors">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Bahan Baku
    </button>
</div>

{{-- ===== Outlet Info ===== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 mb-5
            flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex items-start gap-3">
        <div class="p-2 bg-green-50 rounded-lg shrink-0">
            <i data-lucide="store" class="w-5 h-5 text-green-600"></i>
        </div>
        <div>
            <p class="text-sm font-semibold text-gray-800">
                Outlet Aktif:
                <span id="currentOutletName" class="text-green-600">Memuat&hellip;</span>
            </p>
            <p class="text-xs text-gray-500 mt-0.5">
                Menampilkan bahan baku untuk outlet
                <span id="outletNamePlaceholder" class="font-medium text-gray-700">ini</span>.
            </p>
        </div>
    </div>
</div>

{{-- ===== Stats Cards ===== --}}
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-green-50 rounded-xl flex items-center justify-center shrink-0">
            <i data-lucide="package" class="w-5 h-5 text-green-600"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500">Total Bahan Baku</p>
            <p class="text-2xl font-bold text-gray-800" id="totalBahanBaku">—</p>
        </div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-blue-50 rounded-xl flex items-center justify-center shrink-0">
            <i data-lucide="coins" class="w-5 h-5 text-blue-600"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500">Total Nilai Stok</p>
            <p class="text-xl font-bold text-gray-800 tabular-nums" id="totalInvestasi">—</p>
        </div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-orange-50 rounded-xl flex items-center justify-center shrink-0">
            <i data-lucide="alert-triangle" class="w-5 h-5 text-orange-500"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500">Stok Menipis</p>
            <p class="text-2xl font-bold text-gray-800" id="stokMenipis">—</p>
        </div>
    </div>
    <div class="bg-white p-4 rounded-xl border border-gray-100 shadow-sm flex items-center gap-4">
        <div class="w-11 h-11 bg-purple-50 rounded-xl flex items-center justify-center shrink-0">
            <i data-lucide="trending-up" class="w-5 h-5 text-purple-600"></i>
        </div>
        <div>
            <p class="text-xs text-gray-500">Harga Rata-rata</p>
            <p class="text-xl font-bold text-gray-800 tabular-nums" id="hargaRataRata">—</p>
        </div>
    </div>
</div>

{{-- ===== Tabel Bahan Baku ===== --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm" id="bahanBakuCard">

    {{-- Search + Filter --}}
    <div class="flex flex-col sm:flex-row sm:items-center gap-3 px-4 py-3 border-b border-gray-100">
        <div class="relative w-full sm:w-80">
            <i data-lucide="search"
               class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400 pointer-events-none"></i>
            <input type="text" id="searchBahanBaku"
                   placeholder="Cari nama atau kode&hellip;"
                   class="w-full pl-9 pr-9 py-2 border border-gray-200 rounded-lg text-sm
                          focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400
                          transition placeholder:text-gray-400"
                   autocomplete="off">
            <span id="searchSpinner"
                  class="hidden absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none">
                <svg class="animate-spin w-4 h-4 text-green-400"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
            </span>
        </div>

        <select id="filterStatus"
                class="border border-gray-200 rounded-lg px-3 py-2 text-sm bg-white
                       focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400
                       transition text-gray-700 cursor-pointer">
            <option value="">Semua Status</option>
            <option value="1">Aktif</option>
            <option value="0">Nonaktif</option>
        </select>
    </div>

    {{-- Table wrapper with loading overlay --}}
    <div id="tableWrapper" class="overflow-x-auto relative min-h-[260px]">

        {{-- Loading overlay --}}
        <div id="tableLoadingOverlay"
             class="hidden absolute inset-0 z-20 bg-white/75 backdrop-blur-[1px] flex items-center justify-center">
            <div class="inline-flex items-center gap-2.5 bg-white border border-gray-200 rounded-xl px-5 py-3 shadow-lg">
                <svg class="animate-spin w-5 h-5 text-green-500 shrink-0"
                     xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                </svg>
                <span class="text-sm font-medium text-gray-600">Memuat data&hellip;</span>
            </div>
        </div>

        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-200 text-left text-gray-600">
                <tr>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap w-12">No.</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Nama Bahan</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Kode</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Stok</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Harga Rata-rata</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Total Nilai</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap">Status</th>
                    <th class="py-3 px-4 font-semibold whitespace-nowrap text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 text-gray-700" id="bahanBakuTableBody">
                {{-- Skeleton loader --}}
                @for ($i = 0; $i < 6; $i++)
                <tr class="animate-pulse">
                    <td class="py-3 px-4"><div class="h-3.5 w-5 bg-gray-200 rounded"></div></td>
                    <td class="py-3 px-4">
                        <div class="space-y-1.5">
                            <div class="h-3.5 w-36 bg-gray-200 rounded"></div>
                            <div class="h-3 w-24 bg-gray-100 rounded"></div>
                        </div>
                    </td>
                    <td class="py-3 px-4"><div class="h-5 w-20 bg-gray-200 rounded-full"></div></td>
                    <td class="py-3 px-4">
                        <div class="space-y-1.5">
                            <div class="h-3.5 w-16 bg-gray-200 rounded"></div>
                            <div class="h-3 w-20 bg-gray-100 rounded"></div>
                        </div>
                    </td>
                    <td class="py-3 px-4"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td>
                    <td class="py-3 px-4"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td>
                    <td class="py-3 px-4"><div class="h-5 w-14 bg-gray-200 rounded-full"></div></td>
                    <td class="py-3 px-4 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <div class="h-7 w-7 bg-gray-200 rounded-lg"></div>
                            <div class="h-7 w-7 bg-gray-200 rounded-lg"></div>
                            <div class="h-7 w-7 bg-gray-200 rounded-lg"></div>
                            <div class="h-7 w-7 bg-gray-200 rounded-lg"></div>
                        </div>
                    </td>
                </tr>
                @endfor
            </tbody>
        </table>
    </div>

    {{-- ===== Pagination footer — diisi oleh renderPagination() ===== --}}
    <div id="bahanBakuPagination"
         class="flex flex-wrap items-center justify-between gap-3
                px-4 py-3 border-t border-gray-100 rounded-b-xl bg-gray-50/60 text-sm">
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

    #tableWrapper { isolation: isolate; }

    #bahanBakuPagination.is-loading { pointer-events: none; opacity: 0.5; }
    #searchBahanBaku:disabled, #filterStatus:disabled { opacity: 0.6; cursor: not-allowed; }

    #perPageSelectBB {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 0.5rem center;
        padding-right: 1.75rem !important;
    }
</style>

{{-- ===== Scripts ===== --}}
<script>

// ── State ────────────────────────────────────────────────────────────────────
let currentOutletId    = parseInt(localStorage.getItem('selectedOutletId')) || 1;
let allBahanBakuData   = [];   // item pada halaman saat ini
let currentPage        = 1;
let currentPerPage     = 10;
let currentSearch      = '';
let currentStatusFilter = '';
let paginationMeta     = { current_page: 1, per_page: 10, total: 0, last_page: 1 };
let searchDebounceTimer = null;

// ── Init ─────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    createAuthInterceptor();
    if (window.lucide) lucide.createIcons();
    initializePage();
    setupOutletChangeListener();
});

async function initializePage() {
    await loadOutletInfo();
    setupModals();
    setupEventListeners();
    await Promise.all([loadStats(), loadBahanBakuData()]);
}

// ── Auth Interceptor ─────────────────────────────────────────────────────────
function createAuthInterceptor() {
    const _fetch = window.fetch;
    window.fetch = (resource, options = {}) => {
        const token = localStorage.getItem('token');
        if (token) {
            options.headers = {
                'Authorization': `Bearer ${token}`,
                'Accept': 'application/json',
                ...(options.headers || {}),
            };
            if (!options.headers['Content-Type'] && !(options.body instanceof FormData)) {
                options.headers['Content-Type'] = 'application/json';
            }
        }
        return _fetch(resource, options);
    };
}

// ── Outlet ───────────────────────────────────────────────────────────────────
async function loadOutletInfo() {
    const outletId = parseInt(localStorage.getItem('selectedOutletId')) || 1;
    currentOutletId = outletId;
    try {
        const res    = await fetch(`/api/outlets/${outletId}`);
        const result = await res.json();
        if (result.success && result.data) {
            const name = result.data.name;
            document.getElementById('currentOutletName').textContent   = name;
            document.getElementById('outletNamePlaceholder').textContent = name;
        }
    } catch {
        document.getElementById('currentOutletName').textContent = `Outlet ${outletId}`;
    }
}

function setupOutletChangeListener() {
    // Cross-tab: localStorage change
    window.addEventListener('storage', (e) => {
        if (e.key === 'selectedOutletId' && e.newValue && parseInt(e.newValue) !== currentOutletId) {
            currentOutletId = parseInt(e.newValue);
            resetFilters();
            loadOutletInfo().then(() => Promise.all([loadStats(), loadBahanBakuData()]));
        }
    });

    // Same-tab: klik pada list outlet di sidebar
    document.getElementById('outletListContainer')?.addEventListener('click', () => {
        setTimeout(() => {
            const newId = parseInt(localStorage.getItem('selectedOutletId')) || 1;
            if (newId !== currentOutletId) {
                currentOutletId = newId;
                resetFilters();
                loadOutletInfo().then(() => Promise.all([loadStats(), loadBahanBakuData()]));
            }
        }, 100);
    });
}

function resetFilters() {
    currentPage = 1;
    currentSearch = '';
    currentStatusFilter = '';
    const s = document.getElementById('searchBahanBaku');
    if (s) s.value = '';
    const f = document.getElementById('filterStatus');
    if (f) f.value = '';
}

// ── Stats (load semua data outlet, terpisah dari tabel paginated) ─────────────
async function loadStats() {
    try {
        const params = new URLSearchParams({ per_page: 1000, outlet_id: currentOutletId });
        const res    = await fetch(`/api/raw-material?${params}`);
        const result = await res.json();
        if (!result.success) return;

        const items = result.data?.data || [];
        const total = result.data?.total || 0;

        const totalNilai  = items.reduce((s, i) => s + parseFloat(i.cost_per_unit) * parseFloat(i.total_stock), 0);
        const totalVolume = items.reduce((s, i) => s + parseFloat(i.total_stock), 0);
        const menipis     = items.filter(i => i.is_low_stock).length;
        const hargaRata   = totalVolume > 0 ? totalNilai / totalVolume : 0;

        document.getElementById('totalBahanBaku').textContent   = total;
        document.getElementById('totalInvestasi').textContent   = formatRupiah(totalNilai);
        document.getElementById('stokMenipis').textContent      = menipis;
        document.getElementById('hargaRataRata').textContent    = formatRupiah(hargaRata);
    } catch { /* biarkan stats tetap menampilkan — (dashes) jika gagal */ }
}

// ── Loading State ─────────────────────────────────────────────────────────────
function showTableLoading() {
    document.getElementById('tableLoadingOverlay')?.classList.remove('hidden');
    document.getElementById('bahanBakuPagination')?.classList.add('is-loading');
    const s = document.getElementById('searchBahanBaku');
    if (s) s.disabled = true;
    const f = document.getElementById('filterStatus');
    if (f) f.disabled = true;
    document.getElementById('searchSpinner')?.classList.remove('hidden');
}

function hideTableLoading() {
    document.getElementById('tableLoadingOverlay')?.classList.add('hidden');
    document.getElementById('bahanBakuPagination')?.classList.remove('is-loading');
    const s = document.getElementById('searchBahanBaku');
    if (s) s.disabled = false;
    const f = document.getElementById('filterStatus');
    if (f) f.disabled = false;
    document.getElementById('searchSpinner')?.classList.add('hidden');
}

// ── Load Data (Paginated) ──────────────────────────────────────────────────────
async function loadBahanBakuData() {
    showTableLoading();
    try {
        const params = new URLSearchParams({
            page:      currentPage,
            per_page:  currentPerPage,
            outlet_id: currentOutletId,
        });
        if (currentSearch)       params.set('search', currentSearch);
        if (currentStatusFilter !== '') params.set('is_active', currentStatusFilter);

        const res    = await fetch(`/api/raw-material?${params}`);
        const result = await res.json();

        if (!result.success) throw new Error(result.message || 'Gagal memuat data');

        const paginator    = result.data || {};
        allBahanBakuData   = paginator.data || [];
        paginationMeta     = {
            current_page: paginator.current_page || 1,
            per_page:     paginator.per_page     || currentPerPage,
            total:        paginator.total        || 0,
            last_page:    paginator.last_page    || 1,
        };

        renderTable();
        renderPagination();

    } catch (err) {
        showAlert('error', `Gagal memuat bahan baku: ${err.message}`);
        renderTable(true);  // render empty state
    } finally {
        hideTableLoading();
    }
}

// ── Render Table ──────────────────────────────────────────────────────────────
function renderTable(forceEmpty = false) {
    const tbody = document.getElementById('bahanBakuTableBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (forceEmpty || !allBahanBakuData.length) {
        const msg = currentSearch
            ? `Tidak ada bahan baku yang cocok dengan pencarian "<strong>${currentSearch}</strong>".`
            : 'Belum ada bahan baku pada outlet ini.';
        tbody.innerHTML = `
            <tr>
                <td colspan="8" class="py-14 text-center">
                    <div class="flex flex-col items-center gap-2 text-gray-400">
                        <i data-lucide="package" class="w-12 h-12 text-gray-200"></i>
                        <p class="text-sm">${msg}</p>
                    </div>
                </td>
            </tr>`;
        if (window.lucide) lucide.createIcons();
        return;
    }

    allBahanBakuData.forEach((item, idx) => {
        const rowNum    = (paginationMeta.current_page - 1) * paginationMeta.per_page + idx + 1;
        const stok      = parseFloat(item.total_stock);
        const harga     = parseFloat(item.cost_per_unit);
        const totalNilai = stok * harga;
        const isLow     = item.is_low_stock;

        const stokCls   = isLow ? 'text-red-600 font-semibold' : 'text-gray-700';
        const statusCls = item.is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500';

        const row = document.createElement('tr');
        row.className = 'border-b border-gray-50 hover:bg-gray-50/70 transition-colors';
        row.innerHTML = `
            <td class="py-3 px-4 text-sm text-gray-400">${rowNum}</td>
            <td class="py-3 px-4">
                <div class="text-sm font-medium text-gray-900">${item.name}</div>
                ${item.description ? `<div class="text-xs text-gray-400 mt-0.5 max-w-[200px] truncate">${item.description}</div>` : ''}
            </td>
            <td class="py-3 px-4">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-50 text-blue-700 border border-blue-100">
                    ${item.code}
                </span>
            </td>
            <td class="py-3 px-4">
                <div class="text-sm ${stokCls}">${stok} ${item.unit}</div>
                <div class="text-xs text-gray-400">Min: ${item.min_stock} ${item.unit}</div>
                ${isLow ? '<div class="text-xs text-red-500 font-medium mt-0.5">Stok menipis!</div>' : ''}
            </td>
            <td class="py-3 px-4">
                <div class="text-sm font-medium text-gray-900">${formatRupiah(harga)}</div>
                <div class="text-xs text-gray-400">/ ${item.unit}</div>
            </td>
            <td class="py-3 px-4 text-sm font-medium text-gray-800">${formatRupiah(totalNilai)}</td>
            <td class="py-3 px-4">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${statusCls}">
                    ${item.is_active ? 'Aktif' : 'Nonaktif'}
                </span>
            </td>
            <td class="py-3 px-4">
                <div class="flex items-center justify-center gap-0.5">
                    <button class="p-1.5 rounded-lg text-green-600 hover:bg-green-50 transition-colors add-stock-btn"
                            data-id="${item.id}" title="Tambah Stok">
                        <i data-lucide="plus-circle" class="w-4 h-4 pointer-events-none"></i>
                    </button>
                    <button class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 transition-colors edit-btn"
                            data-id="${item.id}" title="Edit">
                        <i data-lucide="pencil" class="w-4 h-4 pointer-events-none"></i>
                    </button>
                    <button class="p-1.5 rounded-lg text-purple-600 hover:bg-purple-50 transition-colors history-btn"
                            data-id="${item.id}" title="Riwayat Stok">
                        <i data-lucide="history" class="w-4 h-4 pointer-events-none"></i>
                    </button>
                    <button class="p-1.5 rounded-lg text-red-500 hover:bg-red-50 transition-colors delete-btn"
                            data-id="${item.id}" title="Hapus">
                        <i data-lucide="trash-2" class="w-4 h-4 pointer-events-none"></i>
                    </button>
                </div>
            </td>`;
        tbody.appendChild(row);
    });

    // Attach row button listeners
    tbody.querySelectorAll('.add-stock-btn').forEach(b => b.addEventListener('click', () => showTambahStokModal(b.dataset.id)));
    tbody.querySelectorAll('.edit-btn').forEach(b => b.addEventListener('click', () => showEditModal(b.dataset.id)));
    tbody.querySelectorAll('.history-btn').forEach(b => b.addEventListener('click', () => showRiwayatStokModal(b.dataset.id)));
    tbody.querySelectorAll('.delete-btn').forEach(b => b.addEventListener('click', () => showDeleteModal(b.dataset.id)));

    if (window.lucide) lucide.createIcons();
}

// ── Pagination ────────────────────────────────────────────────────────────────
function generatePageButtons(current, last) {
    if (last <= 1) return '';
    const pages  = new Set([1, last]);
    for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) pages.add(i);
    const sorted = [...pages].sort((a, b) => a - b);
    let html = '', prev = null;
    for (const p of sorted) {
        if (prev !== null && p - prev > 1) html += '<span class="px-2 text-gray-400 select-none">…</span>';
        const cls = p === current
            ? 'bg-green-500 text-white border-green-500 font-medium'
            : 'hover:bg-gray-100 text-gray-700';
        html += `<button class="page-num-btn px-3 py-1.5 text-xs border rounded-lg transition-colors ${cls}" data-page="${p}">${p}</button>`;
        prev = p;
    }
    return html;
}

function renderPagination() {
    let container = document.getElementById('bahanBakuPagination');
    if (!container) {
        const card = document.getElementById('bahanBakuCard');
        if (!card) return;
        container = document.createElement('div');
        container.id = 'bahanBakuPagination';
        card.appendChild(container);
    }

    const { current_page: cp, per_page: pp, total, last_page: lp } = paginationMeta;
    const from = total === 0 ? 0 : (cp - 1) * pp + 1;
    const to   = Math.min(cp * pp, total);

    if (total === 0) {
        container.className = 'px-4 py-3 border-t border-gray-100 rounded-b-xl bg-gray-50/60 text-sm text-gray-500 text-center';
        container.innerHTML = currentSearch
            ? `Tidak ada hasil untuk pencarian "<strong>${currentSearch}</strong>".`
            : 'Belum ada data.';
        return;
    }

    container.className = 'flex flex-wrap items-center justify-between gap-y-2 gap-x-3 px-4 py-3 border-t border-gray-100 rounded-b-xl bg-gray-50/60';
    container.innerHTML = `
        <div class="flex items-center gap-2 text-gray-600 whitespace-nowrap">
            <span class="text-xs">Tampilkan</span>
            <select id="perPageSelectBB"
                    class="border border-gray-200 rounded-lg px-2 py-1 text-xs bg-white
                           focus:outline-none focus:ring-2 focus:ring-green-200 focus:border-green-400
                           shadow-sm cursor-pointer">
                ${[10, 25, 50, 100].map(n => `<option value="${n}"${n == pp ? ' selected' : ''}>${n}</option>`).join('')}
            </select>
            <span class="text-xs">/ halaman</span>
        </div>
        <p class="text-xs text-gray-500 tabular-nums">
            ${from}–${to} dari <strong class="text-gray-700">${total}</strong> bahan baku
            ${currentSearch ? `&mdash; "<em>${currentSearch}</em>"` : ''}
        </p>
        <div class="flex items-center gap-1">
            <button id="prevPageBtnBB"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-gray-200 rounded-lg
                           text-xs font-medium transition-colors
                           ${cp <= 1 ? 'bg-gray-50 text-gray-300 cursor-not-allowed' : 'bg-white text-gray-600 hover:bg-gray-100 cursor-pointer'}"
                    ${cp <= 1 ? 'disabled' : ''}>
                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                </svg>Prev
            </button>
            <div class="flex items-center gap-0.5">${generatePageButtons(cp, lp)}</div>
            <button id="nextPageBtnBB"
                    class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-gray-200 rounded-lg
                           text-xs font-medium transition-colors
                           ${cp >= lp ? 'bg-gray-50 text-gray-300 cursor-not-allowed' : 'bg-white text-gray-600 hover:bg-gray-100 cursor-pointer'}"
                    ${cp >= lp ? 'disabled' : ''}>
                Next<svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </button>
        </div>
    `;

    document.getElementById('perPageSelectBB')?.addEventListener('change', e => {
        currentPerPage = parseInt(e.target.value);
        currentPage = 1;
        loadBahanBakuData();
    });
    document.getElementById('prevPageBtnBB')?.addEventListener('click', () => {
        if (currentPage > 1) { currentPage--; loadBahanBakuData(); }
    });
    document.getElementById('nextPageBtnBB')?.addEventListener('click', () => {
        if (currentPage < lp) { currentPage++; loadBahanBakuData(); }
    });
    container.querySelectorAll('.page-num-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const p = parseInt(btn.dataset.page);
            if (p !== currentPage) { currentPage = p; loadBahanBakuData(); }
        });
    });
}

// ── Event Listeners ───────────────────────────────────────────────────────────
function setupEventListeners() {
    document.getElementById('btnTambahBahanBaku')?.addEventListener('click', showTambahModal);

    document.getElementById('searchBahanBaku')?.addEventListener('input', e => {
        document.getElementById('searchSpinner')?.classList.remove('hidden');
        clearTimeout(searchDebounceTimer);
        searchDebounceTimer = setTimeout(() => {
            currentSearch = e.target.value.trim();
            currentPage   = 1;
            loadBahanBakuData();
        }, 300);
    });

    document.getElementById('filterStatus')?.addEventListener('change', e => {
        currentStatusFilter = e.target.value;
        currentPage = 1;
        loadBahanBakuData();
    });
}

// ── Modal Helpers ─────────────────────────────────────────────────────────────
function openModal(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    document.body.style.overflow = 'hidden';
}

window.closeModal = function(id) {
    const modal = document.getElementById(id);
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
    document.body.style.overflow = '';
    modal.querySelector('form')?.reset();
};

function setupModals() {
    document.querySelectorAll('[id^="modal"]').forEach(modal => {
        if (modal.dataset.init) return;
        modal.dataset.init = '1';
        modal.addEventListener('click', e => { if (e.target === modal) closeModal(modal.id); });
    });
}

// ── CRUD: Tambah ─────────────────────────────────────────────────────────────
function showTambahModal() { openModal('modalTambahBahanBaku'); }

window.simpanBahanBakuBaru = async function() {
    const form = document.getElementById('tambahBahanBakuForm');
    const d    = Object.fromEntries(new FormData(form).entries());

    if (!d.name?.trim() || !d.code?.trim() || !d.unit || d.min_stock === '') {
        showAlert('error', 'Harap lengkapi semua field yang wajib (*)!');
        return;
    }

    const payload = {
        name:          d.name.trim(),
        code:          d.code.trim(),
        unit:          d.unit,
        cost_per_unit: d.cost_per_unit ? parseFloat(d.cost_per_unit) : null,
        min_stock:     parseFloat(d.min_stock),
        description:   d.description?.trim() || null,
        is_active:     d.is_active === '1',
    };

    try {
        const res    = await fetch('/api/raw-material', { method: 'POST', body: JSON.stringify(payload) });
        const result = await res.json();
        if (result.success) {
            showAlert('success', result.message || 'Bahan baku berhasil ditambahkan.');
            closeModal('modalTambahBahanBaku');
            await Promise.all([loadStats(), loadBahanBakuData()]);
        } else {
            const errors = result.data ? Object.values(result.data).flat().join(' · ') : result.message;
            showAlert('error', `Gagal: ${errors}`);
        }
    } catch (err) {
        showAlert('error', `Terjadi kesalahan: ${err.message}`);
    }
};

// ── CRUD: Edit ───────────────────────────────────────────────────────────────
function showEditModal(id) {
    const item = allBahanBakuData.find(b => b.id == id);
    if (!item) return;

    document.getElementById('editBahanBakuId').value  = item.id;
    document.getElementById('editNama').value         = item.name;
    document.getElementById('editCode').value         = item.code;
    document.getElementById('editUnit').value         = item.unit;
    document.getElementById('editCostPerUnit').value  = item.cost_per_unit;
    document.getElementById('editMinStock').value     = item.min_stock;
    document.getElementById('editDescription').value  = item.description || '';
    document.getElementById('editIsActive').value     = item.is_active ? '1' : '0';

    openModal('modalEditBahanBaku');
}

window.updateBahanBakuData = async function() {
    const id = document.getElementById('editBahanBakuId').value;
    const payload = {
        name:          document.getElementById('editNama').value.trim(),
        code:          document.getElementById('editCode').value.trim(),
        unit:          document.getElementById('editUnit').value,
        cost_per_unit: parseFloat(document.getElementById('editCostPerUnit').value) || null,
        min_stock:     parseFloat(document.getElementById('editMinStock').value) || 0,
        description:   document.getElementById('editDescription').value.trim() || null,
        is_active:     document.getElementById('editIsActive').value === '1',
    };

    if (!payload.name || !payload.code || !payload.unit) {
        showAlert('error', 'Nama, kode, dan satuan wajib diisi.');
        return;
    }

    try {
        const res    = await fetch(`/api/raw-material/${id}`, { method: 'PUT', body: JSON.stringify(payload) });
        const result = await res.json();
        if (result.success) {
            showAlert('success', result.message || 'Bahan baku berhasil diperbarui.');
            closeModal('modalEditBahanBaku');
            await Promise.all([loadStats(), loadBahanBakuData()]);
        } else {
            const errors = result.data ? Object.values(result.data).flat().join(' · ') : result.message;
            showAlert('error', `Gagal menyimpan: ${errors}`);
        }
    } catch (err) {
        showAlert('error', `Terjadi kesalahan: ${err.message}`);
    }
};

// ── CRUD: Hapus ───────────────────────────────────────────────────────────────
function showDeleteModal(id) {
    const item = allBahanBakuData.find(b => b.id == id);
    if (!item) return;
    document.getElementById('hapusItemId').value      = id;
    document.getElementById('hapusItemName').textContent = item.name;
    openModal('modalKonfirmasiHapus');
}

window.hapusBahanBaku = async function() {
    const id = document.getElementById('hapusItemId').value;
    closeModal('modalKonfirmasiHapus');

    try {
        const res    = await fetch(`/api/raw-material/${id}`, { method: 'DELETE' });
        const result = await res.json();
        if (result.success) {
            showAlert('success', result.message || 'Bahan baku berhasil dihapus.');
            await Promise.all([loadStats(), loadBahanBakuData()]);
        } else {
            // Backend mengembalikan 409 dengan detail (recipe_count / total_stock)
            let detail = '';
            if (result.data?.recipe_count) detail = ` (${result.data.recipe_count} resep menggunakannya)`;
            if (result.data?.total_stock)  detail = ` (sisa stok: ${result.data.total_stock} ${result.data.unit})`;
            showAlert('error', (result.message || 'Gagal menghapus.') + detail);
        }
    } catch (err) {
        showAlert('error', `Terjadi kesalahan: ${err.message}`);
    }
};

// ── Tambah Stok ───────────────────────────────────────────────────────────────
function showTambahStokModal(id) {
    const item = allBahanBakuData.find(b => b.id == id);
    if (!item) return;

    document.getElementById('modalBahanNama').textContent   = item.name;
    document.getElementById('currentStock').textContent     = `${parseFloat(item.total_stock)} ${item.unit}`;
    document.getElementById('currentAvgPrice').textContent  = formatRupiah(parseFloat(item.cost_per_unit));

    // Tampilkan satuan di label jumlah
    const unitLabel = document.getElementById('unitLabel');
    if (unitLabel) unitLabel.textContent = `(${item.unit})`;

    // Reset form kemudian isi hidden field & tanggal (reset menghapus semua value)
    document.getElementById('tambahStokForm').reset();
    document.getElementById('tambahStokBahanId').value = item.id;
    document.querySelector('input[name="tanggal_masuk"]').value = new Date().toISOString().split('T')[0];

    openModal('modalTambahStok');
}

window.simpanTambahStok = async function() {
    const form = document.getElementById('tambahStokForm');
    const d    = Object.fromEntries(new FormData(form).entries());

    if (!d.jumlah || parseFloat(d.jumlah) <= 0 || !d.harga_beli || !d.tanggal_masuk) {
        showAlert('error', 'Jumlah, harga beli, dan tanggal wajib diisi.');
        return;
    }

    const item     = allBahanBakuData.find(b => b.id == d.bahan_baku_id);
    const baseNote = `Tambah stok: ${item?.name || 'Bahan baku'}`;
    const notes    = d.notes?.trim() ? `${baseNote} — ${d.notes.trim()}` : baseNote;

    const payload = {
        outlet_id:     parseInt(currentOutletId),
        purchase_date: d.tanggal_masuk,
        notes,
        // created_by tidak dikirim — server mengambil dari auth()->id()
        items: [{
            raw_material_id: parseInt(d.bahan_baku_id),
            quantity:        parseFloat(d.jumlah),
            unit_cost:       parseFloat(d.harga_beli),
        }],
    };

    try {
        const res    = await fetch('/api/material-purchase', { method: 'POST', body: JSON.stringify(payload) });
        const result = await res.json();
        if (result.success) {
            showAlert('success', 'Stok berhasil ditambahkan.');
            closeModal('modalTambahStok');
            await Promise.all([loadStats(), loadBahanBakuData()]);
        } else {
            const errors = result.data ? Object.values(result.data).flat().join(' · ') : result.message;
            showAlert('error', `Gagal menambah stok: ${errors}`);
        }
    } catch (err) {
        showAlert('error', `Terjadi kesalahan: ${err.message}`);
    }
};

// ── Riwayat Stok (panggil API, bukan baca item.stocks[]) ─────────────────────
window.showRiwayatStokModal = async function(id) {
    const item = allBahanBakuData.find(b => b.id == id);
    if (!item) return;

    document.getElementById('riwayatBahanNama').textContent = item.name;
    document.getElementById('riwayatTotalNilai').textContent = formatRupiah(parseFloat(item.cost_per_unit) * parseFloat(item.total_stock));
    document.getElementById('riwayatHargaRata').textContent  = formatRupiah(parseFloat(item.cost_per_unit));

    const tbody = document.getElementById('riwayatStokTableBody');
    tbody.innerHTML = `
        <tr>
            <td colspan="6" class="px-4 py-8 text-center">
                <div class="flex items-center justify-center gap-2 text-gray-400">
                    <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <span class="text-sm">Memuat riwayat&hellip;</span>
                </div>
            </td>
        </tr>`;

    openModal('modalRiwayatStok');

    try {
        const params = new URLSearchParams({ raw_material_id: id, outlet_id: currentOutletId, per_page: 50 });
        const res    = await fetch(`/api/get-stock-history?${params}`);
        const result = await res.json();
        const histories = result.data || [];

        if (!histories.length) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-8 text-center text-sm text-gray-400">Belum ada riwayat stok untuk bahan baku ini.</td></tr>`;
            return;
        }

        const tipeMap = {
            purchase:   { label: 'Pembelian',   cls: 'bg-green-100 text-green-700'  },
            sale:       { label: 'Penjualan',   cls: 'bg-red-100 text-red-700'     },
            adjustment: { label: 'Penyesuaian', cls: 'bg-blue-100 text-blue-700'   },
        };

        tbody.innerHTML = histories.map(h => {
            const tipe   = tipeMap[h.type] || { label: h.type, cls: 'bg-gray-100 text-gray-600' };
            const change = parseFloat(h.quantity_change);
            const chCls  = change >= 0 ? 'text-green-600 font-medium' : 'text-red-600 font-medium';
            const note   = h.notes || h.user?.name || '—';
            const tgl    = new Date(h.created_at).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });

            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">${tgl}</td>
                    <td class="px-4 py-3">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ${tipe.cls}">${tipe.label}</span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">${parseFloat(h.stock_before)} ${item.unit}</td>
                    <td class="px-4 py-3 text-sm ${chCls}">${change >= 0 ? '+' : ''}${change} ${item.unit}</td>
                    <td class="px-4 py-3 text-sm text-gray-700">${parseFloat(h.stock_after)} ${item.unit}</td>
                    <td class="px-4 py-3 text-sm text-gray-500 max-w-[180px] truncate" title="${note}">${note}</td>
                </tr>`;
        }).join('');

    } catch (err) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-4 py-6 text-center text-sm text-red-500">Gagal memuat riwayat: ${err.message}</td></tr>`;
    }
};

// ── Alert ─────────────────────────────────────────────────────────────────────
function showAlert(type, message) {
    const container = document.getElementById('alertContainer');
    const id = 'alert-' + Date.now();
    const configs = {
        success: { bg: 'bg-green-50', border: 'border-green-200', text: 'text-green-800', icon: 'check-circle',  ic: 'text-green-500' },
        error:   { bg: 'bg-red-50',   border: 'border-red-200',   text: 'text-red-800',   icon: 'alert-circle',  ic: 'text-red-500'   },
        info:    { bg: 'bg-blue-50',  border: 'border-blue-200',  text: 'text-blue-800',  icon: 'info',          ic: 'text-blue-500'  },
    };
    const c = configs[type] || configs.info;
    const el = document.createElement('div');
    el.id = id;
    el.className = `pointer-events-auto p-4 border rounded-lg shadow-sm ${c.bg} ${c.border} ${c.text} flex items-start gap-3 animate-fade-in-up`;
    el.innerHTML = `
        <i data-lucide="${c.icon}" class="w-5 h-5 mt-0.5 shrink-0 ${c.ic}"></i>
        <p class="flex-1 text-sm font-medium">${message}</p>
        <button onclick="closeAlert('${id}')" class="pointer-events-auto shrink-0 p-0.5 rounded hover:bg-black/5">
            <i data-lucide="x" class="w-4 h-4"></i>
        </button>`;
    container.prepend(el);
    if (window.lucide) lucide.createIcons();
    setTimeout(() => closeAlert(id), 5000);
}

function closeAlert(id) {
    const el = document.getElementById(id);
    if (!el) return;
    el.classList.add('animate-fade-out');
    setTimeout(() => el.remove(), 300);
}

// ── Format ────────────────────────────────────────────────────────────────────
function formatRupiah(amount) {
    return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(amount || 0);
}
</script>

@endsection
