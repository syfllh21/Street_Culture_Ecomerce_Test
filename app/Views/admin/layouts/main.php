<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title><?= esc($title ?? 'Admin Panel') ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= config('Security')->headerName ?>">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet" integrity="sha384-tViUnnbYAV00FLIhhi3v/dWt3Jxw4gZQcNoSCxCIFNJVCx7/D55/wXsrNIRANwdD" crossorigin="anonymous">

    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" integrity="sha384-5oFfLntNy8kuC2TaebWZbaHTqdh3Q+7PwYbB490gupK0YtTAB7mBJGv4bQl9g9rK" crossorigin="anonymous">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js" integrity="sha384-NXgwF8Kv9SSAr+jemKKcbvQsz+teULH/a5UNJvZc6kP47hZgl62M1vGnw6gHQhb1" crossorigin="anonymous"></script>
    <script>
        // Escape HTML untuk data apa pun yang disisipkan lewat .html() / template string (anti XSS)
        function escapeHtml(value) {
            return String(value === null || value === undefined ? '' : value)
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        // Format pesan error server (string / array / objek) menjadi HTML aman
        function formatErrorList(payload) {
            if (!payload) return 'Terjadi kesalahan sistem';
            let msg = (payload.msg !== undefined && payload.msg !== null) ? payload.msg : payload.message;
            if (msg && typeof msg === 'object' && !Array.isArray(msg)) msg = Object.values(msg);
            if (Array.isArray(msg)) return msg.map(escapeHtml).join('<br>');
            return escapeHtml(msg || payload.message || 'Terjadi kesalahan sistem');
        }

        function getCsrfCookie() {
            // Dengan tokenRandomize=true, meta[name="csrf-token"] menyimpan token teracak yang valid
            // (cookie menyimpan raw hash yang tidak boleh dikirim langsung sebagai token).
            return $('meta[name="csrf-token"]').attr('content') || '<?= csrf_hash() ?>';
        }

        $.ajaxSetup({
            headers: {
                '<?= config('Security')->headerName ?>': '<?= csrf_hash() ?>'
            }
        });

        $.ajaxPrefilter(function (options, originalOptions, jqXHR) {
            if (!/^(GET|HEAD|OPTIONS|TRACE)$/i.test(options.type)) {
                let token = $('meta[name="csrf-token"]').attr('content') || getCsrfCookie();
                if (token) {
                    jqXHR.setRequestHeader('<?= config('Security')->headerName ?>', token);
                    let csrfName = '<?= csrf_token() ?>';
                    if (options.data instanceof FormData) {
                        if (!options.data.has(csrfName)) {
                            options.data.append(csrfName, token);
                        }
                    } else if (typeof options.data === 'string' && options.data.indexOf(csrfName + '=') === -1) {
                        options.data += (options.data ? '&' : '') + encodeURIComponent(csrfName) + '=' + encodeURIComponent(token);
                    }
                }
            }
        });

        $(document).ajaxComplete(function (event, xhr, settings) {
            let newToken = xhr.getResponseHeader('<?= config('Security')->headerName ?>');
            if (newToken) {
                $('meta[name="csrf-token"]').attr('content', newToken);
            }
        });
    </script>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js" integrity="sha384-k5vbMeKHbxEZ0AEBTSdR7UjAgWCcUfrS8c0c5b2AfIh7olfhNkyCZYwOfzOQhauK" crossorigin="anonymous"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js" integrity="sha384-PgPBH0hy6DTJwu7pTf6bkRqPlf/+pjUBExpr/eIfzszlGYFlF9Wi9VTAJODPhgCO" crossorigin="anonymous"></script>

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

        .sidebar .logout-btn {
            display: block;
            width: 100%;
            text-align: left;
            background: none;
            border: 0;
            color: #c2c7d0;
            padding: 12px 20px;
            font-weight: 500;
            transition: .2s;
            cursor: pointer;
        }

        .sidebar .logout-btn:hover {
            background: #495057;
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

        <a href="<?= base_url('admin/produk') ?>" class="<?= str_starts_with(uri_string(), 'admin/produk') ? 'active' : '' ?>">
            <i class="bi bi-box-seam me-2"></i> Produk
        </a>

        <a href="<?= base_url('admin/kategori') ?>" class="<?= str_starts_with(uri_string(), 'admin/kategori') ? 'active' : '' ?>">
            <i class="bi bi-tags me-2"></i> Kategori
        </a>

        <a href="<?= base_url('admin/diskon') ?>" class="<?= str_starts_with(uri_string(), 'admin/diskon') ? 'active' : '' ?>">
            <i class="bi bi-percent me-2"></i> Diskon Promo
        </a>

        <a href="<?= base_url('admin/upselling') ?>" class="<?= str_starts_with(uri_string(), 'admin/upselling') ? 'active' : '' ?>">
            <i class="bi bi-graph-up-arrow me-2"></i> Upselling
        </a>

        <a href="<?= base_url('admin/pesanan') ?>" class="<?= uri_string() == 'admin/pesanan' ? 'active' : '' ?>">
            <i class="bi bi-cart-check me-2"></i> Pesanan
        </a>

        <a href="<?= base_url('admin/ulasan') ?>" class="<?= str_starts_with(uri_string(), 'admin/ulasan') ? 'active' : '' ?>">
            <i class="bi bi-star me-2"></i> Ulasan Produk
        </a>

        <a href="<?= base_url('admin/laporan') ?>" class="<?= uri_string() == 'admin/laporan' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart me-2"></i> Laporan
        </a>

        <a href="<?= base_url('admin/settings') ?>" class="<?= uri_string() == 'admin/settings' ? 'active' : '' ?>">
            <i class="bi bi-gear me-2"></i> Pengaturan
        </a>

        <a href="<?= base_url('admin/security/2fa') ?>" class="<?= str_starts_with(uri_string(), 'admin/security/2fa') ? 'active' : '' ?>">
            <i class="bi bi-shield-lock me-2"></i> Keamanan 2FA
        </a>

        <form method="post" action="<?= base_url('logout') ?>" class="m-0">
            <?= csrf_field() ?>
            <button type="submit" class="logout-btn">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <!-- TOPBAR -->
        <div class="topbar shadow-sm">
            <h5 class="mb-0"><?= esc($title ?? 'Dashboard') ?></h5>
        </div>

        <?= $this->renderSection('content') ?>

    </div>

</body>

</html>