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
        'stock_restored',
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

    /**
     * Mengembalikan stok berdasarkan produk_id / bundle_components (dengan fallback nama produk untuk data lama).
     * Harus dipanggil di dalam transaksi DB setelah klaim stock_restored = 1 secara atomik.
     */
    public function restockByPesananId(int $pesananId): void
    {
        $details = $this->db->table('pesanan_detail')
            ->where('pesanan_id', $pesananId)
            ->get()
            ->getResultArray();

        foreach ($details as $dp) {
            $qty = max(0, (int) ($dp['qty'] ?? 0));
            if ($qty <= 0) {
                continue;
            }

            if (!empty($dp['bundle_components'])) {
                $components = json_decode((string) $dp['bundle_components'], true);
                if (is_array($components)) {
                    foreach ($components as $comp) {
                        $cProdId = (int) ($comp['produk_id'] ?? 0);
                        $cQty    = max(0, (int) ($comp['qty'] ?? 0));
                        if ($cProdId > 0 && $cQty > 0) {
                            $this->db->query(
                                'UPDATE produk SET stok = stok + ? WHERE id = ?',
                                [$cQty, $cProdId]
                            );
                        }
                    }
                    continue;
                }
            }

            $produkId = (int) ($dp['produk_id'] ?? 0);
            if ($produkId > 0) {
                $this->db->query(
                    'UPDATE produk SET stok = stok + ? WHERE id = ?',
                    [$qty, $produkId]
                );
                continue;
            }

            // Fallback untuk pesanan lama sebelum kolom produk_id / bundle_components tersedia
            $cleanName = trim((string) preg_replace('/^\[UPGRADE[^\]]*\]\s*/i', '', (string) ($dp['produk_name'] ?? '')));
            if ($cleanName !== '') {
                $produk = $this->db->table('produk')
                    ->select('id')
                    ->where('nama_produk', $cleanName)
                    ->get()
                    ->getRowArray();
                if ($produk) {
                    $this->db->query(
                        'UPDATE produk SET stok = stok + ? WHERE id = ?',
                        [$qty, (int) $produk['id']]
                    );
                }
            }
        }
    }
}
