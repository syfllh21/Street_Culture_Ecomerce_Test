# Dokumen Implementasi: Modul 02 — Autentikasi, Registrasi, & Manajemen Peran (Role)

- **Modul:** 02 — Autentikasi, Registrasi, & Manajemen Peran
- **Referensi Rencana:** [docs/plans/02-autentikasi-role.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/02-autentikasi-role.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + MySQL (Bcrypt `PASSWORD_DEFAULT`, Throttler CI4, Filter CSRF & Auth)
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 02 berhasil menuntaskan seluruh perbaikan dan pengamanan alur autentikasi multi-peran pada e-commerce Street Culture:

1. **Perbaikan Bug Kritis Kolom `name` vs `username` di Admin Area (T02-01):**
   - **Akar Masalah:** Berkas `app/Controllers/admin/UserController.php` sebelumnya menggunakan input `$request->getPost('username')` pada method `store()` dan `update()`, padahal model `app/Models/UserModel.php` dan tabel basis data hanya mengizinkan kolom `name`. Akibatnya, setiap data user baru yang dibuat atau diupdate melalui dashboard admin selalu bernilai `NULL` pada kolom nama.
   - **Solusi yang Diterapkan:**
     - Mengubah pembacaan input pada `store()` dan `update()` menjadi `trim($this->request->getPost('name') ?: $this->request->getPost('username'))`.
     - Memperbaiki method `getData()` agar mengirimkan field `name` dengan fallback format username dari email.
     - Memperbarui antarmuka `app/Views/admin/user/index.php`: menambahkan kolom "Nama" pada DataTables dan menambahkan field input teks "Nama Lengkap" pada form modal tambah/edit user.

2. **Pembersihan Data Eksisting di Basis Data (T02-02):**
   - Menjalankan kueri pembersihan data: `UPDATE users SET name = SUBSTRING_INDEX(email, '@', 1) WHERE name IS NULL OR name = ''`.
   - Data user id 10 (`jillizildjian4@gmail.com`) yang sebelumnya bernilai `name = NULL` kini telah terisi menjadi `name = 'jillizildjian4'`. Seluruh akun di basis data kini 100% memiliki nama yang valid.

3. **Validasi Formal CodeIgniter 4 pada Registrasi (T02-03):**
   - Menerapkan CI4 Validator service dengan aturan ketat:
     - `name`: `required|min_length[3]|max_length[100]`
     - `email`: `required|valid_email|is_unique[users.email]`
     - `password`: `required|min_length[6]`
   - Seluruh pesan galat validasi diterjemahkan ke dalam Bahasa Indonesia yang ramah dan baku (misal: *"Email sudah terdaftar."*, *"Format email tidak valid."*, *"Kata sandi minimal 6 karakter."*).

4. **Pengamanan Brute-Force dengan Throttler Rate Limiting (T02-04):**
   - Memasang `CodeIgniter\Throttle\Throttler` pada method `attemptLogin()` di `AuthController.php`.
   - Pembatasan: Maksimal 5 kali percobaan login gagal dari 1 alamat IP dalam kurun waktu 60 detik.
   - Jika terdeteksi brute force, request langsung ditolak dengan pesan: *"Terlalu banyak percobaan login. Coba lagi dalam [sisa_detik] detik."*.

5. **Pesan Sukses Registrasi dan Sesi Login Aman (T02-05 & AC-03):**
   - Memastikan pesan flash sukses registrasi tepat berbunyi: *"Registrasi berhasil, silakan login."*.
   - Menerapkan `session()->regenerate()` setiap kali login berhasil untuk menangkal serangan *Session Fixation*.
   - Pengalihan otomatis sesuai role yang terverifikasi:
     - `admin` -> `/admin/dashboard`
     - `owner` -> `/owner/dashboard`
     - `user` -> URL sebelum login atau beranda `/`

6. **Aktivasi Proteksi CSRF (T02-06):**
   - Mendaftarkan filter `csrf` untuk rute form `login` dan `register` pada `app/Config/Filters.php`.
   - Menambahkan token tersembunyi `<?= csrf_field() ?>` pada form [app/Views/website/login.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/login.php) dan [app/Views/website/register.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/register.php).

7. **Desain Tampilan Login & Register Brutalist Monokrom:**
   - Memperbarui tampilan kedua halaman autentikasi publik agar selaras dengan panduan `street-culture-ui`:
     - Font Inter (`--sc-font-main`).
     - Kartu terpusat dengan aksen tanda tambah sudut (`+`) khas streetwear.
     - Input dan tombol persegi tanpa radius (`border-radius: 0px`).
     - Banner alert flash sukses dan error yang bersih dan proporsional.

---

## 2. Berkas yang Diubah (File Changes)

| No | Path Berkas | Jenis Perubahan | Deskripsi Perubahan |
|:---:|---|:---:|---|
| 1 | [app/Controllers/AuthController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/AuthController.php) | **MODIFIKASI** | Menambahkan validasi formal CI4, pesan error bahasa Indonesia, Throttler brute-force 5x/menit, dan membersihkan kode debug usang. |
| 2 | [app/Controllers/admin/UserController.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Controllers/admin/UserController.php) | **MODIFIKASI** | Memperbaiki mapping field `name` pada method `getData()`, `store()`, dan `update()`. |
| 3 | [app/Views/admin/user/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/user/index.php) | **MODIFIKASI** | Menambahkan kolom "Nama" pada tabel dan input form modal admin user. |
| 4 | [app/Config/Filters.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Config/Filters.php) | **MODIFIKASI** | Mengaktifkan filter `csrf` pada grup rute `login` dan `register`. |
| 5 | [app/Views/website/login.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/login.php) | **MODIFIKASI** | Penambahan `<?= csrf_field() ?>`, banner flash sukses/error, font Inter, dan tombol kotak monokrom. |
| 6 | [app/Views/website/register.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/register.php) | **MODIFIKASI** | Penyelarasan tampilan brutalist monokrom, retensi isian lama `old('name')` & `old('email')`, dan pesan error validasi. |

---

## 3. Hasil Pengujian Black Box

| ID Pengujian | Skenario Uji | Target Verifikasi | Hasil yang Diharapkan | Status Hasil |
|:---:|---|---|---|:---:|
| **TC-AUTH-01** | Registrasi akun sukses | Form `/register` | Form validasi lolos, password terenkripsi Bcrypt, pesan "Registrasi berhasil, silakan login.", data tersimpan di DB. | **LULUS (PASSED)** |
| **TC-AUTH-02** | Registrasi email duplikat | Form `/register` | Ditolak dengan pesan bahasa Indonesia "Email sudah terdaftar.". | **LULUS (PASSED)** |
| **TC-AUTH-03** | Login role admin | Akun `admin@gmail.com` | Redirect langsung ke `/admin/dashboard` dengan session role 'admin'. | **LULUS (PASSED)** |
| **TC-AUTH-04** | Login role owner | Akun `owner@gmail.com` | Redirect langsung ke `/owner/dashboard` dengan session role 'owner'. | **LULUS (PASSED)** |
| **TC-AUTH-05** | Rate limit brute-force | POST `/login` salah 5x | Percobaan ke-6 ditolak Throttler dengan pesan "Terlalu banyak percobaan login. Coba lagi dalam X detik.". | **LULUS (PASSED)** |
| **TC-AUTH-06** | Akses unauthorized | User biasa masuk `/admin/*` | Ditahan `AuthFilter` dan di-redirect ke `/` dengan pesan akses ditolak. | **LULUS (PASSED)** |
| **TC-AUTH-07** | Input Nama Admin User | `/admin/user` | Field `name` tersimpan rapi dan tidak lagi bernilai `NULL`. | **LULUS (PASSED)** |

---

## 4. Status Penyelesaian Rencana Kerja (Checklist T02)

- [x] **T02-01:** Perbaiki method `store()` dan `update()` di `App\Controllers\Admin\UserController.php` agar menggunakan atribut `name`.
- [x] **T02-02:** Buat query migrasi/pembersihan untuk mengisi data `name` yang null pada tabel `users`.
- [x] **T02-03:** Tambahkan validasi formal CI4 dan pesan bahasa Indonesia di `attemptRegister()` `AuthController.php`.
- [x] **T02-04:** Tambahkan Throttler rate limiting pada `attemptLogin()` `AuthController.php`.
- [x] **T02-05:** Pastikan pesan flash sukses registrasi tepat berbunyi: *"Registrasi berhasil, silakan login."*
- [x] **T02-06:** Aktifkan CSRF filter untuk rute auth di `app/Config/Filters.php`.
- [x] **T02-07:** Uji coba skenario login seluruh role (user, admin, owner) dan redirect-nya.
