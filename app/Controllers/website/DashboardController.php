<?php

namespace App\Controllers\Website;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProdukModel;
use App\Models\BundleModel;
use App\Models\PesananModel;
use App\Models\PesananDetailModel;
use App\Models\ProdukUpsellModel;
use App\Models\UpsellLogModel;
use App\Models\UlasanModel;
use App\Libraries\MidtransService;

class DashboardController extends BaseController
{
    protected $userModel;
    protected $produkModel;
    protected $bundleModel;
    protected $pesananModel;
    protected $detailModel;
    protected $upsellModel;
    protected $upsellLogModel;
    protected $ulasanModel;
    protected $db;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->produkModel = new ProdukModel();
        $this->bundleModel = new BundleModel();
        $this->pesananModel = new PesananModel();
        $this->detailModel = new PesananDetailModel();
        $this->upsellModel = new ProdukUpsellModel();
        $this->upsellLogModel = new UpsellLogModel();
        $this->ulasanModel = new UlasanModel();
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
        $totalItems = 0;
        $grandTotal = 0;

        foreach ($cart as &$item) {
            $item['img'] = basename((string) ($item['img'] ?? 'default.jpg'));
            $qty = (int) ($item['qty'] ?? 1);
            $price = (int) ($item['price'] ?? 0);
            $totalItems += $qty;
            $grandTotal += ($price * $qty);
        }

        return view('website/cart', [
            'title'          => 'Keranjang Belanja',
            'cart'           => $cart,
            'items'          => $cart,
            'totalItems'     => $totalItems,
            'totalItemTypes' => count($cart),
            'grandTotal'     => $grandTotal,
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

        $bundleId = $this->request->getPost('bundle_id');
        $size = trim((string) ($this->request->getPost('size') ?? $this->request->getPost('selected_size') ?? ''));

        if (!empty($bundleId)) {
            $bundle = $this->bundleModel->find($bundleId);
            if (!$bundle) {
                $bundle = $this->bundleModel->where('main_product_id', $bundleId)->first();
            }
            if ($bundle) {
                $mainProductId = $bundle['main_product_id'];

                // Ambil seluruh produk anggota bundle secara dinamis
                $bundleItems = $this->db->table('produk_bundle')
                    ->select('produk_bundle.bundle_product_id, produk.nama_produk, produk.harga, produk.gambar')
                    ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
                    ->where('produk_bundle.main_product_id', $mainProductId)
                    ->where('produk_bundle.bundle_product_id !=', $mainProductId)
                    ->where('produk.stok >', 0)
                    ->get()->getResultArray();

                $dynamicPrice = 0;
                $itemNames = [];
                foreach ($bundleItems as $bItem) {
                    $pricing = $this->produkModel->getHargaFinal($bItem['bundle_product_id'], $bItem['harga']);
                    $finalP = !empty($pricing['has_discount']) ? (int) $pricing['harga_final'] : (int) $bItem['harga'];
                    $dynamicPrice += $finalP;
                    $itemNames[] = $bItem['nama_produk'];
                }

                $postPrice = (int) $this->request->getPost('price');
                $price = ($dynamicPrice > 0) ? $dynamicPrice : ($postPrice > 0 ? $postPrice : 200000);

                $bundleTitle = !empty($bundle['keterangan_bundle']) ? $bundle['keterangan_bundle'] : 'REKOMENDASI BUNDLE';
                if (!empty($itemNames)) {
                    $bundleTitle .= ' (' . implode(' + ', $itemNames) . ')';
                }

                $img = $this->parseImage($bundle['bundle_image']);
                if (empty($img) || $img === 'default.png' || $img === 'default.jpg') {
                    if (!empty($bundleItems[0]['gambar'])) {
                        $img = $bundleItems[0]['gambar'];
                    }
                }

                $ukuranPost = $this->request->getPost('ukuran');
                $formattedSizes = [];
                if (is_array($ukuranPost)) {
                    foreach ($ukuranPost as $pId => $sz) {
                        $pRow = $this->produkModel->find($pId);
                        $pName = $pRow ? $pRow['nama_produk'] : "Item #$pId";
                        $formattedSizes[] = "{$pName} ({$sz})";
                    }
                }
                $sizeDesc = !empty($formattedSizes) ? implode(', ', $formattedSizes) : ($size ?: 'M');

                $cart = session()->get('cart') ?? [];
                $cart[] = [
                    'product_id'     => $bundle['id'],
                    'bundle_id'      => $bundle['id'],
                    'main_product_id'=> $mainProductId,
                    'name'           => $bundleTitle,
                    'price'          => $price,
                    'original_price' => $price,
                    'is_diskon'      => false,
                    'badge_text'     => 'BUNDLE',
                    'img'            => $img,
                    'size'           => $sizeDesc,
                    'sizes_detail'   => $ukuranPost,
                    'qty'            => 1,
                    'type'           => 'Bundle Item'
                ];
                session()->set('cart', $cart);
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'status'     => 'success',
                        'message'    => 'Paket Bundle berhasil ditambahkan ke keranjang!',
                        'cart_count' => count($cart)
                    ]);
                }
                return redirect()->to(base_url('dashboard/cart'))->with('success', 'Bundle ditambahkan ke keranjang');
            }
        }

        $productId = $this->request->getPost('product_id');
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

        // Cek apakah produk merupakan kategori Accessories (Aksesoris)
        $kategoriRow = $this->db->table('kategori')->where('id', $product['id_kategori'] ?? 0)->get()->getRowArray();
        $isAccessories = ($kategoriRow && stripos($kategoriRow['nama_kategori'], 'accessories') !== false) ||
                         (isset($product['sizes']) && strtoupper(trim($product['sizes'])) === 'ALL SIZE');

        if ($isAccessories) {
            $size = 'ALL SIZE';
        } elseif (empty($size)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Pilih ukuran terlebih dahulu.'
                ])->setStatusCode(400);
            }
            return redirect()->back()->with('error', 'Pilih ukuran terlebih dahulu.');
        }

        if (!$product) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Produk tidak ditemukan.'
                ])->setStatusCode(404);
            }
            return redirect()->back()->with('error', 'Produk tidak ditemukan');
        }

        $qty = max(1, (int) ($this->request->getPost('qty') ?? 1));
        if (!empty($product['stok']) && $qty > (int) $product['stok']) {
            $qty = (int) $product['stok'];
        }

        $cart = session()->get('cart') ?? [];
        $found = false;

        foreach ($cart as &$item) {
            if ($item['product_id'] == $productId && $item['size'] == $size) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $diskon = $this->produkModel->getHargaFinal($product['id'], $product['harga']);
            $cart[] = [
                'product_id'     => $product['id'],
                'name'           => $product['nama_produk'],
                'price'          => (int) $diskon['harga_final'],
                'original_price' => (int) $product['harga'],
                'is_diskon'      => $diskon['is_diskon'],
                'badge_text'     => $diskon['badge_text'],
                'img'            => basename((string) $product['gambar']),
                'size'           => $size,
                'qty'            => $qty,
                'type'           => 'Single Item'
            ];
        }

        session()->set('cart', $cart);

        // Respon Akhir
        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'     => 'success',
                'message'    => 'Produk berhasil ditambahkan ke keranjang!',
                'cart_count' => count($cart)
            ]);
        }

        return redirect()->to(base_url('dashboard/cart'))->with('success', 'Produk ditambahkan ke keranjang');
    }

    public function updateQty()
    {
        if (!session()->has('user_id')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silahkan login terlebih dahulu.'
            ])->setStatusCode(401);
        }

        $index = $this->request->getPost('index');
        $action = $this->request->getPost('action');
        $qtyInput = $this->request->getPost('qty');

        $cart = session()->get('cart') ?? [];

        if (!isset($cart[$index])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Item keranjang tidak ditemukan.'
            ])->setStatusCode(404);
        }

        $item = &$cart[$index];
        $currentQty = (int) $item['qty'];

        if ($action === 'increase') {
            $newQty = $currentQty + 1;
        } elseif ($action === 'decrease') {
            $newQty = $currentQty - 1;
        } elseif ($qtyInput !== null) {
            $newQty = (int) $qtyInput;
        } else {
            $newQty = $currentQty;
        }

        // Hapus item jika kuantitas <= 0
        if ($newQty <= 0) {
            unset($cart[$index]);
            $cart = array_values($cart);
            session()->set('cart', $cart);

            $grandTotal = 0;
            $totalItems = 0;
            foreach ($cart as $cItem) {
                $grandTotal += ($cItem['price'] * $cItem['qty']);
                $totalItems += (int) $cItem['qty'];
            }

            return $this->response->setJSON([
                'status'           => 'success',
                'removed'          => true,
                'cart_count'       => count($cart),
                'total_items'      => $totalItems,
                'grand_total'      => (int) $grandTotal,
                'grand_total_rp'   => 'Rp ' . number_format($grandTotal, 0, ',', '.')
            ]);
        }

        // Cek ketersediaan stok produk di database jika produk tunggal
        if (!empty($item['product_id']) && ($item['type'] ?? '') !== 'Bundle Item') {
            $prod = $this->produkModel->find($item['product_id']);
            if ($prod && !empty($prod['stok']) && $newQty > (int) $prod['stok']) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "Maaf, stok hanya tersedia {$prod['stok']} pcs."
                ]);
            }
        }

        $item['qty'] = $newQty;
        session()->set('cart', $cart);

        $itemSubtotal = $item['price'] * $newQty;
        $grandTotal = 0;
        $totalItems = 0;
        foreach ($cart as $cItem) {
            $grandTotal += ($cItem['price'] * $cItem['qty']);
            $totalItems += (int) $cItem['qty'];
        }

        return $this->response->setJSON([
            'status'           => 'success',
            'removed'          => false,
            'qty'              => $newQty,
            'item_subtotal'    => (int) $itemSubtotal,
            'item_subtotal_rp' => 'Rp ' . number_format($itemSubtotal, 0, ',', '.'),
            'grand_total'      => (int) $grandTotal,
            'grand_total_rp'   => 'Rp ' . number_format($grandTotal, 0, ',', '.'),
            'cart_count'       => count($cart),
            'total_items'      => $totalItems
        ]);
    }

    public function deleteItem($index = null)
    {
        if ($index === null) {
            $index = $this->request->getPost('index') ?? $this->request->getGet('index');
        }

        $cart = session()->get('cart') ?? [];
        if (isset($cart[$index])) {
            unset($cart[$index]);
            $cart = array_values($cart);
            session()->set('cart', $cart);
        }

        $grandTotal = 0;
        $totalItems = 0;
        foreach ($cart as $cItem) {
            $grandTotal += ($cItem['price'] * $cItem['qty']);
            $totalItems += (int) $cItem['qty'];
        }

        if ($this->request->isAJAX()) {
            return $this->response->setJSON([
                'status'         => 'success',
                'message'        => 'Item berhasil dihapus.',
                'removed'        => true,
                'cart_count'     => count($cart),
                'total_items'    => $totalItems,
                'grand_total'    => (int) $grandTotal,
                'grand_total_rp' => 'Rp ' . number_format($grandTotal, 0, ',', '.')
            ]);
        }

        return redirect()->to(base_url('dashboard/cart'))->with('success', 'Item berhasil dihapus');
    }

    public function removeFromCart($index = null)
    {
        return $this->deleteItem($index);
    }

    public function updateSize()
    {
        if (!session()->has('user_id')) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silahkan login terlebih dahulu.'
            ])->setStatusCode(401);
        }

        $index = $this->request->getPost('index');
        $newSize = trim((string) ($this->request->getPost('size') ?? ''));

        $cart = session()->get('cart') ?? [];
        if (!isset($cart[$index])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Item keranjang tidak ditemukan.'
            ])->setStatusCode(404);
        }

        // Cegah pengubahan ukuran jika produk berkategori Accessories
        $prodId = $cart[$index]['product_id'] ?? 0;
        if ($prodId) {
            $prod = $this->produkModel->find($prodId);
            if ($prod) {
                $kategoriRow = $this->db->table('kategori')->where('id', $prod['id_kategori'] ?? 0)->get()->getRowArray();
                $isAccessories = ($kategoriRow && stripos($kategoriRow['nama_kategori'], 'accessories') !== false) ||
                                 (isset($prod['sizes']) && strtoupper(trim($prod['sizes'])) === 'ALL SIZE');
                if ($isAccessories) {
                    $cart[$index]['size'] = 'ALL SIZE';
                    session()->set('cart', $cart);
                    return $this->response->setJSON([
                        'status'  => 'success',
                        'message' => 'Produk aksesoris selalu berukuran ALL SIZE.',
                        'size'    => 'ALL SIZE'
                    ]);
                }
            }
        }

        if (!empty($newSize)) {
            $cart[$index]['size'] = strtoupper($newSize);
            session()->set('cart', $cart);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Ukuran berhasil diperbarui.',
            'size'    => $cart[$index]['size']
        ]);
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
                if (!$bundle) {
                    $bundle = $this->bundleModel->where('main_product_id', $bundleId)->first();
                }
                if (!$bundle)
                    return redirect()->to('/')->with('error', 'Bundle tidak ditemukan.');

                $mainProductId = $bundle['main_product_id'];
                $bundleItems = $this->db->table('produk_bundle')
                    ->select('produk_bundle.bundle_product_id, produk.nama_produk, produk.harga, produk.gambar')
                    ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
                    ->where('produk_bundle.main_product_id', $mainProductId)
                    ->where('produk_bundle.bundle_product_id !=', $mainProductId)
                    ->where('produk.stok >', 0)
                    ->get()->getResultArray();

                $dynamicPrice = 0;
                $itemNames = [];
                foreach ($bundleItems as $bItem) {
                    $pricing = $this->produkModel->getHargaFinal($bItem['bundle_product_id'], $bItem['harga']);
                    $finalP = !empty($pricing['has_discount']) ? (int) $pricing['harga_final'] : (int) $bItem['harga'];
                    $dynamicPrice += $finalP;
                    $itemNames[] = $bItem['nama_produk'];
                }

                $varPrice = (int) $this->request->getVar('price');
                $price = ($dynamicPrice > 0) ? $dynamicPrice : ($varPrice > 0 ? $varPrice : 200000);

                $bundleTitle = !empty($bundle['keterangan_bundle']) ? $bundle['keterangan_bundle'] : 'REKOMENDASI BUNDLE';
                if (!empty($itemNames)) {
                    $bundleTitle .= ' (' . implode(' + ', $itemNames) . ')';
                }

                $img = $this->parseImage($bundle['bundle_image']);
                if (empty($img) || $img === 'default.png' || $img === 'default.jpg') {
                    if (!empty($bundleItems[0]['gambar'])) {
                        $img = $bundleItems[0]['gambar'];
                    }
                }

                $ukuranPost = $this->request->getVar('ukuran');
                $formattedSizes = [];
                if (is_array($ukuranPost)) {
                    foreach ($ukuranPost as $pId => $sz) {
                        $pRow = $this->produkModel->find($pId);
                        $pName = $pRow ? $pRow['nama_produk'] : "Item #$pId";
                        $formattedSizes[] = "{$pName} ({$sz})";
                    }
                }
                $selectedSize = !empty($formattedSizes) ? implode(', ', $formattedSizes) : trim((string) ($this->request->getVar('selected_size') ?? $this->request->getVar('size') ?? 'M'));

                $checkoutItems[] = [
                    'product_id' => $bundle['id'],
                    'bundle_id'  => $bundle['id'],
                    'name'       => $bundleTitle,
                    'price'      => $price,
                    'img'        => $img,
                    'size'       => $selectedSize ?: 'M',
                    'qty'        => 1,
                    'type'       => 'Bundle Item'
                ];
                $totalHarga = $price;
            } elseif (!empty($productId)) {
                $product = $this->produkModel->find($productId);
                if (!$product) {
                    return redirect()->to('/')->with('error', 'Produk tidak ditemukan.');
                }

                // Cek kategori produk: Accessories otomatis ALL SIZE
                $kategoriRow = $this->db->table('kategori')->where('id', $product['id_kategori'] ?? 0)->get()->getRowArray();
                $isAccessories = ($kategoriRow && stripos($kategoriRow['nama_kategori'], 'accessories') !== false) ||
                                 (isset($product['sizes']) && strtoupper(trim($product['sizes'])) === 'ALL SIZE');

                $size = trim((string) ($this->request->getVar('size') ?? ''));
                if ($isAccessories) {
                    $size = 'ALL SIZE';
                } elseif (empty($size)) {
                    return redirect()->back()->with('error', 'Pilih ukuran terlebih dahulu.');
                }
                $qty = max(1, (int) ($this->request->getVar('qty') ?? 1));
                if (!empty($product['stok']) && $qty > (int) $product['stok']) {
                    $qty = (int) $product['stok'];
                }
                $diskon = $this->produkModel->getHargaFinal($product['id'], $product['harga']);
                $checkoutItems[] = [
                    'product_id'     => $product['id'],
                    'name'           => $product['nama_produk'],
                    'price'          => (int) $diskon['harga_final'],
                    'original_price' => (int) $product['harga'],
                    'is_diskon'      => $diskon['is_diskon'],
                    'badge_text'     => $diskon['badge_text'],
                    'img'            => basename((string) $product['gambar']),
                    'size'           => $size,
                    'qty'            => $qty,
                    'type'           => 'Single Item'
                ];
                $totalHarga = (int) $diskon['harga_final'] * $qty;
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
            'user'              => $this->userModel->find(session()->get('user_id')),
            'midtransClientKey' => (new MidtransService())->getClientKey(),
            'snapUrl'           => (new MidtransService())->getSnapUrl()
        ]);
    }

    public function proses_pesanan()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        // 1. Validasi Kelengkapan Alur Pengiriman
        $namaPenerima = trim($this->request->getPost('nama_penerima') ?? '');
        $email = trim($this->request->getPost('email') ?? '');
        $phone = trim($this->request->getPost('phone') ?? '');
        $city = trim($this->request->getPost('city') ?? '');
        $address = trim($this->request->getPost('address') ?? '');

        if (empty($namaPenerima) || empty($phone) || empty($city) || empty($address)) {
            return redirect()->back()->with('error', 'Lengkapi seluruh data penerima dan alamat pengiriman.');
        }

        // 2. Decode Item Checkout
        $itemsJson = $this->request->getPost('items_json');
        $rawItems = json_decode($itemsJson, true);

        if (empty($rawItems) || !is_array($rawItems)) {
            return redirect()->back()->with('error', 'Data pesanan tidak valid atau keranjang kosong.');
        }

        // 3. Verifikasi Harga Anti-Tampering & Pengecekan Stok Langsung dari DB
        $finalTotal = 0;
        $verifiedItems = [];
        $stockDecrements = [];

        foreach ($rawItems as $item) {
            $qty = max(1, (int) ($item['qty'] ?? 1));
            $isBundle = (isset($item['type']) && $item['type'] === 'Bundle Item') || !empty($this->request->getPost('is_bundle'));

            if ($isBundle) {
                // Verifikasi harga bundle resmi secara dinamis
                $bId = (int) ($item['bundle_id'] ?? $item['product_id'] ?? 0);
                $bundleRow = $this->bundleModel->find($bId);
                if (!$bundleRow && $bId > 0) {
                    $bundleRow = $this->bundleModel->where('main_product_id', $bId)->first();
                }

                $dynamicUnitPrice = 0;
                if ($bundleRow) {
                    $bItems = $this->db->table('produk_bundle')
                        ->select('produk_bundle.bundle_product_id, produk.harga')
                        ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
                        ->where('produk_bundle.main_product_id', $bundleRow['main_product_id'])
                        ->where('produk_bundle.bundle_product_id !=', $bundleRow['main_product_id'])
                        ->where('produk.stok >', 0)
                        ->get()->getResultArray();
                    foreach ($bItems as $bi) {
                        $pricing = $this->produkModel->getHargaFinal($bi['bundle_product_id'], $bi['harga']);
                        $dynamicUnitPrice += !empty($pricing['has_discount']) ? (int) $pricing['harga_final'] : (int) $bi['harga'];
                    }
                }

                $unitPrice = ($dynamicUnitPrice > 0) ? $dynamicUnitPrice : (int) ($item['price'] ?? 200000);
                $finalTotal += ($unitPrice * $qty);

                $verifiedItems[] = [
                    'produk_name' => $item['name'] ?? 'Street Culture Bundle Pack',
                    'gambar'      => basename((string) ($item['img'] ?? 'default.jpg')),
                    'harga'       => $unitPrice,
                    'qty'         => $qty,
                    'size'        => $item['size'] ?? 'M'
                ];
            } else {
                $prodId = (int) ($item['product_id'] ?? 0);
                $prod = $this->produkModel->find($prodId);

                if (!$prod) {
                    return redirect()->back()->with('error', 'Produk tidak ditemukan dalam sistem.');
                }

                // Cek stok produk
                if ((int) $prod['stok'] < $qty) {
                    return redirect()->back()->with('error', "Maaf, stok produk {$prod['nama_produk']} tidak mencukupi.");
                }

                // Ambil harga resmi dari DB (termasuk diskon promo aktif dari Modul 05)
                $pricing = $this->produkModel->getHargaFinal($prod['id'], $prod['harga']);
                $unitPrice = (int) $pricing['harga_final'];
                $itemSubtotal = $unitPrice * $qty;
                $finalTotal += $itemSubtotal;

                $stockDecrements[] = [
                    'id'           => $prod['id'],
                    'qty'          => $qty,
                    'current_stok' => (int) $prod['stok']
                ];

                $verifiedItems[] = [
                    'produk_name' => $prod['nama_produk'],
                    'gambar'      => basename((string) $prod['gambar']),
                    'harga'       => $unitPrice,
                    'qty'         => $qty,
                    'size'        => (!empty($item['size']) ? esc($item['size']) : 'ALL SIZE')
                ];
            }
        }

        // 4. Eksekusi Simpan Pesanan & Pengurangan Stok dalam Transaksi DB
        $this->db->transStart();

        try {
            $this->pesananModel->insert([
                'user_id'            => session()->get('user_id'),
                'tanggal'            => date('Y-m-d H:i:s'),
                'total'              => $finalTotal,
                'status'             => 'pending',
                'nama_pelanggan'     => $namaPenerima,
                'email_pelanggan'    => $email,
                'nomor_telepon'      => $phone,
                'alamat_lengkap'     => $address,
                'kota'               => $city,
                'nomor_resi'         => '-',
                'catatan_pembayaran' => $this->request->getPost('kode_unik') ?? ''
            ]);

            $pesananId = $this->pesananModel->getInsertID();

            foreach ($verifiedItems as $vItem) {
                $this->detailModel->insert([
                    'pesanan_id'  => $pesananId,
                    'produk_name' => $vItem['produk_name'],
                    'gambar'      => $vItem['gambar'],
                    'harga'       => $vItem['harga'],
                    'qty'         => $vItem['qty'],
                    'size'        => $vItem['size']
                ]);
            }

            // Kurangi stok produk secara otomatis
            foreach ($stockDecrements as $sd) {
                $newStok = max(0, $sd['current_stok'] - $sd['qty']);
                $this->produkModel->update($sd['id'], ['stok' => $newStok]);
            }

            $this->db->transComplete();

            if ($this->db->transStatus() === FALSE) {
                return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan pesanan.');
            }

            // 5. Bersihkan Sesi Checkout
            session()->remove('cart');
            session()->remove('checkout_items');
            session()->remove('total_harga');

            // 6. Inisialisasi Midtrans Snap Token
            $midtransService = new MidtransService();
            $midtransOrderId = 'SC-' . $pesananId . '-' . time();

            $itemDetails = [];
            foreach ($verifiedItems as $vi) {
                $itemDetails[] = [
                    'id'       => substr((string) ($vi['produk_name'] ?? 'Item'), 0, 50),
                    'price'    => (int) $vi['harga'],
                    'quantity' => (int) $vi['qty'],
                    'name'     => substr((string) ($vi['produk_name'] ?? 'Item'), 0, 50),
                ];
            }

            $customerDetails = [
                'first_name'       => $namaPenerima,
                'email'            => $email ?: (session()->get('email') ?? 'customer@streetculture.test'),
                'phone'            => $phone,
                'shipping_address' => [
                    'first_name' => $namaPenerima,
                    'address'    => $address,
                    'city'       => $city,
                ]
            ];

            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId,
                    'gross_amount' => (int) $finalTotal,
                ],
                'item_details'     => $itemDetails,
                'customer_details' => $customerDetails,
                'callbacks'        => [
                    'finish'   => base_url('order/success/' . $pesananId),
                    'unfinish' => base_url('dashboard/riwayat?status=pending'),
                    'error'    => base_url('dashboard/riwayat?status=error'),
                ],
            ];

            $snapToken = null;
            try {
                $snapToken = $midtransService->getSnapToken($params);
            } catch (\Exception $e) {
                log_message('error', 'Gagal generate Snap Token: ' . $e->getMessage());
            }

            // Simpan midtrans_order_id dan snap_token ke database pesanan
            $this->pesananModel->update($pesananId, [
                'midtrans_order_id'   => $midtransOrderId,
                'midtrans_snap_token' => $snapToken,
            ]);

            if ($this->request->isAJAX() || $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest' || $this->request->getPost('is_ajax')) {
                return $this->response->setJSON([
                    'status'            => 'success',
                    'message'           => 'Pesanan berhasil dibuat.',
                    'pesanan_id'        => $pesananId,
                    'midtrans_order_id' => $midtransOrderId,
                    'snap_token'        => $snapToken,
                    'redirect_url'      => base_url('order/success/' . $pesananId)
                ]);
            }

            return redirect()->to(base_url('order/success/' . $pesananId));

        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->back()->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }


    public function riwayat()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $userId = session()->get('user_id');

        // T10-01: Query seluruh pesanan milik user secara urut tanggal terbaru
        $orders = $this->db->table('pesanan')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->get()->getResultArray();

        // Ambil ulasan yang sudah pernah dibuat oleh user ini
        $reviewedKeys = [];
        $existing = $this->ulasanModel->where('user_id', $userId)->findAll();
        foreach ($existing as $ex) {
            $reviewedKeys[$ex['pesanan_id'] . '_' . $ex['produk_id']] = true;
        }

        $dataRiwayat = [];
        $readyForReview = [];
        foreach ($orders as $order) {
            // Ambil seluruh rincian barang per pesanan dan cocokkan produk_id
            $items = $this->db->table('pesanan_detail pd')
                ->select('pd.*, COALESCE(pr.id, 0) as produk_id')
                ->join('produk pr', 'pr.nama_produk = pd.produk_name OR pr.nama_produk = REPLACE(pd.produk_name, "[UPGRADE PREMIUM] ", "")', 'left')
                ->where('pd.pesanan_id', $order['id'])
                ->get()->getResultArray();

            $unreviewedItems = [];
            foreach ($items as &$it) {
                $isReviewed = isset($reviewedKeys[$order['id'] . '_' . (int)$it['produk_id']]);
                $it['sudah_diulas'] = $isReviewed;
                if (!$isReviewed) {
                    $unreviewedItems[] = $it;
                }
            }
            unset($it);

            $order['items'] = $items;
            $order['unreviewed_items'] = $unreviewedItems;
            $order['foto_produk'] = $items[0]['gambar'] ?? 'default.png';
            $order['produk_name'] = $items[0]['produk_name'] ?? 'Street Culture Item';
            $order['primary_produk_id'] = $items[0]['produk_id'] ?? 0;
            $order['total_items'] = count($items);
            $dataRiwayat[] = $order;

            // Jika status pesanan selesai dan masih ada item yang belum diulas
            if (strtolower($order['status']) === 'selesai' && count($unreviewedItems) > 0) {
                $readyForReview[] = $order;
            }
        }

        // 1. Counter Dinamis untuk Tab Navigasi
        $count_lacak = $this->db->table('pesanan')
            ->where('user_id', $userId)
            ->whereIn('status', ['proses', 'dikirim'])
            ->countAllResults();

        $count_ulasan = count($readyForReview);
        $count_riwayat = count($dataRiwayat);

        return view('website/riwayat_pesanan', [
            'title'          => 'Riwayat Pesanan',
            'dataRiwayat'    => $dataRiwayat,
            'readyForReview' => $readyForReview,
            'count_lacak'    => $count_lacak,
            'count_ulasan'   => $count_ulasan,
            'count_riwayat'  => $count_riwayat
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
            'title'   => 'Lacak Pesanan',
            'pesanan' => $dataPesanan
        ]);
    }

    // Untuk Melihat Resi (Dengan Proteksi IDOR Ketat)
    public function lihat_resi($id)
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $userId = session()->get('user_id');

        // Validasi IDOR ketat: pesanan.user_id === session('user_id')
        $pesanan = $this->pesananModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$pesanan) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $detail = $this->detailModel->where('pesanan_id', $id)->findAll();
        $pesanan['produk_name'] = $detail[0]['produk_name'] ?? 'Detail Produk';
        $pesanan['gambar'] = $detail[0]['gambar'] ?? 'default.png';

        return view('website/lihat_resi', [
            'title'   => 'Resi #INV-' . str_pad($pesanan['id'], 5, '0', STR_PAD_LEFT),
            'pesanan' => $pesanan,
            'detail'  => $detail
        ]);
    }

    // T10-04: Konfirmasi Pesanan Selesai / Diterima oleh Pelanggan
    public function konfirmasiSelesai($id)
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $userId = session()->get('user_id');
        $pesanan = $this->pesananModel
            ->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$pesanan) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $status = strtolower($pesanan['status'] ?? 'pending');
        if (!in_array($status, ['dikirim', 'proses', 'lunas'])) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan ini tidak dalam status yang dapat diselesaikan.');
        }

        $this->pesananModel->update($id, [
            'status'     => 'selesai',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'))->with('success', 'Pesanan #SC-' . str_pad($id, 5, '0', STR_PAD_LEFT) . ' telah berhasil dinyatakan selesai. Terima kasih telah berbelanja! Silakan berikan ulasan produk Anda.');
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
        // Langsung arahkan ke Tab Beri Ulasan di halaman Riwayat Pesanan
        return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'));
    }


    public function simpan_ulasan()
    {
        // 1. Cek Login
        if (!session()->has('user_id')) {
            return redirect()->to('/login')->with('error', 'Silahkan login untuk memberikan ulasan.');
        }

        $userId    = session()->get('user_id');
        $pesananId = (int) $this->request->getPost('pesanan_id');
        $produkId  = (int) $this->request->getPost('produk_id');
        $rating    = (int) $this->request->getPost('rating');
        $komentar  = trim(strip_tags((string) $this->request->getPost('komentar')));

        // 2. Validasi Rating Bintang 1-5 (AC-03, TC-REV-02)
        if ($rating < 1 || $rating > 5) {
            return redirect()->back()->with('error', 'Silakan pilih bintang terlebih dahulu.');
        }

        // 3. Validasi Kepemilikan & Status Pesanan harus 'selesai' (AC-01, TC-REV-03)
        $pesanan = $this->pesananModel->find($pesananId);
        if (!$pesanan || (int)$pesanan['user_id'] !== (int)$userId || strtolower($pesanan['status']) !== 'selesai') {
            return redirect()->back()->with('error', 'Ulasan hanya dapat diberikan untuk pesanan yang telah selesai diterima.');
        }

        // 4. Cegah spam / duplikasi ulasan untuk pesanan & produk yang sama
        $existing = $this->ulasanModel
            ->where('pesanan_id', $pesananId)
            ->where('produk_id', $produkId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'))
                ->with('error', 'Anda sudah pernah memberikan ulasan untuk produk ini pada pesanan terkait.');
        }

        // 5. Simpan Ulasan ke Database
        try {
            $this->ulasanModel->insert([
                'pesanan_id' => $pesananId,
                'produk_id'  => $produkId,
                'user_id'    => $userId,
                'rating'     => $rating,
                'komentar'   => $komentar ?: 'Produk sangat memuaskan dan berkualitas.',
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'))
                ->with('success', 'Terima kasih! Ulasan Anda telah berhasil dikirim.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menyimpan ulasan: ' . $e->getMessage());
        }
    }

    public function orderSuccess($id)
    {
        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan) {
            return redirect()->to(base_url('/'))->with('error', 'Pesanan tidak ditemukan');
        }

        // Auto-sync status jika baru dialihkan dari Midtrans dengan parameter status settlement/success
        $transactionStatus = strtolower((string) ($this->request->getGet('transaction_status') ?? ''));
        $statusCode        = (string) ($this->request->getGet('status_code') ?? '');
        if (
            (in_array($transactionStatus, ['settlement', 'capture']) || $statusCode === '200')
            && !in_array(strtolower($pesanan['status'] ?? ''), ['lunas', 'selesai'])
        ) {
            $this->pesananModel->update($id, [
                'status' => 'lunas'
            ]);
            $pesanan['status'] = 'lunas';
        }

        $items = $this->detailModel->where('pesanan_id', $id)->findAll();

        // Rekomendasi Upselling Otomatis (HANYA muncul saat status pesanan adalah 'selesai' / lunas)
        $rekomendasiProduk = [];
        $statusPesanan = strtolower($pesanan['status'] ?? '');
        if (in_array($statusPesanan, ['selesai', 'lunas'])) {
            $rekomendasiProduk = $this->getAutomaticUpsellRecommendations($pesanan, $items);
        }

        $midtransService = new MidtransService();

        return view('website/order_success', [
            'title'             => 'Rincian Pesanan #' . str_pad($id, 4, '0', STR_PAD_LEFT),
            'pesanan'           => $pesanan,
            'items'             => $items,
            'rekomendasiProduk' => $rekomendasiProduk,
            'midtransClientKey' => $midtransService->getClientKey(),
            'snapUrl'           => $midtransService->getSnapUrl()
        ]);
    }

    /**
     * REUSABLE METHOD: Algoritma Upselling Otomatis
     * Membaca produk yang baru saja dibeli / diselesaikan pembeli dan memanggil logika upselling
     */
    private function getAutomaticUpsellRecommendations(array $pesanan, array $items = []): array
    {
        $harga_beli    = 0;
        $bahan_beli    = 'Sedang';
        $kategori_beli = null;
        $baseProductId = null;

        if (!empty($items)) {
            // Ambil item dengan harga tertinggi sebagai acuan
            usort($items, function ($a, $b) {
                return ($b['harga'] ?? 0) <=> ($a['harga'] ?? 0);
            });
            $refItem = $items[0];

            $cleanName = trim(preg_replace('/^\[UPGRADE[^\]]*\]\s*/i', '', $refItem['produk_name'] ?? ''));
            $prod = $this->produkModel
                ->groupStart()
                    ->where('nama_produk', $cleanName)
                    ->orWhere('gambar', $refItem['gambar'] ?? '')
                ->groupEnd()
                ->first();

            if ($prod) {
                $baseProductId = (int) $prod['id'];
                $harga_beli    = (int) $prod['harga'];
                $bahan_beli    = $prod['kategori_bahan'] ?? 'Sedang';
                $kategori_beli = $prod['id_kategori'] ?? null;
            } else {
                $harga_beli    = (int) ($refItem['harga'] ?? 0);
                $bahan_beli    = 'Sedang';
                $kategori_beli = null;
            }
        } else {
            $harga_beli = (int) ($pesanan['total'] ?? 0);
        }

        return $this->produkModel->getUpsellRecommendations($harga_beli, $bahan_beli, $kategori_beli, $baseProductId);
    }

    /**
     * Helper Proxy Rekomendasi Upselling (memanggil method query di ProdukModel)
     */
    private function getUpsellingRecommendations(int $harga_beli, string $bahan_beli, $kategori_beli = null, ?int $baseProductId = null): array
    {
        return $this->produkModel->getUpsellRecommendations($harga_beli, $bahan_beli, $kategori_beli, $baseProductId);
    }

    public function respondUpsell()
    {
        $pesananId = (int) $this->request->getPost('pesanan_id');
        $action    = trim($this->request->getPost('action') ?? '');
        $size      = trim($this->request->getPost('size') ?? 'L');

        if (!$pesananId || !in_array($action, ['accept', 'reject'])) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Parameter permintaan tidak valid.'
            ])->setStatusCode(400);
        }

        $pesanan = $this->pesananModel->find($pesananId);
        if (!$pesanan) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Pesanan asal tidak ditemukan.'
            ])->setStatusCode(404);
        }

        $userId = session()->get('user_id');
        if ($userId && $pesanan['user_id'] != $userId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Akses tidak sah ke pesanan ini.'
            ])->setStatusCode(403);
        }

        // AKSI 1: TOLAK PENAWARAN (AC-03 & TC-UPS-04)
        if ($action === 'reject') {
            $this->upsellLogModel->recordResponse($pesananId, 'rejected');
            return $this->response->setJSON([
                'status'  => 'success',
                'action'  => 'reject',
                'message' => 'Tawaran peningkatan dilewati. Pesanan awal Anda tetap diproses.'
            ]);
        }

        // AKSI 2: TERIMA PENAWARAN (AC-04 & TC-UPS-05)
        $existingLog = $this->upsellLogModel->getLogByPesanan($pesananId);
        if (!$existingLog) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tawaran upselling tidak ditemukan.'
            ])->setStatusCode(404);
        }

        $upsell = $this->upsellModel->find($existingLog['produk_upsell_id']);
        if (!$upsell || $upsell['is_active'] != 1) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tawaran upselling ini sudah tidak aktif.'
            ])->setStatusCode(400);
        }

        $targetProduct = $this->produkModel->find($upsell['produk_id_tujuan']);
        if (!$targetProduct || (int)$targetProduct['stok'] < 1) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Maaf, stok produk versi premium sedang habis.'
            ])->setStatusCode(400);
        }

        $upgradeAmount = ((int)$upsell['selisih_harga'] > 0) 
            ? (int)$upsell['selisih_harga'] 
            : (int)$targetProduct['harga'];

        $this->db->transStart();

        try {
            $this->pesananModel->insert([
                'user_id'            => $pesanan['user_id'],
                'tanggal'            => date('Y-m-d H:i:s'),
                'total'              => $upgradeAmount,
                'status'             => 'pending',
                'nama_pelanggan'     => $pesanan['nama_pelanggan'],
                'email_pelanggan'    => $pesanan['email_pelanggan'],
                'nomor_telepon'      => $pesanan['nomor_telepon'],
                'alamat_lengkap'     => $pesanan['alamat_lengkap'],
                'kota'               => $pesanan['kota'],
                'nomor_resi'         => '-',
                'catatan_pembayaran' => 'UPGRADE-FROM-#ORD-' . str_pad($pesananId, 4, '0', STR_PAD_LEFT)
            ]);

            $newPesananId = $this->pesananModel->getInsertID();

            $this->detailModel->insert([
                'pesanan_id'  => $newPesananId,
                'produk_name' => '[UPGRADE PREMIUM] ' . $targetProduct['nama_produk'],
                'gambar'      => basename((string)$targetProduct['gambar']),
                'harga'       => $upgradeAmount,
                'qty'         => 1,
                'size'        => $size ?: 'L'
            ]);

            $this->produkModel->update($targetProduct['id'], [
                'stok' => max(0, (int)$targetProduct['stok'] - 1)
            ]);

            $this->upsellLogModel->recordResponse($pesananId, 'accepted', $newPesananId);

            $midtransService = new MidtransService();
            $midtransOrderId = 'SC-' . $newPesananId . '-' . time();

            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId,
                    'gross_amount' => $upgradeAmount,
                ],
                'item_details' => [
                    [
                        'id'       => substr('UPG-' . $targetProduct['id'], 0, 50),
                        'price'    => $upgradeAmount,
                        'quantity' => 1,
                        'name'     => substr('Upgrade ' . $targetProduct['nama_produk'], 0, 50),
                    ]
                ],
                'customer_details' => [
                    'first_name' => $pesanan['nama_pelanggan'],
                    'email'      => $pesanan['email_pelanggan'] ?: 'customer@streetculture.test',
                    'phone'      => $pesanan['nomor_telepon'],
                ],
                'callbacks' => [
                    'finish'   => base_url('order/success/' . $newPesananId),
                    'unfinish' => base_url('dashboard/riwayat?status=pending'),
                    'error'    => base_url('dashboard/riwayat?status=error'),
                ],
            ];

            $snapToken = null;
            try {
                $snapToken = $midtransService->getSnapToken($params);
            } catch (\Exception $e) {
                log_message('error', 'Gagal generate Snap Token Upsell: ' . $e->getMessage());
            }

            $this->pesananModel->update($newPesananId, [
                'midtrans_order_id'   => $midtransOrderId,
                'midtrans_snap_token' => $snapToken,
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Gagal memproses transaksi upgrade di basis data.'
                ])->setStatusCode(500);
            }

            return $this->response->setJSON([
                'status'            => 'success',
                'action'            => 'accept',
                'message'           => 'Pesanan upgrade berhasil dibuat! Membuka gerbang pembayaran...',
                'new_pesanan_id'    => $newPesananId,
                'midtrans_order_id' => $midtransOrderId,
                'snap_token'        => $snapToken,
                'redirect_url'      => base_url('order/success/' . $newPesananId)
            ]);

        } catch (\Exception $e) {
            $this->db->transRollback();
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()
            ])->setStatusCode(500);
        }
    }

    public function bayarUlang($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan || $pesanan['user_id'] != session()->get('user_id')) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($pesanan['status'] === 'lunas') {
            return redirect()->to(base_url('order/success/' . $id));
        }

        $midtransService = new MidtransService();
        $snapToken = $pesanan['midtrans_snap_token'];
        $isExpired = false;

        // Cek apakah token lama sudah expired atau transaksi di Midtrans sudah hangus
        if (!empty($snapToken)) {
            $updatedTime = !empty($pesanan['updated_at']) ? strtotime($pesanan['updated_at']) : strtotime($pesanan['tanggal'] ?? 'now');
            if ((time() - $updatedTime) > 86400) {
                $isExpired = true;
            }

            if (!$isExpired && !empty($pesanan['midtrans_order_id']) && !str_starts_with($pesanan['midtrans_order_id'], 'MOCK-')) {
                try {
                    $statusRes = $midtransService->getStatus($pesanan['midtrans_order_id']);
                    if ($statusRes) {
                        $rawStatus = is_object($statusRes) ? (array) $statusRes : $statusRes;
                        $tStatus   = strtolower((string) ($rawStatus['transaction_status'] ?? ''));
                        if (in_array($tStatus, ['expire', 'cancel', 'deny'])) {
                            $isExpired = true;
                        }
                    }
                } catch (\Throwable $e) {
                    if (str_contains(strtolower($e->getMessage()), '404') || str_contains(strtolower($e->getMessage()), 'expire')) {
                        $isExpired = true;
                    }
                }
            }
        }

        // Jika belum ada token atau token lama sudah hangus/expired, buat Snap Token baru
        if (empty($snapToken) || $isExpired) {
            $midtransOrderId = 'SC-' . $pesanan['id'] . '-' . time();
            $params = [
                'transaction_details' => [
                    'order_id'     => $midtransOrderId,
                    'gross_amount' => (int) $pesanan['total'],
                ],
                'customer_details' => [
                    'first_name' => $pesanan['nama_pelanggan'],
                    'email'      => $pesanan['email_pelanggan'] ?: (session()->get('email') ?? 'customer@streetculture.test'),
                    'phone'      => $pesanan['nomor_telepon'],
                ],
                'callbacks' => [
                    'finish'   => base_url('payment/finish'),
                    'unfinish' => base_url('dashboard/riwayat?status=pending'),
                    'error'    => base_url('dashboard/riwayat?status=error'),
                ],
            ];

            try {
                $snapToken = $midtransService->getSnapToken($params);
                $this->pesananModel->update($id, [
                    'midtrans_order_id'   => $midtransOrderId,
                    'midtrans_snap_token' => $snapToken,
                    'status'              => 'pending',
                    'updated_at'          => date('Y-m-d H:i:s'),
                ]);
                $pesanan['midtrans_order_id']   = $midtransOrderId;
                $pesanan['midtrans_snap_token'] = $snapToken;
            } catch (\Exception $e) {
                log_message('error', 'Gagal generate ulang snap token: ' . $e->getMessage());
            }
        }

        return view('website/order_pay', [
            'title'             => 'Lanjutkan Pembayaran #' . str_pad($id, 4, '0', STR_PAD_LEFT),
            'pesanan'           => $pesanan,
            'snapToken'         => $snapToken,
            'midtransClientKey' => $midtransService->getClientKey(),
            'snapUrl'           => $midtransService->getSnapUrl(),
        ]);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}