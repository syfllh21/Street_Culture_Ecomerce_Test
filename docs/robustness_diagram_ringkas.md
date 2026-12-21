# Robustness Diagram MVC (Versi Ringkas — Berbasis Folder)
## Sistem E-Commerce Street Culture

Dokumen ini menyajikan versi **ringkas berbasis direktori/folder** (*Folder-Level Robustness Diagram*) dari arsitektur MVC pada proyek e-commerce **Street Culture**. Setiap elemen **Boundary (`V_`)**, **Control (`C_`)**, dan **Entity (`M_`)** merepresentasikan **folder aktual di dalam codebase** (bukan per file), sehingga keseluruhan arsitektur sistem terbaca dalam satu halaman tanpa tumpukan garis.

> Untuk rincian lengkap 1-on-1 per file (34 View, 17 Controller, 15 Entity), lihat [robustness_diagram.md](robustness_diagram.md), [robustness_diagram_modular.md](robustness_diagram_modular.md), dan [robustness_diagram.drawio](robustness_diagram.drawio).

---

## 1. Aturan Pemetaan Per Folder

1. **Kolom 1 — Boundary (`V_`) dari folder bisnis di `app/Views/` (5 folder):**
   - `V_Website` (`app/Views/website/`): seluruh tampilan publik, autentikasi (`login`, `register`, `forgot_password`, `reset_password`, `verify_2fa`), katalog, detail produk, keranjang, checkout, pembayaran, pesanan sukses/upselling, riwayat, lacak resi, dan akun pelanggan.
   - `V_Bundle` (`app/Views/bundle/`): halaman detail paket bundle (`detail.php`).
   - `V_Security` (`app/Views/security/`): halaman pengaturan autentikasi dua faktor 2FA TOTP untuk Admin & Owner (`totp_setup.php`).
   - `V_Admin` (`app/Views/admin/`): dashboard admin beserta 9 subfolder operasional (`produk/`, `kategori/`, `diskon/`, `pesanan/`, `upselling/`, `ulasan/`, `user/`, `laporan/`, `settings/`).
   - `V_Owner` (`app/Views/owner/`): dashboard eksekutif, filter laporan penjualan, dan halaman cetak laporan (`dashboard.php`, `laporan.php`, `laporan_print.php`).
   - *Catatan:* Folder utilitas/template (`app/Views/errors/`, `*/layouts/`, `*/partials/`) adalah komponen pembungkus layout & error framework sehingga tidak dijadikan Boundary terpisah.

2. **Kolom 2 — Control (`C_`) dari folder di `app/Controllers/` (4 folder):**
   - `C_Root` (`app/Controllers/`): controller di direktori akar (`Home.php`, `AuthController.php`, `PaymentCallbackController.php`, `SecurityController.php`).
   - `C_Website` (`app/Controllers/Website/`): controller area pelanggan terautentikasi (`DashboardController.php`).
   - `C_Admin` (`app/Controllers/Admin/`): 10 controller operasional & master data admin (`Dashboard`, `Produk`, `Kategori`, `Diskon`, `Pesanan`, `Upselling`, `Ulasan`, `User`, `Laporan`, `Setting`).
   - `C_Owner` (`app/Controllers/Owner/`): 2 controller monitoring & laporan owner (`DashboardController.php`, `LaporanController.php`).

3. **Kolom 3 — Entity (`M_`) dari folder lapisan data (`app/Models/` & `app/Helpers/`):**
   - Seluruh 13 file Model tersimpan di satu folder `app/Models/`, sedangkan pencatatan `audit_log` berada di `app/Helpers/audit_helper.php` (dan `password_resets` diakses via Query Builder pada `AuthController`).
   - Dokumen ini menyediakan **2 pilihan diagram siap pakai**:
     - **Opsi A (Murni 1 Folder = 1 Node — `5V / 4C / 2M`):** paling ringkas (hanya 12 garis total), memetakan folder `app/Models/` dan `app/Helpers/` secara literal.
     - **Opsi B (Per Folder + Kelompok Domain Data — `5V / 4C / 5M`):** tetap berbasis folder untuk View & Controller, namun memecah `app/Models/` menjadi 4 kelompok domain data + `app/Helpers/` (`audit_log`) agar lebih informatif saat menjelaskan aliran data di bab perancangan skripsi.

4. **Kepatuhan MVC:** Tanpa Actor, 3 kolom lurus (`V_` → `C_` → `M_`), dan **Boundary tidak pernah terhubung langsung ke Entity**.

---

## 2. Tabel Pemetaan Per Folder (Folder Traceability Matrix)

| Boundary (`V_`) | Folder View | Control (`C_`) | Folder Controller | Entity (`M_`) yang Diakses | Folder & Cakupan Data |
| :--- | :--- | :--- | :--- | :--- | :--- |
| `V_Website` | `app/Views/website/` | `C_Root` | `app/Controllers/` *(Home, Auth, PaymentCallback)* | `M_User_Keamanan`, `M_Katalog_Produk`, `M_Transaksi_Pembayaran` | `app/Models/` (`UserModel`, `ProdukModel`, `KategoriModel`, `BundleModel`, `DiskonModel`, `UlasanModel`, `PesananModel`, `TransaksiPembayaranModel`) + `password_resets` |
| `V_Bundle` | `app/Views/bundle/` | `C_Root` | `app/Controllers/` *(Home::bundle_detail)* | `M_Katalog_Produk` | `app/Models/` (`ProdukModel`, `KategoriModel`, `BundleModel`, `DiskonModel`) |
| `V_Security` | `app/Views/security/` | `C_Root` | `app/Controllers/` *(SecurityController)* | `M_User_Keamanan`, `M_Audit_Log` | `app/Models/UserModel.php`, `app/Helpers/audit_helper.php` (`audit_log`) |
| `V_Website` | `app/Views/website/` | `C_Website` | `app/Controllers/Website/` | `M_User_Keamanan`, `M_Katalog_Produk`, `M_Transaksi_Pembayaran`, `M_Upselling_Setting` | `app/Models/` (`UserModel`, `ProdukModel`, `BundleModel`, `DiskonModel`, `UlasanModel`, `PesananModel`, `PesananDetailModel`, `PengaturanUpsellingModel`, `ProdukUpsellModel`, `UpsellLogModel`) |
| `V_Admin` | `app/Views/admin/` *(+ 9 subfolder fitur)* | `C_Admin` | `app/Controllers/Admin/` *(10 controller)* | `M_User_Keamanan`, `M_Katalog_Produk`, `M_Transaksi_Pembayaran`, `M_Upselling_Setting`, `M_Audit_Log` | Seluruh 13 model di `app/Models/` + `app/Helpers/audit_helper.php` (`audit_log`) |
| `V_Owner` | `app/Views/owner/` | `C_Owner` | `app/Controllers/Owner/` *(2 controller)* | `M_User_Keamanan`, `M_Katalog_Produk`, `M_Transaksi_Pembayaran` | `app/Models/` (`UserModel`, `ProdukModel`, `PesananModel`) |

---

## 3. Opsi A — PlantUML Murni Per Folder (`5V - 4C - 2M`)

Versi paling sederhana: setiap folder nyata di `app/Views/`, `app/Controllers/`, `app/Models/`, dan `app/Helpers/` direpresentasikan tepat oleh satu node.

```plantuml
@startuml Robustness_Diagram_MVC_Per_Folder_Murni
left to right direction
skinparam linetype polyline
skinparam nodesep 36
skinparam ranksep 140
skinparam dpi 150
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
' KOLOM 1: BOUNDARY (V_) — 5 FOLDER DI app/Views/
' ==============================================================================
package "Kolom 1: Boundary (Folder app/Views/)" as P_Boundary {
    boundary "V_Website\n(app/Views/website/)" as V_Website
    boundary "V_Bundle\n(app/Views/bundle/)" as V_Bundle
    boundary "V_Security\n(app/Views/security/)" as V_Security
    boundary "V_Admin\n(app/Views/admin/)" as V_Admin
    boundary "V_Owner\n(app/Views/owner/)" as V_Owner
}

' ==============================================================================
' KOLOM 2: CONTROL (C_) — 4 FOLDER DI app/Controllers/
' ==============================================================================
package "Kolom 2: Control (Folder app/Controllers/)" as P_Control {
    control "C_Root\n(app/Controllers/)\nHome, Auth, PaymentCallback, Security" as C_Root
    control "C_Website\n(app/Controllers/Website/)\nDashboardController" as C_Website
    control "C_Admin\n(app/Controllers/Admin/)\n10 Controller Admin" as C_Admin
    control "C_Owner\n(app/Controllers/Owner/)\nDashboard & Laporan" as C_Owner
}

' ==============================================================================
' KOLOM 3: ENTITY (M_) — 2 FOLDER DATA (app/Models/ & app/Helpers/)
' ==============================================================================
package "Kolom 3: Entity (Folder Data)" as P_Entity {
    entity "M_Models\n(app/Models/)\n13 Model + password_resets" as M_Models
    entity "M_Audit_Log\n(app/Helpers/audit_helper.php)\naudit_log" as M_Audit_Log
}

' ==============================================================================
' RELASI BOUNDARY (V_) -- CONTROL (C_)
' ==============================================================================
V_Website -- C_Root
V_Bundle -- C_Root
V_Security -- C_Root
V_Website -- C_Website
V_Admin -- C_Admin
V_Owner -- C_Owner

' ==============================================================================
' RELASI CONTROL (C_) -- ENTITY (M_)
' ==============================================================================
C_Root -- M_Models
C_Root -- M_Audit_Log

C_Website -- M_Models

C_Admin -- M_Models
C_Admin -- M_Audit_Log

C_Owner -- M_Models

@enduml
```

---

## 4. Opsi B — PlantUML Per Folder dengan Domain Data (`5V - 4C - 5M`)

Direkomendasikan untuk laporan/skripsi: Boundary & Control tetap murni **per folder**, sementara `app/Models/` dikelompokkan ke 4 domain data inti (+ `M_Audit_Log` dari `app/Helpers/`) sehingga tetap ringkas namun jelas menunjukkan data apa yang diakses masing-masing folder Controller.

```plantuml
@startuml Robustness_Diagram_MVC_Per_Folder_Domain
left to right direction
skinparam linetype polyline
skinparam nodesep 34
skinparam ranksep 145
skinparam dpi 150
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
' KOLOM 1: BOUNDARY (V_) — 5 FOLDER DI app/Views/
' ==============================================================================
package "Kolom 1: Boundary (Folder app/Views/)" as P_Boundary {
    boundary "V_Website\n(app/Views/website/)" as V_Website
    boundary "V_Bundle\n(app/Views/bundle/)" as V_Bundle
    boundary "V_Security\n(app/Views/security/)" as V_Security
    boundary "V_Admin\n(app/Views/admin/)" as V_Admin
    boundary "V_Owner\n(app/Views/owner/)" as V_Owner
}

' ==============================================================================
' KOLOM 2: CONTROL (C_) — 4 FOLDER DI app/Controllers/
' ==============================================================================
package "Kolom 2: Control (Folder app/Controllers/)" as P_Control {
    control "C_Root\n(app/Controllers/)\nHome, Auth, PaymentCallback, Security" as C_Root
    control "C_Website\n(app/Controllers/Website/)\nDashboardController" as C_Website
    control "C_Admin\n(app/Controllers/Admin/)\n10 Controller Admin" as C_Admin
    control "C_Owner\n(app/Controllers/Owner/)\nDashboard & Laporan" as C_Owner
}

' ==============================================================================
' KOLOM 3: ENTITY (M_) — app/Models/ (4 DOMAIN) & app/Helpers/ (AUDIT)
' ==============================================================================
package "Kolom 3: Entity (app/Models/ & app/Helpers/)" as P_Entity {
    entity "M_User_Keamanan\n(app/Models/UserModel +\npassword_resets)" as M_User_Keamanan
    entity "M_Katalog_Produk\n(app/Models/: Produk, Kategori,\nBundle, Diskon, Ulasan)" as M_Katalog_Produk
    entity "M_Transaksi_Pembayaran\n(app/Models/: Pesanan,\nPesananDetail, TransaksiPembayaran)" as M_Transaksi_Pembayaran
    entity "M_Upselling_Setting\n(app/Models/: PengaturanUpselling,\nProdukUpsell, UpsellLog, Setting)" as M_Upselling_Setting
    entity "M_Audit_Log\n(app/Helpers/audit_helper.php /\naudit_log)" as M_Audit_Log
}

' ==============================================================================
' RELASI BOUNDARY (V_) -- CONTROL (C_)
' ==============================================================================
V_Website -- C_Root
V_Bundle -- C_Root
V_Security -- C_Root
V_Website -- C_Website
V_Admin -- C_Admin
V_Owner -- C_Owner

' ==============================================================================
' RELASI CONTROL (C_) -- ENTITY (M_)
' ==============================================================================
C_Root -- M_User_Keamanan
C_Root -- M_Katalog_Produk
C_Root -- M_Transaksi_Pembayaran
C_Root -- M_Audit_Log

C_Website -- M_User_Keamanan
C_Website -- M_Katalog_Produk
C_Website -- M_Transaksi_Pembayaran
C_Website -- M_Upselling_Setting

C_Admin -- M_User_Keamanan
C_Admin -- M_Katalog_Produk
C_Admin -- M_Transaksi_Pembayaran
C_Admin -- M_Upselling_Setting
C_Admin -- M_Audit_Log

C_Owner -- M_User_Keamanan
C_Owner -- M_Katalog_Produk
C_Owner -- M_Transaksi_Pembayaran

@enduml
```
