# Dokumen Implementasi: Modul 05 — Manajemen & Penerapan Diskon Produk

- **Modul:** 05 — Manajemen & Penerapan Diskon Produk
- **Referensi Rencana:** [docs/plans/05-diskon.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/05-diskon.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + DataTables AJAX + Bootstrap 5 (Brutalist Monochrome)
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 05 mengimplementasikan engine diskon promosi tingkat produk (*Product-Level Discount*) untuk brand streetwear Street Culture. Fitur ini memungkinkan Administrator mengelola promosi harga coret dengan potongan persentase (%) atau nominal rupiah (Rp) pada produk-produk terpilih dalam rentang tanggal tertentu, serta menampilkan harga diskon secara transparan dari etalase hingga proses checkout:

1. **Skema Basis Data Diskon (`diskon` & `diskon_produk`) (T05-01):**
   - Membuat tabel master `diskon`:
     - `id`: Primary key AUTO_INCREMENT.
     - `nama_promo`: Nama program promosi (VARCHAR 100).
     - `tipe_diskon`: Tipe pemotongan harga `ENUM('persen', 'nominal')`.
     - `nilai_diskon`: Angka persentase (1-100) atau nominal rupiah potongan harga.
     - `tanggal_mulai` & `tanggal_selesai`: Periode aktif promosi (DATE).
     - `is_active`: Sakelar status aktif/nonaktif promo (TINYINT 1).
     - `created_at`: Timestamp pembuatan program.
   - Membuat tabel relasi pivot `diskon_produk`:
     - `id`: Primary key AUTO_INCREMENT.
     - `diskon_id`: Foreign key merujuk ke tabel `diskon(id)` dengan `ON DELETE CASCADE ON UPDATE CASCADE`.
     - `produk_id`: Foreign key merujuk ke tabel `produk(id)` dengan `ON DELETE CASCADE ON UPDATE CASCADE`.

2. **Model Diskon [App\Models\DiskonModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/DiskonModel.php) (T05-02):**
   - Mendaftarkan `$allowedFields` lengkap: `['nama_promo', 'tipe_diskon', 'nilai_diskon', 'tanggal_mulai', 'tanggal_selesai', 'is_active']`.
   - Mengatur `$DBGroup = 'default'` secara eksplisit agar koneksi MySQL terjamin.
   - Menyediakan method `getProdukByDiskonId($diskonId)` untuk mengambil daftar ID produk yang terhubung ke diskon.
   - Menyediakan method `syncProduk($diskonId, array $produkIds)` berbasis transaksi database untuk mengelola relasi produk secara aman.

3. **Engine Kalkulasi Diskon di [App\Models\ProdukModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php) (T05-05):**
   - Menambahkan method `getHargaFinal($produkId, $hargaAsli)`:
     - Memeriksa program diskon aktif di mana tanggal hari ini (`today`) berada di antara `tanggal_mulai` dan `tanggal_selesai`, serta flag `is_active = 1`.
     - Jika diskon aktif ditemukan:
       - **Tipe Persen:** Menghitung potongan `round($hargaAsli * ($nilai / 100))`, menghasilkan badge `SALE {nilai}%`.
       - **Tipe Nominal:** Menghitung potongan sebesar `nilai`, menghasilkan badge `HEMAT Rp {nilai}`.
       - Menerapkan batas aman harga akhir minimal Rp 1.000 (`max(1000, $hargaAsli - $potongan)`).
       - Mengembalikan array terstruktur: `is_diskon`, `nama_promo`, `tipe`, `nilai`, `potongan`, `harga_asli`, `harga_final`, dan `badge_text`.
     - Jika tidak ada diskon aktif: mengembalikan `is_diskon = false`, `harga_final = (int)$hargaAsli`, `potongan = 0`.

4. **Controller Administrator [App\Controllers\Admin\DiskonController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/DiskonController.php) (T05-03):**
   - Dilindungi proteksi otentikasi role Administrator.
   - **`index()`:** Menyiapkan daftar seluruh produk untuk pilihan modal form dan memuat view manajemen diskon.
   - **`getData()`:** API DataTables AJAX yang menyajikan tabel diskon: nomor urut, nama promo, badge tipe/nilai, tanggal periode, status keaktifan (dengan pill aktif hijau atau abu-abu jika expired/nonaktif), daftar badge produk target, serta tombol Aksi (Toggle Status dan Hapus).
   - **`store()`:** Validasi form input:
     - `nama_promo`: wajib, 3-100 karakter.
     - `tipe_diskon`: wajib `in_list[persen,nominal]`.
     - `nilai_diskon`: wajib numerik, persentase dibatasi 1-100, nominal minimal 1.000.
     - `tanggal_mulai` & `tanggal_selesai`: valid format tanggal dan tanggal selesai tidak boleh lebih awal dari tanggal mulai.
     - `produk_ids`: minimal memilih 1 produk target.
   - **`toggle($id)`:** Membalikkan status `is_active` (aktif <-> nonaktif) secara instan tanpa reload halaman.
   - **`delete($id)`:** Menghapus program diskon dengan pembersihan relasi pivot otomatis via foreign key CASCADE.

5. **Antarmuka Admin Diskon [app/Views/admin/diskon/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/diskon/index.php):**
   - Visual brutalist monokrom khas Street Culture: sudut kotak tajam (`rounded-0`), border tegas (`#000`), kontras monokrom tinggi, font Inter.
   - DataTables AJAX interaktif dengan pencarian dan filter status.
   - Modal Tambah Diskon dengan input nama promo, pilihan radio button tipe (% atau Rp), input rentang tanggal kalender, dan daftar checklist produk target dilengkapi tombol "Pilih Semua" dan "Batalkan Pilihan".
   - Tautan navigasi menu "Diskon Promo" terpasang di sidebar layout admin [app/Views/admin/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/layouts/main.php).

6. **Integrasi Etalase Publik & Alur Pembelian (T05-05 & T05-06):**
   - **Katalog ([app/Views/website/catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php)):**
     - Kartu produk berdiskon menampilkan badge label monokrom di pojok kiri atas (misal: `SALE 20%` atau `HEMAT Rp 25.000`).
     - Menampilkan harga asli dicoret (`text-decoration-line-through`) berdampingan dengan harga akhir promo berwarna merah tebal.
   - **Detail Produk ([app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php)):**
     - Area harga menampilkan harga coret, harga akhir diskon berukuran 24px, dan badge nama promo / diskon.
   - **Keranjang Belanja ([app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php)):**
     - Menampilkan harga asli dicoret, harga promo aktif, dan badge promo pada baris item keranjang.
   - **Checkout ([app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php)):**
     - Ringkasan pesanan menghitung subtotal dan total pembayaran berdasarkan harga setelah diskon.
   - **Controller Keranjang & Checkout ([app/Controllers/Website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Website/DashboardController.php)):**
     - `addToCart()`: Menyimpan item ke session keranjang dengan `price = $diskon['harga_final']`, `original_price = $product['harga']`, dan badge diskon.
     - `checkout()`: Menghitung total transaksi langsung maupun keranjang berbasis `harga_final`.
     - `proses_pesanan()`: Menyimpan snapshot harga final ke kolom `pesanan_detail.harga`, menjamin histori transaksi akurat dan tidak berubah meski diskon kelak dihapus atau berganti.

---

## 2. Berkas-Berkas yang Diubah & Dibuat

| Berkas | Aksi | Peran Utama |
|---|:---:|---|
| [app/Models/DiskonModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/DiskonModel.php) | Baru | Model basis data tabel `diskon` dan sinkronisasi pivot `diskon_produk`. |
| [app/Controllers/admin/DiskonController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/DiskonController.php) | Baru | Controller CRUD program diskon, validasi tanggal & nilai, toggle status, dan feed AJAX DataTables. |
| [app/Views/admin/diskon/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/diskon/index.php) | Baru | Tampilan antarmuka manajemen diskon admin (tabel DataTables, modal form brutalist monokrom). |
| [app/Models/ProdukModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php) | Modifikasi | Penambahan helper `getHargaFinal($produkId, $hargaAsli)` dengan kalkulasi otomatis masa aktif promo. |
| [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) | Modifikasi | Panggilan `getHargaFinal()` pada produk katalog, produk detail, dan rekomendasi terkait. |
| [app/Views/website/catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php) | Modifikasi | Render badge diskon di sudut kartu dan harga coret. |
| [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) | Modifikasi | Render harga coret, harga akhir diskon, dan badge promo di halaman detail produk. |
| [app/Controllers/Website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Website/DashboardController.php) | Modifikasi | Integrasi `getHargaFinal()` ke session cart dan transaksi checkout langsung. |
| [app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php) | Modifikasi | Render harga coret dan badge promo di baris item keranjang belanja. |
| [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php) | Modifikasi | Render harga coret dan badge promo pada ringkasan pesanan checkout. |
| [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php) | Modifikasi | Pendaftaran rute admin `/admin/diskon`, `/admin/diskon/getData`, `/admin/diskon/store`, `/admin/diskon/toggle/(:num)`, `/admin/diskon/delete/(:num)`. |
| [app/Views/admin/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/layouts/main.php) | Modifikasi | Penambahan menu navigasi sidebar "Diskon Promo". |
| [docs/plans/05-diskon.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/05-diskon.md) | Modifikasi | Pembaruan status seluruh checklist tugas implementasi dan kriteria selesai. |
| [docs/plans/00-INDEX.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/00-INDEX.md) | Modifikasi | Pembaruan status Modul 05 menjadi `SELESAI`. |

---

## 3. Hasil Pengujian Black Box

Pengujian otomatis dilakukan melalui pengujian fungsional engine dan alur basis data:

| ID Pengujian | Skenario Uji | Input Data | Hasil yang Diharapkan | Status |
|:---:|---|---|---|:---:|
| **TC-DISC-01** | Tambah diskon persentase aktif (20%) | Produk ID 39 (Rp 130.000), Promo aktif 3 hari ke depan, 20% | Diskon aktif: harga asli Rp 130.000, potongan Rp 26.000, harga akhir Rp 104.000, badge `SALE 20%` | **PASS** |
| **TC-DISC-02** | Validasi promo kadaluwarsa (expired) | Periode promo tanggal selesai = kemarin | Sistem otomatis menonaktifkan promo: harga kembali normal Rp 130.000 tanpa potongan | **PASS** |
| **TC-DISC-03** | Diskon tipe nominal rupiah | Promo nominal Rp 25.000, produk Rp 130.000 | Diskon aktif: potongan Rp 25.000, harga akhir Rp 105.000, badge `HEMAT Rp 25.000` | **PASS** |
| **TC-DISC-04** | Toggle status diskon nonaktif manual | `is_active` diubah dari 1 menjadi 0 | Engine mengabaikan promo dan harga kembali normal Rp 130.000 | **PASS** |
| **TC-DISC-05** | Integritas Foreign Key Cascade Delete | Hapus record pada tabel `diskon` | Record terkait pada tabel relasi pivot `diskon_produk` otomatis terhapus tanpa sisa | **PASS** |
| **TC-DISC-06** | Snapshot harga pesanan | Checkout produk berdiskon | Nilai harga diskon tersimpan di `pesanan_detail.harga` dan tidak berubah jika diskon dihapus | **PASS** |
| **TC-DISC-07** | Validasi Anti-Overlap saat Simpan Promo | Input promo aktif baru dengan tanggal bersinggungan pada produk yang sama | Transaksi digagalkan (rollback) dengan pesan error: *"Gagal menyimpan promo: Produk ini sudah memiliki diskon aktif dalam periode tersebut."* | **PASS** |
| **TC-DISC-08** | Validasi Anti-Overlap saat Toggle Aktif | Switch promo nonaktif menjadi aktif pada produk yang memiliki promo aktif lain yang bertabrakan | Aktivasi diblokir, status tetap nonaktif (`is_active = 0`), mengembalikan pesan error bentrok | **PASS** |

---

## 4. Panduan Verifikasi & Cara Penggunaan

1. **Akses Dashboard Administrator:**
   - Masuk ke menu **Diskon Promo** di sidebar (`/admin/diskon`).
   - Klik tombol **+ TAMBAH PROGRAM DISKON**.
   - Masukkan Nama Promo (contoh: *"WEEKEND DROP SALE"*), pilih tipe Persen atau Nominal, tentukan nilai potongan dan tanggal promo aktif.
   - Centang produk-produk yang ingin diikutsertakan, lalu klik **SIMPAN PROGRAM DISKON**.
2. **Cek Etalase Publik:**
   - Kunjungi halaman katalog (`/catalog`) atau detail produk (`/home/detail/{id}`).
   - Produk berdiskon akan memiliki badge label monokrom di sudut foto, harga asli yang dicoret, dan harga promo tebal.
3. **Cek Keranjang & Checkout:**
   - Tambahkan produk berdiskon ke keranjang (`/dashboard/cart`) atau langsung checkout (`/dashboard/checkout`).
   - Keranjang dan ringkasan pembayaran menggunakan harga setelah potongan promo, dan total invoice terpotong secara transparan.
