# 10 — Manajemen Pesanan, Status Pengiriman, & Nomor Resi J&T

## 1. Ringkasan
Modul ini mengelola siklus hidup pesanan secara menyeluruh, mulai dari status belum dibayar, diproses oleh toko, dikirim via ekspedisi J&T Express dengan nomor resi resmi, hingga pesanan selesai diterima oleh pembeli. Nilai bisnisnya adalah memberikan transparansi pengiriman yang meningkatkan kepercayaan konsumen dan memudahkan admin melacak pemenuhan order (*fulfillment*).

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-10, SRS-F-16, UC-P10, UC-P11, UC-A07, UC-A09.
- **Status Akhir:** `SELESAI` (Diimplementasikan dan diverifikasi). Referensi dokumentasi: [docs/implementasi/10-pesanan-pengiriman-resi.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/10-pesanan-pengiriman-resi.md).
- **Berkas Implementasi:** [app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php), [app/Controllers/admin/PesananController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php), [app/Views/website/riwayat_pesanan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pesanan.php), [app/Views/website/lihat_resi.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php), dan [app/Views/admin/pesanan/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/pesanan/index.php).

## 3. Dependensi
- **Prasyarat:** Modul 06 (Checkout) dan Modul 08 (Pembayaran Midtrans menginisiasi status 'lunas').
- **Modul Bergantung:** Modul 11 (Ulasan produk hanya bisa diberikan jika pesanan berstatus 'selesai'), Modul 12 (Laporan Owner mengambil ringkasan pesanan).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-RESI-01]` Aturan Transisi Status Pesanan:**
  - *Keputusan Tech Lead:* Status harus berpindah secara sekuensial yang logis:
    `pending` (belum dibayar) -> `lunas` (pembayaran sukses) -> `proses` (sedang dikemas) -> `dikirim` (resi terbit) -> `selesai` (diterima pembeli).
    Pembatalan (`dibatalkan`) hanya boleh terjadi saat status masih `pending`.

## 5. Aktor & Hak Akses
- **Pelanggan:** Melihat daftar riwayat order sendiri di `/dashboard/riwayat` dan melihat detail nomor resi serta melacak paket di `/dashboard/lihat_resi/(:id)`.
- **Admin:** Melihat seluruh pesanan masuk, memfilter status, mengubah status pemenuhan, dan menginput nomor resi J&T di `/admin/pesanan`.
- **Owner:** Read-only (hanya memantau jumlah dan total pendapatan di laporan).
- **Filter:** Pelanggan: `auth:user`; Admin: `auth:admin`.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Pelanggan*, saya ingin melihat status pesanan dan nomor resi pengiriman J&T, agar saya tahu kapan barang saya sampai di rumah.
  - *Sebagai Admin*, saya ingin menginput nomor resi ekspedisi dan mengubah status pesanan menjadi dikirim, agar pembeli dapat langsung melacaknya.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pelanggan membuka `/dashboard/riwayat`, When halaman dimuat, Then daftar pesanan diurutkan dari yang terbaru (*descending* by date), memuat nomor invoice, tanggal, total, dan badge status berwarna.
  - **AC-02:** Given pelanggan yang belum memiliki transaksi membuka riwayat pesanan, When dimuat, Then antarmuka menampilkan pesan baku: *"Belum ada riwayat pesanan"* dan tombol *"Mulai Belanja"*.
  - **AC-03:** Given pesanan telah lunas dan dikemas oleh Admin, When Admin menginput nomor resi J&T (misal `JD01928374`) di form pesanan admin, Then status otomatis berpindah menjadi `'dikirim'`.
  - **AC-04:** Given nomor resi belum diisi oleh Admin (nilai `NULL` atau `'-'`), When pelanggan membuka detail resi, Then sistem menampilkan teks keterangan: *"Pesanan sedang diproses"* dan tombol "Lacak Pesanan" berstatus nonaktif (*disabled*).
  - **AC-05:** Given nomor resi telah diisi, When pelanggan mengklik tombol "Lacak Pesanan", Then browser membuka tab baru ke URL resmi pelacakan J&T Express: `https://www.jet.co.id/track`.
  - **AC-06:** Given paket telah sampai dan diterima pelanggan, When pelanggan menekan tombol konfirmasi "Pesanan Selesai" (atau di-update Admin), Then status pesanan berubah menjadi `'selesai'` dan tombol "Beri Ulasan" aktif.

## 7. Aturan Bisnis
- Nomor resi wajib divalidasi minimal 6 karakter alfanumerik.
- Pelanggan dilarang melihat detail pesanan atau resi milik pelanggan lain (validasi IDOR ketat: `pesanan.user_id === session('user_id')`).
- Perubahan status ke 'dikirim' wajib menyertakan nomor resi.

## 8. Perubahan Data
- **Tabel `pesanan` (Skema Existing):**
  - Kolom `status`: `enum('pending','lunas','proses','dikirim','selesai','dibatalkan')`.
  - Kolom `nomor_resi`: `varchar(50) NULL`.
  - Kolom `jasa_pengiriman`: `varchar(50) DEFAULT 'J&T Express'`.
- Menghapus ketergantungan pada nilai ilegal `'waiting_verification'` di database.

## 9. Rancangan Teknis
- **Rute:**
  - `GET /dashboard/riwayat` -> `Website\DashboardController::riwayat`
  - `GET /dashboard/lihat_resi/(:num)` -> `Website\DashboardController::lihat_resi/$1`
  - `POST /dashboard/pesanan/selesai/(:num)` -> `Website\DashboardController::konfirmasiSelesai/$1` (Rute Baru Pelanggan)
  - `GET /admin/pesanan` -> `Admin\PesananController::index`
  - `GET /admin/pesanan/getData` -> `Admin\PesananController::getData` (DataTables JSON dengan filter status)
  - `POST /admin/pesanan/store` -> `Admin\PesananController::store` (Input Resi & Transisi Status)
- **Controller Logic Proteksi IDOR ([app/Controllers/website/DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php)):**
  ```php
  public function lihat_resi($id) {
      $pesanan = $this->pesananModel
          ->where('id', $id)
          ->where('user_id', session()->get('user_id'))
          ->first();
      if (!$pesanan) {
          return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
      }
      $detail = $this->detailModel->where('pesanan_id', $id)->findAll();
      return view('website/lihat_resi', [
          'title' => 'Resi #INV-' . str_pad($pesanan['id'], 5, '0', STR_PAD_LEFT),
          'pesanan' => $pesanan,
          'detail' => $detail
      ]);
  }
  ```

## 10. Rancangan Antarmuka
- **Halaman Riwayat Pembelian ([app/Views/website/riwayat_pesanan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pesanan.php)):**
  - Tabel monokrom: Kolom Tanggal, Rincian Barang (multi-item didaftarkan rapi), Total Bayar, Badge Status (Pending [Kuning], Lunas [Biru], Proses [Indigo], Dikirim [Hitam], Selesai [Hijau], Dibatalkan [Merah]), dan Tombol Aksi (Detail Resi / Bayar Ulang jika pending / Konfirmasi Selesai jika dikirim / Beri Ulasan jika selesai).
  - Empty state: *"Belum ada riwayat pesanan."*
- **Halaman Detail Resi ([app/Views/website/lihat_resi.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php)):**
  - Kartu Invoice resi: Logo J&T Express, Nomor Resi besar (`JD01928374` atau *"ON PROCESS"*), Keterangan Status Pengiriman, dan Tombol:
    - Jika ada resi: Tombol aktif hitam `[ LACAK POSISI PAKET ]` (ke `jet.co.id/track`).
    - Jika belum ada resi: Tombol abu-abu nonaktif `[ Pesanan sedang diproses ]`.
    - Tombol konfirmasi pesanan selesai bagi pembeli saat berstatus dikirim.

## 11. Keamanan & Validasi
- Validasi kepemilikan pesanan (`user_id`) wajib di setiap method detail untuk mencegah peretasan akses riwayat antar pembeli (*Insecure Direct Object References*).
- Otorisasi admin ketat untuk perubahan status dan input resi.

## 12. Tugas Implementasi
- [x] **T10-01:** Perbaiki query di `DashboardController::riwayat()` [DashboardController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) agar mengambil seluruh item pesanan detail secara tepat (bukan hanya left join 1 baris).
- [x] **T10-02:** Ubah pesan riwayat kosong di [riwayat_pesanan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pesanan.php) menjadi *"Belum ada riwayat pesanan"*.
- [x] **T10-03:** Sempurnakan [lihat_resi.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php) agar jika resi kosong, teks berbunyi *"Pesanan sedang diproses"* dan tombol nonaktif.
- [x] **T10-04:** Tambahkan method dan tombol bagi pelanggan untuk mengonfirmasi pesanan telah diterima / selesai (`/dashboard/pesanan/selesai/(:id)`).
- [x] **T10-05:** Perbarui [Admin\PesananController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php) untuk validasi transisi status berurutan dan input nomor resi J&T.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-ORD-01** | Buka riwayat dengan pesanan aktif | User punya pesanan | Buka `/dashboard/riwayat` | Daftar pesanan muncul urut terbaru dulu lengkap dengan status dan total. | Normal |
| **TC-ORD-02** | Buka riwayat user baru tanpa pesanan | User belum pernah order | Buka `/dashboard/riwayat` | Tampil pesan "Belum ada riwayat pesanan." | Alternatif |
| **TC-ORD-03** | Proteksi IDOR detail resi | Login user A | Akses resi milik user B `/dashboard/lihat_resi/{id_B}` | Redirect kembali ke riwayat dengan pesan "Pesanan tidak ditemukan." | Negatif / Keamanan |
| **TC-ORD-04** | Tampilan resi belum diinput admin | Resi = '-' | Buka detail resi | Tombol lacak nonaktif, teks berbunyi "Pesanan sedang diproses." | Alternatif |
| **TC-ORD-05** | Tampilan resi aktif | Resi terisi `JD998877` | Buka detail resi | Tampil nomor resi `JD998877`, klik tombol membuka tab `jet.co.id/track`. | Normal |
| **TC-ORD-06** | Admin input resi | Order status lunas | Masukkan resi `JD123456` dan simpan | Nomor resi tersimpan, status pesanan otomatis menjadi 'dikirim'. | Normal |

## 14. Definition of Done
- [x] Riwayat pesanan memuat daftar pesanan berurutan terbaru dengan proteksi IDOR.
- [x] Pesan "Belum ada riwayat pesanan" dan "Pesanan sedang diproses" sesuai spesifikasi.
- [x] Tombol lacak J&T Express membuka URL resmi dengan target blank.
- [x] Admin dapat menginput resi dan mengubah status secara sekuensial.

## 15. Risiko & Opsional
- **Risiko:** URL tracking J&T Express mengubah struktur query pelacakan di masa depan.
- **Mitigasi:** Simpan base URL tracking ekspedisi di tabel `settings` agar mudah diubah tanpa deploy kode.
- **Opsional:** Integrasi webhook otomatis status pengiriman dari kurir pihak ketiga jika tersedia.
