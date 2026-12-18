<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Owner Panel') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8f9fa;
        }

        /* Sidebar */
        .sidebar {
            width: 260px;
            height: 100vh;
            background: linear-gradient(180deg, #1e293b, #0f172a);
            position: fixed;
            color: #fff;
            padding-top: 30px;
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
        }

        .sidebar h5 {
            font-weight: 600;
            letter-spacing: 1px;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            color: #cbd5e1;
            padding: 12px 25px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
        }

        .sidebar a i {
            font-size: 18px;
        }

        .sidebar a:hover {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
            border-left: 3px solid #22c55e;
        }

        .sidebar a.active {
            background: rgba(34, 197, 94, 0.15);
            color: #22c55e;
            border-left: 3px solid #22c55e;
        }

        /* Content */
        .content {
            margin-left: 260px;
            padding: 40px;
        }

        /* Topbar */
        .topbar {
            background: #fff;
            padding: 20px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .topbar h5 {
            margin: 0;
            font-weight: 600;
        }

        /* Responsive */
        @media(max-width: 992px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h5 class="text-center"> OWNER PANEL</h5>

        <a href="<?= base_url('owner/dashboard') ?>" class="<?= uri_string() == 'owner/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="<?= base_url('owner/laporan') ?>" class="<?= uri_string() == 'owner/laporan' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line me-2"></i> Laporan
        </a>

        <a href="<?= base_url('owner/security/2fa') ?>" class="<?= str_starts_with(uri_string(), 'owner/security/2fa') ? 'active' : '' ?>">
            <i class="bi bi-shield-lock me-2"></i> Keamanan 2FA
        </a>

        <style>
            .sidebar .logout-btn { display: block; width: 100%; text-align: left; background: none; border: 0; color: #c2c7d0; padding: 12px 20px; font-weight: 500; cursor: pointer; transition: .2s; }
            .sidebar .logout-btn:hover { background: #495057; color: #fff; }
        </style>
        <form method="post" action="<?= base_url('logout') ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="topbar">
            <h5><?= esc($title ?? 'Dashboard Owner') ?></h5>

            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small">Welcome, Owner</span>
                <i class="bi bi-person-circle fs-4 text-secondary"></i>
            </div>
        </div>

        <?= $this->renderSection('content') ?>

    </div>

</body>

</html>