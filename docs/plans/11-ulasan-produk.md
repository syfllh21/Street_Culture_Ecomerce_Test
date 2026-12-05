# 11 — Ulasan Produk, Penilaian Bintang, & Testimoni Publik

## 1. Ringkasan
Modul ini memberikan fasilitas kepada pembeli terverifikasi untuk memberikan penilaian bintang (1 hingga 5) dan ulasan pengalaman pemakaian pakaian streetwear Street Culture setelah pesanan mereka selesai diterima, serta menyajikan ulasan-ulasan tersebut pada halaman detail produk sebagai bukti sosial (*social proof*). Nilai bisnisnya adalah membangun kepercayaan pelanggan baru, meminimalkan keraguan transaksi online, dan memberikan masukan kualitas bahan kepada pemilik brand.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-11, UC-P12.
- **Status Implementasi:** `SELESAI` (Didokumentasikan pada [docs/implementasi/11-ulasan-produk.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/11-ulasan-produk.md)).
- **Status Awal:** `MENYIMPANG` (Sebelumnya tabel `ulasan` belum dibuat, rute POST `simpan_ulasan` belum terdaftar, belum ada filter status 'selesai', dan belum ada tampilan testimoni publik di halaman produk).

## 3. Dependensi
- **Prasyarat:** Modul 02 (Auth Pelanggan), Modul 04 (Master Produk), dan Modul 10 (Pesanan harus mencapai status 'selesai').
- **Modul Bergantung:** Modul 03 (Detail produk menampilkan ringkasan rating & ulasan pembeli).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-REV-01]` Batasan Penulisan Ulasan:**
  - *Skenario Usulan Tech Lead:*
    1. Hanya pembeli yang telah membeli produk tersebut dengan status pesanan `'selesai'` yang berhak mengulas.
    2. Satu pelanggan hanya dapat memberikan **1 ulasan per item pesanan** (mencegah ulasan ganda/spam).
    3. Input wajib: Bintang rating (1–5) dan komentar pengalaman bahan/ukuran (minimal 5 karakter).

## 5. Aktor & Hak Akses
- **Pelanggan:** Menulis ulasan untuk item pada pesanan yang telah selesai diterima di `/dashboard/ulasan`.
- **Tamu & Pelanggan:** Melihat daftar ulasan dan rata-rata bintang di halaman detail produk `/detail/(:id)`.
- **Admin:** Memantau ulasan dan dapat menghapus ulasan yang mengandung unsur spam atau kata tidak pantas di `/admin/ulasan`.
- **Filter:** Penulisan ulasan: `auth:user`.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Pelanggan yang telah menerima pakaian*, saya ingin memberikan rating bintang dan ulasan mengenai kualitas bahan kaos, agar pembeli lain mendapat gambaran yang jelas.
  - *Sebagai Calon Pembeli*, saya ingin melihat ulasan dan rating dari pembeli sebelumnya di halaman detail produk sebelum saya membeli.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pelanggan membuka `/dashboard/ulasan`, When dimuat, Then sistem hanya menampilkan daftar produk dari pesanan milik pelanggan tersebut yang berstatus `'selesai'` dan belum pernah diulas.
  - **AC-02:** Given form ulasan diisi rating (misal 5 bintang) dan teks ulasan, When tombol "Kirim Ulasan" ditekan, Then data tersimpan ke tabel `ulasan`, item berpindah dari daftar tunggu ulasan, dan tampil notifikasi: *"Terima kasih! Ulasan Anda telah berhasil dikirim"*.
  - **AC-03:** Given pelanggan mencoba mengirim ulasan tanpa memilih bintang, When disubmit, Then form menolak dan memunculkan peringatan: *"Silakan pilih bintang terlebih dahulu"*.
  - **AC-04:** Given halaman detail produk dibuka (`/detail/(:id)`), When di-scroll ke bagian bawah, Then tampil seksi "ULASAN PELANGGAN" yang memuat: nilai rating rata-rata (misal `4.8 / 5.0`), total jumlah ulasan, dan daftar komentar pembeli dengan nama terpotong (misal `Fajar P.`), tanggal, bintang, dan teks ulasan.
  - **AC-05:** Given produk belum memiliki ulasan sama sekali, When halaman detail dibuka, Then tampil keterangan: *"Belum ada ulasan untuk produk ini. Jadilah yang pertama memberikan ulasan!"*.

## 7. Aturan Bisnis
- Rating hanya menerima bilangan bulat antara 1 sampai 5.
- Ulasan tidak boleh disubmit oleh akun yang pesanannya belum berstatus `'selesai'`.
- Ulasan yang sudah disubmit bersifat final dan tidak dapat diduplikasi pada pesanan yang sama.

## 8. Perubahan Data
- **Tabel Baru `ulasan`:**
  ```sql
  CREATE TABLE IF NOT EXISTS `ulasan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `pesanan_id` INT(11) NOT NULL,
    `produk_id` INT(11) NOT NULL,
    `user_id` INT(11) NOT NULL,
    `rating` TINYINT(1) NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
    `komentar` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_ulasan_pesanan` (`pesanan_id`),
    INDEX `idx_ulasan_produk` (`produk_id`),
    INDEX `idx_ulasan_user` (`user_id`),
    FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`produk_id`) REFERENCES `produk`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
  ```

## 9. Rancangan Teknis
- **Model Baru:**
  - `App\Models\UlasanModel` (`table = 'ulasan'`, `$allowedFields = ['pesanan_id', 'produk_id', 'user_id', 'rating', 'komentar', 'created_at']`).
  - Helper query: `getUlasanByProduk($produkId)` dan `getRatingSummary($produkId)`.
- **Rute:**
  - `GET /dashboard/ulasan` -> `Website\DashboardController::ulasan`
  - `POST /dashboard/simpan_ulasan` -> `Website\DashboardController::simpan_ulasan`
  - `GET /admin/ulasan` -> `Admin\UlasanController::index` (Moderasi ulasan)
  - `GET /admin/ulasan/getData` -> `Admin\UlasanController::getData`
  - `POST /admin/ulasan/delete` -> `Admin\UlasanController::delete`

## 10. Rancangan Antarmuka
- **Halaman Penulisan Ulasan ([app/Views/website/ulasan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/ulasan.php)):**
  - Kartu daftar barang pesanan 'selesai' monokrom Street Culture.
  - Modal Penilaian: Header judul produk, 5 ikon bintang interaktif (berubah warna emas `#F59E0B` saat diklik/hover), textarea komentar minimalis, dan tombol persegi hitam `[ KIRIM ULASAN ]`.
- **Seksi Ulasan di Halaman Detail Produk ([app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php)):**
  - Blok Skor Rating: Angka besar (contoh `5.0`), 5 bintang emas, dan jumlah ulasan (*"Berdasarkan 1 ulasan"*).
  - Daftar Testimoni: Kartu komentar monokrom dengan inisial avatar, nama pembeli termasking (contoh `Zidan S.`), badge `VERIFIED BUYER`, tanggal, bintang, dan teks ulasan.
  - Empty state ramah pembeli jika belum ada ulasan.

## 11. Keamanan & Validasi
- Validasi kepemilikan pesanan: Sistem memverifikasi bahwa `pesanan.id` adalah milik `session('user_id')` dan berstatus `'selesai'`.
- Sanitasi teks komentar menggunakan `strip_tags()` dan `esc()` untuk mencegah serangan XSS.
- Proteksi CSRF aktif di form submit modal ulasan.

## 12. Tugas Implementasi
- [x] **T11-01:** Eksekusi skrip migrasi SQL tabel `ulasan`.
- [x] **T11-02:** Buat model `App\Models\UlasanModel`.
- [x] **T11-03:** Daftarkan rute POST `/dashboard/simpan_ulasan` pada [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php).
- [x] **T11-04:** Perbarui query `DashboardController::ulasan()` [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) agar hanya memfilter produk dari pesanan berstatus `'selesai'` yang belum pernah diulas.
- [x] **T11-05:** Perbaiki `DashboardController::simpan_ulasan()` agar menyimpan ke model `UlasanModel` lengkap dengan `pesanan_id`, `produk_id`, dan `user_id`.
- [x] **T11-06:** Rancang seksi tampilan ulasan publik di [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php).

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Status |
|---|---|---|---|---|:---:|
| **TC-REV-01** | Kirim ulasan valid dari order selesai | Order berstatus 'selesai' | Rating: 5 bintang, Komentar: "Bahan sangat tebal dan sablon rapi." | Ulasan tersimpan di DB, pesan sukses muncul, produk hilang dari daftar tunggu ulasan. | PASS |
| **TC-REV-02** | Kirim ulasan tanpa memilih rating | Di modal ulasan | Rating kosong, komentar terisi | Sistem menolak submit, alert: "Silakan pilih bintang terlebih dahulu." | PASS |
| **TC-REV-03** | Pembeli order pending mencoba mengulas | Order berstatus 'pending' | Buka `/dashboard/ulasan` | Produk tersebut tidak tampil di daftar yang bisa diulas. | PASS |
| **TC-REV-04** | Tampilan ulasan di halaman produk | Produk memiliki ulasan | Buka `/detail/{id}` produk terkait | Tampil skor rata-rata bintang dan komentar ulasan pembeli terverifikasi. | PASS |
| **TC-REV-05** | Tampilan produk tanpa ulasan | Produk baru dibuat | Buka `/detail/{id}` | Tampil pesan "Belum ada ulasan untuk produk ini." | PASS |

## 14. Definition of Done
- [x] Tabel `ulasan` aktif di database `street_culture_test`.
- [x] Rute POST simpan ulasan terdaftar dan berfungsi tanpa error.
- [x] Validasi hanya mengizinkan pembeli dari pesanan berstatus 'selesai'.
- [x] Seksi ulasan pembeli terverifikasi tayang di halaman detail produk.
- [x] Panel admin moderasi ulasan (`/admin/ulasan`) aktif untuk memfilter spam/konten tidak pantas.
