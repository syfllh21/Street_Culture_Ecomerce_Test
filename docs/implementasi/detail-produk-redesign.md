# Dokumen Implementasi: Refactoring & Redesign Halaman Detail Produk

- **Fitur:** Refactoring & Redesign UI Detail Produk (Clean Monochrome Minimalist)
- **Modul Terkait:** Modul 01 (Fondasi UI), Modul 03 (Detail Produk), Modul 05 (Diskon), Modul 06 (Keranjang/Checkout), Modul 07 (Cross-Selling & Bundling)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + Bootstrap 5.3 + Custom CSS (`detail.css`) + Vanilla JS
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Perubahan UI & Arsitektur

Refactoring ini merombak antarmuka halaman detail produk (`/detail/{id}`) dari struktur visual lama menjadi gaya **clean, monokrom minimalis** yang selaras dengan panduan estetika Street Culture:

### A. Breadcrumbs & Header
- **Sebelum:** Teks kapital panjang tebal dengan banyak hierarki (`BERANDA / KATALOG / TSHIRT / T-SHIRT STREET CULTURE`).
- **Sesudah:** Format ringkas dan rapi `Home / T-shirt / [Nama Produk]` menggunakan warna abu-abu netral (`#6B7280`) dengan tautan interaktif dan teks judul produk aktif di ujungnya.

### B. Galeri Foto Produk (Kolom Kiri)
- **Sebelum:** Hanya 1 foto utama atau thumbnail horizontal tanpa penamaan slot.
- **Sesudah:**
  - 1 foto besar utama di bagian atas dengan container berlatar `#FAFAFA` dan `aspect-ratio: 1/1` yang responsif.
  - 3 thumbnail di bawahnya dengan slot tetap berlabel:
    1. **"Utama"** (Front/Hero shot)
    2. **"Tampak lain"** (Side/Alternative shot)
    3. **"Detail"** (Close-up material/graphic shot)
  - Menggunakan border abu-abu tipis (`#E5E7EB`) dan indikator border aktif tebal hitam (`.active-thumb` / `border-color: #111827`).
  - Fungsi JavaScript `switchThumbnail(src, btn)` dengan transisi kehalusan opasitas (*opacity fade*) saat foto berganti.

### C. Informasi Produk & Formulir Pembelian (Kolom Kanan)
- **Pembersihan Elemen:**
  - Menghapus badge kaku `"TERSEDIA: X PCS"`.
  - Menghapus box border `"MATERIAL / BAHAN: Heavyweight 18s 100% Cotton"` dari panel atas dan memindahkannya ke seksi khusus informasi spesifikasi produk di bagian bawah.
- **Tampilan Harga Promo & Diskon:**
  - Jika produk memiliki diskon aktif, sistem menampilkan harga promo baru berwarna merah tebal (`#DC2626`), harga asli sebelum promo yang dicoret abu-abu (`text-decoration: line-through`), serta badge persentase potongan harga (contoh: `-30%`).
  - Jika harga normal, ditampilkan nominal tunggal tebal hitam format Rupiah.
- **Dropdown Pemilihan Ukuran (Size Picker):**
  - Mengubah tombol kotak lama (S, M, L, XL) menjadi elemen Dropdown Select (`<select id="sizeSelect" name="size">`).
  - Dilengkapi label atas `"UKURAN"` (huruf kapital, font tebal kecil) dan placeholder `"Pilih ukuran"`.
  - Dilengkapi teks keterangan pembantu kecil di bawahnya: `"Opsi dan panduan ukuran."`.
  - Dilengkapi pesan validasi interaktif jika pembeli belum memilih ukuran saat menekan tombol beli.
- **Quantity Selector Counter (Input Jumlah):**
  - Terpasang berdampingan secara horizontal di sebelah kanan dropdown ukuran.
  - Dilengkapi label atas `"JUMLAH"`.
  - Kotak counter bergaris batas tipis dengan tombol minus (`-`), tampilan angka kuantitas (`input type="number"` readonly, default: 1), dan tombol plus (`+`).
  - Logika JavaScript yang membatasi minimal 1 dan maksimal sesuai sisa stok produk.
- **Tombol CTA (Call to Action) Sejajar 2 Kolom:**
  - Tombol Kiri: **`ADD TO CART`** (Background hitam solid `#111827`, teks putih, padding proporsional).
  - Tombol Kanan: **`BUY NOW`** (Outline border hitam, background putih, teks hitam).
  - Mendukung pengiriman jumlah pesanan (`qty`) baik melalui AJAX keranjang belanja maupun form checkout instan.
- **Pemisahan Deskripsi & Informasi Produk:**
  - Dipisahkan oleh garis batas horizontal tipis (`<hr class="product-detail-divider">`):
    1. **"DESKRIPSI"**: Memuat narasi ringkas produk dari database.
    2. **"INFORMASI PRODUK"**: Memuat spesifikasi material kain (`Heavyweight 18s 100% Cotton Preshrunk`), teknik grafis sablon (*Plastisol Screenprint High Density*), dan petunjuk instruksi perawatan.

### D. Bagian Rekomendasi Bundle (Statis 3 Kolom Lebar Penuh)
- **Sebelum:** Tautan accordion pemicu popup modal outfit gelap dengan slider horizontal.
- **Sesudah:** Dirombak total menjadi seksi kartu statis lebar penuh di bawah detail produk:
  - Header: **`REKOMENDASI BUNDLE`** (Uppercase, tebal).
  - Card Kontainer 3 Kolom yang elegan:
    1. **Kolom Kiri:** Foto preview kombo setelan pakaian (*aspect ratio* persegi 1:1, berlatar abu-abu muda bersih).
    2. **Kolom Tengah:** Teks pembuka *"Lengkapi outfit dengan dua item tambahan:"* diikuti daftar item bundle komplementer beserta rincian harga masing-masing (didukung harga diskon promo aktif).
    3. **Kolom Kanan:** Dibatasi divider vertikal tipis, menampilkan label **`TOTAL BUNDLE`**, nominal total harga tebal (dengan harga coret promo jika ada), catatan pembantu *"Hanya dua item tambahan. Tidak termasuk T-shirt."*, serta tombol outline tegas **`VIEW BUNDLE DETAIL`** yang mengarahkan pembeli ke konfigurasi detail bundle.

---

## 2. Berkas yang Diperbarui

| No | File | Jenis Perubahan | Deskripsi Perubahan |
|---|---|---|---|
| 1 | [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) | Refactoring Total | Merombak struktur HTML view produk, breadcrumb ringkas, 3 thumbnail foto, dropdown ukuran, quantity counter, CTA 2 kolom sejajar, seksi deskripsi/informasi produk terpisah, dan kartu rekomendasi bundle statis 3 kolom. |
| 2 | [public/assets/css/detail.css](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/detail.css) | Refactoring Total | Menuliskan design token dan stylesheet monokrom minimalis bersih untuk galeri foto, counter kuantitas, tombol CTA, kartu bundle 3 kolom, dan pembatas divider. |
| 3 | [app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) | Pembaruan Logika | Menambahkan dukungan pembacaan parameter kuantitas (`qty`) pada method `addToCart()` dan `checkout()` sehingga pembelian jumlah > 1 terekam akurat. |
| 4 | [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) | Pembaruan Logika | Mengubah pengurutan rekomendasi seksi *COMPLETE YOUR LOOK* menjadi acak dinamis (`orderBy('RAND()')`) sehingga item yang tampil selalu bervariasi setiap refresh. |
| 5 | [docs/implementasi/detail-produk-redesign.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/detail-produk-redesign.md) | File Baru | Dokumentasi teknis komprehensif terkait refactoring UI halaman detail produk. |

---

## 3. Logika JavaScript yang Ditambahkan

1. **`switchThumbnail(src, btn)`:**
   - Mengambil elemen `#activeProductImg`.
   - Memicu efek kehalusan opasitas (transisi 0.2 detik).
   - Memperbarui atribut `src` foto utama.
   - Menghapus kelas `.active-thumb` dari semua thumbnail dan menetapkannya ke tombol thumbnail yang diklik.

2. **Counter Quantity JS:**
   - Event listener pada tombol `#btnMinus` dan `#btnPlus`.
   - Mengontrol nilai `#qtyInput` dengan batas bawah minimal 1 dan batas atas maksimal ketersediaan stok fisik produk.

3. **`handleTransaction(type)`:**
   - Memvalidasi elemen dropdown `#sizeSelect`. Jika kosong, menampilkan peringatan merah `#sizeValidationAlert` dan dialog.
   - Membaca kuantitas dari `#qtyInput`.
   - Menjalankan request AJAX `addToCart` atau form submit `checkout` dengan menyertakan `product_id`, `size`, dan `qty`.
