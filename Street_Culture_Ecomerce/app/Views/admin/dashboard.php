<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">

    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-people fs-2 text-primary"></i>
                <h4><?= $total_user ?></h4>
                <small>Total User</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-box-seam fs-2 text-success"></i>
                <h4><?= $total_produk ?></h4>
                <small>Total Produk</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-cart-check fs-2 text-warning"></i>
                <h4><?= $total_pesanan ?></h4>
                <small>Total Pesanan</small>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body text-center">
                <i class="bi bi-cash-stack fs-2 text-danger"></i>
                <h4>Rp <?= number_format($total_penjualan) ?></h4>
                <small>Total Penjualan</small>
            </div>
        </div>
    </div>

</div>

<div class="card mt-4 shadow-sm">
    <div class="card-body">
        <h5>Grafik Penjualan Bulanan</h5>
        <canvas id="chartPenjualan"></canvas>
    </div>
</div>

<script>
    new Chart(document.getElementById('chartPenjualan'), {
        type: 'bar',
        data: {
            labels: <?= json_encode($bulan) ?>,
            datasets: [{
                label: 'Penjualan',
                data: <?= json_encode($total_bulanan) ?>,
                backgroundColor: '#0d6efd'
            }]
        }
    });
</script>

<?= $this->endSection() ?>