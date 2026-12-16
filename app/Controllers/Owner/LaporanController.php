<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class LaporanController extends BaseController
{
    protected $pesananModel;

    // Status pesanan yang sah untuk dihitung dalam laporan penjualan [KEPUTUSAN-OWN-01]
    protected array $validStatuses = ['lunas', 'proses', 'dikirim', 'selesai'];

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
    }

    public function index()
    {
        $start = $this->request->getGet('start_date');
        $end = $this->request->getGet('end_date');

        // Query builder pesanan hanya berstatus sah
        $builder = $this->pesananModel->builder();
        $builder->whereIn('status', $this->validStatuses);
        $builder->orderBy('tanggal', 'DESC');

        if (!empty($start) && !empty($end)) {
            $builder->where('tanggal >=', $start)
                    ->where('tanggal <=', $end);
        }

        $pesanan = $builder->get()->getResultArray();

        // Hitung total akumulasi pendapatan sah
        $totalPendapatan = 0;
        foreach ($pesanan as $p) {
            $totalPendapatan += (float) ($p['total'] ?? 0);
        }

        return view('owner/laporan', [
            'title'           => 'Laporan Penjualan',
            'pesanan'         => $pesanan,
            'totalPendapatan' => $totalPendapatan,
            'start'           => $start,
            'end'             => $end
        ]);
    }

    public function print()
    {
        $start = $this->request->getGet('start_date');
        $end = $this->request->getGet('end_date');

        $builder = $this->pesananModel->builder();
        $builder->whereIn('status', $this->validStatuses);
        $builder->orderBy('tanggal', 'ASC'); // Urutkan dari terlama ke terbaru untuk cetak fisik

        if (!empty($start) && !empty($end)) {
            $builder->where('tanggal >=', $start)
                    ->where('tanggal <=', $end);
        }

        $pesanan = $builder->get()->getResultArray();

        $totalPendapatan = 0;
        foreach ($pesanan as $p) {
            $totalPendapatan += (float) ($p['total'] ?? 0);
        }

        return view('owner/laporan_print', [
            'pesanan'         => $pesanan,
            'totalPendapatan' => $totalPendapatan,
            'start'           => $start,
            'end'             => $end
        ]);
    }
}
