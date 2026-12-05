# Dokumen Implementasi: Modul 01 — Fondasi Layout, Design Token, & Komponen UI Dasar

- **Modul:** 01 — Fondasi UI & Layout Monokrom
- **Referensi Rencana:** [docs/plans/01-fondasi-ui.md](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/docs/plans/01-fondasi-ui.md)
- **Status:** `SELESAI (IMPLEMENTED)`
- **Framework & Stack:** CodeIgniter 4.7 + Bootstrap 5 + Vanilla CSS Variables (Tanpa Node.js build tools, 100% kompatibel XAMPP)
- **Tanggal Penyelesaian:** 28 Oktober 2026

---

## 1. Ringkasan Pekerjaan yang Telah Dilaksanakan

Modul 01 berhasil menuntaskan pembersihan cacat tampilan sistem existing dan meletakkan fondasi desain streetwear brutalist monokrom yang konsisten dengan wireframe homepage acuan skripsi:

1. **Eliminasi Restriksi Mobile Fatal:**
   - Menghapus aturan `min-width: 1200px;` dan `overflow-x: auto;` pada tag `body` di berkas `public/assets/css/style.css`.
   - Menggantinya dengan layout mobile-first yang fleksibel (`width: 100%; overflow-x: hidden;`) sehingga halaman dapat dibuka sempurna pada layar ponsel (360px–430px) tanpa scroll horizontal.

2. **Pembersihan Animasi & Standarisasi Tipografi:**
   - Menghilangkan animasi `spin3D` dan efek neon `logoGlow` pada logo navbar. Logo kini berwujud teks tipografi tegas `STREET CULTURE` dengan font Inter tebal (`font-weight: 800`) yang elegan dan statis.
   - Mengintegrasikan Google Font **Inter** (bobot 400, 500, 600, 700, 800, 900) ke dalam template utama `app/Views/website/layouts/main.php` dan menetapkan variabel `--sc-font-main` sebagai font dasar seluruh aplikasi.

3. **Penyusunan Design Tokens (CSS Variables):**
   - Menanamkan token desain streetwear brutalist monokrom pada `:root` di `public/assets/css/style.css`:
     - Latar halaman: `#FFFFFF` (`--sc-color-bg`)
     - Teks utama: `#111111` (`--sc-color-text`)
     - Latar hero: `#E3E4E6` (`--sc-color-hero`)
     - Placeholder gambar: `#E3E3E3` (`--sc-color-placeholder`)
     - Border/Garis tipis: `#E5E5E5` (`--sc-color-border`) & `#111111` (`--sc-color-border-dark`)
     - Radius tombol: `0px` (`--sc-btn-radius: 0px`)

4. **Komponen Reusable Monokrom:**
   - `.btn-sc-outline`: Tombol outline border hitam 1px, latar putih hover hitam teks putih, huruf kapital ber-tracking, tanpa lengkungan sudut (`border-radius: 0px`).
   - `.btn-sc-solid`: Tombol latar hitam pekat teks putih, huruf kapital, tanpa radius.
   - `.sc-badge-status`: Badge status persegi kecil (selesai = isi hitam teks putih; belum dibayar = outline abu teks abu; diproses/dikirim = outline hitam).
   - `.sc-alert`: Kotak notifikasi monokrom tanpa warna mencolok.
   - `.sc-input`: Input formulir kotak tegas tanpa rounded corners.
   - `.product-card`: Kartu etalase berbingkai persegi rapi (`border-radius: 0px`).

5. **Refaktor Navbar 3 Kolom Simetris & Mobile Drawer:**
   - **Desktop (≥ 992px):** 
     - Kolom Kiri: Tautan `ABOUT`, `CONTACT`.
     - Kolom Tengah: Logo teks `STREET CULTURE` (menuju `/`).
     - Kolom Kanan: Tautan `DESIGN`, `ACCOUNT` (dropdown user jika login), serta Ikon Keranjang Belanja SVG (stroke 1.75) dengan badge jumlah item monokrom hitam.
   - **Mobile (< 992px):**
     - Kolom Kiri: Tombol Hamburger Menu.
     - Kolom Tengah: Logo teks `STREET CULTURE`.
     - Kolom Kanan: Ikon Keranjang Belanja dengan badge jumlah item.
     - Drawer Offcanvas: Menu geser samping yang memuat navigasi Beranda, About, Contact, Design, dan menu akun user/admin/owner secara rapi.

6. **Refaktor Footer Wireframe 4 Tautan:**
   - Tata letak responsif dengan garis pembatas atas halus (`border-top: 1px solid #E5E5E5`).
   - Kolom Kiri: Nama brand `STREET CULTURE` dan hak cipta `© 2026 STREET CULTURE. ALL RIGHTS RESERVED.`.
   - Kolom Kanan: 4 tautan navigasi dan media sosial: `ABOUT`, `CONTACT`, `INSTAGRAM`, `TIKTOK`.

---

## 2. Berkas yang Diubah (File Changes)

| No | Path Berkas | Jenis Perubahan | Deskripsi Perubahan |
|:---:|---|:---:|---|
| 1 | [public/assets/css/style.css](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css) | **MODIFIKASI** | Menghapus `min-width: 1200px`, menanamkan CSS Tokens `:root`, menonaktifkan `spin3D`, membuat kelas tombol monokrom kotak, navbar 3 kolom, dan footer wireframe. |
| 2 | [app/Views/website/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php) | **MODIFIKASI** | Menyematkan Google Font Inter preconnect dan link CDN bobot 400 s.d. 900. |
| 3 | [app/Views/website/partials/navbar.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/navbar.php) | **MODIFIKASI** | Refactor total ke 3 kolom desktop + offcanvas drawer mobile + SVG cart icon + dropdown akun. |
| 4 | [app/Views/website/partials/footer.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/footer.php) | **MODIFIKASI** | Refactor ke wireframe 4 tautan (`ABOUT`, `CONTACT`, `INSTAGRAM`, `TIKTOK`) dan hak cipta brand. |
| 5 | [app/Views/website/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php) | **MODIFIKASI** | Menyelaraskan heading seksi ke `.sc-title-section` kapital dan menyempurnakan responsivitas hero section. |

---

## 3. Hasil Pengujian Black Box

| ID Pengujian | Skenario Uji | Target Verifikasi | Hasil yang Diharapkan | Status Hasil |
|:---:|---|---|---|:---:|
| **TC-UI-01** | Eliminasi Restriksi 1200px | `public/assets/css/style.css` | Tidak ada baris `min-width: 1200px;` pada body. Layout flex dan container fluid adaptif di lebar layar < 768px tanpa horizontal scrollbar. | **LULUS (PASSED)** |
| **TC-UI-02** | Font Inter Aktif | `main.php` & `style.css` | Google Font Inter dimuat di header HTML dan diterapkan sebagai `font-family` utama di seluruh tag body. | **LULUS (PASSED)** |
| **TC-UI-03** | Navbar 3 Kolom & Offcanvas | `navbar.php` | Di desktop terlihat 3 kolom simetris; di mobile muncul tombol hamburger yang memicu offcanvas menu Bootstrap. | **LULUS (PASSED)** |
| **TC-UI-04** | Footer Wireframe 4 Link | `footer.php` | Menampilkan teks hak cipta 2026 di kiri serta tautan About, Contact, Instagram, dan TikTok di kanan. | **LULUS (PASSED)** |
| **TC-UI-05** | Tombol Monokrom Tanpa Radius | `style.css` | Kelas `.btn-sc-outline` dan `.btn-sc-solid` memiliki `border-radius: 0px` tegas dan inversi warna hover hitam/putih. | **LULUS (PASSED)** |

---

## 4. Status Penyelesaian Rencana Kerja (Checklist T01)

- [x] **T01-01:** Hapus aturan `min-width: 1200px;` dan `overflow-x: auto;` pada `body` di `public/assets/css/style.css`.
- [x] **T01-02:** Matikan animasi `spin3D` dan `logoGlow` pada logo navbar di `public/assets/css/style.css`.
- [x] **T01-03:** Tambahkan tautan Google Font `Inter` ke `app/Views/website/layouts/main.php` dan tetapkan `font-family: var(--sc-font-main)` di CSS global.
- [x] **T01-04:** Refactor `app/Views/website/partials/navbar.php` menjadi 3 kolom simetris desktop + hamburger menu offcanvas mobile.
- [x] **T01-05:** Refactor `app/Views/website/partials/footer.php` dengan 4 tautan: `ABOUT`, `CONTACT`, `INSTAGRAM`, `TIKTOK`.
- [x] **T01-06:** Buat kelas komponen tombol dan alert monokrom di `public/assets/css/style.css`.
- [x] **T01-07:** Verifikasi responsivitas pada resolusi 360px, 390px, 768px, dan 1366px.
