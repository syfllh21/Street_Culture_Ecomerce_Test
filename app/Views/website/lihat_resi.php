<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .resi-wrapper {
        max-width: 650px;
        margin: 120px auto 60px;
        padding: 0 20px;
        font-family: 'Inter', sans-serif;
        text-align: center;
    }

    .resi-header {
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 30px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #000;
    }

    .order-card {
        background-color: #fff;
        padding: 30px;
        border-radius: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
        border: 1px solid #f0f0f0;
        position: relative;
        overflow: hidden;
        text-align: left;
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

    .order-id-label {
        font-size: 11px;
        color: #aaa;
        font-weight: 700;
        text-transform: uppercase;
        display: block;
        letter-spacing: 1px;
        text-align: center;
    }

    .order-id-value {
        font-size: 20px;
        font-weight: 800;
        display: block;
        margin-bottom: 10px;
        color: #000;
        text-align: center;
        font-family: monospace;
    }

    .info-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 15px;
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
        margin-top: 15px;
        padding-top: 20px;
        border-top: 2px dashed #eee;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .total-label {
        font-weight: 700;
        font-size: 12px;
        color: #999;
        text-transform: uppercase;
    }

    .total-price {
        font-size: 24px;
        font-weight: 900;
        color: #000;
        font-family: monospace;
    }

    .resi-section {
        margin-top: 30px;
        padding: 35px 25px;
        background: #000;
        border-radius: 15px;
        color: #fff;
        text-align: center;
    }

    .resi-label {
        font-size: 11px;
        font-weight: 600;
        margin-bottom: 10px;
        display: block;
        text-transform: uppercase;
        color: #888;
        letter-spacing: 2px;
    }

    .resi-number {
        font-size: 30px;
        font-weight: 900;
        letter-spacing: 2px;
        margin-bottom: 20px;
        display: block;
        color: #fff;
        font-family: monospace;
    }

    .btn-track {
        display: inline-flex;
        align-items: center;
        justify-content: center;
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

    .btn-track:hover:not([disabled]) {
        background: #e0e0e0;
        transform: translateY(-2px);
    }

    .status-badge {
        padding: 4px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 800;
    }

    .item-list-row {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f9f9f9;
    }

    .item-list-row:last-child {
        border-bottom: none;
    }

    @media (max-width: 480px) {
        .resi-number {
            font-size: 22px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="resi-wrapper">
    <h2 class="resi-header">Pelacakan Pesanan</h2>

    <div class="order-card">
        <span class="order-id-label">Nomor Invoice</span>
        <span class="order-id-value">#INV-<?= str_pad((string) ($pesanan['id'] ?? 0), 5, '0', STR_PAD_LEFT) ?></span>

        <!-- Rincian Produk yang Dipesan -->
        <div style="margin-top: 15px; margin-bottom: 15px;">
            <label style="font-size: 11px; font-weight: 800; color: #888; text-transform: uppercase; margin-bottom: 8px; display: block;">Rincian Barang:</label>
            <?php if (!empty($detail)): ?>
                <?php foreach ($detail as $item): ?>
                    <div class="item-list-row">
                        <div style="width: 44px; height: 44px; background: #f0f0f0; border-radius: 8px; overflow: hidden; flex-shrink: 0; border: 1px solid #eee;">
                            <img src="<?= base_url('uploads/produk/' . basename($item['gambar'] ?? 'default.png')) ?>" 
                                 alt="<?= esc($item['produk_name']) ?>" 
                                 style="width: 100%; height: 100%; object-fit: cover;"
                                 onerror="this.src='<?= base_url('assets/img/default-product.png') ?>'">
                        </div>
                        <div style="flex-grow: 1;">
                            <div style="font-size: 13px; font-weight: 700; color: #111; text-transform: uppercase;"><?= esc($item['produk_name']) ?></div>
                            <div style="font-size: 11px; color: #777;">Size: <?= esc($item['size'] ?? '-') ?> | Qty: <?= (int)$item['qty'] ?></div>
                        </div>
                        <div style="font-weight: 700; font-size: 13px; font-family: monospace; color: #111;">
                            Rp <?= number_format((int)$item['harga'] * (int)$item['qty'], 0, ',', '.') ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="product-preview">
                    <img src="<?= base_url('uploads/produk/' . basename($pesanan['gambar'] ?? 'default.png')) ?>" 
                         alt="<?= esc($pesanan['produk_name'] ?? 'Produk') ?>"
                         onerror="this.src='<?= base_url('assets/img/default-product.png') ?>'">
                </div>
                <div style="text-align: center; font-weight: 700; text-transform: uppercase;">
                    <?= esc($pesanan['produk_name'] ?? 'Detail Produk') ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="info-grid">
            <div class="info-item">
                <label>Penerima</label>
                <span><?= esc((string) ($pesanan['nama_pelanggan'] ?? '-')) ?></span>
            </div>
            <div class="info-item">
                <label>Tanggal Transaksi</label>
                <span><?= isset($pesanan['tanggal']) ? date('d M Y', strtotime((string) $pesanan['tanggal'])) : '-' ?></span>
            </div>
            <div class="info-item">
                <label>Kota Tujuan</label>
                <span><?= esc((string) ($pesanan['kota'] ?? '-')) ?></span>
            </div>
            <div class="info-item">
                <label>Status Pemenuhan</label>
                <?php 
                    $st = strtolower((string) ($pesanan['status'] ?? 'pending'));
                    $badgeBg = '#fff3cd'; $badgeCol = '#856404';
                    if ($st === 'lunas') { $badgeBg = '#d1ecf1'; $badgeCol = '#0c5460'; }
                    elseif ($st === 'proses') { $badgeBg = '#cce5ff'; $badgeCol = '#004085'; }
                    elseif ($st === 'dikirim') { $badgeBg = '#111'; $badgeCol = '#fff'; }
                    elseif ($st === 'selesai') { $badgeBg = '#d4edda'; $badgeCol = '#155724'; }
                    elseif ($st === 'dibatalkan') { $badgeBg = '#f8d7da'; $badgeCol = '#721c24'; }
                ?>
                <span class="status-badge" style="background: <?= $badgeBg ?>; color: <?= $badgeCol ?>;">
                    <?= strtoupper(esc($st)) ?>
                </span>
            </div>
        </div>

        <div class="info-item" style="padding-bottom: 10px;">
            <label>Alamat Lengkap Pengiriman</label>
            <span style="font-size: 13px; font-weight: 400; line-height: 1.5; color: #555;">
                <?= esc((string) ($pesanan['alamat_lengkap'] ?? 'Alamat tidak tersedia')) ?>
            </span>
        </div>

        <div class="total-section">
            <span class="total-label">Total Pembayaran</span>
            <span class="total-price">Rp <?= number_format((int) ($pesanan['total'] ?? 0), 0, ',', '.') ?></span>
        </div>
    </div>

    <!-- Kotak Ekspedisi & Resi J&T Express -->
    <div class="resi-section">
        <span class="resi-label">Ekspedisi Resmi: J&T Express</span>
        <span class="resi-number" id="resiNumber">
            <?= (!empty($pesanan['nomor_resi']) && (string) $pesanan['nomor_resi'] !== '-') ? esc((string) $pesanan['nomor_resi']) : 'ON PROCESS' ?>
        </span>

        <?php if (!empty($pesanan['nomor_resi']) && (string) $pesanan['nomor_resi'] !== '-'): ?>
            <!-- AC-05: Tombol aktif membuka tab baru ke URL resmi pelacakan J&T Express -->
            <a href="https://www.jet.co.id/track" target="_blank" rel="noopener noreferrer" class="btn-track">
                <i class="bi bi-geo-alt-fill"></i> LACAK POSISI PAKET
            </a>
            <p style="font-size: 11px; color: #aaa; margin-top: 12px; margin-bottom: 0;">
                Klik tombol di atas untuk melacak status perjalanan paket Anda langsung di situs J&T Express.
            </p>
        <?php else: ?>
            <!-- AC-04: Tombol nonaktif (disabled) dan teks keterangan "Pesanan sedang diproses" -->
            <button class="btn-track" style="background: #333; color: #888 !important; cursor: not-allowed;" disabled>
                <i class="bi bi-hourglass-split"></i> Pesanan sedang diproses
            </button>
            <p style="font-size: 12px; color: #888; font-style: italic; margin-top: 12px; margin-bottom: 0;">
                Nomor resi J&T Express akan diterbitkan segera setelah pesanan selesai dikemas oleh toko.
            </p>
        <?php endif; ?>

        <!-- AC-06: Tombol Konfirmasi Pesanan Selesai / Diterima Pembeli -->
        <?php if (in_array(strtolower($pesanan['status'] ?? ''), ['dikirim', 'proses'])): ?>
            <div style="margin-top: 25px; padding-top: 20px; border-top: 1px solid #333;">
                <p style="font-size: 12px; color: #ccc; margin-bottom: 12px;">Sudah menerima paket pesanan Anda?</p>
                <form action="<?= base_url('dashboard/pesanan/selesai/' . $pesanan['id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin paket pesanan ini telah sampai dan diterima dengan baik?');">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn-track" style="background: #28a745; color: #fff !important; cursor: pointer;">
                        <i class="bi bi-check2-circle"></i> KONFIRMASI PESANAN SELESAI
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>

    <div style="margin-top: 35px;">
        <a href="<?= base_url('dashboard/riwayat') ?>"
            style="color: #000; text-decoration: none; font-size: 13px; font-weight: 700; border-bottom: 2px solid #000; padding-bottom: 4px;">
            <i class="bi bi-arrow-left"></i> KEMBALI KE RIWAYAT PESANAN
        </a>
    </div>
</div>

<?= $this->endSection() ?>
