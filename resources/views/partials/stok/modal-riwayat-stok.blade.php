<div id="modalRiwayatStok" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-4xl rounded-2xl shadow-2xl max-h-[90vh] flex flex-col mx-auto" onclick="event.stopPropagation()">

        <div class="p-6 border-b flex items-center justify-between shrink-0">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Riwayat Stok</h3>
                <p class="text-sm text-gray-500 mt-0.5" id="riwayatBahanNama"></p>
            </div>
            <button onclick="closeModal('modalRiwayatStok')"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Summary Cards --}}
        <div class="px-6 pt-5 pb-3 shrink-0">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-blue-600">Total Nilai Stok</p>
                        <p class="text-lg font-bold text-blue-800" id="riwayatTotalNilai">Rp 0</p>
                    </div>
                </div>
                <div class="bg-green-50 border border-green-100 rounded-xl p-4 flex items-center gap-3">
                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs text-green-600">Harga Rata-rata (AVCO)</p>
                        <p class="text-lg font-bold text-green-800" id="riwayatHargaRata">Rp 0</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="overflow-y-auto flex-1 px-6 pb-4">
            <div class="bg-white border border-gray-200 rounded-xl overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-200 sticky top-0">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Tipe</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Stok Sebelum</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Perubahan</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Stok Sesudah</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider whitespace-nowrap">Catatan / User</th>
                        </tr>
                    </thead>
                    <tbody id="riwayatStokTableBody" class="divide-y divide-gray-100">
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-400">Pilih bahan baku untuk melihat riwayat</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="px-6 pb-5 shrink-0 flex justify-end">
            <button onclick="closeModal('modalRiwayatStok')"
                    class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-medium hover:bg-gray-50 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>
