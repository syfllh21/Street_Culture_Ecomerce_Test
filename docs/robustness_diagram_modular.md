# Robustness Diagram MVC (Cara 2: Versi Modular — Pecah per Modul)
## Sistem E-Commerce Street Culture

Dokumen ini menyajikan arsitektur **Robustness Diagram bergaya MVC** yang **100% mempertahankan seluruh elemen asli kode terkini** (34 View aktif di `app/Views/`, 17 Controller aktif di `app/Controllers/`, dan 15 Entity di `app/Models/` & Query Builder/Helper), tetapi dipecah menjadi **4 diagram terfokus per peran & modul** agar garis relasi tetap rapi, mudah dibaca, dan tidak bertumpuk dalam satu kanvas besar.

> Untuk daftar tabel Traceability Matrix lengkap dan versi diagram gabungan, lihat [robustness_diagram.md](robustness_diagram.md).

---

## Pembagian Modul Diagram

1. **Diagram 1 — Autentikasi, Keamanan 2FA & Katalog Publik (Guest):** `AuthController`, `Home`.
2. **Diagram 2 — Keranjang, Transaksi, Pembayaran Midtrans & Upselling (Pelanggan):** `Website\DashboardController`, `PaymentCallbackController`.
3. **Diagram 3 — Manajemen Operasional, Master Data & Keamanan 2FA (Admin):** Seluruh controller di `app/Controllers/Admin/` + `SecurityController`.
4. **Diagram 4 — Monitoring Eksekutif, Pelaporan & Keamanan 2FA (Owner):** `Owner\DashboardController`, `Owner\LaporanController`, `SecurityController`.

Seluruh diagram mematuhi aturan MVC 3 kolom: **Boundary (`V_`)** di kiri `--` **Control (`C_`)** di tengah `--` **Entity (`M_`)** di kanan, tanpa konektor langsung dari `V_` ke `M_`.

---

## Diagram 1: Modul Autentikasi & Katalog Publik (Guest)

Mencakup alur login, registrasi, lupa/reset password, verifikasi 2FA TOTP, serta penjelajahan halaman utama, katalog/kategori, detail produk (dengan diskon aktif & ulasan), paket bundle, dan halaman informasi statis.

```plantuml
@startuml Robustness_Modul_1_Auth_Publik
left to right direction
skinparam linetype polyline
skinparam nodesep 30
skinparam ranksep 130
skinparam dpi 150
skinparam packageStyle rectangle
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 12

skinparam boundary {
    BackgroundColor #FFFFFF
    BorderColor #111111
}
skinparam control {
    BackgroundColor #F8F9FA
    BorderColor #222222
}
skinparam entity {
    BackgroundColor #FFFFFF
    BorderColor #333333
}

package "Kolom 1: Boundary (V_)" {
    boundary "V_Login\n(website/login.php)" as V_Login
    boundary "V_Register\n(website/register.php)" as V_Register
    boundary "V_Lupa_Password\n(website/forgot_password.php)" as V_Lupa_Password
    boundary "V_Reset_Password\n(website/reset_password.php)" as V_Reset_Password
    boundary "V_Verifikasi_2FA\n(website/verify_2fa.php)" as V_Verifikasi_2FA
    boundary "V_Beranda\n(website/index.php)" as V_Beranda
    boundary "V_Katalog\n(website/catalog.php)" as V_Katalog
    boundary "V_Detail_Produk\n(website/product_detail.php)" as V_Detail_Produk
    boundary "V_Detail_Bundle\n(bundle/detail.php)" as V_Detail_Bundle
    boundary "V_About\n(website/about.php)" as V_About
    boundary "V_Contact\n(website/contact.php)" as V_Contact
    boundary "V_Design\n(website/design.php)" as V_Design
}

package "Kolom 2: Control (C_)" {
    control "C_Auth\n(AuthController.php)" as C_Auth
    control "C_Home\n(Home.php)" as C_Home
}

package "Kolom 3: Entity (M_)" {
    entity "M_User\n(UserModel / users)" as M_User
    entity "M_Password_Reset\n(password_resets)" as M_Password_Reset
    entity "M_Produk\n(ProdukModel / produk)" as M_Produk
    entity "M_Kategori\n(KategoriModel / kategori)" as M_Kategori
    entity "M_Bundle\n(BundleModel / produk_bundle)" as M_Bundle
    entity "M_Diskon\n(DiskonModel / diskon & diskon_produk)" as M_Diskon
    entity "M_Ulasan\n(UlasanModel / ulasan)" as M_Ulasan
}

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

C_Auth -- M_User
C_Auth -- M_Password_Reset

C_Home -- M_Produk
C_Home -- M_Kategori
C_Home -- M_Bundle
C_Home -- M_Diskon
C_Home -- M_Ulasan
@enduml
```

---

## Diagram 2: Modul Transaksi, Pembayaran Midtrans & Upselling (Pelanggan)

Mencakup alur belanja pelanggan terautentikasi: keranjang, checkout (dengan diskon aktif & paket bundle), pembayaran ulang via Midtrans Snap (`POST dashboard/bayar/{id}`), sinkronisasi callback `payment/finish` & webhook `api/payment/notification`, halaman sukses dengan rekomendasi upselling, riwayat pesanan, pelacakan resi, ulasan produk, dan ubah profil/kata sandi di akun pelanggan.

```plantuml
@startuml Robustness_Modul_2_Pelanggan_Payment
left to right direction
skinparam linetype polyline
skinparam nodesep 30
skinparam ranksep 130
skinparam dpi 150
skinparam packageStyle rectangle
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 12

skinparam boundary {
    BackgroundColor #FFFFFF
    BorderColor #111111
}
skinparam control {
    BackgroundColor #F8F9FA
    BorderColor #222222
}
skinparam entity {
    BackgroundColor #FFFFFF
    BorderColor #333333
}

package "Kolom 1: Boundary (V_)" {
    boundary "V_Keranjang\n(website/cart.php)" as V_Keranjang
    boundary "V_Checkout\n(website/checkout.php)" as V_Checkout
    boundary "V_Bayar_Pesanan\n(website/order_pay.php)" as V_Bayar_Pesanan
    boundary "V_Pesanan_Sukses\n(website/order_success.php)" as V_Pesanan_Sukses
    boundary "V_Riwayat_Pesanan\n(website/riwayat_pesanan.php)" as V_Riwayat_Pesanan
    boundary "V_Lacak_Pesanan\n(website/lacak_pesanan.php)" as V_Lacak_Pesanan
    boundary "V_Lihat_Resi\n(website/lihat_resi.php)" as V_Lihat_Resi
    boundary "V_Akun_Pelanggan\n(website/account.php)" as V_Akun_Pelanggan
}

package "Kolom 2: Control (C_)" {
    control "C_Dashboard_Pelanggan\n(Website\\DashboardController.php)" as C_Dashboard_Pelanggan
    control "C_Payment_Callback\n(PaymentCallbackController.php)" as C_Payment_Callback
}

package "Kolom 3: Entity (M_)" {
    entity "M_User\n(UserModel / users)" as M_User
    entity "M_Produk\n(ProdukModel / produk)" as M_Produk
    entity "M_Bundle\n(BundleModel / produk_bundle)" as M_Bundle
    entity "M_Diskon\n(DiskonModel / diskon & diskon_produk)" as M_Diskon
    entity "M_Pesanan\n(PesananModel / pesanan)" as M_Pesanan
    entity "M_Pesanan_Detail\n(PesananDetailModel / pesanan_detail)" as M_Pesanan_Detail
    entity "M_Pengaturan_Upselling\n(PengaturanUpsellingModel)" as M_Pengaturan_Upselling
    entity "M_Produk_Upsell\n(ProdukUpsellModel / produk_upsell)" as M_Produk_Upsell
    entity "M_Upsell_Log\n(UpsellLogModel / upsell_log)" as M_Upsell_Log
    entity "M_Transaksi_Pembayaran\n(TransaksiPembayaranModel)" as M_Transaksi_Pembayaran
    entity "M_Ulasan\n(UlasanModel / ulasan)" as M_Ulasan
}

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
@enduml
```

---

## Diagram 3: Modul Manajemen Operasional, Master Data & Keamanan 2FA (Admin)

Mencakup 10 modul panel admin (`app/Controllers/Admin/`) ditambah modul keamanan 2FA (`SecurityController`), lengkap dengan pencatatan `M_Audit_Log` untuk setiap aksi perubahan data admin.

```plantuml
@startuml Robustness_Modul_3_Admin
left to right direction
skinparam linetype polyline
skinparam nodesep 30
skinparam ranksep 130
skinparam dpi 150
skinparam packageStyle rectangle
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 12

skinparam boundary {
    BackgroundColor #FFFFFF
    BorderColor #111111
}
skinparam control {
    BackgroundColor #F8F9FA
    BorderColor #222222
}
skinparam entity {
    BackgroundColor #FFFFFF
    BorderColor #333333
}

package "Kolom 1: Boundary (V_)" {
    boundary "V_Dashboard_Admin\n(admin/dashboard.php)" as V_Dashboard_Admin
    boundary "V_Kelola_Produk\n(admin/produk/index.php)" as V_Kelola_Produk
    boundary "V_Kelola_Kategori\n(admin/kategori/index.php)" as V_Kelola_Kategori
    boundary "V_Kelola_Diskon\n(admin/diskon/index.php)" as V_Kelola_Diskon
    boundary "V_Kelola_Pesanan\n(admin/pesanan/index.php)" as V_Kelola_Pesanan
    boundary "V_Kelola_Upselling\n(admin/upselling/index.php)" as V_Kelola_Upselling
    boundary "V_Kelola_Ulasan\n(admin/ulasan/index.php)" as V_Kelola_Ulasan
    boundary "V_Kelola_User\n(admin/user/index.php)" as V_Kelola_User
    boundary "V_Laporan_Admin\n(admin/laporan/index.php)" as V_Laporan_Admin
    boundary "V_Pengaturan_Website\n(admin/settings/index.php)" as V_Pengaturan_Website
    boundary "V_Keamanan_2FA\n(security/totp_setup.php)" as V_Keamanan_2FA
}

package "Kolom 2: Control (C_)" {
    control "C_Admin_Dashboard\n(Admin\\DashboardController.php)" as C_Admin_Dashboard
    control "C_Admin_Produk\n(Admin\\ProdukController.php)" as C_Admin_Produk
    control "C_Admin_Kategori\n(Admin\\KategoriController.php)" as C_Admin_Kategori
    control "C_Admin_Diskon\n(Admin\\DiskonController.php)" as C_Admin_Diskon
    control "C_Admin_Pesanan\n(Admin\\PesananController.php)" as C_Admin_Pesanan
    control "C_Admin_Upselling\n(Admin\\UpsellingController.php)" as C_Admin_Upselling
    control "C_Admin_Ulasan\n(Admin\\UlasanController.php)" as C_Admin_Ulasan
    control "C_Admin_User\n(Admin\\UserController.php)" as C_Admin_User
    control "C_Admin_Laporan\n(Admin\\LaporanController.php)" as C_Admin_Laporan
    control "C_Admin_Setting\n(Admin\\SettingController.php)" as C_Admin_Setting
    control "C_Security\n(SecurityController.php)" as C_Security
}

package "Kolom 3: Entity (M_)" {
    entity "M_User\n(UserModel / users)" as M_User
    entity "M_Produk\n(ProdukModel / produk)" as M_Produk
    entity "M_Kategori\n(KategoriModel / kategori)" as M_Kategori
    entity "M_Bundle\n(BundleModel / produk_bundle)" as M_Bundle
    entity "M_Diskon\n(DiskonModel / diskon & diskon_produk)" as M_Diskon
    entity "M_Pesanan\n(PesananModel / pesanan)" as M_Pesanan
    entity "M_Pesanan_Detail\n(PesananDetailModel / pesanan_detail)" as M_Pesanan_Detail
    entity "M_Transaksi_Pembayaran\n(TransaksiPembayaranModel)" as M_Transaksi_Pembayaran
    entity "M_Pengaturan_Upselling\n(PengaturanUpsellingModel)" as M_Pengaturan_Upselling
    entity "M_Ulasan\n(UlasanModel / ulasan)" as M_Ulasan
    entity "M_Setting\n(SettingModel / settings)" as M_Setting
    entity "M_Audit_Log\n(audit_helper / audit_log)" as M_Audit_Log
}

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

C_Security -- M_User
C_Security -- M_Audit_Log
@enduml
```

---

## Diagram 4: Modul Monitoring Eksekutif, Pelaporan & Keamanan 2FA (Owner)

Mencakup pemantauan ringkasan omzet harian/mingguan/bulanan, filter dan pencetakan laporan penjualan sah (`lunas`, `proses`, `dikirim`, `selesai`), serta pengaturan autentikasi dua faktor (2FA TOTP) untuk akun Owner.

```plantuml
@startuml Robustness_Modul_4_Owner
left to right direction
skinparam linetype polyline
skinparam nodesep 30
skinparam ranksep 130
skinparam dpi 150
skinparam packageStyle rectangle
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 12

skinparam boundary {
    BackgroundColor #FFFFFF
    BorderColor #111111
}
skinparam control {
    BackgroundColor #F8F9FA
    BorderColor #222222
}
skinparam entity {
    BackgroundColor #FFFFFF
    BorderColor #333333
}

package "Kolom 1: Boundary (V_)" {
    boundary "V_Dashboard_Owner\n(owner/dashboard.php)" as V_Dashboard_Owner
    boundary "V_Laporan_Owner\n(owner/laporan.php)" as V_Laporan_Owner
    boundary "V_Cetak_Laporan_Owner\n(owner/laporan_print.php)" as V_Cetak_Laporan_Owner
    boundary "V_Keamanan_2FA\n(security/totp_setup.php)" as V_Keamanan_2FA
}

package "Kolom 2: Control (C_)" {
    control "C_Owner_Dashboard\n(Owner\\DashboardController.php)" as C_Owner_Dashboard
    control "C_Owner_Laporan\n(Owner\\LaporanController.php)" as C_Owner_Laporan
    control "C_Security\n(SecurityController.php)" as C_Security
}

package "Kolom 3: Entity (M_)" {
    entity "M_Pesanan\n(PesananModel / pesanan)" as M_Pesanan
    entity "M_Produk\n(ProdukModel / produk)" as M_Produk
    entity "M_User\n(UserModel / users)" as M_User
    entity "M_Audit_Log\n(audit_helper / audit_log)" as M_Audit_Log
}

V_Dashboard_Owner -- C_Owner_Dashboard
V_Laporan_Owner -- C_Owner_Laporan
V_Cetak_Laporan_Owner -- C_Owner_Laporan
V_Keamanan_2FA -- C_Security

C_Owner_Dashboard -- M_Pesanan
C_Owner_Dashboard -- M_Produk
C_Owner_Dashboard -- M_User

C_Owner_Laporan -- M_Pesanan

C_Security -- M_User
C_Security -- M_Audit_Log
@enduml
```
