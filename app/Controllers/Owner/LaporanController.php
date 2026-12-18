<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Models\PesananModel;

class LaporanController extends BaseController
{
    protected $pesananModel;

    // Status pesanan yang sah untuk dihitung dalam laporan penjualan [KEPUTUSAN-OWN-01]
    protected array $validStatuses = PesananModel::REVENUE_STATUSES;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
    }

    /**
     * Validasi parameter tanggal dari query string (format Y-m-d yang benar-benar ada di kalender).
     * Nilai tidak valid diabaikan (null) agar tidak pernah sampai ke query maupun view.
     */
    private function validDate($value): ?string
    {
        if (!is_string($value) || preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) !== 1) {
            return null;
        }

        $dt = \DateTime::createFromFormat('Y-m-d', $value);

        return ($dt && $dt->format('Y-m-d') === $value) ? $value : null;
    }

    /**
     * @return array{0: ?string, 1: ?string}
     */
    private function dateRange(): array
    {
        $start = $this->validDate($this->request->getGet('start_date'));
        $end   = $this->validDate($this->request->getGet('end_date'));

        if ($start !== null && $end !== null && $start > $end) {
            [$start, $end] = [$end, $start];
        }

        return [$start, $end];
    }

    public function index()
    {
        [$start, $end] = $this->dateRange();

        // Query builder pesanan hanya berstatus sah
        $builder = $this->pesananModel->builder();
        $builder->whereIn('status', $this->validStatuses);
        $builder->orderBy('tanggal', 'DESC');

        // Batas awal dan/atau akhir boleh diisi sendiri-sendiri
        if (!empty($start)) {
            $builder->where('tanggal >=', $start);
        }
        if (!empty($end)) {
            $builder->where('tanggal <=', $end);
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
        [$start, $end] = $this->dateRange();

        $builder = $this->pesananModel->builder();
        $builder->whereIn('status', $this->validStatuses);
        $builder->orderBy('tanggal', 'ASC'); // Urutkan dari terlama ke terbaru untuk cetak fisik

        // Batas awal dan/atau akhir boleh diisi sendiri-sendiri
        if (!empty($start)) {
            $builder->where('tanggal >=', $start);
        }
        if (!empty($end)) {
            $builder->where('tanggal <=', $end);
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
