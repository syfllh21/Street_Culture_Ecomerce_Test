<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="py-5 mt-5 text-center">
    <div class="container">

        <h2 class="mb-4">MY ACCOUNT</h2>

        <p><strong>Name:</strong> <?= esc(session()->get('name')) ?></p>
        <p><strong>Email:</strong> <?= esc(session()->get('email')) ?></p>

        <form method="post" action="<?= base_url('logout') ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-danger mt-3">Logout</button>
        </form>

    </div>
</section>

<?= $this->endSection() ?>