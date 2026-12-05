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
        // Status pesanan yang diakui sebagai omzet sah [KEPUTUSAN-OWN-01]
        $validStatuses = ['lunas', 'proses', 'dikirim', 'selesai'];

        // Pengaturan Waktu
        $today = date('Y-m-d');
        $startOfWeek = date('Y-m-d', strtotime('monday this week'));
        $endOfWeek = date('Y-m-d', strtotime('sunday this week'));
        $currentMonth = date('m');
        $currentYear = date('Y');

        // Ringkasan Data Master
        $totalPesanan = $this->pesananModel->countAll();
        $totalPesananLunas = $this->pesananModel->whereIn('status', $validStatuses)->countAllResults();
        $totalProduk = $this->produkModel->countAll();
        $totalUser = $this->userModel->countAll();

        // Statistik Transaksi & Revenue (Khusus Status Sah)
        $totalPenjualanHariIni = $this->pesananModel
            ->whereIn('status', $validStatuses)
            ->where('DATE(created_at)', $today)
            ->countAllResults();

        $totalPendapatan = (float) ($this->pesananModel
            ->whereIn('status', $validStatuses)
            ->selectSum('total')
            ->first()['total'] ?? 0);

        $harianRevenue = (float) ($this->pesananModel
            ->whereIn('status', $validStatuses)
            ->where('DATE(created_at)', $today)
            ->selectSum('total')
            ->first()['total'] ?? 0);

        $mingguanRevenue = (float) ($this->pesananModel
            ->whereIn('status', $validStatuses)
            ->where('DATE(created_at) >=', $startOfWeek)
            ->where('DATE(created_at) <=', $endOfWeek)
            ->selectSum('total')
            ->first()['total'] ?? 0);

        $bulananRevenue = (float) ($this->pesananModel
            ->whereIn('status', $validStatuses)
            ->where('MONTH(created_at)', $currentMonth)
            ->where('YEAR(created_at)', $currentYear)
            ->selectSum('total')
            ->first()['total'] ?? 0);

        // Metrik Efektivitas Engine Upselling (Skripsi)
        $totalOffered = 0;
        $totalAccepted = 0;
        $totalRejected = 0;
        $conversionRate = 0.0;
        $upsellRevenue = 0.0;

        if ($this->db->tableExists('upsell_log')) {
            $totalOffered = $this->db->table('upsell_log')->countAllResults();
            $totalAccepted = $this->db->table('upsell_log')->where('status', 'accepted')->countAllResults();
            $totalRejected = $this->db->table('upsell_log')->where('status', 'rejected')->countAllResults();
            $conversionRate = ($totalOffered > 0) ? round(($totalAccepted / $totalOffered) * 100, 1) : 0.0;

            // Omzet tambahan khusus dari pesanan upselling yang statusnya sah
            $revenueQuery = $this->db->table('upsell_log ul')
                ->join('pesanan p', 'p.id = ul.pesanan_baru_id')
                ->where('ul.status', 'accepted')
                ->whereIn('p.status', $validStatuses)
                ->selectSum('p.total')
                ->get()
                ->getRowArray();

            $upsellRevenue = (float) ($revenueQuery['total'] ?? 0);
        }

        // Logika Chart Tren Omzet (30 Hari Terakhir - Hanya Status Sah)
        $startDate = date('Y-m-d', strtotime('-29 days'));
        $rawChartData = $this->pesananModel
            ->select("DATE(created_at) as tanggal, SUM(total) as total")
            ->whereIn('status', $validStatuses)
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
            'totalOffered'          => $totalOffered,
            'totalAccepted'         => $totalAccepted,
            'totalRejected'         => $totalRejected,
            'conversionRate'        => $conversionRate,
            'upsellRevenue'         => $upsellRevenue,
            'chartLabels'           => json_encode($chartLabels),
            'chartData'             => json_encode($chartData),
        ]);
    }
}
