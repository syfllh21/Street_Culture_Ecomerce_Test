# Dokumen Implementasi: Modul 07 — Rekomendasi Cross-Selling (Bundling & Produk Terkait)

- **Modul:** 07 — Rekomendasi Cross-Selling (Bundling & Produk Terkait)
- **Referensi Rencana:** [docs/plans/07-cross-selling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/07-cross-selling.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + Bootstrap 5 / Brutalist Monochrome CSS (Inter Typography)
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 07 mengimplementasikan sistem penawaran produk komplementer (*complementary products*) dan paket bundling hemat pada halaman detail produk untuk meningkatkan nilai transaksi rata-rata (*Average Order Value* / *Items per Order*) dengan estetika brutalist streetwear monokrom:

1. **Penyempurnaan Query Bundle & Eliminasi Self-Recommendation (T07-01):**
   - Merefaktor query `bundleDeals` pada method `detail($id)` di [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php):
     - Memastikan produk utama tidak merekomendasikan dirinya sendiri (`produk_bundle.bundle_product_id != $id`).
     - Memfilter hanya produk pasangan yang memiliki stok fisik tersedia di gudang (`produk.stok > 0`).
     - Mengintegrasikan penghitungan harga promo aktif via `ProdukModel::getHargaFinal()` untuk setiap produk pelengkap bundle.
     - Menyediakan sanitasi ganda `$cleanBundleDeals` pada level view [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php).

2. **Rekomendasi Pelengkap Lintas Kategori (*Cross-Category Complementary*) (T07-02):**
   - Menggantikan logika pemilihan acak bebas (`RAND()`) pada `detail($id)` di [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) menjadi rekomendasi kontekstual terarah:
     - Mengutamakan produk dari kategori yang berbeda dari produk yang sedang dilihat (`produk.id_kategori != $product['id_kategori']`) dengan kriteria `stok > 0` dan `id != $id`. Contoh: jika pelanggan membuka Kaos (kategori T-shirt), sistem memprioritaskan rekomendasi Celana (Pants) atau Topi/Gelang (Accessories) untuk melengkapi pakaian (*Complete Your Look*).
     - Menyiapkan mekanisme cadangan (*fallback*) jika produk lintas kategori kurang dari 3 item, dengan mengambil produk teranyar yang masih tersedia tanpa duplikasi ID.
     - Menghitung status diskon aktif untuk tiap item cross-sell menggunakan `getHargaFinal()`.

3. **Perombakan Styling Modal & Grid "COMPLETE YOUR LOOK" Monokrom Brutalist (T07-03):**
   - **Tombol Pemicu Bundle:**
   - **Kartu Rekomendasi Bundle Statis 3 Kolom Lebar Penuh ([app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php)):**
     - Menggantikan tautan accordion lama dan modal pop-up outfit dengan seksi kartu statis lebar penuh di bawah detail produk.
     - **Kolom Kiri:** Foto preview kombo setelan pakaian (*aspect ratio* persegi 1:1 berlatar `#FAFAFA`).
     - **Kolom Tengah:** Teks pembuka *"Lengkapi outfit dengan dua item tambahan:"* dan daftar item bundle dengan nama serta harga satuan (mendukung harga coret diskon promo).
     - **Kolom Kanan:** Dibatasi divider vertikal tipis, label **`TOTAL BUNDLE`**, nominal total harga tebal (mendukung harga coret diskon), keterangan kecil *"Hanya dua item tambahan. Tidak termasuk T-shirt."*, serta tombol outline **`VIEW BUNDLE DETAIL`** yang mengarahkan pembeli langsung ke halaman detail bundle.
   - **Seksi "COMPLETE YOUR LOOK" (Cross-Sell Grid 3 Kolom):**
     - Seksi grid 3 kolom pada bagian bawah detail produk menampilkan foto produk pelengkap dengan background kontras `#FAFAFA`, badge kategori kapital, badge diskon persentase merah jika sedang promo, harga promo & harga asli dicoret (*strikethrough*), serta tombol navigasi kotak `"VIEW →"`.

4. **Verifikasi Alur Bundle Checkout (T07-04):**
   - Mengonfirmasi integrasi halaman presentasi paket bundle [app/Views/website/product_bundle.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_bundle.php) ke alur checkout:
     - Pilihan paket `accessories_only` (Rp 260.000) dan `full_pack` (Rp 330.000).
     - Pengiriman parameter ke `GET /dashboard/checkout?bundle_id={id}&package_type={type}&price={price}`.
     - Pemrosesan pada `DashboardController::checkout()` yang otomatis mencatat item dengan penanda `type => 'Bundle Item'`, nama paket bundle, dan harga resmi paket.

---

## 2. File yang Dibuat & Dimodifikasi

| No | File | Jenis Perubahan | Deskripsi |
|---|---|---|---|
| 1 | [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) | Modifikasi | Filter `stok > 0`, eliminasi self-reference, query produk pelengkap lintas kategori dengan fallback, dan kalkulasi harga promo via `getHargaFinal()`. |
| 2 | [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) | Modifikasi | Tombol pemicu modal bundle `btn-sc-outline`, seksi grid 3 kolom **COMPLETE YOUR LOOK** dengan harga coret dan badge diskon, serta sanitasi URL JavaScript modal. |
| 3 | [public/assets/css/detail.css](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/detail.css) | Modifikasi | Penggantian gaya modal slider bundling dari gaya lengkung 35px/glassmorphism menjadi brutalist monokrom (border hitam 2px, radius 0px, bayangan kotak solid). |
| 4 | [docs/plans/07-cross-selling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/07-cross-selling.md) | Modifikasi | Pembaruan status checklist tugas T07-01 hingga T07-04 dan Definition of Done menjadi selesai. |
| 5 | [docs/plans/00-INDEX.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/00-INDEX.md) | Modifikasi | Pembaruan status modul 07 dari `RENCANA` menjadi `SELESAI`. |
| 6 | [docs/implementasi/07-cross-selling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/07-cross-selling.md) | Baru | Dokumentasi resmi implementasi fitur cross-selling dan bundling. |

---

## 3. Hasil Pengujian Black Box

Pengujian otomatis dijalankan secara langsung terhadap basis data riil dan logika sistem melalui script pengujian black-box:

| ID | Skenario Uji | Prasyarat | Hasil Uji | Status |
|---|---|---|---|:---:|
| **TC-CRS-01** | Pengambilan data bundle deals aktif | Produk ID 39 memiliki relasi pasangan di tabel `produk_bundle` | Ditemukan 2 relasi bundle valid (Baggy Pants stok 5 & Trucker Hat stok 5). Tombol `ADD BUNDLE DEALS (PAKET HEMAT)` tampil. | **LULUS (PASS)** |
| **TC-CRS-02** | Otomatis sembunyikan item bundle bersaldo stok 0 | Pasangan bundle disimulasikan bersaldo stok 0 (`stok = 0`) | Sistem otomatis menyaring dan mengecualikan produk pasangan bersaldo 0 dari penawaran bundle. Pelanggan terlindung dari memesan item kosong. | **LULUS (PASS)** |
| **TC-CRS-03** | Rekomendasi cross-sell lintas kategori | Produk utama Kaos Homies (Kategori ID 3: Tshirt) | Sistem merekomendasikan 3 item pelengkap dari Kategori ID 5 (Accessories) dan Kategori ID 4 (Pants) dengan `stok > 0`. Tidak ada rekomendasi berulang dari kategori yang sama. | **LULUS (PASS)** |
| **TC-CRS-04** | Pencatatan pesanan bundle pada checkout | Pelanggan memilih paket bundle dan diarahkan ke `/dashboard/checkout` | Data pesanan berhasil dicatat dalam sesi checkout dengan penanda khusus `type => 'Bundle Item'`, nama paket, rincian kelengkapan, dan nominal harga paket. | **LULUS (PASS)** |
| **TC-CRS-05** | Integritas render antarmuka dan modal | Buka halaman detail produk di browser | Modal monokrom brutalist terpasang dengan tombol navigasi, seksi *COMPLETE YOUR LOOK* merender 3 kartu produk pelengkap berlabel kategori dan harga promo. | **LULUS (PASS)** |

---

## 4. Pemenuhan Kriteria Penerimaan (Acceptance Criteria)

- [x] **AC-01:** Tombol penawaran `"ADD BUNDLE DEALS (PAKET HEMAT)"` muncul di bawah tombol CTA utama jika produk memiliki konfigurasi pasangan bundle aktif.
- [x] **AC-02:** Mengklik tombol bundle membuka modal monokrom brutalist berisi slider kombo produk pasangan, rincian item penyusun, dan kalkulasi total harga paket hemat.
- [x] **AC-03:** Pelanggan dapat melihat seksi grid *COMPLETE YOUR LOOK* di bagian bawah halaman; mengklik salah satu kartu mengarahkan browser ke halaman detail produk terkait tersebut.
- [x] **AC-04:** Pelanggan yang melanjutkan pembelian bundle dialihkan ke halaman checkout dengan penanda `'Bundle Item'` dan penetapan harga paket yang konsisten.
