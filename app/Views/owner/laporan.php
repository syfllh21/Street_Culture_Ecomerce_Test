<?= $this->extend('owner/layouts/owner_layout') ?>
<?= $this->section('content') ?>

<div class="card border-0 shadow-sm rounded-4 mb-4 d-print-none">
    <div class="card-body">
        <form action="" method="get" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold">Dari Tanggal</label>
                <input type="date" name="start_date" class="form-control" value="<?= esc((string) $start, 'attr') ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-bold">Sampai Tanggal</label>
                <input type="date" name="end_date" class="form-control" value="<?= esc((string) $end, 'attr') ?>">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary">Filter Laporan</button>
                <a href="<?= base_url('owner/laporan') ?>" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">

        <div class="d-flex justify-content-between align-items-start mb-4">
            <div>
                <h4 class="fw-bold mb-1">Laporan Penjualan Street Culture</h4>
                <p class="text-muted mb-0">
                    Periode:
                    <?= $start ? date('d/m/Y', strtotime($start)) : '-' ?> s/d
                    <?= $end ? date('d/m/Y', strtotime($end)) : '-' ?>
                </p>
            </div>
            <a href="<?= esc(base_url('owner/laporan/print') . '?' . http_build_query(['start_date' => (string) $start, 'end_date' => (string) $end]), 'attr') ?>"
                target="_blank" rel="noopener noreferrer"
                class="btn btn-success">
                <i class="bi bi-printer"></i> Cetak ke Tab Baru
            </a>
        </div>

        <hr>

        <div class="row g-3 mb-4 text-center">
            <div class="col-md-6">
                <div class="bg-light rounded-3 p-3">
                    <small class="text-muted d-block">Total Transaksi</small>
                    <h4 class="fw-bold mb-0">
                        <?= count($pesanan) ?>
                    </h4>
                </div>
            </div>
            <div class="col-md-6">
                <div class="bg-light rounded-3 p-3">
                    <small class="text-muted d-block text-success">Total Pendapatan</small>
                    <h4 class="fw-bold mb-0 text-success">
                        Rp
                        <?= number_format($totalPendapatan, 0, ',', '.') ?>
                    </h4>
                </div>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>No. Pesanan</th>
                        <th>Nama Pelanggan</th>
                        <th>Metode</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                        <th class="text-end">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pesanan)): ?>
                        <?php $no = 1;
                        foreach ($pesanan as $p):
                            $metode = \App\Models\PesananModel::normalizePaymentMethod($p['metode_pembayaran'] ?? null);
                            $metodeLabel = \App\Models\PesananModel::paymentMethodLabel($metode);
                            $metodeStyle = ($metode === \App\Models\PesananModel::METHOD_QRIS_DANA)
                                ? 'background-color:#fef3c7;color:#92400e;border:1px solid #fcd34d;'
                                : 'background-color:#e0f2fe;color:#075985;border:1px solid #7dd3fc;';
                        ?>
                            <tr>
                                <td class="text-center">
                                    <?= $no++ ?>
                                </td>
                                <td class="text-center fw-bold">ORD-
                                    <?= str_pad($p['id'], 5, '0', STR_PAD_LEFT) ?>
                                </td>
                                <td>
                                    <?= esc($p['nama_pelanggan'] ?? 'Pelanggan Umum') ?>
                                </td>
                                <td class="text-center">
                                    <span class="badge" style="<?= $metodeStyle ?>">
                                        <?= esc($metodeLabel) ?>
                                    </span>
                                </td>
                                <td class="text-center">
                                    <?= date('d/m/Y', strtotime($p['tanggal'])) ?>
                                </td>
                                <td class="text-center">
                                    <span
                                        class="badge <?= in_array(strtolower((string) $p['status']), ['lunas', 'selesai'], true) ? 'bg-success' : 'bg-primary' ?>">
                                        <?= esc(ucfirst((string) $p['status'])) ?>
                                    </span>
                                </td>
                                <td class="text-end fw-bold">
                                    Rp
                                    <?= number_format($p['total'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">Data tidak tersedia untuk periode ini.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="d-none d-print-block mt-5">
            <div class="row">
                <div class="col-8"></div>
                <div class="col-4 text-center">
                    <p>Dicetak pada:
                        <?= date('d/m/Y H:i') ?>
                    </p>
                    <br><br><br>
                    <p class="fw-bold"><u><?= esc((string) (session()->get('name') ?? 'Owner')) ?></u></p>
                    <p>Owner Street Culture</p>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    @media print {

        .d-print-none,
        .main-sidebar,
        .main-header,
        .btn,
        .breadcrumb {
            display: none !important;
        }

        .card {
            border: none !important;
            box-shadow: none !important;
        }

        body {
            background: #fff !important;
        }

        @page {
            margin: 1cm;
        }
    }
</style>

<?= $this->endSection() ?>