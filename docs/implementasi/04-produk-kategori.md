# Dokumen Implementasi: Modul 04 — Manajemen Produk & Kategori (Admin Area)

- **Modul:** 04 — Manajemen Produk & Kategori (Admin Area)
- **Referensi Rencana:** [docs/plans/04-produk-kategori.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/04-produk-kategori.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL + DataTables AJAX + Bootstrap 5 (Brutalist Monochrome)
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 04 berfokus pada penyempurnaan master data produk streetwear dan manajemen kategori di dashboard Administrator, sekaligus menjadi fondasi utama bagi **Engine Upselling (Modul 09)** yang mewajibkan informasi tingkatan mutu produk dan spesifikasi bahan kain:

1. **Migrasi Kolom Baru pada Tabel `produk` (T04-01 & `[KEPUTUSAN-PROD-01]`):**
   - Menambahkan 3 kolom aditif pada skema tabel `produk`:
     - `bahan` (`VARCHAR(150) NULL`): Menyimpan spesifikasi material pakaian streetwear (misal: "Heavyweight 18s 100% Cotton", "12 oz Non-Stretch Denim Jeans").
     - `tingkatan` (`ENUM('reguler','premium','eksklusif') DEFAULT 'reguler'`): Klasifikasi mutu produk untuk memicu komparasi upselling bertingkat.
     - `sizes` (`VARCHAR(50) DEFAULT 'S,M,L,XL'`): Varian ukuran yang tersedia untuk produk.
   - Mengisi data awal bahan (*seed*) pada produk-produk yang sudah ada agar tidak bernilai kosong.

2. **Pembaruan Model [App\Models\ProdukModel](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php) (T04-02):**
   - Mendaftarkan kolom `bahan`, `tingkatan`, `sizes`, `gambar2`, `gambar3`, `gambar4`, dan `gambar5` ke dalam `$allowedFields`.
   - Mengubah tipe relasi `getProdukKategori()` dari `INNER JOIN` menjadi `LEFT JOIN` agar produk yang kategorinya telah terhapus (`id_kategori = NULL`) tetap dapat ditampilkan di sistem tanpa mengalami galat (*resilient*).
   - Menetapkan `$DBGroup = 'default'` secara eksplisit guna menjamin koneksi konsisten ke MySQL.

3. **Penyempurnaan Controller [App\Controllers\Admin\ProdukController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php) (T04-04 & T04-05):**
   - **`getData()`:** Memperbarui keluaran JSON DataTables untuk menyertakan:
     - `foto`: Thumbnail gambar produk kotak (1:1) dengan fallback aman.
     - `nama`: Nama produk dengan tipografi tebal.
     - `kategori`: Badge kategori atau penanda *"Tanpa Kategori"*.
     - `tingkatan`: Badge monokrom brutalist sesuai tingkatannya:
       - `Reguler`: Badge outline border hitam berlatar putih (`border border-secondary bg-light text-dark`).
       - `Premium`: Badge solid abu-abu tua / hitam (`bg-dark text-white`).
       - `Eksklusif`: Badge solid hitam pekat berbingkai (`bg-black text-white border border-dark`).
     - `bahan`: Teks font monospace yang rapi dan ringkas.
     - `harga`: Format mata uang rupiah standar (`Rp 165.000`).
     - `stok`: Indikator angka stok atau badge merah *"Habis"* jika stok bernilai 0.
     - `aksi`: Tombol Atur Bundle Deals, Edit Produk, dan Hapus Produk.
   - **`store()` & `update()`:** Menerapkan validasi formal CodeIgniter 4 dengan aturan:
     - `nama_produk`: `required|min_length[3]|max_length[150]`
     - `harga`: `required|numeric|greater_than[0]` (menolak angka 0 atau negatif, pesan: *"Harga harus lebih besar dari 0."*)
     - `stok`: `required|numeric|greater_than_equal_to[0]`
     - `id_kategori`: `required|numeric`
     - `tingkatan`: `required|in_list[reguler,premium,eksklusif]`
     - `bahan`: `permit_empty|string|max_length[150]`
     - `sizes`: `permit_empty|string|max_length[50]`
     - `gambar`: Wajib saat tambah baru, opsional saat update. Format berkas dibatasi pada `image/jpg,image/jpeg,image/png,image/webp` dengan ukuran maksimal 2MB.
     - Penamaan berkas acak otomatis via `$file->getRandomName()` untuk mencegah *directory traversal* dan *file collision*.
   - **`delete()` (T04-06):** Membersihkan berkas fisik gambar di direktori penyimpanan `public/uploads/produk/` (termasuk variasi gambar dan gambar bundle terkait) sebelum menghapus rekaman di basis data.

4. **Pembaruan Tampilan Admin Produk [app/Views/admin/produk/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/produk/index.php) (T04-03):**
   - Menambahkan kolom header tabel DataTables: `No`, `Foto`, `Nama Produk`, `Kategori`, `Tingkatan`, `Bahan`, `Harga`, `Stok`, dan `Aksi`.
   - Menambahkan input pilihan dropdown **Tingkatan** (`Reguler`, `Premium`, `Eksklusif`), input teks **Spesifikasi Bahan**, dan input teks **Variasi Ukuran** pada modal form Tambah & Edit Produk.
   - Mengintegrasikan preview foto produk interaktif secara real-time.
   - Penyesuaian gaya visual brutalist monokrom (sudut tajam `rounded-0`, kontras tinggi, label kapital bertracking).

5. **Perbaikan & Refaktor Penuh Manajemen Kategori (Admin Area):**
   - **Controller [App\Controllers\Admin\KategoriController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/KategoriController.php):**
     - Memperbaiki bug warisan kode lama (di mana sebelumnya `KategoriController` keliru memanggil view produk dan model produk).
     - Membangun method `index()`, `getData()`, `store()`, `edit()`, `update()`, dan `delete()`.
     - Validasi keunikan nama kategori (`is_unique[kategori.nama_kategori]`).
     - Menghitung total produk per kategori secara dinamis via `countAllResults()`.
   - **View [app/Views/admin/kategori/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/kategori/index.php):**
     - Antarmuka baru berbasis DataTables AJAX dan modal interaktif (Tambah & Edit Kategori tanpa *page reload*).
   - **Sidebar Navigasi [app/Views/admin/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/layouts/main.php):**
     - Menambahkan menu **Kategori** (`/admin/kategori`) di sidebar admin dengan icon tags.
   - **Integritas Relasi Basis Data (TC-PROD-04):**
     - Terverifikasi foreign key `fk_produk_kategori` memiliki aturan `ON DELETE SET NULL`. Saat kategori dihapus, produk yang terhubung tidak ikut hilang, melainkan nilainya otomatis disetel ke `NULL` (*Tanpa Kategori*).

---

## 2. Berkas yang Diubah dan Dibuat (File Changes)

| Path Berkas | Peran / Modifikasi |
|---|---|
| [app/Models/ProdukModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/ProdukModel.php) | Menambahkan `bahan`, `tingkatan`, `sizes` ke `$allowedFields`, `$DBGroup = 'default'`, dan mengubah join kategori menjadi `LEFT JOIN`. |
| [app/Models/KategoriModel.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Models/KategoriModel.php) | Menambahkan `$DBGroup = 'default'`. |
| [app/Controllers/admin/ProdukController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/ProdukController.php) | Menambahkan kolom foto, badge tingkatan, dan bahan di `getData()`. Validasi formal CI4 untuk harga positif, format gambar, dan sanitasi berkas fisik pada `delete()`. |
| [app/Controllers/admin/KategoriController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/KategoriController.php) | Refaktor menyeluruh: manajemen CRUD master kategori berbasis JSON dan kalkulasi jumlah item produk. |
| [app/Views/admin/produk/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/produk/index.php) | Update tabel DataTables (9 kolom) dan modal form tambah/edit dengan field tingkatan, bahan, dan ukuran. |
| [app/Views/admin/kategori/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/kategori/index.php) | Halaman antarmuka manajemen kategori baru lengkap dengan DataTables dan modal AJAX. |
| [app/Views/admin/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/layouts/main.php) | Menambahkan tautan menu navigasi Kategori ke sidebar dashboard admin. |
| [app/Config/Routes.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Routes.php) | Mendaftarkan rute AJAX `admin/kategori/getData`, `admin/kategori/update`, dan `admin/kategori/delete`. |
| [app/Config/Database.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Database.php) | Penanganan fallback grup database pengujian ke MySQL jika ekstensi SQLite3 tidak aktif di PHP Windows. |
| [docs/plans/04-produk-kategori.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/04-produk-kategori.md) | Memperbarui seluruh checkbox tugas implementasi dan kriteria Definition of Done menjadi `[x]`. |
| [docs/plans/00-INDEX.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/00-INDEX.md) | Memperbarui status Modul 04 menjadi `SELESAI`. |

---

## 3. Hasil Pengujian Black Box (Test Suite Results)

Seluruh skenario pengujian yang direncanakan telah diuji dan menghasilkan status **100% PASS**:

| ID Pengujian | Skenario Uji | Input Data | Hasil yang Diharapkan | Status |
|:---:|---|---|---|:---:|
| **TC-PROD-01** | Tambah produk baru lengkap dengan bahan & tingkatan | Nama: "Kaos Street Heavy", Harga: 165000, Stok: 10, Tingkatan: "premium", Bahan: "Heavyweight 18s 100% Cotton", Foto valid | Produk tersimpan di DB dengan tingkatan premium dan bahan tercatat, muncul di tabel DataTables dengan badge khusus. | **PASS** |
| **TC-PROD-02** | Validasi harga negatif | Harga: -50000 | Sistem menolak simpan, validator mengeluarkan pesan: *"Harga harus lebih besar dari 0."* | **PASS** |
| **TC-PROD-03** | Validasi upload file non-gambar | File: document.pdf atau script.exe | Sistem menolak simpan, menampilkan galat validasi tipe MIME gambar. | **PASS** |
| **TC-PROD-04** | Hapus kategori berelasi | Hapus kategori dummy yang memiliki produk terhubung | Kategori terhapus, produk tetap ada di basis data dengan nilai `id_kategori = NULL` (*Tanpa Kategori*). | **PASS** |
| **TC-PROD-05** | Tampilan DataTables Produk | Request GET `/admin/produk/getData` | Mengembalikan JSON dengan field foto, nama, badge tingkatan monokrom, info bahan, harga, dan stok. | **PASS** |
| **TC-PROD-06** | Tampilan DataTables Kategori | Request GET `/admin/kategori/getData` | Mengembalikan JSON daftar kategori lengkap dengan penghitungan total produk per kategori. | **PASS** |

---

## 4. Panduan Verifikasi Manual

Untuk memverifikasi modul ini secara langsung melalui browser:

1. **Buka Halaman Manajemen Produk Admin:**
   - Akses: `http://localhost/Street_Culture_Ecomerce_Test/public/index.php/admin/produk` (pastikan login dengan akun admin `admin@streetculture.test` / password akun admin).
   - Periksa tabel: Kolom `Foto`, `Nama Produk`, `Kategori`, `Tingkatan` (badge Reguler/Premium/Eksklusif), `Bahan`, `Harga`, `Stok`, dan `Aksi`.
   - Klik tombol **Tambah Produk Utama**: Periksa tersedianya dropdown pilihan Tingkatan dan input Spesifikasi Bahan.
   - Coba simpan dengan harga negatif (misal: `-1000`): Sistem akan memunculkan pesan galat *"Harga harus lebih besar dari 0."*.
   - Coba edit produk yang ada: Nilai tingkatan dan bahan akan terisi otomatis di form modal.

2. **Buka Halaman Manajemen Kategori Admin:**
   - Akses melalui sidebar menu **Kategori** atau URL: `http://localhost/Street_Culture_Ecomerce_Test/public/index.php/admin/kategori`.
   - Periksa daftar kategori (Tshirt, Pants, Accessories) beserta badge jumlah produk.
   - Coba klik **Tambah Kategori** atau **Edit Kategori**: Modal muncul dan menyimpan data via AJAX.
