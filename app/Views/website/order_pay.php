<?= $this->extend('website/layouts/main') ?>
<?= $this->section('content') ?>

<script src="<?= $snapUrl ?>" data-client-key="<?= $midtransClientKey ?>"></script>

<style>
    .sc-pay-container {
        max-width: 600px;
        margin: 80px auto 120px;
        padding: 0 20px;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
        color: #171717;
        text-align: center;
    }
    .pay-card {
        border: 1px solid #E5E7EB;
        background: #FFFFFF;
        padding: 40px 32px;
    }
    .btn-pay-now {
        background: #171717;
        color: #FFFFFF;
        border: 1px solid #171717;
        padding: 14px 32px;
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        width: 100%;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-pay-now:hover {
        background: #000000;
        color: #FFFFFF;
    }
</style>

<div class="sc-pay-container">
    <div class="pay-card">
        <h2 class="text-uppercase fw-extrabold mb-2" style="font-size: 20px; letter-spacing: 0.05em;">Lanjutkan Pembayaran</h2>
        <p class="text-muted small mb-4">Selesaikan pembayaran untuk pesanan #ORD-<?= str_pad($pesanan['id'], 4, '0', STR_PAD_LEFT) ?></p>

        <div class="p-3 bg-light border mb-4 text-start">
            <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Total Pembayaran:</span>
                <span class="fw-bold font-monospace" style="font-size: 16px;">Rp <?= number_format($pesanan['total'], 0, ',', '.') ?></span>
            </div>
            <div class="d-flex justify-content-between small">
                <span class="text-muted">Metode:</span>
                <span class="fw-semibold">Midtrans Digital Gateway (QRIS, VA Bank)</span>
            </div>
        </div>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger rounded-0 small py-2 px-3 text-start" role="alert">
                <?= esc(session()->getFlashdata('error')) ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($needsToken)): ?>
            <p class="text-muted small mb-3">
                Token pembayaran sebelumnya sudah kedaluwarsa atau belum dibuat. Klik tombol di bawah untuk membuat token pembayaran baru.
            </p>
            <form method="post" action="<?= base_url('dashboard/bayar/' . (int) $pesanan['id']) ?>" class="m-0">
                <?= csrf_field() ?>
                <button type="submit" class="btn-pay-now mb-3">
                    BUAT TOKEN PEMBAYARAN BARU
                </button>
            </form>
        <?php else: ?>
            <button type="button" id="btnPayMidtrans" class="btn-pay-now mb-3">
                BAYAR SEKARANG
            </button>
        <?php endif; ?>

        <div>
            <a href="<?= base_url('dashboard/riwayat') ?>" class="text-muted text-decoration-none small">
                &larr; Kembali ke Riwayat Pesanan
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const snapToken = "<?= esc($snapToken, 'js') ?>";
    const pesananId = "<?= (int) $pesanan['id'] ?>";
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content || '';
    const csrfHeader = document.querySelector('meta[name="csrf-header"]')?.content || 'X-CSRF-TOKEN';

    function triggerSnap() {
        if (!snapToken) {
            alert("Token pembayaran tidak ditemukan. Silakan hubungi admin.");
            return;
        }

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
                        order_id: (result && result.order_id) ? result.order_id : "<?= esc($pesanan['midtrans_order_id'], 'js') ?>",
                        pesanan_id: pesananId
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
                        order_id: (result && result.order_id) ? result.order_id : "<?= esc($pesanan['midtrans_order_id'], 'js') ?>",
                        pesanan_id: pesananId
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
                alert('Anda menutup jendela pembayaran sebelum menyelesaikan transaksi. Anda dapat melakukan pembayaran ulang kapan saja di menu Riwayat Pesanan.');
            }
        });
    }

    const payButton = document.getElementById('btnPayMidtrans');
    if (payButton) {
        payButton.addEventListener('click', triggerSnap);

        // Auto trigger saat halaman selesai dimuat
        setTimeout(triggerSnap, 500);
    }
});
</script>

<?= $this->endSection() ?>

