# Dokumentasi Class Diagram Sistem E-Commerce Street Culture

Dokumen ini merupakan artefak perancangan berorientasi objek (**Class Diagram**) untuk sistem e-commerce **Street Culture** berbasis **CodeIgniter 4 (`^4.7`)** dan **MySQL / MariaDB**. Seluruh class, atribut, tipe data, visibilitas, method, relasi, dan kardinalitas pada dokumen ini disusun 100% sesuai dengan hasil pemindaian langsung terhadap `app/Models/`, `app/Database/Migrations/`, `app/Controllers/`, `app/Libraries/`, `app/Config/`, dan skema database aktual (`writable/backups/backup_sc_2026-11-02_072109.sql`).

---

## 1. Deskripsi Arsitektur Class

Sistem **Street Culture** menggunakan arsitektur **Model-View-Controller (MVC)** CodeIgniter 4 tanpa layer `app/Entities/` terpisah:
1. **Model & Persistence Layer (`app/Models/`):**
   Seluruh 13 class model (`UserModel`, `KategoriModel`, `ProdukModel`, `BundleModel`, `DiskonModel`, `PesananModel`, `PesananDetailModel`, `TransaksiPembayaranModel`, `UlasanModel`, `PengaturanUpsellingModel`, `ProdukUpsellModel`, `UpsellLogModel`, `SettingModel`) mewarisi `CodeIgniter\Model` (`extends Model`) dengan `$returnType = 'array'`.
   - Atribut tiap class domain merepresentasikan kolom tabel database aktual beserta Primary Key (`<<PK>>`), Foreign Key (`<<FK>>`), dan Unique Key (`<<UK>>`).
   - Sebagian model menyimpan query bisnis khusus di dalamnya (seperti `ProdukModel::getHargaFinal()`, `ProdukModel::getUpsellRecommendations()`, `DiskonModel::checkOverlap()`, `UlasanModel::getRatingSummary()`, `UpsellLogModel::logOffer()`, dan `PengaturanUpsellingModel::saveSettings()`).
2. **Tabel Pivot / Asosiatif (`diskon_produk`):**
   Menghubungkan relasi *Many-to-Many* antara `Diskon` dan `Produk` dengan foreign key cascade (`fk_dp_diskon`, `fk_dp_produk`), dikelola oleh `DiskonModel` dan dibaca oleh `ProdukModel`.
3. **Controller & Service Layer (`app/Controllers/` & `app/Libraries/`):**
   Operasi CRUD, autentikasi (`AuthController`), manajemen keranjang & checkout (`Website\DashboardController`), callback pembayaran (`PaymentCallbackController`), panel admin (`Admin\*`), dan laporan eksekutif (`Owner\*`) dipetakan ke entitas domain masing-masing beserta library integrasi **`MidtransService`** (`app/Libraries/MidtransService.php`) yang terhubung ke konfigurasi `Config\Midtrans`.

> **Catatan Konsistensi Skema Database:**
> - Tabel `produk_upsell` dan `upsell_log` sempat di-drop pada migrasi `2026-10-31-113000_OverhaulEngineUpsellingAutomatic.php` saat transisi ke algoritma otomatis berbasis `pengaturan_upselling`, namun kedua tabel tersebut masih terdapat di skema database terakhir dan masih digunakan oleh `ProdukUpsellModel`, `UpsellLogModel`, `Owner\DashboardController`, serta `Website\DashboardController::respondUpsell()`.
> - Tabel `pesanan_detail` menyimpan snapshot `produk_name` (`string`), bukan kolom `produk_id` FK keras (`ProdukUpsellModel::getRecommendationsByUserId()` mencocokkan nama produk via `TRIM(pr.nama_produk) = TRIM(pd.produk_name)`).

---

## 2. Tabel Kamus Class & Atribut (Traceability)

| Nama Class | Lokasi File di Kode | Atribut Utama (PK, FK, UK) | Relasi dengan Class Lain |
| :--- | :--- | :--- | :--- |
| **`User`** | `app/Models/UserModel.php` *(Tabel: `users`)* | `id` `<<PK>>`, `email` `<<UK>>`, `name`, `password`, `role` | `0..1` $\rightarrow$ `0..*` `Pesanan`; `1` `*--` `0..*` `Ulasan`; `1` $\rightarrow$ `0..*` `UpsellLog` |
| **`Kategori`** | `app/Models/KategoriModel.php` *(Tabel: `kategori`)* | `id` `<<PK>>`, `nama_kategori` | `0..1` `o--` `0..*` `Produk` |
| **`Produk`** | `app/Models/ProdukModel.php` *(Tabel: `produk`)* | `id` `<<PK>>`, `id_kategori` `<<FK>>`, `nama_produk`, `harga`, `stok`, `kategori_bahan`, `tingkatan`, `sizes` | `0..*` `--o` `0..1` `Kategori`; `1` `*--` `0..*` `ProdukBundle` (`main`); `1` $\rightarrow$ `0..*` `ProdukBundle` (`bundle`); `1` `*--` `0..*` `DiskonProduk`; `1` `*--` `0..*` `Ulasan`; `1` $\rightarrow$ `0..*` `ProdukUpsell`; `..>` `PengaturanUpselling` |
| **`ProdukBundle`** | `app/Models/BundleModel.php` *(Tabel: `produk_bundle`)* | `id` `<<PK>>`, `main_product_id` `<<FK>>`, `bundle_product_id` `<<FK>>`, `bundle_image`, `keterangan_bundle` | `0..*` `--*` `1` `Produk` (`main_product_id`); `0..*` `--` `1` `Produk` (`bundle_product_id`) |
| **`Diskon`** | `app/Models/DiskonModel.php` *(Tabel: `diskon`)* | `id` `<<PK>>`, `nama_promo`, `tipe_diskon`, `nilai_diskon`, `tanggal_mulai`, `tanggal_selesai`, `is_active` | `1` `*--` `0..*` `DiskonProduk` |
| **`DiskonProduk`** | `app/Models/DiskonModel.php` *(Tabel pivot: `diskon_produk`)* | `id` `<<PK>>`, `diskon_id` `<<FK>>`, `produk_id` `<<FK>>` | `0..*` `--*` `1` `Diskon`; `0..*` `--*` `1` `Produk` |
| **`Pesanan`** | `app/Models/PesananModel.php` *(Tabel: `pesanan`)* | `id` `<<PK>>`, `user_id` `<<FK>>`, `tanggal`, `total`, `status`, `midtrans_order_id`, `midtrans_snap_token`, `nomor_resi` | `0..*` `--` `0..1` `User`; `1` `*--` `1..*` `PesananDetail`; `1` `*--` `0..*` `TransaksiPembayaran`; `1` `*--` `0..*` `Ulasan`; `1` $\rightarrow$ `0..*` `UpsellLog` |
| **`PesananDetail`** | `app/Models/PesananDetailModel.php` *(Tabel: `pesanan_detail`)* | `id` `<<PK>>`, `pesanan_id` `<<FK>>`, `produk_name`, `harga`, `qty`, `size` | `1..*` `--*` `1` `Pesanan` |
| **`TransaksiPembayaran`** | `app/Models/TransaksiPembayaranModel.php` *(Tabel: `transaksi_pembayaran`)* | `id` `<<PK>>`, `pesanan_id` `<<FK>>`, `midtrans_order_id`, `midtrans_transaction_id`, `payment_type`, `gross_amount`, `transaction_status` | `0..*` `--*` `1` `Pesanan`; `<..` `MidtransService` |
| **`Ulasan`** | `app/Models/UlasanModel.php` *(Tabel: `ulasan`)* | `id` `<<PK>>`, `pesanan_id` `<<FK>>`, `produk_id` `<<FK>>`, `user_id` `<<FK>>`, `rating`, `komentar` | `0..*` `--*` `1` `Pesanan`; `0..*` `--*` `1` `Produk`; `0..*` `--*` `1` `User` |
| **`PengaturanUpselling`** | `app/Models/PengaturanUpsellingModel.php` *(Tabel: `pengaturan_upselling`)* | `id` `<<PK>>`, `persentase_kenaikan`, `upgrade_tipis`, `upgrade_sedang`, `upgrade_tebal`, `upgrade_eksklusif` | `<..` `Produk`; `..>` `Setting` |
| **`ProdukUpsell`** | `app/Models/ProdukUpsellModel.php` *(Tabel: `produk_upsell`)* | `id` `<<PK>>`, `produk_id_asal` `<<FK>>`, `produk_id_tujuan` `<<FK>>`, `selisih_harga`, `is_active` | `0..*` `--` `1` `Produk` (asal/tujuan); `0..1` $\rightarrow$ `0..*` `UpsellLog`; `..>` `Setting` |
| **`UpsellLog`** | `app/Models/UpsellLogModel.php` *(Tabel: `upsell_log`)* | `id` `<<PK>>`, `pesanan_asal_id` `<<FK>>`, `pesanan_baru_id` `<<FK>>`, `produk_upsell_id` `<<FK>>`, `user_id` `<<FK>>`, `status` | `0..*` `--` `1` `Pesanan` (asal/baru); `0..*` `--` `1` `User`; `0..*` `--` `0..1` `ProdukUpsell` |
| **`Setting`** | `app/Models/SettingModel.php` *(Tabel: `settings`)* | `id` `<<PK>>`, `parameter` `<<UK>>`, `nilai` | `<..` `PengaturanUpselling`; `<..` `ProdukUpsell` |
| **`MidtransService`** | `app/Libraries/MidtransService.php` & `app/Config/Midtrans.php` | `#config` (`Config\Midtrans`: `serverKey`, `clientKey`, `isProduction`, `isSanitized`, `is3ds`) | `..>` `Pesanan`; `..>` `TransaksiPembayaran` |

---

## 3. Penjelasan Relasi & Kardinalitas

1. **`Kategori "0..1" o-- "0..*" Produk` (*Aggregation*):**
   - Kolom `produk.id_kategori` bersifat *nullable* dengan constraint `fk_produk_kategori` (`ON DELETE SET NULL ON UPDATE CASCADE`). Satu kategori dapat membawahi banyak produk (`0..*`), namun jika kategori dihapus, produk tidak ikut terhapus melainkan `id_kategori` diset menjadi `NULL` (diperkuat transaksi eksplisit di `Admin\KategoriController::delete()`).
2. **`Produk "1" *-- "0..*" ProdukBundle` & `Produk "1" --> "0..*" ProdukBundle` (*Composition & Association*):**
   - Tabel `produk_bundle` memiliki dua FK ke `produk.id`: `main_product_id` (`produk_bundle_ibfk_1`) dan `bundle_product_id` (`produk_bundle_ibfk_2`), keduanya `ON DELETE CASCADE`. Relasi `main_product_id` dimodelkan sebagai *Composition* karena kepemilikan paket bundle melekat pada produk utamanya.
3. **`Diskon "1" *-- "0..*" DiskonProduk` & `Produk "1" *-- "0..*" DiskonProduk` (*Composition via Pivot*):**
   - Satu program diskon dapat berlaku untuk banyak produk sekaligus, dan satu produk dapat terdaftar pada berbagai periode promo melalui tabel penghubung `diskon_produk` (`fk_dp_diskon`, `fk_dp_produk`, `ON DELETE CASCADE`). `DiskonModel::checkOverlap()` memastikan tidak ada produk yang memiliki dua promo aktif bentrok pada rentang tanggal yang sama.
4. **`User "0..1" --> "0..*" Pesanan` (*Association*):**
   - Satu pengguna (`users`) dapat membuat nol hingga banyak pesanan (`pesanan.user_id`). Saat akun user dihapus di `Admin\UserController::delete()`, kolom `pesanan.user_id` diubah menjadi `NULL` agar histori transaksi toko tetap terjaga, sehingga kardinalitas sisi `User` adalah `0..1`.
5. **`Pesanan "1" *-- "1..*" PesananDetail` (*Composition*):**
   - Setiap pesanan wajib memiliki minimal satu baris item detail (`pesanan_detail.pesanan_id`) yang dibuat dalam satu transaksi DB pada `DashboardController::proses_pesanan()` maupun `respondUpsell()`. Constraint `pesanan_detail_ibfk_1` menggunakan `ON DELETE CASCADE`, sehingga penghapusan `Pesanan` otomatis menghapus seluruh detail itemnya.
6. **`Pesanan "1" *-- "0..*" TransaksiPembayaran` (*Composition*):**
   - Satu pesanan dapat memiliki beberapa catatan log webhook/callback pembayaran di `transaksi_pembayaran.pesanan_id` (misalnya status `pending`, lalu `settlement` atau `expire`). Ketika pesanan dihapus oleh admin (`Admin\PesananController::delete()`), seluruh log `transaksi_pembayaran` terkait ikut dihapus dalam transaksi database.
7. **`Pesanan "1" *-- "0..*" Ulasan`, `Produk "1" *-- "0..*" Ulasan`, `User "1" *-- "0..*" Ulasan` (*Composition*):**
   - Tabel `ulasan` terikat ke `pesanan.id`, `produk.id`, dan `users.id` melalui tiga FK `NOT NULL` dengan aturan `ON DELETE CASCADE` (`ulasan_ibfk_1`, `ulasan_ibfk_2`, `ulasan_ibfk_3`). Satu user dapat menulis ulasan hanya pada pesanan berstatus `selesai` (`DashboardController::simpan_ulasan()`).
8. **`Produk "1" --> "0..*" ProdukUpsell` (*Association*):**
   - `ProdukUpsellModel` menghubungkan `produk_id_asal` ke `produk_id_tujuan` pada tabel `produk` untuk konfigurasi penawaran upgrade manual.
9. **`Pesanan "1" --> "0..*" UpsellLog`, `User "1" --> "0..*" UpsellLog`, `ProdukUpsell "0..1" --> "0..*" UpsellLog` (*Association*):**
   - `upsell_log` mencatat riwayat penawaran upselling pada `pesanan_asal_id`, referensi `pesanan_baru_id` jika diterima (`accepted`), `user_id` penerima tawaran, serta `produk_upsell_id`.
10. **Relasi Ketergantungan (`..>`) Konfigurasi & Payment Gateway:**
    - `ProdukModel::getUpsellRecommendations()` membaca batas `persentase_kenaikan` dan mapping target bahan dari `PengaturanUpselling`.
    - `PengaturanUpsellingModel::saveSettings()` menyinkronkan parameter ke `Setting`, sementara `ProdukUpsellModel::getRecommendationsByUserId()` membaca fallback slot produk 1–3 dari `Setting`.
    - `MidtransService` memproses pembuatan token Snap (`getSnapToken()`), pengecekan status (`getStatus()`), dan verifikasi SHA-512 webhook (`verifySignature()`) untuk `Pesanan` dan `TransaksiPembayaran`.

---

## 4. Kode PlantUML Class Diagram (Siap Render)

```plantuml
@startuml Class_Diagram_Street_Culture
skinparam classAttributeIconSize 0
skinparam linetype ortho
skinparam shadowing false
skinparam roundcorner 4
skinparam defaultFontName "Segoe UI", Arial, sans-serif
skinparam defaultFontSize 11
skinparam nodesep 45
skinparam ranksep 55

skinparam class {
    BackgroundColor #FFFFFF
    BorderColor #222222
    HeaderBackgroundColor #F4F6F8
    FontColor #111111
}

' ==============================================================================
' MODUL AUTENTIKASI & PENGGUNA
' ==============================================================================
class User {
    +id : int <<PK>>
    +name : string
    +email : string <<UK>>
    +password : string
    +role : string
    +created_at : timestamp
    +updated_at : timestamp
    --
    +login()
    +attemptLogin()
    +register()
    +attemptRegister()
    +logout()
    -redirectByRole(role : string)
    +account()
    +getData()
    +store()
    +edit(id : int)
    +update()
    +delete(idParam : int)
}

' ==============================================================================
' MODUL KATALOG, PRODUK, BUNDLE & DISKON
' ==============================================================================
class Kategori {
    +id : int <<PK>>
    +nama_kategori : string
    +created_at : timestamp
    +updated_at : timestamp
    --
    +getData()
    +store()
    +edit(id : int)
    +update(id : int)
    +delete(id : int)
    +category(slug : string)
}

class Produk {
    +id : int <<PK>>
    +id_kategori : int <<FK>>
    +nama_produk : string
    +harga : int
    +stok : int
    +gambar : string
    +foto_belakang : string
    +foto_detail : string
    +gambar2..gambar5 : string
    +deskripsi : text
    +bahan : string
    +kategori_bahan : enum
    +tingkatan : enum
    +sizes : string
    +created_at : timestamp
    +updated_at : timestamp
    --
    +getProdukKategori() : array
    +getHargaFinal(produkId : int, hargaAsli : int) : array
    +getRecommendationsByUserId(userId : int, limit : int) : array
    +getUpsellRecommendations(hargaDasar : int, bahanDasar : string, kategoriId : mixed, baseProductId : int, limit : int) : array
    +catalog()
    +detail(id : int)
    +getData()
    +getAllList()
    +store()
    +edit(id : int)
    +update()
    +delete(idParam : int)
    -produkRules(isUpdate : bool) : array
}

class ProdukBundle {
    +id : int <<PK>>
    +main_product_id : int <<FK>>
    +bundle_product_id : int <<FK>>
    +bundle_image : string
    +keterangan_bundle : text
    +harga_bundle_acc : int
    +harga_bundle_full : int
    +created_at : timestamp
    --
    +bundle_detail(id : int)
    +saveBundle()
    +getExistingBundles(id : int)
    +prepare_bundle_checkout()
}

class Diskon {
    +id : int <<PK>>
    +nama_promo : string
    +tipe_diskon : enum
    +nilai_diskon : int
    +tanggal_mulai : date
    +tanggal_selesai : date
    +is_active : tinyint
    +created_at : timestamp
    --
    +getProdukByDiskonId(diskonId : int) : array
    +syncProduk(diskonId : int, produkIds : array) : void
    +checkOverlap(produkIds : array, tglMulai : string, tglSelesai : string, excludeDiskonId : int) : array
    +getData()
    +store()
    +toggle(id : int)
    +delete(id : int)
}

class DiskonProduk {
    +id : int <<PK>>
    +diskon_id : int <<FK>>
    +produk_id : int <<FK>>
    --
}

' ==============================================================================
' MODUL TRANSAKSI, PEMBAYARAN MIDTRANS & ULASAN
' ==============================================================================
class Pesanan {
    +id : int <<PK>>
    +user_id : int <<FK>>
    +tanggal : date
    +nama_pelanggan : string
    +email_pelanggan : string
    +nomor_telepon : string
    +alamat_lengkap : text
    +kota : string
    +catatan_pembayaran : string
    +total : decimal
    +midtrans_order_id : string
    +midtrans_snap_token : string
    +status : enum
    +bukti_pembayaran : string
    +nomor_resi : string
    +created_at : datetime
    +updated_at : datetime
    --
    +getPesananByUser(userId : int) : array
    +getPenjualanPerBulan() : array
    +cart()
    +addToCart()
    +updateQty()
    +deleteItem(index : int)
    +updateSize()
    +checkout()
    +proses_pesanan()
    +riwayat()
    +lacak()
    +lihat_resi(id : int)
    +konfirmasiSelesai(id : int)
    +orderSuccess(id : int)
    +bayarUlang(id : int)
    +getData()
    +store()
    +updateStatus()
    +detail(id : int)
    +syncPayment(id : int)
    +delete(idParam : int)
    +print()
}

class PesananDetail {
    +id : int <<PK>>
    +pesanan_id : int <<FK>>
    +produk_name : string
    +gambar : string
    +harga : int
    +qty : int
    +size : string
    --
    +insert(data : array)
    +findAll()
}

class TransaksiPembayaran {
    +id : int <<PK>>
    +pesanan_id : int <<FK>>
    +midtrans_order_id : string
    +midtrans_transaction_id : string
    +payment_type : string
    +gross_amount : decimal
    +transaction_status : string
    +settlement_time : datetime
    +raw_response : text
    +created_at : datetime
    --
    +notification() : ResponseInterface
    +finish() : ResponseInterface
}

class MidtransService {
    #config : MidtransConfig
    --
    +getClientKey() : string
    +isProduction() : bool
    +getSnapUrl() : string
    +getSnapToken(params : array) : string
    +getStatus(midtransOrderId : string) : mixed
    +verifySignature(orderId : string, statusCode : string, grossAmount : string, signatureKey : string) : bool
}

class Ulasan {
    +id : int <<PK>>
    +pesanan_id : int <<FK>>
    +produk_id : int <<FK>>
    +user_id : int <<FK>>
    +rating : tinyint
    +komentar : text
    +created_at : timestamp
    --
    +getUlasanByProduk(produkId : int, limit : int) : array
    +getRatingSummary(produkId : int) : array
    +simpan_ulasan()
    +getData()
    +delete()
}

' ==============================================================================
' MODUL ENGINE UPSELLING & PENGATURAN SISTEM
' ==============================================================================
class PengaturanUpselling {
    +id : int <<PK>>
    +persentase_kenaikan : int
    +upgrade_tipis : string
    +upgrade_sedang : string
    +upgrade_tebal : string
    +upgrade_eksklusif : string
    +updated_at : datetime
    --
    +getSettings() : array
    +saveSettings(data : array) : bool
    +index()
    +save()
}

class ProdukUpsell {
    +id : int <<PK>>
    +produk_id_asal : int <<FK>>
    +produk_id_tujuan : int <<FK>>
    +tingkatan_asal : string
    +tingkatan_tujuan : string
    +keunggulan_bahan : text
    +selisih_harga : int
    +is_active : tinyint
    +created_at : datetime
    +updated_at : datetime
    --
    +getWithProductDetails() : array
    +findActiveUpsellForProduct(produkIdAsal : int) : array
    +getRecommendationsByUserId(userId : int, limit : int) : array
}

class UpsellLog {
    +id : int <<PK>>
    +pesanan_asal_id : int <<FK>>
    +pesanan_baru_id : int <<FK>>
    +produk_upsell_id : int <<FK>>
    +user_id : int <<FK>>
    +status : string
    +created_at : datetime
    +responded_at : datetime
    --
    +getLogByPesanan(pesananId : int) : array
    +logOffer(pesananId : int, produkUpsellId : int, userId : int) : int
    +recordResponse(pesananId : int, status : string, pesananBaruId : int) : bool
    +respondUpsell()
}

class Setting {
    +id : int <<PK>>
    +parameter : string <<UK>>
    +nilai : string
    --
    +getSetting(key : string, default : mixed) : mixed
    +setSetting(key : string, value : mixed) : bool
    +index()
    +updateBackground()
}

' ==============================================================================
' RELASI & KARDINALITAS ANTAR-CLASS
' ==============================================================================
Kategori "0..1" o-- "0..*" Produk : memiliki >
Produk "1" *-- "0..*" ProdukBundle : produk utama >
Produk "1" --> "0..*" ProdukBundle : produk pasangan >
Diskon "1" *-- "0..*" DiskonProduk : mencakup >
Produk "1" *-- "0..*" DiskonProduk : mendapat promo >

User "0..1" --> "0..*" Pesanan : memesan >
Pesanan "1" *-- "1..*" PesananDetail : memiliki >
Pesanan "1" *-- "0..*" TransaksiPembayaran : mencatat log >
MidtransService ..> Pesanan : membuat Snap Token >
MidtransService ..> TransaksiPembayaran : verifikasi callback >

Pesanan "1" *-- "0..*" Ulasan : menerima >
Produk "1" *-- "0..*" Ulasan : diulas pada >
User "1" *-- "0..*" Ulasan : menulis >

Produk "1" --> "0..*" ProdukUpsell : asal & tujuan >
Pesanan "1" --> "0..*" UpsellLog : pesanan asal/baru >
User "1" --> "0..*" UpsellLog : merespon >
ProdukUpsell "0..1" --> "0..*" UpsellLog : referensi tawaran >

Produk ..> PengaturanUpselling : membaca aturan % & bahan >
PengaturanUpselling ..> Setting : sinkronisasi >
ProdukUpsell ..> Setting : membaca slot rekomendasi >

@enduml
```
