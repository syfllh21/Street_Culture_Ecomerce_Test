<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananModel extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'user_id',
        'tanggal',
        'total',
        'status',
        'nama_pelanggan',
        'email_pelanggan',
        'nomor_telepon',
        'alamat_lengkap',
        'kota',
        'nomor_resi',
        'catatan_pembayaran',
        'bukti_pembayaran',
        'midtrans_order_id',
        'midtrans_snap_token'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    public function getPesananByUser($userId)
    {
        return $this->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();
    }

    public function getPenjualanPerBulan()
    {
        // Mendapatkan data tahun berjalan
        $currentYear = date('Y');

        return $this->select('MONTH(tanggal) as bulan, SUM(total) as total')
            ->where('status', 'lunas')
            ->where('YEAR(tanggal)', $currentYear)
            ->groupBy('MONTH(tanggal)')
            ->orderBy('MONTH(tanggal)', 'ASC')
            ->findAll();
    }
}
