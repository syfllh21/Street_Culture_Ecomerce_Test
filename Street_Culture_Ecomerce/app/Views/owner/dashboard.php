<?= $this->extend('owner/layouts/owner_layout') ?>
<?= $this->section('content') ?>

<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <p class="text-muted mb-1">Total Pesanan (Sistem)</p>
                <h3 class="fw-bold">
                    <?= number_format($totalPesanan, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <p class="text-muted mb-1">Pesanan Masuk Hari Ini</p>
                <h3 class="fw-bold text-primary">
                    <?= $totalPenjualanHariIni ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <p class="text-muted mb-1">Total Akumulasi Pendapatan</p>
                <h3 class="fw-bold text-success">
                    Rp
                    <?= number_format($totalPendapatan, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4 bg-light">
            <div class="card-body">
                <p class="text-muted mb-1">Pendapatan Hari Ini</p>
                <h3 class="fw-bold text-info">
                    Rp
                    <?= number_format($harianRevenue, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <p class="text-muted mb-1">Pendapatan Minggu Ini</p>
                <h3 class="fw-bold text-primary">
                    Rp
                    <?= number_format($mingguanRevenue, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body">
                <p class="text-muted mb-1">Pendapatan Bulan Ini</p>
                <h3 class="fw-bold text-warning">
                    Rp
                    <?= number_format($bulananRevenue, 0, ',', '.') ?>
                </h3>
            </div>
        </div>
    </div>

</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body">
        <h5 class="fw-semibold mb-4">Grafik Performa Revenue (30 Hari Terakhir)</h5>
        <div style="height: 300px;">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('revenueChart').getContext('2d');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= $chartLabels ?>,
            datasets: [{
                label: 'Pendapatan',
                data: <?= $chartData ?>,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#0d6efd',
                pointRadius: 4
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