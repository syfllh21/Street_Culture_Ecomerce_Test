# Dokumentasi Robustness Diagram Bergaya MVC
## Sistem E-Commerce Street Culture

Dokumen ini disusun sebagai artefak arsitektur perangkat lunak (*Software Architecture & System Analysis Documentation*) yang memetakan keterhubungan antar komponen antarmuka pengguna (**Boundary / View**), pengendali logika aplikasi (**Control / Controller**), dan struktur data bisnis (**Entity / Model & Database Table**) pada sistem e-commerce **Street Culture**.

Seluruh pemetaan dalam dokumen ini dibuat 100% konsisten terhadap struktur kode sumber (*codebase*) CodeIgniter 4 yang aktif.

---

## 1. Prinsip & Konvensi Arsitektur Diagram

Sesuai metodologi Robustness Analysis bergaya MVC (*Model-View-Controller*):
1. **Struktur 3 Kolom Lurus (Tanpa Actor):**
   - **Kolom 1 (Kiri) - Boundary (`V_`):** Merepresentasikan layer tampilan/antarmuka pengguna (*views*) di `app/Views/`.
   - **Kolom 2 (Tengah) - Control (`C_`):** Merepresentasikan layer pengontrol alur kerja aplikasi (*controllers*) di `app/Controllers/`.
   - **Kolom 3 (Kanan) - Entity (`M_`):** Merepresentasikan layer model dan tabel data (*models/tables*) di `app/Models/`.
2. **Integritas Relasi Arsitektural:**
   - Elemen **Boundary (`V_`)** hanya dapat berinteraksi dengan elemen **Control (`C_`)**.
   - Elemen **Control (`C_`)** mengeksekusi logika dan bertukar data dengan elemen **Entity (`M_`)**.
   - **Boundary (`V_`) DILARANG terhubung langsung ke Entity (`M_`)** guna menjamin pemisahan tanggung jawab (*Separation of Concerns*).
   - Seluruh konektor relasi menggunakan garis lurus siku ortogonal (`--`) tanpa kepala panah (*straight connectors*).

---

## 2. Tabel Pemetaan MVC (Traceability Matrix)

Tabel berikut mendokumentasikan pemetaan menyeluruh dari seluruh relasi *end-to-end* yang ada di dalam codebase:

| Boundary (V_) | Lokasi File View | Control (C_) | Lokasi File Controller | Entity (M_) | Lokasi Model/Tabel |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `V_Login` | `app/Views/website/login.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Register` | `app/Views/website/register.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Beranda` | `app/Views/website/index.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Katalog` | `app/Views/website/catalog.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Katalog` | `app/Views/website/catalog.php` | `C_Home` | `app/Controllers/Home.php` | `M_Kategori` | `app/Models/KategoriModel.php` (Tabel: `kategori`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Kategori` | `app/Models/KategoriModel.php` (Tabel: `kategori`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Bundle` | `app/Models/BundleModel.php` (Tabel: `produk_bundle`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (Tabel: `ulasan`) |
| `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Bundle` | `app/Models/BundleModel.php` (Tabel: `produk_bundle`) |
| `V_About` | `app/Views/website/about.php` | `C_Home` | `app/Controllers/Home.php` | `-` | *(Halaman Informasi Statis)* |
| `V_Contact` | `app/Views/website/contact.php` | `C_Home` | `app/Controllers/Home.php` | `-` | *(Halaman Informasi Statis)* |
| `V_Design` | `app/Views/website/design.php` | `C_Home` | `app/Controllers/Home.php` | `-` | *(Halaman Informasi Statis)* |
| `V_Keranjang` | `app/Views/website/cart.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Keranjang` | `app/Views/website/cart.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Bundle` | `app/Models/BundleModel.php` (Tabel: `produk_bundle`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Bundle` | `app/Models/BundleModel.php` (Tabel: `produk_bundle`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (Tabel: `pesanan_detail`) |
| `V_Bayar_Pesanan` | `app/Views/website/order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Bayar_Pesanan` | `app/Views/website/order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (Tabel: `pesanan_detail`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (Tabel: `pesanan_detail`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pengaturan_Upselling` | `app/Models/PengaturanUpsellingModel.php` (Tabel: `pengaturan_upselling`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk_Upsell` | `app/Models/ProdukUpsellModel.php` (Tabel: `produk_upsell`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Upsell_Log` | `app/Models/UpsellLogModel.php` (Tabel: `upsell_log`) |
| `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (Tabel: `pesanan_detail`) |
| `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (Tabel: `ulasan`) |
| `V_Lacak_Pesanan` | `app/Views/website/lacak_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Lihat_Resi` | `app/Views/website/lihat_resi.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Akun_Pelanggan` | `app/Views/website/account.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| *(Midtrans Webhook / Callback)* | *(API JSON Payload & Redirect)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| *(Midtrans Webhook / Callback)* | *(API JSON Payload & Redirect)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| *(Midtrans Webhook / Callback)* | *(API JSON Payload & Redirect)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Transaksi_Pembayaran` | `app/Models/TransaksiPembayaranModel.php` (Tabel: `transaksi_pembayaran`) |
| `V_Dashboard_Admin` | `app/Views/admin/dashboard.php` | `C_Admin_Dashboard` | `app/Controllers/admin/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Dashboard_Admin` | `app/Views/admin/dashboard.php` | `C_Admin_Dashboard` | `app/Controllers/admin/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Dashboard_Admin` | `app/Views/admin/dashboard.php` | `C_Admin_Dashboard` | `app/Controllers/admin/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Kelola_Produk` | `app/Views/admin/produk/index.php` | `C_Admin_Produk` | `app/Controllers/admin/ProdukController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Kelola_Produk` | `app/Views/admin/produk/index.php` | `C_Admin_Produk` | `app/Controllers/admin/ProdukController.php` | `M_Kategori` | `app/Models/KategoriModel.php` (Tabel: `kategori`) |
| `V_Kelola_Produk` | `app/Views/admin/produk/index.php` | `C_Admin_Produk` | `app/Controllers/admin/ProdukController.php` | `M_Bundle` | `app/Models/BundleModel.php` (Tabel: `produk_bundle`) |
| `V_Kelola_Kategori` | `app/Views/admin/kategori/index.php` | `C_Admin_Kategori` | `app/Controllers/admin/KategoriController.php` | `M_Kategori` | `app/Models/KategoriModel.php` (Tabel: `kategori`) |
| `V_Kelola_Kategori` | `app/Views/admin/kategori/index.php` | `C_Admin_Kategori` | `app/Controllers/admin/KategoriController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Kelola_Diskon` | `app/Views/admin/diskon/index.php` | `C_Admin_Diskon` | `app/Controllers/admin/DiskonController.php` | `M_Diskon` | `app/Models/DiskonModel.php` (Tabel: `diskon`) |
| `V_Kelola_Diskon` | `app/Views/admin/diskon/index.php` | `C_Admin_Diskon` | `app/Controllers/admin/DiskonController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (Tabel: `pesanan_detail`) |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Transaksi_Pembayaran` | `app/Models/TransaksiPembayaranModel.php` (Tabel: `transaksi_pembayaran`) |
| `V_Kelola_Upselling` | `app/Views/admin/upselling/index.php` | `C_Admin_Upselling` | `app/Controllers/admin/UpsellingController.php` | `M_Pengaturan_Upselling` | `app/Models/PengaturanUpsellingModel.php` (Tabel: `pengaturan_upselling`) |
| `V_Kelola_Ulasan` | `app/Views/admin/ulasan/index.php` | `C_Admin_Ulasan` | `app/Controllers/admin/UlasanController.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (Tabel: `ulasan`) |
| `V_Kelola_Ulasan` | `app/Views/admin/ulasan/index.php` | `C_Admin_Ulasan` | `app/Controllers/admin/UlasanController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Kelola_Ulasan` | `app/Views/admin/ulasan/index.php` | `C_Admin_Ulasan` | `app/Controllers/admin/UlasanController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Kelola_User` | `app/Views/admin/user/index.php` | `C_Admin_User` | `app/Controllers/admin/UserController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Laporan_Admin` | `app/Views/admin/laporan/index.php` | `C_Admin_Laporan` | `app/Controllers/admin/LaporanController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Pengaturan_Website` | `app/Views/admin/settings/index.php` | `C_Admin_Setting` | `app/Controllers/admin/SettingController.php` | `M_Setting` | `app/Models/SettingModel.php` (Tabel: `settings`) |
| `V_Dashboard_Owner` | `app/Views/owner/dashboard.php` | `C_Owner_Dashboard` | `app/Controllers/owner/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Dashboard_Owner` | `app/Views/owner/dashboard.php` | `C_Owner_Dashboard` | `app/Controllers/owner/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (Tabel: `produk`) |
| `V_Dashboard_Owner` | `app/Views/owner/dashboard.php` | `C_Owner_Dashboard` | `app/Controllers/owner/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (Tabel: `users`) |
| `V_Laporan_Owner` | `app/Views/owner/laporan.php` | `C_Owner_Laporan` | `app/Controllers/owner/LaporanController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |
| `V_Cetak_Laporan_Owner` | `app/Views/owner/laporan_print.php` | `C_Owner_Laporan` | `app/Controllers/owner/LaporanController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (Tabel: `pesanan`) |

---

## 3. Rincian Relasi per Modul / Alur Sistem

### 3.1. Modul Autentikasi Pengguna
* **Alur:** Pengguna mengakses formulir masuk (`V_Login`) atau pendaftaran (`V_Register`). Permintaan diproses oleh `C_Auth`.
* **Keterhubungan:**
  - `V_Login` & `V_Register` `--` `C_Auth`
  - `C_Auth` `--` `M_User`: Memvalidasi kredensial pengguna, melakukan *rate limiting* brute-force, serta menyimpan akun baru ke tabel `users`.

### 3.2. Modul Publik, Katalog & Etalase Produk
* **Alur:** Pengunjung melihat halaman utama (`V_Beranda`), mencari dan mengurutkan pakaian di etalase (`V_Katalog`), melihat spesifikasi dan paket bundling pada detail item (`V_Detail_Produk`, `V_Detail_Bundle`), serta membuka halaman profil brand (`V_About`, `V_Contact`, `V_Design`).
* **Keterhubungan:**
  - `V_Beranda`, `V_Katalog`, `V_Detail_Produk`, `V_Detail_Bundle`, `V_About`, `V_Contact`, `V_Design` `--` `C_Home`
  - `C_Home` `--` `M_Produk`: Mengambil daftar produk, filtering kategori, sorting harga, stok, dan harga diskon aktif.
  - `C_Home` `--` `M_Kategori`: Mengambil metadata taksonomi kategori streetwear.
  - `C_Home` `--` `M_Bundle`: Mengambil relasi produk pelengkap untuk paket outfit hemat.
  - `C_Home` `--` `M_Ulasan`: Mengambil ulasan publik dan ringkasan skor rating bintang.

### 3.3. Modul Transaksi, Keranjang & Layanan Pelanggan
* **Alur:** Pelanggan mengelola item keranjang belanja (`V_Keranjang`), mengisi data pengiriman dan memilih metode bayar (`V_Checkout`), membuka ulang tagihan pembayaran (`V_Bayar_Pesanan`), menerima penawaran peningkatan produk pasca-transaksi (`V_Pesanan_Sukses`), meninjau riwayat transaksi (`V_Riwayat_Pesanan`), melacak kurir ekspedisi (`V_Lacak_Pesanan`, `V_Lihat_Resi`), dan mengelola profil (`V_Akun_Pelanggan`).
* **Keterhubungan:**
  - `V_Keranjang`, `V_Checkout`, `V_Bayar_Pesanan`, `V_Pesanan_Sukses`, `V_Riwayat_Pesanan`, `V_Lacak_Pesanan`, `V_Lihat_Resi`, `V_Akun_Pelanggan` `--` `C_Dashboard_Pelanggan`
  - `C_Dashboard_Pelanggan` `--` `M_User`: Membaca identitas dan data alamat pelanggan.
  - `C_Dashboard_Pelanggan` `--` `M_Produk`: Mengambil harga akhir, memotong atau memulihkan kuota stok.
  - `C_Dashboard_Pelanggan` `--` `M_Bundle`: Menangani penambahan bundle komprehensif ke session keranjang.
  - `C_Dashboard_Pelanggan` `--` `M_Pesanan`: Menyimpan pesanan baru, memperbarui token Snap Midtrans, dan konfirmasi pesanan diterima.
  - `C_Dashboard_Pelanggan` `--` `M_Pesanan_Detail`: Menyimpan rincian item, ukuran (*size*), kuantitas, dan subtotal.
  - `C_Dashboard_Pelanggan` `--` `M_Pengaturan_Upselling`: Membaca batas persentase kenaikan maksimal dan target bahan upgrade.
  - `C_Dashboard_Pelanggan` `--` `M_Produk_Upsell` & `M_Upsell_Log`: Menghitung rekomendasi produk bernilai lebih tinggi dan mencatat konversi respon upselling.
  - `C_Dashboard_Pelanggan` `--` `M_Ulasan`: Menyimpan ulasan dan testimoni bintang dari pesanan yang telah selesai.

### 3.4. Modul Payment Gateway Callback (Midtrans)
* **Alur:** Midtrans mengirimkan notifikasi status transaksi via Webhook HTTP POST atau browser pelanggan diarahkan kembali pasca pembayaran Snap Midtrans.
* **Keterhubungan:**
  - *(Webhook Endpoint / Frontend Finish Sync)* `--` `C_Payment_Callback`
  - `C_Payment_Callback` `--` `M_Pesanan`: Memperbarui status pesanan menjadi `lunas` (*settlement*) atau `dibatalkan` (*expire/cancel*).
  - `C_Payment_Callback` `--` `M_Produk`: Melakukan pemulihan stok produk otomatis jika transaksi kadaluarsa/gagal.
  - `C_Payment_Callback` `--` `M_Transaksi_Pembayaran`: Mencatat audit log riwayat pembayaran Midtrans secara mendalam.

### 3.5. Modul Admin: Dashboard, Operasional & Master Data
* **Alur:** Admin mengelola seluruh operasional toko online, mulai dari pantauan ringkasan metrik omzet (`V_Dashboard_Admin`), CRUD produk dan bundle (`V_Kelola_Produk`), kategori (`V_Kelola_Kategori`), diskon periode (`V_Kelola_Diskon`), pemrosesan pesanan & resi (`V_Kelola_Pesanan`), konfigurasi algoritma upselling (`V_Kelola_Upselling`), moderasi ulasan pembeli (`V_Kelola_Ulasan`), data pengguna (`V_Kelola_User`), laporan pesanan (`V_Laporan_Admin`), hingga latar belakang situs (`V_Pengaturan_Website`).
* **Keterhubungan:**
  - `V_Dashboard_Admin` `--` `C_Admin_Dashboard` `--` (`M_User`, `M_Produk`, `M_Pesanan`)
  - `V_Kelola_Produk` `--` `C_Admin_Produk` `--` (`M_Produk`, `M_Kategori`, `M_Bundle`)
  - `V_Kelola_Kategori` `--` `C_Admin_Kategori` `--` (`M_Kategori`, `M_Produk`)
  - `V_Kelola_Diskon` `--` `C_Admin_Diskon` `--` (`M_Diskon`, `M_Produk`)
  - `V_Kelola_Pesanan` `--` `C_Admin_Pesanan` `--` (`M_Pesanan`, `M_Pesanan_Detail`, `M_Produk`, `M_Transaksi_Pembayaran`)
  - `V_Kelola_Upselling` `--` `C_Admin_Upselling` `--` `M_Pengaturan_Upselling`
  - `V_Kelola_Ulasan` `--` `C_Admin_Ulasan` `--` (`M_Ulasan`, `M_Produk`, `M_User`)
  - `V_Kelola_User` `--` `C_Admin_User` `--` `M_User`
  - `V_Laporan_Admin` `--` `C_Admin_Laporan` `--` `M_Pesanan`
  - `V_Pengaturan_Website` `--` `C_Admin_Setting` `--` `M_Setting`

### 3.6. Modul Owner: Monitoring Eksekutif & Laporan Sah
* **Alur:** Pemilik brand (*Owner*) memantau omzet sah harian, mingguan, bulanan pada ringkasan eksekutif (`V_Dashboard_Owner`), memfilter rekapitulasi penjualan per rentang tanggal (`V_Laporan_Owner`), dan menghasilkan lembar cetak fisik laporan laba kotor (`V_Cetak_Laporan_Owner`).
* **Keterhubungan:**
  - `V_Dashboard_Owner` `--` `C_Owner_Dashboard` `--` (`M_Pesanan`, `M_Produk`, `M_User`)
  - `V_Laporan_Owner` & `V_Cetak_Laporan_Owner` `--` `C_Owner_Laporan` `--` `M_Pesanan`

---

## 4. Kode PlantUML Full System (Robustness Diagram MVC)

Diagram di bawah ini menyajikan seluruh arsitektur sistem secara komprehensif dalam satu kesatuan diagram ortogonal 3 kolom:
- **Kiri:** Elemen `boundary` (Seluruh antarmuka view)
- **Tengah:** Elemen `control` (Seluruh pengendali logika controller)
- **Kanan:** Elemen `entity` (Seluruh model dan entitas tabel data)

```plantuml
@startuml Robustness_Diagram_MVC_Street_Culture
left to right direction
skinparam linetype ortho
skinparam packageStyle rectangle
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 11

skinparam boundary {
    BackgroundColor #FFFFFF
    BorderColor #111111
    FontColor #111111
}

skinparam control {
    BackgroundColor #F8F9FA
    BorderColor #222222
    FontColor #111111
}

skinparam entity {
    BackgroundColor #FFFFFF
    BorderColor #333333
    FontColor #111111
}

' ==============================================================================
' KOLOM 1: PRESENTATION LAYER (BOUNDARY / V_)
' ==============================================================================
package "Kolom 1: Boundary (Views)" as P_Boundary {
    boundary "V_Login\n(website/login)" as V_Login
    boundary "V_Register\n(website/register)" as V_Register
    boundary "V_Beranda\n(website/index)" as V_Beranda
    boundary "V_Katalog\n(website/catalog)" as V_Katalog
    boundary "V_Detail_Produk\n(website/product_detail)" as V_Detail_Produk
    boundary "V_Detail_Bundle\n(bundle/detail)" as V_Detail_Bundle
    boundary "V_About\n(website/about)" as V_About
    boundary "V_Contact\n(website/contact)" as V_Contact
    boundary "V_Design\n(website/design)" as V_Design
    boundary "V_Keranjang\n(website/cart)" as V_Keranjang
    boundary "V_Checkout\n(website/checkout)" as V_Checkout
    boundary "V_Bayar_Pesanan\n(website/order_pay)" as V_Bayar_Pesanan
    boundary "V_Pesanan_Sukses\n(website/order_success)" as V_Pesanan_Sukses
    boundary "V_Riwayat_Pesanan\n(website/riwayat_pesanan)" as V_Riwayat_Pesanan
    boundary "V_Lacak_Pesanan\n(website/lacak_pesanan)" as V_Lacak_Pesanan
    boundary "V_Lihat_Resi\n(website/lihat_resi)" as V_Lihat_Resi
    boundary "V_Akun_Pelanggan\n(website/account)" as V_Akun_Pelanggan
    boundary "V_Dashboard_Admin\n(admin/dashboard)" as V_Dashboard_Admin
    boundary "V_Kelola_Produk\n(admin/produk/index)" as V_Kelola_Produk
    boundary "V_Kelola_Kategori\n(admin/kategori/index)" as V_Kelola_Kategori
    boundary "V_Kelola_Diskon\n(admin/diskon/index)" as V_Kelola_Diskon
    boundary "V_Kelola_Pesanan\n(admin/pesanan/index)" as V_Kelola_Pesanan
    boundary "V_Kelola_Upselling\n(admin/upselling/index)" as V_Kelola_Upselling
    boundary "V_Kelola_Ulasan\n(admin/ulasan/index)" as V_Kelola_Ulasan
    boundary "V_Kelola_User\n(admin/user/index)" as V_Kelola_User
    boundary "V_Laporan_Admin\n(admin/laporan/index)" as V_Laporan_Admin
    boundary "V_Pengaturan_Website\n(admin/settings/index)" as V_Pengaturan_Website
    boundary "V_Dashboard_Owner\n(owner/dashboard)" as V_Dashboard_Owner
    boundary "V_Laporan_Owner\n(owner/laporan)" as V_Laporan_Owner
    boundary "V_Cetak_Laporan_Owner\n(owner/laporan_print)" as V_Cetak_Laporan_Owner
}

' ==============================================================================
' KOLOM 2: APPLICATION CONTROL LAYER (CONTROL / C_)
' ==============================================================================
package "Kolom 2: Control (Controllers)" as P_Control {
    control "C_Auth\n(AuthController)" as C_Auth
    control "C_Home\n(Home)" as C_Home
    control "C_Dashboard_Pelanggan\n(Website\\DashboardController)" as C_Dashboard_Pelanggan
    control "C_Payment_Callback\n(PaymentCallbackController)" as C_Payment_Callback
    control "C_Admin_Dashboard\n(Admin\\DashboardController)" as C_Admin_Dashboard
    control "C_Admin_Produk\n(Admin\\ProdukController)" as C_Admin_Produk
    control "C_Admin_Kategori\n(Admin\\KategoriController)" as C_Admin_Kategori
    control "C_Admin_Diskon\n(Admin\\DiskonController)" as C_Admin_Diskon
    control "C_Admin_Pesanan\n(Admin\\PesananController)" as C_Admin_Pesanan
    control "C_Admin_Upselling\n(Admin\\UpsellingController)" as C_Admin_Upselling
    control "C_Admin_Ulasan\n(Admin\\UlasanController)" as C_Admin_Ulasan
    control "C_Admin_User\n(Admin\\UserController)" as C_Admin_User
    control "C_Admin_Laporan\n(Admin\\LaporanController)" as C_Admin_Laporan
    control "C_Admin_Setting\n(Admin\\SettingController)" as C_Admin_Setting
    control "C_Owner_Dashboard\n(Owner\\DashboardController)" as C_Owner_Dashboard
    control "C_Owner_Laporan\n(Owner\\LaporanController)" as C_Owner_Laporan
}

' ==============================================================================
' KOLOM 3: DATA & PERSISTENCE LAYER (ENTITY / M_)
' ==============================================================================
package "Kolom 3: Entity (Models & Tables)" as P_Entity {
    entity "M_User\n(UserModel / users)" as M_User
    entity "M_Produk\n(ProdukModel / produk)" as M_Produk
    entity "M_Kategori\n(KategoriModel / kategori)" as M_Kategori
    entity "M_Bundle\n(BundleModel / produk_bundle)" as M_Bundle
    entity "M_Diskon\n(DiskonModel / diskon)" as M_Diskon
    entity "M_Pesanan\n(PesananModel / pesanan)" as M_Pesanan
    entity "M_Pesanan_Detail\n(PesananDetailModel / pesanan_detail)" as M_Pesanan_Detail
    entity "M_Pengaturan_Upselling\n(PengaturanUpsellingModel / pengaturan_upselling)" as M_Pengaturan_Upselling
    entity "M_Produk_Upsell\n(ProdukUpsellModel / produk_upsell)" as M_Produk_Upsell
    entity "M_Upsell_Log\n(UpsellLogModel / upsell_log)" as M_Upsell_Log
    entity "M_Transaksi_Pembayaran\n(TransaksiPembayaranModel / transaksi_pembayaran)" as M_Transaksi_Pembayaran
    entity "M_Ulasan\n(UlasanModel / ulasan)" as M_Ulasan
    entity "M_Setting\n(SettingModel / settings)" as M_Setting
}

' ==============================================================================
' RELASI 1: BOUNDARY (V_) KE CONTROL (C_)
' ==============================================================================
V_Login -- C_Auth
V_Register -- C_Auth

V_Beranda -- C_Home
V_Katalog -- C_Home
V_Detail_Produk -- C_Home
V_Detail_Bundle -- C_Home
V_About -- C_Home
V_Contact -- C_Home
V_Design -- C_Home

V_Keranjang -- C_Dashboard_Pelanggan
V_Checkout -- C_Dashboard_Pelanggan
V_Bayar_Pesanan -- C_Dashboard_Pelanggan
V_Pesanan_Sukses -- C_Dashboard_Pelanggan
V_Riwayat_Pesanan -- C_Dashboard_Pelanggan
V_Lacak_Pesanan -- C_Dashboard_Pelanggan
V_Lihat_Resi -- C_Dashboard_Pelanggan
V_Akun_Pelanggan -- C_Dashboard_Pelanggan

V_Dashboard_Admin -- C_Admin_Dashboard
V_Kelola_Produk -- C_Admin_Produk
V_Kelola_Kategori -- C_Admin_Kategori
V_Kelola_Diskon -- C_Admin_Diskon
V_Kelola_Pesanan -- C_Admin_Pesanan
V_Kelola_Upselling -- C_Admin_Upselling
V_Kelola_Ulasan -- C_Admin_Ulasan
V_Kelola_User -- C_Admin_User
V_Laporan_Admin -- C_Admin_Laporan
V_Pengaturan_Website -- C_Admin_Setting

V_Dashboard_Owner -- C_Owner_Dashboard
V_Laporan_Owner -- C_Owner_Laporan
V_Cetak_Laporan_Owner -- C_Owner_Laporan

' ==============================================================================
' RELASI 2: CONTROL (C_) KE ENTITY (M_)
' ==============================================================================
C_Auth -- M_User

C_Home -- M_Produk
C_Home -- M_Kategori
C_Home -- M_Bundle
C_Home -- M_Ulasan

C_Dashboard_Pelanggan -- M_User
C_Dashboard_Pelanggan -- M_Produk
C_Dashboard_Pelanggan -- M_Bundle
C_Dashboard_Pelanggan -- M_Pesanan
C_Dashboard_Pelanggan -- M_Pesanan_Detail
C_Dashboard_Pelanggan -- M_Pengaturan_Upselling
C_Dashboard_Pelanggan -- M_Produk_Upsell
C_Dashboard_Pelanggan -- M_Upsell_Log
C_Dashboard_Pelanggan -- M_Ulasan

C_Payment_Callback -- M_Pesanan
C_Payment_Callback -- M_Produk
C_Payment_Callback -- M_Transaksi_Pembayaran

C_Admin_Dashboard -- M_User
C_Admin_Dashboard -- M_Produk
C_Admin_Dashboard -- M_Pesanan

C_Admin_Produk -- M_Produk
C_Admin_Produk -- M_Kategori
C_Admin_Produk -- M_Bundle

C_Admin_Kategori -- M_Kategori
C_Admin_Kategori -- M_Produk

C_Admin_Diskon -- M_Diskon
C_Admin_Diskon -- M_Produk

C_Admin_Pesanan -- M_Pesanan
C_Admin_Pesanan -- M_Pesanan_Detail
C_Admin_Pesanan -- M_Produk
C_Admin_Pesanan -- M_Transaksi_Pembayaran

C_Admin_Upselling -- M_Pengaturan_Upselling

C_Admin_Ulasan -- M_Ulasan
C_Admin_Ulasan -- M_Produk
C_Admin_Ulasan -- M_User

C_Admin_User -- M_User

C_Admin_Laporan -- M_Pesanan

C_Admin_Setting -- M_Setting

C_Owner_Dashboard -- M_Pesanan
C_Owner_Dashboard -- M_Produk
C_Owner_Dashboard -- M_User

C_Owner_Laporan -- M_Pesanan

@enduml
```

---

## 5. Ringkasan Kepatuhan Arsitektur

Dokumen dan diagram di atas telah memenuhi ketentuan perancangan perangkat lunak:
1. **Separation of Concerns:** Tidak ada garis penghubung langsung antara `Boundary (V_)` dan `Entity (M_)`. Seluruh interaksi data wajib dikomandoi oleh `Control (C_)`.
2. **Keterlacakan Penuh (Full Traceability):** Setiap komponen yang digambarkan memiliki padanan kode nyata di direktori `app/Views/`, `app/Controllers/`, dan `app/Models/`.
3. **Standar Notasi Ortogonal:** Format diagram siap pakai (*ready to render*) di berbagai penampil PlantUML, VS Code Extension, maupun sistem dokumentasi CI/CD.

