<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;

/**
 * Laporan penjualan admin (hanya-baca). Pesanan dibuat lewat checkout dan diubah lewat menu Pesanan,
 * sehingga laporan tidak menyediakan tambah/ubah/hapus.
 */
class LaporanController extends BaseController
{
    protected PesananModel $model;

    public function __construct()
    {
        $this->model = new PesananModel();
    }

    public function index()
    {
        return view('admin/laporan/index', [
            'title'      => 'Laporan Penjualan',
            'totalOmzet' => $this->model->revenueBetween(),
        ]);
    }

    // ================= DATATABLE =================
    public function getData()
    {
        try {
            $rows = $this->model
                ->select('id, nama_pelanggan, metode_pembayaran, tanggal, total, status, payment_flag')
                ->orderBy('tanggal', 'DESC')
                ->orderBy('id', 'DESC')
                ->findAll();

            $badges = [
                'pending'             => ['warning text-dark', 'Pending'],
                'menunggu_verifikasi' => ['warning text-dark', 'Menunggu Verifikasi'],
                'ditolak'             => ['danger', 'Bukti Ditolak'],
                'lunas'               => ['info text-dark', 'Lunas'],
                'proses'              => ['primary', 'Diproses'],
                'dikirim'             => ['dark', 'Dikirim'],
                'selesai'             => ['success', 'Selesai'],
                'dibatalkan'          => ['danger', 'Dibatalkan'],
            ];

            $data = [];
            $no   = 1;
            foreach ($rows as $row) {
                $status = strtolower((string) ($row['status'] ?? 'pending'));
                [$class, $label] = $badges[$status] ?? ['secondary', ucfirst($status)];

                $metode = PesananModel::normalizePaymentMethod($row['metode_pembayaran'] ?? null);
                $metodeBadge = ($metode === PesananModel::METHOD_QRIS_DANA)
                    ? '<span class="badge" style="background-color:#fef3c7;color:#92400e;border:1px solid #fcd34d;">QRIS DANA</span>'
                    : '<span class="badge" style="background-color:#e0f2fe;color:#075985;border:1px solid #7dd3fc;">Midtrans</span>';

                $data[] = [
                    'no'               => $no++,
                    'id_pemesanan'     => 'ORD' . str_pad((string) (int) $row['id'], 3, '0', STR_PAD_LEFT),
                    'nama_pelanggan'   => esc($row['nama_pelanggan'] ?? 'Pelanggan Umum'),
                    'metode'           => $metodeBadge,
                    'tanggal'          => date('d-m-Y', strtotime((string) $row['tanggal'])),
                    'total_pembayaran' => 'Rp ' . number_format((float) $row['total'], 0, ',', '.'),
                    'status'           => '<span class="badge bg-' . $class . '">' . esc($label) . '</span>',
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Throwable $e) {
            return json_error(500, 'Gagal memuat laporan.', $e);
        }
    }
}
