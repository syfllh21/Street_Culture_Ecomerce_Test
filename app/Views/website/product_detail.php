<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<?php
if (!function_exists('rupiah')) {
    function rupiah($angka)
    {
        return 'Rp ' . number_format($angka ?? 0, 0, ',', '.');
    }
}

$cleanBundleDeals = [];
if (!empty($bundleDeals)) {
    foreach ($bundleDeals as $item) {
        if ((string) $item['bundle_product_id'] !== (string) $id_produk) {
            $cleanBundleDeals[] = $item;
        }
    }
}
$isOutOfStock = isset($stok) && $stok <= 0;

// Cek apakah produk merupakan kategori Accessories (Aksesoris)
$isAccessories = (
    (isset($kategori) && stripos($kategori, 'accessories') !== false) ||
    (isset($product['nama_kategori']) && stripos($product['nama_kategori'], 'accessories') !== false) ||
    (isset($product['kategori']) && stripos($product['kategori'], 'accessories') !== false) ||
    (isset($product['sizes']) && strtoupper(trim($product['sizes'])) === 'ALL SIZE')
);

// Siapkan galeri thumbnail secara dinamis sesuai foto yang benar-benar ada di halaman Admin
$imgUtama = basename(trim((string) (!empty($foto_utama) ? $foto_utama : (!empty($product['gambar']) ? $product['gambar'] : ($images[0] ?? 'default.png')))));
if ($imgUtama === '') {
    $imgUtama = 'default.png';
}

$imgBelakangRaw = basename(trim((string) (!empty($foto_belakang) ? $foto_belakang : (!empty($product['foto_belakang']) ? $product['foto_belakang'] : (!empty($product['gambar2']) ? $product['gambar2'] : '')))));
$imgDetailRaw   = basename(trim((string) (!empty($foto_detail) ? $foto_detail : (!empty($product['foto_detail']) ? $product['foto_detail'] : (!empty($product['gambar3']) ? $product['gambar3'] : '')))));

$gallery = [
    [
        'label' => 'Utama',
        'src'   => base_url('uploads/produk/' . $imgUtama),
    ],
];
$seenFiles = [$imgUtama];

if ($imgBelakangRaw !== '' && !in_array($imgBelakangRaw, $seenFiles, true) && is_file(FCPATH . 'uploads/produk/' . $imgBelakangRaw)) {
    $gallery[] = [
        'label' => 'Tampak lain',
        'src'   => base_url('uploads/produk/' . $imgBelakangRaw),
    ];
    $seenFiles[] = $imgBelakangRaw;
}

if ($imgDetailRaw !== '' && !in_array($imgDetailRaw, $seenFiles, true) && is_file(FCPATH . 'uploads/produk/' . $imgDetailRaw)) {
    $gallery[] = [
        'label' => 'Detail',
        'src'   => base_url('uploads/produk/' . $imgDetailRaw),
    ];
    $seenFiles[] = $imgDetailRaw;
}

$mainImgSrc = $gallery[0]['src'];
?>

<section class="product-detail-section">
    <div class="container" style="max-width: 1200px;">

        <!-- 1. BREADCRUMBS & HEADER (CLEAN & RINGKAS) -->
        <nav aria-label="breadcrumb" class="sc-breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item">
                    <a href="<?= base_url('/') ?>">Home</a>
                </li>
                <span class="breadcrumb-separator">/</span>
                <li class="breadcrumb-item">
                    <?php if (!empty($kategori)): ?>
                        <a href="<?= esc(base_url('category/' . strtolower($kategori)), 'attr') ?>"><?= esc($kategori) ?></a>
                    <?php else: ?>
                        <a href="<?= base_url('catalog') ?>">Catalog</a>
                    <?php endif; ?>
                </li>
                <span class="breadcrumb-separator">/</span>
                <li class="breadcrumb-item active breadcrumb-active" aria-current="page">
                    <?= esc($title) ?>
                </li>
            </ol>
        </nav>

        <div class="row g-5 align-items-start">

            <!-- 2. GALERI FOTO PRODUK (KOLOM KIRI) -->
            <div class="col-12 col-md-6">
                <!-- Foto Utama Besar -->
                <div class="product-main-image-frame position-relative">
                    <?php if ($isOutOfStock): ?>
                        <div class="position-absolute top-0 start-0 m-3" style="z-index: 10;">
                            <span class="badge bg-black text-white rounded-0 px-3 py-1.5 text-uppercase fw-bold font-monospace" style="font-size: 11px; letter-spacing: 2px; border: 1px solid rgba(255,255,255,0.4);">
                                SOLD OUT
                            </span>
                        </div>
                    <?php endif; ?>
                    <img id="activeProductImg" 
                         src="<?= esc($mainImgSrc, 'attr') ?>" 
                         alt="<?= esc($title) ?>" 
                         class="img-fluid <?= $isOutOfStock ? 'opacity-50 grayscale' : '' ?>" 
                         style="<?= $isOutOfStock ? 'filter: grayscale(100%); opacity: 0.5;' : '' ?>"
                         onerror="this.onerror=null;this.src='<?= base_url('assets/img/brand-link1.png') ?>';">
                </div>

                <!-- Thumbnail di Bawah Foto Utama: hanya tampil sesuai foto yang tersedia di Admin -->
                <?php if (count($gallery) > 1): ?>
                    <div class="row g-2">
                        <?php foreach ($gallery as $idx => $thumb): ?>
                            <div class="col-4">
                                <button type="button" 
                                        class="thumbnail-slot <?= $idx === 0 ? 'active-thumb' : '' ?>" 
                                        onclick="switchThumbnail('<?= esc($thumb['src'], 'js') ?>', this)">
                                    <div class="thumbnail-img-box">
                                        <img src="<?= esc($thumb['src'], 'attr') ?>" 
                                             alt="<?= esc($thumb['label']) ?>" 
                                             onerror="this.onerror=null;this.src='<?= base_url('assets/img/brand-link1.png') ?>';">
                                    </div>
                                    <div class="thumbnail-label">
                                        <?= esc($thumb['label']) ?>
                                    </div>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 3. INFORMASI PRODUK & FORMULIR PEMBELIAN (KOLOM KANAN) -->
            <div class="col-12 col-md-6">
                <div class="product-info-panel">

                    <!-- Nama Produk -->
                    <h1 class="product-title-heading">
                        <?= esc($title) ?>
                    </h1>

                    <!-- Rating Ringkas (Module 11) -->
                    <?php if (!empty($ratingSummary['total_ulasan'])): ?>
                        <div class="d-flex align-items-center gap-2 mb-3" style="font-size: 12px;">
                            <div class="text-warning">
                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                    <i class="bi <?= ($s <= round($ratingSummary['avg_rating'])) ? 'bi-star-fill text-warning' : 'bi-star text-muted' ?>"></i>
                                <?php endfor; ?>
                            </div>
                            <span class="fw-bold font-monospace text-dark"><?= number_format($ratingSummary['avg_rating'], 1) ?></span>
                            <span class="text-muted">·</span>
                            <a href="#seksiUlasan" class="text-muted text-decoration-none" style="font-size: 11px;">
                                (<?= $ratingSummary['total_ulasan'] ?> ulasan)
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="d-flex align-items-center gap-2 mb-3 text-muted" style="font-size: 11px;">
                            <div class="text-muted opacity-50">
                                <i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i><i class="bi bi-star"></i>
                            </div>
                            <span class="text-muted">Belum ada ulasan</span>
                        </div>
                    <?php endif; ?>

                    <!-- Tampilan Harga (Mendukung Promo Diskon Aktif) -->
                    <div class="product-price-wrapper">
                        <?php if (!empty($diskon['is_diskon'])): ?>
                            <span class="product-price-current product-price-discounted">
                                <?= rupiah($diskon['harga_final']) ?>
                            </span>
                            <span class="product-price-original">
                                <?= rupiah($diskon['harga_asli']) ?>
                            </span>
                            <span class="product-discount-badge">
                                <?= esc($diskon['badge_text']) ?>
                            </span>
                        <?php else: ?>
                            <span class="product-price-current">
                                <?= rupiah($mainPrice) ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Formulir Pembelian -->
                    <form id="productForm">
                        <input type="hidden" id="productId" value="<?= $id_produk ?? '' ?>">

                        <!-- Baris Input Ukuran & Jumlah Berdampingan -->
                        <div class="row g-3 align-items-start mb-4">
                            <!-- Dropdown Select Ukuran / Info ALL SIZE -->
                            <div class="col-7">
                                <label for="sizeSelect" class="form-section-label">
                                    UKURAN
                                </label>
                                <?php if ($isAccessories): ?>
                                    <div class="sc-size-allsize d-flex align-items-center gap-2 pt-1 pb-1">
                                        <span class="badge bg-black text-white px-3 py-2 text-uppercase fw-bold" style="font-size: 11px; letter-spacing: 1.5px; border-radius: 0;">
                                            ALL SIZE
                                        </span>
                                        <span class="text-muted small" style="font-size: 11px;">(One Size)</span>
                                    </div>
                                    <input type="hidden" name="size" id="sizeSelect" value="ALL SIZE">
                                    <small class="sc-field-helper">Aksesoris memiliki satu ukuran standar (All Size).</small>
                                <?php else: ?>
                                    <select name="size" id="sizeSelect" class="form-select sc-select-size" <?= $isOutOfStock ? 'disabled' : '' ?>>
                                        <option value="" disabled selected>Pilih ukuran</option>
                                        <?php foreach ($sizes as $size): ?>
                                            <option value="<?= esc($size) ?>"><?= esc($size) ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <small class="sc-field-helper">Opsi dan panduan ukuran pakaian.</small>
                                    <div id="sizeValidationAlert" class="text-danger small mt-1 d-none" style="font-size: 11px; font-weight: 600;">
                                        <i class="bi bi-exclamation-circle me-1"></i> Pilih ukuran terlebih dahulu
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Counter Selector Jumlah -->
                            <div class="col-5">
                                <label class="form-section-label">
                                    JUMLAH
                                </label>
                                <div class="sc-qty-counter">
                                    <button class="sc-qty-btn" type="button" id="btnMinus" <?= $isOutOfStock ? 'disabled' : '' ?>>-</button>
                                    <input type="number" 
                                           id="qtyInput" 
                                           name="qty" 
                                           class="sc-qty-input" 
                                           value="1" 
                                           min="1" 
                                           max="<?= max(1, (int)$stok) ?>" 
                                           readonly>
                                    <button class="sc-qty-btn" type="button" id="btnPlus" <?= $isOutOfStock ? 'disabled' : '' ?>>+</button>
                                </div>
                            </div>
                        </div>

                        <!-- Tombol CTA (Sejajar Horizontal 2 Kolom / Full Width Disabled saat Stok Habis) -->
                        <div class="row g-3 mb-4">
                            <?php if ($isOutOfStock): ?>
                                <div class="col-12">
                                    <button type="button" 
                                            class="btn-sc-cart w-100 py-3 text-uppercase fw-bold" 
                                            style="background: #E5E7EB; color: #6B7280; border: 1px solid #D1D5DB; cursor: not-allowed; letter-spacing: 1.5px; opacity: 0.6;" 
                                            disabled>
                                        OUT OF STOCK
                                    </button>
                                </div>
                            <?php else: ?>
                                <div class="col-6">
                                    <button type="button" 
                                            onclick="handleTransaction('cart')" 
                                            class="btn-sc-cart">
                                        ADD TO CART
                                    </button>
                                </div>
                                <div class="col-6">
                                    <button type="button" 
                                            onclick="handleTransaction('buy')" 
                                            class="btn-sc-buy">
                                        BUY NOW
                                    </button>
                                </div>
                            <?php endif; ?>
                        </div>
                    </form>

                    <!-- Garis Pemisah Tipis Horizontal -->
                    <hr class="product-detail-divider">

                    <!-- Bagian Deskripsi & Informasi Produk -->
                    <div class="product-descriptions-accordion">
                        <!-- 1. DESKRIPSI -->
                        <div class="mb-4">
                            <h3 class="detail-section-title">DESKRIPSI</h3>
                            <div class="detail-section-body">
                                <?= nl2br(esc($deskripsi ?? '- Koleksi streetwear esensial dari Street Culture Market.')) ?>
                            </div>
                        </div>

                        <!-- Garis Pemisah Tipis Horizontal -->
                        <hr class="product-detail-divider">

                        <!-- 2. INFORMASI PRODUK -->
                        <div class="mb-2">
                            <h3 class="detail-section-title">INFORMASI PRODUK</h3>
                            <div class="detail-section-body">
                                <p class="mb-1"><strong>Material:</strong> <?= esc($bahan ?? 'Heavyweight 18s 100% Cotton Preshrunk') ?></p>
                                <p class="mb-1"><strong>Graphic:</strong> Plastisol Screenprint High Density</p>
                                <p class="mb-0"><strong>Perawatan:</strong> Cuci dengan air dingin, jangan gunakan pemutih, setrika dari bagian dalam.</p>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <!-- 4. BAGIAN REKOMENDASI BUNDLE (STATIS 3 KOLOM LEBAR PENUH) -->
        <?php if (!empty($cleanBundleDeals)): ?>
            <div class="mt-5 pt-4 border-top" style="border-color: #E5E7EB;">
                <h2 class="h5 fw-bold text-uppercase mb-3" style="letter-spacing: 0.05em; color: #111827;">
                    REKOMENDASI BUNDLE
                </h2>
                
                <div class="bundle-recommendation-card">
                    <div class="row g-4 align-items-center">
                        
                        <!-- Kolom Kiri: Foto Preview Outfit/Bundle (Aspect Ratio Persegi) -->
                        <div class="col-12 col-md-3 col-lg-3 text-center">
                            <div class="bundle-preview-box">
                                <?php 
                                $bImg = !empty($cleanBundleDeals[0]['bundle_image']) ? $cleanBundleDeals[0]['bundle_image'] : ($cleanBundleDeals[0]['gambar_asli_produk'] ?? 'default.jpg');
                                $bImgUrl = (!empty($cleanBundleDeals[0]['bundle_image']) && file_exists(FCPATH . 'uploads/bundle/' . $cleanBundleDeals[0]['bundle_image']))
                                    ? base_url('uploads/bundle/' . $cleanBundleDeals[0]['bundle_image'])
                                    : base_url('uploads/produk/' . (!empty($cleanBundleDeals[0]['gambar_asli_produk']) ? $cleanBundleDeals[0]['gambar_asli_produk'] : $bImg));
                                ?>
                                <img src="<?= esc($bImgUrl, 'attr') ?>" 
                                     alt="Preview Bundle" 
                                     onerror="this.onerror=null;this.src='<?= base_url('assets/img/brand-link1.png') ?>';">
                            </div>
                        </div>

                        <!-- Kolom Tengah: Teks Pembuka & Daftar Item Bundle -->
                        <div class="col-12 col-md-5 col-lg-5">
                            <p class="text-muted mb-3" style="font-size: 13px;">
                                Paket outfit lengkap (produk utama + <?= count($cleanBundleDeals) ?> item pelengkap):
                            </p>
                            <ul class="bundle-items-list">
                                <?php 
                                $mainOrigPrice = (int) ($product['harga'] ?? 0);
                                $mainHasDisc   = !empty($diskon['is_diskon']);
                                $mainFinalP    = $mainHasDisc ? (int) $diskon['harga_final'] : $mainOrigPrice;

                                $totalBundlePrice    = $mainFinalP;
                                $totalBundleOriginal = $mainOrigPrice;
                                $bundleHasDiscount   = $mainHasDisc;
                                ?>
                                <li class="bundle-item-row">
                                    <span class="fw-medium text-dark text-uppercase" style="letter-spacing: 0.02em;">
                                        <?= esc($product['nama_produk']) ?> <span class="text-muted" style="font-size: 10px;">(UTAMA)</span>
                                    </span>
                                    <span class="ms-2 text-nowrap">
                                        <?php if ($mainHasDisc): ?>
                                            <span class="text-muted text-decoration-line-through me-1" style="font-size: 11px;">
                                                <?= rupiah($mainOrigPrice) ?>
                                            </span>
                                            <span class="fw-bold text-danger">
                                                <?= rupiah($mainFinalP) ?>
                                            </span>
                                        <?php else: ?>
                                            <span class="fw-bold text-dark">
                                                <?= rupiah($mainFinalP) ?>
                                            </span>
                                        <?php endif; ?>
                                    </span>
                                </li>
                                <?php
                                foreach ($cleanBundleDeals as $bItem): 
                                    $itemPrice = !empty($bItem['diskon']['is_diskon']) ? (int)$bItem['diskon']['harga_final'] : (int)$bItem['harga'];
                                    $itemOriginal = (int)$bItem['harga'];
                                    $totalBundlePrice += $itemPrice;
                                    $totalBundleOriginal += $itemOriginal;
                                    if (!empty($bItem['diskon']['is_diskon'])) {
                                        $bundleHasDiscount = true;
                                    }
                                ?>
                                    <li class="bundle-item-row">
                                        <span class="fw-medium text-dark text-uppercase" style="letter-spacing: 0.02em;">
                                            <?= esc($bItem['nama_produk']) ?>
                                        </span>
                                        <span class="ms-2 text-nowrap">
                                            <?php if (!empty($bItem['diskon']['is_diskon'])): ?>
                                                <span class="text-muted text-decoration-line-through me-1" style="font-size: 11px;">
                                                    <?= rupiah($itemOriginal) ?>
                                                </span>
                                                <span class="fw-bold text-danger">
                                                    <?= rupiah($itemPrice) ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="fw-bold text-dark">
                                                    <?= rupiah($itemPrice) ?>
                                                </span>
                                            <?php endif; ?>
                                        </span>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>

                        <!-- Kolom Kanan: Total Bundle, Keterangan, & Tombol Outline -->
                        <div class="col-12 col-md-4 col-lg-4">
                            <div class="bundle-summary-column">
                                <span class="text-uppercase fw-bold text-muted mb-1" style="font-size: 11px; letter-spacing: 0.08em;">
                                    TOTAL BUNDLE
                                </span>
                                <div class="mb-2">
                                    <?php if ($bundleHasDiscount): ?>
                                        <div class="text-muted text-decoration-line-through" style="font-size: 13px;">
                                            <?= rupiah($totalBundleOriginal) ?>
                                        </div>
                                        <div class="fw-extrabold text-danger" style="font-size: 24px; letter-spacing: -0.02em;">
                                            <?= rupiah($totalBundlePrice) ?>
                                        </div>
                                    <?php else: ?>
                                        <div class="fw-extrabold text-dark" style="font-size: 24px; letter-spacing: -0.02em;">
                                            <?= rupiah($totalBundlePrice) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <p class="text-muted mb-3" style="font-size: 11px; line-height: 1.4;">
                                    Sudah termasuk <?= esc($product['nama_produk']) ?> + <?= count($cleanBundleDeals) ?> item pelengkap.
                                </p>
                                <a href="<?= base_url('home/bundle_detail/' . $cleanBundleDeals[0]['bundle_rel_id']) ?>" 
                                   class="btn btn-outline-dark rounded-0 fw-bold py-2 px-3 text-center text-uppercase" 
                                   style="font-size: 11px; letter-spacing: 0.08em;">
                                    VIEW BUNDLE DETAIL
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- SEKSI CROSS-SELLING: COMPLETE YOUR LOOK -->
        <?php if (!empty($crossSell)): ?>
            <div class="mt-5 pt-5 border-top" style="border-color: #E5E7EB;">
                <div class="d-flex justify-content-between align-items-end mb-4">
                    <div>
                        <span class="text-muted d-block mb-1" style="font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase;">RECOMMENDED PAIRING</span>
                        <h2 class="h5 fw-bold m-0" style="letter-spacing: 0.05em; text-transform: uppercase;">COMPLETE YOUR LOOK</h2>
                    </div>
                    <a href="<?= base_url('catalog') ?>" class="text-dark text-decoration-none fw-bold" style="font-size: 11px; letter-spacing: 0.08em;">
                        SEE ALL &rarr;
                    </a>
                </div>

                <div class="row g-4">
                    <?php foreach ($crossSell as $cs): ?>
                        <?php $csSoldOut = (int)($cs['stok'] ?? 0) <= 0; ?>
                        <div class="col-12 col-sm-6 col-md-4">
                            <a href="<?= base_url('detail/' . $cs['id']) ?>" class="text-decoration-none text-dark d-block h-100">
                                <div class="border h-100 d-flex flex-column sc-card-hover-trigger" style="border-color: #E5E7EB; background: #FFFFFF; transition: transform 0.2s, box-shadow 0.2s;">
                                    <div class="position-relative">
                                        <?php if ($csSoldOut): ?>
                                            <span class="badge bg-black text-white rounded-0 position-absolute top-0 start-0 m-2 px-2 py-1 text-uppercase fw-bold font-monospace" style="font-size: 10px; letter-spacing: 1.5px; z-index: 5; border: 1px solid rgba(255,255,255,0.4);">
                                                SOLD OUT
                                            </span>
                                        <?php elseif (!empty($cs['diskon']['is_diskon'])): ?>
                                            <span class="badge bg-danger rounded-0 position-absolute top-0 start-0 m-2 fw-bold" style="font-size: 10px; letter-spacing: 0.05em; z-index: 5;">
                                                <?= esc($cs['diskon']['badge_text'] ?? 'PROMO') ?>
                                            </span>
                                        <?php endif; ?>
                                        <?= view('website/partials/product_media_hover', [
                                            'product'      => $cs,
                                            'isSoldOut'    => $csSoldOut,
                                            'wrapperClass' => '',
                                        ]) ?>
                                        <?php if (!empty($cs['nama_kategori'])): ?>
                                            <span class="position-absolute bottom-0 start-0 m-2 px-2 py-1 bg-white border text-muted fw-bold" style="font-size: 9px; letter-spacing: 0.08em; text-transform: uppercase; border-color: #E5E7EB; z-index: 5;">
                                                <?= esc($cs['nama_kategori']) ?>
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <div class="p-3 d-flex flex-column flex-grow-1 justify-content-between border-top" style="border-color: #E5E7EB;">
                                        <div>
                                            <h3 class="fw-bold mb-1" style="font-size: 13px; letter-spacing: 0.04em; text-transform: uppercase; line-height: 1.4;">
                                                <?= esc($cs['nama_produk']) ?>
                                            </h3>
                                        </div>
                                        <div class="mt-2 pt-2 d-flex align-items-center justify-content-between">
                                            <div>
                                                <?php if (!empty($cs['diskon']['is_diskon'])): ?>
                                                    <span class="text-danger fw-bold" style="font-size: 13px;">
                                                        <?= rupiah($cs['diskon']['harga_final']) ?>
                                                    </span>
                                                    <span class="text-muted text-decoration-line-through ms-1" style="font-size: 11px;">
                                                        <?= rupiah($cs['harga']) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="fw-bold" style="font-size: 13px;">
                                                        <?= rupiah($cs['harga']) ?>
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                            <span class="btn btn-outline-dark rounded-0 px-2 py-1" style="font-size: 10px; letter-spacing: 0.05em;">
                                                VIEW &rarr;
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- SEKSI ULASAN PELANGGAN & SOCIAL PROOF (MODULE 11) -->
        <div id="seksiUlasan" class="mt-5 pt-5 border-top" style="border-color: #E5E7EB;">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-end mb-4 gap-2">
                <div>
                    <span class="text-muted d-block mb-1" style="font-size: 11px; letter-spacing: 0.15em; text-transform: uppercase;">
                        VERIFIED TESTIMONIALS
                    </span>
                    <h2 class="h5 fw-bold m-0" style="letter-spacing: 0.05em; text-transform: uppercase;">
                        ULASAN PELANGGAN
                    </h2>
                </div>
                <div class="text-muted small" style="font-size: 11px;">
                    <i class="bi bi-patch-check-fill text-dark me-1"></i> Ulasan asli dari pembeli terverifikasi
                </div>
            </div>

            <!-- Ringkasan Skor Rating -->
            <div class="p-4 mb-4 border" style="background: #FAFAFA; border-color: #E5E7EB;">
                <div class="row align-items-center g-3">
                    <div class="col-12 col-md-4 text-center text-md-start border-end-md" style="border-color: #E5E7EB;">
                        <div class="d-flex align-items-center justify-content-center justify-content-md-start gap-3">
                            <span class="fw-bold font-monospace text-dark" style="font-size: 40px; line-height: 1;">
                                <?= !empty($ratingSummary['avg_rating']) ? number_format($ratingSummary['avg_rating'], 1) : '0.0' ?>
                            </span>
                            <div>
                                <div class="text-warning mb-1" style="font-size: 15px;">
                                    <?php
                                        $avgR = !empty($ratingSummary['avg_rating']) ? round($ratingSummary['avg_rating']) : 0;
                                        for ($st = 1; $st <= 5; $st++):
                                    ?>
                                        <i class="bi <?= ($st <= $avgR) ? 'bi-star-fill text-warning' : 'bi-star text-muted' ?>"></i>
                                    <?php endfor; ?>
                                </div>
                                <span class="text-muted d-block" style="font-size: 11px; letter-spacing: 0.05em; text-transform: uppercase;">
                                    <?= !empty($ratingSummary['total_ulasan']) ? 'Berdasarkan ' . $ratingSummary['total_ulasan'] . ' ulasan' : 'Belum ada penilaian' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-8">
                        <p class="text-muted small m-0 ps-md-3" style="font-size: 12px; line-height: 1.6;">
                            Street Culture mengutamakan keaslian kualitas bahan katun, kerapian jahitan, dan kenyamanan pemakaian streetwear. Semua ulasan ditulis secara langsung oleh pembeli setelah pesanan selesai diterima.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Daftar Komentar Ulasan -->
            <?php if (!empty($ulasanList)): ?>
                <div class="row g-3">
                    <?php foreach ($ulasanList as $u): ?>
                        <?php
                            // Masking nama pembeli, contoh: "Zidan Syahputra" -> "Zidan S." (AC-04)
                            $rawName = trim((string)($u['user_name'] ?? 'Pelanggan'));
                            $parts = explode(' ', $rawName);
                            if (count($parts) > 1) {
                                $maskedName = $parts[0] . ' ' . mb_strtoupper(mb_substr($parts[1], 0, 1)) . '.';
                            } else {
                                $maskedName = $rawName;
                            }
                            $initial = mb_strtoupper(mb_substr($rawName, 0, 1));
                        ?>
                        <div class="col-12 col-md-6">
                            <div class="p-3 border h-100 d-flex flex-column justify-content-between" style="border-color: #E5E7EB; background: #FFFFFF;">
                                <div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-0 bg-dark text-white d-flex align-items-center justify-content-center fw-bold" style="width: 28px; height: 28px; font-size: 11px;">
                                                <?= $initial ?>
                                            </div>
                                            <div>
                                                <span class="fw-bold text-dark d-block" style="font-size: 12px; letter-spacing: 0.02em;">
                                                    <?= esc($maskedName) ?>
                                                </span>
                                                <span class="badge border border-dark text-dark rounded-0 fw-semibold" style="font-size: 9px; padding: 1px 4px; letter-spacing: 0.05em;">
                                                    VERIFIED BUYER
                                                </span>
                                            </div>
                                        </div>
                                        <div class="text-end">
                                            <div class="text-warning mb-1" style="font-size: 12px;">
                                                <?php for ($s = 1; $s <= 5; $s++): ?>
                                                    <i class="bi <?= ($s <= (int)$u['rating']) ? 'bi-star-fill text-warning' : 'bi-star text-muted' ?>"></i>
                                                <?php endfor; ?>
                                            </div>
                                            <span class="text-muted d-block font-monospace" style="font-size: 10px;">
                                                <?= date('d M Y', strtotime($u['created_at'])) ?>
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-secondary small mb-0 mt-2" style="font-size: 12px; line-height: 1.6;">
                                        "<?= esc($u['komentar']) ?>"
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <!-- AC-05: Empty State Produk Belum Ada Ulasan -->
                <div class="border p-5 text-center" style="border-color: #E5E7EB; background: #FAFAFA;">
                    <div class="mb-2 text-muted">
                        <i class="bi bi-chat-left-quote" style="font-size: 28px;"></i>
                    </div>
                    <h3 class="fw-bold text-dark mb-1" style="font-size: 13px; letter-spacing: 0.05em; text-transform: uppercase;">
                        Belum ada ulasan untuk produk ini.
                    </h3>
                    <p class="text-muted small mb-0" style="font-size: 12px;">
                        Jadilah yang pertama memberikan ulasan setelah melakukan pembelian dan menerima pesanan Anda!
                    </p>
                </div>
            <?php endif; ?>
        </div>

<!-- JAVASCRIPT FUNGSIONAL -->
<script>
    // 1. Switch Foto Utama saat Thumbnail Diklik
    function switchThumbnail(src, btn) {
        const mainImg = document.getElementById('activeProductImg');
        if (mainImg) {
            mainImg.style.opacity = '0.4';
            setTimeout(() => {
                mainImg.src = src;
                mainImg.style.opacity = '1';
            }, 120);
        }
        document.querySelectorAll('.thumbnail-slot').forEach(b => {
            b.classList.remove('active-thumb');
        });
        btn.classList.add('active-thumb');
    }

    // 2. Quantity Counter JS (+ / -)
    document.addEventListener("DOMContentLoaded", function () {
        const qtyInput = document.getElementById('qtyInput');
        const btnMinus = document.getElementById('btnMinus');
        const btnPlus = document.getElementById('btnPlus');

        if (btnMinus && qtyInput) {
            btnMinus.addEventListener('click', function () {
                let current = parseInt(qtyInput.value) || 1;
                if (current > 1) {
                    qtyInput.value = current - 1;
                }
            });
        }

        if (btnPlus && qtyInput) {
            btnPlus.addEventListener('click', function () {
                let current = parseInt(qtyInput.value) || 1;
                let max = parseInt(qtyInput.getAttribute('max')) || 999;
                if (current < max) {
                    qtyInput.value = current + 1;
                }
            });
        }
    });

    // 3. Handling Transaksi (Add to Cart & Buy Now)
    window.handleTransaction = function (type) {
        if (<?= $isOutOfStock ? 'true' : 'false' ?>) {
            alert("Maaf, produk ini sedang habis (OUT OF STOCK)!");
            return;
        }
        const productId = document.getElementById('productId')?.value;
        const baseUrl = "<?= rtrim(base_url(), '/') ?>";
        const sizeSelect = document.getElementById('sizeSelect');
        const qtyInput = document.getElementById('qtyInput');
        const alertBox = document.getElementById('sizeValidationAlert');
        const isAccessories = <?= $isAccessories ? 'true' : 'false' ?>;

        let selectedSize = sizeSelect ? sizeSelect.value : '';
        if (isAccessories && !selectedSize) {
            selectedSize = 'ALL SIZE';
        }
        const selectedQty = qtyInput ? (parseInt(qtyInput.value) || 1) : 1;

        if (!selectedSize) {
            if (alertBox) alertBox.classList.remove('d-none');
            alert("Pilih ukuran terlebih dahulu");
            if (sizeSelect) sizeSelect.focus();
            return;
        } else {
            if (alertBox) alertBox.classList.add('d-none');
        }

        if (type === 'buy') {
            // Direct Buy Now -> Submit ke Checkout POST
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `${baseUrl}/dashboard/checkout`;

            const fields = {
                'product_id': productId,
                'size': selectedSize,
                'qty': selectedQty,
                'package_type': 'standard',
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>'
            };

            for (const key in fields) {
                const input = document.createElement('input');
                input.type = 'hidden'; 
                input.name = key; 
                input.value = fields[key];
                form.appendChild(input);
            }
            document.body.appendChild(form);
            form.submit();

        } else if (type === 'cart') {
            // Add to Cart via AJAX
            const formData = new FormData();
            formData.append('product_id', productId);
            formData.append('size', selectedSize);
            formData.append('qty', selectedQty);
            formData.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');

            fetch(`${baseUrl}/dashboard/addToCart`, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    '<?= config('Security')->headerName ?>': '<?= csrf_hash() ?>'
                },
                body: formData
            })
            .then(response => response.json())
            .then(res => {
                if (res.status === 'success') {
                    window.location.href = `${baseUrl}/dashboard/cart`;
                } else {
                    alert(res.message || "Gagal menambahkan produk ke keranjang!");
                    if (res.message && res.message.toLowerCase().includes("login")) {
                        window.location.href = `${baseUrl}/login`;
                    }
                }
            })
            .catch(err => {
                console.error("Error:", err);
                alert("Silakan login terlebih dahulu untuk menambahkan ke keranjang.");
                window.location.href = `${baseUrl}/login`;
            });
        }
    };
</script>

<?= $this->endSection() ?>