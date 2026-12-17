<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\KategoriModel;
use App\Models\UlasanModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;
    protected $ulasanModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
        $this->ulasanModel = new UlasanModel();
        helper(['url', 'form']);
    }

    public function index()
    {
        return view('website/index', [
            'title' => 'Home',
            'latest_products' => $this->produkModel
                ->orderBy('id', 'DESC')
                ->limit(4)
                ->findAll()
        ]);
    }

    public function about()
    {
        return view('website/about', ['title' => 'About']);
    }

    public function contact()
    {
        return view('website/contact', ['title' => 'Contact']);
    }

    public function design()
    {
        return view('website/design', ['title' => 'Design']);
    }

    public function catalog()
    {
        $keyword = trim($this->request->getGet('search') ?? '');
        $categorySlug = trim($this->request->getGet('category') ?? '');
        $sort = trim($this->request->getGet('sort') ?? '');

        $builder = $this->produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left');

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('produk.nama_produk', $keyword)
                ->orLike('produk.deskripsi', $keyword)
                ->groupEnd();
        }

        if ($categorySlug !== '') {
            $builder->where('LOWER(kategori.nama_kategori)', strtolower($categorySlug));
        }

        // Pengurutan Harga / Terbaru
        if ($sort === 'price_asc') {
            $builder->orderBy('produk.harga', 'ASC');
        } elseif ($sort === 'price_desc') {
            $builder->orderBy('produk.harga', 'DESC');
        } else {
            $builder->orderBy('produk.id', 'DESC');
        }

        $products = $builder->findAll();
        foreach ($products as &$p) {
            $p['diskon'] = $this->produkModel->getHargaFinal($p['id'], $p['harga']);
        }
        unset($p);

        return view('website/catalog', [
            'title'          => 'SHOP ALL',
            'products'       => $products,
            'keyword'        => $keyword,
            'sort'           => $sort,
            'activeCategory' => $categorySlug ?: 'all',
            'categories'     => $this->kategoriModel->findAll(),
        ]);
    }

    public function category($slug = null)
    {
        if (!$slug) {
            throw PageNotFoundException::forPageNotFound();
        }

        $kategoriCheck = $this->kategoriModel->where('LOWER(nama_kategori)', strtolower($slug))->first();
        if (!$kategoriCheck) {
            throw PageNotFoundException::forPageNotFound();
        }

        $keyword = trim($this->request->getGet('search') ?? '');
        $sort = trim($this->request->getGet('sort') ?? '');

        $builder = $this->produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
            ->where('produk.id_kategori', $kategoriCheck['id']);

        if ($keyword !== '') {
            $builder->groupStart()
                ->like('produk.nama_produk', $keyword)
                ->orLike('produk.deskripsi', $keyword)
                ->groupEnd();
        }

        // Pengurutan Harga / Terbaru
        if ($sort === 'price_asc') {
            $builder->orderBy('produk.harga', 'ASC');
        } elseif ($sort === 'price_desc') {
            $builder->orderBy('produk.harga', 'DESC');
        } else {
            $builder->orderBy('produk.id', 'DESC');
        }

        $products = $builder->findAll();
        foreach ($products as &$p) {
            $p['diskon'] = $this->produkModel->getHargaFinal($p['id'], $p['harga']);
        }
        unset($p);

        return view('website/catalog', [
            'title'          => strtoupper($kategoriCheck['nama_kategori']) . '',
            'products'       => $products,
            'keyword'        => $keyword,
            'sort'           => $sort,
            'activeCategory' => strtolower($kategoriCheck['nama_kategori']),
            'categories'     => $this->kategoriModel->findAll(),
        ]);
    }

    public function detail($id = null)
    {
        if (!$id) {
            throw PageNotFoundException::forPageNotFound();
        }

        $product = $this->produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
            ->where('produk.id', $id)
            ->first();

        if (!$product) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        // T07-01: Ambil pasangan bundle aktif yang stoknya > 0 dan bukan produk itu sendiri
        $bundleDeals = $db->table('produk_bundle')
            ->select('produk_bundle.id as bundle_rel_id, produk_bundle.bundle_image, produk_bundle.keterangan_bundle, produk_bundle.bundle_product_id, produk.nama_produk, produk.harga, produk.gambar as gambar_asli_produk, produk.stok')
            ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
            ->where('produk_bundle.main_product_id', $id)
            ->where('produk_bundle.bundle_product_id !=', $id)
            ->where('produk.stok >', 0)
            ->get()->getResultArray();

        foreach ($bundleDeals as &$bd) {
            $bd['diskon'] = $this->produkModel->getHargaFinal($bd['bundle_product_id'], $bd['harga']);
        }
        unset($bd);

        // Kumpulkan semua gambar produk yang ada (gambar 1 s.d. 5)
        $images = [];
        foreach (['gambar', 'gambar2', 'gambar3', 'gambar4', 'gambar5'] as $col) {
            if (!empty($product[$col])) {
                $images[] = (string) $product[$col];
            }
        }
        if (empty($images)) {
            $images[] = 'default.jpg';
        }

        // Ambil spesifikasi bahan dari deskripsi atau kolom
        $bahan = $product['bahan'] ?? null;
        if (!$bahan && !empty($product['deskripsi'])) {
            if (preg_match('/(?:Info Produk\s*-\s*|Bahan:\s*)([^\r\n]+)/i', $product['deskripsi'], $m)) {
                $bahan = trim($m[1], " \t\n\r\0\x0B-");
            }
        }

        // T07-02: Produk pelengkap lintas kategori (bukan kategori yang sama) dengan stok > 0
        $crossSellIdBuilder = $this->produkModel
            ->select('produk.id')
            ->where('produk.id !=', $id)
            ->where('produk.stok >', 0);

        if (!empty($product['id_kategori'])) {
            $crossSellIdBuilder->where('produk.id_kategori !=', $product['id_kategori']);
        }

        $candidateIds = array_column($crossSellIdBuilder->findAll(), 'id');
        shuffle($candidateIds);
        $pickedIds = array_slice($candidateIds, 0, 3);

        // Fallback jika produk lintas kategori belum mencapai 3
        if (count($pickedIds) < 3) {
            $excludeIds = array_merge([$id], $pickedIds);
            $fallbackIds = array_column(
                $this->produkModel
                    ->select('produk.id')
                    ->whereNotIn('produk.id', $excludeIds)
                    ->where('produk.stok >', 0)
                    ->findAll(),
                'id'
            );
            shuffle($fallbackIds);
            $pickedIds = array_merge($pickedIds, array_slice($fallbackIds, 0, 3 - count($pickedIds)));
        }

        $crossSell = [];
        if (!empty($pickedIds)) {
            $crossSell = $this->produkModel
                ->select('produk.*, kategori.nama_kategori')
                ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
                ->whereIn('produk.id', $pickedIds)
                ->findAll();
        }

        foreach ($crossSell as &$cs) {
            $cs['diskon'] = $this->produkModel->getHargaFinal($cs['id'], $cs['harga']);
        }
        unset($cs);

        $diskon = $this->produkModel->getHargaFinal($product['id'], $product['harga']);

        // T11-06: Ambil Ulasan & Rating Summary Produk
        $ulasanList    = $this->ulasanModel->getUlasanByProduk($product['id'], 20);
        $ratingSummary = $this->ulasanModel->getRatingSummary($product['id']);

        // Penanganan variasi ukuran untuk produk biasa vs aksesoris (ALL SIZE)
        $isAccessories = (
            (!empty($product['nama_kategori']) && stripos($product['nama_kategori'], 'accessories') !== false) ||
            (!empty($product['sizes']) && strtoupper(trim($product['sizes'])) === 'ALL SIZE')
        );
        $productSizes = !empty($product['sizes']) ? array_map('trim', explode(',', $product['sizes'])) : ['S', 'M', 'L', 'XL'];
        if ($isAccessories) {
            $productSizes = ['ALL SIZE'];
        }

        $data = [
            'product'       => $product,
            'id_produk'     => $product['id'],
            'title'         => $product['nama_produk'],
            'mainPrice'     => (int) $product['harga'],
            'diskon'        => $diskon,
            'deskripsi'     => $product['deskripsi'],
            'bahan'         => $bahan,
            'stok'          => (int) ($product['stok'] ?? 0),
            'kategori'      => $product['nama_kategori'] ?? '',
            'foto_utama'    => $product['gambar'] ?? 'default.png',
            'foto_belakang' => $product['foto_belakang'] ?? null,
            'foto_detail'   => $product['foto_detail'] ?? null,
            'images'        => $images,
            'sizes'         => $productSizes,
            'isAccessories' => $isAccessories,
            'bundleDeals'   => $bundleDeals,
            'crossSell'     => $crossSell,
            'ulasanList'    => $ulasanList,
            'ratingSummary' => $ratingSummary,
        ];

        return view('website/product_detail', $data);
    }

    /* ================= DETAIL BUNDLE (DYNAMIC & SYNCHRONIZED) ================= */
    /**
     * @param int $id ID relasi bundle (produk_bundle.id) atau ID produk utama (main_product_id)
     */
    public function bundle_detail($id = null)
    {
        if (!$id) {
            throw PageNotFoundException::forPageNotFound();
        }

        $db = \Config\Database::connect();

        // 1. Cari data relasi bundle: dukung pencarian via Primary Key id atau main_product_id
        $bundleRelation = $db->table('produk_bundle')->where('id', $id)->get()->getRowArray();
        if ($bundleRelation) {
            $mainProductId = $bundleRelation['main_product_id'];
        } else {
            $bundleRelation = $db->table('produk_bundle')->where('main_product_id', $id)->get()->getRowArray();
            if ($bundleRelation) {
                $mainProductId = $id;
            } else {
                return redirect()->to(base_url())->with('error', 'Konfigurasi paket bundle tidak ditemukan.');
            }
        }

        // 2. Ambil data produk utama beserta kategorinya
        $mainProduct = $this->produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
            ->where('produk.id', $mainProductId)
            ->first();
        if (!$mainProduct) {
            return redirect()->to(base_url())->with('error', 'Produk utama bundle tidak ditemukan.');
        }

        // Siapkan data item Produk Utama
        $mainPricing = $this->produkModel->getHargaFinal($mainProduct['id'], $mainProduct['harga']);
        $mainFinalPrice = !empty($mainPricing['is_diskon']) ? (int) $mainPricing['harga_final'] : (int) $mainProduct['harga'];
        $mainKat = strtolower(trim($mainProduct['nama_kategori'] ?? ''));
        $isMainAcc = ($mainKat === 'accessories' || (!empty($mainProduct['sizes']) && strtoupper(trim($mainProduct['sizes'])) === 'ALL SIZE'));

        $mainItem = [
            'bundle_rel_id'     => $bundleRelation['id'],
            'bundle_image'      => $bundleRelation['bundle_image'] ?? $mainProduct['gambar'],
            'bundle_product_id' => $mainProduct['id'],
            'id_produk'         => $mainProduct['id'],
            'prod_id'           => $mainProduct['id'],
            'nama_produk'       => $mainProduct['nama_produk'],
            'harga'             => (int) $mainProduct['harga'],
            'final_price'       => $mainFinalPrice,
            'diskon'            => $mainPricing,
            'gambar_asli'       => $mainProduct['gambar'],
            'sizes'             => $mainProduct['sizes'],
            'stok'              => (int) ($mainProduct['stok'] ?? 0),
            'nama_kategori'     => $mainProduct['nama_kategori'] ?? '',
            'kategori'          => $mainProduct['nama_kategori'] ?? '',
            'is_accessories'    => $isMainAcc,
            'available_sizes'   => $isMainAcc ? ['ALL SIZE'] : (!empty($mainProduct['sizes']) ? array_map('trim', explode(',', $mainProduct['sizes'])) : ['S', 'M', 'L', 'XL']),
            'is_main'           => true
        ];

        // 3. Ambil SELURUH item pelengkap paket bundle secara dinamis (termasuk yang habis agar status stok transparan)
        $companionItems = $db->table('produk_bundle')
            ->select('produk_bundle.id as bundle_rel_id, produk_bundle.bundle_image, produk_bundle.keterangan_bundle, produk_bundle.bundle_product_id, produk.id as prod_id, produk.id as id_produk, produk.nama_produk, produk.harga, produk.gambar as gambar_asli, produk.sizes, produk.stok, kategori.nama_kategori, kategori.nama_kategori as kategori')
            ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
            ->where('produk_bundle.main_product_id', $mainProductId)
            ->where('produk_bundle.bundle_product_id !=', $mainProductId)
            ->get()->getResultArray();

        foreach ($companionItems as &$cItem) {
            $pricing = $this->produkModel->getHargaFinal($cItem['bundle_product_id'], $cItem['harga']);
            $cItem['diskon'] = $pricing;
            $finalPrice = !empty($pricing['is_diskon']) ? (int) $pricing['harga_final'] : (int) $cItem['harga'];
            $cItem['final_price'] = $finalPrice;
            $cKat = strtolower(trim($cItem['kategori'] ?? ''));
            $isAcc = (
                $cKat === 'accessories' ||
                (!empty($cItem['sizes']) && strtoupper(trim($cItem['sizes'])) === 'ALL SIZE')
            );
            $cItem['is_accessories'] = $isAcc;
            $cItem['available_sizes'] = $isAcc ? ['ALL SIZE'] : (!empty($cItem['sizes']) ? array_map('trim', explode(',', $cItem['sizes'])) : ['S', 'M', 'L', 'XL']);
            $cItem['is_main'] = false;
        }
        unset($cItem);

        // Gabungkan Produk Utama + Item Pelengkap agar seluruh anggota bundle ter-loop lengkap
        $bundleItems = array_merge([$mainItem], $companionItems);

        // 4. Kalkulasi harga masing-masing item, cek ketersediaan stok semua komponen, dan kumpulkan foto/slider dinamis
        $totalBundlePrice = 0;
        $totalBundleOriginal = 0;
        $hasDiscount = false;
        $outOfStockItems = [];
        $slides = [];

        foreach ($bundleItems as $item) {
            $totalBundlePrice += (int) $item['final_price'];
            $totalBundleOriginal += (int) $item['harga'];
            if (!empty($item['diskon']['is_diskon'])) {
                $hasDiscount = true;
            }
            if ((int) ($item['stok'] ?? 0) <= 0) {
                $outOfStockItems[] = $item['nama_produk'];
            }

            // Kumpulkan gambar preview
            if (!empty($item['bundle_image']) && file_exists(FCPATH . 'uploads/bundle/' . $item['bundle_image'])) {
                $slides[] = $item['bundle_image'];
            } elseif (!empty($item['gambar_asli'])) {
                $slides[] = $item['gambar_asli'];
            }
        }

        if (!empty($bundleRelation['bundle_image']) && file_exists(FCPATH . 'uploads/bundle/' . $bundleRelation['bundle_image'])) {
            array_unshift($slides, $bundleRelation['bundle_image']);
        }

        if (empty($slides)) {
            $slides = [!empty($mainProduct['gambar']) ? $mainProduct['gambar'] : 'default.png'];
        }
        $slides = array_values(array_unique($slides));

        $bundleTitle = !empty($bundleRelation['keterangan_bundle']) ? $bundleRelation['keterangan_bundle'] : ('REKOMENDASI BUNDLE — ' . ($mainProduct['nama_produk'] ?? 'OUTFIT SET'));

        $data = [
            'bundle' => [
                'id'           => $bundleRelation['id'],
                'main_id'      => $mainProductId,
                'title'        => $bundleTitle,
                'price_acc'    => $totalBundlePrice,
                'price_full'   => $totalBundlePrice,
                'slides'       => $slides,
                'items'        => $bundleItems,
                'bonus_info'   => [
                    'name'  => 'Free Sticker Packaging',
                    'price' => 0
                ]
            ],
            'bundleTitle'         => $bundleTitle,
            'bundle_items'        => $bundleItems,
            'bundleItems'         => $bundleItems,
            'mainProduct'         => $mainProduct,
            'totalBundlePrice'    => $totalBundlePrice,
            'totalBundleOriginal' => $totalBundleOriginal,
            'hasDiscount'         => $hasDiscount,
            'bundleAvailable'     => !empty($companionItems) && empty($outOfStockItems),
            'outOfStockItems'     => $outOfStockItems,
            'slides'              => $slides
        ];

        return view('bundle/detail', $data);
    }
}