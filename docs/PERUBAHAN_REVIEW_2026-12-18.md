# Perbaikan Hasil Review 18 Desember 2026

Dokumen untuk reviewer tim. Seluruh perubahan ada di branch `fix/review-bugfix-2026-12-18`, dipecah per commit.
Tes: `vendor/bin/phpunit --no-coverage` (127 tes). Tes butuh MySQL; database tes `street_culture_phpunit` dibuat otomatis skemanya dari `street_culture_test.sql`.

## Yang diperbaiki

### Pembayaran & pesanan (commit `fix(payment)`)
| Temuan | Perbaikan |
|---|---|
| F-02 pesanan batal menjadi lunas | Satu logika terpusat `PesananModel::applyGatewayStatus()` dipakai webhook, `payment/finish`, dan sinkronisasi admin. Dana masuk ke pesanan batal **tidak** menghidupkan pesanan; diberi `payment_flag` (badge merah di menu Pesanan) untuk refund manual. Pembatalan admin kini membatalkan tagihan di Midtrans (`MidtransService::cancel`). |
| N-01 refund/chargeback | Diberi `payment_flag` (`refund`, `chargeback`, `voided_after_paid`, `fraud_challenge`); status pesanan tidak diubah otomatis. |
| N-05 `finish()` tanpa lock | Memakai logika terpusat (row lock + guard status). |
| F-12 log ganda | `transaksi_pembayaran` unik per `(midtrans_order_id, transaction_status)`; `settlement_time` dari Midtrans. |
| NEW-02 transisi status admin | Peta transisi (Pending > Lunas > Proses > Dikirim > Selesai) divalidasi, dan divalidasi ulang setelah baris dikunci. |
| F-15 / F-16 | Pesanan berbayar tidak bisa dihapus; hapus pesanan pending mengembalikan stok; input pesanan manual dan rute laporan tulis dihapus. |
| F-11 | Webhook menerima order ID lama berformat `SC-{id}-{ts}` (signature + nominal tetap diverifikasi); token baru membatalkan tagihan lama. |

### Checkout & keranjang (`fix(checkout)`)
F-03/N-03 throttle checkout + maksimal 5 pesanan pending per akun + Snap `expiry` 24 jam + command `php spark orders:expire`;
N-02 "Beli Sekarang" tidak lagi menghapus seluruh keranjang; F-13 validasi ukuran terhadap `produk.sizes`, telepon, email, panjang field, `kode_unik` dari klien diabaikan;
N-04 komponen bundle di-`DISTINCT` + unique key; N-08 `mb_substr`; F-08 `/dashboard` redirect ke akun; F-09 ulasan hanya untuk produk dalam pesanan, tanpa komentar palsu, unique key;
F-10 riwayat tanpa N+1 dan tidak lagi join berdasarkan nama produk; F-17 pelanggan hanya bisa konfirmasi selesai dari status Dikirim;
N-09 `respondUpsell` hanya untuk pesanan berbayar, ukuran divalidasi, harga memakai diskon aktif.

### Autentikasi & keamanan (`fix(auth)`)
N-01/NEW-01 `AuthFilter` memuat ulang status/role dari DB tiap request (akun dihapus/diturunkan langsung kehilangan akses); N-02 sesi lama berakhir saat password diganti/direset (`users.password_changed_at` + `session.auth_at`);
N-03 secret TOTP terenkripsi (`encryption.key`); N-04 2FA admin/owner wajib default di production + `php spark app:reset-2fa <email>`; N-08 throttle 2FA per akun dan pada enable/disable;
N-06 password tidak lagi di-`trim` saat login; N-07 `app:create-admin` mendukung `--role/--email/--name`; F-17 pesan akses ditolak tidak membocorkan role; audit log menyamarkan `totp_secret`.

### Admin, laporan, database (`fix(admin)`)
F-06 omzet satu definisi (`PesananModel::REVENUE_STATUSES`, filter kolom `tanggal`) di dashboard admin, laporan admin, dashboard & laporan owner; admin laporan menjadi read-only dan tidak membocorkan `midtrans_snap_token` (NEW-04); NEW-05 filter tanggal owner boleh satu sisi, nama tanda tangan dari sesi;
NEW-03 form bundle tidak lagi menulis harga kosong, ID produk bundle divalidasi; NEW-06 validasi diskon (bilangan bulat, nominal < harga, produk valid); NEW-07 validasi produk (harga/stok/kategori, ukuran dirapikan);
F-15 produk yang pernah dipesan tidak bisa dihapus, stok diedit sebagai selisih (anti lost update); NEW-08 berkas dihapus setelah commit; NEW-10 rute hapus ulasan; NEW-11 label bulan Indonesia & hitung pelanggan saja;
D-01/D-02 migrasi `HardenOrdersPaymentsSchema` (unique/index) dan `AddPerformanceIndexes` yang jalan di MySQL 8; D-03 N+1 diskon/kategori; D-06 CI GitHub Actions; F-07 timezone `Asia/Jakarta`; N-06 batas bawah harga diskon; Q-04 view & method mati dihapus; UX-09 menu Upselling di sidebar.

## Sengaja belum dikerjakan (perlu keputusan / di luar kode)
- **F-04 ongkos kirim**: butuh keputusan bisnis (tarif/ekspedisi). Teks di keranjang masih menjanjikan perhitungan ongkir saat checkout.
- **F-14 keranjang persisten** untuk tamu / setelah logout: fitur baru.
- **F-05 upselling**: alur tawaran (`logOffer` -> `respondUpsell`) belum pernah tersambung ke UI; hanya query metrik owner yang sia-sia yang dihapus.
- **D-04 `strictOn`**: tidak diaktifkan karena berisiko memunculkan error pada jalur yang belum diuji; validasi panjang input sudah ditambahkan.
- **S-03** riwayat Git (kunci Midtrans sandbox, backup SQL) harus dibersihkan manual (`git filter-repo` + rotasi kunci), lihat `docs/SECURITY_DEPLOYMENT.md`.
- **S-04** CSP masih `reportOnly`; pengalihan HTTPS di `.htaccess` masih dikomentari; **S-10** SRI untuk `cdn.tailwindcss.com` di halaman 2FA.
- **N-09** enumerasi akun lewat waktu respons forgot-password/register; pelacakan kode TOTP yang sudah dipakai (replay dalam jendela 30 detik).
- **NEW-14** logika kategori berbasis nama ("Accessories").
- Temuan SEO / UI-UX / aksesibilitas di `issues/05-07` (daftar lama) tidak disentuh.

## Catatan upgrade
1. Database lama: `php spark migrate` (idempoten; baris ganda pada log transaksi/ulasan/bundle dibersihkan otomatis sebelum unique key dibuat).
2. Isi `encryption.key` (`php spark key:generate`). Secret 2FA lama (plaintext) tetap terbaca dan terenkripsi saat 2FA diaktifkan ulang.
3. Jadwalkan `php spark orders:expire` (cron tiap 15 menit).
4. Zona waktu berubah ke `Asia/Jakarta`: data lama dalam UTC tampak bergeser 7 jam.
