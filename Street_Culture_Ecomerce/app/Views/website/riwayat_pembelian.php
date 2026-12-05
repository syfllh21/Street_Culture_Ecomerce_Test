<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    .riwayat-container {
        max-width: 1100px;
        margin: 120px auto 60px;
        padding: 0 20px;
        font-family: 'Inter', sans-serif;
    }

    .riwayat-header {
        text-align: left;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 40px;
        color: #1a1a1a;
        border-left: 5px solid #000;
        padding-left: 15px;
    }

    .riwayat-table {
        width: 100%;
        border-collapse: collapse;
    }

    .riwayat-table thead th {
        font-weight: 700;
        color: #888;
        font-size: 12px;
        padding-bottom: 15px;
        border-bottom: 1px solid #eee;
        text-align: left;
        letter-spacing: 1px;
        text-transform: uppercase;
    }

    .riwayat-row td {
        padding: 25px 0;
        vertical-align: middle;
        border-bottom: 1px solid #f8f8f8;
    }

    .riwayat-date {
        font-weight: 600;
        font-size: 14px;
        color: #111;
        display: block;
    }

    .order-id {
        font-size: 12px;
        color: #888;
    }

    .product-box {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .product-img {
        width: 80px;
        height: 80px;
        background: #f9f9f9;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid #eee;
    }

    .product-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .product-info h3 {
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 3px 0;
        color: #111;
    }

    .status-badge {
        display: inline-block;
        padding: 4px 12px;
        border-radius: 6px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        margin-top: 8px;
    }

    .status-pending {
        background: #fff4e5;
        color: #b7791f;
    }

    .status-waiting {
        background: #ebf8ff;
        color: #2b6cb0;
    }

    .status-success {
        background: #f0fff4;
        color: #2f855a;
    }

    .total-price {
        font-weight: 800;
        font-size: 16px;
        color: #000;
    }

    .btn-upload-bukti {
        font-size: 11px;
        font-weight: 700;
        padding: 8px 15px;
        border-radius: 8px;
        background-color: #000;
        color: #fff;
        border: none;
        transition: 0.3s;
    }

    .btn-upload-bukti:hover {
        background-color: #333;
    }

    .view-proof {
        font-size: 11px;
        color: #2b6cb0;
        text-decoration: underline;
        cursor: pointer;
    }
</style>

<div class="riwayat-container">
    <h2 class="riwayat-header">My Orders</h2>

    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <table class="riwayat-table">
        <thead>
            <tr>
                <th style="width: 15%;">Order Date</th>
                <th style="width: 50%;">Product Details</th>
                <th style="width: 15%;">Total</th>
                <th style="width: 20%; text-align: right;">Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($dataRiwayat)): ?>
                <?php foreach ($dataRiwayat as $item): ?>
                    <tr class="riwayat-row">
                        <td>
                            <span class="riwayat-date">
                                <?= date('d M Y', strtotime($item['tanggal'])) ?>
                            </span>
                            <span class="order-id">#SC-
                                <?= str_pad($item['id'], 5, '0', STR_PAD_LEFT) ?>
                            </span>
                        </td>

                        <td>
                            <div class="product-box">
                                <div class="product-img">
                                    <?php
                                    // Deteksi folder gambar (Bundle atau Produk)
                                    $folder = (strpos(strtolower($item['produk_name']), 'bundle') !== false) ? 'bundle' : 'produk';
                                    ?>
                                    <img src="<?= base_url('uploads/' . $folder . '/' . $item['foto_produk']) ?>"
                                        onerror="this.src='<?= base_url('assets/img/default-product.png') ?>'">
                                </div>
                                <div class="product-info">
                                    <h3>
                                        <?= esc($item['produk_name']) ?>
                                    </h3>
                                    <p class="mb-0 small text-muted">Receiver:
                                        <?= esc($item['nama_pelanggan']) ?>
                                    </p>

                                    <?php
                                    $statusClass = 'status-pending';
                                    $statusLabel = $item['status'];
                                    if ($item['status'] == 'waiting_verification') {
                                        $statusClass = 'status-waiting';
                                        $statusLabel = 'Menunggu Verifikasi';
                                    }
                                    if ($item['status'] == 'success' || $item['status'] == 'lunas') {
                                        $statusClass = 'status-success';
                                        $statusLabel = 'Selesai';
                                    }
                                    ?>
                                    <span class="status-badge <?= $statusClass ?>">
                                        <?= $statusLabel ?>
                                    </span>
                                </div>
                            </div>
                        </td>

                        <td>
                            <span class="total-price">Rp
                                <?= number_format($item['total'], 0, ',', '.') ?>
                            </span>
                        </td>

                        <td style="text-align: right;">
                            <?php if (empty($item['bukti_pembayaran'])): ?>
                                <button type="button" class="btn-upload-bukti" data-bs-toggle="modal"
                                    data-bs-target="#uploadModal<?= $item['id'] ?>">
                                    UPLOAD PROOF
                                </button>
                            <?php else: ?>
                                <span class="text-success small fw-bold d-block mb-1"><i class="bi bi-check-circle-fill"></i>
                                    Paid</span>
                                <a href="#" class="view-proof" data-bs-toggle="modal"
                                    data-bs-target="#viewProofModal<?= $item['id'] ?>">View Proof</a>
                            <?php endif; ?>
                        </td>
                    </tr>

                    <div class="modal fade" id="uploadModal<?= $item['id'] ?>" tabindex="-1" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content" style="border-radius: 20px; border: none;">
                                <form action="<?= base_url('dashboard/upload_bukti/' . $item['id']) ?>" method="POST"
                                    enctype="multipart/form-data">
                                    <?= csrf_field() ?>
                                    <div class="modal-body p-4 text-center">
                                        <h5 class="fw-bold mb-3">Upload Payment Proof</h5>
                                        <p class="text-muted small mb-4">Transfer Total: <br>
                                            <span class="fs-5 fw-bold text-dark">Rp
                                                <?= number_format($item['total'], 0, ',', '.') ?>
                                            </span>
                                        </p>

                                        <div class="border rounded-3 p-3 mb-3 bg-light">
                                            <input type="file" name="bukti_foto" class="form-control form-control-sm"
                                                accept="image/*" required>
                                        </div>

                                        <div class="d-flex gap-2">
                                            <button type="button" class="btn btn-light w-50"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-dark w-50">Send Proof</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <?php if (!empty($item['bukti_pembayaran'])): ?>
                        <div class="modal fade" id="viewProofModal<?= $item['id'] ?>" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header border-0">
                                        <h6 class="modal-title fw-bold">Bukti Pembayaran Anda</h6>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body text-center p-0">
                                        <img src="<?= base_url('uploads/bukti/' . $item['bukti_pembayaran']) ?>" class="img-fluid">
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="4" style="text-align: center; padding: 100px 0;">
                        <p class="text-muted">No order history found.</p>
                        <a href="<?= base_url('produk') ?>" class="btn btn-dark btn-sm rounded-pill px-4">Shop Now</a>
                    </td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?= $this->endSection() ?>