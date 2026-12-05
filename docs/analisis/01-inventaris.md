# Dokumen Inventaris Teknis Sistem Existing (As-Is)
**Brand:** Street Culture  
**Tanggal Analisis:** 28 Oktober 2026  
**Status Sistem:** CodeIgniter 4.7 Web Application (Existing)

---

## 1. Ringkasan Eksekutif & Temuan Kritis Tumpukan Teknologi (Tech Stack)

Berdasarkan pemeriksaan langsung pada berkas konfigurasi, dependensi, dan kode sumber di repository ini, ditemukan perbedaan mendasar antara **klaim dokumen skripsi** dan **fakta kode riil**:

| Aspek | Klaim Laporan Skripsi / Prompt | Fakta Riil di Kode Sumber | Bukti Berkas |
|---|---|---|---|
| **Framework Backend** | Laravel | **CodeIgniter 4 (v4.7.x)** *(Ditetapkan sebagai stack target final)* | [composer.json](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/composer.json#L14), [spark](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/spark#L1) |
| **Versi PHP Minimum** | PHP 8.2 | PHP ^8.2 (Cocok) | [composer.json](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/composer.json#L13) |
| **Framework CSS** | Tailwind CSS | **Bootstrap 5.3.2 CDN + Custom Vanilla CSS** | [main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php#L14-L23), [style.css](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L1) |
| **Asset Bundler / Build Tool** | Vite / NPM | **Tidak Ada (`package.json` TIDAK DITEMUKAN)** | Pemeriksaan direktori root & public |
| **Payment Gateway** | Midtrans (Snap/Core API) | **Dummy QR Code + Unggah Bukti Transfer Manual** | [checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L251), [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L324-L348) |
| **Database Migrations** | File Migrasi Framework | **SQL Dump Manual (`street_culture_test.sql`)** | Folder `app/Database/Migrations/` hanya berisi `.gitkeep` |

> **Catatan Keputusan Arsitektur:** Pemilik proyek telah secara resmi menetapkan untuk **TETAP MENGGUNAKAN CodeIgniter 4.7**. Seluruh pengembangan lanjutan (Upselling, Midtrans, Diskon, Ulasan, dan UI) dilakukan di atas framework CodeIgniter 4, dan teks laporan skripsi akan diselaraskan menggantikan rujukan kata Laravel.

---

## 2. Dependensi & Lingkungan Eksekusi

### 2.1 Composer Packages (`composer.json` & `composer.lock`)
- **PHP:** `^8.2`
- **Framework Core:** `codeigniter4/framework: ^4.7`
- **Require-Dev:**
  - `fakerphp/faker: ^1.9`
  - `mikey179/vfsstream: ^1.6`
  - `phpunit/phpunit: ^10.5.16`
- **Midtrans SDK:** `TIDAK DITEMUKAN` baik di `composer.json` maupun `composer.lock`.
- **Autoloading:** PSR-4 mapping `App\` -> `app/` dan `Config\` -> `app/Config/`.

### 2.2 Frontend Packages (`package.json`)
- `package.json` **TIDAK DITEMUKAN** di seluruh repositori.
- Tidak terdapat dependensi Node.js, Vite, Webpack, Tailwind CLI, maupun postcss.
- Seluruh asset frontend dimuat langsung melalui CDN eksternal dan berkas statis di folder `public/assets/`.

### 2.3 Lingkungan Server & Konfigurasi Lingkungan
- **Web Server Target:** Apache (tersedia [.htaccess](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/.htaccess) dengan mod_rewrite mengarah ke `public/index.php`).
- **Database Engine:** MySQL / MariaDB (header sql dump: `10.4.32-MariaDB`).
- **Konfigurasi Lingkungan:** Berkas `.env` tersedia di root (sesuai aturan, isi rahasia tidak dibuka). Template `.env.example` tidak ditemukan di root, hanya ada instruksi setup di [README.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/README.md#L28).

---

## 3. Arsitektur Perangkat Lunak

### 3.1 Pola Arsitektur
- Menggunakan arsitektur **Model-View-Controller (MVC) murni** standar CodeIgniter 4.
- Tidak terdapat layer *Service*, *Repository*, *Action*, atau *DTO*.
- Logika bisnis, query database lanjutan, manipulasi sesi, dan orkestrasi transaksi ditangani langsung di dalam Controller ([DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php), [ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php)).

### 3.2 Autentikasi dan Manajemen Sesi
- **Mekanisme:** Session berbasis native PHP via CodeIgniter Session Service.
- **Controller Auth:** [App\Controllers\AuthController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php)
  - `attemptLogin()`: Mencocokkan email dan melakukan verifikasi kata sandi dengan `password_verify($password, $user['password'])`. Setelah sukses, sesi diregenerasi dengan `session()->regenerate()` dan menyimpan variabel: `user_id`, `name`, `email`, `role`, `isLoggedIn`.
  - `attemptRegister()`: Menerima nama, email, password; melakukan validasi manual; menyimpan ke tabel `users` dengan enkripsi `password_hash($password, PASSWORD_DEFAULT)` dan `role = 'user'`.
  - `logout()`: Memanggil `session()->destroy()` dan mengarahkan kembali ke `/`.
- **Pengalihan Berdasarkan Peran (Role Redirection):**
  - Role `admin` -> `/admin/dashboard`
  - Role `owner` -> `/owner/dashboard`
  - Role `user` -> `/`

### 3.3 Middleware / Filter & Keamanan
- **Filter Class:** [App\Filters\AuthFilter](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Filters/AuthFilter.php)
  - Memeriksa `session()->get('isLoggedIn')`. Jika belum login, menyimpan `redirect_url` ke session dan me-redirect ke `/login`.
  - Memeriksa argumen peran (`$arguments`), mencocokkan dengan `session()->get('role')`. Jika tidak sesuai, me-redirect ke `/` dengan pesan akses ditolak.
- **Registrasi Filter:** Dikonfigurasi pada [Config\Filters](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php):
  - Alias `'auth'` memetakan ke `\App\Filters\AuthFilter::class`.
  - Filter grup terpasang di [Config\Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php) (`auth:user`, `auth:admin`, `auth:owner`).
- **Status Keamanan Global:**
  - **CSRF Protection:** **NONAKTIF** secara global di [Config\Filters.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php#L49) (`// 'csrf'`). Beberapa form memanggil `<?= csrf_field() ?>`, namun validasi filter tidak mengecek token tersebut saat request masuk.
  - **Rate Limiting / Throttler:** **TIDAK DITEMUKAN** pada rute login maupun registrasi.
  - **Validasi Form Terpusat:** Controller auth menggunakan validasi if-else sederhana, belum memanfaatkan fitur `\CodeIgniter\Validation\Validation`.

---

## 4. Inventaris Rute (Routing Inventory)

Sumber: [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php)

### 4.1 Area Publik (Tamu / Guest)
| HTTP Method | URI Pattern | Handler (Controller@Method) | Deskripsi |
|---|---|---|---|
| GET | `/` | `Home::index` | Beranda (Hero, Deskripsi Fitur, 3 Kategori, Background Slider) |
| GET | `about` | `Home::about` | Halaman profil dan lokasi brand Street Culture di Subang |
| GET | `contact` | `Home::contact` | Tautan WhatsApp & Instagram brand |
| GET | `design` | `Home::design` | Galeri karya dan artwork streetwear |
| GET | `category/(:segment)` | `Home::category/$1` | Daftar produk per kategori (`tshirt`, `pants`, `accessories`) + fitur cari |
| GET | `catalog` | `Home::catalog` | Seluruh produk katalog publik dengan pencarian |
| GET | `product/(:num)` | `Home::detail/$1` | Detail produk & modal bundle cross-selling |
| GET | `detail/(:num)` | `Home::detail/$1` | Alias detail produk |
| GET | `home/bundle_detail/(:num)` | `Home::bundle_detail/$1` | Detail paket bundling (cross-selling package) |
| GET | `bundle/(:num)` | `Home::bundle_detail/$1` | Alias detail bundle |
| GET | `website/bundle/detail/(:num)` | `Home::bundle_detail/$1` | Alias detail bundle |

### 4.2 Area Autentikasi
| HTTP Method | URI Pattern | Handler | Deskripsi |
|---|---|---|---|
| GET | `login` | `AuthController::login` | Form login multi-role |
| POST | `login` | `AuthController::attemptLogin` | Pemrosesan autentikasi |
| GET | `register` | `AuthController::register` | Form pendaftaran akun pembeli |
| POST | `register` | `AuthController::attemptRegister` | Penyimpanan akun pembeli baru |
| GET | `logout` | `AuthController::logout` | Menghapus sesi dan keluar |

### 4.3 Area Pelanggan (User Area - Filter `auth:user`)
Prefix: `/dashboard/`
| HTTP Method | URI Pattern | Handler | Deskripsi |
|---|---|---|---|
| GET | `dashboard` | `Website\DashboardController::index` | Beranda dashboard pelanggan |
| GET | `dashboard/account` | `Website\DashboardController::account` | Informasi akun pelanggan |
| GET | `dashboard/cart` | `Website\DashboardController::cart` | Tampilan keranjang belanja sesi |
| POST | `dashboard/addToCart` | `Website\DashboardController::addToCart` | Tambah item ke keranjang (AJAX / POST) |
| GET | `dashboard/cart/remove/(:num)`| `Website\DashboardController::removeFromCart/$1` | Hapus baris item dari keranjang |
| GET/POST | `dashboard/checkout` | `Website\DashboardController::checkout` | Halaman ringkasan order & form checkout |
| POST | `dashboard/proses_pesanan` | `Website\DashboardController::proses_pesanan` | Simpan order ke DB & redirect riwayat |
| GET | `dashboard/riwayat` | `Website\DashboardController::riwayat` | Daftar riwayat transaksi pelanggan |
| GET | `dashboard/lacak` | `Website\DashboardController::lacak` | Daftar pesanan aktif untuk pelacakan |
| GET | `dashboard/lihat_resi/(:num)` | `Website\DashboardController::lihat_resi/$1` | Detail resi pengiriman J&T per pesanan |
| POST | `dashboard/upload_bukti/(:num)`| `Website\DashboardController::upload_bukti/$1` | Unggah file bukti pembayaran transfer |
| GET | `dashboard/ulasan` | `Website\DashboardController::ulasan` | Halaman daftar item untuk diberi ulasan |
| GET | `dashboard/logout` | `Website\DashboardController::logout` | Logout sesi pelanggan |
| *Anomaly* | *(TIDAK DITEMUKAN)* | `Website\DashboardController::simpan_ulasan` | Method ada di controller tapi rute POST tidak terdaftar |

### 4.4 Area Administrator (Admin Area - Filter `auth:admin`)
Prefix: `/admin/`
| HTTP Method | URI Pattern | Handler | Deskripsi |
|---|---|---|---|
| GET | `admin` & `admin/dashboard` | `Admin\DashboardController::index` | Dashboard metrik admin |
| GET | `admin/settings` | `Admin\SettingController::index` | Konfigurasi background situs |
| POST | `admin/settings/updateBackground`| `Admin\SettingController::updateBackground`| Update background upload |
| GET | `admin/user` | `Admin\UserController::index` | Tampilan kelola pengguna |
| GET | `admin/user/getData` | `Admin\UserController::getData` | JSON DataTables pengguna |
| POST | `admin/user/store` | `Admin\UserController::store` | Tambah pengguna baru |
| GET | `admin/user/edit/(:num)` | `Admin\UserController::edit/$1` | Ambil 1 user untuk modal edit |
| POST | `admin/user/update` | `Admin\UserController::update` | Simpan perubahan data pengguna |
| POST | `admin/user/delete` | `Admin\UserController::delete` | Hapus pengguna |
| GET | `admin/produk` | `Admin\ProdukController::index` | Tampilan kelola produk & bundle |
| GET | `admin/produk/getData` | `Admin\ProdukController::getData` | JSON DataTables produk |
| GET | `admin/produk/getAllList` | `Admin\ProdukController::getAllList` | JSON daftar ringkas produk |
| POST | `admin/produk/store` | `Admin\ProdukController::store` | Tambah produk baru + upload gambar |
| GET | `admin/produk/edit/(:num)` | `Admin\ProdukController::edit/$1` | Ambil data produk untuk form edit |
| POST | `admin/produk/update` | `Admin\ProdukController::update` | Simpan perubahan produk & ganti gambar |
| POST | `admin/produk/delete` | `Admin\ProdukController::delete` | Hapus produk beserta bundle terkait |
| GET | `admin/produk/getExistingBundles/(:num)`| `Admin\ProdukController::getExistingBundles/$1`| JSON relasi bundle produk tertentu |
| POST | `admin/produk/saveBundle` | `Admin\ProdukController::saveBundle` | Simpan relasi bundle cross-selling |
| GET | `admin/kategori` | `Admin\KategoriController::index` | Tampilan kelola kategori |
| GET | `admin/kategori/create` | `Admin\KategoriController::create` | Form tambah kategori |
| POST | `admin/kategori/store` | `Admin\KategoriController::store` | Simpan kategori baru |
| GET | `admin/kategori/edit/(:num)` | `Admin\KategoriController::edit/$1` | Form edit kategori |
| POST | `admin/kategori/update/(:num)`| `Admin\KategoriController::update/$1` | Simpan update kategori |
| GET | `admin/kategori/delete/(:num)`| `Admin\KategoriController::delete/$1` | Hapus kategori |
| GET | `admin/pesanan` | `Admin\PesananController::index` | Tampilan monitoring pesanan |
| GET | `admin/pesanan/getData` | `Admin\PesananController::getData` | JSON DataTables pesanan |
| GET | `admin/pesanan/detail/(:num)`| `Admin\PesananController::detail/$1` | JSON detail pesanan untuk modal |
| POST | `admin/pesanan/store` | `Admin\PesananController::store` | Update status & nomor resi pesanan |
| POST | `admin/pesanan/delete` | `Admin\PesananController::delete` | Hapus record pesanan |
| POST | `admin/pesanan/updateStatus` | *(Method TIDAK DITEMUKAN di Controller)* | Rute terdaftar tapi method tidak ada |
| GET | `admin/laporan` | `Admin\LaporanController::index` | Halaman laporan penjualan admin |
| GET | `admin/laporan/getData` | `Admin\LaporanController::getData` | JSON DataTables filter tanggal laporan |

### 4.5 Area Pemilik (Owner Area - Filter `auth:owner`)
Prefix: `/owner/`
| HTTP Method | URI Pattern | Handler | Deskripsi |
|---|---|---|---|
| GET | `owner` & `owner/dashboard` | `Owner\DashboardController::index` | Dashboard statistik pendapatan, total pesanan & grafik tren 30 hari |
| GET | `owner/laporan` | `Owner\LaporanController::index` | Laporan penjualan dengan filter rentang tanggal |
| GET | `owner/laporan/print` | `Owner\LaporanController::print` | Tampilan cetak (print view) laporan penjualan |

---

## 5. Struktur Database & Model (Database Inventory)

Sumber: [street_culture_test.sql](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/street_culture_test.sql) dan [Database/street_culture.sql](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/Database/street_culture.sql).

### 5.1 Tabel-Tabel Sistem Existing

#### 1. Tabel `users`
Menyimpan akun pengguna untuk semua peran.
- `id` (int(11), PK, Auto Increment)
- `name` (varchar(100), NULLABLE)
- `email` (varchar(100), UNIQUE)
- `password` (varchar(255))
- `role` (varchar(20)) — nilai riil: `'admin'`, `'owner'`, `'user'`
- `created_at` (timestamp, NULLABLE)
- `updated_at` (timestamp, NULLABLE)
- *Catatan Anomali:* Pada [Admin\UserController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/UserController.php#L64), kode mencoba membaca `$request->getPost('username')` dan menampilkannya, padahal kolom di tabel bernama `name`. Akibatnya beberapa record memiliki nama bernilai `NULL`.

#### 2. Tabel `kategori`
Kategori produk streetwear.
- `id` (int(11), PK, Auto Increment)
- `nama_kategori` (varchar(100)) — data riil: `Tshirt`, `Pants`, `Accessories`
- `created_at` (timestamp, default current_timestamp)
- `updated_at` (timestamp, on update current_timestamp)

#### 3. Tabel `produk`
Katalog barang dagangan.
- `id` (int(11), PK, Auto Increment)
- `nama_produk` (varchar(150))
- `gambar` (varchar(255))
- `gambar2`, `gambar3`, `gambar4`, `gambar5` (varchar(255), NULLABLE)
- `id_kategori` (int(11), FK ke `kategori.id`, ON DELETE SET NULL ON UPDATE CASCADE)
- `harga` (int(11))
- `stok` (int(11))
- `deskripsi` (text, NULLABLE)
- `created_at` (timestamp, default current_timestamp)
- `updated_at` (timestamp, on update current_timestamp)
- *Catatan Anomali:* Kolom ukuran (`sizes`) dan kolom bahan (`material`/`bahan`) **TIDAK ADA** di tabel. Di controller/view, ukuran di-hardcode `['S', 'M', 'L', 'XL']`.

#### 4. Tabel `produk_bundle` (Implementasi Cross-Selling Existing)
Mendefinisikan pasangan bundle rekomendasi produk.
- `id` (int(11), PK, Auto Increment)
- `main_product_id` (int(11), FK ke `produk.id`, ON DELETE CASCADE)
- `bundle_product_id` (int(11), FK ke `produk.id`, ON DELETE CASCADE)
- `bundle_image` (varchar(255), NULLABLE)
- `keterangan_bundle` (text, NULLABLE)
- `harga_bundle_acc` (int(11), default 0)
- `harga_bundle_full` (int(11), default 0)
- `created_at` (timestamp, default current_timestamp)

#### 5. Tabel `pesanan`
Header transaksi pembelian.
- `id` (int(11), PK, Auto Increment)
- `user_id` (int(11), NULLABLE — relasi logis ke `users.id` tanpa formal FK constraint di SQL dump)
- `tanggal` (date)
- `nama_pelanggan` (varchar(100), default 'Pelanggan Umum')
- `email_pelanggan` (varchar(100), NULLABLE)
- `nomor_telepon` (varchar(20), NULLABLE)
- `alamat_lengkap` (text, NULLABLE)
- `kota` (varchar(50), NULLABLE)
- `catatan_pembayaran` (varchar(255), NULLABLE)
- `total` (decimal(10,2))
- `status` (`enum('pending','lunas','proses','dikirim','selesai','dibatalkan')`, default `'pending'`)
- `bukti_pembayaran` (varchar(255), NULLABLE)
- `nomor_resi` (varchar(50), NULLABLE)
- `created_at` (datetime, NULLABLE)
- `updated_at` (datetime, NULLABLE)
- *Catatan Anomali:* Di [DashboardController::upload_bukti()](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L342), status diisi `'waiting_verification'`. Karena nilai ini tidak ada di daftar enum MySQL, pada strict SQL mode operasi ini menghasilkan string kosong `''` atau memicu error database.

#### 6. Tabel `pesanan_detail`
Item rincian belanja per pesanan.
- `id` (int(11), PK, Auto Increment)
- `pesanan_id` (int(11), FK ke `pesanan.id`, ON DELETE CASCADE)
- `produk_name` (varchar(255))
- `gambar` (varchar(255))
- `harga` (int(11))
- `qty` (int(11))
- `size` (varchar(20))

#### 7. Tabel `settings`
Parameter aplikasi.
- `id` (int(11), PK, Auto Increment)
- `parameter` (varchar(50), UNIQUE)
- `nilai` (varchar(255))

### 5.2 Entitas yang TIDAK DITEMUKAN di Database
1. **Tabel `diskon` / `discounts`:** **TIDAK DITEMUKAN**. Tidak ada mekanisme potongan harga atau masa berlaku diskon.
2. **Tabel `ulasan` / `reviews`:** **TIDAK DITEMUKAN**. File SQL dump tidak memiliki tabel untuk menyimpan ulasan atau rating, meskipun ada query di `DashboardController::simpan_ulasan()`.
3. **Kolom / Tabel `upselling`:** **TIDAK DITEMUKAN**. Tidak ada skema tingkatan (`reguler`, `premium`, `eksklusif`) maupun relasi upselling sejenis bergradasi tinggi.
4. **Tabel log transaksi Payment Gateway:** **TIDAK DITEMUKAN**.

### 5.3 Diagram Relasi Database As-Is (Mermaid ER)

```mermaid
erDiagram
    USERS ||--o{ PESANAN : "membuat"
    KATEGORI ||--o{ PRODUK : "mengelompokkan"
    PRODUK ||--o{ PRODUK_BUNDLE : "main_product"
    PRODUK ||--o{ PRODUK_BUNDLE : "bundle_product"
    PESANAN ||--|{ PESANAN_DETAIL : "memiliki rincian"

    USERS {
        int id PK
        string name
        string email UK
        string password
        string role
        timestamp created_at
        timestamp updated_at
    }

    KATEGORI {
        int id PK
        string nama_kategori
        timestamp created_at
        timestamp updated_at
    }

    PRODUK {
        int id PK
        string nama_produk
        string gambar
        int id_kategori FK
        int harga
        int stok
        text deskripsi
    }

    PRODUK_BUNDLE {
        int id PK
        int main_product_id FK
        int bundle_product_id FK
        string bundle_image
        text keterangan_bundle
        int harga_bundle_acc
        int harga_bundle_full
    }

    PESANAN {
        int id PK
        int user_id FK
        date tanggal
        string nama_pelanggan
        string email_pelanggan
        string nomor_telepon
        text alamat_lengkap
        string kota
        decimal total
        enum status
        string bukti_pembayaran
        string nomor_resi
    }

    PESANAN_DETAIL {
        int id PK
        int pesanan_id FK
        string produk_name
        string gambar
        int harga
        int qty
        string size
    }

    SETTINGS {
        int id PK
        string parameter UK
        string nilai
    }
```

---

## 6. Model & Kemampuan Query (Model Inventory)

1. [App\Models\PesananModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/PesananModel.php):
   - Scope / Method kustom: `getPesananByUser($userId)`, `getPenjualanPerBulan()`.
   - Timestamps otomatis aktif (`created_at`, `updated_at`).
2. [App\Models\ProdukModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php):
   - Method kustom: `getProdukKategori()` (join tabel `produk` dan `kategori`).
   - Timestamps dinonaktifkan (`protected $useTimestamps = false`).
3. [App\Models\BundleModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/BundleModel.php):
   - Memetakan ke `produk_bundle`. Belum menyertakan field `harga_bundle_acc` dan `harga_bundle_full` di `$allowedFields` model (meskipun ada di database).
4. [App\Models\PesananDetailModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/PesananDetailModel.php):
   - Mapping ke `pesanan_detail` dengan `$allowedFields = ['pesanan_id', 'produk_name', 'gambar', 'harga', 'qty', 'size']`.
5. [App\Models\UserModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/UserModel.php):
   - Mapping standar tabel `users`.
6. [App\Models\KategoriModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/KategoriModel.php) & [App\Models\SettingModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/SettingModel.php):
   - Model dasar CRUD.

---

## 7. Frontend, Desain Antarmuka, dan Asset

### 7.1 Layout & Komponen
- **Layout Utama Website:** [app/Views/website/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php).
- **Partials:**
  - Header & Navbar: [navbar.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/navbar.php)
  - Footer: [footer.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/footer.php)
- **Layout Admin:** [app/Views/admin/layouts/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/layouts/) berbasis Bootstrap 5 Admin Dashboard.
- **Layout Owner:** [app/Views/owner/layouts/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/layouts/) berbasis tampilan analitik & tombol cetak window.print().

### 7.2 Styling & Desain
- Menggunakan **Bootstrap 5.3.2** (CDN) dan pustaka ikon **Bootstrap Icons** + **Font Awesome 6**.
- **Font Utama:** `Poppins, sans-serif` terdefinisi di [public/assets/css/style.css:L13](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L13), bertolak belakang dengan panduan skripsi/wireframe yang mewajibkan `Inter`.
- **Masalah Fatal Responsivitas:** Pada [public/assets/css/style.css:L17](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L17) tertulis:
  ```css
  body {
      ...
      min-width: 1200px;
      overflow-x: auto;
  }
  ```
  Ini menyebabkan seluruh antarmuka terkunci pada lebar minimum desktop 1200px dan memaksa layar ponsel/tablet melakukan horizontal scroll yang merusak estetika dan keterbacaan (pelanggaran terhadap NF-03).

---

## 8. Integrasi Pihak Ketiga & Keamanan Kunci

1. **Payment Gateway (Midtrans):**
   - **Status:** **TIDAK TERINTEGRASI SAMA SEKALI**.
   - Tidak ada SDK `midtrans/midtrans-php` di composer.
   - Tidak ada konfigurasi Server Key, Client Key, atau endpoint Notifikasi/Webhook Snap.
   - Alur saat ini: Halaman checkout menampilkan gambar QR dari `api.qrserver.com` yang berisi string teks biasa (`StreetCulture-Payment-{total}-{kodeUnik}`). Pengguna harus melakukan transfer bank/e-wallet manual, lalu membuka halaman riwayat pesanan untuk mengunggah berkas foto struk pembayaran.
2. **Ekspedisi / Pelacakan Resi (J&T Express):**
   - **Status:** **Tautan Eksternal Sederhana (Bukan API)**.
   - Sistem tidak terhubung ke API RajaOngkir maupun API resmi J&T Express.
   - Nomor resi diinput manual oleh Admin di `/admin/pesanan`. Di halaman pelanggan (`dashboard/lihat_resi/$id`), sistem menyediakan tombol hyperlink yang membuka tab baru ke `https://www.jet.co.id/track`.
3. **Penyimpanan Kunci Konfigurasi:**
   - Tidak ada berkas konfigurasi credential gateway di `app/Config/`. Konfigurasi dasar framework mengandalkan environment variable `.env`.

---

## 9. Pengujian (Testing), Seeder, & Dokumentasi

- **Unit / Feature Testing:** Hanya terdapat berkas bawaan framework starter di [tests/unit/HealthTest.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/tests/unit/HealthTest.php). Tidak ada pengujian otomatis untuk alur keranjang, checkout, auth, maupun pesanan.
- **Database Seeder & Factory:** Direktori [app/Database/Seeds/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Database/Seeds/) kosong (hanya `.gitkeep`). Inisialisasi data sepenuhnya bergantung pada import manual berkas dump SQL.
- **Dokumentasi Proyek:** Berkas `README.md` masih berupa panduan bawaan CodeIgniter 4 Starter tanpa penjelasan mengenai sistem e-commerce Street Culture.
