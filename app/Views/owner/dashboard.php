<?= $this->extend('owner/layouts/owner_layout') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Dashboard & Analitik Owner</h3>
        <p class="text-muted mb-0">Pemantauan performa bisnis, tren omzet penjualan, dan laporan keuangan toko secara real-time.</p>
    </div>
    <span class="badge bg-dark px-3 py-2 rounded-pill font-monospace">
        <i class="bi bi-shield-check me-1"></i> Data Terverifikasi Lunas
    </span>
</div>

<!-- SECTION 1: IKHTISAR REVENUE & PENJUALAN -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Total Pesanan Sah</p>
                <h3 class="fw-bold mb-1">
                    <?= number_format($totalPesananLunas, 0, ',', '.') ?>
                </h3>
                <small class="text-muted">Dari total <?= number_format($totalPesanan, 0, ',', '.') ?> pesanan masuk</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Pesanan Hari Ini</p>
                <h3 class="fw-bold text-primary mb-1">
                    <?= $totalPenjualanHariIni ?>
                </h3>
                <small class="text-muted">Transaksi berstatus lunas hari ini</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Total Omzet Akumulasi</p>
                <h3 class="fw-bold text-success mb-1">
                    Rp <?= number_format($totalPendapatan, 0, ',', '.') ?>
                </h3>
                <small class="text-success"><i class="bi bi-check-circle"></i> Hanya transaksi sah</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card border-0 shadow-sm rounded-4 h-100">
            <div class="card-body">
                <p class="text-muted small text-uppercase fw-semibold mb-1">Omzet Hari Ini</p>
                <h3 class="fw-bold text-info mb-1">
                    Rp <?= number_format($harianRevenue, 0, ',', '.') ?>
                </h3>
                <small class="text-muted">Tanggal: <?= date('d M Y') ?></small>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center py-3">
                <div>
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Pendapatan Minggu Ini (Senin - Minggu)</p>
                    <h4 class="fw-bold text-primary mb-0">Rp <?= number_format($mingguanRevenue, 0, ',', '.') ?></h4>
                </div>
                <div class="bg-primary-subtle text-primary p-3 rounded-circle">
                    <i class="bi bi-calendar-week fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body d-flex justify-content-between align-items-center py-3">
                <div>
                    <p class="text-muted small text-uppercase fw-semibold mb-1">Pendapatan Bulan Ini (<?= date('F Y') ?>)</p>
                    <h4 class="fw-bold text-warning mb-0">Rp <?= number_format($bulananRevenue, 0, ',', '.') ?></h4>
                </div>
                <div class="bg-warning-subtle text-warning p-3 rounded-circle">
                    <i class="bi bi-calendar-month fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- SECTION 2: GRAFIK TREN PENDAPATAN 30 HARI TERAKHIR -->
<div class="card border-0 shadow-sm rounded-4 mb-4">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-semibold mb-1">Grafik Tren Omzet Penjualan (30 Hari Terakhir)</h5>
                <small class="text-muted">Visualisasi pendapatan harian terverifikasi lunas dalam 1 bulan kalender.</small>
            </div>
        </div>
        <div style="height: 320px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" integrity="sha384-9nhczxUqK87bcKHh20fSQcTGD4qq5GhayNYSYWqwBkINBhOfQLg/P5HG5lF1urn4" crossorigin="anonymous"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $chartLabels ?>,
            datasets: [{
                label: 'Pendapatan Sah',
                data: <?= $chartData ?>,
                borderColor: '#111827',
                backgroundColor: 'rgba(17, 24, 39, 0.06)',
                borderWidth: 2.5,
                tension: 0.35,
                fill: true,
                pointBackgroundColor: '#111827',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: function (context) {
                            let label = context.dataset.label || '';
                            if (label) label += ': ';
                            if (context.parsed.y !== null) {
                                label += new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', maximumFractionDigits: 0 }).format(context.parsed.y);
                            }
                            return label;
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function (value) {
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>
