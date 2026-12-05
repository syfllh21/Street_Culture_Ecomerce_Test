# Product Requirements Document (PRD)
## Pengembangan Sistem Informasi E-Commerce Menggunakan Pendekatan Upselling pada Brand Street Culture

- **Versi Dokumen:** 1.0 (Target Pengembangan Berdasarkan Laporan Skripsi & Analisis As-Is)
- **Penyusun:** System Analyst & Product Manager
- **Tanggal:** 28 Oktober 2026
- **Status:** Menunggu Keputusan Arsitektur & Jawaban Pertanyaan Terbuka

---

## 1. Ringkasan Produk & Tujuan Bisnis

### 1.1 Latar Belakang & Masalah Bisnis
Brand **Street Culture** adalah usaha pakaian jalanan (*streetwear*) lokal asal Jl. Panglejar No. 27, Kabupaten Subang. Saat ini transaksi utama masih bergantung pada sistem *pre-order* manual via direct message Instagram, pencatatan spreadsheet terpisah, serta pembayaran transfer manual/QRIS yang membebani verifikasi operasional. Meskipun sistem e-commerce versi awal (*existing*) telah memiliki katalog dan cross-selling (bundling), sistem tersebut belum mengoptimalkan pendapatan per transaksi (*Average Order Value*), belum memiliki fitur upselling bertingkat bahan, belum memiliki modul diskon terstruktur, masih mengandalkan QR dummy dan unggah struk manual, serta antarmukanya terkunci pada lebar desktop sehingga merusak pengalaman pengguna ponsel.

### 1.2 Tiga Rumusan Masalah Skripsi & Tujuan Terukur (Business Objectives)
Berdasarkan dokumen skripsi, penelitian ini menjawab 3 masalah inti yang ditransformasikan ke dalam tujuan terukur (*Key Performance Indicators*):

| No | Rumusan Masalah Skripsi | Solusi Fungsional yang Dikembangkan | Target Metrik Terukur (KPI) |
|---|---|---|---|
| **1** | Bagaimana merancang dan membangun sistem e-commerce dengan pendekatan **upselling** pada brand Street Culture? | Membangun modul Upselling Engine yang menawarkan peningkatan tingkatan produk (Reguler -> Premium -> Eksklusif) lengkap dengan komparasi bahan di halaman pesanan selesai. | - Peningkatan *Average Order Value* (AOV) minimal 15–20% dari transaksi upselling.<br>- *Upselling Acceptance Rate* minimal 10% dari pelanggan yang telah menyelesaikan pembayaran. |
| **2** | Bagaimana mengintegrasikan sistem pembayaran digital yang aman, otomatis, dan andal? | Mengintegrasikan payment gateway **Midtrans** (Snap API) dengan verifikasi otomatis berbasis Webhook callback. | - Waktu verifikasi pembayaran turun dari rata-rata 15–60 menit (manual admin) menjadi < 3 detik (otomatis).<br>- *Payment drop-off rate* berkurang signifikan dengan ragam metode (QRIS, VA, E-Wallet). |
| **3** | Bagaimana menyajikan antarmuka pengguna yang menarik, responsif, dan meningkatkan konversi penjualan? | Merevisi antarmuka website agar 100% responsif di perangkat mobile (menghapus restriksi `min-width: 1200px`), menerapkan acuan desain wireframe monokrom brutalist, dan menyempurnakan fitur ulasan produk. | - Skor kepuasan pengguna (SUS / System Usability Scale) minimal 75.<br>- Waktu muat halaman (load time) < 3 detik pada jaringan 4G/WiFi (NF-01). |

---

## 2. Ruang Lingkup & Batasan Proyek

### 2.1 Dalam Lingkup (In-Scope)
1. **Pengembangan Fitur Upselling:**
   - Manajemen tingkatan produk (Reguler, Premium, Eksklusif) dan spesifikasi bahan oleh Admin.
   - Penawaran upselling produk sejenis bergradasi lebih tinggi pada Halaman Pesanan Selesai (*Thank You Page*).
   - Opsi tolak/terima bagi pelanggan. Jika menolak, pesanan awal tidak berubah; jika menerima, diproses sebagai transaksi baru terpisah.
2. **Pengembangan Modul Diskon:**
   - Pengelolaan promo diskon oleh Admin (persentase / nominal potongan dan periode aktif).
   - Tampilan harga coret (harga asli, potongan, harga akhir) di katalog publik.
3. **Integrasi Payment Gateway Midtrans:**
   - Pembayaran menggunakan Midtrans Snap (QRIS dinamis, Virtual Account BCA/BNI/BRI/Mandiri, E-Wallet).
   - Otomatisasi perubahan status pesanan via Webhook notifikasi Midtrans dengan validasi Signature Key.
4. **Perbaikan Antarmuka & Responsivitas:**
   - Redesign tata letak sesuai acuan wireframe monokrom: navbar 3 kolom simetris, hero section editorial, 3 kolom kategori, dan footer lengkap.
   - Perbaikan total CSS agar 100% ramah perangkat mobile (*mobile-first*).
5. **Penyempurnaan Fitur Ulasan:**
   - Pembuatan tabel database `ulasan`, form rating bintang & komentar.
   - Validasi pembeli: hanya pembeli dengan pesanan berstatus 'selesai' yang dapat mengulas.
   - Penayangan ulasan pembeli di halaman detail produk.
6. **Pelacakan Pengiriman J&T Express:**
   - Penyimpanan nomor resi oleh Admin dan penyediaan tombol pelacakan resmi J&T Express di akun pelanggan.
7. **Laporan & Statistik Owner:**
   - Dashboard analitik pendapatan dan cetak laporan penjualan bersih khusus peran Owner.

### 2.2 Di Luar Lingkup (Out-of-Scope)
1. Manajemen pergudangan luas multi-gudang (*multi-warehouse inventory*).
2. Sistem logistik/kurir internal perusahaan.
3. Integrasi real-time API ongkir dinamis kurir eksternal (RajaOngkir/J&T API resmi) — penghitungan ongkir masih menggunakan tarif flat atau konfirmasi lanjutan.
4. Pemasaran offline dan point-of-sale (POS) toko fisik.
5. Otomasi alur jadwal pre-order multi-batch yang kompleks.

---

## 3. Persona Pengguna & Matriks Hak Akses (Role-Permission Matrix)

### 3.1 Definisi Persona
1. **Tamu (Guest):** Pengunjung anonim tanpa login. Dapat melihat katalog, mencari produk, melihat diskon, dan melakukan registrasi.
2. **Pelanggan (Customer):** Pengguna terautentikasi (role: `'user'`). Dapat mengelola keranjang, checkout, membayar via Midtrans, menerima tawaran upselling, melihat resi J&T, dan memberi ulasan.
3. **Admin:** Pengelola operasional toko (role: `'admin'`). Memiliki akses CRUD master data (produk, kategori, tingkatan bahan upselling, diskon), monitoring pesanan, input nomor resi, dan fallback sinkronisasi status pembayaran.
4. **Owner:** Pemilik brand (role: `'owner'`). Hanya memiliki hak akses pemantauan (*read-only*) terhadap ringkasan statistik, grafik tren, dan pencetakan laporan penjualan. **Tidak mengelola data operasional**.

### 3.2 Matriks Hak Akses (Aksi CRUD)

| Modul / Fitur | Tamu | Pelanggan | Admin | Owner |
|---|:---:|:---:|:---:|:---:|
| **Katalog & Pencarian Produk** | R | R | CRUD | R |
| **Kategori Produk** | R | R | CRUD | R |
| **Keranjang Belanja** | - | CRUD | - | - |
| **Checkout & Pembuatan Pesanan** | - | C, R | R, U (Status/Resi) | R (Monitoring) |
| **Pembayaran Midtrans** | - | C (Bayar) | R (Sync Status) | R (Lihat Omzet) |
| **Tawaran Upselling (Frontend)** | - | R (Terima/Tolak) | - | - |
| **Manajemen Upselling (Backend)** | - | - | CRUD | - |
| **Manajemen Diskon (Backend)** | - | - | CRUD | - |
| **Lihat & Tulis Ulasan** | R (Lihat) | C, R (Jika Selesai) | R, D (Moderasi) | R |
| **Input Nomor Resi J&T** | - | R (Lihat Resi) | U (Input Resi) | - |
| **Laporan & Statistik Penjualan** | - | - | R | R + Print |
| **Manajemen Pengguna** | C (Register) | U (Profil Sendiri) | CRUD | R |

*Keterangan: C = Create, R = Read, U = Update, D = Delete, `-` = Tidak Ada Akses.*

---

## 4. Kondisi Sistem Saat Ini (As-Is State Summary)

Berdasarkan dokumen [01-inventaris.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/analisis/01-inventaris.md), [02-gap-analysis.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/analisis/02-gap-analysis.md), dan [03-audit-antarmuka.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/analisis/03-audit-antarmuka.md):

1. **Backend:** Ditetapkan secara definitif menggunakan **CodeIgniter 4.7 MVC murni** ([composer.json](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/composer.json#L14)). Pemilik proyek telah mengonfirmasi untuk tetap menggunakan CodeIgniter 4 dan menyelaraskan dokumen skripsi. Seluruh struktur controller, model, migrasi, dan filter aktif menggunakan ekosistem CI4.
2. **Frontend:** Menggunakan Bootstrap 5.3.2 CDN dan Vanilla CSS, bukan Tailwind. Terdapat cacat kritis `min-width: 1200px` di [style.css:L17](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L17) yang merusak layout smartphone.
3. **Pembayaran:** Saat ini menggunakan gambar QR statis dari `api.qrserver.com` di [checkout.php:L251](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L251) dan pembeli harus mengunggah foto struk manual di [riwayat_pembelian.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pembelian.php#L234). Midtrans belum terpasang.
4. **Cross-Selling vs Upselling:** Cross-selling sudah berjalan dalam bentuk bundling manual (`produk_bundle`), namun **Upselling bergradasi tingkatan (reguler/premium/eksklusif) dan bahan sama sekali belum ada**.
5. **Diskon & Ulasan:** Modul diskon belum ada. Form ulasan ada di antarmuka namun gagal simpan karena tabel `ulasan` belum dibuat di database dan rute POST-nya belum terdaftar.
6. **Keamanan:** Proteksi CSRF dinonaktifkan di [Config\Filters.php:L49](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php#L49) dan ada kerentanan manipulasi harga pada field `items_json` di [DashboardController.php:L205](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php#L205).

---

## 5. Daftar Modul Fungsional & Kriteria Penerimaan

### Modul 1: Autentikasi, Profil & Pengguna (User Management)
- **Tujuan:** Menyediakan autentikasi multi-peran yang aman dan manajemen akun pengguna.
- **SRS & UC Terkait:** SRS-F-3, SRS-F-12, UC-T03, UC-P01, UC-A01, UC-A02, UC-O01.
- **Status Awal:** `SEBAGIAN` (Auth berjalan, namun field `name` di UserController tersimpan null, dan CSRF nonaktif).
- **User Story:**
  - *Sebagai pembeli baru*, saya ingin mendaftar dengan nama, email, dan password terenkripsi agar dapat berbelanja.
  - *Sebagai pengguna terdaftar*, saya ingin login dan diarahkan ke halaman yang sesuai peran saya (Admin/Owner/Pelanggan).
- **Kriteria Penerimaan (Given/When/Then):**
  - **AC-01:** Given form registrasi diisi lengkap dan email belum terdaftar, When tombol submit ditekan, Then akun tersimpan dengan password ter-hash `PASSWORD_DEFAULT`, peran `'user'`, dan tampil pesan "Registrasi berhasil, silakan login."
  - **AC-02:** Given form login diisi email & password valid, When diautentikasi, Then sesi di-regenerasi, dan sistem mengarahkan: Admin ke `/admin/dashboard`, Owner ke `/owner/dashboard`, dan Pelanggan ke halaman tujuan belanja.
  - **AC-03:** Given pengguna memasukkan password salah 5 kali berturut-turut, When login dicoba kembali, Then sistem menolak dengan pesan pembatasan akses (*rate limit throttled*).
- **Aturan Bisnis:** Email bersifat unik (`UNIQUE`). Kata sandi minimal 6 karakter.
- **Data yang Digunakan:** Tabel `users`.
- **Dependensi:** Fondasi untuk seluruh modul berautentikasi.

---

### Modul 2: Katalog Produk & Pencarian (Catalog & Search Engine)
- **Tujuan:** Memudahkan penemuan produk berdasarkan nama, kategori, dan deskripsi.
- **SRS & UC Terkait:** SRS-F-1, SRS-F-2, SRS-F-4, UC-T01, UC-T02, UC-P02, UC-P03.
- **Status Awal:** `SEBAGIAN` (Pencarian berfungsi, pesan error bahasa Inggris, belum ada badge diskon).
- **User Story:**
  - *Sebagai pembeli*, saya ingin mencari produk dengan kata kunci agar menemukan pakaian yang saya inginkan dengan cepat.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pengunjung mengetik kata kunci pada kotak pencarian, When form dikirim, Then katalog menampilkan produk yang nama atau deskripsinya memuat kata kunci tersebut.
  - **AC-02:** Given kata kunci yang dicari tidak ada yang cocok di database, When pencarian selesai, Then antarmuka menampilkan pesan baku: *"Produk tidak ditemukan"*.
- **Aturan Bisnis:** Pencarian tidak membedakan huruf besar/kecil (*case-insensitive*).
- **Data yang Digunakan:** Tabel `produk`, `kategori`.
- **Dependensi:** Membutuhkan Modul 3.

---

### Modul 3: Manajemen Produk & Kategori (Product & Category Management)
- **Tujuan:** Memberikan wewenang kepada Admin untuk mengelola katalog, stok, variasi ukuran, dan informasi bahan.
- **SRS & UC Terkait:** SRS-F-13, UC-A03, UC-A04.
- **Status Awal:** `SESUAI` (CRUD dasar berjalan, namun kolom ukuran dan bahan belum ada di DB).
- **User Story:**
  - *Sebagai Admin*, saya ingin menambah dan mengubah data produk lengkap dengan stok, gambar, ukuran, dan bahan agar informasi produk akurat.
- **Kriteria Penerimaan:**
  - **AC-01:** Given Admin mengunggah gambar produk baru (format JPG/PNG/WEBP maks 2MB), When form disimpan, Then gambar terunggah ke direktori storage dan record produk berhasil dibuat.
  - **AC-02:** Given produk dibuat, When admin mengisi stok, Then nilai stok tidak boleh negatif (`stok >= 0`).
- **Aturan Bisnis:** Penghapusan kategori tidak menghapus produk (`ON DELETE SET NULL`). Penghapusan produk menghapus relasi bundle/upsell terkait.
- **Data yang Digunakan:** Tabel `produk`, `kategori`.
- **Dependensi:** Tidak ada.

---

### Modul 4: Manajemen Diskon (Discount Engine)
- **Tujuan:** Mengelola program potongan harga untuk menarik minat beli konsumen.
- **SRS & UC Terkait:** SRS-F-8, SRS-F-15, UC-T04, UC-P09, UC-A06.
- **Status Awal:** `BELUM ADA`.
- **User Story:**
  - *Sebagai Admin*, saya ingin membuat diskon persentase atau nominal pada produk tertentu dalam periode tertentu.
  - *Sebagai Pelanggan*, saya ingin melihat harga asli yang dicoret dan harga akhir setelah diskon pada produk promo.
- **Kriteria Penerimaan:**
  - **AC-01:** Given Admin membuat diskon 20% pada kaos "Homies" periode 1–7 November, When tanggal saat ini berada dalam periode aktif, Then kartu produk menampilkan badge diskon, harga asli dicoret (~Rp 130.000~), dan harga bayar Rp 104.000.
  - **AC-02:** Given periode promo telah lewat, When produk dimuat, Then harga otomatis kembali ke harga normal tanpa campur tangan manual admin.
  - **AC-03:** Given tamu ingin membeli produk berdiskon, When tombol checkout ditekan, Then tamu diarahkan untuk login/registrasi terlebih dahulu, dan harga pesanan menggunakan harga setelah diskon.
- **Aturan Bisnis:** Nilai diskon persentase maksimal 100%. Diskon tidak boleh menghasilkan harga negatif.
- **Data yang Digunakan:** Tabel baru `diskon` (`id`, `nama_promo`, `tipe_diskon`, `nilai_diskon`, `tanggal_mulai`, `tanggal_selesai`, `is_active`), tabel relasi `diskon_produk`.
- **Dependensi:** Membutuhkan Modul 3.

---

### Modul 5: Keranjang Belanja & Checkout (Cart & Secure Checkout)
- **Tujuan:** Menyediakan pengalaman pemilihan barang multi-item yang fleksibel dan proses checkout yang aman dari manipulasi data.
- **SRS & UC Terkait:** SRS-F-5, UC-P04, UC-P05.
- **Status Awal:** `SEBAGIAN` (Tombol ubah kuantitas belum berfungsi; harga rawan manipulasi POST).
- **User Story:**
  - *Sebagai Pelanggan*, saya ingin menambah, mengubah jumlah, atau menghapus produk di keranjang belanja.
  - *Sebagai Pelanggan*, saya ingin melakukan checkout dengan mengisi identitas dan alamat pengiriman secara lengkap.
- **Kriteria Penerimaan:**
  - **AC-01:** Given item di keranjang belanja, When pelanggan menekan tombol `+` atau `-`, Then kuantitas terupdate via AJAX dan total belanja langsung dikalkulasi ulang.
  - **AC-02:** Given keranjang tidak memiliki item, When pelanggan membuka `/dashboard/cart`, Then tampil pesan *"Keranjang masih kosong"* dan tombol checkout dinonaktifkan.
  - **AC-03:** Given pelanggan menekan tombol "Place Order", When data diproses di backend, Then sistem **wajib mengambil harga asli/diskon dari database** dan menghitung ulang total secara independen (mengabaikan input harga dari browser).
  - **AC-04:** Given pelanggan memilih produk tanpa memilih ukuran, When tombol BUY NOW ditekan, Then sistem menampilkan peringatan *"Pilih ukuran terlebih dahulu"*.
- **Aturan Bisnis:** Form checkout wajib memuat: nama penerima, nomor WhatsApp aktif, kota tujuan, dan alamat lengkap. Kuantitas checkout tidak boleh melebihi stok produk yang tersedia.
- **Data yang Digunakan:** Sesi `cart`, tabel `pesanan`, `pesanan_detail`, `produk`.
- **Dependensi:** Membutuhkan Modul 1, 3, dan 4.

---

### Modul 6: Rekomendasi Cross-Selling (Bundling & Complementary Items)
- **Tujuan:** Mendorong pembelian produk pelengkap saat pelanggan sedang melihat detail produk.
- **SRS & UC Terkait:** SRS-F-6, UC-P07.
- **Status Awal:** `SESUAI` (Sudah berjalan via modal bundle deals).
- **User Story:**
  - *Sebagai Pelanggan*, saat saya melihat produk kaos, saya ingin melihat rekomendasi paket bersama topi atau celana dengan harga bundle khusus.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pelanggan berada di halaman detail produk kaos, When tombol "ADD BUNDLE DEALS" ditekan, Then muncul modal interaktif yang menampilkan item pelengkap (misal topi/celana) beserta harga paket hematnya.
  - **AC-02:** Given pelanggan memilih paket bundle, When dimasukkan ke keranjang/checkout, Then item bundle tercatat dengan penanda tipe bundle dan harga paket yang sesuai.
- **Aturan Bisnis:** Pasangan cross-selling ditentukan oleh Admin di menu produk.
- **Data yang Digunakan:** Tabel `produk_bundle`, `produk`.
- **Dependensi:** Membutuhkan Modul 3 dan 5.

---

### Modul 7: Pembayaran via Payment Gateway Midtrans (Snap & Webhook)
- **Tujuan:** Mengotomatisasi penerimaan pembayaran digital yang aman, cepat, dan terpercaya.
- **SRS & UC Terkait:** SRS-F-9, SRS-F-17 (Admin), UC-P06, UC-A08.
- **Status Awal:** `MENYIMPANG` (Menggunakan QR statis eksternal & unggah foto manual).
- **User Story:**
  - *Sebagai Pelanggan*, saya ingin membayar pesanan menggunakan metode pembayaran pilihan saya (QRIS GoPay, Virtual Account Bank) langsung di web.
  - *Sebagai Admin*, saya ingin status pesanan otomatis berubah menjadi "sudah dibayar / lunas" begitu pelanggan selesai mentransfer.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pesanan berhasil dibuat dengan total bayar valid, When halaman pembayaran dimuat, Then sistem memunculkan Midtrans Snap Popup yang memuat instruksi pembayaran resmi dan Snap Token valid.
  - **AC-02:** Given pelanggan berhasil melakukan scan QRIS atau transfer VA, When Midtrans mengirimkan HTTP Webhook ke endpoint `/api/payment/notification`, Then sistem memverifikasi `Signature Key` SHA-512; jika valid, status pesanan di database otomatis diperbarui menjadi `'lunas'` (`settlement`).
  - **AC-03:** Given pembayaran gagal atau dibatalkan, When webhook menerima status `cancel`/`expire`, Then status pesanan tetap `'belum dibayar'` atau `'dibatalkan'`, dan pelanggan dapat memilih opsi bayar ulang dari riwayat pesanan.
  - **AC-04:** Webhook notifikasi harus menerapkan prinsip **idempotensi**: jika Midtrans mengirim notifikasi ganda untuk nomor pesanan yang sama, sistem tidak melakukan duplikasi pembaruan data.
- **Aturan Bisnis:** Kunci API (Server Key, Client Key) wajib disimpan di environment variable (`.env`). Tidak ada data rahasia yang di-commit ke Git.
- **Data yang Digunakan:** Tabel `pesanan`, tabel baru `transaksi_pembayaran` (`id`, `pesanan_id`, `midtrans_order_id`, `payment_type`, `gross_amount`, `transaction_status`, `fraud_status`, `raw_response`).
- **Dependensi:** Membutuhkan Modul 5.

---

### Modul 8: Fitur Inti: Upselling Engine (Tiering & Bahan Komparatif)
- **Tujuan:** Menawarkan peningkatan produk sejenis dengan tingkatan lebih tinggi dan bahan lebih premium tepat setelah pelanggan menyelesaikan pembayaran.
- **SRS & UC Terkait:** SRS-F-7, SRS-F-14, UC-P08, UC-A05.
- **Status Awal:** `BELUM ADA` (Fitur utama penelitian skripsi).
- **User Story:**
  - *Sebagai Pelanggan yang baru saja membayar pesanan*, saya ingin ditawari produk sejenis dengan kualitas bahan lebih tinggi agar saya memiliki opsi untuk mendapatkan produk yang lebih eksklusif.
  - *Sebagai Admin*, saya ingin menentukan produk asal, tingkatan (reguler/premium/eksklusif), info spesifikasi bahan, dan penyesuaian harga tawaran upselling.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pesanan `#ORD-001` baru saja sukses dibayar (status lunas), When pelanggan diarahkan ke Halaman Pesanan Selesai (`/order/success/ORD-001`), Then sistem memeriksa apakah produk yang dibeli memiliki konfigurasi upselling tingkatan lebih tinggi.
  - **AC-02:** Given terdapat produk upselling sejenis yang lebih tinggi (contoh: Kaos Reguler Cotton 24s Rp 130.000 memiliki upselling ke Kaos Premium Heavyweight 18s Rp 165.000), When halaman dimuat, Then sistem menampilkan modal/kartu penawaran komparasi yang menyandingkan:
    - Informasi produk yang baru dibeli (bahan reguler, harga).
    - Informasi produk penawaran upselling (keunggulan bahan premium/eksklusif, harga, dan selisih harga).
    - Tombol jelas: `"Tingkatkan Pesanan (Beli Versi Premium)"` vs `"Tidak, Terima Kasih"`.
  - **AC-03:** Given pelanggan memilih `"Tidak, Terima Kasih"` (menolak tawaran), When tombol diklik, Then modal tertutup, dan pesanan awal `#ORD-001` **tidak mengalami perubahan apa pun**.
  - **AC-04:** Given pelanggan memilih `"Tingkatkan Pesanan"`, When dikonfirmasi, Then sistem **membuat transaksi baru yang terpisah** (`#ORD-002`) untuk produk upselling tersebut, lalu langsung membuka pembayaran Midtrans Snap baru. Transaksi `#ORD-001` yang telah lunas tetap aman dan tidak dibatalkan.
- **Aturan Bisnis Inti (Skripsi):**
  1. Penawaran upselling harus produk **sejenis** (kaos ke kaos, celana ke celana).
  2. Tingkatan produk terbagi menjadi: `Reguler` -> `Premium` -> `Eksklusif`.
  3. Perbedaan bahan harus dipaparkan secara transparan (contoh: *Cotton Combed 24s Standard* vs *Heavy Weight 18s Cotton USA with High Density Plastisol Print*).
  4. Penolakan upselling tidak boleh membatalkan pesanan yang sudah lunas.
  5. Penerimaan upselling menjadi transaksi baru yang terpisah.
- **Data yang Digunakan:** Tabel baru `produk_upsell` (`id`, `produk_id_asal`, `produk_id_tujuan`, `tingkatan_asal`, `tingkatan_tujuan`, `keunggulan_bahan`, `selisih_harga`, `is_active`), tabel `pesanan`, `produk`.
- **Dependensi:** Membutuhkan Modul 3, 5, dan 7.

---

### Modul 9: Pesanan, Pengiriman & Pelacakan Resi J&T (Order & Shipment)
- **Tujuan:** Memantau siklus hidup pesanan mulai dari belum dibayar hingga barang diterima, serta pelacakan resi pengiriman.
- **SRS & UC Terkait:** SRS-F-10, SRS-F-16, UC-P10, UC-P11, UC-A07, UC-A09.
- **Status Awal:** `SEBAGIAN` (Tampilan resi dan riwayat ada, namun tautan tombol tracking saat resi kosong belum terproteksi).
- **User Story:**
  - *Sebagai Pelanggan*, saya ingin melihat status pesanan saya (belum dibayar, diproses, dikirim, selesai) dan melacak posisi paket melalui resi J&T.
  - *Sebagai Admin*, saya ingin memasukkan nomor resi ekspedisi J&T begitu paket telah dikirim.
- **Kriteria Penerimaan:**
  - **AC-01:** Given Admin memasukkan nomor resi (misal: `JD01928374`) pada pesanan, When pesanan di-update, Then status pesanan otomatis berubah menjadi `'dikirim'`.
  - **AC-02:** Given pesanan belum memiliki nomor resi, When pelanggan membuka halaman pelacakan, Then tampil teks *"Pesanan sedang diproses"* dan tombol "Lacak Pesanan" berstatus nonaktif (disabled).
  - **AC-03:** Given nomor resi telah diisi, When pelanggan menekan tombol "Lacak Pesanan", Then browser membuka tab baru ke laman pelacakan J&T Express (`https://www.jet.co.id/track`).
  - **AC-04:** Riwayat pesanan diurutkan berdasarkan tanggal terbaru (*descending*).
- **Aturan Bisnis:** Status siklus hidup pesanan: `belum dibayar` -> `diproses` -> `dikirim` -> `selesai` (atau `dibatalkan`).
- **Data yang Digunakan:** Tabel `pesanan`, `pesanan_detail`.
- **Dependensi:** Membutuhkan Modul 5 dan 7.

---

### Modul 10: Ulasan Produk (Product Reviews & Ratings)
- **Tujuan:** Memberikan sarana umpan balik bagi pembeli terverifikasi dan membangun kepercayaan calon pembeli.
- **SRS & UC Terkait:** SRS-F-11, UC-P12.
- **Status Awal:** `MENYIMPANG` (Form ada tapi tidak ada tabel di DB dan tidak ada validasi pesanan selesai).
- **User Story:**
  - *Sebagai Pembeli yang telah menerima barang*, saya ingin memberikan rating bintang (1–5) dan ulasan teks tentang produk yang saya beli.
  - *Sebagai Pengunjung*, saya ingin melihat ulasan pembeli lain pada halaman produk sebelum memutuskan membeli.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pesanan pelanggan berstatus `'selesai'`, When pelanggan membuka menu ulasan, Then produk dalam pesanan tersebut tampil di daftar barang yang dapat diulas.
  - **AC-02:** Given form ulasan diisi rating (1-5) dan komentar, When tombol kirim ulasan ditekan, Then ulasan tersimpan ke tabel `ulasan` dengan `user_id` dan `produk_id` yang sesuai, dan tampil pesan sukses.
  - **AC-03:** Given halaman detail produk dibuka pengunjung, When di-scroll ke bawah, Then sistem menampilkan ringkasan rating rata-rata bintang dan daftar ulasan pembeli terverifikasi.
- **Aturan Bisnis:** Hanya pelanggan yang telah menyelesaikan transaksi (`status = 'selesai'`) yang diizinkan menulis ulasan (mencegah ulasan palsu).
- **Data yang Digunakan:** Tabel baru `ulasan` (`id`, `produk_id`, `user_id`, `pesanan_id`, `rating`, `komentar`, `created_at`).
- **Dependensi:** Membutuhkan Modul 1, 3, dan 9.

---

### Modul 11: Laporan & Statistik Penjualan Owner (Analytics & Reporting)
- **Tujuan:** Menyajikan wawasan pendapatan dan performa penjualan kepada pemilik brand secara transparan tanpa hak akses operasional.
- **SRS & UC Terkait:** SRS-F-17 (Owner), UC-O02, UC-O03.
- **Status Awal:** `SESUAI` (Statistik dan cetak laporan sudah berjalan di controller Owner).
- **User Story:**
  - *Sebagai Owner*, saya ingin melihat total omzet harian, mingguan, bulanan, grafik tren, dan mencetak laporan penjualan per rentang tanggal.
- **Kriteria Penerimaan:**
  - **AC-01:** Given Owner login ke `/owner/dashboard`, When halaman dibuka, Then dashboard menampilkan kartu metrik pendapatan dan grafik penjualan 30 hari terakhir berdasarkan data pesanan yang berstatus lunas/selesai.
  - **AC-02:** Given Owner memilih tanggal mulai dan tanggal selesai di menu `/owner/laporan`, When tombol filter ditekan, Then tabel menampilkan seluruh transaksi dalam periode tersebut beserta total pendapatan bersih.
  - **AC-03:** Given Owner menekan tombol "Cetak", When halaman print dibuka, Then sistem menampilkan format ramah cetak (`window.print()`) yang bersih dari tombol navigasi.
- **Aturan Bisnis:** Owner dilarang memiliki akses ubah data operasional (tidak ada tombol edit pesanan, tambah produk, atau ganti status).
- **Data yang Digunakan:** Tabel `pesanan`, `pesanan_detail`.
- **Dependensi:** Membutuhkan Modul 9.

---

### Modul 12: Antarmuka Responsif & Desain Sistem (UI/UX System)
- **Tujuan:** Menyediakan pengalaman pengguna yang memikat, elegan, berkarakter monokrom streetwear brutalist, dan 100% responsif di smartphone.
- **SRS & UC Terkait:** SRS-NF-03.
- **Status Awal:** `MENYIMPANG` (Terkunci `min-width: 1200px`, font Poppins bertabrakan dengan Inter, logo berputar berlebihan).
- **Kriteria Penerimaan:**
  - **AC-01:** Aturan `min-width: 1200px` dan `overflow-x: auto` di `style.css` **dihapus tuntas**.
  - **AC-02:** Seluruh halaman diuji dan lolos uji responsivitas pada viewport smartphone (360px, 390px, 412px), tablet (768px), dan desktop (1280px+).
  - **AC-03:** Tipografi diseragamkan 100% menggunakan font Google `Inter`.
  - **AC-04:** Tata letak beranda diselaraskan dengan wireframe skripsi: Hero abu-abu `#E3E4E6` bertuliskan "WELCOME TO" dengan tombol outline kotak, 3 kartu kategori "CHOOSE YOUR ITEM", seksi editorial 3 kotak "DON'T FORGET THE STREET / STAY IN YOUR CULTURE", dan footer 4 link.
- **Dependensi:** Mempengaruhi seluruh tampilan antarmuka.

---

### Modul 13: Keamanan & Pemeliharaan (Security & Maintenance)
- **Tujuan:** Memastikan integritas data transaksi dan ketersediaan sistem.
- **SRS & UC Terkait:** SRS-NF-02, SRS-NF-04, SRS-NF-05.
- **Status Awal:** `SEBAGIAN` (CSRF mati, tidak ada rate limiter, validasi harga rentan tampering).
- **Kriteria Penerimaan:**
  - **AC-01:** Proteksi CSRF diaktifkan secara global di konfigurasi framework.
  - **AC-02:** Backend memvalidasi integritas harga secara ketat pada setiap submit checkout.
  - **AC-03:** Fitur Throttler / Rate Limiting membatasi percobaan login maksimal 5 kali per menit per alamat IP.
  - **AC-04:** Sesi login pengguna memiliki batas waktu habis (*session timeout*) sesuai standar keamanan.
- **Dependensi:** Fondasi keamanan seluruh sistem.

---

## 6. Model Data Target & Strategi Migrasi Tanpa Kerusakan Data

### 6.1 Diagram ERD Target (Mermaid)

Diagram di bawah ini menyatukan tabel-tabel existing yang dipertahankan dengan penambahan tabel baru (`diskon`, `diskon_produk`, `produk_upsell`, `ulasan`, `transaksi_pembayaran`) dan kolom baru tanpa menghapus data yang sudah ada:

```mermaid
erDiagram
    USERS ||--o{ PESANAN : "membuat"
    USERS ||--o{ ULASAN : "menulis"
    KATEGORI ||--o{ PRODUK : "memiliki"
    PRODUK ||--o{ PRODUK_BUNDLE : "main_product"
    PRODUK ||--o{ PRODUK_BUNDLE : "bundle_product"
    PRODUK ||--o{ PRODUK_UPSELL : "produk_asal"
    PRODUK ||--o{ PRODUK_UPSELL : "produk_tujuan"
    PRODUK ||--o{ DISKON_PRODUK : "diberi_diskon"
    PRODUK ||--o{ PESANAN_DETAIL : "dipesan_dalam"
    PRODUK ||--o{ ULASAN : "menerima_ulasan"
    DISKON ||--o{ DISKON_PRODUK : "berisi"
    PESANAN ||--|{ PESANAN_DETAIL : "memiliki_rincian"
    PESANAN ||--o{ TRANSAKSI_PEMBAYARAN : "dicatat_dalam"
    PESANAN ||--o{ ULASAN : "diverifikasi_dari"

    USERS {
        int id PK
        string name
        string email UK
        string password
        string role "admin/owner/user"
        timestamp created_at
        timestamp updated_at
    }

    KATEGORI {
        int id PK
        string nama_kategori "Tshirt/Pants/Accessories"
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
        string bahan "Info bahan spesifik"
        string tingkatan "reguler/premium/eksklusif"
        string sizes "S,M,L,XL"
        timestamp created_at
        timestamp updated_at
    }

    PRODUK_UPSELL {
        int id PK
        int produk_id_asal FK
        int produk_id_tujuan FK
        string tingkatan_asal "reguler"
        string tingkatan_tujuan "premium/eksklusif"
        text keunggulan_bahan "Komparasi material"
        int selisih_harga
        boolean is_active
        timestamp created_at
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

    DISKON {
        int id PK
        string nama_promo
        string tipe_diskon "persen/nominal"
        int nilai_diskon
        date tanggal_mulai
        date tanggal_selesai
        boolean is_active
        timestamp created_at
    }

    DISKON_PRODUK {
        int id PK
        int diskon_id FK
        int produk_id FK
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
        enum status "pending/lunas/proses/dikirim/selesai/dibatalkan"
        string nomor_resi
        string midtrans_order_id UK
        string midtrans_snap_token
        timestamp created_at
        timestamp updated_at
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

    TRANSAKSI_PEMBAYARAN {
        int id PK
        int pesanan_id FK
        string midtrans_transaction_id
        string payment_type "qris/va/bank_transfer/gopay"
        decimal gross_amount
        string transaction_status "pending/settlement/expire/cancel"
        timestamp settlement_time
        json raw_response
        timestamp created_at
    }

    ULASAN {
        int id PK
        int pesanan_id FK
        int produk_id FK
        int user_id FK
        int rating "1-5"
        text komentar
        timestamp created_at
    }
```

### 6.2 Strategi Migrasi Tanpa Merusak Data Existing (Zero-Loss Migration)
Agar database yang sudah berjalan di XAMPP / hosting tidak corrupt atau kehilangan record:

1. **Prinsip Operasi Database:**
   - **DILARANG MENGGUNAKAN** `DROP TABLE` atau perintah destruktif seperti `migrate:fresh`.
   - Gunakan perintah `ALTER TABLE ... ADD COLUMN IF NOT EXISTS` dan `CREATE TABLE IF NOT EXISTS`.
2. **Skrip Migrasi Non-Destruktif (Dapat Dijalankan via SQL atau Migration CI4):**
   ```sql
   -- 1. Tambah kolom baru pada tabel produk tanpa merusak data lama
   ALTER TABLE `produk` 
     ADD COLUMN `bahan` VARCHAR(150) NULL AFTER `deskripsi`,
     ADD COLUMN `tingkatan` ENUM('reguler','premium','eksklusif') DEFAULT 'reguler' AFTER `bahan`,
     ADD COLUMN `sizes` VARCHAR(50) DEFAULT 'S,M,L,XL' AFTER `tingkatan`;

   -- 2. Tambah kolom midtrans pada tabel pesanan
   ALTER TABLE `pesanan`
     ADD COLUMN `midtrans_order_id` VARCHAR(100) NULL AFTER `nomor_resi`,
     ADD COLUMN `midtrans_snap_token` VARCHAR(255) NULL AFTER `midtrans_order_id`;

   -- 3. Buat tabel produk_upsell
   CREATE TABLE IF NOT EXISTS `produk_upsell` (
     `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
     `produk_id_asal` INT(11) NOT NULL,
     `produk_id_tujuan` INT(11) NOT NULL,
     `tingkatan_asal` VARCHAR(30) DEFAULT 'reguler',
     `tingkatan_tujuan` VARCHAR(30) DEFAULT 'premium',
     `keunggulan_bahan` TEXT NULL,
     `selisih_harga` INT(11) DEFAULT 0,
     `is_active` TINYINT(1) DEFAULT 1,
     `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     FOREIGN KEY (`produk_id_asal`) REFERENCES `produk`(`id`) ON DELETE CASCADE,
     FOREIGN KEY (`produk_id_tujuan`) REFERENCES `produk`(`id`) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- 4. Buat tabel diskon dan relasinya
   CREATE TABLE IF NOT EXISTS `diskon` (
     `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
     `nama_promo` VARCHAR(100) NOT NULL,
     `tipe_diskon` ENUM('persen','nominal') NOT NULL DEFAULT 'persen',
     `nilai_diskon` INT(11) NOT NULL,
     `tanggal_mulai` DATE NOT NULL,
     `tanggal_selesai` DATE NOT NULL,
     `is_active` TINYINT(1) DEFAULT 1,
     `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   CREATE TABLE IF NOT EXISTS `diskon_produk` (
     `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
     `diskon_id` INT(11) NOT NULL,
     `produk_id` INT(11) NOT NULL,
     FOREIGN KEY (`diskon_id`) REFERENCES `diskon`(`id`) ON DELETE CASCADE,
     FOREIGN KEY (`produk_id`) REFERENCES `produk`(`id`) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- 5. Buat tabel transaksi_pembayaran (Midtrans Audit Log)
   CREATE TABLE IF NOT EXISTS `transaksi_pembayaran` (
     `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
     `pesanan_id` INT(11) NOT NULL,
     `midtrans_transaction_id` VARCHAR(100) NULL,
     `payment_type` VARCHAR(50) NULL,
     `gross_amount` DECIMAL(10,2) NOT NULL,
     `transaction_status` VARCHAR(50) NOT NULL,
     `settlement_time` DATETIME NULL,
     `raw_response` TEXT NULL,
     `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

   -- 6. Buat tabel ulasan
   CREATE TABLE IF NOT EXISTS `ulasan` (
     `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
     `pesanan_id` INT(11) NOT NULL,
     `produk_id` INT(11) NOT NULL,
     `user_id` INT(11) NOT NULL,
     `rating` TINYINT(1) NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
     `komentar` TEXT NULL,
     `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
     FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE,
     FOREIGN KEY (`produk_id`) REFERENCES `produk`(`id`) ON DELETE CASCADE,
     FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
   ```

---

## 7. Diagram Alur Kritis (Critical Sequence Diagrams)

### 7.1 Alur Checkout & Pembayaran Midtrans (Termasuk Webhook & Idempotensi)

```mermaid
sequenceDiagram
    autonumber
    actor Pelanggan
    participant Web as Browser (Frontend)
    participant App as Backend (Controller)
    participant DB as Basis Data (MySQL)
    participant Midtrans as Midtrans Gateway

    Pelanggan->>Web: Isi formulir checkout & klik "Bayar Sekarang"
    Web->>App: POST /dashboard/proses_pesanan (Data alamat, item_ids)
    Note over App: Validasi ulang harga dari DB (Anti-Tampering)
    App->>DB: INSERT pesanan (status: 'pending') & pesanan_detail
    App->>Midtrans: Request Snap Token (Gross Amount, Order ID, Customer Info)
    Midtrans-->>App: Return Snap Token
    App->>DB: UPDATE pesanan (simpan midtrans_snap_token)
    App-->>Web: JSON { snap_token, order_id }
    Web->>Midtrans: Buka Midtrans Snap Popup (Snap.pay)
    Pelanggan->>Midtrans: Pilih metode (QRIS/VA) & lakukan transfer pembayaran
    Midtrans-->>Web: Callback pembayaran sukses (client-side)
    Web->>App: Redirect ke /order/success/{order_id}

    Note over Midtrans,App: Jalur Notifikasi Asinkron Server-to-Server
    Midtrans->>App: POST /api/payment/notification (Webhook JSON)
    Note over App: 1. Verifikasi Signature Key SHA512<br>2. Cek Idempotensi (Apakah status sudah settlement?)
    alt Signature Valid & Belum Diproses
        App->>DB: UPDATE pesanan (status: 'lunas')
        App->>DB: INSERT transaksi_pembayaran (settlement_time, log)
        App-->>Midtrans: HTTP 200 OK
    else Notifikasi Duplikat / Tidak Valid
        App-->>Midtrans: HTTP 200 OK (Abaikan mutasi data)
    end
```

---

### 7.2 Alur Penawaran Upselling di Halaman Pesanan Selesai

```mermaid
sequenceDiagram
    autonumber
    actor Pelanggan
    participant Web as Halaman Pesanan Selesai (/order/success)
    participant App as Backend Upselling Engine
    participant DB as Basis Data (MySQL)
    participant Midtrans as Midtrans Snap

    Web->>App: GET /order/success/{order_id}
    App->>DB: Cek status pesanan #{order_id}
    alt Pesanan Berstatus Lunas
        App->>DB: Cari relasi produk_upsell untuk produk yang dibeli
        alt Ada Produk Upsell Tingkatan Lebih Tinggi
            App-->>Web: Tampilkan rincian pesanan lunas + Modal Tawaran Upselling<br>(Bandingkan Bahan Reguler vs Premium & Harga)
            
            alt Skenario A: Pelanggan MENOLAK Tawaran
                Pelanggan->>Web: Klik "Tidak, Terima Kasih"
                Web->>Web: Tutup modal upselling
                Note over Web: Pesanan awal #{order_id} tetap LUNAS dan tidak berubah
            else Skenario B: Pelanggan MENERIMA Tawaran
                Pelanggan->>Web: Klik "Tingkatkan ke Versi Premium"
                Web->>App: POST /upsell/accept (order_id, upsell_product_id)
                Note over App: Buat transaksi baru terpisah!
                App->>DB: INSERT pesanan baru #{new_order_id} (Item Upsell, status: 'pending')
                App->>Midtrans: Request Snap Token baru untuk #{new_order_id}
                Midtrans-->>App: Return Snap Token baru
                App-->>Web: JSON { snap_token_baru }
                Web->>Midtrans: Buka Midtrans Snap untuk pesanan baru #{new_order_id}
                Pelanggan->>Midtrans: Bayar pesanan upselling
            end
        else Tidak Ada Rekomendasi Upsell
            App-->>Web: Tampilkan halaman sukses biasa tanpa popup
        end
    else Pesanan Belum Lunas
        App-->>Web: Redirect ke riwayat pesanan (Menunggu Pembayaran)
    end
```

---

## 8. Kebutuhan Non-Fungsional Terukur & Cara Verifikasi

| Kode | Parameter Kebutuhan | Metrik Target Spesifik | Metode & Alat Pengujian |
|---|---|---|---|
| **NF-01** | Kecepatan Respons & Ketersediaan | Waktu respons server (TTFB) < 1.5 detik; Total Page Load < 3 detik; Ketersediaan (Uptime) minimal 95%. | Uji beban dengan Apache Benchmark (`ab -n 100 -c 10`) atau k6; Lighthouse Audit Performance Score >= 85. |
| **NF-02** | Keamanan Data & Akses | Seluruh kata sandi di-hash `bcrypt` (`PASSWORD_DEFAULT`); Proteksi CSRF aktif di seluruh rute state-changing (POST); Signature Key Midtrans terverifikasi kriptografis SHA-512; Bebas SQL Injection via Query Builder parameter binding. | Penetration testing mandiri: form tampering (merubah harga via POSTman), cross-site request forgery test, SQLmap scan. |
| **NF-03** | Responsivitas Antarmuka | Bebas horizontal scroll pada rentang layar 360px – 1920px; Menghapus `min-width: 1200px`; Teks dan tombol proporsional di smartphone. | Chrome DevTools Device Emulation (iPhone SE 375px, Pixel 7 412px, iPad 768px, Desktop 1440px) dan Browserstack. |
| **NF-04** | Kompatibilitas Lingkungan | Dapat berjalan lancar di stack XAMPP PHP 8.2 + Apache + MariaDB 10.4 tanpa extension langka (hanya `intl`, `mbstring`, `curl`, `json`, `mysqlnd`). | Pengujian fresh install di server lokal XAMPP dan shared hosting cPanel standar. |
| **NF-05** | Pemeliharaan & Sesi | Batas waktu sesi idle (session expiration) 7200 detik (2 jam); Tersedia skrip ekspor basis data periodik (database backup). | Verifikasi konfigurasi `app/Config/App.php` (`sessionExpiration`) dan skrip artisan/spark backup DB. |

---

## 9. Prinsip Desain Antarmuka (UI Guidelines)

Merujuk pada acuan wireframe Street Culture di laporan skripsi:
1. **Tipografi:** Wajib menggunakan font **Inter** dari Google Fonts (`font-family: 'Inter', sans-serif`). Huruf judul (*headings*) menggunakan gaya kapital tebal dengan *letter-spacing* 1px hingga 2px.
2. **Palet Warna Monokrom Streetwear:**
   - Background Utama: Putih Bersih (`#FFFFFF`) dan Abu-abu Netral Lembut (`#F8F9FA`, `#E3E4E6`).
   - Warna Elemen Utama / Teks: Hitam Pekat (`#000000`) dan Charcoal (`#1A1A1A`).
   - Warna Border & Garis Pembatas: Abu-abu Terang (`#E5E5E5`).
   - Aksen Status (Hanya untuk badge informasi): Hijau Sukses Lembut (`#2ECC71`), Kuning Pending (`#F39C12`). Menghapus warna ungu/gradien Instagram yang tidak konsisten.
3. **Bentuk Tombol (Button Styling):**
   - Menghindari bentuk rounded-pill lonjong berlebihan untuk tombol navigasi utama.
   - Menggunakan tombol persegi tegas (*sharp square button*) dengan border outline hitam: `border: 2px solid #000; border-radius: 0px; text-transform: uppercase; font-weight: 700;`.
4. **Header 3 Kolom Simetris:**
   - Kiri: Tautan teks minimalis `ABOUT` dan `CONTACT`.
   - Tengah: Logo vektor Street Culture statis (menghapus animasi spin 3D berputar tiada henti).
   - Kanan: Tautan `DESIGN`, `ACCOUNT`, dan ikon keranjang belanja dengan badge kuantitas.

---

## 10. Strategi Pengujian Fungsional (Black Box Test Suite)

Tabel skenario pengujian Black Box untuk validasi sistem dan bahan lampiran sidang skripsi:

| ID Kasus | Modul | Skenario Pengujian | Masukan (Input) | Hasil yang Diharapkan |
|---|---|---|---|---|
| **TC-AUTH-01** | Auth | Registrasi akun baru dengan data valid | Nama: "Fajar", Email: "fajar@gmail.com", Password: "secretpassword" | Akun tersimpan di DB, kata sandi ter-hash, redirect ke `/login` dengan notifikasi sukses. |
| **TC-AUTH-02** | Auth | Login dengan email yang belum terdaftar | Email: "anonim@gmail.com", Password: "123" | Login ditolak, muncul pesan error "Email tidak ditemukan", tetap di halaman login. |
| **TC-CAT-01** | Katalog | Pencarian produk dengan kata kunci ada | Input cari: "Homies" | Tampil produk "T-shirt Street Culture 'Homies'". |
| **TC-CAT-02** | Katalog | Pencarian produk dengan kata kunci tidak ada | Input cari: "Kemeja Batik" | Muncul pesan teks "Produk tidak ditemukan". |
| **TC-CART-01** | Keranjang | Ubah kuantitas produk di keranjang | Klik tombol `+` pada item kaos | Kuantitas bertambah menjadi 2, subtotal dan grand total otomatis bertambah. |
| **TC-CHK-01** | Checkout | Validasi anti-tampering harga | POST form checkout dengan data JSON dimodifikasi harga Rp 1 | Backend menghitung ulang dari DB, total bayar tetap menggunakan harga resmi Rp 130.000. |
| **TC-PAY-01** | Midtrans | Buka pop-up Snap pembayaran | Klik "Place Order Now" pada checkout valid | Muncul pop-up Midtrans Snap dengan rincian total tagihan yang sesuai. |
| **TC-PAY-02** | Midtrans | Webhook callback sukses settlement | HTTP POST payload JSON simulasi notifikasi Midtrans status `settlement` | Status pesanan di database otomatis berubah menjadi 'lunas'. |
| **TC-UPS-01** | Upselling | Muncul tawaran upselling pasca bayar | Pelanggan selesai bayar kaos reguler dan masuk ke `/order/success` | Tampil modal tawaran upselling kaos versi premium lengkap dengan info bahan & selisih harga. |
| **TC-UPS-02** | Upselling | Pelanggan menolak tawaran upselling | Klik "Tidak, Terima Kasih" pada modal upselling | Modal tertutup, pesanan awal tetap lunas, tidak ada transaksi baru. |
| **TC-UPS-03** | Upselling | Pelanggan menerima tawaran upselling | Klik "Tingkatkan ke Versi Premium" | Terbentuk pesanan baru terpisah di database, terbuka jendela Snap Midtrans baru. |
| **TC-REV-01** | Ulasan | Pelanggan mengulas produk dari order lunas/selesai | Beri rating bintang 5 dan komentar "Bahan adem tebal" | Ulasan berhasil disimpan, muncul di halaman detail produk terkait. |
| **TC-REV-02** | Ulasan | Pelanggan mencoba mengulas produk yang belum dibayar | Buka form ulasan untuk order berstatus pending | Produk tidak muncul di daftar yang berhak diulas. |
| **TC-TRK-01** | Resi | Pelacakan resi pengiriman J&T | Klik tombol "Lacak Pesanan" dengan nomor resi terisi | Browser membuka tab baru ke laman `jet.co.id/track`. |
| **TC-OWN-01** | Owner | Monitoring laporan penjualan | Owner membuka menu `/owner/laporan` rentang tanggal | Menampilkan ringkasan omzet akurat dan format cetak tanpa tombol navigasi. |

---

## 11. Roadmap Implementasi Berdasarkan Dependensi

| Fase | Fokus Modul | Pekerjaan Kunci | Estimasi Ukuran |
|:---:|---|---|:---:|
| **Fase 1** | **Fondasi Keamanan, Database & Perbaikan Bug Existing** | - Eksekusi skrip migrasi tabel (`diskon`, `produk_upsell`, `transaksi_pembayaran`, `ulasan`).<br>- Perbaiki bug `UserController` mapping kolom `name`.<br>- Hapus `min-width: 1200px` di CSS dan rapikan layout mobile.<br>- Aktifkan CSRF & validasi anti-tampering harga checkout. | **M** |
| **Fase 2** | **Integrasi Payment Gateway Midtrans** | - Pasang SDK Midtrans di backend.<br>- Buat endpoint generasi Snap Token di Checkout.<br>- Buat Controller Webhook handler notifikasi otomatis dengan verifikasi signature & idempotensi.<br>- Buat halaman sukses pembayaran `/order/success/(:id)`. | **L** |
| **Fase 3** | **Pengembangan Engine Upselling & Diskon** | - CRUD Upselling & Bahan di Admin (`/admin/upselling`).<br>- Logika trigger Upselling di `/order/success` (penyajian komparasi bahan reguler vs premium/eksklusif).<br>- Logika terima/tolak upselling (transaksi baru terpisah).<br>- CRUD Diskon di Admin & implementasi harga coret di etalase. | **L** |
| **Fase 4** | **Penyempurnaan Ulasan, Keranjang & UI Brutalist** | - Fungsionalkan tombol `+` dan `-` kuantitas di keranjang belanja.<br>- Perbaiki modul ulasan (simpan ulasan pembeli valid & tayangkan di produk detail).<br>- Redesign navbar 3 kolom, hero section, dan footer sesuai wireframe skripsi. | **M** |
| **Fase 5** | **Pengujian Komprehensif & Penyusunan Dokumen Skripsi** | - Eksekusi Black Box Test Suite (TC-01 s.d. TC-15).<br>- Verifikasi User Acceptance Testing (UAT).<br>- Dokumentasikan hasil implementasi dan pengujian ke bab pembahasan skripsi. | **S** |

---

## 12. Manajemen Risiko & Strategi Mitigasi

| Risiko Potensial | Tingkat Dampak | Probabilitas | Strategi Mitigasi |
|---|:---:|:---:|---|
| **Penyelarasan Teks Skripsi ke CodeIgniter 4** | **Rendah** | **Tinggi** | **[TERJAWAB / SELESAI]** Pemilik proyek telah mengonfirmasi keputusan tetap menggunakan CodeIgniter 4. Mitigasi: Teks laporan skripsi (metodologi, arsitektur MVC, dan lampiran kode) diselaraskan menggunakan CodeIgniter 4.7 untuk menghilangkan inkonsistensi saat sidang pengujian. |
| **Kegagalan Notifikasi Webhook Midtrans di Localhost** | **Sedang** | **Tinggi** | Menggunakan tunneling tool (seperti Ngrok) saat pengujian lokal agar server Midtrans dapat mengirim HTTP POST webhook ke mesin pengembang. |
| **Penolakan Tawaran Upselling Terlalu Tinggi oleh Pembeli** | **Sedang** | **Sedang** | Memastikan komparasi bahan dipaparkan dengan visual yang sangat menarik dan selisih harga dibuat terjangkau (*sweet spot* selisih Rp 25.000 – Rp 40.000). |
| **Kerusakan Integritas Basis Data saat Migrasi** | **Tinggi** | **Rendah** | Menerapkan skrip migrasi non-destruktif (`CREATE TABLE IF NOT EXISTS`, `ALTER TABLE ADD COLUMN`) serta membuat backup file SQL sebelum migrasi dijalankan. |

---

## 13. Daftar Pertanyaan Terbuka untuk Pemilik Proyek (Numbered Open Questions)

Status keputusan pemilik proyek untuk pertanyaan-pertanyaan strategis:

1. **`[TERSELESAIKAN - STATUS: FINAL]` Framework Backend: CodeIgniter 4**
   - **Keputusan Pemilik Proyek:** **TETAP MENGGUNAKAN CodeIgniter 4.7**.
   - **Tindakan Lanjutan:** Seluruh pengembangan fitur baru (Upselling Engine, Midtrans Snap & Webhook, Diskon, Ulasan, dan Redesign Antarmuka) resmi dibangun di atas codebase CodeIgniter 4 yang sudah ada. Narasi laporan skripsi disesuaikan dengan mengganti rujukan kata Laravel menjadi CodeIgniter 4.7 MVC. Keputusan ini menghemat waktu rekayasa dan menjaga kelangsungan sistem existing.

2. **`[KEPUTUSAN DESAIN]` Framework CSS: Bootstrap 5 vs Tailwind CSS**
   - *Fakta:* Kode existing menggunakan Bootstrap 5 CDN + Custom CSS, sedangkan skripsi menyebutkan Tailwind CSS.
   - *Opsi A (Direkomendasikan):* Menyelaraskan tampilan visual agar 100% mirip wireframe menggunakan CSS yang sudah ada (menghapus restriksi 1200px dan merapikan komponen).
   - *Opsi B:* Menginstal Node.js/Tailwind CLI dan mengubah seluruh class HTML menjadi utility classes Tailwind.
   - *Mana yang Anda pilih?*

3. **`[ATURAN BISNIS]` Momen Pemicu Penawaran Upselling**
   - *Fakta:* Skripsi menyebutkan upselling muncul di "halaman pesanan selesai".
   - *Opsi A (Direkomendasikan):* Ditampilkan sesaat setelah pelanggan selesai membayar melalui Midtrans pada Halaman Konfirmasi Sukses Pembayaran (*Thank You Page*).
   - *Opsi B:* Ditampilkan pada menu Riwayat Pembelian setelah status barang berubah menjadi "selesai" (diterima fisik oleh pembeli beberapa hari kemudian).
   - *Apakah Opsi A disetujui?*

4. **`[STRUKTUR DATA]` Spesifikasi Tingkatan Produk & Bahan**
   - *Kebutuhan Skripsi:* Menyebutkan tingkatan Reguler, Premium, dan Eksklusif dengan informasi bahan.
   - *Rekomendasi:* Apakah Anda setuju setiap produk master memiliki atribut `tingkatan` dan `bahan` (contoh: Reguler = Cotton 24s; Premium = Heavyweight Cotton 18s; Eksklusif = Heavyweight 16s Vintage Wash)?

5. **`[INTEGRASI PEMBAYARAN]` Kredensial Akun Midtrans**
   - *Kebutuhan:* Integrasi Midtrans memerlukan `Server Key` dan `Client Key`.
   - *Konfirmasi:* Apakah pengujian akan menggunakan akun **Midtrans Sandbox** (lingkungan simulator pengujian)? Jika ya, kami akan menyiapkan template `.env` khusus untuk kredensial sandbox Anda.

6. **`[AKTOR & HAK AKSES]` Verifikasi Pembayaran oleh Owner**
   - *Fakta:* Tabel skripsi mencatat Owner melakukan verifikasi pembayaran, padahal di bab profil aktor disebutkan Owner tidak mengelola operasional.
   - *Rekomendasi:* Apakah Anda setuju verifikasi pembayaran sepenuhnya diotomatisasi oleh Midtrans Webhook, Admin memegang tombol sinkronisasi manual jika terjadi kendala, dan Owner murni berfokus melihat laporan serta grafik statistik?

7. **`[PENGIRIMAN & EKSPEDISI]` Skema Ongkos Kirim**
   - *Fakta:* Skripsi berfokus pada pelacakan resi J&T Express dan tidak membahas integrasi API ongkir kompleks.
   - *Rekomendasi:* Apakah ongkos kirim saat checkout disepakati menggunakan tarif flat (misal Rp 15.000 / Gratis Ongkir), ataukah ada daftar tarif tetap per kota tujuan?

8. **`[ETALASE KATALOG]` Jumlah Kategori Utama Produk**
   - *Fakta:* Wireframe homepage hanya memuat 3 kotak kategori (`T-SHIRT`, `PANTS`, `ACCESSORIES`), sedangkan deskripsi brand menyebutkan adanya *longsleeve* dan *topi*.
   - *Rekomendasi:* Apakah longsleeve tetap digabung di bawah kategori T-Shirt dan topi di bawah Accessories seperti data saat ini, ataukah kategori di etalase beranda dimekarkan menjadi 5 kategori?
