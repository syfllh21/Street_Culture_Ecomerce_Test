# Hasil Review Sistem — Street Culture E-Commerce

Review kode dan keamanan untuk sistem CodeIgniter 4 + Midtrans Snap.
Tanggal review: 15 Desember 2026.

## Penilaian Keseluruhan: 5/10

| Aspek | Nilai |
|---|---|
| Fungsionalitas dan fitur (katalog, bundle, upselling, diskon, 3 role) | 7/10 |
| Keamanan | 2/10 |
| Kualitas kode | 5/10 |
| Kesiapan deploy | 3/10 |

Alur belanja lengkap dan terstruktur, dan dokumentasinya baik. Namun ada celah di
alur pembayaran yang membuat sistem ini **tidak boleh dipakai untuk transaksi
nyata** sebelum diperbaiki.

---

## Kritis (perbaiki lebih dulu)

### 1. Pesanan bisa ditandai lunas tanpa membayar
Tiga jalur berbeda, sudah dikonfirmasi di salinan lokal:

| Lokasi | Masalah |
|---|---|
| `app/Controllers/website/DashboardController.php:1094-1112` (`orderSuccess`) | Mempercayai parameter URL untuk mengubah status menjadi `lunas`, dan rutenya tidak mewajibkan login. |
| `app/Controllers/PaymentCallbackController.php:178-311` (`finish`) | Mempercayai status yang dikirim klien, tanpa login, dan dikecualikan dari CSRF (`Filters.php`). |
| `app/Controllers/PaymentCallbackController.php:66-67` (`notification`) | Verifikasi signature dilewati jika `order_id` atau signature diawali `MOCK-`. |

**Perbaikan:**
- Hanya percaya status yang diambil server dari API Midtrans (`Transaction::status`) atau webhook dengan signature yang **selalu** diverifikasi.
- Hapus semua bypass `MOCK-`.
- `orderSuccess` dan `finish` hanya boleh menampilkan atau menyinkronkan status, tidak boleh mengubahnya berdasarkan input klien.
- Wajibkan login dan cek kepemilikan pesanan.

### 2. Upload bukti bayar tidak aman
`DashboardController.php:954-978` (`upload_bukti`):
- Tidak ada pengecekan bahwa pesanan milik user yang login.
- Tidak ada validasi tipe, ekstensi, atau ukuran file, sehingga file apa pun bisa masuk ke `public/uploads/bukti`.
- Status `waiting_verification` tidak ada di enum kolom `pesanan.status`.

Upload background (`SettingController.php`) dan gambar bundle (`ProdukController::saveBundle`, khusus admin) juga tanpa validasi. Hanya upload gambar produk yang divalidasi.

**Perbaikan:** pakai rule `uploaded|is_image|mime_in|max_size` seperti di `ProdukController::produkRules`, cek kepemilikan, dan pastikan folder upload tidak mengeksekusi PHP.

### 3. Data pelanggan terbuka dan upsell bisa disalahgunakan
- `/order/success/{id}` bisa dibuka siapa saja dan menampilkan nama, alamat, dan telepon.
- `respondUpsell` (`DashboardController.php:1208`) melewati cek pemilik jika pengunjung tidak login, dan bisa dipanggil berulang. Setiap panggilan membuat pesanan baru dan mengurangi stok.

**Perbaikan:** pindahkan rute ke grup `auth:user`, cek `user_id`, dan tolak jika log upsell sudah `accepted` atau `rejected`.

### 4. Instalasi sesuai README tidak berjalan
`street_culture_test.sql` dan `Database/street_culture.sql` tidak memiliki tabel `diskon`, `diskon_produk`, `ulasan`, dan tabel upselling. Akibatnya katalog, detail produk, dan bundle error 500 pada instalasi baru. Satu-satunya skema lengkap ada di `writable/backups/backup_sc_2026-11-02_072109.sql`.

**Perbaikan:**
- Buat migration untuk `diskon`, `diskon_produk`, dan `ulasan`, atau ekspor ulang SQL yang lengkap.
- Keluarkan file backup dari git (`writable/backups/*.sql` ke `.gitignore`). File itu berisi email dan hash password pelanggan asli.

---

## Tinggi

- **Stok**
  - Baca-lalu-tulis stok tanpa kunci, sehingga bisa oversell.
  - Pembelian bundle tidak memeriksa dan tidak mengurangi stok.
  - Pengembalian stok saat batal mencocokkan nama produk, jadi gagal untuk bundle dan upgrade (`[UPGRADE PREMIUM] ...`).
  - Pengembalian stok tidak idempoten. Notifikasi batal berulang menambah stok berkali-kali (`PaymentCallbackController.php:136-155`, `PesananController::syncPayment`).
  - `!empty($stok)` menganggap stok 0 sebagai tak terbatas di keranjang (`DashboardController.php:220`, `:326`).
- **Harga bundle** memakai harga kiriman klien jika hasil hitung server 0 (`DashboardController.php:639`).
- **XSS tersimpan**
  - Nama pengguna dan nama penerima dikirim mentah ke tabel admin (`UserController.php:40`, `PesananController.php:66`).
  - `app/Views/website/account_profile.php:9` menampilkan nama sesi tanpa `esc()`.
  - Tampilan tabel admin perlu dikonfirmasi di browser.
- **Penghapusan lewat GET** (`Routes.php`): user, produk, pesanan, kategori, diskon, dan ulasan bisa dihapus dengan request GET, sehingga rentan CSRF. Ganti ke POST saja.
- **Mock token Midtrans** (`MidtransService.php`, `getSnapToken`): kunci salah atau berisi "DEFAULT" diam-diam menghasilkan token palsu, bukan error. `Config/Midtrans.php` juga punya kunci default yang di-hardcode.
- **Nama folder tidak cocok dengan namespace**: folder `admin/`, `owner/`, `website/` huruf kecil, tapi namespace-nya `Admin`, `Owner`, `Website`. Composer sudah memperingatkan ("does not comply with psr-4"). Di macOS tetap jalan, tetapi di server Linux controller kemungkinan besar tidak ditemukan. Ubah nama folder menjadi `Admin`, `Owner`, `Website`.

## Sedang dan rendah

- **Admin user** (`UserController.php`): tanpa validasi email dan role, password default `123456`, dan akun owner bisa dihapus.
- **Admin pesanan**
  - `updateStatus` tidak punya aturan transisi status, padahal `store` punya.
  - Membatalkan pesanan dari `lunas` tidak mengembalikan stok.
  - Di `store`, jika update gagal, alur jatuh ke pembuatan pesanan baru.
- **Login** (`AuthController.php`): pesan "Email tidak ditemukan" dan "Password salah" membocorkan akun yang ada, dan throttle hanya per IP.
- **Mode development**: `CI_ENVIRONMENT=development` menampilkan debugbar dan stack trace. Production wajib memakai `production`.
- **Lain-lain**
  - Tiga view bundle identik (749 baris): `bundle/detail.php`, `website/bundle_detail.php`, `website/product_bundle.php`.
  - `esc()` dipakai sebelum data disimpan, sehingga ter-encode dua kali (`DashboardController.php:679`).
  - Kolom `tanggal` bertipe DATE diisi datetime.
  - `prepare_bundle_checkout` mempercayai harga klien (tidak ada rutenya, sebaiknya dihapus).
  - `Home::buy` kosong.
  - `ORDER BY RAND()` di beranda.
  - Hampir tidak ada tes otomatis: hanya `HealthTest` dan contoh bawaan.

## Yang sudah bagus

- CSRF aktif secara global.
- Password memakai `password_hash`, dan sesi di-regenerate saat login.
- Harga produk tunggal dihitung ulang di server.
- Riwayat, resi, dan konfirmasi selesai memeriksa pemilik pesanan.
- Upload gambar produk divalidasi.
- Ada upaya idempotensi di webhook.
- Struktur MVC rapi, ada migration, dan dokumentasi analisis lengkap di `docs/`.

---

## Urutan perbaikan yang disarankan

1. Pembayaran: hapus semua jalur yang mengubah status berdasarkan input klien, dan selalu verifikasi signature.
2. Upload: validasi file dan cek kepemilikan.
3. Akses data: lindungi `order/success` dan `upsell/respond`.
4. Rapikan SQL dan migration, dan keluarkan backup dari git.
5. Perbaiki penanganan stok (transaksi dengan `SELECT ... FOR UPDATE`, restock idempoten).
6. Ganti hapus lewat GET ke POST, dan escape output yang berisi data pengguna.
7. Ubah nama folder controller agar cocok dengan namespace.
8. Tambah tes untuk alur checkout, pembayaran, dan upsell.

## Cakupan review

**Sudah dibaca penuh:** `Routes`, filter auth, `AuthController`, `Home`, `DashboardController` (website), `PaymentCallbackController`, `MidtransService`, `ProdukModel`, `ProdukUpsellModel`, `PesananModel`, `UserModel`, `UpsellLogModel`, `UserController`, `PesananController`, `SettingController`, dan sebagian `ProdukController`.

**Belum diperiksa:** `DiskonController`, `UpsellingController`, `KategoriController`, `UlasanController`, `LaporanController`, controller owner, sebagian besar view dan JavaScript, serta folder `qris-dinamis-main`. Alur lewat browser juga belum diuji, jadi nilai di atas bisa bergeser kalau bagian-bagian itu diperiksa.


---

## Update Status Perbaikan & Bug Tersisa (16 Desember 2026)

> Catatan: Bagian review asli di atas **tidak dihapus**. Daftar di bawah merupakan pembaruan kondisi terbaru setelah perbaikan **Urutan 1–7** diterapkan secara lokal (belum di-commit/push).

### 1. Ringkasan Urutan yang Sudah Diterapkan (Lokal)

| Urutan | Status | Catatan |
|---|---|---|
| 1. Pembayaran Midtrans | Diterapkan | Bypass `MOCK-` dihapus, signature SHA-512 wajib, `orderSuccess` & `finish` tidak lagi mempercayai input klien, CSRF `payment/finish` aktif. **Belum diuji end-to-end dengan Midtrans Sandbox.** |
| 2. Upload file | Diterapkan | Validasi `uploaded`/`is_image`/`mime_in`/`ext_in`/`max_size` diterapkan, cek pemilik di `upload_bukti`, status `waiting_verification` diperbaiki ke `pending`, `public/uploads/.htaccess` dibuat. *(Catatan: `.htaccess` hanya berjalan di Apache/XAMPP, bukan `php spark serve`.)* |
| 3. Akses data & upsell | Diterapkan | `order/success/{id}` & `upsell/respond` wajib login (`auth:user`), cek pemilik pesanan, klaim atomik `offered` → `accepted`/`rejected`. **Belum diuji lewat request HTTP.** |
| 4. Skema SQL, migration & backup | Diterapkan | `street_culture_test.sql` dan `Database/street_culture.sql` disinkronkan (14 tabel lengkap), migration `2026-12-16-120000_EnsureMissingCoreTablesAndColumns.php` dibuat, `writable/backups/*.sql` masuk `.gitignore` dan dihapus dari tracking Git (`git rm --cached`). **Belum diuji impor ulang ke database kosong baru.** |
| 5. Penanganan stok & harga bundle | Diterapkan | Migration `2026-12-16-130000_AddStockTrackingColumns.php` (`produk_id`, `bundle_components`, `stock_restored`), transaksi `SELECT ... FOR UPDATE`, pengurangan stok atomik (`stok >= qty`), validasi & pengurangan stok bundle, fallback harga klien/`200000` dihapus, bug `!empty($stok)` & `has_discount` di `DashboardController` diperbaiki, restock idempoten di webhook & `syncPayment`, `esc()` sebelum simpan `size` dihapus. **Wajib jalankan `php spark migrate` di DB aktif sebelum uji.** |
| 6. Hapus lewat `GET` & XSS | Diterapkan | 6 rute `GET` delete admin serta `GET dashboard/cart/remove` & `delete` dihapus, `dashboard/pesanan/selesai` menjadi `POST`, `esc()` / `escapeHtml()` ditambahkan di `UserController`, `PesananController`, `LaporanController`, `ProdukController`, `UlasanController`, `admin/pesanan/index.php`, `admin/layouts/main.php`, dan `website/account_profile.php`. **Belum diuji di browser.** |
| 7. Rename folder controller PSR-4 | Diterapkan | Folder `admin/`, `owner/`, `website/` di-rename menjadi `Admin/`, `Owner/`, `Website/` via `git mv`. `composer dump-autoload` selesai tanpa peringatan PSR-4 (2522 class). **Belum diuji akses di browser/server Linux.** |

---

### 2. Yang Masih Harus Diperbaiki / Bug yang Tersisa

#### A. Urutan Perbaikan yang Belum Dikerjakan
- **Urutan 8 — Tes Otomatis (PHPUnit):** di folder `tests/` hanya terdapat tes bawaan (`HealthTest`, `ExampleDatabaseTest`, `ExampleSessionTest`). Belum ada tes otomatis untuk alur checkout/stok, pembayaran/webhook Midtrans, upsell, maupun guard keamanan.

#### B. Bug & Masalah Tinggi / Sedang yang Masih Ada
1. **Key `has_discount` keliru di halaman katalog/bundle** *(nilai dari `ProdukModel::getHargaFinal()` adalah `is_diskon` dan `harga_final`, bukan `has_discount`)*:
   - `app/Controllers/Home.php` (baris 308, 345, 370)
   - `app/Views/bundle/detail.php:537`
   - `app/Views/website/bundle_detail.php:537`
   - `app/Views/website/product_bundle.php:537`
   - `app/Views/website/product_detail.php` (baris 319, 323, 332, 410, 434)
   - *Dampak:* badge/harga promo di halaman detail produk dan bundle berpotensi tampil sebagai harga normal.
2. **Admin User (`app/Controllers/Admin/UserController.php`)**:
   - `store()` dan `update()` belum memvalidasi format/duplikasi email dan daftar `role`.
   - Password default di `store()` masih di-hardcode `'123456'`.
   - Belum ada proteksi agar akun `owner` tidak bisa dihapus.
   - `edit($id)` (baris 85) mengembalikan seluruh kolom record user dalam JSON, termasuk hash `password` (sebaiknya kolom `password` dibuang sebelum `setJSON`).
3. **Admin Pesanan (`app/Controllers/Admin/PesananController.php`)**:
   - `updateStatus()` tidak memvalidasi aturan transisi status (berbeda dengan `store()`).
   - Membatalkan pesanan yang sudah `lunas` tidak mengembalikan stok.
   - Di `store()`, jika `update($id, ...)` mengembalikan `false`, alur kode jatuh ke pembuatan pesanan baru (baris 157–185).
4. **Login (`app/Controllers/AuthController.php`)**:
   - Pesan error masih membedakan akun tidak ditemukan vs password salah (memungkinkan enumerasi email terdaftar).
   - Throttle hanya berdasarkan IP, belum dikombinasikan dengan email.
5. **Konfigurasi Environment (`.env`)**:
   - Saat ini masih `CI_ENVIRONMENT = development` (debugbar dan detail error terbuka). Wajib diganti menjadi `production` saat deploy.
6. **Riwayat Git file backup lama**:
   - `writable/backups/backup_sc_2026-11-02_072109.sql` sudah di-untrack dan masuk `.gitignore`, tetapi masih ada di riwayat commit GitHub sebelumnya. Disarankan merotasi kredensial/hash sensitif dan membersihkan riwayat Git bila repo pernah/akan bersifat publik.

#### C. Bug Kecil, Dead Code & Kebersihan Proyek
1. **Tombol hapus laporan mengarah ke rute yang tidak ada:** `app/Views/admin/laporan/index.php:172` mengirim `$.post` ke `admin/laporan/delete`, tetapi rute tersebut belum terdaftar di `app/Config/Routes.php` (akan error 404).
2. **Dead method berisiko:** `app/Controllers/Website/DashboardController.php:1280` (`prepare_bundle_checkout()`) masih mempercayai harga kiriman klien (tidak memiliki rute aktif, sebaiknya dihapus).
3. **Method kosong:** `app/Controllers/Home.php:420` (`buy()`).
4. **Pengaturan background tidak dipakai di frontend:** `get_bg()` di `app/Helpers/setting_helper.php` belum dipanggil di view pelanggan mana pun, sehingga ganti background di `/admin/settings` belum mengubah tampilan website.
5. **Duplikasi view bundle:** 3 file identik (749 baris): `app/Views/bundle/detail.php`, `app/Views/website/bundle_detail.php`, dan `app/Views/website/product_bundle.php`.
6. **Query `ORDER BY RAND()`:** masih dipakai di `app/Controllers/Home.php` (baris 29, 209, 219); kurang optimal jika jumlah produk membesar.
7. **Ketidaksesuaian tipe kolom `pesanan.tanggal`:** bertipe `DATE`, namun diisi format datetime (`Y-m-d H:i:s`) di checkout/upsell.
8. **File & folder kosong:** `app/Controllers/Admin/TransaksiController.php` (0 byte) dan folder `app/Controllers/user/` (kosong, tidak dilacak Git).
9. **Folder duplikat proyek lama:** `Street_Culture_Ecomerce/` di root repo (sebaiknya dibersihkan atau dipisahkan dari repo).
10. **Bagian yang masih belum diperiksa menyeluruh:** controller `Owner`, sebagian besar JavaScript dan view website/admin, serta folder `qris-dinamis-main`.

---

### 3. Checklist Uji Langsung yang Belum Dilakukan
- [ ] Impor ulang `street_culture_test.sql` ke database kosong baru dan jalankan `php spark migrate`.
- [ ] Jalankan `php spark migrate` pada database lokal aktif (agar kolom `produk_id`, `bundle_components`, dan `stock_restored` tersedia).
- [ ] Uji checkout Midtrans Sandbox, webhook dengan signature SHA-512 asli, dan redirect `payment/finish`.
- [ ] Uji simulasi oversell/checkout bersamaan serta restock batal ganda (webhook + admin `syncPayment`).
- [ ] Uji HTTP upload file non-gambar/berbahaya dan pastikan `public/uploads/.htaccess` aktif di Apache (XAMPP).
- [ ] Uji akses `/order/success/{id}` dan `POST /upsell/respond` (tanpa login, beda pemilik, dan klik ganda).
- [ ] Uji di browser bahwa URL `GET` delete ditolak (404/405), tombol hapus admin via UI tetap jalan, dan payload XSS (`<script>` / `<img onerror=...>`) tampil sebagai teks biasa.
- [ ] Uji akses seluruh halaman `Admin/`, `Owner/`, dan `Website/` setelah rename folder PSR-4 (terutama bila deploy ke Linux).


---

## Update Lanjutan Setelah Tahap 1–3 (16 Desember 2026)

> Catatan: Bagian di atas tetap **tidak dihapus**; bagian ini merangkum perbaikan tambahan yang sudah selesai dan diverifikasi setelah catatan sebelumnya.

### 1. Tambahan yang Sudah Selesai & Terverifikasi
- **Migrasi DB lokal:** `php spark migrate` berhasil menjalankan `2026-12-16-120000_EnsureMissingCoreTablesAndColumns` dan `2026-12-16-130000_AddStockTrackingColumns`.
- **Impor fresh SQL (verifikasi Urutan 4):** `street_culture_test.sql` berhasil diimpor ke database kosong baru (`street_culture_phpunit`) tanpa error dengan 14 tabel lengkap.
- **Tahap 1 — Bug Fungsional & Keamanan Menengah:**
  - Key `has_discount` (dan `diskon_persen`) diperbaiki ke `is_diskon` / `badge_text` di `app/Controllers/Home.php`, `app/Views/website/product_detail.php`, dan `app/Views/bundle/detail.php`.
  - `app/Controllers/Admin/UserController.php` & `app/Views/admin/user/index.php`: validasi `name`/`email`/`role`/`password` ditambahkan, default `'123456'` dihapus, `edit($id)` tidak lagi mengembalikan hash `password`, serta akun `owner` dilindungi dari penghapusan dan perubahan role (`403`).
  - `app/Controllers/Admin/PesananController.php`: aturan transisi status & resi (`[KEPUTUSAN-RESI-01]` & `AC-03`) diseragamkan antara `store()` dan `updateStatus()`, `store()` tidak lagi jatuh ke insert pesanan baru bila update gagal, dan pembatalan pesanan `pending` oleh admin melakukan restock idempoten dengan `SELECT ... FOR UPDATE`.
  - `app/Controllers/AuthController.php`: pesan gagal login disatukan (*"Email atau password salah."*) dengan dummy `password_verify()`, dan rate limit menggabungkan per IP (`10/menit`) + per akun email (`5/menit`).
- **Tahap 2 (Urutan 8) — Tes Otomatis PHPUnit & Isolasi DB Testing:**
  - `app/Config/Database.php` & `phpunit.xml.dist`: pengujian dipaksa menggunakan database terisolasi (`street_culture_phpunit`) agar tidak pernah menyentuh database utama.
  - `app/Models/ProdukModel.php`, `DiskonModel.php`, dan `KategoriModel.php`: hardcode `$DBGroup = 'default'` dihapus agar seluruh model mengikuti `Config\Database::$defaultGroup` saat testing.
  - 26 tes otomatis baru ditambahkan di `tests/unit/MidtransServiceTest.php`, `tests/feature/CheckoutAndStockTest.php`, `tests/feature/PaymentFlowTest.php`, dan `tests/feature/UpsellAndSecurityRoutesTest.php` (dengan base `tests/_support/StreetCultureTestCase.php`).
  - **Hasil eksekusi (`vendor\bin\phpunit.bat --no-coverage --testdox`):** **`OK (31 tests, 112 assertions)`**.
- **Tahap 3 — Kebersihan & Dead Code:**
  - Menghapus `prepare_bundle_checkout()` (`Website/DashboardController.php`), `Home::buy()`, 2 view bundle duplikat tidak terpakai (`app/Views/website/bundle_detail.php` dan `product_bundle.php`), file kosong `TransaksiController.php`, dan folder kosong `app/Controllers/user/`.
  - Mengganti `ORDER BY RAND()` di `Home::index()` (menjadi `orderBy('id', 'DESC')`) dan `Home::detail()` (pengacakan ID di PHP + `whereIn`).
  - Menyamakan insert `pesanan.tanggal` di checkout & upsell menjadi format `DATE` (`Y-m-d`).

### 2. Sisa Item Opsional / Persiapan Deploy
- **Menunggu keputusan pemilik proyek:**
  - Folder salinan proyek lama `Street_Culture_Ecomerce/` di root repo (~91 MB, 256 file terlacak Git).
  - Helper `get_bg()` di `app/Helpers/setting_helper.php` belum dihubungkan ke tampilan frontend.
  - Tombol tambah/hapus di `app/Views/admin/laporan/index.php` belum memiliki rute di `app/Config/Routes.php` (kelola pesanan saat ini terpusat di menu **Pesanan**).
- **Uji manual & persiapan server production:**
  - Uji live di browser (Midtrans Sandbox, tombol hapus admin via UI, tampilan promo, upload di Apache `.htaccess`).
  - Ganti `CI_ENVIRONMENT = production` di `.env` server live dan rotasi kredensial / bersihkan riwayat commit file backup SQL lama bila repo publik.


---

## Review Ulang & Penilaian Keseluruhan Terbaru (17 Desember 2026)

> Catatan: Seluruh isi review dan pembaruan di atas **tidak diubah maupun dihapus**. Bagian ini adalah hasil audit menyeluruh terbaru terhadap seluruh proyek (termasuk controller/view yang sebelumnya belum diperiksa: `DiskonController`, `KategoriController`, `UlasanController`, `UpsellingController`, `LaporanController`, `Owner/*`, `AccountController`, `qris-dinamis-main`, serta pengecekan `php -l` untuk 100% file PHP di `app/`).

### Penilaian Keseluruhan: 7.5/10 *(naik dari 5/10)*

| Aspek | Review Awal (15 Des) | Review Sekarang (17 Des) | Ringkasan Evaluasi |
|---|---|---|---|
| Fungsionalitas & fitur (katalog, bundle, upselling, diskon, 3 role) | 7/10 | **8/10** | Alur utama (katalog, diskon, bundle, upselling, transaksi, 3 role) sudah konsisten dan bug diskon `has_discount`/`diskon_persen` teratasi; masih ada detail kecil (`admin/laporan` tombol tanpa rute, `get_bg()` belum dipakai, perbedaan nama tanda tangan owner). |
| Keamanan | 2/10 | **7.5/10** | Seluruh 4 temuan **Kritis** (spoofing/bypass Midtrans, upload tanpa validasi, kebocoran `/order/success` & `upsell/respond`, backup SQL di tracking Git) serta CSRF delete via `GET`, XSS tabel admin, validasi/hash `UserController`, dan enumerasi login sudah ditutup. Sisa temuan: reflected XSS di `owner/laporan.php` (`$start`/`$end`), histori commit backup SQL lama di GitHub, dan uji live `.htaccess` di Apache. |
| Kualitas kode | 5/10 | **8/10** | 143/143 file PHP di `app/` lulus `php -l` (0 error), `composer dump-autoload` bersih 2522 class tanpa peringatan PSR-4, 31 tes PHPUnit (112 assertion) lulus 100% di DB terisolasi, transaksi stok `SELECT ... FOR UPDATE` + restock idempoten, dead code & `ORDER BY RAND()` dirapikan. Minus: 22 panggilan `setJSON($data, 4xx/5xx)` keliru, `AccountController.php` lama belum dihapus, dan folder duplikat `Street_Culture_Ecomerce/`. |
| Kesiapan deploy | 3/10 | **7/10** | Skema SQL 14 tabel terbukti sukses diimpor bersih ke DB kosong, migration lengkap, folder PSR-4 aman untuk server Linux, perubahan sudah ter-push ke GitHub (`5c50fcf`). Sebelum live produksi masih perlu: set `CI_ENVIRONMENT = production`, uji browser + Midtrans Sandbox + Apache `.htaccess`, dan rotasi kredensial/bersihkan histori backup SQL lama. |

### Hasil Verifikasi Teknis Terbaru
- **Sintaks PHP (`app/`):** `143` file diperiksa dengan `php -l` → **`0` syntax error**.
- **Autoload PSR-4:** `composer dump-autoload` bersih (`2522` class, tanpa peringatan).
- **Tes Otomatis (PHPUnit):** **`31/31` lulus (`112` assertion)** pada database terisolasi `street_culture_phpunit`.
- **Kebersihan bypass & URL contoh:** `0` sisa `MOCK-` di seluruh `app/` dan `0` URL aktif `example.com` (hanya komentar docblock dan placeholder input email).
- **Cakupan audit controller:** seluruh controller `Admin/`, `Owner/`, `Website/`, `Home`, `AuthController`, `AccountController`, dan `PaymentCallbackController` sudah dibaca.

### Temuan Baru yang Ditemukan pada Audit Menyeluruh
1. **Sedang — Reflected XSS pada filter tanggal Laporan Owner (`app/Views/owner/laporan.php:9, 13, 36`):**
   - Variabel GET `$start` dan `$end` dicetak mentah di atribut `<input value="<?= $start ?>">` dan di dalam `onclick="window.open('...?start_date=<?= $start ?>&end_date=<?= $end ?>', '_blank')"`.
   - *Rekomendasi:* validasi format tanggal `Y-m-d` di `Owner/LaporanController.php` dan gunakan `esc()` / `urlencode()` di view.
2. **Sedang — Bug argumen ke-2 `Response::setJSON($data, 4xx/5xx)` (22 titik di 5 controller admin):**
   - Ditemukan di `DiskonController.php` (baris 240, 284, 292, 297, 314, 323), `KategoriController.php` (baris 95, 106, 140, 145, 162, 168), `LaporanController.php` (baris 72, 140), `PesananController.php` (baris 492, 497, 525, 531), dan `ProdukController.php` (baris 288, 302, 371, 376).
   - Di CodeIgniter 4, argumen kedua `setJSON($body, bool $unencoded = false)` bukan kode status HTTP, sehingga respons error tetap keluar sebagai HTTP `200 OK` (seharusnya memakai `->setStatusCode(400|404|500)`).
3. **Rendah — Dead code & ketidakkonsistenan minor:**
   - `app/Controllers/AccountController.php`: controller auth lama yang tidak punya rute aktif (tanpa validasi, tanpa `session()->regenerate()`, tanpa penetapan role).
   - Nama tanda tangan owner berbeda antara `app/Views/owner/laporan.php:122` (`Yudhit Rahmat Yanuar`) dan `app/Views/owner/laporan_print.php:234` (`Edwin Rangga Putra`).
   - `qris-dinamis-main/` (`qris.php`) dan `writable/generate_drawio.php` adalah utilitas terpisah di luar `public/` (aman selama document root server diarahkan ke `public/`, namun bisa dibersihkan bila tidak dipakai).

### Kesimpulan Kesiapan
- **Untuk demo / sidang / pengujian lokal:** sistem sudah jauh lebih kuat, rapi, dan teruji otomatis (**layak dipresentasikan**).
- **Untuk transaksi uang nyata (produksi):** tinggal selesaikan 2 perbaikan sedang di atas (`owner/laporan.php` & `setJSON()->setStatusCode()`), jalankan uji live di browser + Midtrans Sandbox + Apache `.htaccess`, ubah `CI_ENVIRONMENT = production`, serta rotasi kredensial/bersihkan histori backup SQL lama — setelah itu skor kesiapan dapat mencapai **8.5–9/10**.
