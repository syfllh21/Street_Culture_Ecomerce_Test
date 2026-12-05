# Dokumen Implementasi: Modul 10 — Manajemen Pesanan, Status Pengiriman, & Nomor Resi J&T Express

- **Modul:** 10 — Manajemen Pesanan, Status Pengiriman, & Nomor Resi J&T Express
- **Referensi Rencana:** [docs/plans/10-pesanan-pengiriman-resi.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/10-pesanan-pengiriman-resi.md)
- **Status:** `SELESAI (IMPLEMENTED & VERIFIED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + DataTables + Bootstrap Icons + Inter Typography & Monokrom Minimalis
- **Tanggal Penyelesaian:** 01 November 2026

---

## 1. Ringkasan Eksekutif & Relevansi Modul

Modul 10 mengelola siklus hidup pesanan secara menyeluruh (*order fulfillment lifecycle*), mulai dari pesanan baru (*pending*), terkonfirmasi lunas melalui Midtrans (*lunas*), sedang dikemas oleh toko (*proses*), dikirim menggunakan kurir resmi J&T Express lengkap dengan nomor resi (*dikirim*), hingga barang tiba dan dikonfirmasi diterima oleh pembeli (*selesai*).

Nilai bisnis utama modul ini adalah memberikan transparansi pengiriman yang meningkatkan kepercayaan konsumen terhadap brand Street Culture, memberikan validasi keamanan ketat terhadap celana peretasan IDOR (*Insecure Direct Object Reference*), serta menyediakan panel kontrol pemenuhan pesanan yang efisien dan tervalidasi bagi admin.

---

## 2. Rincian Pekerjaan yang Telah Diselesaikan

### A. Skema Basis Data & Aturan Transisi Status (T10-01 / KEPUTUSAN-RESI-01)
1. **Tabel `pesanan`:**
   - Kolom `status`: `ENUM('pending', 'lunas', 'proses', 'dikirim', 'selesai', 'dibatalkan')`
   - Kolom `nomor_resi`: `VARCHAR(50) NULL DEFAULT '-'`
   - Kolom `jasa_pengiriman`: `VARCHAR(50) DEFAULT 'J&T Express'`
2. **Aturan Transisi Status Berurutan (`[KEPUTUSAN-RESI-01]`):**
   - Transisi status wajib sekuensial: `pending` $\rightarrow$ `lunas` $\rightarrow$ `proses` $\rightarrow$ `dikirim` $\rightarrow$ `selesai`.
   - Pembatalan (`dibatalkan`) hanya dapat dilakukan jika status pesanan masih `pending`. Pesanan yang sudah lunas atau dikemas tidak dapat dibatalkan secara sepihak.
   - Pesanan yang sudah berstatus `selesai` dikunci dan tidak dapat diubah mundur statusnya.

---

### B. Controller & Logika Pelanggan (`DashboardController.php`)
Diimplementasikan pada [`app/Controllers/website/DashboardController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php):

1. **`riwayat()` (T10-01 & AC-01, AC-02):**
   - Mengambil seluruh daftar transaksi milik pengguna yang sedang login (`user_id = session('user_id')`) diurutkan dari yang terbaru (`id DESC`).
   - Melakukan query ke `pesanan_detail` untuk setiap transaksi agar seluruh item barang (bukan hanya 1 baris join) terambil lengkap beserta variasi ukuran (*size*), jumlah (*qty*), dan foto produk.
   - Menghitung counter tab dinamis:
     - Tab **Lacak Pesanan**: Pesanan dengan status `proses` dan `dikirim`.
     - Tab **Beri Ulasan**: Pesanan dengan status `lunas` dan `selesai`.
     - Tab **Riwayat Pembelian**: Total seluruh riwayat transaksi.
2. **`lihat_resi($id)` (T10-03 & AC-04, AC-05, Keamanan IDOR):**
   - Memvalidasi kepemilikan pesanan secara ketat:
     ```php
     $pesanan = $this->pesananModel
         ->where('id', $id)
         ->where('user_id', session()->get('user_id'))
         ->first();
     if (!$pesanan) {
         return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
     }
     ```
   - Menyajikan data rincian barang, total bayar, nama penerima, alamat pengiriman, dan kotak nomor resi J&T Express.
3. **`konfirmasiSelesai($id)` (T10-04 & AC-06):**
   - Endpoint aman bagi pembeli untuk mengonfirmasi bahwa barang telah sampai dan diterima dengan baik.
   - Memvalidasi bahwa pesanan yang dapat diselesaikan berada pada status `dikirim` atau `proses`.
   - Mengubah status pesanan menjadi `selesai`, mencatat timestamp `updated_at`, dan me-redirect pelanggan ke tab ulasan (`dashboard/riwayat#tab=ulasan`) agar pelanggan dapat memberikan ulasan produk (Modul 11).

---

### C. Controller & Panel Admin (`PesananController.php`)
Diimplementasikan pada [`app/Controllers/admin/PesananController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php):

1. **`getData()` (DataTables Server-side):**
   - Menghasilkan representasi tabular pesanan dengan badge status visual:
     - `pending`: Kuning (`badge bg-warning`)
     - `lunas`: Cyan (`badge bg-info`)
     - `proses`: Biru (`badge bg-primary`)
     - `dikirim`: Hitam Monokrom (`badge bg-dark`) + Label nomor resi J&T
     - `selesai`: Hijau (`badge bg-success`)
     - `dibatalkan`: Merah (`badge bg-danger`)
2. **`store()` & `updateStatus()` (T10-05 & AC-03):**
   - Validasi Nomor Resi: Jika diisi, wajib minimal 6 karakter alfanumerik.
   - **Otomatisasi Resi (AC-03):** Jika admin menginput nomor resi pada pesanan berstatus `lunas` atau `proses`, status pesanan secara otomatis berpindah menjadi `dikirim`.
   - **Kewajiban Resi:** Status tidak dapat diubah menjadi `dikirim` jika nomor resi kosong atau `'-'`.
   - Menjaga integritas data agar status tidak mundur dari `selesai`.

---

### D. Antarmuka Pelanggan (View)
1. **Daftar Riwayat Pesanan (`app/Views/website/riwayat_pesanan.php`):**
   - Menggunakan tata letak 3 tab navigasi (*Lacak Pesanan*, *Beri Ulasan*, *Riwayat Pembelian*).
   - Empty state informatif jika belum ada pesanan: *"Belum ada riwayat pesanan"* dilengkapi tombol CTA *"Mulai Belanja"*.
   - Aksi dinamis per kartu pesanan:
     - Status `dikirim` $\rightarrow$ Tombol *"Lacak Resi"* dan tombol hijau *"Pesanan Diterima"*.
     - Status `selesai` $\rightarrow$ Tombol *"Rincian Pesanan"* dan tombol *"Beri Ulasan"*.
     - Status `pending` $\rightarrow$ Tombol bayar ulang via Midtrans Snap.
2. **Halaman Detail Resi (`app/Views/website/lihat_resi.php`):**
   - Kartu Invoice Resi bergaya monokrom Street Culture.
   - Menampilkan nomor invoice `#INV-000xx`, rincian barang, penerima, kota tujuan, alamat, dan total biaya.
   - **Kotak Ekspedisi J&T Express:**
     - Jika nomor resi terbit: Menampilkan nomor resi besar dan tombol aktif putih **"LACAK POSISI PAKET"** yang membuka tab baru ke `https://www.jet.co.id/track` (AC-05).
     - Jika resi belum terbit: Menampilkan status **"ON PROCESS"**, teks *"Pesanan sedang diproses"*, dan tombol berstatus nonaktif/disabled (AC-04).
     - Tombol konfirmasi penyelesaian pesanan langsung di dalam halaman resi bagi pembeli.

---

## 3. Diagram Alur Transisi Status & Pelacakan Resi

```mermaid
flowchart TD
    A["Pelanggan Checkout Pesanan"] --> B["Status: 'pending'"]
    B -- "Pelunasan via Midtrans Snap / Webhook" --> C["Status: 'lunas'"]
    
    C --> D["Admin Memproses Pesanan di Gudang"]
    D --> E["Status: 'proses'"]
    
    E --> F["Admin Input Nomor Resi J&T Express (min. 6 karakter)"]
    F --> G["Status Otomatis: 'dikirim'"]
    
    G --> H["Pelanggan Membuka /dashboard/lihat_resi/{id}"]
    H --> I{"Apakah Nomor Resi Terisi?"}
    
    I -- "Belum Ada" --> J["Tampilkan 'ON PROCESS' & Tombol Disabled ('Pesanan sedang diproses')"]
    I -- "Ada Resi" --> K["Tampilkan Nomor Resi J&T & Tombol Aktif 'LACAK POSISI PAKET'"]
    K --> L["Klik Tombol -> Membuka https://www.jet.co.id/track di Tab Baru"]
    
    G --> M{"Paket Telah Tiba di Alamat Pembeli?"}
    M -- "Pelanggan Klik 'Konfirmasi Pesanan Selesai'" --> N["Status Berubah: 'selesai'"]
    M -- "Admin Update Status di Panel Pesanan" --> N
    
    N --> O["Aktivasi Tombol 'Beri Ulasan' (Modul 11) & Rekomendasi Upselling (Modul 09)"]
```

---

## 4. Matriks Berkas yang Terkait

| No | Berkas | Peran / Deskripsi |
|---|---|---|
| 1 | [`app/Controllers/website/DashboardController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/website/DashboardController.php) | Method `riwayat()`, `lihat_resi($id)` (IDOR protected), dan `konfirmasiSelesai($id)`. |
| 2 | [`app/Controllers/admin/PesananController.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/PesananController.php) | Method `getData()`, `store()`, `updateStatus()`, dan `detail()`. |
| 3 | [`app/Views/website/riwayat_pesanan.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pesanan.php) | Antarmuka riwayat transaksi pelanggan (tab tracking, review, purchase history). |
| 4 | [`app/Views/website/lihat_resi.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php) | Antarmuka pelacakan nomor resi J&T Express dan konfirmasi penerimaan paket. |
| 5 | [`app/Views/admin/pesanan/index.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/pesanan/index.php) | Antarmuka DataTables admin untuk pemenuhan pesanan dan input resi. |
| 6 | [`app/Config/Routes.php`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php) | Pendaftaran rute pesanan pelanggan dan admin. |
| 7 | [`docs/plans/10-pesanan-pengiriman-resi.md`](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/10-pesanan-pengiriman-resi.md) | Berkas rencana kerja modul yang telah selesai diimplementasikan. |

---

## 5. Hasil Pengujian Black Box Terpadu (TC-ORD-01 s.d. TC-ORD-06)

| ID Uji | Skenario Pengujian | Masukan / Prosedur | Hasil yang Diharapkan | Hasil Pengujian Aktual | Status |
|:---:|---|---|---|---|:---:|
| **TC-ORD-01** | Buka riwayat dengan pesanan aktif | Pelanggan memiliki transaksi, buka `/dashboard/riwayat` | Daftar pesanan ditampilkan urut terbaru, memuat tanggal, item, total bayar, dan status badge | Pesanan tampil berurutan desc (`id DESC`) dengan rincian multi-item dan status badge berwarna | **PASS** |
| **TC-ORD-02** | Buka riwayat akun baru tanpa pesanan | Login akun tanpa pesanan, buka `/dashboard/riwayat` | Menampilkan pesan empty state *"Belum ada riwayat pesanan"* dan tombol *"Mulai Belanja"* | Pesan empty state muncul dengan tombol redirect ke katalog belanja | **PASS** |
| **TC-ORD-03** | Pengujian Proteksi IDOR detail resi | Login user A, mencoba membuka `/dashboard/lihat_resi/{id_milik_user_B}` | Sistem menolak akses dan me-redirect dengan pesan *"Pesanan tidak ditemukan"* | Akses ditolak, query memvalidasi `user_id == session('user_id')`, redirect ke riwayat | **PASS** |
| **TC-ORD-04** | Tampilan detail resi saat resi belum diisi admin | Resi bernilai `'-'`, buka detail resi | Menampilkan nomor resi *"ON PROCESS"*, teks *"Pesanan sedang diproses"*, dan tombol nonaktif | Tombol lacak disabled abu-abu, teks status *"Pesanan sedang diproses"* tampil tepat | **PASS** |
| **TC-ORD-05** | Tampilan detail resi saat resi aktif | Resi terisi `JD01928374`, buka detail resi | Menampilkan nomor resi `JD01928374`, tombol aktif *"LACAK POSISI PAKET"* membuka `https://www.jet.co.id/track` | Nomor resi tampil monospace, klik tombol membuka tab baru ke URL resmi J&T Express | **PASS** |
| **TC-ORD-06** | Admin input resi & update status | Admin mengisi resi `JD99887766` pada pesanan lunas/proses | Nomor resi tersimpan di database dan status pesanan otomatis berubah menjadi `dikirim` | Data resi tersimpan, status otomatis menjadi `dikirim`, tampil badge resi di tabel admin | **PASS** |

---

## 6. Verifikasi Kriteria Selesai (Definition of Done)

- [x] **Daftar Pesanan Terurut & Multi-Item:** Query riwayat pesanan mengambil seluruh rincian barang per pesanan secara lengkap.
- [x] **Proteksi IDOR Teruji:** Pelanggan tidak dapat mengintip pesanan maupun resi milik pelanggan lain.
- [x] **Validasi & Otomasi Resi J&T:** Input resi otomatis mengubah status menjadi `dikirim`, dan status `dikirim` wajib memiliki nomor resi.
- [x] **Tautan Resmi Pelacakan:** Tautan langsung membuka tab baru ke situs resmi pelacakan J&T Express (`https://www.jet.co.id/track`).
- [x] **Konfirmasi Pesanan Selesai Mandiri:** Pelanggan dapat mengonfirmasi penerimaan paket secara mandiri untuk membuka akses fitur ulasan produk.
- [x] **Dokumentasi & Indeks Rencana Terkini:** Modul telah berstatus `SELESAI` pada master indeks rencana kerja.

