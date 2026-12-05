<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProdukModel;
use App\Models\BundleModel;
use App\Models\PesananModel;
use App\Models\PesananDetailModel;

class DashboardController extends BaseController
{
    protected $userModel;
    protected $produkModel;
    protected $bundleModel;
    protected $pesananModel;
    protected $detailModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->produkModel = new ProdukModel();
        $this->bundleModel = new BundleModel();
        $this->pesananModel = new PesananModel();
        $this->detailModel = new PesananDetailModel();
        $this->db = \Config\Database::connect();
        helper(['url', 'form', 'number', 'session']);
    }

    private function checkLogin()
    {
        if (!session()->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Silahkan login terlebih dahulu');
        }
        return null;
    }

    public function index()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;
        return view('website/dashboard/index', ['title' => 'Dashboard']);
    }

    public function cart()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $cart = session()->get('cart') ?? [];
        foreach ($cart as &$item) {
            $item['img'] = basename((string) ($item['img'] ?? 'default.jpg'));
        }

        return view('website/cart', [
            'title' => 'Keranjang Belanja',
            'items' => $cart
        ]);
    }

    public function addToCart()
    {
        if (!session()->has('user_id')) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Silahkan login terlebih dahulu untuk menambah keranjang.'
                ])->setStatusCode(401);
            }
            return redirect()->to('/login')->with('error', 'Silahkan login terlebih dahulu');
        }
        $productId = $this->request->getPost('product_id');
        $size = $this->request->getPost('size') ?? 'L';
        $product = $this->produkModel->find($productId);

        if (!$product) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Produk tidak ditemukan.'
                ])->setStatusCode(404);
            }
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $cart = session()->get('cart') ?? [];
        $found = false;

        foreach ($cart as &$item) {
            if ($item['product_id'] == $productId && $item['size'] == $size) {
                $item['qty'] += 1;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $cart[] = [
                'product_id' => $product['id'],
                'name' => $product['nama_produk'],
                'price' => (int) $product['harga'],
                'img' => basename((string) $product['gambar']),
                'size' => $size,
                'qty' => 1,
                'type' => 'Single Item'
            ];
        }

        session()->set('cart', $cart);

        // 6. Respon Akhir
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => count($cart)
            ]);
        }

        return redirect()->to(base_url('dashboard/cart'))->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function removeFromCart($index)
    {
        $cart = session()->get('cart') ?? [];
        if (isset($cart[$index])) {
            unset($cart[$index]);
            session()->set('cart', array_values($cart));
        }
        return redirect()->to(base_url('dashboard/cart'))->with('success', 'Item dihapus');
    }

    /* --- FITUR CHECKOUT & PROSES --- */

    public function checkout()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;
        $checkoutItems = session()->get('checkout_items');
        $totalHarga = session()->get('total_harga') ?? 0;
        if (empty($checkoutItems)) {
            $bundleId = $this->request->getVar('bundle_id');
            $productId = $this->request->getVar('product_id');
            $packageType = $this->request->getVar('package_type') ?? 'standard';

            if (!empty($bundleId)) {
                $bundle = $this->bundleModel->find($bundleId);
                if (!$bundle)
                    return redirect()->to('/')->with('error', 'Bundle tidak ditemukan.');

                $price = ($packageType === 'accessories_only') ? 260000 : 330000;
                $img = $this->parseImage($bundle['bundle_image']);

                $checkoutItems[] = [
                    'product_id' => $bundle['id'],
                    'name' => $bundle['keterangan_bundle'] ?: 'Street Culture Bundle Pack',
                    'price' => $price,
                    'img' => $img,
                    'size' => ($packageType === 'accessories_only') ? 'accessories_only' : 'full_pack',
                    'qty' => 1,
                    'type' => 'Bundle Item'
                ];
                $totalHarga = $price;
            } elseif (!empty($productId)) {
                $product = $this->produkModel->find($productId);
                if (!$product)
                    return redirect()->to('/')->with('error', 'Produk tidak ditemukan.');
                $size = $this->request->getVar('size') ?? 'L';
                $checkoutItems[] = [
                    'product_id' => $product['id'],
                    'name' => $product['nama_produk'],
                    'price' => (int) $product['harga'],
                    'img' => basename((string) $product['gambar']),
                    'size' => $size,
                    'qty' => 1,
                    'type' => 'Single Item'
                ];
                $totalHarga = (int) $product['harga'];
            } else {
                $cart = session()->get('cart') ?? [];
                if (empty($cart))
                    return redirect()->to('/')->with('error', 'Keranjang Anda kosong.');
                foreach ($cart as $item) {
                    $checkoutItems[] = $item;
                    $totalHarga += ($item['price'] * $item['qty']);
                }
            }
        }

        return view('website/checkout', [
            'title' => 'Checkout | Street Culture',
            'checkoutItems' => $checkoutItems,
            'totalHarga' => $totalHarga,
            'user' => $this->userModel->find(session()->get('user_id'))
        ]);
    }

    public function proses_pesanan()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }
        $itemsJson = $this->request->getPost('items_json');
        $checkoutItems = json_decode($itemsJson, true);

        if (empty($checkoutItems)) {
            return redirect()->back()->with('error', 'Data pesanan tidak valid atau keranjang kosong.');
        }
        $finalTotal = 0;
        foreach ($checkoutItems as $item) {
            $finalTotal += ($item['price'] * $item['qty']);
        }

        $this->db->transStart();

        try {
            $this->pesananModel->insert([
                'user_id' => session()->get('user_id'),
                'tanggal' => date('Y-m-d H:i:s'),
                'total' => $finalTotal,
                'status' => 'pending',
                'nama_pelanggan' => $this->request->getPost('nama_penerima'),
                'email_pelanggan' => $this->request->getPost('email'),
                'nomor_telepon' => $this->request->getPost('phone'),
                'alamat_lengkap' => $this->request->getPost('address'),
                'kota' => $this->request->getPost('city'),
                'nomor_resi' => '-'
            ]);

            $pesananId = $this->pesananModel->getInsertID();
            foreach ($checkoutItems as $item) {
                $this->detailModel->insert([
                    'pesanan_id' => $pesananId,
                    'produk_name' => $item['name'],
                    'gambar' => basename((string) $item['img']),
                    'harga' => $item['price'],
                    'qty' => $item['qty'],
                    'size' => $item['size']
                ]);
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === FALSE) {
                return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan pesanan.');
            }
            session()->remove('cart');
            session()->remove('checkout_items');
            session()->remove('total_harga');

            return redirect()->to(base_url('dashboard/riwayat'))->with('success', 'Pesanan berhasil dibuat! Silahkan lakukan pembayaran.');

        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }


    public function riwayat()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $dataRiwayat = $this->db->table('pesanan p')
            ->select('p.*, pd.gambar as foto_produk, pd.produk_name')
            ->join('pesanan_detail pd', 'pd.pesanan_id = p.id', 'left')
            ->where('p.user_id', session()->get('user_id'))
            ->groupBy('p.id')
            ->orderBy('p.id', 'DESC')
            ->get()->getResultArray();

        return view('website/riwayat_pembelian', [
            'title' => 'Riwayat Pembelian',
            'dataRiwayat' => $dataRiwayat
        ]);
    }

    // Lacak Pesanan

    public function lacak()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $dataPesanan = $this->db->table('pesanan p')
            ->select('p.id as pesanan_id, p.status, p.nomor_resi, p.tanggal, pd.produk_name, pd.gambar, pd.harga, pd.size, pd.qty')
            ->join('pesanan_detail pd', 'pd.pesanan_id = p.id')
            ->where('p.user_id', session()->get('user_id'))
            ->orderBy('p.id', 'DESC')
            ->get()->getResultArray();

        return view('website/lacak_pesanan', [
            'title' => 'Lacak Pesanan',
            'pesanan' => $dataPesanan
        ]);
    }

    // Untuk Melihat Resi
    public function lihat_resi($id)
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $pesanan = $this->db->table('pesanan p')
            ->select('p.*, pd.produk_name, pd.gambar')
            ->join('pesanan_detail pd', 'pd.pesanan_id = p.id')
            ->where('p.id', $id)
            ->where('p.user_id', session()->get('user_id'))
            ->get()->getRowArray(); // Mengambil satu baris data

        if (!$pesanan) {
            return redirect()->to(base_url('dashboard/lacak'))->with('error', 'Pesanan tidak ditemukan.');
        }

        return view('website/lihat_resi', [
            'title' => 'Resi #INV-' . str_pad($pesanan['id'], 5, '0', STR_PAD_LEFT),
            'pesanan' => $pesanan
        ]);
    }

    public function upload_bukti($id)
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $file = $this->request->getFile('bukti_foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {

            $oldData = $this->pesananModel->find($id);
            if (!empty($oldData['bukti_pembayaran']) && file_exists('uploads/bukti/' . $oldData['bukti_pembayaran'])) {
                unlink('uploads/bukti/' . $oldData['bukti_pembayaran']);
            }

            $newName = $file->getRandomName();
            $file->move('uploads/bukti/', $newName);

            $this->pesananModel->update($id, [
                'bukti_pembayaran' => $newName,
                'status' => 'waiting_verification'
            ]);

            return redirect()->back()->with('success', 'Bukti berhasil diunggah!');
        }
        return redirect()->back()->with('error', 'Gagal mengunggah file.');
    }

    /* --- HELPERS --- */

    private function parseImage($rawImg)
    {
        $default = 'default.png';
        if (empty($rawImg))
            return $default;

        if (is_string($rawImg) && str_starts_with($rawImg, '[')) {
            $decoded = json_decode($rawImg, true);
            return basename((string) ($decoded[0] ?? $default));
        }
        return basename((string) $rawImg);
    }

    public function prepare_bundle_checkout()
    {
        $bundleData = [
            'name' => $this->request->getPost('bundle_name'),
            'price' => (int) $this->request->getPost('price'),
            'qty' => 1,
            'img' => $this->request->getPost('bundle_img'),
            'size' => $this->request->getPost('type'),
            'type' => 'Bundle Item',
            'product_id' => $this->request->getPost('bundle_id'),
            'bundle_contents' => [
                $this->request->getPost('main_item'),
                $this->request->getPost('sub_item'),
                $this->request->getPost('extra_item')
            ]
        ];
        session()->set('checkout_items', [$bundleData]);
        session()->set('total_harga', $bundleData['price']);

        return redirect()->to(base_url('dashboard/checkout'));
    }

    public function account()
    {
        if (!session()->has('user_id')) {
            return redirect()->to(base_url('login'));
        }

        $userModel = new UserModel();
        $userData = $userModel->find(session()->get('user_id'));

        $data = [
            'title' => 'My Account | Street Culture',
            'user' => $userData
        ];
        return view('website/account', $data);
    }

    public function ulasan()
    {
        if (!session()->has('user_id')) {
            return redirect()->to(base_url('login'));
        }

        $produkToReview = $this->db->table('pesanan_detail pd')
            ->select('pd.*, p.status')
            ->join('pesanan p', 'p.id = pd.pesanan_id')
            ->where('p.user_id', session()->get('user_id'))
            ->orderBy('pd.id', 'DESC')
            ->get()->getResultArray();

        $data = [
            'title' => 'Beri Ulasan | Street Culture',
            'products' => $produkToReview
        ];

        return view('website/ulasan', $data);
    }


    public function simpan_ulasan()
    {
        // 1. Cek Login
        if (!session()->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Silahkan login untuk memberikan ulasan.');
        }

        // 2. Ambil data dari Form
        $id_produk = $this->request->getPost('id_produk');
        $rating = $this->request->getPost('rating');
        $komentar = $this->request->getPost('komentar');

        // 3. Validasi Dasar
        if (empty($rating)) {
            return redirect()->back()->with('error', 'Silahkan pilih bintang terlebih dahulu.');
        }

        // 4. Simpan ke Database (Menggunakan Query Builder agar cepat)
        try {
            $this->db->table('ulasan')->insert([
                'id_produk' => $id_produk,
                'id_user' => session()->get('user_id'),
                'rating' => $rating,
                'komentar' => $komentar,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->to(base_url('dashboard/riwayat'))->with('success', 'Terima kasih! Ulasan Anda telah berhasil dikirim.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan ulasan: ' . $e->getMessage());
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}