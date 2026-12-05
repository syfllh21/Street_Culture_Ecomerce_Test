<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px;">Kategori Produk</h4>
        <small class="text-muted">Kelola struktur klasifikasi koleksi streetwear</small>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-dark rounded-0 px-3" id="btnTambahKategori">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tableKategori" class="table table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="8%">No</th>
                        <th>Nama Kategori</th>
                        <th width="20%">Total Produk</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Kategori -->
<div class="modal fade" id="modalKategori" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-0">
            <form id="formKategori">
                <?= csrf_field() ?>
                <div class="modal-header bg-dark text-white rounded-0">
                    <h5 class="modal-title text-uppercase" style="letter-spacing: 1px;" id="modalKategoriTitle">Form Kategori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="idKategori">
                    <div class="mb-3">
                        <label class="fw-bold small text-uppercase">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control rounded-0"
                            placeholder="Contoh: Tshirt, Pants, Jackets" required>
                    </div>
                    <div id="errorBoxKategori" class="alert alert-danger rounded-0 d-none mt-2"></div>
                </div>
                <div class="modal-footer bg-light rounded-0">
                    <button type="button" class="btn btn-outline-secondary rounded-0 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-0 px-4" id="btnSubmitKategori">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables & jQuery dimuat secara terpusat oleh layout main.php -->

<script>
    $(document).ready(function () {
        const modalKategori = new bootstrap.Modal('#modalKategori');

        let table = $('#tableKategori').DataTable({
            processing: true,
            ajax: "<?= base_url('admin/kategori/getData') ?>",
            columns: [
                { data: 'no' },
                { data: 'nama_kategori' },
                { data: 'total_produk' },
                { data: 'aksi', className: 'text-center', orderable: false }
            ]
        });

        $('#btnTambahKategori').click(function () {
            $('#formKategori')[0].reset();
            $('#idKategori').val('');
            $('#errorBoxKategori').addClass('d-none');
            $('#modalKategoriTitle').text('Tambah Kategori Baru');
            modalKategori.show();
        });

        $('#formKategori').submit(function (e) {
            e.preventDefault();
            let id = $('#idKategori').val();
            let url = id == '' ? "<?= base_url('admin/kategori/store') ?>" : "<?= base_url('admin/kategori/update') ?>";

            $('#btnSubmitKategori').prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (res) {
                    if (res.status == 'error') {
                        let msg = typeof res.msg === 'object' ? Object.values(res.msg).join('<br>') : res.msg;
                        $('#errorBoxKategori').removeClass('d-none').html(msg);
                    } else {
                        modalKategori.hide();
                        table.ajax.reload();
                    }
                },
                error: function (xhr) {
                    let errMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terjadi kesalahan sistem';
                    $('#errorBoxKategori').removeClass('d-none').html(errMsg);
                },
                complete: () => $('#btnSubmitKategori').prop('disabled', false).text('Simpan')
            });
        });

        $(document).on('click', '.btnEditKategori', function () {
            let id = $(this).data('id');
            let nama = $(this).data('nama');
            $('#idKategori').val(id);
            $('#nama_kategori').val(nama);
            $('#errorBoxKategori').addClass('d-none');
            $('#modalKategoriTitle').text('Edit Kategori');
            modalKategori.show();
        });

        $(document).on('click', '.btnDeleteKategori', function () {
            let btn = $(this);
            let id = btn.data('id');
            let nama = btn.data('nama');
            if (!id) return;

            if (confirm(`Hapus kategori "${nama}"? Produk yang terkait akan dialihkan menjadi Tanpa Kategori.`)) {
                btn.prop('disabled', true);
                $.ajax({
                    url: "<?= base_url('admin/kategori/delete') ?>",
                    type: "POST",
                    data: {
                        id: id,
                        '<?= csrf_token() ?>': $('meta[name="csrf-token"]').attr('content') || getCsrfCookie()
                    },
                    success: function (res) {
                        alert(res.message || 'Kategori berhasil dihapus.');
                        table.ajax.reload();
                    },
                    error: function (xhr) {
                        alert('Gagal menghapus kategori: ' + (xhr.responseJSON?.message || 'Error server (' + xhr.status + ')'));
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