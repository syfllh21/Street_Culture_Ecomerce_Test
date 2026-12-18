<?php

namespace App\Models;

use CodeIgniter\Model;

class TransaksiPembayaranModel extends Model
{
    protected $table            = 'transaksi_pembayaran';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'pesanan_id',
        'midtrans_order_id',
        'midtrans_transaction_id',
        'payment_type',
        'gross_amount',
        'transaction_status',
        'settlement_time',
        'raw_response',
        'created_at'
    ];

    protected $useTimestamps = false;

    /**
     * Catat status transaksi dari Midtrans sekali saja per (order_id, status).
     * Notifikasi ulang / klik sinkronisasi berulang tidak menggandakan log (unique key uk_transaksi_order_status).
     *
     * @param array<string, mixed> $gateway Payload / hasil Transaction::status() dari Midtrans
     */
    public function logGatewayStatus(int $pesananId, string $orderId, array $gateway): void
    {
        $status = strtolower((string) ($gateway['transaction_status'] ?? ''));
        if ($orderId === '' || $status === '') {
            return;
        }

        $settlement = !empty($gateway['settlement_time']) ? strtotime((string) $gateway['settlement_time']) : false;

        $this->ignore(true)->insert([
            'pesanan_id'              => $pesananId,
            'midtrans_order_id'       => $orderId,
            'midtrans_transaction_id' => (string) ($gateway['transaction_id'] ?? ''),
            'payment_type'            => (string) ($gateway['payment_type'] ?? 'midtrans'),
            'gross_amount'            => (float) ($gateway['gross_amount'] ?? 0),
            'transaction_status'      => $status,
            'settlement_time'         => $settlement ? date('Y-m-d H:i:s', $settlement) : null,
            'raw_response'            => json_encode($gateway),
            'created_at'              => date('Y-m-d H:i:s'),
        ]);
    }
}
