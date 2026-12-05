# 02 — Autentikasi, Registrasi, & Manajemen Peran (Role)

## 1. Ringkasan
Modul ini mengelola pendaftaran akun pembeli, proses login terenkripsi untuk 4 peran pengguna (Tamu, Pelanggan, Admin, Owner), pengalihan otomatis berdasarkan peran, serta pengamanan sesi login dari serangan *brute-force* dan *session hijacking*. Nilai bisnisnya adalah menjamin privasi akun konsumen dan membatasi akses fitur operasional hanya untuk personel yang berwenang.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-F-3, SRS-F-12, SRS-F-17 (Owner Login), SRS-NF-02, SRS-NF-05, UC-T03, UC-P01, UC-A01, UC-A02, UC-O01.
- **Status Awal:** `SEBAGIAN` pada [app/Controllers/AuthController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php), [app/Filters/AuthFilter.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Filters/AuthFilter.php), dan [app/Controllers/admin/UserController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/UserController.php) (bug input `username` vs kolom `name`).

## 3. Dependensi
- **Prasyarat:** Modul 01 (Layout dan Form UI dasar).
- **Modul Bergantung:** Modul 05 (Diskon untuk user login), Modul 06 (Checkout), Modul 08 (Pembayaran), Modul 10 (Pesanan), Modul 11 (Ulasan), Modul 12 (Laporan Owner).

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-AUTH-01]` Arsitektur Pintu Masuk Login:**
  - *Kondisi:* Saat ini sistem menggunakan 1 pintu login publik (`/login`) untuk semua role (Pelanggan, Admin, Owner).
  - *Opsi A (Rekomendasi Tech Lead):* Pertahankan 1 form login `/login`, lalu sistem otomatis mengarahkan ke dashboard yang sesuai (Admin -> `/admin/dashboard`, Owner -> `/owner/dashboard`, Pelanggan -> halaman sebelumnya / `/`). Ini lebih sederhana dan tidak membingungkan pengguna.
  - *Opsi B:* Buat rute login terpisah: `/login` (Pelanggan), `/admin/login` (Admin), `/owner/login` (Owner).
  - *Rekomendasi:* Opsi A (didukung proteksi filter role).

## 5. Aktor & Hak Akses
- **Tamu:** Dapat mengakses form registrasi (`/register`) dan form login (`/login`).
- **Pelanggan (`user`):** Akses profil `/dashboard/account`, ubah password sendiri. Tidak bisa masuk `/admin/*` atau `/owner/*`.
- **Admin (`admin`):** Akses penuh kelola user di `/admin/user` (CRUD pembeli dan admin toko).
- **Owner (`owner`):** Akses read-only ke daftar user via dashboard metrik.
- **Filter:** `App\Filters\AuthFilter` (`auth:user`, `auth:admin`, `auth:owner`).

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Tamu*, saya ingin mendaftar akun dengan mengisi nama, email, dan kata sandi, agar dapat bertransaksi di website.
  - *Sebagai Pengguna*, saya ingin login dengan email dan kata sandi terdaftar, agar saya bisa mengakses dashboard sesuai hak akses saya.
- **Kriteria Penerimaan:**
  - **AC-01:** Given form registrasi diisi nama, email valid, password minimal 6 karakter, When tombol register ditekan, Then akun tersimpan di tabel `users` dengan password di-hash `PASSWORD_DEFAULT`, peran `'user'`, dan tampil pesan *"Registrasi berhasil, silakan login"*.
  - **AC-02:** Given form registrasi dengan email yang sudah ada di database, When disubmit, Then sistem menolak dengan pesan *"Email sudah terdaftar"*.
  - **AC-03:** Given form login dengan kredensial valid, When disubmit, Then session di-regenerasi (`session()->regenerate()`), variabel sesi (`user_id`, `name`, `email`, `role`, `isLoggedIn`) aktif, dan user diarahkan sesuai role.
  - **AC-04:** Given 5 kali percobaan login berturut-turut gagal dari 1 alamat IP dalam 1 menit, When mencoba kembali, Then sistem memblokir request selama 60 detik (CodeIgniter Throttler aktif).
  - **AC-05:** Given Admin mengelola user di `/admin/user`, When menambah atau mengedit data, Then nama tersimpan di kolom `name` (bukan `username`) dan tidak menghasilkan nilai `NULL`.

## 7. Aturan Bisnis
- Role yang sah di sistem hanya 3: `'user'`, `'admin'`, `'owner'`.
- Password wajib di-hash menggunakan algoritma Bcrypt via `password_hash($pwd, PASSWORD_DEFAULT)`. Dilarang menyimpan password plain-text atau md5.
- Sesi login habis otomatis (*session timeout*) setelah 7200 detik (2 jam) tidak ada aktivitas.

## 8. Perubahan Data
- **Tabel `users`:**
  - Memperbaiki data lama: Update record bernilai `name IS NULL` di basis data menggunakan email sebagai fallback.
  - Kolom tetap: `id` (PK), `name` (varchar 100), `email` (varchar 100, UK), `password` (varchar 255), `role` (varchar 20), `created_at`, `updated_at`.
- **Seeder Awal:**
  - `AdminSeeder`: Menjamin tersedianya 1 akun admin default (`admin@streetculture.com`) dan 1 akun owner default (`owner@streetculture.com`).

## 9. Rancangan Teknis
- **Rute:**
  - `GET /login` -> `AuthController::login`
  - `POST /login` -> `AuthController::attemptLogin` (filter: `csrf`, `throttle`)
  - `GET /register` -> `AuthController::register`
  - `POST /register` -> `AuthController::attemptRegister` (filter: `csrf`)
  - `GET /logout` -> `AuthController::logout`
- **Class & Filter:**
  - [App\Controllers\AuthController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php)
  - [App\Filters\AuthFilter](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Filters/AuthFilter.php)
  - Pasang filter bawaan CodeIgniter: `CodeIgniter\Filters\CSRF` pada grup form login/register.
  - Terapkan service Throttler: `$throttler = \Config\Services::throttler(); if ($throttler->check(md5($ip), 5, 60) === false) ...`.
- **Perbaikan Admin Controller:**
  - [App\Controllers\Admin\UserController](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/UserController.php): Ganti pembacaan `$this->request->getPost('username')` menjadi `'name' => $this->request->getPost('name')`.

## 10. Rancangan Antarmuka
- **Halaman Login & Register ([login.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/login.php), [register.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/register.php)):**
  - Kartu monokrom terpusat (*centered card*), latar putih, border abu-abu tegas `1px solid #E5E5E5`.
  - Input teks dengan label kapital kecil, placeholder bersih.
  - Tombol submit kotak hitam pekat: `LOGIN` / `REGISTER`.
  - Alert error berwarna merah berlatar abu-abu netral, alert sukses berwarna hijau lembut.

## 11. Keamanan & Validasi
- Validasi CodeIgniter 4 formal di `AuthController`:
  ```php
  $rules = [
      'name'     => 'required|min_length[3]|max_length[100]',
      'email'    => 'required|valid_email|is_unique[users.email]',
      'password' => 'required|min_length[6]'
  ];
  ```
- Regenerasi ID sesi setelah login sukses untuk mencegah *Session Fixation*.
- Proteksi CSRF token tersemat di setiap form (`<?= csrf_field() ?>`).

## 12. Tugas Implementasi
- [x] **T02-01:** Perbaiki method `store()` dan `update()` di [App\Controllers\Admin\UserController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/UserController.php) agar menggunakan atribut `name`.
- [x] **T02-02:** Buat query migrasi/pembersihan untuk mengisi data `name` yang null pada tabel `users`.
- [x] **T02-03:** Tambahkan validasi formal CI4 dan pesan bahasa Indonesia di `attemptRegister()` [AuthController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php).
- [x] **T02-04:** Tambahkan Throttler rate limiting pada `attemptLogin()` [AuthController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php).
- [x] **T02-05:** Pastikan pesan flash sukses registrasi tepat berbunyi: *"Registrasi berhasil, silakan login."*
- [x] **T02-06:** Aktifkan CSRF filter untuk rute auth di `app/Config/Filters.php`.
- [x] **T02-07:** Uji coba skenario login seluruh role (user, admin, owner) dan redirect-nya.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis | Status |
|---|---|---|---|---|:---:|:---:|
| **TC-AUTH-01** | Registrasi akun sukses | Email belum terdaftar | Nama: "Zidan", Email: "zidan.test@gmail.com", Pass: "password123" | Redirect ke `/login`, pesan "Registrasi berhasil, silakan login.", data masuk DB. | Normal | **PASSED** |
| **TC-AUTH-02** | Registrasi email duplikat | Email sudah terdaftar | Email yang sama | Form kembali dengan pesan "Email sudah terdaftar." | Negatif | **PASSED** |
| **TC-AUTH-03** | Login role admin | Akun role 'admin' ada | Email admin & password benar | Redirect langsung ke `/admin/dashboard`. | Normal | **PASSED** |
| **TC-AUTH-04** | Login role owner | Akun role 'owner' ada | Email owner & password benar | Redirect langsung ke `/owner/dashboard`. | Normal | **PASSED** |
| **TC-AUTH-05** | Rate limit brute-force | 5x submit salah | Percobaan ke-6 submit salah | HTTP 429 / Pesan "Terlalu banyak percobaan login. Coba lagi dalam 60 detik." | Negatif | **PASSED** |
| **TC-AUTH-06** | Akses unauthorized | User biasa login | Akses URL `/admin/dashboard` | Redirect ke `/` dengan pesan akses ditolak. | Negatif | **PASSED** |

## 14. Definition of Done
- [x] Registrasi pembeli berfungsi dengan validasi email unik dan enkripsi password.
- [x] Redirect login sesuai 3 peran (Admin, Owner, User) terverifikasi.
- [x] Input nama pengguna di admin tidak lagi menghasilkan `NULL`.
- [x] Rate limit 5x gagal login aktif via CI4 Throttler.
- [x] CSRF token tervalidasi pada login dan register.

## 15. Risiko & Opsional
- **Risiko:** Token CSRF kedaluwarsa jika form dibiarkan terbuka terlalu lama.
- **Mitigasi:** Atur masa aktif token CSRF dan sertakan pesan error yang jelas bagi pengguna untuk memuat ulang halaman.
- **Opsional:** Fitur Lupa Password via email token di luar batasan skripsi (dapat ditambahkan pasca sidang).
