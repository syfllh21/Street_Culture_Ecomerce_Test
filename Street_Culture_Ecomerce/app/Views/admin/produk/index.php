<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3">
    <div class="col-md-6">
        <h4 class="fw-bold">Manajemen Produk & Bundle</h4>
    </div>
    <div class="col-md-6 text-end">
        <button class="btn btn-dark shadow-sm" id="btnTambah">
            <i class="bi bi-plus-circle"></i> Tambah Produk Utama
        </button>
        <button class="btn btn-primary shadow-sm" id="btnManageBundle">
            <i class="bi bi-box-seam"></i> Kelola CrossSeling
        </button>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">
        <table id="tableProduk" class="table table-hover w-100">
            <thead class="table-dark">
                <tr>
                    <th width="5%">No</th>
                    <th>Nama Produk</th>
                    <th width="15%">Harga</th>
                    <th width="10%">Stok</th>
                    <th>Kategori</th>
                    <th width="15%" class="text-center">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form id="formProduk" enctype="multipart/form-data">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title">Form Data Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="idProduk">
                    <div class="row">
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="fw-bold">Nama Produk</label>
                                <input type="text" name="nama_produk" id="nama_produk" class="form-control"
                                    placeholder="Contoh: T-Shirt Oversize Black" required>
                            </div>
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Harga (Rp)</label>
                                    <input type="number" name="harga" id="harga" class="form-control" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="fw-bold">Stok</label>
                                    <input type="number" name="stok" id="stok" class="form-control" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="fw-bold">Kategori</label>
                                <select name="id_kategori" id="id_kategori" class="form-select" required>
                                    <option value="">-- Pilih Kategori --</option>
                                    <?php foreach ($kategori as $k): ?>
                                        <option value="<?= $k['id'] ?>">
                                            <?= $k['nama_kategori'] ?>
                                        </option>
                                    <?php endforeach ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-5 text-center border-start">
                            <label class="fw-bold d-block mb-2">Gambar Utama</label>
                            <div id="previewGambar" class="mb-2">
                                <div class="border rounded p-5 text-muted bg-light">Preview Gambar</div>
                            </div>
                            <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                            <small class="text-muted mt-1 d-block">Saran: Square (1:1)</small>
                        </div>
                    </div>
                    <div class="mb-2 mt-3">
                        <label class="fw-bold">Deskripsi Produk</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3"
                            placeholder="Jelaskan detail material atau spesifikasi produk..."></textarea>
                    </div>
                    <div id="errorBox" class="alert alert-danger d-none mt-2"></div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-dark px-4" id="btnSubmitProduk">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBundle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form id="formBundle" enctype="multipart/form-data">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title"><i class="bi bi-box-seam me-2"></i>Konfigurasi Bundle Deals</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info py-2 small shadow-sm">
                        <i class="bi bi-info-circle-fill me-1"></i> Hubungkan produk utama dengan aksesoris untuk memicu
                        fitur <strong>Add to Cart Bundle</strong>.
                    </div>

                    <div class="row g-3 mb-4 border-bottom pb-3">
                        <div class="col-md-8">
                            <label class="fw-bold">1. Pilih Produk Utama</label>
                            <select name="main_product_id" id="main_product_id"
                                class="form-select border-primary fw-bold" required>
                                <option value="">-- Cari & Pilih Produk --</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="fw-bold text-muted small">Cari Aksesoris</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                                <input type="text" id="searchBundleItem" class="form-control"
                                    placeholder="Nama item...">
                            </div>
                        </div>
                    </div>

                    <label class="fw-bold mb-2">2. Pilih Produk Pasangan (Aksesoris)</label>
                    <div id="bundleListContainer" class="p-2 bg-light rounded border"
                        style="max-height: 420px; overflow-y: auto;">
                        <p class="text-center py-5"><span class="spinner-border spinner-border-sm me-2"></span>Memuat
                            data produk...</p>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="submit" class="btn btn-primary px-5 shadow" id="btnSubmitBundle">Simpan Konfigurasi
                        Bundle</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    $(document).ready(function () {
        const modalProduk = new bootstrap.Modal('#modalProduk');
        const modalBundle = new bootstrap.Modal('#modalBundle');

        // --- Datatable Setup ---
        let table = $('#tableProduk').DataTable({
            processing: true,
            ajax: "<?= base_url('admin/produk/getData') ?>",
            columns: [
                { data: 'no' },
                { data: 'nama' },
                { data: 'harga' },
                { data: 'stok' },
                { data: 'kategori' },
                { data: 'aksi', className: 'text-center', orderable: false }
            ]
        });

        // --- CRUD Logic ---
        $('#btnTambah').click(() => {
            $('#formProduk')[0].reset();
            $('#idProduk').val('');
            $('#previewGambar').html('<div class="border rounded p-5 text-muted bg-light">Preview Gambar</div>');
            $('#errorBox').addClass('d-none');
            $('.modal-title').text('Tambah Produk Baru');
            modalProduk.show();
        });

        // Preview Image Real-time
        $('#gambar').change(function () {
            const file = this.files[0];
            if (file) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    $('#previewGambar').html(`<img src="${e.target.result}" class="img-fluid rounded shadow-sm" style="max-height: 200px">`);
                }
                reader.readAsDataURL(file);
            }
        });

        $('#formProduk').submit(function (e) {
            e.preventDefault();
            let id = $('#idProduk').val();
            let url = id == '' ? "<?= base_url('admin/produk/store') ?>" : "<?= base_url('admin/produk/update') ?>";
            let formData = new FormData(this);

            $('#btnSubmitProduk').prop('disabled', true).text('Menyimpan...');

            $.ajax({
                url: url, type: "POST", data: formData, contentType: false, processData: false,
                success: function (res) {
                    if (res.status == 'error') {
                        let msg = typeof res.msg === 'object' ? Object.values(res.msg).join('<br>') : res.msg;
                        $('#errorBox').removeClass('d-none').html(msg);
                    } else {
                        modalProduk.hide();
                        table.ajax.reload();
                    }
                },
                complete: () => $('#btnSubmitProduk').prop('disabled', false).text('Simpan Produk')
            });
        });

        $(document).on('click', '.btnEdit', function () {
            let id = $(this).data('id');
            $('.modal-title').text('Edit Data Produk');
            $.get("<?= base_url('admin/produk/edit') ?>/" + id, function (res) {
                $('#idProduk').val(res.id);
                $('#nama_produk').val(res.nama_produk);
                $('#harga').val(res.harga);
                $('#stok').val(res.stok);
                $('#id_kategori').val(res.id_kategori);
                $('#deskripsi').val(res.deskripsi);
                if (res.gambar) {
                    $('#previewGambar').html(`<img src="<?= base_url('uploads/produk/') ?>${res.gambar}" class="img-fluid rounded shadow-sm" style="max-height: 200px">`);
                }
                modalProduk.show();
            });
        });

        // --- Bundle Logic ---
        $('#btnManageBundle').click(() => {
            initBundleList(() => modalBundle.show());
        });

        // Tombol Aksi Cepat Bundle dari Baris Tabel
        $(document).on('click', '.btnBundle', function () {
            let id = $(this).data('id');
            initBundleList(() => {
                $('#main_product_id').val(id).trigger('change');
                modalBundle.show();
            });
        });

        function initBundleList(callback = null) {
            $.get("<?= base_url('admin/produk/getAllList') ?>", function (res) {
                let options = '<option value="">-- Cari & Pilih Produk --</option>';
                let listHtml = '';
                res.forEach(v => {
                    options += `<option value="${v.id}">${v.nama_produk}</option>`;
                    listHtml += `
                        <div class="card mb-2 bundle-item-row shadow-sm border-0" id="itemRow${v.id}" data-id="${v.id}" data-nama="${v.nama_produk.toLowerCase()}">
                            <div class="card-body p-2">
                                <div class="d-flex align-items-center">
                                    <div class="form-check flex-grow-1">
                                        <input class="form-check-input bundle-check" type="checkbox" name="bundle_ids[]" value="${v.id}" id="chk${v.id}">
                                        <label class="form-check-label fw-bold pointer" for="chk${v.id}">${v.nama_produk}</label>
                                    </div>
                                    <div class="badge bg-light text-dark border">Rp ${parseInt(v.harga).toLocaleString('id-ID')}</div>
                                </div>
                                <div class="mt-2 bundle-detail-section" id="section${v.id}" style="display:none; border-top: 1px dashed #ddd; padding-top: 10px;">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="small fw-bold text-primary"><i class="bi bi-image"></i> Slide Foto Bundle:</label>
                                            <input type="file" name="bundle_image_${v.id}" class="form-control form-control-sm">
                                            <div id="prevExist${v.id}" class="mt-1"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small fw-bold text-success"><i class="bi bi-tag"></i> Label Promo:</label>
                                            <input type="text" name="keterangan_bundle_${v.id}" id="ket${v.id}" class="form-control form-control-sm" placeholder="Contoh: Hemat 15rb">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>`;
                });
                $('#main_product_id').html(options);
                $('#bundleListContainer').html(listHtml);
                if (callback) callback();
            });
        }

        function refreshBundleList() {
            let mainId = $('#main_product_id').val();
            let search = $('#searchBundleItem').val().toLowerCase();

            $('.bundle-item-row').each(function () {
                let currentId = $(this).data('id').toString();
                let currentNama = $(this).data('nama');

                if (mainId !== "" && currentId === mainId) {
                    $(this).hide();
                    $(this).find('.bundle-check').prop('checked', false);
                } else {
                    (currentNama.indexOf(search) > -1) ? $(this).show() : $(this).hide();
                }
            });
        }

        $('#searchBundleItem').on('input', refreshBundleList);

        $('#main_product_id').change(function () {
            let mainId = $(this).val();
            $('.bundle-check').prop('checked', false);
            $('.bundle-detail-section').hide();
            $('[id^=prevExist]').html('');
            $('[id^=ket]').val('');

            refreshBundleList();

            if (mainId) {
                $.get("<?= base_url('admin/produk/getExistingBundles') ?>/" + mainId, function (res) {
                    res.forEach(item => {
                        let bId = item.bundle_product_id;
                        if (bId != mainId) {
                            $(`#chk${bId}`).prop('checked', true);
                            $(`#section${bId}`).show();
                            $(`#ket${bId}`).val(item.keterangan_bundle);
                            if (item.bundle_image) {
                                $(`#prevExist${bId}`).html(`
                                    <div class="d-flex align-items-center">
                                        <img src="<?= base_url('uploads/bundle/') ?>${item.bundle_image}" class="rounded border me-2" style="width:30px;height:30px;object-fit:cover">
                                        <small class="text-primary">Terpasang</small>
                                    </div>`);
                            }
                        }
                    });
                });
            }
        });

        $(document).on('change', '.bundle-check', function () {
            let id = $(this).val();
            $(this).is(':checked') ? $(`#section${id}`).slideDown(200) : $(`#section${id}`).slideUp(200);
        });

        $('#formBundle').submit(function (e) {
            e.preventDefault();
            $('#btnSubmitBundle').prop('disabled', true).text('Memproses...');
            $.ajax({
                url: "<?= base_url('admin/produk/saveBundle') ?>",
                type: "POST",
                data: new FormData(this),
                contentType: false,
                processData: false,
                success: function (res) {
                    alert(res.message);
                    if (res.status == 'success') modalBundle.hide();
                },
                complete: () => $('#btnSubmitBundle').prop('disabled', false).text('Simpan Konfigurasi Bundle')
            });
        });

        $(document).on('click', '.btnDelete', function () {
            if (confirm('Hapus produk ini? Semua relasi bundle juga akan terhapus.')) {
                $.post("<?= base_url('admin/produk/delete') ?>", { id: $(this).data('id') }, () => table.ajax.reload());
            }
        });
    });
</script>

<style>
    .pointer {
        cursor: pointer;
    }

    .bundle-item-row:hover {
        background-color: #f8f9fa;
    }

    #bundleListContainer::-webkit-scrollbar {
        width: 6px;
    }

    #bundleListContainer::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 10px;
    }
</style>

<?= $this->endSection() ?>