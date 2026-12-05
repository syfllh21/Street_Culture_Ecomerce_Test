<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<style>
    /* ... (Style tetap sama seperti kode Anda) ... */
    .checkout-container {
        max-width: 1100px;
        margin: 100px auto;
        padding: 0 20px;
        font-family: 'Inter', sans-serif;
    }

    .form-section label {
        font-weight: 600;
        font-size: 18px;
        display: block;
        margin-bottom: 10px;
    }

    .form-control-custom {
        width: 100%;
        background-color: #F2F2F2;
        border: none;
        border-radius: 10px;
        padding: 12px 15px;
        margin-bottom: 20px;
        font-size: 14px;
        outline: none;
        transition: 0.3s;
    }

    .order-summary-wrapper {
        position: sticky;
        top: 120px;
        background: #fff;
        padding: 25px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
    }

    .product-box-border {
        border: 1px solid #eee;
        padding: 10px;
        width: 100px;
        height: 100px;
        display: flex;
        align-items: center;
        justify-content: center;
        background-color: #fff;
        flex-shrink: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .product-thumb {
        max-width: 100%;
        max-height: 100%;
        object-fit: contain;
    }

    .checkout-info-right {
        flex: 1;
        padding-left: 15px;
    }

    .order-details-text h6 {
        font-weight: 800;
        font-size: 14px;
        margin-bottom: 4px;
        line-height: 1.2;
        color: #000;
        text-transform: uppercase;
    }

    .order-details-text p {
        font-size: 12px;
        color: #777;
        margin: 0;
        font-weight: 500;
    }

    .bundle-includes {
        margin-top: 8px;
        padding: 8px 12px;
        background: #f9f9f9;
        border-radius: 8px;
        border-left: 3px solid #000;
    }

    .bundle-includes ul {
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .bundle-includes li {
        font-size: 11px;
        color: #444;
        margin-bottom: 3px;
        display: flex;
        align-items: center;
    }

    .bundle-includes li i {
        font-size: 8px;
        margin-right: 6px;
    }

    .price-display {
        font-weight: 800;
        margin-top: 5px;
        font-size: 14px;
        color: #000;
    }

    .summary-group {
        margin-top: 25px;
        border-top: 1px dashed #ddd;
        padding-top: 20px;
    }

    .price-row {
        display: flex;
        justify-content: space-between;
        font-size: 14px;
        margin-bottom: 10px;
        font-weight: 500;
    }

    .total-row {
        margin-top: 10px;
        padding-top: 15px;
        border-top: 1px solid #000;
        font-weight: 900;
        font-size: 22px;
        color: #000;
    }

    .qr-section {
        text-align: center;
        margin-top: 30px;
        background: #fafafa;
        padding: 30px;
        border: 1px solid #eee;
        border-radius: 20px;
    }

    .qr-img {
        width: 220px;
        margin-bottom: 20px;
        border: 8px solid #fff;
        border-radius: 10px;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.05);
    }

    .btn-checkout {
        background-color: #000;
        color: #fff;
        border: none;
        padding: 18px;
        border-radius: 50px;
        font-weight: 800;
        margin-top: 25px;
        width: 100%;
        letter-spacing: 1px;
        text-transform: uppercase;
        cursor: pointer;
    }

    .bundle-badge {
        background: #000;
        color: #fff;
        font-size: 9px;
        padding: 3px 12px;
        border-radius: 50px;
        text-transform: uppercase;
        margin-bottom: 8px;
        display: inline-block;
        font-weight: 800;
    }

    @media (max-width: 768px) {
        .checkout-container {
            margin: 60px auto;
        }

        .order-summary-wrapper {
            position: relative;
            top: 0;
            margin-top: 40px;
        }
    }
</style>

<div class="checkout-container">
    <div class="row g-5">
        <div class="col-md-7">
            <h4 class="fw-bold mb-4">Checkout Details</h4>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('dashboard/proses_pesanan') ?>" method="POST">
                <?= csrf_field() ?>

                <?php
                $kodeUnik = 'SC-' . strtoupper(substr(md5(time()), 0, 5));
                $firstItem = !empty($checkoutItems) ? $checkoutItems[0] : null;
                $isBundleCheckout = ($firstItem && isset($firstItem['type']) && $firstItem['type'] == 'Bundle Item');
                ?>

                <input type="hidden" name="items_json" value='<?= json_encode($checkoutItems) ?>'>
                <input type="hidden" name="total" value="<?= $totalHarga ?>">
                <input type="hidden" name="kode_unik" value="<?= $kodeUnik ?>">

                <?php if ($isBundleCheckout): ?>
                    <input type="hidden" name="is_bundle" value="1">
                    <input type="hidden" name="bundle_id" value="<?= $firstItem['product_id'] ?>">
                    <input type="hidden" name="package_info" value="<?= $firstItem['size'] ?>">
                <?php endif; ?>

                <div class="form-section">
                    <label><i class="far fa-envelope me-2"></i>Contact Information</label>
                    <input type="email" name="email" class="form-control-custom"
                        value="<?= esc($user['email'] ?? '') ?>" placeholder="Your active email" required>

                    <label><i class="far fa-user me-2"></i>Delivery Details</label>
                    <input type="text" name="nama_penerima" class="form-control-custom"
                        value="<?= esc($user['nama_lengkap'] ?? '') ?>" placeholder="Full name of receiver" required>
                    <input type="text" name="phone" class="form-control-custom" value="<?= esc($user['phone'] ?? '') ?>"
                        placeholder="WhatsApp Number (e.g. 0812...)" required>

                    <select name="city" class="form-control-custom" required>
                        <option value="" disabled selected>Select Destination City</option>
                        <?php $cities = ["Jakarta", "Bandung", "Subang", "Surabaya", "Yogyakarta", "Semarang", "Malang"];
                        foreach ($cities as $c): ?>
                            <option value="<?= $c ?>">
                                <?= $c ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <textarea name="address" class="form-control-custom" rows="3" placeholder="Complete address"
                        required><?= esc($user['alamat'] ?? '') ?></textarea>
                </div>

                <div class="qr-section">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=StreetCulture-Payment-<?= $totalHarga ?>-<?= $kodeUnik ?>"
                        alt="QR Payment" class="qr-img">
                    <p class="fw-bold mb-1">Scan QR to Pay</p>
                    <div
                        style="background: #000; color: #fff; padding: 12px; border-radius: 12px; font-family: 'Courier New', monospace; font-size: 20px; font-weight: bold; letter-spacing: 2px; display: inline-block;">
                        <?= $kodeUnik ?>
                    </div>
                    <button type="submit" class="btn-checkout">PLACE ORDER NOW</button>
                </div>
            </form>
        </div>

        <div class="col-md-5">
            <div class="order-summary-wrapper">
                <h5 class="fw-bold mb-4">Order Summary</h5>

                <?php if (!empty($checkoutItems)): ?>
                    <?php foreach ($checkoutItems as $item): ?>
                        <?php
                        $isItemBundle = (isset($item['type']) && $item['type'] == 'Bundle Item');
                        $imgRaw = $item['img'] ?? 'default.png';

                        // Handle format gambar (JSON Slider vs String Biasa)
                        if (is_string($imgRaw) && str_starts_with($imgRaw, '[')) {
                            $decoded = json_decode($imgRaw, true);
                            $imgFileName = $decoded[0] ?? 'default.png';
                        } else {
                            $imgFileName = $imgRaw;
                        }

                        $folderPath = $isItemBundle ? 'uploads/bundle/' : 'uploads/produk/';
                        ?>

                        <div class="d-flex align-items-start mb-4">
                            <div class="product-box-border">
                                <img src="<?= base_url($folderPath . trim($imgFileName)) ?>" alt="Product" class="product-thumb"
                                    onerror="this.src='<?= base_url('uploads/produk/default.png') ?>'">
                            </div>

                            <div class="checkout-info-right">
                                <div class="order-details-text">
                                    <?php if ($isItemBundle): ?>
                                        <span class="bundle-badge">Bundle Deal</span>
                                    <?php endif; ?>

                                    <h6>
                                        <?= esc($item['name']) ?>
                                    </h6>

                                    <?php if ($isItemBundle && !empty($item['bundle_contents'])): ?>
                                        <div class="bundle-includes">
                                            <p style="font-size: 10px; font-weight: 800; margin-bottom: 5px; color: #000;">INCLUDES:
                                            </p>
                                            <ul>
                                                <?php foreach ($item['bundle_contents'] as $content): ?>
                                                    <?php if (!empty($content)): ?>
                                                        <li><i class="fas fa-check"></i>
                                                            <?= esc($content) ?>
                                                        </li>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <p style="margin-top: 5px;">Type:
                                        <?= esc($item['size'] == 'full_pack' ? 'Full Pack' : 'Accessories Only') ?>
                                    </p>
                                    <p>Qty:
                                        <?= $item['qty'] ?? 1 ?>
                                    </p>

                                    <div class="price-display">
                                        Rp
                                        <?= number_format($item['price'], 0, ',', '.') ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <div class="summary-group">
                    <div class="price-row">
                        <span>Subtotal</span>
                        <span>Rp
                            <?= number_format($totalHarga, 0, ',', '.') ?>
                        </span>
                    </div>
                    <div class="price-row">
                        <span>Shipping Fee</span>
                        <span class="text-success fw-bold">FREE</span>
                    </div>
                    <div class="price-row total-row">
                        <span>Total Payment</span>
                        <span>Rp
                            <?= number_format($totalHarga, 0, ',', '.') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>