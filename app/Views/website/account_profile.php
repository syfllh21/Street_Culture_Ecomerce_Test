<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="py-5 mt-5 text-center">
    <div class="container">

        <h2 class="mb-4">MY ACCOUNT</h2>

        <p><strong>Name:</strong> <?= esc(session()->get('name')) ?></p>
        <p><strong>Email:</strong> <?= esc(session()->get('email')) ?></p>

        <a href="<?= base_url('logout') ?>" class="btn btn-danger mt-3">Logout</a>

    </div>
</section>

<?= $this->endSection() ?>