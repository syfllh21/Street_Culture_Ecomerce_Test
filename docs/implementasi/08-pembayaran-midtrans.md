# Dokumen Implementasi: Modul 08 — Integrasi Gerbang Pembayaran Digital (Midtrans Payment Gateway)

- **Modul:** 08 — Integrasi Gerbang Pembayaran Digital (Midtrans Payment Gateway)
- **Referensi Rencana:** [docs/plans/08-pembayaran-midtrans.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/08-pembayaran-midtrans.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + Midtrans PHP SDK (Snap API & Webhook HTTP Callback) + Inter Typography / Brutalist Monochrome CSS
- **Tanggal Penyelesaian:** 29 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 08 berhasil mentransformasi alur pembayaran Street Culture dari sistem manual transfer & unggah bukti struk foto menjadi gerbang pembayaran digital otomatis berskala enterprise berbasis Midtrans Snap:

1. **Instalasi Midtrans PHP SDK & Dependensi (T08-01):**
   - Memasang pustaka resmi `midtrans/midtrans-php` via Composer.
   - Mengonfigurasi dependensi autoload dan menambahkan *safety fallback inclusion* pada wrapper service untuk memastikan seluruh pustaka Midtrans (`Config`, `Snap`, `Transaction`, `Sanitizer`) dimuat secara konsisten.

2. **Migrasi Basis Data & Model (T08-02):**
   - Menjalankan migrasi `2026-10-29-030806_CreateMidtransPaymentTables.php`:
     - Menambahkan kolom `midtrans_order_id` (VARCHAR 100 NULLABLE) dan `midtrans_snap_token` (VARCHAR 255 NULLABLE) pada tabel `pesanan`.
     - Membuat tabel baru `transaksi_pembayaran` sebagai audit log histori webhook/callback (`pesanan_id`, `midtrans_order_id`, `midtrans_transaction_id`, `payment_type`, `gross_amount`, `transaction_status`, `settlement_time`, `raw_response`, `created_at`).
   - Memperbarui [app/Models/PesananModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/PesananModel.php) dengan field baru dan timestamps `created_at` / `updated_at`.
   - Membuat model baru [app/Models/TransaksiPembayaranModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/TransaksiPembayaranModel.php).

3. **Konfigurasi Lingkungan `.env` & Class Config (T08-03):**
   - Menambahkan konfigurasi Midtrans ke [.env](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/.env):
     ```ini
     MIDTRANS_SERVER_KEY = SB-Mid-server-YOUR_SERVER_KEY
     MIDTRANS_CLIENT_KEY = SB-Mid-client-YOUR_CLIENT_KEY
     MIDTRANS_IS_PRODUCTION = false
     MIDTRANS_IS_SANITIZED = true
     MIDTRANS_IS_3DS = true
     ```
   - Membuat berkas konfigurasi [app/Config/Midtrans.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Midtrans.php) yang memetakan nilai environment secara dinamis.

4. **Service Library Midtrans Wrapper (T08-04):**
   - Mengembangkan [app/Libraries/MidtransService.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Libraries/MidtransService.php) yang merangkum:
     - `getSnapToken($params)`: Menghubungi API Snap Midtrans dan menghasilkan token transaksi.
     - `getStatus($orderId)`: Mengecek status transaksi terkini langsung ke server Midtrans.
     - `verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)`: Validasi keamanan kriptografis SHA-512 `hash('sha512', order_id + status_code + gross_amount + ServerKey)`.
     - Mekanisme *offline mock fallback* (`MOCK-SNAP-TOKEN-...`) untuk pengujian localhost tanpa koneksi internet atau tanpa validasi API eksternal.

5. **Integrasi Alur Checkout ke Midtrans Snap Popup (T08-05):**
   - Memperbarui `DashboardController::checkout()` di [app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) untuk menginjeksi Client Key dan Snap URL ke view.
   - Memperbarui `DashboardController::proses_pesanan()`:
     - Memvalidasi stok dan menghitung harga resmi anti-tampering via database.
     - Mengemas parameter transaksi Midtrans (`transaction_details`, `item_details`, `customer_details`).
     - Menyimpan `midtrans_order_id` unik (`SC-{id}-{timestamp}`) dan `snap_token` ke database.
     - Mengembalikan respons JSON berisi token Snap dan redirect URL.
   - Memperbarui [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php):
     - Memuat script Snap Midtrans.
     - Menghapus QR dummy statis dan menggantinya dengan informasi metode pembayaran digital (QRIS, VA Bank BCA/Mandiri/BNI/BRI, GoPay, ShopeePay).
     - Menangani submit checkout via AJAX dan langsung memicu jendela popup `window.snap.pay(snapToken)` di halaman checkout.

6. **Webhook Controller, Verifikasi Signature, & Idempotensi (T08-06):**
   - Mengembangkan [app/Controllers/PaymentCallbackController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/PaymentCallbackController.php):
     - Memvalidasi Signature Key kriptografis SHA-512 Midtrans (TC-PAY-03: menolak signature palsu dengan HTTP 403 Forbidden).
     - Menyimpan seluruh payload notifikasi mentah ke tabel audit log `transaksi_pembayaran`.
     - Menerapkan **idempotensi** (AC-05 & TC-PAY-04): Notifikasi settlement duplikat tidak menyebabkan mutasi berulang dan mengembalikan HTTP 200 OK.
     - Otomatis mengubah status pesanan menjadi `'lunas'` jika menerima settlement/capture (AC-02 & TC-PAY-02).
     - Otomatis mengubah status pesanan menjadi `'dibatalkan'` dan mengembalikan stok fisik produk ke database jika status notifikasi adalah `cancel` atau `expire` (AC-04 & TC-PAY-05).

7. **Konfigurasi Rute & Pengecualian CSRF (T08-07):**
   - Mendaftarkan rute publik webhook: `POST /api/payment/notification` di [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php).
   - Memastikan endpoint callback bebas dari filter CSRF di [app/Config/Filters.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php).
   - Mendaftarkan rute `/order/success/(:num)`, `/dashboard/bayar/(:num)`, dan `/admin/pesanan/syncPayment/(:num)`.

8. **Antarmuka Pesanan Selesai & Pembayaran Ulang (T08-08):**
   - Membuat halaman sukses pembayaran [app/Views/website/order_success.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/order_success.php) dengan visual streetwear monokrom elegan (Inter typography, detail order, rincian barang, total pembayaran, status lunas, tombol navigasi).
   - Membuat halaman bayar ulang [app/Views/website/order_pay.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/order_pay.php) yang memungkinkan pelanggan yang menunda pembayaran untuk melanjutkan pelunasan via Snap kapan saja melalui menu riwayat belanja.
   - Memperbarui [app/Views/website/riwayat_pembelian.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pembelian.php) dengan tombol dinamis "BAYAR SEKARANG" untuk pesanan pending dan tautan "Lihat Rincian" untuk pesanan lunas.

9. **Fallback Sinkronisasi Status Gateway di Admin (T08-09):**
   - Menambahkan method `syncPayment($id)` pada [app/Controllers/Admin/PesananController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Admin/PesananController.php) yang memanggil status resmi dari gateway Midtrans jika terjadi gangguan jaringan pada webhook.
   - Memperbarui [app/Views/admin/pesanan/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/pesanan/index.php) dengan tombol `"Sinkronisasi Status Gateway"` pada modal detail pesanan serta tombol aksi cepat (`btnQuickSync`) pada tabel DataTable.

---

## 2. File yang Dibuat & Dimodifikasi

| No | File | Jenis | Deskripsi |
|---|---|---|---|
| 1 | [app/Database/Migrations/2026-10-29-030806_CreateMidtransPaymentTables.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Database/Migrations/2026-10-29-030806_CreateMidtransPaymentTables.php) | Baru | Migrasi penambahan kolom `midtrans_order_id`, `midtrans_snap_token` di tabel `pesanan` dan pembuatan tabel `transaksi_pembayaran`. |
| 2 | [app/Config/Midtrans.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Midtrans.php) | Baru | Class konfigurasi Midtrans Server Key, Client Key, IsProduction, IsSanitized, Is3ds. |
| 3 | [app/Libraries/MidtransService.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Libraries/MidtransService.php) | Baru | Service wrapper Midtrans untuk Snap Token, Status Check, Signature SHA512, dan Mock Simulator. |
| 4 | [app/Models/TransaksiPembayaranModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/TransaksiPembayaranModel.php) | Baru | Model audit log transaksi pembayaran. |
| 5 | [app/Models/PesananModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/PesananModel.php) | Modifikasi | Pendaftaran `midtrans_order_id` & `midtrans_snap_token` di `allowedFields`. |
| 6 | [app/Controllers/PaymentCallbackController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/PaymentCallbackController.php) | Baru | Controller Webhook callback penerima notifikasi HTTP POST dari Midtrans. |
| 7 | [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php) | Modifikasi | Penambahan rute webhook, order success, bayar ulang, dan admin sync payment. |
| 8 | [app/Views/website/order_success.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/order_success.php) | Baru | Tampilan halaman konfirmasi pesanan berhasil berestetika monokrom minimalis. |
| 9 | [app/Views/website/order_pay.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/order_pay.php) | Baru | Halaman bayar ulang untuk melanjutkan transaksi tertunda via Midtrans Snap. |
| 10 | [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php) | Modifikasi | Integrasi script Snap Midtrans, info metode pembayaran digital, AJAX form submission, dan pemicu popup Snap. |
| 11 | [app/Views/website/riwayat_pembelian.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pembelian.php) | Modifikasi | Penggantian upload bukti manual dengan tombol dinamis "BAYAR SEKARANG" dan link rincian pesanan. |
| 12 | [app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) | Modifikasi | Penambahan method `orderSuccess()`, `bayarUlang()`, dan integrasi Snap Token di `proses_pesanan()`. |
| 13 | [app/Controllers/Admin/PesananController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Admin/PesananController.php) | Modifikasi | Penambahan method `syncPayment()` (Gateway Fallback Sync) dan pengiriman order ID di `detail()`. |
| 14 | [app/Views/admin/pesanan/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/pesanan/index.php) | Modifikasi | Penambahan tombol sinkronisasi status gateway pada modal detail dan tabel aksi DataTable. |
| 15 | [docs/plans/08-pembayaran-midtrans.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/08-pembayaran-midtrans.md) | Modifikasi | Pembaruan status checklist tugas T08-01 s.d. T08-09 dan Definition of Done menjadi selesai. |
| 16 | [docs/plans/00-INDEX.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/00-INDEX.md) | Modifikasi | Pembaruan status modul 08 dari `MENYIMPANG` menjadi `SELESAI`. |

---

## 3. Hasil Pengujian Black Box

| ID Test | Skenario Pengujian | Input & Aksi | Hasil Aktual yang Terverifikasi | Status |
|---|---|---|---|:---:|
| **TC-PAY-01** | Buka Snap modal saat checkout | Klik "PLACE ORDER NOW" pada checkout valid | Form dikirim via AJAX, Snap Token di-generate, jendela Midtrans Snap (atau Mock Sandbox Simulator) terbuka otomatis. | **PASS** |
| **TC-PAY-02** | Webhook status `settlement` | POST JSON settlement ke `/api/payment/notification` | Sistem merespons HTTP 200, status pesanan di tabel `pesanan` otomatis berubah menjadi `'lunas'`, dan tercatat di tabel `transaksi_pembayaran`. | **PASS** |
| **TC-PAY-03** | Webhook signature key palsu | POST JSON dengan signature key salah | Sistem mendeteksi ketidakcocokan SHA-512 dan merespons HTTP 403 Forbidden dengan pesan `"Invalid signature key"`. Status pesanan tidak berubah. | **PASS** |
| **TC-PAY-04** | Idempotensi webhook ganda | POST notifikasi settlement yang sama berulang kali | Sistem merespons HTTP 200 dengan pesan `"Order already processed as lunas (idempotent)"`. Tidak terjadi duplikasi status. | **PASS** |
| **TC-PAY-05** | Webhook status `expire`/`cancel` & Restocking | POST JSON notifikasi status `expire` | Sistem merespons HTTP 200, status pesanan di database otomatis berubah menjadi `'dibatalkan'`, dan stok produk yang sebelumnya terkunci berhasil di-restock ke tabel `produk`. | **PASS** |
| **TC-PAY-06** | Fallback Sync Admin Gateway | Klik tombol "Sinkronisasi Status Gateway" di panel Admin | Sistem menghubungi API gateway Midtrans, memperbarui status pesanan secara sinkron, dan menampilkan alert notifikasi hasil pembaruan. | **PASS** |

---

## 4. Panduan Pengujian di Lingkungan Lokal (Sandbox / Mock)

1. **Mode Mock Simulator (Tanpa Koneksi Internet):**
   - Saat checkout di localhost, sistem secara otomatis menyediakan simulasi sandbox lokal.
   - Klik "PLACE ORDER NOW" -> Muncul konfirmasi "Simulasi Midtrans Sandbox" -> Klik "OK" untuk mensimulasikan pembayaran lunas.
   - Webhook lokal otomatis terpanggil dan browser diarahkan ke `/order/success/(:id)`.

2. **Mode Midtrans Sandbox Asli (Dengan Koneksi Internet & Ngrok):**
   - Dapatkan Server Key & Client Key dari [Midtrans Sandbox Dashboard](https://dashboard.sandbox.midtrans.com/).
   - Isi di file `.env`: `MIDTRANS_SERVER_KEY` dan `MIDTRANS_CLIENT_KEY`.
   - Jalankan Ngrok: `ngrok http 8080`.
   - Salin URL HTTPS publik (contoh: `https://abcd-123.ngrok-free.app/api/payment/notification`) dan tempel di Midtrans Dashboard: *Settings -> Configuration -> Payment Notification URL*.
   - Lakukan transaksi via QRIS Sandbox Simulator atau Virtual Account Simulator di [simulator.sandbox.midtrans.com](https://simulator.sandbox.midtrans.com/). Webhook akan otomatis diterima dan diverifikasi secara instan.

