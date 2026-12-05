<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .resi-wrapper {
        max-width: 600px;
        margin: 120px auto 60px;
        padding: 0 20px;
        font-family: 'Inter', sans-serif;
        text-align: center;
    }

    .resi-header {
        font-size: 22px;
        font-weight: 700;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .order-card {
        background-color: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #f0f0f0;
        position: relative;
        overflow: hidden;
    }

    /* Style untuk Gambar Produk */
    .product-preview {
        width: 140px;
        height: 140px;
        margin: 0 auto 20px;
        background: #fff;
        border-radius: 15px;
        overflow: hidden;
        border: 1px solid #eee;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .product-preview img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .product-preview img:hover {
        transform: scale(1.1);
    }

    .order-id-label {
        font-size: 11px;
        color: #aaa;
        font-weight: 700;
        text-transform: uppercase;
        display: block;
        letter-spacing: 1px;
    }

    .order-id-value {
        font-size: 18px;
        font-weight: 800;
        display: block;
        margin-bottom: 5px;
        color: #000;
    }

    .product-name-display {
        font-size: 15px;
        font-weight: 600;
        color: #555;
        margin-bottom: 20px;
        display: block;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        text-align: left;
        margin-top: 20px;
        padding: 20px 0;
        border-top: 1px solid #f4f4f4;
    }

    .info-item label {
        display: block;
        font-size: 10px;
        font-weight: 800;
        color: #bbb;
        text-transform: uppercase;
        margin-bottom: 4px;
    }

    .info-item span {
        font-size: 14px;
        font-weight: 600;
        color: #333;
    }

    .total-section {
        margin-top: 10px;
        padding-top: 20px;
        border-top: 2px dashed #eee;
    }

    .total-label {
        font-weight: 700;
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
        display: block;
    }

    .total-price {
        font-size: 26px;
        font-weight: 900;
        color: #000;
    }

    .resi-section {
        margin-top: 40px;
        padding: 35px 20px;
        background: #000;
        border-radius: 15px;
        color: #fff;
    }

    .resi-label {
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 12px;
        display: block;
        text-transform: uppercase;
        color: #888;
        letter-spacing: 2px;
    }

    .resi-number {
        font-size: 32px;
        font-weight: 900;
        letter-spacing: 3px;
        margin-bottom: 20px;
        display: block;
        color: #fff;
    }

    .btn-track {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #fff;
        color: #000 !important;
        padding: 12px 28px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 800;
        transition: 0.3s;
        border: none;
    }

    .btn-track:hover {
        background: #e0e0e0;
        transform: translateY(-3px);
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
    }

    @media (max-width: 480px) {
        .resi-number {
            font-size: 24px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .product-preview {
            width: 120px;
            height: 120px;
        }
    }
</style>

<div class="resi-wrapper">
    <h2 class="resi-header">Pelacakan Pesanan</h2>

    <div class="order-card">
        <div class="product-preview">
            <?php
            // Casting & Logika Deteksi Folder (Produk vs Bundle)
            $gambar_name = (string) ($pesanan['gambar'] ?? '');

            $path_produk = FCPATH . 'uploads/produk/' . $gambar_name;
            $path_bundle = FCPATH . 'uploads/bundle/' . $gambar_name;

            if (!empty($gambar_name) && file_exists($path_produk)) {
                $img_url = base_url('uploads/produk/' . $gambar_name);
            } elseif (!empty($gambar_name) && file_exists($path_bundle)) {
                $img_url = base_url('uploads/bundle/' . $gambar_name);
            } else {
                $img_url = base_url('assets/img/default-product.png');
            }
            ?>
            <img src="<?= $img_url ?>" alt="<?= esc((string) ($pesanan['produk_name'] ?? 'Produk')) ?>"
                onerror="this.onerror=null;this.src='https://placehold.co/200x200?text=No+Image';">
        </div>

        <span class="order-id-label">Nomor Invoice</span>
        <span class="order-id-value">#INV-
            <?= str_pad((string) ($pesanan['id'] ?? 0), 5, '0', STR_PAD_LEFT) ?>
        </span>

        <span class="product-name-display">
            <?= esc((string) ($pesanan['produk_name'] ?? 'Detail Produk')) ?>
        </span>

        <div class="info-grid">
            <div class="info-item">
                <label>Penerima</label>
                <span>
                    <?= esc((string) ($pesanan['nama_pelanggan'] ?? '-')) ?>
                </span>
            </div>
            <div class="info-item">
                <label>Tanggal Transaksi</label>
                <span>
                    <?= isset($pesanan['tanggal']) ? date('d M Y', strtotime((string) $pesanan['tanggal'])) : '-' ?>
                </span>
            </div>
            <div class="info-item">
                <label>Tujuan</label>
                <span>
                    <?= esc((string) ($pesanan['kota'] ?? '-')) ?>
                </span>
            </div>
            <div class="info-item">
                <label>Status Pembayaran</label>
                <?php $status = (string) ($pesanan['status'] ?? 'pending'); ?>
                <span class="status-badge"
                    style="background: <?= ($status === 'lunas') ? '#d4edda' : '#fff3cd' ?>; color: <?= ($status === 'lunas') ? '#155724' : '#856404' ?>;">
                    <?= strtoupper(esc($status)) ?>
                </span>
            </div>
        </div>

        <div class="info-item" style="text-align: left; margin-top: 5px; padding-bottom: 15px;">
            <label>Alamat Pengiriman</label>
            <span style="font-size: 13px; font-weight: 400; line-height: 1.5; color: #666;">
                <?= esc((string) ($pesanan['alamat_lengkap'] ?? 'Alamat tidak tersedia')) ?>
            </span>
        </div>

        <div class="total-section">
            <span class="total-label">Total Bayar</span>
            <span class="total-price">Rp
                <?= number_format((int) ($pesanan['total'] ?? 0), 0, ',', '.') ?>
            </span>
        </div>
    </div>

    <div class="resi-section">
        <span class="resi-label">Ekspedisi: J&T Express</span>
        <span class="resi-number" id="resiNumber">
            <?= (!empty($pesanan['nomor_resi']) && (string) $pesanan['nomor_resi'] !== '-') ? esc((string) $pesanan['nomor_resi']) : 'ON PROCESS' ?>
        </span>

        <?php if (!empty($pesanan['nomor_resi']) && (string) $pesanan['nomor_resi'] !== '-'): ?>
            <a href="https://www.jet.co.id/track" target="_blank" class="btn-track">
                <i class="bi bi-geo-alt-fill"></i> LACAK POSISI PAKET
            </a>
        <?php else: ?>
            <p style="font-size: 12px; color: #888; font-style: italic;">
                Mohon tunggu, admin sedang memproses nomor resi Anda.
            </p>
        <?php endif; ?>
    </div>

    <div style="margin-top: 40px;">
        <a href="<?= base_url('dashboard/lacak') ?>"
            style="color: #000; text-decoration: none; font-size: 13px; font-weight: 700; border-bottom: 2px solid #000; padding-bottom: 4px;">
            <i class="bi bi-arrow-left"></i> KEMBALI KE DAFTAR PESANAN
        </a>
    </div>
</div>

<?= $this->endSection() ?>