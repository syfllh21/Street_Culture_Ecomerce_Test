<?php

use Tests\Support\StreetCultureTestCase;

/**
 * @internal
 */
final class PaymentFlowTest extends StreetCultureTestCase
{
    private const TEST_SERVER_KEY = 'SB-Mid-server-FEATURE-TEST-KEY';

    private function createPendingOrder(int $userId, float $total, string $midtransOrderId): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('pesanan')->insert([
            'user_id'           => $userId,
            'tanggal'           => date('Y-m-d'),
            'nama_pelanggan'    => 'Buyer Satu',
            'email_pelanggan'   => 'buyer1@test.local',
            'nomor_telepon'     => '081234567890',
            'alamat_lengkap'    => 'Jl. Asia Afrika No. 1',
            'kota'              => 'Bandung',
            'total'             => $total,
            'midtrans_order_id' => $midtransOrderId,
            'status'            => 'pending',
            'stock_restored'    => 0,
            'nomor_resi'        => '-',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        return (int) $this->db->insertID();
    }

    private function sign(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderId . $statusCode . $grossAmount . self::TEST_SERVER_KEY);
    }

    public function testWebhookRejectsMockBypassAndMissingSignature(): void
    {
        $this->injectMidtransConfig(self::TEST_SERVER_KEY);
        $this->createPendingOrder($this->fixtures['buyer1'], 130000, 'MOCK-999-1700000000');

        $result = $this->withBodyFormat('json')->post('api/payment/notification', [
            'order_id'           => 'MOCK-999-1700000000',
            'status_code'        => '200',
            'gross_amount'       => '130000.00',
            'signature_key'      => 'MOCK-SIGNATURE',
            'transaction_status' => 'settlement',
        ]);

        $result->assertStatus(403);
    }

    public function testWebhookRejectsInvalidSignature(): void
    {
        $this->injectMidtransConfig(self::TEST_SERVER_KEY);
        $orderId = 'SC-101-1700000001';
        $pesananId = $this->createPendingOrder($this->fixtures['buyer1'], 130000, $orderId);

        $result = $this->withBodyFormat('json')->post('api/payment/notification', [
            'order_id'           => $orderId,
            'status_code'        => '200',
            'gross_amount'       => '130000.00',
            'signature_key'      => 'signature-palsu',
            'transaction_status' => 'settlement',
        ]);

        $result->assertStatus(403);
        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('pending', $order['status']);
    }

    public function testWebhookRejectsGrossAmountMismatch(): void
    {
        $this->injectMidtransConfig(self::TEST_SERVER_KEY);
        $orderId   = 'SC-102-1700000002';
        $pesananId = $this->createPendingOrder($this->fixtures['buyer1'], 130000, $orderId);

        // Signature valid untuk 1000.00, tetapi total pesanan adalah 130000
        $result = $this->withBodyFormat('json')->post('api/payment/notification', [
            'order_id'           => $orderId,
            'status_code'        => '200',
            'gross_amount'       => '1000.00',
            'signature_key'      => $this->sign($orderId, '200', '1000.00'),
            'transaction_status' => 'settlement',
        ]);

        $result->assertStatus(400);
        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('pending', $order['status']);
    }

    public function testWebhookSettlementMarksPaidAndCannotBeDowngradedByExpire(): void
    {
        $this->injectMidtransConfig(self::TEST_SERVER_KEY);
        $orderId   = 'SC-103-1700000003';
        $pesananId = $this->createPendingOrder($this->fixtures['buyer1'], 130000, $orderId);

        $this->db->table('pesanan_detail')->insert([
            'pesanan_id'  => $pesananId,
            'produk_id'   => $this->fixtures['regular'],
            'produk_name' => 'Regular Tee',
            'gambar'      => 'regular.png',
            'harga'       => 130000,
            'qty'         => 1,
            'size'        => 'L',
        ]);

        $res1 = $this->withBodyFormat('json')->post('api/payment/notification', [
            'order_id'           => $orderId,
            'status_code'        => '200',
            'gross_amount'       => '130000.00',
            'signature_key'      => $this->sign($orderId, '200', '130000.00'),
            'transaction_status' => 'settlement',
            'fraud_status'       => 'accept',
        ]);
        $res1->assertStatus(200);

        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('lunas', $order['status']);

        // Notifikasi expire yang datang belakangan tidak boleh membatalkan pesanan lunas atau menambah stok
        $res2 = $this->withBodyFormat('json')->post('api/payment/notification', [
            'order_id'           => $orderId,
            'status_code'        => '202',
            'gross_amount'       => '130000.00',
            'signature_key'      => $this->sign($orderId, '202', '130000.00'),
            'transaction_status' => 'expire',
        ]);
        $res2->assertStatus(200);

        $orderAfter = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('lunas', $orderAfter['status']);
        $this->assertSame(0, (int) $orderAfter['stock_restored']);

        $prod = $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray();
        $this->assertSame(5, (int) $prod['stok']);
    }

    public function testWebhookExpireRestocksSingleBundleAndUpgradeExactlyOnce(): void
    {
        $this->injectMidtransConfig(self::TEST_SERVER_KEY);
        $orderId   = 'SC-104-1700000004';
        $pesananId = $this->createPendingOrder($this->fixtures['buyer1'], 380000, $orderId);

        // Item 1: Single item dengan produk_id (qty 2)
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id'  => $pesananId,
            'produk_id'   => $this->fixtures['regular'],
            'produk_name' => 'Regular Tee',
            'gambar'      => 'regular.png',
            'harga'       => 130000,
            'qty'         => 2,
            'size'        => 'L',
        ]);

        // Item 2: Bundle item dengan bundle_components JSON (companion qty 1)
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id'        => $pesananId,
            'produk_id'         => null,
            'produk_name'       => 'PAKET STREET (Street Cap)',
            'gambar'            => 'bundle.png',
            'harga'             => 90000,
            'qty'               => 1,
            'size'              => 'M',
            'bundle_components' => json_encode([
                ['produk_id' => $this->fixtures['companion'], 'qty' => 1],
            ]),
        ]);

        // Item 3: Upgrade item legacy (produk_id null + prefix [UPGRADE PREMIUM])
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id'  => $pesananId,
            'produk_id'   => null,
            'produk_name' => '[UPGRADE PREMIUM] Premium Heavyweight Tee',
            'gambar'      => 'premium.png',
            'harga'       => 30000,
            'qty'         => 1,
            'size'        => 'L',
        ]);

        $payload = [
            'order_id'           => $orderId,
            'status_code'        => '202',
            'gross_amount'       => '380000.00',
            'signature_key'      => $this->sign($orderId, '202', '380000.00'),
            'transaction_status' => 'expire',
        ];

        // Webhook expire pertama -> restock semua item dan set stock_restored = 1
        $res1 = $this->withBodyFormat('json')->post('api/payment/notification', $payload);
        $res1->assertStatus(200);

        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('dibatalkan', $order['status']);
        $this->assertSame(1, (int) $order['stock_restored']);

        $this->assertSame(7, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);
        $this->assertSame(3, (int) $this->db->table('produk')->where('id', $this->fixtures['companion'])->get()->getRowArray()['stok']);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['premium'])->get()->getRowArray()['stok']);

        // Webhook expire kedua (duplikat) -> IDEMPOTEN, stok TIDAK boleh bertambah lagi
        $res2 = $this->withBodyFormat('json')->post('api/payment/notification', $payload);
        $res2->assertStatus(200);

        $this->assertSame(7, (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok']);
        $this->assertSame(3, (int) $this->db->table('produk')->where('id', $this->fixtures['companion'])->get()->getRowArray()['stok']);
        $this->assertSame(4, (int) $this->db->table('produk')->where('id', $this->fixtures['premium'])->get()->getRowArray()['stok']);
    }

    public function testPaymentFinishRejectsUnauthenticatedOtherUserAndSpoofedClientStatus(): void
    {
        $orderId   = 'SC-105-1700000005';
        $pesananId = $this->createPendingOrder($this->fixtures['buyer1'], 130000, $orderId);

        // 1. Tanpa login -> ditolak oleh filter auth:user (redirect /login)
        $guestRes = $this->postWithCsrf('payment/finish', [
            'order_id'           => $orderId,
            'pesanan_id'         => $pesananId,
            'transaction_status' => 'settlement',
        ]);
        $guestRes->assertRedirectTo('/login');

        // 2. Login sebagai buyer2 (bukan pemilik pesanan) -> 403 Forbidden
        $otherRes = $this->postWithCsrf(
            'payment/finish',
            [
                'order_id'           => $orderId,
                'pesanan_id'         => $pesananId,
                'transaction_status' => 'settlement',
            ],
            $this->buyerSession('buyer2'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $otherRes->assertStatus(403);

        // 3. Login sebagai pemilik (buyer1) dan mencoba spoof status settlement tanpa API Midtrans valid -> tetap pending
        $ownerRes = $this->postWithCsrf(
            'payment/finish',
            [
                'order_id'           => $orderId,
                'pesanan_id'         => $pesananId,
                'transaction_status' => 'settlement',
            ],
            $this->buyerSession('buyer1'),
            ['X-Requested-With' => 'XMLHttpRequest']
        );
        $ownerRes->assertStatus(200);
        $json = json_decode((string) $ownerRes->getJSON(), true);
        $this->assertFalse($json['success'] ?? true);

        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('pending', $order['status']);
    }

    public function testOrderSuccessRequiresLoginOwnershipAndIgnoresQueryStatus(): void
    {
        $orderId   = 'SC-106-1700000006';
        $pesananId = $this->createPendingOrder($this->fixtures['buyer1'], 130000, $orderId);

        // 1. Guest -> redirect ke login
        $guestRes = $this->get("order/success/{$pesananId}?transaction_status=settlement");
        $guestRes->assertRedirectTo('/login');

        // 2. User lain (buyer2) -> tidak boleh melihat detail pesanan buyer1
        $otherRes = $this->withSession($this->buyerSession('buyer2'))
            ->get("order/success/{$pesananId}?transaction_status=settlement");
        $otherRes->assertRedirect();

        // 3. Pemilik asli dengan query ?transaction_status=settlement -> status di DB tetap pending!
        $ownerRes = $this->withSession($this->buyerSession('buyer1'))
            ->get("order/success/{$pesananId}?transaction_status=settlement");
        $ownerRes->assertStatus(200);

        $order = $this->db->table('pesanan')->where('id', $pesananId)->get()->getRowArray();
        $this->assertSame('pending', $order['status']);
    }
}

