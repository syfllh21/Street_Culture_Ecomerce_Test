<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<button type="button" class="btn btn-dark mb-3" id="btnTambah">
    <i class="bi bi-plus-circle"></i> Tambah Pesanan
</button>

<table id="tablePesanan" class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th width="50">No</th>
            <th>ID Pemesanan</th>
            <th>Tanggal</th>
            <th>Total</th>
            <th>Status</th>
            <th width="120">Aksi</th>
        </tr>
    </thead>
</table>

<div class="modal fade" id="modalPesanan" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <form id="formPesanan">
                <div class="modal-header border-secondary">
                    <h5 class="modal-title" id="judulModal">Form Pesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <input type="hidden" name="id" id="idPesanan">

                    <div id="sectionDetail" style="display: none;">
                        <table class="table table-borderless text-white mb-3">
                            <tr>
                                <td width="40%">ID Pesanan</td>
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
                                <td>Total Pembayaran</td>
                                <td>: <span id="txt_total_view"></span></td>
                            </tr>
                        </table>
                        <hr class="border-secondary">
                    </div>

                    <div id="sectionTambah">
                        <div class="mb-3">
                            <label class="form-label small">Tanggal</label>
                            <input type="date" name="tanggal" id="tanggal"
                                class="form-control bg-secondary text-white border-0">
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">Total</label>
                            <input type="number" name="total" id="total"
                                class="form-control bg-secondary text-white border-0" placeholder="Masukkan total...">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small">Status</label>
                        <select name="status" id="status" class="form-select bg-secondary text-white border-0">
                            <option value="pending">Pending</option>
                            <option value="lunas">Lunas</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small">Input Nomor Resi :</label>
                        <input type="text" name="nomor_resi" id="nomor_resi"
                            class="form-control bg-secondary text-white border-0" placeholder="Masukkan nomor resi...">
                    </div>

                    <div id="errorBox" class="text-danger small"></div>
                </div>

                <div class="modal-footer border-secondary">
                    <button type="submit" id="btnSimpan" class="btn btn-light w-100 fw-bold">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    $(function () {
        const modalElement = document.getElementById('modalPesanan');
        const modalPesanan = new bootstrap.Modal(modalElement);

        const table = $('#tablePesanan').DataTable({
            processing: true,
            responsive: true,
            ajax: "<?= base_url('admin/pesanan/getData') ?>",
            columns: [
                { data: 'no' },
                { data: 'id_pemesanan' },
                { data: 'tanggal' },
                { data: 'total_pembayaran' },
                { data: 'status' },
                { data: 'aksi', orderable: false }
            ]
        });

        // ✅ REVISI: FUNGSI TAMBAH
        $('#btnTambah').click(function () {
            $('#formPesanan')[0].reset();
            $('#idPesanan').val('');
            $('#judulModal').text('Tambah Pesanan Baru');
            $('#errorBox').html('');

            // Atur tampilan: Tampilkan input baru, sembunyikan info detail
            $('#sectionTambah').show();
            $('#sectionDetail').hide();
            $('#btnSimpan').text('Simpan Pesanan');

            modalPesanan.show();
        });

        // ✅ REVISI: DETAIL & UPDATE RESI
        $('#tablePesanan').on('click', '.btnDetail', function () {
            let id = $(this).data('id');
            $('#formPesanan')[0].reset();
            $('#errorBox').html('');

            $.get("<?= base_url('admin/pesanan/detail') ?>/" + id, function (res) {
                $('#idPesanan').val(res.id);

                // Isi tampilan statis (Section A)
                $('#txt_id_pemesanan').text(res.id_pemesanan);
                $('#txt_nama_pelanggan').text(res.nama_pelanggan || '-');
                $('#txt_tanggal_view').text(res.tanggal);
                $('#txt_total_view').text(res.total_pembayaran);

                // Isi inputan (Section C)
                $('#status').val(res.status_raw || 'pending'); // status_raw adalah nilai asli db (pending/lunas)
                $('#nomor_resi').val(res.nomor_resi);

                // Atur tampilan: Sembunyikan input baru, tampilkan info detail
                $('#sectionTambah').hide();
                $('#sectionDetail').show();
                $('#btnSimpan').text('Simpan Resi');

                $('#judulModal').text('Detail & Update Resi');
                modalPesanan.show();
            }, 'json');
        });

        // ✅ SIMPAN DATA
        $('#formPesanan').submit(function (e) {
            e.preventDefault();
            $('#btnSimpan').prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: "<?= base_url('admin/pesanan/store') ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (res) {
                    $('#btnSimpan').prop('disabled', false).text('Simpan Data');

                    if (res.status == 'error') {
                        let pesan = '';
                        $.each(res.msg, function (i, v) { pesan += v + '<br>'; });
                        $('#errorBox').html(pesan);
                        return;
                    }

                    modalPesanan.hide();
                    table.ajax.reload();
                },
                error: function () {
                    $('#btnSimpan').prop('disabled', false).text('Simpan Data');
                    alert('Terjadi kesalahan pada server.');
                }
            });
        });

        // ✅ DELETE
        $('#tablePesanan').on('click', '.btnDelete', function () {
            if (confirm('Hapus data pesanan ini?')) {
                $.post("<?= base_url('admin/pesanan/delete') ?>", {
                    id: $(this).data('id')
                }, function () {
                    table.ajax.reload();
                });
            }
        });
    });
</script>

<?= $this->endSection() ?>