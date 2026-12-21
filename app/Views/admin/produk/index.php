<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3 align-items-center"><div class="col-md-4"></div>
    <div class="col-md-8 text-end ms-auto d-flex justify-content-end gap-2 flex-wrap">
        <a href="<?= base_url('admin/upselling') ?>" class="btn btn-success shadow-sm">
            <i class="bi bi-sliders"></i> Kelola Upselling
        </a>
        <button class="btn btn-primary shadow-sm" id="btnManageBundle">
            <i class="bi bi-box-seam"></i> Kelola CrossSeling
        </button>
        <button class="btn btn-dark shadow-sm" id="btnTambah">
            <i class="bi bi-plus-circle"></i> Tambah Produk Utama
        </button>
    </div>
</div>

<div class="card shadow-sm border-0 rounded-0">
    <div class="card-body">
        <div class="sc-admin-filter-bar d-flex flex-wrap align-items-center justify-content-between gap-3 pb-3 mb-3 border-bottom">
            <div class="d-flex flex-wrap align-items-center gap-2" role="group" aria-label="Filter kategori produk">
                <span class="sc-filter-label me-1">Kategori:</span>
                <button type="button" class="btn btn-sm btn-dark rounded-0 sc-filter-cat-btn active" data-kategori="">
                    Semua
                </button>
                <?php foreach ($kategori as $k): ?>
                    <button type="button"
                        class="btn btn-sm btn-outline-dark rounded-0 sc-filter-cat-btn"
                        data-kategori="<?= (int) $k['id'] ?>"
                        data-kategori-nama="<?= esc($k['nama_kategori'], 'attr') ?>">
                        <?= esc($k['nama_kategori']) ?>
                    </button>
                <?php endforeach ?>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2">
                <label for="sortHargaProduk" class="sc-filter-label mb-0">Urutkan:</label>
                <select id="sortHargaProduk" class="form-select form-select-sm rounded-0 border-dark sc-sort-select" aria-label="Urutkan produk berdasarkan harga">
                    <option value="newest">Terbaru</option>
                    <option value="price_desc">Harga Termahal</option>
                    <option value="price_asc">Harga Termurah</option>
                </select>
                <button type="button" id="btnResetFilterProduk" class="btn btn-sm btn-outline-secondary rounded-0 d-none">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset
                </button>
            </div>
        </div>

        <div class="table-responsive">
            <table id="tableProduk" class="table table-hover align-middle w-100">
                <thead class="table-dark">
                    <tr>
                        <th width="4%">No</th>
                        <th width="7%">Foto</th>
                        <th>Nama Produk</th>
                        <th width="12%">Kategori</th>
                        <th width="10%">Tingkatan</th>
                        <th width="16%">Bahan</th>
                        <th width="12%">Harga</th>
                        <th width="7%" class="text-center">Stok</th>
                        <th width="12%" class="text-center">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="modalProduk" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow rounded-0">
            <form id="formProduk" method="POST" action="<?= base_url('admin/produk/store') ?>" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="modal-header bg-dark text-white rounded-0">
                    <h5 class="modal-title text-uppercase" style="letter-spacing: 1px;">Form Data Produk</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="idProduk">
                    <div class="row g-3">
                        <div class="col-md-7">
                            <div class="mb-3">
                                <label class="fw-bold small text-uppercase">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="nama_produk" id="nama_produk" class="form-control rounded-0"
                                    placeholder="Contoh: Heavy Boxy T-Shirt" required>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-6">
                                    <label class="fw-bold small text-uppercase">Harga (Rp) <span class="text-danger">*</span></label>
                                    <input type="number" name="harga" id="harga" class="form-control rounded-0" min="1" placeholder="150000" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="fw-bold small text-uppercase">Stok <span class="text-danger">*</span></label>
                                    <input type="number" name="stok" id="stok" class="form-control rounded-0" min="0" placeholder="10" required>
                                    <input type="hidden" name="stok_awal" id="stok_awal">
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-4">
                                    <label class="fw-bold small text-uppercase">Kategori <span class="text-danger">*</span></label>
                                    <select name="id_kategori" id="id_kategori" class="form-select rounded-0" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        <?php foreach ($kategori as $k): ?>
                                            <option value="<?= $k['id'] ?>">
                                                <?= esc($k['nama_kategori']) ?>
                                            </option>
                                        <?php endforeach ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="fw-bold small text-uppercase">Tingkatan <span class="text-danger">*</span></label>
                                    <select name="tingkatan" id="tingkatan" class="form-select rounded-0" required>
                                        <option value="reguler">Reguler</option>
                                        <option value="premium">Premium</option>
                                        <option value="eksklusif">Eksklusif</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="fw-bold small text-uppercase">Kategori Bahan <span class="text-danger">*</span></label>
                                    <select name="kategori_bahan" id="kategori_bahan" class="form-select rounded-0" required>
                                        <option value="Tipis">Tipis</option>
                                        <option value="Sedang" selected>Sedang</option>
                                        <option value="Tebal">Tebal</option>
                                        <option value="Eksklusif">Eksklusif</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-2 mb-3">
                                <div class="col-md-7">
                                    <label class="fw-bold small text-uppercase">Spesifikasi Bahan</label>
                                    <input type="text" name="bahan" id="bahan" class="form-control rounded-0"
                                        placeholder="Contoh: Heavyweight 18s 100% Cotton">
                                </div>
                                <div class="col-md-5" id="wrapperSizes">
                                    <label class="fw-bold small text-uppercase">Variasi Ukuran</label>
                                    <input type="text" name="sizes" id="sizes" class="form-control rounded-0"
                                        placeholder="S,M,L,XL" value="S,M,L,XL">
                                    <small id="sizesHint" class="text-muted d-block" style="font-size: 11px;">Pisahkan dengan koma (S,M,L,XL)</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-5 border-start">
                            <!-- 1. Gambar Utama -->
                            <div class="mb-3">
                                <label class="fw-bold small text-uppercase d-block mb-1">
                                    Gambar Utama (Depan) <span class="text-danger" id="reqImgStar">*</span>
                                </label>
                                <div id="previewGambar" class="mb-1 text-center">
                                    <div class="border rounded-0 p-2 text-muted bg-light small">
                                        <i class="bi bi-image d-block text-secondary"></i>Belum ada gambar
                                    </div>
                                </div>
                                <input type="file" name="gambar" id="gambar" class="form-control form-control-sm rounded-0" accept="image/png,image/jpeg,image/jpg,image/webp">
                                <small class="text-muted d-block" style="font-size: 10px;">Format: JPG, PNG, WEBP (Maks: 2MB)</small>
                            </div>

                            <!-- 2. Foto Tampak Belakang -->
                            <div class="mb-3">
                                <label class="fw-bold small text-uppercase d-block mb-1">
                                    Foto Tampak Belakang
                                </label>
                                <div id="previewFotoBelakang" class="mb-1 text-center">
                                    <div class="border rounded-0 p-2 text-muted bg-light small">
                                        <i class="bi bi-image d-block text-secondary"></i>Belum ada gambar
                                    </div>
                                </div>
                                <input type="file" name="foto_belakang" id="foto_belakang" class="form-control form-control-sm rounded-0" accept="image/png,image/jpeg,image/jpg,image/webp">
                                <small class="text-muted d-block" style="font-size: 10px;">Untuk thumbnail "Tampak lain"</small>
                            </div>

                            <!-- 3. Foto Detail/Bahan -->
                            <div class="mb-2">
                                <label class="fw-bold small text-uppercase d-block mb-1">
                                    Foto Detail / Bahan
                                </label>
                                <div id="previewFotoDetail" class="mb-1 text-center">
                                    <div class="border rounded-0 p-2 text-muted bg-light small">
                                        <i class="bi bi-image d-block text-secondary"></i>Belum ada gambar
                                    </div>
                                </div>
                                <input type="file" name="foto_detail" id="foto_detail" class="form-control form-control-sm rounded-0" accept="image/png,image/jpeg,image/jpg,image/webp">
                                <small class="text-muted d-block" style="font-size: 10px;">Untuk thumbnail "Detail"</small>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2 mt-3">
                        <label class="fw-bold small text-uppercase">Deskripsi Produk</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control rounded-0" rows="3"
                            placeholder="Jelaskan karakteristik desain, fitting, dan petunjuk pencucian..."></textarea>
                    </div>
                    <div id="errorBox" class="alert alert-danger rounded-0 d-none mt-2"></div>
                </div>
                <div class="modal-footer bg-light rounded-0 position-relative" style="z-index: 1055;">
                    <button type="button" class="btn btn-outline-secondary rounded-0 px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" form="formProduk" class="btn btn-dark rounded-0 px-4 position-relative" style="z-index: 1060; cursor: pointer;" id="btnSubmitProduk">Simpan Produk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalBundle" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content border-0 shadow">
            <form id="formBundle" enctype="multipart/form-data">
                <?= csrf_field() ?>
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

<!-- DataTables & jQuery dimuat secara terpusat oleh layout main.php -->

<script>
    $(document).ready(function () {
        const modalProduk = new bootstrap.Modal('#modalProduk');
        const modalBundle = new bootstrap.Modal('#modalBundle');

        // --- Filter Kategori & Urutan Harga ---
        let currentKategoriFilter = '';
        let currentSortFilter = 'newest';

        function updateResetFilterButton() {
            const isFiltered = currentKategoriFilter !== '' || currentSortFilter !== 'newest';
            $('#btnResetFilterProduk').toggleClass('d-none', !isFiltered);
        }

        // --- Datatable Setup ---
        let table = $('#tableProduk').DataTable({
            processing: true,
            ajax: {
                url: "<?= base_url('admin/produk/getData') ?>",
                data: function (d) {
                    d.kategori = currentKategoriFilter;
                    d.sort = currentSortFilter;
                }
            },
            order: [[0, 'asc']],
            columns: [
                { data: 'no' },
                { data: 'foto', orderable: false },
                { data: 'nama' },
                { data: 'kategori' },
                { data: 'tingkatan' },
                { data: 'bahan' },
                {
                    data: 'harga',
                    render: function (data, type, row) {
                        if (type === 'sort' || type === 'type') {
                            return Number(row.raw_harga || 0);
                        }
                        return data;
                    }
                },
                { data: 'stok', className: 'text-center' },
                { data: 'aksi', className: 'text-center', orderable: false }
            ],
            language: {
                emptyTable: 'Produk tidak ditemukan',
                zeroRecords: 'Produk tidak ditemukan'
            }
        });

        // Perbarui nomor urut 1..N agar selalu rapi saat filter/sort/cari dijalankan
        table.on('draw.dt', function () {
            let pageInfo = table.page.info();
            table.column(0, { page: 'current' }).nodes().each(function (cell, i) {
                cell.textContent = pageInfo.start + i + 1;
            });
        });

        $('.sc-filter-cat-btn').on('click', function () {
            $('.sc-filter-cat-btn').removeClass('active btn-dark').addClass('btn-outline-dark');
            $(this).addClass('active btn-dark').removeClass('btn-outline-dark');
            currentKategoriFilter = String($(this).data('kategori') ?? '');
            updateResetFilterButton();
            table.order([[0, 'asc']]).ajax.reload();
        });

        $('#sortHargaProduk').on('change', function () {
            currentSortFilter = String($(this).val() || 'newest');
            updateResetFilterButton();
            table.order([[0, 'asc']]).ajax.reload();
        });

        $('#btnResetFilterProduk').on('click', function () {
            currentKategoriFilter = '';
            currentSortFilter = 'newest';
            $('.sc-filter-cat-btn').removeClass('active btn-dark').addClass('btn-outline-dark');
            $('.sc-filter-cat-btn[data-kategori=""]').addClass('active btn-dark').removeClass('btn-outline-dark');
            $('#sortHargaProduk').val('newest');
            updateResetFilterButton();
            table.search('').order([[0, 'asc']]).ajax.reload();
        });

        // --- CRUD Logic ---
        function checkCategorySizes() {
            let catText = $('#id_kategori option:selected').text().trim().toLowerCase();
            if (catText.indexOf('accessories') !== -1) {
                $('#sizes').val('ALL SIZE').prop('readonly', true).addClass('bg-light');
                $('#sizesHint').html('<span class="text-success fw-bold"><i class="bi bi-check-circle me-1"></i>Otomatis ALL SIZE untuk produk kategori Accessories</span>');
            } else {
                $('#sizes').prop('readonly', false).removeClass('bg-light');
                if ($('#sizes').val() === 'ALL SIZE' || $('#sizes').val() === '') {
                    $('#sizes').val('S,M,L,XL');
            checkCategorySizes();
                }
                $('#sizesHint').html('Pisahkan dengan koma (Contoh: S,M,L,XL)');
            }
        }
        $('#id_kategori').change(checkCategorySizes);

        $('#btnTambah').click(() => {
            $('#formProduk')[0].reset();
            $('#idProduk').val('');
            $('#tingkatan').val('reguler');
            $('#kategori_bahan').val('Sedang');
            $('#sizes').val('S,M,L,XL');
            checkCategorySizes();
            $('#reqImgStar').show();
            $('#gambar').prop('required', true);
            $('#previewGambar').html('<div class="border rounded-0 p-2 text-muted bg-light small"><i class="bi bi-image d-block text-secondary"></i>Belum ada gambar</div>');
            $('#previewFotoBelakang').html('<div class="border rounded-0 p-2 text-muted bg-light small"><i class="bi bi-image d-block text-secondary"></i>Belum ada gambar</div>');
            $('#previewFotoDetail').html('<div class="border rounded-0 p-2 text-muted bg-light small"><i class="bi bi-image d-block text-secondary"></i>Belum ada gambar</div>');
            $('#errorBox').addClass('d-none');
            $('#btnSubmitProduk').prop('disabled', false).text('Simpan Produk');
            $('.modal-title').text('Tambah Produk Baru');
            modalProduk.show();
        });

        // Preview Image Real-time
        function setupFilePreview(inputSelector, previewSelector, defaultText) {
            $(inputSelector).change(function () {
                const file = this.files[0];
                if (file) {
                    let reader = new FileReader();
                    reader.onload = function (e) {
                        $(previewSelector).html(`<img src="${e.target.result}" class="img-fluid border shadow-sm" style="max-height: 100px; object-fit: contain;">`);
                    }
                    reader.readAsDataURL(file);
                } else {
                    $(previewSelector).html(`<div class="border rounded-0 p-2 text-muted bg-light small">${defaultText}</div>`);
                }
            });
        }
        setupFilePreview('#gambar', '#previewGambar', 'Belum ada gambar');
        setupFilePreview('#foto_belakang', '#previewFotoBelakang', 'Belum ada foto belakang');
        setupFilePreview('#foto_detail', '#previewFotoDetail', 'Belum ada foto detail');

        function resetProdukFileInputs() {
            $('#gambar, #foto_belakang, #foto_detail').val('');
        }

        $('#modalProduk').on('hidden.bs.modal', function () {
            $('#formProduk')[0].reset();
            $('#idProduk').val('');
            $('#stok_awal').val('');
            resetProdukFileInputs();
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
                        $('#errorBox').removeClass('d-none').html(formatErrorList(res));
                    } else {
                        $('#formProduk')[0].reset();
                        resetProdukFileInputs();
                        modalProduk.hide();
                        table.ajax.reload();
                    }
                },
                error: function (xhr) {
                    $('#errorBox').removeClass('d-none').html(formatErrorList(xhr.responseJSON));
                },
                complete: () => $('#btnSubmitProduk').prop('disabled', false).text('Simpan Produk')
            });
        });

        $(document).on('click', '.btnEdit', function () {
            let id = $(this).data('id');
            // Reset form & seluruh input file agar file dari produk sebelumnya tidak ikut terkirim ulang
            $('#formProduk')[0].reset();
            resetProdukFileInputs();
            $('.modal-title').text('Edit Data Produk');
            $('#errorBox').addClass('d-none');
            $('#btnSubmitProduk').prop('disabled', false).text('Simpan Produk');
            $('#reqImgStar').hide();
            $('#gambar').prop('required', false);
            $.get("<?= base_url('admin/produk/edit') ?>/" + id, function (res) {
                $('#idProduk').val(res.id);
                $('#nama_produk').val(res.nama_produk);
                $('#harga').val(res.harga);
                $('#stok').val(res.stok);
                $('#stok_awal').val(res.stok);
                $('#id_kategori').val(res.id_kategori);
                $('#tingkatan').val(res.tingkatan || 'reguler');
                $('#kategori_bahan').val(res.kategori_bahan || 'Sedang');
                $('#bahan').val(res.bahan || '');
                $('#sizes').val(res.sizes || 'S,M,L,XL');
                checkCategorySizes();
                $('#deskripsi').val(res.deskripsi);

                // Preview 3 Foto
                if (res.gambar) {
                    $('#previewGambar').html(`<img src="<?= base_url('uploads/produk/') ?>${encodeURIComponent(res.gambar)}" class="img-fluid border shadow-sm" style="max-height: 100px; object-fit: contain;">`);
                } else {
                    $('#previewGambar').html('<div class="border rounded-0 p-2 text-muted bg-light small">Tidak ada gambar</div>');
                }

                if (res.foto_belakang) {
                    $('#previewFotoBelakang').html(`<img src="<?= base_url('uploads/produk/') ?>${encodeURIComponent(res.foto_belakang)}" class="img-fluid border shadow-sm" style="max-height: 100px; object-fit: contain;">`);
                } else {
                    $('#previewFotoBelakang').html('<div class="border rounded-0 p-2 text-muted bg-light small">Tidak ada foto belakang</div>');
                }

                if (res.foto_detail) {
                    $('#previewFotoDetail').html(`<img src="<?= base_url('uploads/produk/') ?>${encodeURIComponent(res.foto_detail)}" class="img-fluid border shadow-sm" style="max-height: 100px; object-fit: contain;">`);
                } else {
                    $('#previewFotoDetail').html('<div class="border rounded-0 p-2 text-muted bg-light small">Tidak ada foto detail</div>');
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
                    const vid = parseInt(v.id, 10);
                    const vnama = escapeHtml(v.nama_produk);
                    options += `<option value="${vid}">${vnama}</option>`;
                    listHtml += `
                        <div class="card mb-2 bundle-item-row shadow-sm border-0" id="itemRow${vid}" data-id="${vid}" data-nama="${escapeHtml(String(v.nama_produk).toLowerCase())}">
                            <div class="card-body p-2">
                                <div class="d-flex align-items-center">
                                    <div class="form-check flex-grow-1">
                                        <input class="form-check-input bundle-check" type="checkbox" name="bundle_ids[]" value="${vid}" id="chk${vid}">
                                        <label class="form-check-label fw-bold pointer" for="chk${vid}">${vnama}</label>
                                    </div>
                                    <div class="badge bg-light text-dark border">Rp ${parseInt(v.harga).toLocaleString('id-ID')}</div>
                                </div>
                                <div class="mt-2 bundle-detail-section" id="section${vid}" style="display:none; border-top: 1px dashed #ddd; padding-top: 10px;">
                                    <div class="row g-2">
                                        <div class="col-md-6">
                                            <label class="small fw-bold text-primary"><i class="bi bi-image"></i> Slide Foto Bundle:</label>
                                            <input type="file" name="bundle_image_${vid}" class="form-control form-control-sm">
                                            <div id="prevExist${vid}" class="mt-1"></div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="small fw-bold text-success"><i class="bi bi-tag"></i> Label Promo:</label>
                                            <input type="text" name="keterangan_bundle_${vid}" id="ket${vid}" class="form-control form-control-sm" placeholder="Contoh: Hemat 15rb">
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
            $('#bundleListContainer input[type="file"]').val('');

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
                                        <img src="<?= base_url('uploads/bundle/') ?>${encodeURIComponent(item.bundle_image)}" class="rounded border me-2" style="width:30px;height:30px;object-fit:cover">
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
                error: function (xhr) {
                    alert((xhr.responseJSON && xhr.responseJSON.message) ? xhr.responseJSON.message : 'Gagal menyimpan konfigurasi bundle (' + xhr.status + ').');
                },
                complete: () => $('#btnSubmitBundle').prop('disabled', false).text('Simpan Konfigurasi Bundle')
            });
        });

        $(document).on('click', '.btnDelete', function () {
            let btn = $(this);
            let id = btn.data('id');
            if (!id) {
                alert('ID produk tidak ditemukan.');
                return;
            }

            if (confirm('Hapus produk ini? Semua relasi bundle dan data terkait juga akan terhapus.')) {
                btn.prop('disabled', true);

                let csrfName = '<?= csrf_token() ?>';
                let csrfHash = $('meta[name="csrf-token"]').attr('content') || (typeof getCsrfCookie === 'function' ? getCsrfCookie() : '<?= csrf_hash() ?>');

                let postData = { id: id };
                postData[csrfName] = csrfHash;

                $.ajax({
                    url: "<?= base_url('admin/produk/delete') ?>",
                    type: "POST",
                    data: postData,
                    dataType: "json",
                    success: function (res) {
                        if (res.status === 'success') {
                            table.ajax.reload(null, false);
                        } else {
                            alert(res.message || 'Gagal menghapus produk.');
                        }
                    },
                    error: function (xhr) {
                        let errMsg = (xhr.responseJSON && xhr.responseJSON.message) 
                            ? xhr.responseJSON.message 
                            : 'Gagal menghapus produk (' + xhr.status + ': ' + xhr.statusText + ')';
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

    /* Warna pembeda badge Tingkatan */
    .sc-badge-tier-reguler {
        background-color: #f1f5f9 !important;
        color: #334155 !important;
        border: 1px solid #94a3b8;
        letter-spacing: 0.9px;
        font-size: 10px;
        font-weight: 700;
    }
    .sc-badge-tier-premium {
        background-color: #1d4ed8 !important;
        color: #ffffff !important;
        border: 1px solid #1e40af;
        letter-spacing: 0.9px;
        font-size: 10px;
        font-weight: 700;
    }
    .sc-badge-tier-eksklusif {
        background-color: #111111 !important;
        color: #f5c542 !important;
        border: 1px solid #d4a017;
        letter-spacing: 0.9px;
        font-size: 10px;
        font-weight: 700;
    }

    /* Warna pembeda badge Kualitas Bahan */
    .sc-badge-mat-tipis {
        background-color: #e0f2fe !important;
        color: #0369a1 !important;
        border: 1px solid #7dd3fc;
        font-size: 9px;
        letter-spacing: 0.6px;
        font-weight: 700;
    }
    .sc-badge-mat-sedang {
        background-color: #dcfce7 !important;
        color: #15803d !important;
        border: 1px solid #86efac;
        font-size: 9px;
        letter-spacing: 0.6px;
        font-weight: 700;
    }
    .sc-badge-mat-tebal {
        background-color: #ffedd5 !important;
        color: #c2410c !important;
        border: 1px solid #fb923c;
        font-size: 9px;
        letter-spacing: 0.6px;
        font-weight: 700;
    }
    .sc-badge-mat-eksklusif {
        background-color: #f3e8ff !important;
        color: #6b21a8 !important;
        border: 1px solid #c084fc;
        font-size: 9px;
        letter-spacing: 0.6px;
        font-weight: 700;
    }

    /* Filter bar Kategori & Urutan Harga */
    .sc-filter-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.9px;
        color: #4b5563;
    }
    .sc-filter-cat-btn {
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        padding: 0.42rem 0.85rem;
        min-height: 36px;
    }
    .sc-sort-select {
        width: auto;
        min-width: 175px;
        min-height: 36px;
        font-size: 12px;
        font-weight: 600;
    }
    #btnResetFilterProduk {
        min-height: 36px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.7px;
    }

    /* Warna pembeda badge Kategori */
    .sc-badge-cat-tshirt {
        background-color: #eef2ff !important;
        color: #3730a3 !important;
        border: 1px solid #818cf8;
        font-size: 11px;
        font-weight: 600;
    }
    .sc-badge-cat-pants {
        background-color: #ecfdf5 !important;
        color: #065f46 !important;
        border: 1px solid #34d399;
        font-size: 11px;
        font-weight: 600;
    }
    .sc-badge-cat-accessories {
        background-color: #fffbeb !important;
        color: #92400e !important;
        border: 1px solid #f59e0b;
        font-size: 11px;
        font-weight: 600;
    }
    .sc-badge-cat-outer {
        background-color: #f5f3ff !important;
        color: #5b21b6 !important;
        border: 1px solid #a78bfa;
        font-size: 11px;
        font-weight: 600;
    }
    .sc-badge-cat-extra-1 {
        background-color: #ecfeff !important;
        color: #155e75 !important;
        border: 1px solid #22d3ee;
        font-size: 11px;
        font-weight: 600;
    }
    .sc-badge-cat-extra-2 {
        background-color: #fff1f2 !important;
        color: #9f1239 !important;
        border: 1px solid #fb7185;
        font-size: 11px;
        font-weight: 600;
    }
    .sc-badge-cat-extra-3 {
        background-color: #fdf4ff !important;
        color: #86198f !important;
        border: 1px solid #e879f9;
        font-size: 11px;
        font-weight: 600;
    }
</style>

<?= $this->endSection() ?>