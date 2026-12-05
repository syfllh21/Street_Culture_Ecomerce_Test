# HASIL PENYELARASAN DOKUMEN SKRIPSI DENGAN SISTEM REAL STREET CULTURE

- **Berkas Rujukan:** `SIDANG_AKHIR_SYAIFULLAH_D1A230098.md`
- **Judul Skripsi:** Pengembangan Sistem Informasi E-Commerce Menggunakan Pendekatan Upselling pada Brand Street Culture
- **Penyusun:** Syaipulloh (NIM: D1A230098)
- **Metode Pengembangan:** Rational Unified Process (RUP) — Tahap Inception & Elaboration
- **Sumber Kebenaran Sistem:** Kode Sumber Nyata Proyek `Street_Culture_Ecomerce_Test` (CodeIgniter 4, MySQL, Midtrans SDK, Bootstrap 5 & Tailwind CSS)
- **Status Berkas:** `DOKUMEN PENYELARASAN RESMI (TIDAK MERUBAH KODE APLIKASI)`

---

## 1. TAHAP INCEPTION (PERENCANAAN AWAL)

### 1.1 Kebutuhan Fungsional (Functional Requirements)

Kebutuhan fungsional mendefinisikan fungsi-fungsi utama yang disediakan oleh sistem informasi e-commerce Brand Street Culture untuk mendukung interaksi 4 (empat) aktor: **Tamu**, **Pelanggan**, **Admin**, dan **Owner**. Seluruh kebutuhan di bawah ini diturunkan langsung dari controller, rute (*routes*), dan skema basis data nyata pada aplikasi.

| Kode | Aktor | Kebutuhan Fungsional Sistem |
|:---:|:---:|---|
| **KF-01** | Tamu | Sistem dapat menampilkan galeri katalog produk streetwear beserta informasi foto, nama pakaian, kategori, dan harga tanpa mewajibkan pengguna login. |
| **KF-02** | Tamu | Sistem dapat melakukan pencarian pakaian berdasarkan kata kunci nama produk melalui klausa pencarian teks. |
| **KF-03** | Tamu | Sistem dapat menampilkan daftar pakaian yang sedang memiliki program promo diskon aktif beserta perhitungan harga coret. |
| **KF-04** | Tamu | Sistem dapat memfasilitasi pendaftaran akun baru pelanggan (*registrasi*) dengan enkripsi kata sandi BCRYPT dan validasi keunikan alamat surel. |
| **KF-05** | Pelanggan | Sistem dapat mengautentikasi kredensial login akun pelanggan dan mengarahkan ke antarmuka belanja dengan sesi aman. |
| **KF-06** | Pelanggan | Sistem dapat menampilkan rincian spesifikasi pakaian, pilihan ukuran (S/M/L/XL), stok fisik, serta mutu bahan tekstil (*Cotton Combed 30s/24s, Fleece, Terry*). |
| **KF-07** | Pelanggan | Sistem dapat menampilkan rekomendasi produk pelengkap (*cross-selling*) yang relevan pada bagian bawah halaman rincian produk. |
| **KF-08** | Pelanggan | Sistem dapat mengelola keranjang belanja (*cart*) yang meliputi penambahan produk, pengubahan kuantitas pesanan, dan penghapusan item. |
| **KF-09** | Pelanggan | Sistem dapat memproses transaksi *checkout* pemesanan dengan pencatatan data alamat pengiriman dan kalkulasi total tagihan. |
| **KF-10** | Pelanggan | Sistem dapat memproses pembayaran digital secara otomatis menggunakan jendela pop-up *Midtrans Snap* (QRIS dan Virtual Account Bank). |
| **KF-11** | Pelanggan | Sistem dapat memicu mesin rekomendasi *upselling* otomatis pada pesanan berstatus `'selesai'` berdasarkan kesamaan kategori, kenaikan mutu bahan, dan markup harga minimal 30%. |
| **KF-12** | Pelanggan | Sistem dapat menampilkan riwayat transaksi pesanan belanja pelanggan beserta status pemenuhannya secara real-time. |
| **KF-13** | Pelanggan | Sistem dapat menampilkan nomor resi kurir ekspedisi (J&T Express) dan menyediakan tautan pelacakan pengiriman paket fisik. |
| **KF-14** | Pelanggan | Sistem dapat menyediakan formulir modal pop-up interaktif (*SPA experience*) bagi pelanggan untuk memberikan rating 1–5 bintang dan ulasan mutu bahan pada pesanan yang telah selesai. |
| **KF-15** | Admin | Sistem dapat mengautentikasi login admin dan mengarahkan ke dashboard operasional toko di `/admin/dashboard`. |
| **KF-16** | Admin | Sistem dapat menampilkan dan mengelola data master pengguna (*users*) yang terdaftar di dalam basis data. |
| **KF-17** | Admin | Sistem dapat mengelola data produk pakaian (*CRUD*) lengkap dengan penetapan klasifikasi mutu bahan (*Tipis*, *Sedang*, *Tebal*, *Eksklusif*), stok ukuran, dan unggah foto. |
| **KF-18** | Admin | Sistem dapat mengelola data kategori pakaian streetwear (*CRUD*). |
| **KF-19** | Admin | Sistem dapat mengelola program promosi dan menetapkan persentase diskon harga pada produk tertentu. |
| **KF-20** | Admin | Sistem dapat mengelola status pemenuhan pesanan (*Pending* $\rightarrow$ *Lunas* $\rightarrow$ *Proses* $\rightarrow$ *Dikirim* $\rightarrow$ *Selesai*) dan menginputkan nomor resi fisik kurir J&T Express. |
| **KF-21** | Admin | Sistem dapat melakukan sinkronisasi status pembayaran secara manual dengan memanggil API Midtrans `GET /v2/{order_id}/status`. |
| **KF-22** | Admin | Sistem dapat mengonfigurasi parameter kontrol algoritma upselling: ambang batas persentase markup harga (minimal 30%) dan matriks pasangan peningkatan mutu bahan target. |
| **KF-23** | Owner | Sistem dapat mengautentikasi login owner dan mengarahkan ke dashboard analitik eksekutif di `/owner/dashboard`. |
| **KF-24** | Owner | Sistem dapat menyajikan statistik omzet harian, mingguan, bulanan, total akumulasi, dan grafik tren omzet 30 hari yang secara ketat hanya menghitung transaksi sah (*lunas/proses/dikirim/selesai*). |
| **KF-25** | Owner | Sistem dapat menyaring laporan penjualan berdasarkan filter rentang tanggal (*start date* dan *end date*) serta mencetak dokumen fisik rekapitulasi penjualan format A4 resmi bertanda tangan pemilik toko. |

---

### 1.2 Kebutuhan Non-Fungsional (Non-Functional Requirements)

Kebutuhan non-fungsional merinci karakteristik kualitas, keandalan, dan batasan teknis lingkungan operasional perangkat lunak yang terbukti diimplementasikan pada kode sistem.

| Kode | Kategori | Kebutuhan Non-Fungsional Sistem |
|:---:|:---:|---|
| **KNF-01** | Keamanan (*Security*) | Sistem wajib mengenkripsi seluruh kata sandi akun pengguna menggunakan algoritma satu arah BCRYPT (`password_hash`) sebelum disimpan ke tabel `users`. |
| **KNF-02** | Keamanan (*Security*) | Sistem wajib melindungi seluruh formulir transaksi (*POST*) dari serangan *Cross-Site Request Forgery* (CSRF) menggunakan verifikasi CSRF Token CodeIgniter 4. |
| **KNF-03** | Keamanan (*Security*) | Sistem wajib menerapkan pembatasan hak akses berbasis peran (*Role-Based Access Control*) menggunakan filter middleware (`auth:user`, `auth:admin`, `auth:owner`) untuk mencegah eskalasi wewenang rute URL. |
| **KNF-04** | Keamanan (*Security*) | Sistem wajib memvalidasi keabsahan data notifikasi pembayaran dari Midtrans menggunakan verifikasi enkripsi SHA-512 *Signature Key* (`order_id + status_code + gross_amount + ServerKey`). |
| **KNF-05** | Keamanan (*Security*) | Sistem wajib mencegah kerentanan SQL Injection dengan memanfaatkan fitur *Query Builder* dan *Prepared Statements* bawaan framework CodeIgniter 4. |
| **KNF-06** | Kinerja (*Performance*) | Sistem wajib merespons pemuatan halaman katalog dan kalkulasi analitik dalam waktu rata-rata di bawah 3 detik dengan pemanfaatan indeks basis data (*database indexes*) pada foreign key relasional. |
| **KNF-07** | Kegunaan (*Usability*) | Antarmuka pengguna (*UI*) sistem wajib responsif pada resolusi desktop maupun layar smartphone (*mobile-friendly*) menggunakan framework Bootstrap 5 dan Tailwind CSS dengan tema monokrom streetwear. |
| **KNF-08** | Kegunaan (*Usability*) | Alur pembayaran digital dan penulisan ulasan produk wajib menggunakan modal pop-up terintegrasi (*Single Page Application feel*) tanpa memicu muat ulang (*reload*) halaman penuh. |
| **KNF-09** | Kompatibilitas (*Compatibility*) | Sistem wajib dapat beroperasi stabil pada lingkungan web server Apache/Nginx dengan interpreter PHP versi 8.1 ke atas dan basis data relasional MySQL versi 5.7/8.0 (MariaDB 10.4+). |
| **KNF-10** | Keandalan (*Reliability*) | Sistem wajib menjamin integritas data stok produk di mana stok barang otomatis dikembalikan (*restock*) secara konsisten jika transaksi pembayaran dibatalkan atau kedaluwarsa (*expire*). |

---

## 2. TAHAP ELABORATION (ANALISIS & DESAIN SISTEM)

### 2.1 Definisi Aktor Sistem

Sistem informasi e-commerce Street Culture membagi hak akses ke dalam 4 (empat) aktor pengguna:

| Aktor | Deskripsi Peran & Hak Akses dalam Sistem | Kebutuhan Login |
|:---:|---|:---:|
| **Tamu** | Pengguna publik yang belum memiliki akun atau belum melakukan autentikasi ke dalam sistem. Tamu memiliki wewenang menjelajahi katalog produk pakaian streetwear, mencari pakaian berdasarkan kata kunci, melihat informasi produk diskon, melihat detail spesifikasi bahan, serta melakukan pendaftaran akun baru. | **Tidak Perlu Login** |
| **Pelanggan** | Pengguna yang telah terdaftar dan login ke sistem dengan peran `role = 'user'`. Pelanggan memiliki hak akses untuk mengelola keranjang belanja, melakukan transaksi checkout, melakukan pembayaran via Midtrans Snap (QRIS/VA), menerima rekomendasi produk cross-selling dan penawaran upselling otomatis, memantau riwayat pesanan, melacak nomor resi ekspedisi kurir J&T, serta memberikan rating dan ulasan produk via modal pop-up. | **Wajib Login** (`role: user`) |
| **Admin** | Pengelola operasional toko yang login dengan peran `role = 'admin'`. Admin bertanggung jawab mengelola data akun pengguna, mengelola data master produk (termasuk klasifikasi mutu bahan), mengelola kategori dan diskon promo, memperbarui status pemenuhan pesanan, menginputkan nomor resi kurir, menyinkronkan status gateway Midtrans, serta mengonfigurasi batas markup dan matriks bahan engine upselling. | **Wajib Login** (`role: admin`) |
| **Owner** | Pemilik brand Street Culture yang login dengan peran `role = 'owner'`. Owner memiliki hak akses eksekutif murni (*read-only*) untuk memantau ringkasan omzet terverifikasi sah, grafik tren penjualan 30 hari (Chart.js), menyaring laporan penjualan per rentang tanggal, serta mencetak dokumen rekapitulasi penjualan fisik resmi format A4 bertanda tangan pemilik toko. Owner dilarang memanipulasi data operasional toko. | **Wajib Login** (`role: owner`) |

---

### 2.2 Definisi Use Case

Berikut adalah tabel definisi **21 Use Case** terpadu yang ada di dalam batas sistem (*system boundary*) Street Culture:

| Kode | Nama Use Case | Deskripsi Use Case | Aktor Terlibat |
|:---:|---|---|:---:|
| **UC-01** | **Registrasi** | Tamu mendaftarkan akun baru dengan mengisikan nama lengkap, email, nomor WhatsApp, dan kata sandi untuk mendapatkan hak akses berbelanja. | Tamu |
| **UC-02** | **Lihat Produk** | Sistem menampilkan galeri katalog pakaian streetwear, informasi harga, stok ukuran, serta rincian mutu bahan kain. | Tamu, Pelanggan |
| **UC-03** | **Cari Produk** | Pengguna mencari produk pakaian tertentu dengan mengetikkan kata kunci teks pada search bar toko. | Tamu, Pelanggan |
| **UC-04** | **Lihat Diskon Produk** | Sistem menyajikan daftar pakaian yang sedang memiliki promo potongan harga beserta tampilan harga coret. | Tamu, Pelanggan |
| **UC-05** | **Checkout** | Pelanggan mengonfirmasi alamat pengiriman, kontak penerima, catatan order, dan membuat pesanan baru yang secara otomatis memicu pembayaran payment gateway. | Pelanggan |
| **UC-06** | **Pembayaran Via Payment Gateway** | Pelanggan melunasi tagihan transaksi menggunakan pop-up Midtrans Snap (QRIS / Bank Transfer VA) dengan verifikasi status pembayaran otomatis via webhook. | Pelanggan |
| **UC-07** | **Kelola Keranjang** | Pelanggan memasukkan pakaian ke troli belanja, memperbarui jumlah kuantitas pesanan, atau menghapus item pakaian sebelum dipesan. | Pelanggan |
| **UC-08** | **Lihat Penawaran Upselling** | Sistem menyajikan rekomendasi otomatis pakaian bermutu bahan lebih tinggi dengan markup harga minimal 30% pada halaman pesanan sukses / rincian pesanan. | Pelanggan |
| **UC-09** | **Lihat Rekomendasi Produk Cross-selling** | Sistem menampilkan rekomendasi produk pakaian pelengkap (*bundling style*) yang cocok dipadukan pada bagian bawah detail produk. | Pelanggan |
| **UC-10** | **Lihat Riwayat Pembelian** | Pelanggan memantau histori daftar transaksi pesanan pakaian yang pernah dibuat beserta status pemenuhannya. | Pelanggan |
| **UC-11** | **Lihat Nomor Resi** | Pelanggan melihat nomor resi pengiriman kurir ekspedisi (J&T Express) dan melacak posisi perjalanan paket pakaian. | Pelanggan |
| **UC-12** | **Beri Ulasan** | Pelanggan memberikan testimoni kepuasan bahan dan rating bintang 1–5 melalui modal pop-up SPA pada pesanan yang telah berstatus `'selesai'`. | Pelanggan |
| **UC-13** | **Login** | Pengguna melakukan autentikasi akun ke sistem dengan verifikasi email dan kata sandi untuk diarahkan ke halaman kerja sesuai perannya (*user/admin/owner*). | Pelanggan, Admin, Owner |
| **UC-14** | **Kelola Data Pengguna** | Admin melihat dan memantau seluruh akun pengguna yang terdaftar di basis data sistem toko. | Admin |
| **UC-15** | **Kelola Produk** | Admin mengelola data master pakaian (*CRUD*), mengunggah foto baju, serta menyematkan klasifikasi mutu bahan (*Tipis*, *Sedang*, *Tebal*, *Eksklusif*). | Admin |
| **UC-16** | **Kelola Kategori** | Admin mengelola struktur kategori pakaian streetwear (T-Shirt, Hoodie, Outerwear, Pants, Aksesoris). | Admin |
| **UC-17** | **Kelola Upselling** | Admin mengonfigurasi parameter kontrol algoritma upselling: batas persentase minimal markup harga dan matriks target kenaikan mutu bahan tekstil. | Admin |
| **UC-18** | **Kelola Diskon Produk** | Admin menentukan pakaian tertentu yang memperoleh potongan harga promo beserta besaran persentasenya. | Admin |
| **UC-19** | **Kelola Pesanan** | Admin memproses tahapan status pemenuhan pesanan fisik, menginput nomor resi J&T Express, dan melakukan sinkronisasi status ke Midtrans API. | Admin |
| **UC-20** | **Lihat Laporan Penjualan** | Owner menyaring tabel rekapitulasi transaksi penjualan sah berdasarkan rentang tanggal dan mencetak lembar laporan fisik format A4 resmi. | Owner |
| **UC-21** | **Lihat Statistik Penjualan** | Owner memantau ringkasan omzet terverifikasi sah (harian, mingguan, bulanan, total akumulasi) dan visualisasi grafik garis tren omzet 30 hari kalender. | Owner |

---

### 2.3 Use Case Diagram Keseluruhan Sistem

[GAMBAR: Use Case Diagram Keseluruhan Sistem]  
*Gambar 4.1 Use Case Diagram Keseluruhan Sistem E-Commerce Street Culture*

```mermaid
flowchart LR
    %% Aktor Sisi Kiri
    subgraph SisiKiri ["Aktor Sisi Kiri"]
        Tamu["👤 Tamu"]
        Admin["👨‍💼 Admin"]
    end

    %% Boundary Sistem
    subgraph Sistem ["Use Case Keseluruhan Sistem Street Culture"]
        UC01(["UC-01: Registrasi"])
        UC02(["UC-02: Lihat Produk"])
        UC03(["UC-03: Cari Produk"])
        UC04(["UC-04: Lihat Diskon Produk"])
        UC05(["UC-05: Checkout"])
        UC06(["UC-06: Pembayaran Via Payment Gateway"])
        UC07(["UC-07: Kelola Keranjang"])
        UC08(["UC-08: Lihat Penawaran Upselling"])
        UC09(["UC-09: Lihat Rekomendasi Produk Cross-selling"])
        UC10(["UC-10: Lihat Riwayat Pembelian"])
        UC11(["UC-11: Lihat Nomor Resi"])
        UC12(["UC-12: Beri Ulasan"])
        UC13(["UC-13: Login"])
        UC14(["UC-14: Kelola Data Pengguna"])
        UC15(["UC-15: Kelola Produk"])
        UC16(["UC-16: Kelola Kategori"])
        UC17(["UC-17: Kelola Upselling"])
        UC18(["UC-18: Kelola Diskon Produk"])
        UC19(["UC-19: Kelola Pesanan"])
        UC20(["UC-20: Lihat Laporan Penjualan"])
        UC21(["UC-21: Lihat Statistik Penjualan"])
    end

    %% Aktor Sisi Kanan
    subgraph SisiKanan ["Aktor Sisi Kanan"]
        Pelanggan["🧑‍🦱 Pelanggan"]
        Owner["👑 Owner"]
    end

    %% Asosiasi Tamu
    Tamu --> UC01
    Tamu --> UC02
    Tamu --> UC03
    Tamu --> UC04

    %% Asosiasi Pelanggan
    Pelanggan --> UC02
    Pelanggan --> UC03
    Pelanggan --> UC04
    Pelanggan --> UC05
    Pelanggan --> UC06
    Pelanggan --> UC07
    Pelanggan --> UC08
    Pelanggan --> UC09
    Pelanggan --> UC10
    Pelanggan --> UC11
    Pelanggan --> UC12
    Pelanggan --> UC13

    %% Relasi Khusus Include
    UC05 -.->|"<<include>>"| UC06

    %% Asosiasi Admin
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
    Admin --> UC17
    Admin --> UC18
    Admin --> UC19

    %% Asosiasi Owner
    Owner --> UC13
    Owner --> UC20
    Owner --> UC21
```

<details>
<summary>Lihat Kode PlantUML Diagram Use Case Keseluruhan</summary>

```plantuml
@startuml
skinparam actorStyle awesome
skinparam packageStyle rectangle
skinparam roundcorner 12
skinparam shadowing false
skinparam defaultFontName "Inter, Segoe UI, sans-serif"

left to right direction

actor "Tamu" as Tamu #DarkSlateGray
actor "Admin" as Admin #Navy
actor "Pelanggan" as Pelanggan #DarkSlateGray
actor "Owner" as Owner #DimGray

rectangle "Use Case Keseluruhan Sistem Street Culture" {
    usecase "UC-01: Registrasi" as UC01
    usecase "UC-02: Lihat Produk" as UC02
    usecase "UC-03: Cari Produk" as UC03
    usecase "UC-04: Lihat Diskon Produk" as UC04
    usecase "UC-05: Checkout" as UC05
    usecase "UC-06: Pembayaran Via\nPayment Gateway" as UC06
    usecase "UC-07: Kelola Keranjang" as UC07
    usecase "UC-08: Lihat Penawaran\nUpselling" as UC08
    usecase "UC-09: Lihat Rekomendasi\nCross-selling" as UC09
    usecase "UC-10: Lihat Riwayat\nPembelian" as UC10
    usecase "UC-11: Lihat Nomor Resi" as UC11
    usecase "UC-12: Beri Ulasan" as UC12
    usecase "UC-13: Login" as UC13
    usecase "UC-14: Kelola Data Pengguna" as UC14
    usecase "UC-15: Kelola Produk" as UC15
    usecase "UC-16: Kelola Kategori" as UC16
    usecase "UC-17: Kelola Upselling" as UC17
    usecase "UC-18: Kelola Diskon Produk" as UC18
    usecase "UC-19: Kelola Pesanan" as UC19
    usecase "UC-20: Lihat Laporan Penjualan" as UC20
    usecase "UC-21: Lihat Statistik Penjualan" as UC21
}

Tamu --> UC01
Tamu --> UC02
Tamu --> UC03
Tamu --> UC04

Pelanggan --> UC02
Pelanggan --> UC03
Pelanggan --> UC04
Pelanggan --> UC05
Pelanggan --> UC06
Pelanggan --> UC07
Pelanggan --> UC08
Pelanggan --> UC09
Pelanggan --> UC10
Pelanggan --> UC11
Pelanggan --> UC12
Pelanggan --> UC13

UC05 ..> UC06 : <<include>>

Admin --> UC13
Admin --> UC14
Admin --> UC15
Admin --> UC16
Admin --> UC17
Admin --> UC18
Admin --> UC19

Owner --> UC13
Owner --> UC20
Owner --> UC21
@enduml
```
</details>

---

### 2.4 Skenario Use Case Lengkap (21 Use Case Sesuai Kode Nyata)

Format skenario use case di bawah ini disusun secara baku dan seragam mencakup Identitas Use Case, Skenario Utama (*Main Flow*), serta Skenario Alternatif (*Alternative Flow*) yang memuat pesan error/sukses nyata di kode aplikasi.

---

#### 1. Use Case Registrasi (Tamu)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Registrasi** (Kode: `UC-01` / `KF-04`) |
| **Aktor** | Tamu |
| **Deskripsi** | Tamu melakukan pendaftaran akun baru agar dapat masuk ke dalam sistem toko dan melakukan transaksi belanja. |
| **Prasyarat (*Pre-condition*)** | Tamu mengakses situs web, belum login, dan belum memiliki akun terdaftar. |
| **Pascakondisi (*Post-condition*)** | Akun pengguna baru tersimpan di tabel `users` dengan hash kata sandi BCRYPT dan peran default `role = 'user'`. |

##### Skenario Utama:
| No | Aksi Aktor (Tamu) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Tamu mengklik tombol **"Register"** pada navbar website. | Sistem menampilkan formulir registrasi (`/register`). |
| 2 | Tamu mengisi nama lengkap, alamat email, nomor telepon, password, dan konfirmasi password. | Sistem menerima inputan data formulir. |
| 3 | Tamu menekan tombol **"Daftar Akun"**. | Sistem menerima data POST pada `AuthController::registerProcess()`. |
| 4 |  | Sistem memvalidasi kelengkapan isian, format email, kecocokan konfirmasi password, dan memastikan email belum terdaftar di tabel `users`. |
| 5 |  | Sistem mengenkripsi kata sandi menggunakan fungsi `password_hash($password, PASSWORD_BCRYPT)`. |
| 6 |  | Sistem menyimpan data akun baru ke tabel `users` dengan nilai default `role = 'user'`. |
| 7 |  | Sistem mengalihkan halaman ke `/login` disertai pesan sukses: *"Pendaftaran berhasil! Silakan masuk dengan akun Anda."* |

##### Skenario Alternatif:
* **Alternatif A: Alamat Email Sudah Terdaftar**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 4A.1 | Tamu memasukkan email yang telah digunakan akun lain. | Sistem mendeteksi duplikasi email (`is_unique[users.email]`). |
  | 4A.2 |  | Sistem membatalkan penyimpanan, mempertahankan isian selain password, dan menampilkan pesan: *"Alamat email sudah terdaftar. Silakan gunakan email lain atau login."* |
* **Alternatif B: Konfirmasi Password Tidak Cocok**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 4B.1 | Tamu memasukkan konfirmasi password yang berbeda. | Sistem mendeteksi ketidakcocokan konfirmasi password (`matches[password]`). |
  | 4B.2 |  | Sistem menampilkan pesan: *"Konfirmasi password tidak cocok dengan password yang dimasukkan."* |

---

#### 2. Use Case Lihat Produk (Tamu dan Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Produk** (Kode: `UC-02` / `KF-01`, `KF-06`) |
| **Aktor** | Tamu dan Pelanggan |
| **Deskripsi** | Menampilkan galeri katalog pakaian streetwear, informasi harga, stok fisik, serta deskripsi mutu bahan tekstil. |
| **Prasyarat (*Pre-condition*)** | Aktor membuka halaman situs web toko Street Culture. |
| **Pascakondisi (*Post-condition*)** | Informasi galeri produk dan rincian spesifikasi pakaian ditampilkan kepada aktor. |

##### Skenario Utama:
| No | Aksi Aktor | Aksi Sistem |
|:---:|---|---|
| 1 | Aktor mengklik menu navigasi **"Katalog"** (`/katalog`). | Sistem memanggil `KatalogController::index()` dan mengambil daftar pakaian dari tabel `produk`. |
| 2 | Aktor melihat daftar pakaian pada halaman katalog. | Sistem menampilkan grid kartu produk berisi gambar, nama pakaian, kategori, dan harga IDR. |
| 3 | Aktor memilih salah satu produk pakaian yang diinginkan. | Sistem memanggil `KatalogController::detail($slug)` dan membuka halaman rincian pakaian (`/produk/{slug}`). |
| 4 |  | Sistem menyajikan foto resolusi tinggi, deskripsi bahan (Cotton Combed 30s/24s, Fleece, Terry), stok ukuran (S, M, L, XL), dan agregasi ulasan pembeli. |

---

#### 3. Use Case Cari Produk (Tamu dan Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Cari Produk** (Kode: `UC-03` / `KF-02`) |
| **Aktor** | Tamu dan Pelanggan |
| **Deskripsi** | Mencari pakaian streetwear berdasarkan kata kunci teks tertentu. |
| **Prasyarat (*Pre-condition*)** | Aktor berada di halaman website yang memiliki search bar. |
| **Pascakondisi (*Post-condition*)** | Sistem menampilkan produk pakaian yang sesuai dengan kata kunci pencarian. |

##### Skenario Utama:
| No | Aksi Aktor | Aksi Sistem |
|:---:|---|---|
| 1 | Aktor mengetikkan kata kunci pada kolom pencarian (misal: *"Hoodie"*). | Sistem menerima string input kata kunci. |
| 2 | Aktor menekan tombol Enter atau ikon kaca pembesar. | Sistem mengirimkan parameter GET `q=keyword` ke endpoint `/katalog`. |
| 3 |  | Sistem mengeksekusi query database dengan filter: `WHERE nama_produk LIKE '%keyword%'`. |
| 4 |  | Sistem menampilkan daftar kartu pakaian yang sesuai dengan kata kunci pencarian. |

##### Skenario Alternatif:
* **Alternatif A: Produk Tidak Ditemukan**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 3A.1 | Aktor memasukkan kata kunci yang tidak ada pada basis data. | Sistem mendeteksi hasil query bernilai array kosong (0 produk). |
  | 3A.2 |  | Sistem menampilkan pesan: *"Tidak ada produk yang cocok dengan kata kunci pencarian Anda."* |

---

#### 4. Use Case Lihat Diskon Produk (Tamu dan Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Diskon Produk** (Kode: `UC-04` / `KF-03`) |
| **Aktor** | Tamu dan Pelanggan |
| **Deskripsi** | Menampilkan seluruh pakaian streetwear yang sedang memiliki program potongan harga aktif beserta perbandingan harga coret. |
| **Prasyarat (*Pre-condition*)** | Aktor membuka situs web toko. |
| **Pascakondisi (*Post-condition*)** | Menampilkan daftar pakaian berlabel promo diskon dan harga setelah potongan. |

##### Skenario Utama:
| No | Aksi Aktor | Aksi Sistem |
|:---:|---|---|
| 1 | Aktor mengklik menu atau banner **"Promo / Diskon"** (`/katalog/diskon`). | Sistem memanggil `KatalogController::diskon()` dan mengambil relasi data tabel `produk` dan `diskon`. |
| 2 |  | Sistem memvalidasi diskon yang sedang aktif berdasarkan periode tanggal. |
| 3 | Aktor mengamati daftar pakaian promo diskon. | Sistem menyajikan kartu produk dengan lencana diskon (misal: *"DISKON 20%"*), harga asli yang dicoret, dan harga akhir setelah diskon. |

---

#### 5. Use Case Checkout (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Checkout** (Kode: `UC-05` / `KF-09`) |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan mengonfirmasi data pengiriman, membuat pesanan baru, dan melanjutkan pembayaran yang secara inklusif memicu gateway pembayaran Midtrans (`<<include>>`). |
| **Prasyarat (*Pre-condition*)** | Pelanggan sudah login dan keranjang belanja memiliki minimal 1 produk berstok $> 0$. |
| **Pascakondisi (*Post-condition*)** | Baris pesanan baru tersimpan di tabel `pesanan` dengan status `'pending'` dan token pembayaran Midtrans Snap dihasilkan. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan mengklik tombol **"Checkout"** pada halaman troli keranjang belanja. | Sistem mengarahkan ke halaman formulir pemesanan (`/checkout`). |
| 2 | Pelanggan mengisi formulir alamat pengiriman: Nama Penerima, Nomor Telepon/WhatsApp, Kota Tujuan, Alamat Rumah Lengkap, dan Catatan. | Sistem menerima inputan data formulir. |
| 3 | Pelanggan memeriksa rincian pesanan dan total biaya pembayaran. | Sistem menghitung subtotal belanja, potongan promo, dan total akhir tagihan (*gross amount*). |
| 4 | Pelanggan menekan tombol **"Buat Pesanan & Bayar"**. | Sistem menerima data POST pada `DashboardController::checkout()`. |
| 5 |  | Sistem memvalidasi kelengkapan form alamat dan memastikan stok fisik pakaian masih tersedia. |
| 6 |  | Sistem menyimpan data transaksi baru ke tabel `pesanan` dengan status `'pending'`. |
| 7 |  | **(Inklusi UC-06):** Sistem memanggil `MidtransService::getSnapToken()` dan secara otomatis memunculkan jendela dialog pembayaran **Midtrans Snap** di layar. |

##### Skenario Alternatif:
* **Alternatif A: Isian Alamat Belum Lengkap**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 4A.1 | Pelanggan menekan tombol bayar dengan kolom alamat kosong. | Sistem menolak proses pembuatan pesanan. |
  | 4A.2 |  | Sistem memunculkan notifikasi: *"Silakan lengkapi seluruh data pengiriman sebelum melanjutkan."* |

---

#### 6. Use Case Pembayaran Via Payment Gateway (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Pembayaran Via Payment Gateway** (Kode: `UC-06` / `KF-10`) |
| **Aktor** | Pelanggan, Midtrans Payment Gateway (*Sistem Eksternal*) |
| **Deskripsi** | Pelanggan melunasi tagihan pesanan menggunakan metode digital (QRIS / Virtual Account) pada antarmuka Midtrans Snap hingga status terverifikasi lunas. |
| **Prasyarat (*Pre-condition*)** | Transaksi pesanan telah dibuat dan Snap Token pembayaran telah diterbitkan oleh server Midtrans. |
| **Pascakondisi (*Post-condition*)** | Status pesanan di tabel `pesanan` diperbarui menjadi `'lunas'`, tercatat di tabel `transaksi_pembayaran`, dan stok produk terpotong. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4 / Midtrans) |
|:---:|---|---|
| 1 | Jendela pop-up Midtrans Snap terbuka di layar checkout pelanggan. | Sistem menyajikan pilihan metode pembayaran: QRIS (GoPay/ShopeePay/BCA) dan Bank Transfer Virtual Account. |
| 2 | Pelanggan memilih metode **QRIS** dan memindai kode QR melalui aplikasi perbankan digital. | Server Midtrans menerima dan memverifikasi mutasi pembayaran. |
| 3 |  | Server Midtrans mengirimkan notifikasi asinkron HTTP POST ke endpoint callback sistem toko (`/payment/callback`). |
| 4 |  | `PaymentCallbackController::receive()` memverifikasi enkripsi SHA-512 `signature_key` dari Midtrans. |
| 5 |  | Sistem mengubah status pesanan dari `'pending'` menjadi `'lunas'`, mencatat rincian ke tabel `transaksi_pembayaran`, dan mengosongkan troli belanja. |
| 6 |  | Sistem mengarahkan pembeli ke halaman pesanan berhasil (`/order_success/{id}`) dan memicu use case penawaran upselling. |

##### Skenario Alternatif:
* **Alternatif A: Pelanggan Menutup Pop-Up Sebelum Membayar (Transaksi Tertunda)**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 2A.1 | Pelanggan menutup jendela Snap tanpa menyelesaikan pembayaran. | Sistem mendeteksi transaksi belum diselesaikan. |
  | 2A.2 |  | Sistem mempertahankan status pesanan tetap `'pending'` dengan Snap Token tersimpan agar dapat dibayar ulang dari Riwayat Pembelian. |
* **Alternatif B: Transaksi Kedaluwarsa (*Expire / Cancel*)**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 3B.1 | Batas waktu pembayaran (24 jam) habis tanpa adanya pelunasan. | Webhook Midtrans mengirimkan status `expire` atau `cancel`. |
  | 3B.2 |  | Sistem mengubah status pesanan menjadi `'dibatalkan'` dan secara otomatis mengembalikan stok barang ke tabel `produk`. |

---

#### 7. Use Case Kelola Keranjang (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Keranjang** (Kode: `UC-07` / `KF-08`) |
| **Aktor** | Pelanggan |
| **Deskripsi** | Menambahkan pakaian ke troli belanja, memperbarui jumlah kuantitas (*qty*), serta menghapus item dari keranjang. |
| **Prasyarat (*Pre-condition*)** | Pelanggan sudah login dan memilih produk pakaian yang diinginkan. |
| **Pascakondisi (*Post-condition*)** | Data array sesi troli belanja terbarui di server dan total biaya belanja dihitung otomatis. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan memilih ukuran (S/M/L/XL), menentukan kuantitas, dan menekan tombol **"Tambah ke Keranjang"**. | Sistem menerima data item pakaian pada `DashboardController::add_to_cart()`. |
| 2 |  | Sistem memvalidasi ketersediaan stok fisik pakaian pada basis data. |
| 3 |  | Sistem menyimpan item ke dalam array sesi `cart` dan memberikan notifikasi: *"Produk berhasil ditambahkan ke keranjang."* |
| 4 | Pelanggan membuka halaman troli belanja (`/keranjang`). | Sistem menyajikan tabel item pakaian, harga satuan, input kuantitas, subtotal, dan total belanja. |
| 5 | Pelanggan mengubah angka kuantitas (+ / -) atau menekan ikon tempat sampah untuk menghapus item. | Sistem menghitung ulang subtotal dan total biaya belanja secara dinamis. |

##### Skenario Alternatif:
* **Alternatif A: Kuantitas Melebihi Ketersediaan Stok**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 1A.1 | Pelanggan memasukkan kuantitas belanja melebihi sisa stok di database. | Sistem mendeteksi kuantitas melebihi batas stok. |
  | 1A.2 |  | Sistem membatalkan penambahan dan memunculkan pesan: *"Jumlah yang diminta melebihi stok yang tersedia."* |

---

#### 8. Use Case Lihat Penawaran Upselling (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Penawaran Upselling** (Kode: `UC-08` / `KF-11`) |
| **Aktor** | Pelanggan, Mesin Rekomendasi Upselling (*Internal*) |
| **Deskripsi** | Sistem menyajikan rekomendasi pakaian berkategori sama dengan tingkatan mutu bahan lebih tinggi (*tier upgrade*) dan markup harga minimal 30% pada halaman pesanan sukses / rincian pesanan. |
| **Prasyarat (*Pre-condition*)** | Transaksi pesanan pakaian pelanggan berstatus `'lunas'` atau `'selesai'`. |
| **Pascakondisi (*Post-condition*)** | Hingga 3 kartu rekomendasi pakaian unggulan ditampilkan kepada pelanggan dan log penawaran tersimpan di tabel `upsell_log`. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan berada di halaman pesanan sukses (`/order_success/{id}`) atau membuka rincian pesanan selesai. | Sistem memanggil model `ProdukUpsellModel::getRecommendationsByUserId()`. |
| 2 |  | Mesin upselling membaca pakaian asal yang dibeli: mengidentifikasi kategori produk, tingkatan mutu bahan asal, dan harga beli awal. |
| 3 |  | Mesin upselling mengeksekusi aturan skripsi: mencari pakaian dengan kategori identik, grade bahan lebih tinggi (*Tipis* $\rightarrow$ *Sedang* $\rightarrow$ *Tebal* $\rightarrow$ *Eksklusif*), harga minimal $+30\%$, dan stok $> 0$. |
| 4 |  | Sistem mencatat penawaran ke tabel `upsell_log` dengan status `'offered'`. |
| 5 | Pelanggan melihat seksi kartu **"Penawaran Eksklusif Untuk Anda (Upselling)"**. | Sistem menampilkan hingga 3 kartu penawaran pakaian lengkap dengan keunggulan mutu bahan dan perbandingan selisih harga. |
| 6 | Pelanggan mengklik tombol **"Beli Penawaran Ini"** (opsional). | Sistem memperbarui baris `upsell_log` menjadi status `'accepted'`, memasukkan item upselling ke antrean transaksi baru, dan mengarahkan langsung ke proses checkout. |

##### Skenario Alternatif:
* **Alternatif A: Pelanggan Melewati / Menolak Penawaran**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 6A.1 | Pelanggan tidak mengklik tombol beli dan meninggalkan halaman. | Sistem mencatat status log tetap `'offered'` (tidak terkonversi). |

---

#### 9. Use Case Lihat Rekomendasi Produk Cross-selling (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Rekomendasi Produk Cross-selling** (Kode: `UC-09` / `KF-07`) |
| **Aktor** | Pelanggan (juga dapat dilihat Tamu) |
| **Deskripsi** | Menampilkan produk pakaian pelengkap (*bundling outfit*) yang cocok dipadukan pada bagian bawah rincian pakaian yang sedang dibuka. |
| **Prasyarat (*Pre-condition*)** | Pengguna membuka halaman detail suatu pakaian streetwear (`/produk/{slug}`). |
| **Pascakondisi (*Post-condition*)** | Menampilkan kartu rekomendasi produk pelengkap yang relevan. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan membuka rincian pakaian (contoh: Kaos T-Shirt). | Sistem memuat detail informasi pakaian. |
| 2 |  | Sistem melakukan query pencocokan kategori pelengkap komplementer (misal: celana kargo atau aksesoris penunjang). |
| 3 | Pelanggan menggulir ke seksi **"Cocok Dipadukan Dengan"**. | Sistem menyajikan kartu produk pelengkap streetwear. |
| 4 | Pelanggan mengklik tombol beli pada produk pelengkap. | Sistem menambahkan produk pelengkap ke dalam keranjang belanja. |

---

#### 10. Use Case Lihat Riwayat Pembelian (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Riwayat Pembelian** (Kode: `UC-10` / `KF-12`) |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan melihat seluruh histori transaksi belanja pakaian, rincian biaya pesanan, dan status pemenuhannya. |
| **Prasyarat (*Pre-condition*)** | Pelanggan sudah login dan memiliki akun di sistem toko. |
| **Pascakondisi (*Post-condition*)** | Menampilkan daftar seluruh pesanan milik pelanggan terurut dari yang terbaru. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan mengklik menu profil $\rightarrow$ **"Riwayat Pesanan"** (`/dashboard/riwayat`). | `DashboardController::riwayat()` mengambil seluruh data pesanan milik ID pelanggan dari tabel `pesanan`. |
| 2 | Pelanggan memilih tab filter pesanan (Semua, Menunggu Pembayaran, Diproses, Dikirim, Selesai). | Sistem menampilkan tabel transaksi belanja: No. Invoice, Tanggal, Total Pembayaran, dan Badge Status Pemenuhan. |
| 3 | Pelanggan mengklik tombol **"Detail Pesanan"** pada salah satu baris transaksi. | Sistem menyajikan faktur rincian item baju yang dibeli, kuantitas, ukuran, alamat rumah, serta status pembayaran. |

---

#### 11. Use Case Lihat Nomor Resi (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Nomor Resi** (Kode: `UC-11` / `KF-13`) |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan melihat nomor resi pengiriman kurir ekspedisi (J&T Express) dan melacak posisi paket fisik pakaian. |
| **Prasyarat (*Pre-condition*)** | Pelanggan memiliki pesanan pakaian yang telah diproses dan dikirim oleh admin. |
| **Pascakondisi (*Post-condition*)** | Nomor resi kurir pengiriman dan status pelacakan ekspedisi ditampilkan. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan membuka rute `/dashboard/riwayat` atau halaman pelacakan pesanan (`/lacak-pesanan`). | Sistem memuat data nomor resi dari kolom `pesanan.nomor_resi`. |
| 2 | Pelanggan melihat kolom status pengiriman pada pesanan berstatus `'dikirim'`. | Sistem menyajikan nomor resi resmi J&T Express (contoh: `JT1234567890`). |
| 3 | Pelanggan mengklik tombol **"Lacak Pesanan"**. | Sistem menampilkan riwayat checkpoint perjalanan paket pakaian dari kurir ekspedisi. |

##### Skenario Alternatif:
* **Alternatif A: Nomor Resi Belum Tersedia**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 2A.1 | Pelanggan membuka pesanan yang masih berstatus `'proses'`. | Sistem mendeteksi nomor resi kurir belum diinput oleh admin. |
  | 2A.2 |  | Sistem menampilkan status: *"Pesanan sedang disiapkan. Nomor resi pengiriman belum tersedia."* |

---

#### 12. Use Case Beri Ulasan (Pelanggan)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Beri Ulasan** (Kode: `UC-12` / `KF-14`) |
| **Aktor** | Pelanggan |
| **Deskripsi** | Pelanggan menulis ulasan testimoni kepuasan bahan pakaian dan memberikan rating 1–5 bintang melalui modal pop-up SPA pada pesanan yang telah berstatus `'selesai'`. |
| **Prasyarat (*Pre-condition*)** | Pelanggan memiliki transaksi pakaian berstatus `'selesai'` dan belum pernah mengulas item tersebut (*one-order-one-review*). |
| **Pascakondisi (*Post-condition*)** | Ulasan tersimpan di tabel `ulasan` dan rata-rata rating bintang produk di katalog publik terbarui. |

##### Skenario Utama:
| No | Aksi Aktor (Pelanggan) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Pelanggan membuka riwayat pesanan dan memilih tab **"Beri Ulasan"**. | Sistem menampilkan daftar pesanan pakaian yang sudah berstatus `'selesai'`. |
| 2 | Pelanggan menekan tombol hitam **"Tulis Ulasan"** pada item produk yang diinginkan. | JavaScript membuka jendela pop-up **Modal "PENILAIAN PRODUK"** langsung di atas layar tanpa reload halaman (*SPA*). |
| 3 | Pelanggan memilih rating bintang (skala 1 s.d. 5) dan mengetik ulasan kualitas bahan pakaian. | Sistem menerima input rating bintang dan komentar ulasan. |
| 4 | Pelanggan menekan tombol submit **"Kirim Ulasan"**. | Sistem menerima data POST pada `DashboardController::simpan_ulasan()`. |
| 5 |  | Sistem memvalidasi kelengkapan ulasan, memastikan rating berada di antara $1 \le rating \le 5$, dan mengecek pesanan benar-benar milik pelanggan yang bersangkutan. |
| 6 |  | Sistem menyimpan data ke tabel `ulasan`, menutup modal pop-up, dan menampilkan notifikasi sukses: *"Ulasan berhasil disimpan."* |
| 7 |  | Ulasan tersebut otomatis langsung tampil pada halaman publik produk dengan lencana resmi *Verified Buyer* dan nama tersamarkan (*masked name*). |

##### Skenario Alternatif:
* **Alternatif A: Pelanggan Belum Memilih Bintang / Komentar Kosong**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 4A.1 | Pelanggan menekan tombol kirim tanpa memilih bintang. | Skrip validasi menahan pengiriman form. |
  | 4A.2 |  | Sistem menampilkan peringatan: *"Silakan berikan penilaian bintang 1 sampai 5 dan isi komentar ulasan."* Modal tetap terbuka. |

---

#### 13. Use Case Login (Pelanggan, Admin, Owner)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Login** (Kode: `UC-13` / `KF-05`, `KF-15`, `KF-23`) |
| **Aktor** | Pelanggan, Admin, Owner |
| **Deskripsi** | Memverifikasi kredensial email dan kata sandi pengguna untuk masuk ke dalam sistem dan diarahkan ke antarmuka kerja sesuai perannya (*Role-Based Access Control*). |
| **Prasyarat (*Pre-condition*)** | Pengguna telah memiliki akun terdaftar dan berada di halaman login (`/login`). |
| **Pascakondisi (*Post-condition*)** | Sesi login server aktif (`isLoggedIn = true`) dan pengguna diarahkan ke dashboard sesuai perannya. |

##### Skenario Utama:
| No | Aksi Aktor | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Aktor membuka halaman login (`/login`), menginputkan Email dan Password. | Sistem menyajikan formulir login terlindungi token CSRF. |
| 2 | Aktor menekan tombol **"Masuk / Login"**. | `AuthController::loginProcess()` menerima data POST. |
| 3 |  | Sistem memeriksa ketersediaan alamat email pada tabel `users`. |
| 4 |  | Sistem memverifikasi kecocokan kata sandi menggunakan fungsi `password_verify($password, $user['password'])`. |
| 5 |  | Sistem membentuk variabel sesi: `id`, `name`, `email`, `role`, dan `isLoggedIn = true`. |
| 6 |  | Sistem memeriksa atribut peran dan mengalihkan pengguna:<br>• Jika `role == 'admin'`, diarahkan ke `/admin/dashboard`.<br>• Jika `role == 'owner'`, diarahkan ke `/owner/dashboard`.<br>• Jika `role == 'user'`, diarahkan ke halaman belanja beranda. |

##### Skenario Alternatif:
* **Alternatif A: Email atau Kata Sandi Salah**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 4A.1 | Aktor memasukkan kombinasi email atau password yang keliru. | Sistem mendeteksi ketidaksesuaian data kredensial. |
  | 4A.2 |  | Sistem membatalkan sesi dan memunculkan pesan error: *"Email atau password yang Anda masukkan salah."* |

---

#### 14. Use Case Kelola Data Pengguna (Admin)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Data Pengguna** (Kode: `UC-14` / `KF-16`) |
| **Aktor** | Admin |
| **Deskripsi** | Admin melihat dan memantau daftar seluruh akun pengguna yang terdaftar pada sistem basis data toko. |
| **Prasyarat (*Pre-condition*)** | Admin telah login ke panel pengelola (`role = 'admin'`). |
| **Pascakondisi (*Post-condition*)** | Tabel daftar pengguna disajikan lengkap dengan rincian identitas dan peran akun. |

##### Skenario Utama:
| No | Aksi Aktor (Admin) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Admin mengklik menu sidebar **"Data Pengguna"** (`/admin/pengguna`). | `PenggunaController::index()` mengambil data akun dari tabel `users`. |
| 2 |  | Sistem menyajikan tabel data pengguna memuat: ID Pengguna, Nama Lengkap, Alamat Email, Peran Akun (*user/admin/owner*), dan Tanggal Terdaftar. |
| 3 | Admin memeriksa keaktifan akun pengguna. | Sistem menampilkan status akun secara terstruktur. |

---

#### 15. Use Case Kelola Produk (Admin)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Produk** (Kode: `UC-15` / `KF-17`) |
| **Aktor** | Admin |
| **Deskripsi** | Admin menambah, mengubah, atau menghapus pakaian streetwear (*CRUD*) lengkap dengan penetapan klasifikasi mutu bahan (*Tipis*, *Sedang*, *Tebal*, *Eksklusif*), harga, stok ukuran, dan unggah foto. |
| **Prasyarat (*Pre-condition*)** | Admin berada di menu manajemen produk (`/admin/produk`). |
| **Pascakondisi (*Post-condition*)** | Data pakaian tersimpan di tabel `produk` dan siap diolah oleh algoritma rekomendasi upselling otomatis. |

##### Skenario Utama:
| No | Aksi Aktor (Admin) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Admin mengklik tombol **"Tambah Produk"** pada halaman produk. | Sistem menampilkan formulir data pakaian streetwear. |
| 2 | Admin mengisi Nama Pakaian, Kategori, Harga Satuan, Deskripsi, dan Stok Ukuran. | Sistem menerima data input formulir. |
| 3 | Admin memilih klasifikasi mutu tekstil pada dropdown **"Kategori Bahan"**: *Tipis* (Combed 30s), *Sedang* (Combed 24s), *Tebal* (Fleece), atau *Eksklusif* (Heavyweight Terry). | Sistem menetapkan nilai string mutu bahan pakaian. |
| 4 | Admin mengunggah berkas foto pakaian berformat JPG/PNG/WebP. | Sistem menerima lampiran file gambar produk. |
| 5 | Admin menekan tombol **"Simpan Produk"**. | `ProdukController::simpan()` menerima data POST dan file foto. |
| 6 |  | Sistem memvalidasi kelengkapan form, memvalidasi tipe file gambar, merename berkas secara acak, dan menyimpannya ke direktori `public/uploads/produk/`. |
| 7 |  | Sistem menyimpan record ke tabel `produk` dan menampilkan pesan sukses: *"Data produk berhasil disimpan."* |

##### Skenario Alternatif:
* **Alternatif A: Format Berkas Gambar Tidak Valid atau Ukuran Melebihi Batas**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 6A.1 | Admin mengunggah berkas selain gambar atau ukuran foto $> 2\text{ MB}$. | Sistem mendeteksi ketidaksesuaian berkas gambar. |
  | 6A.2 |  | Sistem menolak penyimpanan dan memunculkan pesan: *"Format file harus berupa gambar (JPG/PNG/WebP) dan ukuran maksimal 2MB."* |

---

#### 16. Use Case Kelola Kategori (Admin)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Kategori** (Kode: `UC-16` / `KF-18`) |
| **Aktor** | Admin |
| **Deskripsi** | Mengelola pengelompokan pakaian streetwear (*T-Shirt, Longsleeve, Hoodie, Pants, Aksesoris*). |
| **Prasyarat (*Pre-condition*)** | Admin membuka menu kategori (`/admin/kategori`). |
| **Pascakondisi (*Post-condition*)** | Kategori baru tersimpan di tabel `kategori` dan aktif sebagai filter pada katalog toko. |

##### Skenario Utama:
| No | Aksi Aktor (Admin) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Admin mengklik tombol **"Tambah Kategori"** pada halaman kategori. | Sistem menampilkan modal formulir input nama kategori pakaian. |
| 2 | Admin mengisi nama kategori baru dan mengklik simpan. | Sistem menerima data input nama kategori. |
| 3 |  | Sistem memvalidasi nama kategori tidak boleh kosong dan belum pernah didaftarkan sebelumnya. |
| 4 |  | Sistem menyimpan data ke tabel `kategori` dan menampilkan notifikasi sukses: *"Kategori berhasil ditambahkan."* |

---

#### 17. Use Case Kelola Upselling (Admin)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Upselling** (Kode: `UC-17` / `KF-22`) |
| **Aktor** | Admin |
| **Deskripsi** | Mengatur parameter kontrol algoritma upselling: ambang batas persentase markup kenaikan harga (minimal 30%) dan matriks pasangan peningkatan mutu bahan target. |
| **Prasyarat (*Pre-condition*)** | Admin membuka halaman kontrol upselling (`/admin/upselling`). |
| **Pascakondisi (*Post-condition*)** | Baris konfigurasi di tabel `pengaturan_upselling` terbarui dan langsung diterapkan oleh sistem. |

##### Skenario Utama:
| No | Aksi Aktor (Admin) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Admin membuka menu **"Kelola Upselling"** (`/admin/upselling`). | `UpsellingController::index()` memuat baris konfigurasi dari tabel `pengaturan_upselling`. |
| 2 | Admin mengatur input persentase kenaikan harga (nilai default: `30%`). | Sistem menerima angka markup persentase kenaikan harga. |
| 3 | Admin mengatur pasangan tingkatan bahan target:<br>• Bahan *Tipis* ditargetkan naik ke *Sedang*.<br>• Bahan *Sedang* ditargetkan naik ke *Tebal*.<br>• Bahan *Tebal* ditargetkan naik ke *Eksklusif*. | Sistem menetapkan konfigurasi matriks mutu bahan. |
| 4 | Admin menekan tombol **"Simpan Pengaturan Algoritma"**. | `UpsellingController::save()` menerima form submission. |
| 5 |  | Sistem memvalidasi bahwa persentase berupa angka non-negatif ($0\% \le markup \le 500\%$) dan seluruh pilihan bahan valid. |
| 6 |  | Sistem memperbarui data pada tabel `pengaturan_upselling` dan menampilkan pesan sukses: *"Pengaturan parameter algoritma upselling berhasil disimpan."* |

---

#### 18. Use Case Kelola Diskon Produk (Admin)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Diskon Produk** (Kode: `UC-18` / `KF-19`) |
| **Aktor** | Admin |
| **Deskripsi** | Menentukan pakaian tertentu yang memperoleh potongan harga khusus promosi beserta besaran persentasenya. |
| **Prasyarat (*Pre-condition*)** | Admin berada di menu manajemen diskon (`/admin/diskon`). |
| **Pascakondisi (*Post-condition*)** | Data promo tersimpan di tabel `diskon` dan label harga diskon aktif di katalog toko. |

##### Skenario Utama:
| No | Aksi Aktor (Admin) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Admin mengklik tombol **"Tambah Diskon"** pada menu `/admin/diskon`. | Sistem menampilkan formulir penetapan diskon produk. |
| 2 | Admin memilih produk pakaian dan memasukkan persentase diskon (misal: `20%`). | Sistem menghitung estimasi harga akhir promo secara instan. |
| 3 | Admin menekan tombol simpan. | Sistem memvalidasi persentase diskon dalam batas $1\%$ hingga $100\%$. |
| 4 |  | Sistem menyimpan record diskon ke tabel `diskon` dan menampilkan pesan sukses: *"Diskon produk berhasil disimpan."* |

---

#### 19. Use Case Kelola Pesanan (Admin)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Kelola Pesanan** (Kode: `UC-19` / `KF-20`, `KF-21`) |
| **Aktor** | Admin, Midtrans API (*Sistem Eksternal*) |
| **Deskripsi** | Admin memproses status pemenuhan order fisik, memasukkan nomor resi ekspedisi kurir J&T, serta melakukan sinkronisasi status pelunasan ke Midtrans API. |
| **Prasyarat (*Pre-condition*)** | Terdapat transaksi pesanan masuk pada database sistem. |
| **Pascakondisi (*Post-condition*)** | Status pemenuhan dan string nomor resi kurir terbarui di tabel `pesanan`. |

##### Skenario Utama:
| No | Aksi Aktor (Admin) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Admin membuka menu **"Pesanan"** (`/admin/pesanan`). | Sistem menampilkan tabel transaksi belanja seluruh pelanggan. |
| 2 | Admin mengklik tombol **"Sinkronisasi Midtrans"** (ikon refresh) pada pesanan pending yang telah dibayar. | `PesananController::syncPayment($id)` memanggil API Midtrans `GET /v2/{order_id}/status`. |
| 3 |  | Sistem otomatis mengubah status menjadi `'lunas'` jika transaksi terverifikasi sukses di server Midtrans. |
| 4 | Admin mengubah status pemenuhan menjadi `'dikirim'`. | Sistem menyajikan kolom formulir input nomor resi pengiriman kurir. |
| 5 | Admin memasukkan nomor resi fisik J&T Express (contoh: `JT9876543210`) dan menekan simpan. | Sistem memvalidasi isian nomor resi dan memperbarui kolom `pesanan.nomor_resi`. |
| 6 | Admin mengubah status akhir menjadi `'selesai'` setelah barang diterima pembeli. | Sistem memperbarui status transaksi, mengaktifkan hak ulasan produk pembeli, dan memicu penawaran upselling. |

##### Skenario Alternatif:
* **Alternatif A: Sinkronisasi Transaksi yang Belum Memilih Cara Bayar di Midtrans**
  | No | Aksi Aktor | Aksi Sistem |
  |:---:|---|---|
  | 2A.1 | Admin menekan sinkronisasi pada pesanan yang pembelinya menutup pop-up tanpa memilih QRIS/VA (Midtrans merespons 404). | Sistem menangkap kode error 404 secara elegan (*graceful handling*). |
  | 2A.2 |  | Sistem menampilkan pesan informatif: *"Pesanan tercatat di toko, namun pelanggan belum memilih metode pembayaran di pop-up Midtrans. Status tetap PENDING."* Sistem tidak mengalami crash. |

---

#### 20. Use Case Lihat Laporan Penjualan (Owner)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Laporan Penjualan** (Kode: `UC-20` / `KF-25`) |
| **Aktor** | Owner |
| **Deskripsi** | Menyaring tabel transaksi penjualan sah berdasarkan filter rentang tanggal dan mencetak lembar dokumen fisik resmi bertanda tangan pemilik toko (format cetak A4). |
| **Prasyarat (*Pre-condition*)** | Owner telah login (`role = 'owner'`) dan berada di halaman laporan (`/owner/laporan`). |
| **Pascakondisi (*Post-condition*)** | Tabel transaksi terfilter tersaji dan dialog cetak printer browser (`window.print()`) terpanggil. |

##### Skenario Utama:
| No | Aksi Aktor (Owner) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Owner membuka menu navigasi **"Laporan Penjualan"** (`/owner/laporan`). | Sistem menampilkan form filter rentang tanggal (`start_date` dan `end_date`). |
| 2 | Owner memilih tanggal mulai dan tanggal akhir, lalu mengklik **"Filter Laporan"**. | `Owner\LaporanController::index()` menerima parameter tanggal. |
| 3 |  | Sistem menyaring transaksi sah (`WHERE status IN ('lunas','proses','dikirim','selesai')`) dalam rentang tanggal dan menghitung total akumulasi omzet. |
| 4 | Owner memeriksa tabel rekapitulasi penjualan (No. Invoice, Nama Pelanggan, Tanggal, Status, Total Belanja). | Sistem menampilkan tabel transaksi yang sesuai filter. |
| 5 | Owner menekan tombol hijau **"Cetak ke Tab Baru"**. | Sistem membuka rute cetak khusus (`/owner/laporan/print?start_date=...&end_date=...`). |
| 6 |  | Sistem menyajikan tata letak bersih berstandar A4 portrait tanpa navbar/sidebar, dilengkapi kop surat resmi Street Culture, tabel berlebar terkunci (*table-layout: fixed*), dan kolom tanda tangan pemilik toko. |
| 7 |  | JavaScript secara otomatis memanggil dialog cetak printer browser (`window.print()`). |

---

#### 21. Use Case Lihat Statistik Penjualan (Owner)

##### Tabel Identitas:
| Komponen | Deskripsi |
|---|---|
| **Nama Use Case** | **Lihat Statistik Penjualan** (Kode: `UC-21` / `KF-24`) |
| **Aktor** | Owner |
| **Deskripsi** | Memantau ringkasan omzet terverifikasi sah dan grafik tren pendapatan harian 30 hari kalender pada dashboard eksekutif. |
| **Prasyarat (*Pre-condition*)** | Owner telah login (`role = 'owner'`). |
| **Pascakondisi (*Post-condition*)** | Visualisasi data finansial real-time dan grafik garis Chart.js tersaji akurat. |

##### Skenario Utama:
| No | Aksi Aktor (Owner) | Aksi Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Owner membuka halaman dashboard (`/owner/dashboard`). | `Owner\DashboardController::index()` mengeksekusi perhitungan analitik. |
| 2 |  | Sistem memfilter transaksi sah (`WHERE status IN ('lunas','proses','dikirim','selesai')`) dan menghitung omzet hari ini, minggu ini (Senin–Minggu), bulan aktif, serta total akumulasi. |
| 3 |  | Sistem menyiapkan data agregasi pendapatan 30 hari terakhir. |
| 4 | Owner mengamati kartu ringkasan omzet dan grafik tren penjualan. | Sistem merender kartu ringkasan keuangan dan visualisasi grafik garis **Chart.js** lengkap dengan tooltip interaktif berformat Rupiah (`Rp xx.xxx`). |

---

## 3. ACTIVITY DIAGRAM SISTEM (PROSES BISNIS INTI)

Untuk melengkapi pemodelan analisis dan desain perangkat lunak pada naskah skripsi, berikut disediakan **4 (empat) Activity Diagram** untuk proses-proses bisnis inti sistem yang digambarkan secara formal:

---

### 3.1 Activity Diagram: Proses Registrasi Akun

[GAMBAR: Activity Diagram Registrasi]  
*Gambar 4.2 Activity Diagram Proses Registrasi Akun Tamu*

```mermaid
flowchart TD
    StartReg((Mulai)) --> BukaForm["Tamu membuka formulir pendaftaran akun (/register)"]
    BukaForm --> IsiData["Tamu mengisi Nama, Email, No. Telepon, Password, & Konfirmasi Password"]
    IsiData --> KlikSubmit["Tamu mengklik tombol 'Daftar Akun'"]
    KlikSubmit --> Validasi{"Validasi Form & Keunikan Email?"}
    
    Validasi -- "Tidak Valid / Email Sudah Ada" --> TampilError["Sistem memunculkan pesan kesalahan validasi"]
    TampilError --> IsiData
    
    Validasi -- "Valid & Email Unik" --> HashPass["Sistem mengenkripsi password dengan BCRYPT"]
    HashPass --> InsertUser["Sistem menyimpan data akun baru ke tabel users (role: user)"]
    InsertUser --> FlashMsg["Sistem menampilkan pesan sukses registrasi"]
    FlashMsg --> RedirectLogin["Sistem mengarahkan tamu ke halaman login (/login)"]
    RedirectLogin --> EndReg((Selesai))
```

---

### 3.2 Activity Diagram: Proses Login Multi-Role

[GAMBAR: Activity Diagram Login Multi-Role]  
*Gambar 4.3 Activity Diagram Proses Login Pengguna Multi-Role*

```mermaid
flowchart TD
    StartLog((Mulai)) --> BukaLogin["Pengguna membuka halaman login (/login)"]
    BukaLogin --> InputKredensial["Pengguna memasukkan Email dan Password"]
    InputKredensial --> KlikMasuk["Pengguna mengklik tombol 'Masuk / Login'"]
    KlikMasuk --> CekUser{"Email ditemukan & Password Cocok (password_verify)?"}
    
    CekUser -- "Gagal" --> NotifSalah["Sistem menampilkan error 'Email atau password salah'"]
    NotifSalah --> InputKredensial
    
    CekUser -- "Berhasil" --> SetSession["Sistem membentuk Session (id, name, email, role, isLoggedIn)"]
    SetSession --> CekRole{"Cek Peran (role) Akun?"}
    
    CekRole -- "admin" --> DashAdmin["Sistem mengarahkan ke Dashboard Admin (/admin/dashboard)"]
    CekRole -- "owner" --> DashOwner["Sistem mengarahkan ke Dashboard Owner (/owner/dashboard)"]
    CekRole -- "user" --> DashUser["Sistem mengarahkan ke Beranda Belanja Katalog"]
    
    DashAdmin --> EndLog((Selesai))
    DashOwner --> EndLog((Selesai))
    DashUser --> EndLog((Selesai))
```

---

### 3.3 Activity Diagram: Proses Checkout & Pembayaran Midtrans Snap

[GAMBAR: Activity Diagram Checkout & Pembayaran Midtrans]  
*Gambar 4.4 Activity Diagram Proses Checkout & Pembayaran Midtrans Snap*

```mermaid
flowchart TD
    StartTrx((Mulai)) --> BukaCart["Pelanggan membuka halaman Keranjang Belanja (/keranjang)"]
    BukaCart --> KlikCheckout["Pelanggan menekan tombol 'Checkout'"]
    KlikCheckout --> IsiAlamat["Pelanggan melengkapi Nama Penerima, Alamat, Kota, & No. Telepon"]
    IsiAlamat --> KlikBayar["Pelanggan menekan tombol 'Buat Pesanan & Bayar'"]
    KlikBayar --> HitungTotal["Sistem menghitung total akhir dan menyimpan pesanan awal (status: pending)"]
    HitungTotal --> RequestToken["Sistem menghubungi Midtrans API untuk membuat Snap Token"]
    RequestToken --> MunculSnap["Sistem memunculkan dialog pop-up Midtrans Snap di atas layar"]
    MunculSnap --> PilihBayar["Pelanggan memilih metode bayar QRIS / Virtual Account Bank"]
    PilihBayar --> LakukanTransfer["Pelanggan menyelesaikan transfer dana"]
    LakukanTransfer --> Webhook["Server Midtrans mengirim Webhook Notification ke /payment/callback"]
    Webhook --> VerifikasiSig{"Verifikasi SHA-512 Signature Key Valid?"}
    
    VerifikasiSig -- "Tidak Valid" --> TolakHook["Sistem menolak update status pesanan"]
    TolakHook --> EndTrx((Selesai))
    
    VerifikasiSig -- "Valid" --> UpdateLunas["Sistem mengubah status pesanan menjadi 'lunas' dan mencatat pembayaran"]
    UpdateLunas --> RedirectSuccess["Sistem mengarahkan pembeli ke halaman Order Success (/order_success)"]
    RedirectSuccess --> PemicuUpsell["Sistem mengeksekusi mesin rekomendasi upselling otomatis"]
    PemicuUpsell --> EndTrx((Selesai))
```

---

### 3.4 Activity Diagram: Proses Konfigurasi & Eksekusi Algoritma Upselling

[GAMBAR: Activity Diagram Kelola Upselling Otomatis]  
*Gambar 4.5 Activity Diagram Konfigurasi & Eksekusi Algoritma Upselling*

```mermaid
flowchart TD
    StartUp((Mulai)) --> AdminBuka["Admin membuka menu Kelola Upselling (/admin/upselling)"]
    AdminBuka --> AdminSetting["Admin menetapkan batas markup (min 30%) & matriks upgrade mutu bahan"]
    AdminSetting --> AdminSimpan["Admin menekan tombol 'Simpan Pengaturan Algoritma'"]
    AdminSimpan --> SimpanSetting["Sistem menyimpan konfigurasi ke tabel pengaturan_upselling"]
    
    SimpanSetting -.->|"Diterapkan Pada Transaksi Baru"| EventSelesai
    
    EventSelesai["Event: Pesanan pelanggan mencapai status 'selesai' / Order Success"] --> TriggerEngine["Mesin upselling membaca pesanan asal: kategori, bahan asal, dan harga beli"]
    TriggerEngine --> CariTarget["Sistem mencari produk target: Kategori Sama, Bahan Lebih Tinggi, Harga >= +30%, Stok > 0"]
    CariTarget --> CekHasil{"Produk target ditemukan?"}
    
    CekHasil -- "Ya" --> RenderKartu["Sistem menyajikan hingga 3 kartu rekomendasi pakaian unggulan"]
    CekHasil -- "Kurang dari 3" --> AmbilFallback["Sistem mengambil slot produk rekomendasi cadangan berstok aktif"]
    AmbilFallback --> RenderKartu
    
    RenderKartu --> CatatLog["Sistem mencatat impresi penawaran ke tabel upsell_log (status: offered)"]
    CatatLog --> ResponPelanggan{"Pelanggan mengklik 'Beli Penawaran'?"}
    
    ResponPelanggan -- "Tidak" --> SelesaiTanpaBeli((Selesai))
    ResponPelanggan -- "Ya" --> UpdateAccepted["Sistem memperbarui status upsell_log menjadi 'accepted'"]
    UpdateAccepted --> DirectCheckout["Sistem mengarahkan pelanggan langsung ke checkout pesanan baru"]
    DirectCheckout --> SelesaiBeli((Selesai))
```

---

## 4. PENGECEKAN SILANG & KONSISTENSI KODE SISTEM

Berikut adalah laporan pengecekan silang (*cross-checking*) untuk menjamin konsistensi dokumen:
1. **Konsistensi Kode Kebutuhan Fungsional (KF):** Seluruh kode `KF-01` s.d. `KF-25` terpetakan secara presisi pada use case dan diagram tanpa ada nomor yang melompat atau ganda.
2. **Konsistensi Use Case (UC):** Seluruh kode `UC-01` s.d. `UC-21` memiliki nama use case yang identik 100% pada Tabel Definisi, Use Case Diagram Keseluruhan, serta Bab Skenario Rinci.
3. **Konsistensi Aktor:** 4 Aktor (**Tamu**, **Pelanggan**, **Admin**, **Owner**) konsisten di seluruh bagian dengan batas wewenang operasional yang terverifikasi pada middleware controller CodeIgniter 4.
4. **Penyelarasan Istilah:** Penamaan tabel dan field sesuai dengan struktur database nyata: `users`, `produk`, `kategori`, `diskon`, `pesanan`, `pesanan_detail`, `transaksi_pembayaran`, `ulasan`, `upsell_log`, dan `pengaturan_upselling`.

---

## 5. CATATAN PERBAIKAN TYPO PADA NASKAH ASLI

Dalam proses audit dan penyelarasan dokumen ini, ditemukan dan telah diperbaiki beberapa kesalahan pengetikan (*typo*) dari naskah asli skripsi:
1. **Header Tabel Aktor (baris 623):** Pada naskah asli tertulis `| **No** | **Use Case** | **Deskripsi** |`, telah diperbaiki menjadi `| **Aktor** | **Deskripsi Peran** |`.
2. **Penomoran Kode Use Case (baris 596):** Pada naskah asli tertulis `UC-P9` (satu digit), telah diselaraskan menjadi format dua digit terpadu `UC-04`.
3. **Penomoran Kebutuhan Fungsional:** Naskah asli melompat dari No. 10 ke 12 (No. 11 hilang) dan terjadi duplikasi kode `SRS-F-17` pada dua baris berbeda; telah distandarisasi menggunakan format `KF-01` s.d. `KF-25`.
4. **Ejaan Bahasa Indonesia:**
   * *"Kebutuan informasi"* diperbaiki menjadi *"Kebutuhan informasi"*.
   * *"produk produk yang suda di beli"* diperbaiki menjadi *"produk-produk yang sudah dibeli"*.
   * *"Aksi Sitem"* diperbaiki menjadi *"Aksi Sistem"*.
   * *"Lihat Stastik Penjualan"* diperbaiki menjadi *"Lihat Statistik Penjualan"*.

---

## 6. DAFTAR [PERLU DIKONFIRMASI]

Seluruh poin di dalam dokumen ini telah berbasis pada bukti nyata di kode sistem. Terdapat 1 (satu) poin opsional yang dapat dikonfirmasi dengan dosen pembimbing:
* `[PERLU DIKONFIRMASI: Penomoran Gambar Skripsi]` — Penomoran gambar pada dokumen ini mengasumsikan Bab 4 dengan kode Gambar 4.1 hingga 4.5. Jika format skripsi program studi Anda menggunakan penomoran bab yang berbeda (misalnya Bab 3 untuk analisis/desain), penomoran gambar dapat disesuaikan menjadi Gambar 3.x.

