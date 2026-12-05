# 03 — Katalog Produk & Mesin Pencarian

## 1. Ringkasan
Modul ini menyajikan etalase seluruh produk streetwear Street Culture kepada Tamu dan Pelanggan, menyediakan pencarian cepat berbasis kata kunci nama dan deskripsi, menyajikan detail produk lengkap dengan pilihan ukuran dan stok, serta menampilkan harga diskon jika produk sedang promo. Nilai bisnisnya adalah mempermudah penemuan produk dan memaksimalkan konversi pembelian sejak kunjungan pertama.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-1, SRS-F-2, SRS-F-4, UC-T01, UC-T02, UC-P02, UC-P03.
- **Status Awal:** `SEBAGIAN` di [app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php), [app/Views/website/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php), [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php), dan view kategori di [app/Views/website/category/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/category/).

## 3. Dependensi
- **Prasyarat:** Modul 01 (Layout & Komponen UI).
- **Modul Bergantung:** Modul 05 (Diskon ditampilkan di katalog), Modul 06 (Keranjang & Checkout mengambil produk dari katalog), Modul 07 (Cross-selling di detail produk), Modul 09 (Upselling menggunakan master data produk).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-KATALOG-01]` Struktur Kategori: 3 Kategori Wireframe vs 5 Kategori Narasi Skripsi:**
  - *Kondisi:* Wireframe menampilkan 3 kartu (`T-SHIRT`, `PANTS`, `ACCESSORIES`), sedangkan pendahuluan skripsi menyebut juga *longsleeve* dan *topi*.
  - *Opsi A (Rekomendasi Tech Lead):* Pertahankan 3 kategori utama di navbar dan beranda (`T-SHIRT`, `PANTS`, `ACCESSORIES`). Di dalam halaman T-Shirt sediakan sub-filter/tag `Longsleeve`, dan di Accessories terdapat `Trucker Hat` & `Bracelet`. Ini 100% konsisten dengan wireframe dan data database existing.
  - *Opsi B:* Ubah database dan navbar menjadi 5 kategori terpisah (`T-Shirt`, `Longsleeve`, `Pants`, `Hats`, `Accessories`).
  - *Rekomendasi:* Opsi A.

## 5. Aktor & Hak Akses
- **Tamu:** Dapat melihat katalog, kategori, mencari produk, dan melihat detail produk tanpa login.
- **Pelanggan:** Memiliki hak yang sama dengan Tamu, ditambah tombol checkout/keranjang langsung aktif.
- **Filter:** Publik tanpa autentikasi (bebas akses).

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Tamu*, saya ingin melihat koleksi pakaian dan mencari berdasarkan nama atau jenis, agar menemukan produk yang cocok tanpa harus membuat akun terlebih dahulu.
  - *Sebagai Pengunjung*, saya ingin melihat detail bahan, pilihan ukuran, harga, dan ketersediaan stok produk, agar yakin sebelum membeli.
- **Kriteria Penerimaan:**
  - **AC-01:** Given pengunjung membuka `/`, `/catalog`, atau `/category/(:slug)`, When halaman dimuat, Then daftar produk tampil dalam grid rapi beserta nama, gambar, dan format harga rupiah (`Rp X.XXX.XXX`).
  - **AC-02:** Given pengunjung mengetik kata kunci di input pencarian, When disubmit, Then produk yang memuat kata kunci di nama atau deskripsinya ditampilkan.
  - **AC-03:** Given kata kunci tidak cocok dengan produk mana pun, When hasil pencarian dimuat, Then antarmuka menampilkan pesan baku: *"Produk tidak ditemukan"*.
  - **AC-04:** Given halaman detail produk (`/detail/(:id)`), When dibuka, Then menampilkan slider galeri gambar, deskripsi bahan, harga aktif (atau harga promo diskon bila berlaku), pilihan ukuran (S, M, L, XL), dan status ketersediaan stok (`Tersedia: X pcs` atau `Habis`).
  - **AC-05:** Given produk dengan stok 0, When detail produk dibuka, Then tombol "BUY NOW" dinonaktifkan dengan label *"Stok Habis"*.

## 7. Aturan Bisnis
- Jika pencarian kosong, redirect atau tampilkan seluruh katalog.
- Pesan jika produk kosong wajib tepat berbahasa Indonesia: *"Produk tidak ditemukan"*.
- Pilihan ukuran di detail produk wajib dipilih sebelum melanjutkan ke aksi beli atau keranjang.

## 8. Perubahan Data
- **Tabel `produk`:**
  - Memanfaatkan kolom `bahan` (`VARCHAR(150) NULL`) dan `sizes` (`VARCHAR(50) DEFAULT 'S,M,L,XL'`) yang ditambahkan pada migrasi fondasi database.
- **Query:** Memanfaatkan relasi join dengan tabel `diskon` dan `diskon_produk` untuk menghitung harga aktif secara real-time.

## 9. Rancangan Teknis
- **Rute Publik:**
  - `GET /` -> `Home::index`
  - `GET /catalog` -> `Home::catalog`
  - `GET /category/(:segment)` -> `Home::category/$1`
  - `GET /detail/(:num)` -> `Home::detail/$1`
  - `GET /product/(:num)` -> alias ke `Home::detail/$1`
- **Controller Logic ([app/Controllers/Home.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php)):**
  - Refactor method `catalog()`:
    ```php
    public function catalog() {
        $keyword = trim($this->request->getGet('search') ?? '');
        $builder = $this->produkModel->select('produk.*, kategori.nama_kategori')
            ->join('kategori', 'kategori.id = produk.id_kategori', 'left');
        if ($keyword !== '') {
            $builder->groupStart()
                ->like('produk.nama_produk', $keyword)
                ->orLike('produk.deskripsi', $keyword)
                ->groupEnd();
        }
        $products = $builder->findAll();
        return view('website/catalog', [
            'title' => 'CATALOG | STREET CULTURE',
            'products' => $products,
            'keyword' => $keyword
        ]);
    }
    ```
  - Standardisasi pesan kosong: jika `empty($products)`, view menampilkan div info dengan teks *"Produk tidak ditemukan"*.

## 10. Rancangan Antarmuka
- **Halaman Beranda (`/`):**
  - Seksi Hero monokrom: latar abu-abu `#E3E4E6`, judul besar kapital, tombol outline kotak `"SHOP NOW"` mengarah ke `/catalog`.
  - Seksi "CHOOSE YOUR ITEM": 3 kolom kartu kategori (`T-SHIRT`, `PANTS`, `ACCESSORIES`).
  - Seksi Editorial: Tiga blok teks streetwear: `"DON'T FORGET THE STREET"` / `"STAY IN YOUR CULTURE"`.
- **Halaman Detail Produk (`/detail/(:id)`):**
  - Bagian Kiri: Slider gambar produk bersih dengan border 1px abu-abu halus.
  - Bagian Kanan: Judul produk kapital tebal, rincian harga (harga coret jika diskon), teks spesifikasi bahan, grup tombol ukuran kotak, tombol kuantitas, dan dua tombol aksi: `BUY NOW` (solid hitam) & `TAMBAH KE KERANJANG` (outline).

## 11. Keamanan & Validasi
- Seluruh variabel string keluaran di Blade/PHP di-escape dengan `esc()` untuk mencegah Cross-Site Scripting (XSS).
- Parameter ID produk di rute divalidasi dengan regex numerik `(:num)`. Jika ID tidak ditemukan di DB, lempar `PageNotFoundException::forPageNotFound()`.

## 12. Tugas Implementasi
- [x] **T03-01:** Perbarui beranda [app/Views/website/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php) sesuai wireframe skripsi: Hero abu-abu "WELCOME TO" + tombol "SHOP NOW" dan seksi editorial 3 kotak.
- [x] **T03-02:** Buat berkas view katalog terpadu [app/Views/website/catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php) menggantikan view tshirt yang diulang.
- [x] **T03-03:** Pastikan pesan saat hasil pencarian nihil berbunyi tepat: *"Produk tidak ditemukan"* di [app/Views/website/catalog.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/catalog.php).
- [x] **T03-04:** Sempurnakan [Home::detail()](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/Home.php#L104) untuk membaca kolom `bahan` dan status ketersediaan stok dari basis data.
- [x] **T03-05:** Perbaiki tampilan detail produk [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) agar tombol ukuran berformat kotak tanpa radius dan responsif di mobile.
- [x] **T03-06:** Validasi bahwa pengguna yang belum login tetap dapat melihat katalog dan detail tanpa halangan redirect login.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis | Status |
|---|---|---|---|---|:---:|:---:|
| **TC-CAT-01** | Buka katalog tanpa login | Sesi anonim/tamu | Akses URL `/catalog` | Katalog tampil tanpa redirect ke `/login`. | Normal | **PASSED** |
| **TC-CAT-02** | Pencarian kata kunci valid | Produk "Homies" ada | Query `search=Homies` | Tampil produk kaos "Homies". | Normal | **PASSED** |
| **TC-CAT-03** | Pencarian kata kunci nihil | Tidak ada produk "Jaket Parka" | Query `search=Jaket Parka` | Muncul teks *"Produk tidak ditemukan"*. | Alternatif | **PASSED** |
| **TC-CAT-04** | Akses detail produk valid | Produk ID 39 ada | Akses `/detail/39` | Halaman detail memuat nama, foto, bahan, ukuran, dan harga. | Normal | **PASSED** |
| **TC-CAT-05** | Akses detail produk ID fiktif | Produk ID 9999 tidak ada | Akses `/detail/9999` | Muncul halaman 404 Not Found standar. | Negatif | **PASSED** |

## 14. Definition of Done
- [x] Halaman Beranda memuat Hero abu-abu, tombol "SHOP NOW", 3 Kategori, dan Seksi Editorial.
- [x] Pencarian menampilkan hasil relevan atau pesan *"Produk tidak ditemukan"*.
- [x] Detail produk menampilkan gambar, harga, ukuran, bahan, dan stok.
- [x] Responsif di perangkat mobile (360px - 430px).

## 15. Risiko & Opsional
- **Risiko:** Kata kunci dengan karakter khusus dapat memicu error SQL jika tidak diparameterisasi.
- **Mitigasi:** Query builder CodeIgniter 4 secara otomatis melakukan escaping pada parameter `like()`.
- **Opsional:** Filter sorting berdasarkan harga terendah/tertinggi.
