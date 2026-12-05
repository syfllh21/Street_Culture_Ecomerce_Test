# 06 — Keranjang Belanja & Alur Checkout Aman

## 1. Ringkasan
Modul ini mengelola penampungan barang belanjaan sementara pada sesi keranjang pengguna, pembaruan kuantitas secara dinamis, serta formulir checkout pemesanan pakaian yang aman dari manipulasi harga client-side (*anti price-tampering*). Nilai bisnisnya adalah memberikan kemudahan transaksi multi-item maupun pembelian langsung (*instant buy*) dengan integritas data pesanan yang terlindungi secara ketat.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-5, UC-P04, UC-P05.
- **Status:** `SELESAI (IMPLEMENTED)` — Lihat [Laporan Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/06-keranjang-checkout.md).
- **Status Awal:** `SEBAGIAN` pada [app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) (tombol kuantitas di cart mati, harga checkout rawan tampering), [app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php), dan [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php).

## 3. Dependensi
- **Prasyarat:** Modul 01 (Layout), Modul 02 (Auth Pelanggan), Modul 04 (Produk), dan Modul 05 (Diskon).
- **Modul Bergantung:** Modul 08 (Pembayaran Midtrans menerima order yang dibuat di modul ini), Modul 09 (Upselling dipicu setelah order ini lunas), Modul 10 (Pesanan & Resi).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-CHK-01]` Dukungan Alur Checkout:**
  - *Kondisi:* Skripsi menguji checkout langsung 1 produk, namun fitur keranjang belanja juga ada.
  - *Keputusan Tech Lead:* Sistem mendukung **KEDUA SKENARIO**:
    1. *Beli Sekarang (Single-Item Instant Checkout):* Dari detail produk langsung klik "BUY NOW" -> form checkout terisi 1 item.
    2. *Keranjang Belanja (Multi-Item Cart Checkout):* Masuk keranjang -> lanjut belanja produk lain -> buka `/dashboard/cart` -> klik "PROCEED TO CHECKOUT".

## 5. Aktor & Hak Akses
- **Pelanggan (`user`):** Wajib login untuk menambah keranjang, mengakses `/dashboard/cart`, dan memproses `/dashboard/checkout`.
- **Tamu:** Jika menekan "BUY NOW" atau "Tambah ke Keranjang", diarahkan login terlebih dahulu dengan menyimpan `redirect_url`.
- **Filter:** `auth:user`.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Pelanggan*, saya ingin mengubah jumlah pakaian di keranjang belanja dengan tombol `+` dan `-`, agar saya dapat menyesuaikan jumlah pesanan tanpa repot.
  - *Sebagai Pelanggan*, saya ingin mengisi data penerima dan alamat pengiriman saat checkout, agar paket streetwear saya dikirim ke lokasi yang tepat.
- **Kriteria Penerimaan:**
  - **AC-01:** Given item di keranjang belanja, When pelanggan mengklik tombol `+` atau `-`, Then kuantitas item diperbarui via AJAX, stok dicek, dan subtotal serta total belanja langsung dihitung ulang.
  - **AC-02:** Given kuantitas item bernilai 1 dan pelanggan menekan tombol `-`, Then sistem menampilkan konfirmasi hapus item; jika dikonfirmasi, item dihapus dari keranjang.
  - **AC-03:** Given keranjang belanja tidak memiliki item, When halaman `/dashboard/cart` dibuka, Then tampil pesan baku: *"Keranjang masih kosong"* dan tombol checkout dinonaktifkan.
  - **AC-04:** Given pelanggan memilih produk tanpa mencentang ukuran (S/M/L/XL), When tombol "BUY NOW" ditekan, Then sistem mencegah submit dan menampilkan pesan: *"Pilih ukuran terlebih dahulu"*.
  - **AC-05:** Given form checkout disubmit, When backend mengeksekusi `proses_pesanan()`, Then sistem **mengecek harga asli/diskon langsung dari database** per produk ID, menghitung ulang total bayar secara independen, dan **menolak harga kiriman dari browser client**.
  - **AC-06:** Given kuantitas produk checkout melebihi sisa stok di database, When checkout diproses, Then transaksi dibatalkan dengan pesan: *"Maaf, stok produk [Nama Produk] tidak mencukupi"*.

## 7. Aturan Bisnis
- Form checkout wajib diisi lengkap: Nama Penerima, Nomor WhatsApp/Telepon, Kota Tujuan, dan Alamat Lengkap.
- Snapshot item pesanan (nama produk, gambar, harga final saat beli, ukuran, kuantitas) wajib disalin permanen ke tabel `pesanan_detail`.
- Begitu pesanan berhasil dibuat, status awal pesanan adalah `'pending'` (belum dibayar), keranjang belanja dibersihkan (`session()->remove('cart')`), dan sistem langsung mengarahkan ke pembayaran Midtrans Snap (Modul 08).

## 8. Perubahan Data
- **Tabel `pesanan`:**
  - Memanfaatkan kolom `midtrans_order_id` dan `midtrans_snap_token` yang ditambahkan pada migrasi.
  - Kolom status enum default: `'pending'`.
- **Tabel `pesanan_detail`:**
  - Tetap menggunakan skema snapshot: `pesanan_id`, `produk_name`, `gambar`, `harga`, `qty`, `size`.
- **Pengurangan Stok:** Stok produk pada tabel `produk` dikurangi sejumlah `qty` pesanan di dalam transaksi database (`$this->db->transStart()`).

## 9. Rancangan Teknis
- **Rute:**
  - `GET /dashboard/cart` -> `Website\DashboardController::cart`
  - `POST /dashboard/addToCart` -> `Website\DashboardController::addToCart`
  - `POST /dashboard/cart/updateQty` -> `Website\DashboardController::updateQty` (Rute Baru AJAX)
  - `GET /dashboard/cart/remove/(:num)` -> `Website\DashboardController::removeFromCart/$1`
  - `MATCH ['get', 'post'] /dashboard/checkout` -> `Website\DashboardController::checkout`
  - `POST /dashboard/proses_pesanan` -> `Website\DashboardController::proses_pesanan` (Filter: `csrf`)
- **Backend Anti-Tampering Logic ([app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php)):**
  ```php
  // Ambil hanya ID produk, ukuran, dan qty dari POST request
  $orderTotal = 0;
  $verifiedItems = [];
  foreach ($rawItems as $item) {
      $prod = $this->produkModel->find($item['product_id']);
      if (!$prod || $prod['stok'] < $item['qty']) {
          throw new \Exception("Stok produk {$prod['nama_produk']} tidak mencukupi.");
      }
      // Dapatkan harga resmi (termasuk cek diskon aktif dari Modul 05)
      $pricing = $this->produkModel->getHargaFinal($prod['id'], $prod['harga']);
      $unitPrice = $pricing['harga_final'];
      $orderTotal += ($unitPrice * $item['qty']);
      
      $verifiedItems[] = [
          'product_id' => $prod['id'],
          'name'       => $prod['nama_produk'],
          'price'      => $unitPrice,
          'qty'        => (int)$item['qty'],
          'size'       => $item['size'],
          'img'        => $prod['gambar']
      ];
  }
  ```

## 10. Rancangan Antarmuka
- **Halaman Keranjang ([app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php)):**
  - Tabel ringkas monokrom: Foto Produk (thumbnail 80x80), Nama & Ukuran, Kontrol Kuantitas (`[-] Qty [+]`), Total Harga baris, dan Ikon Hapus (*trash*).
  - Seksi Bawah: Subtotal, Estimasi Ongkir (Flat / Konfirmasi), Grand Total dengan tipografi tebal, dan tombol kotak hitam `"PROCEED TO CHECKOUT"`.
  - Empty State: Ikon tas belanja kosong + Teks tebal: *"Keranjang masih kosong"* + Tombol outline *"Mulai Belanja"*.
- **Halaman Checkout ([app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php)):**
  - Kolom Kiri: Formulir data penerima (Nama, No. WhatsApp, Kota, Alamat Lengkap).
  - Kolom Kanan: Ringkasan pesanan, rincian produk, total bayar, dan tombol `"PLACE ORDER NOW"`.
  - **Hapus tuntas:** Seksi QR dummy eksternal lama di [checkout.php:L250-L267](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L250-L267).

## 11. Keamanan & Validasi
- **Anti Price-Tampering:** Backend tidak pernah mempercayai parameter harga yang dikirim dari browser.
- **Proteksi Transaksi Bersamaan (Concurrency / Race Condition):** Gunakan database transaction (`$this->db->transStart()` dan `transComplete()`).
- **CSRF Token:** Wajib aktif pada form checkout.

## 12. Tugas Implementasi
- [x] **T06-01:** Buat method `updateQty()` di [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) dan pasang event listener AJAX pada tombol `+` dan `-` di [cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php).
- [x] **T06-02:** Sesuaikan teks kondisi kosong di [cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php) menjadi *"Keranjang masih kosong"*.
- [x] **T06-03:** Refactor `proses_pesanan()` di [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) untuk memvalidasi ulang harga dan stok langsung dari database (Anti-Tampering).
- [x] **T06-04:** Hapus seluruh blok QR dummy lama dari [checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php).
- [x] **T06-05:** Tambahkan validasi kelengkapan alamat pengiriman dan pesan peringatan ukuran *"Pilih ukuran terlebih dahulu"*.
- [x] **T06-06:** Kurangi stok produk master saat pesanan berhasil disimpan di dalam transaksi DB.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-CHK-01** | Beli langsung tanpa pilih ukuran | Detail produk dibuka | Klik "BUY NOW" tanpa pilih radio ukuran | Peringatan alert/toast: "Pilih ukuran terlebih dahulu", form batal submit. | Negatif |
| **TC-CHK-02** | Tambah kuantitas di keranjang | Kaos qty 1 di keranjang | Klik tombol `+` | Kuantitas berubah jadi 2, grand total terhitung ulang via AJAX. | Normal |
| **TC-CHK-03** | Keranjang kosong | Sesi cart dibersihkan | Buka `/dashboard/cart` | Tampil pesan "Keranjang masih kosong" dan tombol checkout nonaktif. | Alternatif |
| **TC-CHK-04** | Form checkout kosong | Di halaman checkout | Submit dengan alamat kosong | Validasi HTML5/CI4 menolak, kolom alamat wajib diisi. | Negatif |
| **TC-CHK-05** | Uji coba price tampering | Keranjang kaos Rp 130.000 | Mengubah JSON POST harga menjadi Rp 100 via proxy/script | Backend menolak manipulasi, pesanan di DB tetap tercatat Rp 130.000. | Negatif / Keamanan |

## 14. Definition of Done
- [x] Tombol `+` dan `-` pada keranjang belanja berfungsi dinamis.
- [x] Pesan "Keranjang masih kosong" dan "Pilih ukuran terlebih dahulu" diterapkan persis.
- [x] Backend checkout memverifikasi harga resmi DB (kebal tampering).
- [x] Gambar QR dummy lama dihapus dari halaman checkout.
- [x] Stok produk berkurang otomatis saat pesanan dibuat.

## 15. Risiko & Opsional
- **Risiko:** Pelanggan checkout tetapi tidak pernah membayar di payment gateway, menyebabkan stok terkunci.
- **Mitigasi:** Atur masa kadaluwarsa transaksi di Midtrans (misal 24 jam), dan kembalikan stok (*restock*) jika webhook mengirim status `expire`.
- **Opsional:** Fitur catatan pesanan opsional untuk penjual.
