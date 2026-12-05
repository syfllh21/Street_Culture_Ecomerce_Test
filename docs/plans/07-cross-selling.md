# 07 — Rekomendasi Cross-Selling (Bundling & Produk Terkait)

## 1. Ringkasan
Modul ini menyajikan penawaran produk pelengkap (*complementary products*) pada halaman detail produk yang sedang dilihat pelanggan (misalnya merekomendasikan topi trucker atau celana jeans saat pelanggan memilih kaos). Nilai bisnisnya adalah meningkatkan kuantitas barang dalam satu keranjang belanja (*Items per Order*) dengan memanfaatkan relasi paket hemat yang relevan dengan gaya streetwear.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-6, UC-P07.
- **Status:** `SELESAI` (Diimplementasikan pada 28 Oktober 2026. Laporan implementasi: [docs/implementasi/07-cross-selling.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/implementasi/07-cross-selling.md)).
- **Status Awal:** `SESUAI` pada tabel `produk_bundle`, [app/Controllers/Home.php:Home@detail](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L115), dan [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php#L91-L125).

## 3. Dependensi
- **Prasyarat:** Modul 03 (Detail Produk) dan Modul 04 (Master Produk).
- **Modul Bergantung:** Modul 06 (Checkout menerima bundle pack).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-CROSS-01]` Mekanisme Pemilihan Rekomendasi Cross-Selling:**
  - *Kondisi:* Saat ini sistem menggunakan 2 kombinasi: konfigurasi pasangan manual di tabel `produk_bundle` oleh Admin, dan produk acak `RAND() limit 3`.
  - *Keputusan Tech Lead:* Pertahankan **konfigurasi manual Admin (`produk_bundle`)** sebagai prioritas utama (misal Kaos Homies dipasangkan dengan Trucker Hat Blue & Baggy Pants). Jika produk tidak memiliki pasangan di `produk_bundle`, tampilkan produk rekomendasi berbasis kategori berbeda (bukan acak `RAND()`, melainkan jika sedang melihat kategori Kaos, carikan produk dari kategori Celana/Aksesoris).

## 5. Aktor & Hak Akses
- **Tamu & Pelanggan:** Dapat melihat penawaran cross-selling dan paket bundling di halaman detail produk.
- **Admin:** Mengonfigurasi pasangan bundle di `/admin/produk` (`saveBundle`).
- **Filter:** Terbuka untuk umum.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Pelanggan*, saat melihat detail sebuah kaos, saya ingin melihat rekomendasi aksesoris topi atau celana yang cocok dipadukan, agar saya bisa melengkapi gaya pakaian saya sekaligus.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pelanggan membuka detail produk yang memiliki relasi bundle, When halaman dimuat, Then muncul tombol penawaran *"ADD BUNDLE DEALS"* di bawah tombol pembelian.
  - **AC-02:** Given tombol bundle diklik, When modal terbuka, Then pelanggan disajikan slider gambar produk pasangan, rincian item, dan total harga paket hemat bundle.
  - **AC-03:** Given pelanggan memilih produk dari seksi produk terkait di bawah detail, When produk diklik, Then browser mengarahkan ke halaman detail produk terkait tersebut.
  - **AC-04:** Given pelanggan memilih untuk membeli paket bundle, When dimasukkan ke checkout, Then item tercatat dengan penanda 'Bundle Item' dan rincian item-item penyusunnya.

## 7. Aturan Bisnis
- Produk utama tidak boleh merekomendasikan dirinya sendiri sebagai pasangan cross-selling (`main_product_id != bundle_product_id`).
- Jika produk pasangan sedang kehabisan stok (`stok = 0`), penawaran bundle otomatis disembunyikan agar pelanggan tidak memesan barang kosong.

## 8. Perubahan Data
- **Tabel `produk_bundle` (Existing Dipertahankan):**
  - Kolom: `id` (PK), `main_product_id` (FK `produk.id`), `bundle_product_id` (FK `produk.id`), `bundle_image`, `keterangan_bundle`, `harga_bundle_acc`, `harga_bundle_full`, `created_at`.
- **Relasi Database:** Mempertahankan foreign key constraint `CASCADE` pada penghapusan produk utama.

## 9. Rancangan Teknis
- **Controller Logic ([app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php)):**
  - Sempurnakan query produk terkait pada `detail($id)` agar lebih kontekstual daripada sekadar `RAND()`:
    ```php
    // Prioritas 1: Ambil pasangan bundle aktif yang stoknya > 0
    $bundleDeals = $this->db->table('produk_bundle pb')
        ->select('pb.*, p.nama_produk, p.harga, p.gambar, p.stok')
        ->join('produk p', 'p.id = pb.bundle_product_id')
        ->where('pb.main_product_id', $id)
        ->where('p.stok >', 0)
        ->get()->getResultArray();

    // Prioritas 2: Produk pelengkap lintas kategori (bukan kategori yang sama)
    $relatedProducts = $this->produkModel
        ->where('id !=', $id)
        ->where('id_kategori !=', $product['id_kategori'])
        ->where('stok >', 0)
        ->limit(3)
        ->findAll();
    ```

## 10. Rancangan Antarmuka
- **Tombol & Modal Bundle di [product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php):**
  - Tombol elegan di bawah form: `[ + ADD BUNDLE DEALS ]` dengan teks kapital tebal.
  - Modal Pop-up monokrom: menampilkan slider foto kombo pakaian, rincian potongan harga bundle, dan tombol persegi hitam `"VIEW BUNDLE DETAIL"` atau `"CHECKOUT BUNDLE"`.
- **Seksi "COMPLETE YOUR LOOK" (Cross-Sell Grid):**
  - Baris 3 kolom di bagian bawah halaman produk yang menampilkan item pelengkap (misal topi dan celana) dengan foto bersih dan harga.

## 11. Keamanan & Validasi
- Validasi stok produk pasangan sebelum diizinkan masuk ke keranjang belanja.
- Penanganan jika konfigurasi bundle terhapus di tengah sesi pelanggan.

## 12. Tugas Implementasi
- [x] **T07-01:** Bersihkan query `detail($id)` di [Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php) agar hanya merekomendasikan produk pasangan yang memiliki `stok > 0`.
- [x] **T07-02:** Ubah query produk terkait agar memilih produk lintas kategori (kaos merekomendasikan celana/topi) bukan acak bebas.
- [x] **T07-03:** Perbaiki styling modal bundle di [product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) agar selaras dengan palet monokrom dan tombol kotak.
- [x] **T07-04:** Uji alur pemilihan bundle hingga masuk ke halaman checkout.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-CRS-01** | Tampilan bundle deals | Produk 40 memiliki bundle pasangan | Buka `/detail/40` | Tampil tombol "ADD BUNDLE DEALS", klik tombol membuka modal rincian bundle. | Normal |
| **TC-CRS-02** | Bundle dengan stok pasangan habis | Pasangan bundle stok 0 | Buka `/detail/40` | Bundle otomatis tidak ditampilkan di halaman detail. | Alternatif |
| **TC-CRS-03** | Navigasi produk terkait | Di halaman detail kaos | Klik kartu celana di seksi Complete Your Look | Browser berpindah ke halaman detail celana tersebut. | Normal |

## 14. Definition of Done
- [x] Fitur bundle cross-selling menampilkan produk pasangan dengan harga bundle.
- [x] Produk out-of-stock tidak dimunculkan di penawaran bundle.
- [x] Modal cross-selling responsif di smartphone.

## 15. Risiko & Opsional
- **Risiko:** Selisih harga bundle tidak sinkron jika harga satuan produk diubah admin.
- **Mitigasi:** Admin mengelola bundle di `/admin/produk` dengan konfirmasi harga paket dinamis.
- **Opsional:** Fitur *Frequently Bought Together* otomatis berdasarkan riwayat pesanan.
