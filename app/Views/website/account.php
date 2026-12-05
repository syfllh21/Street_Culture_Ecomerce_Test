<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .account-container {
        max-width: 800px;
        margin: 100px auto;
        padding: 0 20px;
    }

    .profile-card {
        background: #fff;
        border: 1px solid #eaeaea;
        border-radius: 12px;
        padding: 40px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
    }

    .profile-header {
        border-bottom: 1px solid #f0f0f0;
        margin-bottom: 30px;
        padding-bottom: 20px;
    }

    .profile-header h2 {
        font-weight: 800;
        letter-spacing: -0.5px;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .info-group {
        margin-bottom: 20px;
    }

    .info-label {
        display: block;
        font-size: 12px;
        text-transform: uppercase;
        color: #888;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 16px;
        font-weight: 500;
        color: #222;
    }

    /* Navigation Links */
    .account-nav {
        display: flex;
        gap: 15px;
        margin-top: 30px;
        flex-wrap: wrap;
    }

    .nav-item-custom {
        flex: 1;
        min-width: 150px;
        padding: 15px;
        border: 1px solid #000;
        border-radius: 8px;
        text-decoration: none;
        color: #000;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s ease;
        text-align: center;
    }

    .nav-item-custom:hover {
        background: #000;
        color: #fff;
    }

    .btn-logout-custom {
        display: inline-block;
        margin-top: 40px;
        color: #d9534f;
        text-decoration: none;
        font-weight: 600;
        font-size: 14px;
        border-bottom: 1px solid transparent;
        transition: 0.3s;
    }

    .btn-logout-custom:hover {
        border-bottom: 1px solid #d9534f;
    }

    .avatar-placeholder {
        width: 80px;
        height: 80px;
        background: #f2f2f2;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        font-weight: bold;
        margin: 0 auto 20px;
        color: #ccc;
    }
</style>
<div class="account-container">
    <div class="profile-card text-center">

        <div class="profile-header">
            <div class="avatar-placeholder">
                <?= strtoupper(substr($user['name'] ?? 'U', 0, 1)) ?>
            </div>
            <h2>My Account</h2>
            <p class="text-muted small">ID Member: #<?= str_pad($user['id'], 4, '0', STR_PAD_LEFT) ?></p>
        </div>

        <div class="row text-start justify-content-center">
            <div class="col-md-5 info-group">
                <span class="info-label">Full Name</span>
                <div class="info-value"><?= esc($user['name']) ?></div>
            </div>
            <div class="col-md-5 info-group">
                <span class="info-label">Email Address</span>
                <div class="info-value"><?= esc($user['email']) ?></div>
            </div>
        </div>

        <hr class="my-4" style="opacity: 0.1;">

        <a href="<?= base_url('logout') ?>" class="btn-logout-custom">
            <i class="bi bi-box-arrow-right me-1"></i> Sign Out
        </a>

    </div>
</div>

<?= $this->endSection() ?>