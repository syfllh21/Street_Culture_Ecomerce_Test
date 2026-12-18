<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .stat-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        border-radius: 15px;
    }
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
    }
    .icon-box {
        width: 60px;
        height: 60px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        margin: 0 auto 15px;
    }
</style>

<div class="row g-4">
    <div class="col-md-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="icon-box bg-primary bg-opacity-10">
                    <i class="bi bi-people fs-2 text-primary"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= number_format($total_user) ?></h3>
                <p class="text-muted small mb-0">Total Pelanggan</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="icon-box bg-success bg-opacity-10">
                    <i class="bi bi-box-seam fs-2 text-success"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= number_format($total_produk) ?></h3>
                <p class="text-muted small mb-0">Total Produk</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="icon-box bg-warning bg-opacity-10">
                    <i class="bi bi-cart-check fs-2 text-warning"></i>
                </div>
                <h3 class="fw-bold mb-1"><?= number_format($total_pesanan) ?></h3>
                <p class="text-muted small mb-0">Pesanan Masuk</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm h-100">
            <div class="card-body text-center">
                <div class="icon-box bg-danger bg-opacity-10">
                    <i class="bi bi-cash-stack fs-2 text-danger"></i>
                </div>
                <h3 class="fw-bold mb-1">Rp <?= number_format($total_penjualan, 0, ',', '.') ?></h3>
                <p class="text-muted small mb-0">Total Pendapatan</p>
            </div>
        </div>
    </div>
</div>

<div class="card mt-4 shadow-sm border-0" style="border-radius: 15px;">
    <div class="card-body p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold m-0"><i class="bi bi-graph-up-arrow me-2"></i>Grafik Penjualan Tahun <?= date('Y') ?></h5>
            <span class="badge bg-light text-dark">Data Bulanan</span>
        </div>
        <div style="height: 400px;">
            <canvas id="chartPenjualan"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" integrity="sha384-9nhczxUqK87bcKHh20fSQcTGD4qq5GhayNYSYWqwBkINBhOfQLg/P5HG5lF1urn4" crossorigin="anonymous"></script>

<script>
    const ctx = document.getElementById('chartPenjualan').getContext('2d');
    
    // Gradient Background untuk Grafik
    const gradient = ctx.createLinearGradient(0, 0, 0, 400);
    gradient.addColorStop(0, 'rgba(13, 110, 253, 0.4)');
    gradient.addColorStop(1, 'rgba(13, 110, 253, 0)');

    new Chart(ctx, {
        type: 'line', // Diubah ke 'line' agar terlihat lebih modern untuk tren
        data: {
            labels: <?= json_encode($bulan) ?>,
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: <?= json_encode($total_bulanan) ?>,
                backgroundColor: gradient,
                borderColor: '#0d6efd',
                borderWidth: 3,
                fill: true,
                tension: 0.4, // Membuat garis melengkung (smooth)
                pointBackgroundColor: '#0d6efd',
                pointRadius: 5,
                pointHoverRadius: 8
            }]
        },
        options: {
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        drawBorder: false,
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value/1000000) + 'jt';
                            return 'Rp ' + value.toLocaleString('id-ID');
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

<?= $this->endSection() ?>