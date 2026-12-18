<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\KategoriModel;
use App\Models\ProdukModel;

class KategoriController extends BaseController
{
    protected $kategoriModel;
    protected $produkModel;

    public function __construct()
    {
        $this->kategoriModel = new KategoriModel();
        $this->produkModel = new ProdukModel();
    }

    // ================= VIEW =================
    public function index()
    {
        return view('admin/kategori/index', [
            'title' => 'Manajemen Kategori'
        ]);
    }

    // ================= DATATABLE JSON =================
    public function getData()
    {
        try {
            $categories = $this->kategoriModel->orderBy('id', 'ASC')->findAll();

            // Jumlah produk per kategori dalam satu query (bukan satu query per kategori)
            $counts = [];
            foreach ($this->produkModel->select('id_kategori, COUNT(*) AS total')->groupBy('id_kategori')->findAll() as $row) {
                $counts[(int) $row['id_kategori']] = (int) $row['total'];
            }

            $data = [];
            $no = 1;

            foreach ($categories as $k) {
                $totalProduk = $counts[(int) $k['id']] ?? 0;
                $data[] = [
                    'no' => $no++,
                    'nama_kategori' => '<span class="fw-bold text-dark">' . esc($k['nama_kategori']) . '</span>',
                    'total_produk' => '<span class="badge bg-light text-dark border border-secondary rounded-0 px-2 py-1">' . $totalProduk . ' Produk</span>',
                    'aksi' => '
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-dark btnEditKategori" data-id="' . $k['id'] . '" data-nama="' . esc($k['nama_kategori']) . '" title="Edit Kategori">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-outline-danger btnDeleteKategori" data-id="' . $k['id'] . '" data-nama="' . esc($k['nama_kategori']) . '" title="Hapus Kategori">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 500, 'msg' => safe_error_message($e)])->setStatusCode(500);
        }
    }

    // ================= STORE =================
    public function store()
    {
        $rules = [
            'nama_kategori' => [
                'rules' => 'required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori]',
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                    'is_unique' => 'Nama kategori tersebut sudah ada.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return json_validation_error($this->validator->getErrors());
        }

        $namaBaru = trim($this->request->getPost('nama_kategori'));
        $newId = $this->kategoriModel->insert([
            'nama_kategori' => $namaBaru
        ]);

        audit_log('kategori.tambah', 'kategori', $newId, null, ['nama_kategori' => $namaBaru]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Kategori berhasil ditambahkan']);
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $data = $this->kategoriModel->find($id);
        if (!$data) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kategori tidak ditemukan'])->setStatusCode(404);
        }
        return $this->response->setJSON($data);
    }

    // ================= UPDATE =================
    public function update($id = null)
    {
        $id = $id ?: $this->request->getPost('id');
        $kategoriLama = $this->kategoriModel->find($id);
        if (!$kategoriLama) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kategori tidak ditemukan'])->setStatusCode(404);
        }

        $rules = [
            'nama_kategori' => [
                'rules' => "required|min_length[3]|max_length[100]|is_unique[kategori.nama_kategori,id,{$id}]",
                'errors' => [
                    'required' => 'Nama kategori wajib diisi.',
                    'min_length' => 'Nama kategori minimal 3 karakter.',
                    'max_length' => 'Nama kategori maksimal 100 karakter.',
                    'is_unique' => 'Nama kategori tersebut sudah ada.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return json_validation_error($this->validator->getErrors());
        }

        $namaBaru = trim($this->request->getPost('nama_kategori'));
        $this->kategoriModel->update($id, [
            'nama_kategori' => $namaBaru
        ]);

        audit_log('kategori.ubah', 'kategori', $id, ['nama_kategori' => $kategoriLama['nama_kategori'] ?? null], ['nama_kategori' => $namaBaru]);

        return $this->response->setJSON(['status' => 'success', 'message' => 'Kategori berhasil diperbarui']);
    }

    // ================= DELETE =================
    public function delete($id = null)
    {
        $id = $id ?: $this->request->getPost('id');
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID kategori tidak ditemukan'])->setStatusCode(400);
        }

        $kategori = $this->kategoriModel->find($id);
        if (!$kategori) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Kategori tidak ditemukan atau sudah dihapus'])->setStatusCode(404);
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            // Set produk yang menggunakan kategori ini menjadi NULL secara eksplisit
            if ($db->tableExists('produk')) {
                $db->table('produk')->where('id_kategori', $id)->set(['id_kategori' => null])->update();
            }

            $this->kategoriModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus kategori dari database.'])->setStatusCode(500);
            }

            audit_log('kategori.hapus', 'kategori', $id, ['nama_kategori' => $kategori['nama_kategori'] ?? null], null);

            return $this->response->setJSON(['status' => 'success', 'message' => 'Kategori berhasil dihapus. Produk terkait dialihkan menjadi Tanpa Kategori.']);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => safe_error_message($e)])->setStatusCode(500);
        }
    }
}