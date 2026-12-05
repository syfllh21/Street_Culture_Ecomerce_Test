# 08 — Integrasi Gerbang Pembayaran Digital (Midtrans Payment Gateway)

## 1. Ringkasan
Modul ini mengintegrasikan layanan payment gateway Midtrans (Snap API) untuk memfasilitasi transaksi pembayaran digital yang sah dan instan (QRIS resmi Bank Indonesia, Virtual Account BCA/BNI/BRI/Mandiri, serta GoPay/ShopeePay), menggantikan sistem QR statis eksternal dan unggah struk manual. Nilai bisnisnya adalah mengotomatisasi konfirmasi pelunasan secara *real-time* via Webhook dalam hitungan detik, menghilangkan beban verifikasi manual admin, dan meniadakan risiko struk transfer palsu.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-9, SRS-F-17 (Admin: Verifikasi Status Pembayaran Gateway), UC-P06, UC-A08, SRS-NF-01, SRS-NF-02.
- **Status:** `SELESAI` (Diimplementasikan penuh pada 29 Oktober 2026). Referensi dokumentasi: [docs/implementasi/08-pembayaran-midtrans.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/08-pembayaran-midtrans.md). Status Awal: `MENYIMPANG` di [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php).

## 3. Dependensi
- **Prasyarat:** Modul 06 (Checkout & Pembuatan Pesanan).
- **Modul Bergantung:** Modul 09 (Upselling dipicu setelah status pesanan lunas dari modul ini), Modul 10 (Pesanan & Resi memantau status pesanan), Modul 12 (Laporan Owner hanya menghitung pesanan yang berstatus lunas dari gateway).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-PAY-01]` Metode Integrasi Antarmuka Midtrans:**
  - *Opsi A (Rekomendasi Tech Lead):* **Midtrans Snap Popup (Modal In-Page)**. Pengguna tetap berada di situs Street Culture, jendela Snap muncul sebagai overlay popup, dan saat pembayaran selesai langsung diarahkan ke Halaman Pesanan Selesai (`/order/success/(:id)`).
  - *Opsi B:* Midtrans Snap Redirect (Pengguna dialihkan ke halaman hosted payment Midtrans).
  - *Rekomendasi:* Opsi A (lebih mulus untuk retensi pengalaman pengguna).
- **`[KEPUTUSAN-PAY-02]` Peran Verifikasi Manual Admin:**
  - *Keputusan Tech Lead:* Status pesanan **100% otomatis** diubah oleh webhook Midtrans. Tombol verifikasi manual di admin diubah fungsinya menjadi **"Sinkronisasi Status Gateway" (Fallback Sync)** yang memanggil API `GET /v2/{order_id}/status` Midtrans jika terjadi gangguan jaringan pada webhook.

## 5. Aktor & Hak Akses
- **Pelanggan:** Membayar pesanan melalui jendela Midtrans Snap dan dapat membayar ulang jika status masih pending.
- **Admin:** Melihat status transaksi di `/admin/pesanan` dan dapat memicu tombol sinkronisasi ulang status.
- **Sistem Midtrans:** Mengirimkan HTTP POST webhook callback ke endpoint publik `/api/payment/notification`.
- **Owner:** Read-only (hanya melihat ringkasan omzet pembayaran yang sah).

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Pelanggan*, saya ingin membayar pesanan dengan memindai QRIS atau transfer Virtual Account bank, agar pembayaran terverifikasi otomatis dalam hitungan detik.
  - *Sebagai Pengembang/Admin*, saya ingin status pesanan di database otomatis berubah menjadi 'lunas' saat notifikasi settlement diterima dari Midtrans.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pesanan dibuat dengan total bayar valid, When checkout selesai, Then sistem meminta Snap Token ke Midtrans API dan membuka jendela Snap Popup di browser.
  - **AC-02:** Given pelanggan melakukan transfer via QRIS / VA di sandbox simulator, When Midtrans mengirim webhook ke `/api/payment/notification`, Then sistem memverifikasi `Signature Key` SHA-512; jika cocok dan status adalah `settlement` atau `capture`, Then status pesanan diubah menjadi `'lunas'`.
  - **AC-03:** Given status notifikasi adalah `pending`, When webhook diterima, Then status pesanan tetap `'pending'` (belum dibayar).
  - **AC-04:** Given status notifikasi adalah `expire` atau `cancel`, When webhook diterima, Then status pesanan diubah menjadi `'dibatalkan'` dan stok produk yang sempat terkunci dikembalikan (*restocked*).
  - **AC-05:** Notifikasi webhook wajib menerapkan **idempotensi**: jika notifikasi dengan `order_id` yang sama diterima berulang kali, sistem hanya memproses 1 kali dan mengembalikan HTTP 200 OK.
  - **AC-06:** Given pembayaran lunas, When jendela Snap selesai, Then browser pelanggan dialihkan ke Halaman Pesanan Selesai: `/order/success/(:id)`.

## 7. Aturan Bisnis & Format Data
- Rumus Verifikasi Signature Key Midtrans:
  `SHA512(order_id + status_code + gross_amount + ServerKey) == signature_key`
- Server Key dan Client Key wajib disimpan di `.env`:
  ```ini
  MIDTRANS_SERVER_KEY=SB-Mid-server-XXXXX
  MIDTRANS_CLIENT_KEY=SB-Mid-client-XXXXX
  MIDTRANS_IS_PRODUCTION=false
  MIDTRANS_IS_SANITIZED=true
  MIDTRANS_IS_3DS=true
  ```
- Nomor Order Midtrans diformat unik: `SC-{pesanan_id}-{timestamp}` untuk mencegah benturan order ID jika pelanggan bayar ulang.

## 8. Perubahan Data
- **Tabel `pesanan` (Penambahan Kolom):**
  - `midtrans_order_id` (varchar 100, NULLABLE)
  - `midtrans_snap_token` (varchar 255, NULLABLE)
- **Tabel Baru `transaksi_pembayaran` (Audit Log):**
  ```sql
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
  ```

## 9. Rancangan Teknis & Alur Webhook
- **Library / SDK:**
  - Tambahkan dependensi resmi via composer: `composer require midtrans/midtrans-php` ATAU buat Library wrapper HTTP cURL native CodeIgniter 4 jika ingin tanpa dependensi vendor baru. (Rekomendasi: `composer require midtrans/midtrans-php`).
- **Endpoint Rute:**
  - `POST /api/payment/notification` -> `App\Controllers\PaymentCallbackController::notification` (Bebas filter CSRF!)
  - `GET /dashboard/bayar/(:num)` -> `App\Controllers\Website\DashboardController::bayarUlang/$1`
  - `POST /admin/pesanan/syncPayment/(:num)` -> `App\Controllers\Admin\PesananController::syncPayment/$1`
- **Konfigurasi Pengecualian CSRF di `app/Config/Filters.php`:**
  ```php
  public array $globals = [
      'before' => [
          'csrf' => ['except' => ['api/payment/notification']],
      ],
  ];
  ```

## 10. Rancangan Antarmuka
- **Penggantian Komponen di Checkout:**
  - Hapus seksi QR server dummy.
  - Setelah klik `"PLACE ORDER NOW"`, tombol memunculkan spinner pemuatan dan langsung memanggil `window.snap.pay(snapToken)`.
- **Halaman Sukses Pembayaran Baru (`/order/success/(:id)`):**
  - Banner monokrom: Ikon centang hijau elegan + `"PEMBAYARAN BERHASIL"`.
  - Rincian Nomor Invoice, Metode Pembayaran, dan Total yang Dibayar.
  - **Seksi Penawaran Upselling (Modul 09)** terpasang tepat di bawah rincian sukses.

## 11. Keamanan & Pengujian Lokal
- Validasi Signature Key kriptografis wajib dijalankan sebelum data pesanan diubah.
- **Strategi Pengujian Webhook di Localhost:**
  - Gunakan **Ngrok** (`ngrok http 80` atau port Apache XAMPP) untuk mendapatkan URL publik HTTPS (contoh: `https://abcd-123.ngrok-free.app/api/payment/notification`).
  - Daftarkan URL tersebut di Dashboard Midtrans Simulator / Sandbox Settings.
  - Sediakan controller helper mock untuk pengujian lokal tanpa internet.

## 12. Tugas Implementasi
- [x] **T08-01:** Pasang dependensi Midtrans SDK (`composer require midtrans/midtrans-php`).
- [x] **T08-02:** Buat berkas migrasi tabel `transaksi_pembayaran` dan kolom `midtrans_order_id` di `pesanan`.
- [x] **T08-03:** Tambahkan konfigurasi Midtrans di `.env` dan buat konfigurasi di `app/Config/Midtrans.php`.
- [x] **T08-04:** Buat Service/Library `App\Libraries\MidtransService` untuk inisialisasi konfigurasi dan request Snap Token.
- [x] **T08-05:** Hubungkan `DashboardController::proses_pesanan` untuk menghasilkan Snap Token dan me-return JSON ke browser.
- [x] **T08-06:** Buat Controller `App\Controllers\PaymentCallbackController` untuk menerima webhook Midtrans, verifikasi Signature Key SHA512, dan update status pesanan.
- [x] **T08-07:** Daftarkan rute callback di `Routes.php` dan kecualikan dari proteksi CSRF di `Filters.php`.
- [x] **T08-08:** Buat Halaman Pesanan Selesai [app/Views/website/order_success.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/order_success.php).
- [x] **T08-09:** Buat tombol sinkronisasi status manual di modal detail pesanan Admin sebagai fallback.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-PAY-01** | Buka Snap modal saat checkout | Pesanan baru valid | Klik "Place Order" | Snap modal muncul dengan pilihan metode (QRIS, VA Bank) dan nominal tepat. | Normal |
| **TC-PAY-02** | Webhook status settlement valid | Order pending ada | Webhook JSON status `settlement` dengan Signature Key sah | Status pesanan di DB menjadi `'lunas'`, tercatat di tabel `transaksi_pembayaran`. | Normal |
| **TC-PAY-03** | Webhook dengan signature palsu | Order pending ada | Webhook JSON dengan Signature Key salah | Sistem merespons HTTP 400/403, status pesanan di DB tidak berubah. | Negatif / Keamanan |
| **TC-PAY-04** | Idempotensi webhook ganda | Pesanan sudah lunas | Kirim ulang webhook yang sama | Sistem merespons HTTP 200, tidak ada error atau mutasi data berulang. | Normal |
| **TC-PAY-05** | Webhook status expire/cancel | Order pending ada | Webhook status `expire` | Status pesanan menjadi `'dibatalkan'`, stok produk dikembalikan ke semula. | Alternatif |

## 14. Definition of Done
- [x] Midtrans Snap Popup berhasil memproses transaksi simulator sandbox.
- [x] Webhook otomatis mengubah status pesanan menjadi 'lunas' tanpa campur tangan admin.
- [x] Signature Key diverifikasi ketat secara kriptografis.
- [x] QR dummy eksternal dan upload struk manual berhasil dihilangkan.

## 15. Risiko & Opsional
- **Risiko:** Gangguan koneksi internet di server lokal saat menerima webhook.
- **Mitigasi:** Tombol sinkronisasi status manual di dashboard Admin memanggil status langsung ke server Midtrans.
- **Opsional:** Notifikasi WhatsApp otomatis via Fonnte/Twilio setelah pembayaran lunas.
