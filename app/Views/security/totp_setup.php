<?= $this->extend($layout ?? 'admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <span class="fw-bold"><i class="bi bi-shield-lock me-2"></i> Autentikasi Dua Faktor (2FA TOTP)</span>
                <?php if (!empty($totpEnabled)): ?>
                    <span class="badge bg-success">AKTIF</span>
                <?php else: ?>
                    <span class="badge bg-warning text-dark">BELUM AKTIF</span>
                <?php endif; ?>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($totpEnabled)): ?>
                    <p class="text-muted mb-4">
                        Akun Anda sudah dilindungi 2FA TOTP. Setiap kali login, sistem akan meminta kode 6 digit dari aplikasi autentikator Anda.
                    </p>

                    <?php if (empty($enforced)): ?>
                        <hr>
                        <h6 class="fw-bold text-danger mb-3">Nonaktifkan 2FA</h6>
                        <form method="post" action="<?= base_url(($prefix ?? 'admin') . '/security/2fa/disable') ?>">
                            <?= csrf_field() ?>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Password Saat Ini</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Kode 6 Digit dari Aplikasi Autentikator</label>
                                <input type="text" name="code" class="form-control font-monospace" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required placeholder="000000">
                            </div>
                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                <i class="bi bi-shield-x me-1"></i> Nonaktifkan 2FA
                            </button>
                        </form>
                    <?php else: ?>
                        <div class="alert alert-info mb-0 small">
                            Kebijakan produksi mewajibkan 2FA tetap aktif untuk seluruh akun Admin &amp; Owner.
                        </div>
                    <?php endif; ?>
                <?php else: ?>
                    <p class="text-muted">
                        Tambahkan kunci berikut ke aplikasi <strong>Google Authenticator</strong>, <strong>Authy</strong>, atau <strong>1Password</strong> (tipe Time-based / TOTP, 6 digit, 30 detik), lalu masukkan kode 6 digit yang muncul untuk mengaktifkan 2FA.
                    </p>

                    <div class="p-3 bg-light border rounded mb-3">
                        <div class="small text-uppercase text-muted fw-semibold mb-1">Kunci Rahasia (Manual Entry / Base32)</div>
                        <code class="fs-5 user-select-all text-dark"><?= esc($pendingSecret ?? '') ?></code>
                    </div>

                    <div class="mb-4">
                        <label class="form-label small text-muted">URI otpauth (opsional untuk impor manual):</label>
                        <input type="text" class="form-control form-control-sm font-monospace" readonly value="<?= esc($otpAuthUri ?? '', 'attr') ?>">
                    </div>

                    <form method="post" action="<?= base_url(($prefix ?? 'admin') . '/security/2fa/enable') ?>">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label for="totpCode" class="form-label fw-semibold">Konfirmasi Kode 6 Digit</label>
                            <input type="text" id="totpCode" name="code" class="form-control font-monospace" maxlength="6" inputmode="numeric" pattern="[0-9]{6}" required placeholder="Masukkan 6 digit dari aplikasi autentikator">
                        </div>
                        <button type="submit" class="btn btn-dark">
                            <i class="bi bi-shield-check me-1"></i> Aktifkan 2FA Sekarang
                        </button>
                    </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

