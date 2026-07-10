/**
 * Product Management Module
 * Handles all product-related operations including CRUD, filtering, and UI interactions
 */
const ProductManager = (() => {
    // Private variables
    let produkHapusId = null;
    let currentOutletId = parseInt(localStorage.getItem('selectedOutletId')) || parseInt(localStorage.getItem('outlet_id')) || 1;
    let currentOutletName = localStorage.getItem('currentOutletName') || 'M-Coffe Pusat';
    let bahanBakuList = []; // Untuk menyimpan daftar bahan baku
    let selectedBahanBaku = []; // Untuk menyimpan bahan baku yang dipilih
    let editSelectedBahanBaku = []; // Untuk edit modal

    // Pagination & search state
    let allProducts = [];
    let currentPage = 1;
    let currentPerPage = 10;
    let currentSearch = '';
    let paginationMeta = { current_page: 1, per_page: 10, total: 0, last_page: 1 };
    let searchDebounceTimer = null;

    // DOM Elements
    const elements = {
        modals: [
            "modalTambahProduk",
            "modalEditProduk",
            "modalKonfirmasiHapus",
        ],
        forms: {
            add: "tambahProdukForm",
            edit: "editProdukForm",
        },
        buttons: {
            save: "btnSimpanProduk",
            saveEdit: "btnSimpanEdit",
            cancel: "btnBatalModal",
            cancelEdit: "btnBatalEdit",
            cancelDelete: "btnBatalHapus",
            confirmDelete: "btnKonfirmasiHapus",
            tambahBahan: "tambahBahanBtn",
            editTambahBahan: "editTambahBahanBtn",
            generateBarcode: "generateBarcodeBtn",
            generateBarcodeEdit: "generateBarcodeBtnEdit",
        },
        inputs: {
            search: "searchProduk",
            image: "gambar",
            editImage: "editGambar",
            productType: "product_type",
            editProductType: "edit_product_type",
            bahanBaku: "bahanBaku",
            editBahanBaku: "editBahanBaku",
            jumlahBahan: "jumlahBahan",
            editJumlahBahan: "editJumlahBahan",
            satuanBahan: "satuanBahan",
            editSatuanBahan: "editSatuanBahan",
            satuanProduk: "satuanProduk",
            editSatuanProduk: "editSatuanProduk",
        },
        containers: {
            alert: "alertContainer",
            tableBody: "produkTableBody",
            outletCheckboxes: "outletCheckboxes",
            editOutletCheckboxes: "editOutletCheckboxes",
            daftarBahanBaku: "daftarBahanBaku",
            editDaftarBahanBaku: "editDaftarBahanBaku",
            bahanBakuSection: "bahanBakuSection",
            editBahanBakuSection: "editBahanBakuSection",
            stokSection: "stokSection",
            editStokSection: "editStokSection",
            stokMinumanDesc: "stokMinumanDesc",
            stokMakananDesc: "stokMakananDesc",
            editStokMinumanDesc: "editStokMinumanDesc",
            editStokMakananDesc: "editStokMakananDesc",
        },
    };

    // Initialize the module
    const init = () => {
        setupModals();
        createAuthInterceptor();
        setupEventListeners();
        loadInitialData();
        initLucideIcons();

        preloadOutlets().then(() => {
            currentOutletId = getSelectedOutletId();
            loadProducts(currentOutletId);
        });

        setupOutletChangeListener();
        connectOutletSelectionToProducts();
    };

    // Setup event listeners
    const setupEventListeners = () => {
        // Product type change handler
        document.querySelectorAll('input[name="product_type"]').forEach(radio => {
            radio.addEventListener('change', handleProductTypeChange);
        });

        document.querySelectorAll('input[name="edit_product_type"]').forEach(radio => {
            radio.addEventListener('change', handleEditProductTypeChange);
        });

        // Barcode generation
        document.getElementById(elements.buttons.generateBarcode)?.addEventListener('click', generateBarcodeHandler);
        document.getElementById(elements.buttons.generateBarcodeEdit)?.addEventListener('click', generateBarcodeHandlerEdit);

        // Add ingredient buttons
        document.getElementById(elements.buttons.tambahBahan)?.addEventListener('click', tambahBahanBaku);
        document.getElementById(elements.buttons.editTambahBahan)?.addEventListener('click', editTambahBahanBaku);

        // File upload area click handler
        document.querySelector('#modalTambahProduk .border-dashed')?.addEventListener('click', () => {
            document.getElementById('gambar').click();
        });

        document.querySelector('#modalEditProduk .border-dashed')?.addEventListener('click', () => {
            document.getElementById('editGambar').click();
        });

        // Search input — debounced 300ms, triggers server-side search via loadProducts
        document.getElementById(elements.inputs.search)?.addEventListener('input', (e) => {
            // Tampilkan spinner kecil di search box saat debounce berjalan
            document.getElementById('searchSpinner')?.classList.remove('hidden');
            clearTimeout(searchDebounceTimer);
            searchDebounceTimer = setTimeout(() => {
                currentSearch = e.target.value.trim();
                currentPage = 1;
                loadProducts(currentOutletId);
                // Spinner disembunyikan oleh hideTableLoading() setelah fetch selesai
            }, 300);
        });

        // Form submission
        document.getElementById(elements.buttons.save)?.addEventListener('click', (e) => {
            e.preventDefault();
            tambahProduk();
        });

        document.getElementById(elements.buttons.saveEdit)?.addEventListener('click', (e) => {
            e.preventDefault();
            simpanPerubahanProduk();
        });

        // Cancel buttons
        document.getElementById(elements.buttons.cancel)?.addEventListener('click', () => closeModal("modalTambahProduk"));
        document.getElementById(elements.buttons.cancelEdit)?.addEventListener('click', () => closeModal("modalEditProduk"));
        document.getElementById(elements.buttons.cancelDelete)?.addEventListener('click', () => {
            closeModal("modalKonfirmasiHapus");
            produkHapusId = null;
        });

        // Confirm delete button
        document.getElementById(elements.buttons.confirmDelete)?.addEventListener('click', konfirmasiHapusProduk);

        // Image preview handlers
        setupImagePreview(elements.inputs.image, "gambarPreview");
        setupImagePreview(elements.inputs.editImage, "editGambarPreview");

        // Initialize satuan produk options
        loadSatuanProdukOptions();
    };

    // Handle product type change for create modal
    const handleProductTypeChange = (e) => {
        const productType = e.target.value;
        const bahanBakuSection = document.getElementById(elements.containers.bahanBakuSection);
        const stokSection = document.getElementById(elements.containers.stokSection);

        if (productType === 'minuman') {
            // Untuk minuman: tampilkan resep, stok tetap muncul
            if (bahanBakuSection) bahanBakuSection.classList.remove('hidden');
            if (stokSection) stokSection.classList.remove('hidden');
            
            // Update deskripsi stok
            const minumanDesc = document.getElementById(elements.containers.stokMinumanDesc);
            const makananDesc = document.getElementById(elements.containers.stokMakananDesc);
            if (minumanDesc) minumanDesc.classList.remove('hidden');
            if (makananDesc) makananDesc.classList.add('hidden');
        } else {
            // Untuk makanan: sembunyikan resep, stok tetap muncul
            if (bahanBakuSection) bahanBakuSection.classList.add('hidden');
            if (stokSection) stokSection.classList.remove('hidden');
            
            // Update deskripsi stok
            const minumanDesc = document.getElementById(elements.containers.stokMinumanDesc);
            const makananDesc = document.getElementById(elements.containers.stokMakananDesc);
            if (minumanDesc) minumanDesc.classList.add('hidden');
            if (makananDesc) makananDesc.classList.remove('hidden');
        }
    };

    // Handle product type change for edit modal
    const handleEditProductTypeChange = (e) => {
        const productType = e.target.value;
        const bahanBakuSection = document.getElementById(elements.containers.editBahanBakuSection);
        const stokSection = document.getElementById(elements.containers.editStokSection);
        const stokInput = document.getElementById("editStok");
        const stokMinInput = document.getElementById("editStokMinimum");
        const stokDeskripsi = document.getElementById("editStokDeskripsi");

        if (productType === 'minuman') {
            // Untuk minuman: tampilkan resep, stok tetap muncul
            if (bahanBakuSection) bahanBakuSection.classList.remove('hidden');
            if (stokSection) stokSection.classList.remove('hidden');
            
            // Nonaktifkan input stok untuk minuman
            if (stokInput) stokInput.disabled = true;
            if (stokMinInput) stokMinInput.disabled = true;
            
            // Tampilkan info khusus minuman jika element ada
            const stokMinumanInfo = document.getElementById("editStokMinumanInfo");
            if (stokMinumanInfo) stokMinumanInfo.classList.remove("hidden");
            
            // Update deskripsi
            const minumanDesc = document.getElementById(elements.containers.editStokMinumanDesc);
            const makananDesc = document.getElementById(elements.containers.editStokMakananDesc);
            if (minumanDesc) minumanDesc.classList.remove('hidden');
            if (makananDesc) makananDesc.classList.add('hidden');
            
            // Update judul deskripsi
            if (stokDeskripsi) stokDeskripsi.textContent = "(Stok produk jadi - tidak bisa diubah)";
        } else {
            // Untuk makanan: sembunyikan resep, stok tetap muncul
            if (bahanBakuSection) bahanBakuSection.classList.add('hidden');
            if (stokSection) stokSection.classList.remove('hidden');
            
            // Aktifkan input stok untuk makanan
            if (stokInput) stokInput.disabled = false;
            if (stokMinInput) stokMinInput.disabled = false;
            
            // Sembunyikan info khusus minuman jika element ada
            const stokMinumanInfo = document.getElementById("editStokMinumanInfo");
            if (stokMinumanInfo) stokMinumanInfo.classList.add("hidden");
            
            // Update deskripsi
            const minumanDesc = document.getElementById(elements.containers.editStokMinumanDesc);
            const makananDesc = document.getElementById(elements.containers.editStokMakananDesc);
            if (minumanDesc) minumanDesc.classList.add('hidden');
            if (makananDesc) makananDesc.classList.remove('hidden');
            
            // Update judul deskripsi
            if (stokDeskripsi) stokDeskripsi.textContent = "(Stok produk makanan)";
        }
    };

    // Generate barcode handlers
    const generateBarcodeHandler = () => {
        const barcodeInput = document.getElementById('barcode');
        if (barcodeInput) barcodeInput.value = generateBarcode();
    };

    const generateBarcodeHandlerEdit = () => {
        const barcodeInput = document.getElementById('editBarcode');
        if (barcodeInput) barcodeInput.value = generateBarcode();
    };

    // Generate random barcode
    const generateBarcode = () => {
        return Math.floor(1000000000000 + Math.random() * 9000000000000).toString();
    };

    // Load initial data (products loaded separately after outlets preload)
    const loadInitialData = async () => {
        try {
            currentOutletId = getSelectedOutletId();
            await Promise.all([
                loadKategoriOptions(),
                loadOutletCheckboxes(),
                loadBahanBakuOptions(),
                loadSatuanProdukOptions()
            ]);
        } catch (error) {
            showAlert("error", `Gagal memuat data awal: ${error.message}`);
        }
    };

    // Load satuan produk options
    const loadSatuanProdukOptions = () => {
        const satuanOptions = [
            { value: "pcs", label: "Pcs" },
            { value: "unit", label: "Unit" },
            { value: "botol", label: "Botol" },
            { value: "cup", label: "Cup" },
            { value: "gelas", label: "Gelas" },
            { value: "pack", label: "Pack" },
            { value: "box", label: "Box" },
            { value: "bungkus", label: "Bungkus" },
        ];

        // For create modal
        const selectSatuan = document.getElementById(elements.inputs.satuanProduk);
        if (selectSatuan) {
            selectSatuan.innerHTML = '<option value="">Pilih Satuan</option>';
            satuanOptions.forEach(option => {
                const opt = document.createElement("option");
                opt.value = option.value;
                opt.textContent = option.label;
                selectSatuan.appendChild(opt);
            });
        }

        // For edit modal
        const selectEditSatuan = document.getElementById(elements.inputs.editSatuanProduk);
        if (selectEditSatuan) {
            selectEditSatuan.innerHTML = '<option value="">Pilih Satuan</option>';
            satuanOptions.forEach(option => {
                const opt = document.createElement("option");
                opt.value = option.value;
                opt.textContent = option.label;
                selectEditSatuan.appendChild(opt);
            });
        }
    };

    // Load bahan baku options from RawMaterial model
    const loadBahanBakuOptions = async () => {
        try {
            const response = await fetch('/api/raw-material?per_page=1000');
            if (!response.ok) throw new Error('Gagal memuat bahan baku');

            // API returns paginated response: { data: { data: [...], total: N, ... } }
            const { data: paginator } = await response.json();
            const rawMaterials = Array.isArray(paginator) ? paginator : (paginator?.data ?? []);
            bahanBakuList = rawMaterials;

            // For create modal
            const selectBahan = document.getElementById(elements.inputs.bahanBaku);
            if (selectBahan) {
                selectBahan.innerHTML = '<option value="">Pilih Bahan Baku</option>';
                rawMaterials.forEach(material => {
                    const option = document.createElement('option');
                    option.value = material.id;
                    option.textContent = material.name;
                    option.setAttribute('data-unit', material.unit);
                    selectBahan.appendChild(option);
                });
            }

            // For edit modal
            const selectEditBahan = document.getElementById(elements.inputs.editBahanBaku);
            if (selectEditBahan) {
                selectEditBahan.innerHTML = '<option value="">Pilih Bahan Baku</option>';
                rawMaterials.forEach(material => {
                    const option = document.createElement('option');
                    option.value = material.id;
                    option.textContent = material.name;
                    option.setAttribute('data-unit', material.unit);
                    selectEditBahan.appendChild(option);
                });
            }

            // Setup unit selection based on selected ingredient for create modal
            selectBahan?.addEventListener('change', (e) => {
                const selectedId = e.target.value;
                const selectedMaterial = rawMaterials.find(mat => mat.id == selectedId);
                const satuanSelect = document.getElementById(elements.inputs.satuanBahan);
                
                if (satuanSelect && selectedMaterial) {
                    satuanSelect.innerHTML = `<option value="${selectedMaterial.unit}">${selectedMaterial.unit}</option>`;
                }
            });

            // Setup unit selection based on selected ingredient for edit modal
            selectEditBahan?.addEventListener('change', (e) => {
                const selectedId = e.target.value;
                const selectedMaterial = rawMaterials.find(mat => mat.id == selectedId);
                const satuanSelect = document.getElementById(elements.inputs.editSatuanBahan);
                
                if (satuanSelect && selectedMaterial) {
                    satuanSelect.innerHTML = `<option value="${selectedMaterial.unit}">${selectedMaterial.unit}</option>`;
                }
            });

        } catch (error) {
            console.error('Error loading bahan baku:', error);
            showAlert('error', 'Gagal memuat daftar bahan baku');
        }
    };

    // Add bahan baku to list for create modal
    const tambahBahanBaku = () => {
        const bahanSelect = document.getElementById(elements.inputs.bahanBaku);
        const jumlahInput = document.getElementById(elements.inputs.jumlahBahan);
        const satuanSelect = document.getElementById(elements.inputs.satuanBahan);

        const bahanId = bahanSelect.value;
        const jumlah = parseFloat(jumlahInput.value);
        const satuan = satuanSelect.value;

        if (!bahanId || !jumlah || jumlah <= 0) {
            showAlert('error', 'Pilih bahan baku dan isi jumlah yang valid');
            return;
        }

        const selectedBahan = bahanBakuList.find(b => b.id == bahanId);
        if (!selectedBahan) {
            showAlert('error', 'Bahan baku tidak ditemukan');
            return;
        }

        // Check if already added
        if (selectedBahanBaku.find(item => item.ingredient_id == bahanId)) {
            showAlert('error', 'Bahan baku sudah ditambahkan');
            return;
        }

        // Add to list
        selectedBahanBaku.push({
            ingredient_id: parseInt(bahanId),
            ingredient_name: selectedBahan.name,
            quantity: jumlah,
            unit: satuan
        });

        renderDaftarBahanBaku();

        // Reset form
        if (bahanSelect) bahanSelect.value = '';
        if (jumlahInput) jumlahInput.value = '';
        if (satuanSelect) satuanSelect.innerHTML = '<option value="">Pilih Satuan</option>';
    };

    // Add bahan baku to list for edit modal
    const editTambahBahanBaku = () => {
        const bahanSelect = document.getElementById(elements.inputs.editBahanBaku);
        const jumlahInput = document.getElementById(elements.inputs.editJumlahBahan);
        const satuanSelect = document.getElementById(elements.inputs.editSatuanBahan);

        const bahanId = bahanSelect.value;
        const jumlah = parseFloat(jumlahInput.value);
        const satuan = satuanSelect.value;

        if (!bahanId || !jumlah || jumlah <= 0) {
            showAlert('error', 'Pilih bahan baku dan isi jumlah yang valid');
            return;
        }

        const selectedBahan = bahanBakuList.find(b => b.id == bahanId);
        if (!selectedBahan) {
            showAlert('error', 'Bahan baku tidak ditemukan');
            return;
        }

        // Check if already added
        if (editSelectedBahanBaku.find(item => item.ingredient_id == bahanId)) {
            showAlert('error', 'Bahan baku sudah ditambahkan');
            return;
        }

        // Add to list
        editSelectedBahanBaku.push({
            ingredient_id: parseInt(bahanId),
            ingredient_name: selectedBahan.name,
            quantity: jumlah,
            unit: satuan
        });

        renderEditDaftarBahanBaku();

        // Reset form
        if (bahanSelect) bahanSelect.value = '';
        if (jumlahInput) jumlahInput.value = '';
        if (satuanSelect) satuanSelect.innerHTML = '<option value="">Pilih Satuan</option>';
    };

    // Render daftar bahan baku for create modal
    const renderDaftarBahanBaku = () => {
        const container = document.getElementById(elements.containers.daftarBahanBaku);
        if (!container) return;

        if (selectedBahanBaku.length === 0) {
            container.innerHTML = '<p class="text-gray-500 text-sm italic text-center py-4">Belum ada bahan baku yang ditambahkan</p>';
            return;
        }

        container.innerHTML = selectedBahanBaku.map((bahan, index) => `
            <div class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg mb-2">
                <div class="flex-1">
                    <div class="font-medium text-gray-800">${bahan.ingredient_name}</div>
                    <div class="text-sm text-gray-600">${bahan.quantity} ${bahan.unit}</div>
                </div>
                <button type="button" onclick="ProductManager.hapusBahanBaku(${index})" 
                        class="p-1 text-red-600 hover:text-red-800">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        `).join('');

        initLucideIcons();
    };

    // Render daftar bahan baku for edit modal
    const renderEditDaftarBahanBaku = () => {
        const container = document.getElementById(elements.containers.editDaftarBahanBaku);
        if (!container) return;

        if (editSelectedBahanBaku.length === 0) {
            container.innerHTML = '<p class="text-gray-500 text-sm italic text-center py-4">Belum ada bahan baku yang ditambahkan</p>';
            return;
        }

        container.innerHTML = editSelectedBahanBaku.map((bahan, index) => `
            <div class="flex items-center justify-between p-3 bg-white border border-gray-200 rounded-lg mb-2">
                <div class="flex-1">
                    <div class="font-medium text-gray-800">${bahan.ingredient_name}</div>
                    <div class="text-sm text-gray-600">${bahan.quantity} ${bahan.unit}</div>
                </div>
                <button type="button" onclick="ProductManager.hapusEditBahanBaku(${index})" 
                        class="p-1 text-red-600 hover:text-red-800">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        `).join('');

        initLucideIcons();
    };

    // Remove bahan baku from list for create modal
    const hapusBahanBaku = (index) => {
        selectedBahanBaku.splice(index, 1);
        renderDaftarBahanBaku();
    };

    // Remove bahan baku from list for edit modal
    const hapusEditBahanBaku = (index) => {
        editSelectedBahanBaku.splice(index, 1);
        renderEditDaftarBahanBaku();
    };

    // Clear bahan baku list for create modal
    const clearBahanBaku = () => {
        selectedBahanBaku = [];
        renderDaftarBahanBaku();
    };

    // Clear bahan baku list for edit modal
    const clearEditBahanBaku = () => {
        editSelectedBahanBaku = [];
        renderEditDaftarBahanBaku();
    };

    // ── Loading state helpers ─────────────────────────────────────────────────
    const showTableLoading = () => {
        document.getElementById('tableLoadingOverlay')?.classList.remove('hidden');
        document.getElementById('productPagination')?.classList.add('is-loading');
        const search = document.getElementById(elements.inputs.search);
        if (search) search.disabled = true;
        document.getElementById('searchSpinner')?.classList.remove('hidden');
    };

    const hideTableLoading = () => {
        document.getElementById('tableLoadingOverlay')?.classList.add('hidden');
        document.getElementById('productPagination')?.classList.remove('is-loading');
        const search = document.getElementById(elements.inputs.search);
        if (search) search.disabled = false;
        document.getElementById('searchSpinner')?.classList.add('hidden');
    };

    // Load products from API — paginated, with optional server-side search
    async function loadProducts(outletId = currentOutletId) {
        showTableLoading();
        try {
            currentOutletId = outletId;
            currentOutletName = await getOutletName(outletId);

            const params = new URLSearchParams({ page: currentPage, per_page: currentPerPage });
            if (currentSearch) params.set('search', currentSearch);

            const response = await fetch(`/api/products/outlet/${outletId}?${params}`);
            const responseData = await response.json();

            // responseData.data is the Laravel paginator object
            const paginator    = responseData?.data || {};
            allProducts        = paginator.data     || [];
            paginationMeta     = {
                current_page: paginator.current_page || 1,
                per_page:     paginator.per_page     || currentPerPage,
                total:        paginator.total        || 0,
                last_page:    paginator.last_page    || 1,
            };

            renderProducts(allProducts);
            renderPagination();
            updateOutletDisplay();

            localStorage.setItem('selectedOutletId', outletId);
            localStorage.setItem('currentOutletName', currentOutletName);

        } catch (error) {
            console.error("Error loading products:", error);
            showAlert("error", "Gagal memuat data produk");
        } finally {
            hideTableLoading();
        }
    }

    // Render products to table — accepts plain array from paginated allProducts
    const renderProducts = (products) => {
        const tbody = document.getElementById(elements.containers.tableBody);
        if (!tbody) return;

        tbody.innerHTML = "";

        if (!Array.isArray(products) || products.length === 0) {
            tbody.innerHTML = `
                <tr class="border-b">
                    <td colspan="9" class="py-4 text-center text-gray-500">
                        Tidak ada data produk
                    </td>
                </tr>
            `;
            return;
        }

        products.forEach((product, index) => {
            const rowNumber = (paginationMeta.current_page - 1) * paginationMeta.per_page + index + 1;
            const quantity  = product.quantity  ?? 0;
            const min_stock = product.min_stock ?? 0;
            const unit      = product.unit || "pcs";

            const row = document.createElement("tr");
            row.className = "border-b hover:bg-gray-50";
            row.innerHTML = `
                <td class="py-3 px-4">${rowNumber}</td>
                <td class="py-3 px-4 flex items-center space-x-3">
                    <img src="${product.image_url || "/images/cup.png"}" 
                        alt="${product.name}" 
                        class="w-10 h-10 bg-gray-100 rounded object-cover" />
                    <div>
                        <p class="font-medium">${product.name || "-"}</p>
                        ${product.description ? `<p class="text-sm text-gray-500">${product.description}</p>` : ''}
                    </div>
                </td>
                <td class="py-3 px-4">
                    ${product.barcode ? 
                        `<svg class="barcode" 
                            jsbarcode-format="CODE128"
                            jsbarcode-value="${product.barcode}"
                            jsbarcode-width="1.5"
                            jsbarcode-height="30"
                            jsbarcode-fontSize="8"
                            jsbarcode-displayValue="true"></svg>` 
                        : '-'}
                </td>
                <td class="py-3 px-4">${product.sku || "-"}</td>
                <td class="py-3 px-4">
                    <span class="inline-block px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs">
                        ${product.category?.name || "Tanpa Kategori"}
                    </span>
                </td>
                <td class="py-3 px-4">Rp ${formatNumber(product.price || 0)}</td>
                <td class="py-3 px-4">
                    <div class="flex flex-col">
                        <span class="font-medium">${quantity} ${unit}</span>
                        <div class="text-xs text-gray-500">
                            <span>Min: ${min_stock} ${unit}</span>
                        </div>
                    </div>
                </td>
                <td class="py-3 px-4">
                    <span class="px-2.5 py-1 text-xs font-medium rounded-full ${
                        product.is_active
                            ? "bg-green-100 text-green-800"
                            : "bg-gray-100 text-gray-800"
                    }">
                        ${product.is_active ? "Aktif" : "Nonaktif"}
                    </span>
                </td>
                <td class="py-3 px-4 relative">
                    <div class="relative inline-block">
                        <button onclick="ProductManager.toggleDropdown(this)" 
                                class="p-2 hover:bg-gray-100 rounded-lg">
                            <i data-lucide="more-vertical" class="w-5 h-5 text-gray-500"></i>
                        </button>
                        <div class="dropdown-menu hidden absolute right-0 z-20 mt-1 w-40 bg-white border border-gray-200 rounded-lg shadow-xl text-sm">
                            <button onclick="ProductManager.openEditModal(${product.id})" 
                                    class="flex items-center w-full px-3 py-2 hover:bg-gray-100 text-left rounded-t-lg">
                                <i data-lucide="edit" class="w-4 h-4 mr-2 text-gray-500"></i> Edit
                            </button>
                            <button onclick="BarcodePrinter.print('${product.barcode || ''}', '${product.name || ''}')" 
                                class="flex items-center w-full px-3 py-2 hover:bg-gray-100 text-left">
                                <i data-lucide="barcode" class="w-4 h-4 mr-2 text-gray-500"></i> Cetak Barcode
                            </button>
                            <button onclick="ProductManager.hapusProduk(${product.id})" 
                                    class="flex items-center w-full px-3 py-2 hover:bg-gray-100 text-left text-red-600 rounded-b-lg">
                                <i data-lucide="trash-2" class="w-4 h-4 mr-2"></i> Hapus
                            </button>
                        </div>
                    </div>
                </td>
            `;
            tbody.appendChild(row);
        });
        
        JsBarcode(".barcode").init();
        if (window.lucide) window.lucide.createIcons();
    };

    // Build page-number buttons with ellipsis for large ranges
    const generatePageButtons = (current, last) => {
        if (last <= 1) return '';
        const pages = new Set([1, last]);
        for (let i = Math.max(1, current - 2); i <= Math.min(last, current + 2); i++) pages.add(i);
        const sorted = [...pages].sort((a, b) => a - b);
        let html = '';
        let prev = null;
        for (const page of sorted) {
            if (prev !== null && page - prev > 1) {
                html += '<span class="px-2 text-gray-400 select-none">…</span>';
            }
            const active = page === current
                ? 'bg-orange-500 text-white border-orange-500 font-medium'
                : 'hover:bg-gray-100 text-gray-700';
            html += `<button class="page-num-btn px-3 py-1.5 text-sm border rounded-lg transition-colors ${active}" data-page="${page}">${page}</button>`;
            prev = page;
        }
        return html;
    };

    // Render pagination controls — uses #productPagination placeholder dari blade
    const renderPagination = () => {
        // Cari container yang sudah ada di blade; jika tidak ada, buat di luar scroll wrapper
        let container = document.getElementById('productPagination');
        if (!container) {
            const productCard = document.getElementById('productCard');
            if (!productCard) return;
            container = document.createElement('div');
            container.id = 'productPagination';
            productCard.appendChild(container);
        }

        const { current_page: cp, per_page: pp, total, last_page: lp } = paginationMeta;
        const from = total === 0 ? 0 : (cp - 1) * pp + 1;
        const to   = Math.min(cp * pp, total);

        // Saat total 0, tampilkan pesan ringkas tanpa nav halaman
        if (total === 0) {
            container.className = 'px-4 py-3 border-t border-gray-100 rounded-b-xl bg-gray-50/60 text-sm text-gray-500 text-center';
            container.innerHTML = currentSearch
                ? `Tidak ada produk yang cocok dengan pencarian "<strong>${currentSearch}</strong>".`
                : 'Belum ada produk pada outlet ini.';
            return;
        }

        container.className = [
            'flex flex-wrap items-center justify-between gap-y-2 gap-x-3',
            'px-4 py-3 border-t border-gray-100 rounded-b-xl bg-gray-50/60 text-sm',
        ].join(' ');

        container.innerHTML = `
            <div class="flex items-center gap-2 text-gray-600 whitespace-nowrap">
                <span class="text-xs">Tampilkan</span>
                <select id="perPageSelect"
                        class="border border-gray-200 rounded-lg px-2 py-1 text-xs bg-white
                               focus:outline-none focus:ring-2 focus:ring-orange-200 focus:border-orange-400
                               shadow-sm cursor-pointer">
                    ${[10, 25, 50, 100].map(n =>
                        `<option value="${n}"${n == pp ? ' selected' : ''}>${n}</option>`
                    ).join('')}
                </select>
                <span class="text-xs">/ halaman</span>
            </div>

            <p class="text-xs text-gray-500 tabular-nums">
                ${from}–${to} dari <strong class="text-gray-700">${total}</strong> produk
                ${currentSearch ? `&mdash; pencarian "<em>${currentSearch}</em>"` : ''}
            </p>

            <div class="flex items-center gap-1">
                <button id="prevPageBtn"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-gray-200 rounded-lg
                               text-xs font-medium transition-colors
                               ${cp <= 1
                                    ? 'bg-gray-50 text-gray-300 cursor-not-allowed'
                                    : 'bg-white text-gray-600 hover:bg-gray-100 hover:border-gray-300 cursor-pointer'}"
                        ${cp <= 1 ? 'disabled' : ''}>
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                    </svg>
                    Prev
                </button>

                <div class="flex items-center gap-0.5">
                    ${generatePageButtons(cp, lp)}
                </div>

                <button id="nextPageBtn"
                        class="inline-flex items-center gap-1 px-2.5 py-1.5 border border-gray-200 rounded-lg
                               text-xs font-medium transition-colors
                               ${cp >= lp
                                    ? 'bg-gray-50 text-gray-300 cursor-not-allowed'
                                    : 'bg-white text-gray-600 hover:bg-gray-100 hover:border-gray-300 cursor-pointer'}"
                        ${cp >= lp ? 'disabled' : ''}>
                    Next
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                    </svg>
                </button>
            </div>
        `;

        // Event: per-page dropdown
        document.getElementById('perPageSelect')?.addEventListener('change', (e) => {
            currentPerPage = parseInt(e.target.value);
            currentPage = 1;
            loadProducts(currentOutletId);
        });

        // Event: Prev
        document.getElementById('prevPageBtn')?.addEventListener('click', () => {
            if (currentPage > 1) { currentPage--; loadProducts(currentOutletId); }
        });

        // Event: Next
        document.getElementById('nextPageBtn')?.addEventListener('click', () => {
            if (currentPage < lp) { currentPage++; loadProducts(currentOutletId); }
        });

        // Event: page number buttons
        document.querySelectorAll('.page-num-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                const p = parseInt(btn.dataset.page);
                if (p !== currentPage) { currentPage = p; loadProducts(currentOutletId); }
            });
        });
    };

    // Add new product
    const tambahProduk = async () => {
        const btnSimpan = document.getElementById(elements.buttons.save);
        const originalText = btnSimpan.innerHTML;
        const form = document.getElementById(elements.forms.add);

        try {
            btnSimpan.disabled = true;
            btnSimpan.innerHTML = '<i data-lucide="loader-circle" class="animate-spin mr-2"></i> Menyimpan...';
            if (window.lucide) window.lucide.createIcons();

            const formData = new FormData(form);
            
            // Set default values
            !formData.get("barcode") && formData.set("barcode", generateBarcode());
            !formData.get("sku") && formData.set("sku", `SKU-${Date.now()}`);
            
            const productType = formData.get("product_type");
            
            // VALIDASI: Semua produk harus punya stok, min_stock, dan satuan
            const stock = formData.get("stock") || "0";
            const minStock = formData.get("min_stock") || "0";
            const unit = formData.get("unit") || "pcs";
            
            if (!unit) {
                showAlert("error", "Satuan produk harus diisi");
                return;
            }
            
            // Untuk SEMUA produk: set stok dan satuan
            formData.set("quantity", stock);
            formData.set("min_stock", minStock);
            formData.set("unit", unit);

            // Hanya minuman yang butuh validasi resep
            if (productType === 'minuman') {
                // Validasi: minuman harus punya minimal 1 bahan baku
                if (selectedBahanBaku.length === 0) {
                    showAlert("error", "Produk minuman harus memiliki minimal 1 bahan baku dalam resep");
                    return;
                }
                
                // Add recipes data hanya untuk minuman
                selectedBahanBaku.forEach((bahan, index) => {
                    formData.append(`recipes[${index}][raw_material_id]`, bahan.ingredient_id);
                    formData.append(`recipes[${index}][quantity]`, bahan.quantity);
                });
            }

            formData.append("outlet_id", currentOutletId.toString());

            const response = await fetch("/api/products", {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    "Authorization": `Bearer ${localStorage.getItem("token")}`
                }
            });

            const data = await response.json();

            if (!response.ok) {
                let errorMessage = "Terjadi kesalahan";

                if (typeof data.message === 'string') {
                    errorMessage = data.message;
                } else if (typeof data.error === 'string') {
                    errorMessage = data.error;
                } else if (data.message && typeof data.message === 'object') {
                    const fieldLabels = {
                        name: "Nama Produk",
                        price: "Harga",
                        category_id: "Kategori",
                        outlet_ids: "Outlet",
                        barcode: "Barcode",
                        sku: "SKU",
                        quantity: "Jumlah",
                        min_stock: "Stok Minimal",
                        unit: "Satuan"
                    };

                    const translateError = (msg) => {
                        if (msg.includes("required")) return "wajib diisi.";
                        if (msg.includes("already been taken")) return "sudah digunakan.";
                        if (msg.includes("must be a number")) return "harus berupa angka.";
                        return msg;
                    };

                    const messages = Object.entries(data.message).map(([field, errors]) => {
                        const label = fieldLabels[field] || field;
                        const translatedErrors = errors.map(translateError).join(", ");
                        return `${label}: ${translatedErrors}`;
                    });

                    errorMessage = messages.join("<br>");
                } else if (data.errors) {
                    errorMessage = Object.values(data.errors).flat().join(', ');
                }

                throw new Error(errorMessage);
            }

            showAlert("success", data.message || "Produk berhasil ditambahkan");
            closeModal("modalTambahProduk");
            loadProducts();
            form.reset();
            clearBahanBaku();
            
            const preview = document.getElementById("gambarPreview");
            preview && (preview.src = "") && preview.classList.add("hidden");

        } catch (error) {
            console.error("Error:", error);
            
            let userMessage = "Terjadi kesalahan saat menyimpan produk";
            
            if (error instanceof TypeError) {
                userMessage = "Gagal terhubung ke server";
            } else if (error instanceof Error) {
                userMessage = error.message;
            }
            
            showAlert("error", userMessage);
            
        } finally {
            btnSimpan.disabled = false;
            btnSimpan.innerHTML = originalText;
            window.lucide?.createIcons();
        }
    };

    // Open edit modal with product data
    const openEditModal = async (productId) => {
        const btnEdit = document.querySelector(
            `[onclick="ProductManager.openEditModal(${productId})"]`
        );
        const originalText = btnEdit?.innerHTML;

        try {
            if (btnEdit) {
                btnEdit.disabled = true;
                btnEdit.innerHTML = '<i data-lucide="loader-circle" class="animate-spin w-4 h-4"></i>';
                if (window.lucide) window.lucide.createIcons();
            }

            const token = localStorage.getItem("token");
            if (!token) throw new Error("Token tidak ditemukan");

            const productDetailResponse = await fetch(`/api/products/${productId}/detail`, {
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: "application/json",
                },
            });
            
            if (!productDetailResponse.ok) {
                throw new Error(`Failed to fetch product detail: ${productDetailResponse.status}`);
            }

            const productDetailData = await productDetailResponse.json();
            const product = productDetailData.data;

            if (!product) throw new Error("Produk tidak ditemukan");

            let quantity = 0;
            let min_stock = 0;
            let unit = product.unit || "pcs";

            if (Array.isArray(product.outlets) && product.outlets.length > 0) {
                const currentOutletData = product.outlets.find(
                    outlet => outlet.id == currentOutletId
                );
                
                if (currentOutletData && currentOutletData.pivot) {
                    quantity = currentOutletData.pivot.quantity || 0;
                    min_stock = currentOutletData.pivot.min_stock || 0;
                } else {
                    const firstOutlet = product.outlets[0];
                    if (firstOutlet && firstOutlet.pivot) {
                        quantity = firstOutlet.pivot.quantity || 0;
                        min_stock = firstOutlet.pivot.min_stock || 0;
                    }
                }
            } else if (product.inventory) {
                quantity = product.inventory.quantity || 0;
                min_stock = product.inventory.min_stock || 0;
            } else if (product.quantity !== undefined) {
                quantity = product.quantity;
                min_stock = product.min_stock || 0;
            } else if (Array.isArray(product.inventories) && product.inventories.length > 0) {
                const mainInventory = product.inventories.find(
                    (inv) => inv.outlet_id == currentOutletId
                ) || product.inventories[0];
                quantity = mainInventory.quantity || 0;
                min_stock = mainInventory.min_stock || 0;
            }

            // Populate form fields
            document.getElementById("editProdukId").textContent = product.id;
            document.getElementById("editNama").value = product.name;
            document.getElementById('editBarcode').value = product.barcode || '';
            document.getElementById("editSku").value = product.sku || "";
            document.getElementById("editDeskripsi").value = product.description || "";
            document.getElementById("editHarga").value = product.price;
            document.getElementById("editStok").value = quantity;
            document.getElementById("editStokMinimum").value = min_stock;
            document.getElementById("editGambarCurrent").value = product.image || "";

            // Populate satuan produk (jika element ada)
            const satuanSelect = document.getElementById("editSatuanProduk");
            if (satuanSelect && unit) {
                satuanSelect.value = unit;
            }

            // Set product type and show/hide sections
            const productType = product.recipes && product.recipes.length > 0 ? 'minuman' : 'makanan';
            
            // Set radio button
            const radioButton = document.querySelector(`input[name="edit_product_type"][value="${productType}"]`);
            if (radioButton) {
                radioButton.checked = true;
                
                // Panggil handleEditProductTypeChange untuk update UI
                handleEditProductTypeChange({ 
                    target: radioButton 
                });
            }

            // Load recipes if product is minuman
            if (productType === 'minuman' && product.recipes) {
                editSelectedBahanBaku = product.recipes.map(recipe => ({
                    id:              recipe.id,
                    ingredient_id:   recipe.raw_material_id,
                    ingredient_name: recipe.raw_material?.name || 'Bahan Baku',
                    quantity:        parseFloat(recipe.quantity),
                    unit:            recipe.raw_material?.unit || '',
                }));
                renderEditDaftarBahanBaku();
            } else {
                clearEditBahanBaku();
            }

            await loadKategoriOptions();

            if (product.category && product.category.id) {
                const categorySelect = document.getElementById("editKategori");
                if (categorySelect && categorySelect.options.length > 0) {
                    categorySelect.value = product.category.id;
                }
            }

            document.getElementById("editStatus").value = product.is_active ? "1" : "0";

            const preview = document.getElementById("editGambarPreview");
            if (preview) {
                if (product.image_url) {
                    preview.src = product.image_url;
                    preview.classList.remove("hidden");
                } else {
                    preview.classList.add("hidden");
                }
            }

            let selectedOutletIds = [];
            if (product.outlet_ids && Array.isArray(product.outlet_ids)) {
                selectedOutletIds = product.outlet_ids.map(id => id.toString());
            }

            await loadOutletCheckboxesForEdit(selectedOutletIds);
            openModal("modalEditProduk");
            
        } catch (error) {
            console.error("Error in openEditModal:", error);
            showAlert("error", `Gagal memuat produk: ${error.message}`);

            if (error.message.includes("token") || error.message.includes("401")) {
                window.location.href = "/login";
            }
        } finally {
            if (btnEdit) {
                btnEdit.disabled = false;
                btnEdit.innerHTML = originalText;
                if (window.lucide) window.lucide.createIcons();
            }
        }
    };
    
    // Save product changes
    const simpanPerubahanProduk = async () => {
        const btnSimpan = document.getElementById("btnSimpanEdit");
        const originalText = btnSimpan.innerHTML;

        try {
            btnSimpan.disabled = true;
            btnSimpan.innerHTML = '<i data-lucide="loader-circle" class="animate-spin mr-2"></i> Menyimpan...';
            if (window.lucide) window.lucide.createIcons();

            const id = document.getElementById("editProdukId").textContent;
            const formData = new FormData();

            const namaProduk = document.getElementById("editNama").value.trim();
            const barcodeValue = document.getElementById('editBarcode').value.trim();
            if (!barcodeValue) {
                formData.append("barcode", generateBarcode());
            } else {
                formData.append("barcode", barcodeValue);
            }
            const harga = document.getElementById("editHarga").value.trim();
            const kategori = document.getElementById("editKategori").value.trim();
            const quantity = document.getElementById("editStok").value || 0;
            const minStock = document.getElementById("editStokMinimum").value || 0;
            const unit = document.getElementById("editSatuanProduk").value || "pcs";
            const productType = document.querySelector('input[name="edit_product_type"]:checked')?.value;

            if (!namaProduk) throw new Error("Nama produk harus diisi");
            if (!harga) throw new Error("Harga harus diisi");
            if (!kategori) throw new Error("Kategori harus dipilih");
            if (!productType) throw new Error("Tipe produk harus dipilih");
            if (!unit) throw new Error("Satuan produk harus dipilih");

            formData.append("_method", "POST");
            formData.append("name", namaProduk);
            formData.append("sku", document.getElementById("editSku").value.trim() || `SKU-${Date.now()}`);
            formData.append("description", document.getElementById("editDeskripsi").value);
            formData.append("price", harga);
            formData.append("category_id", kategori);
            formData.append("is_active", document.getElementById("editStatus").value);
            formData.append("outlet_id", currentOutletId.toString());
            
            // Untuk SEMUA produk: set stok, min_stock, dan satuan
            formData.append("quantity", quantity);
            formData.append("min_stock", minStock);
            formData.append("unit", unit);

            // Hanya minuman yang butuh validasi dan data resep
            if (productType === 'minuman') {
                // Validasi: minuman harus punya minimal 1 bahan baku
                if (editSelectedBahanBaku.length === 0) {
                    showAlert("error", "Produk minuman harus memiliki minimal 1 bahan baku dalam resep");
                    return;
                }
                
                // Add recipes data hanya untuk minuman (sertakan id agar backend tahu mana update vs baru)
                editSelectedBahanBaku.forEach((bahan, index) => {
                    if (bahan.id) formData.append(`recipes[${index}][id]`, bahan.id);
                    formData.append(`recipes[${index}][raw_material_id]`, bahan.ingredient_id);
                    formData.append(`recipes[${index}][quantity]`, bahan.quantity);
                });
            } else {
                // Untuk makanan, sinyal hapus semua resep
                formData.append("remove_recipes", "1");
            }

            const selectedOutlets = [];
            const outletCheckboxes = document.querySelectorAll(
                '#editOutletCheckboxes input[type="checkbox"]:checked'
            );

            if (outletCheckboxes && outletCheckboxes.length > 0) {
                outletCheckboxes.forEach((checkbox) => {
                    selectedOutlets.push(checkbox.value);
                });
            }

            if (selectedOutlets.length === 0) {
                selectedOutlets.push(currentOutletId.toString());
            }

            selectedOutlets.forEach((outletId) => {
                formData.append("outlet_ids[]", outletId);
            });

            const imageInput = document.getElementById("editGambar");
            if (imageInput.files[0]) {
                formData.append("image", imageInput.files[0]);
            }

            const response = await fetch(`/api/products/${id}`, {
                method: "POST",
                body: formData,
                headers: {
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                    Authorization: `Bearer ${localStorage.getItem("token")}`,
                },
            });

            const contentType = response.headers.get("content-type");
            let responseData;

            if (contentType && contentType.includes("application/json")) {
                responseData = await response.json();
            } else {
                const textData = await response.text();
                throw new Error(`Server returned invalid response: ${textData.substring(0, 100)}`);
            }

            if (!response.ok) {
                if (response.status === 422) {
                    let errorMessage = " ";
                    
                    if (responseData.message && typeof responseData.message === 'object') {
                        for (const [field, errors] of Object.entries(responseData.message)) {
                            if (field === 'sku') {
                                errorMessage += "\nSKU: Sudah digunakan.";
                            } else if (field === 'barcode') {
                                errorMessage += "\nBarcode: Sudah digunakan.";
                            } else if (field === 'unit') {
                                errorMessage += "\nSatuan: Harus diisi.";
                            } else if (Array.isArray(errors)) {
                                errorMessage += `\n${errors.join(", ")}`;
                            }
                        }
                    } else if (responseData.errors) {
                        for (const [field, errors] of Object.entries(responseData.errors)) {
                            if (field === 'sku') {
                                errorMessage += "\nSKU: sudah digunakan.";
                            } else if (field === 'barcode') {
                                errorMessage += "\nBarcode: sudah digunakan.";
                            } else if (field === 'unit') {
                                errorMessage += "\nSatuan: harus diisi.";
                            } else if (Array.isArray(errors)) {
                                errorMessage += `\n${errors.join(", ")}`;
                            }
                        }
                    } else {
                        errorMessage = responseData.message || "Validasi gagal";
                    }
                    
                    throw new Error(errorMessage);
                }
                throw new Error(responseData.message || "Gagal memperbarui produk");
            }

            showAlert("success", "Produk berhasil diperbarui");
            closeModal("modalEditProduk");
            loadProducts();
            clearEditBahanBaku();
        } catch (error) {
            showAlert("error", error.message || "Terjadi kesalahan");
        } finally {
            btnSimpan.disabled = false;
            btnSimpan.innerHTML = originalText;
            if (window.lucide) window.lucide.createIcons();
        }
    };

    // Load outlet checkboxes for edit modal
    const loadOutletCheckboxesForEdit = async (selectedOutletIds = []) => {
        try {
            const token = localStorage.getItem("token");
            const response = await fetch("/api/outlets", {
                headers: { Authorization: `Bearer ${token}`, Accept: "application/json" }
            });
            
            if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);
            
            const responseData = await response.json();
            const outlets = responseData.data || responseData;
            const container = document.getElementById("editOutletCheckboxes");

            if (!container) return;

            container.innerHTML = "";

            const selectedIds = Array.isArray(selectedOutletIds)
                ? selectedOutletIds.map((id) => id.toString())
                : [];

            outlets.forEach((outlet) => {
                const outletIdStr = outlet.id.toString();
                const isChecked = selectedIds.includes(outletIdStr);

                const div = document.createElement("div");
                div.className = "flex items-center gap-2 py-1";

                const checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.name = "outlet_ids[]";
                checkbox.value = outletIdStr;
                checkbox.id = `edit-outlet-${outletIdStr}`;
                checkbox.className = "w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500";
                checkbox.checked = isChecked;

                const label = document.createElement("label");
                label.htmlFor = `edit-outlet-${outletIdStr}`;
                label.className = "text-sm text-gray-700";
                label.textContent = outlet.name;

                div.appendChild(checkbox);
                div.appendChild(label);
                container.appendChild(div);
            });
            
        } catch (error) {
            const container = document.getElementById("editOutletCheckboxes");
            if (container) {
                container.innerHTML = `<div class="text-red-500 text-sm py-2">Gagal memuat daftar outlet: ${error.message}</div>`;
            }
        }
    };

    // Setup outlet change listener — cross-tab via storage event (no polling)
    const setupOutletChangeListener = () => {
        window.addEventListener('storage', (e) => {
            if (e.key === 'selectedOutletId' && e.newValue && e.newValue !== String(currentOutletId)) {
                currentPage = 1;
                currentSearch = '';
                const searchInput = document.getElementById(elements.inputs.search);
                if (searchInput) searchInput.value = '';
                loadProducts(parseInt(e.newValue));
            }
        });
    };

    // Get selected outlet ID
    const getSelectedOutletId = () => {
        const urlParams = new URLSearchParams(window.location.search);
        const outletIdFromUrl = urlParams.get("outlet_id");

        if (outletIdFromUrl && !isNaN(outletIdFromUrl)) {
            return parseInt(outletIdFromUrl);
        }

        const savedOutletId = localStorage.getItem("selectedOutletId");
        if (savedOutletId && !isNaN(savedOutletId)) {
            return parseInt(savedOutletId);
        }

        // Fallback to login-stored outlet_id (set by login.blade.php)
        const loginOutletId = localStorage.getItem("outlet_id");
        if (loginOutletId && !isNaN(loginOutletId)) {
            return parseInt(loginOutletId);
        }

        // Last resort: first outlet from preloaded cache
        if (window.outletCache) {
            const firstId = Object.keys(window.outletCache)[0];
            if (firstId) return parseInt(firstId);
        }

        return 1;
    };

    // Update outlet display
    const updateOutletDisplay = () => {
        const outletTitle = document.getElementById('currentOutletName');
        const outletDesc = document.getElementById('outletNamePlaceholder');
        
        if (outletTitle) outletTitle.textContent = currentOutletName;
        if (outletDesc) outletDesc.textContent = currentOutletName;
    };

    // Get outlet name
    const getOutletName = async (outletId) => {
        if (window.outletCache && window.outletCache[outletId]) {
            return window.outletCache[outletId];
        }

        try {
            const response = await fetch(`/api/outlets/${outletId}`);
            const data = await response.json();

            if (!window.outletCache) window.outletCache = {};
            window.outletCache[outletId] = data.data?.name || data.name || `Outlet ${outletId}`;

            return window.outletCache[outletId];
        } catch (error) {
            console.error("Error fetching outlet:", error);
            return `Outlet ${outletId}`;
        }
    };

    // Load product data
    const loadProductData = async (outletId) => {
        try {
            outletId = outletId || getSelectedOutletId();
            if (!outletId || isNaN(outletId)) {
                outletId = 1;
            }

            const outletDropdown = document.getElementById("outletDropdown");
            if (outletDropdown) outletDropdown.classList.add("hidden");

            const outletName = await getOutletName(outletId);
            updateOutletDisplay(outletId, outletName);

            await loadProducts(outletId);

            localStorage.setItem("selectedOutletId", outletId);
            currentOutletId = outletId;
        } catch (error) {
            console.error("Error loading product data:", error);
            showAlert("error", "Gagal memuat data produk");
        }
    };

    // Connect outlet selection to products — resets pagination & search on outlet change
    const connectOutletSelectionToProducts = () => {
        const outletListContainer = document.getElementById("outletListContainer");
        if (outletListContainer) {
            outletListContainer.addEventListener("click", () => {
                setTimeout(() => {
                    const newOutletId = getSelectedOutletId();
                    if (newOutletId != currentOutletId) {
                        currentPage = 1;
                        currentSearch = '';
                        const searchInput = document.getElementById(elements.inputs.search);
                        if (searchInput) searchInput.value = '';
                        loadProducts(newOutletId);
                    }
                }, 100);
            });
        }
    };

    // Preload outlets
    const preloadOutlets = async () => {
        try {
            const response = await fetch("/api/outlets");
            const { data: outlets } = await response.json();

            window.outletCache = {};
            outlets.forEach((outlet) => {
                window.outletCache[outlet.id] = outlet.name;
            });
        } catch (error) {
            console.error("Failed to preload outlets:", error);
        }
    };

    // Setup modals
    const setupModals = () => {
        elements.modals.forEach((modalId) => {
            const modal = document.getElementById(modalId);
            if (!modal) return;

            modal.addEventListener("click", (e) => {
                if (e.target === modal) closeModal(modalId);
            });

            const modalContent = modal.querySelector("div[onclick]");
            if (modalContent) {
                modalContent.addEventListener("click", (e) => e.stopPropagation());
            }
        });
    };

    // Create auth interceptor
    const createAuthInterceptor = () => {
        const originalFetch = window.fetch;

        window.fetch = async (resource, options = {}) => {
            const token = localStorage.getItem("token");
            if (token) {
                options.headers = options.headers || {};
                options.headers.Authorization = `Bearer ${token}`;
                options.headers.Accept = "application/json";

                if (!options.headers["Content-Type"] && !(options.body instanceof FormData)) {
                    options.headers["Content-Type"] = "application/json";
                }

                options.headers["X-CSRF-TOKEN"] = document.querySelector('meta[name="csrf-token"]').content;
            }

            const response = await originalFetch(resource, options);

            if (options.headers?.Accept === "application/json") {
                const contentType = response.headers.get("content-type");
                if (contentType && contentType.includes("application/json")) {
                    return response;
                } else if (response.status !== 204) {
                    return new Response(
                        JSON.stringify({ message: "Server did not return valid JSON response" }),
                        { status: 500, headers: { "Content-Type": "application/json" } }
                    );
                }
            }

            return response;
        };
    };

    // Setup image preview
    const setupImagePreview = (inputId, previewId) => {
        document.getElementById(inputId)?.addEventListener("change", (e) => {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = (e) => {
                    const preview = document.getElementById(previewId);
                    if (preview) {
                        preview.src = e.target.result;
                        preview.classList.remove("hidden");
                    }
                };
                reader.readAsDataURL(file);
            }
        });
    };

    // Initialize Lucide icons
    const initLucideIcons = () => {
        if (window.lucide) window.lucide.createIcons();
    };

    // Show alert
    const showAlert = (type, message) => {
        const alertContainer = document.getElementById(elements.containers.alert);
        const alertId = `alert-${Date.now()}`;

        const alertConfig = {
            success: { bgColor: "bg-green-50", borderColor: "border-green-200", textColor: "text-green-800", icon: "check-circle", iconColor: "text-green-500" },
            error: { bgColor: "bg-red-50", borderColor: "border-red-200", textColor: "text-red-800", icon: "alert-circle", iconColor: "text-red-500" },
        };

        const config = alertConfig[type] || alertConfig.success;

        const alertElement = document.createElement("div");
        alertElement.id = alertId;
        alertElement.className = `p-4 border rounded-lg shadow-sm ${config.bgColor} ${config.borderColor} ${config.textColor} flex items-start gap-3 animate-fade-in-up`;
        alertElement.innerHTML = `
            <i data-lucide="${config.icon}" class="w-5 h-5 mt-0.5 ${config.iconColor}"></i>
            <div class="flex-1">
                <p class="text-sm font-medium">${message}</p>
            </div>
            <button onclick="ProductManager.closeAlert('${alertId}')" class="p-1 rounded-full hover:bg-gray-100">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        `;

        alertContainer.prepend(alertElement);
        initLucideIcons();

        setTimeout(() => closeAlert(alertId), 5000);
    };

    // Close alert
    const closeAlert = (id) => {
        const alert = document.getElementById(id);
        if (alert) {
            alert.classList.add("animate-fade-out");
            setTimeout(() => alert.remove(), 300);
        }
    };

    // Open modal
    const openModal = (modalId) => {
        document.querySelectorAll('[id^="modal"]').forEach((modal) => {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
        });

        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.remove("hidden");
            modal.classList.add("flex");
            document.body.style.overflow = "hidden";
        }
    };

    // Close modal
    const closeModal = (modalId) => {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add("hidden");
            modal.classList.remove("flex");
            document.body.style.overflow = "";
            
            // Reset kondisi jika modal edit ditutup
            if (modalId === "modalEditProduk") {
                const stokInput = document.getElementById("editStok");
                const stokMinInput = document.getElementById("editStokMinimum");
                if (stokInput) stokInput.disabled = false;
                if (stokMinInput) stokMinInput.disabled = false;
                
                // Reset deskripsi
                const stokDeskripsi = document.getElementById("editStokDeskripsi");
                if (stokDeskripsi) stokDeskripsi.textContent = "(Stok produk jadi)";
                
                // Clear bahan baku edit
                clearEditBahanBaku();
            }
        }
    };

    // Toggle dropdown
    const toggleDropdown = (button) => {
        const menu = button.nextElementSibling;
    
        document.querySelectorAll(".dropdown-menu").forEach((m) => {
            if (m !== menu) {
                m.classList.add("hidden");
                m.classList.remove("dropdown-up", "dropdown-down");
            }
        });
    
        menu.classList.toggle("hidden");
        menu.classList.remove("dropdown-up", "dropdown-down");
    
        const menuRect = menu.getBoundingClientRect();
        const buttonRect = button.getBoundingClientRect();
        const spaceBelow = window.innerHeight - buttonRect.bottom;
        const spaceAbove = buttonRect.top;
    
        if (spaceBelow < menuRect.height && spaceAbove > menuRect.height) {
            menu.classList.add("dropdown-up");
            menu.style.bottom = "100%";
            menu.style.marginBottom = "0.25rem";
            menu.style.top = "auto";
            menu.style.marginTop = "0";
        } else {
            menu.classList.add("dropdown-down");
            menu.style.top = "100%";
            menu.style.marginTop = "0.25rem";
            menu.style.bottom = "auto";
            menu.style.marginBottom = "0";
        }
    };

    // Format number
    const formatNumber = (num) => new Intl.NumberFormat("id-ID").format(num);

    // Filter products — delegates to server-side search via loadProducts
    const filterProducts = async (searchTerm) => {
        currentSearch = (searchTerm || '').trim();
        currentPage = 1;
        await loadProducts(currentOutletId);
    };

    // Load kategori options
    const loadKategoriOptions = async (callback) => {
        try {
            const response = await fetch("/api/categories");
            if (!response.ok) throw new Error("Gagal memuat kategori");

            const { data: categories } = await response.json();

            if (!Array.isArray(categories)) {
                throw new Error("Data kategori tidak valid. Harus berupa array.");
            }

            const selectTambah = document.getElementById("kategori");
            if (selectTambah) {
                selectTambah.innerHTML = '<option value="">Pilih Kategori</option>';
                categories.forEach((category) => {
                    const option = document.createElement("option");
                    option.value = category.id;
                    option.textContent = category.name;
                    selectTambah.appendChild(option);
                });
            }

            const selectEdit = document.getElementById("editKategori");
            if (selectEdit) {
                selectEdit.innerHTML = '<option value="">Pilih Kategori</option>';
                categories.forEach((category) => {
                    const option = document.createElement("option");
                    option.value = category.id.toString();
                    option.textContent = category.name;
                    selectEdit.appendChild(option);
                });
            }

            if (callback && typeof callback === "function") {
                callback();
            }
        } catch (error) {
            showAlert("error", "Gagal memuat daftar kategori");
        }
    };

    // Load outlet checkboxes
    const loadOutletCheckboxes = async () => {
        try {
            const response = await fetch("/api/outlets");
            const { data: outlets } = await response.json();
            const container = document.getElementById(elements.containers.outletCheckboxes);

            if (!container) return;

            container.innerHTML = "";

            outlets.forEach((outlet) => {
                const div = document.createElement("div");
                div.className = "flex items-center gap-2 mb-2";

                const checkbox = document.createElement("input");
                checkbox.type = "checkbox";
                checkbox.name = "outlet_ids[]";
                checkbox.value = outlet.id;
                checkbox.id = `outlet-${outlet.id}`;
                checkbox.className = "w-4 h-4 text-orange-600 border-gray-300 rounded focus:ring-orange-500";
                checkbox.checked = (outlet.id == currentOutletId);

                const label = document.createElement("label");
                label.htmlFor = `outlet-${outlet.id}`;
                label.className = "text-sm text-gray-700";
                label.textContent = outlet.name;

                div.appendChild(checkbox);
                div.appendChild(label);
                container.appendChild(div);
            });
        } catch (error) {
            showAlert("error", "Gagal memuat daftar outlet");
        }
    };

    // Hapus produk — name resolved from in-memory allProducts (no extra API call)
    const hapusProduk = (id) => {
        const product = allProducts.find(p => p.id === id);
        if (!product) {
            showAlert("error", "Produk tidak ditemukan di halaman ini");
            return;
        }
        produkHapusId = id;
        document.getElementById("hapusNamaProduk").textContent = product.name;
        openModal("modalKonfirmasiHapus");
    };

    // Konfirmasi hapus produk
    const konfirmasiHapusProduk = async () => {
        try {
            const token = localStorage.getItem("token");
            if (!token) throw new Error("Token tidak ditemukan");

            const response = await fetch(`/api/products/${produkHapusId}`, {
                method: "DELETE",
                headers: {
                    Authorization: `Bearer ${token}`,
                    Accept: "application/json",
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content,
                },
            });

            const data = await response.json();

            if (!response.ok) throw new Error(data.message || "Gagal menghapus produk");

            showAlert("success", "Produk berhasil dihapus");
            closeModal("modalKonfirmasiHapus");
            loadProducts();
            produkHapusId = null;
        } catch (error) {
            showAlert("error", `Gagal menghapus produk: ${error.message}`);
        }
    };

    // Print product report
    const printProductReport = async () => {
        try {
            const outletId = currentOutletId;
            const outletName = await getOutletName(outletId);
            const currentDate = new Date().toLocaleDateString("id-ID", {
                day: "numeric",
                month: "long",
                year: "numeric",
            });

            // Ambil semua data produk untuk cetak (per_page=1000 agar semua termuat)
            const response = await fetch(`/api/products/outlet/${outletId}?per_page=1000`);
            if (!response.ok) throw new Error(`Error: ${response.status}`);

            const responseData = await response.json();
            const products = responseData?.data?.data || [];

            // Buat konten HTML untuk print
            const printContent = `
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Laporan Produk - ${outletName}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        .header { display: flex; align-items: center; margin-bottom: 10px; }
                        .logo { height: 50px; margin-right: 15px; }
                        .title { flex-grow: 1; }
                        h1 { font-size: 18px; margin-bottom: 5px; }
                        h2 { font-size: 16px; margin-top: 0; color: #555; }
                        hr { border: 0.5px solid #eee; margin: 10px 0; }
                        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .footer { margin-top: 20px; font-size: 12px; text-align: center; color: #777; }
                        @page { size: auto; margin: 10mm; }
                        @media print {
                            body { margin: 0; padding: 0; }
                            .no-print { display: none !important; }
                        }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <img src="/images/m-coffe.png" class="logo" alt="Logo">
                        <div class="title">
                            <h1>LAPORAN PRODUK</h1>
                            <h2>Outlet: ${outletName}</h2>
                            <h2>Dicetak pada: ${currentDate}</h2>
                        </div>
                    </div>
                    <hr>
                    
                    <p><strong>Total Produk:</strong> ${products.length}</p>
                    
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>SKU</th>
                                <th>Nama Produk</th>
                                <th>Kategori</th>
                                <th>Stok</th>
                                <th>Min-Stok</th>
                                <th>Satuan</th>
                                <th>Harga</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${products
                                .map((product, index) => {
                                    const stok =
                                        product.quantity ||
                                        product.inventory?.quantity ||
                                        product.stock?.quantity ||
                                        0;
                                    const minStok =
                                        product.min_stock ||
                                        product.inventory?.min_stock ||
                                        product.stock?.min_stock ||
                                        0;
                                    const unit = product.unit || "pcs";

                                    return `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${product.sku || "-"}</td>
                                        <td>${product.name || "-"}</td>
                                        <td>${
                                            product.category?.name ||
                                            "Tanpa Kategori"
                                        }</td>
                                        <td>${stok}</td>
                                        <td>${minStok}</td>
                                        <td>${unit}</td>
                                        <td>Rp ${formatNumber(
                                            product.price || 0
                                        )}</td>
                                        <td>${
                                            product.is_active
                                                ? "Aktif"
                                                : "Nonaktif"
                                        }</td>
                                    </tr>
                                `;
                                })
                                .join("")}
                        </tbody>
                    </table>
                    
                    <div class="footer">
                        Laporan ini dibuat otomatis oleh Sistem Manajemen Penjualan<br>
                        © ${new Date().getFullYear()} M-Coffe
                    </div>
    
                    <div class="no-print" style="text-align: center; margin-top: 20px;">
                        <button onclick="window.print()" style="padding: 8px 16px; background: #4CAF50; color: white; border: none; border-radius: 4px; cursor: pointer;">
                            Cetak Sekarang
                        </button>
                        <button onclick="window.close()" style="padding: 8px 16px; background: #f44336; color: white; border: none; border-radius: 4px; cursor: pointer; margin-left: 10px;">
                            Tutup
                        </button>
                    </div>
    
                    <script>
                        // Auto print dan close setelah cetak selesai
                        window.onload = function() {
                            setTimeout(function() {
                                window.print();
                            }, 200);
                        };
    
                        window.onafterprint = function() {
                            setTimeout(function() {
                                window.close();
                            }, 200);
                        };
                    </script>
                </body>
                </html>
            `;

            // Buat iframe untuk print langsung
            const iframe = document.createElement("iframe");
            iframe.style.position = "absolute";
            iframe.style.width = "1px";
            iframe.style.height = "1px";
            iframe.style.left = "-9999px";
            iframe.style.top = "0";
            iframe.style.border = "none";
            document.body.appendChild(iframe);

            // Tulis konten ke iframe
            iframe.contentDocument.write(printContent);
            iframe.contentDocument.close();
        } catch (error) {
            showAlert("error", `Gagal mencetak laporan: ${error.message}`);
        }
    };

    // Export products to CSV
    const exportProductsToCSV = async () => {
        try {
            const outletId = currentOutletId;
            const outletName = await getOutletName(outletId);
            const currentDate = new Date().toLocaleString("id-ID", {
                day: "numeric",
                month: "long",
                year: "numeric",
                hour: "2-digit",
                minute: "2-digit",
            });

            // Ambil semua data produk untuk ekspor (per_page=1000 agar semua termuat)
            const response = await fetch(`/api/products/outlet/${outletId}?per_page=1000`);
            if (!response.ok) throw new Error(`Error: ${response.status}`);

            const responseData = await response.json();
            const products = responseData?.data?.data || [];

            // Buat header CSV
            let csvContent = "LAPORAN PRODUK BERDASARKAN RENTANG TANGGAL\n";
            csvContent += `Outlet: ${outletName}\n`;
            csvContent += `Tanggal Ekspor: ${currentDate}\n\n`;
            csvContent += "DATA PRODUK\n";
            csvContent +=
                "No,SKU,Nama produk,Kategori,Min-Stok,Stok,Satuan,Harga,Status\n";

            // Tambahkan data produk
            products.forEach((product, index) => {
                // Cek struktur data untuk stok dan min-stok
                const stok =
                    product.quantity ||
                    product.inventory?.quantity ||
                    product.stock?.quantity ||
                    0;
                const minStok =
                    product.min_stock ||
                    product.inventory?.min_stock ||
                    product.stock?.min_stock ||
                    0;
                const unit = product.unit || "pcs";

                csvContent += `${index + 1},"${product.sku || ""}","${
                    product.name || ""
                }","${
                    product.category?.name || "Tanpa Kategori"
                }","${minStok}","${stok}","${unit}","Rp ${formatNumber(
                    product.price || 0
                )}","${product.is_active ? "Aktif" : "Nonaktif"}"\n`;
            });

            // Buat blob dan download
            const blob = new Blob([csvContent], {
                type: "text/csv;charset=utf-8;",
            });
            const url = URL.createObjectURL(blob);
            const link = document.createElement("a");
            link.setAttribute("href", url);
            link.setAttribute(
                "download",
                `Laporan_Produk_${outletName.replace(/\s+/g, "_")}_${new Date()
                    .toISOString()
                    .slice(0, 10)}.csv`
            );
            link.style.visibility = "hidden";
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } catch (error) {
            showAlert("error", `Gagal mengekspor data: ${error.message}`);
        }
    };

    // Public API
    return {
        init,
        showAlert,
        closeAlert,
        openModal,
        closeModal,
        toggleDropdown,
        openEditModal,
        hapusProduk,
        konfirmasiHapusProduk,
        printProductReport,
        exportProductsToCSV,
        hapusBahanBaku,
        hapusEditBahanBaku,
        tambahBahanBaku,
        editTambahBahanBaku,
    };
})();

// Initialize when DOM is loaded
document.addEventListener("DOMContentLoaded", ProductManager.init);