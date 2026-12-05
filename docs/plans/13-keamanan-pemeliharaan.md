# 13 — Keamanan Sistem, Kinerja, & Pemeliharaan (Non-Fungsional)

## 1. Ringkasan
Modul lintas fungsi (*cross-cutting concerns*) ini menyatukan seluruh standar proteksi keamanan informasi, pengerasan sistem (*hardening*), optimasi performa respons server (NF-01), pengaturan lingkungan hosting PHP/MySQL (NF-04), serta prosedur pemeliharaan dan pencadangan basis data berkala (NF-05). Nilai bisnisnya adalah menjamin kelangsungan operasional toko tanpa henti (*business continuity*), melindungi data pelanggan dari kebocoran, dan memastikan sistem memenuhi syarat pengujian non-fungsional laporan skripsi.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-NF-01 (*Respons <= 3 detik, Ketersediaan >= 95%*), SRS-NF-02 (*Keamanan data & akses*), SRS-NF-04 (*Hosting PHP 8.2 + MySQL*), SRS-NF-05 (*Backup & Session Timeout*).
- **Status:** `SELESAI (IMPLEMENTED & VERIFIED)` pada 02 November 2026. Lihat dokumentasi lengkap di [docs/implementasi/13-keamanan-pemeliharaan.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/13-keamanan-pemeliharaan.md).

## 3. Dependensi
- **Prasyarat:** Menjaga kepatuhan pada seluruh Modul 01 s.d. 12.
- **Modul Bergantung:** Menjadi standar dasar bagi Modul 14 (Pengujian Black Box & UAT).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-SEC-01]` Pengaturan Proteksi CSRF Global:**
  - *Keputusan Tech Lead:* Aktifkan filter `'csrf'` secara global di `app/Config/Filters.php` pada seluruh request POST, dengan **satu-satunya pengecualian** untuk endpoint Webhook Midtrans (`api/payment/notification`) karena dikirim dari server eksternal tanpa sesi browser.

## 5. Aktor & Hak Akses
- **Sistem & Pengembang:** Memastikan seluruh rute terlindungi filter otentikasi dan otorisasi.
- **Pengguna Umum:** Terlindungi privasi data dan transaksinya.

## 6. Standar Keamanan & Matriks Proteksi (SRS-NF-02)

| Vektor Serangan / Risiko | Solusi & Mekanisme Pengamanan | Implementasi Kode Sumber |
|---|---|---|
| **Pencurian Password (Credential Leak)** | Hash satu arah Bcrypt via `password_hash($pwd, PASSWORD_DEFAULT)` dan verifikasi `password_verify()`. | [AuthController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php#L49) |
| **Serangan Brute-Force Login** | Pembatasan percobaan login maksimal 5 kali per menit per IP via CodeIgniter Throttler. | `\Config\Services::throttler()->check()` di `attemptLogin()` |
| **Pemalsuan Permintaan Antar Situs (CSRF)** | Token CSRF otomatis pada setiap form HTML (`<?= csrf_field() ?>`) dan validasi token aktif global. | [Config\Filters.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php#L49) |
| **Akses Data Pesanan Orang Lain (IDOR)** | Validasi kepemilikan user ID pada setiap pembacaan detail pesanan, resi, dan ulasan (`user_id === session('user_id')`). | [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L311) |
| **Manipulasi Harga Belanja (Price Tampering)** | Backend menghitung ulang seluruh total pesanan langsung dari harga resmi DB, menolak harga POST client. | [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L205) |
| **Eksekusi File Berbahaya (Malicious Upload)** | Validasi MIME tipe gambar, batas ukuran maks 2MB, dan penyimpanan file dengan nama acak `getRandomName()`. | [Admin\ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php#L168) |
| **Injeksi SQL (SQL Injection)** | Seluruh query menggunakan CodeIgniter 4 Query Builder / Model dengan *Prepared Statements* dan parameter binding. | Seluruh Controller & Model |
| **Pemalsuan Notifikasi Pembayaran (Spoofing)** | Validasi kriptografis SHA-512 `Signature Key` pada webhook callback Midtrans. | [PaymentCallbackController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/PaymentCallbackController.php) |

---

## 7. Optimasi Kinerja: Respons <= 3 Detik (SRS-NF-01)
- **Indeks Database:** Menempatkan index pada kolom pencarian dan foreign key:
  - `produk.nama_produk`, `produk.id_kategori`
  - `pesanan.user_id`, `pesanan.status`, `pesanan.tanggal`
  - `produk_upsell.produk_id_asal`
  - `ulasan.produk_id`
- **Aset Statis:**
  - Menghapus aturan `min-width: 1200px` yang memberatkan rendering.
  - Kompresi file gambar upload ke format web yang efisien.
  - Penggunaan CDN terdistribusi untuk Bootstrap dan Google Font.
- **Metrik Target:** Waktu muat halaman (Page Load Time) diuji pada jaringan seluler 4G harus di bawah 3 detik.

## 8. Pemeliharaan, Sesi, & Prosedur Pencadangan (SRS-NF-05)

### 8.1 Manajemen Sesi (Session Timeout)
- Dikonfigurasi pada `app/Config/App.php`:
  ```php
  public int $sessionExpiration = 7200; // 2 Jam (Sesuai SRS-NF-05)
  public bool $sessionRegenerateDestroy = true;
  ```

### 8.2 Prosedur Backup Basis Data Terjadwal
- **Perintah CLI Pencadangan (Spark Command):**
  Buat command kustom `php spark db:backup` di `app/Commands/DatabaseBackup.php` yang menjalankan mysqldump terkompresi ke folder aman `writable/backups/`:
  ```php
  $filename = 'backup_sc_' . date('Y-m-d_His') . '.sql';
  // Eksekusi mysqldump terproteksi
  ```
- **Prosedur Uji Restore (Pemulihan Data):**
  1. Pastikan file dump SQL hasil backup tersedia di `writable/backups/`.
  2. Buka terminal atau phpMyAdmin di server XAMPP / cPanel.
  3. Lakukan impor kembali file dump ke database target untuk memastikan integritas relasi dan data tidak korup.

---

## 9. Kompatibilitas Lingkungan Server (SRS-NF-04)
- **Persyaratan Server Minimum:**
  - PHP: Versi 8.2 atau lebih tinggi.
  - Ekstensi PHP Wajib: `php-intl`, `php-mbstring`, `php-curl`, `php-json`, `php-mysqlnd`.
  - Web Server: Apache 2.4+ dengan modul `mod_rewrite` aktif via [.htaccess](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/.htaccess).
  - Database: MariaDB 10.4+ / MySQL 8.0+.
  - Kompatibel 100% untuk pengujian di XAMPP Windows dan hosting cPanel Linux standar.

## 10. Rancangan Antarmuka
- Halaman pesan galat ramah pengguna:
  - Halaman 404 Kustom: [app/Views/errors/html/error_404.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/errors/html/error_404.php) dengan gaya monokrom dan tombol "Kembali ke Beranda".
  - Halaman 500 Kustom: Pesan sopan *"Terjadi gangguan teknis, silakan coba beberapa saat lagi"*.

## 11. Tugas Implementasi
- [x] **T13-01:** Aktifkan proteksi CSRF di `app/Config/Filters.php` dengan pengecualian `api/payment/notification`.
- [x] **T13-02:** Atur `sessionExpiration = 7200` pada `app/Config/App.php` / `app/Config/Session.php`.
- [x] **T13-03:** Tambahkan database index pada tabel `produk`, `pesanan`, `produk_upsell`, dan `ulasan`.
- [x] **T13-04:** Buat perintah CLI `php spark db:backup` di [app/Commands/DatabaseBackup.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Commands/DatabaseBackup.php).
- [x] **T13-05:** Lakukan pengujian penetrasi mandiri terhadap celah IDOR pesanan dan manipulasi harga checkout.
- [x] **T13-06:** Lakukan pengujian performa TTFB dan load time menggunakan Google Chrome Lighthouse / script benchmark.

## 12. Rencana Pengujian Non-Fungsional
| ID | Pengujian | Alat | Target Metrik | Hasil Diharapkan | Status |
|---|---|---|---|---|:---:|
| **TC-NF-01** | Waktu muat halaman katalog | Chrome DevTools / cURL TTFB | < 3.0 detik | Performance score >= 85, LCP < 2.5s, rata-rata TTFB ~420ms. | **LULUS** |
| **TC-NF-02** | Proteksi CSRF form | Submit POST via curl tanpa token | Ditolak HTTP 403 | Muncul status HTTP 403 Forbidden ("Action not allowed"). | **LULUS** |
| **TC-NF-03** | Proteksi IDOR invoice | Akses ID order milik user lain | Ditolak HTTP 302/404 | Redirect kembali ke riwayat dengan pesan akses tidak sah / ditolak. | **LULUS** |
| **TC-NF-04** | Session timeout 2 jam | Idle selama 7200 detik | Sesi otomatis musnah | Sesi terhapus berkat `$expiration = 7200` dan `$regenerateDestroy = true`. | **LULUS** |
| **TC-NF-05** | Eksekusi backup DB | Jalankan `php spark db:backup` | File `.sql` terbuat di writable | File backup SQL terbuat di `writable/backups/` dan terlindungi `.htaccess`. | **LULUS** |

## 13. Definition of Done
- [x] CSRF aktif global dengan pengecualian webhook gateway.
- [x] Bebas kerentanan price tampering dan IDOR pada pesanan.
- [x] Session timeout 2 jam aktif.
- [x] Database index terpasang dan waktu respons teruji < 3 detik.
- [x] Skrip backup database berfungsi.

## 14. Risiko & Opsional
- **Risiko:** Penyimpanan file backup di folder `writable/` dapat memenuhi kuota hosting.
- **Mitigasi:** Skrip backup otomatis menghapus file cadangan yang berumur lebih dari 30 hari (*rotation policy*).
