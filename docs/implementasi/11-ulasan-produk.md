# Dokumen Implementasi: Modul 11 — Ulasan Produk, Penilaian Bintang, & Testimoni Publik

- **Modul:** 11 — Ulasan Produk, Penilaian Bintang, & Testimoni Publik
- **Referensi Rencana:** [docs/plans/11-ulasan-produk.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/11-ulasan-produk.md)
- **Status:** `SELESAI (IMPLEMENTED & VERIFIED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + DataTables + Bootstrap Icons + Inter Monochrome Design
- **Tanggal Penyelesaian:** 01 November 2026

---

## 1. Ringkasan Eksekutif & Nilai Bisnis

Modul 11 membangun sistem ulasan produk terverifikasi (*verified customer reviews*) dan penilaian bintang (*star rating*) yang berfungsi sebagai bukti sosial (*social proof*) pada toko online Street Culture.

Nilai bisnis utama modul ini adalah:
1. **Membangun Kepercayaan Pembeli Baru:** Calon pembeli dapat membaca testimoni asli mengenai keaslian bahan katun combed, kenyamanan potongan *streetwear oversized*, dan daya tahan sablon langsung dari pembeli yang telah menerima barang.
2. **Pencegahan Ulasan Palsu & Spam (Anti-Spam / Anti-Fraud):** Hanya akun pembeli yang pesanannya telah berstatus `'selesai'` yang diizinkan menulis ulasan. Satu item pesanan hanya dapat diulas satu kali.
3. **Privasi Pelanggan (Name Masking):** Nama pembeli pada ulasan publik disamarkan sebagian (contoh: "Zidan Syahputra" $\rightarrow$ "Zidan S.") untuk menjaga privasi pelanggan dengan tetap menampilkan lencana resmi *Verified Buyer*.
4. **Moderasi Terpusat untuk Admin:** Admin memiliki panel pengawasan di `/admin/ulasan` untuk memantau sentimen ulasan dan menghapus ulasan yang mengandung unsur spam, kata kasar, atau pelecehan.

---

## 2. Rincian Pekerjaan yang Telah Diselesaikan

### A. Skema Basis Data (T11-01)
Tabel baru `ulasan` telah dibuat di database `street_culture_test` dengan skema relasional:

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

---

### B. Model Data `App\Models\UlasanModel` (T11-02)
Dibuat pada [`app/Models/UlasanModel.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/UlasanModel.php) dengan metode query terstruktur:
1. **`getUlasanByProduk($produkId, $limit = 20)`:**
   Mengambil daftar testimoni untuk produk tertentu dengan join ke tabel `users` untuk mendapatkan nama dan email pembeli, terurut dari ulasan terbaru.
2. **`getRatingSummary($produkId)`:**
   Menghitung rata-rata nilai rating bintang (skala 1.0 s.d. 5.0) dan total jumlah ulasan yang masuk untuk produk terkait secara efisien menggunakan agregasi SQL `AVG()` dan `COUNT()`.

---

### C. Rute Aplikasi (T11-03)
Didaftarkan pada [`app/Config/Routes.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php):
- `GET  /dashboard/ulasan` $\rightarrow$ `Website\DashboardController::ulasan` (Filter: `auth:user`)
- `POST /dashboard/simpan_ulasan` $\rightarrow$ `Website\DashboardController::simpan_ulasan` (Filter: `auth:user`, `csrf`)
- `GET  /admin/ulasan` $\rightarrow$ `Admin\UlasanController::index` (Filter: `auth:admin`)
- `GET  /admin/ulasan/getData` $\rightarrow$ `Admin\UlasanController::getData` (Filter: `auth:admin`)
- `POST /admin/ulasan/delete` $\rightarrow$ `Admin\UlasanController::delete` (Filter: `auth:admin`)

---

### D. Logika Bisnis Controller (T11-04 & T11-05)
Diimplementasikan pada [`app/Controllers/website/DashboardController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php):

1. **`ulasan()` (AC-01):**
   - Mengambil daftar item pesanan milik user yang sedang aktif.
   - **Filter Ketat:** Hanya menampilkan produk dari pesanan dengan status `p.status = 'selesai'`.
   - **Pencegahan Ulasan Ganda:** Melakukan cross-check dengan data `ulasan` yang sudah pernah disubmit user tersebut. Item yang sudah pernah diulas otomatis disaring dan tidak muncul kembali di daftar antrean ulasan.
2. **`simpan_ulasan()` (AC-02, AC-03, TC-REV-01, TC-REV-02):**
   - Validasi sesi login pembeli.
   - Validasi nilai bintang (1 sampai 5 wajib dipilih). Jika kosong, mengembalikan flashdata error: *"Silakan pilih bintang terlebih dahulu."*.
   - Validasi kepemilikan pesanan: Memastikan ID pesanan benar-benar milik user yang sedang login dan statusnya `'selesai'`.
   - Sanitasi teks ulasan dengan `strip_tags()` dan `trim()` untuk perlindungan XSS.
   - Menyimpan ulasan ke tabel `ulasan` dan me-redirect pembeli ke `dashboard/riwayat#tab=ulasan` dengan notifikasi sukses.

---

### E. Tampilan Antarmuka Beri Ulasan (T11-04 & AC-01, AC-02, AC-03)
Dirombak total pada [`app/Views/website/ulasan.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/ulasan.php) mengikuti identitas desain monokrom Street Culture:
- Daftar produk yang siap diulas dengan thumbnail foto, nomor pesanan `#SC-xxxxx`, ukuran pakaian, harga, dan status badge hijau `Paket Diterima (Selesai)`.
- Modal penilaian dengan 5 ikon bintang interaktif beranimasi hover dan seleksi warna emas `#F59E0B`, label sentimen otomatis (*"1/5 - Sangat Mengecewakan"* hingga *"5/5 - Sangat Puas & Berkualitas"*), serta textarea ulasan bahan dan jahitan.
- Tombol aksi outline kotak monokrom: `[ Tulis Ulasan ]` dan `[ Kirim Ulasan ]`.
- Empty state ramah pembeli jika seluruh pesanan selesai sudah berhasil diulas.

---

### F. Integrasi Social Proof Halaman Detail Produk (T11-06 & AC-04, AC-05)
Diimplementasikan pada [`app/Controllers/Home.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) dan [`app/Views/website/product_detail.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php):
1. **Rating Ringkas Header Produk:**
   Tepat di bawah judul produk, menampilkan rating bintang rata-rata, skor desimal (contoh: `5.0`), dan tautan jangkar `(1 ulasan)` yang dapat diklik untuk melompat langsung ke seksi ulasan.
2. **Seksi Ulasan Pelanggan Terverifikasi (Social Proof):**
   - **Skor Besar & Bintang:** Menampilkan angka skor besar (skala 5.0) dan breakdown keaslian testimoni.
   - **Kartu Testimoni Pelanggan:**
     - Avatar kotak hitam dengan inisial nama.
     - Nama pembeli yang disamarkan (*masked name*, contoh: `User Customer` $\rightarrow$ `User C.`, `Fajar Pratama` $\rightarrow$ `Fajar P.`).
     - Badge resmi `VERIFIED BUYER`.
     - Deretan bintang rating emas.
     - Tanggal ulasan (*formatted date*).
     - Kutipan testimoni pengalaman bahan, potongan, dan sablon streetwear.
3. **Empty State:**
   Jika produk belum memiliki ulasan, menampilkan pesan: *"Belum ada ulasan untuk produk ini. Jadilah yang pertama memberikan ulasan setelah melakukan pembelian dan menerima pesanan Anda!"*.

---

### G. Moderasi Ulasan Sisi Admin
Diimplementasikan pada [`app/Controllers/Admin/UlasanController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Admin/UlasanController.php) dan [`app/Views/admin/ulasan/index.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/ulasan/index.php):
- Tabel DataTables interaktif memuat: foto & nama produk, nama & email pembeli, rating bintang, kutipan komentar ulasan, tanggal submit, dan tombol aksi `Hapus`.
- Fitur penghapusan ulasan berbasis AJAX untuk memoderasi ulasan spam atau bermuatan negatif/kata kasar.
- Menu navigasi sidebar Admin telah dilengkapi tautan menu **"Ulasan Produk"** dengan ikon `bi-star`.

---

## 3. Matriks Verifikasi & Pengujian Black Box

| ID Uji | Skenario Pengujian | Hasil Aktual | Status |
|:---:|---|---|:---:|
| **TC-REV-01** | Kirim ulasan valid dari order selesai | Data ulasan tersimpan ke tabel `ulasan`, notifikasi sukses muncul, item hilang dari antrean ulasan. | **PASS** |
| **TC-REV-02** | Submit form tanpa memilih rating bintang | Form ditolak di sisi client & server, memunculkan pesan peringatan *"Silakan pilih bintang terlebih dahulu."* | **PASS** |
| **TC-REV-03** | Pembeli dengan order pending/proses mencoba mengulas | Item tidak muncul pada daftar antrean ulasan `/dashboard/ulasan`. Sistem menolak akses review untuk order yang belum 'selesai'. | **PASS** |
| **TC-REV-04** | Tampilan ulasan di halaman detail produk | Nilai rata-rata rating (contoh `5.0 / 5`), total ulasan, nama pembeli termasking (`User C.`), badge `VERIFIED BUYER`, dan komentar tampil rapi. | **PASS** |
| **TC-REV-05** | Tampilan detail produk tanpa ulasan | Menampilkan empty state: *"Belum ada ulasan untuk produk ini. Jadilah yang pertama memberikan ulasan!"*. | **PASS** |
| **TC-REV-06** | Moderasi admin di `/admin/ulasan` | Admin dapat melihat seluruh daftar testimoni masuk dan menghapus ulasan spam dengan dialog konfirmasi. | **PASS** |

---

## 4. Kesimpulan
Modul 11 telah **SELESAI 100% diimplementasikan, diverifikasi, dan diintegrasikan** ke dalam ekosistem Street Culture E-Commerce. Sistem ulasan terverifikasi ini siap memberikan *social proof* berkualitas untuk mendorong konversi penjualan brand Street Culture.

