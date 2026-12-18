<?php

use Tests\Support\StreetCultureTestCase;

/**
 * Hasil review 18 Desember 2026: pembayaran terlambat, refund, log ganda, dan transisi status admin.
 *
 * @internal
 */
final class PaymentGuardsTest extends StreetCultureTestCase
{
    private const SERVER_KEY = 'SB-Mid-server-GUARD-TEST-KEY';

    private function order(string $status, string $midtransOrderId, int $stockRestored = 0): int
    {
        $now = date('Y-m-d H:i:s');
        $this->db->table('pesanan')->insert([
            'user_id'           => $this->fixtures['buyer1'],
            'tanggal'           => date('Y-m-d'),
            'nama_pelanggan'    => 'Buyer Satu',
            'total'             => 130000,
            'midtrans_order_id' => $midtransOrderId,
            'status'            => $status,
            'stock_restored'    => $stockRestored,
            'nomor_resi'        => '-',
            'created_at'        => $now,
            'updated_at'        => $now,
        ]);

        return (int) $this->db->insertID();
    }

    private function webhook(string $orderId, string $transactionStatus, string $statusCode = '200'): \CodeIgniter\Test\TestResponse
    {
        $this->injectMidtransConfig(self::SERVER_KEY);

        return $this->withBodyFormat('json')->post('api/payment/notification', [
            'order_id'           => $orderId,
            'status_code'        => $statusCode,
            'gross_amount'       => '130000.00',
            'signature_key'      => hash('sha512', $orderId . $statusCode . '130000.00' . self::SERVER_KEY),
            'transaction_status' => $transactionStatus,
            'transaction_id'     => 'trx-' . $transactionStatus,
            'payment_type'       => 'qris',
        ]);
    }

    private function row(int $id): array
    {
        return $this->db->table('pesanan')->where('id', $id)->get()->getRowArray();
    }

    public function testSettlementAfterCancelDoesNotReviveOrderButFlagsRefund(): void
    {
        $id = $this->order('dibatalkan', 'SC-900-1', 1);

        $this->webhook('SC-900-1', 'settlement')->assertStatus(200);

        $row = $this->row($id);
        $this->assertSame('dibatalkan', $row['status']);
        $this->assertSame('paid_after_cancel', $row['payment_flag']);
    }

    public function testRefundAndChargebackOnPaidOrderAreFlaggedWithoutChangingStatus(): void
    {
        $id = $this->order('lunas', 'SC-901-1');

        $this->webhook('SC-901-1', 'refund')->assertStatus(200);
        $this->assertSame('lunas', $this->row($id)['status']);
        $this->assertSame('refund', $this->row($id)['payment_flag']);

        $this->webhook('SC-901-1', 'chargeback')->assertStatus(200);
        $this->assertSame('chargeback', $this->row($id)['payment_flag']);
    }

    public function testRepeatedNotificationLogsOnlyOncePerStatus(): void
    {
        $this->order('pending', 'SC-902-1');

        $this->webhook('SC-902-1', 'settlement')->assertStatus(200);
        $this->webhook('SC-902-1', 'settlement')->assertStatus(200);

        $this->assertSame(1, $this->db->table('transaksi_pembayaran')->where('midtrans_order_id', 'SC-902-1')->countAllResults());
    }

    public function testCancelAfterPaidIsFlaggedNotCancelled(): void
    {
        $id = $this->order('lunas', 'SC-903-1');

        $this->webhook('SC-903-1', 'cancel')->assertStatus(200);

        $this->assertSame('lunas', $this->row($id)['status']);
        $this->assertSame('voided_after_paid', $this->row($id)['payment_flag']);
    }

    public function testAdminCannotSkipStatusSequence(): void
    {
        $id    = $this->order('pending', 'SC-904-1');
        $admin = $this->adminSession();
        $ajax  = ['X-Requested-With' => 'XMLHttpRequest'];

        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $id, 'status' => 'selesai'], $admin, $ajax)->assertStatus(400);
        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $id, 'status' => 'dikirim', 'nomor_resi' => 'JD0123456789'], $admin, $ajax)->assertStatus(400);
        $this->assertSame('pending', $this->row($id)['status']);

        $paid = $this->order('lunas', 'SC-904-2');
        $this->postWithCsrf('admin/pesanan/updateStatus', ['id' => $paid, 'status' => 'pending'], $admin, $ajax)->assertStatus(400);
        $this->assertSame('lunas', $this->row($paid)['status']);
    }

    public function testAdminCannotCreateManualOrder(): void
    {
        $this->postWithCsrf(
            'admin/pesanan/store',
            ['tanggal' => date('Y-m-d'), 'total' => 999999, 'status' => 'lunas'],
            $this->adminSession(),
            ['X-Requested-With' => 'XMLHttpRequest']
        )->assertStatus(400);

        $this->assertSame(0, $this->db->table('pesanan')->countAllResults());
    }

    public function testAdminCannotDeletePaidOrder(): void
    {
        $id = $this->order('selesai', 'SC-905-1');

        $this->postWithCsrf('admin/pesanan/delete', ['id' => $id], $this->adminSession(), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(400);

        $this->assertNotNull($this->row($id));
    }

    public function testDeletingPendingOrderRestoresReservedStock(): void
    {
        $id = $this->order('pending', 'SC-906-1');
        $this->db->table('pesanan_detail')->insert([
            'pesanan_id'  => $id,
            'produk_id'   => $this->fixtures['regular'],
            'produk_name' => 'Regular Tee',
            'harga'       => 130000,
            'qty'         => 2,
            'size'        => 'L',
        ]);
        $before = (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok'];

        $this->postWithCsrf('admin/pesanan/delete', ['id' => $id], $this->adminSession(), ['X-Requested-With' => 'XMLHttpRequest'])
            ->assertStatus(200);

        $after = (int) $this->db->table('produk')->where('id', $this->fixtures['regular'])->get()->getRowArray()['stok'];
        $this->assertSame($before + 2, $after);
    }
}
