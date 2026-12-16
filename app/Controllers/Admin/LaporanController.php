<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class LaporanController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PesananModel();
    }

    public function index()
    {
        return view('admin/laporan/index');
    }

    // ================= DATATABLE =================
    public function getData()
    {
        try {
            $data = $this->model->orderBy('tanggal', 'DESC')->findAll();

            $no = 1;
            foreach ($data as &$row) {
                $orderId = (int) $row['id'];
                $row['no'] = $no++;
                $row['id_pemesanan'] = 'ORD' . str_pad((string) $orderId, 3, '0', STR_PAD_LEFT);
                $row['nama_pelanggan'] = esc($row['nama_pelanggan'] ?? 'Pelanggan Umum');
                $row['email_pelanggan'] = esc($row['email_pelanggan'] ?? '');
                $row['nomor_telepon'] = esc($row['nomor_telepon'] ?? '');
                $row['alamat_lengkap'] = esc($row['alamat_lengkap'] ?? '');
                $row['kota'] = esc($row['kota'] ?? '');
                $row['nomor_resi'] = esc($row['nomor_resi'] ?? '');
                $row['catatan_pembayaran'] = esc($row['catatan_pembayaran'] ?? '');
                $row['total_pembayaran'] = 'Rp ' . number_format($row['total'], 0, ',', '.');
                $row['tanggal_indo'] = date('d-m-Y', strtotime($row['tanggal']));

                // Badge Status
                $status = strtolower($row['status']);
                $row['status_badge'] = ($status == 'lunas')
                    ? '<span class="badge bg-success">Lunas</span>'
                    : '<span class="badge bg-warning text-dark">Pending</span>';

                $row['aksi'] = '
                    <div class="btn-group">
                        <button class="btn btn-info btn-sm btnDetail" data-id="' . $orderId . '">
                            <i class="bi bi-eye"></i>
                        </button>
                        <button class="btn btn-danger btn-sm btnDelete" data-id="' . $orderId . '">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>';
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()])->setStatusCode(500);
        }
    }

    // ================= DETAIL =================
    public function detail($id)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Data tidak ditemukan'], 404);
        }
        $result = [
            'id' => (string) $data['id'],
            'id_pemesanan' => 'ORD' . str_pad((string) $data['id'], 3, '0', STR_PAD_LEFT),
            'nama_pelanggan' => (string) ($data['nama_pelanggan'] ?? 'Pelanggan Umum'),
            // Baris 72 yang menyebabkan error:
            'tanggal' => date('d-m-Y', strtotime((string) $data['tanggal'])),
            'tanggal_raw' => (string) $data['tanggal'],
            'total_pembayaran' => 'Rp ' . number_format((float) $data['total'], 0, ',', '.'),
            'total_raw' => (float) $data['total'],
            'status_raw' => (string) $data['status'],
            'nomor_resi' => (string) ($data['nomor_resi'] ?? '-')
        ];

        return $this->response->setJSON($result);
    }

    // ================= FUNGSI STATISTIK UNTUK GRAFIK =================
    public function getChartData()
    {
        $statistik = $this->model->getPenjualanPerBulan();
        return $this->response->setJSON($statistik);
    }

    // ================= STORE (TAMBAH/EDIT) =================
    public function store()
    {
        $id = $this->request->getPost('id');

        $rules = [
            'nama_pelanggan' => 'required',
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

        $data = [
            'nama_pelanggan' => $this->request->getPost('nama_pelanggan'),
            'tanggal' => $this->request->getPost('tanggal'),
            'total' => $this->request->getPost('total'),
            'status' => $this->request->getPost('status'),
            'nomor_resi' => $this->request->getPost('nomor_resi')
        ];

        if ($id) {
            $this->model->update($id, $data);
        } else {
            $this->model->insert($data);
        }

        return $this->response->setJSON(['status' => 'ok', 'msg' => 'Data berhasil disimpan']);
    }

    // ================= DELETE =================
    public function delete()
    {
        $id = $this->request->getPost('id');
        if ($this->model->delete($id)) {
            return $this->response->setJSON(['status' => 'ok']);
        }
        return $this->response->setJSON(['status' => 'error'], 500);
    }
}