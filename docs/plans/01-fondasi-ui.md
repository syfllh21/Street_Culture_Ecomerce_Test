# 01 — Fondasi: Layout, Design Token, & Komponen UI Dasar

## 1. Ringkasan
Modul ini bertujuan membangun fondasi antarmuka pengguna yang terpadu, membersihkan cacat fatal CSS (khususnya pembatasan lebar desktop), dan menerapkan sistem token desain monokrom streetwear brutalist sesuai wireframe acuan skripsi. Nilai bisnisnya adalah menjamin aksesibilitas 100% pada perangkat ponsel pengguna Instagram (target pasar utama Street Culture) dan menciptakan citra merek pakaian jalanan yang berkelas dan konsisten.

## 2. Referensi
- **Kebutuhan Terkait:** SRS-NF-03 (*Tampilan responsif, sederhana, mudah dipahami di berbagai ukuran perangkat*).
- **Status Awal:** `MENYIMPANG` di [public/assets/css/style.css:L17](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L17) (`min-width: 1200px; overflow-x: auto;`), [app/Views/website/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php), dan [app/Views/website/partials/navbar.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/navbar.php).

## 3. Dependensi
- **Prasyarat:** Tidak ada (fondasi pertama yang harus diselesaikan).
- **Modul Bergantung:** Seluruh modul 02 s.d. 12 bergantung pada layout dan komponen dasar dari modul ini.

## 4. Keputusan Diperlukan
- **`[KEPUTUSAN-UI-01]` Penerapan Framework CSS:**
  - *Kondisi:* Repositori saat ini menggunakan Bootstrap 5.3.2 CDN + Vanilla CSS.
  - *Opsi A (Rekomendasi Tech Lead):* Pertahankan Bootstrap 5 CDN + Custom CSS Variables (`:root`), rapikan token desain (Inter, monokrom, tombol kotak), dan hilangkan `min-width: 1200px`. Opsi ini tidak menambah beban dependensi build Node.js pada hosting XAMPP.
  - *Rekomendasi:* Opsi A.

## 5. Aktor & Hak Akses
- **Aktor:** Tamu, Pelanggan, Admin, Owner (Publik UI diakses Tamu & Pelanggan; Admin & Owner memiliki layout dasar masing-masing).
- **Filter / Middleware:** Tidak ada filter pada asset publik.

## 6. User Story & Kriteria Penerimaan
- **User Story:**
  - *Sebagai Pengunjung dengan smartphone*, saya ingin mengakses website dengan tampilan yang proporsional dan tidak terpotong ke kanan, agar saya nyaman melihat katalog produk.
- **Kriteria Penerimaan:**
  - **AC-01:** Given layar perangkat dengan lebar 360px hingga 430px (smartphone), When membuka halaman apa pun, Then tidak terdapat horizontal scroll bar (`overflow-x: hidden`), teks terbaca jelas, dan tombol dapat ditekan dengan mudah.
  - **AC-02:** Given antarmuka publik, When halaman dimuat, Then font utama yang aktif adalah Google Font **Inter** secara konsisten.
  - **AC-03:** Given navbar utama, When dibuka di desktop, Then menampilkan 3 zona simetris: Kiri (`ABOUT`, `CONTACT`), Tengah (Logo statis tanpa animasi berputar tiada henti), Kanan (`DESIGN`, `ACCOUNT`, Ikon Keranjang dengan badge).
  - **AC-04:** Given tombol utama (CTA), When dirender, Then berwujud persegi tegas tanpa lengkungan (*sharp border*, `border-radius: 0px`) dengan huruf kapital berjarak (*letter-spacing*).

## 7. Aturan Bisnis
- Palet warna wajib mematuhi panduan monokrom: Putih (`#FFFFFF`), Hitam Pekat (`#000000` / `#111111`), Abu Netral Hero (`#E3E4E6`), Abu Garis (`#E5E5E5`).
- Tidak boleh ada animasi berputar terus-menerus pada logo utama brand.
- Lebar kontainer maksimal desktop dibatasi 1440px (`max-width: 1440px; margin: 0 auto;`).

## 8. Perubahan Data
- **Database:** Tidak ada perubahan skema database pada modul ini.

## 9. Rancangan Teknis
- **Berkas CSS Utama:**
  - Revisi [public/assets/css/style.css](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css) untuk menyematkan CSS Custom Properties / Design Tokens:
    ```css
    :root {
      --sc-font-main: 'Inter', -apple-system, sans-serif;
      --sc-color-bg: #FFFFFF;
      --sc-color-hero: #E3E4E6;
      --sc-color-text: #111111;
      --sc-color-muted: #777777;
      --sc-color-border: #E5E5E5;
      --sc-btn-radius: 0px;
    }
    ```
- **Revisi Layout:**
  - Update [app/Views/website/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php): ganti pemanggilan font Poppins dengan `https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap`.
  - Update [app/Views/website/partials/navbar.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/navbar.php) dan [footer.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/footer.php).

## 10. Rancangan Antarmuka
- **Sketsa Outline Blok Header (Desktop):**
  ```
  +-----------------------------------------------------------------------------------+
  |  [ABOUT]   [CONTACT]       |      [STREET CULTURE LOGO]      |   [DESIGN] [ACCOUNT] [CART (0)] |
  +-----------------------------------------------------------------------------------+
  ```
- **Sketsa Outline Blok Header (Mobile):**
  ```
  +-----------------------------------------------------------------------------------+
  |  [HAMBURGER MENU]          |      [STREET CULTURE LOGO]      |                 [CART (0)] |
  +-----------------------------------------------------------------------------------+
  ```
- **Komponen Dasar Reusable:**
  - `.btn-sc-outline`: Tombol border hitam 2px, teks kapital, latar transparan hover hitam teks putih.
  - `.btn-sc-solid`: Tombol latar hitam pekat teks putih.
  - `.sc-badge-status`: Badge status persegi kecil untuk riwayat/pesanan.
  - `.sc-card-product`: Kartu produk berbingkai abu-abu lembut dengan rasio gambar 1:1.

## 11. Keamanan & Validasi
- Pastikan CDN dimuat dari penyedia tepercaya (jsdelivr, cdnjs, googleapis) dengan atribut rel/integrity.
- Sanitasi keluaran dinamis pada partials dengan `esc()`.

## 12. Tugas Implementasi
- [x] **T01-01:** Hapus aturan `min-width: 1200px;` dan `overflow-x: auto;` pada `body` di [public/assets/css/style.css](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css).
- [x] **T01-02:** Matikan animasi `spin3D` dan `logoGlow` pada logo navbar di `public/assets/css/style.css`.
- [x] **T01-03:** Tambahkan tautan Google Font `Inter` ke [app/Views/website/layouts/main.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/layouts/main.php) dan tetapkan `font-family: var(--sc-font-main)` di CSS global.
- [x] **T01-04:** Refactor [app/Views/website/partials/navbar.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/navbar.php) menjadi 3 kolom simetris desktop + hamburger menu offcanvas mobile.
- [x] **T01-05:** Refactor [app/Views/website/partials/footer.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/footer.php) dengan 4 tautan: `ABOUT`, `CONTACT`, `INSTAGRAM`, `TIKTOK`.
- [x] **T01-06:** Buat kelas komponen tombol dan alert monokrom di `public/assets/css/style.css`.
- [x] **T01-07:** Verifikasi responsivitas pada resolusi 360px, 390px, 768px, dan 1366px via Chrome DevTools.

## 13. Rencana Pengujian Black Box
| ID | Skenario | Prasyarat | Input | Hasil Diharapkan | Jenis | Status |
|---|---|---|---|---|:---:|:---:|
| **TC-UI-01** | Render antarmuka mobile 360px | Buka beranda di DevTools mobile | Resolusi layar 360x800px | Tidak ada horizontal scroll bar, navbar berubah jadi menu hamburger, logo tetap di tengah. | Normal | **PASSED** |
| **TC-UI-02** | Verifikasi font Inter | Buka beranda | Inspect element pada teks heading | Computed font-family adalah "Inter", sans-serif. | Normal | **PASSED** |
| **TC-UI-03** | Tampilan footer 4 kolom link | Scroll ke dasar halaman | Akses footer | Terlihat tautan About, Contact, Instagram, dan TikTok. | Normal | **PASSED** |

## 14. Definition of Done
- [x] Berkas `style.css` bersih dari `min-width: 1200px`.
- [x] Font Inter aktif di seluruh halaman website.
- [x] Navbar 3 kolom dan footer 4 link terpasang rapi.
- [x] Lolos pengujian bebas horizontal scroll di resolusi 360px.

## 15. Risiko & Opsional
- **Risiko:** Beberapa halaman view lama yang memakai inline margin/padding besar bisa bergeser.
- **Mitigasi:** Standarisasi container grid dengan kelas `.sc-container`.
- **Opsional:** Konversi ke Tailwind CSS dapat dipertimbangkan di masa depan jika tim ingin utility-first compiler.
