# 05 — Manajemen & Penerapan Diskon Produk

## 1. Ringkasan
Modul ini memungkinkan Administrator membuat dan mengelola program potongan harga (persentase maupun nominal) pada produk tertentu dalam periode promosi aktif, serta menayangkan harga coret dan harga promo secara transparan kepada Tamu dan Pelanggan. Nilai bisnisnya adalah memicu daya beli konsumen, mempercepat perputaran stok pakaian, dan meningkatkan konversi penjualan.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-8, SRS-F-15, UC-T04, UC-P09, UC-A06.
- **Status:** `SELESAI` ([Dokumen Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/05-diskon.md)).

## 3. Dependensi
- **Prasyarat:** Modul 02 (Otorisasi Admin) dan Modul 04 (Master Data Produk & Kategori).
- **Modul Bergantung:** Modul 03 (Menampilkan badge diskon di etalase), Modul 06 (Checkout menggunakan harga setelah diskon), Modul 09 (Interaksi harga diskon dengan selisih upselling).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-DISKON-01]` Tipe Penerapan Diskon:**
  - *Opsi A (Rekomendasi Tech Lead):* Diskon langsung terhubung ke produk (*Product-Level Discount*) dengan pilihan persentase (%) atau nominal rupiah (Rp) dan tanggal periode promo (mulai & selesai).
  - *Opsi B:* Diskon berbasis kode voucher/kupon yang diketik pelanggan saat checkout.
  - *Rekomendasi:* Opsi A, sesuai deskripsi SRS-F-8 skripsi: *"Diskon: tampilkan potongan harga pada produk berdiskon di katalog dan detail"*.

## 5. Aktor & Hak Akses
- **Admin:** Hak penuh CRUD program diskon di `/admin/diskon/*`.
- **Tamu / Pelanggan:** Dapat melihat badge promo, harga asli coret, dan harga akhir di katalog dan detail. Tamu diarahkan login jika ingin checkout produk diskon.
- **Owner:** Melihat total transaksi penjualan yang telah terpotong diskon di laporan.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Admin*, saya ingin membuat diskon 20% untuk kaos "Homies" selama 7 hari, agar promosi akhir pekan dapat berjalan otomatis.
  - *Sebagai Pelanggan*, saya ingin melihat harga asli dicoret dan harga akhir promo, agar saya tahu besaran penghematan belanja saya.
- **Kriteria Penerimaan:**
  - **AC-01:** Given produk yang memiliki promo diskon aktif (tanggal saat ini berada di antara `tanggal_mulai` dan `tanggal_selesai`), When produk dimuat di katalog atau detail, Then antarmuka menampilkan harga asli dicoret (~Rp 130.000~), label diskon (misal `-20%`), dan harga akhir (Rp 104.000).
  - **AC-02:** Given periode promo telah berakhir, When produk dimuat, Then harga otomatis kembali normal tanpa tindakan manual dari admin.
  - **AC-03:** Given pelanggan menambahkan produk berdiskon ke keranjang dan checkout, When order diproses, Then harga pesanan menggunakan **harga setelah diskon**, dan nilai ini **disimpan sebagai snapshot** di `pesanan_detail.harga`.
  - **AC-04:** Given tamu yang belum login menekan tombol beli pada produk diskon, When diproses, Then sistem mengarahkan tamu ke halaman login/register dengan flash info: *"Silakan login terlebih dahulu untuk melakukan pembelian"*.

## 7. Aturan Bisnis & Interaksi dengan Upselling
- Nilai diskon persentase harus antara 1% hingga 100%.
- Nilai diskon nominal tidak boleh melebihi atau sama dengan harga asli produk (harga akhir minimal Rp 1.000).
- **Aturan Interaksi Diskon vs Upselling (Modul 09):**
  - Jika produk awal yang dibeli pelanggan berdiskon, penawaran upselling produk bertingkat lebih tinggi tetap mengacu pada **harga resmi produk upselling**, dan perbandingan yang ditampilkan adalah:
    `Selisih Bayar = Harga Produk Upsell - Harga Akhir yang Dibayar Pelanggan pada Pesanan Awal`.
  - Hal ini menjamin transparansi biaya tambahan yang harus dibayarkan pelanggan saat menyetujui transaksi baru upselling.

## 8. Perubahan Data
- **Tabel Baru `diskon`:**
  ```sql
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
  ```
- **Tabel Relasi `diskon_produk`:**
  ```sql
  CREATE TABLE IF NOT EXISTS `diskon_produk` (
    `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `diskon_id` INT(11) NOT NULL,
    `produk_id` INT(11) NOT NULL,
    FOREIGN KEY (`diskon_id`) REFERENCES `diskon`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`produk_id`) REFERENCES `produk`(`id`) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
  ```

## 9. Rancangan Teknis
- **Model Baru:**
  - `App\Models\DiskonModel` (`table = 'diskon'`, `$allowedFields = ['nama_promo', 'tipe_diskon', 'nilai_diskon', 'tanggal_mulai', 'tanggal_selesai', 'is_active']`).
- **Helper / Method Kalkulasi Diskon di Model Produk ([App\Models\ProdukModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php)):**
  ```php
  public function getHargaFinal($produkId, $hargaAsli) {
      $today = date('Y-m-d');
      $diskon = $this->db->table('diskon_produk dp')
          ->join('diskon d', 'd.id = dp.diskon_id')
          ->where('dp.produk_id', $produkId)
          ->where('d.is_active', 1)
          ->where('d.tanggal_mulai <=', $today)
          ->where('d.tanggal_selesai >=', $today)
          ->get()->getRowArray();
      
      if (!$diskon) {
          return ['is_diskon' => false, 'harga_final' => (int)$hargaAsli, 'potongan' => 0];
      }
      
      $potongan = ($diskon['tipe_diskon'] === 'persen') 
          ? round($hargaAsli * ($diskon['nilai_diskon'] / 100))
          : $diskon['nilai_diskon'];
          
      $hargaFinal = max(1000, $hargaAsli - $potongan);
      return [
          'is_diskon'   => true,
          'nama_promo'  => $diskon['nama_promo'],
          'tipe'        => $diskon['tipe_diskon'],
          'nilai'       => $diskon['nilai_diskon'],
          'potongan'    => $potongan,
          'harga_asli'  => (int)$hargaAsli,
          'harga_final' => $hargaFinal
      ];
  }
  ```
- **Rute Admin Diskon:**
  - `GET /admin/diskon` -> `Admin\DiskonController::index`
  - `POST /admin/diskon/store` -> `Admin\DiskonController::store`
  - `GET /admin/diskon/delete/(:num)` -> `Admin\DiskonController::delete/$1`

## 10. Rancangan Antarmuka
- **Admin Antarmuka (`/admin/diskon`):**
  - Tabel program diskon aktif: Nama Promo, Produk Terhubung, Nilai Diskon, Periode Aktif, Status (Aktif/Nonaktif), dan Tombol Hapus.
  - Form Modal Tambah Diskon: Input nama promo, pilih tipe (Persentase % / Nominal Rp), input nilai, input tanggal mulai & selesai, dan multi-select produk target.
- **Etalase Publik (Katalog & Detail Produk):**
  - Kartu produk diskon memiliki badge label monokrom di sudut kanan atas: `SALE 20%`.
  - Format harga: `<span class="text-muted text-decoration-line-through me-2">Rp 130.000</span> <span class="fw-bold text-dark">Rp 104.000</span>`.

## 11. Keamanan & Validasi
- Validasi rentang tanggal: `tanggal_selesai` tidak boleh lebih awal dari `tanggal_mulai`.
- Otorisasi rute dikunci khusus `auth:admin`.

## 12. Tugas Implementasi
- [x] **T05-01:** Buat migrasi SQL tabel `diskon` dan `diskon_produk`.
- [x] **T05-02:** Buat model `App\Models\DiskonModel`.
- [x] **T05-03:** Buat controller `App\Controllers\Admin\DiskonController` beserta view admin [app/Views/admin/diskon/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/diskon/index.php).
- [x] **T05-04:** Daftarkan rute admin diskon di [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php).
- [x] **T05-05:** Tambahkan helper kalkulasi diskon di `ProdukModel` dan integrasikan ke view katalog [catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php) & [product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php).
- [x] **T05-06:** Pastikan proses checkout di Modul 06 menggunakan harga akhir diskon dan menyimpan snapshot ke database.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-DISC-01** | Tambah diskon persentase valid | Login Admin | Promo: "Mid Year Sale", Tipe: Persen, Nilai: 20, Produk: ID 39, Tanggal: Aktif | Diskon tersimpan, produk ID 39 di katalog menampilkan harga Rp 104.000 dan coret Rp 130.000. | Normal |
| **TC-DISC-02** | Validasi tanggal kadaluwarsa | Diskon tgl selesai kemarin | Buka detail produk | Harga kembali normal Rp 130.000 tanpa badge diskon. | Normal |
| **TC-DISC-03** | Pembelian produk diskon oleh tamu | Tamu klik Beli pada produk diskon | Klik tombol BUY NOW | Tamu diarahkan ke login, setelah login diarahkan ke checkout dengan harga diskon. | Normal |

## 14. Definition of Done
- [x] Tabel `diskon` dan `diskon_produk` terpasang tanpa merusak data existing.
- [x] Admin dapat membuat promo diskon dan memilih produk target.
- [x] Harga coret dan badge diskon tampil rapi di katalog publik dan detail produk.
- [x] Snapshot harga setelah diskon tersimpan di pesanan.

## 15. Risiko & Opsional
- **Risiko:** 1 produk masuk dalam 2 program diskon yang berbeda secara bersamaan.
- **Mitigasi:** Validasi di `DiskonController` agar 1 produk hanya dapat terdaftar pada 1 program promo aktif dalam rentang tanggal yang sama.
- **Opsional:** Flash sale countdown timer.
