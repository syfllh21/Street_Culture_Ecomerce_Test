# Class Diagram MVC (Design-Level RUP — View Per Folder, Controller & Model Per File)
## Sistem E-Commerce Street Culture

Dokumen ini menyajikan **Class Diagram MVC (Boundary – Control – Entity)** sesuai metode perancangan *Rational Unified Process (RUP)* yang merupakan penurunan langsung **1-ke-1** dari [robustness_diagram_mvc.md](robustness_diagram_mvc.md) dan [robustness_diagram.drawio](robustness_diagram.drawio) berdasarkan struktur kode sumber CodeIgniter 4 terkini pada proyek **Street Culture**:

1. **Kolom 1 (Kiri) — `<<boundary>>` (`V_`):** **14 folder View aktif** di `app/Views/` (`bundle/`, `website/`, `security/`, `admin/`, 9 subfolder `admin/*/`, dan `owner/`).
2. **Kolom 2 (Tengah) — `<<control>>` (`C_`):** **17 file Controller aktif** di `app/Controllers/` lengkap dengan properti (`#`/`-`) dan method publik (`+`) aktual di kode.
3. **Kolom 3 (Kanan) — `<<entity>>` (`M_`):** **15 Entity** — terdiri dari seluruh **13 file Model** di `app/Models/` (lengkap dengan atribut utama & method kustom/ORM) ditambah **2 entitas tabel sistem** (`M_Password_Reset` untuk tabel `password_resets` dan `M_Audit_Log` untuk `app/Helpers/audit_helper.php` / tabel `audit_log`).

> **Catatan:** Untuk diagram relasi tabel database murni (PK/FK/Kardinalitas), lihat [class_diagram.md](class_diagram.md). Untuk Robustness Diagram 1-halaman utuhnya, lihat [robustness_diagram_mvc.md](robustness_diagram_mvc.md) dan [robustness_diagram.drawio](robustness_diagram.drawio).

---

## 1. Tabel Kamus Kelas MVC (Traceability — 46 Kelas)

### 1.1. Layer Boundary (`<<boundary>>` — 14 Folder View)

| Nama Class | Folder Sumber Aktual | Cakupan Halaman / Aksi Utama |
| :--- | :--- | :--- |
| `V_Bundle` | `app/Views/bundle/` | `+tampilPaketBundle()`, `+pilihUkuranItem()`, `+checkoutBundle()` (`detail.php`) |
| `V_Website` | `app/Views/website/` | `+tampilBeranda()`, `+tampilKatalog()`, `+tampilDetailProduk()`, `+tampilFormAuth()`, `+tampilVerifikasi2FA()`, `+tampilResetPassword()`, `+kelolaKeranjang()`, `+tampilCheckout()`, `+tampilBayarSnap()`, `+tampilOrderSuccessUpsell()`, `+tampilRiwayatLacakResi()`, `+kelolaAkunProfil()` |
| `V_Security` | `app/Views/security/` | `+tampilSetup2FA()`, `+aktifkan2FA()`, `+nonaktifkan2FA()` (`totp_setup.php`) |
| `V_Admin_Dashboard` | `app/Views/admin/` (`dashboard.php`) | `+tampilStatistikAdmin()`, `+tampilGrafikPenjualan()` |
| `V_Admin_Produk` | `app/Views/admin/produk/` | `+tampilDataProduk()`, `+filterKategori()`, `+urutkanHarga()`, `+tambahProduk()`, `+editProduk()`, `+hapusProduk()`, `+aturBundle()` |
| `V_Admin_Kategori` | `app/Views/admin/kategori/` | `+tampilDataKategori()`, `+tambahKategori()`, `+editKategori()`, `+hapusKategori()` |
| `V_Admin_Diskon` | `app/Views/admin/diskon/` | `+tampilDataDiskon()`, `+tambahPromo()`, `+toggleStatusPromo()`, `+hapusPromo()` |
| `V_Admin_Pesanan` | `app/Views/admin/pesanan/` | `+tampilDataPesanan()`, `+lihatDetailPesanan()`, `+updateStatusResi()`, `+syncPayment()`, `+hapusPesanan()` |
| `V_Admin_Upselling` | `app/Views/admin/upselling/` | `+tampilPengaturanUpsell()`, `+simulasiKenaikan()`, `+simpanPengaturan()` |
| `V_Admin_Ulasan` | `app/Views/admin/ulasan/` | `+tampilDataUlasan()`, `+hapusUlasan()` |
| `V_Admin_User` | `app/Views/admin/user/` | `+tampilDataUser()`, `+tambahUser()`, `+editUser()`, `+hapusUser()` |
| `V_Admin_Laporan` | `app/Views/admin/laporan/` | `+tampilLaporanPenjualan()` |
| `V_Admin_Settings` | `app/Views/admin/settings/` | `+tampilFormBackground()`, `+uploadBackground()` |
| `V_Owner` | `app/Views/owner/` | `+tampilDashboardEksekutif()`, `+filterLaporanTanggal()`, `+cetakLaporanPenjualan()` (`dashboard.php`, `laporan.php`, `laporan_print.php`) |

### 1.2. Layer Control (`<<control>>` — 17 File Controller)

| Nama Class | File Sumber Aktual | Properti Aktual | Method Publik Aktual |
| :--- | :--- | :--- | :--- |
| `C_Home` | `app/Controllers/Home.php` | `#produkModel`, `#kategoriModel`, `#ulasanModel` | `+index()`, `+about()`, `+contact()`, `+design()`, `+catalog()`, `+category()`, `+detail()`, `+bundle_detail()` |
| `C_Auth` | `app/Controllers/AuthController.php` | `#userModel` | `+login()`, `+register()`, `+attemptRegister()`, `+attemptLogin()`, `+verify2faForm()`, `+attemptVerify2fa()`, `+forgotPassword()`, `+sendResetLink()`, `+resetPasswordForm()`, `+attemptResetPassword()`, `+logout()` |
| `C_Dashboard_Pelanggan` | `app/Controllers/Website/DashboardController.php` | `#userModel`, `#produkModel`, `#bundleModel`, `#pesananModel`, `#detailModel`, `#upsellModel`, `#upsellLogModel`, `#ulasanModel`, `#db` | `+index()`, `+cart()`, `+addToCart()`, `+updateQty()`, `+deleteItem()`, `+removeFromCart()`, `+updateSize()`, `+checkout()`, `+proses_pesanan()`, `+riwayat()`, `+lacak()`, `+lihat_resi()`, `+konfirmasiSelesai()`, `+account()`, `+updateProfile()`, `+updatePassword()`, `+ulasan()`, `+simpan_ulasan()`, `+orderSuccess()`, `+respondUpsell()`, `+bayarUlang()`, `+buatTokenBayar()` |
| `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `#pesananModel`, `#produkModel`, `#transaksiModel`, `#midtransService`, `#db` | `+notification()`, `+finish()` |
| `C_Security` | `app/Controllers/SecurityController.php` | `-` | `+index()`, `+enable()`, `+disable()` |
| `C_Admin_Dashboard` | `app/Controllers/Admin/DashboardController.php` | `-` | `+index()` |
| `C_Admin_Produk` | `app/Controllers/Admin/ProdukController.php` | `#produk`, `#kategori`, `#db` | `+index()`, `+getData()`, `+getAllList()`, `+saveBundle()`, `+getExistingBundles()`, `+store()`, `+edit()`, `+update()`, `+delete()` |
| `C_Admin_Kategori` | `app/Controllers/Admin/KategoriController.php` | `#kategoriModel`, `#produkModel` | `+index()`, `+getData()`, `+store()`, `+edit()`, `+update()`, `+delete()` |
| `C_Admin_Diskon` | `app/Controllers/Admin/DiskonController.php` | `#diskonModel`, `#produkModel` | `+index()`, `+getData()`, `+store()`, `+toggle()`, `+delete()` |
| `C_Admin_Pesanan` | `app/Controllers/Admin/PesananController.php` | `#model`, `-statusConflict` | `+index()`, `+getData()`, `+store()`, `+updateStatus()`, `+detail()`, `+syncPayment()`, `+delete()` |
| `C_Admin_Upselling` | `app/Controllers/Admin/UpsellingController.php` | `#upsellingModel` | `+index()`, `+save()` |
| `C_Admin_Ulasan` | `app/Controllers/Admin/UlasanController.php` | `#ulasanModel`, `#produkModel`, `#userModel` | `+index()`, `+getData()`, `+delete()` |
| `C_Admin_User` | `app/Controllers/Admin/UserController.php` | `#userModel`, `#db` | `+index()`, `+getData()`, `+store()`, `+edit()`, `+update()`, `+delete()` |
| `C_Admin_Laporan` | `app/Controllers/Admin/LaporanController.php` | `#model` | `+index()`, `+getData()` |
| `C_Admin_Setting` | `app/Controllers/Admin/SettingController.php` | `#setting` | `+index()`, `+updateBackground()` |
| `C_Owner_Dashboard` | `app/Controllers/Owner/DashboardController.php` | `#pesananModel`, `#produkModel`, `#userModel`, `#db` | `+index()` |
| `C_Owner_Laporan` | `app/Controllers/Owner/LaporanController.php` | `#pesananModel`, `#validStatuses` | `+index()`, `+print()` |

### 1.3. Layer Entity (`<<entity>>` — 13 File Model + 2 Tabel Sistem = 15 Entity)

| Nama Class | File Sumber / Tabel Aktual | Atribut / Kolom Utama | Method Utama |
| :--- | :--- | :--- | :--- |
| `M_User` | `app/Models/UserModel.php` (`users`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+name`, `+email`, `+password`, `+role`, `+status`, `+totp_secret`, `+totp_enabled`, `+password_changed_at` | `+find()`, `+findAll()`, `+where()`, `+save()`, `+update()`, `+delete()` |
| `M_Password_Reset` | Query Builder (`password_resets`) | `+id <<PK>>`, `+email`, `+token_hash`, `+expires_at`, `+used_at`, `+created_at` | `+insert()`, `+where()`, `+update()`, `+delete()` |
| `M_Produk` | `app/Models/ProdukModel.php` (`produk`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+id_kategori <<FK>>`, `+nama_produk`, `+harga`, `+stok`, `+gambar`, `+foto_belakang`, `+foto_detail`, `+bahan`, `+kategori_bahan`, `+tingkatan`, `+sizes` | `+getProdukKategori()`, `+getHargaFinal()`, `+getRecommendationsByUserId()`, `+getUpsellRecommendations()`, `+find()`, `+findAll()`, `+insert()`, `+update()`, `+delete()` |
| `M_Kategori` | `app/Models/KategoriModel.php` (`kategori`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+nama_kategori` | `+find()`, `+findAll()`, `+where()`, `+insert()`, `+update()`, `+delete()` |
| `M_Bundle` | `app/Models/BundleModel.php` (`produk_bundle`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+main_product_id <<FK>>`, `+bundle_product_id <<FK>>`, `+bundle_image`, `+keterangan_bundle` | `+find()`, `+findAll()`, `+where()`, `+insert()`, `+delete()` |
| `M_Diskon` | `app/Models/DiskonModel.php` (`diskon` & `diskon_produk`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+nama_promo`, `+tipe_diskon`, `+nilai_diskon`, `+tanggal_mulai`, `+tanggal_selesai`, `+is_active` | `+getProdukByDiskonId()`, `+getProdukByDiskonIds()`, `+syncProduk()`, `+checkOverlap()`, `+insert()`, `+update()`, `+delete()` |
| `M_Ulasan` | `app/Models/UlasanModel.php` (`ulasan`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+pesanan_id <<FK>>`, `+produk_id <<FK>>`, `+user_id <<FK>>`, `+rating`, `+komentar`, `+created_at` | `+getUlasanByProduk()`, `+getRatingSummary()`, `+findAll()`, `+insert()`, `+delete()` |
| `M_Pesanan` | `app/Models/PesananModel.php` (`pesanan`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+user_id <<FK>>`, `+tanggal`, `+total`, `+status`, `+stock_restored`, `+payment_flag`, `+nomor_resi`, `+midtrans_order_id`, `+midtrans_snap_token` | `+getPesananByUser()`, `+getPenjualanPerBulan()`, `+revenueBetween()`, `+applyGatewayStatus()`, `+cancelAndRestock()`, `+restockByPesananId()` |
| `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` (`pesanan_detail`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+pesanan_id <<FK>>`, `+produk_id <<FK>>`, `+produk_name`, `+harga`, `+qty`, `+size`, `+bundle_components` | `+where()`, `+findAll()`, `+insert()`, `+delete()` |
| `M_Transaksi_Pembayaran` | `app/Models/TransaksiPembayaranModel.php` (`transaksi_pembayaran`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+pesanan_id <<FK>>`, `+midtrans_order_id`, `+midtrans_transaction_id`, `+payment_type`, `+gross_amount`, `+transaction_status`, `+settlement_time` | `+logGatewayStatus()`, `+where()`, `+first()`, `+insert()`, `+delete()` |
| `M_Pengaturan_Upselling` | `app/Models/PengaturanUpsellingModel.php` (`pengaturan_upselling`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+persentase_kenaikan`, `+upgrade_tipis`, `+upgrade_sedang`, `+upgrade_tebal`, `+upgrade_eksklusif` | `+getSettings()`, `+saveSettings()` |
| `M_Produk_Upsell` | `app/Models/ProdukUpsellModel.php` (`produk_upsell`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+produk_id_asal <<FK>>`, `+produk_id_tujuan <<FK>>`, `+tingkatan_asal`, `+tingkatan_tujuan`, `+keunggulan_bahan`, `+selisih_harga`, `+is_active` | `+getRecommendationsByUserId()`, `+find()`, `+findAll()` |
| `M_Upsell_Log` | `app/Models/UpsellLogModel.php` (`upsell_log`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+pesanan_asal_id <<FK>>`, `+pesanan_baru_id <<FK>>`, `+produk_upsell_id <<FK>>`, `+user_id <<FK>>`, `+status`, `+responded_at` | `+getLogByPesanan()`, `+logOffer()`, `+recordResponse()` |
| `M_Setting` | `app/Models/SettingModel.php` (`settings`) | `#table`, `#primaryKey`, `+id <<PK>>`, `+parameter`, `+nilai` | `+getSetting()`, `+setSetting()` |
| `M_Audit_Log` | `app/Helpers/audit_helper.php` (`audit_log`) | `+id <<PK>>`, `+user_id <<FK>>`, `+role`, `+aksi`, `+entitas`, `+entitas_id`, `+sebelum`, `+sesudah`, `+ip`, `+waktu` | `+audit_log()` |

---

## 2. Kode PlantUML Class Diagram MVC — Satu Gambar Utuh (`14V / 17C / 15M`)

Diagram berikut 100% sinkron dengan [robustness_diagram_mvc.md](robustness_diagram_mvc.md) dan [robustness_diagram.drawio](robustness_diagram.drawio) (**46 kelas & 74 relasi**, tanpa koneksi langsung `<<boundary>>` ke `<<entity>>`).

```plantuml
@startuml Class_Diagram_MVC_Street_Culture
left to right direction
skinparam linetype polyline
skinparam classAttributeIconSize 0
skinparam shadowing false
skinparam roundcorner 0
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 10
skinparam nodesep 28
skinparam ranksep 145
skinparam dpi 150
hide circle

skinparam package {
    BackgroundColor #FAFAFA
    BorderColor #CBD5E1
    FontColor #0F172A
    FontStyle bold
}

skinparam class {
    BackgroundColor #FFFFFF
    BorderColor #111111
    HeaderBackgroundColor #F8FAFC
    FontColor #0F172A
    AttributeFontColor #1E293B
}

' ==============================================================================
' KOLOM 1: BOUNDARY (V_) — PER FOLDER DI app/Views/ (14 FOLDER)
' ==============================================================================
package "Kolom 1: Boundary (Per Folder app/Views/)" as col_boundary {
    class "V_Bundle\n(app/Views/bundle/)" as V_Bundle <<boundary>> {
        --
        +tampilPaketBundle()
        +pilihUkuranItem()
        +checkoutBundle()
    }

    class "V_Website\n(app/Views/website/)" as V_Website <<boundary>> {
        --
        +tampilBeranda()
        +tampilKatalog()
        +tampilDetailProduk()
        +tampilFormAuth()
        +tampilVerifikasi2FA()
        +tampilResetPassword()
        +kelolaKeranjang()
        +tampilCheckout()
        +tampilBayarSnap()
        +tampilOrderSuccessUpsell()
        +tampilRiwayatLacakResi()
        +kelolaAkunProfil()
    }

    class "V_Security\n(app/Views/security/)" as V_Security <<boundary>> {
        --
        +tampilSetup2FA()
        +aktifkan2FA()
        +nonaktifkan2FA()
    }

    class "V_Admin_Dashboard\n(app/Views/admin/)" as V_Admin_Dashboard <<boundary>> {
        --
        +tampilStatistikAdmin()
        +tampilGrafikPenjualan()
    }

    class "V_Admin_Produk\n(app/Views/admin/produk/)" as V_Admin_Produk <<boundary>> {
        --
        +tampilDataProduk()
        +filterKategori()
        +urutkanHarga()
        +tambahProduk()
        +editProduk()
        +hapusProduk()
        +aturBundle()
    }

    class "V_Admin_Kategori\n(app/Views/admin/kategori/)" as V_Admin_Kategori <<boundary>> {
        --
        +tampilDataKategori()
        +tambahKategori()
        +editKategori()
        +hapusKategori()
    }

    class "V_Admin_Diskon\n(app/Views/admin/diskon/)" as V_Admin_Diskon <<boundary>> {
        --
        +tampilDataDiskon()
        +tambahPromo()
        +toggleStatusPromo()
        +hapusPromo()
    }

    class "V_Admin_Pesanan\n(app/Views/admin/pesanan/)" as V_Admin_Pesanan <<boundary>> {
        --
        +tampilDataPesanan()
        +lihatDetailPesanan()
        +updateStatusResi()
        +syncPayment()
        +hapusPesanan()
    }

    class "V_Admin_Upselling\n(app/Views/admin/upselling/)" as V_Admin_Upselling <<boundary>> {
        --
        +tampilPengaturanUpsell()
        +simulasiKenaikan()
        +simpanPengaturan()
    }

    class "V_Admin_Ulasan\n(app/Views/admin/ulasan/)" as V_Admin_Ulasan <<boundary>> {
        --
        +tampilDataUlasan()
        +hapusUlasan()
    }

    class "V_Admin_User\n(app/Views/admin/user/)" as V_Admin_User <<boundary>> {
        --
        +tampilDataUser()
        +tambahUser()
        +editUser()
        +hapusUser()
    }

    class "V_Admin_Laporan\n(app/Views/admin/laporan/)" as V_Admin_Laporan <<boundary>> {
        --
        +tampilLaporanPenjualan()
    }

    class "V_Admin_Settings\n(app/Views/admin/settings/)" as V_Admin_Settings <<boundary>> {
        --
        +tampilFormBackground()
        +uploadBackground()
    }

    class "V_Owner\n(app/Views/owner/)" as V_Owner <<boundary>> {
        --
        +tampilDashboardEksekutif()
        +filterLaporanTanggal()
        +cetakLaporanPenjualan()
    }
}

' ==============================================================================
' KOLOM 2: CONTROL (C_) — PER FILE DI app/Controllers/ (17 FILE)
' ==============================================================================
package "Kolom 2: Control (Per File app/Controllers/)" as col_control {
    class "C_Home\n(Home.php)" as C_Home <<control>> {
        #produkModel : ProdukModel
        #kategoriModel : KategoriModel
        #ulasanModel : UlasanModel
        --
        +index()
        +about()
        +contact()
        +design()
        +catalog()
        +category(slug)
        +detail(id)
        +bundle_detail(id)
    }

    class "C_Auth\n(AuthController.php)" as C_Auth <<control>> {
        #userModel : UserModel
        --
        +login()
        +register()
        +attemptRegister()
        +attemptLogin()
        +verify2faForm()
        +attemptVerify2fa()
        +forgotPassword()
        +sendResetLink()
        +resetPasswordForm(token)
        +attemptResetPassword()
        +logout()
    }

    class "C_Dashboard_Pelanggan\n(Website\\DashboardController.php)" as C_Dashboard_Pelanggan <<control>> {
        #userModel : UserModel
        #produkModel : ProdukModel
        #bundleModel : BundleModel
        #pesananModel : PesananModel
        #detailModel : PesananDetailModel
        #upsellModel : ProdukUpsellModel
        #upsellLogModel : UpsellLogModel
        #ulasanModel : UlasanModel
        #db : BaseConnection
        --
        +index()
        +cart()
        +addToCart()
        +updateQty()
        +deleteItem()
        +updateSize()
        +checkout()
        +proses_pesanan()
        +bayarUlang(id)
        +buatTokenBayar(id)
        +orderSuccess(id)
        +respondUpsell()
        +riwayat()
        +lacak()
        +lihat_resi(id)
        +konfirmasiSelesai(id)
        +simpan_ulasan()
        +account()
        +updateProfile()
        +updatePassword()
    }

    class "C_Payment_Callback\n(PaymentCallbackController.php)" as C_Payment_Callback <<control>> {
        #pesananModel : PesananModel
        #produkModel : ProdukModel
        #transaksiModel : TransaksiPembayaranModel
        #midtransService : MidtransService
        #db : BaseConnection
        --
        +notification() : ResponseInterface
        +finish() : ResponseInterface
    }

    class "C_Security\n(SecurityController.php)" as C_Security <<control>> {
        --
        +index()
        +enable()
        +disable()
    }

    class "C_Admin_Dashboard\n(Admin\\DashboardController.php)" as C_Admin_Dashboard <<control>> {
        --
        +index()
    }

    class "C_Admin_Produk\n(Admin\\ProdukController.php)" as C_Admin_Produk <<control>> {
        #produk : ProdukModel
        #kategori : KategoriModel
        #db : BaseConnection
        --
        +index()
        +getData()
        +getAllList()
        +saveBundle()
        +getExistingBundles(id)
        +store()
        +edit(id)
        +update()
        +delete(idParam)
    }

    class "C_Admin_Kategori\n(Admin\\KategoriController.php)" as C_Admin_Kategori <<control>> {
        #kategoriModel : KategoriModel
        #produkModel : ProdukModel
        --
        +index()
        +getData()
        +store()
        +edit(id)
        +update(id)
        +delete(id)
    }

    class "C_Admin_Diskon\n(Admin\\DiskonController.php)" as C_Admin_Diskon <<control>> {
        #diskonModel : DiskonModel
        #produkModel : ProdukModel
        --
        +index()
        +getData()
        +store()
        +toggle(id)
        +delete(id)
    }

    class "C_Admin_Pesanan\n(Admin\\PesananController.php)" as C_Admin_Pesanan <<control>> {
        #model : PesananModel
        -statusConflict : string
        --
        +index()
        +getData()
        +store()
        +updateStatus()
        +detail(id)
        +syncPayment(id)
        +delete(idParam)
    }

    class "C_Admin_Upselling\n(Admin\\UpsellingController.php)" as C_Admin_Upselling <<control>> {
        #upsellingModel : PengaturanUpsellingModel
        --
        +index()
        +save()
    }

    class "C_Admin_Ulasan\n(Admin\\UlasanController.php)" as C_Admin_Ulasan <<control>> {
        #ulasanModel : UlasanModel
        #produkModel : ProdukModel
        #userModel : UserModel
        --
        +index()
        +getData()
        +delete(idParam)
    }

    class "C_Admin_User\n(Admin\\UserController.php)" as C_Admin_User <<control>> {
        #userModel : UserModel
        #db : BaseConnection
        --
        +index()
        +getData()
        +store()
        +edit(id)
        +update()
        +delete(idParam)
    }

    class "C_Admin_Laporan\n(Admin\\LaporanController.php)" as C_Admin_Laporan <<control>> {
        #model : PesananModel
        --
        +index()
        +getData()
    }

    class "C_Admin_Setting\n(Admin\\SettingController.php)" as C_Admin_Setting <<control>> {
        #setting : SettingModel
        --
        +index()
        +updateBackground()
    }

    class "C_Owner_Dashboard\n(Owner\\DashboardController.php)" as C_Owner_Dashboard <<control>> {
        #pesananModel : PesananModel
        #produkModel : ProdukModel
        #userModel : UserModel
        #db : BaseConnection
        --
        +index()
    }

    class "C_Owner_Laporan\n(Owner\\LaporanController.php)" as C_Owner_Laporan <<control>> {
        #pesananModel : PesananModel
        #validStatuses : array
        --
        +index()
        +print()
    }
}

' ==============================================================================
' KOLOM 3: ENTITY (M_) — PER FILE DI app/Models/ & TABEL SISTEM (15 ENTITY)
' ==============================================================================
package "Kolom 3: Entity (Per File app/Models/ & Tabel Sistem)" as col_entity {
    class "M_Bundle\n(BundleModel.php)" as M_Bundle <<entity>> {
        #table = "produk_bundle"
        +id : int <<PK>>
        +main_product_id : int <<FK>>
        +bundle_product_id : int <<FK>>
        +bundle_image : string
        +keterangan_bundle : text
        --
        +find(id)
        +findAll()
        +where()
        +insert()
        +delete()
    }

    class "M_Kategori\n(KategoriModel.php)" as M_Kategori <<entity>> {
        #table = "kategori"
        +id : int <<PK>>
        +nama_kategori : string
        --
        +find(id)
        +findAll()
        +where()
        +insert()
        +update()
        +delete()
    }

    class "M_Diskon\n(DiskonModel.php)" as M_Diskon <<entity>> {
        #table = "diskon"
        +id : int <<PK>>
        +nama_promo : string
        +tipe_diskon : enum
        +nilai_diskon : int
        +tanggal_mulai : date
        +tanggal_selesai : date
        +is_active : tinyint
        --
        +getProdukByDiskonId(id)
        +getProdukByDiskonIds(ids)
        +syncProduk(diskonId, produkIds)
        +checkOverlap(produkIds, start, end)
    }

    class "M_Ulasan\n(UlasanModel.php)" as M_Ulasan <<entity>> {
        #table = "ulasan"
        +id : int <<PK>>
        +pesanan_id : int <<FK>>
        +produk_id : int <<FK>>
        +user_id : int <<FK>>
        +rating : tinyint
        +komentar : text
        --
        +getUlasanByProduk(produkId, limit)
        +getRatingSummary(produkId)
        +insert()
        +delete()
    }

    class "M_Produk\n(ProdukModel.php)" as M_Produk <<entity>> {
        #table = "produk"
        +id : int <<PK>>
        +id_kategori : int <<FK>>
        +nama_produk : string
        +harga : int
        +stok : int
        +gambar : string
        +foto_belakang : string
        +foto_detail : string
        +bahan : string
        +kategori_bahan : enum
        +tingkatan : enum
        +sizes : string
        --
        +getProdukKategori()
        +getHargaFinal(produkId, hargaAsli)
        +getRecommendationsByUserId(userId)
        +getUpsellRecommendations(harga, bahan, katId)
    }

    class "M_Password_Reset\n(password_resets)" as M_Password_Reset <<entity>> {
        #table = "password_resets"
        +id : bigint <<PK>>
        +email : string
        +token_hash : string
        +expires_at : datetime
        +used_at : datetime
        +created_at : datetime
        --
        +insert()
        +where()
        +update()
        +delete()
    }

    class "M_User\n(UserModel.php)" as M_User <<entity>> {
        #table = "users"
        +id : int <<PK>>
        +name : string
        +email : string
        +password : string
        +role : string
        +status : enum
        +totp_secret : string
        +totp_enabled : tinyint
        +password_changed_at : datetime
        --
        +find(id)
        +findAll()
        +where()
        +save()
        +update()
        +delete()
    }

    class "M_Produk_Upsell\n(ProdukUpsellModel.php)" as M_Produk_Upsell <<entity>> {
        #table = "produk_upsell"
        +id : int <<PK>>
        +produk_id_asal : int <<FK>>
        +produk_id_tujuan : int <<FK>>
        +tingkatan_asal : string
        +tingkatan_tujuan : string
        +keunggulan_bahan : text
        +selisih_harga : int
        +is_active : tinyint
        --
        +getRecommendationsByUserId(userId, limit)
        +find(id)
    }

    class "M_Upsell_Log\n(UpsellLogModel.php)" as M_Upsell_Log <<entity>> {
        #table = "upsell_log"
        +id : int <<PK>>
        +pesanan_asal_id : int <<FK>>
        +pesanan_baru_id : int <<FK>>
        +produk_upsell_id : int <<FK>>
        +user_id : int <<FK>>
        +status : string
        +responded_at : datetime
        --
        +getLogByPesanan(pesananId)
        +logOffer(data)
        +recordResponse(id, status)
    }

    class "M_Pengaturan_Upselling\n(PengaturanUpsellingModel.php)" as M_Pengaturan_Upselling <<entity>> {
        #table = "pengaturan_upselling"
        +id : int <<PK>>
        +persentase_kenaikan : int
        +upgrade_tipis : string
        +upgrade_sedang : string
        +upgrade_tebal : string
        +upgrade_eksklusif : string
        --
        +getSettings() : array
        +saveSettings(data) : bool
    }

    class "M_Pesanan_Detail\n(PesananDetailModel.php)" as M_Pesanan_Detail <<entity>> {
        #table = "pesanan_detail"
        +id : int <<PK>>
        +pesanan_id : int <<FK>>
        +produk_id : int <<FK>>
        +produk_name : string
        +harga : int
        +qty : int
        +size : string
        +bundle_components : text
        --
        +where()
        +findAll()
        +insert()
        +delete()
    }

    class "M_Transaksi_Pembayaran\n(TransaksiPembayaranModel.php)" as M_Transaksi_Pembayaran <<entity>> {
        #table = "transaksi_pembayaran"
        +id : int <<PK>>
        +pesanan_id : int <<FK>>
        +midtrans_order_id : string
        +midtrans_transaction_id : string
        +payment_type : string
        +gross_amount : decimal
        +transaction_status : string
        +settlement_time : datetime
        --
        +logGatewayStatus(pesananId, orderId, payload)
        +where()
        +insert()
    }

    class "M_Pesanan\n(PesananModel.php)" as M_Pesanan <<entity>> {
        #table = "pesanan"
        +id : int <<PK>>
        +user_id : int <<FK>>
        +tanggal : date
        +total : decimal
        +status : enum
        +stock_restored : tinyint
        +payment_flag : string
        +nomor_resi : string
        +midtrans_order_id : string
        +midtrans_snap_token : string
        --
        +getPesananByUser(userId)
        +getPenjualanPerBulan()
        +revenueBetween(start, end)
        +applyGatewayStatus(pesananId, status, fraud)
        +cancelAndRestock(pesananId)
        +restockByPesananId(pesananId)
    }

    class "M_Setting\n(SettingModel.php)" as M_Setting <<entity>> {
        #table = "settings"
        +id : int <<PK>>
        +parameter : string
        +nilai : string
        --
        +getSetting(key, default)
        +setSetting(key, value)
    }

    class "M_Audit_Log\n(audit_helper.php / audit_log)" as M_Audit_Log <<entity>> {
        #table = "audit_log"
        +id : bigint <<PK>>
        +user_id : int <<FK>>
        +role : string
        +aksi : string
        +entitas : string
        +entitas_id : string
        +sebelum : text
        +sesudah : text
        +ip : string
        +waktu : datetime
        --
        +audit_log(aksi, entitas, id, sebelum, sesudah)
    }
}

' ==============================================================================
' RELASI 1: BOUNDARY (PER FOLDER) --> CONTROL (PER FILE) (18 RELASI)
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
' RELASI 2: CONTROL (PER FILE) --> ENTITY (PER FILE) (56 RELASI)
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
