<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="design-section mt-5 pt-5">
    <div class="container text-center">

        <h1 class="design-title mb-5">DESIGN</h1>

        <div class="design-grid">

            <img src="<?= base_url('assets/img/d1.png') ?>" class="design-item">
            <img src="<?= base_url('assets/img/logo.png') ?>" class="design-item">
            <img src="<?= base_url('assets/img/d3.png') ?>" class="design-item">

            <img src="<?= base_url('assets/img/d4.jpg') ?>" class="design-item big">

            <img src="<?= base_url('assets/img/d5.jpg') ?>" class="design-item">
            <img src="<?= base_url('assets/img/d6.png') ?>" class="design-item">

            <img src="<?= base_url('assets/img/d7.png') ?>" class="design-item medium">

            <img src="<?= base_url('assets/img/d8.png') ?>" class="design-item">
            <img src="<?= base_url('assets/img/d9.png') ?>" class="design-item wide">

            <img src="<?= base_url('assets/img/d10.png') ?>" class="design-item">

        </div>

    </div>
</section>

<?= $this->endSection() ?>