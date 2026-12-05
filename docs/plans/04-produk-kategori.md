# 04 — Manajemen Produk & Kategori (Admin Area)

## 1. Ringkasan
Modul ini memberikan kewenangan penuh kepada Administrator untuk mengelola master data produk streetwear, kategori pakaian, penetapan stok, variasi ukuran, pengunggahan foto produk, serta spesifikasi bahan dan tingkatan awal produk. Nilai bisnisnya adalah menjamin ketersediaan katalog yang selalu diperbarui dan menyediakan data produk terstruktur sebagai prasyarat utama fitur Diskon, Cross-Selling, dan Upselling.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-13, UC-A03, UC-A04.
- **Status Awal:** `SESUAI` pada [app/Controllers/admin/ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php) dan [app/Controllers/admin/KategoriController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/KategoriController.php), namun kolom bahan dan tingkatan belum ada di form.

## 3. Dependensi
- **Prasyarat:** Modul 01 (Layout Admin) dan Modul 02 (Autentikasi role Admin).
- **Modul Bergantung:** Modul 03 (Katalog Publik), Modul 05 (Diskon), Modul 07 (Cross-selling), Modul 09 (Upselling).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-PROD-01]` Struktur Kolom Tingkatan & Bahan di Tabel Produk Master:**
  - *Kondisi:* Skripsi mewajibkan upselling berbasis tingkatan (Reguler, Premium, Eksklusif) dan spesifikasi bahan.
  - *Rekomendasi Tech Lead:* Tambahkan kolom `tingkatan` (`ENUM('reguler','premium','eksklusif') DEFAULT 'reguler'`) dan `bahan` (`VARCHAR(150) NULL`) langsung pada tabel `produk`. Dengan cara ini, setiap produk di etalase memiliki identitas tingkatan dan bahan yang jelas tanpa perlu membuat tabel baru yang terpisah untuk data master.

## 5. Aktor & Hak Akses
- **Admin:** Hak penuh CRUD kategori (`/admin/kategori/*`) dan CRUD produk (`/admin/produk/*`).
- **Owner:** **DILARANG MENGAKSES**. Role owner dialihkan jika mencoba mengakses rute admin.
- **Tamu / Pelanggan:** Tidak memiliki akses ke area `/admin/*`.
- **Filter:** `auth:admin`.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Admin*, saya ingin menambah produk baru dengan nama, harga, stok, kategori, ukuran, bahan, tingkatan (reguler/premium/eksklusif), dan foto, agar data katalog lengkap dan siap dihubungkan ke fitur upselling.
  - *Sebagai Admin*, saya ingin memperbarui stok produk dan harga saat terjadi pasokan baru, agar data toko akurat.
- **Kriteria Penerimaan:**
  - **AC-01:** Given form tambah produk diisi lengkap dengan foto valid (JPG/PNG/WEBP maks 2MB), When tombol simpan diklik, Then foto disimpan ke `public/uploads/produk/`, record tersimpan di tabel `produk`, dan tabel produk ter-refresh via DataTables AJAX.
  - **AC-02:** Given Admin memilih tingkatan produk (Reguler / Premium / Eksklusif) dan mengisi deskripsi bahan (misal: "Heavyweight 18s 100% Cotton"), When disimpan, Then nilai tersimpan di kolom `tingkatan` dan `bahan`.
  - **AC-03:** Given produk memiliki stok bernilai 0, When pelanggan melihat di etalase, Then produk ditandai habis; Admin dapat mengupdate stok menjadi angka positif kapan pun.
  - **AC-04:** Given kategori dihapus oleh Admin, When proses selesai, Then produk yang terhubung dengan kategori tersebut tidak ikut terhapus, melainkan kolom `id_kategori` berubah menjadi `NULL` (`ON DELETE SET NULL`).

## 7. Aturan Bisnis
- Harga produk harus berupa bilangan bulat positif (`harga > 0`).
- Stok produk minimal 0 (`stok >= 0`).
- File upload wajib divalidasi tipe MIME gambar (`is_image[gambar]`) dan ukuran maksimal 2MB.
- Nama kategori harus unik.

## 8. Perubahan Data
- **Migrasi Tabel `produk` (Aditif):**
  ```sql
  ALTER TABLE `produk`
    ADD COLUMN `bahan` VARCHAR(150) NULL AFTER `deskripsi`,
    ADD COLUMN `tingkatan` ENUM('reguler','premium','eksklusif') DEFAULT 'reguler' AFTER `bahan`,
    ADD COLUMN `sizes` VARCHAR(50) DEFAULT 'S,M,L,XL' AFTER `tingkatan`;
  ```
- **Update Model [App\Models\ProdukModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php):**
  - Perbarui `$allowedFields = ['nama_produk', 'harga', 'stok', 'id_kategori', 'gambar', 'deskripsi', 'bahan', 'tingkatan', 'sizes'];`.

## 9. Rancangan Teknis
- **Rute Admin:**
  - `GET /admin/produk` -> `Admin\ProdukController::index`
  - `GET /admin/produk/getData` -> `Admin\ProdukController::getData` (JSON DataTables)
  - `POST /admin/produk/store` -> `Admin\ProdukController::store`
  - `GET /admin/produk/edit/(:num)` -> `Admin\ProdukController::edit/$1`
  - `POST /admin/produk/update` -> `Admin\ProdukController::update`
  - `POST /admin/produk/delete` -> `Admin\ProdukController::delete`
  - `GET /admin/kategori` -> `Admin\KategoriController::index`
  - `POST /admin/kategori/store` -> `Admin\KategoriController::store`
  - `POST /admin/kategori/update/(:num)` -> `Admin\KategoriController::update/$1`
  - `GET /admin/kategori/delete/(:num)` -> `Admin\KategoriController::delete/$1`
- **Controller Logic:**
  - Validasi formal CodeIgniter 4 pada `ProdukController@store`:
    ```php
    $rules = [
        'nama_produk' => 'required|min_length[3]|max_length[150]',
        'harga'       => 'required|numeric|greater_than[0]',
        'stok'        => 'required|numeric|greater_than_equal_to[0]',
        'id_kategori' => 'required|numeric',
        'tingkatan'   => 'required|in_list[reguler,premium,eksklusif]',
        'bahan'       => 'permit_empty|string',
        'gambar'      => 'uploaded[gambar]|is_image[gambar]|max_size[gambar,2048]'
    ];
    ```

## 10. Rancangan Antarmuka
- **Halaman Manajemen Produk ([app/Views/admin/produk/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/produk/index.php)):**
  - Tabel DataTables interaktif memuat kolom: No, Foto, Nama Produk, Kategori, Tingkatan (badge abu-abu/hitam), Bahan, Harga, Stok, dan Tombol Aksi (Edit, Hapus, Atur Bundle).
  - Modal Tambah & Edit Produk: Menambahkan dropdown pilih tingkatan (`Reguler`, `Premium`, `Eksklusif`) dan textarea spesifikasi bahan.
- **Halaman Manajemen Kategori ([app/Views/admin/kategori/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/kategori/index.php)):**
  - Tabel daftar kategori dengan tombol Tambah, Edit nama, dan Hapus.

## 11. Keamanan & Validasi
- Proteksi CSRF di setiap request form modal POST AJAX.
- Sanitasi nama berkas gambar acak dengan `$file->getRandomName()` guna mencegah *directory traversal* atau penimpaan file secara sengaja.
- Otorisasi ketat filter `auth:admin`.

## 12. Tugas Implementasi
- [x] **T04-01:** Eksekusi skrip migrasi penambahan kolom `bahan`, `tingkatan`, dan `sizes` pada tabel `produk`.
- [x] **T04-02:** Perbarui atribut `$allowedFields` pada [App\Models\ProdukModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php).
- [x] **T04-03:** Perbarui form modal Tambah & Edit di [app/Views/admin/produk/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/produk/index.php) untuk menginput tingkatan dan bahan.
- [x] **T04-04:** Perbarui method `store()` dan `update()` di [Admin\ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php) agar memvalidasi dan menyimpan kolom tingkatan dan bahan.
- [x] **T04-05:** Tampilkan badge tingkatan dan info bahan pada kolom DataTables `getData()` di [Admin\ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php#L30).
- [x] **T04-06:** Uji coba CRUD produk & kategori serta pastikan penghapusan produk membersihkan file gambar fisik di folder storage.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis |
|---|---|---|---|---|:---:|
| **TC-PROD-01** | Tambah produk baru lengkap | Login Admin | Nama: "Kaos Street Heavy", Harga: 165000, Stok: 10, Tingkatan: "premium", Bahan: "Heavyweight 18s", Foto valid | Produk tersimpan di DB dengan tingkatan premium dan bahan tercatat, muncul di tabel. | Normal |
| **TC-PROD-02** | Validasi harga negatif | Login Admin | Harga: -50000 | Sistem menolak simpan, menampilkan pesan "Harga harus lebih besar dari 0". | Negatif |
| **TC-PROD-03** | Upload file non-gambar | Login Admin | File: script.exe atau document.pdf | Sistem menolak simpan dengan pesan error validasi format file gambar. | Negatif |
| **TC-PROD-04** | Hapus kategori berelasi | Kategori memiliki 5 produk | Hapus kategori | Kategori terhapus, 5 produk tetap ada dengan `id_kategori = NULL`. | Normal |

## 14. Definition of Done
- [x] Kolom `bahan` dan `tingkatan` aktif di database dan model.
- [x] Admin dapat melakukan CRUD produk lengkap dengan bahan dan tingkatan (Reguler/Premium/Eksklusif).
- [x] Upload gambar aman dengan nama acak dan validasi format gambar.
- [x] Role Owner dan Pelanggan diblokir dari area `/admin/produk`.

## 15. Risiko & Opsional
- **Risiko:** Ukuran gambar besar memperlambat waktu muat website.
- **Mitigasi:** Batasi unggahan maksimal 2MB dan rekomendasikan kompresi gambar otomatis via library CI4 `\Config\Services::image()`.
- **Opsional:** Manajemen stok per variasi ukuran jika di masa depan 1 produk memiliki stok berbeda untuk S, M, L, XL.
