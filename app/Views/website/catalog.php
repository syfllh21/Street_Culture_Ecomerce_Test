<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="py-5">
    <div class="container" style="max-width: 1440px;">

        <!-- HEADER KATALOG & PENCARIAN -->
        <div class="text-center mb-5">
            <h1 class="sc-title-section mb-2"><?= esc($title ?? 'CATALOG') ?></h1>
            <p class="sc-eyebrow mb-4">ORIGINAL STREETWEAR APPAREL & ACCESSORIES</p>

            <!-- KOTAK PENCARIAN (BRUTALIST MONOKROM) -->
            <div class="mx-auto" style="max-width: 540px;">
                <form action="<?= current_url() ?>" method="GET" id="searchCatalogForm">
                    <?php if (!empty($activeCategory) && $activeCategory !== 'all' && current_url() === base_url('catalog')): ?>
                        <input type="hidden" name="category" value="<?= esc($activeCategory) ?>">
                    <?php endif; ?>
                    <?php if (!empty($sort)): ?>
                        <input type="hidden" name="sort" value="<?= esc($sort) ?>">
                    <?php endif; ?>
                    <div class="sc-search-group">
                        <input type="text" name="search" id="catalogSearchInput" class="sc-search-input" 
                               placeholder="CARI PRODUK (HOMIES, PANTS, HAT)..." 
                               value="<?= esc($keyword ?? '') ?>" autocomplete="off" spellcheck="false">
                        <button class="sc-search-btn" type="submit" aria-label="Cari Produk">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <!-- KATEGORI FILTER TABS -->
            <div class="d-flex justify-content-center flex-wrap gap-2 mt-4">
                <a href="<?= base_url('catalog') . (!empty($sort) ? '?sort=' . esc($sort) : '') ?>" 
                   class="<?= empty($activeCategory) || $activeCategory === 'all' ? 'btn-sc-solid' : 'btn-sc-outline' ?>" 
                   style="padding: 8px 18px; font-size: 11px;">
                    ALL PRODUCTS
                </a>
                <a href="<?= base_url('category/tshirt') . (!empty($sort) ? '?sort=' . esc($sort) : '') ?>" 
                   class="<?= (!empty($activeCategory) && strtolower($activeCategory) === 't-shirt') ? 'btn-sc-solid' : 'btn-sc-outline' ?>" 
                   style="padding: 8px 18px; font-size: 11px;">
                    T-SHIRT
                </a>
                <a href="<?= base_url('category/pants') . (!empty($sort) ? '?sort=' . esc($sort) : '') ?>" 
                   class="<?= (!empty($activeCategory) && strtolower($activeCategory) === 'pants') ? 'btn-sc-solid' : 'btn-sc-outline' ?>" 
                   style="padding: 8px 18px; font-size: 11px;">
                    PANTS
                </a>
                <a href="<?= base_url('category/accessories') . (!empty($sort) ? '?sort=' . esc($sort) : '') ?>" 
                   class="<?= (!empty($activeCategory) && strtolower($activeCategory) === 'accessories') ? 'btn-sc-solid' : 'btn-sc-outline' ?>" 
                   style="padding: 8px 18px; font-size: 11px;">
                    ACCESSORIES
                </a>
            </div>

            <!-- STATUS PENCARIAN -->
            <?php if (!empty($keyword)): ?>
                <div class="mt-4">
                    <span class="text-xs text-muted">
                        MENAMPILKAN HASIL UNTUK: <strong>"<?= esc($keyword) ?>"</strong>
                    </span>
                    <?php
                    $clearParams = request()->getGet();
                    unset($clearParams['search']);
                    $clearUrl = current_url() . (!empty($clearParams) ? '?' . http_build_query($clearParams) : '');
                    ?>
                    <a href="<?= esc($clearUrl) ?>" class="text-xs text-danger ms-2 text-decoration-none font-weight-bold">
                        <i class="bi bi-x"></i> RESET
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <!-- TOOLBAR: TOTAL PRODUK & FILTER PENGURUTAN (SORTING) -->
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pb-3 mb-4 border-bottom border-dark border-1">
            <div class="sc-eyebrow text-dark mb-0" style="font-size: 11px; letter-spacing: 0.12em;">
                MENAMPILKAN: <strong><?= count($products ?? []) ?></strong> PRODUK
            </div>

            <div class="d-flex align-items-center gap-2">
                <label for="catalogSortSelect" class="sc-eyebrow text-muted mb-0" style="font-size: 11px; letter-spacing: 0.1em;">
                    URUTKAN:
                </label>
                <?php
                $queryParams = request()->getGet();

                $paramsDefault = $queryParams;
                unset($paramsDefault['sort']);
                $urlDefault = current_url() . (!empty($paramsDefault) ? '?' . http_build_query($paramsDefault) : '');

                $paramsAsc = array_merge($queryParams, ['sort' => 'price_asc']);
                $urlAsc = current_url() . '?' . http_build_query($paramsAsc);

                $paramsDesc = array_merge($queryParams, ['sort' => 'price_desc']);
                $urlDesc = current_url() . '?' . http_build_query($paramsDesc);
                ?>
                <select id="catalogSortSelect" 
                        class="form-select form-select-sm rounded-0 border-dark text-uppercase bg-white" 
                        style="width: auto; min-width: 220px; font-family: var(--sc-font-main, 'Inter', sans-serif); font-size: 11px; font-weight: 600; letter-spacing: 0.08em; padding: 7px 32px 7px 12px; cursor: pointer; border-radius: 0 !important;"
                        onchange="location = this.value;">
                    <option value="<?= esc($urlDefault) ?>" <?= empty($sort) ? 'selected' : '' ?>>
                        Terbaru (Default)
                    </option>
                    <option value="<?= esc($urlAsc) ?>" <?= ($sort ?? '') === 'price_asc' ? 'selected' : '' ?>>
                        Harga: Terendah
                    </option>
                    <option value="<?= esc($urlDesc) ?>" <?= ($sort ?? '') === 'price_desc' ? 'selected' : '' ?>>
                        Harga: Tertinggi
                    </option>
                </select>
            </div>
        </div>

        <!-- GRID PRODUK -->
        <?php if (!empty($products)): ?>
            <div class="row g-4 mb-5">
                <?php foreach ($products as $p): ?>
                    <?php 
                    $isSoldOut = (int)($p['stok'] ?? 0) <= 0;
                    $imgName = $p['gambar'] ?: 'default.jpg';
                    $imgPath = base_url('uploads/produk/' . $imgName);
                    ?>
                    <div class="col-12 col-md-4">
                        <a href="<?= base_url('detail/' . $p['id']) ?>" class="text-decoration-none text-dark d-block h-100">
                            <div class="product-card h-100 d-flex flex-column justify-content-between position-relative">
                                <!-- Badge Status: SOLD OUT atau DISKON -->
                                <?php if ($isSoldOut): ?>
                                    <div class="position-absolute top-0 start-0 m-2" style="z-index: 6;">
                                        <span class="badge bg-black text-white rounded-0 px-2.5 py-1 text-uppercase fw-bold font-monospace" style="font-size: 10px; letter-spacing: 1.5px; border: 1px solid rgba(255,255,255,0.4);">
                                            SOLD OUT
                                        </span>
                                    </div>
                                <?php elseif (!empty($p['diskon']) && $p['diskon']['is_diskon']): ?>
                                    <div class="position-absolute top-0 start-0 m-2" style="z-index: 5;">
                                        <span class="badge bg-black text-white rounded-0 px-2 py-1 font-monospace" style="font-size: 10px; letter-spacing: 1px;">
                                            <?= esc($p['diskon']['badge_text']) ?>
                                        </span>
                                    </div>
                                <?php endif; ?>

                                <!-- Foto Produk dengan efek redup/grayscale jika Sold Out -->
                                <div class="mb-3 text-center position-relative overflow-hidden" style="background: #FAFAFA; padding: 20px;">
                                    <img src="<?= esc($imgPath, 'attr') ?>" 
                                         alt="<?= esc($p['nama_produk']) ?>" 
                                         class="img-fluid <?= $isSoldOut ? 'opacity-50 grayscale' : '' ?>" 
                                         style="max-height: 280px; object-fit: contain; <?= $isSoldOut ? 'filter: grayscale(100%); opacity: 0.5;' : '' ?>"
                                         onerror="this.onerror=null;this.src='<?= base_url('assets/img/brand-link1.png') ?>';">
                                </div>
                                <div class="text-center pt-2">
                                    <span class="sc-eyebrow d-block mb-1"><?= esc($p['nama_kategori'] ?? 'STREET CULTURE') ?></span>
                                    <h3 class="product-name fw-bold text-uppercase" style="font-size: 14px; letter-spacing: 0.08em; min-height: 38px;">
                                        <?= esc($p['nama_produk']) ?>
                                    </h3>
                                    <div class="product-price fw-bold mt-2" style="font-size: 15px; color: #111;">
                                        <?php if (!empty($p['diskon']) && $p['diskon']['is_diskon']): ?>
                                            <span class="text-muted text-decoration-line-through me-2" style="font-size: 13px; font-weight: normal;">
                                                Rp <?= number_format($p['diskon']['harga_asli'], 0, ',', '.') ?>
                                            </span>
                                            <span class="text-danger fw-bold">
                                                Rp <?= number_format($p['diskon']['harga_final'], 0, ',', '.') ?>
                                            </span>
                                        <?php else: ?>
                                            Rp <?= number_format($p['harga'], 0, ',', '.') ?>
                                        <?php endif; ?>
                                        <?php if ($isSoldOut): ?>
                                            <span class="badge bg-dark text-white rounded-0 ms-1 px-1.5 py-0.5" style="font-size: 9px; letter-spacing: 0.5px;">HABIS</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <!-- EMPTY STATE (BAKU SKRIPSI: "Produk tidak ditemukan") -->
            <div class="text-center py-5 my-5 border" style="border-color: var(--sc-color-border) !important; background: #FFFFFF; padding: 60px 20px;">
                <div class="mb-3">
                    <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#777777" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        <line x1="8" y1="11" x2="14" y2="11"></line>
                    </svg>
                </div>
                <h4 class="fw-bold text-uppercase mb-2" style="letter-spacing: 0.05em; font-size: 18px;">Produk tidak ditemukan</h4>
                <p class="text-muted small mb-4">Tidak ada item yang sesuai dengan kriteria pencarian Anda.</p>
                <a href="<?= base_url('catalog') ?>" class="btn-sc-outline">
                    LIHAT SEMUA PRODUK
                </a>
            </div>
        <?php endif; ?>

    </div>
</section>

<?= $this->endSection() ?>
