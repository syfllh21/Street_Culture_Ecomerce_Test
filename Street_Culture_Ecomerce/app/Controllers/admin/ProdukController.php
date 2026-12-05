<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\KategoriModel;

class ProdukController extends BaseController
{
    protected $produk;
    protected $kategori;
    protected $db;

    public function __construct()
    {
        $this->produk = new ProdukModel();
        $this->kategori = new KategoriModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        return view('admin/produk/index', [
            'title' => 'Manajemen Produk & Bundle',
            'kategori' => $this->kategori->findAll()
        ]);
    }

    public function getData()
    {
        try {
            $dataProduk = $this->produk
                ->select('produk.id as prod_id, produk.nama_produk, produk.harga, produk.stok, kategori.nama_kategori')
                ->join('kategori', 'kategori.id = produk.id_kategori', 'left')
                ->orderBy('produk.id', 'DESC')
                ->findAll();

            $data = [];
            foreach ($dataProduk as $no => $p) {
                $data[] = [
                    'no' => $no + 1,
                    'nama' => $p['nama_produk'],
                    'harga' => 'Rp ' . number_format($p['harga'], 0, ',', '.'),
                    'stok' => $p['stok'],
                    'kategori' => $p['nama_kategori'] ?? '<span class="text-muted small">Tanpa Kategori</span>',
                    'aksi' => '
                        <div class="btn-group">
                            <button class="btn btn-info btn-sm btnBundle" data-id="' . $p['prod_id'] . '" title="Atur Bundle">
                                <i class="bi bi-box-seam"></i>
                            </button>
                            <button class="btn btn-warning btn-sm btnEdit" data-id="' . $p['prod_id'] . '" title="Edit Produk">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger btn-sm btnDelete" data-id="' . $p['prod_id'] . '" title="Hapus Produk">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 500, 'msg' => $e->getMessage()])->setStatusCode(500);
        }
    }

    public function getAllList()
    {
        $data = $this->produk->select('id, nama_produk, harga, gambar')->findAll();
        return $this->response->setJSON($data);
    }

    public function saveBundle()
    {
        $mainProductId = $this->request->getPost('main_product_id');
        $bundleIds = $this->request->getPost('bundle_ids'); // Array ID produk pasangan

        if (!$mainProductId) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Pilih produk utama terlebih dahulu.']);
        }

        $this->db->transStart();

        // 1. Mapping gambar lama agar tidak hilang jika tidak diganti
        $oldBundles = $this->db->table('produk_bundle')
            ->where('main_product_id', $mainProductId)
            ->get()->getResultArray();

        $oldImagesMap = [];
        foreach ($oldBundles as $ob) {
            $oldImagesMap[$ob['bundle_product_id']] = $ob['bundle_image'];
        }

        // 2. Hapus relasi lama untuk produk utama ini
        $this->db->table('produk_bundle')->where('main_product_id', $mainProductId)->delete();

        // 3. Insert Relasi Baru dengan Harga Dinamis
        if (!empty($bundleIds)) {
            foreach ($bundleIds as $bId) {
                if ($bId == $mainProductId)
                    continue;

                // Tangkap input harga dan keterangan khusus per item bundle
                $keterangan = $this->request->getPost("keterangan_bundle_$bId");
                $hargaAcc = $this->request->getPost("harga_bundle_acc_$bId");
                $hargaFull = $this->request->getPost("harga_bundle_full_$bId");

                $dataInsert = [
                    'main_product_id' => $mainProductId,
                    'bundle_product_id' => $bId,
                    'keterangan_bundle' => $keterangan,
                    'harga_bundle_acc' => str_replace(['.', ','], '', $hargaAcc), // Bersihkan format ribuan jika ada
                    'harga_bundle_full' => str_replace(['.', ','], '', $hargaFull),
                    'bundle_image' => $oldImagesMap[$bId] ?? null
                ];

                // Proses Upload Gambar Bundle Khusus
                $file = $this->request->getFile("bundle_image_$bId");
                if ($file && $file->isValid() && !$file->hasMoved()) {
                    $path = FCPATH . 'uploads/bundle/';
                    if (!is_dir($path))
                        mkdir($path, 0777, true);

                    if (!empty($oldImagesMap[$bId]) && file_exists($path . $oldImagesMap[$bId])) {
                        unlink($path . $oldImagesMap[$bId]);
                    }

                    $newName = $file->getRandomName();
                    $file->move($path, $newName);
                    $dataInsert['bundle_image'] = $newName;
                }

                $this->db->table('produk_bundle')->insert($dataInsert);
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal memperbarui bundle.']);
        }

        return $this->response->setJSON(['status' => 'success', 'message' => 'Konfigurasi Bundle & Harga berhasil disimpan!']);
    }

    public function getExistingBundles($id)
    {
        $data = $this->db->table('produk_bundle')
            ->select('produk_bundle.*, produk.nama_produk, produk.harga as harga_asli')
            ->join('produk', 'produk.id = produk_bundle.bundle_product_id')
            ->where('main_product_id', $id)
            ->get()->getResultArray();

        return $this->response->setJSON($data);
    }

    // ================= CRUD PRODUK UTAMA =================

    public function store()
    {
        if (!$this->validate($this->produkRules())) {
            return $this->response->setJSON(['status' => 'error', 'msg' => $this->validator->getErrors()]);
        }

        $file = $this->request->getFile('gambar');
        $namaGambar = $file->getRandomName();
        $file->move(FCPATH . 'uploads/produk/', $namaGambar);

        $this->produk->insert([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'gambar' => $namaGambar,
            'deskripsi' => $this->request->getPost('deskripsi')
        ]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Produk baru berhasil ditambahkan']);
    }

    public function edit($id)
    {
        return $this->response->setJSON($this->produk->find($id));
    }

    public function update()
    {
        $id = $this->request->getPost('id');
        $data = [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'id_kategori' => $this->request->getPost('id_kategori'),
            'deskripsi' => $this->request->getPost('deskripsi'),
        ];

        $file = $this->request->getFile('gambar');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $produkLama = $this->produk->find($id);
            if (!empty($produkLama['gambar']) && file_exists(FCPATH . 'uploads/produk/' . $produkLama['gambar'])) {
                unlink(FCPATH . 'uploads/produk/' . $produkLama['gambar']);
            }

            $namaGambar = $file->getRandomName();
            $file->move(FCPATH . 'uploads/produk/', $namaGambar);
            $data['gambar'] = $namaGambar;
        }

        $this->produk->update($id, $data);
        return $this->response->setJSON(['status' => 'success', 'message' => 'Data produk diperbarui']);
    }

    public function delete()
    {
        $id = $this->request->getPost('id');
        $produk = $this->produk->find($id);

        if ($produk) {
            $this->db->transStart();

            // 1. Hapus gambar utama
            if (!empty($produk['gambar']) && file_exists(FCPATH . 'uploads/produk/' . $produk['gambar'])) {
                unlink(FCPATH . 'uploads/produk/' . $produk['gambar']);
            }

            // 2. Bersihkan file gambar bundle terkait
            $relatedBundles = $this->db->table('produk_bundle')
                ->where('main_product_id', $id)
                ->orWhere('bundle_product_id', $id)
                ->get()->getResultArray();

            foreach ($relatedBundles as $rb) {
                if (!empty($rb['bundle_image']) && file_exists(FCPATH . 'uploads/bundle/' . $rb['bundle_image'])) {
                    unlink(FCPATH . 'uploads/bundle/' . $rb['bundle_image']);
                }
            }

            // 3. Hapus Record
            $this->db->table('produk_bundle')->where('main_product_id', $id)->orWhere('bundle_product_id', $id)->delete();
            $this->produk->delete($id);

            $this->db->transComplete();
            return $this->response->setJSON(['status' => 'success', 'message' => 'Produk dan relasi bundle berhasil dihapus']);
        }

        return $this->response->setJSON(['status' => 'error', 'message' => 'Produk tidak ditemukan'], 404);
    }

    private function produkRules()
    {
        return [
            'nama_produk' => 'required|min_length[3]',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'id_kategori' => 'required',
            'gambar' => 'uploaded[gambar]|is_image[gambar]|mime_in[gambar,image/jpg,image/jpeg,image/png]|max_size[gambar,2048]'
        ];
    }
}