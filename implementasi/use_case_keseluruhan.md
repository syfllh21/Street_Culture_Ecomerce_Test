# Dokumentasi Use Case Keseluruhan Sistem E-Commerce Street Culture

- **Nama Sistem:** Sistem Informasi E-Commerce Street Culture dengan Rekomendasi Upselling Otomatis
- **Arsitektur & Framework:** CodeIgniter 4 (MVC), MySQL Relasional, Midtrans Payment Gateway, Bootstrap 5 & Tailwind CSS
- **Kategori Dokumen:** Rekayasa Perangkat Lunak & Spesifikasi Kebutuhan Fungsional (Skripsi / Proyek Akhir)
- **Status Dokumen:** `FINAL SESUAI DIAGRAM PERANCANGAN SISTEM`

---

## 1. Pendahuluan & Identifikasi Aktor

### 1.1 Deskripsi Pendahuluan
Dokumen *Use Case* ini mendokumentasikan seluruh interaksi fungsional antara aktor pengguna dengan sistem informasi toko daring *streetwear* **Street Culture**. Perancangan ini merepresentasikan alur bisnis lengkap yang mencakup eksplorasi produk oleh tamu, transaksi belanja terintegrasi gerbang pembayaran (*payment gateway*), fitur rekomendasi produk (*Cross-Selling* & *Upselling*), manajemen pengiriman dan ulasan, hingga pengelolaan data master toko oleh admin dan pemantauan statistik bisnis oleh owner.

### 1.2 Identifikasi & Definisi Aktor Sistem

Berdasarkan rancangan diagram *Use Case Keseluruhan*, sistem memiliki 4 (empat) aktor utama:

| Nama Aktor | Posisi Diagram | Tipe Aktor | Deskripsi Peran & Tanggung Jawab dalam Sistem |
|---|:---:|:---:|---|
| **Tamu** | Sisi Kiri Atas | Pengguna Umum | Pengguna publik yang belum melakukan pendaftaran akun atau belum login. Tamu dapat melakukan registrasi akun baru, menjelajahi galeri produk, mencari pakaian streetwear, serta melihat informasi promo/diskon produk yang sedang berlangsung. |
| **Pelanggan** | Sisi Kanan Tengah | Pengguna Terdaftar | Pengguna yang telah terdaftar dan login ke sistem. Pelanggan memiliki akses penuh untuk bertransaksi: mengelola keranjang belanja, melakukan checkout, melakukan pembayaran via payment gateway, melihat riwayat transaksi, melacak nomor resi, memberi rating & ulasan produk, serta menerima penawaran upselling dan rekomendasi produk cross-selling. |
| **Admin** | Sisi Kiri Bawah | Pengelola Toko | Pengelola operasional harian toko yang memiliki hak akses administratif untuk login, mengelola data akun pengguna, mengelola katalog produk pakaian & kategori, mengelola promo diskon produk, mengatur status pesanan belanja, serta mengonfigurasi parameter mesin upselling. |
| **Owner** | Sisi Kanan Bawah | Pemilik Brand | Pemilik bisnis Street Culture yang memiliki hak akses eksekutif analitik (*read-only*) untuk login, melihat laporan penjualan toko periodik (siap cetak fisik), serta memantau grafik statistik performa omzet penjualan. |

---

## 2. Daftar 21 Use Case Keseluruhan Sistem

Berdasarkan batas sistem (*system boundary*) pada diagram **Use Case Keseluruhan**, terdapat **21 Use Case** yang dikelompokkan sesuai fungsi operasionalnya:

### A. Modul Akses & Manajemen Akun
1. **Registrasi:** Tamu mendaftarkan akun baru dengan melengkapi nama, surel, nomor telepon, dan kata sandi.
2. **Login:** Pengguna (Pelanggan, Admin, Owner) memasukkan kredensial untuk masuk ke sistem dengan hak akses masing-masing.
3. **Kelola Data Pengguna:** Admin memantau, memverifikasi, atau mengelola data akun pengguna yang terdaftar di sistem.

### B. Modul Eksplorasi Produk & Promosi
4. **Lihat Produk:** Tamu dan Pelanggan melihat galeri produk streetwear beserta rincian deskripsi, stok ukuran, dan foto.
5. **Cari Produk:** Tamu dan Pelanggan mencari produk berdasarkan kata kunci teks nama produk atau filter kategori.
6. **Lihat Diskon Produk:** Tamu dan Pelanggan melihat produk-produk yang sedang memiliki potongan harga khusus promo.
7. **Lihat Rekomendasi Produk Cross-selling:** Pelanggan melihat rekomendasi produk pelengkap (bundling) yang relevan (misal: celana atau aksesoris pelengkap kaos) pada halaman detail produk atau keranjang.

### C. Modul Transaksi & Pembayaran
8. **Kelola Keranjang:** Pelanggan menambah produk pakaian ke troli, mengubah kuantitas pesanan, atau menghapus item.
9. **Checkout:** Pelanggan mengisi formulir alamat pengiriman, kontak penerima, dan mengonfirmasi komitmen pembelian.
10. **Pembayaran Via Payment Gateway:** Pelanggan melunasi tagihan pesanan menggunakan gerbang pembayaran Midtrans Snap (QRIS, Virtual Account bank, E-Wallet) yang terhubung via relasi `<<include>>` dari proses Checkout.

### D. Modul Layanan Purna Jual & Penawaran Pintar
11. **Lihat Penawaran Upselling:** Pelanggan disajikan penawaran produk dengan mutu bahan lebih tinggi (*tier upgrade*) dan selisih harga terjangkau pada halaman pesanan selesai / rincian pesanan.
12. **Lihat Riwayat Pembelian:** Pelanggan melihat daftar pesanan yang pernah dibuat beserta rincian status pemenuhannya.
13. **Lihat Nomor Resi:** Pelanggan melihat nomor resi pengiriman kurir ekspedisi (J&T Express) untuk melacak posisi fisik paket pakaian.
14. **Beri Ulasan:** Pelanggan memberikan rating bintang 1–5 dan ulasan kepuasan bahan pakaian pada pesanan yang telah selesai.

### E. Modul Operasional & Administrasi Toko (Admin)
15. **Kelola Produk:** Admin menambah, mengubah info (termasuk jenis bahan: Tipis/Sedang/Tebal), stok, harga, dan foto pakaian.
16. **Kelola Kategori:** Admin membuat dan mengatur kategori streetwear (T-Shirt, Hoodie, Outerwear, dsb.).
17. **Kelola Upselling:** Admin mengonfigurasi persentase kenaikan harga minimal dan matriks target kenaikan mutu bahan.
18. **Kelola Diskon Produk:** Admin mengatur nominal/persentase diskon promo pada produk tertentu.
19. **Kelola Pesanan:** Admin memproses status pemenuhan pesanan (*Pending* $\rightarrow$ *Lunas* $\rightarrow$ *Proses* $\rightarrow$ *Dikirim* $\rightarrow$ *Selesai*) dan memasukkan nomor resi ekspedisi.

### F. Modul Analitik & Laporan Penjualan (Owner)
20. **Lihat Laporan Penjualan:** Owner melihat tabel rekapitulasi transaksi penjualan lunas berdasarkan filter rentang tanggal dan mencetak berkas laporan fisik resmi (format cetak A4).
21. **Lihat Statistik Penjualan:** Owner melihat ringkasan omzet harian, mingguan, bulanan, serta visualisasi grafik garis tren omzet penjualan 30 hari kalender.

---

## 3. Diagram Use Case Keseluruhan

### 3.1 Kode Diagram PlantUML

Kode di bawah ini merepresentasikan struktur diagram secara persis sesuai dengan sketsa rancangan:

```plantuml
@startuml
skinparam actorStyle awesome
skinparam packageStyle rectangle
skinparam roundcorner 14
skinparam shadowing false
skinparam defaultFontName "Inter, Segoe UI, sans-serif"

left to right direction

' ================= DEFINISI AKTOR =================
actor "Tamu" as Tamu #DarkSlateGray
actor "Admin" as Admin #Navy
actor "Pelanggan" as Pelanggan #DarkSlateGray
actor "Owner" as Owner #DimGray

' ================= BOUNDARY SISTEM =================
rectangle "Use Case Keseluruhan" {

    usecase "Registrasi" as UC_Registrasi
    usecase "Lihat Produk" as UC_LihatProduk
    usecase "Cari Produk" as UC_CariProduk
    usecase "Lihat Diskon Produk" as UC_LihatDiskon
    usecase "Checkout" as UC_Checkout
    usecase "Pembayaran Via\nPayment Gateway" as UC_Pembayaran
    usecase "Kelola Keranjang" as UC_KelolaKeranjang
    usecase "Lihat Penawaran\nUpselling" as UC_LihatUpsell
    usecase "Lihat Rekomendasi\nProduk Cross-selling" as UC_LihatCross
    usecase "Lihat Riwayat\nPembelian" as UC_Riwayat
    usecase "Lihat Nomor Resi" as UC_LihatResi
    usecase "Beri Ulasan" as UC_BeriUlasan
    usecase "Login" as UC_Login
    usecase "Kelola Data Pengguna" as UC_KelolaUser
    usecase "Kelola Produk" as UC_KelolaProduk
    usecase "Kelola Kategori" as UC_KelolaKategori
    usecase "Kelola Upselling" as UC_KelolaUpselling
    usecase "Kelola Diskon Produk" as UC_KelolaDiskon
    usecase "Kelola Pesanan" as UC_KelolaPesanan
    usecase "Lihat Laporan Penjualan" as UC_Laporan
    usecase "Lihat Stastik Penjualan" as UC_Statistik

}

' ================= RELASI ASOSIASI AKTOR =================

' 1. Aktor Tamu (Kiri Atas)
Tamu --> UC_Registrasi
Tamu --> UC_LihatProduk
Tamu --> UC_CariProduk
Tamu --> UC_LihatDiskon

' 2. Aktor Pelanggan (Kanan Tengah)
Pelanggan --> UC_LihatProduk
Pelanggan --> UC_CariProduk
Pelanggan --> UC_LihatDiskon
Pelanggan --> UC_Checkout
Pelanggan --> UC_Pembayaran
Pelanggan --> UC_KelolaKeranjang
Pelanggan --> UC_LihatUpsell
Pelanggan --> UC_LihatCross
Pelanggan --> UC_Riwayat
Pelanggan --> UC_LihatResi
Pelanggan --> UC_BeriUlasan
Pelanggan --> UC_Login

' Relasi <<include>> antara Checkout dan Pembayaran
UC_Checkout ..> UC_Pembayaran : <<include>>

' 3. Aktor Admin (Kiri Bawah)
Admin --> UC_Login
Admin --> UC_KelolaUser
Admin --> UC_KelolaProduk
Admin --> UC_KelolaKategori
Admin --> UC_KelolaUpselling
Admin --> UC_KelolaDiskon
Admin --> UC_KelolaPesanan

' 4. Aktor Owner (Kanan Bawah)
Owner --> UC_Login
Owner --> UC_Laporan
Owner --> UC_Statistik

@enduml
```

---

### 3.2 Kode Diagram Mermaid (Pratinjau Langsung)

Diagram interaktif Mermaid berikut dapat langsung dipratinjau (*live preview*) pada dokumen Markdown ini:

```mermaid
flowchart LR
    %% Aktor Sisi Kiri
    subgraph SisiKiri ["Aktor Sisi Kiri"]
        Tamu["👤 Tamu"]
        Admin["👨‍💼 Admin"]
    end

    %% Boundary Sistem Utama
    subgraph Sistem ["Use Case Keseluruhan"]
        UC01(["Registrasi"])
        UC02(["Lihat Produk"])
        UC03(["Cari Produk"])
        UC04(["Lihat Diskon Produk"])
        UC05(["Checkout"])
        UC06(["Pembayaran Via Payment Gateway"])
        UC07(["Kelola Keranjang"])
        UC08(["Lihat Penawaran Upselling"])
        UC09(["Lihat Rekomendasi Produk Cross-selling"])
        UC10(["Lihat Riwayat Pembelian"])
        UC11(["Lihat Nomor Resi"])
        UC12(["Beri Ulasan"])
        UC13(["Login"])
        UC14(["Kelola Data Pengguna"])
        UC15(["Kelola Produk"])
        UC16(["Kelola Kategori"])
        UC17(["Kelola Upselling"])
        UC18(["Kelola Diskon Produk"])
        UC19(["Kelola Pesanan"])
        UC20(["Lihat Laporan Penjualan"])
        UC21(["Lihat Stastik Penjualan"])
    end

    %% Aktor Sisi Kanan
    subgraph SisiKanan ["Aktor Sisi Kanan"]
        Pelanggan["🧑‍🦱 Pelanggan"]
        Owner["👑 Owner"]
    end

    %% Asosiasi Tamu (Kiri Atas)
    Tamu --> UC01
    Tamu --> UC02
    Tamu --> UC03
    Tamu --> UC04

    %% Asosiasi Pelanggan (Kanan Tengah)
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

    %% Relasi Include
    UC05 -.->|"<<include>>"| UC06

    %% Asosiasi Admin (Kiri Bawah)
    Admin --> UC13
    Admin --> UC14
    Admin --> UC15
    Admin --> UC16
    Admin --> UC17
    Admin --> UC18
    Admin --> UC19

    %% Asosiasi Owner (Kanan Bawah)
    Owner --> UC13
    Owner --> UC20
    Owner --> UC21
```

---

## 4. Matriks Pemetaan Aktor Terhadap Use Case

Tabel matriks di bawah ini merangkum hak aksesibilitas setiap use case berdasarkan aktor:

| No | Nama Use Case | Tamu | Pelanggan | Admin | Owner | Relasi Khusus |
|:---:|---|:---:|:---:|:---:|:---:|:---:|
| 1 | **Registrasi** | ✅ | - | - | - | - |
| 2 | **Lihat Produk** | ✅ | ✅ | - | - | - |
| 3 | **Cari Produk** | ✅ | ✅ | - | - | - |
| 4 | **Lihat Diskon Produk** | ✅ | ✅ | - | - | - |
| 5 | **Checkout** | - | ✅ | - | - | `<<include>>` ke Pembayaran |
| 6 | **Pembayaran Via Payment Gateway** | - | ✅ | - | - | Masuk via Checkout |
| 7 | **Kelola Keranjang** | - | ✅ | - | - | - |
| 8 | **Lihat Penawaran Upselling** | - | ✅ | - | - | Dipicu status Selesai |
| 9 | **Lihat Rekomendasi Cross-selling** | - | ✅ | - | - | Relevansi kategori |
| 10 | **Lihat Riwayat Pembelian** | - | ✅ | - | - | - |
| 11 | **Lihat Nomor Resi** | - | ✅ | - | - | Ekspedisi J&T |
| 12 | **Beri Ulasan** | - | ✅ | - | - | Modal Pop-Up SPA |
| 13 | **Login** | - | ✅ | ✅ | ✅ | Multi-Role Auth |
| 14 | **Kelola Data Pengguna** | - | - | ✅ | - | CRUD User |
| 15 | **Kelola Produk** | - | - | ✅ | - | Termasuk Bahan |
| 16 | **Kelola Kategori** | - | - | ✅ | - | - |
| 17 | **Kelola Upselling** | - | - | ✅ | - | Parameter Kenaikan |
| 18 | **Kelola Diskon Produk** | - | - | ✅ | - | - |
| 19 | **Kelola Pesanan** | - | - | ✅ | - | Update Status & Resi |
| 20 | **Lihat Laporan Penjualan** | - | - | - | ✅ | Siap Cetak A4 |
| 21 | **Lihat Stastik Penjualan** | - | - | - | ✅ | Grafik Omzet 30 Hari |

---

## 5. Spesifikasi Skenario Use Case Utama (Detailed Scenario Specifications)

Berikut adalah spesifikasi skenario formal untuk use case inti sistem:

---

### Spesifikasi UC-05 & UC-06: Checkout & Pembayaran Via Payment Gateway

| Komponen | Deskripsi Rinci |
|---|---|
| **ID & Nama Use Case** | **UC-05: Checkout** & **UC-06: Pembayaran Via Payment Gateway** |
| **Aktor Terlibat** | Pelanggan (*Primer*), Midtrans Payment Gateway (*Eksternal*) |
| **Deskripsi Singkat** | Pelanggan mengonfirmasi barang belanjaan, melengkapi data pengiriman, dan melakukan pelunasan otomatis melalui pop-up Midtrans Snap (QRIS / Virtual Account) yang di-include dari proses checkout. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan telah login dan keranjang belanja memiliki item berstok $> 0$. |
| **Kondisi Akhir (*Post-condition*)** | Transaksi pesanan tersimpan dengan status `'lunas'` dan stok produk berkurang. |
| **Alur Utama (*Main Flow*)** | 1. Pelanggan membuka keranjang dan mengklik tombol **"Checkout"**.<br>2. Sistem menampilkan ringkasan belanja dan formulir alamat pengiriman.<br>3. Pelanggan mengisi data penerima dan memilih metode pengiriman.<br>4. Sistem menghitung total akhir dan menghasilkan token Midtrans Snap.<br>5. Secara otomatis (`<<include>>`), jendela pop-up **Pembayaran Via Payment Gateway** muncul di layar.<br>6. Pelanggan memilih metode pembayaran (QRIS / Bank Transfer) dan menyelesaikan pembayaran.<br>7. Notifikasi webhook Midtrans diterima, sistem mengubah status menjadi `'lunas'`, dan pembeli diarahkan ke halaman pesanan sukses. |
| **Alur Alternatif (*Alternative Flow*)** | Pelanggan menutup pop-up sebelum membayar: Pesanan tersimpan dengan status `'pending'` dan dapat dilanjutkan pembayarannya melalui menu Riwayat Pembelian. |

---

### Spesifikasi UC-08 & UC-17: Rekomendasi Upselling & Kelola Upselling

| Komponen | Deskripsi Rinci |
|---|---|
| **ID & Nama Use Case** | **UC-08: Lihat Penawaran Upselling** & **UC-17: Kelola Upselling** |
| **Aktor Terlibat** | Pelanggan, Admin, Mesin Upselling Internal |
| **Deskripsi Singkat** | Admin mengatur persentase kenaikan harga dan matriks tingkatan bahan, kemudian sistem secara otomatis merekomendasikan produk bergradasi lebih tinggi kepada pelanggan saat pesanan selesai. |
| **Kondisi Awal (*Pre-condition*)** | Transaksi belanja pelanggan mencapai status `'selesai'`. |
| **Kondisi Akhir (*Post-condition*)** | Pelanggan melihat hingga 3 kartu penawaran produk premium dengan opsi langsung beli (*instant checkout*). |
| **Alur Utama (*Main Flow*)** | 1. Admin melalui use case **Kelola Upselling** mengatur persentase minimal kenaikan harga (misal $+30\%$) dan target bahan (*Tipis* $\rightarrow$ *Sedang* $\rightarrow$ *Tebal* $\rightarrow$ *Eksklusif*).<br>2. Ketika pesanan pelanggan berstatus selesai, sistem memicu mesin upselling.<br>3. Sistem mencocokkan produk dengan kategori yang sama, bahan lebih tinggi, dan harga minimal $+30\%$ di atas harga beli asal.<br>4. Sistem menampilkan penawaran kartu upselling pada use case **Lihat Penawaran Upselling** di halaman pesanan selesai / rincian pesanan.<br>5. Pelanggan dapat mengklik tombol "Beli Sekarang" untuk mengambil penawaran tersebut. |
| **Alur Alternatif (*Alternative Flow*)** | Jika stok tier target kosong, sistem mengaktifkan produk unggulan (fallback) berstok aktif agar penawaran tetap terisi. |

---

### Spesifikasi UC-12: Beri Ulasan

| Komponen | Deskripsi Rinci |
|---|---|
| **ID & Nama Use Case** | **UC-12: Beri Ulasan** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Pelanggan memberikan testimoni penilaian kepuasan bahan pakaian dan rating bintang 1–5 secara langsung melalui pop-up modal tanpa berpindah halaman (*Single Page Application feel*). |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan memiliki pesanan dengan status `'selesai'` dan belum pernah mengulas produk tersebut. |
| **Kondisi Akhir (*Post-condition*)** | Ulasan tersimpan di database dan langsung tampil pada halaman detail produk publik dengan tanda *Verified Buyer*. |
| **Alur Utama (*Main Flow*)** | 1. Pelanggan membuka halaman Riwayat Pembelian pada tab "Beri Ulasan".<br>2. Pelanggan menekan tombol "Tulis Ulasan".<br>3. Modal pop-up formulir ulasan muncul di layar.<br>4. Pelanggan memilih rating bintang (1 s.d. 5) dan mengetik ulasan kualitas bahan.<br>5. Pelanggan mengklik tombol kirim ulasan.<br>6. Sistem memvalidasi, menyimpan ulasan ke tabel `ulasan`, menutup modal, dan menampilkan notifikasi sukses. |
| **Alur Alternatif (*Alternative Flow*)** | Pelanggan belum memilih bintang: Sistem memunculkan pesan validasi agar bintang dipilih terlebih dahulu sebelum menyimpan. |

---

### Spesifikasi UC-19 & UC-11: Kelola Pesanan & Lihat Nomor Resi

| Komponen | Deskripsi Rinci |
|---|---|
| **ID & Nama Use Case** | **UC-19: Kelola Pesanan** & **UC-11: Lihat Nomor Resi** |
| **Aktor Terlibat** | Admin (*Pengelola*), Pelanggan (*Penerima*) |
| **Deskripsi Singkat** | Admin memperbarui progres pemenuhan order fisik dan memasukkan nomor resi ekspedisi J&T, yang kemudian dapat dipantau langsung oleh pelanggan. |
| **Kondisi Awal (*Pre-condition*)** | Terdapat transaksi pesanan masuk berstatus `'lunas'`. |
| **Kondisi Akhir (*Post-condition*)** | Nomor resi tersimpan di database dan status pengiriman aktif. |
| **Alur Utama (*Main Flow*)** | 1. Admin membuka menu Kelola Pesanan.<br>2. Admin mengubah status pesanan menjadi `'dikirim'`.<br>3. Admin menginput string nomor resi kurir (contoh: `JT1234567890`) dan menyimpannya.<br>4. Pelanggan membuka menu **Lihat Nomor Resi** atau Lacak Pesanan.<br>5. Sistem menampilkan histori pergerakan paket pengiriman pakaian. |
| **Alur Alternatif (*Alternative Flow*)** | Jika status belum lunas akibat keterlambatan webhook, Admin dapat menekan tombol sinkronisasi Midtrans API untuk memverifikasi pelunasan secara real-time. |

---

### Spesifikasi UC-20 & UC-21: Lihat Laporan Penjualan & Lihat Statistik Penjualan

| Komponen | Deskripsi Rinci |
|---|---|
| **ID & Nama Use Case** | **UC-20: Lihat Laporan Penjualan** & **UC-21: Lihat Stastik Penjualan** |
| **Aktor Terlibat** | Owner (*Pemilik Brand*) |
| **Deskripsi Singkat** | Owner memantau kinerja finansial toko yang murni bersumber dari transaksi sah (lunas/selesai), melihat grafik omzet 30 hari, serta mencetak lembar laporan resmi periodik. |
| **Kondisi Awal (*Pre-condition*)** | Owner telah login dengan akun berperan `owner`. |
| **Kondisi Akhir (*Post-condition*)** | Informasi performa finansial tersaji secara transparan dan dokumen fisik dapat dicetak dalam format standar A4. |
| **Alur Utama (*Main Flow*)** | 1. Owner login dan mengakses dashboard untuk menjalankan use case **Lihat Stastik Penjualan**.<br>2. Sistem menyajikan grafik tren omzet harian 30 hari terakhir dan ringkasan omzet (hari ini, minggu ini, bulan ini, total omzet sah).<br>3. Owner membuka menu **Lihat Laporan Penjualan**.<br>4. Owner memilih rentang tanggal awal dan tanggal akhir, lalu mengklik "Filter Laporan".<br>5. Sistem menampilkan tabel rincian transaksi dalam rentang waktu tersebut beserta akumulasi total pendapatan.<br>6. Owner mengklik tombol "Cetak Laporan" untuk mencetak dokumen format A4 bertanda tangan pemilik. |
| **Alur Alternatif (*Alternative Flow*)** | Akun dengan peran non-owner (tamu/pelanggan) yang mencoba mengakses menu ini otomatis dialihkan (*HTTP 302*) ke halaman login. |

---

## 6. Keterlacakan Teknis CodeIgniter 4 (Traceability Matrix)

| ID Use Case | Nama Use Case | Controller CI4 | Model / Tabel Basis Data | Endpoint / View |
|:---:|---|---|---|---|
| **UC-01** | Registrasi | `AuthController::register` | `UserModel` (`users`) | `/register` |
| **UC-02** | Lihat Produk | `Website\KatalogController::index` | `ProdukModel` (`produk`) | `/katalog` |
| **UC-03** | Cari Produk | `Website\KatalogController::index` | `ProdukModel` | `/katalog?q=...` |
| **UC-04** | Lihat Diskon Produk | `Website\KatalogController::diskon` | `ProdukModel`, `diskon` | `/katalog/diskon` |
| **UC-05** | Checkout | `Website\DashboardController::checkout` | `PesananModel`, `pesanan_detail` | `/checkout` |
| **UC-06** | Pembayaran Via Payment Gateway | `Website\DashboardController::checkout` | `MidtransService`, `transaksi_pembayaran` | Pop-up Midtrans Snap |
| **UC-07** | Kelola Keranjang | `Website\DashboardController::cart` | Sesi Keranjang Belanja | `/keranjang` |
| **UC-08** | Lihat Penawaran Upselling | `Website\DashboardController::rincian_pesanan` | `ProdukUpsellModel`, `upsell_log` | `/order_success/{id}` |
| **UC-09** | Lihat Rekomendasi Cross-selling | `Website\KatalogController::detail` | `ProdukModel` | `/produk/{slug}` |
| **UC-10** | Lihat Riwayat Pembelian | `Website\DashboardController::riwayat` | `PesananModel` (`pesanan`) | `/dashboard/riwayat` |
| **UC-11** | Lihat Nomor Resi | `Website\DashboardController::lacak` | `PesananModel` (`nomor_resi`) | `/lacak-pesanan` |
| **UC-12** | Beri Ulasan | `Website\DashboardController::simpan_ulasan` | `UlasanModel` (`ulasan`) | Modal SPA di `/dashboard/riwayat` |
| **UC-13** | Login | `AuthController::login` | `UserModel` (`users`) | `/login` |
| **UC-14** | Kelola Data Pengguna | `Admin\PenggunaController` | `UserModel` (`users`) | `/admin/pengguna` |
| **UC-15** | Kelola Produk | `Admin\ProdukController` | `ProdukModel` (`produk`) | `/admin/produk` |
| **UC-16** | Kelola Kategori | `Admin\KategoriController` | `KategoriModel` (`kategori`) | `/admin/kategori` |
| **UC-17** | Kelola Upselling | `Admin\UpsellingController` | `PengaturanUpsellingModel` | `/admin/upselling` |
| **UC-18** | Kelola Diskon Produk | `Admin\DiskonController` | `DiskonModel` (`diskon`) | `/admin/diskon` |
| **UC-19** | Kelola Pesanan | `Admin\PesananController` | `PesananModel`, `pesanan_detail` | `/admin/pesanan` |
| **UC-20** | Lihat Laporan Penjualan | `Owner\LaporanController::index` | `PesananModel` | `/owner/laporan` |
| **UC-21** | Lihat Stastik Penjualan | `Owner\DashboardController::index` | `PesananModel`, `upsell_log` | `/owner/dashboard` |

---

## 7. Kesimpulan
Dokumentasi ini telah merangkum secara utuh diagram Use Case Keseluruhan sistem e-commerce Street Culture yang memetakan relasi 4 aktor (**Tamu**, **Pelanggan**, **Admin**, **Owner**) dengan 21 use case nyata aplikasi. Seluruh rancangan telah diverifikasi sesuai dengan implementasi teknis pada basis data, rute URL, dan logika controller CodeIgniter 4.

