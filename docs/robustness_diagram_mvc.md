# Dokumentasi Robustness Diagram MVC (Satu Gambar Utuh)
## Sistem E-Commerce Street Culture

Dokumen ini menyajikan **satu gambar utuh Robustness Diagram bergaya MVC (*Model-View-Controller*)** yang 100% sesuai dengan struktur kode aktual CodeIgniter 4 pada proyek **Street Culture**:

- **Kolom 1 — Boundary (`V_`):** diambil **per folder** di `app/Views/` (**14 folder View** — mencakup `bundle/`, `website/`, `security/`, `admin/`, 9 subfolder fitur `admin/*/`, dan `owner/`).
- **Kolom 2 — Control (`C_`):** diambil **per file** di `app/Controllers/` (**17 file Controller aktif**).
- **Kolom 3 — Entity (`M_`):** diambil **per file** di `app/Models/` & `app/Helpers/` (**13 file Model** + tabel `password_resets` + `audit_helper.php` = **15 Entity**).

---

## 1. Aturan Arsitektur Robustness MVC

1. **Struktur 3 Kolom Berurutan (Tanpa Actor):**
   - **Kolom 1 (Kiri) — Boundary (`V_`):** Folder tampilan di `app/Views/` *(folder pembungkus `layouts/`, `partials/`, dan `errors/` tidak dijadikan node bisnis terpisah)*.
   - **Kolom 2 (Tengah) — Control (`C_`):** Seluruh file Controller aktif di `app/Controllers/` *(tidak termasuk kelas induk abstrak `BaseController.php`)*.
   - **Kolom 3 (Kanan) — Entity (`M_`):** Seluruh file Model di `app/Models/` beserta entitas tabel sistem (`password_resets` dan `audit_log`).
2. **Integritas MVC (*Separation of Concerns*):**
   - `Boundary (V_)` hanya terhubung ke `Control (C_)`.
   - `Control (C_)` mengeksekusi logika bisnis dan berinteraksi dengan `Entity (M_)`.
   - **Tidak ada relasi langsung antara `Boundary (V_)` dan `Entity (M_)`.**

---

## 2. Tabel Pemetaan MVC (Traceability Matrix)

| Boundary (`V_` — Per Folder) | Folder View | Control (`C_` — Per File) | File Controller | Entity (`M_` — Per File Model / Tabel) |
| :--- | :--- | :--- | :--- | :--- |
| `V_Bundle` | `app/Views/bundle/` | `C_Home` | `app/Controllers/Home.php` | `M_Produk`, `M_Kategori`, `M_Bundle`, `M_Diskon` |
| `V_Website` | `app/Views/website/` | `C_Home` | `app/Controllers/Home.php` | `M_Produk`, `M_Kategori`, `M_Bundle`, `M_Diskon`, `M_Ulasan` |
| `V_Website` | `app/Views/website/` | `C_Auth` | `app/Controllers/AuthController.php` | `M_User`, `M_Password_Reset` |
| `V_Website` | `app/Views/website/` | `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `M_User`, `M_Produk`, `M_Bundle`, `M_Diskon`, `M_Pesanan`, `M_Pesanan_Detail`, `M_Pengaturan_Upselling`, `M_Produk_Upsell`, `M_Upsell_Log`, `M_Ulasan` |
| `V_Website` | `app/Views/website/` *(Snap callback `payment/finish`)* | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `M_Pesanan`, `M_Produk`, `M_Transaksi_Pembayaran` |
| `V_Security` | `app/Views/security/` | `C_Security` | `app/Controllers/SecurityController.php` | `M_User`, `M_Audit_Log` |
| `V_Admin_Dashboard` | `app/Views/admin/` (`dashboard.php`) | `C_Admin_Dashboard` | `app/Controllers/Admin/DashboardController.php` | `M_User`, `M_Produk`, `M_Pesanan` |
| `V_Admin_Produk` | `app/Views/admin/produk/` | `C_Admin_Produk` | `app/Controllers/Admin/ProdukController.php` | `M_Produk`, `M_Kategori`, `M_Bundle`, `M_Audit_Log` |
| `V_Admin_Kategori` | `app/Views/admin/kategori/` | `C_Admin_Kategori` | `app/Controllers/Admin/KategoriController.php` | `M_Kategori`, `M_Produk`, `M_Audit_Log` |
| `V_Admin_Diskon` | `app/Views/admin/diskon/` | `C_Admin_Diskon` | `app/Controllers/Admin/DiskonController.php` | `M_Diskon`, `M_Produk`, `M_Audit_Log` |
| `V_Admin_Pesanan` | `app/Views/admin/pesanan/` | `C_Admin_Pesanan` | `app/Controllers/Admin/PesananController.php` | `M_Pesanan`, `M_Pesanan_Detail`, `M_Produk`, `M_Transaksi_Pembayaran`, `M_Audit_Log` |
| `V_Admin_Upselling` | `app/Views/admin/upselling/` | `C_Admin_Upselling` | `app/Controllers/Admin/UpsellingController.php` | `M_Pengaturan_Upselling`, `M_Setting`, `M_Audit_Log` |
| `V_Admin_Ulasan` | `app/Views/admin/ulasan/` | `C_Admin_Ulasan` | `app/Controllers/Admin/UlasanController.php` | `M_Ulasan`, `M_Produk`, `M_User`, `M_Audit_Log` |
| `V_Admin_User` | `app/Views/admin/user/` | `C_Admin_User` | `app/Controllers/Admin/UserController.php` | `M_User`, `M_Audit_Log` |
| `V_Admin_Laporan` | `app/Views/admin/laporan/` | `C_Admin_Laporan` | `app/Controllers/Admin/LaporanController.php` | `M_Pesanan` |
| `V_Admin_Settings` | `app/Views/admin/settings/` | `C_Admin_Setting` | `app/Controllers/Admin/SettingController.php` | `M_Setting`, `M_Audit_Log` |
| `V_Owner` | `app/Views/owner/` | `C_Owner_Dashboard` | `app/Controllers/Owner/DashboardController.php` | `M_Pesanan`, `M_Produk`, `M_User` |
| `V_Owner` | `app/Views/owner/` | `C_Owner_Laporan` | `app/Controllers/Owner/LaporanController.php` | `M_Pesanan` |

---

## 3. Kode PlantUML — Satu Gambar Robustness Diagram MVC (`14V / 17C / 15M`)

> Versi grafis Draw.io satu halaman utuh dengan jalur terpisah (0 tumpukan garis) tersedia langsung di [robustness_diagram.drawio](robustness_diagram.drawio).

```plantuml
@startuml Robustness_Diagram_MVC_Street_Culture
left to right direction
skinparam linetype polyline
skinparam nodesep 30
skinparam ranksep 155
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
' KOLOM 1: BOUNDARY (V_) — PER FOLDER DI app/Views/ (14 FOLDER)
' ==============================================================================
package "Kolom 1: Boundary (Per Folder app/Views/)" as P_Boundary {
    boundary "V_Bundle\n(app/Views/bundle/)" as V_Bundle
    boundary "V_Website\n(app/Views/website/)" as V_Website
    boundary "V_Security\n(app/Views/security/)" as V_Security
    boundary "V_Admin_Dashboard\n(app/Views/admin/)" as V_Admin_Dashboard
    boundary "V_Admin_Produk\n(app/Views/admin/produk/)" as V_Admin_Produk
    boundary "V_Admin_Kategori\n(app/Views/admin/kategori/)" as V_Admin_Kategori
    boundary "V_Admin_Diskon\n(app/Views/admin/diskon/)" as V_Admin_Diskon
    boundary "V_Admin_Pesanan\n(app/Views/admin/pesanan/)" as V_Admin_Pesanan
    boundary "V_Admin_Upselling\n(app/Views/admin/upselling/)" as V_Admin_Upselling
    boundary "V_Admin_Ulasan\n(app/Views/admin/ulasan/)" as V_Admin_Ulasan
    boundary "V_Admin_User\n(app/Views/admin/user/)" as V_Admin_User
    boundary "V_Admin_Laporan\n(app/Views/admin/laporan/)" as V_Admin_Laporan
    boundary "V_Admin_Settings\n(app/Views/admin/settings/)" as V_Admin_Settings
    boundary "V_Owner\n(app/Views/owner/)" as V_Owner
}

' ==============================================================================
' KOLOM 2: CONTROL (C_) — PER FILE DI app/Controllers/ (17 FILE)
' ==============================================================================
package "Kolom 2: Control (Per File app/Controllers/)" as P_Control {
    control "C_Home\n(Home.php)" as C_Home
    control "C_Auth\n(AuthController.php)" as C_Auth
    control "C_Dashboard_Pelanggan\n(Website\\DashboardController.php)" as C_Dashboard_Pelanggan
    control "C_Payment_Callback\n(PaymentCallbackController.php)" as C_Payment_Callback
    control "C_Security\n(SecurityController.php)" as C_Security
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
    control "C_Owner_Dashboard\n(Owner\\DashboardController.php)" as C_Owner_Dashboard
    control "C_Owner_Laporan\n(Owner\\LaporanController.php)" as C_Owner_Laporan
}

' ==============================================================================
' KOLOM 3: ENTITY (M_) — PER FILE DI app/Models/ & TABEL SISTEM (15 FILE)
' ==============================================================================
package "Kolom 3: Entity (Per File app/Models/ & Tabel)" as P_Entity {
    entity "M_Bundle\n(BundleModel.php / produk_bundle)" as M_Bundle
    entity "M_Kategori\n(KategoriModel.php / kategori)" as M_Kategori
    entity "M_Diskon\n(DiskonModel.php / diskon & diskon_produk)" as M_Diskon
    entity "M_Ulasan\n(UlasanModel.php / ulasan)" as M_Ulasan
    entity "M_Produk\n(ProdukModel.php / produk)" as M_Produk
    entity "M_Password_Reset\n(Query Builder / password_resets)" as M_Password_Reset
    entity "M_User\n(UserModel.php / users)" as M_User
    entity "M_Produk_Upsell\n(ProdukUpsellModel.php / produk_upsell)" as M_Produk_Upsell
    entity "M_Upsell_Log\n(UpsellLogModel.php / upsell_log)" as M_Upsell_Log
    entity "M_Pengaturan_Upselling\n(PengaturanUpsellingModel.php)" as M_Pengaturan_Upselling
    entity "M_Pesanan_Detail\n(PesananDetailModel.php / pesanan_detail)" as M_Pesanan_Detail
    entity "M_Transaksi_Pembayaran\n(TransaksiPembayaranModel.php)" as M_Transaksi_Pembayaran
    entity "M_Pesanan\n(PesananModel.php / pesanan)" as M_Pesanan
    entity "M_Setting\n(SettingModel.php / settings)" as M_Setting
    entity "M_Audit_Log\n(audit_helper.php / audit_log)" as M_Audit_Log
}

' ==============================================================================
' RELASI 1: BOUNDARY (PER FOLDER) -- CONTROL (PER FILE)
' ==============================================================================
V_Bundle -- C_Home
V_Website -- C_Home
V_Website -- C_Auth
V_Website -- C_Dashboard_Pelanggan
V_Website -- C_Payment_Callback
V_Security -- C_Security
V_Admin_Dashboard -- C_Admin_Dashboard
V_Admin_Produk -- C_Admin_Produk
V_Admin_Kategori -- C_Admin_Kategori
V_Admin_Diskon -- C_Admin_Diskon
V_Admin_Pesanan -- C_Admin_Pesanan
V_Admin_Upselling -- C_Admin_Upselling
V_Admin_Ulasan -- C_Admin_Ulasan
V_Admin_User -- C_Admin_User
V_Admin_Laporan -- C_Admin_Laporan
V_Admin_Settings -- C_Admin_Setting
V_Owner -- C_Owner_Dashboard
V_Owner -- C_Owner_Laporan

' ==============================================================================
' RELASI 2: CONTROL (PER FILE) -- ENTITY (PER FILE)
' ==============================================================================
C_Home -- M_Produk
C_Home -- M_Kategori
C_Home -- M_Bundle
C_Home -- M_Diskon
C_Home -- M_Ulasan

C_Auth -- M_User
C_Auth -- M_Password_Reset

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

C_Security -- M_User
C_Security -- M_Audit_Log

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
