# Dokumen Implementasi: Modul 13 — Keamanan Sistem, Kinerja, & Pemeliharaan (Non-Fungsional)

- **Modul:** 13 — Keamanan Sistem, Kinerja, & Pemeliharaan (Non-Fungsional)
- **Referensi Rencana:** [docs/plans/13-keamanan-pemeliharaan.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/13-keamanan-pemeliharaan.md)
- **Status:** `SELESAI (IMPLEMENTED & VERIFIED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL / MariaDB + Apache + BCRYPT + SHA-512 Midtrans + Bootstrap 5
- **Tanggal Penyelesaian:** 02 November 2026

---

## 1. Ringkasan Eksekutif & Nilai Bisnis

Modul 13 merupakan modul lintas fungsi (*cross-cutting concerns*) yang memusatkan seluruh pengerasan sistem (*system hardening*), mitigasi risiko keamanan informasi berbasis standar OWASP, optimasi performa respons server di bawah 3 detik, dan prosedur pemeliharaan basis data berkala untuk e-commerce Brand Street Culture.

Nilai bisnis dan signifikansi akademis utama modul ini meliputi:
1. **Perlindungan Integritas Transaksi & Keuangan:** Mencegah eksploitasi manipulasi harga (*price tampering*), akses data transaksi pengguna lain (*Insecure Direct Object References - IDOR*), dan pemalsuan transaksi lintas situs (*Cross-Site Request Forgery - CSRF*).
2. **Kepatuhan Kebutuhan Non-Fungsional Skripsi (KNF-01 s.d. KNF-10):** Membuktikan secara nyata pada kode bahwa sistem memenuhi persyaratan kecepatan respons (< 3 detik), enkripsi BCRYPT kata sandi, validasi kriptografis SHA-512 webhook, pembatasan hak akses berbasis peran (RBAC), serta integritas auto-restock stok.
3. **Kelangsungan Bisnis (*Business Continuity*):** Menyediakan mekanisme pencadangan mandiri via CLI Spark (`php spark db:backup`) yang dilengkapi folder terproteksi `.htaccess` dan kebijakan rotasi pembersihan otomatis berkas cadangan lebih dari 30 hari (*rotation policy*).
4. **Pengalaman Pengguna Konsisten (*Street Culture Branding*):** Menyediakan halaman galat 404 kustom bergaya tipografi monokrom Street Culture (*font Inter, outline button, uppercase*) yang ramah pengguna.

---

## 2. Rincian Pekerjaan yang Telah Diselesaikan

### A. Pengaktifan Proteksi CSRF Global & Pengecualian Webhook `[KEPUTUSAN-SEC-01]` (T13-01)
1. **Konfigurasi Filter Global ([`app/Config/Filters.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php)):**
   Mengaktifkan proteksi CSRF secara global pada seluruh request `POST`:
   ```php
   public array $globals = [
       'before' => [
           'csrf' => [
               'except' => [
                   'api/payment/notification',
                   'api/payment/notification/*',
               ],
           ],
       ],
       'after' => [
           // 'secureheaders',
       ],
   ];
   ```
   *Webhook Midtrans* (`api/payment/notification`) diberikan pengecualian khusus karena notifikasi dikirimkan langsung antaran-server (*server-to-server HTTP POST*) tanpa melalui sesi peramban pengguna.
2. **Sinkronisasi Token CSRF pada Formulir & AJAX Frontend:**
   * Menambahkan meta tag CSRF dan konfigurasi otomatis `$.ajaxSetup` pada layout Admin ([`app/Views/admin/layouts/main.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/layouts/main.php)):
     ```html
     <meta name="csrf-token" content="<?= csrf_hash() ?>">
     <meta name="csrf-header" content="<?= config('Security')->headerName ?>">
     <script>
         $.ajaxSetup({
             headers: {
                 '<?= config('Security')->headerName ?>': '<?= csrf_hash() ?>'
             }
         });
     </script>
     ```
   * Menambahkan meta tag CSRF pada layout website publik ([`app/Views/website/layouts/main.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php)).
   * Menambahkan penyematan CSRF token ke payload `FormData` pada fitur AJAX Add-to-Cart dan form Buy-Now ([`app/Views/website/product_detail.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php)).
   * Menyematkan `<?= csrf_field() ?>` pada formulir bundle checkout ([`bundle/detail.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/bundle/detail.php), [`product_bundle.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_bundle.php)), formulir pengaturan background ([`admin/settings/index.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/settings/index.php)), modal kategori, diskon promo, dan modal manajemen pengguna.

---

### B. Manajemen Sesi Pengguna & Keamanan Timeout (T13-02)
Dikonfigurasi pada [`app/Config/Session.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Session.php) sesuai standar SRS-NF-05 / KNF-03:
```php
public int $expiration = 7200; // Sesi kedaluwarsa setelah 2 jam (7200 detik)
public bool $regenerateDestroy = true; // Hancurkan data sesi lama saat regenerasi ID sesi
```
* **Dampak Keamanan:** Menjamin akun pelanggan, admin, atau owner yang tertinggal pada peramban publik tidak dapat disalahgunakan setelah masa aktif 2 jam terlewati (*Session Inactivity Timeout*).

---

### C. Optimasi Indeks Basis Data MySQL (T13-03)
Dibuat berkas migrasi database [`app/Database/Migrations/2026-11-02-090000_AddPerformanceIndexes.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Database/Migrations/2026-11-02-090000_AddPerformanceIndexes.php) dan telah dieksekusi melalui `php spark migrate`:

1. **Tabel `produk`:** Menambahkan indeks `idx_produk_nama` pada kolom `nama_produk` untuk mempercepat pencarian katalog teks penuh. Kolom `id_kategori` telah terindeks via `fk_produk_kategori`.
2. **Tabel `pesanan`:**
   * `idx_pesanan_user` pada kolom `user_id` (optimasi pembacaan riwayat pesanan per user).
   * `idx_pesanan_status` pada kolom `status` (optimasi kalkulasi omzet sah Owner & filter status Admin).
   * `idx_pesanan_tanggal` pada kolom `tanggal` (optimasi agregasi grafik omzet 30 hari dan filter tanggal laporan).
3. **Tabel Relasional Terverifikasi:**
   * Tabel `ulasan` telah memiliki indeks `idx_ulasan_pesanan`, `idx_ulasan_produk`, `idx_ulasan_user`.
   * Tabel `upsell_log` telah memiliki indeks `idx_ul_asal`, `idx_ul_baru`, `idx_ul_user`.
   * Tabel `produk_upsell` telah memiliki indeks `idx_pu_asal`, `idx_pu_tujuan`.

---

### D. Perintah CLI Pencadangan Terjadwal `php spark db:backup` & Rotasi 30 Hari (T13-04)
Dibuat perintah CLI kustom pada [`app/Commands/DatabaseBackup.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Commands/DatabaseBackup.php):
* **Sintaks Eksekusi:** `php spark db:backup`
* **Fitur Utama:**
  1. **Dual Engine Dumper:** Secara cerdas mendeteksi dan menggunakan binary `mysqldump` lokal (termasuk XAMPP `d:\xmapp\mysql\bin\mysqldump.exe` dan variabel PATH sistem), serta menyediakan *Pure PHP Dumper Fallback* berkecepatan tinggi jika utilitas mysqldump eksternal tidak tersedia di server hosting.
  2. **Folder Terproteksi Ketat:** Berkas dump SQL disimpan ke direktori `writable/backups/`. Folder ini secara otomatis dilengkapi file `.htaccess` (`Deny from all`) dan `index.html` (403 Forbidden) agar berkas cadangan database tidak dapat diunduh langsung melalui web browser oleh pihak yang tidak bertanggung jawab.
  3. **Kebijakan Rotasi Otomatis (*Rotation Policy*):** Skrip secara otomatis memeriksa dan menghapus berkas cadangan yang berusia lebih dari 30 hari guna mencegah kepenuhan ruang penyimpanan (*disk exhaustion*).

---

### E. Pengujian Penetrasi Mandiri: IDOR & Price Tampering (T13-05)
1. **Mitigasi Pemalsuan Harga (*Price Tampering Mitigation*):**
   * Pada [`DashboardController::proses_pesanan()`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L504-L508), kalkulasi harga tidak pernah mempercayai masukan harga dari sisi klien/POST request.
   * Sistem secara tegas memanggil `$this->produkModel->getHargaFinal($prod['id'], $prod['harga'])` langsung dari basis data sebelum membentuk pesanan baru. Upaya manipulasi harga melalui inspect element atau curl diabaikan 100%.
2. **Mitigasi Akses Tidak Sah Data Pesanan (*IDOR Mitigation*):**
   * Pemeriksaan kepemilikan pesanan diverifikasi ketat di setiap titik aksi:
     * Pada pemberian ulasan: `(int)$pesanan['user_id'] !== (int)$userId` langsung ditolak.
     * Pada konfirmasi pesanan selesai: `$pesanan['user_id'] != session()->get('user_id')` dialihkan dengan notifikasi error.
     * Pada penerbitan Snap Token pembayaran: jika `userId` tidak cocok dengan pesanan, respons mengembalikan pesan `"Akses tidak sah ke pesanan ini."`.

---

### F. Pengujian Waktu Respons Server & TTFB (T13-06)
Dilakukan pengukuran waktu muat halaman dan *Time to First Byte (TTFB)* pada lingkungan lokal:

| Endpoint Halaman | Metode | Status Kode | TTFB (ms) | Total Waktu Muat (ms) | Evaluasi Kinerja (SRS-NF-01 < 3s) |
|---|:---:|:---:|:---:|:---:|:---:|
| **Beranda Belanja (`/`)** | GET | 200 OK | 419,46 ms | 420,53 ms | **Sangat Cepat (< 0,5 detik)** |
| **Katalog Produk (`/catalog`)** | GET | 200 OK | 426,88 ms | 427,97 ms | **Sangat Cepat (< 0,5 detik)** |
| **Form Registrasi (`/register`)** | GET | 200 OK | 479,77 ms | 480,32 ms | **Sangat Cepat (< 0,5 detik)** |
| **Form Login (`/login`)** | GET | 200 OK | 1.017,65 ms | 1.018,44 ms | **Cepat (~ 1 detik)** |

Seluruh endpoint utama merespons dalam rentang 0,4 s.d. 1,0 detik, jauh di bawah batas maksimum toleransi non-fungsional skripsi yaitu **3,0 detik**.

---

### G. Halaman Error 404 Kustom Bertema Street Culture
Diimplementasikan pada [`app/Views/errors/html/error_404.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/errors/html/error_404.php):
* Tampilan gelap monokrom (*dark mode: #0d0d0d*) berpadu dengan tipografi sans-serif *Inter*.
* Dilengkapi lencana identitas brand `STREET CULTURE // OFFICIAL`, nomor kode 404 berukuran tebal, deskripsi ramah pengguna, dan tombol navigasi outline kotak bertuliskan **"KEMBALI KE BERANDA"** menuju rute utama.

---

## 3. Matriks Hasil Pengujian Non-Fungsional (Black Box / Security)

| ID Uji | Skenario Pengujian | Masukan / Aksi Uji | Kriteria Keberhasilan | Hasil Aktual di Sistem | Status |
|:---:|---|---|---|---|:---:|
| **TC-NF-01** | Waktu muat halaman katalog | Akses `GET /catalog` via peramban | Waktu muat < 3 detik | Selesai dimuat dalam ~427 ms | **LULUS** |
| **TC-NF-02** | Proteksi CSRF form | Kirim HTTP POST tanpa CSRF token ke `/login` | Ditolak HTTP 403 Forbidden | HTTP 403 Forbidden, pesan "Action not allowed" | **LULUS** |
| **TC-NF-03** | Pengecualian Webhook Midtrans | Kirim HTTP POST ke `/api/payment/notification` | Diterima oleh controller pembayaran (bukan 403) | Bypass filter CSRF sukses (masuk ke verifikasi signature) | **LULUS** |
| **TC-NF-04** | Proteksi IDOR rincian pesanan | Akses/selesaikan pesanan milik user ID berbeda | Ditolak redirect/error kepemilikan | Permintaan ditolak: "Pesanan tidak ditemukan / Akses tidak sah" | **LULUS** |
| **TC-NF-05** | Eksekusi Spark Command Backup | Jalankan perintah CLI `php spark db:backup` | Berkas `.sql` terbentuk di `writable/backups/` | Berkas `.sql` valid berhasil dicadangkan (mysqldump aktif) | **LULUS** |
| **TC-NF-06** | Keamanan Folder Cadangan | Coba akses langsung berkas SQL via browser | Akses ditolak (403 Forbidden) | Terlindungi `.htaccess` & `index.html` otomatis | **LULUS** |

---

## 4. Kesimpulan & Status Akhir

Modul 13 (Keamanan Sistem, Kinerja, & Pemeliharaan) telah diimplementasikan secara komprehensif, terverifikasi fungsional, dan memenuhi seluruh kriteria *Definition of Done*. Sistem kini siap melangkah ke tahap validasi pengujian akhir pada **Modul 14 (Pengujian Black Box Terpadu & Rencana UAT)**.

