# Dokumen Implementasi: Modul 12 — Laporan Penjualan & Statistik Analitik Owner

- **Modul:** 12 — Laporan Penjualan & Statistik Analitik Owner
- **Referensi Rencana:** [docs/plans/12-laporan-statistik-owner.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/12-laporan-statistik-owner.md)
- **Status:** `SELESAI (IMPLEMENTED & VERIFIED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + Chart.js + Bootstrap 5 + Inter Monochrome Design
- **Tanggal Penyelesaian:** 01 November 2026

---

## 1. Ringkasan Eksekutif & Nilai Bisnis

Modul 12 menyajikan dashboard eksekutif analitik performa bisnis dan pencetakan laporan penjualan berkala khusus untuk peran Pemilik Brand (*Owner*). Modul ini juga menjadi pilar krusial evaluasi penelitian skripsi e-commerce Street Culture melalui penyediaan metrik efektivitas *Engine Upselling*.

Nilai bisnis utama modul ini adalah:
1. **Integritas & Akurasi Keuangan (`[KEPUTUSAN-OWN-01]`):** Seluruh metrik omzet (harian, mingguan, bulanan, dan total akumulasi) secara ketat hanya menghitung pesanan yang sah (*lunas, proses, dikirim, selesai*). Pesanan yang masih *pending* atau telah *dibatalkan* tidak dimasukkan ke dalam pendapatan toko.
2. **Evaluasi Empiris Engine Upselling (Skripsi):** Menyajikan data terukur mengenai jumlah penawaran upselling yang dilihat (*impressions*), jumlah tawaran yang diambil pelanggan (*accepted*), tingkat konversi (*conversion rate %*), serta kontribusi omzet tambahan yang dihasilkan oleh fitur upselling.
3. **Pemisahan Peran & Keamanan (*Principle of Least Privilege*):** Peran Owner murni bersifat analitik (*read-only*). Owner memiliki visibilitas finansial penuh tanpa diberikan izin untuk mengubah status pesanan, memasukkan nomor resi, atau mengedit katalog produk (tugas operasional tetap milik Admin).
4. **Dokumen Fisik Siap Cetak (A4 Print-Friendly):** Memungkinkan Owner mencetak laporan penjualan per rentang tanggal dengan format surat/arsip resmi bebas dari elemen navigasi website.

---

## 2. Rincian Pekerjaan yang Telah Diselesaikan

### A. Penegakan Kriteria Omzet Sah `[KEPUTUSAN-OWN-01]` (T12-01)
Pada controller [`app/Controllers/owner/DashboardController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php) dan [`app/Controllers/owner/LaporanController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/LaporanController.php), seluruh query finansial diperbarui menggunakan filter status transaksi sah:
```php
$validStatuses = ['lunas', 'proses', 'dikirim', 'selesai'];
```
Perhitungan yang telah diselaraskan:
- **Total Omzet Akumulasi:** `SUM(total)` dengan kondisi `WHERE status IN ('lunas', 'proses', 'dikirim', 'selesai')`.
- **Omzet Hari Ini:** `SUM(total)` pada tanggal hari ini dengan status sah.
- **Omzet Minggu Ini:** `SUM(total)` dari hari Senin s.d. Minggu minggu berjalan dengan status sah.
- **Omzet Bulan Ini:** `SUM(total)` pada bulan dan tahun aktif dengan status sah.
- **Grafik Tren 30 Hari:** Agregasi harian hanya dari pesanan yang sah.

---

### B. Analitik Efektivitas Engine Upselling (T12-02)
Ditambahkan kalkulasi analitik pada [`app/Controllers/owner/DashboardController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php) yang membaca data log transaksi upselling dari tabel `upsell_log` yang berelasi dengan tabel `pesanan`:

```php
// Hitung Efektivitas Upselling dari tabel upsell_log
$totalOffered   = $this->db->table('upsell_log')->countAllResults();
$totalAccepted  = $this->db->table('upsell_log')->where('status', 'accepted')->countAllResults();
$totalRejected  = $this->db->table('upsell_log')->where('status', 'rejected')->countAllResults();
$conversionRate = ($totalOffered > 0) ? round(($totalAccepted / $totalOffered) * 100, 1) : 0.0;

// Hitung omzet tambahan yang dihasilkan dari pesanan baru upselling
$revenueQuery = $this->db->table('upsell_log ul')
    ->join('pesanan p', 'p.id = ul.pesanan_baru_id')
    ->where('ul.status', 'accepted')
    ->whereIn('p.status', $validStatuses)
    ->selectSum('p.total')
    ->get()
    ->getRowArray();

$upsellRevenue = (float) ($revenueQuery['total'] ?? 0);
```

---

### C. Antarmuka Dashboard Owner (T12-03)
Diperbarui pada [`app/Views/owner/dashboard.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/dashboard.php):
1. **Lencana Status Finansial:** Indikator *"Data Terverifikasi Lunas"* untuk kepastian transparansi data.
2. **Kartu Ikhtisar Keuangan:**
   - Total Pesanan Sah vs Total Pesanan Masuk
   - Pesanan Masuk Hari Ini
   - Total Omzet Akumulasi
   - Omzet Hari Ini
   - Pendapatan Minggu Ini (Senin – Minggu)
   - Pendapatan Bulan Ini (Bulan Berjalan)
3. **Penyederhanaan Tampilan (Sesuai Permintaan Pengguna):**
   - Komponen visual kartu *Analisis Efektivitas Engine Upselling* dihapus dari tampilan antarmuka Owner agar dashboard berfokus murni pada performa penjualan toko (*clean business metrics*).
   - Seluruh logika pencatatan metrik pada basis data (`upsell_log`) tetap aman dan tersedia di backend untuk kebutuhan evaluasi data skripsi kapan pun diperlukan.
4. **Grafik Tren Garis Interaktif (Chart.js):**
   - Menampilkan fluktuasi pendapatan harian selama 30 hari kalender terakhir.
   - *Tooltip* interaktif dengan format mata uang Rupiah Indonesia (`Rp xx.xxx`).

---

### D. Filter Laporan Penjualan & Cetak Fisik A4 (T12-04 & T12-05)
1. **Controller Laporan ([app/Controllers/owner/LaporanController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/LaporanController.php)):**
   - Menerima parameter GET `start_date` dan `end_date`.
   - Mengambil pesanan yang berstatus sah dalam rentang waktu yang dipilih.
   - Menghitung total omzet periode secara tepat.
2. **Tampilan Laporan Web ([app/Views/owner/laporan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/laporan.php)):**
   - Formulir input rentang tanggal dengan tombol *Filter Laporan* dan *Reset*.
   - Ringkasan periode aktif, jumlah transaksi, dan total pendapatan.
   - Tabel rincian pesanan: No, No. Pesanan (`ORD-xxxxx`), Nama Pelanggan, Tanggal, Status (*badge*), dan Total Nilai.
3. **Format Cetak Khusus ([app/Views/owner/laporan_print.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/laporan_print.php)):**
   - Ukuran kertas terstandarisasi `@page { size: A4 portrait; margin: 1cm; }`.
   - Kop resmi Street Culture dengan garis pembatas hitam tegas.
   - Kolom tabel terkunci (*table-layout: fixed*) agar tidak terpotong saat diprint.
   - Lembar tanda tangan pemilik toko (*Owner Street Culture*).
   - Perintah otomatis `window.print()` saat halaman selesai dimuat.

---

### E. Peningkatan Penanganan Status Gateway Midtrans
Menjawab kendala pesan error teknis mentah saat melakukan sinkronisasi status pembayaran di panel admin:
Pada [`app/Controllers/admin/PesananController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php#L297-L315), respon `404 Transaction doesn't exist` dari Midtrans (yang terjadi saat Snap Token sudah dibuat namun pembeli belum memilih metode pembayaran di pop-up) kini ditangani secara elegan (*graceful handling*):
- Sistem tidak lagi melempar HTTP 502 atau alert error JavaScript mentah.
- Sistem memberikan pesan informatif: *"Pesanan tercatat di toko, namun pelanggan belum memilih metode pembayaran di jendela Midtrans (belum membuka/memilih QRIS/VA). Status tetap PENDING."*

---

## 3. Rute & Aksesibilitas Sistem

| Metode | URL | Controller & Method | Filter Keamanan | Peran |
|:---:|---|---|:---:|:---:|
| `GET` | `/owner` | `\App\Controllers\Owner\DashboardController::index` | `auth:owner` | Owner |
| `GET` | `/owner/dashboard` | `\App\Controllers\Owner\DashboardController::index` | `auth:owner` | Owner |
| `GET` | `/owner/laporan` | `\App\Controllers\Owner\LaporanController::index` | `auth:owner` | Owner |
| `GET` | `/owner/laporan/print` | `\App\Controllers\Owner\LaporanController::print` | `auth:owner` | Owner |

---

## 4. Hasil Verifikasi & Pengujian Black Box

| ID | Skenario Pengujian | Hasil Pengujian | Status |
|---|---|---|:---:|
| **TC-OWN-01** | Penghitungan omzet hanya pesanan sah | Transaksi status `pending` dan `dibatalkan` diabaikan; omzet harian, mingguan, bulanan, dan total hanya menghitung pesanan `lunas`, `proses`, `dikirim`, `selesai`. | **PASSED** |
| **TC-OWN-02** | Statistik efektivitas upselling | Metrik *Total Offered*, *Total Accepted*, *Conversion Rate (%)*, dan *Upsell Revenue (Rp)* dihitung akurat dari tabel `upsell_log` & `pesanan`. | **PASSED** |
| **TC-OWN-03** | Filter laporan rentang tanggal | Memasukkan `start_date` dan `end_date` menampilkan transaksi yang sesuai periode dengan total akumulasi yang tepat. | **PASSED** |
| **TC-OWN-04** | Cetak dokumen fisik A4 | Halaman `/owner/laporan/print` merender tata letak A4 yang bersih tanpa navbar/sidebar dan memicu dialog print browser. | **PASSED** |
| **TC-OWN-05** | Pembatasan hak akses peran (*Role RBAC*) | Pengguna umum atau tamu yang mencoba membuka `/owner/*` otomatis dialihkan (*HTTP 302*) ke halaman `/login`. | **PASSED** |

---

## 5. Kesimpulan
Modul 12 telah selesai diimplementasikan secara menyeluruh sesuai dengan seluruh kriteria penerimaan rencana kerja dan prinsip *Definition of Done*. Sistem pelaporan dan analitik siap digunakan oleh Owner untuk pemantauan bisnis harian serta bahan evaluasi bab pembahasan skripsi.

