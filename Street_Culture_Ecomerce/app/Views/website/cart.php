<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<section class="cart-page" style="margin-top: 100px; margin-bottom: 50px;">
    <div class="cart-container"
        style="max-width: 1000px; margin: 0 auto; padding: 0 20px; font-family: 'Inter', sans-serif;">

        <div class="cart-nav"
            style="display: flex; gap: 30px; margin-bottom: 30px; border-bottom: 1px solid #eee; padding-bottom: 10px; justify-content: center;">
            <a href="<?= base_url('dashboard/lacak') ?>"
                style="text-decoration: none; color: #888; font-size: 14px; font-weight: 600;">Lacak Pesanan</a>
            <a href="<?= base_url('dashboard/ulasan') ?>"
                style="text-decoration: none; color: #888; font-size: 14px; font-weight: 600;">Beri Ulasan</a>
            <a href="<?= base_url('dashboard/riwayat') ?>"
                style="text-decoration: none; color: #000; font-size: 14px; font-weight: 700; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: -11px;">Riwayat
                Pembelian</a>
        </div>

        <div class="cart-header"
            style="display: flex; font-weight: 600; border-bottom: 1px solid #ccc; padding-bottom: 15px; margin-bottom: 10px; color: #888; font-size: 13px;">
            <div style="flex: 2;">Product</div>
            <div style="flex: 1; text-align: center;">Quantity</div>
            <div style="flex: 1; text-align: right;">Total</div>
        </div>

        <?php if (!empty($items)): ?>
            <?php
            $grandTotal = 0;
            foreach ($items as $index => $item):
                $subtotal = $item['price'] * $item['qty'];
                $grandTotal += $subtotal;

                // Logika Gambar (Folder 'produk')
                $fileName = basename((string) ($item['img'] ?? ''));
                $imgUrl = base_url('uploads/produk/' . $fileName);
                ?>
                <div class="cart-item"
                    style="display: flex; align-items: center; padding: 20px 0; border-bottom: 1px solid #eee;">

                    <div style="flex: 2; display: flex; align-items: center; gap: 20px;">
                        <div
                            style="width: 120px; height: 120px; border: 2px solid #3498db; padding: 2px; display: flex; align-items: center; justify-content: center; background: #fff;">
                            <img src="<?= $imgUrl ?>" alt="<?= esc($item['name']) ?>"
                                style="width: 100%; height: 100%; object-fit: contain;"
                                onerror="this.onerror=null; this.src='<?= base_url('uploads/produk/default.png') ?>';">
                        </div>

                        <div class="cart-info">
                            <h2 style="font-size: 15px; margin: 0; font-weight: 700; color: #000;">
                                <?= esc($item['name']) ?>
                            </h2>
                            <p style="color: #888; margin: 4px 0; font-size: 14px;">
                                Rp
                                <?= number_format($item['price'], 0, ',', '.') ?>
                            </p>
                            <p style="color: #888; margin: 2px 0; font-size: 13px;">Color : Black</p>
                            <p style="color: #888; margin: 2px 0; font-size: 13px;">Size :
                                <?= esc($item['size'] ?? 'M') ?>
                            </p>
                        </div>
                    </div>

                    <div
                        style="flex: 1; text-align: center; display: flex; align-items: center; justify-content: center; gap: 15px;">
                        <div
                            style="display: inline-flex; align-items: center; background: #888; border-radius: 4px; color: #fff; padding: 4px 10px;">
                            <button
                                style="background:none; border:none; color:#fff; cursor:pointer; font-weight:bold;">-</button>
                            <span style="padding: 0 15px; font-weight: 600; min-width: 20px;">
                                <?= $item['qty'] ?>
                            </span>
                            <button
                                style="background:none; border:none; color:#fff; cursor:pointer; font-weight:bold;">+</button>
                        </div>

                        <a href="<?= base_url('dashboard/cart/remove/' . $index) ?>" onclick="return confirm('Hapus item ini?')"
                            style="color: #333; text-decoration: none; font-size: 18px;">
                            <i class="fas fa-trash-alt"></i> <span style="font-size: 20px;">🗑</span>
                        </a>
                    </div>

                    <div style="flex: 1; text-align: right; font-weight: 600; font-size: 14px; color: #555;">
                        Rp
                        <?= number_format($subtotal, 0, ',', '.') ?>
                    </div>
                </div>
            <?php endforeach; ?>

            <div style="margin-top: 30px; text-align: right;">
                <div style="margin-bottom: 20px;">
                    <span style="color: #888; font-size: 14px;">Grand Total: </span>
                    <span style="font-size: 20px; font-weight: 700; margin-left: 10px;">
                        Rp
                        <?= number_format($grandTotal, 0, ',', '.') ?>
                    </span>
                </div>
                <a href="<?= base_url('dashboard/checkout') ?>"
                    style="background: #000; color: #fff; text-decoration: none; padding: 15px 40px; border-radius: 4px; font-weight: 700; font-size: 14px; display: inline-block;">
                    PROCEED TO CHECKOUT
                </a>
            </div>

        <?php else: ?>
            <div style="text-align: center; padding: 100px 0;">
                <p style="color: #888;">Keranjang belanja Anda kosong.</p>
                <a href="<?= base_url('/') ?>" style="color: #000; font-weight: bold; text-decoration: underline;">Kembali
                    Belanja</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?= $this->endSection() ?>