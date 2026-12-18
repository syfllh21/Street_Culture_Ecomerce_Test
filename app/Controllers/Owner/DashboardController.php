<?php

namespace App\Controllers\Owner;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class DashboardController extends BaseController
{
    protected $pesananModel;
    protected $produkModel;
    protected $userModel;
    protected $db;

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->produkModel = new ProdukModel();
        $this->userModel = new UserModel();
        $this->db = \Config\Database::connect();
    }

    public function index()
    {
        // Status pesanan yang diakui sebagai omzet sah [KEPUTUSAN-OWN-01]; satu definisi untuk semua laporan
        $validStatuses = PesananModel::REVENUE_STATUSES;

        // Pengaturan Waktu (semua filter memakai kolom `tanggal` yang ber-index, sama dengan laporan owner)
        $today       = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek   = date('Y-m-d', strtotime('sunday this week'));
        $startOfMonth = date('Y-m-01');
        $endOfMonth   = date('Y-m-t');

        // Ringkasan Data Master
        $totalPesanan      = $this->pesananModel->countAll();
        $totalPesananLunas = $this->pesananModel->whereIn('status', $validStatuses)->countAllResults();
        $totalProduk       = $this->produkModel->countAll();
        $totalUser         = $this->userModel->where('role', 'user')->countAllResults();

        // Statistik Transaksi & Revenue (khusus status sah)
        $totalPenjualanHariIni = $this->pesananModel
            ->whereIn('status', $validStatuses)
            ->where('tanggal', $today)
            ->countAllResults();

        $totalPendapatan = $this->pesananModel->revenueBetween();
        $harianRevenue   = $this->pesananModel->revenueBetween($today, $today);
        $mingguanRevenue = $this->pesananModel->revenueBetween($startOfWeek, $endOfWeek);
        $bulananRevenue  = $this->pesananModel->revenueBetween($startOfMonth, $endOfMonth);

        // Chart tren omzet 30 hari terakhir (hanya status sah)
        $startDate    = date('Y-m-d', strtotime('-29 days'));
        $rawChartData = $this->pesananModel
            ->select('tanggal, SUM(total) as total')
            ->whereIn('status', $validStatuses)
            ->where('tanggal >=', $startDate)
            ->groupBy('tanggal')
            ->findAll();

        $chartMap = [];
        foreach ($rawChartData as $row) {
            $chartMap[$row['tanggal']] = (int) $row['total'];
        }

        $chartLabels = [];
        $chartData = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $chartLabels[] = date('d M', strtotime($date));
            $chartData[] = $chartMap[$date] ?? 0;
        }

        return view('owner/dashboard', [
            'title'                 => 'Owner Dashboard & Analitik',
            'totalPesanan'          => $totalPesanan,
            'totalPesananLunas'     => $totalPesananLunas,
            'totalProduk'           => $totalProduk,
            'totalUser'             => $totalUser,
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'totalPendapatan'       => $totalPendapatan,
            'harianRevenue'         => $harianRevenue,
            'mingguanRevenue'       => $mingguanRevenue,
            'bulananRevenue'        => $bulananRevenue,
            'chartLabels'           => json_encode($chartLabels),
            'chartData'             => json_encode($chartData),
        ]);
    }
}
