# Panduan Keamanan & Deployment Produksi (Street Culture)

Dokumen ini merangkum konfigurasi server & operasional yang melengkapi perbaikan kode keamanan (temuan `S-01`–`S-12`, `V-01`–`V-03`).

---

## 1. Rotasi Kunci Midtrans & Pembersihan Riwayat Git (`S-03`)

1. Masuk ke **Midtrans Dashboard** (Sandbox & Production) lalu **rotasi/regenerasi Server Key dan Client Key**.
2. Perbarui `.env` pada server lokal dan produksi dengan kunci baru (jangan pernah hardcode kunci di kode sumber).
3. Jika repositori GitHub pernah/akan bersifat publik, bersihkan berkas backup SQL lama & string kunci dari riwayat Git:
   ```bash
   # Pastikan git-filter-repo terpasang (pip install git-filter-repo)
   git filter-repo --path writable/backups --invert-paths
   # Jika ingin mengganti string kunci lama di seluruh riwayat:
   # Buat file replacements.txt berisi: <KUNCI_LAMA>==>REDACTED_MIDTRANS_KEY
   git filter-repo --replace-text replacements.txt
   git push --force --all
   git push --force --tags
   ```
4. Minta seluruh kolaborator melakukan `git clone` ulang dan sarankan pengguna dari backup lama untuk mengganti password.

---

## 2. Pengaturan Produksi `.env` & HTTPS (`S-04`)

Pada server produksi, pastikan `.env` berisi:

```ini
CI_ENVIRONMENT = production
app.baseURL = 'https://domain-anda.com/'

# Aktifkan 2FA wajib untuk Admin & Owner di produksi (S-12)
security.enforceAdmin2FA = true

# Email SMTP untuk fitur Lupa/Reset Password (S-05b)
email.fromEmail = 'no-reply@domain-anda.com'
email.fromName  = 'Street Culture'
email.protocol  = 'smtp'
email.SMTPHost  = 'smtp.provider-anda.com'
email.SMTPUser  = 'user-smtp'
email.SMTPPass  = 'password-smtp'
email.SMTPPort  = 587
email.SMTPCrypto = 'tls'
```

Catatan otomatis saat `CI_ENVIRONMENT = production`:
- `Config\App::$forceGlobalSecureRequests = true`
- `Config\Cookie::$secure = true`
- `App\Filters\SecurityHeaders` menambahkan header `Strict-Transport-Security` pada request HTTPS.
- `Config\ContentSecurityPolicy` aktif dalam mode `reportOnly = true` (pantau laporan pelanggaran CSP di staging, lalu ubah ke `reportOnly = false` setelah inline script/style selesai direfaktor).

---

## 3. Hardening Upload & Nginx (`S-06`)

1. **Aktifkan ekstensi GD PHP** di `php.ini` (`extension=gd`) agar seluruh unggahan gambar (produk, bundle, background) otomatis di-re-encode menjadi WebP/PNG/JPEG bersih tanpa metadata EXIF atau payload tersisip.
2. **Aturan Nginx** (karena `.htaccess` tidak dibaca oleh Nginx):
   ```nginx
   # Blokir eksekusi skrip di folder uploads
   location ~* ^/uploads/.*\.(php|phtml|phar|pl|py|jsp|asp|sh|cgi)$ {
       deny all;
       return 403;
   }

   # Blokir akses publik ke sisa folder bukti pembayaran lama
   location ^~ /uploads/bukti/ {
       deny all;
       return 403;
   }
   ```
3. **Pembersihan berkas unggahan yatim:**
   ```bash
   # Mode laporan (dry-run)
   php spark app:cleanup-uploads

   # Mode hapus nyata
   php spark app:cleanup-uploads --delete
   ```

---

## 4. Akun Admin Pertama & Aset Demo (`S-03b`)

Skema SQL bersih tidak lagi memuat akun demo berpassword lemah (`admin@gmail.com`, dll.).

```bash
# 1) Database kosong: impor skema dasar dulu (migrasi hanya MENAMBAH kolom/index di atas tabel yang sudah ada)
mysql -u USER -p NAMA_DB < Database/street_culture.sql

# 2) Database lama (sudah berisi data): jalankan migrasi untuk kolom/index baru
php spark migrate

# Buat akun Owner/Admin dengan password acak kuat (atau interaktif)
php spark app:create-admin --role=owner --email=owner@domain-anda.com --name="Owner Street Culture"

# Perangkat autentikator 2FA hilang? Reset 2FA akun (tidak ada kode pemulihan)
php spark app:reset-2fa email@domain-anda.com

# (Khusus environment demo/dev) Pulihkan gambar demo katalog
php spark app:restore-demo-assets
```

---

## 4b. Kunci Enkripsi, Reverse Proxy, dan Pesanan Kedaluwarsa

1. **Kunci enkripsi** (secret 2FA TOTP disimpan terenkripsi). Jalankan sekali, simpan di `.env`, dan jangan diubah/hilangkan (kehilangan kunci berarti semua 2FA harus direset):
   ```bash
   php spark key:generate
   ```
2. **Reverse proxy / Cloudflare / hosting bersama:** isi `Config\App::$proxyIPs` dengan IP proxy tepercaya. Tanpa ini semua pengunjung terlihat sebagai satu IP sehingga pembatasan login per IP bisa mengunci seluruh pengguna.
3. **Pesanan kedaluwarsa:** pesanan `pending` yang tidak dibayar dalam 24 jam dibatalkan dan stoknya dikembalikan oleh command berikut. Jadwalkan lewat cron:
   ```cron
   */15 * * * * cd /var/www/street-culture && php spark orders:expire >> writable/logs/expire.log 2>&1
   ```
   Cek dulu tanpa mengubah data: `php spark orders:expire --dry-run`.
4. **Pembayaran yang perlu ditinjau:** pesanan dengan penanda merah di menu Pesanan admin (dana masuk ke pesanan yang sudah dibatalkan, refund, chargeback) harus ditangani lewat Dashboard Midtrans; sistem sengaja tidak menghidupkan kembali pesanan batal.
5. **Zona waktu aplikasi** kini `Asia/Jakarta`. Data lama yang tersimpan dalam UTC akan tampak bergeser 7 jam.
6. **CI:** `.github/workflows/tests.yml` menjalankan PHPUnit di MySQL 8.4 pada setiap push/PR. Secara lokal gunakan `vendor/bin/phpunit --no-coverage` (tanpa driver coverage, PHPUnit mengembalikan exit code 1 karena `failOnWarning`).

---

## 5. Backup Database & Hak Akses MySQL (`S-11`)

1. Buat user MySQL khusus aplikasi produksi (jangan memakai `root` tanpa password) dengan hak hanya pada database aplikasi (`SELECT, INSERT, UPDATE, DELETE, CREATE, ALTER, INDEX, LOCK TABLES`).
2. `php spark db:backup` memakai berkas sementara `--defaults-extra-file` (`chmod 0600`) sehingga password MySQL tidak muncul pada daftar proses (`ps`).
3. Jadwalkan backup terenkripsi & salin ke penyimpanan eksternal (S3/object storage) via cron harian:
   ```cron
   0 2 * * * cd /var/www/street-culture && php spark db:backup
   ```

