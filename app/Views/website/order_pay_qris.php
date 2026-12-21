<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<?php
    $status       = strtolower((string) ($pesanan['status'] ?? 'pending'));
    $orderCode    = '#ORD-' . str_pad((string) ($pesanan['id'] ?? 0), 4, '0', STR_PAD_LEFT);
    $totalNominal = (int) ($pesanan['total'] ?? 0);
    $catatanTolak = trim((string) ($pesanan['catatan_verifikasi'] ?? ''));

    $statusBadgeClass = 'border-dark text-dark bg-light';
    $statusLabel      = 'BELUM DIBAYAR (PENDING)';
    if ($status === 'menunggu_verifikasi') {
        $statusBadgeClass = 'border-warning text-dark bg-warning bg-opacity-25';
        $statusLabel      = 'MENUNGGU VERIFIKASI ADMIN';
    } elseif ($status === 'ditolak') {
        $statusBadgeClass = 'border-danger text-danger bg-danger bg-opacity-10';
        $statusLabel      = 'BUKTI PEMBAYARAN DITOLAK';
    }
?>

<style>
    .sc-qris-wrap {
        max-width: 960px;
        margin: 64px auto 110px;
        padding: 0 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #171717;
    }

    .sc-qris-card {
        border: 1px solid #e5e5e5;
        background: #ffffff;
        padding: 32px;
    }

    .sc-qris-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        color: #737373;
    }

    .sc-qris-amount {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 28px;
        font-weight: 900;
        letter-spacing: -0.02em;
        color: #000000;
    }

    .sc-qris-box {
        border: 1px solid #d4d4d4;
        background: #fafafa;
        padding: 20px;
        text-align: center;
    }

    .sc-qris-img {
        max-width: 280px;
        width: 100%;
        height: auto;
        border: 1px solid #e5e5e5;
        background: #ffffff;
        cursor: zoom-in;
    }

    .sc-btn-solid {
        background: #000000;
        color: #ffffff;
        border: 2px solid #000000;
        border-radius: 0;
        padding: 13px 22px;
        font-size: 12px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sc-btn-solid:hover {
        background: #ffffff;
        color: #000000;
    }

    .sc-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #ffffff;
        color: #111111;
        border: 1px solid #111111;
        border-radius: 0;
        padding: 9px 14px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .sc-btn-outline:hover {
        background: #000000;
        color: #ffffff;
    }

    .sc-upload-drop {
        border: 1.5px dashed #a3a3a3;
        background: #fafafa;
        padding: 20px;
        transition: border-color 0.2s ease;
    }

    .sc-upload-drop:hover {
        border-color: #000000;
    }

    .sc-proof-thumb {
        max-height: 280px;
        max-width: 100%;
        object-fit: contain;
        border: 1px solid #d4d4d4;
        background: #ffffff;
        cursor: zoom-in;
    }

    .sc-step-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .sc-step-list li {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        font-size: 12.5px;
        color: #404040;
        margin-bottom: 10px;
        line-height: 1.5;
    }

    .sc-step-num {
        width: 20px;
        height: 20px;
        background: #000000;
        color: #ffffff;
        font-size: 10px;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        margin-top: 1px;
    }

    @media (max-width: 768px) {
        .sc-qris-wrap {
            margin: 36px auto 80px;
        }
        .sc-qris-card {
            padding: 20px;
        }
        .sc-qris-amount {
            font-size: 22px;
        }
    }
</style>

<div class="sc-qris-wrap">
    <!-- Header Ringkasan Pembayaran -->
    <div class="sc-qris-card mb-4">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 pb-3 border-bottom">
            <div>
                <div class="sc-qris-label mb-1">Pembayaran QRIS DANA &mdash; Street Culture</div>
                <h1 class="h4 fw-bold text-uppercase mb-1" style="letter-spacing: 0.04em;">
                    Pesanan <?= esc($orderCode) ?>
                </h1>
                <div class="small text-muted">
                    Tanggal Pesanan: <?= esc(date('d M Y', strtotime((string) ($pesanan['tanggal'] ?? 'now')))) ?>
                    &middot; Metode: <strong class="text-dark">QRIS (QRIS DANA)</strong>
                </div>
            </div>
            <div class="text-md-end">
                <span class="d-inline-block px-3 py-1 border fw-bold text-uppercase <?= esc($statusBadgeClass, 'attr') ?>" style="font-size: 10.5px; letter-spacing: 0.08em;">
                    <?= esc($statusLabel) ?>
                </span>
            </div>
        </div>

        <div class="row align-items-center pt-3 g-3">
            <div class="col-md-6">
                <div class="sc-qris-label mb-1">Total yang Harus Dibayar (Nominal Persis)</div>
                <div class="sc-qris-amount">Rp <?= number_format($totalNominal, 0, ',', '.') ?></div>
            </div>
            <div class="col-md-6 text-md-end">
                <div class="small text-muted">Penerima: <strong class="text-dark"><?= esc($pesanan['nama_pelanggan'] ?? '-') ?></strong></div>
                <div class="small text-muted"><?= esc($pesanan['kota'] ?? '-') ?> &middot; <?= esc($pesanan['nomor_telepon'] ?? '-') ?></div>
            </div>
        </div>
    </div>

    <!-- Flash Alerts -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success rounded-0 border border-success small py-3 px-4 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i><?= esc(session()->getFlashdata('success')) ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger rounded-0 border border-danger small py-3 px-4 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i><?= esc(session()->getFlashdata('error')) ?>
        </div>
    <?php endif; ?>

    <!-- Alert Jika Bukti Ditolak Admin -->
    <?php if ($status === 'ditolak'): ?>
        <div class="alert alert-danger rounded-0 border-2 border-danger p-4 mb-4" role="alert">
            <div class="fw-bold text-uppercase mb-1" style="font-size: 12px; letter-spacing: 0.06em;">
                <i class="bi bi-x-octagon-fill me-2"></i>Bukti Pembayaran Ditolak oleh Admin
            </div>
            <p class="mb-2 small">
                <strong>Catatan Verifikasi Admin:</strong>
                <?= esc($catatanTolak !== '' ? $catatanTolak : 'Bukti transfer tidak sesuai atau tidak terbaca dengan jelas.') ?>
            </p>
            <div class="small text-dark">
                Silakan periksa kembali pembayaran Anda dan unggah ulang bukti transfer yang jelas melalui formulir di bawah ini.
            </div>
        </div>
    <?php endif; ?>

    <?php if ($status === 'menunggu_verifikasi'): ?>
        <!-- Tampilan Saat Status Menunggu Verifikasi -->
        <div class="sc-qris-card mb-4">
            <div class="alert alert-warning rounded-0 border border-warning text-dark p-4 mb-4">
                <div class="fw-bold text-uppercase mb-1" style="font-size: 12px; letter-spacing: 0.06em;">
                    <i class="bi bi-hourglass-split me-2"></i>Bukti Pembayaran Sedang Diverifikasi oleh Admin
                </div>
                <p class="mb-0 small">
                    Terima kasih! Bukti pembayaran QRIS DANA Anda telah kami terima. Admin Street Culture akan memeriksa transfer Anda dan mengonfirmasi status pesanan menjadi <strong>Lunas</strong> segera.
                </p>
            </div>

            <div class="row g-4 align-items-start">
                <div class="col-md-6 text-center">
                    <div class="sc-qris-label mb-2 text-start">Preview Bukti yang Anda Unggah</div>
                    <div class="sc-qris-box">
                        <?php if (!empty($hasBukti) && !empty($buktiUrl)): ?>
                            <img src="<?= esc($buktiUrl, 'attr') ?>"
                                 alt="Bukti Pembayaran <?= esc($orderCode, 'attr') ?>"
                                 class="sc-proof-thumb mb-3"
                                 id="uploadedProofThumb">
                            <div>
                                <button type="button" class="sc-btn-outline" id="btnZoomProof">
                                    <i class="bi bi-zoom-in"></i> Perbesar Bukti
                                </button>
                            </div>
                        <?php else: ?>
                            <p class="small text-muted mb-0">File bukti pembayaran tersimpan di server.</p>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="sc-qris-label mb-2">Rincian Item Pesanan</div>
                    <div class="border p-3 bg-light">
                        <?php if (!empty($items)): ?>
                            <?php foreach ($items as $it): ?>
                                <div class="d-flex justify-content-between align-items-start py-2 border-bottom small">
                                    <div class="pe-2">
                                        <div class="fw-bold text-uppercase"><?= esc($it['produk_name'] ?? 'Produk') ?></div>
                                        <div class="text-muted" style="font-size: 11px;">
                                            Qty: <?= (int) ($it['qty'] ?? 1) ?> &middot; Ukuran: <?= esc($it['size'] ?? 'ALL SIZE') ?>
                                        </div>
                                    </div>
                                    <div class="fw-bold font-monospace text-nowrap">
                                        Rp <?= number_format((int) ($it['harga'] ?? 0) * (int) ($it['qty'] ?? 1), 0, ',', '.') ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                        <div class="d-flex justify-content-between pt-2 fw-bold">
                            <span>Total</span>
                            <span class="font-monospace">Rp <?= number_format($totalNominal, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <div class="mt-4 d-grid gap-2">
                        <a href="<?= base_url('dashboard/riwayat#tab=riwayat') ?>" class="sc-btn-outline text-center py-3">
                            &larr; Kembali ke Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- Tampilan Scan QRIS & Form Unggah / Unggah Ulang Bukti -->
        <div class="row g-4">
            <!-- Kolom Kiri: Kode QRIS DANA Toko & Panduan -->
            <div class="col-lg-6">
                <div class="sc-qris-card h-100">
                    <div class="sc-qris-label mb-2">Langkah 1 &mdash; Pindai Kode QRIS Toko</div>
                    <h2 class="h6 fw-bold text-uppercase mb-3" style="letter-spacing: 0.05em;">
                        QRIS DANA Official Street Culture
                    </h2>

                    <div class="sc-qris-box mb-3">
                        <img src="<?= esc($qrisImageUrl, 'attr') ?>"
                             alt="Kode QRIS DANA Street Culture"
                             class="sc-qris-img mb-3"
                             id="storeQrisImg">
                        <div class="d-flex flex-wrap justify-content-center gap-2">
                            <button type="button" class="sc-btn-outline" id="btnZoomQris">
                                <i class="bi bi-arrows-fullscreen"></i> Perbesar QRIS
                            </button>
                            <a href="<?= esc($qrisImageUrl, 'attr') ?>"
                               download="QRIS-DANA-Street-Culture.jpg"
                               class="sc-btn-outline">
                                <i class="bi bi-download"></i> Unduh QRIS
                            </a>
                        </div>
                    </div>

                    <div class="mt-3 pt-3 border-top">
                        <div class="sc-qris-label mb-2">Panduan Pembayaran QRIS DANA</div>
                        <ul class="sc-step-list">
                            <li>
                                <span class="sc-step-num">1</span>
                                <span>Buka aplikasi <strong>DANA</strong>, GoPay, OVO, ShopeePay, atau Mobile Banking yang mendukung <strong>QRIS</strong>.</span>
                            </li>
                            <li>
                                <span class="sc-step-num">2</span>
                                <span>Pilih menu <strong>Pindai / Scan QRIS</strong> lalu arahkan kamera ke kode QRIS di atas (atau unggah gambar QRIS yang telah diunduh).</span>
                            </li>
                            <li>
                                <span class="sc-step-num">3</span>
                                <span>Masukkan nominal transfer persis sebesar <strong>Rp <?= number_format($totalNominal, 0, ',', '.') ?></strong> lalu selesaikan pembayaran.</span>
                            </li>
                            <li>
                                <span class="sc-step-num">4</span>
                                <span>Simpan screenshot bukti transfer berhasil dan unggah melalui formulir di samping agar segera diverifikasi Admin.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Form Unggah Bukti Pembayaran -->
            <div class="col-lg-6">
                <div class="sc-qris-card h-100 d-flex flex-column justify-content-between">
                    <div>
                        <div class="sc-qris-label mb-2">Langkah 2 &mdash; Konfirmasi Transfer</div>
                        <h2 class="h6 fw-bold text-uppercase mb-3" style="letter-spacing: 0.05em;">
                            <?= $status === 'ditolak' ? 'Unggah Ulang Bukti Pembayaran' : 'Unggah Bukti Pembayaran' ?>
                        </h2>

                        <form action="<?= base_url('dashboard/bayar/' . (int) $pesanan['id'] . '/upload-bukti') ?>"
                              method="POST"
                              enctype="multipart/form-data"
                              id="formUploadBuktiQris">
                            <?= csrf_field() ?>

                            <div class="sc-upload-drop mb-3">
                                <label for="inputBuktiQris" class="form-label fw-bold text-uppercase small mb-2 d-block" style="letter-spacing: 0.06em;">
                                    Pilih Foto / Screenshot Bukti Transfer <span class="text-danger">*</span>
                                </label>
                                <input type="file"
                                       class="form-control rounded-0"
                                       id="inputBuktiQris"
                                       name="bukti_pembayaran"
                                       accept="image/jpeg,image/png,image/webp"
                                       required>
                                <div class="form-text mt-2" style="font-size: 11px;">
                                    Format yang diizinkan: <strong>JPG, JPEG, PNG, atau WEBP</strong>. Ukuran maksimal <strong>2 MB</strong>. Pastikan nominal dan status transfer berhasil terlihat jelas.
                                </div>

                                <div id="clientUploadError" class="alert alert-danger rounded-0 small py-2 px-3 mt-2 mb-0 d-none"></div>

                                <div id="previewBuktiWrap" class="mt-3 text-center d-none">
                                    <div class="sc-qris-label mb-2 text-start">Preview Gambar Sebelum Dikirim:</div>
                                    <img id="previewBuktiImg" src="" alt="Preview bukti pembayaran" class="sc-proof-thumb">
                                </div>
                            </div>

                            <button type="submit" id="btnSubmitBukti" class="sc-btn-solid">
                                <i class="bi bi-cloud-arrow-up-fill me-2"></i>
                                <?= $status === 'ditolak' ? 'KIRIM ULANG BUKTI PEMBAYARAN' : 'KIRIM BUKTI PEMBAYARAN' ?>
                            </button>
                        </form>

                        <?php if ($status === 'ditolak' && !empty($hasBukti) && !empty($buktiUrl)): ?>
                            <div class="mt-4 pt-3 border-top">
                                <div class="sc-qris-label mb-2">Bukti Sebelumnya (Ditolak):</div>
                                <div class="d-flex align-items-center gap-3 p-2 border bg-light">
                                    <img src="<?= esc($buktiUrl, 'attr') ?>" alt="Bukti sebelumnya" style="width: 64px; height: 64px; object-fit: cover; border: 1px solid #d4d4d4;">
                                    <div class="small text-muted">
                                        Akan otomatis diganti saat Anda mengirimkan bukti pembayaran baru di atas.
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <!-- Ringkasan Produk Singkat -->
                        <?php if (!empty($items)): ?>
                            <div class="mt-4 pt-3 border-top">
                                <div class="sc-qris-label mb-2">Ringkasan Item Pesanan</div>
                                <?php foreach ($items as $it): ?>
                                    <div class="d-flex justify-content-between py-1 small">
                                        <span class="text-truncate pe-2">
                                            <?= esc($it['produk_name'] ?? 'Produk') ?>
                                            <span class="text-muted">(x<?= (int) ($it['qty'] ?? 1) ?>)</span>
                                        </span>
                                        <span class="font-monospace fw-semibold text-nowrap">
                                            Rp <?= number_format((int) ($it['harga'] ?? 0) * (int) ($it['qty'] ?? 1), 0, ',', '.') ?>
                                        </span>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 pt-3 border-top text-center">
                        <a href="<?= base_url('dashboard/riwayat#tab=riwayat') ?>" class="text-muted text-decoration-none small">
                            &larr; Kembali ke Riwayat Pesanan
                        </a>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Perbesar QRIS / Bukti -->
<div class="modal fade" id="modalZoomImageQris" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content rounded-0 border-0">
            <div class="modal-header border-bottom py-2 px-3">
                <h6 class="modal-title fw-bold text-uppercase small" id="modalZoomTitle" style="letter-spacing: 0.08em;">Preview Gambar</h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body text-center bg-light p-3">
                <img id="modalZoomTarget" src="" alt="Preview" style="max-width: 100%; max-height: 75vh; object-fit: contain;">
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const fileInput = document.getElementById('inputBuktiQris');
    const previewWrap = document.getElementById('previewBuktiWrap');
    const previewImg = document.getElementById('previewBuktiImg');
    const clientErr = document.getElementById('clientUploadError');
    const uploadForm = document.getElementById('formUploadBuktiQris');
    const submitBtn = document.getElementById('btnSubmitBukti');

    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    const maxBytes = 2 * 1024 * 1024;

    if (fileInput) {
        fileInput.addEventListener('change', function () {
            if (clientErr) {
                clientErr.classList.add('d-none');
                clientErr.textContent = '';
            }
            const file = fileInput.files && fileInput.files[0];
            if (!file) {
                if (previewWrap) previewWrap.classList.add('d-none');
                return;
            }

            if (allowedTypes.indexOf(file.type) === -1) {
                if (clientErr) {
                    clientErr.textContent = 'Format file tidak didukung. Gunakan gambar JPG, JPEG, PNG, atau WEBP.';
                    clientErr.classList.remove('d-none');
                }
                fileInput.value = '';
                if (previewWrap) previewWrap.classList.add('d-none');
                return;
            }

            if (file.size > maxBytes) {
                if (clientErr) {
                    clientErr.textContent = 'Ukuran gambar melebihi batas maksimal 2 MB.';
                    clientErr.classList.remove('d-none');
                }
                fileInput.value = '';
                if (previewWrap) previewWrap.classList.add('d-none');
                return;
            }

            const reader = new FileReader();
            reader.onload = function (ev) {
                if (previewImg && previewWrap) {
                    previewImg.src = ev.target.result;
                    previewWrap.classList.remove('d-none');
                }
            };
            reader.readAsDataURL(file);
        });
    }

    if (uploadForm && submitBtn) {
        uploadForm.addEventListener('submit', function () {
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status"></span> MENGUNGGAH BUKTI...';
        });
    }

    // Modal perbesar gambar (QRIS toko & preview bukti)
    const zoomModalEl = document.getElementById('modalZoomImageQris');
    const zoomTitle = document.getElementById('modalZoomTitle');
    const zoomImg = document.getElementById('modalZoomTarget');

    function openZoom(src, title) {
        if (!zoomModalEl || !zoomImg || !src) return;
        zoomImg.src = src;
        if (zoomTitle) zoomTitle.textContent = title || 'Preview Gambar';
        if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
            bootstrap.Modal.getOrCreateInstance(zoomModalEl).show();
        } else {
            window.open(src, '_blank', 'noopener');
        }
    }

    const qrisImg = document.getElementById('storeQrisImg');
    const btnZoomQris = document.getElementById('btnZoomQris');
    if (qrisImg) {
        qrisImg.addEventListener('click', function () {
            openZoom(qrisImg.src, 'Kode QRIS DANA Street Culture');
        });
    }
    if (btnZoomQris && qrisImg) {
        btnZoomQris.addEventListener('click', function () {
            openZoom(qrisImg.src, 'Kode QRIS DANA Street Culture');
        });
    }

    const uploadedProofThumb = document.getElementById('uploadedProofThumb');
    const btnZoomProof = document.getElementById('btnZoomProof');
    if (uploadedProofThumb) {
        uploadedProofThumb.addEventListener('click', function () {
            openZoom(uploadedProofThumb.src, 'Bukti Pembayaran <?= esc($orderCode, 'js') ?>');
        });
    }
    if (btnZoomProof && uploadedProofThumb) {
        btnZoomProof.addEventListener('click', function () {
            openZoom(uploadedProofThumb.src, 'Bukti Pembayaran <?= esc($orderCode, 'js') ?>');
        });
    }
});
</script>

<?= $this->endSection() ?>

