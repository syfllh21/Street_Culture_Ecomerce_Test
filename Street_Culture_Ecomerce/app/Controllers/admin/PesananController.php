<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class PesananController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PesananModel();
    }

    public function index()
    {
        return view('admin/pesanan/index', [
            'title' => 'Daftar Pesanan'
        ]);
    }

    // ================= DATATABLE =================
    public function getData()
    {
        try {
            $data = $this->model->orderBy('id', 'DESC')->findAll();
            $result = [];
            $no = 1;

            foreach ($data as $row) {
                $statusRaw = strtolower($row['status']);

                // Badge status yang lebih dinamis
                if ($statusRaw == 'lunas') {
                    $statusBadge = '<span class="badge bg-success"><i class="bi bi-check-circle"></i> Lunas</span>';
                } else {
                    $statusBadge = '<span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pending</span>';
                }

                $result[] = [
                    'no' => $no++,
                    'id_pemesanan' => 'ORD' . str_pad($row['id'], 3, '0', STR_PAD_LEFT),
                    'nama_pelanggan' => $row['nama_pelanggan'] ?? 'Pelanggan Umum',
                    'tanggal' => date('d-m-Y', strtotime($row['tanggal'])),
                    'total_pembayaran' => 'Rp ' . number_format($row['total'], 0, ',', '.'),
                    'status' => $statusBadge,
                    'aksi' => '
                        <div class="btn-group">
                            <button class="btn btn-info btn-sm btnDetail" data-id="' . $row['id'] . '" title="Detail & Update">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-danger btn-sm btnDelete" data-id="' . $row['id'] . '" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $result]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()])->setStatusCode(500);
        }
    }

    // ================= STORE / UPDATE (REVISI FULL) =================
    public function store()
    {
        try {
            $id = $this->request->getPost('id');
            $status = $this->request->getPost('status');
            $nomorResi = $this->request->getPost('nomor_resi');

            // LOGIKA UPDATE (Jika ID ada)
            if ($id) {
                $updateData = [
                    'status' => $status,
                    'nomor_resi' => $nomorResi
                ];

                if ($this->model->update($id, $updateData)) {
                    return $this->response->setJSON([
                        'status' => 'ok',
                        'msg' => 'Pesanan ORD' . str_pad($id, 3, '0', STR_PAD_LEFT) . ' berhasil diperbarui'
                    ]);
                }
            }

            // LOGIKA TAMBAH BARU (Jika ID kosong)
            $rules = [
                'tanggal' => 'required',
                'total' => 'required|numeric',
                'status' => 'required'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg' => $this->validator->getErrors()
                ]);
            }

            $this->model->save([
                'tanggal' => $this->request->getPost('tanggal'),
                'total' => $this->request->getPost('total'),
                'status' => $status,
                'nama_pelanggan' => 'Admin Input', // Penanda jika input manual dari admin
                'nomor_resi' => $nomorResi
            ]);

            return $this->response->setJSON(['status' => 'ok', 'msg' => 'Pesanan baru berhasil disimpan']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => $e->getMessage()])->setStatusCode(500);
        }
    }

    // ================= DETAIL (REVISI DATA RAW) =================
    public function detail($id)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Data tidak ditemukan'])->setStatusCode(404);
        }

        // result untuk dikirim ke modal (AJAX)
        $result = [
            'id' => (string) $data['id'],
            'id_pemesanan' => 'ORD' . str_pad((string) $data['id'], 3, '0', STR_PAD_LEFT),
            'nama_pelanggan' => (string) ($data['nama_pelanggan'] ?? 'Pelanggan Umum'),
            'tanggal' => date('d-m-Y', strtotime((string) $data['tanggal'])),
            'total_pembayaran' => 'Rp ' . number_format((float) $data['total'], 0, ',', '.'),
            'status_raw' => strtolower((string) ($data['status'] ?? 'pending')),
            'nomor_resi' => (string) ($data['nomor_resi'] ?? '')
        ];

        return $this->response->setJSON($result);
    }

    // ================= DELETE =================
    public function delete()
    {
        $id = $this->request->getPost('id');
        if ($this->model->delete($id)) {
            return $this->response->setJSON(['status' => 'ok', 'msg' => 'Pesanan berhasil dihapus']);
        }
        return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal menghapus data']);
    }
}