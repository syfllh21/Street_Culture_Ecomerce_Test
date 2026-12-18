<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama_produk',
        'harga',
        'stok',
        'id_kategori',
        'gambar',
        'foto_belakang',
        'foto_detail',
        'gambar2',
        'gambar3',
        'gambar4',
        'gambar5',
        'deskripsi',
        'bahan',
        'kategori_bahan',
        'tingkatan',
        'sizes',
    ];

    protected $useTimestamps = false;
    // karena DB sudah auto timestamp

    // ================= JOIN PRODUK + KATEGORI =================
    public function getProdukKategori()
    {
        return $this->db->table('produk')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
            ->select('produk.*, kategori.nama_kategori')
            ->get()
            ->getResultArray();
    }

    // ================= KALKULASI DISKON AKTIF =================
    public function getHargaFinal($produkId, $hargaAsli)
    {
        $today = date('Y-m-d');
        $diskon = $this->db->table('diskon_produk dp')
            ->select('d.nama_promo, d.tipe_diskon, d.nilai_diskon, d.tanggal_mulai, d.tanggal_selesai')
            ->join('diskon d', 'd.id = dp.diskon_id')
            ->where('dp.produk_id', $produkId)
            ->where('d.is_active', 1)
            ->where('d.tanggal_mulai <=', $today)
            ->where('d.tanggal_selesai >=', $today)
            ->orderBy('d.id', 'DESC')
            ->get()
            ->getRowArray();

        $hargaAsli = (int) $hargaAsli;

        if (!$diskon) {
            return [
                'is_diskon'   => false,
                'nama_promo'  => null,
                'tipe'        => null,
                'nilai'       => 0,
                'potongan'    => 0,
                'harga_asli'  => $hargaAsli,
                'harga_final' => $hargaAsli,
                'badge_text'  => null
            ];
        }

        $potongan = ($diskon['tipe_diskon'] === 'persen')
            ? (int) round($hargaAsli * ($diskon['nilai_diskon'] / 100))
            : (int) $diskon['nilai_diskon'];

        // Batas bawah Rp1.000 (minimum Midtrans) tidak boleh menaikkan harga produk yang aslinya di bawah itu
        $hargaFinal = min($hargaAsli, max(1000, $hargaAsli - $potongan));
        $badgeText = ($diskon['tipe_diskon'] === 'persen')
            ? 'SALE ' . $diskon['nilai_diskon'] . '%'
            : 'HEMAT Rp ' . number_format($potongan, 0, ',', '.');

        return [
            'is_diskon'   => true,
            'nama_promo'  => $diskon['nama_promo'],
            'tipe'        => $diskon['tipe_diskon'],
            'nilai'       => (int) $diskon['nilai_diskon'],
            'potongan'    => $potongan,
            'harga_asli'  => $hargaAsli,
            'harga_final' => $hargaFinal,
            'badge_text'  => $badgeText
        ];
    }

    /**
     * Proxy ke ProdukUpsellModel::getRecommendationsByUserId untuk kemudahan pemanggilan query
     */
    public function getRecommendationsByUserId(?int $userId = null, int $limit = 3): array
    {
        $upsellModel = new \App\Models\ProdukUpsellModel();
        return $upsellModel->getRecommendationsByUserId($userId, $limit);
    }

    /**
     * Algoritma Rekomendasi Upselling Otomatis:
     * - Kategori sama ($kategoriId)
     * - Harga > $hargaDasar
     * - Harga <= $hargaMaksimal ($hargaDasar + ($hargaDasar * $persenMaks / 100))
     * - Kualitas bahan target diprioritaskan
     * - Fallback tidak pernah mengembalikan produk dengan harga > $hargaMaksimal
     *
     * @param int $hargaDasar Harga produk yang baru dibeli
     * @param string $bahanDasar Kategori bahan produk yang dibeli
     * @param int|string|null $kategoriId ID atau nama kategori produk yang dibeli
     * @param int|null $baseProductId ID produk yang dibeli untuk dikecualikan
     * @param int $limit Jumlah maksimum rekomendasi (default: 3)
     * @return array
     */
    public function getUpsellRecommendations(int $hargaDasar, string $bahanDasar = 'Sedang', $kategoriId = null, ?int $baseProductId = null, int $limit = 3): array
    {
        // 1. Ambil persentase kenaikan maksimal secara dinamis dari pengaturan admin
        $pengaturanModel = new \App\Models\PengaturanUpsellingModel();
        $setting         = $pengaturanModel->getSettings();
        $persenMaks      = (float) ($setting['persentase_kenaikan'] ?? $setting['persentase_upselling'] ?? 30);

        // 2. Hitung batas harga tertinggi (maksimal)
        // Rumus: $hargaMaksimal = $hargaDasar + ($hargaDasar * ($persenMaks / 100))
        $hargaMaksimal = (int) round($hargaDasar + ($hargaDasar * ($persenMaks / 100)));

        // 3. Tentukan target upgrade bahan dari pengaturan admin
        $bNormalized = strtolower(trim($bahanDasar));
        $targetBahan = 'Eksklusif';
        if ($bNormalized === 'tipis') {
            $targetBahan = $setting['upgrade_tipis'] ?? 'Sedang';
        } elseif ($bNormalized === 'sedang') {
            $targetBahan = $setting['upgrade_sedang'] ?? 'Tebal';
        } elseif ($bNormalized === 'tebal') {
            $targetBahan = $setting['upgrade_tebal'] ?? 'Eksklusif';
        } else {
            $targetBahan = $setting['upgrade_eksklusif'] ?? 'Eksklusif';
        }

        // 4. Normalisasi ID Kategori
        $catId = null;
        if (!empty($kategoriId)) {
            if (is_numeric($kategoriId)) {
                $catId = (int) $kategoriId;
            } else {
                $kat = (new \App\Models\KategoriModel())->like('nama_kategori', trim($kategoriId))->first();
                if ($kat) {
                    $catId = (int) $kat['id'];
                }
            }
        }

        // 5. Query Prioritas 1: Kategori sama, Bahan target upgrade, Harga > $hargaDasar DAN Harga <= $hargaMaksimal
        $builder = $this->where('harga >', $hargaDasar)
                        ->where('harga <=', $hargaMaksimal)
                        ->where('stok >', 0);

        if ($catId) {
            $builder->where('id_kategori', $catId);
        }
        if ($baseProductId) {
            $builder->where('id !=', $baseProductId);
        }
        if (!empty($targetBahan)) {
            $builder->where('kategori_bahan', $targetBahan);
        }

        $rekomendasi = $builder->orderBy('harga', 'ASC')->limit($limit)->findAll();

        // 6. Query Prioritas 2 (Fallback): Jika belum mencapai limit, cari produk lain dari KATEGORI SAMA
        // yang TETAP berada dalam rentang batas: harga > $hargaDasar DAN harga <= $hargaMaksimal
        if (count($rekomendasi) < $limit) {
            $excludeIds = array_column($rekomendasi, 'id');
            if ($baseProductId) {
                $excludeIds[] = $baseProductId;
            }

            $fallbackBuilder = $this->where('harga >', $hargaDasar)
                                    ->where('harga <=', $hargaMaksimal)
                                    ->where('stok >', 0);

            if ($catId) {
                $fallbackBuilder->where('id_kategori', $catId);
            }
            if (!empty($excludeIds)) {
                $fallbackBuilder->whereNotIn('id', $excludeIds);
            }

            $sisa = $limit - count($rekomendasi);
            $fallbackItems = $fallbackBuilder->orderBy('harga', 'ASC')->limit($sisa)->findAll();
            $rekomendasi = array_merge($rekomendasi, $fallbackItems);
        }

        // PERINGATAN INTEGRITAS BATAS:
        // Produk dengan harga melebihi batas maksimal ($hargaMaksimal) TIDAK PERNAH dikembalikan.
        // Jika tidak ada produk di dalam rentang harga ini, kembalikan array kosong [] agar section disembunyikan.

        return $rekomendasi;
    }
}
