<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="about-section py-5 mt-5">
    <div class="container text-center">

        <!-- TITLE -->
        <h1 class="about-title mb-4">ABOUT</h1>

        <!-- DESCRIPTION -->
        <p class="about-text mx-auto">
            Street Culture lahir dari semangat street culture budaya jalanan yang mengekspresikan kebebasan,
            kreativitas, dan identitas diri tanpa batas. Kami percaya bahwa fashion bukan sekadar pakaian,
            tetapi cara untuk berbicara tanpa kata. Terinspirasi dari energi kota, musik, seni mural,
            dan gaya hidup anak muda yang dinamis, Street Culture menghadirkan koleksi dengan desain autentik,
            detail kuat, dan kualitas terbaik. Setiap karya kami dibuat untuk mereka yang berani tampil beda
            dan menjadikan jalanan sebagai panggung ekspresi. Kami bukan hanya brand, kami adalah komunitas
            ruang bagi para individu yang hidup dengan prinsip originalitas, percaya diri, dan semangat kebebasan.
            Street Culture berlokasi di Jl. Panglejar No. 27, Kabupaten Subang, tempat lahirnya ide dan karya
            yang merepresentasikan gaya hidup jalanan yang sesungguhnya. Stay real. Stay street. Be you.
        </p>

        <!-- MAP IMAGE -->
        <div class="about-map my-5">
            <img src="<?= base_url('assets/img/map.png') ?>" class="img-fluid shadow about-map-img">
        </div>

        <!-- POSTER SECTION -->
        <div class="poster-wrapper">
            <div class="poster-item">
                <img src="<?= base_url('assets/img/poster-1.png') ?>" alt="">
            </div>
            <div class="poster-item">
                <img src="<?= base_url('assets/img/poster-2.png') ?>" alt="">
            </div>
            <div class="poster-item">
                <img src="<?= base_url('assets/img/poster-3.png') ?>" alt="">
            </div>
            <div class="poster-item">
                <img src="<?= base_url('assets/img/poster-4.png') ?>" alt="">
            </div>
            <div class="poster-item">
                <img src="<?= base_url('assets/img/poster-5.png') ?>" alt="">
            </div>
        </div>

    </div>
</section>

<?= $this->endSection() ?>