<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .account-container {
        max-width: 860px;
        margin: 100px auto;
        padding: 0 20px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #e5e5e5;
        padding: 40px;
    }

    .profile-header {
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 30px;
        padding-bottom: 20px;
    }

    .profile-header h2 {
        font-weight: 800;
        letter-spacing: 0.06em;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .info-label {
        display: block;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: #777;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .sc-input {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid #ccc;
        font-size: 14px;
        color: #111;
        background: #fff;
        border-radius: 0;
    }

    .sc-input:focus {
        outline: none;
        border-color: #000;
    }

    .sc-btn-dark {
        background: #000;
        color: #fff;
        border: 1px solid #000;
        padding: 10px 22px;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        cursor: pointer;
    }

    .sc-btn-dark:hover {
        background: #222;
    }

    .btn-logout-custom {
        display: inline-block;
        margin-top: 24px;
        background: none;
        border: none;
        color: #b91c1c;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        border-bottom: 1px solid transparent;
        transition: 0.2s;
        cursor: pointer;
    }

    .btn-logout-custom:hover {
        border-bottom: 1px solid #b91c1c;
    }

    .avatar-placeholder {
        width: 76px;
        height: 76px;
        background: #111;
        color: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        font-weight: 800;
        margin: 0 auto 16px;
    }
</style>

<div class="account-container">
    <div class="profile-card">
        <div class="profile-header text-center">
            <div class="avatar-placeholder">
                <?= esc(mb_strtoupper(mb_substr((string) ($user['name'] ?? 'U'), 0, 1))) ?>
            </div>
            <h2>My Account</h2>
            <p class="text-muted small mb-0">
                ID Member: #<?= esc(str_pad((string) ($user['id'] ?? 0), 4, '0', STR_PAD_LEFT)) ?>
                &middot; <?= esc($user['email'] ?? '') ?>
            </p>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-0 small mb-4">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-dark rounded-0 small mb-4">
                <?= esc(session()->getFlashdata('success')) ?>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <!-- Form Ubah Profil -->
            <div class="col-md-6">
                <h6 class="text-uppercase fw-bold mb-3" style="letter-spacing: 0.08em;">Profil Akun</h6>
                <form method="post" action="<?= base_url('dashboard/account/profile') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="acc_name" class="info-label">Nama Lengkap</label>
                        <input type="text" id="acc_name" name="name" class="sc-input" required minlength="3" maxlength="100" value="<?= esc($user['name'] ?? '', 'attr') ?>">
                    </div>
                    <div class="mb-3">
                        <label class="info-label">Email</label>
                        <input type="email" class="sc-input bg-light" value="<?= esc($user['email'] ?? '', 'attr') ?>" readonly disabled>
                    </div>
                    <button type="submit" class="sc-btn-dark">Simpan Profil</button>
                </form>
            </div>

            <!-- Form Ubah Password -->
            <div class="col-md-6">
                <h6 class="text-uppercase fw-bold mb-3" style="letter-spacing: 0.08em;">Ubah Password</h6>
                <form method="post" action="<?= base_url('dashboard/account/password') ?>">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label for="current_password" class="info-label">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" class="sc-input" required>
                    </div>
                    <div class="mb-3">
                        <label for="new_password" class="info-label">Password Baru (Min. 8 Karakter)</label>
                        <input type="password" id="new_password" name="new_password" class="sc-input" required minlength="8" maxlength="128">
                    </div>
                    <div class="mb-3">
                        <label for="confirm_password" class="info-label">Konfirmasi Password Baru</label>
                        <input type="password" id="confirm_password" name="confirm_password" class="sc-input" required minlength="8" maxlength="128">
                    </div>
                    <button type="submit" class="sc-btn-dark">Perbarui Password</button>
                </form>
            </div>
        </div>

        <hr class="my-4" style="opacity: 0.15;">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="<?= base_url('dashboard/riwayat') ?>" class="text-dark small text-uppercase fw-semibold text-decoration-none" style="letter-spacing: 0.08em;">
                <i class="bi bi-bag-check me-1"></i> Riwayat Pesanan
            </a>

            <form method="post" action="<?= base_url('logout') ?>" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn-logout-custom m-0">
                    <i class="bi bi-box-arrow-right me-1"></i> Sign Out
                </button>
            </form>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
