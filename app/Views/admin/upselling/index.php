<?= $this->extend('admin/layouts/main') ?>
<?= $this->section('content') ?>

<div class="row mb-3 align-items-center">
    <div class="col-md-6">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/produk') ?>" class="text-decoration-none text-muted">Produk</a></li>
                <li class="breadcrumb-item active text-dark fw-bold" aria-current="page">Kelola Upselling</li>
            </ol>
        </nav>
    </div>
    <div class="col-md-6 text-end">
        <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-dark rounded-0 px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Produk
        </a>
    </div>
</div>

<?php if (session()->getFlashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-0 shadow-sm border-0" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i> <?= esc(session()->getFlashdata('success')) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-0 shadow-sm border-0" role="alert">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i> Mohon periksa kembali input:</div>
        <ul class="mb-0 ps-3">
            <?php foreach (session()->getFlashdata('errors') as $err): ?>
                <li><?= esc($err) ?></li>
            <?php endforeach; ?>
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<form action="<?= base_url('admin/upselling/save') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="row g-4">
        <!-- Kolom Kiri: Form Parameter Kontrol Algoritma -->
        <div class="col-lg-7">
            <!-- CARD 1: PARAMETER HARGA -->
            <div class="card shadow-sm border-0 rounded-0 mb-4">
                <div class="card-header bg-dark text-white rounded-0 py-3">
                    <h6 class="mb-0 text-uppercase fw-bold" style="letter-spacing: 0.5px;">
                        <i class="bi bi-percent me-2 text-warning"></i>Persentase Kenaikan Maksimal (%)
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-3">
                        Menentukan persentase batas maksimal kenaikan harga produk yang direkomendasikan dibanding harga produk dasar yang baru dibeli pelanggan (misal: 30% berarti harga produk rekomendasi maksimal = harga dasar + 30%).
                    </p>
                    <div class="mb-3">
                        <label class="form-label fw-bold small text-uppercase">Persentase Kenaikan Maksimal (%)</label>
                        <div class="input-group" style="max-width: 260px;">
                            <input type="number" name="persentase_kenaikan" id="persentase_kenaikan" 
                                   class="form-control rounded-0 font-monospace fs-5 fw-bold" 
                                   value="<?= esc(old('persentase_kenaikan', $settings['persentase_kenaikan'] ?? 30)) ?>" 
                                   min="0" max="500" required>
                            <span class="input-group-text bg-light fw-bold rounded-0">%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CARD 2: PARAMETER TINGKATAN BAHAN -->
            <div class="card shadow-sm border-0 rounded-0 mb-4">
                <div class="card-header bg-dark text-white rounded-0 py-3">
                    <h6 class="mb-0 text-uppercase fw-bold" style="letter-spacing: 0.5px;">
                        <i class="bi bi-layers me-2 text-info"></i>Tingkatan Bahan (Upgrade Path)
                    </h6>
                </div>
                <div class="card-body p-4">
                    <p class="text-muted small mb-3">
                        Tentukan target kualitas bahan produk yang ditawarkan untuk setiap tingkatan bahan yang dibeli oleh pelanggan.
                    </p>

                    <div class="table-responsive">
                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th width="35%" class="text-uppercase small fw-bold">Bahan Pesanan Pelanggan</th>
                                    <th width="10%" class="text-center"><i class="bi bi-arrow-right"></i></th>
                                    <th width="55%" class="text-uppercase small fw-bold">Target Bahan Rekomendasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- TIPIS -->
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">Tipis</div>
                                        <div class="text-muted" style="font-size: 11px;">Katun ringan / Standar</div>
                                    </td>
                                    <td class="text-center text-muted fw-bold">&rarr;</td>
                                    <td>
                                        <select name="upgrade_tipis" id="upgrade_tipis" class="form-select rounded-0 fw-semibold">
                                            <option value="Tipis" <?= (old('upgrade_tipis', $settings['upgrade_tipis'] ?? '') === 'Tipis') ? 'selected' : '' ?>>Tipis</option>
                                            <option value="Sedang" <?= (old('upgrade_tipis', $settings['upgrade_tipis'] ?? 'Sedang') === 'Sedang') ? 'selected' : '' ?>>Sedang (Rekomendasi)</option>
                                            <option value="Tebal" <?= (old('upgrade_tipis', $settings['upgrade_tipis'] ?? '') === 'Tebal') ? 'selected' : '' ?>>Tebal</option>
                                            <option value="Eksklusif" <?= (old('upgrade_tipis', $settings['upgrade_tipis'] ?? '') === 'Eksklusif') ? 'selected' : '' ?>>Eksklusif</option>
                                        </select>
                                    </td>
                                </tr>

                                <!-- SEDANG -->
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">Sedang</div>
                                        <div class="text-muted" style="font-size: 11px;">Combed 24s/30s / Fleece sedang</div>
                                    </td>
                                    <td class="text-center text-muted fw-bold">&rarr;</td>
                                    <td>
                                        <select name="upgrade_sedang" id="upgrade_sedang" class="form-select rounded-0 fw-semibold">
                                            <option value="Tipis" <?= (old('upgrade_sedang', $settings['upgrade_sedang'] ?? '') === 'Tipis') ? 'selected' : '' ?>>Tipis</option>
                                            <option value="Sedang" <?= (old('upgrade_sedang', $settings['upgrade_sedang'] ?? '') === 'Sedang') ? 'selected' : '' ?>>Sedang</option>
                                            <option value="Tebal" <?= (old('upgrade_sedang', $settings['upgrade_sedang'] ?? 'Tebal') === 'Tebal') ? 'selected' : '' ?>>Tebal (Rekomendasi)</option>
                                            <option value="Eksklusif" <?= (old('upgrade_sedang', $settings['upgrade_sedang'] ?? '') === 'Eksklusif') ? 'selected' : '' ?>>Eksklusif</option>
                                        </select>
                                    </td>
                                </tr>

                                <!-- TEBAL -->
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">Tebal</div>
                                        <div class="text-muted" style="font-size: 11px;">Heavyweight 16s/18s / Denim 13.5 oz</div>
                                    </td>
                                    <td class="text-center text-muted fw-bold">&rarr;</td>
                                    <td>
                                        <select name="upgrade_tebal" id="upgrade_tebal" class="form-select rounded-0 fw-semibold">
                                            <option value="Tipis" <?= (old('upgrade_tebal', $settings['upgrade_tebal'] ?? '') === 'Tipis') ? 'selected' : '' ?>>Tipis</option>
                                            <option value="Sedang" <?= (old('upgrade_tebal', $settings['upgrade_tebal'] ?? '') === 'Sedang') ? 'selected' : '' ?>>Sedang</option>
                                            <option value="Tebal" <?= (old('upgrade_tebal', $settings['upgrade_tebal'] ?? '') === 'Tebal') ? 'selected' : '' ?>>Tebal</option>
                                            <option value="Eksklusif" <?= (old('upgrade_tebal', $settings['upgrade_tebal'] ?? 'Eksklusif') === 'Eksklusif') ? 'selected' : '' ?>>Eksklusif (Tingkat Tertinggi)</option>
                                        </select>
                                    </td>
                                </tr>

                                <!-- EKSKLUSIF -->
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">Eksklusif</div>
                                        <div class="text-muted" style="font-size: 11px;">Ultra Heavy Denim / Hardware YKK Custom</div>
                                    </td>
                                    <td class="text-center text-muted fw-bold">&rarr;</td>
                                    <td>
                                        <select name="upgrade_eksklusif" id="upgrade_eksklusif" class="form-select rounded-0 fw-semibold">
                                            <option value="Eksklusif" <?= (old('upgrade_eksklusif', $settings['upgrade_eksklusif'] ?? 'Eksklusif') === 'Eksklusif') ? 'selected' : '' ?>>Eksklusif (Tetap Eksklusif)</option>
                                            <option value="Tebal" <?= (old('upgrade_eksklusif', $settings['upgrade_eksklusif'] ?? '') === 'Tebal') ? 'selected' : '' ?>>Tebal</option>
                                        </select>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- TOMBOL SIMPAN -->
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dark rounded-0 px-4 py-2 fw-bold text-uppercase" style="letter-spacing: 0.5px;">
                    <i class="bi bi-save me-1"></i> Simpan Pengaturan
                </button>
                <a href="<?= base_url('admin/produk') ?>" class="btn btn-outline-secondary rounded-0 px-3 py-2">
                    Batal
                </a>
            </div>
        </div>

        <!-- Kolom Kanan: Panduan & Live Preview Algoritma -->
        <div class="col-lg-5">
            <div class="card shadow-sm border-0 rounded-0 bg-white">
                <div class="card-header bg-light border-bottom rounded-0 py-3">
                    <h6 class="mb-0 text-uppercase fw-bold text-dark" style="letter-spacing: 0.5px;">
                        <i class="bi bi-cpu me-2"></i> Simulasi Logika Algoritma
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-secondary rounded-0 small mb-3">
                        <strong>Prinsip Otomatis:</strong> Admin tidak perlu memilih relasi produk satu per satu. Sistem query otomatis mencari kandidat produk berdasarkan status pesanan pelanggan yang telah selesai.
                    </div>

                    <div class="border rounded-0 p-3 bg-light mb-3">
                        <div class="fw-bold small text-uppercase text-secondary mb-2">Simulasi Interaktif:</div>
                        <div class="mb-2">
                            <span class="text-muted small">Jika Pelanggan Membeli:</span>
                            <div class="fw-bold text-dark">Kaos Bahan "Tipis" · Rp 100.000</div>
                        </div>
                        <div class="border-top pt-2">
                            <span class="text-muted small">Maka Sistem Merekomendasikan:</span>
                            <div class="fw-bold text-success" id="simulasiOutput">
                                Bahan "<span id="simBahan">Sedang</span>" · Maksimal Rp <span id="simHarga">130.000</span>
                            </div>
                            <div class="text-muted" style="font-size: 11px; margin-top: 3px;">
                                Rentang: &gt; Rp 100.000 s/d &le; Rp <span id="simHargaRentang">130.000</span>
                            </div>
                        </div>
                    </div>

                    <div class="border-top pt-3">
                        <div class="fw-bold small text-uppercase text-dark mb-2">Lokasi Penawaran:</div>
                        <ul class="text-muted small ps-3 mb-0">
                            <li><strong>Rincian Pesanan:</strong> Saat pelanggan mengklik "Rincian Pesanan" di tab Riwayat Pembelian (pesanan status 'Selesai').</li>
                            <li><strong>Pesanan Selesai:</strong> Langsung di layar sukses transaksi setelah pesanan selesai.</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>

<script>
    // Live simulator kalkulasi harga & target bahan di preview box
    function updateSimulation() {
        const persentase = parseFloat($('#persentase_kenaikan').val()) || 0;
        const targetBahan = $('#upgrade_tipis').val() || 'Sedang';
        const baseHarga = 100000;
        const targetHarga = Math.round(baseHarga + (baseHarga * (persentase / 100)));

        $('#simBahan').text(targetBahan);
        $('#simHarga').text(targetHarga.toLocaleString('id-ID'));
        $('#simHargaRentang').text(targetHarga.toLocaleString('id-ID'));
    }

    $('#persentase_kenaikan, #upgrade_tipis').on('input change', updateSimulation);
    updateSimulation();
</script>

<?= $this->endSection() ?>

