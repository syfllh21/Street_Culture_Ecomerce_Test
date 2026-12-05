<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .lacak-wrapper {
        max-width: 900px;
        margin: 120px auto 60px;
        padding: 0 20px;
        font-family: 'Inter', sans-serif;
    }

    .lacak-header {
        text-align: center;
        font-size: 28px;
        font-weight: 800;
        margin-bottom: 50px;
        text-transform: uppercase;
        letter-spacing: -0.5px;
    }

    .order-item {
        display: flex;
        align-items: center;
        margin-bottom: 35px;
        gap: 25px;
        border-bottom: 1px solid #eee;
        padding-bottom: 25px;
    }

    .order-img {
        width: 120px;
        height: 120px;
        flex-shrink: 0;
        background: #f9f9f9;
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #f0f0f0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .order-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .order-detail {
        flex-grow: 1;
    }

    .order-title {
        font-size: 18px;
        font-weight: 700;
        margin: 0 0 5px 0;
        color: #1a1a1a;
    }

    .order-meta {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 20px;
        font-size: 10px;
        font-weight: 800;
        text-transform: uppercase;
        margin-bottom: 10px;
        letter-spacing: 0.5px;
    }

    .status-pending {
        background: #fff3cd;
        color: #856404;
    }

    .status-lunas {
        background: #d4edda;
        color: #155724;
    }

    .btn-resi {
        background-color: #000;
        color: #fff !important;
        text-decoration: none;
        padding: 12px 24px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 8px;
        border: 1px solid #000;
        transition: 0.3s;
    }

    .btn-resi:hover {
        background-color: #fff;
        color: #000 !important;
    }

    .btn-resi.disabled {
        background-color: #f4f4f4;
        border-color: #ddd;
        color: #999 !important;
        cursor: not-allowed;
    }

    @media (max-width: 600px) {
        .order-item {
            flex-direction: column;
            align-items: flex-start;
        }

        .order-meta {
            flex-direction: column;
            width: 100%;
            align-items: flex-start;
            gap: 15px;
        }

        .btn-resi {
            width: 100%;
            justify-content: center;
        }

        .order-img {
            width: 100px;
            height: 100px;
        }
    }
</style>

<div class="lacak-wrapper">
    <h2 class="lacak-header">Lacak Pesanan</h2>

    <?php if (!empty($pesanan) && is_array($pesanan)): ?>
        <?php foreach ($pesanan as $p): ?>
            <?php
            // 1. Casting String untuk Intelephense
            $status_txt = (string) ($p['status'] ?? 'pending');
            $gambar_txt = (string) ($p['gambar'] ?? '');
            $nama_produk = (string) ($p['produk_name'] ?? 'Produk');

            // 2. Logika Cek File Fisik (Mencegah 404 di Console)
            $path_fisik = FCPATH . 'uploads/produk/' . $gambar_txt;
            if (!empty($gambar_txt) && file_exists($path_fisik)) {
                $url_tampil = base_url('uploads/produk/' . $gambar_txt);
            } else {
                // Gunakan placeholder jika file tidak ditemukan di folder public
                $url_tampil = 'https://placehold.co/200x200/e0e0e0/888888/png?text=No+Image';
            }
            ?>
            <div class="order-item">
                <div class="order-img">
                    <?php
                    $nama_file = (string) ($p['gambar'] ?? '');
                    $path_produk = FCPATH . 'uploads/produk/' . $nama_file;
                    $path_bundle = FCPATH . 'uploads/bundle/' . $nama_file;
                    if (!empty($nama_file) && file_exists($path_produk)) {
                        $url_tampil = base_url('uploads/produk/' . $nama_file);
                    } elseif (!empty($nama_file) && file_exists($path_bundle)) {
                        $url_tampil = base_url('uploads/bundle/' . $nama_file);
                    } else {
                        $url_tampil = 'https://placehold.co/200x200/e0e0e0/888888/png?text=No+Image';
                    }
                    ?>

                    <img src="<?= $url_tampil ?>" alt="<?= esc($nama_produk) ?>"
                        onerror="this.onerror=null;this.src='https://placehold.co/200x200?text=Error';">
                </div>

                <div class="order-detail">
                    <span class="status-badge <?= ($status_txt === 'lunas') ? 'status-lunas' : 'status-pending' ?>">
                        <?= strtoupper(esc($status_txt)) ?>
                    </span>

                    <h3 class="order-title">
                        <?= esc($nama_produk) ?>
                    </h3>

                    <div class="order-meta">
                        <div class="info-left">
                            <div class="price-group">
                                <span class="current-price">
                                    Rp
                                    <?= number_format((int) ($p['harga'] ?? 0), 0, ',', '.') ?>
                                </span>
                            </div>
                            <div class="order-variant">
                                Size:
                                <?= esc((string) ($p['size'] ?? '-')) ?> | Qty:
                                <?= (int) ($p['qty'] ?? 1) ?>
                            </div>
                            <div class="order-variant" style="font-size: 11px; opacity: 0.7; margin-top: 5px;">
                                <i class="bi bi-clock-history"></i> Dipesan pada
                                <?= isset($p['tanggal']) ? date('d M Y', strtotime((string) $p['tanggal'])) : '-' ?>
                            </div>
                        </div>

                        <div class="resi-container">
                            <?php if (!empty($p['nomor_resi']) && (string) $p['nomor_resi'] !== '-'): ?>
                                <a href="<?= base_url('dashboard/lihat_resi/' . ($p['pesanan_id'] ?? '')) ?>" class="btn-resi">
                                    <i class="bi bi-box-seam"></i> LIHAT RESI
                                </a>
                            <?php else: ?>
                                <button class="btn-resi disabled" disabled title="Pesanan sedang disiapkan">
                                    <i class="bi bi-hourglass-split"></i> DALAM PROSES
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div style="text-align: center; padding: 100px 0;">
            <div style="font-size: 60px; margin-bottom: 20px; opacity: 0.5;">📦</div>
            <p style="color: #888; margin-bottom: 25px; font-weight: 500;">Anda belum memiliki riwayat pesanan.</p>
            <a href="<?= base_url('produk') ?>" class="btn-resi">Mulai Belanja</a>
        </div>
    <?php endif; ?>
</div>

<?= $this->endSection() ?>