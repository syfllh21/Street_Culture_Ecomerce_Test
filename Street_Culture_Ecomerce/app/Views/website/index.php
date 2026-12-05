<?= $this->extend('website/layouts/main') ?>

<?= $this->section('content') ?>

<section class="hero-bg" id="home"></section>

<!-- PRODUCT SHOWCASE -->
<section class="product-showcase py-5" id="products">
    <div class="container">

        <div class="row text-center mb-5">
            <div class="col-md-8 mx-auto">
                <p class="showcase-desc">
                    On this website, we bring you the Cross-Selling feature to make your shopping
                    experience even more exciting! This feature available only on the Best Seller products,
                    where you'll find additional item recommendations specially selected to complete your style.
                    Every product combination is designed to make your look stand out and show your
                    true character because style isn’t just about one item, it's about the whole vibe you bring.
                </p>
            </div>
        </div>

        <div class="row text-center mb-4">
            <h4 class="fw-semibold">CHOOSE YOUR ITEM</h4>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <a href="<?= base_url('category/tshirt') ?>" class="text-decoration-none text-dark">
                    <div class="product-card">
                        <img src="<?= base_url('assets/img/brand-link1.png') ?>" class="img-fluid" alt="T-Shirt">
                        <h5 class="mt-3">T-SHIRT</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="<?= base_url('category/pants') ?>" class="text-decoration-none text-dark">
                    <div class="product-card">
                        <img src="<?= base_url('assets/img/brand-link2.png') ?>" class="img-fluid" alt="Pants">
                        <h5 class="mt-3">PANTS</h5>
                    </div>
                </a>
            </div>

            <div class="col-md-4">
                <a href="<?= base_url('category/accessories') ?>" class="text-decoration-none text-dark">
                    <div class="product-card">
                        <img src="<?= base_url('assets/img/brand-link3.png') ?>" class="img-fluid" alt="Accessories">
                        <h5 class="mt-3">ACCESSORIES</h5>
                    </div>
                </a>
            </div>

        </div>
    </div>
</section>

<!-- Section Untuk Background Our Slider -->

<section class="our-bg-slider full-bleed">
    <div class="bg-slider-track">
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg.png') ?>');"></div>
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg-2.png') ?>');"></div>
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg-3.png') ?>');"></div>
        <div class="bg-slide" style="background-image: url('<?= base_url('assets/img/our-bg.png') ?>');"></div>
    </div>
</section>


<?= $this->endSection() ?>