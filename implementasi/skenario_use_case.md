# Spesifikasi Skenario Use Case Per Aktor Sistem E-Commerce Street Culture

- **Nama Sistem:** Sistem Informasi E-Commerce Street Culture dengan Rekomendasi Upselling Otomatis
- **Arsitektur & Framework:** CodeIgniter 4 (MVC), MySQL Relasional, Midtrans Payment Gateway, Bootstrap 5 & Tailwind CSS
- **Kategori Dokumen:** Dokumen Spesifikasi Kebutuhan Perangkat Lunak (SRS / Skripsi)
- **Status Dokumen:** `REVISI FINAL (DIAGRAM TERINCI PER USE CASE DENGAN RELASI +INCLUDE & +EXTEND)`

---

## 1. Pendahuluan

Dokumen ini menyajikan **Spesifikasi Skenario Use Case Terinci** untuk seluruh aktor (**Tamu**, **Pelanggan**, **Admin**, **Owner**) pada sistem e-commerce **Street Culture**. 

Setiap Use Case dilengkapi dengan:
1. **Diagram Use Case Terinci (Format Mermaid & PlantUML):** Memetakan relasi aktor terhadap use case utama, relasi `+include` untuk validasi/sub-proses wajib, serta relasi `+extend` untuk alur perluasan/kondisional, persis sesuai standar pemodelan UML sistem.
2. **Tabel Skenario Use Case Formal:** Memuat kondisi prasyarat (*pre-condition*), kondisi akhir (*post-condition*), serta tabel interaksi berpasangan antara **Aksi Aktor** dan **Respon Sistem** (*Main Flow* dan *Alternative Flow*).

---

## 2. Bagian I: Skenario Use Case Aktor TAMU

Aktor **Tamu** adalah pengguna publik yang mengakses sistem tanpa sesi login. Tamu dapat mendaftarkan akun baru, melihat galeri produk streetwear, mencari produk, dan melihat promo diskon.

---

### 2.1 Use Case: Registrasi

#### Diagram Use Case Registrasi:
```mermaid
flowchart TD
    Tamu["👤 Tamu"]
    
    subgraph BoxRegistrasi ["Use Case Registrasi"]
        UC_Reg(["Registrasi"])
        UC_Val(["Validasi Data Registrasi"])
        UC_Log(["Login"])
        
        UC_Reg -.->|"+include"| UC_Val
        UC_Val -.->|"+extend"| UC_Log
    end
    
    Tamu --> UC_Reg
```

<details>
<summary>Lihat Kode PlantUML</summary>

```plantuml
@startuml
skinparam actorStyle awesome
skinparam packageStyle rectangle
skinparam roundcorner 12
skinparam shadowing false

actor "Tamu" as Tamu

rectangle "Use Case Registrasi" {
    usecase "Registrasi" as UC_Reg
    usecase "Validasi Data Registrasi" as UC_Val
    usecase "Login" as UC_Log

    UC_Reg ..> UC_Val : +include
    UC_Val ..> UC_Log : +extend
}

Tamu --> UC_Reg
@enduml
```
</details>

#### Tabel Skenario Use Case: Registrasi
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-TAMU-01: Registrasi** |
| **Aktor Terlibat** | Tamu |
| **Deskripsi Singkat** | Tamu mendaftarkan akun baru agar memiliki kredensial resmi untuk bertransaksi di website Street Culture. |
| **Kondisi Awal (*Pre-condition*)** | Tamu membuka situs web dan belum memiliki akun / belum terautentikasi. |
| **Kondisi Akhir (*Post-condition*)** | Akun tersimpan di tabel `users` dengan peran `role = 'user'`, password di-hash secara aman menggunakan algoritma BCRYPT, dan tamu diarahkan ke halaman login. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Tamu) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Menekan tombol **"Register / Daftar"** pada navigasi website. | Menampilkan formulir pendaftaran akun (`/register`). |
| 2 | Mengisi Nama Lengkap, Alamat Email, Nomor WhatsApp/Telepon, Password, dan Konfirmasi Password. | Menampilkan isian data pada antarmuka pengguna. |
| 3 | Menekan tombol **"Daftar Akun"**. | Menerima data input pada `AuthController::registerProcess()`. |
| 4 | *(Proses +include)* | Sistem memvalidasi kelengkapan data, format email valid, kecocokan konfirmasi kata sandi, dan memastikan email belum pernah terdaftar sebelumnya (`is_unique[users.email]`). |
| 5 | - | Meng-enkripsi password dengan `password_hash($pass, PASSWORD_BCRYPT)` dan menyimpan record baru ke tabel `users`. |
| 6 | *(Proses +extend)* | Sistem secara otomatis mengalihkan pengguna ke halaman **Login** (`/login`) disertai notifikasi flashdata sukses: *"Pendaftaran berhasil! Silakan masuk dengan akun Anda."* |

**Alur Alternatif / Eksepsi (Alternative Flow):**
* **A1: Alamat Email Sudah Terdaftar di Sistem**
  * Pada langkah 4, validasi mendeteksi alamat email sudah ada di tabel `users`.
  * Sistem membatalkan penyimpanan, mempertahankan isian data selain password, dan menampilkan pesan: *"Alamat email sudah terdaftar. Silakan gunakan email lain atau login."*
* **A2: Konfirmasi Password Tidak Sesuai**
  * Pada langkah 4, nilai konfirmasi password berbeda dengan password utama.
  * Sistem menampilkan pesan error validasi dan meminta tamu mengisi ulang password.

---

### 2.2 Use Case: Lihat Produk

#### Diagram Use Case Lihat Produk:
```mermaid
flowchart TD
    Tamu["👤 Tamu"]
    
    subgraph BoxLihatProduk ["Use Case Lihat Produk"]
        UC_View(["Lihat Produk"])
        UC_Detail(["Tampilkan Spesifikasi Bahan & Stok"])
        UC_Reg(["Registrasi"])
        
        UC_View -.->|"+include"| UC_Detail
        UC_Detail -.->|"+extend"| UC_Reg
    end
    
    Tamu --> UC_View
```

#### Tabel Skenario Use Case: Lihat Produk
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-TAMU-02: Lihat Produk** |
| **Aktor Terlibat** | Tamu (juga dapat diakses Pelanggan) |
| **Deskripsi Singkat** | Tamu melihat katalog pakaian streetwear, galeri gambar, harga, deskripsi bahan tekstil, serta ketersediaan stok ukuran. |
| **Kondisi Awal (*Pre-condition*)** | Tamu berada di website toko Street Culture. |
| **Kondisi Akhir (*Post-condition*)** | Informasi detail produk berhasil ditampilkan kepada tamu. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Tamu) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka menu navigasi **"Katalog"** (`/katalog`). | `KatalogController::index()` memuat daftar produk dari database. |
| 2 | Memilih salah satu produk streetwear untuk melihat detail. | Mengarahkan ke rute `/produk/{slug}`. |
| 3 | *(Proses +include)* | Sistem memuat dan menampilkan spesifikasi lengkap pakaian: foto resolusi tinggi, nama pakaian, harga IDR, stok ukuran (S, M, L, XL), grade bahan (Cotton Combed 24s/30s, Fleece), dan ulasan pembeli terdahulu. |
| 4 | *(Proses +extend)* | Saat tamu ingin melakukan transaksi pembelian, sistem menampilkan tautan ajakan untuk melakukan **Registrasi** / Login terlebih dahulu. |

---

### 2.3 Use Case: Cari Produk

#### Diagram Use Case Cari Produk:
```mermaid
flowchart TD
    Tamu["👤 Tamu"]
    
    subgraph BoxCariProduk ["Use Case Cari Produk"]
        UC_Search(["Cari Produk"])
        UC_Match(["Pencocokan Kata Kunci (LIKE Query)"])
        UC_View(["Lihat Produk"])
        
        UC_Search -.->|"+include"| UC_Match
        UC_Match -.->|"+extend"| UC_View
    end
    
    Tamu --> UC_Search
```

#### Tabel Skenario Use Case: Cari Produk
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-TAMU-03: Cari Produk** |
| **Aktor Terlibat** | Tamu (juga dapat diakses Pelanggan) |
| **Deskripsi Singkat** | Tamu mencari pakaian tertentu dengan mengetikkan kata kunci teks pada kolom pencarian. |
| **Kondisi Awal (*Pre-condition*)** | Tamu berada di halaman yang memiliki search bar. |
| **Kondisi Akhir (*Post-condition*)** | Sistem menampilkan daftar pakaian yang sesuai dengan kata kunci yang dimasukkan. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Tamu) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Mengetikkan kata kunci pencarian pada kolom pencarian (misal: *"Hoodie"* atau *"Oversized"*). | Menerima string input kata kunci. |
| 2 | Menekan tombol Enter atau ikon pencarian. | Mengirimkan parameter GET `q=keyword` ke `/katalog`. |
| 3 | *(Proses +include)* | Controller menjalankan query SQL: `WHERE nama_produk LIKE '%keyword%' OR deskripsi LIKE '%keyword%'`. |
| 4 | *(Proses +extend)* | Sistem menyajikan daftar kartu produk yang cocok, dan tamu dapat mengklik salah satu produk untuk **Lihat Produk**. |

**Alur Alternatif (Alternative Flow):**
* **A1: Produk yang Dicari Tidak Ditemukan**
  * Pada langkah 3, hasil query menghasilkan array kosong.
  * Sistem menampilkan pesan: *"Produk dengan kata kunci '[keyword]' tidak ditemukan. Silakan gunakan kata kunci lain."*

---

### 2.4 Use Case: Lihat Diskon Produk

#### Diagram Use Case Lihat Diskon Produk:
```mermaid
flowchart TD
    Tamu["👤 Tamu"]
    
    subgraph BoxDiskonProduk ["Use Case Lihat Diskon Produk"]
        UC_Diskon(["Lihat Diskon Produk"])
        UC_Calc(["Kalkulasi Potongan Harga Coret"])
        UC_View(["Lihat Produk"])
        
        UC_Diskon -.->|"+include"| UC_Calc
        UC_Calc -.->|"+extend"| UC_View
    end
    
    Tamu --> UC_Diskon
```

#### Tabel Skenario Use Case: Lihat Diskon Produk
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-TAMU-04: Lihat Diskon Produk** |
| **Aktor Terlibat** | Tamu (juga dapat diakses Pelanggan) |
| **Deskripsi Singkat** | Menampilkan seluruh pakaian streetwear yang sedang memiliki promo potongan harga aktif. |
| **Kondisi Awal (*Pre-condition*)** | Tamu membuka website toko. |
| **Kondisi Akhir (*Post-condition*)** | Menampilkan galeri produk dengan label promo dan perbandingan harga awal vs harga diskon. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Tamu) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Mengklik menu navigasi **"Promo / Diskon"** (`/katalog/diskon`). | `KatalogController::diskon()` mengambil relasi data produk dan diskon aktif. |
| 2 | *(Proses +include)* | Sistem menghitung selisih harga promo: menampilkan badge persentase diskon, harga asli dicoret (`Rp 250.000`), dan harga setelah diskon (`Rp 200.000`). |
| 3 | *(Proses +extend)* | Tamu dapat mengklik salah satu kartu pakaian promo untuk melanjutkan ke use case **Lihat Produk**. |

---

## 3. Bagian II: Skenario Use Case Aktor PELANGGAN

Aktor **Pelanggan** adalah pengguna terdaftar (`role = 'user'`) yang telah login. Pelanggan memiliki wewenang penuh untuk bertransaksi, membayar melalui Midtrans Snap, melihat rekomendasi upselling/cross-selling, melacak nomor resi, serta memberikan ulasan.

---

### 3.1 Use Case: Login Pelanggan

#### Diagram Use Case Login:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxLogin ["Use Case Login"]
        UC_Log(["Login"])
        UC_Val(["Validasi Kredensial & Role Akun"])
        UC_Cart(["Kelola Keranjang"])
        
        UC_Log -.->|"+include"| UC_Val
        UC_Val -.->|"+extend"| UC_Cart
    end
    
    Pelanggan --> UC_Log
```

#### Tabel Skenario Use Case: Login Pelanggan
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-01: Login** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Pelanggan melakukan autentikasi kredensial agar dapat mengakses fitur personal akun dan transaksi belanja. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan berada di halaman login (`/login`) dan belum login. |
| **Kondisi Akhir (*Post-condition*)** | Sesi autentikasi terbentuk di server (`isLoggedIn = true`) dan pengguna diarahkan ke antarmuka belanja. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Memasukkan Email dan Kata Sandi pada form login, lalu menekan tombol **"Masuk"**. | `AuthController::loginProcess()` menerima data POST. |
| 2 | *(Proses +include)* | Sistem memverifikasi kecocokan email pada tabel `users`, mengecek hash kata sandi via `password_verify()`, dan memvalidasi bahwa akun memiliki peran `role = 'user'`. |
| 3 | - | Server menetapkan variabel sesi login: `id`, `name`, `email`, `role`, dan `isLoggedIn = true`. |
| 4 | *(Proses +extend)* | Sistem mengalihkan pelanggan ke halaman beranda atau langsung ke **Kelola Keranjang** jika sebelumnya memiliki antrean barang belanjaan. |

**Alur Alternatif (Alternative Flow):**
* **A1: Kredensial Tidak Valid**
  * Pada langkah 2, email tidak terdaftar atau kata sandi tidak cocok.
  * Sistem menolak akses dan menampilkan notifikasi: *"Email atau password yang Anda masukkan salah."*

---

### 3.2 Use Case: Kelola Keranjang

#### Diagram Use Case Kelola Keranjang:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxKeranjang ["Use Case Kelola Keranjang"]
        UC_Cart(["Kelola Keranjang"])
        UC_Stock(["Validasi Kuantitas & Stok Fisik"])
        UC_Check(["Checkout"])
        
        UC_Cart -.->|"+include"| UC_Stock
        UC_Stock -.->|"+extend"| UC_Check
    end
    
    Pelanggan --> UC_Cart
```

#### Tabel Skenario Use Case: Kelola Keranjang
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-02: Kelola Keranjang** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Menambah item pakaian ke troli, memperbarui jumlah kuantitas (*qty*), atau menghapus item sebelum dipesan. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan telah login dan memilih produk pakaian. |
| **Kondisi Akhir (*Post-condition*)** | Data troli belanja diperbarui pada sesi server dan subtotal belanja terhitung otomatis. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Memilih ukuran (S/M/L/XL), kuantitas, dan menekan **"Tambah ke Keranjang"**. | `DashboardController::add_to_cart()` menerima data item pakaian. |
| 2 | *(Proses +include)* | Sistem memeriksa tabel `produk` untuk memastikan stok fisik pada ukuran yang dipilih masih mencukupi ($stok \ge qty$). |
| 3 | - | Item disimpan ke dalam array sesi `cart` dan sistem menampilkan notifikasi: *"Produk berhasil ditambahkan ke keranjang."* |
| 4 | Pelanggan membuka halaman `/keranjang` untuk mengubah jumlah atau menghapus item. | Sistem menghitung ulang subtotal dan total harga secara dinamis. |
| 5 | *(Proses +extend)* | Pelanggan yang telah selesai mengatur isi troli menekan tombol **"Checkout"** untuk melanjutkan ke proses pemesanan. |

---

### 3.3 Use Case: Checkout & Pembayaran Via Payment Gateway

#### Diagram Use Case Checkout & Pembayaran:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxCheckout ["Use Case Checkout & Pembayaran"]
        UC_Check(["Checkout"])
        UC_ValOrd(["Validasi Alamat & Hitung Tagihan"])
        UC_Pay(["Pembayaran Via Payment Gateway"])
        UC_Snap(["Generate Midtrans Snap Token"])
        UC_Upsell(["Lihat Penawaran Upselling"])
        
        UC_Check -.->|"+include"| UC_ValOrd
        UC_Check -.->|"+include"| UC_Pay
        UC_Pay -.->|"+include"| UC_Snap
        UC_Pay -.->|"+extend"| UC_Upsell
    end
    
    Pelanggan --> UC_Check
    Pelanggan --> UC_Pay
```

#### Tabel Skenario Use Case: Checkout & Pembayaran Via Payment Gateway
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-03: Checkout & UC-PEL-04: Pembayaran Via Payment Gateway** |
| **Aktor Terlibat** | Pelanggan, Midtrans Payment Gateway (*Eksternal*) |
| **Deskripsi Singkat** | Pelanggan melengkapi data pengiriman dan melakukan pembayaran digital secara otomatis menggunakan pop-up Midtrans Snap (`+include`), lalu diarahkan ke penawaran upselling setelah lunas (`+extend`). |
| **Kondisi Awal (*Pre-condition*)** | Keranjang belanja berisi minimal 1 item pakaian dan stok masih tersedia. |
| **Kondisi Akhir (*Post-condition*)** | Pesanan tersimpan di tabel `pesanan` dengan status `'lunas'` dan invoice pesanan diterbitkan. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Menekan tombol **"Checkout"** pada halaman keranjang belanja. | Menampilkan formulir checkout pesanan (`/checkout`). |
| 2 | Mengisi Nama Penerima, Nomor WhatsApp, Kota Tujuan, Alamat Rumah Lengkap, dan Catatan. | Menerima data input pengiriman. |
| 3 | Menekan tombol **"Buat Pesanan & Bayar"**. | `DashboardController::checkout()` memproses pembuatan pesanan baru. |
| 4 | *(Proses +include)* | Sistem memvalidasi kelengkapan alamat, menghitung ongkos kirim dan total tagihan, lalu menyimpan pesanan awal (`status = 'pending'`). |
| 5 | *(Proses +include)* | Sistem memanggil `MidtransService::getSnapToken()` untuk menghasilkan token Snap resmi dari server Midtrans. |
| 6 | - | Pop-up **Midtrans Snap** muncul langsung di atas layar checkout (*Single Page Application feel*). |
| 7 | Pelanggan memilih metode pembayaran (QRIS / Virtual Account) dan menyelesaikan pembayaran dana. | Server Midtrans memproses pelunasan dan mengirimkan Webhook HTTP Notifikasi ke `/payment/callback`. |
| 8 | - | Sistem memverifikasi *signature key* Midtrans, mengubah status pesanan menjadi `'lunas'`, dan mengosongkan keranjang belanja. |
| 9 | *(Proses +extend)* | Sistem mengalihkan pelanggan ke halaman Order Success (`/order_success/{id}`) yang secara otomatis memicu use case **Lihat Penawaran Upselling**. |

---

### 3.4 Use Case: Lihat Penawaran Upselling

#### Diagram Use Case Lihat Penawaran Upselling:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxUpsell ["Use Case Lihat Penawaran Upselling"]
        UC_Upsell(["Lihat Penawaran Upselling"])
        UC_Algo(["Eksekusi Algoritma Kategori & Markup Bahan 30%"])
        UC_Instant(["Checkout (Beli Penawaran Upsell)"])
        
        UC_Upsell -.->|"+include"| UC_Algo
        UC_Algo -.->|"+extend"| UC_Instant
    end
    
    Pelanggan --> UC_Upsell
```

#### Tabel Skenario Use Case: Lihat Penawaran Upselling
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-05: Lihat Penawaran Upselling** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Menampilkan rekomendasi pakaian berkualitas bahan lebih tinggi (*tier upgrade*) dengan harga minimal $+30\%$ pada halaman pesanan sukses / rincian pesanan. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan menyelesaikan pembayaran atau membuka pesanan berstatus `'selesai'`. |
| **Kondisi Akhir (*Post-condition*)** | Hingga 3 kartu rekomendasi upselling ditampilkan dan log impresi dicatat ke tabel `upsell_log`. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka halaman sukses pesanan (`/order_success/{id}`) atau rincian pesanan. | Controller memanggil model `ProdukUpsellModel::getRecommendationsByUserId()`. |
| 2 | *(Proses +include)* | Mesin upselling mengeksekusi aturan skripsi: mencari pakaian berkategori sama, bahan naik kelas (*Tipis* $\rightarrow$ *Sedang* $\rightarrow$ *Tebal* $\rightarrow$ *Eksklusif*), harga minimal $+30\%$, dan stok $> 0$. |
| 3 | - | Sistem mencatat impresi penawaran ke database (`upsell_log` dengan status `'offered'`). |
| 4 | Pelanggan melihat kartu penawaran upselling berisi perbandingan keunggulan bahan pakaian dan selisih harga. | Menampilkan hingga maksimal 3 kartu rekomendasi pakaian unggulan. |
| 5 | *(Proses +extend)* | Pelanggan mengklik tombol **"Beli Penawaran Ini"**, sistem mencatat `upsell_log` menjadi `'accepted'`, dan langsung mengalihkan ke proses **Checkout** transaksi baru. |

---

### 3.5 Use Case: Lihat Rekomendasi Cross-Selling

#### Diagram Use Case Lihat Rekomendasi Cross-Selling:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxCross ["Use Case Lihat Rekomendasi Cross-selling"]
        UC_Cross(["Lihat Rekomendasi Cross-selling"])
        UC_Match(["Pencocokan Produk Pelengkap Kategori"])
        UC_Cart(["Kelola Keranjang"])
        
        UC_Cross -.->|"+include"| UC_Match
        UC_Match -.->|"+extend"| UC_Cart
    end
    
    Pelanggan --> UC_Cross
```

#### Tabel Skenario Use Case: Lihat Rekomendasi Cross-Selling
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-06: Lihat Rekomendasi Produk Cross-selling** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Menampilkan rekomendasi produk pelengkap (*bundling style*) yang cocok dipadukan dengan baju yang sedang dilihat pembeli. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan membuka rincian produk (`/produk/{slug}`). |
| **Kondisi Akhir (*Post-condition*)** | Rekomendasi produk pelengkap tampil di bagian bawah halaman rincian produk. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka rincian pakaian (misal: Kaos T-Shirt Streetwear). | `KatalogController::detail()` memuat detail pakaian. |
| 2 | *(Proses +include)* | Sistem mencocokkan kategori komplementer: mencari celana kargo atau aksesoris yang serasi dengan kaos yang sedang dibuka. |
| 3 | Menggulir ke seksi **"Cocok Dipadukan Dengan"**. | Menampilkan kartu produk pakaian pelengkap. |
| 4 | *(Proses +extend)* | Pelanggan dapat langsung mengklik tombol tambah item pelengkap ke **Kelola Keranjang**. |

---

### 3.6 Use Case: Lihat Riwayat Pembelian & Nomor Resi

#### Diagram Use Case Riwayat & Resi:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxRiwayat ["Use Case Riwayat & Resi"]
        UC_Hist(["Lihat Riwayat Pembelian"])
        UC_Resi(["Lihat Nomor Resi"])
        UC_Track(["Pelacakan Status Pengiriman Kurir"])
        UC_Rev(["Beri Ulasan"])
        
        UC_Hist -.->|"+include"| UC_Resi
        UC_Resi -.->|"+extend"| UC_Track
        UC_Hist -.->|"+extend"| UC_Rev
    end
    
    Pelanggan --> UC_Hist
    Pelanggan --> UC_Resi
```

#### Tabel Skenario Use Case: Lihat Riwayat Pembelian & Nomor Resi
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-07: Lihat Riwayat Pembelian & UC-PEL-08: Lihat Nomor Resi** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Pelanggan melihat riwayat seluruh transaksi pesanan, memantau nomor resi kurir (J&T Express), dan melacak status pengiriman. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan login dan memiliki data transaksi di tabel `pesanan`. |
| **Kondisi Akhir (*Post-condition*)** | Status pemenuhan order dan nomor resi tampil secara transparan. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka menu akun $\rightarrow$ **Riwayat Pesanan** (`/dashboard/riwayat`). | `DashboardController::riwayat()` memuat daftar pesanan milik pelanggan. |
| 2 | *(Proses +include)* | Sistem memuat rincian pesanan termasuk string nomor resi kurir J&T pada kolom data pesanan. |
| 3 | *(Proses +extend)* | Pelanggan mengklik tombol **"Lacak Resi"**, sistem menampilkan checkpoint histori perjalanan paket fisik pakaian. |
| 4 | *(Proses +extend)* | Jika status pesanan telah mencapai `'selesai'`, sistem memunculkan tombol pemicu untuk **Beri Ulasan**. |

---

### 3.7 Use Case: Beri Ulasan

#### Diagram Use Case Beri Ulasan:
```mermaid
flowchart TD
    Pelanggan["🧑‍🦱 Pelanggan"]
    
    subgraph BoxUlasan ["Use Case Beri Ulasan"]
        UC_Review(["Beri Ulasan"])
        UC_ValRev(["Validasi Status Selesai & Rating Bintang"])
        UC_Pub(["Tampilkan Testimoni Publik"])
        
        UC_Review -.->|"+include"| UC_ValRev
        UC_ValRev -.->|"+extend"| UC_Pub
    end
    
    Pelanggan --> UC_Review
```

#### Tabel Skenario Use Case: Beri Ulasan
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-PEL-09: Beri Ulasan** |
| **Aktor Terlibat** | Pelanggan |
| **Deskripsi Singkat** | Pelanggan memberikan penilaian bintang 1–5 dan ulasan tekstual kenyamanan bahan pakaian via pop-up modal SPA. |
| **Kondisi Awal (*Pre-condition*)** | Pelanggan memiliki pesanan berstatus `'selesai'` dan belum pernah mengulas produk tersebut. |
| **Kondisi Akhir (*Post-condition*)** | Ulasan tersimpan di tabel `ulasan` dan langsung tampil di halaman detail produk publik. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Pelanggan) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Di halaman riwayat belanja, memilih tab **"Beri Ulasan"** dan mengklik tombol hitam **"Tulis Ulasan"**. | Modal pop-up "PENILAIAN PRODUK" terbuka langsung di atas halaman tanpa redirect (*SPA*). |
| 2 | Memilih jumlah bintang (1 sampai 5 bintang) dan mengetik ulasan kepuasan bahan pakaian. | Menerima rating interaktif dan teks ulasan. |
| 3 | Menekan tombol **"Kirim Ulasan"**. | Mengirimkan form via POST ke `DashboardController::simpan_ulasan()`. |
| 4 | *(Proses +include)* | Sistem memvalidasi bahwa pesanan berstatus `'selesai'`, rating bernilai $1 \le rating \le 5$, dan komentar tidak kosong. |
| 5 | - | Menyimpan baris ulasan ke tabel `ulasan`, menutup modal, dan menampilkan pesan sukses. |
| 6 | *(Proses +extend)* | Sistem secara instan memperbarui rata-rata bintang dan memunculkan ulasan pada detail produk publik dengan tanda *Verified Buyer*. |

---

## 4. Bagian III: Skenario Use Case Aktor ADMIN

Aktor **Admin** bertanggung jawab mengelola operasional data master produk (nama, harga, stok, kualitas bahan), kategori, diskon promo, status pesanan fisik, sinkronisasi gateway Midtrans, serta konfigurasi mesin upselling.

---

### 4.1 Use Case: Kelola Data Pengguna

#### Diagram Use Case Kelola Data Pengguna:
```mermaid
flowchart TD
    Admin["👨‍💼 Admin"]
    
    subgraph BoxUser ["Use Case Kelola Data Pengguna"]
        UC_User(["Kelola Data Pengguna"])
        UC_QUser(["Query Data User Database"])
        UC_Toggle(["Ubah Status Keaktifan Akun"])
        
        UC_User -.->|"+include"| UC_QUser
        UC_QUser -.->|"+extend"| UC_Toggle
    end
    
    Admin --> UC_User
```

#### Tabel Skenario Use Case: Kelola Data Pengguna
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-ADM-01: Kelola Data Pengguna** |
| **Aktor Terlibat** | Admin |
| **Deskripsi Singkat** | Menampilkan daftar seluruh pengguna terdaftar, memeriksa peran akun, serta mengelola keaktifan akun. |
| **Kondisi Awal (*Pre-condition*)** | Admin telah login (`role = 'admin'`). |
| **Kondisi Akhir (*Post-condition*)** | Data akun pengguna tersaji rapi dalam tabel terstruktur. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Admin) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka menu navigasi sidebar **"Data Pengguna"** (`/admin/pengguna`). | `PenggunaController::index()` menerima request. |
| 2 | *(Proses +include)* | Sistem mengeksekusi query database untuk mengambil data ID, Nama, Email, Role, dan Tanggal Registrasi pengguna dari tabel `users`. |
| 3 | Admin memeriksa daftar akun. | Menampilkan tabel pengguna terdaftar. |
| 4 | *(Proses +extend)* | Admin dapat memilih salah satu akun untuk mengubah status akun atau memperbarui peran pengguna. |

---

### 4.2 Use Case: Kelola Produk

#### Diagram Use Case Kelola Produk:
```mermaid
flowchart TD
    Admin["👨‍💼 Admin"]
    
    subgraph BoxProduk ["Use Case Kelola Produk"]
        UC_Prod(["Kelola Produk"])
        UC_ValProd(["Validasi Metadata & Tingkatan Bahan"])
        UC_Upload(["Upload Gambar Pakaian"])
        
        UC_Prod -.->|"+include"| UC_ValProd
        UC_Prod -.->|"+include"| UC_Upload
    end
    
    Admin --> UC_Prod
```

#### Tabel Skenario Use Case: Kelola Produk
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-ADM-02: Kelola Produk** |
| **Aktor Terlibat** | Admin |
| **Deskripsi Singkat** | Menambah atau mengubah data pakaian streetwear, mengunggah foto baju, serta menyematkan grade mutu bahan (*Tipis*, *Sedang*, *Tebal*, *Eksklusif*). |
| **Kondisi Awal (*Pre-condition*)** | Admin berada di menu manajemen produk (`/admin/produk`). |
| **Kondisi Akhir (*Post-condition*)** | Produk tersimpan di database dan langsung siap diproses oleh algoritma upselling otomatis. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Admin) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka `/admin/produk` dan mengklik tombol **"Tambah Produk"**. | Menampilkan form isian pakaian streetwear. |
| 2 | Mengisi Nama Pakaian, Kategori, Harga Satuan, dan Stok Ukuran. | Menerima data input dasar pakaian. |
| 3 | Memilih klasifikasi pada dropdown **"Kualitas Bahan"**: *Tipis* (30s), *Sedang* (24s), *Tebal* (Fleece), atau *Eksklusif* (Heavyweight Terry). | Menetapkan nilai string kualitas bahan pakaian. |
| 4 | Memilih file foto produk dan mengklik **"Simpan Produk"**. | `ProdukController::simpan()` menerima data POST dan file foto. |
| 5 | *(Proses +include)* | Sistem memvalidasi kelengkapan data teks dan format angka harga/stok non-negatif. |
| 6 | *(Proses +include)* | Sistem memvalidasi ekstensi gambar (JPG/PNG/WebP), merename secara acak, dan menyimpannya ke folder `uploads/produk/`. |
| 7 | - | Menyimpan baris produk ke tabel `produk` dan menampilkan notifikasi sukses. |

---

### 4.3 Use Case: Kelola Kategori

#### Diagram Use Case Kelola Kategori:
```mermaid
flowchart TD
    Admin["👨‍💼 Admin"]
    
    subgraph BoxKategori ["Use Case Kelola Kategori"]
        UC_Kat(["Kelola Kategori"])
        UC_ValKat(["Validasi Nama Kategori Streetwear"])
        
        UC_Kat -.->|"+include"| UC_ValKat
    end
    
    Admin --> UC_Kat
```

#### Tabel Skenario Use Case: Kelola Kategori
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-ADM-03: Kelola Kategori** |
| **Aktor Terlibat** | Admin |
| **Deskripsi Singkat** | Mengatur struktur kategori pakaian streetwear (T-Shirt, Longsleeve, Hoodie, Pants, Aksesoris). |
| **Kondisi Awal (*Pre-condition*)** | Admin membuka menu kategori (`/admin/kategori`). |
| **Kondisi Akhir (*Post-condition*)** | Data kategori tersimpan di tabel `kategori` dan menjadi opsi filter di katalog. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Admin) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka menu kategori dan menekan tombol **"Tambah Kategori"**. | Menampilkan modal input kategori. |
| 2 | Mengisi nama kategori pakaian dan mengklik tombol simpan. | Menerima input nama kategori. |
| 3 | *(Proses +include)* | Sistem memvalidasi bahwa nama kategori tidak kosong dan belum pernah dibuat sebelumnya. |
| 4 | - | Menyimpan record ke tabel `kategori` dan menampilkan pesan sukses. |

---

### 4.4 Use Case: Kelola Upselling

#### Diagram Use Case Kelola Upselling:
```mermaid
flowchart TD
    Admin["👨‍💼 Admin"]
    
    subgraph BoxUpsellAdm ["Use Case Kelola Upselling"]
        UC_UpAdm(["Kelola Upselling"])
        UC_ValUp(["Validasi Persentase Markup & Matriks Bahan"])
        
        UC_UpAdm -.->|"+include"| UC_ValUp
    end
    
    Admin --> UC_UpAdm
```

#### Tabel Skenario Use Case: Kelola Upselling
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-ADM-04: Kelola Upselling** |
| **Aktor Terlibat** | Admin |
| **Deskripsi Singkat** | Mengatur batas minimum persentase kenaikan harga (markup default $+30\%$) dan matriks pasangan peningkatan tier bahan pada mesin rekomendasi. |
| **Kondisi Awal (*Pre-condition*)** | Admin membuka menu kontrol upselling (`/admin/upselling`). |
| **Kondisi Akhir (*Post-condition*)** | Baris konfigurasi di tabel `pengaturan_upselling` terbarui dan langsung diterapkan oleh sistem. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Admin) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka rute `/admin/upselling`. | `UpsellingController::index()` memuat setting aktif. |
| 2 | Memasukkan angka persentase kenaikan harga (misal: `30%`). | Menerima nilai markup. |
| 3 | Menentukan aturan target upgrade bahan:<br>- Bahan *Tipis* $\rightarrow$ ditargetkan ke *Sedang*.<br>- Bahan *Sedang* $\rightarrow$ ditargetkan ke *Tebal*.<br>- Bahan *Tebal* $\rightarrow$ ditargetkan ke *Eksklusif*. | Menetapkan matriks kenaikan bahan target. |
| 4 | Menekan tombol **"Simpan Pengaturan Algoritma"**. | Menerima form submission. |
| 5 | *(Proses +include)* | Sistem memvalidasi bahwa persentase berupa angka dalam rentang $0\% \le markup \le 500\%$ dan seluruh dropdown bahan terisi valid. |
| 6 | - | Menyimpan data ke tabel `pengaturan_upselling` dan menampilkan alert sukses. |

---

### 4.5 Use Case: Kelola Diskon Produk

#### Diagram Use Case Kelola Diskon Produk:
```mermaid
flowchart TD
    Admin["👨‍💼 Admin"]
    
    subgraph BoxDiskonAdm ["Use Case Kelola Diskon Produk"]
        UC_DiscAdm(["Kelola Diskon Produk"])
        UC_ValDisc(["Validasi Persentase Diskon Promo"])
        
        UC_DiscAdm -.->|"+include"| UC_ValDisc
    end
    
    Admin --> UC_DiscAdm
```

#### Tabel Skenario Use Case: Kelola Diskon Produk
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-ADM-05: Kelola Diskon Produk** |
| **Aktor Terlibat** | Admin |
| **Deskripsi Singkat** | Menentukan pakaian tertentu yang mendapatkan promo potongan harga beserta persentasenya. |
| **Kondisi Awal (*Pre-condition*)** | Admin berada di menu diskon (`/admin/diskon`). |
| **Kondisi Akhir (*Post-condition*)** | Record promo tersimpan di tabel `diskon` dan label harga diskon aktif di halaman toko. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Admin) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka `/admin/diskon` dan mengklik **"Tambah Diskon"**. | Menampilkan pilihan pakaian dan input persentase diskon. |
| 2 | Memilih produk pakaian dan memasukkan persentase diskon (misal: `20%`). | Menerima data produk dan nilai diskon. |
| 3 | *(Proses +include)* | Sistem memvalidasi bahwa diskon berupa angka valid antara $1\%$ hingga $100\%$ dan produk belum memiliki promo aktif. |
| 4 | Menekan tombol simpan. | Menyimpan data diskon ke tabel `diskon` dan menampilkan notifikasi berhasil. |

---

### 4.6 Use Case: Kelola Pesanan

#### Diagram Use Case Kelola Pesanan:
```mermaid
flowchart TD
    Admin["👨‍💼 Admin"]
    
    subgraph BoxPesananAdm ["Use Case Kelola Pesanan"]
        UC_OrdAdm(["Kelola Pesanan"])
        UC_Fulfill(["Update Status Pemenuhan & Input Resi J&T"])
        UC_Sync(["Sinkronisasi Status Midtrans API"])
        
        UC_OrdAdm -.->|"+include"| UC_Fulfill
        UC_OrdAdm -.->|"+extend"| UC_Sync
    end
    
    Admin --> UC_OrdAdm
```

#### Tabel Skenario Use Case: Kelola Pesanan
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-ADM-06: Kelola Pesanan** |
| **Aktor Terlibat** | Admin, Midtrans API (*Eksternal*) |
| **Deskripsi Singkat** | Admin memproses status pesanan (*Pending* $\rightarrow$ *Lunas* $\rightarrow$ *Proses* $\rightarrow$ *Dikirim* $\rightarrow$ *Selesai*), memasukkan nomor resi ekspedisi kurir, dan menyinkronkan status pembayaran ke Midtrans API. |
| **Kondisi Awal (*Pre-condition*)** | Terdapat transaksi pesanan masuk di sistem toko. |
| **Kondisi Akhir (*Post-condition*)** | Status pemenuhan dan nomor resi fisik kurir terbarui di database. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Admin) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka menu **"Pesanan"** (`/admin/pesanan`). | Menampilkan tabel transaksi seluruh pelanggan. |
| 2 | *(Proses +extend)* | Pada pesanan pending, Admin menekan tombol **"Sinkronisasi Midtrans"** (ikon refresh). Sistem memanggil Midtrans API `GET /v2/{order_id}/status` untuk memverifikasi pelunasan dan langsung mengubah status pesanan menjadi `'lunas'` jika sudah dibayar. |
| 3 | Mengubah status pemenuhan menjadi `'dikirim'`. | Menampilkan kolom isian nomor resi kurir pengiriman. |
| 4 | *(Proses +include)* | Admin menginput string nomor resi fisik kurir J&T Express (contoh: `JT1234567890`) dan sistem memvalidasi format resi tidak boleh kosong. |
| 5 | Menekan tombol simpan perubahan status. | Memperbarui kolom `status` dan `nomor_resi` pada tabel `pesanan`. |
| 6 | Setelah paket diterima pelanggan, Admin mengubah status akhir menjadi `'selesai'`. | Sistem secara otomatis mengaktifkan fitur penulisan ulasan dan memicu rekomendasi upselling bagi pembeli. |

---

## 5. Bagian IV: Skenario Use Case Aktor OWNER

Aktor **Owner** adalah pemilik bisnis Street Culture yang memiliki hak akses analitik murni (*read-only*) untuk memantau omzet penjualan sah dan mencetak lembar rekapitulasi penjualan fisik resmi bertanda tangan format A4.

---

### 5.1 Use Case: Lihat Statistik Penjualan

#### Diagram Use Case Lihat Statistik Penjualan:
```mermaid
flowchart TD
    Owner["👑 Owner"]
    
    subgraph BoxStatistik ["Use Case Lihat Statistik Penjualan"]
        UC_Stat(["Lihat Stastik Penjualan"])
        UC_Agg(["Kalkulasi Omzet Sah & Visualisasi 30 Hari"])
        UC_Lap(["Lihat Laporan Penjualan"])
        
        UC_Stat -.->|"+include"| UC_Agg
        UC_Stat -.->|"+extend"| UC_Lap
    end
    
    Owner --> UC_Stat
```

#### Tabel Skenario Use Case: Lihat Statistik Penjualan
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-OWN-01: Lihat Stastik Penjualan** |
| **Aktor Terlibat** | Owner |
| **Deskripsi Singkat** | Memantau ringkasan omzet terverifikasi sah dan grafik tren pendapatan 30 hari kalender pada dashboard eksekutif. |
| **Kondisi Awal (*Pre-condition*)** | Owner telah login (`role = 'owner'`). |
| **Kondisi Akhir (*Post-condition*)** | Metrik finansial dan grafik garis Chart.js tersaji lengkap dan akurat. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Owner) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka rute dashboard Owner (`/owner/dashboard`). | `Owner\DashboardController::index()` mengeksekusi kalkulasi. |
| 2 | *(Proses +include)* | Sistem memfilter hanya pesanan dengan status sah (`WHERE status IN ('lunas','proses','dikirim','selesai')`), menghitung total omzet hari ini, minggu ini, bulan ini, total akumulasi, dan menyiapkan data titik koordinat grafik 30 hari terakhir. |
| 3 | Mengamati ringkasan kartu metrik dan grafik tren omzet. | Menampilkan 4 kartu ringkasan keuangan dan grafik garis interaktif **Chart.js** lengkap dengan tooltip mata uang Rupiah (`Rp xx.xxx`). |
| 4 | *(Proses +extend)* | Owner dapat mengklik tombol navigasi ke menu **Lihat Laporan Penjualan** untuk melakukan audit rincian transaksi periodik. |

---

### 5.2 Use Case: Lihat Laporan Penjualan

#### Diagram Use Case Lihat Laporan Penjualan:
```mermaid
flowchart TD
    Owner["👑 Owner"]
    
    subgraph BoxLaporan ["Use Case Lihat Laporan Penjualan"]
        UC_Lap(["Lihat Laporan Penjualan"])
        UC_Filt(["Filter Rentang Tanggal Transaksi Sah"])
        UC_Print(["Cetak Fisik Format A4"])
        
        UC_Lap -.->|"+include"| UC_Filt
        UC_Filt -.->|"+extend"| UC_Print
    end
    
    Owner --> UC_Lap
```

#### Tabel Skenario Use Case: Lihat Laporan Penjualan
| Komponen Skenario | Deskripsi |
|---|---|
| **Nomor & Nama Use Case** | **UC-OWN-02: Lihat Laporan Penjualan** |
| **Aktor Terlibat** | Owner |
| **Deskripsi Singkat** | Menyaring data transaksi penjualan berdasarkan rentang tanggal tertentu dan mencetak dokumen fisik resmi bertanda tangan pemilik toko (format cetak A4). |
| **Kondisi Awal (*Pre-condition*)** | Owner berada di halaman laporan (`/owner/laporan`). |
| **Kondisi Akhir (*Post-condition*)** | Rincian tabel transaksi terfilter tersaji dan dialog cetak printer browser (`window.print()`) terpanggil. |

**Alur Normal (Main Flow):**
| No | Aksi Aktor (Owner) | Respon Sistem (CodeIgniter 4) |
|:---:|---|---|
| 1 | Membuka menu **"Laporan Penjualan"** (`/owner/laporan`). | Menampilkan formulir input rentang tanggal (`start_date` dan `end_date`). |
| 2 | Memilih tanggal mulai dan tanggal akhir, lalu mengklik **"Filter Laporan"**. | Menerima parameter GET tanggal. |
| 3 | *(Proses +include)* | `Owner\LaporanController::index()` menyaring hanya transaksi sah dalam rentang tersebut dan menghitung total akumulasi nominal pendapatan periode tersebut. |
| 4 | Memeriksa tabel transaksi (No. Pesanan, Nama Pembeli, Tanggal, Status, Total Belanja). | Menampilkan daftar transaksi yang sesuai filter. |
| 5 | Menekan tombol **"Cetak ke Tab Baru"**. | Membuka rute `/owner/laporan/print?start_date=...&end_date=...`. |
| 6 | *(Proses +extend)* | Sistem merender tampilan cetak A4 bebas navbar, dilengkapi kop resmi Street Culture, tanda tangan pemilik toko, dan JavaScript otomatis memicu dialog cetak printer (`window.print()`). |

---

## 6. Rangkuman Matriks Relasi Use Case Seluruh Aktor

| Nama Use Case di Sistem | Tamu | Pelanggan | Admin | Owner | Relasi `+include` Utama | Relasi `+extend` Lanjutan |
|---|:---:|:---:|:---:|:---:|---|---|
| **Registrasi** | ✅ | - | - | - | Validasi Data Registrasi | Login Akun |
| **Lihat Produk** | ✅ | ✅ | - | - | Tampilkan Spesifikasi Bahan & Stok | Registrasi / Login |
| **Cari Produk** | ✅ | ✅ | - | - | Pencocokan Kata Kunci (LIKE) | Lihat Produk |
| **Lihat Diskon Produk** | ✅ | ✅ | - | - | Kalkulasi Potongan Harga Coret | Lihat Produk |
| **Login** | - | ✅ | ✅ | ✅ | Validasi Kredensial & Role | Keranjang / Dashboard |
| **Kelola Keranjang** | - | ✅ | - | - | Validasi Kuantitas & Stok | Checkout Pesanan |
| **Checkout** | - | ✅ | - | - | Validasi Alamat & Hitung Tagihan | Pembayaran Via Gateway |
| **Pembayaran Via Payment Gateway** | - | ✅ | - | - | Generate Midtrans Snap Token | Lihat Penawaran Upselling |
| **Lihat Penawaran Upselling** | - | ✅ | - | - | Algoritma Kategori & Bahan 30% | Instant Checkout Upsell |
| **Lihat Rekomendasi Cross-selling** | - | ✅ | - | - | Pencocokan Pelengkap Kategori | Kelola Keranjang |
| **Lihat Riwayat Pembelian** | - | ✅ | - | - | Query Status Transaksi User | Nomor Resi & Beri Ulasan |
| **Lihat Nomor Resi** | - | ✅ | - | - | Query Resi J&T Express | Lacak Status Pengiriman |
| **Beri Ulasan** | - | ✅ | - | - | Validasi Selesai & Bintang 1-5 | Tampilkan Testimoni Publik |
| **Kelola Data Pengguna** | - | - | ✅ | - | Query Data User Database | Ubah Status Keaktifan Akun |
| **Kelola Produk** | - | - | ✅ | - | Validasi Bahan & Upload Foto | Manajemen Katalog |
| **Kelola Kategori** | - | - | ✅ | - | Validasi Nama Kategori | Filter Katalog Toko |
| **Kelola Upselling** | - | - | ✅ | - | Validasi Persentase Markup & Bahan | Mesin Rekomendasi Toko |
| **Kelola Diskon Produk** | - | - | ✅ | - | Validasi Persentase Diskon | Banner Promo Katalog |
| **Kelola Pesanan** | - | - | ✅ | - | Update Status & Input Resi | Sinkronisasi Midtrans API |
| **Lihat Stastik Penjualan** | - | - | - | ✅ | Kalkulasi Omzet Sah & Chart 30 Hari | Lihat Laporan Penjualan |
| **Lihat Laporan Penjualan** | - | - | - | ✅ | Filter Tanggal Transaksi Sah | Cetak Fisik Format A4 |

---

## 7. Kesimpulan

Dokumen revisi ini telah menyajikan **Spesifikasi Skenario Use Case Terinci Lengkap untuk Seluruh Aktor** dengan format diagram terisolasi per use case (menggunakan relasi eksplisit `+include` dan `+extend`) persis sebagaimana format visual yang Anda tentukan. Seluruh rincian alur normal dan alternatif telah diselaraskan 100% dengan implementasi nyata pada basis kode CodeIgniter 4, database MySQL, gateway Midtrans, serta formulasi engine upselling Street Culture.
