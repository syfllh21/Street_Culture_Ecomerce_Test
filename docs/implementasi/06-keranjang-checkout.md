# Dokumen Implementasi: Modul 06 — Keranjang Belanja & Alur Checkout Aman

- **Modul:** 06 — Keranjang Belanja & Alur Checkout Aman
- **Referensi Rencana:** [docs/plans/06-keranjang-checkout.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/06-keranjang-checkout.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + AJAX Fetch API + Bootstrap 5 (Brutalist Monochrome)
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 06 mengimplementasikan sistem penampungan belanjaan sementara (*shopping cart*), kontrol kuantitas interaktif berbasis AJAX, formulir data pengiriman penerima, serta arsitektur backend transaksi pemesanan yang kebal dari manipulasi harga client (*anti price-tampering*) dan pengurangan stok otomatis berbasis database transaction:

1. **Pembaruan Kuantitas Keranjang Dinamis via AJAX (T06-01):**
   - Mendaftarkan rute rute baru: `POST /dashboard/cart/updateQty` pada [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php).
   - Menambahkan method `updateQty()` pada [app/Controllers/Website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Website/DashboardController.php):
     - Memverifikasi otentikasi login sesi pelanggan (`user_id`).
     - Memvalidasi indeks item dalam sesi keranjang.
     - Mengecek ketersediaan stok produk master di database sebelum mengizinkan penambahan kuantitas (`action = 'increase'`).
     - Mendukung pengurangan kuantitas (`action = 'decrease'`). Jika kuantitas berkurang mencapai 0, item dihapus dari keranjang.
     - Menghitung ulang subtotal per item dan total pembayaran keseluruhan (*grand total*).
     - Mengembalikan response JSON standar yang berisi kuantitas baru, format mata uang rupiah subtotal dan grand total, serta jumlah total item keranjang.
   - Memperbarui antarmuka keranjang [app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php):
     - Desain monokrom brutalist dengan font Inter dan sudut kotak tanpa radius (`rounded-0`).
     - Memasang event listener JavaScript Fetch API pada tombol `+` dan `-`.
     - Menyediakan konfirmasi pop-up saat pengguna menekan tombol minus pada item dengan kuantitas 1.

2. **Kondisi Keranjang Kosong Baku (*Empty State*) (T06-02):**
   - Pada [app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php), jika sesi `cart` tidak memiliki item, sistem merender tampilan kosong brutalist bergaris tepi hitam:
     - Ikon tas belanja kosong (`bi bi-bag-x`).
     - Teks judul baku huruf kapital: **`KERANJANG MASIH KOSONG`**.
     - Deskripsi informatif: *"Temukan koleksi streetwear autentik favoritmu di katalog kami."*
     - Tombol outline kotak: **`MULAI BELANJA`** yang mengarahkan pengguna langsung ke katalog produk (`/catalog`).

3. **Backend Anti-Price Tampering & Validasi Stok (T06-03 & T06-06):**
   - Merefaktor secara menyeluruh method `proses_pesanan()` di [app/Controllers/Website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Website/DashboardController.php):
     - **Tolak Manipulasi Parameter Harga Client:** Backend sama sekali tidak mempercayai harga (`price`) maupun total (`total`) yang dikirimkan via POST dari browser.
     - **Pengecekan Harga Resmi DB:** Setiap produk di dalam pesanan diambil ulang datanya dari database (`ProdukModel::find()`), lalu dilewatkan ke engine kalkulasi diskon `ProdukModel::getHargaFinal()`.
     - **Pengecekan Stok Tersedia:** Memastikan `stok >= qty`. Jika stok tidak mencukupi, transaksi dibatalkan seketika dan menampilkan pesan: *"Maaf, stok produk [Nama Produk] tidak mencukupi."*
     - **Transaksi Basis Data (`$this->db->transStart()`):**
       - Menyimpan data induk pesanan ke tabel `pesanan` dengan status `'pending'`.
       - Menyimpan rincian item pesanan ke tabel `pesanan_detail` dengan harga satuan resmi hasil verifikasi DB (*snapshot price*).
       - Mengurangi stok fisik produk pada tabel master `produk` (`$newStok = max(0, $sd['current_stok'] - $sd['qty'])`).
       - Menjalankan `$this->db->transComplete()` untuk menjamin integritas ACID database.
     - **Pembersihan Sesi:** Menghapus `cart`, `checkout_items`, dan `total_harga` dari sesi pengguna setelah transaksi sukses dicatat.

4. **Pembersihan Seksi QR Dummy Lama (T06-04):**
   - Menghapus tuntas blok `.qr-section` lama di [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php) yang sebelumnya memuat pemanggilan URL eksternal tidak aman `api.qrserver.com` dan catatan transfer bank palsu.
   - Menghapus aturan CSS `.qr-section` dan `.qr-img`.
   - Menggantikannya dengan blok tombol tindakan checkout brutalist monokrom:
     - Kartu jaminan keamanan enkripsi transaksi dengan ikon `bi-shield-lock-fill`.
     - Tombol aksi utama persegi hitam tegas berhuruf kapital: **`PLACE ORDER NOW`**.

5. **Validasi Alamat Pengiriman & Peringatan Ukuran (T06-05):**
   - Memastikan form pengiriman di [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php) mewajibkan kolom Nama Penerima, Nomor WhatsApp/Telepon, Kota Tujuan, dan Alamat Lengkap baik pada level atribut HTML5 `required` maupun validasi backend di `proses_pesanan()`.
   - Menyelaraskan teks peringatan ukuran pakaian pada [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) dan controller menjadi kalimat baku: **`Pilih ukuran terlebih dahulu`** (baik pada banner notifikasi elemen `#sizeValidationAlert` maupun dialog peringatan JavaScript).
   - Menambahkan pengecekan backend pada method `addToCart()` dan `checkout()` agar jika parameter ukuran kosong, sistem mengembalikan pesan kesalahan yang sama.

6. **Penyelarasan Skema Kolom Model Pesanan:**
   - Memperbaiki `$allowedFields` pada [app/Models/PesananModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/PesananModel.php) dan payload insert di [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Website/DashboardController.php) agar sesuai 100% dengan skema tabel MySQL `pesanan` (menghapus kolom fiktif `jasa_pengiriman` yang memicu error MySQL 1054).

---

## 2. Berkas-Berkas yang Diubah

| Berkas | Aksi | Peran Utama |
|---|:---:|---|
| [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php) | Modifikasi | Mendaftarkan rute AJAX `POST /dashboard/cart/updateQty`. |
| [app/Controllers/Website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Website/DashboardController.php) | Modifikasi | Implementasi `updateQty()`, refaktor `proses_pesanan()` (Anti-Tampering & Stock Decrement DB Transaction), validasi ukuran di `addToCart()` dan `checkout()`. |
| [app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php) | Modifikasi | Desain monokrom brutalist, tombol kuantitas dinamis AJAX, teks baku *"KERANJANG MASIH KOSONG"* dan tombol *"MULAI BELANJA"*. |
| [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php) | Modifikasi | Penghapusan tuntas QR dummy eksternal lama dan styling tombol *"PLACE ORDER NOW"* persegi hitam tegas. |
| [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) | Modifikasi | Penyeragaman teks peringatan ukuran menjadi *"Pilih ukuran terlebih dahulu"*. |
| [app/Models/PesananModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/PesananModel.php) | Modifikasi | Penyelarasan kolom `$allowedFields` dengan tabel basis data `pesanan`. |
| [docs/plans/06-keranjang-checkout.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/06-keranjang-checkout.md) | Modifikasi | Pembaruan status seluruh tugas (T06-01 s/d T06-06) dan Definition of Done menjadi SELESAI. |
| [docs/plans/00-INDEX.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/00-INDEX.md) | Modifikasi | Pembaruan status modul 06 di tabel indeks menjadi `SELESAI`. |

---

## 3. Hasil Pengujian Black Box

Seluruh pengujian fungsional dan keamanan dijalankan melalui skrip verifikasi otomatis dan menghasilkan kelulusan 100%:

| ID Uji | Skenario Pengujian | Masukan | Hasil Diharapkan | Status |
|---|---|---|---|:---:|
| **TC-CHK-01** | Beli langsung / Tambah cart tanpa pilih ukuran | Detail produk dibuka, klik "BUY NOW" tanpa pilih radio ukuran | Peringatan alert/toast baku: *"Pilih ukuran terlebih dahulu"*, form dicegah submit. | **PASS** |
| **TC-CHK-02** | Tambah kuantitas di keranjang belanja | Kaos qty 1 di keranjang, klik tombol `+` | Qty bertambah menjadi 2, subtotal dan grand total dihitung ulang via AJAX secara instan. | **PASS** |
| **TC-CHK-03** | Keranjang belanja kosong | Sesi keranjang dibersihkan, buka `/dashboard/cart` | Tampil pesan *"KERANJANG MASIH KOSONG"* dan tombol *"MULAI BELANJA"*. | **PASS** |
| **TC-CHK-04** | Validasi formulir checkout | Checkout dengan alamat / penerima kosong | Validasi HTML5 dan backend menolak, kolom alamat wajib diisi. Seksi QR dummy lama terbukti bersih total. | **PASS** |
| **TC-CHK-05** | Uji coba manipulasi harga (*Anti Price-Tampering*) | Client mengirimkan payload JSON dimanipulasi `price: 100` untuk produk seharga Rp 130.000 | Backend menolak nilai kiriman client, mengambil harga resmi DB (termasuk diskon promo), dan menyimpan harga resmi ke `pesanan_detail`. | **PASS** |
| **TC-CHK-06** | Pengurangan stok otomatis dalam transaksi DB | Checkout 2 pcs produk berstok 10 | Stok produk pada tabel `produk` berkurang menjadi 8 secara otomatis dalam DB transaction. | **PASS** |

---

## 4. Kesimpulan

Modul 06 (Keranjang Belanja & Alur Checkout Aman) telah selesai diimplementasikan 100% sesuai standar arsitektur Street Culture:
1. **Keamanan:** Anti price-tampering aktif penuh, stok terjaga dari inkonsistensi berkat DB Transaction.
2. **Kenyamanan Pengguna:** Pembaruan kuantitas real-time AJAX tanpa reload seluruh halaman.
3. **Kerapian Kode & Desain:** Desain monokrom brutalist konsisten, QR dummy lama terhapus total, siap untuk integrasi Payment Gateway Midtrans (Modul 08).
