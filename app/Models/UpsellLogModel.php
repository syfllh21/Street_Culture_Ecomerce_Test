<?php

namespace App\Models;

use CodeIgniter\Model;

class UpsellLogModel extends Model
{
    protected $table = 'upsell_log';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'pesanan_asal_id',
        'pesanan_baru_id',
        'produk_upsell_id',
        'user_id',
        'status',
        'created_at',
        'responded_at'
    ];

    protected $useTimestamps = false;

    /**
     * Cek apakah pesanan tertentu sudah memiliki riwayat tawaran upselling.
     */
    public function getLogByPesanan(int $pesananId)
    {
        return $this->where('pesanan_asal_id', $pesananId)->first();
    }

    /**
     * Catat penawaran awal upselling saat halaman pesanan sukses dibuka.
     */
    public function logOffer(int $pesananId, int $produkUpsellId, int $userId): int
    {
        $existing = $this->getLogByPesanan($pesananId);
        if ($existing) {
            return (int) $existing['id'];
        }

        $this->insert([
            'pesanan_asal_id'  => $pesananId,
            'pesanan_baru_id'  => null,
            'produk_upsell_id' => $produkUpsellId,
            'user_id'          => $userId,
            'status'           => 'offered',
            'created_at'       => date('Y-m-d H:i:s'),
            'responded_at'     => null
        ]);

        return (int) $this->getInsertID();
    }

    /**
     * Perbarui respon pelanggan (accepted / rejected) terhadap penawaran upselling.
     */
    public function recordResponse(int $pesananId, string $status, ?int $pesananBaruId = null): bool
    {
        $existing = $this->getLogByPesanan($pesananId);
        if (!$existing) {
            return false;
        }

        return $this->update($existing['id'], [
            'status'          => $status,
            'pesanan_baru_id' => $pesananBaruId,
            'responded_at'    => date('Y-m-d H:i:s')
        ]);
    }
}

