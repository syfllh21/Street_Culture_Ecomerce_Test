<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProdukModel;
use App\Models\PesananModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $userModel = new UserModel();
        $produkModel = new ProdukModel();
        $pesananModel = new PesananModel();

        $totalUser = 0;
        $totalProduk = 0;
        $totalPesanan = 0;
        $totalPenjualan = 0;
        $bulan = [];
        $totalBulanan = [];

        if ($userModel->db->tableExists('users')) {
            $totalUser = $userModel->countAll();
        }

        if ($produkModel->db->tableExists('produk')) {
            $totalProduk = $produkModel->countAll();
        }

        if ($pesananModel->db->tableExists('pesanan')) {

            $totalPesanan = $pesananModel->countAll();

            $totalPenjualan = $pesananModel
                ->selectSum('total')
                ->first()['total'] ?? 0;

            $chart = $pesananModel->getPenjualanPerBulan();

            foreach ($chart as $row) {
                $bulan[] = date('M', mktime(0, 0, 0, $row['bulan'], 1));
                $totalBulanan[] = $row['total'];
            }
        }

        if (empty($bulan)) {
            $bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
            $totalBulanan = [0, 0, 0, 0, 0, 0];
        }

        $data = [
            'title' => 'Dashboard',
            'total_user' => $totalUser,
            'total_produk' => $totalProduk,
            'total_pesanan' => $totalPesanan,
            'total_penjualan' => $totalPenjualan,
            'bulan' => $bulan,
            'total_bulanan' => $totalBulanan
        ];

        return view('admin/dashboard', $data);
    }
}