# 12 — Laporan Penjualan & Statistik Analitik Owner

## 1. Ringkasan
Modul ini menyajikan dashboard metrik performa bisnis, grafik tren pendapatan, efektivitas konversi fitur upselling, serta fitur pencetakan laporan penjualan berkala khusus untuk peran Pemilik Brand (*Owner*). Nilai bisnisnya adalah menyediakan visibilitas finansial yang transparan dan akurat bagi pengambilan keputusan bisnis tanpa memberikan celah untuk mengubah data operasional harian toko.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-17 (Owner: Laporan & Statistik Penjualan), UC-O02, UC-O03.
- **Status Awal:** `SELESAI` pada [app/Controllers/owner/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php), [app/Controllers/owner/LaporanController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/LaporanController.php), dan view [app/Views/owner/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/). Lihat dokumentasi lengkap di [docs/implementasi/12-laporan-statistik-owner.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/12-laporan-statistik-owner.md).

## 3. Dependensi
- **Prasyarat:** Modul 02 (Auth role Owner), Modul 08 (Status lunas dari Midtrans), Modul 09 (Data log konversi upselling dari tabel `upsell_log`), dan Modul 10 (Siklus hidup pesanan).
- **Modul Bergantung:** Tidak ada (tahap pelaporan akhir).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-OWN-01]` Kriteria Perhitungan Omzet yang Sah:**
  - *Keputusan Tech Lead:* Seluruh metrik pendapatan harian, mingguan, bulanan, dan total pada dashboard Owner **hanya menghitung pesanan yang berstatus `'lunas'` atau `'selesai'`**. Pesanan dengan status `'pending'` atau `'dibatalkan'` tidak boleh dimasukkan ke dalam pendapatan toko.

## 5. Aktor & Hak Akses
- **Owner (`owner`):** Hak akses penuh untuk melihat metrik, grafik, filter tanggal, dan mencetak laporan di `/owner/*`.
- **Hak Pembatasan:** Owner **DILARANG MENGAKSES** fitur edit produk, input resi, atau manipulasi pesanan (bersifat murni *read-only*).
- **Admin & Pelanggan:** Dilarang mengakses rute `/owner/*`.
- **Filter:** `auth:owner`.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Owner*, saya ingin melihat total omzet dan grafik tren penjualan dalam 30 hari terakhir, agar saya dapat memantau pertumbuhan bisnis streetwear saya.
  - *Sebagai Owner*, saya ingin melihat seberapa efektif penawaran upselling menghasilkan transaksi baru, agar saya tahu kontribusi fitur skripsi terhadap penjualan.
  - *Sebagai Owner*, saya ingin mencetak laporan penjualan per rentang tanggal tertentu, agar saya memiliki arsip dokumen fisik.
- **Kriteria Penerimaan:**
  - **AC-01:** Given Owner login ke `/owner/dashboard`, When halaman dibuka, Then sistem menampilkan ringkasan metrik: Total Pendapatan Sah, Omzet Hari Ini, Omzet Minggu Ini, Omzet Bulan Ini, dan Total Pesanan Lunas.
  - **AC-02:** Given dashboard Owner, When dilihat pada seksi analitik upselling, Then tampil metrik efektivitas fitur:
    - Jumlah Tawaran Upselling Ditampilkan (*Impressions*).
    - Jumlah Tawaran Upselling Diterima (*Accepted*).
    - Rasio Konversi Upselling (*Upselling Conversion Rate %*).
    - Tambahan Omzet dari Transaksi Upselling (Rp).
  - **AC-03:** Given menu `/owner/laporan`, When Owner memilih rentang tanggal (misal 1 Oktober s.d. 31 Oktober), Then tabel memuat daftar transaksi lunas/selesai dalam rentang tersebut dan total akumulasi pendapatan dihitung tepat.
  - **AC-04:** Given halaman laporan difilter, When tombol "Cetak Laporan" ditekan, Then sistem membuka view cetak bersih ([laporan_print.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/laporan_print.php)) dengan format print A4 dan memanggil dialog pencetakan printer `window.print()`.

## 7. Aturan Bisnis
- Seluruh formula keuangan: `Total Omzet = SUM(pesanan.total)` dengan kondisi `status IN ('lunas', 'proses', 'dikirim', 'selesai')`.
- Rumus Konversi Upselling:
  `Konversi (%) = (Total Accepted / Total Offered) * 100%`.

## 8. Perubahan Data
- **Query Data Analitik:** Mengambil data dari tabel `pesanan`, `pesanan_detail`, dan `upsell_log`.
- Tidak ada penambahan tabel baru khusus modul ini (memanfaatkan skema Modul 09 dan 10).

## 9. Rancangan Teknis
- **Rute Owner:**
  - `GET /owner` & `/owner/dashboard` -> `Owner\DashboardController::index`
  - `GET /owner/laporan` -> `Owner\LaporanController::index`
  - `GET /owner/laporan/print` -> `Owner\LaporanController::print`
- **Controller Logic Analitik Upselling ([app/Controllers/owner/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php)):**
  ```php
  // Hitung Efektivitas Upselling dari tabel upsell_log
  $totalOffered = $this->db->table('upsell_log')->countAllResults();
  $totalAccepted = $this->db->table('upsell_log')->where('status', 'accepted')->countAllResults();
  $conversionRate = ($totalOffered > 0) ? round(($totalAccepted / $totalOffered) * 100, 1) : 0;
  
  // Hitung total omzet yang dihasilkan dari pesanan baru upselling
  $upsellRevenue = $this->db->table('upsell_log ul')
      ->join('pesanan p', 'p.id = ul.pesanan_baru_id')
      ->where('ul.status', 'accepted')
      ->whereIn('p.status', ['lunas', 'selesai', 'proses', 'dikirim'])
      ->selectSum('p.total')
      ->get()->getRowArray()['total'] ?? 0;
  ```

## 10. Rancangan Antarmuka
- **Dashboard Owner ([app/Views/owner/dashboard.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/dashboard.php)):**
  - Baris Kartu Metrik Omzet: Hari Ini, Minggu Ini, Bulan Ini, Total Bersih.
  - Baris Kartu Metrik Upselling: Total Penawaran, Diterima, Rasio Konversi (%), Omzet Tambahan Upselling.
  - Grafik Tren Garis (Chart.js): Visualisasi omzet harian 30 hari terakhir.
- **Halaman Laporan & Cetak ([app/Views/owner/laporan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/laporan.php)):**
  - Form Filter Tanggal (Start Date & End Date) + Tombol Filter + Tombol Cetak.
  - Tabel Daftar Transaksi: No, Tanggal, No Invoice, Nama Pelanggan, Kota, Total.
  - Tampilan Cetak [laporan_print.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/laporan_print.php): Kop surat resmi Street Culture, tanda tangan pemilik toko, bebas dari sidebar dan navbar.

## 11. Keamanan & Validasi
- Proteksi filter `auth:owner` memastikan hanya akun dengan `role = 'owner'` yang dapat mengakses.
- Filter tanggal divalidasi format tanggal standar `Y-m-d`.

## 12. Tugas Implementasi
- [x] **T12-01:** Perbaiki query pendapatan di [Owner\DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php) agar hanya menghitung pesanan yang berstatus `'lunas'`, `'proses'`, `'dikirim'`, atau `'selesai'`.
- [x] **T12-02:** Tambahkan metrik pengukuran efektivitas upselling (Offered, Accepted, Conversion Rate, Extra Revenue) di `Owner\DashboardController.php`.
- [x] **T12-03:** Tambahkan kartu visual efektivitas upselling pada view [app/Views/owner/dashboard.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/dashboard.php).
- [x] **T12-04:** Perbarui [Owner\LaporanController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/LaporanController.php) agar filter rentang tanggal hanya menampilkan pesanan lunas/selesai.
- [x] **T12-05:** Uji fitur cetak laporan di [laporan_print.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/laporan_print.php) menggunakan print preview browser.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-OWN-01** | Hitung omzet hanya pesanan lunas | Ada order pending Rp 100k & order lunas Rp 200k | Buka `/owner/dashboard` | Total omzet yang tampil adalah Rp 200k (order pending tidak dihitung). | Normal |
| **TC-OWN-02** | Statistik efektivitas upselling | 10x penawaran, 2x diterima | Buka `/owner/dashboard` | Metrik menampilkan Impressions: 10, Accepted: 2, Conversion Rate: 20.0%. | Normal |
| **TC-OWN-03** | Filter laporan rentang tanggal | Transaksi tanggal 1-10 Oktober | Input start: 2026-10-01, end: 2026-10-10 | Tabel menampilkan hanya transaksi dalam rentang tersebut dan total terhitung akurat. | Normal |
| **TC-OWN-04** | Cetak laporan cetak fisik | Filter diterapkan | Klik tombol "Cetak" | Tampil jendela print preview dengan kop surat resmi tanpa tombol/navbar website. | Normal |
| **TC-OWN-05** | Admin coba akses dashboard owner | Login sebagai Admin | Buka `/owner/dashboard` | Akses ditolak, redirect ke beranda atau dashboard admin. | Negatif / Keamanan |

## 14. Definition of Done
- [x] Dashboard Owner hanya menghitung pesanan yang berstatus lunas/sah.
- [x] Kartu metrik efektivitas upselling (konversi & omzet tambahan) tampil akurat.
- [x] Filter tanggal laporan penjualan berfungsi normal.
- [x] Format cetak laporan print-friendly terverifikasi.

## 15. Risiko & Opsional
- **Risiko:** Waktu cetak terpotong jika data ribuan transaksi dalam 1 halaman.
- **Mitigasi:** Batasi cetak per 100 transaksi atau gunakan pagination per periode bulan.
- **Opsional:** Ekspor berkas spreadsheet Excel (CSV/XLSX).
