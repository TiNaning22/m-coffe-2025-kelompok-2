<div id="modalTambahBahanBaku" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl max-h-[90vh] flex flex-col mx-auto">
        <!-- Header -->
        <div class="p-6 border-b bg-gradient-to-r from-blue-50 to-emerald-50 rounded-t-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Tambah Bahan Baku Baru</h2>
                    <p class="text-sm text-gray-600 mt-1">Lengkapi informasi bahan baku baru</p>
                </div>
                <button type="button" onclick="closeModal('modalTambahBahanBaku')" class="text-gray-400 hover:text-gray-600 transition-colors duration-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Scrollable Content -->
        <div class="overflow-y-auto p-6 space-y-6 flex-1">
            <form id="tambahBahanBakuForm">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Nama Bahan -->
                    <div class="md:col-span-2">
                        <label class="block font-medium mb-2 text-gray-700" for="nama">Nama Bahan Baku <span class="text-red-500">*</span></label>
                        <input type="text" id="nama" name="name" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Contoh: Biji Kopi Arabica" required>
                    </div>

                    <!-- Kode -->
                    <div>
                        <label class="block font-medium mb-2 text-gray-700" for="code">Kode <span class="text-red-500">*</span></label>
                        <input type="text" id="code" name="code" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Kode unik bahan baku" required>
                    </div>

                    <!-- Satuan -->
                    <div>
                        <label class="block font-medium mb-2 text-gray-700" for="satuan">Satuan <span class="text-red-500">*</span></label>
                        <select id="satuan" name="unit" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" required>
                            <option value="">Pilih Satuan</option>
                            <option value="gram">Gram (g)</option>
                            <option value="milliliter">Mililiter (ml)</option>
                            <option value="kilogram">Kilogram (kg)</option>
                            <option value="liter">Liter (l)</option>
                            <option value="piece">Piece (pcs)</option>
                            <option value="sachet">Sachet</option>
                            <option value="pack">Pack</option>
                            <option value="botol">Botol</option>
                            <option value="kaleng">Kaleng</option>
                        </select>
                    </div>

                    <!-- Harga per Unit -->
                    {{-- <div>
                        <label class="block font-medium mb-2 text-gray-700" for="cost_per_unit">Harga per Unit</label>
                        <input type="number" id="cost_per_unit" name="cost_per_unit" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="0" step="0.01" min="0">
                    </div> --}}

                    <!-- Stok Minimum -->
                    <div>
                        <label class="block font-medium mb-2 text-gray-700" for="stokMinimum">Stok Minimum <span class="text-red-500">*</span></label>
                        <input type="number" id="stokMinimum" name="min_stock" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="0.00" step="0.01" value="0" required>
                    </div>

                    <!-- Deskripsi -->
                    <div class="md:col-span-2">
                        <label class="block font-medium mb-2 text-gray-700" for="description">Deskripsi</label>
                        <textarea id="description" name="description" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200" placeholder="Deskripsi bahan baku" rows="3"></textarea>
                    </div>

                    <!-- Status -->
                    <div class="md:col-span-2">
                        <label class="block font-medium mb-2 text-gray-700" for="status">Status</label>
                        <select id="status" name="is_active" class="w-full border border-gray-300 rounded-xl px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all duration-200">
                            <option value="1" selected>Aktif - Bahan dapat digunakan</option>
                            <option value="0">Nonaktif - Bahan tidak dapat digunakan</option>
                        </select>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="p-6 border-t bg-gray-50 rounded-b-2xl flex justify-end gap-3">
            <button type="button" onclick="closeModal('modalTambahBahanBaku')" class="px-6 py-3 border border-gray-300 rounded-xl hover:bg-gray-100 font-medium transition-colors duration-200">Batal</button>
            <button type="button" onclick="simpanBahanBakuBaru()" class="px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium transition-colors duration-200">
                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                Tambah Bahan Baku
            </button>
        </div>
    </div>
</div>