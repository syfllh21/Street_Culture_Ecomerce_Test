<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h3>Data Laporan Penjualan</h3>
    <button type="button" class="btn btn-dark" id="btnTambah">
        <i class="bi bi-plus-circle"></i> Tambah Laporan
    </button>
</div>

<table id="tableLaporan" class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th width="50">No</th>
            <th>ID Pemesanan</th>
            <th>Nama Pelanggan</th>
            <th>Tanggal</th>
            <th>Total Pembayaran</th>
            <th>Status</th>
            <th width="120">Aksi</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="modalLaporan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <form id="formLaporan">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="judulModal">Detail Laporan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="idLaporan">

                    <div id="sectionDetail" style="display: none;">
                        <table class="table table-borderless text-white mb-3">
                            <tr>
                                <td width="40%">ID Pemesanan</td>
                                <td>: <span id="txt_id_pemesanan" class="fw-bold text-info"></span></td>
                            </tr>
                            <tr>
                                <td>Nama Pelanggan</td>
                                <td>: <span id="txt_nama_pelanggan"></span></td>
                            </tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>: <span id="txt_tanggal_view"></span></td>
                            </tr>
                            <tr>
                                <td>Total</td>
                                <td>: <span id="txt_total_view"></span></td>
                            </tr>
                        </table>
                        <hr class="border-secondary">
                    </div>

                    <div id="sectionTambah">
                        <div class="mb-3">
                            <label class="form-label small">Nama Pelanggan</label>
                            <input type="text" name="nama_pelanggan" id="nama_pelanggan"
                                class="form-control bg-secondary text-white border-0" placeholder="Nama pelanggan...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal"
                                class="form-control bg-secondary text-white border-0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Total Pembayaran</label>
                            <input type="number" name="total" id="total"
                                class="form-control bg-secondary text-white border-0" placeholder="0">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small">Status</label>
                        <select name="status" id="status" class="form-select bg-secondary text-white border-0">
                            <option value="pending">Pending</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>

                    <div id="errorBox" class="text-danger small"></div>
                </div>

                <div class="modal-footer border-secondary">
                    <button type="submit" id="btnSimpan" class="btn btn-light w-100 fw-bold">Simpan Laporan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(function () {
        const modalLaporan = new bootstrap.Modal(document.getElementById('modalLaporan'));

        const table = $('#tableLaporan').DataTable({
            processing: true,
            responsive: true,
            ajax: "<?= base_url('admin/laporan/getData') ?>",
            columns: [
                { data: 'no' },
                { data: 'id_pemesanan' },
                { data: 'nama_pelanggan' },
                { data: 'tanggal' },
                { data: 'total_pembayaran' },
                { data: 'status' },
                { data: 'aksi', orderable: false }
            ]
        });

        // ✅ TOMBOL TAMBAH
        $('#btnTambah').click(function () {
            $('#formLaporan')[0].reset();
            $('#idLaporan').val('');
            $('#sectionTambah').show();
            $('#sectionDetail').hide();
            $('#judulModal').text('Tambah Laporan Baru');
            modalLaporan.show();
        });

        // ✅ TOMBOL DETAIL
        $('#tableLaporan').on('click', '.btnDetail', function () {
            let id = $(this).data('id');
            $.get("<?= base_url('admin/laporan/detail') ?>/" + id, function (res) {
                $('#idLaporan').val(res.id);

                // Isi Teks Detail
                $('#txt_id_pemesanan').text(res.id_pemesanan);
                $('#txt_nama_pelanggan').text(res.nama_pelanggan);
                $('#txt_tanggal_view').text(res.tanggal);
                $('#txt_total_view').text(res.total_pembayaran);

                // Isi Input Form (jika ingin edit)
                $('#nama_pelanggan').val(res.nama_pelanggan);
                $('#tanggal').val(res.tanggal_raw); // format YYYY-MM-DD
                $('#total').val(res.total_raw);
                $('#status').val(res.status_raw);

                $('#sectionTambah').hide(); // Sembunyikan input saat mode detail view
                $('#sectionDetail').show();
                $('#judulModal').text('Detail Penjualan');
                modalLaporan.show();
            }, 'json');
        });

        // ✅ SIMPAN DATA
        $('#formLaporan').submit(function (e) {
            e.preventDefault();
            $.ajax({
                url: "<?= base_url('admin/laporan/store') ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (res) {
                    if (res.status == 'ok') {
                        modalLaporan.hide();
                        table.ajax.reload();
                    } else {
                        $('#errorBox').text('Terjadi kesalahan validasi.');
                    }
                },
                error: function (xhr) {
                    $('#errorBox').html(formatErrorList(xhr.responseJSON));
                }
            });
        });

        // Tombol Delete (opsional jika dibutuhkan)
        $('#tableLaporan').on('click', '.btnDelete', function () {
            if (confirm('Hapus laporan ini?')) {
                $.post("<?= base_url('admin/laporan/delete') ?>", { id: $(this).data('id') }, function () {
                    table.ajax.reload();
                });
            }
        });
    });
</script>

<?= $this->endSection() ?>