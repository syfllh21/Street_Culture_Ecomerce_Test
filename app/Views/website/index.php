<?= $this->extend('website/layouts/main') ?>

<?= $this->section('content') ?>

<!-- HERO SECTION (WIREFRAME HOMEPAGE) -->
<section class="hero-bg position-relative d-flex align-items-center justify-content-center text-center px-4" id="home">
    <div style="max-width: 720px; z-index: 2; padding: 60px 20px;">
        <span class="sc-eyebrow d-block mb-3" style="letter-spacing: 0.25em; color: #fff;">
            EST. 2020 // SUBANG LOCAL PRIDE
        </span>

        <h1 class="fw-extrabold text-uppercase mb-3" style="font-size: clamp(2rem, 5vw, 3.5rem); letter-spacing: -0.02em; line-height: 1.1; color: #fff;">
            STREET CULTURE
        </h1>

        <p class="sc-eyebrow text-muted mb-4" style="font-size: 13px; letter-spacing: 0.15em; color: #fff !important;">
            AUTHENTIC STREETWEAR APPAREL & ACCESSORIES
        </p>

        <div class="mt-4">
            <a href="<?= base_url('catalog') ?>" class="btn-sc-outline" style="padding: 14px 36px; font-size: 12px;">
                SHOP NOW
            </a>
        </div>
    </div>
</section>

<!-- BRAND PHILOSOPHY & CROSS-SELLING INTRO -->
<section class="py-5 bg-white border-bottom" style="border-color: var(--sc-color-border) !important;">
    <div class="container text-center py-4" style="max-width: 900px;">
        <span class="sc-eyebrow d-block mb-2">OUR PHILOSOPHY</span>
        <p class="showcase-desc mb-0" style="font-size: 15px; line-height: 1.8;">
            On this website, we bring you the Cross-Selling feature to make your shopping
            experience even more exciting! Available on our Best Seller products, you'll find additional
            item recommendations specially curated to complete your authentic street style.
            Because style isn’t just about one item, it's about the whole vibe you represent.
        </p>
    </div>
</section>

<!-- CHOOSE YOUR ITEM (3-COLUMN WIREFRAME GRID) -->
<section class="product-showcase py-5" id="products">
    <div class="container" style="max-width: 1440px;">

        <div class="text-center mb-5">
            <h2 class="sc-title-section mb-2">CHOOSE YOUR ITEM</h2>
            <p class="sc-eyebrow">EXPLORE BY CATEGORY</p>
        </div>

        <div class="row g-4">

            <!-- T-SHIRT -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('category/tshirt') ?>" class="text-decoration-none text-dark d-block h-100">
                    <div class="product-card h-100 d-flex flex-column align-items-center justify-content-between">
                        <div class="category-image-wrapper">
                            <img src="<?= base_url('assets/img/brand-link1.png') ?>" class="img-fluid" alt="T-Shirt">
                        </div>
                        <h3 class="mt-4 mb-0 fw-bold text-uppercase" style="font-size: 16px; letter-spacing: 0.1em;">
                            T-SHIRT
                        </h3>
                    </div>
                </a>
            </div>

            <!-- PANTS -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('category/pants') ?>" class="text-decoration-none text-dark d-block h-100">
                    <div class="product-card h-100 d-flex flex-column align-items-center justify-content-between">
                        <div class="category-image-wrapper">
                            <img src="<?= base_url('assets/img/brand-link2.png') ?>" class="img-fluid" alt="Pants">
                        </div>
                        <h3 class="mt-4 mb-0 fw-bold text-uppercase" style="font-size: 16px; letter-spacing: 0.1em;">
                            PANTS
                        </h3>
                    </div>
                </a>
            </div>

            <!-- ACCESSORIES -->
            <div class="col-12 col-md-4">
                <a href="<?= base_url('category/accessories') ?>" class="text-decoration-none text-dark d-block h-100">
                    <div class="product-card h-100 d-flex flex-column align-items-center justify-content-between">
                        <div class="category-image-wrapper">
                            <img src="<?= base_url('assets/img/brand-link3.png') ?>" class="img-fluid" alt="Accessories">
                        </div>
                        <h3 class="mt-4 mb-0 fw-bold text-uppercase" style="font-size: 16px; letter-spacing: 0.1em;">
                            ACCESSORIES
                        </h3>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>


<?php if (!empty($latest_products)): ?>
<!-- LATEST DROPS (FEATURED PRODUCTS DENGAN BADGE SOLD OUT) -->
<section class="py-5 bg-white border-top">
    <div class="container" style="max-width: 1440px;">
        <div class="text-center mb-5">
            <h2 class="sc-title-section mb-2">LATEST DROPS</h2>
            <p class="sc-eyebrow">NEW & POPULAR ITEMS</p>
        </div>
        <div class="row g-4">
            <?php foreach ($latest_products as $p): ?>
                <?php 
                $isSoldOut = (int)($p['stok'] ?? 0) <= 0;
                $imgName = $p['gambar'] ?: 'default.jpg';
                $imgPath = base_url('uploads/produk/' . $imgName);
                ?>
                <div class="col-12 col-sm-6 col-md-3">
                    <a href="<?= base_url('detail/' . $p['id']) ?>" class="text-decoration-none text-dark d-block h-100">
                        <div class="product-card h-100 d-flex flex-column justify-content-between position-relative border p-3" style="border-color: #E5E7EB; background: #fff;">
                            <!-- Badge Sold Out -->
                            <?php if ($isSoldOut): ?>
                                <div class="position-absolute top-0 start-0 m-2" style="z-index: 6;">
                                    <span class="badge bg-black text-white rounded-0 px-2.5 py-1 text-uppercase fw-bold font-monospace" style="font-size: 10px; letter-spacing: 1.5px; border: 1px solid rgba(255,255,255,0.4);">
                                        SOLD OUT
                                    </span>
                                </div>
                            <?php endif; ?>

                            <!-- Foto Produk -->
                            <div class="mb-3 text-center position-relative" style="background: #FAFAFA; padding: 15px; aspect-ratio: 1/1; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                                <img src="<?= esc($imgPath, 'attr') ?>" 
                                     alt="<?= esc($p['nama_produk']) ?>" 
                                     class="img-fluid <?= $isSoldOut ? 'opacity-50 grayscale' : '' ?>" 
                                     style="max-height: 200px; width: 100%; object-fit: contain; <?= $isSoldOut ? 'filter: grayscale(100%); opacity: 0.5;' : '' ?>"
                                     onerror="this.onerror=null;this.src='<?= base_url('assets/img/brand-link1.png') ?>';">
                            </div>

                            <!-- Info Produk -->
                            <div class="text-center pt-2">
                                <h3 class="product-name fw-bold text-uppercase mb-1" style="font-size: 13px; letter-spacing: 0.06em; min-height: 36px; line-height: 1.4;">
                                    <?= esc($p['nama_produk']) ?>
                                </h3>
                                <div class="product-price fw-bold mt-1" style="font-size: 14px; color: #111;">
                                    Rp <?= number_format($p['harga'], 0, ',', '.') ?>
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
    </div>
</section>
<?php endif; ?>

<!-- BACKGROUND SLIDER TRACK -->
<section class="our-bg-slider full-bleed">
    <div class="bg-slider-track">
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg.png') ?>');"></div>
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg-2.png') ?>');"></div>
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg-3.png') ?>');"></div>
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg.png') ?>');"></div>
    </div>
</section>

<?= $this->endSection() ?>