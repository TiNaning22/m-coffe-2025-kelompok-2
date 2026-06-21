<div id="modalTambahStok" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-md rounded-2xl shadow-2xl flex flex-col mx-auto" onclick="event.stopPropagation()">

        {{-- Header --}}
        <div class="p-6 border-b bg-gradient-to-r from-green-50 to-emerald-50 rounded-t-2xl flex items-center justify-between">
            <div>
                <h3 class="text-xl font-bold text-gray-800">Tambah Stok</h3>
                <p class="text-sm text-gray-500 mt-0.5">Catat pembelian bahan baku masuk</p>
            </div>
            <button type="button" onclick="closeModal('modalTambahStok')"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Info ringkas bahan baku saat ini --}}
        <div class="px-6 pt-5">
            <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                <h4 class="font-semibold text-gray-800" id="modalBahanNama">—</h4>
                <div class="grid grid-cols-2 gap-3 mt-3 text-sm">
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Stok Saat Ini</p>
                        <p class="font-medium text-gray-800" id="currentStock">—</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 mb-0.5">Harga Rata-rata (AVCO)</p>
                        <p class="font-medium text-gray-800" id="currentAvgPrice">—</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="overflow-y-auto flex-1 px-6 py-5">
            <form id="tambahStokForm">
                <input type="hidden" name="bahan_baku_id" id="tambahStokBahanId">

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Jumlah Stok <span class="text-red-500">*</span>
                            <span class="text-xs font-normal text-gray-400 ml-1" id="unitLabel"></span>
                        </label>
                        <input type="number" name="jumlah" id="inputJumlah"
                               step="0.01" min="0.01" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all"
                               placeholder="0.00">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Harga Beli per Unit (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="harga_beli"
                               step="1" min="0" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all"
                               placeholder="0">
                        <p class="text-xs text-gray-400 mt-1">
                            Harga rata-rata (AVCO) akan dihitung ulang otomatis setelah penyimpanan.
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Tanggal Masuk <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal_masuk" required
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5">
                            Catatan <span class="text-xs font-normal text-gray-400">(opsional)</span>
                        </label>
                        <input type="text" name="notes"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-green-500 focus:ring-2 focus:ring-green-200 transition-all"
                               placeholder="Nama supplier, no. faktur, dll."
                               maxlength="500">
                    </div>
                </div>
            </form>
        </div>

        {{-- Footer --}}
        <div class="p-6 border-t bg-gray-50 rounded-b-2xl flex justify-end gap-3">
            <button type="button" onclick="closeModal('modalTambahStok')"
                    class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-medium hover:bg-gray-100 transition-colors">
                Batal
            </button>
            <button type="button" onclick="simpanTambahStok()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-green-600 hover:bg-green-700
                           text-white text-sm font-semibold rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Stok
            </button>
        </div>
    </div>
</div>
