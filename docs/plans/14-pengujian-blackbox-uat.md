# 14 — Rencana Pengujian Komprehensif: Black Box Testing & UAT

## 1. Ringkasan
Dokumen ini menyatukan seluruh matriks pengujian fungsional *Black Box Testing* untuk modul 01 sampai 13 ke dalam satu struktur bernomor unik yang siap dimasukkan ke Bab IV (Hasil & Pembahasan) laporan skripsi, serta menyusun instrumen pengujian penerimaan pengguna (*User Acceptance Testing* / UAT) yang melibatkan Pemilik Brand, Admin Toko, dan Pelanggan Street Culture menggunakan metode *System Usability Scale* (SUS).

## 2. Referensi
- **Kebutuhan Terkait:** Seluruh SRS-F-1 s.d. SRS-F-17, Seluruh Use Case (UC-T01 s.d. UC-T04, UC-P01 s.d. UC-P12, UC-A01 s.d. UC-A09, UC-O01 s.d. UC-O03), dan SRS-NF-01 s.d. SRS-NF-05.
- **Standar Skripsi:** Bab IV Pembahasan & Pengujian Sistem (Metode RUP Construction phase).

## 3. Matriks Pengujian Fungsional Black Box Terpadu (Bab IV Skripsi)

| ID Pengujian | Modul | Skenario Pengujian | Prasyarat | Masukan (Input) | Hasil yang Diharapkan | Status |
|---|---|---|---|---|---|:---:|
| **BB-01** | UI | Responsivitas mobile viewport 360px | Layar emulasi 360x800px | Buka Beranda | Layout proporsional, bebas horizontal scroll, navbar berubah jadi hamburger. | Siap Uji |
| **BB-02** | Auth | Registrasi akun pembeli baru | Sesi Tamu | Nama: "Zidan", Email: "zidan@test.com", Password: "password123" | Akun tersimpan di DB, kata sandi di-hash, redirect ke login dengan pesan sukses. | Siap Uji |
| **BB-03** | Auth | Validasi email registrasi ganda | Email sudah terdaftar | Input email yang sama | Sistem menolak submit, tampil pesan "Email sudah terdaftar." | Siap Uji |
| **BB-04** | Auth | Login peran Admin | Akun admin ada | Email & password admin | Sistem memverifikasi kredensial dan mengarahkan langsung ke `/admin/dashboard`. | Siap Uji |
| **BB-05** | Auth | Login peran Owner | Akun owner ada | Email & password owner | Sistem memverifikasi kredensial dan mengarahkan langsung ke `/owner/dashboard`. | Siap Uji |
| **BB-06** | Auth | Proteksi brute-force login | 5x login salah | Percobaan login ke-6 | Sistem memblokir request dan menampilkan pesan pembatasan akses 60 detik. | Siap Uji |
| **BB-07** | Katalog | Jelajah etalase tanpa login | Sesi Tamu | Akses rute `/catalog` | Seluruh produk tampil dalam grid tanpa paksaan login. | Siap Uji |
| **BB-08** | Katalog | Pencarian produk kata kunci valid | Produk "Homies" ada | Ketik "Homies" di search bar | Grid menampilkan produk kaos "Homies". | Siap Uji |
| **BB-09** | Katalog | Pencarian produk kata kunci nihil | Tidak ada kata "Batik" | Ketik "Batik" | Sistem menampilkan pesan baku "Produk tidak ditemukan." | Siap Uji |
| **BB-10** | Detail | Beli langsung tanpa memilih ukuran | Di halaman detail kaos | Klik tombol "BUY NOW" tanpa klik radio ukuran | Muncul pesan peringatan: "Pilih ukuran terlebih dahulu", form batal submit. | Siap Uji |
| **BB-11** | Produk | Tambah produk baru oleh Admin | Login Admin | Nama, Harga, Stok, Tingkatan (Premium), Bahan, dan Foto valid | Data produk tersimpan di DB lengkap dengan tingkatan & bahan, foto tersimpan di storage. | Siap Uji |
| **BB-12** | Produk | Validasi input harga negatif | Login Admin | Harga: -20000 | Sistem menolak simpan, menampilkan error validasi harga harus > 0. | Siap Uji |
| **BB-13** | Diskon | Tambah promo diskon persentase | Login Admin | Promo 20%, Produk ID 39, Tanggal Aktif | Diskon tersimpan; di etalase produk ID 39 menampilkan harga coret dan harga promo. | Siap Uji |
| **BB-14** | Diskon | Transaksi produk berdiskon oleh tamu | Tamu klik Beli produk diskon | Klik Beli | Tamu diarahkan login, setelah login diarahkan checkout dengan harga diskon. | Siap Uji |
| **BB-15** | Keranjang | Ubah kuantitas produk (+/-) | Item ada di cart | Klik tombol `+` pada baris item | Kuantitas bertambah 1, subtotal dan total harga langsung dihitung ulang via AJAX. | Siap Uji |
| **BB-16** | Keranjang | Kondisi keranjang belanja kosong | Keranjang kosong | Buka `/dashboard/cart` | Tampil pesan baku "Keranjang masih kosong" dan tombol checkout nonaktif. | Siap Uji |
| **BB-17** | Checkout | Validasi anti price-tampering | Di form checkout | Modifikasi JSON harga menjadi Rp 1 via developer tools | Backend memvalidasi harga resmi DB, pesanan tetap tercatat dengan total resmi. | Siap Uji |
| **BB-18** | Cross-sell | Tampilan penawaran bundle deals | Produk berelasi bundle | Buka detail produk | Tombol "ADD BUNDLE DEALS" aktif, klik tombol memunculkan modal rincian bundle. | Siap Uji |
| **BB-19** | Midtrans | Buka pop-up Snap pembayaran | Checkout valid | Klik "PLACE ORDER NOW" | Muncul jendela overlay Midtrans Snap dengan rincian invoice dan pilihan metode. | Siap Uji |
| **BB-20** | Midtrans | Webhook notifikasi settlement | Pesanan pending ada | Kirim payload Webhook status `settlement` dengan Signature sah | Status pesanan di database otomatis berubah menjadi 'lunas' dalam hitungan detik. | Siap Uji |
| **BB-21** | Midtrans | Webhook dengan signature palsu | Pesanan pending ada | Kirim payload dengan signature manipulasi | Sistem menolak notifikasi (HTTP 400), status pesanan di database tidak berubah. | Siap Uji |
| **BB-22** | Upsell | Penawaran upselling pasca bayar | Selesai bayar order kaos reguler | Buka `/order/success/{id}` | Tampil kartu komparasi bahan reguler vs premium dan badge selisih harga. | Siap Uji |
| **BB-23** | Upsell | Pelanggan menolak penawaran upselling | Modal upselling terbuka | Klik tombol "Tidak, Terima Kasih" | Modal tertutup, pesanan awal tetap berstatus lunas, tidak ada transaksi baru. | Siap Uji |
| **BB-24** | Upsell | Pelanggan menerima penawaran upselling | Modal upselling terbuka | Klik tombol "Tingkatkan ke Versi Premium" | Terbentuk pesanan baru terpisah di DB, terbuka jendela Midtrans Snap untuk pesanan baru. | Siap Uji |
| **BB-25** | Resi | Input resi pengiriman oleh Admin | Order status lunas | Admin input nomor resi `JD01928374` | Nomor resi tersimpan, status pesanan otomatis berubah menjadi 'dikirim'. | Siap Uji |
| **BB-26** | Resi | Pelanggan melacak paket dengan resi | Resi sudah diisi admin | Pelanggan klik "Lacak Pesanan" | Browser membuka tab baru ke laman pelacakan resmi J&T Express (`jet.co.id/track`). | Siap Uji |
| **BB-27** | Resi | Tampilan resi belum diinput admin | Resi belum diisi | Pelanggan buka detail resi | Tombol lacak nonaktif dengan keterangan teks "Pesanan sedang diproses." | Siap Uji |
| **BB-28** | Ulasan | Kirim ulasan dari pesanan selesai | Pesanan berstatus 'selesai' | Beri rating 5 bintang dan komentar kepuasan | Ulasan tersimpan di DB, muncul di seksi testimoni halaman detail produk. | Siap Uji |
| **BB-29** | Ulasan | Cegah ulasan dari pesanan belum selesai | Pesanan berstatus pending | Buka form ulasan | Produk tidak ditampilkan pada daftar tunggu ulasan. | Siap Uji |
| **BB-30** | Owner | Monitoring omzet & efektivitas upselling | Login Owner | Buka `/owner/dashboard` | Dashboard menampilkan metrik omzet sah dan rasio konversi upselling secara transparan. | Siap Uji |

---

## 4. Rencana Pengujian Penerimaan Pengguna (User Acceptance Testing / UAT)

### 4.1 Profil Partisipan Pengujian
- **Admin Toko Street Culture:** 1 orang (Menguji manajemen katalog, upselling, diskon, dan resi).
- **Owner Brand Street Culture:** 1 orang (Menguji laporan omzet dan statistik upselling).
- **Pelanggan / Responden Pengguna:** 5–10 orang (Menguji alur registrasi, pencarian, checkout, pembayaran, upselling, dan ulasan di smartphone).

### 4.2 Skenario Tugas (Task Scenarios) bagi Pelanggan
1. **Tugas 1:** Buka beranda di ponsel, cari kaos bertema "Homies", dan lihat rincian bahannya.
2. **Tugas 2:** Pilih ukuran M, tambahkan ke keranjang, dan ubah jumlah menjadi 2 pcs.
3. **Tugas 3:** Lakukan checkout dengan data pengiriman lengkap.
4. **Tugas 4:** Bayar menggunakan simulator Midtrans Snap QRIS.
5. **Tugas 5:** Pada Halaman Pesanan Selesai, evaluasi tawaran peningkatan ke bahan Premium (coba opsi terima atau tolak).
6. **Tugas 6:** Buka menu pelacakan pesanan dan berikan ulasan produk.

### 4.3 Instrumen Evaluasi Kuesioner: System Usability Scale (SUS)
Responden mengisi kuesioner dengan 10 pertanyaan standar berskala Likert 1–5 (Sangat Tidak Setuju s.d. Sangat Setuju):

1. Saya berpikir akan sering menggunakan sistem e-commerce ini.
2. Saya merasa sistem ini rumit untuk digunakan. *(Skor dibalik)*
3. Saya merasa sistem ini mudah digunakan.
4. Saya membutuhkan bantuan orang lain untuk menggunakan sistem ini. *(Skor dibalik)*
5. Saya merasa fitur-fitur sistem ini terintegrasi dengan sangat baik.
6. Saya merasa ada terlalu banyak inkonsistensi pada sistem ini. *(Skor dibalik)*
7. Saya merasa orang lain akan cepat memahami cara menggunakan sistem ini.
8. Saya merasa sistem ini membingungkan saat digunakan. *(Skor dibalik)*
9. Saya merasa sangat percaya diri saat menggunakan sistem ini.
10. Saya harus mempelajari banyak hal sebelum bisa menggunakan sistem ini. *(Skor dibalik)*

- **Target Nilai Kelulusan:** Skor rata-rata SUS >= **75** (Kategori *Good / Acceptable*).

---

## 5. Tugas Implementasi & Eksekusi Pengujian
- [ ] **T14-01:** Siapkan basis data pengujian bersih (*fresh test data*) lengkap dengan akun admin, owner, dan user uji.
- [ ] **T14-02:** Jalankan seluruh 30 kasus uji Black Box (BB-01 s.d. BB-30) dan catat hasil aktual pada lampiran skripsi.
- [ ] **T14-03:** Siapkan form Google Forms kuesioner SUS untuk pelaksanaan UAT dengan pemilik brand dan pelanggan.
- [ ] **T14-04:** Hitung skor rata-rata SUS dan rekapitulasi masukan kualitatif ke Bab IV skripsi.

## 6. Definition of Done
- [ ] 30 skenario Black Box lulus uji 100%.
- [ ] Pengujian UAT terlaksana dengan partisipasi Admin, Owner, dan Pelanggan.
- [ ] Skor SUS terhitung dan melampaui batas minimal 75.
- [ ] Berkas laporan hasil pengujian siap disisipkan ke naskah skripsi.
