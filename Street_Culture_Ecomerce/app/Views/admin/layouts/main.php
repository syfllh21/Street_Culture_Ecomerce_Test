<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= $title ?? 'Admin Panel' ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

    <style>
        body {
            background: #f4f6f9;
        }

        .sidebar {
            width: 240px;
            height: 100vh;
            background: #343a40;
            position: fixed;
            color: white;
            padding-top: 20px;
        }

        .sidebar h5 {
            padding-left: 20px;
            margin-bottom: 30px;
        }

        .sidebar a {
            display: block;
            color: #c2c7d0;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: 500;
            transition: .2s;
        }

        .sidebar a:hover {
            background: #495057;
            color: #fff;
        }

        .sidebar a.active {
            background: #0d6efd;
            color: #fff;
        }

        .content {
            margin-left: 240px;
            padding: 25px;
        }

        .topbar {
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-card {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>

</head>

<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <h5 class="text-white fw-bold">👤 ADMIN</h5>

        <a href="<?= base_url('admin/dashboard') ?>" class="<?= uri_string() == 'admin/dashboard' ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="<?= base_url('admin/user') ?>" class="<?= uri_string() == 'admin/user' ? 'active' : '' ?>">
            <i class="bi bi-people me-2"></i> Data Pengguna
        </a>

        <a href="<?= base_url('admin/produk') ?>" class="<?= uri_string() == 'admin/produk' ? 'active' : '' ?>">
            <i class="bi bi-box-seam me-2"></i> Produk
        </a>

        <a href="<?= base_url('admin/pesanan') ?>" class="<?= uri_string() == 'admin/pesanan' ? 'active' : '' ?>">
            <i class="bi bi-cart-check me-2"></i> Pesanan
        </a>

        <a href="<?= base_url('admin/laporan') ?>" class="<?= uri_string() == 'admin/laporan' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart me-2"></i> Laporan
        </a>

        <a href="<?= base_url('admin/settings') ?>" class="<?= uri_string() == 'admin/settings' ? 'active' : '' ?>">
            <i class="bi bi-gear me-2"></i> Pengaturan
        </a>

        <a href="<?= base_url('logout') ?>">
            <i class="bi bi-box-arrow-right me-2"></i> Logout
        </a>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOPBAR -->
        <div class="topbar shadow-sm">
            <h5 class="mb-0"><?= $title ?? 'Dashboard' ?></h5>
        </div>

        <?= $this->renderSection('content') ?>

    </div>

    <!-- Chart JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</body>

</html>