<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="catalog-section">
    <div class="container">

        <div class="catalog-search mb-4">
            <form action="<?= base_url('search') ?>" method="GET">
                <input type="text" name="keyword" class="form-control" placeholder="Cari aksesoris...">
            </form>
        </div>

        <h2 class="catalog-title text-center">
            <?= esc($title) ?>
        </h2>

        <div class="product-grid">

            <?php if (!empty($products)): ?>
                <?php foreach ($products as $p): ?>

                    <a href="<?= base_url('detail/' . ($p['slug'] ?? $p['id'])) ?>"
                        class="product-item text-decoration-none text-dark">

                        <img src="<?= base_url('uploads/produk/' . $p['gambar']) ?>" alt="<?= esc($p['nama_produk']) ?>"
                            class="img-fluid" onerror="this.src='<?= base_url('assets/img/no-image.jpg') ?>';">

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
                <div class="col-12 text-center my-5">
                    <p class="text-muted">Produk aksesoris belum tersedia.</p>
                </div>
            <?php endif ?>

        </div>

        <?php if (!empty($best)): ?>

            <div class="catalog-divider my-5"></div>

            <h2 class="catalog-title text-center">
                BEST PRODUK (STREET CULTURE)
            </h2>

            <div class="product-grid">

                <?php foreach ($best as $b): ?>

                    <a href="<?= base_url('detail/' . ($b['slug'] ?? $b['id'])) ?>"
                        class="product-item text-decoration-none text-dark">

                        <img src="<?= base_url('uploads/produk/' . $b['gambar']) ?>" alt="<?= esc($b['nama_produk']) ?>"
                            class="img-fluid" onerror="this.src='<?= base_url('assets/img/no-image.jpg') ?>';">

                        <div class="product-name">
                            <?= esc($b['nama_produk']) ?>
                        </div>

                        <div class="product-price">
                            Rp
                            <?= number_format($b['harga'], 0, ',', '.') ?>
                        </div>

                    </a>

                <?php endforeach ?>

            </div>

        <?php endif ?>

    </div>
</section>

<?= $this->endSection() ?>