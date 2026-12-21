<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<!-- Tailwind CSS CDN dengan Preflight Nonaktif agar tidak merusak navbar & footer Bootstrap -->
<script src="https://cdn.tailwindcss.com"></script>
<script>
    tailwind.config = {
        corePlugins: {
            preflight: false,
        },
        theme: {
            extend: {
                fontFamily: {
                    sans: ['Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif],
                },
                colors: {
                    neutral: {
                        50: '#fafafa',
                        100: '#f5f5f5',
                        200: '#e5e5e5',
                        300: '#d4d4d4',
                        400: '#a3a3a3',
                        500: '#737373',
                        600: '#525252',
                        700: '#404040',
                        800: '#262626',
                        900: '#171717',
                    }
                }
            }
        }
    }
</script>

<style>
    .sc-riwayat-wrapper {
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #171717;
    }
    .tab-btn {
        background: transparent;
        border: none;
        cursor: pointer;
        outline: none;
        transition: all 0.2s ease-in-out;
    }
    .tab-btn.active {
        color: #171717;
        font-weight: 600;
        border-bottom: 2px solid #000000;
        margin-bottom: -2px;
    }
    .tab-btn:not(.active) {
        color: #737373;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
    }
    .tab-btn:not(.active):hover {
        color: #171717;
    }
</style>

<div class="sc-riwayat-wrapper min-h-screen bg-white py-8 md:py-12">
    <!-- Container Utama: max-w-6xl mx-auto px-4 atau px-6 -->
    <div class="max-w-6xl mx-auto px-4 sm:px-6">

        <!-- ================= BAGIAN A: BREADCRUMBS & HEADER UTAMA ================= -->
        <nav class="flex items-center gap-2 text-sm text-neutral-500 mb-6 font-sans">
            <a href="<?= base_url('/') ?>" class="hover:text-neutral-900 transition-colors text-decoration-none text-neutral-500">Beranda</a>
            <span>/</span>
            <a href="<?= base_url('dashboard/account') ?>" class="hover:text-neutral-900 transition-colors text-decoration-none text-neutral-500">Akun</a>
            <span>/</span>
            <span class="text-neutral-900 font-medium">Riwayat pesanan</span>
        </nav>

        <!-- Judul Utama -->
        <h1 class="text-3xl md:text-4xl font-bold text-neutral-900 tracking-tight">
            Riwayat pesanan
        </h1>

        <!-- Sub-header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-2">
            <p class="text-sm text-neutral-500 leading-relaxed m-0">
                Pantau pengiriman, beri ulasan, dan lihat kembali pembelian Anda.
            </p>
            <span class="text-xs text-neutral-400 sm:text-right font-medium">
                Data transaksi per <?= date('d F Y') ?>
            </span>
        </div>

        <!-- Flash Message Alerts -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mt-4 p-4 border border-emerald-500 bg-emerald-50 text-emerald-800 text-sm font-medium flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span><?= esc(session()->getFlashdata('success')) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="mt-4 p-4 border border-red-500 bg-red-50 text-red-800 text-sm font-medium flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-red-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path></svg>
                    <span><?= esc(session()->getFlashdata('error')) ?></span>
                </div>
            </div>
        <?php endif; ?>

        <!-- Filter Pembagian Data Tab -->
        <?php
            $activeShipments = [];
            $readyForReview  = [];
            if (!empty($dataRiwayat)) {
                foreach ($dataRiwayat as $item) {
                    $st = strtolower($item['status'] ?? '');
                    if (in_array($st, ['proses', 'dikirim'])) {
                        $activeShipments[] = $item;
                    }
                    if (in_array($st, ['lunas', 'selesai'])) {
                        $readyForReview[] = $item;
                    }
                }
            }

            // Counter Dinamis
            $cLacak   = isset($count_lacak) ? (int)$count_lacak : count($activeShipments);
            $cUlasan  = isset($count_ulasan) ? (int)$count_ulasan : count($readyForReview);
            $cRiwayat = isset($count_riwayat) ? (int)$count_riwayat : (!empty($dataRiwayat) ? count($dataRiwayat) : 0);
        ?>

        <!-- ================= BAGIAN B: TAB NAVIGASI (TABS) ================= -->
        <div class="border-b border-neutral-200 mt-8">
            <div class="flex items-center gap-8 overflow-x-auto">
                <!-- Tab 1: Lacak Pesanan -->
                <button type="button" 
                        class="tab-btn active pb-3 flex items-center gap-2 text-sm sm:text-base whitespace-nowrap" 
                        id="tabBtnLacak" 
                        onclick="switchTab('lacak')">
                    <span>Lacak Pesanan</span>
                    <span class="text-xs text-neutral-500 font-normal"><?= $cLacak ?></span>
                </button>

                <!-- Tab 2: Beri Ulasan -->
                <button type="button" 
                        class="tab-btn pb-3 flex items-center gap-2 text-sm sm:text-base whitespace-nowrap" 
                        id="tabBtnUlasan" 
                        onclick="switchTab('ulasan')">
                    <span>Beri Ulasan</span>
                    <span class="text-xs text-neutral-400 font-normal"><?= $cUlasan ?></span>
                </button>

                <!-- Tab 3: Riwayat Pembelian -->
                <button type="button" 
                        class="tab-btn pb-3 flex items-center gap-2 text-sm sm:text-base whitespace-nowrap" 
                        id="tabBtnRiwayat" 
                        onclick="switchTab('riwayat')">
                    <span>Riwayat Pembelian</span>
                    <span class="text-xs text-neutral-400 font-normal"><?= $cRiwayat ?></span>
                </button>
            </div>
        </div>

        <!-- ================= BAGIAN C: AREA KONTEN TAB ================= -->
        
        <!-- ================= PANEL 1: LACAK PESANAN (DEFAULT ACTIVE) ================= -->
        <div id="panelLacak" class="tab-panel">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-8 pb-2">
                <h2 class="text-lg font-semibold text-neutral-900 m-0">Lacak Pesanan</h2>
                <span class="text-sm text-neutral-500">
                    <?= count($activeShipments) ?> pesanan dalam pengiriman
                </span>
            </div>

            <div class="mt-6 space-y-4">
                <?php if (!empty($activeShipments)): ?>
                    <?php foreach ($activeShipments as $ship): ?>
                        <div class="border border-neutral-200 bg-white p-5 md:p-6 transition-all hover:border-neutral-900">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-neutral-100 gap-3">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="text-xs font-mono font-semibold text-neutral-900">#SC-<?= str_pad((string)$ship['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                    <span class="text-xs text-neutral-400">·</span>
                                    <span class="text-xs text-neutral-500"><?= date('d M Y', strtotime($ship['tanggal'])) ?></span>
                                    <span class="text-xs text-neutral-400">·</span>
                                    <?php $shipMetode = \App\Models\PesananModel::normalizePaymentMethod($ship['metode_pembayaran'] ?? null); ?>
                                    <span class="inline-block text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 border <?= $shipMetode === 'qris_dana' ? 'bg-amber-50 text-amber-800 border-amber-300' : 'bg-sky-50 text-sky-800 border-sky-300' ?>">
                                        <?= esc(\App\Models\PesananModel::paymentMethodLabel($shipMetode)) ?>
                                    </span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <?php 
                                        $sStatus = strtolower($ship['status'] ?? '');
                                        $sBadge = ($sStatus === 'dikirim') 
                                            ? 'bg-neutral-900 text-white border-neutral-900' 
                                            : 'bg-neutral-100 text-neutral-800 border-neutral-300';
                                    ?>
                                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 border <?= $sBadge ?>">
                                        <?= esc(strtoupper($ship['status'] ?: 'PROSES')) ?>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pt-4">
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="w-16 h-16 bg-neutral-100 border border-neutral-200 shrink-0 overflow-hidden flex items-center justify-center">
                                        <?php 
                                            $folder = (strpos(strtolower($ship['produk_name'] ?? ''), 'bundle') !== false) ? 'bundle' : 'produk';
                                        ?>
                                        <img src="<?= esc(base_url('uploads/' . $folder . '/' . basename($ship['foto_produk'] ?? 'default.png')), 'attr') ?>" 
                                             alt="<?= esc($ship['produk_name'], 'attr') ?>" 
                                             class="w-full h-full object-cover"
                                             onerror="this.src='<?= esc(base_url('assets/img/default.jpg'), 'js') ?>'">
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-neutral-900 uppercase m-0"><?= esc($ship['produk_name']) ?></h3>
                                        <?php if (!empty($ship['items']) && count($ship['items']) > 1): ?>
                                            <span class="text-xs text-neutral-500 font-medium">+ <?= count($ship['items']) - 1 ?> item lainnya</span>
                                        <?php endif; ?>
                                        <p class="text-xs text-neutral-500 mt-1 m-0">
                                            Kurir: J&T Express · Resi: 
                                            <strong class="font-mono text-neutral-800">
                                                <?= (!empty($ship['nomor_resi']) && $ship['nomor_resi'] !== '-') ? esc($ship['nomor_resi']) : '<span class="text-neutral-400 font-normal italic">Belum terbit</span>' ?>
                                            </strong>
                                        </p>
                                    </div>
                                </div>

                                <div class="w-full md:w-auto text-left md:text-right shrink-0 flex flex-wrap items-center gap-2">
                                    <a href="<?= base_url('dashboard/lihat_resi/' . $ship['id']) ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-5 py-2.5 hover:bg-black hover:text-white transition-colors duration-200 text-decoration-none">
                                        Lacak Pengiriman
                                    </a>
                                    <?php if (strtolower($ship['status'] ?? '') === 'dikirim'): ?>
                                        <form action="<?= base_url('dashboard/pesanan/selesai/' . $ship['id']) ?>" method="POST" class="inline m-0" onsubmit="return confirm('Konfirmasi bahwa paket pesanan #SC-<?= str_pad((string)$ship['id'], 5, '0', STR_PAD_LEFT) ?> sudah Anda terima dengan baik?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="border border-emerald-600 bg-emerald-600 text-white text-xs font-semibold px-4 py-2.5 hover:bg-emerald-700 transition-colors duration-200 cursor-pointer">
                                                Pesanan Selesai
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="border border-neutral-200 bg-white p-12 text-center">
                        <p class="text-neutral-500 text-sm mb-4">Belum ada pesanan dalam proses pengiriman.</p>
                        <a href="<?= base_url('catalog') ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-8 py-3 hover:bg-black hover:text-white transition-colors text-decoration-none">
                            Mulai Belanja
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= PANEL 2: BERI ULASAN ================= -->
        <div id="panelUlasan" class="tab-panel hidden">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-8 pb-2">
                <h2 class="text-lg font-semibold text-neutral-900 m-0">Beri Ulasan</h2>
                <span class="text-sm text-neutral-500">
                    <?= count($readyForReview) ?> pesanan siap diulas
                </span>
            </div>

            <div class="mt-6 space-y-4">
                <?php if (!empty($readyForReview)): ?>
                    <?php foreach ($readyForReview as $rev): ?>
                        <div class="border border-neutral-200 bg-white p-5 md:p-6 transition-all hover:border-neutral-900">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-neutral-100 gap-3">
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-mono font-semibold text-neutral-900">#SC-<?= str_pad((string)$rev['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                    <span class="text-xs text-neutral-400">·</span>
                                    <span class="text-xs text-neutral-500"><?= date('d M Y', strtotime($rev['tanggal'])) ?></span>
                                </div>
                                <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 border border-neutral-300 text-neutral-600 bg-neutral-50">
                                    <?= (strtolower($rev['status']) === 'selesai') ? 'Pesanan Selesai' : 'Lunas' ?>
                                </span>
                            </div>

                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pt-4">
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="w-16 h-16 bg-neutral-100 border border-neutral-200 shrink-0 overflow-hidden flex items-center justify-center">
                                        <?php 
                                            $folder = (strpos(strtolower($rev['produk_name'] ?? ''), 'bundle') !== false) ? 'bundle' : 'produk';
                                        ?>
                                        <img src="<?= base_url('uploads/' . $folder . '/' . basename($rev['foto_produk'] ?? 'default.png')) ?>" 
                                             alt="<?= esc($rev['produk_name']) ?>" 
                                             class="w-full h-full object-cover"
                                             onerror="this.src='<?= base_url('assets/img/default.jpg') ?>'">
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-neutral-900 uppercase m-0"><?= esc($rev['produk_name']) ?></h3>
                                        <?php if (!empty($rev['items']) && count($rev['items']) > 1): ?>
                                            <p class="text-xs text-neutral-500 mt-1 m-0">+ <?= count($rev['items']) - 1 ?> item lainnya</p>
                                        <?php else: ?>
                                            <p class="text-xs text-neutral-500 mt-1 m-0">Penerima: <?= esc($rev['nama_pelanggan']) ?></p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="w-full md:w-auto text-left md:text-right shrink-0">
                                    <button type="button" 
                                            class="inline-block border border-black bg-black text-white text-xs font-semibold px-6 py-2.5 hover:bg-neutral-800 transition-colors duration-200 cursor-pointer"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#modalUlasan-<?= $rev['id'] ?>"
                                            data-toggle="modal" 
                                            data-target="#modalUlasan-<?= $rev['id'] ?>">
                                        Tulis Ulasan
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="border border-neutral-200 bg-white p-12 text-center">
                        <p class="text-neutral-500 text-sm mb-4">Belum ada pesanan yang siap untuk diulas.</p>
                        <a href="<?= base_url('catalog') ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-8 py-3 hover:bg-black hover:text-white transition-colors text-decoration-none">
                            Mulai Belanja
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ================= PANEL 3: RIWAYAT PEMBELIAN (CLEAN TANPA UPSELLING BLOK) ================= -->
        <div id="panelRiwayat" class="tab-panel hidden">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mt-8 pb-2">
                <h2 class="text-lg font-semibold text-neutral-900 m-0">Riwayat Pembelian</h2>
                <span class="text-sm text-neutral-500">
                    <?= $cRiwayat ?> total pesanan
                </span>
            </div>

            <div class="mt-6 space-y-4">
                <?php if (!empty($dataRiwayat)): ?>
                    <?php foreach ($dataRiwayat as $row): ?>
                        <div class="border border-neutral-200 bg-white p-5 md:p-6 transition-all hover:border-neutral-900">
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-neutral-100 gap-3">
                                <div class="flex items-center gap-3 flex-wrap">
                                    <span class="text-xs font-mono font-semibold text-neutral-900">#SC-<?= str_pad((string)$row['id'], 5, '0', STR_PAD_LEFT) ?></span>
                                    <span class="text-xs text-neutral-400">·</span>
                                    <span class="text-xs text-neutral-500"><?= date('d M Y', strtotime($row['tanggal'])) ?></span>
                                    <span class="text-xs text-neutral-400">·</span>
                                    <?php
                                        $rowMetode      = \App\Models\PesananModel::normalizePaymentMethod($row['metode_pembayaran'] ?? null);
                                        $rowMetodeLabel = \App\Models\PesananModel::paymentMethodLabel($rowMetode);
                                        $rowMetodeBadge = ($rowMetode === \App\Models\PesananModel::METHOD_QRIS_DANA)
                                            ? 'bg-amber-50 text-amber-800 border-amber-300'
                                            : 'bg-sky-50 text-sky-800 border-sky-300';
                                    ?>
                                    <span class="inline-block text-[10px] font-semibold uppercase tracking-wider px-2 py-0.5 border <?= $rowMetodeBadge ?>">
                                        <?= esc($rowMetodeLabel) ?>
                                    </span>
                                </div>
                                <div>
                                    <?php 
                                        $st = strtolower($row['status'] ?? 'pending');
                                        switch ($st) {
                                            case 'selesai':
                                                $badgeClass  = 'bg-emerald-50 text-emerald-800 border-emerald-300';
                                                $statusLabel = 'SELESAI';
                                                break;
                                            case 'dikirim':
                                                $badgeClass  = 'bg-neutral-900 text-white border-neutral-900';
                                                $statusLabel = 'DIKIRIM';
                                                break;
                                            case 'proses':
                                                $badgeClass  = 'bg-indigo-50 text-indigo-800 border-indigo-300';
                                                $statusLabel = 'DIPROSES';
                                                break;
                                            case 'lunas':
                                                $badgeClass  = 'bg-blue-50 text-blue-800 border-blue-300';
                                                $statusLabel = 'LUNAS';
                                                break;
                                            case 'menunggu_verifikasi':
                                                $badgeClass  = 'bg-amber-50 text-amber-900 border-amber-400';
                                                $statusLabel = 'MENUNGGU VERIFIKASI';
                                                break;
                                            case 'ditolak':
                                                $badgeClass  = 'bg-red-50 text-red-800 border-red-400';
                                                $statusLabel = 'BUKTI DITOLAK';
                                                break;
                                            case 'dibatalkan':
                                                $badgeClass  = 'bg-red-50 text-red-800 border-red-300';
                                                $statusLabel = 'DIBATALKAN';
                                                break;
                                            case 'pending':
                                            default:
                                                $badgeClass  = 'bg-amber-50 text-amber-800 border-amber-300';
                                                $statusLabel = 'PENDING';
                                                break;
                                        }
                                    ?>
                                    <span class="inline-block text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 border <?= $badgeClass ?>">
                                        <?= esc($statusLabel) ?>
                                    </span>
                                </div>
                            </div>

                            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 pt-4">
                                <div class="flex items-center gap-4 flex-1">
                                    <div class="w-16 h-16 bg-neutral-100 border border-neutral-200 shrink-0 overflow-hidden flex items-center justify-center">
                                        <?php 
                                            $folder = (strpos(strtolower($row['produk_name'] ?? ''), 'bundle') !== false) ? 'bundle' : 'produk';
                                        ?>
                                        <img src="<?= esc(base_url('uploads/' . $folder . '/' . basename($row['foto_produk'] ?? 'default.png')), 'attr') ?>" 
                                             alt="<?= esc($row['produk_name'], 'attr') ?>" 
                                             class="w-full h-full object-cover"
                                             onerror="this.src='<?= esc(base_url('assets/img/default.jpg'), 'js') ?>'">
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-neutral-900 uppercase m-0"><?= esc($row['produk_name']) ?></h3>
                                        <?php if (!empty($row['items']) && count($row['items']) > 1): ?>
                                            <span class="text-xs text-neutral-500 font-medium">+ <?= count($row['items']) - 1 ?> item lainnya</span>
                                        <?php endif; ?>
                                        <p class="text-xs text-neutral-500 mt-1 m-0">Penerima: <?= esc($row['nama_pelanggan']) ?></p>
                                        <div class="text-sm font-bold text-neutral-900 font-mono mt-1">Rp <?= number_format($row['total'], 0, ',', '.') ?></div>
                                        <?php if ($st === 'ditolak' && !empty($row['catatan_verifikasi'])): ?>
                                            <p class="text-xs text-red-700 mt-1.5 mb-0 bg-red-50 border border-red-200 px-2.5 py-1">
                                                <strong>Catatan Admin:</strong> <?= esc($row['catatan_verifikasi']) ?>
                                            </p>
                                        <?php elseif ($st === 'menunggu_verifikasi'): ?>
                                            <p class="text-xs text-amber-800 mt-1 mb-0">
                                                Bukti QRIS DANA telah diunggah &mdash; menunggu pengecekan Admin.
                                            </p>
                                        <?php endif; ?>
                                    </div>
                                </div>

                                <div class="w-full md:w-auto text-left md:text-right shrink-0 flex flex-wrap items-center gap-2">
                                    <?php if ($rowMetode === \App\Models\PesananModel::METHOD_QRIS_DANA && $st === 'pending'): ?>
                                        <a href="<?= base_url('dashboard/bayar/' . $row['id']) ?>" class="inline-block border border-black bg-black text-white text-xs font-semibold px-5 py-2.5 hover:bg-neutral-800 transition-colors duration-200 text-decoration-none uppercase tracking-wider">
                                            Unggah Bukti Pembayaran
                                        </a>
                                    <?php elseif ($rowMetode === \App\Models\PesananModel::METHOD_QRIS_DANA && $st === 'ditolak'): ?>
                                        <a href="<?= base_url('dashboard/bayar/' . $row['id']) ?>" class="inline-block border border-red-700 bg-red-700 text-white text-xs font-semibold px-5 py-2.5 hover:bg-red-800 transition-colors duration-200 text-decoration-none uppercase tracking-wider">
                                            Unggah Ulang Bukti
                                        </a>
                                    <?php elseif ($rowMetode === \App\Models\PesananModel::METHOD_QRIS_DANA && $st === 'menunggu_verifikasi'): ?>
                                        <a href="<?= base_url('dashboard/bayar/' . $row['id']) ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-5 py-2.5 hover:bg-black hover:text-white transition-colors duration-200 text-decoration-none uppercase tracking-wider">
                                            Lihat Status Verifikasi
                                        </a>
                                    <?php elseif ($st === 'pending'): ?>
                                        <a href="<?= base_url('dashboard/bayar/' . $row['id']) ?>" class="inline-block border border-black bg-black text-white text-xs font-semibold px-5 py-2.5 hover:bg-neutral-800 transition-colors duration-200 text-decoration-none uppercase tracking-wider">
                                            Lanjutkan Pembayaran
                                        </a>
                                    <?php elseif ($st === 'dikirim'): ?>
                                        <a href="<?= base_url('dashboard/lihat_resi/' . $row['id']) ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-5 py-2.5 hover:bg-black hover:text-white transition-colors duration-200 text-decoration-none">
                                            Lacak Pengiriman
                                        </a>
                                        <form action="<?= base_url('dashboard/pesanan/selesai/' . $row['id']) ?>" method="POST" class="inline m-0" onsubmit="return confirm('Konfirmasi bahwa pesanan #SC-<?= str_pad((string)$row['id'], 5, '0', STR_PAD_LEFT) ?> telah Anda terima?');">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="border border-emerald-600 bg-emerald-600 text-white text-xs font-semibold px-4 py-2.5 hover:bg-emerald-700 transition-colors duration-200 cursor-pointer">
                                                Pesanan Selesai
                                            </button>
                                        </form>
                                    <?php elseif ($st === 'selesai'): ?>
                                        <a href="<?= base_url('order/success/' . $row['id']) ?>" class="inline-block border border-neutral-900 bg-neutral-900 text-white text-xs font-semibold px-4 py-2.5 hover:bg-neutral-800 transition-colors duration-200 text-decoration-none">
                                            Rincian Pesanan
                                        </a>
                                        <button type="button" 
                                                class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-5 py-2.5 hover:bg-black hover:text-white transition-colors duration-200 cursor-pointer"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#modalUlasan-<?= $row['id'] ?>"
                                                data-toggle="modal" 
                                                data-target="#modalUlasan-<?= $row['id'] ?>">
                                            Beri Ulasan
                                        </button>
                                    <?php else: ?>
                                        <a href="<?= base_url('order/success/' . $row['id']) ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-6 py-2.5 hover:bg-black hover:text-white transition-colors duration-200 text-decoration-none">
                                            Rincian Pesanan
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="border border-neutral-200 bg-white p-12 text-center">
                        <p class="text-neutral-500 text-sm mb-4">Belum ada riwayat pesanan.</p>
                        <a href="<?= base_url('catalog') ?>" class="inline-block border border-black bg-transparent text-black text-xs font-semibold px-8 py-3 hover:bg-black hover:text-white transition-colors text-decoration-none">
                            Mulai Belanja
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>

    </div>
</div>

<!-- ================= MODALS PENILAIAN PRODUK (IN-PAGE SPA) ================= -->
<?php 
    $modalOrders = [];
    if (!empty($readyForReview)) {
        foreach ($readyForReview as $mOrder) {
            $modalOrders[$mOrder['id']] = $mOrder;
        }
    }
    if (!empty($dataRiwayat)) {
        foreach ($dataRiwayat as $mOrder) {
            if (strtolower($mOrder['status'] ?? '') === 'selesai') {
                $modalOrders[$mOrder['id']] = $mOrder;
            }
        }
    }
?>
<?php foreach ($modalOrders as $orderId => $mItem): ?>
    <div class="modal fade" id="modalUlasan-<?= $orderId ?>" tabindex="-1" aria-labelledby="modalLabel-<?= $orderId ?>" aria-hidden="true" style="font-family: 'Inter', -apple-system, sans-serif;">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-0 shadow-lg">
                
                <div class="modal-header border-b border-neutral-200 p-4 bg-neutral-50 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-semibold tracking-widest text-neutral-500 uppercase block">PENILAIAN PRODUK</span>
                        <h5 class="modal-title text-sm font-bold uppercase tracking-wider text-neutral-900 m-0" id="modalLabel-<?= $orderId ?>">
                            <?= esc($mItem['produk_name']) ?>
                        </h5>
                        <span class="text-[11px] font-mono text-neutral-400">Pesanan #SC-<?= str_pad((string)$orderId, 5, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" data-dismiss="modal" aria-label="Close"></button>
                </div>

                <form action="<?= base_url('dashboard/simpan_ulasan') ?>" method="POST" id="formUlasan-<?= $orderId ?>" onsubmit="return validateRating(<?= $orderId ?>)">
                    <?= csrf_field() ?>
                    <input type="hidden" name="pesanan_id" value="<?= $orderId ?>">
                    <input type="hidden" name="produk_id" value="<?= (int)($mItem['primary_produk_id'] ?? ($mItem['items'][0]['produk_id'] ?? 0)) ?>">
                    <input type="hidden" name="rating" id="ratingInput-<?= $orderId ?>" value="" required>

                    <div class="modal-body p-6 text-center">
                        <p class="text-xs text-neutral-600 mb-2">
                            Bagaimana kualitas bahan dan kepuasan Anda terhadap pakaian streetwear ini?
                        </p>

                        <!-- Star Rating Interaktif 1-5 -->
                        <div class="flex justify-center gap-3 my-4 star-box" id="starBox-<?= $orderId ?>">
                            <?php for ($s = 1; $s <= 5; $s++): ?>
                                <i class="bi bi-star-fill text-2xl cursor-pointer text-neutral-300 transition-colors duration-150 star-item-<?= $orderId ?>" 
                                   data-score="<?= $s ?>" 
                                   onclick="setScore(<?= $orderId ?>, <?= $s ?>)"
                                   onmouseenter="hoverScore(<?= $orderId ?>, <?= $s ?>)"
                                   onmouseleave="resetScore(<?= $orderId ?>)"></i>
                            <?php endfor; ?>
                        </div>

                        <div id="ratingLabel-<?= $orderId ?>" class="text-xs font-semibold uppercase tracking-wider text-neutral-500 mb-4 h-4">
                            Pilih Bintang
                        </div>

                        <div class="text-left mb-2">
                            <label class="text-[11px] font-semibold uppercase tracking-wider text-neutral-700 block mb-1">
                                Ulasan Pengalaman Bahan & Ukuran:
                            </label>
                            <textarea name="komentar" id="komentar-<?= $orderId ?>" rows="4"
                                      class="w-full p-3 border border-neutral-200 text-neutral-800 text-xs focus:border-black focus:outline-none"
                                      placeholder="Ceritakan kualitas bahan (ketebalan katun, kelembutan), kerapian sablon/jahitan, dan kecocokan ukuran streetwear ini... (Opsional)"></textarea>
                        </div>

                        <div id="errorRating-<?= $orderId ?>" class="hidden text-left p-2.5 bg-red-50 border border-red-200 text-red-700 text-xs mb-2">
                            <i class="bi bi-exclamation-circle me-1"></i> Silakan pilih bintang terlebih dahulu.
                        </div>
                    </div>

                    <div class="modal-footer border-t border-neutral-200 p-4 bg-neutral-50 flex justify-between">
                        <button type="button" class="border border-neutral-300 bg-white text-neutral-700 text-xs font-semibold px-5 py-2.5 hover:bg-neutral-100 transition-colors uppercase tracking-wider" data-bs-dismiss="modal" data-dismiss="modal">
                            Batal
                        </button>
                        <button type="submit" class="border border-black bg-black text-white text-xs font-semibold px-6 py-2.5 hover:bg-neutral-800 transition-colors uppercase tracking-wider cursor-pointer">
                            Kirim Ulasan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
<?php endforeach; ?>

<script>
function switchTab(tabName) {
    const tabs = ['lacak', 'ulasan', 'riwayat'];
    tabs.forEach(t => {
        const btn = document.getElementById('tabBtn' + t.charAt(0).toUpperCase() + t.slice(1));
        const panel = document.getElementById('panel' + t.charAt(0).toUpperCase() + t.slice(1));
        
        if (btn) {
            btn.classList.remove('active');
        }
        if (panel) {
            panel.classList.add('hidden');
        }
    });

    const activeBtn = document.getElementById('tabBtn' + tabName.charAt(0).toUpperCase() + tabName.slice(1));
    const activePanel = document.getElementById('panel' + tabName.charAt(0).toUpperCase() + tabName.slice(1));
    
    if (activeBtn) {
        activeBtn.classList.add('active');
    }
    if (activePanel) {
        activePanel.classList.remove('hidden');
    }

    if (history.pushState) {
        history.pushState(null, null, '#tab=' + tabName);
    }
}

const userRatings = {};

function setScore(orderId, score) {
    userRatings[orderId] = score;
    const input = document.getElementById('ratingInput-' + orderId);
    if (input) input.value = score;
    const labels = {
        1: '1 / 5 - Sangat Mengecewakan',
        2: '2 / 5 - Kurang Memuaskan',
        3: '3 / 5 - Cukup Standar',
        4: '4 / 5 - Bagus & Nyaman',
        5: '5 / 5 - Sangat Puas & Berkualitas'
    };
    const lbl = document.getElementById('ratingLabel-' + orderId);
    if (lbl) lbl.innerText = labels[score] || (score + ' / 5');
    const err = document.getElementById('errorRating-' + orderId);
    if (err) err.classList.add('hidden');
    paintStars(orderId, score);
}

function hoverScore(orderId, score) {
    paintStars(orderId, score);
}

function resetScore(orderId) {
    const cur = userRatings[orderId] || 0;
    paintStars(orderId, cur);
}

function paintStars(orderId, count) {
    const stars = document.querySelectorAll('.star-item-' + orderId);
    stars.forEach(s => {
        const val = parseInt(s.getAttribute('data-score'));
        if (val <= count) {
            s.classList.remove('text-neutral-300');
            s.classList.add('text-amber-500');
        } else {
            s.classList.remove('text-amber-500');
            s.classList.add('text-neutral-300');
        }
    });
}

function validateRating(orderId) {
    const input = document.getElementById('ratingInput-' + orderId);
    if (!input || !input.value || parseInt(input.value) < 1) {
        const err = document.getElementById('errorRating-' + orderId);
        if (err) err.classList.remove('hidden');
        return false;
    }
    return true;
}

document.addEventListener('DOMContentLoaded', function () {
    const hash = window.location.hash;
    if (hash.includes('tab=ulasan')) {
        switchTab('ulasan');
    } else if (hash.includes('tab=riwayat')) {
        switchTab('riwayat');
    } else {
        switchTab('lacak');
    }
});
</script>

<?= $this->endSection() ?>
