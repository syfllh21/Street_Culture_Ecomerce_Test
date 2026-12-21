<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
    <div>
        <h5 class="fw-bold mb-1 text-dark">Manajemen Pesanan & Pengiriman</h5>
        <p class="text-secondary small mb-0">Kelola status pemenuhan order, verifikasi pembayaran QRIS DANA, sinkronisasi Midtrans, dan nomor resi J&amp;T Express.</p>
    </div>
</div>

<!-- Filter Bar Status Pesanan -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3 bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="small fw-bold text-uppercase text-secondary me-1"><i class="bi bi-funnel me-1"></i>Filter Status:</span>
            <div class="btn-group btn-group-sm flex-wrap" role="group" id="btnGroupFilterStatus">
                <button type="button" class="btn btn-dark filter-status-btn active" data-status="">Semua</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="pending">Pending</button>
                <button type="button" class="btn btn-outline-warning text-dark filter-status-btn" data-status="menunggu_verifikasi">Menunggu Verifikasi</button>
                <button type="button" class="btn btn-outline-danger filter-status-btn" data-status="ditolak">Bukti Ditolak</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="lunas">Lunas</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="proses">Diproses</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="dikirim">Dikirim</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="selesai">Selesai</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="dibatalkan">Dibatalkan</button>
            </div>
        </div>
        <span class="badge bg-light text-dark border small" id="filterStatusLabel">Menampilkan Semua Pesanan</span>
    </div>
</div>

<!-- Table Card -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body p-3 bg-white">
        <table id="tablePesanan" class="table table-bordered table-striped table-hover align-middle w-100">
            <thead class="table-dark">
                <tr>
                    <th width="40" class="text-center">No</th>
                    <th width="110">ID Pemesanan</th>
                    <th>Nama Pelanggan</th>
                    <th width="120" class="text-center">Metode</th>
                    <th width="105">Tanggal</th>
                    <th width="130">Total</th>
                    <th width="150">Status</th>
                    <th width="130" class="text-center">Aksi</th>
                </tr>
            </thead>
        </table>
    </div>
</div>

<!-- Modal Tambah / Update Pesanan & Input Resi -->
<div class="modal fade" id="modalPesanan" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content bg-white text-dark shadow border-0 rounded-0">
            <form id="formPesanan">
                <?= csrf_field() ?>
                <div class="modal-header bg-dark text-white rounded-0">
                    <h5 class="modal-title fw-bold" id="judulModal">Form Data Pesanan</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-4 text-dark">
                    <input type="hidden" name="id" id="idPesanan">

                    <!-- Detail Info Pesanan (Untuk Edit / Update Resi) -->
                    <div id="sectionDetail" style="display: none;">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <table class="table table-sm table-borderless text-dark mb-0 small">
                                    <tr>
                                        <td width="38%" class="text-secondary">ID Pesanan</td>
                                        <td>: <span id="txt_id_pemesanan" class="fw-bold font-monospace text-dark"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Pelanggan</td>
                                        <td>: <span id="txt_nama_pelanggan" class="fw-bold text-dark"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Tanggal Order</td>
                                        <td>: <span id="txt_tanggal_view"></span></td>
                                    </tr>
                                </table>
                            </div>
                            <div class="col-md-6 border-start">
                                <table class="table table-sm table-borderless text-dark mb-0 small">
                                    <tr>
                                        <td width="38%" class="text-secondary">Total Bayar</td>
                                        <td>: <span id="txt_total_view" class="fw-bold font-monospace text-dark"></span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Metode</td>
                                        <td>: <span id="txt_metode_badge"></span></td>
                                    </tr>
                                    <tr>
                                        <td colspan="2"><div id="txt_payment_flag" class="alert alert-danger py-1 px-2 small mb-1 d-none"></div></td>
                                    </tr>
                                    <tr id="rowMidtransId">
                                        <td class="text-secondary">Midtrans ID</td>
                                        <td>: <span id="txt_midtrans_order_id" class="font-monospace small text-secondary">-</span></td>
                                    </tr>
                                    <tr id="rowGatewaySync">
                                        <td class="text-secondary">Gateway Sync</td>
                                        <td>: 
                                            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" id="btnSyncGateway" style="font-size: 11px;">
                                                <i class="bi bi-arrow-repeat"></i> Sync Midtrans
                                            </button>
                                        </td>
                                    </tr>
                                    <tr id="rowQrisVerifyAction" class="d-none">
                                        <td class="text-secondary">Verifikasi QRIS</td>
                                        <td>:
                                            <button type="button" class="btn btn-warning btn-sm py-0 px-2 text-dark fw-semibold" id="btnOpenQrisFromDetail" style="font-size: 11px;">
                                                <i class="bi bi-file-earmark-check"></i> Lihat Bukti &amp; Verifikasi
                                            </button>
                                            <div id="txt_verified_at_wrap" class="text-success small mt-1 d-none">
                                                <i class="bi bi-patch-check-fill"></i> Terverifikasi: <span id="txt_verified_at"></span>
                                            </div>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>

                        <!-- Informasi Kontak & Alamat Pengiriman -->
                        <div class="mb-3 p-2 bg-light border rounded">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="small fw-bold text-uppercase text-secondary m-0">
                                    <i class="bi bi-geo-alt-fill text-danger me-1"></i> Tujuan Pengiriman & Kontak Penerima:
                                </label>
                                <span class="badge bg-secondary font-monospace" id="txt_kota_badge" style="font-size: 10px;"></span>
                            </div>
                            <div class="row g-2 small">
                                <div class="col-md-6">
                                    <span class="text-secondary">No. Telepon / WhatsApp:</span>
                                    <div class="fw-bold text-dark">
                                        <span id="txt_nomor_telepon">-</span>
                                        <a href="#" id="link_wa_pelanggan" target="_blank" rel="noopener noreferrer" class="badge bg-success text-white text-decoration-none ms-1" style="display: none; font-size: 10px;">
                                            <i class="bi bi-whatsapp"></i> Chat WA
                                        </a>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <span class="text-secondary">Email:</span>
                                    <div class="fw-bold text-dark text-truncate" id="txt_email_pelanggan">-</div>
                                </div>
                                <div class="col-12 mt-1">
                                    <span class="text-secondary">Alamat Lengkap Pengiriman:</span>
                                    <div class="p-2 bg-white border rounded text-dark font-monospace" style="font-size: 11.5px; line-height: 1.4;" id="txt_alamat_lengkap">
                                        -
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Daftar Item Produk yang Dipesan -->
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase text-secondary mb-1">Rincian Barang Pesanan:</label>
                            <div class="table-responsive border rounded bg-light p-2" style="max-height: 180px; overflow-y: auto;">
                                <table class="table table-sm table-borderless align-middle mb-0 small" id="tabelItemPesanan">
                                    <tbody id="listItemsBody">
                                        <tr><td class="text-muted text-center">Memuat rincian item...</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <hr class="border-secondary my-3">
                    </div>

                    <!-- Status Pemenuhan Pesanan (Sekuensial) -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-dark">
                            Status Pemenuhan Order <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select border text-dark fw-bold" required>
                            <option value="pending">PENDING (Menunggu Pembayaran Pelanggan)</option>
                            <option value="menunggu_verifikasi">MENUNGGU VERIFIKASI (Bukti QRIS Diunggah &mdash; Verifikasi di Modal Bukti)</option>
                            <option value="ditolak">BUKTI DITOLAK (Menunggu Pelanggan Unggah Ulang)</option>
                            <option value="lunas">LUNAS (Pembayaran Diterima / Terverifikasi)</option>
                            <option value="proses">PROSES (Pesanan Sedang Dikemas Toko)</option>
                            <option value="dikirim">DIKIRIM (Paket Diserahkan ke Kurir J&amp;T Express)</option>
                            <option value="selesai">SELESAI (Paket Telah Diterima Oleh Pembeli)</option>
                            <option value="dibatalkan">DIBATALKAN (Pesanan Dibatalkan)</option>
                        </select>
                        <div class="form-text small text-secondary">
                            <i class="bi bi-info-circle me-1"></i>Status Diproses / Dikirim / Selesai dan input Resi J&amp;T hanya aktif setelah pembayaran berstatus <strong>LUNAS</strong>.
                        </div>
                    </div>

                    <!-- Input Nomor Resi J&T Express -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-dark">
                            Nomor Resi Pengiriman (J&amp;T Express)
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border text-dark small fw-bold">J&amp;T</span>
                            <input type="text" name="nomor_resi" id="nomor_resi"
                                class="form-control border text-dark font-monospace" placeholder="Contoh: JD0192837492">
                        </div>
                        <div class="form-text small text-secondary" id="resiHelpText">
                            Memasukkan nomor resi (minimal 6 karakter) pada pesanan Lunas/Proses otomatis mengubah status pesanan menjadi <strong>DIKIRIM</strong>.
                        </div>
                    </div>

                    <div id="errorBox" class="alert alert-danger py-2 px-3 small d-none mb-0"></div>
                </div>

                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" id="btnSimpan" class="btn btn-dark btn-sm fw-bold px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Verifikasi Bukti Pembayaran QRIS DANA -->
<div class="modal fade" id="modalVerifikasiQris" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content bg-white text-dark shadow border-0 rounded-0">
            <div class="modal-header bg-dark text-white rounded-0">
                <h5 class="modal-title fw-bold">
                    <i class="bi bi-qr-code-scan me-2"></i>Verifikasi Bukti Pembayaran QRIS DANA
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" id="vq_pesanan_id">

                <div class="row g-3 mb-3 p-3 bg-light border">
                    <div class="col-md-4">
                        <div class="small text-secondary text-uppercase">No. Pesanan</div>
                        <div class="fw-bold font-monospace" id="vq_order_id">-</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-secondary text-uppercase">Pelanggan</div>
                        <div class="fw-bold" id="vq_customer_name">-</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-secondary text-uppercase">Nominal Harus Dibayar</div>
                        <div class="fw-bold font-monospace fs-5 text-dark" id="vq_total">-</div>
                    </div>
                    <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2 pt-2 border-top">
                        <div>
                            <span class="small text-secondary me-1">Status Saat Ini:</span>
                            <span id="vq_status_badge" class="badge bg-secondary">-</span>
                        </div>
                        <div id="vq_verified_info" class="small text-success fw-semibold d-none">
                            <i class="bi bi-patch-check-fill me-1"></i>Terverifikasi pada: <span id="vq_verified_at">-</span>
                        </div>
                    </div>
                </div>

                <div id="vq_prev_note_box" class="alert alert-danger py-2 px-3 small d-none">
                    <strong>Catatan Penolakan Sebelumnya:</strong> <span id="vq_prev_note"></span>
                </div>

                <!-- Preview Bukti Pembayaran -->
                <div class="mb-3 text-center border p-3 bg-light">
                    <div id="vq_bukti_loaded" class="d-none">
                        <img id="vq_bukti_img" src="" alt="Bukti Pembayaran QRIS DANA" class="img-fluid border bg-white mb-2" style="max-height: 420px; object-fit: contain;">
                        <div>
                            <a id="vq_bukti_full_link" href="#" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm">
                                <i class="bi bi-box-arrow-up-right me-1"></i>Buka Gambar Ukuran Penuh
                            </a>
                        </div>
                    </div>
                    <div id="vq_bukti_empty" class="py-4 text-muted small">
                        <i class="bi bi-image fs-2 d-block mb-2"></i>
                        Pelanggan belum mengunggah bukti pembayaran QRIS DANA untuk pesanan ini.
                    </div>
                </div>

                <!-- Form Keputusan Verifikasi -->
                <div id="vq_action_area" class="d-none">
                    <div class="mb-3">
                        <label for="vq_catatan_verifikasi" class="form-label small fw-bold text-uppercase">
                            Catatan Verifikasi / Alasan Penolakan <span class="text-danger">(Wajib jika menolak)</span>
                        </label>
                        <textarea id="vq_catatan_verifikasi" class="form-control" rows="2" maxlength="500"
                            placeholder="Contoh: Nominal transfer tidak sesuai total pesanan / gambar bukti buram tidak terbaca."></textarea>
                    </div>
                </div>

                <div id="vq_already_paid_info" class="alert alert-success py-2 px-3 small d-none mb-2">
                    <i class="bi bi-check-circle-fill me-1"></i>Pembayaran QRIS DANA untuk pesanan ini sudah disetujui (<strong>Lunas</strong>). Anda kini dapat memproses pesanan &amp; menginput nomor resi J&amp;T Express.
                </div>

                <div id="vq_error_box" class="alert alert-danger py-2 px-3 small d-none mb-0"></div>
            </div>
            <div class="modal-footer bg-light border-top d-flex justify-content-between flex-wrap gap-2">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
                <div id="vq_buttons_wrap" class="d-flex gap-2 d-none">
                    <button type="button" id="btnTolakQris" class="btn btn-danger btn-sm fw-bold px-3">
                        <i class="bi bi-x-circle me-1"></i>Tolak Pembayaran
                    </button>
                    <button type="button" id="btnSetujuiQris" class="btn btn-success btn-sm fw-bold px-3">
                        <i class="bi bi-check-circle me-1"></i>Setujui Pembayaran (Lunas)
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $(function () {
        const modalElement = document.getElementById('modalPesanan');
        const modalPesanan = new bootstrap.Modal(modalElement);
        const modalQrisEl = document.getElementById('modalVerifikasiQris');
        const modalVerifikasiQris = new bootstrap.Modal(modalQrisEl);

        let currentFilterStatus = '';
        let currentOrderStatusRaw = 'pending';

        const PAID_STATUSES = ['lunas', 'proses', 'dikirim', 'selesai'];

        const table = $('#tablePesanan').DataTable({
            processing: true,
            responsive: true,
            ajax: "<?= base_url('admin/pesanan/getData') ?>",
            columns: [
                { data: 'no', className: 'text-center' },
                { data: 'id_pemesanan', className: 'font-monospace fw-bold' },
                { data: 'nama_pelanggan' },
                { data: 'metode_pembayaran', className: 'text-center' },
                { data: 'tanggal' },
                { data: 'total_pembayaran', className: 'font-monospace fw-bold' },
                { data: 'status' },
                { data: 'aksi', className: 'text-center', orderable: false }
            ]
        });

        // Filter Status Pesanan Client-Side via DataTables
        $.fn.dataTable.ext.search.push(function (settings, data, dataIndex, rowData) {
            if (settings.nTable.id !== 'tablePesanan') return true;
            if (!currentFilterStatus) return true;
            let raw = (rowData.raw_status || '').toLowerCase();
            return raw === currentFilterStatus;
        });

        const FILTER_LABELS = {
            '': 'Menampilkan Semua Pesanan',
            'pending': 'Menampilkan Status: PENDING',
            'menunggu_verifikasi': 'Menampilkan Status: MENUNGGU VERIFIKASI',
            'ditolak': 'Menampilkan Status: BUKTI DITOLAK',
            'lunas': 'Menampilkan Status: LUNAS',
            'proses': 'Menampilkan Status: DIPROSES',
            'dikirim': 'Menampilkan Status: DIKIRIM',
            'selesai': 'Menampilkan Status: SELESAI',
            'dibatalkan': 'Menampilkan Status: DIBATALKAN'
        };

        $('.filter-status-btn').click(function () {
            $('.filter-status-btn').each(function () {
                const st = $(this).data('status');
                $(this).removeClass('active btn-dark btn-warning btn-danger text-white');
                if (st === 'menunggu_verifikasi') {
                    $(this).addClass('btn-outline-warning text-dark');
                } else if (st === 'ditolak') {
                    $(this).addClass('btn-outline-danger');
                } else {
                    $(this).addClass('btn-outline-dark');
                }
            });

            currentFilterStatus = $(this).data('status');
            if (currentFilterStatus === 'menunggu_verifikasi') {
                $(this).removeClass('btn-outline-warning').addClass('active btn-warning text-dark');
            } else if (currentFilterStatus === 'ditolak') {
                $(this).removeClass('btn-outline-danger').addClass('active btn-danger text-white');
            } else {
                $(this).removeClass('btn-outline-dark').addClass('active btn-dark');
            }

            table.draw();
            $('#filterStatusLabel').text(FILTER_LABELS[currentFilterStatus] || ('Menampilkan Status: ' + String(currentFilterStatus).toUpperCase()));
        });

        function renderMethodBadgeHtml(metode) {
            if (metode === 'qris_dana') {
                return '<span class="badge" style="background-color:#fef3c7;color:#92400e;border:1px solid #fcd34d;"><i class="bi bi-qr-code-scan me-1"></i>QRIS DANA</span>';
            }
            return '<span class="badge" style="background-color:#e0f2fe;color:#075985;border:1px solid #7dd3fc;"><i class="bi bi-credit-card-2-front me-1"></i>Midtrans</span>';
        }

        function formatStatusBadge(statusRaw) {
            const map = {
                pending: ['bg-warning text-dark', 'Pending'],
                menunggu_verifikasi: ['bg-warning text-dark', 'Menunggu Verifikasi'],
                ditolak: ['bg-danger text-white', 'Bukti Ditolak'],
                lunas: ['bg-info text-dark', 'Lunas'],
                proses: ['bg-primary text-white', 'Diproses'],
                dikirim: ['bg-dark text-white', 'Dikirim'],
                selesai: ['bg-success text-white', 'Selesai'],
                dibatalkan: ['bg-danger text-white', 'Dibatalkan']
            };
            return map[statusRaw] || ['bg-secondary text-white', statusRaw];
        }

        function openQrisVerifyModal(id) {
            $('#vq_error_box').addClass('d-none').text('');
            $('#vq_catatan_verifikasi').val('');
            $('#vq_bukti_loaded').addClass('d-none');
            $('#vq_bukti_empty').removeClass('d-none');
            $('#vq_action_area, #vq_buttons_wrap, #vq_already_paid_info, #vq_prev_note_box, #vq_verified_info').addClass('d-none');

            $.get("<?= base_url('admin/pesanan/detail') ?>/" + id, function (res) {
                $('#vq_pesanan_id').val(res.id);
                $('#vq_order_id').text('#' + res.id_pemesanan);
                $('#vq_customer_name').text(res.nama_pelanggan || '-');
                $('#vq_total').text(res.total_pembayaran || '-');

                const stRaw = (res.status_raw || 'pending').toLowerCase();
                const [stCls, stLbl] = formatStatusBadge(stRaw);
                $('#vq_status_badge').attr('class', 'badge ' + stCls).text(stLbl);

                if (res.verified_at) {
                    $('#vq_verified_at').text(res.verified_at);
                    $('#vq_verified_info').removeClass('d-none');
                }

                if (res.catatan_verifikasi) {
                    $('#vq_prev_note').text(res.catatan_verifikasi);
                    $('#vq_prev_note_box').removeClass('d-none');
                }

                if (res.has_bukti && res.bukti_url) {
                    const cacheBustUrl = res.bukti_url + '?t=' + Date.now();
                    $('#vq_bukti_img').attr('src', cacheBustUrl);
                    $('#vq_bukti_full_link').attr('href', res.bukti_url);
                    $('#vq_bukti_empty').addClass('d-none');
                    $('#vq_bukti_loaded').removeClass('d-none');
                } else {
                    $('#vq_bukti_img').attr('src', '');
                    $('#vq_bukti_empty').removeClass('d-none');
                    $('#vq_bukti_loaded').addClass('d-none');
                }

                const isPaid = PAID_STATUSES.indexOf(stRaw) !== -1;
                if (isPaid) {
                    $('#vq_already_paid_info').removeClass('d-none');
                } else if (stRaw === 'menunggu_verifikasi' && res.has_bukti) {
                    $('#vq_action_area, #vq_buttons_wrap').removeClass('d-none');
                }

                modalVerifikasiQris.show();
            }, 'json').fail(function () {
                alert('Gagal memuat detail bukti pembayaran pesanan.');
            });
        }

        // BUKA MODAL VERIFIKASI QRIS DARI TABEL
        $('#tablePesanan').on('click', '.btnVerifikasiQris', function () {
            const id = $(this).data('id');
            if (id) openQrisVerifyModal(id);
        });

        // BUKA MODAL VERIFIKASI QRIS DARI MODAL DETAIL
        $('#btnOpenQrisFromDetail').on('click', function () {
            const id = $('#idPesanan').val();
            if (!id) return;
            modalPesanan.hide();
            openQrisVerifyModal(id);
        });

        // PROSES VERIFIKASI QRIS (SETUJUI / TOLAK)
        function submitQrisDecision(aksi) {
            const id = $('#vq_pesanan_id').val();
            if (!id) return;

            const catatan = $('#vq_catatan_verifikasi').val().trim();
            $('#vq_error_box').addClass('d-none').text('');

            if (aksi === 'tolak' && catatan.length < 3) {
                $('#vq_error_box').removeClass('d-none').text('Catatan alasan penolakan wajib diisi minimal 3 karakter sebelum menolak bukti pembayaran.');
                $('#vq_catatan_verifikasi').focus();
                return;
            }

            const confirmMsg = aksi === 'setujui'
                ? 'Setujui pembayaran QRIS DANA ini dan ubah status pesanan menjadi LUNAS?'
                : 'Tolak bukti pembayaran ini dan minta pelanggan mengunggah ulang dengan catatan tersebut?';

            if (!confirm(confirmMsg)) return;

            $('#btnSetujuiQris, #btnTolakQris').prop('disabled', true);

            $.ajax({
                url: "<?= base_url('admin/pesanan/verifikasi-qris') ?>/" + id,
                type: "POST",
                data: {
                    aksi: aksi,
                    catatan_verifikasi: catatan
                },
                dataType: "json",
                success: function (res) {
                    $('#btnSetujuiQris, #btnTolakQris').prop('disabled', false);
                    if (res.status === 'ok') {
                        alert(res.msg);
                        modalVerifikasiQris.hide();
                        table.ajax.reload(null, false);
                    } else {
                        $('#vq_error_box').removeClass('d-none').text(res.msg || 'Verifikasi gagal.');
                    }
                },
                error: function (xhr) {
                    $('#btnSetujuiQris, #btnTolakQris').prop('disabled', false);
                    const errMsg = (xhr.responseJSON && xhr.responseJSON.msg) ? xhr.responseJSON.msg : 'Terjadi kesalahan saat memproses verifikasi.';
                    $('#vq_error_box').removeClass('d-none').text(errMsg);
                }
            });
        }

        $('#btnSetujuiQris').on('click', function () { submitQrisDecision('setujui'); });
        $('#btnTolakQris').on('click', function () { submitQrisDecision('tolak'); });

        // DETAIL & UPDATE RESI
        $('#tablePesanan').on('click', '.btnDetail', function () {
            let id = $(this).data('id');
            $('#formPesanan')[0].reset();
            $('#errorBox').addClass('d-none').html('');

            $.get("<?= base_url('admin/pesanan/detail') ?>/" + id, function (res) {
                $('#idPesanan').val(res.id);

                $('#txt_id_pemesanan').text(res.id_pemesanan);
                $('#txt_nama_pelanggan').text(res.nama_pelanggan || '-');
                $('#txt_tanggal_view').text(res.tanggal);
                $('#txt_total_view').text(res.total_pembayaran);
                $('#txt_metode_badge').html(renderMethodBadgeHtml(res.metode_pembayaran));
                $('#txt_midtrans_order_id').text(res.midtrans_order_id || '-');
                $('#txt_payment_flag').text(res.payment_flag || '').toggleClass('d-none', !res.payment_flag);

                // Tampilkan kontrol sesuai metode pembayaran (QRIS DANA vs Midtrans)
                if (res.metode_pembayaran === 'qris_dana') {
                    $('#rowMidtransId, #rowGatewaySync').addClass('d-none');
                    $('#rowQrisVerifyAction').removeClass('d-none');
                    if (res.verified_at) {
                        $('#txt_verified_at').text(res.verified_at);
                        $('#txt_verified_at_wrap').removeClass('d-none');
                    } else {
                        $('#txt_verified_at_wrap').addClass('d-none');
                    }
                } else {
                    $('#rowMidtransId, #rowGatewaySync').removeClass('d-none');
                    $('#rowQrisVerifyAction').addClass('d-none');
                }

                // Render Kontak & Alamat Pengiriman
                $('#txt_nomor_telepon').text(res.nomor_telepon || '-');
                $('#txt_email_pelanggan').text(res.email_pelanggan || '-');
                $('#txt_kota_badge').text(res.kota ? res.kota.toUpperCase() : '-');
                $('#txt_alamat_lengkap').text(res.alamat_lengkap || 'Alamat tidak tersedia');

                if (res.nomor_telepon && res.nomor_telepon !== '-') {
                    let cleanPhone = res.nomor_telepon.replace(/[^0-9]/g, '');
                    if (cleanPhone.startsWith('0')) cleanPhone = '62' + cleanPhone.substring(1);
                    $('#link_wa_pelanggan').attr('href', 'https://wa.me/' + cleanPhone).show();
                } else {
                    $('#link_wa_pelanggan').hide();
                }

                currentOrderStatusRaw = (res.status_raw || 'pending').toLowerCase();
                $('#status').val(currentOrderStatusRaw);
                $('#nomor_resi').val(res.nomor_resi !== '-' ? res.nomor_resi : '');

                // Nonaktifkan input resi & status pemenuhan selama pembayaran belum Lunas
                const isPaid = PAID_STATUSES.indexOf(currentOrderStatusRaw) !== -1;
                $('#nomor_resi').prop('disabled', !isPaid);
                if (!isPaid) {
                    $('#resiHelpText').html('<span class="text-danger">Nomor resi J&amp;T Express hanya dapat diisi setelah pembayaran berstatus <strong>LUNAS</strong>.</span>');
                } else {
                    $('#resiHelpText').html('Memasukkan nomor resi (minimal 6 karakter) pada pesanan Lunas/Proses otomatis mengubah status pesanan menjadi <strong>DIKIRIM</strong>.');
                }

                // Render Rincian Item Pesanan
                let itemsHtml = '';
                if (res.items && res.items.length > 0) {
                    $.each(res.items, function(i, it) {
                        const imgFile = String(it.gambar || '').split(/[\\/]/).pop();
                        const itemQty = Number(it.qty) || 1;
                        const itemHarga = Number(it.harga) || 0;
                        itemsHtml += `
                            <tr>
                                <td width="50">
                                    <img src="<?= base_url('uploads/produk/') ?>${encodeURIComponent(imgFile)}" onerror="this.src='<?= base_url('assets/img/default.jpg') ?>'" style="width: 32px; height: 32px; object-fit: cover;" class="rounded border">
                                </td>
                                <td>
                                    <div class="fw-bold">${escapeHtml(it.produk_name)}</div>
                                    <span class="text-secondary" style="font-size: 11px;">Size: ${escapeHtml(it.size || '-')} | Qty: ${itemQty}</span>
                                </td>
                                <td class="text-end font-monospace">Rp ${(itemHarga * itemQty).toLocaleString('id-ID')}</td>
                            </tr>
                        `;
                    });
                } else {
                    itemsHtml = '<tr><td colspan="3" class="text-muted text-center">Tidak ada detail item pesanan.</td></tr>';
                }
                $('#listItemsBody').html(itemsHtml);

                $('#sectionDetail').show();
                $('#btnSimpan').text('Simpan Perubahan Pesanan');

                $('#judulModal').text('Detail Pesanan #' + res.id_pemesanan + ' & Kelola Resi');
                modalPesanan.show();
            }, 'json');
        });

        // AC-03: Auto pilih status 'dikirim' ketika nomor resi diinput (hanya bila status sudah Lunas/Proses)
        $('#nomor_resi').on('input', function () {
            let resi = $(this).val().trim();
            let curStatus = $('#status').val();
            if (resi.length >= 6 && in_array_js(curStatus, ['lunas', 'proses'])) {
                $('#status').val('dikirim');
            }
        });

        function in_array_js(val, arr) {
            return arr.indexOf(val) !== -1;
        }

        // SINKRONISASI STATUS MIDTRANS (DARI MODAL DETAIL)
        $('#btnSyncGateway').click(function () {
            let id = $('#idPesanan').val();
            if (!id) return;

            let $btn = $(this);
            let origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyinkronkan...');

            $.ajax({
                url: "<?= base_url('admin/pesanan/syncPayment') ?>/" + id,
                type: "POST",
                dataType: "json",
                success: function (res) {
                    $btn.prop('disabled', false).html(origHtml);
                    if (res.status === 'ok') {
                        alert(res.msg);
                        $('#status').val(res.new_status);
                        table.ajax.reload(null, false);
                    } else {
                        alert(res.msg || 'Gagal menyinkronkan status.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(origHtml);
                    let err = xhr.responseJSON ? xhr.responseJSON.msg : 'Terjadi kesalahan komunikasi gateway.';
                    alert('Error: ' + err);
                }
            });
        });

        // SINKRONISASI CEPAT (DARI TABEL AKSI)
        $('#tablePesanan').on('click', '.btnQuickSync', function () {
            let id = $(this).data('id');
            let $btn = $(this);
            let origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span>');

            $.ajax({
                url: "<?= base_url('admin/pesanan/syncPayment') ?>/" + id,
                type: "POST",
                dataType: "json",
                success: function (res) {
                    $btn.prop('disabled', false).html(origHtml);
                    if (res.status === 'ok') {
                        alert(res.msg);
                        table.ajax.reload(null, false);
                    } else {
                        alert(res.msg || 'Gagal menyinkronkan status.');
                    }
                },
                error: function (xhr) {
                    $btn.prop('disabled', false).html(origHtml);
                    let err = xhr.responseJSON ? xhr.responseJSON.msg : 'Terjadi kesalahan komunikasi gateway.';
                    alert('Error: ' + err);
                }
            });
        });

        // SIMPAN / UPDATE PESANAN VIA AJAX
        $('#formPesanan').submit(function (e) {
            e.preventDefault();
            $('#btnSimpan').prop('disabled', true).text('Menyimpan...');
            $('#errorBox').addClass('d-none').html('');

            $.ajax({
                url: "<?= base_url('admin/pesanan/store') ?>",
                type: "POST",
                data: $(this).serialize(),
                dataType: "json",
                success: function (res) {
                    $('#btnSimpan').prop('disabled', false).text('Simpan Data');

                    if (res.status == 'error') {
                        let pesan = '';
                        if ($.isArray(res.msg)) {
                            pesan = res.msg.map(escapeHtml).join('<br>');
                        } else if (typeof res.msg === 'object' && res.msg !== null) {
                            $.each(res.msg, function (i, v) { pesan += escapeHtml(v) + '<br>'; });
                        } else {
                            pesan = escapeHtml(res.msg);
                        }
                        $('#errorBox').removeClass('d-none').html(pesan);
                        return;
                    }

                    modalPesanan.hide();
                    table.ajax.reload(null, false);
                },
                error: function (xhr) {
                    $('#btnSimpan').prop('disabled', false).text('Simpan Data');
                    let rawErr = xhr.responseJSON && xhr.responseJSON.msg ? xhr.responseJSON.msg : 'Terjadi kesalahan pada server.';
                    let err = $.isArray(rawErr) ? rawErr.map(escapeHtml).join('<br>') : escapeHtml(rawErr);
                    $('#errorBox').removeClass('d-none').html(err);
                }
            });
        });

        // DELETE
        $('#tablePesanan').on('click', '.btnDelete', function () {
            let btn = $(this);
            let id = btn.data('id');
            if (!id) return;

            if (confirm('Hapus pesanan ini? Hanya pesanan yang belum dibayar atau sudah dibatalkan yang bisa dihapus. Stok pesanan pending dikembalikan.')) {
                btn.prop('disabled', true);
                $.ajax({
                    url: "<?= base_url('admin/pesanan/delete') ?>",
                    type: "POST",
                    data: {
                        id: id,
                        '<?= csrf_token() ?>': $('meta[name="csrf-token"]').attr('content') || getCsrfCookie()
                    },
                    success: function (res) {
                        alert(res.msg || 'Pesanan berhasil dihapus.');
                        table.ajax.reload(null, false);
                    },
                    error: function (xhr) {
                        let errMsg = xhr.responseJSON && xhr.responseJSON.msg
                            ? xhr.responseJSON.msg
                            : 'Gagal menghapus pesanan (' + xhr.status + ': ' + xhr.statusText + ')';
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
