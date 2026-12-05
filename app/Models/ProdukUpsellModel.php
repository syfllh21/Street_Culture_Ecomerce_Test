<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukUpsellModel extends Model
{
    protected $table = 'produk_upsell';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;

    protected $allowedFields = [
        'produk_id_asal',
        'produk_id_tujuan',
        'tingkatan_asal',
        'tingkatan_tujuan',
        'keunggulan_bahan',
        'selisih_harga',
        'is_active',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    /**
     * Mengambil daftar konfigurasi upselling lengkap dengan detail produk asal dan produk tujuan.
     */
    public function getWithProductDetails()
    {
        return $this->select('
                produk_upsell.*,
                pa.nama_produk as nama_produk_asal,
                pa.gambar as gambar_asal,
                pa.harga as harga_asal,
                pa.bahan as bahan_asal,
                pa.tingkatan as tingkatan_asal_db,
                ka.nama_kategori as kategori_asal,
                pt.nama_produk as nama_produk_tujuan,
                pt.gambar as gambar_tujuan,
                pt.harga as harga_tujuan,
                pt.bahan as bahan_tujuan,
                pt.tingkatan as tingkatan_tujuan_db,
                pt.stok as stok_tujuan,
                kt.nama_kategori as kategori_tujuan
            ')
            ->join('produk pa', 'pa.id = produk_upsell.produk_id_asal', 'inner')
            ->join('kategori ka', 'ka.id = pa.id_kategori', 'left')
            ->join('produk pt', 'pt.id = produk_upsell.produk_id_tujuan', 'inner')
            ->join('kategori kt', 'kt.id = pt.id_kategori', 'left')
            ->orderBy('produk_upsell.id', 'DESC')
            ->findAll();
    }

    /**
     * Mencari tawaran upselling aktif untuk suatu produk asal, dengan memastikan stok produk target > 0.
     */
    public function findActiveUpsellForProduct(int $produkIdAsal)
    {
        return $this->select('
                produk_upsell.*,
                pa.nama_produk as nama_produk_asal,
                pa.gambar as gambar_asal,
                pa.harga as harga_asal,
                pa.bahan as bahan_asal,
                pa.tingkatan as tingkatan_asal_db,
                pa.id_kategori as id_kategori_asal,
                pt.id as target_id,
                pt.nama_produk as nama_produk_tujuan,
                pt.gambar as gambar_tujuan,
                pt.harga as harga_tujuan,
                pt.bahan as bahan_tujuan,
                pt.tingkatan as tingkatan_tujuan_db,
                pt.stok as stok_tujuan,
                pt.id_kategori as id_kategori_tujuan
            ')
            ->join('produk pa', 'pa.id = produk_upsell.produk_id_asal', 'inner')
            ->join('produk pt', 'pt.id = produk_upsell.produk_id_tujuan', 'inner')
            ->where('produk_upsell.produk_id_asal', $produkIdAsal)
            ->where('produk_upsell.is_active', 1)
            ->where('pt.stok >', 0)
            ->first();
    }

    /**
     * Mengambil rekomendasi upselling dinamis & personal untuk seorang pelanggan:
     * 1. Prioritas Utama: Cari relasi aktif di tabel produk_upsell berdasarkan produk yang pernah dibeli
     *    pelanggan pada pesanan berstatus Selesai / Lunas.
     * 2. Prioritas Cadangan (Fallback 1): Jika belum ada relasi khusus atau slot belum penuh (kurang dari limit),
     *    gunakan 3 Slot Rekomendasi Utama yang diatur Admin di Engine Upselling (tabel settings).
     * 3. Prioritas Cadangan (Fallback 2): Jika masih kurang dari limit, ambil produk bertingkat
     *    tertinggi (Eksklusif/Premium) dengan stok aktif.
     *
     * @param int|null $userId ID akun pelanggan yang sedang login (bisa null jika tamu)
     * @param int $limit Jumlah maksimum rekomendasi (default: 3)
     * @return array Daftar produk rekomendasi siap tampil
     */
    public function getRecommendationsByUserId(?int $userId = null, int $limit = 3): array
    {
        $recommendations = [];
        $addedProductIds = [];
        $purchasedProductIds = [];

        // 1. Ambil seluruh product_id dari pesanan pelanggan yang berstatus 'Selesai' / 'Lunas'
        if (!empty($userId)) {
            $purchasedRows = $this->db->table('pesanan p')
                ->select('pr.id as product_id, pd.produk_name')
                ->join('pesanan_detail pd', 'pd.pesanan_id = p.id', 'inner')
                ->join('produk pr', 'TRIM(pr.nama_produk) = TRIM(pd.produk_name)', 'inner')
                ->where('p.user_id', $userId)
                ->whereIn('LOWER(p.status)', ['selesai', 'lunas', 'success'])
                ->get()->getResultArray();

            foreach ($purchasedRows as $row) {
                if (!empty($row['product_id'])) {
                    $purchasedProductIds[] = (int) $row['product_id'];
                }
            }
            $purchasedProductIds = array_unique($purchasedProductIds);
        }

        // 2. LOGIKA UTAMA: Cari relasi aktif di tabel produk_upsell yang cocok dengan produk yang pernah dibeli
        if (!empty($purchasedProductIds)) {
            $upsellRows = $this->db->table('produk_upsell pu')
                ->select('
                    pt.id,
                    pt.nama_produk,
                    pt.harga,
                    COALESCE(pu.keunggulan_bahan, pt.bahan) as bahan,
                    pt.gambar,
                    pt.tingkatan,
                    pt.stok,
                    pu.selisih_harga,
                    pa.nama_produk as nama_produk_asal
                ')
                ->join('produk pa', 'pa.id = pu.produk_id_asal', 'inner')
                ->join('produk pt', 'pt.id = pu.produk_id_tujuan', 'inner')
                ->whereIn('pu.produk_id_asal', $purchasedProductIds)
                ->where('pu.is_active', 1)
                ->where('pt.stok >', 0)
                ->orderBy('pu.id', 'DESC')
                ->get()->getResultArray();

            foreach ($upsellRows as $item) {
                $targetId = (int) $item['id'];
                if (!in_array($targetId, $addedProductIds, true)) {
                    $recommendations[] = $item;
                    $addedProductIds[] = $targetId;

                    if (count($recommendations) >= $limit) {
                        return array_slice($recommendations, 0, $limit);
                    }
                }
            }
        }

        // 3. LOGIKA FALLBACK 1: Ambil dari Pengaturan 3 Slot Utama Engine Upselling (Settings)
        if (count($recommendations) < $limit) {
            $settingModel = new \App\Models\SettingModel();
            $slot1 = (int) $settingModel->getSetting('upsell_selesai_produk_1');
            $slot2 = (int) $settingModel->getSetting('upsell_selesai_produk_2');
            $slot3 = (int) $settingModel->getSetting('upsell_selesai_produk_3');
            $configuredSlots = array_filter([$slot1, $slot2, $slot3]);

            if (!empty($configuredSlots)) {
                $produkModel = new \App\Models\ProdukModel();
                $slotProducts = $produkModel
                    ->select('id, nama_produk, harga, bahan, gambar, tingkatan, stok')
                    ->whereIn('id', $configuredSlots)
                    ->where('stok >', 0)
                    ->findAll();

                $slotMap = [];
                foreach ($slotProducts as $sp) {
                    $slotMap[(int)$sp['id']] = $sp;
                }

                foreach ($configuredSlots as $slotId) {
                    if (isset($slotMap[$slotId]) && !in_array($slotId, $addedProductIds, true)) {
                        $recommendations[] = $slotMap[$slotId];
                        $addedProductIds[] = $slotId;

                        if (count($recommendations) >= $limit) {
                            return array_slice($recommendations, 0, $limit);
                        }
                    }
                }
            }
        }

        // 4. LOGIKA FALLBACK 2: Ambil produk bertingkat tertinggi (Eksklusif/Premium) dengan stok aktif
        if (count($recommendations) < $limit) {
            $produkModel = new \App\Models\ProdukModel();
            $builder = $produkModel
                ->select('id, nama_produk, harga, bahan, gambar, tingkatan, stok')
                ->where('stok >', 0);

            if (!empty($addedProductIds)) {
                $builder->whereNotIn('id', $addedProductIds);
            }

            $fallbacks = $builder
                ->orderBy("FIELD(tingkatan, 'eksklusif', 'premium', 'reguler')", '', false)
                ->orderBy('harga', 'DESC')
                ->limit($limit - count($recommendations))
                ->findAll();

            foreach ($fallbacks as $fb) {
                $fbId = (int) $fb['id'];
                if (!in_array($fbId, $addedProductIds, true)) {
                    $recommendations[] = $fb;
                    $addedProductIds[] = $fbId;

                    if (count($recommendations) >= $limit) {
                        break;
                    }
                }
            }
        }

        return array_slice($recommendations, 0, $limit);
    }
}

