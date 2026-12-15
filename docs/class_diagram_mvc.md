# Class Diagram MVC (Design-Level RUP)
## Sistem E-Commerce Street Culture

Dokumen ini menyajikan **Class Diagram MVC (Boundary – Control – Entity)** sesuai format diagram perancangan *Rational Unified Process (RUP)* yang merupakan penurunan langsung dari elemen **Robustness Diagram (`V_`, `C_`, `M_`)** pada proyek CodeIgniter 4 **Street Culture**.

Setiap kelas pada diagram dibagi ke dalam 3 kolom berurutan dari kiri ke kanan:
1. **Kolom Kiri — `<<boundary>>` (`V_`):** Kelas antarmuka pengguna dari direktori `app/Views/`.
2. **Kolom Tengah — `<<control>>` (`C_`):** Kelas pengendali alur bisnis dari direktori `app/Controllers/` (lengkap dengan properti `protected` dan method aktual di kode).
3. **Kolom Kanan — `<<entity>>` (`M_`):** Kelas entitas/model dari direktori `app/Models/` (lengkap dengan properti ORM CodeIgniter 4 seperti `$table`, `$primaryKey`, `$allowedFields`, `$useTimestamps`, `$returnType`, serta method query kustom & CRUD).

> Untuk diagram struktur relasi tabel & basis data murni (PK/FK/Cardinality), lihat [class_diagram.md](class_diagram.md). Untuk pemetaan robustness lengkap, lihat [robustness_diagram.md](robustness_diagram.md).

---

## 1. Tabel Kamus Kelas MVC (Traceability)

| Layer & Stereotype | Nama Class | File Sumber Aktual | Properti / Atribut Utama | Method Utama |
| :--- | :--- | :--- | :--- | :--- |
| `<<boundary>>` | `V_Login` | `app/Views/website/login.php` | `-` | `+tampilFormLogin()`, `+submitLogin()` |
| `<<boundary>>` | `V_Register` | `app/Views/website/register.php` | `-` | `+tampilFormRegister()`, `+submitRegister()` |
| `<<boundary>>` | `V_Beranda` | `app/Views/website/index.php` | `-` | `+tampilHero()`, `+tampilLatestDrops()` |
| `<<boundary>>` | `V_Katalog` | `app/Views/website/catalog.php` | `-` | `+tampilKatalog()`, `+cariProduk()`, `+urutkanHarga()`, `+filterKategori()` |
| `<<boundary>>` | `V_Detail_Produk` | `app/Views/website/product_detail.php` | `-` | `+tampilDetail()`, `+pilihUkuran()`, `+tambahKeKeranjang()`, `+tampilBundleDeals()`, `+tampilUlasan()` |
| `<<boundary>>` | `V_Detail_Bundle` | `app/Views/bundle/detail.php` | `-` | `+tampilPaketBundle()`, `+pickItemSize()`, `+checkoutBundle()` |
| `<<boundary>>` | `V_About` | `app/Views/website/about.php` | `-` | `+tampilProfilBrand()` |
| `<<boundary>>` | `V_Contact` | `app/Views/website/contact.php` | `-` | `+tampilKontak()` |
| `<<boundary>>` | `V_Design` | `app/Views/website/design.php` | `-` | `+tampilGaleriDesain()` |
| `<<boundary>>` | `V_Keranjang` | `app/Views/website/cart.php` | `-` | `+tampilKeranjang()`, `+updateQtyAjax()`, `+updateSize()`, `+hapusItem()` |
| `<<boundary>>` | `V_Checkout` | `app/Views/website/checkout.php` | `-` | `+tampilRingkasan()`, `+submitCheckout()`, `+triggerSnapPay()`, `+kirimFinish()` |
| `<<boundary>>` | `V_Bayar_Pesanan` | `app/Views/website/order_pay.php` | `-` | `+triggerSnap()`, `+kirimFinish()` |
| `<<boundary>>` | `V_Pesanan_Sukses` | `app/Views/website/order_success.php` | `-` | `+tampilRincian()`, `+tampilRekomendasiUpsell()`, `+respondUpsell()` |
| `<<boundary>>` | `V_Riwayat_Pesanan` | `app/Views/website/riwayat_pesanan.php` | `-` | `+switchTab()`, `+konfirmasiSelesai()`, `+simpanUlasan()` |
| `<<boundary>>` | `V_Lacak_Pesanan` | `app/Views/website/lacak_pesanan.php` | `-` | `+tampilStatusPengiriman()` |
| `<<boundary>>` | `V_Lihat_Resi` | `app/Views/website/lihat_resi.php` | `-` | `+tampilDetailResi()`, `+konfirmasiSelesai()` |
| `<<boundary>>` | `V_Akun_Pelanggan` | `app/Views/website/account.php` | `-` | `+tampilProfilAkun()` |
| `<<boundary>>` | `V_Dashboard_Admin` | `app/Views/admin/dashboard.php` | `-` | `+tampilStatistik()`, `+tampilGrafikPenjualan()` |
| `<<boundary>>` | `V_Kelola_Produk` | `app/Views/admin/produk/index.php` | `-` | `+tampilDataProduk()`, `+tambahProduk()`, `+editProduk()`, `+hapusProduk()`, `+aturBundle()` |
| `<<boundary>>` | `V_Kelola_Kategori` | `app/Views/admin/kategori/index.php` | `-` | `+tampilDataKategori()`, `+tambahKategori()`, `+editKategori()`, `+hapusKategori()` |
| `<<boundary>>` | `V_Kelola_Diskon` | `app/Views/admin/diskon/index.php` | `-` | `+tampilDataDiskon()`, `+tambahPromo()`, `+toggleStatus()`, `+hapusPromo()` |
| `<<boundary>>` | `V_Kelola_Pesanan` | `app/Views/admin/pesanan/index.php` | `-` | `+tampilDataPesanan()`, `+lihatDetail()`, `+updateStatusResi()`, `+syncPayment()`, `+hapusPesanan()` |
| `<<boundary>>` | `V_Kelola_Upselling` | `app/Views/admin/upselling/index.php` | `-` | `+tampilPengaturan()`, `+updateSimulation()`, `+simpanPengaturan()` |
| `<<boundary>>` | `V_Kelola_Ulasan` | `app/Views/admin/ulasan/index.php` | `-` | `+tampilDataUlasan()`, `+hapusUlasan()` |
| `<<boundary>>` | `V_Kelola_User` | `app/Views/admin/user/index.php` | `-` | `+tampilDataUser()`, `+tambahUser()`, `+editUser()`, `+hapusUser()` |
| `<<boundary>>` | `V_Laporan_Admin` | `app/Views/admin/laporan/index.php` | `-` | `+tampilDataLaporan()`, `+lihatDetailLaporan()` |
| `<<boundary>>` | `V_Pengaturan_Website` | `app/Views/admin/settings/index.php` | `-` | `+tampilFormBackground()`, `+uploadBackground()` |
| `<<boundary>>` | `V_Dashboard_Owner` | `app/Views/owner/dashboard.php` | `-` | `+tampilMetrikOmzet()`, `+tampilMetrikUpsell()`, `+tampilGrafikTren()` |
| `<<boundary>>` | `V_Laporan_Owner` | `app/Views/owner/laporan.php` | `-` | `+filterTanggal()`, `+tampilRekapPenjualan()` |
| `<<boundary>>` | `V_Cetak_Laporan_Owner` | `app/Views/owner/laporan_print.php` | `-` | `+cetakLaporan()` |
| `<<control>>` | `C_Auth` | `app/Controllers/AuthController.php` | `#userModel` | `+__construct()`, `+login()`, `+register()`, `+attemptRegister()`, `+attemptLogin()`, `+logout()`, `-redirectByRole($role)` |
| `<<control>>` | `C_Home` | `app/Controllers/Home.php` | `#produkModel`, `#kategoriModel`, `#ulasanModel` | `+__construct()`, `+index()`, `+about()`, `+contact()`, `+design()`, `+catalog()`, `+category($slug)`, `+detail($id)`, `+bundle_detail($id)`, `+buy()` |
| `<<control>>` | `C_Dashboard_Pelanggan` | `app/Controllers/website/DashboardController.php` | `#userModel`, `#produkModel`, `#bundleModel`, `#pesananModel`, `#detailModel`, `#upsellModel`, `#upsellLogModel`, `#ulasanModel`, `#db` | `+cart()`, `+addToCart()`, `+updateQty()`, `+deleteItem()`, `+updateSize()`, `+checkout()`, `+proses_pesanan()`, `+riwayat()`, `+lacak()`, `+lihat_resi($id)`, `+konfirmasiSelesai($id)`, `+simpan_ulasan()`, `+orderSuccess($id)`, `+respondUpsell()`, `+bayarUlang($id)` |
| `<<control>>` | `C_Payment_Callback` | `app/Controllers/PaymentCallbackController.php` | `#pesananModel`, `#produkModel`, `#transaksiModel`, `#midtransService`, `#db` | `+__construct()`, `+notification() : ResponseInterface`, `+finish() : ResponseInterface` |
| `<<control>>` | `C_Admin_Dashboard` | `app/Controllers/admin/DashboardController.php` | `-` | `+index()` |
| `<<control>>` | `C_Admin_Produk` | `app/Controllers/admin/ProdukController.php` | `#produk`, `#kategori`, `#db` | `+__construct()`, `+index()`, `+getData()`, `+getAllList()`, `+saveBundle()`, `+getExistingBundles($id)`, `+store()`, `+edit($id)`, `+update()`, `+delete($idParam)` |
| `<<control>>` | `C_Admin_Kategori` | `app/Controllers/admin/KategoriController.php` | `#kategoriModel`, `#produkModel` | `+__construct()`, `+index()`, `+getData()`, `+store()`, `+edit($id)`, `+update($id)`, `+delete($id)` |
| `<<control>>` | `C_Admin_Diskon` | `app/Controllers/admin/DiskonController.php` | `#diskonModel`, `#produkModel` | `+__construct()`, `+index()`, `+getData()`, `+store()`, `+toggle($id)`, `+delete($id)` |
| `<<control>>` | `C_Admin_Pesanan` | `app/Controllers/admin/PesananController.php` | `#model` | `+__construct()`, `+index()`, `+getData()`, `+store()`, `+updateStatus()`, `+detail($id)`, `+syncPayment($id)`, `+delete($idParam)` |
| `<<control>>` | `C_Admin_Upselling` | `app/Controllers/admin/UpsellingController.php` | `#upsellingModel` | `+__construct()`, `+index()`, `+save()` |
| `<<control>>` | `C_Admin_Ulasan` | `app/Controllers/admin/UlasanController.php` | `#ulasanModel`, `#produkModel`, `#userModel` | `+__construct()`, `+index()`, `+getData()`, `+delete()` |
| `<<control>>` | `C_Admin_User` | `app/Controllers/admin/UserController.php` | `#userModel`, `#db` | `+__construct()`, `+index()`, `+getData()`, `+store()`, `+edit($id)`, `+update()`, `+delete($idParam)` |
| `<<control>>` | `C_Admin_Laporan` | `app/Controllers/admin/LaporanController.php` | `#model` | `+__construct()`, `+index()`, `+getData()`, `+detail($id)`, `+getChartData()`, `+store()`, `+delete()` |
| `<<control>>` | `C_Admin_Setting` | `app/Controllers/admin/SettingController.php` | `#setting` | `+__construct()`, `+index()`, `+updateBackground()` |
| `<<control>>` | `C_Owner_Dashboard` | `app/Controllers/owner/DashboardController.php` | `#pesananModel`, `#produkModel`, `#userModel`, `#db` | `+__construct()`, `+index()` |
| `<<control>>` | `C_Owner_Laporan` | `app/Controllers/owner/LaporanController.php` | `#pesananModel`, `#validStatuses` | `+__construct()`, `+index()`, `+print()` |
| `<<entity>>` | `M_User` | `app/Models/UserModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields` | `+find($id)`, `+findAll()`, `+where()`, `+save()`, `+insert()`, `+update()`, `+delete()`, `+countAllResults()` |
| `<<entity>>` | `M_Kategori` | `app/Models/KategoriModel.php` | `#DBGroup`, `#table`, `#primaryKey`, `#returnType`, `#allowedFields`, `#useTimestamps`, `#createdField` | `+find($id)`, `+findAll()`, `+where()`, `+insert()`, `+update()`, `+delete()` |
| `<<entity>>` | `M_Produk` | `app/Models/ProdukModel.php` | `#DBGroup`, `#table`, `#primaryKey`, `#returnType`, `#allowedFields`, `#useTimestamps` | `+getProdukKategori()`, `+getHargaFinal($produkId, $hargaAsli)`, `+getRecommendationsByUserId()`, `+getUpsellRecommendations()`, `+find()`, `+findAll()`, `+insert()`, `+update()`, `+delete()`, `+countAllResults()` |
| `<<entity>>` | `M_Bundle` | `app/Models/BundleModel.php` | `#table`, `#primaryKey`, `#allowedFields`, `#useTimestamps` | `+find($id)`, `+findAll()`, `+where()`, `+insert()`, `+delete()` |
| `<<entity>>` | `M_Diskon` | `app/Models/DiskonModel.php` | `#DBGroup`, `#table`, `#primaryKey`, `#returnType`, `#allowedFields`, `#useTimestamps` | `+getProdukByDiskonId()`, `+syncProduk()`, `+checkOverlap()`, `+find()`, `+findAll()`, `+insert()`, `+update()`, `+delete()` |
| `<<entity>>` | `M_Pesanan` | `app/Models/PesananModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields`, `#useTimestamps`, `#createdField`, `#updatedField` | `+getPesananByUser($userId)`, `+getPenjualanPerBulan()`, `+find()`, `+findAll()`, `+insert()`, `+update()`, `+delete()`, `+selectSum()`, `+countAllResults()` |
| `<<entity>>` | `M_Pesanan_Detail` | `app/Models/PesananDetailModel.php` | `#table`, `#primaryKey`, `#allowedFields` | `+where()`, `+findAll()`, `+insert()`, `+delete()` |
| `<<entity>>` | `M_Transaksi_Pembayaran` | `app/Models/TransaksiPembayaranModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields`, `#useTimestamps` | `+where()`, `+first()`, `+insert()`, `+delete()` |
| `<<entity>>` | `M_Ulasan` | `app/Models/UlasanModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields`, `#useTimestamps` | `+getUlasanByProduk()`, `+getRatingSummary()`, `+findAll()`, `+insert()`, `+delete()` |
| `<<entity>>` | `M_Pengaturan_Upselling` | `app/Models/PengaturanUpsellingModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields` | `+getSettings()`, `+saveSettings($data)` |
| `<<entity>>` | `M_Produk_Upsell` | `app/Models/ProdukUpsellModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields`, `#useTimestamps` | `+getWithProductDetails()`, `+findActiveUpsellForProduct()`, `+getRecommendationsByUserId()`, `+find()` |
| `<<entity>>` | `M_Upsell_Log` | `app/Models/UpsellLogModel.php` | `#table`, `#primaryKey`, `#useAutoIncrement`, `#returnType`, `#allowedFields`, `#useTimestamps` | `+getLogByPesanan()`, `+logOffer()`, `+recordResponse()`, `+countAllResults()` |
| `<<entity>>` | `M_Setting` | `app/Models/SettingModel.php` | `#table`, `#primaryKey`, `#allowedFields` | `+getSetting($key, $default)`, `+setSetting($key, $value)`, `+where()`, `+update()` |

---

## 2. Kode PlantUML Class Diagram MVC (Full System — 3 Kolom)

```plantuml
@startuml Class_Diagram_MVC_Street_Culture
left to right direction
skinparam linetype ortho
skinparam classAttributeIconSize 0
skinparam shadowing false
skinparam roundcorner 0
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 10
skinparam nodesep 25
skinparam ranksep 65
hide circle

skinparam package {
    BackgroundColor transparent
    BorderColor transparent
    FontColor transparent
}

skinparam class {
    BackgroundColor #FFFFFF
    BorderColor #000000
    HeaderBackgroundColor #FFFFFF
    FontColor #000000
    AttributeFontColor #000000
}

' ==============================================================================
' KOLOM 1: BOUNDARY (V_) — PRESENTATION LAYER
' ==============================================================================
package " " as col_boundary {
    class "V_Login\n(from Robustness)" as V_Login <<boundary>> {
        --
        +tampilFormLogin()
        +submitLogin()
    }

    class "V_Register\n(from Robustness)" as V_Register <<boundary>> {
        --
        +tampilFormRegister()
        +submitRegister()
    }

    class "V_Beranda\n(from Robustness)" as V_Beranda <<boundary>> {
        --
        +tampilHero()
        +tampilLatestDrops()
    }

    class "V_Katalog\n(from Robustness)" as V_Katalog <<boundary>> {
        --
        +tampilKatalog()
        +cariProduk()
        +urutkanHarga()
        +filterKategori()
    }

    class "V_Detail_Produk\n(from Robustness)" as V_Detail_Produk <<boundary>> {
        --
        +tampilDetail()
        +pilihUkuran()
        +tambahKeKeranjang()
        +tampilBundleDeals()
        +tampilUlasan()
    }

    class "V_Detail_Bundle\n(from Robustness)" as V_Detail_Bundle <<boundary>> {
        --
        +tampilPaketBundle()
        +pickItemSize()
        +checkoutBundle()
    }

    class "V_About\n(from Robustness)" as V_About <<boundary>> {
        --
        +tampilProfilBrand()
    }

    class "V_Contact\n(from Robustness)" as V_Contact <<boundary>> {
        --
        +tampilKontak()
    }

    class "V_Design\n(from Robustness)" as V_Design <<boundary>> {
        --
        +tampilGaleriDesain()
    }

    class "V_Keranjang\n(from Robustness)" as V_Keranjang <<boundary>> {
        --
        +tampilKeranjang()
        +updateQtyAjax()
        +updateSize()
        +hapusItem()
    }

    class "V_Checkout\n(from Robustness)" as V_Checkout <<boundary>> {
        --
        +tampilRingkasan()
        +submitCheckout()
        +triggerSnapPay()
        +kirimFinish()
    }

    class "V_Bayar_Pesanan\n(from Robustness)" as V_Bayar_Pesanan <<boundary>> {
        --
        +triggerSnap()
        +kirimFinish()
    }

    class "V_Pesanan_Sukses\n(from Robustness)" as V_Pesanan_Sukses <<boundary>> {
        --
        +tampilRincian()
        +tampilRekomendasiUpsell()
        +respondUpsell()
    }

    class "V_Riwayat_Pesanan\n(from Robustness)" as V_Riwayat_Pesanan <<boundary>> {
        --
        +switchTab()
        +konfirmasiSelesai()
        +simpanUlasan()
    }

    class "V_Lacak_Pesanan\n(from Robustness)" as V_Lacak_Pesanan <<boundary>> {
        --
        +tampilStatusPengiriman()
    }

    class "V_Lihat_Resi\n(from Robustness)" as V_Lihat_Resi <<boundary>> {
        --
        +tampilDetailResi()
        +konfirmasiSelesai()
    }

    class "V_Akun_Pelanggan\n(from Robustness)" as V_Akun_Pelanggan <<boundary>> {
        --
        +tampilProfilAkun()
    }

    class "V_Dashboard_Admin\n(from Robustness)" as V_Dashboard_Admin <<boundary>> {
        --
        +tampilStatistik()
        +tampilGrafikPenjualan()
    }

    class "V_Kelola_Produk\n(from Robustness)" as V_Kelola_Produk <<boundary>> {
        --
        +tampilDataProduk()
        +tambahProduk()
        +editProduk()
        +hapusProduk()
        +aturBundle()
    }

    class "V_Kelola_Kategori\n(from Robustness)" as V_Kelola_Kategori <<boundary>> {
        --
        +tampilDataKategori()
        +tambahKategori()
        +editKategori()
        +hapusKategori()
    }

    class "V_Kelola_Diskon\n(from Robustness)" as V_Kelola_Diskon <<boundary>> {
        --
        +tampilDataDiskon()
        +tambahPromo()
        +toggleStatus()
        +hapusPromo()
    }

    class "V_Kelola_Pesanan\n(from Robustness)" as V_Kelola_Pesanan <<boundary>> {
        --
        +tampilDataPesanan()
        +lihatDetail()
        +updateStatusResi()
        +syncPayment()
        +hapusPesanan()
    }

    class "V_Kelola_Upselling\n(from Robustness)" as V_Kelola_Upselling <<boundary>> {
        --
        +tampilPengaturan()
        +updateSimulation()
        +simpanPengaturan()
    }

    class "V_Kelola_Ulasan\n(from Robustness)" as V_Kelola_Ulasan <<boundary>> {
        --
        +tampilDataUlasan()
        +hapusUlasan()
    }

    class "V_Kelola_User\n(from Robustness)" as V_Kelola_User <<boundary>> {
        --
        +tampilDataUser()
        +tambahUser()
        +editUser()
        +hapusUser()
    }

    class "V_Laporan_Admin\n(from Robustness)" as V_Laporan_Admin <<boundary>> {
        --
        +tampilDataLaporan()
        +lihatDetailLaporan()
    }

    class "V_Pengaturan_Website\n(from Robustness)" as V_Pengaturan_Website <<boundary>> {
        --
        +tampilFormBackground()
        +uploadBackground()
    }

    class "V_Dashboard_Owner\n(from Robustness)" as V_Dashboard_Owner <<boundary>> {
        --
        +tampilMetrikOmzet()
        +tampilMetrikUpsell()
        +tampilGrafikTren()
    }

    class "V_Laporan_Owner\n(from Robustness)" as V_Laporan_Owner <<boundary>> {
        --
        +filterTanggal()
        +tampilRekapPenjualan()
    }

    class "V_Cetak_Laporan_Owner\n(from Robustness)" as V_Cetak_Laporan_Owner <<boundary>> {
        --
        +cetakLaporan()
    }
}

' ==============================================================================
' KOLOM 2: CONTROL (C_) — APPLICATION LOGIC LAYER
' ==============================================================================
package " " as col_control {
    class "C_Auth\n(from Robustness)" as C_Auth <<control>> {
        #userModel
        --
        +__construct()
        +login()
        +register()
        +attemptRegister()
        +attemptLogin()
        +logout()
        -redirectByRole($role)
    }

    class "C_Home\n(from Robustness)" as C_Home <<control>> {
        #produkModel
        #kategoriModel
        #ulasanModel
        --
        +__construct()
        +index()
        +about()
        +contact()
        +design()
        +catalog()
        +category($slug)
        +detail($id)
        +bundle_detail($id)
        +buy()
    }

    class "C_Dashboard_Pelanggan\n(from Robustness)" as C_Dashboard_Pelanggan <<control>> {
        #userModel
        #produkModel
        #bundleModel
        #pesananModel
        #detailModel
        #upsellModel
        #upsellLogModel
        #ulasanModel
        #db
        --
        +__construct()
        -checkLogin()
        +cart()
        +addToCart()
        +updateQty()
        +deleteItem($index)
        +updateSize()
        +checkout()
        +proses_pesanan()
        +riwayat()
        +lacak()
        +lihat_resi($id)
        +konfirmasiSelesai($id)
        +prepare_bundle_checkout()
        +account()
        +simpan_ulasan()
        +orderSuccess($id)
        +respondUpsell()
        +bayarUlang($id)
        +logout()
    }

    class "C_Payment_Callback\n(from Robustness)" as C_Payment_Callback <<control>> {
        #pesananModel
        #produkModel
        #transaksiModel
        #midtransService
        #db
        --
        +__construct()
        +notification() : ResponseInterface
        +finish() : ResponseInterface
    }

    class "C_Admin_Dashboard\n(from Robustness)" as C_Admin_Dashboard <<control>> {
        --
        +index()
    }

    class "C_Admin_Produk\n(from Robustness)" as C_Admin_Produk <<control>> {
        #produk
        #kategori
        #db
        --
        +__construct()
        +index()
        +getData()
        +getAllList()
        +saveBundle()
        +getExistingBundles($id)
        +store()
        +edit($id)
        +update()
        +delete($idParam)
        -produkRules($isUpdate)
    }

    class "C_Admin_Kategori\n(from Robustness)" as C_Admin_Kategori <<control>> {
        #kategoriModel
        #produkModel
        --
        +__construct()
        +index()
        +getData()
        +store()
        +edit($id)
        +update($id)
        +delete($id)
    }

    class "C_Admin_Diskon\n(from Robustness)" as C_Admin_Diskon <<control>> {
        #diskonModel
        #produkModel
        --
        +__construct()
        +index()
        +getData()
        +store()
        +toggle($id)
        +delete($id)
    }

    class "C_Admin_Pesanan\n(from Robustness)" as C_Admin_Pesanan <<control>> {
        #model
        --
        +__construct()
        +index()
        +getData()
        +store()
        +updateStatus()
        +detail($id)
        +syncPayment($id)
        +delete($idParam)
    }

    class "C_Admin_Upselling\n(from Robustness)" as C_Admin_Upselling <<control>> {
        #upsellingModel
        --
        +__construct()
        +index()
        +save()
    }

    class "C_Admin_Ulasan\n(from Robustness)" as C_Admin_Ulasan <<control>> {
        #ulasanModel
        #produkModel
        #userModel
        --
        +__construct()
        +index()
        +getData()
        +delete()
    }

    class "C_Admin_User\n(from Robustness)" as C_Admin_User <<control>> {
        #userModel
        #db
        --
        +__construct()
        +index()
        +getData()
        +store()
        +edit($id)
        +update()
        +delete($idParam)
    }

    class "C_Admin_Laporan\n(from Robustness)" as C_Admin_Laporan <<control>> {
        #model
        --
        +__construct()
        +index()
        +getData()
        +detail($id)
        +getChartData()
        +store()
        +delete()
    }

    class "C_Admin_Setting\n(from Robustness)" as C_Admin_Setting <<control>> {
        #setting
        --
        +__construct()
        +index()
        +updateBackground()
    }

    class "C_Owner_Dashboard\n(from Robustness)" as C_Owner_Dashboard <<control>> {
        #pesananModel
        #produkModel
        #userModel
        #db
        --
        +__construct()
        +index()
    }

    class "C_Owner_Laporan\n(from Robustness)" as C_Owner_Laporan <<control>> {
        #pesananModel
        #validStatuses
        --
        +__construct()
        +index()
        +print()
    }
}

' ==============================================================================
' KOLOM 3: ENTITY (M_) — DATA PERSISTENCE LAYER
' ==============================================================================
package " " as col_entity {
    class "M_User\n(from Robustness)" as M_User <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        --
        +countAllResults()
        +findAll()
        +find($id)
        +where($key, $val)
        +save($data)
        +insert($data)
        +update($id, $data)
        +delete($id)
    }

    class "M_Kategori\n(from Robustness)" as M_Kategori <<entity>> {
        #$DBGroup
        #$table
        #$primaryKey
        #$returnType
        #$allowedFields
        #$useTimestamps
        #$createdField
        --
        +findAll()
        +find($id)
        +where($key, $val)
        +insert($data)
        +update($id, $data)
        +delete($id)
    }

    class "M_Produk\n(from Robustness)" as M_Produk <<entity>> {
        #$DBGroup
        #$table
        #$primaryKey
        #$returnType
        #$allowedFields
        #$useTimestamps
        --
        +getProdukKategori()
        +getHargaFinal($produkId, $hargaAsli)
        +getRecommendationsByUserId($userId, $limit) : array
        +getUpsellRecommendations($hargaDasar, $bahanDasar, $kategoriId, $baseProductId, $limit) : array
        +countAllResults()
        +findAll()
        +find($id)
        +insert($data)
        +update($id, $data)
        +delete($id)
        +where($key, $val)
    }

    class "M_Bundle\n(from Robustness)" as M_Bundle <<entity>> {
        #$table
        #$primaryKey
        #$allowedFields
        #$useTimestamps
        --
        +findAll()
        +find($id)
        +where($key, $val)
        +insert($data)
        +delete($id)
    }

    class "M_Diskon\n(from Robustness)" as M_Diskon <<entity>> {
        #$DBGroup
        #$table
        #$primaryKey
        #$returnType
        #$allowedFields
        #$useTimestamps
        --
        +getProdukByDiskonId($diskonId) : array
        +syncProduk($diskonId, $produkIds) : void
        +checkOverlap($produkIds, $tglMulai, $tglSelesai, $excludeId) : array
        +findAll()
        +find($id)
        +insert($data)
        +update($id, $data)
        +delete($id)
    }

    class "M_Pesanan\n(from Robustness)" as M_Pesanan <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        #$useTimestamps
        #$createdField
        #$updatedField
        --
        +getPesananByUser($userId)
        +getPenjualanPerBulan()
        +countAllResults()
        +selectSum($col)
        +findAll()
        +find($id)
        +insert($data)
        +update($id, $data)
        +delete($id)
    }

    class "M_Pesanan_Detail\n(from Robustness)" as M_Pesanan_Detail <<entity>> {
        #$table
        #$primaryKey
        #$allowedFields
        --
        +where($key, $val)
        +findAll()
        +insert($data)
        +delete($id)
    }

    class "M_Transaksi_Pembayaran\n(from Robustness)" as M_Transaksi_Pembayaran <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        #$useTimestamps
        --
        +where($key, $val)
        +first()
        +insert($data)
        +delete($id)
    }

    class "M_Ulasan\n(from Robustness)" as M_Ulasan <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        #$useTimestamps
        --
        +getUlasanByProduk($produkId, $limit) : array
        +getRatingSummary($produkId) : array
        +findAll()
        +insert($data)
        +delete($id)
    }

    class "M_Pengaturan_Upselling\n(from Robustness)" as M_Pengaturan_Upselling <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        --
        +getSettings() : array
        +saveSettings($data) : bool
        +first()
        +insert($data)
        +update($id, $data)
    }

    class "M_Produk_Upsell\n(from Robustness)" as M_Produk_Upsell <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        #$useTimestamps
        --
        +getWithProductDetails()
        +findActiveUpsellForProduct($produkIdAsal)
        +getRecommendationsByUserId($userId, $limit) : array
        +find($id)
    }

    class "M_Upsell_Log\n(from Robustness)" as M_Upsell_Log <<entity>> {
        #$table
        #$primaryKey
        #$useAutoIncrement
        #$returnType
        #$allowedFields
        #$useTimestamps
        --
        +getLogByPesanan($pesananId)
        +logOffer($pesananId, $produkUpsellId, $userId) : int
        +recordResponse($pesananId, $status, $pesananBaruId) : bool
        +countAllResults()
    }

    class "M_Setting\n(from Robustness)" as M_Setting <<entity>> {
        #$table
        #$primaryKey
        #$allowedFields
        --
        +getSetting($key, $default)
        +setSetting($key, $value)
        +where($key, $val)
        +update($id, $data)
    }
}

' ==============================================================================
' RELASI 1: BOUNDARY (V_) -- CONTROL (C_)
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

V_Dashboard_Owner -- C_Owner_Dashboard
V_Laporan_Owner -- C_Owner_Laporan
V_Cetak_Laporan_Owner -- C_Owner_Laporan

' ==============================================================================
' RELASI 2: CONTROL (C_) -- ENTITY (M_)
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
C_Dashboard_Pelanggan -- M_Produk_Upsell
C_Dashboard_Pelanggan -- M_Upsell_Log
C_Dashboard_Pelanggan -- M_Ulasan
C_Dashboard_Pelanggan -- M_Pengaturan_Upselling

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
C_Owner_Dashboard -- M_Upsell_Log

C_Owner_Laporan -- M_Pesanan

@enduml
```
