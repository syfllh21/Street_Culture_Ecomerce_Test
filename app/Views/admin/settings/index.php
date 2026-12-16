<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">
                <h5 class="card-title mb-0">Ganti Background Website</h5>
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
                        <label class="form-label">Background Saat Ini:</label>
                        <div class="mb-2">
                            <img src="<?= base_url('uploads/bg/' . basename((string) $background)) ?>" class="img-thumbnail" width="300">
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
</div>

<?= $this->endSection() ?>
