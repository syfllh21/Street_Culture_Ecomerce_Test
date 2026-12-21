<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<script src="<?= $snapUrl ?>" data-client-key="<?= $midtransClientKey ?>"></script>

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

    .btn-checkout {
        background-color: #000;
        color: #fff;
        border: 2px solid #000;
        padding: 16px;
        border-radius: 0;
        font-weight: 800;
        font-size: 13px;
        width: 100%;
        letter-spacing: 2px;
        text-transform: uppercase;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .btn-checkout:hover {
        background-color: #fff;
        color: #000;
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

    .payment-method-group {
        display: flex;
        flex-direction: column;
        gap: 12px;
        margin-bottom: 18px;
    }

    .payment-card-option {
        position: relative;
        display: block;
        border: 1px solid #d4d4d4;
        background: #ffffff;
        padding: 16px 18px;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
        margin: 0 !important;
        font-weight: normal !important;
        font-size: 13px !important;
    }

    .payment-card-option:hover {
        border-color: #171717;
    }

    .payment-card-option.is-selected {
        border: 2px solid #000000;
        background: #fafafa;
        padding: 15px 17px;
    }

    .payment-card-option input[type="radio"] {
        accent-color: #000000;
        width: 16px;
        height: 16px;
        margin-top: 2px;
        cursor: pointer;
        flex-shrink: 0;
    }

    .payment-card-title {
        font-size: 12px;
        font-weight: 800;
        letter-spacing: 0.06em;
        text-transform: uppercase;
        color: #111111;
    }

    .payment-card-desc {
        font-size: 11.5px;
        color: #525252;
        line-height: 1.45;
        margin: 4px 0 8px 0;
    }

    .payment-card-badges {
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
        align-items: center;
    }

    .payment-card-badges .sc-pay-tag {
        font-size: 9px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        padding: 2px 7px;
        border: 1px solid #171717;
        color: #171717;
        background: #ffffff;
    }

    .payment-card-badges .sc-pay-tag-dark {
        background: #000000;
        color: #ffffff;
        border-color: #000000;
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
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>

            <form id="formCheckout" action="<?= base_url('dashboard/proses_pesanan') ?>" method="POST">
                <input type="hidden" name="is_ajax" value="1">
                <?= csrf_field() ?>

                <?php
                $kodeUnik = 'SC-' . strtoupper(substr(md5(time()), 0, 5));
                ?>

                <input type="hidden" name="items_json" value="<?= esc(json_encode($checkoutItems), 'attr') ?>">
                <input type="hidden" name="total" value="<?= (int) $totalHarga ?>">
                <input type="hidden" name="kode_unik" value="<?= esc($kodeUnik, 'attr') ?>">

                <div class="form-section">
                    <label><i class="bi bi-envelope me-2"></i>Contact Information</label>
                    <input type="email" name="email" class="form-control-custom"
                        value="<?= esc($user['email'] ?? '') ?>" placeholder="Your active email" required>

                    <label><i class="bi bi-person me-2"></i>Delivery Details</label>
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

                <div class="checkout-actions mt-4 pt-3 border-top">
                    <div class="d-flex align-items-center mb-3 p-3 bg-light border">
                        <i class="bi bi-shield-lock-fill fs-5 me-2 text-dark"></i>
                        <span style="font-size: 12px; color: #444; font-weight: 500;">
                            Transaksi terenkripsi aman. Rincian harga dan stok produk diverifikasi langsung oleh sistem secara real-time.
                        </span>
                    </div>

                    <div class="mb-2 d-flex justify-content-between align-items-center">
                        <span class="fw-bold text-uppercase" style="font-size: 12px; letter-spacing: 0.08em; color: #111;">
                            <i class="bi bi-wallet2 me-2"></i>Pilih Metode Pembayaran <span class="text-danger">*</span>
                        </span>
                        <span class="text-muted" style="font-size: 11px;">Wajib pilih salah satu</span>
                    </div>

                    <div id="paymentMethodError" class="alert alert-danger rounded-0 py-2 px-3 small mb-2 d-none" role="alert">
                        Silakan pilih metode pembayaran terlebih dahulu (QRIS DANA atau Payment Gateway Midtrans).
                    </div>

                    <div class="payment-method-group" role="radiogroup" aria-label="Metode Pembayaran">
                        <!-- Pilihan 1: QRIS (QRIS DANA) -->
                        <label class="payment-card-option" for="payMethodQrisDana">
                            <div class="d-flex align-items-start gap-3">
                                <input type="radio" id="payMethodQrisDana" name="metode_pembayaran" value="qris_dana" required>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                        <span class="payment-card-title">
                                            <i class="bi bi-qr-code-scan me-1"></i> QRIS (QRIS DANA)
                                        </span>
                                        <span class="sc-pay-tag" style="font-size: 9px; padding: 2px 6px; border: 1px solid #171717; font-weight: 700;">VERIFIKASI ADMIN</span>
                                    </div>
                                    <p class="payment-card-desc">
                                        Pembayaran langsung via scan kode QRIS toko &amp; unggah bukti pembayaran (diverifikasi Admin).
                                    </p>
                                    <div class="payment-card-badges">
                                        <span class="sc-pay-tag sc-pay-tag-dark font-monospace">QRIS DANA</span>
                                        <span class="sc-pay-tag">ALL E-WALLET &amp; M-BANKING</span>
                                        <span class="sc-pay-tag">UNGGAH BUKTI</span>
                                    </div>
                                </div>
                            </div>
                        </label>

                        <!-- Pilihan 2: Payment Gateway Midtrans (Otomatis) -->
                        <label class="payment-card-option" for="payMethodMidtrans">
                            <div class="d-flex align-items-start gap-3">
                                <input type="radio" id="payMethodMidtrans" name="metode_pembayaran" value="midtrans" required>
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center justify-content-between flex-wrap gap-1">
                                        <span class="payment-card-title">
                                            <i class="bi bi-credit-card-2-front-fill me-1"></i> Payment Gateway Midtrans (Otomatis)
                                        </span>
                                        <span class="sc-pay-tag sc-pay-tag-dark" style="font-size: 9px; padding: 2px 6px; font-weight: 700;">OTOMATIS</span>
                                    </div>
                                    <p class="payment-card-desc">
                                        QRIS Otomatis, Virtual Account (BCA, Mandiri, BNI, BRI), GoPay, ShopeePay &mdash; terverifikasi otomatis tanpa unggah bukti manual.
                                    </p>
                                    <div class="payment-card-badges">
                                        <span class="sc-pay-tag sc-pay-tag-dark font-monospace">QRIS OTOMATIS</span>
                                        <span class="sc-pay-tag">BCA VA</span>
                                        <span class="sc-pay-tag">MANDIRI</span>
                                        <span class="sc-pay-tag">BNI</span>
                                        <span class="sc-pay-tag">BRI</span>
                                        <span class="sc-pay-tag">GOPAY</span>
                                        <span class="sc-pay-tag">SHOPEEPAY</span>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>

                    <button type="submit" id="btnSubmitCheckout" class="btn-checkout">PLACE ORDER NOW</button>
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

                        $imgClean = basename(trim((string) $imgFileName));
                        $folderPath = ($isItemBundle && is_file(FCPATH . 'uploads/bundle/' . $imgClean))
                            ? 'uploads/bundle/'
                            : 'uploads/produk/';
                        ?>

                        <div class="d-flex align-items-start mb-4">
                            <div class="product-box-border">
                                <img src="<?= esc(base_url($folderPath . $imgClean), 'attr') ?>" alt="<?= esc($item['name'] ?? 'Product', 'attr') ?>" class="product-thumb"
                                    onerror="this.src='<?= esc(base_url('uploads/produk/default.png'), 'js') ?>'">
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
                                                        <li><i class="bi bi-check2"></i>
                                                            <?= esc($content) ?>
                                                        </li>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <p style="margin-top: 5px;">Ukuran:
                                        <?= esc(!empty($item['size']) ? $item['size'] : 'ALL SIZE') ?>
                                    </p>
                                    <p>Qty:
                                        <?= (int) ($item['qty'] ?? 1) ?>
                                    </p>

                                    <div class="price-display">
                                        <?php if (!empty($item['is_diskon'])): ?>
                                            <span style="font-size: 11px; color: #999; text-decoration: line-through; margin-right: 4px;">Rp <?= number_format($item['original_price'], 0, ',', '.') ?></span>
                                            <span>Rp <?= number_format($item['price'], 0, ',', '.') ?></span>
                                            <span style="background: #000; color: #fff; font-size: 9px; padding: 2px 5px; font-weight: bold; margin-left: 4px; letter-spacing: 0.05em;"><?= esc($item['badge_text']) ?></span>
                                        <?php else: ?>
                                            Rp <?= number_format($item['price'], 0, ',', '.') ?>
                                        <?php endif; ?>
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('formCheckout');
    const submitBtn = document.getElementById('btnSubmitCheckout');
    const paymentRadios = document.querySelectorAll('input[name="metode_pembayaran"]');
    const paymentErr = document.getElementById('paymentMethodError');

    if (!form || !submitBtn) return;

    function syncSelectedPaymentCard() {
        paymentRadios.forEach(function (radio) {
            const card = radio.closest('.payment-card-option');
            if (!card) return;
            card.classList.toggle('is-selected', radio.checked);
        });
        if (paymentErr) {
            paymentErr.classList.add('d-none');
        }
    }

    paymentRadios.forEach(function (radio) {
        radio.addEventListener('change', syncSelectedPaymentCard);
    });
    syncSelectedPaymentCard();

    form.addEventListener('submit', function (e) {
        e.preventDefault();

        const selectedMethod = form.querySelector('input[name="metode_pembayaran"]:checked');
        if (!selectedMethod) {
            if (paymentErr) {
                paymentErr.classList.remove('d-none');
                paymentErr.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
            return;
        }

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        const isQrisDana = selectedMethod.value === 'qris_dana';
        const origBtnText = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = isQrisDana
            ? '<span class="spinner-border spinner-border-sm me-2" role="status"></span> MEMBUAT PESANAN QRIS...'
            : '<span class="spinner-border spinner-border-sm me-2" role="status"></span> MEMPROSES PEMBAYARAN...';

        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                return response.json().then(errData => {
                    throw new Error(errData.message || 'Gagal memproses pesanan.');
                });
            }
            return response.json();
        })
        .then(data => {
            if (data.status === 'success') {
                const snapToken = data.snap_token;
                const redirectUrl = data.redirect_url;
                const orderId = data.midtrans_order_id;

                if (data.metode_pembayaran === 'qris_dana' || !snapToken) {
                    window.location.href = redirectUrl;
                    return;
                }

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
                const csrfHeader = document.querySelector('meta[name="csrf-header"]')?.content || 'X-CSRF-TOKEN';

                // Snap Popup resmi Midtrans
                if (typeof window.snap !== 'undefined' && window.snap.pay) {
                    window.snap.pay(snapToken, {
                        onSuccess: function (result) {
                            // Sinkronkan status resmi langsung dari API Midtrans melalui server
                            fetch('<?= base_url('payment/finish') ?>', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    [csrfHeader]: csrfToken
                                },
                                body: JSON.stringify({
                                    order_id: (result && result.order_id) ? result.order_id : orderId,
                                    pesanan_id: data.pesanan_id || null
                                })
                            })
                            .then(res => res.json())
                            .then(resData => {
                                window.location.href = resData.redirect_url || '<?= base_url('dashboard/riwayat?status=pending') ?>';
                            })
                            .catch(() => {
                                window.location.href = '<?= base_url('dashboard/riwayat?status=pending') ?>';
                            });
                        },
                        onPending: function (result) {
                            fetch('<?= base_url('payment/finish') ?>', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest',
                                    [csrfHeader]: csrfToken
                                },
                                body: JSON.stringify({
                                    order_id: (result && result.order_id) ? result.order_id : orderId,
                                    pesanan_id: data.pesanan_id || null
                                })
                            }).finally(() => {
                                window.location.href = '<?= base_url('dashboard/riwayat?status=pending') ?>';
                            });
                        },
                        onError: function (result) {
                            alert("Pembayaran belum berhasil: " + ((result && result.status_message) || "Silakan cek riwayat pesanan Anda untuk membayar ulang."));
                            window.location.href = '<?= base_url('dashboard/riwayat?status=error') ?>';
                        },
                        onClose: function () {
                            alert('Anda menutup jendela pembayaran sebelum menyelesaikan transaksi. Anda dapat melanjutkan pembayaran kapan saja melalui tombol "Bayar Sekarang" di Riwayat Pesanan.');
                            window.location.href = '<?= base_url('dashboard/riwayat') ?>';
                        }
                    });
                } else {
                    window.location.href = '<?= base_url('dashboard/riwayat?status=pending') ?>';
                }
            } else {
                alert(data.message || 'Terjadi kesalahan saat memproses pesanan.');
                submitBtn.disabled = false;
                submitBtn.innerHTML = origBtnText;
            }
        })
        .catch(err => {
            alert('Error: ' + err.message);
            submitBtn.disabled = false;
            submitBtn.innerHTML = origBtnText;
        });
    });
});
</script>

<?= $this->endSection() ?>