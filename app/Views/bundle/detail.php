<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<?php
if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format($angka ?? 0, 0, ',', '.');
    }
}

$bundleId = $bundle['id'] ?? 0;
$bundleTitle = !empty($bundleTitle) ? $bundleTitle : ($bundle['title'] ?? 'REKOMENDASI BUNDLE');
$bundle_items = !empty($bundle_items) ? $bundle_items : (!empty($bundleItems) ? $bundleItems : (!empty($bundle['items']) ? $bundle['items'] : []));
$items = $bundle_items;
$totalBundlePrice = (int) ($totalBundlePrice ?? ($bundle['price_acc'] ?? 0));
$totalBundleOriginal = (int) ($totalBundleOriginal ?? $totalBundlePrice);
$hasDiscount = !empty($hasDiscount);
$bundleAvailable = isset($bundleAvailable) ? (bool) $bundleAvailable : true;
$outOfStockItems = $outOfStockItems ?? [];
$bonusName = $bundle['bonus_info']['name'] ?? 'Free Sticker Packaging';
$slides = !empty($slides) ? $slides : (!empty($bundle['slides']) ? $bundle['slides'] : ['default.png']);

// Cari ukuran default dari pakaian pertama (non-accessories)
$firstClothingSize = 'M';
foreach ($bundle_items as $it) {
    if (empty($it['is_accessories']) && !empty($it['available_sizes'])) {
        $firstClothingSize = $it['available_sizes'][0] ?? 'M';
        break;
    }
}
?>

<style>
    /* ==========================================================================
       STREET CULTURE — BUNDLE DETAIL (BALANCED SPLIT 2-COLUMN LAYOUT)
       ========================================================================== */
    .bundle-detail-container {
        max-width: 1280px; /* max-w-7xl: Lebih luas & seimbang */
        margin: 0 auto;
        padding: 32px 24px 80px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #171717;
    }

    /* 1. Breadcrumbs */
    .bundle-breadcrumbs {
        font-size: 11px;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #A3A3A3;
        margin-bottom: 24px;
    }

    .bundle-breadcrumbs a {
        color: #737373;
        text-decoration: none;
        transition: color 0.2s ease;
    }

    .bundle-breadcrumbs a:hover {
        color: #171717;
    }

    .bundle-breadcrumbs .sep {
        margin: 0 8px;
        color: #D4D4D4;
    }

    .bundle-breadcrumbs .active-crumb {
        color: #171717;
        font-weight: 600;
    }

    /* 2. Split 2-Column Grid (Nisbah Seimbang: 57% Kiri vs 43% Kanan) */
    .bundle-split-grid {
        display: grid;
        grid-template-columns: minmax(0, 57fr) minmax(380px, 43fr);
        gap: 48px; /* gap-12 */
        align-items: start;
        margin-top: 12px;
    }

    @media (max-width: 991.98px) {
        .bundle-split-grid {
            grid-template-columns: 1fr;
            gap: 36px;
        }
    }

    /* Kolom Kiri: Visual Model Carousel */
    .bundle-visual-wrapper {
        width: 100%;
    }

    .bundle-image-box {
        position: relative;
        width: 100%;
        aspect-ratio: 4 / 5;
        background-color: #FFFFFF;
        border: 1px solid #E5E5E5;
        border-radius: 4px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .bundle-slider-track {
        display: flex;
        width: 100%;
        height: 100%;
        transition: transform 0.45s cubic-bezier(0.25, 1, 0.5, 1);
    }

    .bundle-slide-img {
        min-width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 24px;
        user-select: none;
    }

    /* Circular Navigation Arrows */
    .bundle-nav-btn {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background-color: #FFFFFF;
        border: 1px solid #E5E5E5;
        color: #171717;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        transition: all 0.2s ease;
        outline: none;
    }

    .bundle-nav-btn:hover {
        background-color: #171717;
        color: #FFFFFF;
        border-color: #171717;
    }

    .bundle-nav-prev { left: 16px; }
    .bundle-nav-next { right: 16px; }

    /* Dots Pagination Indicator */
    .bundle-dots-pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 14px;
    }

    .bundle-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background-color: #D4D4D4;
        cursor: pointer;
        transition: all 0.25s ease;
    }

    .bundle-dot.active {
        background-color: #000000;
        transform: scale(1.15);
    }

    /* Kolom Kanan: Informasi & Checkout (Ruang Luas & Nyaman) */
    .bundle-info-wrapper {
        width: 100%;
        min-width: 380px; /* Jamin tidak terhimpit */
    }

    .bundle-eyebrow-tag {
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #A3A3A3;
        display: block;
    }

    .bundle-main-title {
        font-size: 26px;
        font-weight: 800;
        letter-spacing: -0.02em;
        text-transform: uppercase;
        color: #171717;
        margin-top: 4px;
        margin-bottom: 6px;
        line-height: 1.25;
    }

    .bundle-subtitle-text {
        font-size: 14px;
        color: #737373;
        margin-top: 4px;
        margin-bottom: 20px;
    }

    .bundle-thin-divider {
        border: 0;
        border-top: 1px solid #E5E5E5;
        margin: 20px 0;
        opacity: 1;
    }

    /* Item List Styling (Flex Row Lebar Bebas) */
    .bundle-item-block {
        width: 100%;
    }

    .bundle-item-header-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        gap: 16px;
        width: 100%;
    }

    .bundle-item-name {
        flex: 1;
        min-width: 0;
        font-size: 15px;
        font-weight: 700;
        color: #171717;
        line-height: 1.4;
        white-space: normal;
        word-break: normal;
    }

    .bundle-item-price {
        flex-shrink: 0;
        font-size: 15px;
        font-weight: 600;
        color: #171717;
        white-space: nowrap;
        text-align: right;
    }

    .bundle-size-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: #A3A3A3;
        display: block;
        margin-top: 8px;
        margin-bottom: 6px;
    }

    /* Square Size Selector Buttons (Sejajar 1 Baris Mendatar Tanpa Patah) */
    .bundle-size-buttons-group {
        display: flex;
        flex-direction: row;
        gap: 8px;
        flex-wrap: nowrap; /* Jamin XL tidak jatuh ke baris kedua */
        align-items: center;
        margin-top: 6px;
    }

    .size-square-btn {
        width: 40px;
        height: 40px;
        flex-shrink: 0;
        border: 1px solid #E5E5E5;
        background-color: #FFFFFF;
        color: #737373;
        font-size: 13px;
        font-weight: 600;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s ease;
        border-radius: 2px;
        outline: none;
    }

    .size-square-btn:hover {
        border-color: #171717;
        color: #171717;
    }

    .size-square-btn.active {
        border: 2px solid #000000 !important;
        color: #000000 !important;
        font-weight: 700 !important;
        background-color: #FFFFFF;
    }

    /* Badges Pill */
    .pill-badge-outline {
        border: 1px solid #E5E5E5;
        border-radius: 9999px;
        padding: 3px 14px;
        font-size: 11px;
        font-weight: 600;
        color: #525252;
        display: inline-block;
        margin-top: 6px;
        letter-spacing: 0.04em;
    }

    .pill-badge-black {
        background-color: #000000;
        color: #FFFFFF;
        border-radius: 9999px;
        padding: 3px 14px;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-block;
        margin-top: 6px;
        letter-spacing: 0.06em;
    }

    /* Plus Separator Between Items */
    .bundle-item-plus-sep {
        text-align: center;
        font-size: 14px;
        font-weight: 300;
        color: #A3A3A3;
        margin: 14px 0;
        user-select: none;
    }

    /* Radio Size Selector (Peer Styling - Street Culture Monokrom) */
    .sr-only {
        position: absolute;
        width: 1px;
        height: 1px;
        padding: 0;
        margin: -1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        border-width: 0;
    }

    .size-radio-label {
        cursor: pointer;
        margin: 0;
        display: inline-block;
    }

    .size-radio-box {
        width: 38px;
        height: 38px;
        border: 1px solid #D4D4D4;
        background-color: #FFFFFF;
        color: #171717;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        transition: all 0.15s ease-in-out;
        user-select: none;
        border-radius: 2px;
    }

    .size-radio-label:hover .size-radio-box {
        border-color: #000000;
    }

    .size-radio-label input[type="radio"]:checked + .size-radio-box,
    .size-radio-label input[type="radio"].peer:checked ~ span {
        background-color: #000000 !important;
        color: #FFFFFF !important;
        border-color: #000000 !important;
    }

    /* CTA Section */
    .bundle-total-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #737373;
        display: block;
    }

    .bundle-total-price-text {
        font-size: 38px;
        font-weight: 900;
        letter-spacing: -0.03em;
        color: #171717;
        margin: 6px 0 20px;
        line-height: 1;
    }

    .btn-bundle-buy-now {
        width: 100%;
        padding: 15px 24px;
        background-color: #000000;
        color: #FFFFFF;
        border: 1px solid #000000;
        border-radius: 9999px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.2s ease;
        outline: none;
        display: block;
        text-align: center;
    }

    .btn-bundle-buy-now:hover {
        background-color: #262626;
        border-color: #262626;
        color: #FFFFFF;
    }

    .btn-bundle-add-cart {
        width: 100%;
        padding: 15px 24px;
        background-color: #FFFFFF;
        color: #000000;
        border: 1px solid #000000;
        border-radius: 9999px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.2s ease;
        outline: none;
        margin-top: 12px;
        display: block;
        text-align: center;
    }

    .btn-bundle-add-cart:hover {
        background-color: #F5F5F5;
    }
</style>

<div class="bundle-detail-container">

    <!-- 1. BREADCRUMBS (POJOK KIRI ATAS) -->
    <nav aria-label="breadcrumb" class="bundle-breadcrumbs">
        <a href="<?= base_url('/') ?>">BERANDA</a>
        <span class="sep">/</span>
        <a href="<?= base_url('catalog') ?>">KATALOG</a>
        <span class="sep">/</span>
        <span>BUNDLE</span>
        <span class="sep">/</span>
        <span class="active-crumb"><?= strtoupper(esc($bundleTitle)) ?></span>
    </nav>

    <!-- 2. GRID KONTEN UTAMA (SPLIT 2 KOLOM SEIMBANG) -->
    <div class="bundle-split-grid">

        <!-- ================= KOLOM KIRI: VISUAL MODEL / CAROUSEL (~57%) ================= -->
        <div class="bundle-visual-wrapper">
            <div class="bundle-image-box">
                <!-- Navigasi Panah Kiri -->
                <?php if (count($slides) > 1): ?>
                    <button type="button" class="bundle-nav-btn bundle-nav-prev" onclick="moveSlide(-1)" aria-label="Previous Outfit">
                        &#10094;
                    </button>
                <?php endif; ?>

                <!-- Foto Manekin (Slider Track) -->
                <div class="bundle-slider-track" id="outfitSlider">
                    <?php foreach ($slides as $img):
                        $imgClean = trim($img);
                        $filePath = 'uploads/bundle/' . $imgClean;
                        if (!file_exists(FCPATH . $filePath)) {
                            $filePath = 'uploads/produk/' . $imgClean;
                        }
                    ?>
                        <img src="<?= base_url($filePath) ?>" 
                             class="bundle-slide-img" 
                             alt="Outfit Mannequin" 
                             onerror="this.onerror=null;this.src='<?= base_url('assets/img/brand-link1.png') ?>';">
                    <?php endforeach; ?>
                </div>

                <!-- Navigasi Panah Kanan -->
                <?php if (count($slides) > 1): ?>
                    <button type="button" class="bundle-nav-btn bundle-nav-next" onclick="moveSlide(1)" aria-label="Next Outfit">
                        &#10095;
                    </button>
                <?php endif; ?>
            </div>

            <!-- Dots Pagination (Di Bawah Box Gambar di Tengah) -->
            <?php if (count($slides) > 1): ?>
                <div class="bundle-dots-pagination">
                    <?php foreach ($slides as $idx => $s): ?>
                        <div class="bundle-dot <?= $idx === 0 ? 'active' : '' ?>" 
                             id="bundleDot<?= $idx ?>" 
                             onclick="jumpToSlide(<?= $idx ?>)"></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- ================= KOLOM KANAN: INFORMASI BUNDLE & CHECKOUT (~43%) ================= -->
        <div class="bundle-info-wrapper">
            
            <!-- Header Informasi -->
            <span class="bundle-eyebrow-tag">REKOMENDASI BUNDLE</span>
            <h1 class="bundle-main-title"><?= esc($bundleTitle) ?></h1>
            <p class="bundle-subtitle-text">Paket outfit lengkap Street Culture:</p>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger rounded-0 small py-2 px-3 mb-3" role="alert">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <?php if (!$bundleAvailable): ?>
                <div class="border border-dark bg-light p-3 mb-3 small">
                    <strong class="text-uppercase d-block mb-1" style="letter-spacing: 0.08em;">PAKET BUNDLE SEDANG TIDAK TERSEDIA</strong>
                    <?php if (!empty($outOfStockItems)): ?>
                        <span class="text-muted">Stok habis pada item: <?= esc(implode(', ', $outOfStockItems)) ?>.</span>
                    <?php else: ?>
                        <span class="text-muted">Komponen paket bundle belum tersedia saat ini.</span>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <!-- Garis Pemisah Tipis -->
            <hr class="bundle-thin-divider">

            <!-- Formulir Pemesanan Bundle -->
            <form id="bundleCheckoutForm" method="POST" action="<?= base_url('dashboard/checkout') ?>">
                <?= csrf_field() ?>
                <input type="hidden" name="bundle_id" value="<?= esc($bundleId) ?>">
                <input type="hidden" name="selected_size" id="selectedSizeInput" value="<?= esc($firstClothingSize) ?>">
                <input type="hidden" name="size" id="legacySizeInput" value="<?= esc($firstClothingSize) ?>">
                <input type="hidden" name="package_type" id="packageTypeInput" value="full_pack">
                <input type="hidden" name="quantity" value="1">

                <!-- DAFTAR ITEM BUNDLE (DINAMIS DARI DATABASE) -->
                <div class="bundle-items-list-wrapper">

                    <?php foreach ($bundle_items as $idx => $item): 
                        $finalPrice = $item['final_price'] ?? $item['harga'];
                        $origPrice = $item['harga'];
                        $itemDiscount = !empty($item['diskon']['is_diskon']);
                        $kategori = strtolower(trim($item['kategori'] ?? $item['nama_kategori'] ?? ''));
                        $prodId = $item['id_produk'] ?? $item['bundle_product_id'];
                        $isClothing = ($kategori === 't-shirt' || $kategori === 'pants' || $kategori === 'tshirt' || $kategori === 'celana' || $kategori === 'kaos' || $kategori === 'atasan' || $kategori === 'bawahan');
                    ?>
                        <div class="bundle-item-block">
                            <div class="bundle-item-header-row">
                                <span class="bundle-item-name font-medium text-neutral-900">
                                    <?= esc($item['nama_produk']) ?>
                                    <?php if ((int) ($item['stok'] ?? 0) <= 0): ?>
                                        <span class="badge bg-black text-white rounded-0 ms-1 text-uppercase" style="font-size: 9px; letter-spacing: 0.08em;">SOLD OUT</span>
                                    <?php endif; ?>
                                </span>
                                <div class="text-end" style="line-height: 1.2;">
                                    <?php if ($itemDiscount): ?>
                                        <span class="bundle-item-price text-decoration-line-through text-muted" style="font-size: 11px;">
                                            <?= rupiah($origPrice) ?>
                                        </span>
                                        <span class="bundle-item-price text-danger fw-bold">
                                            <?= rupiah($finalPrice) ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="bundle-item-price text-sm font-semibold text-neutral-900">
                                            <?= rupiah($finalPrice) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php if ($isClothing): ?>
                                <!-- Opsi Ukuran untuk Kaos dan Celana -->
                                <div class="mt-2">
                                    <span class="bundle-size-label text-xs text-neutral-500 uppercase tracking-wider block mb-1">Pilih Ukuran:</span>
                                    <div class="bundle-size-buttons-group flex gap-2">
                                        <?php foreach (['S', 'M', 'L', 'XL'] as $size): ?>
                                            <label class="cursor-pointer size-radio-label">
                                                <input type="radio" 
                                                       name="ukuran[<?= $prodId ?>]" 
                                                       value="<?= $size ?>" 
                                                       class="sr-only peer" 
                                                       <?= $size === 'M' ? 'checked' : '' ?> required>
                                                <span class="size-radio-box w-9 h-9 border border-neutral-300 flex items-center justify-center text-xs font-semibold uppercase peer-checked:bg-black peer-checked:text-white peer-checked:border-black hover:border-black transition">
                                                    <?= $size ?>
                                                </span>
                                            </label>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php else: ?>
                                <!-- Khusus Aksesoris / Free Gift -->
                                <div class="mt-2">
                                    <span class="pill-badge-outline inline-block px-2.5 py-0.5 text-[10px] font-bold tracking-wider uppercase bg-neutral-100 text-neutral-600 rounded">
                                        ALL SIZE
                                    </span>
                                    <input type="hidden" name="ukuran[<?= $prodId ?>]" value="ALL SIZE">
                                </div>
                            <?php endif; ?>
                        </div>

                        <!-- Pemisah Plus (+) -->
                        <div class="bundle-item-plus-sep">+</div>
                    <?php endforeach; ?>

                    <!-- ITEM BONUS: FREE STICKER PACKAGING -->
                    <div class="bundle-item-block">
                        <div class="bundle-item-header-row">
                            <span class="bundle-item-name font-medium text-neutral-900"><?= esc($bonusName) ?></span>
                            <div class="text-end" style="line-height: 1.2;">
                                <span class="bundle-item-price text-decoration-line-through text-muted" style="font-size: 13px;">Rp 0</span>
                                <small class="d-block text-success fw-bold" style="font-size: 10px; letter-spacing: 0.05em;">FREE</small>
                            </div>
                        </div>
                        <div class="mt-2">
                            <span class="pill-badge-black inline-block px-2.5 py-0.5 text-[10px] font-bold tracking-wider uppercase bg-black text-white rounded">
                                FREE
                            </span>
                        </div>
                    </div>

                </div>

                <!-- Garis Pemisah Tipis -->
                <hr class="bundle-thin-divider">

                <!-- TOTAL & CALL TO ACTION (CTA) -->
                <div class="bundle-cta-block">
                    <span class="bundle-total-label">TOTAL BUNDLE</span>
                    <?php if ($hasDiscount): ?>
                        <div class="text-muted text-decoration-line-through" style="font-size: 14px; margin-bottom: 2px;">
                            <?= rupiah($totalBundleOriginal) ?>
                        </div>
                        <h2 class="bundle-total-price-text text-danger" id="bundlePriceHeadline">
                            <?= rupiah($totalBundlePrice) ?>
                        </h2>
                    <?php else: ?>
                        <h2 class="bundle-total-price-text" id="bundlePriceHeadline">
                            <?= rupiah($totalBundlePrice) ?>
                        </h2>
                    <?php endif; ?>

                    <!-- Tombol Aksi Bertumpuk Vertikal & Lebar Penuh -->
                    <?php if ($bundleAvailable): ?>
                        <button type="button" class="btn-bundle-buy-now" onclick="executeBundleAction('buy')">
                            BUY NOW
                        </button>
                        <button type="button" class="btn-bundle-add-cart" onclick="executeBundleAction('cart')">
                            ADD BUNDLE TO CART
                        </button>
                    <?php else: ?>
                        <button type="button" class="btn-bundle-buy-now" disabled style="background:#a3a3a3;border-color:#a3a3a3;cursor:not-allowed;">
                            OUT OF STOCK
                        </button>
                    <?php endif; ?>
                </div>
            </form>

        </div>

    </div>

</div>

<!-- JAVASCRIPT LOGIC -->
<script>
    const baseUrl = "<?= rtrim(base_url(), '/') ?>";
    const isLoggedIn = <?= (session()->get('isLoggedIn') && session()->has('user_id')) ? 'true' : 'false' ?>;
    const userRole = "<?= esc((string) (session()->get('role') ?? '')) ?>";
    const totalSlides = <?= count($slides) ?>;
    let currentSlide = 0;

    // 1. Script Pemilihan Ukuran Item Bundle
    function pickItemSize(prodId, size, btnElement) {
        const input = document.getElementById('itemSizeInput_' + prodId);
        if (input) {
            input.value = size;
        }

        // Simpan ke input single size untuk kompatibilitas form
        document.getElementById('selectedSizeInput').value = size;
        document.getElementById('legacySizeInput').value = size;

        const group = document.getElementById('sizeSelectorGroup_' + prodId);
        if (group) {
            group.querySelectorAll('.size-square-btn').forEach(btn => {
                btn.classList.remove('active');
            });
        }
        btnElement.classList.add('active');
    }

    // Fallback pemilihan ukuran t-shirt
    function pickTshirtSize(size, btnElement) {
        document.getElementById('selectedSizeInput').value = size;
        document.getElementById('legacySizeInput').value = size;

        document.querySelectorAll('#sizeSelectorGroup .size-square-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        btnElement.classList.add('active');
    }

    // 2. Script Slider / Carousel Foto Manekin
    function jumpToSlide(idx) {
        currentSlide = idx;
        const track = document.getElementById('outfitSlider');
        if (track) {
            track.style.transform = `translateX(-${idx * 100}%)`;
        }
        document.querySelectorAll('.bundle-dot').forEach((dot, dIdx) => {
            if (dIdx === idx) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }

    function moveSlide(direction) {
        if (totalSlides <= 1) return;
        currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
        jumpToSlide(currentSlide);
    }

    // 3. Script Form Submission (BUY NOW & ADD BUNDLE TO CART)
    function executeBundleAction(actionType) {
        if (!isLoggedIn) {
            alert("Silakan login terlebih dahulu untuk melakukan transaksi.");
            window.location.href = `${baseUrl}/login`;
            return;
        }
        if (userRole !== 'user') {
            alert("Transaksi pembelian hanya dapat dilakukan menggunakan akun pelanggan (user).");
            return;
        }

        const form = document.getElementById('bundleCheckoutForm');
        const selectedSize = document.getElementById('selectedSizeInput').value || 'M';

        if (actionType === 'buy') {
            form.action = `${baseUrl}/dashboard/checkout`;
            form.submit();
        } else if (actionType === 'cart') {
            const formData = new FormData(form);
            formData.append('size', selectedSize);

            fetch(`${baseUrl}/dashboard/addToCart`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData
            })
            .then(async res => {
                let data = {};
                try {
                    data = await res.json();
                } catch (parseErr) {
                    throw new Error('Gagal memproses respons server.');
                }
                if (!res.ok || data.status !== 'success') {
                    throw new Error(data.message || 'Gagal menambahkan bundle ke keranjang.');
                }
                window.location.href = `${baseUrl}/dashboard/cart`;
            })
            .catch(err => {
                console.error(err);
                alert(err.message || 'Terjadi kesalahan koneksi.');
            });
        }
    }
</script>

<?= $this->endSection() ?>
