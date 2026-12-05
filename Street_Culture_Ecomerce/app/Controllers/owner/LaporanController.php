<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class LaporanController extends BaseController
{
    protected $pesananModel;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
    }

    public function index()
    {
        $start = $this->request->getGet('start_date');
        $end = $this->request->getGet('end_date');

        // Gunakan query builder agar lebih aman
        $builder = $this->pesananModel->builder();

        // Sesuaikan dengan nama kolom di Model Anda: 'tanggal'
        $builder->orderBy('tanggal', 'DESC');

        if ($start && $end) {
            $builder->where('tanggal >=', $start)
                ->where('tanggal <=', $end);
        }

        $pesanan = $builder->get()->getResultArray();

        // Hitung total pendapatan
        $totalPendapatan = 0;
        foreach ($pesanan as $p) {
            $totalPendapatan += (float) ($p['total'] ?? 0);
        }

        return view('owner/laporan', [
            'title' => 'Laporan Penjualan',
            'pesanan' => $pesanan,
            'totalPendapatan' => $totalPendapatan,
            'start' => $start,
            'end' => $end
        ]);
    }

    public function print()
    {
        $start = $this->request->getGet('start_date');
        $end = $this->request->getGet('end_date');

        $builder = $this->pesananModel->builder();
        $builder->orderBy('tanggal', 'ASC'); // Urutkan dari terlama ke terbaru untuk laporan

        if ($start && $end) {
            $builder->where('tanggal >=', $start)
                ->where('tanggal <=', $end);
        }

        $pesanan = $builder->get()->getResultArray();

        $totalPendapatan = 0;
        foreach ($pesanan as $p) {
            $totalPendapatan += (float) ($p['total'] ?? 0);
        }

        return view('owner/laporan_print', [
            'pesanan' => $pesanan,
            'totalPendapatan' => $totalPendapatan,
            'start' => $start,
            'end' => $end
        ]);
    }
}