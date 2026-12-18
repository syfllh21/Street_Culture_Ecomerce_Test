<div class="topbar mb-4 d-flex justify-content-between align-items-center">

    <h4><?= esc($title ?? '') ?></h4>

    <div class="d-flex align-items-center">
        <span class="me-3">
            <?= esc((string) session()->get('nama')) ?>
        </span>

        <form method="post" action="<?= base_url('logout') ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-sm btn-dark">Logout</button>
        </form>
    </div>

</div>