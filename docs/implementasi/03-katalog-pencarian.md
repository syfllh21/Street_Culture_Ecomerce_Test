# Dokumen Implementasi: Modul 03 — Katalog Produk & Mesin Pencarian

- **Modul:** 03 — Katalog Produk & Mesin Pencarian
- **Referensi Rencana:** [docs/plans/03-katalog-pencarian.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/03-katalog-pencarian.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + Bootstrap 5 + Vanilla CSS Variables
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 03 menyatukan seluruh etalase produk, pencarian cerdas berbasis kata kunci, navigasi kategori, dan halaman detail produk lengkap sesuai spesifikasi skripsi dan wireframe `street-culture-ui`:

1. **Penyelarasan Beranda Sesuai Wireframe Skripsi (T03-01):**
   - **Hero Section:** Dilengkapi teks utama besar kapital *"WELCOME TO STREET CULTURE"*, sub-heading *"SUBANG LOCAL PRIDE"*, dan tombol Call-to-Action utama outline persegi *"SHOP NOW"* yang mengarah langsung ke `/catalog`.
   - **Philosophy Narrative:** Menampilkan pengenalan fitur rekomendasi Cross-Selling streetwear dengan tipografi yang rapi dan terpusat.
   - **CHOOSE YOUR ITEM (3 Kolom):** Grid 3 kategori utama (*T-SHIRT*, *PANTS*, *ACCESSORIES*) dengan kartu berbingkai persegi dan hover effect dinamis.
   - **Editorial Manifesto Section (3 Kotak):** Tiga blok editorial khas streetwear dengan latar selang-seling `#E5E5E5` dan `#DEDEDE`:
     1. *"DON'T FORGET THE STREET"*
     2. *"STAY IN YOUR CULTURE"*
     3. *"SUBANG STREETWEAR"*

2. **Pembangunan Halaman Katalog Terpadu (T03-02):**
   - Membuat view baru [app/Views/website/catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php) sebagai satu-satunya etalase terpadu, menggantikan duplikasi view `tshirt.php`, `pants.php`, dan `accessories.php`.
   - Menyediakan filter tab kategori dinamis: `ALL PRODUCTS`, `T-SHIRT`, `PANTS`, `ACCESSORIES`.
   - Kolom pencarian brutalist monokrom dengan tombol submit kotak hitam dan icon pencarian.

3. **Pesan Baku Pencarian Kosong (T03-03 / AC-03):**
   - Menjamin bila kata kunci pencarian tidak ditemukan, sistem menampilkan pesan persis sesuai spesifikasi laporan skripsi: **"Produk tidak ditemukan"** dengan ikon pencarian minimalis dan tombol outline *"LIHAT SEMUA PRODUK"* untuk me-reset filter.

4. **Pengayaan Logika Controller Detail Produk (T03-04):**
   - Memperbarui [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php):
     - `catalog()`: Mendukung filter ganda (kata kunci `search` + kategori `category`) dengan query builder CI4 aman dari SQL Injection.
     - `category($slug)`: Menampilkan produk sesuai kategori URL dan melempar `PageNotFoundException` (HTTP 404) jika kategori tidak sah.
     - `detail($id)`: Membaca spesifikasi `bahan` (material kain), ketersediaan `stok`, kategori, dan mengumpulkan seluruh galeri foto produk (`gambar`, `gambar2` s.d. `gambar5`). Melempar HTTP 404 jika ID produk tidak ditemukan di basis data.

5. **Antarmuka Detail Produk Brutalist Monokrom (T03-05):**
   - Mengubah [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php):
     - Galeri gambar utama interaktif dengan thumbnail switcher tanpa reload.
     - Penunjuk spesifikasi material/bahan: *"MATERIAL / BAHAN: Heavy Weight 18s Indonesia"* dalam kotak tegas.
     - Badge ketersediaan stok: *"TERSEDIA: X PCS"* atau *"STOK HABIS"*.
     - Pilihan ukuran S, M, L, XL berwujud tombol kotak persegi tegas (`border-radius: 0px !important`).
     - Validasi pemilihan ukuran: Jika pengguna menekan tombol sebelum memilih ukuran, sistem memunculkan pesan baku: **"Silakan pilih ukuran terlebih dahulu"**.
     - Tombol aksi tegas: `BUY NOW` (solid hitam) dan `TAMBAH KE KERANJANG` (outline). Jika stok habis, kedua tombol otomatis `disabled`.

6. **Akses Publik Bebas Hambatan (T03-06):**
   - Tamu/pengunjung tanpa login dapat bebas menjelajah beranda, katalog seluruh produk, kategori, dan detail barang.
   - Tindakan pembelian diarahkan ke login secara aman bila belum terautentikasi.

---

## 2. Berkas yang Diubah (File Changes)

| No | Path Berkas | Jenis Perubahan | Deskripsi Perubahan |
|:---:|---|:---:|---|
| 1 | [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) | **MODIFIKASI** | Refactor `catalog()`, `category()`, dan `detail()` untuk mendukung view terpadu, ekstraksi material, stok, dan gambar galeri. |
| 2 | [app/Views/website/catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php) | **BARU** | View katalog terpadu dengan pencarian brutalist, filter tab kategori, dan empty state *"Produk tidak ditemukan"*. |
| 3 | [app/Views/website/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php) | **MODIFIKASI** | Hero *"WELCOME TO STREET CULTURE"*, tombol *"SHOP NOW"*, grid 3 kategori, dan 3 editorial boxes. |
| 4 | [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) | **MODIFIKASI** | Galeri foto, kotak spesifikasi bahan, badge ketersediaan stok, tombol ukuran kotak, dan pesan validasi *"Silakan pilih ukuran terlebih dahulu"*. |

---

## 3. Hasil Pengujian Black Box

| ID Pengujian | Skenario Uji | Target Verifikasi | Hasil yang Diharapkan | Status Hasil |
|:---:|---|---|---|:---:|
| **TC-CAT-01** | Buka katalog tanpa login | `GET /catalog` | Katalog tampil bebas tanpa redirect ke login, daftar produk terurut rapi. | **LULUS (PASSED)** |
| **TC-CAT-02** | Pencarian kata kunci valid | `GET /catalog?search=Homies` | Tampil produk kaos "Homies" dengan format harga rupiah yang tepat. | **LULUS (PASSED)** |
| **TC-CAT-03** | Pencarian kata kunci nihil | `GET /catalog?search=Jaket+Parka` | Tampil pesan baku tepat: *"Produk tidak ditemukan"* dengan tombol reset. | **LULUS (PASSED)** |
| **TC-CAT-04** | Akses detail produk valid | `GET /detail/39` | Tampil judul "Homies", harga Rp 130.000, stok 10 pcs, bahan "Heavy Weight 18s Indonesia", dan opsi ukuran kotak. | **LULUS (PASSED)** |
| **TC-CAT-05** | Akses detail ID fiktif | `GET /detail/9999` | Melempar HTTP 404 Not Found secara aman. | **LULUS (PASSED)** |
| **TC-CAT-06** | Ukuran belum dipilih | Klik BUY NOW tanpa pilih ukuran | Muncul peringatan baku: *"Silakan pilih ukuran terlebih dahulu"*. | **LULUS (PASSED)** |

---

## 4. Status Penyelesaian Rencana Kerja (Checklist T03)

- [x] **T03-01:** Perbarui beranda `app/Views/website/index.php` sesuai wireframe skripsi: Hero abu-abu "WELCOME TO" + tombol "SHOP NOW" dan seksi editorial 3 kotak.
- [x] **T03-02:** Buat berkas view katalog terpadu `app/Views/website/catalog.php` menggantikan view tshirt yang diulang.
- [x] **T03-03:** Pastikan pesan saat hasil pencarian nihil berbunyi tepat: *"Produk tidak ditemukan"* di `app/Views/website/catalog.php`.
- [x] **T03-04:** Sempurnakan `Home::detail()` untuk membaca kolom `bahan` dan status ketersediaan stok dari basis data.
- [x] **T03-05:** Perbaiki tampilan detail produk `app/Views/website/product_detail.php` agar tombol ukuran berformat kotak tanpa radius dan responsif di mobile.
- [x] **T03-06:** Validasi bahwa pengguna yang belum login tetap dapat melihat katalog dan detail tanpa halangan redirect login.
