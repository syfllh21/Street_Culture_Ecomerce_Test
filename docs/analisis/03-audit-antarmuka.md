# Dokumen Audit Antarmuka & Desain Visual (UI/UX Audit)
**Brand:** Street Culture  
**Tanggal Analisis:** 28 Oktober 2026  
**Dokumen Acuan:** Wireframe Homepage Street Culture (Laporan Skripsi) vs Implementasi Kode Existing

---

## 1. Perbandingan Terinci: Implementasi Existing vs Wireframe Acuan

Wireframe homepage pada laporan skripsi Street Culture mengusung estetika **streetwear brutalist / editorial modern**: monokrom (hitam, putih, abu-abu netral), tipografi tajam sans-serif (*Inter*), tombol kotak tanpa radius (*sharp square outline*), huruf kapital berjarak (*letter-spacing*), dan tata letak minimalis yang teratur.

Berikut audit komparasi elemen demi elemen:

| Komponen Antarmuka | Spesifikasi Wireframe Acuan (Skripsi) | Implementasi Existing (Kode Riil) | Status Kepatuhan | Bukti Kode Sumber |
|---|---|---|:---:|---|
| **Struktur Header / Navbar** | **3 Kolom Terpisah Simetris:**<br>- Kiri: `ABOUT`, `CONTACT`<br>- Tengah: Logo grafis `STREET CULTURE`<br>- Kanan: `DESIGN`, `ACCOUNT`, Ikon Keranjang | Navbar Bootstrap terpusat dengan logo di tengah. Ikon keranjang ditaruh di `.cart-wrapper` dengan posisi absolut. Teks navbar tidak terpisah 3 kolom secara simetris murni. | **SEBAGIAN** | [navbar.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/navbar.php#L1-L40), [style.css:L21-L45](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L21-L45) |
| **Animasi Logo Navbar** | Logo statis minimalis atau interaksi hover halus. | Logo memiliki animasi berputar tiada henti 3D: `animation: spin3D 5s linear infinite, logoGlow 3s ease-in-out infinite`. Efek ini sangat mendistraksi dan tidak sesuai estetika streetwear premium. | **MENYIMPANG** | [style.css:L81-L100](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L81-L100) |
| **Hero Section** | Latar abu-abu netral (`#E3E4E6`), memuat teks `"WELCOME TO"`, judul utama besar, tagline brand, dan tombol outline kotak `"SHOP NOW"`. | Hanya elemen kosong `<section class="hero-bg" id="home"></section>` yang mengambil background gambar `bg-hero.png`. Tidak ada teks "WELCOME TO", headline, tagline, maupun tombol outline "SHOP NOW". | **MENYIMPANG** | [index.php:L5](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php#L5), [style.css:L110](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L110) |
| **Seksi Filosofi Brand** | Paragraf pengantar nilai dan filosofi brand Street Culture ("Street Culture lahir dari semangat..."). | Paragraf beranda (`showcase-desc`) justru menjelaskan fitur teknis website: *"On this website, we bring you the Cross-Selling feature..."*. Filosofi brand malah dipindah ke halaman `/about`. | **MENYIMPANG** | [index.php:L13-L19](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php#L13-L19), [about.php:L11-L21](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/about.php#L11-L21) |
| **Seksi "CHOOSE YOUR ITEM"** | Judul kapital `CHOOSE YOUR ITEM`, 3 kolom kartu kategori: `T-SHIRT`, `PANTS`, `ACCESSORIES` dengan placeholder gambar abu-abu. | Judul `CHOOSE YOUR ITEM` ada, 3 kolom gambar kategori ada (`brand-link1.png`, `brand-link2.png`, `brand-link3.png`). | **SESUAI** | [index.php:L24-L56](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php#L24-L56) |
| **Seksi Editorial Tiga Kotak** | Tiga kotak editorial streetwear bertuliskan: `"DON'T FORGET THE STREET"` / `"STAY IN YOUR CULTURE"`. | Diganti dengan slider background gambar besar bergerak (`.our-bg-slider` dengan `bg-slide` 4 track). Tiga kotak editorial teks tidak ditemukan. | **MENYIMPANG** | [index.php:L62-L69](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php#L62-L69), [style.css:L180-L210](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L180-L210) |
| **Struktur Footer** | Memuat 4 tautan navigasi & media sosial: `ABOUT`, `CONTACT`, `INSTAGRAM`, `TIKTOK`. | Hanya berupa kontainer abu-abu gelap yang menampilkan 1 gambar logo statis (`logo-footer.png`). Tidak ada tautan menu dan ikon sosial media. | **MENYIMPANG** | [footer.php:L1-L10](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/partials/footer.php#L1-L10) |
| **Tipografi Global** | Font `Inter`, sans-serif, berkarakter industrial/streetwear modern. | Diatur ke `'Poppins', sans-serif` di `style.css:L13`. Meskipun beberapa view spesifik memuat style inline `'Inter'`, terjadi benturan (*font clash*) antar halaman. | **MENYIMPANG** | [style.css:L13](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L13), [checkout.php:L10](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L10) |
| **Bentuk Tombol (Button Styling)** | Tombol outline tegas, sudut persegi tanpa lengkungan (`border-radius: 0px`), huruf kapital dengan letter-spacing. | Sebagian besar tombol menggunakan gaya oval/pil (`border-radius: 50px` / `rounded-pill`), seperti tombol WhatsApp/IG di contact, tombol BUY NOW di detail produk, tombol checkout, dsb. | **MENYIMPANG** | [contact.php:L32](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/contact.php#L32), [product_detail.php:L70](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php#L70), [checkout.php:L161](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php#L161) |
| **Palet Warna** | Monokrom: Hitam (`#000000`), Putih (`#FFFFFF`), Abu-abu (`#E3E4E6`, `#777777`, `#F2F2F2`). | Menggunakan warna acak: tombol WhatsApp hijau terang (`#52b83a`), gradien Instagram ungu-oranye, border biru (`#3498db`) di item keranjang, status badge oranye dan biru Bootstrap. | **MENYIMPANG** | [contact.php:L49-L58](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/contact.php#L49-L58), [cart.php:L42](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php#L42) |

---

## 2. Audit Responsivitas & Cacat Fatal Tampilan (SRS-NF-03)

### 2.1 Cacat Kritis: `min-width: 1200px` pada Tag `body`
Pada berkas [public/assets/css/style.css:L10-L18](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/public/assets/css/style.css#L10-L18):
```css
body {
    background: #fff;
    color: #000;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    overflow-x: auto;
    padding-top: 90px;
    min-width: 1200px; /* <-- CACAT FATAL */
}
```
**Dampak:**
- Aturan `min-width: 1200px` memaksa halaman berukuran minimal 1200 piksel terlepas dari ukuran layar perangkat pengguna.
- Saat diakses dari smartphone (lebar layar tipikal 360px - 430px) atau tablet (768px - 1024px), antarmuka tidak mengecil secara proporsional, melainkan terpotong ke kanan dan memunculkan horizontal scrollbar yang sangat mengganggu.
- Ini merupakan **pelanggaran langsung terhadap SRS-NF-03** (*tampilan responsif di berbagai ukuran perangkat*). Mengingat brand Street Culture membidik audiens media sosial (Instagram pre-order), lebih dari 80% pengguna dipastikan mengakses web melalui ponsel.

### 2.2 Breakpoints & Media Queries yang Tidak Konsisten
- Berkas `cart.css`, `detail.css`, dan `style.css` memiliki media queries yang bertabrakan dengan Bootstrap 5 grid system.
- Banyak view menggunakan inline style `<div style="max-width: 1100px; margin: 120px auto...">` yang mengabaikan kontainer Bootstrap `.container-fluid`.

---

## 3. Inventaris Seluruh Halaman yang Ada (Existing Pages)

### 3.1 Halaman Publik & Pelanggan
1. **Beranda (`/`):** [app/Views/website/index.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/index.php) — Memuat hero gambar kosong, teks fitur cross-selling, 3 tombol kategori, dan background slider.
2. **Kategori T-Shirt (`/category/tshirt`):** [app/Views/website/category/tshirt.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/category/tshirt.php) — Grid produk kaos, input pencarian, dan seksi Best Seller.
3. **Kategori Pants (`/category/pants`):** [app/Views/website/category/pants.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/category/pants.php) — Grid produk celana.
4. **Kategori Accessories (`/category/accessories`):** [app/Views/website/category/accessories.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/category/accessories.php) — Grid aksesoris (topi, gelang).
5. **Katalog Lengkap (`/catalog`):** Menggunakan view yang sama dengan `category/tshirt.php`.
6. **Detail Produk (`/detail/(:num)` & `/product/(:num)`):** [app/Views/website/product_detail.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php) — Galeri gambar slider, nama, harga, deskripsi, ukuran, tombol aksi, dan modal bundle cross-selling.
7. **Detail Bundle Khusus (`/home/bundle_detail/(:num)`):** [app/Views/website/product_bundle.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_bundle.php) — Halaman rincian paket kombo streetwear.
8. **Profil Brand (`/about`):** [app/Views/website/about.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/about.php) — Narasi sejarah brand, alamat Jl. Panglejar No. 27 Subang, peta denah lokasi, dan poster seni.
9. **Kontak Kami (`/contact`):** [app/Views/website/contact.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/contact.php) — Tombol tautan WhatsApp dan Instagram.
10. **Galeri Desain (`/design`):** [app/Views/website/design.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/design.php) — Grid masonry foto karya dan ilustrasi grafis.
11. **Login & Registrasi (`/login`, `/register`):** [app/Views/website/login.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/login.php), [register.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/register.php) — Form otentikasi akun.
12. **Akun Pengguna (`/dashboard/account`):** [app/Views/website/account.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/account.php) — Informasi profil user.
13. **Keranjang Belanja (`/dashboard/cart`):** [app/Views/website/cart.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php) — Tabel daftar barang yang dimasukkan ke sesi keranjang.
14. **Checkout (`/dashboard/checkout`):** [app/Views/website/checkout.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/checkout.php) — Form alamat kirim, ringkasan belanja, dan gambar dummy QRIS.
15. **Riwayat Pembelian (`/dashboard/riwayat`):** [app/Views/website/riwayat_pembelian.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pembelian.php) — Tabel pesanan user, status badge, modal upload bukti bayar.
16. **Pelacakan Pesanan (`/dashboard/lacak`):** [app/Views/website/lacak_pesanan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lacak_pesanan.php) — Daftar pesanan dengan info resi.
17. **Detail Resi Pengiriman (`/dashboard/lihat_resi/(:num)`):** [app/Views/website/lihat_resi.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php) — Invoice resi dan tombol link luar ke J&T Express.
18. **Beri Ulasan (`/dashboard/ulasan`):** [app/Views/website/ulasan.php](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/ulasan.php) — Form modal rating bintang ulasan.

### 3.2 Halaman Admin & Owner
- **Admin Dashboard & CRUD:** [app/Views/admin/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/admin/) memuat dashboard statistik, tabel produk & atur bundle, kategori, pesanan, user, setting background, dan laporan.
- **Owner Dashboard & Report:** [app/Views/owner/](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/owner/) memuat dashboard grafik omzet dan halaman cetak laporan penjualan bersih.

---

## 4. Halaman yang BELUM ADA SAMA SEKALI (Missing Views)

Untuk memenuhi laporan skripsi dan PRD, sistem memerlukan halaman/komponen baru berikut:

1. **Halaman Pesanan Selesai / Thank You Page (`/order/success/(:id)`):**
   - Halaman konfirmasi pembayaran sukses setelah transaksi Midtrans diverifikasi.
   - **Elemen Krusial:** Menjadi lokasi pemicu (trigger modal/seksi) fitur **Upselling** yang menawarkan produk sejenis dengan tingkatan lebih tinggi (Reguler vs Premium vs Eksklusif).
2. **Komponen Tampilan Ulasan pada Halaman Detail Produk:**
   - Bagian bawah halaman detail produk yang merangkum rata-rata bintang (1-5) dan testimoni pembeli yang telah terverifikasi.
3. **Komponen / Badge Diskon pada Kartu Produk:**
   - Tampilan visual harga coret (misal: ~Rp 150.000~ **Rp 120.000**) dan label persentase diskon (`-20%`).
4. **Halaman Modal Pembayaran Payment Gateway (Snap Popup / Redirect):**
   - Integrasi antarmuka Snap Midtrans yang menampilkan pilihan pembayaran resmi: QRIS GoPay/ShopeePay, Virtual Account (BCA, Mandiri, BNI, BRI), dan Alfamart/Indomaret.
5. **Modul Pengelolaan Upselling di Admin:**
   - Halaman admin untuk mengonfigurasi mapping upselling: produk reguler -> produk premium/eksklusif, komparasi bahan (misal cotton 24s vs cotton combed 18s heavy), dan selisih harga.
6. **Modul Pengelolaan Diskon di Admin:**
   - Halaman admin untuk membuat voucher atau diskon langsung pada produk tertentu dengan periode aktif.

---

## 5. Audit State: Kosong (Empty), Galat (Error), & Pemuatan (Loading)

| Skenario / State | Kondisi Saat Ini | Evaluasi & Rekomendasi |
|---|---|---|
| **Keranjang Kosong** | Teks sederhana: *"Keranjang belanja Anda kosong."* dengan link "Kembali Belanja" ([cart.php:L105](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/cart.php#L105)). | Sesuai secara fungsi, namun gaya tipografi perlu diselaraskan dengan estetika monokrom brand. |
| **Pencarian Produk Kosong** | Teks: *"No products found. Try another keyword."* ([tshirt.php:L57](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/category/tshirt.php#L57)). | **Menyimpang dari SRS:** Skripsi mewajibkan kalimat bahasa Indonesia: *"Produk tidak ditemukan"*. |
| **Riwayat Pesanan Kosong** | Teks: *"No order history found."* ([riwayat_pembelian.php:L281](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/riwayat_pembelian.php#L281)). | Ganti dengan bahasa Indonesia: *"Belum ada riwayat pesanan."* dan tombol "Mulai Belanja". |
| **Ulasan Produk Kosong** | Teks: *"Tidak ada produk untuk diulas."* ([ulasan.php:L124](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/ulasan.php#L124)). | Tampilan kartu netral sudah baik, perlu disesuaikan dengan status filter order 'selesai'. |
| **State Resi Belum Terbit** | Teks: *"ON PROCESS"* dan keterangan: *"Mohon tunggu, admin sedang memproses nomor resi Anda."* ([lihat_resi.php:L276-L286](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/lihat_resi.php#L276-L286)). | Cukup baik. Perlu memastikan tombol "Lacak Pesanan" berstatus nonaktif (disabled) dengan teks *"Pesanan sedang diproses"*. |
| **Feedback Validasi / Error Form** | Sebagian form menggunakan alert Bootstrap standar, sebagian menggunakan `alert()` JavaScript bawaan browser (misal: `alert("Pilih ukuran terlebih dahulu!")` di [product_detail.php:L195](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/app/Views/website/product_detail.php#L195)). | Penggunaan `alert()` browser terasa usang dan merusak UX. Perlu diganti dengan toast notification modern atau inline alert monokrom. |
| **Loading State** | **TIDAK ADA**. Tidak ada indikator spinner atau skeleton loading saat proses AJAX add-to-cart, submit form checkout, atau pemanggilan data modal. | Wajib ditambahkan tombol berstatus *disabled* dan spinner CSS saat request berlangsung agar pengguna tidak melakukan klik ganda (*double submit*). |

---

## 6. Pertanyaan Terbuka Terkait Inkonsistensi Kategori Produk

> **Catatan Analisis Kategori (Wireframe vs Narasi Skripsi):**
> 1. Pada **Wireframe Homepage** (skripsi), seksi "CHOOSE YOUR ITEM" secara eksplisit hanya membagi etalase ke dalam **3 Kategori Utama**: `T-SHIRT`, `PANTS`, dan `ACCESSORIES`.
> 2. Namun pada **Bab Pendahuluan & Latar Belakang Objek**, skripsi menyebutkan lini produk Street Culture mencakup: *kaos, longsleeve, celana, topi, dan aksesoris*.
> 3. Di dalam basis data existing ([street_culture_test.sql:L42-L44](file:///d:/xmapp/htdocs/Street_Culture_Ecomerce_Test/street_culture_test.sql#L42-L44)), tabel `kategori` hanya memiliki 3 ID: `3: Tshirt`, `4: Pants`, `5: Accessories`. Produk *longsleeve* dimasukkan ke dalam kategori `Tshirt`, sedangkan produk *topi (trucker hat)* dimasukkan ke dalam kategori `Accessories`.
> 
> **Dampak ke Antarmuka:**  
> Apakah etalase utama tetap mempertahankan 3 kolom navigasi (`T-SHIRT`, `PANTS`, `ACCESSORIES`) dengan *longsleeve* sebagai sub-kategori/filter, ataukah perlu dimekarkan menjadi 5 kategori terpisah? Isu ini dicatat pada Daftar Pertanyaan Terbuka PRD.
