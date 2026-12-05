# Robustness Diagram MVC (Cara 1: Versi Ringkas — Core Flow Only)
## Sistem E-Commerce Street Culture

Dokumen ini menyajikan versi **sederhana dan ringkas** (*Core Flow Only*) dari arsitektur **Robustness Diagram bergaya MVC** pada proyek e-commerce **Street Culture**. Versi ini menyaring elemen pendukung/statis agar diagram hanya berfokus pada **alur bisnis inti** (Autentikasi, Katalog, Keranjang, Checkout & Midtrans, Upselling Pasca-Order, Riwayat/Ulasan, Operasional Inti Admin, dan Laporan Owner).

> Untuk audit menyeluruh 1-on-1 terhadap seluruh file di codebase, lihat [robustness_diagram.md](robustness_diagram.md).

---

## 1. Aturan Penyederhanaan yang Diterapkan

1. **Eliminasi Halaman Statis & Pengaturan Minor:**
   - Menghilangkan halaman statis tanpa model (`V_About`, `V_Contact`, `V_Design`) serta halaman utilitas sekunder (`V_Pengaturan_Website`, `V_Akun_Pelanggan`, `V_Kelola_Kategori`, `V_Kelola_Diskon`, `V_Kelola_Ulasan`, `V_Kelola_User`, `V_Laporan_Admin`, `V_Dashboard_Admin`).
2. **Pengelompokan View & Entity dalam Satu Alur:**
   - `V_Auth` mewakili `login.php` dan `register.php`.
   - `V_Katalog` mewakili `index.php` (Beranda) dan `catalog.php` (Katalog & Kategori).
   - `V_Detail_Produk` mewakili `product_detail.php` dan `bundle/detail.php`.
   - `V_Checkout_Bayar` mewakili `checkout.php` dan `order_pay.php`.
   - `V_Riwayat_Lacak` mewakili `riwayat_pesanan.php`, `lacak_pesanan.php`, dan `lihat_resi.php`.
   - `V_Laporan_Owner` mewakili `owner/dashboard.php`, `owner/laporan.php`, dan `owner/laporan_print.php`.
   - `M_Produk` mencakup data produk utama beserta relasi kategori, bundle, dan diskon (`ProdukModel`, `KategoriModel`, `BundleModel`, `DiskonModel`).
   - `M_Pesanan` mencakup header pesanan beserta item detailnya (`PesananModel`, `PesananDetailModel`).
   - `M_Upselling` menyatukan konfigurasi, data produk upsell, dan log respon (`PengaturanUpsellingModel`, `ProdukUpsellModel`, `UpsellLogModel`).
3. **Standar Robustness Diagram Tetap Dipertahankan:**
   - Tanpa Actor, 3 kolom berurutan (`V_` $\rightarrow$ `C_` $\rightarrow$ `M_`), `Boundary` tidak terhubung langsung ke `Entity`, konektor garis siku ortogonal (`--`) tanpa panah.

---

## 2. Tabel Pemetaan MVC Ringkas (Core Traceability Matrix)

| Boundary (V_) | Lokasi File View (Representasi Kode) | Control (C_) | Lokasi File Controller | Entity (M_) | Lokasi Model/Tabel (Representasi Kode) |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `V_Auth` | `app/Views/website/login.php`, `register.php` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Katalog` | `app/Views/website/index.php`, `catalog.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php`, `KategoriModel.php` (`produk`, `kategori`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php`, `app/Views/bundle/detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Produk` | `app/Models/ProdukModel.php`, `BundleModel.php` (`produk`, `produk_bundle`) |
| `V_Detail_Produk` | `app/Views/website/product_detail.php` | `C_Home` | `app/Controllers/Home.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (`ulasan`) |
| `V_Keranjang` | `app/Views/website/cart.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php`, `BundleModel.php` (`produk`, `produk_bundle`) |
| `V_Checkout_Bayar` | `app/Views/website/checkout.php`, `order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_User` | `app/Models/UserModel.php` (`users`) |
| `V_Checkout_Bayar` | `app/Views/website/checkout.php`, `order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php`, `BundleModel.php` (`produk`, `produk_bundle`) |
| `V_Checkout_Bayar` | `app/Views/website/checkout.php`, `order_pay.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php`, `PesananDetailModel.php` (`pesanan`, `pesanan_detail`) |
| `V_Checkout_Bayar` | `app/Views/website/checkout.php`, `order_pay.php` *(callback `payment/finish`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |
| `V_Checkout_Bayar` | `app/Views/website/checkout.php`, `order_pay.php` *(callback `payment/finish`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Checkout_Bayar` | `app/Views/website/checkout.php`, `order_pay.php` *(callback `payment/finish`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Transaksi_Pembayaran` | `app/Models/TransaksiPembayaranModel.php` (`transaksi_pembayaran`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php`, `PesananDetailModel.php` (`pesanan`, `pesanan_detail`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Upselling` | `PengaturanUpsellingModel.php`, `ProdukUpsellModel.php`, `UpsellLogModel.php` |
| `V_Riwayat_Lacak` | `app/Views/website/riwayat_pesanan.php`, `lacak_pesanan.php`, `lihat_resi.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php`, `PesananDetailModel.php` (`pesanan`, `pesanan_detail`) |
| `V_Riwayat_Lacak` | `app/Views/website/riwayat_pesanan.php` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `M_Ulasan` | `app/Models/UlasanModel.php` (`ulasan`) |
| `V_Kelola_Produk` | `app/Views/admin/produk/index.php` | `C_Admin_Produk` | `app/Controllers/admin/ProdukController.php` | `M_Produk` | `app/Models/ProdukModel.php`, `KategoriModel.php`, `BundleModel.php` |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Pesanan` | `app/Models/PesananModel.php`, `PesananDetailModel.php` (`pesanan`, `pesanan_detail`) |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Produk` | `app/Models/ProdukModel.php` (`produk`) |
| `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `M_Transaksi_Pembayaran` | `app/Models/TransaksiPembayaranModel.php` (`transaksi_pembayaran`) |
| `V_Kelola_Upselling` | `app/Views/admin/upselling/index.php` | `C_Admin_Upselling` | `app/Controllers/admin/UpsellingController.php` | `M_Upselling` | `app/Models/PengaturanUpsellingModel.php` (`pengaturan_upselling`) |
| `V_Laporan_Owner` | `app/Views/owner/dashboard.php`, `laporan.php`, `laporan_print.php` | `C_Owner_Laporan` | `app/Controllers/owner/LaporanController.php`, `DashboardController.php` | `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) |

---

## 3. Rincian Alur Inti Sistem

1. **Autentikasi (`V_Auth -- C_Auth -- M_User`):**
   Menangani proses login, registrasi akun baru, dan validasi sesi pengguna.
2. **Eksplorasi Katalog (`V_Katalog`, `V_Detail_Produk` `--` `C_Home` `--` `M_Produk`, `M_Ulasan`):**
   Menampilkan daftar produk, pencarian/pengurutan harga, detail varian & bundle, serta ulasan pembeli.
3. **Transaksi & Pembayaran (`V_Keranjang`, `V_Checkout_Bayar` `--` `C_Dashboard_Pelanggan` / `C_Payment_Callback` `--` `M_User`, `M_Produk`, `M_Pesanan`, `M_Transaksi_Pembayaran`):**
   Mengelola keranjang belanja, pembuatan pesanan + token Snap Midtrans, sinkronisasi status `lunas` melalui `payment/finish` maupun webhook `api/payment/notification`, dan pengembalian stok otomatis saat kadaluarsa/batal.
4. **Upselling & Pasca-Order (`V_Pesanan_Sukses`, `V_Riwayat_Lacak` `--` `C_Dashboard_Pelanggan` `--` `M_Pesanan`, `M_Produk`, `M_Upselling`, `M_Ulasan`):**
   Menghitung rekomendasi upgrade produk sesuai batas persentase kenaikan maksimal di `order_success`, mencatat respon upselling, melacak resi pengiriman, dan mengirim ulasan produk.
5. **Operasional Admin (`V_Kelola_Produk`, `V_Kelola_Pesanan`, `V_Kelola_Upselling` `--` `C_Admin_Produk`, `C_Admin_Pesanan`, `C_Admin_Upselling` `--` `M_Produk`, `M_Pesanan`, `M_Transaksi_Pembayaran`, `M_Upselling`):**
   Mengelola data katalog/bundle, memproses status pesanan & input resi, serta mengatur parameter algoritma upselling.
6. **Pelaporan Eksekutif Owner (`V_Laporan_Owner -- C_Owner_Laporan -- M_Pesanan`):**
   Memantau ringkasan pendapatan sah (`lunas`, `proses`, `dikirim`, `selesai`) dan mencetak laporan penjualan.

---

## 4. Kode PlantUML (Versi Ringkas 11V - 8C - 6M)

```plantuml
@startuml Robustness_Diagram_MVC_Ringkas
left to right direction
skinparam linetype ortho
skinparam packageStyle rectangle
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 12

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
' KOLOM 1: BOUNDARY (V_) - 11 VIEW INTI
' ==============================================================================
package "Kolom 1: Boundary (Views Inti)" as P_Boundary {
    boundary "V_Auth\n(login / register)" as V_Auth
    boundary "V_Katalog\n(index / catalog)" as V_Katalog
    boundary "V_Detail_Produk\n(product_detail / bundle)" as V_Detail_Produk
    boundary "V_Keranjang\n(website/cart)" as V_Keranjang
    boundary "V_Checkout_Bayar\n(checkout / order_pay)" as V_Checkout_Bayar
    boundary "V_Pesanan_Sukses\n(website/order_success)" as V_Pesanan_Sukses
    boundary "V_Riwayat_Lacak\n(riwayat / lacak / resi)" as V_Riwayat_Lacak
    boundary "V_Kelola_Produk\n(admin/produk)" as V_Kelola_Produk
    boundary "V_Kelola_Pesanan\n(admin/pesanan)" as V_Kelola_Pesanan
    boundary "V_Kelola_Upselling\n(admin/upselling)" as V_Kelola_Upselling
    boundary "V_Laporan_Owner\n(owner/dashboard & laporan)" as V_Laporan_Owner
}

' ==============================================================================
' KOLOM 2: CONTROL (C_) - 8 CONTROLLER INTI
' ==============================================================================
package "Kolom 2: Control (Controllers Inti)" as P_Control {
    control "C_Auth\n(AuthController)" as C_Auth
    control "C_Home\n(Home)" as C_Home
    control "C_Dashboard_Pelanggan\n(website/DashboardController)" as C_Dashboard_Pelanggan
    control "C_Payment_Callback\n(PaymentCallbackController)" as C_Payment_Callback
    control "C_Admin_Produk\n(admin/ProdukController)" as C_Admin_Produk
    control "C_Admin_Pesanan\n(admin/PesananController)" as C_Admin_Pesanan
    control "C_Admin_Upselling\n(admin/UpsellingController)" as C_Admin_Upselling
    control "C_Owner_Laporan\n(owner/Laporan & Dashboard)" as C_Owner_Laporan
}

' ==============================================================================
' KOLOM 3: ENTITY (M_) - 6 MODEL INTI
' ==============================================================================
package "Kolom 3: Entity (Models & Tables Inti)" as P_Entity {
    entity "M_User\n(users)" as M_User
    entity "M_Produk\n(produk, kategori, bundle)" as M_Produk
    entity "M_Pesanan\n(pesanan, pesanan_detail)" as M_Pesanan
    entity "M_Transaksi_Pembayaran\n(transaksi_pembayaran)" as M_Transaksi_Pembayaran
    entity "M_Upselling\n(pengaturan, produk_upsell, log)" as M_Upselling
    entity "M_Ulasan\n(ulasan)" as M_Ulasan
}

' ==============================================================================
' RELASI BOUNDARY (V_) -- CONTROL (C_)
' ==============================================================================
V_Auth -- C_Auth

V_Katalog -- C_Home
V_Detail_Produk -- C_Home

V_Keranjang -- C_Dashboard_Pelanggan
V_Checkout_Bayar -- C_Dashboard_Pelanggan
V_Checkout_Bayar -- C_Payment_Callback
V_Pesanan_Sukses -- C_Dashboard_Pelanggan
V_Riwayat_Lacak -- C_Dashboard_Pelanggan

V_Kelola_Produk -- C_Admin_Produk
V_Kelola_Pesanan -- C_Admin_Pesanan
V_Kelola_Upselling -- C_Admin_Upselling

V_Laporan_Owner -- C_Owner_Laporan

' ==============================================================================
' RELASI CONTROL (C_) -- ENTITY (M_)
' ==============================================================================
C_Auth -- M_User

C_Home -- M_Produk
C_Home -- M_Ulasan

C_Dashboard_Pelanggan -- M_User
C_Dashboard_Pelanggan -- M_Produk
C_Dashboard_Pelanggan -- M_Pesanan
C_Dashboard_Pelanggan -- M_Upselling
C_Dashboard_Pelanggan -- M_Ulasan

C_Payment_Callback -- M_Pesanan
C_Payment_Callback -- M_Produk
C_Payment_Callback -- M_Transaksi_Pembayaran

C_Admin_Produk -- M_Produk

C_Admin_Pesanan -- M_Pesanan
C_Admin_Pesanan -- M_Produk
C_Admin_Pesanan -- M_Transaksi_Pembayaran

C_Admin_Upselling -- M_Upselling

C_Owner_Laporan -- M_Pesanan

@enduml
```
