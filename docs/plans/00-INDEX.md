# 00 — Indeks Rencana Implementasi Sistem E-Commerce Street Culture

Dokumen ini merupakan peta panduan eksekusi teknis per modul (*implementation master plan*) untuk pengembangan sistem informasi e-commerce brand Street Culture berbasis **CodeIgniter 4.7**. Seluruh rencana modul dirancang dengan pendekatan *vertical slice* (migrasi basis data, model, logika bisnis controller, rute, komponen antarmuka, hingga pengujian black box) agar tiap modul dapat dikerjakan, diuji, dan diverifikasi secara mandiri.

---

## 1. Tabel Rangkuman Modul & Status Kesiapan

| NN | Nama Modul | Status Awal As-Is | Ukuran | Dependensi Utama | Berkas Rencana |
|:---:|---|:---:|:---:|---|---|
| **01** | Fondasi: Layout, Design Token, & Komponen UI | `SELESAI` | **M** | *Tidak ada* | [01-fondasi-ui.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/01-fondasi-ui.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/01-fondasi-ui.md) |
| **02** | Autentikasi, Registrasi, & Manajemen Peran | `SELESAI` | **S** | Modul 01 | [02-autentikasi-role.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/02-autentikasi-role.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/02-autentikasi-role.md) |
| **03** | Katalog Produk & Mesin Pencarian | `SELESAI` | **S** | Modul 01, Modul 04 | [03-katalog-pencarian.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/03-katalog-pencarian.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/03-katalog-pencarian.md) |
| **04** | Manajemen Produk & Kategori (Admin Area) | `SELESAI` | **S** | Modul 01, Modul 02 | [04-produk-kategori.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/04-produk-kategori.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/04-produk-kategori.md) |
| **05** | Manajemen & Penerapan Diskon Produk | `SELESAI` | **M** | Modul 02, Modul 04 | [05-diskon.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/05-diskon.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/05-diskon.md) |
| **06** | Keranjang Belanja & Alur Checkout Aman | `SELESAI` | **M** | Modul 02, 04, 05 | [06-keranjang-checkout.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/06-keranjang-checkout.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/06-keranjang-checkout.md) |
| **07** | Rekomendasi Cross-Selling (Bundling) | `SELESAI` | **S** | Modul 03, Modul 04 | [07-cross-selling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/07-cross-selling.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/07-cross-selling.md) |
| **08** | Integrasi Pembayaran Midtrans (Snap & Webhook) | `SELESAI` | **L** | Modul 06 | [08-pembayaran-midtrans.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/08-pembayaran-midtrans.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/08-pembayaran-midtrans.md) |
| **09** | **Engine Upselling (Modul Inti Penelitian Skripsi)** | `SELESAI` | **L** | Modul 04, 06, 08 | [09-upselling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/09-upselling.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/09-upselling.md) |
| **10** | Manajemen Pesanan, Pengiriman, & Resi J&T | `SELESAI` | **S** | Modul 06, Modul 08 | [10-pesanan-pengiriman-resi.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/10-pesanan-pengiriman-resi.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/10-pesanan-pengiriman-resi.md) |
| **11** | Ulasan Produk & Testimoni Publik | `SELESAI` | **M** | Modul 04, Modul 10 | [11-ulasan-produk.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/11-ulasan-produk.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/11-ulasan-produk.md) |
| **12** | Laporan Penjualan & Statistik Analitik Owner | `SELESAI` | **S** | Modul 08, 09, 10 | [12-laporan-statistik-owner.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/12-laporan-statistik-owner.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/12-laporan-statistik-owner.md) |
| **13** | Keamanan Sistem, Kinerja, & Pemeliharaan | `SELESAI` | **M** | Modul 01 s.d. 12 | [13-keamanan-pemeliharaan.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/13-keamanan-pemeliharaan.md) / [Implementasi](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/13-keamanan-pemeliharaan.md) |
| **14** | Pengujian Black Box Terpadu & Rencana UAT | `BELUM ADA` | **M** | Seluruh Modul | [14-pengujian-blackbox-uat.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/14-pengujian-blackbox-uat.md) |

---

## 2. Graf Dependensi Modul (Architecture Dependency Graph)

```mermaid
graph TD
    M01[01 Fondasi UI & Layout Monokrom] --> M02[02 Autentikasi & Role]
    M01 --> M03[03 Katalog & Pencarian]
    M02 --> M04[04 Manajemen Produk & Kategori]
    M04 --> M03
    M04 --> M05[05 Diskon]
    M04 --> M07[07 Cross-selling]
    M02 & M04 & M05 --> M06[06 Keranjang & Checkout Aman]
    M06 --> M08[08 Pembayaran Midtrans Snap & Webhook]
    M08 & M04 --> M09[09 Engine Upselling: Tingkatan & Bahan]
    M08 & M06 --> M10[10 Pesanan & Resi J&T]
    M10 & M04 --> M11[11 Ulasan Produk]
    M08 & M09 & M10 --> M12[12 Laporan & Statistik Owner]
    M01 & M02 & M06 & M08 & M09 --> M13[13 Keamanan & Pemeliharaan]
    M01 & M02 & M03 & M04 & M05 & M06 & M07 & M08 & M09 & M10 & M11 & M12 & M13 --> M14[14 Pengujian Black Box & UAT]

    classDef core fill:#000,stroke:#333,stroke-width:2px,color:#fff;
    classDef foundation fill:#E3E4E6,stroke:#000,stroke-width:1px,color:#000;
    class M09 core;
    class M01,M08 foundation;
```

---

## 3. Urutan Pengerjaan yang Direkomendasikan & Alasannya

1. **Langkah 1 (Fase Fondasi): Kerjakan Modul 01 & Modul 02**
   - *Alasan:* Menghapus restriksi fatal `min-width: 1200px` agar web langsung ramah ponsel, menstandarkan font Inter, mengaktifkan proteksi CSRF, dan memperbaiki bug kolom `name` pada tabel user.
2. **Langkah 2 (Fase Master Data & Promosi): Kerjakan Modul 04, Modul 05, & Modul 03**
   - *Alasan:* Menambahkan kolom `tingkatan` (Reguler, Premium, Eksklusif) dan `bahan` di tabel produk (persiapan upselling), lalu membangun engine diskon harga coret, kemudian merapikan etalase katalog.
3. **Langkah 3 (Fase Alur Transaksi & Gateway): Kerjakan Modul 06 & Modul 08**
   - *Alasan:* Memperbaiki tombol kuantitas keranjang dan validasi harga anti-tampering, lalu memasang Midtrans Snap dan Webhook otomatis. Ini prasyarat mutlak untuk menghasilkan order lunas.
4. **Langkah 4 (Fase Inti Skripsi): Kerjakan Modul 09 (Engine Upselling)**
   - *Alasan:* Membangun fitur utama penelitian skripsi: memunculkan penawaran komparasi bahan di Halaman Pesanan Selesai (`/order/success`), opsi terima/tolak, dan pembuatan transaksi baru.
5. **Langkah 5 (Fase Pemenuhan & Umpan Balik): Kerjakan Modul 07, Modul 10, & Modul 11**
   - *Alasan:* Merapikan rekomendasi cross-selling, alur pelacakan resi J&T, dan membangun sistem ulasan bintang untuk pesanan yang telah selesai.
6. **Langkah 6 (Fase Analitik & Validasi): Kerjakan Modul 12, Modul 13, & Modul 14**
   - *Alasan:* Mengintegrasikan metrik konversi upselling ke dashboard Owner, melakukan audit keamanan akhir, dan mengeksekusi 30 skenario uji Black Box untuk Bab IV skripsi.

---

## 4. Daftar Keputusan Terbuka (Open Decisions Register)

| ID Keputusan | Modul Terkait | Topik Keputusan | Opsi yang Tersedia | Rekomendasi Tech Lead | Status |
|:---:|:---:|---|---|---|:---:|
| **KD-01** | Modul 01 | Framework CSS | A: Bootstrap 5 CDN + Custom CSS<br>B: Pasang Tailwind CLI penuh | **Opsi A** (Tanpa beban build nodejs di XAMPP) | Menunggu Jawaban |
| **KD-02** | Modul 02 | Pintu Masuk Login | A: 1 pintu `/login` multi-role<br>B: Pintu terpisah per role | **Opsi A** (Lebih simpel & user-friendly) | Menunggu Jawaban |
| **KD-03** | Modul 03 | Kategori Etalase | A: 3 Kategori wireframe + sub-filter<br>B: 5 Kategori terpisah | **Opsi A** (Sesuai wireframe homepage skripsi) | Menunggu Jawaban |
| **KD-04** | Modul 05 | Tipe Diskon | A: Diskon langsung pada produk<br>B: Kupon/voucher checkout | **Opsi A** (Sesuai teks SRS-F-8 skripsi) | Menunggu Jawaban |
| **KD-05** | Modul 08 | Antarmuka Midtrans | A: Midtrans Snap Popup (In-Page)<br>B: Midtrans Snap Redirect | **Opsi A** (Pengalaman pengguna lebih mulus) | Menunggu Jawaban |
| **KD-06** | Modul 09 | Upselling Multi-Item | A: Tawarkan produk termahal yang berelasi<br>B: Tampilkan tab untuk semua item | **Opsi A** (Fokus dan tidak membingungkan pembeli) | Menunggu Jawaban |
| **KD-07** | Modul 10 | Tarif Ongkos Kirim | A: Tarif Flat (misal Rp 15.000 / Gratis)<br>B: Tarif tetap tabel manual per kota | **Opsi A** (Sesuai batasan masalah non-logistik) | Menunggu Jawaban |

---

## 5. Panduan Memulai Eksekusi

Untuk memulai pengerjaan kode aplikasi, instruksikan modul mana yang ingin dieksekusi terlebih dahulu. Urutan awal yang disarankan:

```bash
# Rekomendasi Langkah Pertama:
"Kerjakan docs/plans/01-fondasi-ui.md tugas T01-01 s.d. T01-07"
```
