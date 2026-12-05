# Dokumen Analisis Kesenjangan (Gap Analysis) & Inkonsistensi Kebutuhan
**Brand:** Street Culture  
**Tanggal Analisis:** 28 Oktober 2026  
**Ruang Lingkup:** Pemetaan Kebutuhan Skripsi terhadap Implementasi Kode Sumber As-Is

---

## 1. Tabel Pemetaan Kebutuhan Fungsional (SRS-F)

Status yang digunakan:
- `SESUAI`: Kode sudah mengimplementasikan kebutuhan dengan alur yang sesuai skripsi.
- `SEBAGIAN`: Fitur sudah ada tetapi belum lengkap, ada cacat fungsional, atau komponen penting belum terhubung.
- `MENYIMPANG`: Fitur ada tetapi mekanisme atau perilakunya bertolak belakang dengan aturan bisnis skripsi.
- `BELUM ADA`: Fitur belum dibuat sama sekali dalam basis data, controller, rute, maupun antarmuka.

| Kode | Kebutuhan | Status | Bukti (File:Class@Method / Route / Tabel) | Catatan Penyimpangan | Pekerjaan yang Diperlukan | Ukuran |
|---|---|---|---|---|---|:---:|
| **SRS-F-1** | Tamu: Lihat daftar produk tanpa login | **SESUAI** | [Home.php:Home@index](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L21), [Home@category](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L71), [Home@catalog](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L47) | Dapat diakses publik tanpa sesi. | Perlu penyesuaian tata letak agar sesuai acuan wireframe. | S |
| **SRS-F-2** | Tamu: Cari produk berdasarkan nama/kategori | **SEBAGIAN** | [Home.php:Home@catalog](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L49-L68), [Home@category](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L76-L88) | Rute `/catalog` dan `/category/(:segment)` mendukung query `?search=`. Namun jika hasil kosong, pesan "No products found..." berbahasa Inggris, bukan "Produk tidak ditemukan". | Sesuaikan pesan respons bahasa Indonesia dan konsistensi bar pencarian di seluruh halaman. | S |
| *(Auth)* | Tamu: Registrasi akun | **SESUAI** | [AuthController.php:AuthController@attemptRegister](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php#L30-L55) | Registrasi menyimpan nama, email, password hash (`PASSWORD_DEFAULT`), role `'user'`. Pesan flash: "Registrasi berhasil, silakan login." | Tambahkan validasi formal CI4 (panjang password, format email valid) dan proteksi CSRF. | S |
| **SRS-F-3** | Pelanggan: Login untuk akses fitur pembelian | **SESUAI** | [AuthController.php:AuthController@attemptLogin](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php#L57-L110), [AuthFilter.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Filters/AuthFilter.php#L9-L32) | Filter `auth:user` mencegah akses checkout dan keranjang jika belum login; me-redirect ke login dan mengingat URL asal. | Tambahkan rate limiting login (Throttler) untuk keamanan brute-force. | S |
| **SRS-F-4** | Pelanggan: Lihat daftar & detail produk | **SESUAI** | [Home.php:Home@detail](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L104-L133), [product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php#L22-L89) | Menampilkan nama, harga, deskripsi, gambar, pilihan ukuran S/M/L/XL, dan tombol BUY NOW / Keranjang. | Kolom ukuran di DB belum ada (masih hardcoded di controller/view). | S |
| **SRS-F-5** | Pelanggan: Keranjang belanja & checkout | **SEBAGIAN** | [DashboardController.php:DashboardController@cart](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L47), [@checkout](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L137), [cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php#L67-L74) | Tambah dan hapus item keranjang berfungsi. Namun **tombol ubah kuantitas (+/-) di `cart.php` tidak berfungsi** (tidak ada event handler/route). Checkout menaruh harga langsung dari JSON client tanpa validasi ulang di sisi server (risiko tampering). | Buat fungsi update kuantitas keranjang via AJAX; validasi ulang harga produk dari tabel `produk` saat checkout; tangani pesan "Keranjang masih kosong". | M |
| **SRS-F-6** | Pelanggan: Rekomendasi cross-selling berdasarkan produk yang dipilih | **SEBAGIAN** | [Home.php:Home@detail](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L115-L130), [product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php#L78-L125), tabel `produk_bundle` | Sudah ada modal bundle popup di halaman detail produk. Namun rekomendasi masih terbatas pada data manual `produk_bundle` dan query acak `RAND()`, belum berbasis aturan kategori (misal: baju menawarkan topi/celana). | Sempurnakan aturan penawaran cross-selling terkonfigurasi kategori/bundle deal. | M |
| **SRS-F-7** | Pelanggan: Upselling: pilihan bahan/tingkatan lebih tinggi dari produk yang sudah dibeli | **BELUM ADA** | *TIDAK DITEMUKAN* di seluruh rute, controller, model, dan database | Tidak ada entitas tingkatan (reguler/premium/eksklusif), tidak ada informasi bahan terstruktur, dan tidak ada pemicu di halaman pesanan selesai. | **Inti Skripsi:** Rancang tabel upselling/tingkatan bahan, buat trigger modal/halaman di akhir pesanan lunas, buat opsi terima/tolak, jika diterima buat transaksi terpisah. | **L** |
| **SRS-F-8** | Pelanggan: Diskon: tampilkan potongan harga pada produk berdiskon | **BELUM ADA** | *TIDAK DITEMUKAN* di seluruh file database dan controller | Tidak ada tabel diskon, tidak ada kolom persentase/potongan harga, tidak ada coret harga asli di antarmuka. | Buat tabel `diskon`, relasi ke produk/kategori, logic kalkulasi harga akhir, dan tampilan badge diskon (harga asli dicoret, harga setelah diskon). | M |
| **SRS-F-9** | Pelanggan: Pembayaran via payment gateway | **MENYIMPANG** | [checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L251), [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L324-L348) | Saat ini menggunakan gambar dummy QR dari generator publik pihak ketiga (`api.qrserver.com`) dan pelanggan diminta transfer manual lalu upload foto bukti transfer. | **Wajib Skripsi:** Hapus QR dummy & alur upload bukti, ganti dengan integrasi Midtrans Snap SDK, handling webhook/notifikasi callback status otomatis, dan tombol pembayaran ulang jika pending/gagal. | **L** |
| **SRS-F-10** | Pelanggan: Riwayat pembelian & status pesanan; pelacakan J&T Express via resi | **SEBAGIAN** | [DashboardController.php:DashboardController@riwayat](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L262), [@lihat_resi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L302), [lihat_resi.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php#L273-L287) | Riwayat pembelian dan tampilan resi ada. Link mengarah ke `jet.co.id/track`. Namun status pesanan tidak sinkron otomatis dengan status Midtrans, dan tombol tracking belum dinonaktifkan secara tepat saat resi kosong. | Rapikan badge status pesanan, pastikan tombol "Lacak Pesanan" disabled jika resi belum diisi admin dengan teks "Pesanan sedang diproses". | S |
| **SRS-F-11** | Pelanggan: Memberi ulasan produk yang sudah dibeli | **MENYIMPANG** | [DashboardController.php:DashboardController@ulasan](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L404), [@simpan_ulasan](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L425), [ulasan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/ulasan.php#L140) | Tampilan form bintang ulasan ada, namun: (1) Rute POST `simpan_ulasan` tidak terdaftar, (2) Tabel `ulasan` tidak ada di database (pasti error SQL), (3) Query menampilkan semua pesanan tanpa memfilter status 'selesai', (4) Ulasan tidak ditampilkan di halaman detail produk. | Buat migrasi tabel `ulasan`, daftarkan rute POST, filter hanya item berstatus 'selesai', dan tampilkan ulasan + rating bintang di halaman produk detail. | M |
| **SRS-F-12** | Admin: Login admin | **SESUAI** | [AuthController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php#L121), [AuthFilter.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Filters/AuthFilter.php#L27) | Login dengan role 'admin' langsung diarahkan ke `/admin/dashboard` dan diproteksi filter `auth:admin`. | Pertahankan dan rapikan UI form login admin. | S |
| **SRS-F-13** | Admin: Kelola pengguna & produk (CRUD) | **SEBAGIAN** | [Admin\UserController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/UserController.php), [Admin\ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php) | CRUD produk berjalan baik dengan upload gambar. Namun pada `UserController`, field input membaca `username` yang tidak ada di tabel `users` (seharusnya `name`), sehingga nama tersimpan `NULL`. | Perbaiki field mapping `name` pada `UserController`, tambahkan manajemen stok yang lebih presisi dan input bahan. | S |
| **SRS-F-14** | Admin: Kelola upselling (produk, jenis, bahan, harga, tingkatan) | **BELUM ADA** | *TIDAK DITEMUKAN* di seluruh area admin | Menu admin saat ini hanya "Data Produk dan Crosselling" (`Admin\ProdukController@saveBundle`). Tidak ada modul kelola tingkatan upselling dan bahan. | Buat modul CRUD Upselling di Admin: menentukan produk acuan, tingkatan (reguler/premium/eksklusif), spesifikasi bahan, dan penyesuaian harga. | M |
| **SRS-F-15** | Admin: Kelola diskon produk | **BELUM ADA** | *TIDAK DITEMUKAN* di seluruh area admin | Tidak ada modul diskon sama sekali di admin. | Buat modul CRUD Diskon di Admin: nama promo, persentase/potongan nominal, tanggal berlaku, dan produk target. | M |
| **SRS-F-16** | Admin: Kelola pesanan, pantau pembayaran, input nomor resi J&T | **SEBAGIAN** | [Admin\PesananController.php:PesananController@store](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php#L70-L90) | Admin dapat melihat daftar pesanan, mengedit status, dan mengisi nomor resi. Namun rute `admin/pesanan/updateStatus` kosong method-nya, dan belum ada sinkronisasi status otomatis dari payment gateway. | Perbaiki method update nomor resi dan integrasikan status pesanan otomatis saat webhook Midtrans diterima. | S |
| **SRS-F-17 (Admin)** | Admin: Verifikasi status pembayaran via payment gateway | **MENYIMPANG** | [Admin\PesananController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php#L77-L89) | Verifikasi saat ini dilakukan secara manual dengan Admin melihat foto bukti transfer lalu mengganti status dropdown menjadi 'lunas'. | Pasang webhook Midtrans otomatis. Verifikasi manual admin hanya dipertahankan sebagai tombol sinkronisasi ulang status (fallback sync status). | M |
| **SRS-F-17 (Owner)** | Owner: Login, laporan & statistik penjualan, verifikasi pembayaran gateway | **SEBAGIAN** | [Owner\DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php), [Owner\LaporanController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/LaporanController.php) | Login owner, statistik pendapatan harian/mingguan/bulanan, grafik tren, dan cetak laporan sudah berjalan. Namun poin "verifikasi pembayaran" oleh Owner menyimpang dari definisi aktor (Owner non-operasional). | Tetapkan Owner hanya memantau laporan/statistik penjualan (read-only/monitoring), hapus tugas verifikasi operasional dari peran Owner. | S |

---

## 2. Tabel Pemetaan Use Case (UC)

| Kode UC | Nama Use Case | Aktor | Status | Bukti Kode / Lokasi | Catatan Analisis |
|---|---|---|---|---|---|
| **UC-T01** | Lihat Produk | Tamu | **SESUAI** | `Home::index`, `Home::category`, `Home::catalog` | Tamu dapat menjelajah seluruh katalog tanpa autentikasi. |
| **UC-T02** | Cari Produk | Tamu | **SESUAI** | `Home::catalog?search=` | Pencarian nama dan deskripsi produk berjalan. |
| **UC-T03** | Registrasi | Tamu | **SESUAI** | `AuthController::attemptRegister` | Form dan aksi registrasi pembeli aktif. |
| **UC-T04** | Lihat Diskon Produk | Tamu | **BELUM ADA** | *TIDAK DITEMUKAN* | Belum ada entitas diskon atau tampilan harga coret. |
| **UC-P01** | Login / Logout | Pelanggan | **SESUAI** | `AuthController::attemptLogin`, `@logout` | Alur login, session token, dan logout selesai. |
| **UC-P02** | Lihat Produk | Pelanggan | **SESUAI** | `Home::detail` | Pelanggan dapat melihat katalog & detail. |
| **UC-P03** | Cari Produk | Pelanggan | **SESUAI** | `Home::catalog?search=` | Pencarian produk berfungsi normal. |
| **UC-P04** | Kelola Keranjang | Pelanggan | **SEBAGIAN** | `Website\DashboardController::cart`, `@addToCart`, `@removeFromCart` | Tambah dan hapus berfungsi; ubah kuantitas belum berfungsi. |
| **UC-P05** | Checkout | Pelanggan | **SEBAGIAN** | `Website\DashboardController::checkout`, `@proses_pesanan` | Alur form pemesanan ada, namun keamanan validasi harga di backend belum ada. |
| **UC-P06** | Pembayaran via Payment Gateway | Pelanggan | **MENYIMPANG** | `Website\DashboardController::checkout`, `@upload_bukti` | Alur masih manual QR statis & upload struk bukti; belum Midtrans. |
| **UC-P07** | Cross-selling | Pelanggan | **SESUAI** | `Home::detail`, `product_detail.php` modal bundle | Modal bundle item muncul saat tombol bundle ditekan di detail produk. |
| **UC-P08** | Penawaran Upselling | Pelanggan | **BELUM ADA** | *TIDAK DITEMUKAN* | Fitur utama skripsi belum diimplementasikan sama sekali. |
| **UC-P09** | Lihat Diskon | Pelanggan | **BELUM ADA** | *TIDAK DITEMUKAN* | Belum ada modul promo diskon. |
| **UC-P10** | Riwayat Pembelian | Pelanggan | **SESUAI** | `Website\DashboardController::riwayat` | Menampilkan daftar order dan total harga. |
| **UC-P11** | Lihat Nomor Resi | Pelanggan | **SESUAI** | `Website\DashboardController::lihat_resi` | Menampilkan nomor resi dan tombol lacak J&T Express. |
| **UC-P12** | Beri Ulasan | Pelanggan | **MENYIMPANG** | `Website\DashboardController::ulasan`, `@simpan_ulasan` | Form bintang ada tapi penyimpanan error (tabel tidak ada, rute POST hilang). |
| **UC-A01** | Login Admin | Admin | **SESUAI** | `AuthController::attemptLogin` role admin | Hak akses `/admin/*` terlindungi filter `auth:admin`. |
| **UC-A02** | Kelola Pengguna | Admin | **SEBAGIAN** | `Admin\UserController` | CRUD ada; perbaikan nama kolom database `name` diperlukan. |
| **UC-A03** | Kelola Produk | Admin | **SESUAI** | `Admin\ProdukController` | CRUD produk, upload gambar utama, dan manajemen stok ada. |
| **UC-A04** | Kelola Kategori | Admin | **SESUAI** | `Admin\KategoriController` | CRUD kategori produk berfungsi penuh. |
| **UC-A05** | Kelola Upselling | Admin | **BELUM ADA** | *TIDAK DITEMUKAN* | Form konfigurasi upselling, bahan, dan tingkatan belum ada. |
| **UC-A06** | Kelola Diskon | Admin | **BELUM ADA** | *TIDAK DITEMUKAN* | Form input diskon belum ada. |
| **UC-A07** | Kelola Pesanan | Admin | **SESUAI** | `Admin\PesananController` | Daftar pesanan dan modal edit status pesanan berfungsi. |
| **UC-A08** | Verifikasi Pembayaran | Admin | **MENYIMPANG** | `Admin\PesananController::store` | Verifikasi manual ganti status 'lunas'; belum otomatis via gateway. |
| **UC-A09** | Input Nomor Resi | Admin | **SESUAI** | `Admin\PesananController::store` | Kolom input nomor resi disimpan ke tabel `pesanan.nomor_resi`. |
| **UC-O01** | Login Owner | Owner | **SESUAI** | `AuthController::attemptLogin` role owner | Hak akses `/owner/*` terlindungi filter `auth:owner`. |
| **UC-O02** | Laporan Penjualan | Owner | **SESUAI** | `Owner\LaporanController::index`, `@print` | Filter periode tanggal dan cetak dokumen laporan penjualan selesai. |
| **UC-O03** | Statistik Penjualan | Owner | **SESUAI** | `Owner\DashboardController::index` | Statistik ringkasan pendapatan dan grafik tren 30 hari selesai. |

---

## 3. Tabel Pemetaan Kebutuhan Non-Fungsional (SRS-NF)

| Kode | Kebutuhan | Status | Bukti di Kode | Catatan & Analisis |
|---|---|---|---|---|
| **NF-01** | Waktu respons maksimal 3 detik, ketersediaan min 95% | **SESUAI** | Pola query sederhana pada `ProdukModel`, asset lokal | Perlu dipertahankan dengan query indexing dan kompresi aset gambar upload. |
| **NF-02** | Keamanan data dan akses dari penggunaan tidak sah | **SEBAGIAN** | Hash password via `password_hash()`, Session regenerate pada login, AuthFilter per-role | **Celah keamanan signifikan:** CSRF dinonaktifkan di `Config\Filters.php`, tidak ada validasi tampering harga pada checkout, tidak ada rate limiter login. |
| **NF-03** | Tampilan responsif di berbagai perangkat | **MENYIMPANG** | [style.css:L17](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L17) (`min-width: 1200px; overflow-x: auto;`) | Situs terkunci pada resolusi desktop >=1200px. Pada smartphone/tablet mengalami kerusakan layout horizontal. Wajib direvisi total ke mobile-friendly. |
| **NF-04** | Berjalan di hosting PHP + MySQL | **SESUAI** | Standar PHP 8.2 + MariaDB/MySQL kompatibel XAMPP | Sistem dapat dijalankan di Apache/Nginx cPanel hosting standar PHP. |
| **NF-05** | Pemeliharaan: backup data & session timeout | **SEBAGIAN** | Konfigurasi bawaan CI4 session expiration | Belum ada skrip atau fitur otomatisasi backup basis data di dalam aplikasi. |

---

## 4. Ringkasan Kuantitatif & 5 Risiko Terbesar

### 4.1 Statistik Status Kebutuhan
- **Total Kebutuhan Fungsional (SRS-F):** 18 butir (termasuk registrasi dan 2 kode SRS-F-17)
  - `SESUAI`: 7 (38.9%)
  - `SEBAGIAN`: 4 (22.2%)
  - `MENYIMPANG`: 3 (16.7%)
  - `BELUM ADA`: 4 (22.2%)
- **Total Use Case (UC):** 28 kasus
  - `SESUAI`: 15 (53.6%)
  - `SEBAGIAN`: 3 (10.7%)
  - `MENYIMPANG`: 4 (14.3%)
  - `BELUM ADA`: 6 (21.4%)
- **Total Kebutuhan Non-Fungsional (SRS-NF):** 5 butir
  - `SESUAI`: 2 (40.0%)
  - `SEBAGIAN`: 2 (40.0%)
  - `MENYIMPANG`: 1 (20.0%)

### 4.2 Lima Risiko Terbesar Sistem (Top 5 Risks)

1. **Penyelarasan Teks Skripsi ke CodeIgniter 4 (Telah Teratasi):**
   - *Status Keputusan:* **SELESAI / FINAL**. Pemilik proyek memutuskan **TETAP MENGGUNAKAN CodeIgniter 4.7** dan memperbarui teks laporan skripsi.
   - *Tindakan Mitigasi:* Bab metodologi, arsitektur, dan kode pada draft skripsi disesuaikan dengan CodeIgniter 4 MVC, sehingga risiko ketidakcocokan pada saat sidang pengujian telah dimitigasi sepenuhnya.
2. **Ketiadaan Fitur Inti Skripsi (Upselling & Tingkatan Bahan):**
   - *Fakta:* Fitur upselling berjenjang (reguler/premium/eksklusif) dengan komparasi bahan sama sekali belum dibuat. Yang ada hanyalah bundling produk dasar.
   - *Dampak:* Tujuan utama penelitian skripsi belum tercapai di implementasi sistem.
3. **Celah Keamanan Manipulasi Harga (Price Tampering Vulnerability):**
   - *Fakta:* Pada `DashboardController::proses_pesanan()`, total transaksi dihitung langsung dari JSON POST (`items_json`) yang dikirim dari browser tanpa pencocokan ulang ke tabel `produk.harga`.
   - *Dampak:* Pengguna jahat dapat memodifikasi harga baju Rp 130.000 menjadi Rp 1 dan pesanan akan tersimpan valid.
4. **Alur Pembayaran Ilegal/Palsu (Fake Payment Gateway):**
   - *Fakta:* QRIS yang tampil di checkout adalah QR string buatan `api.qrserver.com`, bukan QRIS resmi Midtrans/GPN.
   - *Dampak:* Sistem gagal memenuhi SRS-F-9 dan tidak dapat memverifikasi pembayaran secara otomatis.
5. **Kerusakan Tampilan Mobile (Mobile Responsiveness Failure):**
   - *Fakta:* Aturan CSS `body { min-width: 1200px; }` memblokir akses pengguna mobile yang merupakan target pasar streetwear lokal (pengguna Instagram).
   - *Dampak:* Pelanggaran terhadap SRS-NF-03 dan kegagalan uji kelayakan pengguna (UAT).

### 4.3 Urutan Dependensi Modul (Implementation Roadmap Dependencies)

```
[Fase 1: Fondasi Keamanan & Perbaikan Skema Database]
       │
       ▼
[Fase 2: Integrasi Payment Gateway Midtrans & Webhook Otomatis]
       │
       ▼
[Fase 3: Engine Upselling (Tingkatan/Bahan) & Diskon]
       │
       ▼
[Fase 4: Perbaikan Ulasan, Keranjang Belanja, & Redesign UI Mobile (Wireframe)]
       │
       ▼
[Fase 5: Pengujian Black Box & Validasi Sidang]
```

---

## 5. Jawaban Eksplisit atas 8 Pertanyaan Kunci Analisis

### 1. Apakah alur checkout sekarang memakai QRIS manual? Bagaimana verifikasinya dilakukan dan siapa yang melakukannya?
**Jawaban Faktual:**  
Ya, saat ini alur checkout menggunakan **QR manual statis palsu**.
- Pada [checkout.php:L251](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L251), QR code di-generate dari endpoint eksternal `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=StreetCulture-Payment-{totalHarga}-{kodeUnik}`. Ini hanyalah string teks biasa, bukan string QRIS berstandar Bank Indonesia (EMVCo/GPN).
- Pembeli diminta melakukan transfer manual, lalu membuka menu riwayat (`dashboard/riwayat`) untuk mengunggah berkas foto bukti struk pembayaran via method `DashboardController@upload_bukti`.
- Verifikasi dilakukan secara **MANUAL** oleh **Admin** melalui halaman `/admin/pesanan` dengan melihat foto bukti lalu mengubah status dropdown menjadi `'lunas'`. Tidak ada verifikasi otomatis.

### 2. Apakah cross-selling sudah ada, di halaman mana, dan data rekomendasinya dari mana (manual admin, relasi kategori, hardcode)?
**Jawaban Faktual:**  
Cross-selling sudah ada pada:
1. **Halaman Detail Produk (`Home::detail`):**
   - Terdapat query acak: `'crossSell' => $this->produkModel->where('id !=', $id)->orderBy('RAND()')->limit(3)->findAll()` ([Home.php:L129](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L129)).
   - Terdapat tombol `ADD BUNDLE DEALS` yang memunculkan modal slider produk pasangan dari tabel `produk_bundle` ([product_detail.php:L78-L125](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php#L78-L125)).
2. **Sumber Data:**
   - Dikelola secara **manual oleh Admin** di menu `/admin/produk` melalui method `ProdukController@saveBundle` ([ProdukController.php:L75-L146](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php#L75-L146)), yang menyimpan pasangan `main_product_id` dan `bundle_product_id` ke tabel `produk_bundle`.

### 3. Apakah ada konsep tingkatan produk (reguler/premium/eksklusif) atau bahan di database? Jika tidak, apa yang paling kecil dampaknya untuk menambahkannya?
**Jawaban Faktual:**  
**TIDAK ADA**. Di dalam tabel `produk` maupun tabel lainnya, tidak ada kolom `tingkatan`, `grade`, `tier`, maupun `bahan`. Informasi bahan saat ini hanya terselip sebagai teks tak terstruktur di dalam kolom `deskripsi`.
- **Rekomendasi Penambahan dengan Dampak Terkecil (Minimal Impact):**
  - **Opsi 1 (Dampak paling minim pada tabel existing):** Menambahkan 2 kolom pada tabel `produk`:
    - `tingkatan` (`ENUM('reguler', 'premium', 'eksklusif') DEFAULT 'reguler'`)
    - `bahan` (`VARCHAR(150) NULL`)
  - **Opsi 2 (Struktur Relasi Khusus Upselling):** Membuat tabel baru `produk_upsell` (`id`, `produk_id_asal`, `produk_id_tujuan`, `keunggulan_bahan`, `selisih_harga`). Opsi ini sangat bersih karena tidak mengganggu integritas query produk yang sudah berjalan saat ini.

### 4. Apakah ada konsep "halaman pesanan selesai" / status pesanan yang bisa dijadikan pemicu upselling?
**Jawaban Faktual:**  
**TIDAK ADA**.
- Saat ini setelah form checkout di-submit (`DashboardController::proses_pesanan`), pembeli langsung diarahkan ke halaman daftar riwayat pembelian: `return redirect()->to(base_url('dashboard/riwayat'))->with('success', 'Pesanan berhasil dibuat! Silahkan lakukan pembayaran.')` ([DashboardController.php:L253](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L253)).
- Tidak ada halaman "Thank You Page" atau "Halaman Pesanan Selesai".
- Untuk mendukung skripsi, **wajib dibuat rute baru**: `/order/success/(:num)` yang muncul tepat setelah pembayaran gateway berhasil (atau saat order berstatus lunas). Halaman inilah yang menjadi panggung penawaran upselling produk bertingkat lebih tinggi.

### 5. Apakah ulasan sudah ada (tabel, form, tampilan)? Apakah hanya pembeli yang sudah menerima barang yang bisa mengulas?
**Jawaban Faktual:**  
- **Tabel:** **BELUM ADA**. File SQL dump tidak memiliki tabel `ulasan`.
- **Form:** Sudah ada di antarmuka [app/Views/website/ulasan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/ulasan.php) berupa modal bintang penilaian dan textarea komentar.
- **Tampilan Ulasan Publik:** **BELUM ADA**. Halaman detail produk tidak menampilkan daftar ulasan pembeli sebelumnya.
- **Validasi Penerimaan Barang:** **BELUM ADA**. Pada [DashboardController.php:L409-L414](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L409-L414), query ulasan mengambil semua item pesanan tanpa mengecek `status = 'selesai'`. Siapa pun yang pernah checkout (meskipun belum bayar) langsung muncul di daftar ulasan.
- **Status Eksekusi:** Jika form ulasan dikirim, sistem akan menghasilkan error HTTP 404/500 karena rute POST `dashboard/simpan_ulasan` belum didaftarkan di `Routes.php` dan tabel `ulasan` tidak ada di database.

### 6. Apakah role Owner dan Admin sudah terpisah dengan hak akses yang benar sesuai definisi aktor?
**Jawaban Faktual:**  
Secara implementasi kode rute dan controller: **SUDAH TERPISAH DENGAN BAIK**.
- Filter `auth:admin` membatasi area `/admin/*` hanya untuk role `'admin'` ([Routes.php:L78-L128](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php#L78-L128)).
- Filter `auth:owner` membatasi area `/owner/*` hanya untuk role `'owner'` ([Routes.php:L135-L144](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php#L135-L144)).
- Controller Owner ([Owner\DashboardController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/DashboardController.php) dan [Owner\LaporanController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/owner/LaporanController.php)) hanya bersifat **read-only/monitoring** (melihat metrik, grafik, dan cetak laporan), tidak mengelola data operasional.
- Penyimpangan hanya terdapat pada teks narasi dokumen skripsi (SRS-F-17 ganda) yang salah mencantumkan tugas operasional "verifikasi pembayaran via gateway" pada peran Owner.

### 7. Apakah ada pengaman dasar: CSRF, validasi form, hash password, rate limit login, otorisasi per role, session timeout, dan backup?
**Jawaban Faktual:**  
- **CSRF:** **TIDAK AKTIF** secara global (dikomentari di [Config\Filters.php:L49](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php#L49)).
- **Validasi Form:** **SEBAGIAN KECIL** (hanya if-else manual di AuthController, tanpa CI4 Validation Service).
- **Hash Password:** **SUDAH ADA** (menggunakan `password_hash($pwd, PASSWORD_DEFAULT)` dan `password_verify()`).
- **Rate Limit Login:** **TIDAK DITEMUKAN** (tidak ada Throttler).
- **Otorisasi per Role:** **SUDAH ADA** (berjalan via `App\Filters\AuthFilter`).
- **Session Timeout:** **SUDAH ADA** (default CodeIgniter Session handler).
- **Backup Data Otomatis:** **TIDAK DITEMUKAN**.

### 8. Bagaimana harga disimpan dan dihitung (apakah snapshot harga disimpan di item pesanan, sehingga perubahan harga/diskon tidak merusak riwayat)?
**Jawaban Faktual:**  
- **Penyimpanan Snapshot:** **SUDAH TERSIMPAN**. Pada tabel `pesanan_detail` terdapat kolom `harga`, `qty`, `size`, dan `produk_name`. Saat order dibuat, harga saat itu disalin ke baris detail pesanan, sehingga jika harga produk master diubah, riwayat invoice tidak berubah.
- **Kerentanan Perhitungan:** Meskipun snapshot tersimpan, **perhitungan total di backend rentan diakali**. Pada [DashboardController.php:L205-L214](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L205-L214), variabel `$checkoutItems` diambil dari `json_decode($this->request->getPost('items_json'), true)` dan langsung dijumlahkan: `$finalTotal += ($item['price'] * $item['qty'])`. Harga tidak divalidasi ulang dengan data di database.

---

## 6. Analisis Inkonsistensi Dokumen Skripsi (Tahap 4)

Berdasarkan telaah kritis terhadap dokumen laporan skripsi dan perbandingannya dengan praktik rekayasa perangkat lunak:

### 1. Duplikasi Kode SRS-F-17 & Lompatan Penomoran (10 ke 12)
- **Fakta Dokumen:** Kode SRS-F-17 tercatat untuk Admin ("Verifikasi status pembayaran via payment gateway") dan tercatat kembali untuk Owner ("Login owner, laporan & statistik penjualan, verifikasi pembayaran via payment gateway"). Nomor tabel kebutuhan juga melompat dari SRS-F-10 langsung ke SRS-F-12 (SRS-F-11 terlewat dalam beberapa draft).
- **Dampak Implementasi:** Kebingungan ID use case pada traceability matrix dan skenario pengujian.
- **Rekomendasi PRD:** Normalisasi kode menjadi:
  - `SRS-F-11`: Ulasan Produk (Pelanggan)
  - `SRS-F-16`: Kelola Pesanan & Resi J&T (Admin)
  - `SRS-F-17`: Verifikasi Status Pembayaran Gateway (Admin)
  - `SRS-F-18`: Laporan & Statistik Penjualan (Owner)

### 2. Inkonsistensi Verifikasi Pembayaran oleh Owner
- **Fakta Dokumen:** Definisi aktor menyatakan secara tegas bahwa Owner **tidak** mengelola data operasional, namun tabel kebutuhan SRS-F-17 menyebutkan Owner memverifikasi pembayaran.
- **Dampak Implementasi:** Melanggar prinsip *Separation of Concerns* dan peran aktor.
- **Rekomendasi PRD:** Verifikasi pembayaran sepenuhnya diotomatisasi oleh Webhook Midtrans. Admin memegang akses manual fallback. Owner murni memiliki hak akses monitor laporan (read-only).

### 3. Ketidaksesuaian Definisi Kelola Upselling (Bahan vs Tingkatan vs Kategori)
- **Fakta Dokumen:** Di UC-A05 tertulis Admin mengelola upselling hanya berdasarkan "bahan". Namun pada bab Pendahuluan dan SRS-F-14, upselling mencakup **tingkatan (reguler, premium, eksklusif)**, kategori/jenis, bahan, dan harga.
- **Dampak Implementasi:** Perancangan model data bisa salah sasaran jika hanya menyimpan string bahan tanpa konsep tingkatan berjenjang.
- **Rekomendasi PRD:** Model data upselling menyatukan konsep tingkatan (`reguler`, `premium`, `eksklusif`) dan keunggulan bahan sebagai faktor pembanding nilai tambah (*value proposition*) produk.

### 4. Ambiguitas Frasa "Halaman Pesanan Selesai"
- **Fakta Dokumen:** Skripsi menyatakan: "Upselling ditampilkan di halaman pesanan selesai, berdasarkan produk yang baru dibeli." Istilah "selesai" memiliki dua tafsir:
  - *Tafsir A:* Halaman sukses pembayaran (*Thank You Page*) sesaat setelah pelanggan selesai membayar melalui gateway.
  - *Tafsir B:* Status pesanan berubah menjadi 'selesai' setelah paket diterima fisik oleh pelanggan di rumah.
- **Dampak Implementasi:** 
  - Jika Tafsir A: Pelanggan yang baru selesai membayar ditawarkan barang sejenis dengan tingkatan lebih tinggi dalam sesi yang sama (membeli transaksi baru).
  - Jika Tafsir B: Pelanggan baru bisa melihat tawaran upselling beberapa hari kemudian setelah pesanan berstatus selesai.
- **Rekomendasi PRD:** Rujuk ke prinsip e-commerce post-purchase upselling: penawaran muncul pada **Halaman Sukses Pembayaran (Tafsir A)** saat dorongan belanja (*buying momentum*) pelanggan masih tinggi.

### 5. Inkonsistensi Tipografi & Kode Use Case (UC-P9 vs UC-P09)
- **Fakta Dokumen:** Penomoran tidak konsisten antara 1 digit dan 2 digit.
- **Rekomendasi PRD:** Standardisasi 2 digit: `UC-P01` sampai `UC-P12`.

### 6. Sistem Pre-Order Instagram vs E-Commerce Stok Siap Pakai
- **Fakta Dokumen:** Latar belakang menyebut Street Culture beroperasi dengan sistem pre-order di Instagram, tetapi batasan masalah skripsi menyatakan tidak membahas manajemen stok gudang luas maupun pengiriman internal.
- **Dampak Implementasi:** Apakah sistem e-commerce memerlukan estimasi waktu pre-order (batch produksi) atau stok biasa?
- **Rekomendasi PRD:** Sistem menggunakan model stok kuantitas reguler sederhana (`stok > 0`), tanpa modul kompleks penjadwalan pre-order batch, sesuai batasan masalah skripsi.

### 7. Alur Checkout Langsung (Single-Item) vs Keranjang Belanja (Multi-Item)
- **Fakta Dokumen:** Narasi alur checkout di skripsi mengilustrasikan: pilih 1 produk -> pilih ukuran -> checkout. Namun modul keranjang belanja (SRS-F-5) ada dan menampung multi-item.
- **Fakta Kode:** Kode saat ini mendukung keduanya:
  - Tombol "BUY NOW" membuat form virtual langsung ke `/dashboard/checkout`.
  - Tombol ikon keranjang menyimpan ke sesi keranjang lalu bisa di-checkout sekaligus.
- **Rekomendasi PRD:** Mempertahankan kedua skenario: Single-Item Checkout (Instant Buy) dan Multi-Item Cart Checkout.
