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

        <button type="button" id="btnPayMidtrans" class="btn-pay-now mb-3">
            BAYAR SEKARANG
        </button>

        <div>
            <a href="<?= base_url('dashboard/riwayat') ?>" class="text-muted text-decoration-none small">
                &larr; Kembali ke Riwayat Pesanan
            </a>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const snapToken = "<?= $snapToken ?>";
    const pesananId = "<?= $pesanan['id'] ?>";
    const baseUrl = "<?= base_url() ?>";

    function triggerSnap() {
        if (!snapToken) {
            alert("Token pembayaran tidak ditemukan. Silakan hubungi admin.");
            return;
        }

        // Mode Mock Simulator Lokal
        if (snapToken.startsWith('MOCK-SNAP-TOKEN-')) {
            if (confirm("Simulasi Midtrans Sandbox:\n\nKlik OK untuk mensimulasikan Pembayaran Berhasil (Settlement).")) {
                fetch(`${baseUrl}/api/payment/notification`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        order_id: "<?= $pesanan['midtrans_order_id'] ?>",
                        status_code: "200",
                        gross_amount: "<?= (int)$pesanan['total'] ?>",
                        signature_key: "MOCK-SIGNATURE",
                        transaction_status: "settlement",
                        payment_type: "qris"
                    })
                }).then(() => {
                    window.location.href = `${baseUrl}/order/success/${pesananId}`;
                }).catch(() => {
                    window.location.href = `${baseUrl}/order/success/${pesananId}`;
                });
            }
            return;
        }

        window.snap.pay(snapToken, {
            onSuccess: function (result) {
                // Sinkronkan status pesanan ke database sebelum redirect
                fetch('<?= base_url('payment/finish') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        order_id: (result && result.order_id) ? result.order_id : "<?= $pesanan['midtrans_order_id'] ?>",
                        pesanan_id: pesananId,
                        transaction_status: (result && result.transaction_status) ? result.transaction_status : 'settlement',
                        status_code: (result && result.status_code) ? result.status_code : '200',
                        payment_type: (result && result.payment_type) ? result.payment_type : 'midtrans',
                        transaction_id: (result && result.transaction_id) ? result.transaction_id : '',
                        gross_amount: (result && result.gross_amount) ? result.gross_amount : "<?= (int)$pesanan['total'] ?>"
                    })
                })
                .then(res => res.json())
                .then(resData => {
                    window.location.href = resData.redirect_url || '<?= base_url('order/success/' . $pesanan['id']) ?>';
                })
                .catch(() => {
                    window.location.href = '<?= base_url('order/success/' . $pesanan['id']) ?>';
                });
            },
            onPending: function (result) {
                fetch('<?= base_url('payment/finish') ?>', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        order_id: (result && result.order_id) ? result.order_id : "<?= $pesanan['midtrans_order_id'] ?>",
                        pesanan_id: pesananId,
                        transaction_status: 'pending'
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

    document.getElementById('btnPayMidtrans').addEventListener('click', triggerSnap);

    // Auto trigger saat halaman selesai dimuat
    setTimeout(triggerSnap, 500);
});
</script>

<?= $this->endSection() ?>

