<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px;">Ulasan & Testimoni</h4>
        <small class="text-muted">Kelola rating bintang dan ulasan kepuasan bahan dari pelanggan terverifikasi</small>
    </div>
    <div class="col-md-6 text-end">
        <span class="badge bg-dark text-white rounded-0 px-3 py-2 text-uppercase" style="letter-spacing: 0.05em;">
            <i class="bi bi-shield-check me-1"></i> Social Proof Master
        </span>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tableUlasan" class="table table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="25%">Produk</th>
                        <th width="20%">Pelanggan</th>
                        <th width="15%">Rating</th>
                        <th width="25%">Komentar</th>
                        <th width="10%">Tanggal</th>
                        <th width="10%" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<script>
    $(function () {
        const table = $('#tableUlasan').DataTable({
            processing: true,
            responsive: true,
            ajax: "<?= base_url('admin/ulasan/getData') ?>",
            columns: [
                { data: 'no', className: 'text-center' },
                { data: 'produk' },
                { data: 'pelanggan' },
                { data: 'rating' },
                { data: 'komentar' },
                { data: 'tanggal' },
                { data: 'aksi', className: 'text-center', orderable: false }
            ]
        });

        // Hapus Ulasan (Moderasi Spam)
        $(document).on('click', '.btnHapusUlasan', function () {
            const id = $(this).data('id');
            if (confirm("Apakah Anda yakin ingin menghapus ulasan ini? Tindakan ini bersifat permanen.")) {
                let btn = $(this);
                btn.prop('disabled', true);
                $.ajax({
                    url: "<?= base_url('admin/ulasan/delete') ?>",
                    type: "POST",
                    data: {
                        id: id,
                        '<?= csrf_token() ?>': $('meta[name="csrf-token"]').attr('content') || getCsrfCookie()
                    },
                    success: function (res) {
                        alert(res.msg || "Ulasan berhasil dihapus.");
                        table.ajax.reload();
                    },
                    error: function (xhr) {
                        alert("Gagal menghapus ulasan: " + (xhr.responseJSON?.msg || "Terjadi kesalahan server (" + xhr.status + ")"));
                    },
                    complete: function () {
                        btn.prop('disabled', false);
                    }
                });
            }
        });
    });
</script>

<?= $this->endSection() ?>

