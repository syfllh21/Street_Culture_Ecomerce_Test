<div class="topbar mb-4 d-flex justify-content-between align-items-center">

    <h4><?= $title ?? '' ?></h4>

    <div>
        <span class="me-3">
            <?= session()->get('nama') ?>
        </span>

        <a href="<?= base_url('logout') ?>" class="btn btn-sm btn-dark">
            Logout
        </a>
    </div>

</div>