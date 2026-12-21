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
    /** Batas jumlah per baris item dan pesanan pending yang boleh menahan stok sekaligus (F-03, N-03). */
    private const MAX_QTY_PER_LINE      = 50;
    private const MAX_PENDING_PER_USER  = 5;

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
        // Tidak ada view dashboard terpisah: arahkan ke halaman akun
        return redirect()->to(base_url('dashboard/account'));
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

    /**
     * Mengambil seluruh produk pembentuk paket bundle (Produk Utama + seluruh Item Pendamping)
     * secara konsisten agar harga & stok sinkron di halaman detail bundle, keranjang, dan checkout.
     *
     * @return array<int, array<string, mixed>>
     */
    private function resolveBundleProducts(array $bundleRow): array
    {
        $mainProductId = (int) ($bundleRow['main_product_id'] ?? 0);
        if ($mainProductId <= 0) {
            return [];
        }

        $mainProduct = $this->db->table('produk')
            ->select('id, nama_produk, harga, gambar, stok')
            ->where('id', $mainProductId)
            ->get()->getRowArray();

        if (!$mainProduct) {
            return [];
        }

        $companions = $this->db->table('produk_bundle')
            ->select('produk.id, produk.nama_produk, produk.harga, produk.gambar, produk.stok')
            ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
            ->where('produk_bundle.main_product_id', $mainProductId)
            ->where('produk_bundle.bundle_product_id !=', $mainProductId)
            ->get()->getResultArray();

        if (empty($companions)) {
            return [];
        }

        $ordered = [];
        $seen = [];
        foreach (array_merge([$mainProduct], $companions) as $row) {
            $pid = (int) ($row['id'] ?? 0);
            if ($pid > 0 && !isset($seen[$pid])) {
                $seen[$pid] = true;
                $ordered[] = $row;
            }
        }

        return $ordered;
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
            if (!$bundle) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => 'Paket bundle tidak ditemukan.'
                    ])->setStatusCode(404);
                }
                return redirect()->back()->with('error', 'Paket bundle tidak ditemukan.');
            }

            $mainProductId = (int) $bundle['main_product_id'];

            // Ambil seluruh anggota paket bundle: Produk Utama + Item Pendamping
            $bundleItems = $this->resolveBundleProducts($bundle);

            if (empty($bundleItems)) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => 'Komponen paket bundle tidak tersedia.'
                    ])->setStatusCode(400);
                }
                return redirect()->back()->with('error', 'Komponen paket bundle tidak tersedia.');
            }

            $dynamicPrice = 0;
            $originalPrice = 0;
            $itemNames = [];
            foreach ($bundleItems as $bItem) {
                if ((int) ($bItem['stok'] ?? 0) <= 0) {
                    $msg = "Maaf, stok komponen bundle {$bItem['nama_produk']} sedang habis.";
                    if ($this->request->isAJAX()) {
                        return $this->response->setJSON([
                            'status'  => 'error',
                            'message' => $msg
                        ])->setStatusCode(400);
                    }
                    return redirect()->back()->with('error', $msg);
                }
                $pricing = $this->produkModel->getHargaFinal($bItem['id'], $bItem['harga']);
                $finalP = (int) $pricing['harga_final'];
                $dynamicPrice += $finalP;
                $originalPrice += (int) $bItem['harga'];
                $itemNames[] = $bItem['nama_produk'];
            }

            if ($dynamicPrice <= 0) {
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => 'Harga paket bundle tidak valid.'
                    ])->setStatusCode(400);
                }
                return redirect()->back()->with('error', 'Harga paket bundle tidak valid.');
            }

            $price = $dynamicPrice;

            $bundleTitle = !empty($bundle['keterangan_bundle']) ? $bundle['keterangan_bundle'] : 'REKOMENDASI BUNDLE';
            if (!empty($itemNames)) {
                $bundleTitle .= ' (' . implode(' + ', $itemNames) . ')';
            }

            $img = $this->parseImage($bundle['bundle_image']);
            if (empty($img) || $img === 'default.png' || $img === 'default.jpg') {
                if (!empty($bundleItems[0]['gambar'])) {
                    $img = basename((string) $bundleItems[0]['gambar']);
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
                'product_id'      => $bundle['id'],
                'bundle_id'       => $bundle['id'],
                'main_product_id' => $mainProductId,
                'name'            => $bundleTitle,
                'bundle_contents' => $itemNames,
                'price'           => $price,
                'original_price'  => $originalPrice,
                'is_diskon'       => $originalPrice > $price,
                'badge_text'      => 'BUNDLE',
                'img'             => $img,
                'size'            => $sizeDesc,
                'sizes_detail'    => $ukuranPost,
                'qty'             => 1,
                'type'            => 'Bundle Item'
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
        } else {
            $resolvedSize = $this->resolveProductSize($product, $size);
            if ($resolvedSize === null) {
                $msg = $this->sizeErrorMessage($product);
                if ($this->request->isAJAX()) {
                    return $this->response->setJSON(['status' => 'error', 'message' => $msg])->setStatusCode(400);
                }
                return redirect()->back()->with('error', $msg);
            }
            $size = $resolvedSize;
        }

        $availableStok = (int) ($product['stok'] ?? 0);
        if ($availableStok <= 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Maaf, stok produk sedang habis.'
                ])->setStatusCode(400);
            }
            return redirect()->back()->with('error', 'Maaf, stok produk sedang habis.');
        }

        $qty = min(self::MAX_QTY_PER_LINE, max(1, (int) ($this->request->getPost('qty') ?? 1)));
        $cart = session()->get('cart') ?? [];

        $existingProductQty = 0;
        foreach ($cart as $cItem) {
            if (($cItem['type'] ?? 'Single Item') !== 'Bundle Item' && (int) ($cItem['product_id'] ?? 0) === (int) $product['id']) {
                $existingProductQty += (int) ($cItem['qty'] ?? 0);
            }
        }

        if ($existingProductQty + $qty > $availableStok) {
            $msg = $existingProductQty > 0
                ? "Maaf, stok {$product['nama_produk']} hanya tersedia {$availableStok} pcs (sudah ada {$existingProductQty} di keranjang)."
                : "Maaf, stok {$product['nama_produk']} hanya tersedia {$availableStok} pcs.";
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $msg
                ])->setStatusCode(400);
            }
            return redirect()->back()->with('error', $msg);
        }

        $found = false;

        foreach ($cart as &$item) {
            if (($item['type'] ?? 'Single Item') !== 'Bundle Item' && (int) $item['product_id'] === (int) $product['id'] && $item['size'] == $size) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }
        unset($item);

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

        // Cek ketersediaan stok produk di database
        if (($item['type'] ?? 'Single Item') === 'Bundle Item') {
            $bundleId = (int) ($item['bundle_id'] ?? $item['product_id'] ?? 0);
            $bundleRow = $this->bundleModel->find($bundleId);
            if (!$bundleRow && !empty($item['main_product_id'])) {
                $bundleRow = $this->bundleModel->where('main_product_id', (int) $item['main_product_id'])->first();
            }
            if (!$bundleRow) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Paket bundle tidak ditemukan.'
                ])->setStatusCode(404);
            }
            $bItems = $this->resolveBundleProducts($bundleRow);
            if (empty($bItems)) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Komponen paket bundle tidak tersedia.'
                ])->setStatusCode(400);
            }
            foreach ($bItems as $bi) {
                $compStok = (int) ($bi['stok'] ?? 0);
                if ($compStok <= 0) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "Maaf, stok komponen bundle {$bi['nama_produk']} sedang habis."
                    ])->setStatusCode(400);
                }
                if ($newQty > $compStok) {
                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "Maaf, stok komponen bundle {$bi['nama_produk']} hanya tersedia {$compStok} pcs."
                    ])->setStatusCode(400);
                }
            }
        } elseif (!empty($item['product_id'])) {
            $prod = $this->produkModel->find($item['product_id']);
            if (!$prod) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Produk tidak ditemukan.'
                ])->setStatusCode(404);
            }
            $availableStok = (int) ($prod['stok'] ?? 0);
            if ($availableStok <= 0) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "Maaf, stok produk {$prod['nama_produk']} sedang habis."
                ])->setStatusCode(400);
            }
            $otherQty = 0;
            foreach ($cart as $cIdx => $cItem) {
                if ((string) $cIdx !== (string) $index && ($cItem['type'] ?? 'Single Item') !== 'Bundle Item' && (int) ($cItem['product_id'] ?? 0) === (int) $prod['id']) {
                    $otherQty += (int) ($cItem['qty'] ?? 0);
                }
            }
            if ($otherQty + $newQty > $availableStok) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "Maaf, stok hanya tersedia {$availableStok} pcs."
                ])->setStatusCode(400);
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

        if (($cart[$index]['type'] ?? 'Single Item') === 'Bundle Item') {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Ukuran paket bundle diatur melalui halaman detail bundle.'
            ])->setStatusCode(400);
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
            $prodForSize = !empty($prodId) ? ($prod ?? null) : null;
            $resolved    = $prodForSize ? $this->resolveProductSize($prodForSize, $newSize) : null;
            if ($resolved === null) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $prodForSize ? $this->sizeErrorMessage($prodForSize) : 'Produk tidak ditemukan.'
                ])->setStatusCode(400);
            }
            $cart[$index]['size'] = $resolved;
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

                $mainProductId = (int) $bundle['main_product_id'];
                $bundleItems = $this->resolveBundleProducts($bundle);

                if (empty($bundleItems)) {
                    return redirect()->back()->with('error', 'Komponen paket bundle tidak tersedia.');
                }

                $dynamicPrice = 0;
                $originalPrice = 0;
                $itemNames = [];
                foreach ($bundleItems as $bItem) {
                    if ((int) ($bItem['stok'] ?? 0) <= 0) {
                        return redirect()->back()->with('error', "Maaf, stok komponen bundle {$bItem['nama_produk']} sedang habis.");
                    }
                    $pricing = $this->produkModel->getHargaFinal($bItem['id'], $bItem['harga']);
                    $finalP = (int) $pricing['harga_final'];
                    $dynamicPrice += $finalP;
                    $originalPrice += (int) $bItem['harga'];
                    $itemNames[] = $bItem['nama_produk'];
                }

                if ($dynamicPrice <= 0) {
                    return redirect()->back()->with('error', 'Harga paket bundle tidak valid.');
                }

                $price = $dynamicPrice;

                $bundleTitle = !empty($bundle['keterangan_bundle']) ? $bundle['keterangan_bundle'] : 'REKOMENDASI BUNDLE';
                if (!empty($itemNames)) {
                    $bundleTitle .= ' (' . implode(' + ', $itemNames) . ')';
                }

                $img = $this->parseImage($bundle['bundle_image']);
                if (empty($img) || $img === 'default.png' || $img === 'default.jpg') {
                    if (!empty($bundleItems[0]['gambar'])) {
                        $img = basename((string) $bundleItems[0]['gambar']);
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
                    'product_id'      => $bundle['id'],
                    'bundle_id'       => $bundle['id'],
                    'main_product_id' => $mainProductId,
                    'name'            => $bundleTitle,
                    'bundle_contents' => $itemNames,
                    'price'           => $price,
                    'original_price'  => $originalPrice,
                    'is_diskon'       => $originalPrice > $price,
                    'badge_text'      => 'BUNDLE',
                    'img'             => $img,
                    'size'            => $selectedSize ?: 'M',
                    'qty'             => 1,
                    'type'            => 'Bundle Item'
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
                } else {
                    $resolvedSize = $this->resolveProductSize($product, $size);
                    if ($resolvedSize === null) {
                        return redirect()->back()->with('error', $this->sizeErrorMessage($product));
                    }
                    $size = $resolvedSize;
                }
                $availableStok = (int) ($product['stok'] ?? 0);
                if ($availableStok <= 0) {
                    return redirect()->back()->with('error', 'Maaf, stok produk sedang habis.');
                }
                $qty = min(self::MAX_QTY_PER_LINE, max(1, (int) ($this->request->getVar('qty') ?? 1)));
                if ($qty > $availableStok) {
                    return redirect()->back()->with('error', "Maaf, stok {$product['nama_produk']} hanya tersedia {$availableStok} pcs.");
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

        $isAjax = $this->request->isAJAX()
            || $this->request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest'
            || (bool) $this->request->getPost('is_ajax');

        $errorResponse = function (string $message, int $statusCode = 400) use ($isAjax) {
            if ($isAjax) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $message
                ])->setStatusCode($statusCode);
            }
            return redirect()->back()->with('error', $message);
        };

        $userId = (int) session()->get('user_id');

        // Batasi frekuensi checkout & jumlah pesanan pending per akun: klik ganda / skrip tidak boleh menahan stok tanpa batas (F-03, N-03)
        if (\Config\Services::throttler()->check('checkout_' . $userId, 6, 60) === false) {
            return $errorResponse('Terlalu banyak percobaan checkout. Tunggu sebentar lalu coba lagi.', 429);
        }

        $pendingCount = $this->db->table('pesanan')
            ->where('user_id', $userId)
            ->whereIn('status', ['pending', 'ditolak'])
            ->countAllResults();
        if ($pendingCount >= self::MAX_PENDING_PER_USER) {
            return $errorResponse('Anda masih memiliki ' . $pendingCount . ' pesanan yang belum dibayar. Selesaikan atau tunggu hingga kedaluwarsa sebelum membuat pesanan baru.', 400);
        }

        // 0. Validasi Metode Pembayaran (QRIS DANA atau Midtrans)
        $rawMetode = $this->request->getPost('metode_pembayaran');
        $metodePembayaran = ($rawMetode === null)
            ? PesananModel::METHOD_MIDTRANS
            : strtolower(trim((string) $rawMetode));

        if (!in_array($metodePembayaran, PesananModel::PAYMENT_METHODS, true)) {
            return $errorResponse('Metode pembayaran tidak valid. Pilih QRIS (QRIS DANA) atau Payment Gateway Midtrans.', 422);
        }

        // 1. Validasi Kelengkapan Alur Pengiriman
        $namaPenerima = trim($this->request->getPost('nama_penerima') ?? '');
        $email = trim($this->request->getPost('email') ?? '');
        $phone = trim($this->request->getPost('phone') ?? '');
        $city = trim($this->request->getPost('city') ?? '');
        $address = trim($this->request->getPost('address') ?? '');

        if (empty($namaPenerima) || empty($phone) || empty($city) || empty($address)) {
            return $errorResponse('Lengkapi seluruh data penerima dan alamat pengiriman.', 400);
        }
        if (mb_strlen($namaPenerima) > 100 || mb_strlen($city) > 50 || mb_strlen($address) > 500) {
            return $errorResponse('Nama maksimal 100 karakter, kota maksimal 50 karakter, dan alamat maksimal 500 karakter.', 400);
        }
        if (!preg_match('/^\+?[0-9][0-9\s\-]{7,18}$/', $phone)) {
            return $errorResponse('Nomor telepon tidak valid. Gunakan 8-20 digit angka.', 400);
        }
        if ($email !== '' && (mb_strlen($email) > 100 || !filter_var($email, FILTER_VALIDATE_EMAIL))) {
            return $errorResponse('Format email tidak valid.', 400);
        }

        // 2. Decode Item Checkout
        $itemsJson = $this->request->getPost('items_json');
        $rawItems = json_decode((string) $itemsJson, true);

        if (empty($rawItems) || !is_array($rawItems)) {
            return $errorResponse('Data pesanan tidak valid atau keranjang kosong.', 400);
        }

        // 3. Resolusi struktur item per baris (mendukung keranjang campuran bundle + produk tunggal)
        $parsedItems = [];
        $allProductIds = [];

        foreach ($rawItems as $item) {
            if (!is_array($item)) {
                return $errorResponse('Format item pesanan tidak valid.', 400);
            }
            $qty = min(self::MAX_QTY_PER_LINE, max(1, (int) ($item['qty'] ?? 1)));
            $isBundle = isset($item['type']) && $item['type'] === 'Bundle Item';

            if ($isBundle) {
                $bId = (int) ($item['bundle_id'] ?? $item['product_id'] ?? 0);
                $bundleRow = $bId > 0 ? $this->bundleModel->find($bId) : null;
                if (!$bundleRow && $bId > 0) {
                    $bundleRow = $this->bundleModel->where('main_product_id', $bId)->first();
                }
                if (!$bundleRow) {
                    return $errorResponse('Paket bundle tidak ditemukan atau sudah tidak tersedia.', 404);
                }

                $mainProdId = (int) ($bundleRow['main_product_id'] ?? 0);
                $bRows = $this->db->table('produk_bundle')
                    ->select('bundle_product_id')
                    ->distinct()
                    ->where('main_product_id', $mainProdId)
                    ->where('bundle_product_id !=', $mainProdId)
                    ->get()->getResultArray();

                $compCountMap = [];
                if ($mainProdId > 0) {
                    $compCountMap[$mainProdId] = 1;
                    $allProductIds[] = $mainProdId;
                }

                $companionCount = 0;
                foreach ($bRows as $br) {
                    $cid = (int) ($br['bundle_product_id'] ?? 0);
                    if ($cid > 0) {
                        $compCountMap[$cid] = ($compCountMap[$cid] ?? 0) + 1;
                        $allProductIds[] = $cid;
                        $companionCount++;
                    }
                }

                if ($mainProdId <= 0 || $companionCount === 0) {
                    return $errorResponse('Komponen paket bundle tidak ditemukan.', 400);
                }

                $parsedItems[] = [
                    'is_bundle'  => true,
                    'qty'        => $qty,
                    'bundle_row' => $bundleRow,
                    'comp_map'   => $compCountMap,
                    'item'       => $item,
                ];
            } else {
                $prodId = (int) ($item['product_id'] ?? 0);
                if ($prodId <= 0) {
                    return $errorResponse('Produk tidak valid.', 400);
                }
                $allProductIds[] = $prodId;

                $parsedItems[] = [
                    'is_bundle' => false,
                    'qty'       => $qty,
                    'prod_id'   => $prodId,
                    'item'      => $item,
                ];
            }
        }

        $allProductIds = array_values(array_unique($allProductIds));
        sort($allProductIds, SORT_NUMERIC);

        // 4. Transaksi DB dengan penguncian baris (SELECT ... FOR UPDATE) & verifikasi harga server
        $finalTotal = 0;
        $verifiedItems = [];
        $pesananId = null;

        $this->db->transBegin();

        try {
            $placeholders = implode(',', array_fill(0, count($allProductIds), '?'));
            $lockedRows = $this->db->query(
                "SELECT id, nama_produk, gambar, harga, stok, sizes FROM produk WHERE id IN ({$placeholders}) ORDER BY id ASC FOR UPDATE",
                $allProductIds
            )->getResultArray();

            $lockedProducts = [];
            foreach ($lockedRows as $lr) {
                $lockedProducts[(int) $lr['id']] = $lr;
            }

            $requiredStock = [];

            foreach ($parsedItems as $pItem) {
                $qty = $pItem['qty'];
                $item = $pItem['item'];

                if ($pItem['is_bundle']) {
                    $dynamicUnitPrice = 0;
                    $bundleComponents = [];
                    $itemNames = [];

                    foreach ($pItem['comp_map'] as $cid => $compCount) {
                        if (!isset($lockedProducts[$cid])) {
                            $this->db->transRollback();
                            return $errorResponse('Salah satu produk dalam paket bundle tidak ditemukan.', 404);
                        }
                        $compProd = $lockedProducts[$cid];
                        $neededForLine = $compCount * $qty;
                        $requiredStock[$cid] = ($requiredStock[$cid] ?? 0) + $neededForLine;

                        if ($requiredStock[$cid] > (int) $compProd['stok']) {
                            $this->db->transRollback();
                            return $errorResponse("Maaf, stok komponen bundle {$compProd['nama_produk']} tidak mencukupi.", 400);
                        }

                        $pricing = $this->produkModel->getHargaFinal($cid, $compProd['harga']);
                        $dynamicUnitPrice += ((int) $pricing['harga_final']) * $compCount;
                        $bundleComponents[] = [
                            'produk_id' => $cid,
                            'qty'       => $neededForLine,
                        ];
                        $itemNames[] = $compProd['nama_produk'];
                    }

                    if ($dynamicUnitPrice <= 0) {
                        $this->db->transRollback();
                        return $errorResponse('Harga paket bundle tidak valid.', 400);
                    }

                    $finalTotal += ($dynamicUnitPrice * $qty);
                    $bundleRow = $pItem['bundle_row'];
                    $bundleTitle = !empty($bundleRow['keterangan_bundle']) ? $bundleRow['keterangan_bundle'] : 'REKOMENDASI BUNDLE';
                    if (!empty($itemNames)) {
                        $bundleTitle .= ' (' . implode(' + ', $itemNames) . ')';
                    }
                    $bundleImg = $this->parseImage($bundleRow['bundle_image'] ?? '');
                    if (empty($bundleImg) || $bundleImg === 'default.png' || $bundleImg === 'default.jpg') {
                        $firstCid = array_key_first($pItem['comp_map']);
                        $bundleImg = basename((string) ($lockedProducts[$firstCid]['gambar'] ?? 'default.jpg'));
                    }

                    $verifiedItems[] = [
                        'produk_id'         => null,
                        'produk_name'       => mb_substr($bundleTitle, 0, 255),
                        'gambar'            => basename((string) $bundleImg),
                        'harga'             => $dynamicUnitPrice,
                        'qty'               => $qty,
                        'size'              => mb_substr(trim(strip_tags((string) ($item['size'] ?? 'M'))), 0, 255) ?: 'M',
                        'item_id'           => 'BUNDLE-' . (int) ($bundleRow['id'] ?? 0),
                        'bundle_components' => json_encode($bundleComponents),
                    ];
                } else {
                    $prodId = $pItem['prod_id'];
                    if (!isset($lockedProducts[$prodId])) {
                        $this->db->transRollback();
                        return $errorResponse('Produk tidak ditemukan dalam sistem.', 404);
                    }

                    $prod = $lockedProducts[$prodId];

                    $resolvedSize = $this->resolveProductSize($prod, (string) ($item['size'] ?? ''));
                    if ($resolvedSize === null) {
                        $this->db->transRollback();
                        return $errorResponse($this->sizeErrorMessage($prod), 400);
                    }

                    $requiredStock[$prodId] = ($requiredStock[$prodId] ?? 0) + $qty;

                    if ($requiredStock[$prodId] > (int) $prod['stok']) {
                        $this->db->transRollback();
                        return $errorResponse("Maaf, stok produk {$prod['nama_produk']} tidak mencukupi.", 400);
                    }

                    // Ambil harga resmi dari DB (termasuk diskon promo aktif dari Modul 05)
                    $pricing = $this->produkModel->getHargaFinal($prod['id'], $prod['harga']);
                    $unitPrice = (int) $pricing['harga_final'];
                    $finalTotal += ($unitPrice * $qty);

                    $verifiedItems[] = [
                        'produk_id'         => (int) $prod['id'],
                        'produk_name'       => $prod['nama_produk'],
                        'gambar'            => basename((string) $prod['gambar']),
                        'harga'             => $unitPrice,
                        'qty'               => $qty,
                        'size'              => $resolvedSize,
                        'item_id'           => 'P' . (int) $prod['id'],
                        'bundle_components' => null,
                    ];
                }
            }

            // Kurangi stok secara atomik dengan syarat stok >= qty (anti-oversell)
            ksort($requiredStock, SORT_NUMERIC);
            foreach ($requiredStock as $pid => $decQty) {
                $this->db->query(
                    'UPDATE produk SET stok = stok - ? WHERE id = ? AND stok >= ?',
                    [$decQty, $pid, $decQty]
                );
                if ($this->db->affectedRows() !== 1) {
                    $prodName = $lockedProducts[$pid]['nama_produk'] ?? ('#' . $pid);
                    $this->db->transRollback();
                    return $errorResponse("Maaf, stok produk {$prodName} tidak mencukupi.", 400);
                }
            }

            $this->pesananModel->insert([
                'user_id'            => session()->get('user_id'),
                'tanggal'            => date('Y-m-d'),
                'total'              => $finalTotal,
                'metode_pembayaran'  => $metodePembayaran,
                'status'             => 'pending',
                'stock_restored'     => 0,
                'nama_pelanggan'     => $namaPenerima,
                'email_pelanggan'    => $email,
                'nomor_telepon'      => $phone,
                'alamat_lengkap'     => $address,
                'kota'               => $city,
                'nomor_resi'         => '-',
                'catatan_pembayaran' => ''
            ]);

            $pesananId = $this->pesananModel->getInsertID();

            foreach ($verifiedItems as $vItem) {
                $this->detailModel->insert([
                    'pesanan_id'        => $pesananId,
                    'produk_id'         => $vItem['produk_id'],
                    'produk_name'       => $vItem['produk_name'],
                    'gambar'            => $vItem['gambar'],
                    'harga'             => $vItem['harga'],
                    'qty'               => $vItem['qty'],
                    'size'              => $vItem['size'],
                    'bundle_components' => $vItem['bundle_components'],
                ]);
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                return $errorResponse('Terjadi kesalahan saat menyimpan pesanan.', 500);
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Checkout gagal: ' . $e->getMessage());
            return $errorResponse('Gagal memproses pesanan. Silakan coba lagi.', 500);
        }

        // 5. Bersihkan Sesi Checkout: hanya baris keranjang yang benar-benar dipesan (mis. "Beli Sekarang" tidak boleh menghapus isi keranjang lain)
        $orderedKeys = [];
        foreach ($rawItems as $ri) {
            $orderedKeys[$this->cartLineKey($ri)] = true;
        }
        $remainingCart = array_values(array_filter(
            session()->get('cart') ?? [],
            fn ($line) => !isset($orderedKeys[$this->cartLineKey($line)])
        ));
        if ($remainingCart === []) {
            session()->remove('cart');
        } else {
            session()->set('cart', $remainingCart);
        }
        session()->remove('checkout_items');
        session()->remove('total_harga');

        // 6A. Jika memilih QRIS (QRIS DANA): JANGAN panggil API Midtrans, langsung arahkan ke halaman bayar QRIS
        if ($metodePembayaran === PesananModel::METHOD_QRIS_DANA) {
            $qrisPayUrl = base_url('dashboard/bayar/' . $pesananId);
            if ($isAjax) {
                return $this->response->setJSON([
                    'status'            => 'success',
                    'metode_pembayaran' => PesananModel::METHOD_QRIS_DANA,
                    'message'           => 'Pesanan berhasil dibuat. Silakan pindai QRIS DANA dan unggah bukti pembayaran Anda.',
                    'pesanan_id'        => $pesananId,
                    'midtrans_order_id' => null,
                    'snap_token'        => null,
                    'redirect_url'      => $qrisPayUrl,
                ]);
            }

            return redirect()->to($qrisPayUrl);
        }

        // 6B. Jika memilih Midtrans: Inisialisasi Midtrans Snap Token (di luar transaksi DB agar lock tidak tertahan saat HTTP call)
        $midtransService = new MidtransService();
        $midtransOrderId = 'SC-' . $pesananId . '-' . time();

        $itemDetails = [];
        foreach ($verifiedItems as $vi) {
            $itemDetails[] = [
                'id'       => (string) ($vi['item_id'] ?? 'ITEM'),
                'price'    => (int) $vi['harga'],
                'quantity' => (int) $vi['qty'],
                'name'     => mb_substr((string) ($vi['produk_name'] ?? 'Item'), 0, 50),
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
            'expiry'           => $this->snapExpiry(),
            'callbacks'        => [
                'finish'   => base_url('payment/finish'),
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

        if ($isAjax) {
            return $this->response->setJSON([
                'status'            => 'success',
                'metode_pembayaran' => PesananModel::METHOD_MIDTRANS,
                'message'           => 'Pesanan berhasil dibuat.',
                'pesanan_id'        => $pesananId,
                'midtrans_order_id' => $midtransOrderId,
                'snap_token'        => $snapToken,
                'redirect_url'      => base_url('order/success/' . $pesananId)
            ]);
        }

        return redirect()->to(base_url('order/success/' . $pesananId));
    }


    public function riwayat()
    {
        if ($redirect = $this->checkLogin())
            return $redirect;

        $userId = session()->get('user_id');

        // T10-01: pesanan milik user, terbaru lebih dulu (dibatasi agar halaman tetap ringan)
        $orders = $this->db->table('pesanan')
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->limit(100)
            ->get()->getResultArray();

        // Ulasan yang sudah pernah dibuat oleh user ini
        $reviewedKeys = [];
        $existing = $this->ulasanModel->where('user_id', $userId)->findAll();
        foreach ($existing as $ex) {
            $reviewedKeys[$ex['pesanan_id'] . '_' . $ex['produk_id']] = true;
        }

        // Seluruh rincian barang dalam SATU query (bukan satu query per pesanan)
        $itemsByOrder = [];
        $orderIds     = array_column($orders, 'id');
        if ($orderIds !== []) {
            $allItems = $this->db->table('pesanan_detail')
                ->whereIn('pesanan_id', $orderIds)
                ->orderBy('id', 'ASC')
                ->get()->getResultArray();

            // Data lama tanpa produk_id dicocokkan lewat nama produk (satu query untuk semua)
            $legacyNames = [];
            foreach ($allItems as $it) {
                if (empty($it['produk_id']) && empty($it['bundle_components'])) {
                    $legacyNames[] = trim((string) preg_replace('/^\[UPGRADE[^\]]*\]\s*/i', '', (string) ($it['produk_name'] ?? '')));
                }
            }
            $nameToId = [];
            if ($legacyNames !== []) {
                foreach ($this->db->table('produk')->select('id, nama_produk')->whereIn('nama_produk', array_values(array_unique($legacyNames)))->get()->getResultArray() as $pr) {
                    $nameToId[$pr['nama_produk']] = (int) $pr['id'];
                }
            }

            foreach ($allItems as $it) {
                $reviewId = (int) ($it['produk_id'] ?? 0);

                if ($reviewId === 0 && !empty($it['bundle_components'])) {
                    // Item bundle diulas lewat produk utama (komponen pertama)
                    $components = json_decode((string) $it['bundle_components'], true);
                    $reviewId   = (int) ($components[0]['produk_id'] ?? 0);
                } elseif ($reviewId === 0) {
                    $clean    = trim((string) preg_replace('/^\[UPGRADE[^\]]*\]\s*/i', '', (string) ($it['produk_name'] ?? '')));
                    $reviewId = $nameToId[$clean] ?? 0;
                }

                $it['produk_id']                       = $reviewId;
                $itemsByOrder[(int) $it['pesanan_id']][] = $it;
            }
        }

        $dataRiwayat = [];
        $readyForReview = [];
        foreach ($orders as $order) {
            $items = $itemsByOrder[(int) $order['id']] ?? [];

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
            ->limit(300)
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
        // Pelanggan hanya boleh menyatakan "diterima" setelah barang dikirim
        if ($status !== 'dikirim') {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan hanya dapat diselesaikan setelah berstatus Dikirim.');
        }

        $this->pesananModel->update($id, [
            'status'     => 'selesai',
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'))->with('success', 'Pesanan #SC-' . str_pad($id, 5, '0', STR_PAD_LEFT) . ' telah berhasil dinyatakan selesai. Terima kasih telah berbelanja! Silakan berikan ulasan produk Anda.');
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

    /**
     * Kunci identitas satu baris keranjang / item checkout (bundle per bundle_id, produk per id + ukuran).
     *
     * @param mixed $line
     */
    private function cartLineKey($line): string
    {
        if (!is_array($line)) {
            return '?';
        }

        if (($line['type'] ?? '') === 'Bundle Item') {
            return 'B' . (int) ($line['bundle_id'] ?? $line['product_id'] ?? 0);
        }

        return 'P' . (int) ($line['product_id'] ?? 0) . '|' . strtoupper(trim((string) ($line['size'] ?? '')));
    }

    /**
     * Susun ulang item_details Midtrans dari rincian pesanan agar selisihnya cocok dengan gross_amount.
     *
     * @return array<int, array<string, mixed>>
     */
    private function rebuildItemDetails(int $pesananId, int $total): array
    {
        $details = $this->db->table('pesanan_detail')->where('pesanan_id', $pesananId)->get()->getResultArray();

        $items = [];
        $sum   = 0;
        foreach ($details as $d) {
            $price = (int) ($d['harga'] ?? 0);
            $qty   = max(1, (int) ($d['qty'] ?? 1));
            $sum  += $price * $qty;
            $items[] = [
                'id'       => !empty($d['produk_id']) ? 'P' . (int) $d['produk_id'] : 'D' . (int) $d['id'],
                'price'    => $price,
                'quantity' => $qty,
                'name'     => mb_substr((string) ($d['produk_name'] ?? 'Item'), 0, 50),
            ];
        }

        // Midtrans menolak bila jumlah item_details berbeda dari gross_amount
        return ($items !== [] && $sum === $total) ? $items : [];
    }

    /**
     * Masa berlaku tagihan Snap: sama dengan batas kedaluwarsa pesanan pending (command orders:expire).
     *
     * @return array{unit: string, duration: int}
     */
    private function snapExpiry(): array
    {
        return ['unit' => 'hours', 'duration' => PesananModel::PENDING_EXPIRY_HOURS];
    }

    /**
     * Cocokkan ukuran yang dikirim klien dengan daftar ukuran produk (kolom `sizes`, dipisah koma).
     * Produk tanpa daftar ukuran / ALL SIZE selalu bernilai 'ALL SIZE'. Mengembalikan null bila ukuran tidak tersedia.
     */
    private function resolveProductSize(array $product, string $requested): ?string
    {
        $allowed = array_values(array_filter(array_map(
            static fn ($s) => strtoupper(trim($s)),
            explode(',', (string) ($product['sizes'] ?? ''))
        ), static fn ($s) => $s !== ''));

        if ($allowed === [] || $allowed === ['ALL SIZE']) {
            return 'ALL SIZE';
        }

        $requested = strtoupper(trim($requested));

        return in_array($requested, $allowed, true) ? $requested : null;
    }

    /**
     * Sinkronkan ukuran di keranjang (addToCart) dan checkout.
     */
    private function sizeErrorMessage(array $product): string
    {
        return 'Ukuran tidak tersedia untuk ' . $product['nama_produk'] . '. Pilih salah satu: ' . trim((string) ($product['sizes'] ?? '')) . '.';
    }

    public function account()
    {
        if (!session()->has('user_id')) {
            return redirect()->to(base_url('login'));
        }

        $userModel = new UserModel();
        $userData = $userModel->find(session()->get('user_id'));

        $data = [
            'title' => 'My Account',
            'user'  => $userData,
        ];
        return view('website/account', $data);
    }

    /**
     * Ubah profil dasar akun (nama lengkap) — POST + CSRF (S-05b).
     */
    public function updateProfile()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');
        $name   = trim((string) ($this->request->getPost('name') ?? ''));

        if (!$this->validateData(['name' => $name], [
            'name' => 'required|min_length[3]|max_length[100]',
        ], [
            'name' => [
                'required'   => 'Nama lengkap wajib diisi.',
                'min_length' => 'Nama lengkap minimal 3 karakter.',
                'max_length' => 'Nama lengkap maksimal 100 karakter.',
            ],
        ])) {
            $errors = $this->validator->getErrors();
            return redirect()->to(base_url('dashboard/account'))->with('error', reset($errors));
        }

        $this->userModel->update($userId, [
            'name'       => $name,
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        session()->set('name', $name);

        return redirect()->to(base_url('dashboard/account'))
            ->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Ubah password akun dengan verifikasi password lama & aturan strong_password — POST + CSRF (S-05b).
     */
    public function updatePassword()
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');
        $user   = $this->userModel->find($userId);
        if (!$user) {
            return redirect()->to(base_url('login'));
        }

        $input = [
            'current_password' => (string) ($this->request->getPost('current_password') ?? ''),
            'new_password'     => (string) ($this->request->getPost('new_password') ?? ''),
            'confirm_password' => (string) ($this->request->getPost('confirm_password') ?? ''),
        ];

        $rules = [
            'current_password' => 'required',
            'new_password'     => 'required|max_length[128]|strong_password',
            'confirm_password' => 'required|matches[new_password]',
        ];
        $messages = [
            'current_password' => ['required' => 'Password saat ini wajib diisi.'],
            'new_password'     => [
                'required'   => 'Password baru wajib diisi.',
                'max_length' => 'Password baru maksimal 128 karakter.',
            ],
            'confirm_password' => [
                'required' => 'Konfirmasi password baru wajib diisi.',
                'matches'  => 'Konfirmasi password tidak cocok dengan password baru.',
            ],
        ];

        if (!$this->validateData($input, $rules, $messages)) {
            $errors = $this->validator->getErrors();
            return redirect()->to(base_url('dashboard/account'))->with('error', reset($errors));
        }

        if (!password_verify($input['current_password'], (string) $user['password'])) {
            return redirect()->to(base_url('dashboard/account'))
                ->with('error', 'Password saat ini tidak sesuai.');
        }

        $now = date('Y-m-d H:i:s');
        $this->userModel->update($userId, [
            'password'            => password_hash($input['new_password'], PASSWORD_DEFAULT),
            'password_changed_at' => $now,
            'updated_at'          => $now,
        ]);

        // Regenerate sesi ini; sesi lain milik akun yang sama otomatis tidak berlaku lagi (AuthFilter)
        session()->regenerate(true);
        session()->set('auth_at', time());

        return redirect()->to(base_url('dashboard/account'))
            ->with('success', 'Password berhasil diperbarui.');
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

        // 4. Produk yang diulas harus benar-benar bagian dari pesanan ini (langsung atau komponen bundle)
        if ($produkId <= 0 || !$this->orderContainsProduct($pesananId, $produkId)) {
            return redirect()->back()->with('error', 'Produk tidak ada dalam pesanan ini.');
        }

        if (mb_strlen($komentar) > 1000) {
            return redirect()->back()->with('error', 'Komentar maksimal 1000 karakter.');
        }

        // 5. Cegah spam / duplikasi ulasan untuk pesanan & produk yang sama
        $existing = $this->ulasanModel
            ->where('pesanan_id', $pesananId)
            ->where('produk_id', $produkId)
            ->where('user_id', $userId)
            ->first();

        if ($existing) {
            return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'))
                ->with('error', 'Anda sudah pernah memberikan ulasan untuk produk ini pada pesanan terkait.');
        }

        // 6. Simpan Ulasan ke Database (unique key uk_ulasan_per_pesanan menolak klik ganda yang lolos pengecekan di atas)
        try {
            $this->ulasanModel->insert([
                'pesanan_id' => $pesananId,
                'produk_id'  => $produkId,
                'user_id'    => $userId,
                'rating'     => $rating,
                'komentar'   => $komentar,
                'created_at' => date('Y-m-d H:i:s')
            ]);

            return redirect()->to(base_url('dashboard/riwayat#tab=ulasan'))
                ->with('success', 'Terima kasih! Ulasan Anda telah berhasil dikirim.');
        } catch (\Throwable $e) {
            log_message('error', 'Gagal menyimpan ulasan: ' . $e->getMessage());

            return redirect()->back()->with('error', 'Ulasan tidak dapat disimpan. Mungkin Anda sudah mengulas produk ini.');
        }
    }

    /**
     * Apakah produk termasuk dalam pesanan (baris langsung, komponen bundle, atau data lama yang dicocokkan lewat nama)?
     */
    private function orderContainsProduct(int $pesananId, int $produkId): bool
    {
        $rows = $this->db->table('pesanan_detail')->where('pesanan_id', $pesananId)->get()->getResultArray();

        foreach ($rows as $row) {
            if ((int) ($row['produk_id'] ?? 0) === $produkId) {
                return true;
            }

            if (!empty($row['bundle_components'])) {
                foreach ((array) json_decode((string) $row['bundle_components'], true) as $comp) {
                    if ((int) ($comp['produk_id'] ?? 0) === $produkId) {
                        return true;
                    }
                }
                continue;
            }

            if (empty($row['produk_id'])) {
                $clean = trim((string) preg_replace('/^\[UPGRADE[^\]]*\]\s*/i', '', (string) ($row['produk_name'] ?? '')));
                $prod  = $clean !== '' ? $this->db->table('produk')->select('id')->where('nama_produk', $clean)->get()->getRowArray() : null;
                if ($prod && (int) $prod['id'] === $produkId) {
                    return true;
                }
            }
        }

        return false;
    }

    public function orderSuccess($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan || (int) ($pesanan['user_id'] ?? 0) !== (int) session()->get('user_id')) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan');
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
        $userId = (int) session()->get('user_id');
        if (!session()->get('isLoggedIn') || $userId <= 0) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Silakan login terlebih dahulu.'
            ])->setStatusCode(401);
        }

        $pesananId = (int) $this->request->getPost('pesanan_id');
        $action    = trim((string) ($this->request->getPost('action') ?? ''));
        $size      = substr(trim((string) ($this->request->getPost('size') ?? 'L')) ?: 'L', 0, 20);

        if (!$pesananId || !in_array($action, ['accept', 'reject'], true)) {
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

        if ((int) ($pesanan['user_id'] ?? 0) !== $userId) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Akses tidak sah ke pesanan ini.'
            ])->setStatusCode(403);
        }

        // Tawaran peningkatan hanya berlaku untuk pesanan yang sudah dibayar
        if (!in_array(strtolower((string) ($pesanan['status'] ?? '')), PesananModel::PAID_STATUSES, true)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tawaran peningkatan hanya tersedia untuk pesanan yang sudah dibayar.'
            ])->setStatusCode(400);
        }

        $existingLog = $this->upsellLogModel->getLogByPesanan($pesananId);
        if (!$existingLog) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tawaran upselling tidak ditemukan.'
            ])->setStatusCode(404);
        }

        $logStatus = strtolower((string) ($existingLog['status'] ?? ''));
        if (in_array($logStatus, ['accepted', 'rejected'], true)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tawaran upselling ini sudah pernah direspon sebelumnya (' . $logStatus . ').'
            ])->setStatusCode(409);
        }

        // AKSI 1: TOLAK PENAWARAN (AC-03 & TC-UPS-04)
        if ($action === 'reject') {
            $this->db->table('upsell_log')
                ->where('id', $existingLog['id'])
                ->where('status', 'offered')
                ->update([
                    'status'       => 'rejected',
                    'responded_at' => date('Y-m-d H:i:s'),
                ]);

            if ($this->db->affectedRows() === 0) {
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Tawaran upselling ini sudah pernah direspon sebelumnya.'
                ])->setStatusCode(409);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'action'  => 'reject',
                'message' => 'Tawaran peningkatan dilewati. Pesanan awal Anda tetap diproses.'
            ]);
        }

        // AKSI 2: TERIMA PENAWARAN (AC-04 & TC-UPS-05)
        $upsell = $this->upsellModel->find($existingLog['produk_upsell_id']);
        if (!$upsell || $upsell['is_active'] != 1) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Tawaran upselling ini sudah tidak aktif.'
            ])->setStatusCode(400);
        }

        $targetProductId = (int) $upsell['produk_id_tujuan'];
        $upgradeAmount = 0;
        $newPesananId = null;
        $targetProduct = null;

        $this->db->transBegin();

        try {
            // Klaim penawaran secara atomik agar permintaan ganda tidak membuat pesanan berulang
            $this->db->table('upsell_log')
                ->where('id', $existingLog['id'])
                ->where('status', 'offered')
                ->update([
                    'status'       => 'accepted',
                    'responded_at' => date('Y-m-d H:i:s'),
                ]);

            if ($this->db->affectedRows() === 0) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Tawaran upselling ini sudah pernah direspon sebelumnya.'
                ])->setStatusCode(409);
            }

            // Kunci baris produk tujuan (SELECT ... FOR UPDATE) & kurangi stok secara atomik
            $targetProduct = $this->db->query(
                'SELECT id, nama_produk, gambar, harga, stok, sizes FROM produk WHERE id = ? FOR UPDATE',
                [$targetProductId]
            )->getRowArray();

            $resolvedUpsellSize = $targetProduct ? $this->resolveProductSize($targetProduct, $size) : null;
            if ($targetProduct && $resolvedUpsellSize === null) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => $this->sizeErrorMessage($targetProduct)
                ])->setStatusCode(400);
            }
            $size = (string) $resolvedUpsellSize;

            if (!$targetProduct || (int) $targetProduct['stok'] < 1) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Maaf, stok produk versi premium sedang habis.'
                ])->setStatusCode(400);
            }

            $this->db->query(
                'UPDATE produk SET stok = stok - 1 WHERE id = ? AND stok >= 1',
                [(int) $targetProduct['id']]
            );

            if ($this->db->affectedRows() !== 1) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Maaf, stok produk versi premium sedang habis.'
                ])->setStatusCode(400);
            }

            $upgradeAmount = ((int) $upsell['selisih_harga'] > 0)
                ? (int) $upsell['selisih_harga']
                : (int) $this->produkModel->getHargaFinal($targetProduct['id'], $targetProduct['harga'])['harga_final'];

            $this->pesananModel->insert([
                'user_id'            => $pesanan['user_id'],
                'tanggal'            => date('Y-m-d'),
                'total'              => $upgradeAmount,
                'status'             => 'pending',
                'stock_restored'     => 0,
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
                'produk_id'   => (int) $targetProduct['id'],
                'produk_name' => '[UPGRADE PREMIUM] ' . $targetProduct['nama_produk'],
                'gambar'      => basename((string) $targetProduct['gambar']),
                'harga'       => $upgradeAmount,
                'qty'         => 1,
                'size'        => $size
            ]);

            $this->db->table('upsell_log')
                ->where('id', $existingLog['id'])
                ->update(['pesanan_baru_id' => $newPesananId]);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Gagal memproses transaksi upgrade di basis data.'
                ])->setStatusCode(500);
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', 'Respond upsell gagal: ' . $e->getMessage());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Terjadi kesalahan sistem saat memproses upgrade.'
            ])->setStatusCode(500);
        }

        // Generate Snap Token di luar transaksi DB agar row lock tidak tertahan saat HTTP call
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
            'expiry'    => $this->snapExpiry(),
            'callbacks' => [
                'finish'   => base_url('payment/finish'),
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

        return $this->response->setJSON([
            'status'            => 'success',
            'action'            => 'accept',
            'message'           => 'Pesanan upgrade berhasil dibuat! Membuka gerbang pembayaran...',
            'new_pesanan_id'    => $newPesananId,
            'midtrans_order_id' => $midtransOrderId,
            'snap_token'        => $snapToken,
            'redirect_url'      => base_url('order/success/' . $newPesananId)
        ]);
    }

    /**
     * Cek apakah Snap Token lama masih dapat dipakai.
     * Hanya MEMBACA status ke Midtrans (tidak menulis apa pun ke database).
     */
    private function isSnapTokenUsable(array $pesanan): bool
    {
        if (empty($pesanan['midtrans_snap_token']) || empty($pesanan['midtrans_order_id'])) {
            return false;
        }

        // Umur token = waktu pembuatan order ID Midtrans (SC-{id}-{timestamp}); updated_at ikut berubah saat sinkronisasi admin
        $createdTime = preg_match('/^SC-\d+-(\d{9,})$/', (string) $pesanan['midtrans_order_id'], $m)
            ? (int) $m[1]
            : (!empty($pesanan['updated_at']) ? strtotime((string) $pesanan['updated_at']) : strtotime((string) ($pesanan['tanggal'] ?? 'now')));

        // Tagihan Snap kedaluwarsa sesuai PENDING_EXPIRY_HOURS
        if ((time() - $createdTime) > PesananModel::PENDING_EXPIRY_HOURS * 3600) {
            return false;
        }

        try {
            $statusRes = (new MidtransService())->getStatus((string) $pesanan['midtrans_order_id']);
            if ($statusRes) {
                $rawStatus = is_object($statusRes) ? (array) $statusRes : $statusRes;
                $tStatus   = strtolower((string) ($rawStatus['transaction_status'] ?? ''));
                if (in_array($tStatus, ['expire', 'cancel', 'deny'], true)) {
                    return false;
                }
            }
        } catch (\Throwable $e) {
            // 404 "Transaction doesn't exist" = pelanggan belum memilih metode bayar di Snap: token masih valid.
            if (str_contains(strtolower($e->getMessage()), 'expire')) {
                return false;
            }
        }

        return true;
    }

    /**
     * GET dashboard/bayar/{id} — menampilkan halaman pembayaran sesuai metode pesanan:
     * - qris_dana: kode QRIS DANA toko + form unggah bukti pembayaran (tidak memanggil Midtrans).
     * - midtrans : halaman Snap Midtrans (tidak menulis data; pembuatan token baru lewat POST).
     */
    public function bayarUlang($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan || (int) $pesanan['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $status = strtolower((string) ($pesanan['status'] ?? ''));
        if (in_array($status, PesananModel::PAID_STATUSES, true)) {
            return redirect()->to(base_url('order/success/' . $id));
        }

        if ($status === 'dibatalkan') {
            return redirect()->to(base_url('dashboard/riwayat'))
                ->with('error', 'Pesanan ini sudah dibatalkan dan stoknya dikembalikan. Silakan buat pesanan baru.');
        }

        $metode = PesananModel::normalizePaymentMethod($pesanan['metode_pembayaran'] ?? null);
        if ($metode === PesananModel::METHOD_QRIS_DANA) {
            helper('setting');
            $items    = $this->detailModel->where('pesanan_id', (int) $pesanan['id'])->findAll();
            $buktiFile = basename(trim((string) ($pesanan['bukti_pembayaran'] ?? '')));
            $hasBukti  = $buktiFile !== '' && $this->resolveBuktiPath($buktiFile) !== null;

            return view('website/order_pay_qris', [
                'title'        => 'Pembayaran QRIS DANA #' . str_pad((string) $id, 4, '0', STR_PAD_LEFT),
                'pesanan'      => $pesanan,
                'items'        => $items,
                'qrisImageUrl' => get_qris_image_url(),
                'hasBukti'     => $hasBukti,
                'buktiUrl'     => $hasBukti ? base_url('dashboard/bukti-pembayaran/' . (int) $pesanan['id']) : '',
            ]);
        }

        $midtransService = new MidtransService();
        $needsToken      = !$this->isSnapTokenUsable($pesanan);

        return view('website/order_pay', [
            'title'             => 'Lanjutkan Pembayaran #' . str_pad((string) $id, 4, '0', STR_PAD_LEFT),
            'pesanan'           => $pesanan,
            'snapToken'         => $needsToken ? '' : (string) $pesanan['midtrans_snap_token'],
            'needsToken'        => $needsToken,
            'midtransClientKey' => $midtransService->getClientKey(),
            'snapUrl'           => $midtransService->getSnapUrl(),
        ]);
    }

    /**
     * POST dashboard/bayar/{id}/upload-bukti (+CSRF) — unggah atau unggah ulang bukti transfer QRIS DANA.
     * Dilindungi autentikasi & kepemilikan pesanan (anti-IDOR), validasi MIME + ekstensi + maks 2 MB,
     * serta tidak mengubah stok produk (stok sudah dikurangi sekali saat checkout).
     */
    public function uploadBuktiQris($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $userId    = (int) session()->get('user_id');
        $pesananId = (int) $id;

        if (\Config\Services::throttler()->check('upload_bukti_' . $userId, 10, 600) === false) {
            return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                ->with('error', 'Terlalu banyak percobaan unggah bukti pembayaran. Coba lagi beberapa menit lagi.');
        }

        $pesanan = $this->pesananModel->find($pesananId);
        if (!$pesanan || (int) ($pesanan['user_id'] ?? 0) !== $userId) {
            return redirect()->to(base_url('dashboard/riwayat'))
                ->with('error', 'Pesanan tidak ditemukan.');
        }

        if (PesananModel::normalizePaymentMethod($pesanan['metode_pembayaran'] ?? null) !== PesananModel::METHOD_QRIS_DANA) {
            return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                ->with('error', 'Unggah bukti hanya berlaku untuk pesanan dengan metode pembayaran QRIS DANA.');
        }

        $currentStatus = strtolower((string) ($pesanan['status'] ?? 'pending'));
        if (!in_array($currentStatus, ['pending', 'ditolak'], true)) {
            if ($currentStatus === 'menunggu_verifikasi') {
                return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                    ->with('error', 'Bukti pembayaran Anda sudah diterima dan sedang menunggu verifikasi Admin.');
            }
            if (in_array($currentStatus, PesananModel::PAID_STATUSES, true)) {
                return redirect()->to(base_url('order/success/' . $pesananId));
            }
            return redirect()->to(base_url('dashboard/riwayat'))
                ->with('error', 'Pesanan ini sudah tidak dapat menerima unggahan bukti pembayaran.');
        }

        $rules = [
            'bukti_pembayaran' => [
                'rules'  => 'uploaded[bukti_pembayaran]|is_image[bukti_pembayaran]|mime_in[bukti_pembayaran,image/jpg,image/jpeg,image/png,image/webp]|ext_in[bukti_pembayaran,jpg,jpeg,png,webp]|max_size[bukti_pembayaran,2048]',
                'errors' => [
                    'uploaded' => 'File bukti pembayaran wajib dipilih.',
                    'is_image' => 'File bukti pembayaran harus berupa gambar yang valid.',
                    'mime_in'  => 'Format bukti pembayaran hanya boleh JPG, JPEG, PNG, atau WEBP.',
                    'ext_in'   => 'Ekstensi file bukti pembayaran harus jpg, jpeg, png, atau webp.',
                    'max_size' => 'Ukuran file bukti pembayaran maksimal 2 MB.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                ->with('error', reset($errors));
        }

        $file = $this->request->getFile('bukti_pembayaran');
        if (!is_valid_uploaded_file($file)) {
            return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                ->with('error', 'File bukti pembayaran tidak valid. Silakan coba unggah kembali.');
        }

        $uploadDir = FCPATH . 'uploads/bukti_pembayaran/';
        try {
            $newName = secure_store_image($file, $uploadDir);
        } catch (\RuntimeException $e) {
            log_message('warning', 'Upload bukti pembayaran QRIS ditolak: ' . $e->getMessage());
            return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                ->with('error', 'File gambar bukti pembayaran tidak valid atau rusak. Gunakan gambar JPG, PNG, atau WEBP asli.');
        }

        $oldBukti = '';
        $now      = date('Y-m-d H:i:s');
        $this->db->transBegin();
        try {
            $locked = $this->db->query(
                'SELECT id, user_id, status, metode_pembayaran, bukti_pembayaran FROM pesanan WHERE id = ? FOR UPDATE',
                [$pesananId]
            )->getRowArray();

            if (
                !$locked
                || (int) ($locked['user_id'] ?? 0) !== $userId
                || PesananModel::normalizePaymentMethod($locked['metode_pembayaran'] ?? null) !== PesananModel::METHOD_QRIS_DANA
                || !in_array(strtolower((string) ($locked['status'] ?? '')), ['pending', 'ditolak'], true)
            ) {
                $this->db->transRollback();
                safe_delete_upload($uploadDir, $newName);
                return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                    ->with('error', 'Status pesanan berubah. Muat ulang halaman sebelum mengunggah bukti.');
            }

            $oldBukti = trim((string) ($locked['bukti_pembayaran'] ?? ''));

            $this->db->table('pesanan')->where('id', $pesananId)->update([
                'bukti_pembayaran'   => $newName,
                'status'             => 'menunggu_verifikasi',
                'catatan_verifikasi' => null,
                'updated_at'         => $now,
            ]);

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                safe_delete_upload($uploadDir, $newName);
                return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                    ->with('error', 'Gagal menyimpan bukti pembayaran. Silakan coba lagi.');
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            safe_delete_upload($uploadDir, $newName);
            log_message('error', "Gagal upload bukti QRIS pesanan #{$pesananId}: " . $e->getMessage());
            return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
                ->with('error', 'Terjadi kesalahan saat menyimpan bukti pembayaran.');
        }

        // Hapus bukti lama (jika upload ulang) setelah commit berhasil
        if ($oldBukti !== '' && basename($oldBukti) !== basename($newName)) {
            safe_delete_upload($uploadDir, $oldBukti);
            safe_delete_upload(FCPATH . 'uploads/bukti/', $oldBukti);
        }

        return redirect()->to(base_url('dashboard/bayar/' . $pesananId))
            ->with('success', 'Bukti pembayaran berhasil diunggah dan sedang menunggu verifikasi oleh Admin.');
    }

    /**
     * GET dashboard/bukti-pembayaran/{id} — menyajikan gambar bukti pembayaran secara aman (hanya pemilik pesanan).
     */
    public function lihatBuktiPembayaran($id)
    {
        if (!session()->has('user_id')) {
            return $this->response->setStatusCode(401)->setBody('Unauthorized');
        }

        $userId  = (int) session()->get('user_id');
        $pesanan = $this->pesananModel->find((int) $id);
        if (!$pesanan || (int) ($pesanan['user_id'] ?? 0) !== $userId) {
            return $this->response->setStatusCode(404)->setBody('Not Found');
        }

        $fileName = basename(trim((string) ($pesanan['bukti_pembayaran'] ?? '')));
        $fullPath = $fileName !== '' ? $this->resolveBuktiPath($fileName) : null;
        if ($fullPath === null) {
            return $this->response->setStatusCode(404)->setBody('Bukti pembayaran tidak ditemukan.');
        }

        $info = @getimagesize($fullPath);
        $mime = is_array($info) && !empty($info['mime']) ? (string) $info['mime'] : 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'private, no-store, max-age=0')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($fullPath));
    }

    /**
     * Cari path fisik file bukti pembayaran (folder utama uploads/bukti_pembayaran/, fallback uploads/bukti/).
     */
    private function resolveBuktiPath(string $fileName): ?string
    {
        $clean = basename(trim($fileName));
        if ($clean === '') {
            return null;
        }

        foreach ([FCPATH . 'uploads/bukti_pembayaran/', FCPATH . 'uploads/bukti/'] as $dir) {
            $candidate = $dir . $clean;
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * POST dashboard/bayar/{id} (+CSRF) — membuat Snap Token baru bila token lama tidak dapat dipakai,
     * lalu redirect (PRG) kembali ke halaman pembayaran.
     */
    public function buatTokenBayar($id)
    {
        if ($redirect = $this->checkLogin()) {
            return $redirect;
        }

        $userId = (int) session()->get('user_id');

        // Batasi pembuatan token: maks 5x per menit per pengguna
        $throttler = \Config\Services::throttler();
        if ($throttler->check('bayar_token_' . $userId, 5, 60) === false) {
            return redirect()->to(base_url('dashboard/bayar/' . (int) $id))
                ->with('error', 'Terlalu banyak permintaan token pembayaran. Coba lagi sebentar lagi.');
        }

        $pesanan = $this->pesananModel->find($id);
        if (!$pesanan || (int) $pesanan['user_id'] !== $userId) {
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        if (PesananModel::normalizePaymentMethod($pesanan['metode_pembayaran'] ?? null) === PesananModel::METHOD_QRIS_DANA) {
            return redirect()->to(base_url('dashboard/bayar/' . (int) $id))
                ->with('error', 'Pesanan ini menggunakan metode QRIS DANA. Silakan unggah bukti pembayaran.');
        }

        if (strtolower((string) ($pesanan['status'] ?? '')) !== 'pending') {
            return redirect()->to(base_url('dashboard/bayar/' . (int) $id));
        }

        if ($this->isSnapTokenUsable($pesanan)) {
            return redirect()->to(base_url('dashboard/bayar/' . (int) $id));
        }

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
            'expiry'           => $this->snapExpiry(),
            'callbacks' => [
                'finish'   => base_url('payment/finish'),
                'unfinish' => base_url('dashboard/riwayat?status=pending'),
                'error'    => base_url('dashboard/riwayat?status=error'),
            ],
        ];

        $itemDetails = $this->rebuildItemDetails((int) $pesanan['id'], (int) $pesanan['total']);
        if ($itemDetails !== []) {
            $params['item_details'] = $itemDetails;
        }

        try {
            $midtrans  = new MidtransService();
            $snapToken = $midtrans->getSnapToken($params);

            // Tutup tagihan lama agar tidak ada dua tagihan aktif untuk satu pesanan (pembayaran ke ID lama)
            if (!empty($pesanan['midtrans_order_id'])) {
                $midtrans->cancel((string) $pesanan['midtrans_order_id']);
            }

            $this->pesananModel->update($id, [
                'midtrans_order_id'   => $midtransOrderId,
                'midtrans_snap_token' => $snapToken,
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Gagal generate ulang snap token: ' . $e->getMessage());

            return redirect()->to(base_url('dashboard/bayar/' . (int) $id))
                ->with('error', 'Gagal membuat token pembayaran baru. Silakan coba lagi beberapa saat lagi.');
        }

        return redirect()->to(base_url('dashboard/bayar/' . (int) $id));
    }
}
