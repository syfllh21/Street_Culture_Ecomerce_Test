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
}

