<div id="modalEditBahanBaku" class="fixed inset-0 bg-black/50 z-50 hidden flex items-center justify-center p-4">
    <div class="bg-white w-full max-w-2xl rounded-2xl shadow-2xl max-h-[90vh] flex flex-col mx-auto" onclick="event.stopPropagation()">
        <div class="p-6 border-b bg-gradient-to-r from-blue-50 to-indigo-50 rounded-t-2xl flex items-center justify-between">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Edit Bahan Baku</h2>
                <p class="text-sm text-gray-500 mt-0.5">Perbarui informasi bahan baku</p>
            </div>
            <button type="button" onclick="closeModal('modalEditBahanBaku')"
                    class="p-1.5 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="overflow-y-auto p-6 flex-1">
            <form id="editBahanBakuForm">
                <input type="hidden" id="editBahanBakuId">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editNama">
                            Nama Bahan Baku <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="editNama" name="name"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                               placeholder="Nama bahan baku" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editCode">
                            Kode <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="editCode" name="code"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                               placeholder="Kode unik" required>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editUnit">
                            Satuan <span class="text-red-500">*</span>
                        </label>
                        <select id="editUnit" name="unit"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                       focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all" required>
                            <option value="">Pilih Satuan</option>
                            <option value="gram">Gram (g)</option>
                            <option value="kilogram">Kilogram (kg)</option>
                            <option value="milliliter">Mililiter (ml)</option>
                            <option value="liter">Liter (l)</option>
                            <option value="piece">Piece (pcs)</option>
                            <option value="sachet">Sachet</option>
                            <option value="pack">Pack</option>
                            <option value="botol">Botol</option>
                            <option value="kaleng">Kaleng</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editCostPerUnit">
                            Harga per Unit (Rp)
                        </label>
                        <input type="number" id="editCostPerUnit" name="cost_per_unit"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                               placeholder="0" step="0.01" min="0">
                        <p class="text-xs text-gray-400 mt-1">Diperbarui otomatis setiap pembelian (weighted average).</p>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editMinStock">
                            Stok Minimum <span class="text-red-500">*</span>
                        </label>
                        <input type="number" id="editMinStock" name="min_stock"
                               class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                      focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                               placeholder="0.00" step="0.01" min="0" required>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editDescription">
                            Deskripsi
                        </label>
                        <textarea id="editDescription" name="description" rows="2"
                                  class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                         focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all"
                                  placeholder="Deskripsi singkat bahan baku"></textarea>
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1.5" for="editIsActive">
                            Status
                        </label>
                        <select id="editIsActive" name="is_active"
                                class="w-full border border-gray-300 rounded-xl px-4 py-2.5 text-sm
                                       focus:border-blue-500 focus:ring-2 focus:ring-blue-200 transition-all">
                            <option value="1">Aktif — bahan dapat digunakan</option>
                            <option value="0">Nonaktif — bahan tidak digunakan</option>
                        </select>
                    </div>

                </div>
            </form>
        </div>

        <div class="p-6 border-t bg-gray-50 rounded-b-2xl flex justify-end gap-3">
            <button type="button" onclick="closeModal('modalEditBahanBaku')"
                    class="px-5 py-2.5 border border-gray-300 rounded-xl text-sm font-medium hover:bg-gray-100 transition-colors">
                Batal
            </button>
            <button type="button" onclick="updateBahanBakuData()"
                    class="inline-flex items-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700
                           text-white text-sm font-medium rounded-xl transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
                Simpan Perubahan
            </button>
        </div>
    </div>
</div>
