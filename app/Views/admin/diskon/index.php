<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <h4 class="fw-bold mb-0 text-uppercase" style="letter-spacing: 1px;">Diskon Produk</h4>
        <small class="text-muted">Kelola promosi potongan harga langsung (Product-Level Discount)</small>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-dark rounded-0 px-3" id="btnTambahDiskon">
            <i class="bi bi-plus-lg me-1"></i> Tambah Promo Diskon
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-0">
    <div class="card-body">
        <div class="table-responsive">
            <table id="tableDiskon" class="table table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">No</th>
                        <th width="20%">Nama Promo</th>
                        <th width="15%">Besaran Diskon</th>
                        <th width="25%">Produk Terhubung</th>
                        <th width="18%">Periode Aktif</th>
                        <th width="10%">Status</th>
                        <th width="7%" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Diskon -->
<div class="modal fade" id="modalDiskon" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-0">
            <form id="formDiskon">
                <?= csrf_field() ?>
                <div class="modal-header bg-dark text-white rounded-0">
                    <h5 class="modal-title text-uppercase" style="letter-spacing: 1px;">Buat Program Promo Diskon</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <!-- Error Box Validasi Overlap & Input -->
                    <div id="errorBoxDiskon" class="alert alert-danger rounded-0 d-none mb-3 py-2 px-3 small border-start border-danger border-4" style="background:#FFF5F5;"></div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="fw-bold small text-uppercase">Nama Program Promo <span class="text-danger">*</span></label>
                            <input type="text" name="nama_promo" id="nama_promo" class="form-control rounded-0"
                                placeholder="Contoh: Mid Year Sale 20%, Weekend Promo" required>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold small text-uppercase">Tipe Diskon <span class="text-danger">*</span></label>
                            <select name="tipe_diskon" id="tipe_diskon" class="form-select rounded-0" required>
                                <option value="persen">Persentase (%)</option>
                                <option value="nominal">Nominal Potongan (Rp)</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="fw-bold small text-uppercase">Besaran Nilai <span class="text-danger">*</span></label>
                            <input type="number" name="nilai_diskon" id="nilai_diskon" class="form-control rounded-0"
                                placeholder="20" min="1" required>
                            <small class="text-muted" id="nilaiHelp">Isi angka 1 s.d. 100</small>
                        </div>
                    </div>

                    <div class="row g-3 mt-2">
                        <div class="col-md-6">
                            <label class="fw-bold small text-uppercase">Tanggal Mulai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control rounded-0"
                                value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="fw-bold small text-uppercase">Tanggal Selesai <span class="text-danger">*</span></label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control rounded-0"
                                value="<?= date('Y-m-d', strtotime('+7 days')) ?>" required>
                        </div>
                    </div>

                    <hr class="my-4">

                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <label class="fw-bold small text-uppercase m-0">Pilih Produk Target Promosi <span class="text-danger">*</span></label>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-sm btn-outline-dark rounded-0 py-0" id="btnSelectAll">Pilih Semua</button>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-0 py-0" id="btnDeselectAll">Batal Pilih</button>
                        </div>
                    </div>

                    <div class="input-group input-group-sm mb-3">
                        <span class="input-group-text rounded-0 bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" id="searchProdukDiskon" class="form-control rounded-0" placeholder="Filter cari nama produk...">
                    </div>

                    <div class="border p-3 bg-light" style="max-height: 240px; overflow-y: auto;" id="containerProdukList">
                        <?php if (!empty($produkList)): ?>
                            <div class="row g-2">
                                <?php foreach ($produkList as $p): ?>
                                    <div class="col-md-6 produk-checkbox-item" data-nama="<?= strtolower(esc($p['nama_produk'])) ?>">
                                        <div class="form-check p-2 bg-white border">
                                            <input class="form-check-input chk-produk" type="checkbox" name="produk_ids[]" value="<?= $p['id'] ?>" id="chkProd<?= $p['id'] ?>">
                                            <label class="form-check-label w-100 cursor-pointer d-flex justify-content-between align-items-center small" for="chkProd<?= $p['id'] ?>">
                                                <span class="fw-bold text-truncate" style="max-width: 200px;"><?= esc($p['nama_produk']) ?></span>
                                                <span class="text-muted font-monospace">Rp <?= number_format($p['harga'], 0, ',', '.') ?></span>
                                            </label>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
                        <?php else: ?>
                            <p class="text-muted text-center py-4 m-0">Tidak ada produk aktif di katalog.</p>
                        <?php endif ?>
                    </div>

                    <div id="errorBoxDiskon" class="alert alert-danger rounded-0 d-none mt-3"></div>
                </div>
                <div class="modal-footer bg-light rounded-0">
                    <button type="button" class="btn btn-outline-secondary rounded-0 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark rounded-0 px-4" id="btnSubmitDiskon">Simpan Program Promo</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- DataTables & jQuery dimuat secara terpusat oleh layout main.php -->

<script>
    $(document).ready(function () {
        const modalDiskon = new bootstrap.Modal('#modalDiskon');

        let table = $('#tableDiskon').DataTable({
            processing: true,
            ajax: "<?= base_url('admin/diskon/getData') ?>",
            columns: [
                { data: 'no' },
                { data: 'nama_promo' },
                { data: 'nilai_diskon' },
                { data: 'produk_terhubung' },
                { data: 'periode' },
                { data: 'status' },
                { data: 'aksi', className: 'text-center', orderable: false }
            ]
        });

        // Toggle info tipe diskon
        $('#tipe_diskon').change(function() {
            if ($(this).val() === 'persen') {
                $('#nilaiHelp').text('Isi angka 1 s.d. 100 (misal: 20 untuk 20%)');
                $('#nilai_diskon').attr('placeholder', '20').attr('max', '100');
            } else {
                $('#nilaiHelp').text('Isi nominal rupiah (misal: 25000)');
                $('#nilai_diskon').attr('placeholder', '25000').removeAttr('max');
            }
        });

        // Filter cari produk
        $('#searchProdukDiskon').on('input', function() {
            let kw = $(this).val().toLowerCase();
            $('.produk-checkbox-item').each(function() {
                let nama = $(this).data('nama');
                (nama.indexOf(kw) > -1) ? $(this).show() : $(this).hide();
            });
        });

        $('#btnSelectAll').click(() => $('.chk-produk:visible').prop('checked', true));
        $('#btnDeselectAll').click(() => $('.chk-produk').prop('checked', false));

        $('#btnTambahDiskon').click(() => {
            $('#formDiskon')[0].reset();
            $('.chk-produk').prop('checked', false);
            $('#searchProdukDiskon').val('');
            $('.produk-checkbox-item').show();
            $('#errorBoxDiskon').addClass('d-none');
            $('#tipe_diskon').trigger('change');
            modalDiskon.show();
        });

        $('#formDiskon').submit(function (e) {
            e.preventDefault();
            $('#btnSubmitDiskon').prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: "<?= base_url('admin/diskon/store') ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (res) {
                    if (res.status == 'error') {
                        let msg = typeof res.msg === 'object' ? Object.values(res.msg).join('<br>') : res.msg;
                        $('#errorBoxDiskon').removeClass('d-none').html(msg);
                    } else {
                        modalDiskon.hide();
                        table.ajax.reload();
                    }
                },
                error: function (xhr) {
                    let errMsg = xhr.responseJSON && xhr.responseJSON.message ? xhr.responseJSON.message : 'Terjadi kesalahan sistem';
                    $('#errorBoxDiskon').removeClass('d-none').html(errMsg);
                },
                complete: () => $('#btnSubmitDiskon').prop('disabled', false).text('Simpan Program Promo')
            });
        });

        // Toggle Aktif / Nonaktif dengan Validasi Overlap
        $(document).on('click', '.btnToggleDiskon', function () {
            let id = $(this).data('id');
            let $btn = $(this);
            $btn.prop('disabled', true);

            $.ajax({
                url: "<?= base_url('admin/diskon/toggle') ?>",
                type: "POST",
                data: { id: id },
                dataType: "json",
                success: function (res) {
                    if (res.status === 'error') {
                        alert(res.message || res.msg || 'Gagal mengubah status promo.');
                    }
                    table.ajax.reload();
                },
                error: function (xhr) {
                    let errMsg = xhr.responseJSON && (xhr.responseJSON.message || xhr.responseJSON.msg)
                        ? (xhr.responseJSON.message || xhr.responseJSON.msg)
                        : 'Terjadi kesalahan sistem saat mengubah status promo.';
                    alert(errMsg);
                    table.ajax.reload();
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        // Hapus Diskon
        $(document).on('click', '.btnDeleteDiskon', function () {
            let btn = $(this);
            let id = btn.data('id');
            let nama = btn.data('nama');
            if (!id) return;

            if (confirm(`Hapus program promo "${nama}"? Potongan harga pada produk terhubung akan kembali normal.`)) {
                btn.prop('disabled', true);
                $.ajax({
                    url: "<?= base_url('admin/diskon/delete') ?>",
                    type: "POST",
                    data: {
                        id: id,
                        '<?= csrf_token() ?>': $('meta[name="csrf-token"]').attr('content') || getCsrfCookie()
                    },
                    success: function (res) {
                        alert(res.message || 'Program promo berhasil dihapus.');
                        table.ajax.reload();
                    },
                    error: function (xhr) {
                        let errMsg = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'Gagal menghapus promo (' + xhr.status + ': ' + xhr.statusText + ')';
                        alert(errMsg);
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
