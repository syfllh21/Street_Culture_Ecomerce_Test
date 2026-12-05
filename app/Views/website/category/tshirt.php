<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="catalog-section py-5 mt-5">
    <div class="container text-center">

        <div class="catalog-search mb-2" style="max-width: 600px; margin: 0 auto;">
            <form action="<?= site_url('catalog') ?>" method="GET" id="searchForm">
                <div class="input-group">
                    <input type="text" name="search" id="searchInput" class="form-control border-dark rounded-pill px-4"
                        placeholder="Search product..." value="<?= esc(request()->getGet('search')) ?>">
                    <button class="btn btn-dark rounded-pill ms-2 px-4" type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>
        </div>

        <div class="quick-tags mb-4">
        </div>

        <?php if ($keyword = request()->getGet('search')): ?>
            <div class="search-status mb-5">
                <p class="text-muted">
                    Showing results for: <strong class="text-dark">"
                        <?= esc($keyword) ?>"
                    </strong>
                    <a href="<?= site_url('catalog') ?>" class="ms-2 text-danger small text-decoration-none">
                        <i class="bi bi-x-circle"></i> Clear
                    </a>
                </p>
            </div>
        <?php endif; ?>

        <h2 class="catalog-title mb-5 fw-bold">CHOOSE YOUR ITEM</h2>

        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $p): ?>
                    <?php $pSoldOut = (int)($p['stok'] ?? 0) <= 0; ?>
                    <a href="<?= base_url('detail/' . $p['id']) ?>" class="product-item text-decoration-none text-dark">
                        <div class="product-img-container mb-3 position-relative">
                            <?php if ($pSoldOut): ?>
                                <span class="badge bg-black text-white rounded-0 position-absolute top-0 start-0 m-2 px-2 py-1 text-uppercase fw-bold font-monospace" style="font-size: 10px; letter-spacing: 1.5px; z-index: 5; border: 1px solid rgba(255,255,255,0.4);">
                                    SOLD OUT
                                </span>
                            <?php endif; ?>
                            <img src="<?= base_url('uploads/produk/' . ($p['gambar'] ?: 'default.jpg')) ?>"
                                alt="<?= esc($p['nama_produk']) ?>" class="img-fluid <?= $pSoldOut ? 'opacity-50 grayscale' : '' ?>"
                                style="<?= $pSoldOut ? 'filter: grayscale(100%); opacity: 0.5;' : '' ?>"
                                onerror="this.onerror=null;this.src='<?= base_url('uploads/produk/default.jpg') ?>';">
                        </div>
                        <div class="product-name fw-bold text-uppercase small">
                            <?= esc($p['nama_produk']) ?>
                        </div>
                        <div class="product-price text-muted">
                            Rp
                            <?= number_format($p['harga'], 0, ',', '.') ?>
                        </div>
                    </a>
                <?php endforeach ?>
            <?php else: ?>
                <div class="col-12 py-5 text-center">
                    <p class="text-muted">No products found. Try another keyword.</p>
                </div>
            <?php endif ?>
        </div>

        <?php if (!empty($best) && !request()->getGet('search')): ?>
            <h2 class="catalog-title mt-5 mb-5 fw-bold border-top pt-5">BEST SELLER</h2>
            <div class="product-grid mt-4">
                <?php foreach ($best as $b): ?>
                    <a href="<?= base_url('detail/' . $b['id']) ?>" class="product-item text-decoration-none text-dark">
                        <div class="product-img-container mb-3">
                            <img src="<?= base_url('uploads/produk/' . ($b['gambar'] ?: 'default.jpg')) ?>"
                                alt="<?= esc($b['nama_produk']) ?>" class="img-fluid">
                        </div>
                        <div class="product-name fw-bold text-uppercase small">
                            <?= esc($b['nama_produk']) ?>
                        </div>
                        <div class="product-price text-muted">
                            Rp
                            <?= number_format($b['harga'], 0, ',', '.') ?>
                        </div>
                    </a>
                <?php endforeach ?>
            </div>
        <?php endif ?>

    </div>
</section>

<script>
    function quickSearch(keyword) {
        const input = document.getElementById('searchInput');
        const form = document.getElementById('searchForm');

        if (input && form) {
            input.value = keyword;
            // Memastikan action mengarah ke rute /catalog yang valid
            form.action = "<?= site_url('catalog') ?>";
            form.submit();
        }
    }
</script>

<?= $this->endSection() ?>