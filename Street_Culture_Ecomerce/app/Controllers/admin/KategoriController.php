<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProdukModel;
use App\Models\KategoriModel;

class KategoriController extends BaseController
{
    protected $produkModel;
    protected $kategoriModel;

    public function __construct()
    {
        $this->produkModel = new ProdukModel();
        $this->kategoriModel = new KategoriModel();
    }

    // ================= VIEW =================
    public function index()
    {
        $data['kategori'] = $this->kategoriModel->findAll();
        return view('admin/produk/index', $data);
    }

    // ================= DATATABLE JSON =================
    public function getData()
    {
        $produk = $this->produkModel->getProdukKategori();
        $data = [];
        $no = 1;

        foreach ($produk as $p) {
            $data[] = [
                'no' => $no++,
                'nama' => $p['nama_produk'],
                'harga' => number_format($p['harga']),
                'stok' => $p['stok'],
                'kategori' => $p['nama_kategori'],
                'aksi' => '
                    <button class="btn btn-warning btn-sm btnEdit" data-id="' . $p['id'] . '">Edit</button>
                    <button class="btn btn-danger btn-sm btnDelete" data-id="' . $p['id'] . '">Hapus</button>
                '
            ];
        }

        return $this->response->setJSON(['data' => $data]);
    }

    // ================= STORE =================
    public function store()
    {
        $rules = [
            'nama_produk' => 'required',
            'harga' => 'required|numeric',
            'stok' => 'required|numeric',
            'id_kategori' => 'required'
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg' => $this->validator->getErrors()
            ]);
        }

        $this->produkModel->insert([
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'id_kategori' => $this->request->getPost('id_kategori'),
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $data = $this->produkModel->find($id);
        return $this->response->setJSON($data);
    }

    // ================= UPDATE =================
    public function update()
    {
        $id = $this->request->getPost('id');

        $this->produkModel->update($id, [
            'nama_produk' => $this->request->getPost('nama_produk'),
            'harga' => $this->request->getPost('harga'),
            'stok' => $this->request->getPost('stok'),
            'id_kategori' => $this->request->getPost('id_kategori'),
        ]);

        return $this->response->setJSON(['status' => 'success']);
    }

    // ================= DELETE =================
    public function delete()
    {
        $id = $this->request->getPost('id');
        $this->produkModel->delete($id);

        return $this->response->setJSON(['status' => 'success']);
    }
}