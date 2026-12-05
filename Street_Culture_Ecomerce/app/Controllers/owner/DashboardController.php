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

    public function __construct()
    {
        $this->pesananModel = new PesananModel();
        $this->produkModel = new ProdukModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        // Pengaturan Waktu
        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
        $currentMonth = date('m');
        $currentYear = date('Y');

        // Ringkasan Data Master
        $totalPesanan = $this->pesananModel->countAll();
        $totalProduk = $this->produkModel->countAll();
        $totalUser = $this->userModel->countAll();

        // Statistik Transaksi & Revenue
        $totalPenjualanHariIni = $this->pesananModel
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        $totalPendapatan = $this->pesananModel
            ->selectSum('total')
            ->first()['total'] ?? 0;

        $harianRevenue = $this->pesananModel
            ->selectSum('total')
            ->where('DATE(created_at)', $today)
            ->first()['total'] ?? 0;

        $mingguanRevenue = $this->pesananModel
            ->selectSum('total')
            ->where('DATE(created_at) >=', $startOfWeek)
            ->where('DATE(created_at) <=', $endOfWeek)
            ->first()['total'] ?? 0;

        $bulananRevenue = $this->pesananModel
            ->selectSum('total')
            ->where('MONTH(created_at)', $currentMonth)
            ->where('YEAR(created_at)', $currentYear)
            ->first()['total'] ?? 0;

        // Logika Chart (30 Hari Terakhir)
        $startDate = date('Y-m-d', strtotime('-29 days'));
        $rawChartData = $this->pesananModel
            ->select("DATE(created_at) as tanggal, SUM(total) as total")
            ->where('DATE(created_at) >=', $startDate)
            ->groupBy('DATE(created_at)')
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
            'title' => 'Owner Dashboard',
            'totalPesanan' => $totalPesanan,
            'totalProduk' => $totalProduk,
            'totalUser' => $totalUser,
            'totalPenjualanHariIni' => $totalPenjualanHariIni,
            'totalPendapatan' => $totalPendapatan,
            'harianRevenue' => $harianRevenue,
            'mingguanRevenue' => $mingguanRevenue,
            'bulananRevenue' => $bulananRevenue,
            'chartLabels' => json_encode($chartLabels),
            'chartData' => json_encode($chartData),
        ]);
    }
}