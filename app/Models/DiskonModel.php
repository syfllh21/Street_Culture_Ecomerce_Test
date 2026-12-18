<?php

namespace App\Models;

use CodeIgniter\Model;

class DiskonModel extends Model
{
    protected $table = 'diskon';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama_promo',
        'tipe_diskon',
        'nilai_diskon',
        'tanggal_mulai',
        'tanggal_selesai',
        'is_active',
    ];

    protected $useTimestamps = false;

    /**
     * Mengambil daftar produk yang terhubung ke satu program diskon
     */
    public function getProdukByDiskonId(int $diskonId): array
    {
        return $this->db->table('diskon_produk dp')
            ->select('p.id, p.nama_produk, p.harga, p.gambar')
            ->join('produk p', 'p.id = dp.produk_id')
            ->where('dp.diskon_id', $diskonId)
            ->get()
            ->getResultArray();
    }

    /**
     * Produk terhubung untuk banyak diskon sekaligus (satu query), dikelompokkan per diskon_id.
     *
     * @param list<int> $diskonIds
     * @return array<int, list<array<string, mixed>>>
     */
    public function getProdukByDiskonIds(array $diskonIds): array
    {
        if ($diskonIds === []) {
            return [];
        }

        $rows = $this->db->table('diskon_produk dp')
            ->select('dp.diskon_id, p.id, p.nama_produk, p.harga, p.gambar')
            ->join('produk p', 'p.id = dp.produk_id')
            ->whereIn('dp.diskon_id', $diskonIds)
            ->get()
            ->getResultArray();

        $grouped = [];
        foreach ($rows as $row) {
            $grouped[(int) $row['diskon_id']][] = $row;
        }

        return $grouped;
    }

    /**
     * Hubungkan daftar produk ke diskon
     */
    public function syncProduk(int $diskonId, array $produkIds): void
    {
        $this->db->table('diskon_produk')->where('diskon_id', $diskonId)->delete();

        if (!empty($produkIds)) {
            $batch = [];
            foreach ($produkIds as $pId) {
                $batch[] = [
                    'diskon_id' => $diskonId,
                    'produk_id' => (int) $pId,
                ];
            }
            $this->db->table('diskon_produk')->insertBatch($batch);
        }
    }

    /**
     * Mengecek apakah ada produk yang sudah memiliki diskon aktif pada rentang tanggal bertabrakan (overlapping).
     *
     * Logika overlap interval: (Start_Date_Input <= End_Date_Existing) AND (End_Date_Input >= Start_Date_Existing)
     *
     * @param array $produkIds Daftar ID produk yang akan dicek
     * @param string $tglMulai Tanggal mulai input (Y-m-d)
     * @param string $tglSelesai Tanggal selesai input (Y-m-d)
     * @param int|null $excludeDiskonId ID diskon yang dikecualikan (misal saat toggle/update)
     * @return array|null Mengembalikan daftar rekaman bentrok jika ditemukan, atau null jika aman.
     */
    public function checkOverlap(array $produkIds, string $tglMulai, string $tglSelesai, ?int $excludeDiskonId = null): ?array
    {
        if (empty($produkIds)) {
            return null;
        }

        $builder = $this->db->table('diskon_produk dp')
            ->select('d.id as diskon_id, d.nama_promo, d.tanggal_mulai, d.tanggal_selesai, p.id as produk_id, p.nama_produk')
            ->join('diskon d', 'd.id = dp.diskon_id')
            ->join('produk p', 'p.id = dp.produk_id')
            ->where('d.is_active', 1)
            ->whereIn('dp.produk_id', array_map('intval', $produkIds))
            ->where('d.tanggal_mulai <=', $tglSelesai)
            ->where('d.tanggal_selesai >=', $tglMulai);

        if ($excludeDiskonId !== null) {
            $builder->where('d.id !=', (int) $excludeDiskonId);
        }

        $conflicts = $builder->get()->getResultArray();
        return !empty($conflicts) ? $conflicts : null;
    }
}
