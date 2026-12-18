<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
    <div>
        <h5 class="fw-bold mb-1 text-dark">Manajemen Pesanan & Pengiriman</h5>
        <p class="text-secondary small mb-0">Kelola status pemenuhan order, sinkronisasi gateway pembayaran, dan nomor resi pengiriman J&T Express.</p>
    </div>
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="btn btn-dark btn-sm fw-bold shadow-sm" id="btnTambah">
            <i class="bi bi-plus-circle me-1"></i> Tambah Pesanan
        </button>
    </div>
</div>

<!-- Filter Bar Status Pesanan -->
<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3 bg-white d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center flex-wrap gap-2">
            <span class="small fw-bold text-uppercase text-secondary me-1"><i class="bi bi-funnel me-1"></i>Filter Status:</span>
            <div class="btn-group btn-group-sm" role="group" id="btnGroupFilterStatus">
                <button type="button" class="btn btn-dark filter-status-btn active" data-status="">Semua</button>
                <button type="button" class="btn btn-outline-dark filter-status-btn" data-status="pending">Pending</button>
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
                    <th width="120">ID Pemesanan</th>
                    <th>Nama Pelanggan</th>
                    <th width="110">Tanggal</th>
                    <th width="130">Total</th>
                    <th width="130">Status</th>
                    <th width="120" class="text-center">Aksi</th>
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
                                        <td class="text-secondary">Midtrans ID</td>
                                        <td>: <span id="txt_midtrans_order_id" class="font-monospace small text-secondary">-</span></td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary">Gateway Sync</td>
                                        <td>: 
                                            <button type="button" class="btn btn-outline-dark btn-sm py-0 px-2" id="btnSyncGateway" style="font-size: 11px;">
                                                <i class="bi bi-arrow-repeat"></i> Sync Gateway
                                            </button>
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

                    <!-- Input Tambah Manual Pesanan -->
                    <div id="sectionTambah">
                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-dark">Tanggal Transaksi <span class="text-danger">*</span></label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control border text-dark">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold text-uppercase text-dark">Total Pembayaran (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="total" id="total" class="form-control border text-dark" placeholder="Contoh: 165000">
                            </div>
                        </div>
                    </div>

                    <!-- Status Pemenuhan Pesanan (Sekuensial) -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-dark">
                            Status Pemenuhan Order <span class="text-danger">*</span>
                        </label>
                        <select name="status" id="status" class="form-select border text-dark fw-bold" required>
                            <option value="pending">PENDING (Menunggu Pembayaran Pelanggan)</option>
                            <option value="lunas">LUNAS (Pembayaran Diterima / Terverifikasi)</option>
                            <option value="proses">PROSES (Pesanan Sedang Dikemas Toko)</option>
                            <option value="dikirim">DIKIRIM (Paket Diserahkan ke Kurir J&T Express)</option>
                            <option value="selesai">SELESAI (Paket Telah Diterima Oleh Pembeli)</option>
                            <option value="dibatalkan">DIBATALKAN (Pesanan Dibatalkan)</option>
                        </select>
                        <div class="form-text small text-secondary">
                            <i class="bi bi-info-circle me-1"></i>Urutan status: Pending &rarr; Lunas &rarr; Proses &rarr; Dikirim &rarr; Selesai.
                        </div>
                    </div>

                    <!-- Input Nomor Resi J&T Express -->
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-uppercase text-dark">
                            Nomor Resi Pengiriman (J&T Express)
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border text-dark small fw-bold">J&T</span>
                            <input type="text" name="nomor_resi" id="nomor_resi"
                                class="form-control border text-dark font-monospace" placeholder="Contoh: JD0192837492">
                        </div>
                        <div class="form-text small text-secondary">
                            Memasukkan nomor resi (minimal 6 karakter) otomatis mengubah status pesanan menjadi <strong>DIKIRIM</strong>.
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

<script>
    $(function () {
        const modalElement = document.getElementById('modalPesanan');
        const modalPesanan = new bootstrap.Modal(modalElement);

        let currentFilterStatus = '';

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        const table = $('#tablePesanan').DataTable({
            processing: true,
            responsive: true,
            ajax: "<?= base_url('admin/pesanan/getData') ?>",
            columns: [
                { data: 'no', className: 'text-center' },
                { data: 'id_pemesanan', className: 'font-monospace fw-bold' },
                { data: 'nama_pelanggan' },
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

        $('.filter-status-btn').click(function () {
            $('.filter-status-btn').removeClass('active btn-dark').addClass('btn-outline-dark');
            $(this).addClass('active btn-dark').removeClass('btn-outline-dark');
            currentFilterStatus = $(this).data('status');
            table.draw();
            let label = currentFilterStatus 
                ? 'Menampilkan Status: ' + currentFilterStatus.toUpperCase() 
                : 'Menampilkan Semua Pesanan';
            $('#filterStatusLabel').text(label);
        });

        // FUNGSI BUKA MODAL TAMBAH
        $('#btnTambah').click(function () {
            $('#formPesanan')[0].reset();
            $('#idPesanan').val('');
            $('#judulModal').text('Tambah Pesanan Baru');
            $('#errorBox').addClass('d-none').html('');
            $('#status').val('pending');
            $('#nomor_resi').val('');

            $('#sectionTambah').show();
            $('#sectionDetail').hide();
            $('#btnSimpan').text('Simpan Pesanan');

            modalPesanan.show();
        });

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
                $('#txt_midtrans_order_id').text(res.midtrans_order_id || '-');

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

                $('#status').val(res.status_raw || 'pending');
                $('#nomor_resi').val(res.nomor_resi !== '-' ? res.nomor_resi : '');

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
                                    <img src="<?= base_url('uploads/produk/') ?>${encodeURIComponent(imgFile)}" onerror="this.src='<?= base_url('assets/img/default-product.png') ?>'" style="width: 32px; height: 32px; object-fit: cover;" class="rounded border">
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

                $('#sectionTambah').hide();
                $('#sectionDetail').show();
                $('#btnSimpan').text('Simpan Perubahan Pesanan');

                $('#judulModal').text('Detail Pesanan #' + res.id_pemesanan + ' & Kelola Resi');
                modalPesanan.show();
            }, 'json');
        });

        // AC-03: Auto pilih status 'dikirim' ketika nomor resi diinput (minimal 6 karakter)
        $('#nomor_resi').on('input', function () {
            let resi = $(this).val().trim();
            let curStatus = $('#status').val();
            if (resi.length >= 6 && in_array_js(curStatus, ['pending', 'lunas', 'proses'])) {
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

            if (confirm('Hapus data pesanan ini? Seluruh detail produk dan riwayat transaksi terkait akan ikut terhapus.')) {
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
