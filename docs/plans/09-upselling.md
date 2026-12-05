# 09 — Engine Upselling: Tingkatan Produk & Komparasi Bahan (Modul Inti Skripsi)

## 1. Ringkasan
Modul ini merupakan **inti penelitian skripsi**, yang merancang dan membangun mesin rekomendasi upselling berbasis tingkatan kualitas (*grade tiering*) dan keunggulan bahan pakaian pada brand Street Culture. Sistem menawarkan produk sejenis dengan tingkatan lebih tinggi (Reguler -> Premium -> Eksklusif) lengkap dengan komparasi bahan dan selisih harga tepat pada Halaman Pesanan Selesai. Nilai bisnisnya adalah meningkatkan nilai rata-rata pesanan (*Average Order Value*), mengedukasi konsumen mengenai kualitas bahan streetwear premium, serta mencetak transaksi penjualan baru tanpa membatalkan transaksi yang sudah lunas.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-7 (*Pelanggan: Upselling tingkatan/bahan*), SRS-F-14 (*Admin: Kelola upselling*), UC-P08, UC-A05.
- **Status:** `SELESAI` (Diimplementasikan penuh pada 29 Oktober 2026). Referensi dokumentasi: [docs/implementasi/09-upselling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/09-upselling.md). Status Awal: `BELUM ADA`.

## 3. Dependensi
- **Prasyarat:** Modul 04 (Master Produk, Bahan, & Tingkatan), Modul 06 (Checkout), dan Modul 08 (Pembayaran Midtrans sukses memicu panggung penawaran upselling).
- **Modul Bergantung:** Modul 12 (Laporan & Statistik Owner mengukur efektivitas konversi upselling).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-UPSELL-01]` Aturan Pemilihan Item Jika Pesanan Berisi Banyak Produk (Multi-Item):**
  - *Kondisi:* Pelanggan bisa membeli beberapa produk sekaligus (misal 2 kaos dan 1 celana). Produk mana yang ditawarkan upselling?
  - *Opsi A (Rekomendasi Tech Lead):* Pilih **produk dengan harga tertinggi** yang memiliki relasi upselling aktif dan stoknya mencukupi. Ini memaksimalkan potensi nilai tambah (*highest revenue potential*).
  - *Opsi B:* Tampilkan komparasi tab bertingkat untuk setiap produk yang memenuhi syarat.
  - *Rekomendasi:* Opsi A (lebih fokus, tidak membingungkan pengguna dengan terlalu banyak pilihan).
- **`[KEPUTUSAN-UPSELL-02]` Penanganan Refresh Halaman / Akses Berulang:**
  - *Kondisi:* Pelanggan me-refresh halaman `/order/success/(:id)` atau membuka kembali URL sukses pesanan.
  - *Keputusan Tech Lead:* Gunakan pencatatan sesi / status log `upsell_status` pada pesanan (`offered`, `accepted`, `rejected`). Jika tawaran sudah pernah direspons (diterima atau ditolak), penawaran tidak dimunculkan kembali untuk mencegah *offer spamming*.

## 5. Aktor & Hak Akses
- **Admin:** Mengelola relasi upselling di `/admin/upselling/*` (menentukan produk asal, produk target, bahan pembanding, dan status aktif).
- **Pelanggan:** Menerima atau menolak penawaran upselling di Halaman Pesanan Selesai (`/order/success/(:id)`).
- **Filter:** Rute admin terproteksi `auth:admin`; rute penawaran terproteksi kepemilikan pesanan (`user_id == session('user_id')`).

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Admin*, saya ingin mengatur bahwa Kaos Reguler Cotton 24s dapat ditingkatkan menjadi Kaos Premium Heavyweight 18s dengan rincian keunggulan bahan dan selisih harga Rp 35.000, agar sistem dapat menawarkannya secara otomatis ke pembeli.
  - *Sebagai Pelanggan yang baru saja menyelesaikan pembayaran*, saya ingin melihat tawaran peningkatan ke produk sejenis dengan bahan lebih bagus, agar saya dapat mempertimbangkan untuk memiliki versi premiumnya.
- **Kriteria Penerimaan:**
  - **AC-01:** Given Admin membuka menu kelola upselling, When menambah relasi, Then sistem hanya mengizinkan pemilihan produk target yang memiliki **kategori sejenis** dan **tingkatan lebih tinggi** (`Premium` untuk asal `Reguler`, atau `Eksklusif` untuk asal `Premium`).
  - **AC-02:** Given pesanan `#ORD-001` berstatus lunas diakses di `/order/success/ORD-001`, When halaman dimuat, Then sistem mendeteksi produk yang dibeli dan menampilkan kartu komparasi berdampingan:
    - *Kolom Kiri (Produk yang Dibeli):* Foto, Nama, Bahan Saat Ini (misal *Cotton Combed 24s*), Harga yang dibayar.
    - *Kolom Kanan (Tawaran Upgrade):* Foto Produk Premium, Nama, Bahan Unggulan (misal *Heavyweight 18s 100% Cotton, High Density Print*), Harga Produk Premium, dan Badge Selisih Harga (`+ Rp 35.000`).
  - **AC-03:** Given pelanggan menekan tombol `"Tidak, Terima Kasih"` (menolak tawaran), When diklik, Then kartu penawaran tertutup, pesanan `#ORD-001` **tetap lunas dan tidak berubah sama sekali**, serta status penolakan dicatat di database analitik (`rejected`).
  - **AC-04:** Given pelanggan menekan tombol `"Tingkatkan Pesanan (Beli Versi Premium)"` (menerima tawaran), When dikonfirmasi, Then sistem:
    1. Membuat record transaksi pesanan baru terpisah (`#ORD-002`) untuk produk upselling tersebut.
    2. Mengisi otomatis (*pre-fill*) alamat pengiriman dan nomor kontak pelanggan dari pesanan sebelumnya.
    3. Membuka jendela pembayaran Midtrans Snap baru untuk melunasi `#ORD-002`.
    4. Pesanan awal `#ORD-001` tetap tercatat lunas dan tetap diproses pengirimannya.
  - **AC-05:** Given produk yang dibeli tidak memiliki konfigurasi upselling, atau stok produk target upselling sedang habis (`stok = 0`), When halaman pesanan selesai dimuat, Then seksi penawaran upselling otomatis disembunyikan (*graceful degradation*).

## 7. Aturan Bisnis Inti (Skripsi)
1. **Prinsip Produk Sejenis:** Kaos hanya boleh di-upsell ke Kaos; Celana hanya ke Celana; Aksesoris ke Aksesoris.
2. **Prinsip Tingkatan Kualitas:**
   - Produk Asal `Reguler` -> Target `Premium` atau `Eksklusif`.
   - Produk Asal `Premium` -> Target `Eksklusif`.
   - Produk Asal `Eksklusif` -> Tidak memiliki upselling.
3. **Penyajian Informasi Bahan:** Wajib memuat perbedaan material secara jelas (misal: ketebalan gramasi kain, teknik sablon plastisol, keaslian bahan).
4. **Independensi Transaksi:** Penolakan maupun penerimaan upselling **DILARANG MENGUBAH / MEMBATALKAN** pesanan awal yang telah lunas. Penerimaan selalu menghasilkan transaksi baru terpisah.

## 8. Perubahan Data
- **Tabel Baru `produk_upsell` (Konfigurasi Admin):**
  ```sql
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
  ```
- **Tabel Baru `upsell_log` (Pencatatan Analitik & Pengukuran Efektivitas):**
  ```sql
  CREATE TABLE IF NOT EXISTS `upsell_log` (
    `id` INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
    `pesanan_asal_id` INT(11) NOT NULL,
    `pesanan_baru_id` INT(11) NULL,
    `produk_upsell_id` INT(11) NOT NULL,
    `user_id` INT(11) NOT NULL,
    `status` ENUM('offered','accepted','rejected') DEFAULT 'offered',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `responded_at` DATETIME NULL,
    FOREIGN KEY (`pesanan_asal_id`) REFERENCES `pesanan`(`id`) ON DELETE CASCADE
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
  ```

## 9. Rancangan Teknis
- **Model Baru:**
  - `App\Models\ProdukUpsellModel`
  - `App\Models\UpsellLogModel`
- **Rute:**
  - `GET /order/success/(:num)` -> `Website\DashboardController::orderSuccess/$1`
  - `POST /upsell/respond` -> `Website\DashboardController::respondUpsell` (Aksi Terima / Tolak via AJAX, Filter: `csrf`)
  - `GET /admin/upselling` -> `Admin\UpsellingController::index`
  - `POST /admin/upselling/store` -> `Admin\UpsellingController::store`
  - `GET /admin/upselling/delete/(:num)` -> `Admin\UpsellingController::delete/$1`
- **Diagram Alur Logika Eksekusi Upselling:**
  ```mermaid
  graph TD
      A[Pelanggan Buka /order/success/ORD-001] --> B{Pesanan Berstatus Lunas?}
      B -- Tidak --> C[Redirect ke Riwayat Pesanan]
      B -- Ya --> D{Cek Log: Sudah Pernah Direspons?}
      D -- Ya --> E[Tampilkan Rincian Pesanan Biasa]
      D -- Tidak --> F{Ada Rekomendasi Upsell Aktif & Stok > 0?}
      F -- Tidak --> E
      F -- Ya --> G[Catat Log: status = 'offered']
      G --> H[Tampilkan Modal Komparasi Bahan & Selisih Harga]
      H --> I{Aksi Pelanggan}
      I -- Klik 'Abaikan' --> J[Update Log: status = 'rejected']
      J --> E
      I -- Klik 'Tingkatkan' --> K[Update Log: status = 'accepted']
      K --> L[Generate Pesanan Baru ORD-002]
      L --> M[Buka Midtrans Snap untuk ORD-002]
  ```

## 10. Rancangan Antarmuka
- **Admin Area (`/admin/upselling`):**
  - Tabel Relasi Upselling: Produk Asal (Reguler), Produk Target (Premium/Eksklusif), Spesifikasi Bahan, Selisih Harga, Status Toggle Aktif, dan Aksi Hapus.
  - Modal Tambah: Dropdown Produk Asal (otomatis memfilter produk kategori sama untuk dropdown target), input textarea keunggulan material kain/sablon.
- **Kartu Komparasi Upselling di Halaman Pesanan Selesai (`/order/success/(:id)`):**
  - Desain layout komparasi 2 kolom monokrom bergaya editorial:
  ```
  +-------------------------------------------------------------------------------------------------+
  |                                 TINGKATKAN GAYA STREETWEAR ANDA                                 |
  |             Dapatkan produk sejenis dengan kualitas bahan dan eksklusivitas lebih tinggi        |
  +-------------------------------------------------------------------------------------------------+
  | [PRODUK YANG ANDA BELI]                        | [PILIHAN TINGKATAN LEBIH TINGGI] (PREMIUM)     |
  | Gambar Produk Reguler                          | Gambar Produk Premium                          |
  | Nama: Kaos "Homies" Reguler                    | Nama: Kaos "Homies" Heavyweight Limited        |
  | Bahan: Cotton Combed 24s                       | Bahan: Heavyweight 18s Cotton USA (Super Tebal)|
  | Sablon: Rubber Standard                        | Sablon: High Density Plastisol Printed         |
  | Harga: Rp 130.000 (Lunas)                      | Harga: Rp 165.000                              |
  | Status: Pesanan Anda Sedang Diproses           | Selisih Bayar: + Rp 35.000                     |
  +-------------------------------------------------------------------------------------------------+
  |        [ TIDAK, TERIMA KASIH ]                 |        [ TINGKATKAN KE VERSI PREMIUM ]         |
  +-------------------------------------------------------------------------------------------------+
  ```
  - Tombol Batal/Abaikan: `.btn-sc-outline` (persegi transparan border hitam).
  - Tombol Terima: `.btn-sc-solid` (persegi hitam pekat teks putih tebal).

## 11. Keamanan & Validasi
- **Validasi Kepemilikan:** Endpoint `/order/success/(:id)` dan `/upsell/respond` memvalidasi bahwa `pesanan.user_id === session('user_id')` (mencegah IDOR).
- **Integritas Harga Baru:** Total pesanan baru untuk upselling diambil langsung dari selisih atau harga produk target di database, bukan dari input form browser.
- **CSRF Token:** Wajib aktif pada pemanggilan AJAX `/upsell/respond`.

## 12. Tugas Implementasi
- [x] **T09-01:** Buat migrasi tabel `produk_upsell` dan `upsell_log`.
- [x] **T09-02:** Buat model `App\Models\ProdukUpsellModel` dan `App\Models\UpsellLogModel`.
- [x] **T09-03:** Buat controller `App\Controllers\Admin\UpsellingController` dan tampilan kelola upselling di [app/Views/admin/upselling/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/upselling/index.php).
- [x] **T09-04:** Buat logika pencarian produk upselling relevan di `DashboardController::orderSuccess` [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php).
- [x] **T09-05:** Rancang komponen kartu komparasi visual di [app/Views/website/order_success.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/order_success.php).
- [x] **T09-06:** Buat method `respondUpsell()` di `DashboardController` untuk menangani aksi tolak (update log) dan aksi terima (generate order baru + panggil Midtrans Snap).
- [x] **T09-07:** Uji coba skenario lengkap: terima upselling -> bayar order baru; dan tolak upselling -> order lama tetap aman.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-UPS-01** | Admin konfigurasi upselling valid | Produk reguler & premium ada | Hubungkan Kaos Reguler -> Kaos Premium, selisih Rp 35.000 | Konfigurasi tersimpan, status aktif, muncul di tabel admin upselling. | Normal |
| **TC-UPS-02** | Validasi tingkat produk tidak valid | Produk sama | Hubungkan Kaos Premium -> Kaos Reguler | Sistem menolak simpan: "Tingkatan target harus lebih tinggi dari asal." | Negatif |
| **TC-UPS-03** | Muncul kartu penawaran pasca bayar | Order lunas memuat produk reguler | Pelanggan diarahkan ke `/order/success/{id}` | Muncul kartu komparasi bahan reguler vs premium dan selisih harga. | Normal |
| **TC-UPS-04** | Pelanggan menolak penawaran upselling | Modal komparasi terbuka | Klik "Tidak, Terima Kasih" | Modal tertutup, status log = 'rejected', pesanan awal tetap lunas tak berubah. | Normal |
| **TC-UPS-05** | Pelanggan menerima penawaran upselling | Modal komparasi terbuka | Klik "Tingkatkan ke Versi Premium" | Log dicatat 'accepted', terbuat pesanan baru terpisah di DB, Midtrans Snap terbuka. | Normal |
| **TC-UPS-06** | Kasus produk tanpa tingkatan lebih tinggi | Membeli Kaos Eksklusif | Masuk ke `/order/success/{id}` | Halaman sukses tampil normal tanpa penawaran upselling. | Alternatif |
| **TC-UPS-07** | Kasus stok produk upselling habis | Kaos Premium stok = 0 | Masuk ke `/order/success/{id}` | Penawaran upselling otomatis tidak dimunculkan. | Alternatif |

## 14. Definition of Done
- [x] Admin dapat mengonfigurasi relasi upselling dan bahan komparatif.
- [x] Halaman pesanan selesai menampilkan kartu komparasi visual bahan dan harga.
- [x] Penolakan tidak merusak status pesanan awal.
- [x] Penerimaan menciptakan transaksi baru terpisah yang terhubung ke Midtrans Snap.
- [x] Seluruh aksi penawaran tercatat di tabel `upsell_log` untuk bahan laporan Owner.

## 15. Risiko & Opsional
- **Risiko:** Pelanggan merasa terganggu jika penawaran terasa memaksa (*aggressive sales*).
- **Mitigasi:** Tombol penolakan dibuat jelas, sopan (*"Tidak, Terima Kasih"*), dan penawaran hanya muncul satu kali pasca pembayaran.
- **Opsional:** Statistik A/B testing rasio konversi per jenis produk upselling.
