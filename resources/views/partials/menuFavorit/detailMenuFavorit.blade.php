{{-- partials/menuFavorit/detailMenuFavorit.blade.php --}}
<!-- Modal Detail Menu Favorit -->
<div id="detailMenuModal" class="hidden fixed inset-0 z-50 overflow-y-auto bg-black bg-opacity-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-lg shadow-xl max-w-2xl w-full max-h-[90vh] overflow-hidden">
        <!-- Modal Header -->
        <div class="sticky top-0 bg-white border-b px-6 py-4 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2 rounded-lg bg-[#3b6b0d]">
                    <i data-lucide="bar-chart-3" class="w-6 h-6 text-white"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800" id="detailMenuName">Menu Name</h3>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-700" id="detailMenuCategory">Category</span>
                        <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-700 font-semibold" id="detailMenuRank">Rank #1</span>
                    </div>
                </div>
            </div>
            <button onclick="closeMenuDetail()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                <i data-lucide="x" class="w-5 h-5 text-gray-500"></i>
            </button>
        </div>

        <!-- Modal Body -->
        <div class="p-6 overflow-y-auto max-h-[calc(90vh-120px)]">
            <!-- Performance Overview -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="activity" class="w-5 h-5 text-[#3b6b0d]"></i>
                    Performance Overview
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="shopping-bag" class="w-5 h-5 text-blue-600"></i>
                            <span class="font-medium text-blue-800">Penjualan Aktual</span>
                        </div>
                        <p class="text-2xl font-bold text-blue-900" id="detailActualSales">0</p>
                        <p class="text-xs text-blue-600 mt-1">Total unit terjual</p>
                    </div>
                    <div class="bg-green-50 border border-green-100 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="trending-up" class="w-5 h-5 text-green-600"></i>
                            <span class="font-medium text-green-800">Prediksi Bulan Depan</span>
                        </div>
                        <p class="text-2xl font-bold text-green-900" id="detailPredictedSales">0</p>
                        <p class="text-xs text-green-600 mt-1">Estimasi berdasarkan tren</p>
                    </div>
                </div>
            </div>

            <!-- Detailed Statistics -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="chart-bar" class="w-5 h-5 text-[#3b6b0d]"></i>
                    Detailed Statistics
                </h4>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <div class="text-xs text-gray-500 mb-1">Total Pesanan</div>
                        <div class="font-semibold text-gray-800" id="detailOrderCount">0</div>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <div class="text-xs text-gray-500 mb-1">Rata-rata per Pesanan</div>
                        <div class="font-semibold text-gray-800" id="detailAvgPerOrder">0 unit</div>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <div class="text-xs text-gray-500 mb-1">Tren Penjualan</div>
                        <div class="font-semibold" id="detailTrend">Stabil</div>
                    </div>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3">
                        <div class="text-xs text-gray-500 mb-1">Share Pendapatan</div>
                        <div class="font-semibold text-gray-800" id="detailRevenueShare">0%</div>
                    </div>
                </div>
            </div>

            <!-- Financial Information -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-[#3b6b0d]"></i>
                    Financial Information
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="bg-yellow-50 border border-yellow-100 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="tag" class="w-5 h-5 text-yellow-600"></i>
                            <span class="font-medium text-yellow-800">Harga per Unit</span>
                        </div>
                        <p class="text-2xl font-bold text-yellow-900" id="detailMenuPrice">Rp 0</p>
                        <p class="text-xs text-yellow-600 mt-1">Harga jual menu</p>
                    </div>
                    <div class="bg-purple-50 border border-purple-100 rounded-lg p-4">
                        <div class="flex items-center gap-2 mb-2">
                            <i data-lucide="credit-card" class="w-5 h-5 text-purple-600"></i>
                            <span class="font-medium text-purple-800">Total Pendapatan</span>
                        </div>
                        <p class="text-2xl font-bold text-purple-900" id="detailTotalRevenue">Rp 0</p>
                        <p class="text-xs text-purple-600 mt-1">Pendapatan dari menu ini</p>
                    </div>
                </div>
            </div>

            <!-- Analysis Period -->
            <div class="mb-6">
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="calendar" class="w-5 h-5 text-[#3b6b0d]"></i>
                    Analysis Period
                </h4>
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <div class="text-sm font-medium text-gray-700 mb-1">Periode Analisis</div>
                            <div class="font-semibold text-gray-900" id="detailPeriod">-</div>
                        </div>
                        <div>
                            <div class="text-sm font-medium text-gray-700 mb-1">Total Transaksi</div>
                            <div class="font-semibold text-gray-900" id="detailTotalTransactions">0</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- AI Insights -->
            <div>
                <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i data-lucide="brain" class="w-5 h-5 text-[#3b6b0d]"></i>
                    AI Insights & Recommendations
                </h4>
                <div class="bg-[#f0f7e9] border border-[#3b6b0d] border-opacity-30 rounded-lg p-4">
                    <div class="flex items-start gap-3">
                        <div class="p-2 rounded-lg bg-[#3b6b0d]">
                            <i data-lucide="lightbulb" class="w-5 h-5 text-white"></i>
                        </div>
                        <div>
                            <h5 class="font-semibold text-gray-800 mb-2">Analisis Performa Menu</h5>
                            <p class="text-sm text-gray-700" id="detailDescription">
                                Loading analysis...
                            </p>
                            <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-3">
                                <div class="bg-white p-3 rounded-lg border">
                                    <div class="flex items-center gap-2 mb-1">
                                        <i data-lucide="package" class="w-4 h-4 text-green-600"></i>
                                        <span class="text-sm font-medium text-gray-700">Rekomendasi Stok</span>
                                    </div>
                                    <p class="text-xs text-gray-600">
                                        Pertahankan stok optimal berdasarkan prediksi penjualan
                                    </p>
                                </div>
                                <div class="bg-white p-3 rounded-lg border">
                                    <div class="flex items-center gap-2 mb-1">
                                        <i data-lucide="megaphone" class="w-4 h-4 text-blue-600"></i>
                                        <span class="text-sm font-medium text-gray-700">Rekomendasi Promosi</span>
                                    </div>
                                    <p class="text-xs text-gray-600">
                                        Pertimbangkan bundling dengan menu terkait untuk meningkatkan penjualan
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modal Footer -->
        <div class="sticky bottom-0 bg-white border-t px-6 py-4 flex justify-end gap-3">
            <button onclick="closeMenuDetail()" class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                Tutup
            </button>
            <button onclick="generateMenuReport()" class="px-4 py-2 bg-[#3b6b0d] text-white rounded-lg hover:bg-[#2d550a] transition-colors flex items-center gap-2">
                <i data-lucide="file-text" class="w-4 h-4"></i>
                Generate Report
            </button>
        </div>
    </div>
</div>

<script>
    function closeMenuDetail() {
        const modal = document.getElementById('detailMenuModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function generateMenuReport() {
        const menuName = document.getElementById('detailMenuName').textContent;
        const category = document.getElementById('detailMenuCategory').textContent;
        const actualSales = document.getElementById('detailActualSales').textContent;
        const predictedSales = document.getElementById('detailPredictedSales').textContent;
        const totalRevenue = document.getElementById('detailTotalRevenue').textContent;
        
        // Create CSV content
        const csvContent = [
            ['Menu Performance Report', '', '', ''],
            ['Menu:', menuName, '', ''],
            ['Kategori:', category, '', ''],
            ['Tanggal Laporan:', new Date().toLocaleDateString('id-ID'), '', ''],
            ['', '', '', ''],
            ['METRIK', 'NILAI', 'KETERANGAN', ''],
            ['Penjualan Aktual', actualSales, 'Total unit terjual', ''],
            ['Prediksi Bulan Depan', predictedSales, 'Estimasi berdasarkan AI', ''],
            ['Total Pendapatan', totalRevenue, 'Revenue dari menu', ''],
            ['Trend Penjualan', document.getElementById('detailTrend').textContent, 'Analisis performa', ''],
            ['Rata-rata per Pesanan', document.getElementById('detailAvgPerOrder').textContent, 'Kuantitas per transaksi', ''],
            ['', '', '', ''],
            ['Periode Analisis:', document.getElementById('detailPeriod').textContent, '', ''],
            ['Total Transaksi:', document.getElementById('detailTotalTransactions').textContent, '', '']
        ].map(row => row.join(',')).join('\n');

        // Create and download file
        const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
        const link = document.createElement('a');
        const url = URL.createObjectURL(blob);
        
        link.setAttribute('href', url);
        link.setAttribute('download', `report-${menuName.toLowerCase().replace(/\s+/g, '-')}-${new Date().toISOString().split('T')[0]}.csv`);
        link.style.visibility = 'hidden';
        
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
        
        // Show success message
        showAlert('success', `Report untuk ${menuName} berhasil di-generate!`);
    }

    // Add event listener for ESC key
    document.addEventListener('keydown', function(event) {
        const modal = document.getElementById('detailMenuModal');
        if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeMenuDetail();
        }
    });

    // Add event listener for outside click
    document.addEventListener('click', function(event) {
        const modal = document.getElementById('detailMenuModal');
        if (event.target === modal) {
            closeMenuDetail();
        }
    });
</script>

<style>
    /* Custom scrollbar for modal */
    #detailMenuModal .overflow-y-auto::-webkit-scrollbar {
        width: 6px;
    }
    
    #detailMenuModal .overflow-y-auto::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 3px;
    }
    
    #detailMenuModal .overflow-y-auto::-webkit-scrollbar-thumb {
        background: #c1c1c1;
        border-radius: 3px;
    }
    
    #detailMenuModal .overflow-y-auto::-webkit-scrollbar-thumb:hover {
        background: #a8a8a8;
    }

    /* Smooth transitions */
    #detailMenuModal {
        transition: opacity 0.3s ease;
    }

    /* Modal entrance animation */
    @keyframes modalEnter {
        from {
            opacity: 0;
            transform: scale(0.95);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }

    #detailMenuModal > div {
        animation: modalEnter 0.3s ease-out;
    }
</style>