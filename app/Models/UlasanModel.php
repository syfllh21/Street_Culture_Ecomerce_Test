<?php

namespace App\Models;

use CodeIgniter\Model;

class UlasanModel extends Model
{
    protected $table            = 'ulasan';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields    = [
        'pesanan_id',
        'produk_id',
        'user_id',
        'rating',
        'komentar',
        'created_at'
    ];

    protected $useTimestamps = false;

    /**
     * Ambil daftar ulasan untuk suatu produk tertentu, terurut dari yang terbaru
     */
    public function getUlasanByProduk(int $produkId, int $limit = 20): array
    {
        return $this->select('ulasan.*, users.name as user_name, users.email as user_email')
            ->join('users', 'users.id = ulasan.user_id', 'left')
            ->where('ulasan.produk_id', $produkId)
            ->orderBy('ulasan.created_at', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    /**
     * Hitung ringkasan rata-rata rating (skor 1-5) dan total ulasan produk
     */
    public function getRatingSummary(int $produkId): array
    {
        $row = $this->selectAvg('rating', 'avg_rating')
            ->selectCount('id', 'total_ulasan')
            ->where('produk_id', $produkId)
            ->first();

        $avg = !empty($row['avg_rating']) ? round((float) $row['avg_rating'], 1) : 0.0;
        $total = !empty($row['total_ulasan']) ? (int) $row['total_ulasan'] : 0;

        return [
            'avg_rating'   => $avg,
            'total_ulasan' => $total,
        ];
    }
}

