<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="catalog-section">
    <div class="container">

        <div class="catalog-search mb-4">
            <form action="" method="GET">
                <input type="text" name="search" class="form-control" placeholder="Search product..."
                    value="<?= request()->getGet('search') ?>">
            </form>
        </div>

        <h2 class="catalog-title">CHOOSE YOUR ITEM</h2>

        <div class="product-grid">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $p): ?>
                    <a href="<?= base_url('detail/' . $p['id']) ?>" class="product-item text-decoration-none text-dark">

                        <img src="<?= base_url('uploads/produk/' . ($p['gambar'] ?: 'default.jpg')) ?>"
                            alt="<?= esc($p['nama_produk']) ?>" class="img-fluid"
                            onerror="this.onerror=null;this.src='<?= base_url('uploads/produk/default.jpg') ?>';">

                        <div class="product-name">
                            <?= esc($p['nama_produk']) ?>
                        </div>

                        <div class="product-price">
                            Rp
                            <?= number_format($p['harga'], 0, ',', '.') ?>
                        </div>
                    </a>
                <?php endforeach ?>
            <?php else: ?>
                <div class="col-12 py-5">
                    <p class="text-center text-muted">Produk belum tersedia</p>
                </div>
            <?php endif ?>
        </div>

        <div class="catalog-divider my-5"></div>
        <div class="product-grid">
            <?php if (!empty($best)): ?>
                <?php foreach ($best as $b): ?>
                    <a href="<?= ('detail/' . $b['id']) ?>" class="product-item text-decoration-none text-dark">

                        <img src="<?= base_url('uploads/produk/' . $b['gambar']) ?>" alt="<?= esc($b['nama_produk']) ?>"
                            class="img-fluid">

                        <div class="product-name">
                            <?= esc($b['nama_produk']) ?>
                        </div>

                        <div class="product-price">
                            Rp
                            <?= number_format($b['harga'], 0, ',', '.') ?>
                        </div>
                    </a>
                <?php endforeach ?>
            <?php else: ?>
            <?php endif ?>
        </div>
    </div>
</section>

<?= $this->endSection() ?>