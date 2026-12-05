---
name: street-culture-ui
description: Membuat model tampilan (mockup/halaman UI) untuk e-commerce Brand Street Culture (CodeIgniter / HTML / Tailwind / CSS) agar konsisten dengan wireframe homepage — monokrom, font Inter, huruf kapital ber-tracking, tombol outline kotak, placeholder gambar abu-abu. Gunakan skill ini setiap kali pengguna meminta membuat, mendesain, merapikan, atau merombak tampilan/halaman/komponen/view apa pun di sistem Street Culture, termasuk halaman Tamu, Pelanggan, Admin, dan Owner (katalog, detail produk, keranjang, checkout, pembayaran, pesanan selesai dengan penawaran upselling, riwayat pesanan, ulasan, dashboard admin, laporan owner), walaupun pengguna hanya menyebut "buat tampilannya", "mockup", "desain halaman", "UI", atau "view".
---

# Street Culture UI — pembuat model tampilan

Skill ini memastikan setiap halaman yang dibuat terlihat seperti satu produk yang sama dengan wireframe homepage Street Culture, dan memakai isi, pesan, serta alur yang sudah tertulis di laporan skripsi.

## Kapan dipakai

Semua pekerjaan yang menghasilkan atau mengubah tampilan: halaman baru, komponen, perbaikan responsif, state kosong/error, serta mockup untuk ditinjau sebelum dikodekan.

## Alur kerja

1. **Tentukan halaman.** Cari di *Katalog halaman* di bawah: aktor, kode UC, dan data yang tampil. Jika permintaan tidak cocok dengan katalog, tanyakan satu hal paling penting atau pilih asumsi paling wajar dan sebutkan di akhir.
2. **Baca konteks project** sebelum menulis apa pun: layout utama (`app/Views/website/layouts/*`), komponen yang sudah ada (`app/Views/components/*` atau `partials`), CSS yang dimuat (`public/assets/css/style.css`), dan view halaman sejenis. **Gunakan ulang** yang sudah ada; jangan membuat layout ganda.
3. **Buat model tampilan dulu** (mockup statis dengan data contoh yang realistis untuk streetwear), tinjau kesesuaian dengan aturan desain di bawah, baru hubungkan ke data asli bila diminta.
4. **Bentuk keluaran**
   - Untuk project CodeIgniter 4: view PHP/Blade-like (`app/Views/...`) yang memakai token di bawah. Variabel dan loop ditandai jelas; data contoh dipisah supaya mudah diganti.
   - Untuk mockup cepat/ditinjau di luar project: satu file HTML mandiri dengan Tailwind CDN / CSS tokens, font Inter, dan token yang sama.
5. **Periksa** dengan *Daftar periksa* di akhir, lalu ringkas di chat: halaman apa yang dibuat, asumsi yang diambil, dan hal yang perlu keputusan pengguna.

## Token desain (diambil dari wireframe)

**Font.** Inter (400, 500, 600, 700, 800), `antialiased`. Fallback `sans-serif`.

**Warna.**

| Peran | Nilai |
|---|---|
| Latar halaman, header, footer | putih `#ffffff` |
| Teks utama | `#111111` / `text-black` |
| Teks sekunder | `text-gray-600` (paragraf), `text-gray-700` (label kecil), `text-gray-500` (keterangan/placeholder) |
| Latar hero | `#E3E4E6` (`hero-bg`) |
| Latar placeholder gambar | `#E3E3E3` (`placeholder`) |
| Latar kotak editorial | `#E5E5E5` dan `#DEDEDE` (selang-seling) |
| Garis tipis | `border-gray-100` (footer), `border-black` (tombol) |

Tidak ada warna aksen. Status (sukses/gagal) memakai hitam/abu dengan ikon dan teks, bukan warna terang, kecuali pengguna meminta aksen. Jika status butuh pembeda tambahan, gunakan variasi isi vs outline pada badge, bukan hijau/merah mencolok.

Tailwind config minimal:

```js
tailwind.config = {
  theme: { extend: {
    fontFamily: { sans: ['Inter', 'sans-serif'] },
    colors: { placeholder: '#E3E3E3', 'hero-bg': '#E3E4E6' }
  } }
}
```

**Tipografi.**

| Elemen | Kelas |
|---|---|
| Judul hero | `text-5xl md:text-6xl lg:text-7xl font-extrabold tracking-tight text-black` |
| Judul seksi (H2) | `text-2xl font-bold tracking-tight text-black` (huruf kapital) |
| Judul editorial | `text-2xl sm:text-3xl lg:text-4xl font-extrabold tracking-tight uppercase leading-tight` |
| Label kecil/eyebrow | `text-xs font-medium tracking-widest uppercase text-gray-700` |
| Navigasi | `text-xs font-semibold tracking-wider text-black hover:opacity-70 transition-opacity` |
| Nama kartu | `text-sm font-bold tracking-wider text-black uppercase` |
| Paragraf | `text-sm md:text-base text-gray-600 leading-relaxed` |
| Keterangan | `text-xs text-gray-500` |

Gaya merek: **judul dan label dalam huruf kapital** (bahasa Inggris untuk elemen merek seperti ABOUT, SHOP NOW, CHOOSE YOUR ITEM), sedangkan **pesan fungsional dan isian formulir dalam Bahasa Indonesia** (lihat Pesan baku).

**Tata letak.**

- Container: `max-w-[1440px] mx-auto px-6 lg:px-12`.
- Header: tinggi `h-20`, tiga kolom `w-1/4 | w-2/4 | w-1/4` — kiri ABOUT, CONTACT; tengah logo teks `STREET CULTURE` (`text-xl md:text-2xl font-bold tracking-tight uppercase`); kanan DESIGN, ACCOUNT, ikon tas belanja (SVG stroke 1.75). Pada layar kecil kolom boleh diganti menu ringkas (hamburger) dengan urutan yang sama.
- Hero: `bg-hero-bg`, `pt-28 pb-10`, `min-h-[480px]`, konten rata tengah `max-w-2xl`.
- Jarak antar seksi besar: `py-20` sampai `pb-24`. Grid kartu: `grid-cols-1 md:grid-cols-3 gap-6 lg:gap-8`.
- Kotak editorial: tiga kolom `gap-2`, rasio `aspect-square md:aspect-[4/3]`, teks overlay di tengah.
- Footer: `border-t border-gray-100 py-12`, kiri nama merek + `© 2026 STREET CULTURE`, kanan ABOUT, CONTACT, INSTAGRAM, TIKTOK.

**Komponen.**

- **Tombol utama:** outline kotak, **tanpa radius** — `inline-block bg-white text-black text-xs font-semibold px-8 py-3.5 border border-black hover:bg-black hover:text-white transition-colors duration-200`. Tombol sekunder/netral: teks bergaris bawah atau `border-gray-300`. Tombol nonaktif: `opacity-40 cursor-not-allowed`, tanpa hover.
- **Placeholder gambar:** kotak `bg-placeholder` dengan ikon gambar (SVG persegi + lingkaran + garis) dan label kecil `text-xs text-gray-500` (contoh: "T-shirt photography"). Dipakai sampai ada foto asli; saat foto asli ada, gunakan `object-cover` dengan rasio yang sama.
- **Kartu produk:** gambar rasio `aspect-[4/3]` (atau `aspect-square` untuk grid rapat), nama kapital di bawah, harga di bawah nama. Produk diskon: harga asli dicoret `line-through text-gray-500`, harga akhir tebal, badge "DISKON" outline kecil di sudut.
- **Badge status:** `text-[11px] font-semibold uppercase tracking-wider px-2.5 py-1 border border-black`; "selesai" = isi hitam teks putih; "belum dibayar" = outline abu; "diproses"/"dikirim" = outline hitam.
- **Formulir:** label `text-xs font-semibold tracking-wider uppercase`, input kotak `border border-gray-300 focus:border-black focus:ring-0`, pesan galat `text-xs` di bawah input dengan ikon peringatan.
- **Tabel admin:** header `text-xs uppercase tracking-wider text-gray-500 border-b border-black`, baris `border-b border-gray-100`, aksi berupa teks ("UBAH", "HAPUS") ber-tracking, konfirmasi sebelum hapus.
- **Alert/flash:** kotak `border border-black px-4 py-3 text-sm` di atas konten.
- **Empty state:** ikon placeholder + pesan baku + satu tombol outline menuju tindakan berikutnya.

**Responsif (SRS-NF-03).** Rancang mobile-first. Grid 1 kolom di mobile, 3 di `md`. Tabel lebar dibungkus `overflow-x-auto`. Target sentuh minimal 44px. Tidak boleh ada gulir horizontal pada body.

**Interaksi.** Hanya `hover:opacity-70` untuk tautan dan inversi warna untuk tombol; transisi 150–200ms. Tidak ada animasi dekoratif. Fokus keyboard terlihat jelas (`focus-visible:outline outline-2 outline-black`).

## Katalog halaman

| Aktor | Halaman | UC | Isi utama |
|---|---|---|---|
| Tamu/Pelanggan | Beranda | T01 | Hero, filosofi merek, "CHOOSE YOUR ITEM", editorial |
| Tamu/Pelanggan | Daftar produk + pencarian + filter kategori | T01, T02, P02, P03 | Grid kartu, kotak cari, harga diskon, pesan "Produk tidak ditemukan" |
| Tamu/Pelanggan | Detail produk | T01, T04, P07 | Galeri, ukuran, harga & diskon, tombol tambah ke keranjang/checkout, **blok cross-selling** (mis. topi), ringkasan & daftar ulasan |
| Tamu | Registrasi | T03 | Form nama, email, kata sandi |
| Pelanggan | Login | P01 | Form email, kata sandi |
| Pelanggan | Keranjang | P04 | Daftar item, ubah jumlah, hapus, total; "Keranjang masih kosong" |
| Pelanggan | Checkout | P05 | Pilih ukuran (wajib), data diri & alamat, ringkasan |
| Pelanggan | Pembayaran | P06 | Ringkasan + panel pembayaran gateway (Snap), status gagal/ulang |
| Pelanggan | **Pesanan selesai + penawaran upselling** | P08 | Konfirmasi pesanan, kartu perbandingan, dua aksi (lihat bawah) |
| Pelanggan | Riwayat pembelian | P10 | Daftar nomor/tanggal/total/status, terbaru di atas |
| Pelanggan | Detail pesanan + resi | P10, P11 | Item, alamat, status, nomor resi, "Lacak Pesanan" |
| Pelanggan | Form ulasan | P12 | Rating + komentar pada produk yang dibeli |
| Admin | Dashboard | A01 | Ringkasan pesanan & status pembayaran |
| Admin | Kelola pengguna / produk / kategori | A02–A04 | Tabel + form tambah/ubah |
| Admin | Kelola upselling | A05 | Pasangan produk dasar → produk tingkat lebih tinggi, bahan, harga, tingkatan, aktif/nonaktif |
| Admin | Kelola diskon | A06 | Produk, potongan, status |
| Admin | Kelola pesanan + verifikasi + input resi | A07–A09 | Tabel dengan filter status, detail, input nomor resi J&T |
| Owner | Dashboard laporan | O01–O03 | Kartu ringkasan, grafik, tabel laporan, filter tanggal |

> Catatan: wireframe yang tersedia hanya homepage storefront. Halaman Admin dan Owner **belum punya wireframe**; rancang dengan bahasa visual yang sama (monokrom, kotak, kapital ber-tracking), tata letak sidebar sederhana di kiri `w-56 border-r border-black` dan konten di kanan, serta tabel/kartu seperti di atas. Tandai sebagai usulan agar bisa ditinjau.

### Halaman pesanan selesai + upselling (modul inti)

Susunan dari atas ke bawah:

1. Judul `PESANAN BERHASIL`, nomor pesanan, ringkasan item singkat, tombol "LIHAT PESANAN".
2. Seksi `UPGRADE YOUR PICK` (eyebrow `text-xs tracking-widest uppercase`) dengan kalimat singkat netral, tanpa tekanan ("Tersedia pilihan bahan lebih baik untuk produk yang baru kamu beli").
3. **Kartu perbandingan** dua kolom (satu kolom bertumpuk di mobile): kiri "YANG KAMU BELI", kanan "REKOMENDASI" dengan label tingkatan (REGULER → PREMIUM/EKSKLUSIF). Baris perbandingan: gambar, nama, bahan, harga, **selisih harga** ("+ Rp X"). Bahan yang berbeda disorot dengan teks tebal, bukan warna.
4. Aksi: tombol outline "LANJUTKAN PEMBELIAN" (memulai transaksi baru) dan tautan teks "LEWATI" (menutup penawaran; pesanan tidak berubah). Satu baris catatan kecil: "Pembelian ini akan dibuat sebagai pesanan baru."
5. Jika tidak ada produk tingkat lebih tinggi, seksi 2–4 **tidak ditampilkan** sama sekali.

## Pesan baku (pakai persis seperti di skripsi)

| Situasi | Teks |
|---|---|
| Registrasi sukses | Registrasi berhasil |
| Hasil cari kosong | Produk tidak ditemukan |
| Keranjang kosong | Keranjang masih kosong |
| Ukuran belum dipilih | Silakan pilih ukuran terlebih dahulu |
| Data diri tidak lengkap | Data harus diisi dengan lengkap |
| Pembayaran gagal | Pembayaran gagal (status pesanan tetap belum dibayar) + tombol bayar ulang |
| Pesanan berhasil | Pesanan berhasil |
| Belum ada riwayat | Belum ada riwayat pembelian |
| Resi belum ada | Pesanan sedang diproses (tombol "Lacak Pesanan" nonaktif) |
| Tombol lacak | Lacak Pesanan (membuka tracking J&T) |

Status pesanan yang dipakai: belum dibayar, diproses, dikirim, selesai.

## Aturan isi

- Data contoh harus masuk akal untuk streetwear lokal: kaos, longsleeve, celana, topi, aksesoris; ukuran S–XL; harga rupiah dengan format `Rp 125.000`.
- Jangan membuat fitur, menu, atau kolom yang tidak ada di skripsi. Hal tambahan diberi label "usulan".
- Tamu yang menekan beli diarahkan ke login/registrasi.
- Owner hanya melihat; tidak ada tombol ubah/hapus pada halaman Owner.
- Jangan menampilkan data sensitif (kunci API, token, kata sandi) di tampilan mana pun.
- Gunakan tanda baca tipografis yang rapi pada teks yang dibaca pengguna.

## Daftar periksa sebelum menyerahkan

- [ ] Header 3 kolom dan footer sesuai wireframe; tidak ada layout ganda.
- [ ] Hanya warna dari token; tidak ada aksen warna baru; tombol outline tanpa radius.
- [ ] Judul/label kapital ber-tracking; pesan fungsional berbahasa Indonesia sesuai tabel baku.
- [ ] State lengkap: normal, kosong, error validasi, sukses, nonaktif; untuk pembayaran juga gagal/ulang.
- [ ] Responsif 360px, 768px, 1280px; tidak ada gulir horizontal body; target sentuh ≥ 44px.
- [ ] Gambar punya alt; kontras teks cukup; fokus keyboard terlihat; label terhubung ke input.
- [ ] Setiap elemen dapat ditelusuri ke UC/SRS pada katalog; elemen usulan diberi label.
- [ ] Komponen yang berulang dijadikan komponen Blade/View partial, bukan disalin.
