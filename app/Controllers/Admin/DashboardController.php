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
        // Hanya pelanggan; admin/owner bukan "pelanggan"
        $totalUser = $userModel->where('role', 'user')->countAllResults();
        $totalProduk = $produkModel->countAllResults();
        $totalPesanan = $pesananModel->countAllResults();

        // Omzet = pesanan berbayar saja (lunas/proses/dikirim/selesai), definisi sama dengan grafik, laporan, dan dashboard owner
        $totalPenjualan = $pesananModel->revenueBetween();

        // Inisialisasi data grafik
        $namaBulan = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $bulanNames = [];
        $totalBulanan = [];

        // Mengambil data grafik dari Model
        $chartData = $pesananModel->getPenjualanPerBulan();

        if (!empty($chartData)) {
            foreach ($chartData as $row) {
                // Konversi angka bulan menjadi nama bulan (Jan, Feb, dst)
                $bulanNames[] = $namaBulan[(int) $row['bulan']] ?? (string) $row['bulan'];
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
