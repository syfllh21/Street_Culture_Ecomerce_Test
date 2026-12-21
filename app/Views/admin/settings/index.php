<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row g-4">
    <!-- Kartu 1: Ganti Background Website -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0"><i class="bi bi-image me-2"></i>Ganti Background Website</h5>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= esc(session()->getFlashdata('success')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <?= esc(session()->getFlashdata('error')) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/settings/updateBackground') ?>" method="POST"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Background Saat Ini:</label>
                        <div class="mb-2">
                            <img src="<?= base_url('uploads/bg/' . basename((string) $background)) ?>" class="img-thumbnail" width="300" alt="Background Website Saat Ini">
                        </div>
                        <input type="file" name="bg_image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                        <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 4MB).</small>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Kartu 2: Ganti Gambar QRIS DANA -->
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0"><i class="bi bi-qr-code-scan me-2"></i>Ganti Gambar QRIS DANA</h5>
                <span class="badge <?= !empty($hasCustomQris) ? 'bg-success' : 'bg-secondary' ?>">
                    <?= !empty($hasCustomQris) ? 'QRIS Kustom' : 'QRIS Default' ?>
                </span>
            </div>
            <div class="card-body">
                <?php if (session()->getFlashdata('success_qris')): ?>
                    <div class="alert alert-success">
                        <?= esc(session()->getFlashdata('success_qris')) ?>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error_qris')): ?>
                    <div class="alert alert-danger">
                        <?= esc(session()->getFlashdata('error_qris')) ?>
                    </div>
                <?php endif; ?>

                <form action="<?= base_url('admin/settings/updateQris') ?>" method="POST"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Gambar QRIS DANA Saat Ini:</label>
                        <div class="mb-2 text-center p-2 border bg-light rounded">
                            <img src="<?= esc($qrisImageUrl ?? base_url('assets/img/qris-dana-default.jpg'), 'attr') ?>"
                                 class="img-thumbnail bg-white"
                                 style="max-height: 260px; object-fit: contain;"
                                 alt="QRIS DANA Toko Street Culture">
                        </div>
                        <input type="file" name="qris_image" class="form-control" accept="image/jpeg,image/png,image/webp" required>
                        <small class="text-muted">Format JPG, JPEG, PNG, atau WEBP (maks. 4MB). Gambar ini tampil ke pelanggan saat memilih pembayaran QRIS (QRIS DANA).</small>
                    </div>
                    <button type="submit" class="btn btn-dark">
                        <i class="bi bi-save"></i> Simpan QRIS
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
