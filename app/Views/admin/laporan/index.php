<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h3 class="mb-1">Data Laporan Penjualan</h3>
        <p class="text-secondary small mb-0">Daftar seluruh pesanan. Pesanan dikelola di menu Pesanan; laporan ini hanya untuk dibaca.</p>
    </div>
    <div class="text-end">
        <div class="small text-secondary text-uppercase">Total Omzet (Lunas s.d. Selesai)</div>
        <div class="fs-4 fw-bold font-monospace">Rp <?= number_format((float) ($totalOmzet ?? 0), 0, ',', '.') ?></div>
    </div>
</div>

<table id="tableLaporan" class="table table-bordered table-striped w-100">
    <thead class="table-dark">
        <tr>
            <th width="50">No</th>
            <th>ID Pemesanan</th>
            <th>Nama Pelanggan</th>
            <th>Metode</th>
            <th>Tanggal</th>
            <th>Total Pembayaran</th>
            <th>Status</th>
        </tr>
    </thead>
</table>

<script>
    $(function () {
        $('#tableLaporan').DataTable({
            processing: true,
            responsive: true,
            ajax: "<?= base_url('admin/laporan/getData') ?>",
            columns: [
                { data: 'no' },
                { data: 'id_pemesanan' },
                { data: 'nama_pelanggan' },
                { data: 'metode' },
                { data: 'tanggal' },
                { data: 'total_pembayaran' },
                { data: 'status' }
            ]
        });
    });
</script>

<?= $this->endSection() ?>
