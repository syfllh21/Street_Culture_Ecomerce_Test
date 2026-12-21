# Dokumentasi Robustness Diagram Bergaya MVC
## Sistem E-Commerce Street Culture

Dokumen ini disusun sebagai artefak arsitektur perangkat lunak (*Software Architecture & System Analysis Documentation*) yang memetakan keterhubungan antar komponen antarmuka pengguna (**Boundary / View**), pengendali logika aplikasi (**Control / Controller**), dan struktur data bisnis (**Entity / Model & Database Table**) pada sistem e-commerce **Street Culture**.

Seluruh pemetaan dalam dokumen ini telah diperbarui agar **100% konsisten** terhadap struktur kode sumber (*codebase*) CodeIgniter 4 terkini, termasuk fitur autentikasi lanjutan (Lupa/Reset Password & 2FA TOTP), keamanan Admin/Owner (`SecurityController`), serta pencatatan `audit_log`.

---

## 1. Prinsip & Konvensi Arsitektur Diagram

Sesuai metodologi Robustness Analysis bergaya MVC (*Model-View-Controller*):
1. **Struktur 3 Kolom Lurus (Tanpa Actor):**
   - **Kolom 1 (Kiri) - Boundary (`V_`):** Merepresentasikan layer tampilan/antarmuka pengguna (*views*) aktif di `app/Views/` (**34 View**).
   - **Kolom 2 (Tengah) - Control (`C_`):** Merepresentasikan layer pengontrol alur kerja aplikasi (*controllers*) aktif di `app/Controllers/` (**17 Controller**).
   - **Kolom 3 (Kanan) - Entity (`M_`):** Merepresentasikan layer model dan entitas tabel basis data di `app/Models/` serta tabel sistem yang diakses via Query Builder/Helper (**15 Entity**).
2. **Integritas Relasi Arsitektural:**
   - Elemen **Boundary (`V_`)** hanya dapat berinteraksi dengan elemen **Control (`C_`)**.
   - Elemen **Control (`C_`)** mengeksekusi logika dan bertukar data dengan elemen **Entity (`M_`)**.
   - **Boundary (`V_`) DILARANG terhubung langsung ke Entity (`M_`)** guna menjamin pemisahan tanggung jawab (*Separation of Concerns*).
   - Seluruh konektor relasi menggunakan garis lurus siku ortogonal (`--`) tanpa kepala panah (*straight connectors*).

---

## 2. Tabel Pemetaan MVC (Traceability Matrix)

Tabel berikut mendokumentasikan pemetaan menyeluruh dari seluruh relasi *end-to-end* yang aktif di dalam codebase:

| Boundary (V_) | Lokasi File View | Control (C_) | Lokasi File Controller | Entity (M_) | Lokasi Model / Tabel |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `V_Login` | `app/Views/website/login.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Register` | `app/Views/website/register.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Lupa_Password` | `app/Views/website/forgot_password.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Lupa_Password` | `app/Views/website/forgot_password.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_Password_Reset` | Query Builder (`password_resets`) |
| `V_Reset_Password` | `app/Views/website/reset_password.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Reset_Password` | `app/Views/website/reset_password.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_Password_Reset` | Query Builder (`password_resets`) |
| `V_Verifikasi_2FA` | `app/Views/website/verify_2fa.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Keamanan_2FA` | `app/Views/security/totp_setup.php` | `C_Security` | `app/Controllers/SecurityController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Keamanan_2FA` | `app/Views/security/totp_setup.php` | `C_Security` | `app/Controllers/SecurityController.php` | `M_Audit_Log` | `app/Helpers/audit_helper.php` (`audit_log`) |
| `V_Beranda` | `app/Views/website/index.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Katalog` | `app/Views/website/catalog.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Katalog` | `app/Views/website/catalog.php` | `C_Home` | `app/Controllers/Home.php` | `M_Kategori` | `app/Models/KategoriModel.php` (`kategori`) |
| `V_Katalog` | `app/Views/website/catalog.php` | `C_Home` | `app/Controllers/Home.php` | `M_Diskon` | `app/Models/DiskonModel.php` (`diskon`, `diskon_produk`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Kategori` | `app/Models/KategoriModel.php` (`kategori`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Bundle` | `app/Models/BundleModel.php` (`produk_bundle`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Diskon` | `app/Models/DiskonModel.php` (`diskon`, `diskon_produk`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (`ulasan`) |
| `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Kategori` | `app/Models/KategoriModel.php` (`kategori`) |
| `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Bundle` | `app/Models/BundleModel.php` (`produk_bundle`) |
| `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Diskon` | `app/Models/DiskonModel.php` (`diskon`, `diskon_produk`) |
| `V_About` | `app/Views/website/about.php` | `C_Home` | `app/Controllers/Home.php` | `-` | *(Halaman Informasi Statis)* |
| `V_Contact` | `app/Views/website/contact.php` | `C_Home` | `app/Controllers/Home.php` | `-` | *(Halaman Informasi Statis)* |
| `V_Design` | `app/Views/website/design.php` | `C_Home` | `app/Controllers/Home.php` | `-` | *(Halaman Informasi Statis)* |
| `V_Keranjang` | `app/Views/website/cart.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Keranjang` | `app/Views/website/cart.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Bundle` | `app/Models/BundleModel.php` (`produk_bundle`) |
| `V_Keranjang` | `app/Views/website/cart.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Diskon` | `app/Models/DiskonModel.php` (`diskon`, `diskon_produk`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Bundle` | `app/Models/BundleModel.php` (`produk_bundle`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Diskon` | `app/Models/DiskonModel.php` (`diskon`, `diskon_produk`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Checkout` | `app/Views/website/checkout.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (`pesanan_detail`) |
| `V_Checkout` | `app/Views/website/checkout.php` *(callback `payment/finish`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Pesanan`, `M_Produk`, `M_Transaksi_Pembayaran` | `PesananModel`, `ProdukModel`, `TransaksiPembayaranModel` |
| `V_Bayar_Pesanan` | `app/Views/website/order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Bayar_Pesanan` | `app/Views/website/order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (`pesanan_detail`) |
| `V_Bayar_Pesanan` | `app/Views/website/order_pay.php` *(callback `payment/finish`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Pesanan`, `M_Produk`, `M_Transaksi_Pembayaran` | `PesananModel`, `ProdukModel`, `TransaksiPembayaranModel` |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (`pesanan_detail`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pengaturan_Upselling` | `app/Models/PengaturanUpsellingModel.php` (`pengaturan_upselling`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Produk_Upsell` | `app/Models/ProdukUpsellModel.php` (`produk_upsell`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Upsell_Log` | `app/Models/UpsellLogModel.php` (`upsell_log`) |
| `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (`pesanan_detail`) |
| `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (`ulasan`) |
| `V_Lacak_Pesanan` | `app/Views/website/lacak_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Lihat_Resi` | `app/Views/website/lihat_resi.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Akun_Pelanggan` | `app/Views/website/account.php` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| *(Midtrans Webhook)* | *(POST `api/payment/notification`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Pesanan`, `M_Produk`, `M_Transaksi_Pembayaran` | `PesananModel`, `ProdukModel`, `TransaksiPembayaranModel` |
| `V_Dashboard_Admin` | `app/Views/admin/dashboard.php` | `C_Admin_Dashboard` | `app/Controllers/Admin/DashboardController.php` | `M_User`, `M_Produk`, `M_Pesanan` | `UserModel`, `ProdukModel`, `PesananModel` |
| `V_Kelola_Produk` | `app/Views/admin/produk/index.php` | `C_Admin_Produk` | `app/Controllers/Admin/ProdukController.php` | `M_Produk`, `M_Kategori`, `M_Bundle`, `M_Audit_Log` | `ProdukModel`, `KategoriModel`, `BundleModel`, `audit_log` |
| `V_Kelola_Kategori` | `app/Views/admin/kategori/index.php` | `C_Admin_Kategori` | `app/Controllers/Admin/KategoriController.php` | `M_Kategori`, `M_Produk`, `M_Audit_Log` | `KategoriModel`, `ProdukModel`, `audit_log` |
| `V_Kelola_Diskon` | `app/Views/admin/diskon/index.php` | `C_Admin_Diskon` | `app/Controllers/Admin/DiskonController.php` | `M_Diskon`, `M_Produk`, `M_Audit_Log` | `DiskonModel` (`diskon`, `diskon_produk`), `ProdukModel`, `audit_log` |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/Admin/PesananController.php` | `M_Pesanan`, `M_Pesanan_Detail`, `M_Produk`, `M_Transaksi_Pembayaran`, `M_Audit_Log` | `PesananModel`, `PesananDetailModel`, `ProdukModel`, `TransaksiPembayaranModel`, `audit_log` |
| `V_Kelola_Upselling` | `app/Views/admin/upselling/index.php` | `C_Admin_Upselling` | `app/Controllers/Admin/UpsellingController.php` | `M_Pengaturan_Upselling`, `M_Setting`, `M_Audit_Log` | `PengaturanUpsellingModel`, `SettingModel`, `audit_log` |
| `V_Kelola_Ulasan` | `app/Views/admin/ulasan/index.php` | `C_Admin_Ulasan` | `app/Controllers/Admin/UlasanController.php` | `M_Ulasan`, `M_Produk`, `M_User`, `M_Audit_Log` | `UlasanModel`, `ProdukModel`, `UserModel`, `audit_log` |
| `V_Kelola_User` | `app/Views/admin/user/index.php` | `C_Admin_User` | `app/Controllers/Admin/UserController.php` | `M_User`, `M_Audit_Log` | `UserModel`, `audit_log` *(plus cascade cleanup `ulasan`/`pesanan` saat hapus user)* |
| `V_Laporan_Admin` | `app/Views/admin/laporan/index.php` | `C_Admin_Laporan` | `app/Controllers/Admin/LaporanController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Pengaturan_Website` | `app/Views/admin/settings/index.php` | `C_Admin_Setting` | `app/Controllers/Admin/SettingController.php` | `M_Setting`, `M_Audit_Log` | `SettingModel`, `audit_log` |
| `V_Dashboard_Owner` | `app/Views/owner/dashboard.php` | `C_Owner_Dashboard` | `app/Controllers/Owner/DashboardController.php` | `M_Pesanan`, `M_Produk`, `M_User` | `PesananModel`, `ProdukModel`, `UserModel` |
| `V_Laporan_Owner` | `app/Views/owner/laporan.php` | `C_Owner_Laporan` | `app/Controllers/Owner/LaporanController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Cetak_Laporan_Owner` | `app/Views/owner/laporan_print.php` | `C_Owner_Laporan` | `app/Controllers/Owner/LaporanController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |

---

## 3. Rincian Relasi per Modul / Alur Sistem

### 3.1. Modul Autentikasi & Keamanan Akun (2FA)
* **Alur:** Pengguna masuk (`V_Login`), mendaftar akun baru (`V_Register`), meminta tautan lupa password (`V_Lupa_Password`), mengatur ulang kata sandi menggunakan token sekali pakai (`V_Reset_Password`), serta memasukkan kode 6 digit TOTP saat 2FA aktif (`V_Verifikasi_2FA`). Admin dan Owner juga dapat mengaktifkan/menonaktifkan 2FA melalui `V_Keamanan_2FA`.
* **Keterhubungan:**
  - `V_Login`, `V_Register`, `V_Lupa_Password`, `V_Reset_Password`, `V_Verifikasi_2FA` `--` `C_Auth`
  - `C_Auth` `--` `M_User`: Memvalidasi kredensial (dengan rate limiting IP & IP+email), verifikasi status akun aktif, verifikasi TOTP (`TotpService`), serta registrasi & update password.
  - `C_Auth` `--` `M_Password_Reset`: Membuat, memvalidasi, dan menghanguskan token reset password hash SHA-256 (berlaku 1 jam, sekali pakai) di tabel `password_resets`.
  - `V_Keamanan_2FA` `--` `C_Security` `--` (`M_User`, `M_Audit_Log`): Mengelola `totp_secret`/`totp_enabled` pada akun Admin/Owner dan mencatat perubahannya ke `audit_log`.

### 3.2. Modul Publik, Katalog & Etalase Produk
* **Alur:** Pengunjung melihat halaman utama (`V_Beranda`), mencari dan mengurutkan pakaian di etalase (`V_Katalog`), melihat spesifikasi, foto multi-sudut, dan paket bundling pada detail item (`V_Detail_Produk`, `V_Detail_Bundle`), serta membuka halaman profil brand (`V_About`, `V_Contact`, `V_Design`).
* **Keterhubungan:**
  - `V_Beranda`, `V_Katalog`, `V_Detail_Produk`, `V_Detail_Bundle`, `V_About`, `V_Contact`, `V_Design` `--` `C_Home`
  - `C_Home` `--` `M_Produk`: Mengambil daftar produk, filtering kategori, sorting harga, stok, dan detail spesifikasi.
  - `C_Home` `--` `M_Kategori`: Mengambil metadata kategori (`T-Shirt`, `Pants`, `Accessories`).
  - `C_Home` `--` `M_Bundle`: Mengambil relasi produk pelengkap untuk paket outfit bundle.
  - `C_Home` `--` `M_Diskon`: Menghitung potongan dan harga final promo aktif melalui `ProdukModel::getHargaFinal()` (`diskon` & `diskon_produk`).
  - `C_Home` `--` `M_Ulasan`: Mengambil ulasan publik dan ringkasan skor rating bintang.

### 3.3. Modul Transaksi, Keranjang & Layanan Pelanggan
* **Alur:** Pelanggan mengelola item keranjang belanja (`V_Keranjang`), mengisi data pengiriman & membuat pesanan (`V_Checkout`), membuka ulang tagihan pembayaran (`V_Bayar_Pesanan`), menerima penawaran peningkatan produk pasca-transaksi (`V_Pesanan_Sukses`), meninjau riwayat transaksi & memberi ulasan (`V_Riwayat_Pesanan`), melacak pengiriman (`V_Lacak_Pesanan`, `V_Lihat_Resi`), serta mengubah nama profil & kata sandi (`V_Akun_Pelanggan`).
* **Keterhubungan:**
  - `V_Keranjang`, `V_Checkout`, `V_Bayar_Pesanan`, `V_Pesanan_Sukses`, `V_Riwayat_Pesanan`, `V_Lacak_Pesanan`, `V_Lihat_Resi`, `V_Akun_Pelanggan` `--` `C_Dashboard_Pelanggan`
  - `C_Dashboard_Pelanggan` `--` `M_User`: Membaca dan memperbarui identitas profil serta kata sandi pelanggan.
  - `C_Dashboard_Pelanggan` `--` `M_Produk`: Mengambil harga akhir, memvalidasi ukuran & stok, serta memotong kuota stok secara atomik.
  - `C_Dashboard_Pelanggan` `--` `M_Bundle`: Menangani penambahan paket bundle lengkap (produk utama + pendamping) ke keranjang dan checkout.
  - `C_Dashboard_Pelanggan` `--` `M_Diskon`: Mengkalkulasi diskon aktif per item saat penambahan ke keranjang & checkout.
  - `C_Dashboard_Pelanggan` `--` `M_Pesanan`: Menyimpan pesanan baru, mengelola Snap Token Midtrans (`POST dashboard/bayar/{id}`), dan konfirmasi pesanan selesai.
  - `C_Dashboard_Pelanggan` `--` `M_Pesanan_Detail`: Menyimpan rincian item, ukuran (*size*), komponen bundle, kuantitas, dan subtotal.
  - `C_Dashboard_Pelanggan` `--` `M_Pengaturan_Upselling`: Membaca batas persentase kenaikan maksimal dan target upgrade bahan melalui `ProdukModel::getUpsellRecommendations()`.
  - `C_Dashboard_Pelanggan` `--` `M_Produk_Upsell` & `M_Upsell_Log`: Menawarkan peningkatan produk dan mencatat respon terima/tolak upselling.
  - `C_Dashboard_Pelanggan` `--` `M_Ulasan`: Menyimpan ulasan dan rating bintang untuk pesanan berstatus `selesai`.

### 3.4. Modul Payment Gateway Callback (Midtrans)
* **Alur:** Midtrans mengirimkan notifikasi status transaksi via Webhook `POST /api/payment/notification`, dan browser pelanggan dari `V_Checkout` / `V_Bayar_Pesanan` memanggil sinkronisasi `POST /payment/finish`.
* **Keterhubungan:**
  - `V_Checkout`, `V_Bayar_Pesanan` `--` `C_Payment_Callback` *(sinkronisasi frontend Snap JS `payment/finish`)*
  - *(Midtrans Webhook API)* `--` `C_Payment_Callback`
  - `C_Payment_Callback` `--` `M_Pesanan`: Memperbarui status pesanan secara atomik menjadi `lunas` (*settlement*) atau `dibatalkan` (*expire/cancel/deny*).
  - `C_Payment_Callback` `--` `M_Produk`: Memulihkan stok produk otomatis apabila transaksi kadaluarsa/dibatalkan.
  - `C_Payment_Callback` `--` `M_Transaksi_Pembayaran`: Mencatat log transaksi pembayaran Midtrans secara idempoten.

### 3.5. Modul Admin: Dashboard, Operasional & Master Data
* **Alur:** Admin mengelola seluruh operasional toko: ringkasan metrik omzet (`V_Dashboard_Admin`), CRUD produk & bundle (`V_Kelola_Produk`), kategori (`V_Kelola_Kategori`), diskon periode (`V_Kelola_Diskon`), pemrosesan pesanan, resi & sinkronisasi Midtrans (`V_Kelola_Pesanan`), parameter algoritma upselling (`V_Kelola_Upselling`), moderasi ulasan (`V_Kelola_Ulasan`), manajemen akun & role (`V_Kelola_User`), laporan penjualan admin (`V_Laporan_Admin`), pengaturan background (`V_Pengaturan_Website`), serta keamanan 2FA (`V_Keamanan_2FA`).
* **Keterhubungan:**
  - `V_Dashboard_Admin` `--` `C_Admin_Dashboard` `--` (`M_User`, `M_Produk`, `M_Pesanan`)
  - `V_Kelola_Produk` `--` `C_Admin_Produk` `--` (`M_Produk`, `M_Kategori`, `M_Bundle`, `M_Audit_Log`)
  - `V_Kelola_Kategori` `--` `C_Admin_Kategori` `--` (`M_Kategori`, `M_Produk`, `M_Audit_Log`)
  - `V_Kelola_Diskon` `--` `C_Admin_Diskon` `--` (`M_Diskon`, `M_Produk`, `M_Audit_Log`)
  - `V_Kelola_Pesanan` `--` `C_Admin_Pesanan` `--` (`M_Pesanan`, `M_Pesanan_Detail`, `M_Produk`, `M_Transaksi_Pembayaran`, `M_Audit_Log`)
  - `V_Kelola_Upselling` `--` `C_Admin_Upselling` `--` (`M_Pengaturan_Upselling`, `M_Setting`, `M_Audit_Log`)
  - `V_Kelola_Ulasan` `--` `C_Admin_Ulasan` `--` (`M_Ulasan`, `M_Produk`, `M_User`, `M_Audit_Log`)
  - `V_Kelola_User` `--` `C_Admin_User` `--` (`M_User`, `M_Audit_Log`)
  - `V_Laporan_Admin` `--` `C_Admin_Laporan` `--` `M_Pesanan`
  - `V_Pengaturan_Website` `--` `C_Admin_Setting` `--` (`M_Setting`, `M_Audit_Log`)
  - `V_Keamanan_2FA` `--` `C_Security` `--` (`M_User`, `M_Audit_Log`)
  - *Catatan integritas hapus:* Saat menghapus data, `C_Admin_User` juga membersihkan relasi pada tabel `ulasan` serta mengosongkan `pesanan.user_id`, dan `C_Admin_Pesanan` ikut menghapus `ulasan` terkait pesanan tersebut; relasi pembersihan minor ini tidak ditarik garis terpisah demi menjaga keterbacaan diagram.

### 3.6. Modul Owner: Monitoring Eksekutif, Laporan Sah & Keamanan 2FA
* **Alur:** Pemilik brand (*Owner*) memantau omzet sah harian/mingguan/bulanan (`V_Dashboard_Owner`), memfilter rekapitulasi penjualan per rentang tanggal (`V_Laporan_Owner`), mencetak laporan fisik (`V_Cetak_Laporan_Owner`), serta mengelola 2FA akun (`V_Keamanan_2FA`).
* **Keterhubungan:**
  - `V_Dashboard_Owner` `--` `C_Owner_Dashboard` `--` (`M_Pesanan`, `M_Produk`, `M_User`)
  - `V_Laporan_Owner` & `V_Cetak_Laporan_Owner` `--` `C_Owner_Laporan` `--` `M_Pesanan`
  - `V_Keamanan_2FA` `--` `C_Security` `--` (`M_User`, `M_Audit_Log`)

---

## 4. Kode PlantUML Full System (Robustness Diagram MVC — 34V / 17C / 15M)

Diagram di bawah ini menyajikan seluruh arsitektur sistem secara komprehensif dalam satu kesatuan diagram ortogonal 3 kolom:
- **Kiri:** Elemen `boundary` (**34 antarmuka view aktif**)
- **Tengah:** Elemen `control` (**17 controller aktif**)
- **Kanan:** Elemen `entity` (**15 model & tabel basis data**)

> **Tips untuk laporan/skripsi:** Karena diagram gabungan memiliki banyak relasi silang, untuk keterbacaan optimal di dokumen cetak gunakan juga versi pecahan per modul di [robustness_diagram_modular.md](robustness_diagram_modular.md) atau file grafis siap edit di [robustness_diagram.drawio](robustness_diagram.drawio).

```plantuml
@startuml Robustness_Diagram_MVC_Street_Culture
left to right direction
skinparam linetype polyline
skinparam nodesep 32
skinparam ranksep 160
skinparam dpi 150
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
' KOLOM 1: PRESENTATION LAYER (BOUNDARY / V_) — 34 VIEWS
' ==============================================================================
package "Kolom 1: Boundary (Views)" as P_Boundary {
    boundary "V_Login\n(website/login)" as V_Login
    boundary "V_Register\n(website/register)" as V_Register
    boundary "V_Lupa_Password\n(website/forgot_password)" as V_Lupa_Password
    boundary "V_Reset_Password\n(website/reset_password)" as V_Reset_Password
    boundary "V_Verifikasi_2FA\n(website/verify_2fa)" as V_Verifikasi_2FA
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
    boundary "V_Keamanan_2FA\n(security/totp_setup)" as V_Keamanan_2FA
    boundary "V_Dashboard_Owner\n(owner/dashboard)" as V_Dashboard_Owner
    boundary "V_Laporan_Owner\n(owner/laporan)" as V_Laporan_Owner
    boundary "V_Cetak_Laporan_Owner\n(owner/laporan_print)" as V_Cetak_Laporan_Owner
}

' ==============================================================================
' KOLOM 2: APPLICATION CONTROL LAYER (CONTROL / C_) — 17 CONTROLLERS
' ==============================================================================
package "Kolom 2: Control (Controllers)" as P_Control {
    control "C_Auth\n(AuthController)" as C_Auth
    control "C_Security\n(SecurityController)" as C_Security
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
' KOLOM 3: DATA & PERSISTENCE LAYER (ENTITY / M_) — 15 ENTITIES
' ==============================================================================
package "Kolom 3: Entity (Models & Tables)" as P_Entity {
    entity "M_User\n(UserModel / users)" as M_User
    entity "M_Password_Reset\n(Query Builder / password_resets)" as M_Password_Reset
    entity "M_Audit_Log\n(audit_helper / audit_log)" as M_Audit_Log
    entity "M_Produk\n(ProdukModel / produk)" as M_Produk
    entity "M_Kategori\n(KategoriModel / kategori)" as M_Kategori
    entity "M_Bundle\n(BundleModel / produk_bundle)" as M_Bundle
    entity "M_Diskon\n(DiskonModel / diskon & diskon_produk)" as M_Diskon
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
V_Lupa_Password -- C_Auth
V_Reset_Password -- C_Auth
V_Verifikasi_2FA -- C_Auth

V_Beranda -- C_Home
V_Katalog -- C_Home
V_Detail_Produk -- C_Home
V_Detail_Bundle -- C_Home
V_About -- C_Home
V_Contact -- C_Home
V_Design -- C_Home

V_Keranjang -- C_Dashboard_Pelanggan
V_Checkout -- C_Dashboard_Pelanggan
V_Checkout -- C_Payment_Callback
V_Bayar_Pesanan -- C_Dashboard_Pelanggan
V_Bayar_Pesanan -- C_Payment_Callback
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
V_Keamanan_2FA -- C_Security

V_Dashboard_Owner -- C_Owner_Dashboard
V_Laporan_Owner -- C_Owner_Laporan
V_Cetak_Laporan_Owner -- C_Owner_Laporan

' ==============================================================================
' RELASI 2: CONTROL (C_) KE ENTITY (M_)
' ==============================================================================
C_Auth -- M_User
C_Auth -- M_Password_Reset

C_Security -- M_User
C_Security -- M_Audit_Log

C_Home -- M_Produk
C_Home -- M_Kategori
C_Home -- M_Bundle
C_Home -- M_Diskon
C_Home -- M_Ulasan

C_Dashboard_Pelanggan -- M_User
C_Dashboard_Pelanggan -- M_Produk
C_Dashboard_Pelanggan -- M_Bundle
C_Dashboard_Pelanggan -- M_Diskon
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
C_Admin_Produk -- M_Audit_Log

C_Admin_Kategori -- M_Kategori
C_Admin_Kategori -- M_Produk
C_Admin_Kategori -- M_Audit_Log

C_Admin_Diskon -- M_Diskon
C_Admin_Diskon -- M_Produk
C_Admin_Diskon -- M_Audit_Log

C_Admin_Pesanan -- M_Pesanan
C_Admin_Pesanan -- M_Pesanan_Detail
C_Admin_Pesanan -- M_Produk
C_Admin_Pesanan -- M_Transaksi_Pembayaran
C_Admin_Pesanan -- M_Audit_Log

C_Admin_Upselling -- M_Pengaturan_Upselling
C_Admin_Upselling -- M_Setting
C_Admin_Upselling -- M_Audit_Log

C_Admin_Ulasan -- M_Ulasan
C_Admin_Ulasan -- M_Produk
C_Admin_Ulasan -- M_User
C_Admin_Ulasan -- M_Audit_Log

C_Admin_User -- M_User
C_Admin_User -- M_Audit_Log

C_Admin_Laporan -- M_Pesanan

C_Admin_Setting -- M_Setting
C_Admin_Setting -- M_Audit_Log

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
2. **Keterlacakan Penuh (Full Traceability):** Setiap dari 34 Boundary, 17 Control, dan 15 Entity memiliki padanan kode nyata di `app/Views/`, `app/Controllers/`, `app/Models/`, dan `app/Helpers/`.
3. **Standar Notasi Ortogonal:** Format diagram siap pakai (*ready to render*) di berbagai penampil PlantUML, VS Code Extension, maupun Draw.io ([robustness_diagram.drawio](robustness_diagram.drawio)).
