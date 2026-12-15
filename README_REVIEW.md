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
