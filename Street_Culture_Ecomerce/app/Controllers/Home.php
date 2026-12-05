<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\KategoriModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Home extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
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

    public function category($slug = null)
    {
        if (!$slug)
            throw PageNotFoundException::forPageNotFound();

        $products = $this->produkModel
            ->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.id_kategori')
            ->where('kategori.nama_kategori', $slug)
            ->findAll();

        if (empty($products))
            throw PageNotFoundException::forPageNotFound();

        return view('website/category/' . $slug, [
            'title' => strtoupper($slug),
            'products' => $products
        ]);
    }

    public function detail($id = null)
    {
        if (!$id)
            throw PageNotFoundException::forPageNotFound();

        $product = $this->produkModel->find($id);
        if (!$product)
            throw PageNotFoundException::forPageNotFound();

        $db = \Config\Database::connect();

        $bundleDeals = $db->table('produk_bundle')
            ->select('produk_bundle.id as bundle_rel_id, produk_bundle.bundle_image, produk_bundle.keterangan_bundle, produk_bundle.bundle_product_id, produk.nama_produk, produk.harga, produk.gambar as gambar_asli_produk')
            ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
            ->where('main_product_id', $id)
            ->get()->getResultArray();

        $data = [
            'id_produk' => $product['id'],
            'title' => $product['nama_produk'],
            'mainPrice' => (int) $product['harga'],
            'deskripsi' => $product['deskripsi'],
            'images' => !empty($product['gambar']) ? [(string) $product['gambar']] : [],
            'sizes' => ['S', 'M', 'L', 'XL'],
            'bundleDeals' => $bundleDeals,
            'crossSell' => $this->produkModel->where('id !=', $id)->orderBy('RAND()')->limit(3)->findAll()
        ];

        return view('website/product_detail', $data);
    }

    /* ================= DETAIL BUNDLE (FULL REVISED) ================= */
    /**
     * @param int $id Ini adalah Primary Key (ID) dari tabel produk_bundle
     */
    public function bundle_detail($id = null)
    {
        if (!$id)
            throw PageNotFoundException::forPageNotFound();

        $db = \Config\Database::connect();
        $bundleRelation = $db->table('produk_bundle')->where('id', $id)->get()->getRowArray();

        if (!$bundleRelation) {
            return redirect()->to(base_url())->with('error', 'Konfigurasi bundle tidak ditemukan.');
        }

        $tshirt = $this->produkModel->find($bundleRelation['main_product_id']);
        $subItem = $this->produkModel->find($bundleRelation['bundle_product_id']);
        $extraId = $bundleRelation['extra_product_id'] ?? null;

        if ($extraId) {
            $extraItem = $this->produkModel->find($extraId);
        } else {
            $extraItem = $this->produkModel->where('id_kategori', 5)->first();
        }

        $slides = json_decode($bundleRelation['bundle_image'], true);
        if (empty($slides)) {
            $singleImage = $bundleRelation['bundle_image'] ?: ($subItem['gambar'] ?? 'default.png');
            $slides = [$singleImage, $singleImage];
        }

        $data['bundle'] = [
            'id' => $bundleRelation['id'],
            'main_id' => $tshirt['id'] ?? null,
            'main_info' => [
                'name' => $tshirt['nama_produk'] ?? 'TSHIRT STREET CULTURE',
                'size' => 'S / M / L / XL'
            ],
            'sub_info' => [
                'name' => $subItem['nama_produk'] ?? 'PANTS',
                'size' => 'S / M / L / XL'
            ],
            'extra_info' => [
                'name' => $extraItem['nama_produk'] ?? 'ACCESSORIES',
                'size' => 'ALL SIZE'
            ],
            'bonus_info' => [
                'name' => $bundleRelation['keterangan_bundle'] ?: 'FREE STICKER PACKAGING'
            ],
            'price_acc' => $bundleRelation['price_acc'] ?? 200000,
            'price_full' => $bundleRelation['price_full'] ?? 330000,
            'slides' => $slides
        ];

        return view('website/product_bundle', $data);
    }

    public function buy()
    {
        if (!session()->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Silahkan login terlebih dahulu');
        }
    }
}