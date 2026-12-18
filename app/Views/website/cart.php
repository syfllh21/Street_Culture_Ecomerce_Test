<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<!-- Tailwind CSS CDN dengan Preflight Nonaktif agar tidak merusak navbar Bootstrap -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        },
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif],
                },
                colors: {
                    neutral: {
                        50: '#fafafa',
                        100: '#f5f5f5',
                        200: '#e5e5e5',
                        300: '#d4d4d4',
                        400: '#a3a3a3',
                        500: '#737373',
                        600: '#525252',
                        700: '#404040',
                        800: '#262626',
                        900: '#171717',
                    }
                }
            }
        }
    }
</script>

<style>
    .sc-cart-wrapper {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #171717;
        background-color: #ffffff;
    }
    
    /* Input number spinner reset */
    input[type=number].no-spinner::-webkit-inner-spin-button, 
    input[type=number].no-spinner::-webkit-outer-spin-button { 
        -webkit-appearance: none; 
        margin: 0; 
    }
    input[type=number].no-spinner {
        -moz-appearance: textfield;
    }

    .btn-outline-sc {
        border: 1px solid #171717;
        background-color: #ffffff;
        color: #171717;
        transition: all 0.2s ease;
    }
    .btn-outline-sc:hover {
        background-color: #171717;
        color: #ffffff;
    }

    .btn-solid-sc {
        background-color: #171717;
        color: #ffffff;
        border: 1px solid #171717;
        transition: all 0.2s ease;
    }
    .btn-solid-sc:hover {
        background-color: #000000;
        color: #ffffff;
    }

    .fade-out-item {
        opacity: 0;
        transform: translateY(-8px);
        transition: all 0.25s ease-out;
    }
</style>

<div class="sc-cart-wrapper min-h-screen py-8 md:py-12">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- 1. BREADCRUMBS -->
        <nav class="mb-4 text-xs tracking-wider text-neutral-400">
            <a href="<?= base_url() ?>" class="text-neutral-400 hover:text-neutral-900 transition-colors text-decoration-none">Beranda</a>
            <span class="mx-2 text-neutral-300">/</span>
            <span class="text-neutral-800 font-medium">Keranjang</span>
        </nav>

        <!-- 2. HEADING & SUBHEADING -->
        <div class="mb-8">
            <h1 class="text-2xl md:text-3xl font-extrabold text-neutral-900 tracking-tight m-0">Keranjang belanja</h1>
            <p class="text-xs md:text-sm text-neutral-500 mt-1.5 mb-0">Periksa ukuran dan jumlah barang sebelum melanjutkan ke checkout.</p>
        </div>

        <?php
        $items = $cart ?? $items ?? [];
        $hasItems = !empty($items);
        $totalItemsCount = 0;
        $totalGrand = 0;
        foreach ($items as $it) {
            $q = (int) ($it['qty'] ?? 1);
            $p = (int) ($it['price'] ?? 0);
            $totalItemsCount += $q;
            $totalGrand += ($p * $q);
        }
        ?>

        <!-- EMPTY STATE (Jika Keranjang Kosong) -->
        <div id="cartEmptyState" class="border border-neutral-200 bg-white p-12 text-center <?= $hasItems ? 'hidden' : '' ?>">
            <div class="w-16 h-16 mx-auto mb-4 border border-neutral-300 flex items-center justify-center text-neutral-400">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>
            <h2 class="text-base md:text-lg font-bold uppercase tracking-wider text-neutral-900 mb-2">Keranjang Belanja Masih Kosong</h2>
            <p class="text-xs md:text-sm text-neutral-500 max-w-md mx-auto mb-6">
                Belum ada produk yang ditambahkan ke keranjang belanja Anda. Temukan koleksi streetwear favorit Anda di katalog.
            </p>
            <div>
                <a href="<?= base_url('catalog') ?>" class="btn-solid-sc inline-flex items-center justify-center px-8 py-3.5 text-xs font-bold tracking-widest uppercase text-decoration-none">
                    MULAI BELANJA
                </a>
            </div>
        </div>

        <!-- 3. LAYOUT 2 KOLOM (GRID / FLEX RESPONSIF) -->
        <div id="cartContentWrapper" class="<?= $hasItems ? 'flex' : 'hidden' ?> flex-col lg:flex-row gap-8 lg:gap-10 items-start">

            <!-- ========================================== -->
            <!-- KOLOM KIRI (DAFTAR ITEM KERANJANG - 65% WIDTH) -->
            <!-- ========================================== -->
            <div class="w-full lg:w-[65%] min-w-0">

                <!-- Header Daftar: Info Jumlah Barang & Subtotal -->
                <div class="flex items-center justify-between pb-3 text-xs md:text-sm text-neutral-500 font-medium">
                    <span id="cartHeaderCount">
                        <?= count($items) ?> pilihan barang · <?= $totalItemsCount ?> item
                    </span>
                    <span class="tracking-wider uppercase text-[11px] font-semibold text-neutral-400">Subtotal</span>
                </div>

                <!-- Garis Pemisah Tipis Atas -->
                <div class="border-t border-neutral-200"></div>

                <!-- Looping Item Card -->
                <div id="cartItemsList" class="divide-y divide-neutral-200">
                    <?php foreach ($items as $index => $item): 
                        $itemQty = (int) ($item['qty'] ?? 1);
                        $itemPrice = (int) ($item['price'] ?? 0);
                        $itemSubtotal = $itemPrice * $itemQty;
                        $fileName = basename((string) ($item['img'] ?? 'default.png'));
                        
                        // Periksa path gambar produk atau bundle
                        $imgSrc = base_url('uploads/produk/' . $fileName);
                        if (($item['type'] ?? '') === 'Bundle Item') {
                            $bundlePath = FCPATH . 'uploads/bundle/' . $fileName;
                            if (file_exists($bundlePath)) {
                                $imgSrc = base_url('uploads/bundle/' . $fileName);
                            }
                        }
                    ?>
                        <div class="cart-item-row py-5 flex flex-col sm:flex-row items-start justify-between gap-4" 
                             id="cart-item-<?= $index ?>" 
                             data-index="<?= $index ?>" 
                             data-price="<?= $itemPrice ?>">

                            <div class="flex items-start gap-4 flex-grow min-w-0 w-full sm:w-auto">
                                <!-- Foto Produk (Thumbnail Persegi) -->
                                <div class="w-24 h-24 border border-neutral-200 bg-neutral-100 flex-shrink-0 overflow-hidden flex items-center justify-center">
                                    <img src="<?= $imgSrc ?>" 
                                         alt="<?= esc($item['name']) ?>" 
                                         class="w-full h-full object-cover" 
                                         onerror="this.onerror=null; this.src='<?= base_url('uploads/produk/default.png') ?>';">
                                </div>

                                <!-- Detail Produk -->
                                <div class="flex flex-col flex-grow min-w-0">
                                    <!-- Nama Produk (Tebal, Uppercase) -->
                                    <h2 class="text-xs sm:text-sm font-bold text-neutral-900 uppercase tracking-wide m-0 truncate leading-snug">
                                        <?= esc($item['name']) ?>
                                    </h2>

                                    <!-- Harga Satuan -->
                                    <p class="text-xs text-neutral-500 mt-1 mb-0">
                                        Harga satuan: <span class="text-neutral-700 font-medium">Rp <?= number_format($itemPrice, 0, ',', '.') ?></span>
                                    </p>

                                    <!-- Kontrol Ukuran & Qty -->
                                    <div class="flex flex-wrap items-center gap-3 sm:gap-4 mt-3">
                                        <!-- Dropdown Select Ukuran / Badge ALL SIZE -->
                                        <div class="flex items-center gap-1.5">
                                            <label class="text-[11px] text-neutral-500 uppercase font-semibold m-0">Ukuran:</label>
                                            <?php
                                            $isBundleRow = (($item['type'] ?? '') === 'Bundle Item');
                                            $rawSize = trim((string) ($item['size'] ?? 'M'));
                                            $currSize = strtoupper($rawSize);
                                            ?>
                                            <?php if ($isBundleRow): ?>
                                                <span class="text-xs font-medium text-neutral-800 bg-neutral-100 border border-neutral-200 px-2 py-0.5">
                                                    <?= esc($rawSize ?: 'M') ?>
                                                </span>
                                            <?php elseif ($currSize === 'ALL SIZE' || $currSize === 'ONE SIZE'): ?>
                                                <span class="text-xs font-bold uppercase bg-neutral-900 text-white px-2 py-0.5" style="letter-spacing: 0.05em;">
                                                    ALL SIZE
                                                </span>
                                            <?php else: ?>
                                                <select id="size-<?= $index ?>" 
                                                        data-index="<?= $index ?>" 
                                                        class="cart-size-select text-xs font-semibold uppercase bg-white border border-neutral-300 px-2 py-1 focus:border-neutral-900 focus:outline-none cursor-pointer">
                                                    <?php
                                                    $availableSizes = ['S', 'M', 'L', 'XL'];
                                                    if (!in_array($currSize, $availableSizes)) {
                                                        $availableSizes[] = $currSize;
                                                    }
                                                    foreach ($availableSizes as $sz): ?>
                                                        <option value="<?= esc($sz, 'attr') ?>" <?= ($currSize === $sz) ? 'selected' : '' ?>>
                                                            <?= esc($sz) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            <?php endif; ?>
                                        </div>

                                        <!-- Counter Jumlah (- / Input / +) -->
                                        <div class="flex items-center gap-1.5">
                                            <label class="text-[11px] text-neutral-500 uppercase font-semibold m-0">Jumlah:</label>
                                            <div class="flex items-center border border-neutral-300 bg-white">
                                                <button type="button" 
                                                        class="btn-qty-minus w-7 h-7 flex items-center justify-center text-neutral-600 hover:text-black hover:bg-neutral-100 transition-colors text-xs font-bold border-0 bg-transparent cursor-pointer" 
                                                        data-index="<?= $index ?>" 
                                                        title="Kurangi Kuantitas">
                                                    &minus;
                                                </button>
                                                <input type="number" 
                                                       id="qty-input-<?= $index ?>" 
                                                       data-index="<?= $index ?>" 
                                                       min="1" 
                                                       max="99" 
                                                       value="<?= $itemQty ?>" 
                                                       class="no-spinner w-10 h-7 text-center text-xs font-bold text-neutral-900 border-y-0 border-x border-neutral-300 focus:outline-none bg-white p-0">
                                                <button type="button" 
                                                        class="btn-qty-plus w-7 h-7 flex items-center justify-center text-neutral-600 hover:text-black hover:bg-neutral-100 transition-colors text-xs font-bold border-0 bg-transparent cursor-pointer" 
                                                        data-index="<?= $index ?>" 
                                                        title="Tambah Kuantitas">
                                                    &#43;
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Sisi Kanan Item: Subtotal Baris & Tombol Hapus -->
                            <div class="flex sm:flex-col items-center sm:items-end justify-between w-full sm:w-auto pt-2 sm:pt-0 self-stretch sm:self-auto border-t sm:border-t-0 border-neutral-100">
                                <!-- Subtotal Baris -->
                                <div class="text-right">
                                    <span class="text-sm sm:text-base font-bold text-neutral-900 font-mono" id="item-subtotal-<?= $index ?>">
                                        Rp <?= number_format($itemSubtotal, 0, ',', '.') ?>
                                    </span>
                                </div>

                                <!-- Tombol Hapus di Pojok Kanan Bawah -->
                                <button type="button" 
                                        class="btn-delete-item text-xs text-neutral-400 hover:text-neutral-900 sm:hover:text-red-600 transition-colors mt-auto sm:mt-5 font-medium border-0 bg-transparent p-0 cursor-pointer inline-flex items-center gap-1" 
                                        data-index="<?= $index ?>" 
                                        data-name="<?= esc($item['name']) ?>">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>

                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Tombol Kembali: LANJUT BELANJA -->
                <div class="mt-8">
                    <a href="<?= base_url('catalog') ?>" class="btn-outline-sc inline-flex items-center justify-center px-6 py-3 text-xs font-bold tracking-widest uppercase text-decoration-none">
                        LANJUT BELANJA
                    </a>
                </div>

            </div>

            <!-- ========================================== -->
            <!-- KOLOM KANAN (CARD RINGKASAN BELANJA - 35% WIDTH) -->
            <!-- ========================================== -->
            <div class="w-full lg:w-[35%] lg:sticky lg:top-24">
                <div class="border border-neutral-200 p-6 bg-white">
                    <!-- Judul Card -->
                    <h2 class="text-base md:text-lg font-bold text-neutral-900 mb-5 m-0">Ringkasan belanja</h2>

                    <!-- Rincian Biaya -->
                    <div class="space-y-3 text-xs md:text-sm">
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-600" id="summarySubtotalLabel">Subtotal (<?= $totalItemsCount ?> item)</span>
                            <span class="font-semibold text-neutral-900 font-mono" id="summarySubtotalVal">
                                Rp <?= number_format($totalGrand, 0, ',', '.') ?>
                            </span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-600">Diskon</span>
                            <span class="font-semibold text-neutral-900 font-mono">Rp 0</span>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-neutral-600">Ongkos kirim</span>
                            <span class="text-neutral-400">Saat checkout</span>
                        </div>
                    </div>

                    <!-- Garis Pemisah Tipis -->
                    <div class="border-t border-neutral-200 my-4"></div>

                    <!-- Total Baris -->
                    <div class="flex items-baseline justify-between mb-2">
                        <span class="text-xs md:text-sm font-bold text-neutral-900 uppercase tracking-wide">Total sementara</span>
                        <span class="text-lg md:text-xl font-extrabold text-neutral-900 font-mono" id="summaryTotalSementara">
                            Rp <?= number_format($totalGrand, 0, ',', '.') ?>
                        </span>
                    </div>

                    <!-- Keterangan Kecil -->
                    <p class="text-[11px] text-neutral-400 leading-relaxed mb-6 mt-1">
                        Belum termasuk ongkos kirim. Biaya pengiriman dihitung setelah alamat diisi saat checkout.
                    </p>

                    <!-- Tombol Checkout -->
                    <a href="<?= base_url('dashboard/checkout') ?>" class="btn-solid-sc block w-full text-center py-3.5 text-xs font-bold tracking-widest uppercase text-decoration-none">
                        LANJUT CHECKOUT
                    </a>
                </div>
            </div>

        </div>

    </div>
</div>

<!-- ========================================== -->
<!-- BAGIAN 3: JAVASCRIPT INTERAKTIF -->
<!-- ========================================== -->
<script>
document.addEventListener("DOMContentLoaded", function () {
    const baseUrl = "<?= base_url() ?>";
    const csrfName = "<?= csrf_token() ?>";
    let csrfHash = "<?= csrf_hash() ?>";

    // Format Rupiah Helper
    function formatRupiah(number) {
        return 'Rp ' + Number(number).toLocaleString('id-ID');
    }

    // Refresh status keranjang kosong bila item habis
    function checkCartEmptyState(cartCount) {
        if (cartCount <= 0) {
            const contentWrapper = document.getElementById('cartContentWrapper');
            const emptyState = document.getElementById('cartEmptyState');
            if (contentWrapper) contentWrapper.classList.add('hidden');
            if (emptyState) emptyState.classList.remove('hidden');
        }
    }

    // Update Quantity via Fetch AJAX
    function updateQtyAjax(index, action, manualQty = null) {
        const inputEl = document.getElementById(`qty-input-${index}`);
        if (!inputEl) return;

        let currentQty = parseInt(inputEl.value, 10) || 1;

        if (action === 'decrease' && currentQty <= 1) {
            const itemRow = document.getElementById(`cart-item-${index}`);
            const itemName = itemRow ? (itemRow.querySelector('h2')?.textContent.trim() || 'item ini') : 'item ini';
            if (confirm(`Hapus ${itemName} dari keranjang?`)) {
                deleteItemAjax(index, itemName);
            }
            return;
        }

        const formData = new FormData();
        formData.append('index', index);
        if (action) {
            formData.append('action', action);
        }
        if (manualQty !== null) {
            formData.append('qty', manualQty);
        }
        formData.append(csrfName, csrfHash);

        fetch(`${baseUrl}/dashboard/cart/updateQty`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfHash
            },
            body: formData
        })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                if (res.removed) {
                    const row = document.getElementById(`cart-item-${index}`);
                    if (row) {
                        row.classList.add('fade-out-item');
                        setTimeout(() => {
                            row.remove();
                            checkCartEmptyState(res.cart_count);
                        }, 250);
                    }
                } else {
                    inputEl.value = res.qty;
                    const subtotalEl = document.getElementById(`item-subtotal-${index}`);
                    if (subtotalEl) {
                        subtotalEl.textContent = res.item_subtotal_rp || formatRupiah(res.item_subtotal);
                    }
                }

                // Update Header
                const headerCount = document.getElementById('cartHeaderCount');
                if (headerCount) {
                    headerCount.textContent = `${res.cart_count} pilihan barang · ${res.total_items} item`;
                }

                // Update Ringkasan Belanja
                const summaryLabel = document.getElementById('summarySubtotalLabel');
                if (summaryLabel) {
                    summaryLabel.textContent = `Subtotal (${res.total_items} item)`;
                }

                const summaryVal = document.getElementById('summarySubtotalVal');
                if (summaryVal) {
                    summaryVal.textContent = res.grand_total_rp || formatRupiah(res.grand_total);
                }

                const totalSementara = document.getElementById('summaryTotalSementara');
                if (totalSementara) {
                    totalSementara.textContent = res.grand_total_rp || formatRupiah(res.grand_total);
                }

                checkCartEmptyState(res.cart_count);
            } else {
                alert(res.message || "Gagal memperbarui kuantitas barang.");
                if (inputEl) inputEl.value = currentQty;
            }
        })
        .catch(err => {
            console.error("Cart update error:", err);
            alert("Terjadi kesalahan jaringan saat memperbarui keranjang.");
        });
    }

    // Delete Item via Fetch AJAX
    function deleteItemAjax(index, itemName) {
        const formData = new FormData();
        formData.append('index', index);
        formData.append(csrfName, csrfHash);

        fetch(`${baseUrl}/dashboard/cart/deleteItem`, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfHash
            },
            body: formData
        })
        .then(response => response.json())
        .then(res => {
            if (res.status === 'success') {
                const row = document.getElementById(`cart-item-${index}`);
                if (row) {
                    row.classList.add('fade-out-item');
                    setTimeout(() => {
                        row.remove();
                        // Re-index atau refresh halaman jika perlu sinkronisasi index murni
                        if (res.cart_count > 0) {
                            window.location.reload();
                        } else {
                            checkCartEmptyState(0);
                        }
                    }, 200);
                }

                // Update Header
                const headerCount = document.getElementById('cartHeaderCount');
                if (headerCount) {
                    headerCount.textContent = `${res.cart_count} pilihan barang · ${res.total_items} item`;
                }

                // Update Ringkasan Belanja
                const summaryLabel = document.getElementById('summarySubtotalLabel');
                if (summaryLabel) {
                    summaryLabel.textContent = `Subtotal (${res.total_items} item)`;
                }

                const summaryVal = document.getElementById('summarySubtotalVal');
                if (summaryVal) {
                    summaryVal.textContent = res.grand_total_rp || formatRupiah(res.grand_total);
                }

                const totalSementara = document.getElementById('summaryTotalSementara');
                if (totalSementara) {
                    totalSementara.textContent = res.grand_total_rp || formatRupiah(res.grand_total);
                }

                checkCartEmptyState(res.cart_count);
            } else {
                alert(res.message || "Gagal menghapus item.");
            }
        })
        .catch(err => {
            console.error("Cart delete error:", err);
            alert("Gagal menghapus item dari keranjang. Silakan coba lagi.");
        });
    }

    // Event Listener: Tombol Tambah (+)
    document.querySelectorAll('.btn-qty-plus').forEach(btn => {
        btn.addEventListener('click', function () {
            const idx = this.getAttribute('data-index');
            updateQtyAjax(idx, 'increase');
        });
    });

    // Event Listener: Tombol Kurang (-)
    document.querySelectorAll('.btn-qty-minus').forEach(btn => {
        btn.addEventListener('click', function () {
            const idx = this.getAttribute('data-index');
            updateQtyAjax(idx, 'decrease');
        });
    });

    // Event Listener: Input Manual Jumlah
    document.querySelectorAll('.no-spinner').forEach(input => {
        input.addEventListener('change', function () {
            const idx = this.getAttribute('data-index');
            let val = parseInt(this.value, 10);
            if (isNaN(val) || val < 1) {
                val = 1;
                this.value = 1;
            }
            updateQtyAjax(idx, null, val);
        });
    });

    // Event Listener: Tombol Hapus dengan Konfirmasi Sederhana
    document.querySelectorAll('.btn-delete-item').forEach(btn => {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            const idx = this.getAttribute('data-index');
            const name = this.getAttribute('data-name') || 'barang ini';
            if (confirm(`Apakah Anda yakin ingin menghapus "${name}" dari keranjang?`)) {
                deleteItemAjax(idx, name);
            }
        });
    });

    // Event Listener: Dropdown Ukuran (Sinkronisasi ke Controller via AJAX)
    document.querySelectorAll('.cart-size-select').forEach(select => {
        select.addEventListener('change', function () {
            const idx = this.getAttribute('data-index');
            const newSize = this.value;

            const formData = new FormData();
            formData.append('index', idx);
            formData.append('size', newSize);
            formData.append(csrfName, csrfHash);

            fetch(`${baseUrl}/dashboard/cart/updateSize`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': csrfHash
                },
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                if (data.status !== 'success') {
                    alert(data.message || "Gagal mengubah ukuran.");
                }
            })
            .catch(err => {
                console.error("Size update error:", err);
            });
        });
    });
});
</script>

<?= $this->endSection() ?>