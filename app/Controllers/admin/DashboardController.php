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

        // Mengambil total data dengan pengecekan sederhana
        $totalUser = $userModel->countAllResults();
        $totalProduk = $produkModel->countAllResults();
        $totalPesanan = $pesananModel->countAllResults();

        // Mengambil total penjualan (menghindari error jika data kosong)
        $penjualanSum = $pesananModel->selectSum('total')->first();
        $totalPenjualan = $penjualanSum['total'] ?? 0;

        // Inisialisasi data grafik
        $bulanNames = [];
        $totalBulanan = [];

        // Mengambil data grafik dari Model
        $chartData = $pesananModel->getPenjualanPerBulan();

        if (!empty($chartData)) {
            foreach ($chartData as $row) {
                // Konversi angka bulan menjadi nama bulan (Jan, Feb, dst)
                $bulanNames[] = date('M', mktime(0, 0, 0, $row['bulan'], 1));
                $totalBulanan[] = (int) $row['total'];
            }
        } else {
            // Default data jika database kosong agar grafik tidak pecah
            $bulanNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
            $totalBulanan = [0, 0, 0, 0, 0, 0];
        }

        $data = [
            'title' => 'Dashboard Admin',
            'total_user' => $totalUser,
            'total_produk' => $totalProduk,
            'total_pesanan' => $totalPesanan,
            'total_penjualan' => $totalPenjualan,
            'bulan' => $bulanNames,
            'total_bulanan' => $totalBulanan
        ];

        return view('admin/dashboard', $data);
    }
}
