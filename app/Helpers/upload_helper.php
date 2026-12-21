<?php

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Helper upload gambar aman (S-06).
 * Dimuat otomatis oleh BaseController (lihat $helpers).
 */

if (!function_exists('secure_image_process')) {
    /**
     * Memproses berkas gambar di $tmp dan menyimpannya ke $dir secara aman:
     *  - memverifikasi isi file benar-benar gambar (JPEG/PNG/WEBP) lewat getimagesize,
     *  - membatasi dimensi (anti decompression bomb),
     *  - re-encode via GD sehingga EXIF / payload tersembunyi (polyglot) terbuang
     *    (menjadi WebP bila GD mendukung WebP, jika tidak tetap JPEG/PNG),
     *  - nama file acak dengan ekstensi dari tipe terdeteksi (bukan dari nama kiriman klien).
     *
     * Jika GD tidak aktif, berkas disalin apa adanya (tetap sudah lolos validasi isi gambar & ekstensi kanonik)
     * dan peringatan ditulis ke log agar admin mengaktifkan `extension=gd`.
     *
     * @return string nama file yang tersimpan di $dir
     * @throws \RuntimeException jika file tidak valid
     */
    function secure_image_process(string $tmp, string $dir): string
    {
        $info    = is_file($tmp) ? @getimagesize($tmp) : false;
        $allowed = [IMAGETYPE_JPEG, IMAGETYPE_PNG, IMAGETYPE_WEBP];

        if ($info === false || !in_array($info[2], $allowed, true)) {
            throw new \RuntimeException('Isi file bukan gambar JPG, PNG, atau WEBP yang valid.');
        }

        if ($info[0] > 8000 || $info[1] > 8000) {
            throw new \RuntimeException('Dimensi gambar terlalu besar (maksimal 8000 px).');
        }

        $dir = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR;
        if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
            throw new \RuntimeException('Folder tujuan unggahan tidak dapat dibuat.');
        }

        $type = $info[2];

        if (function_exists('imagecreatefromstring')) {
            $image = @imagecreatefromstring((string) file_get_contents($tmp));

            if ($image !== false) {
                $saved = false;
                $name  = '';

                if (function_exists('imagepalettetotruecolor')) {
                    @imagepalettetotruecolor($image);
                }
                imagealphablending($image, false);
                imagesavealpha($image, true);

                if (function_exists('imagewebp')) {
                    $name  = bin2hex(random_bytes(16)) . '.webp';
                    $saved = @imagewebp($image, $dir . $name, 85);
                } elseif ($type === IMAGETYPE_PNG) {
                    $name  = bin2hex(random_bytes(16)) . '.png';
                    $saved = @imagepng($image, $dir . $name, 6);
                } else {
                    $name  = bin2hex(random_bytes(16)) . '.jpg';
                    $saved = @imagejpeg($image, $dir . $name, 88);
                }

                imagedestroy($image);

                if ($saved && is_file($dir . $name)) {
                    return $name;
                }
            }
        } else {
            log_message('warning', 'Ekstensi GD tidak aktif: gambar unggahan disimpan tanpa re-encode. Aktifkan extension=gd di php.ini.');
        }

        // Fallback: salin berkas asli dengan ekstensi kanonik dari tipe terdeteksi
        $ext  = image_type_to_extension($type, false);
        $ext  = $ext === 'jpeg' ? 'jpg' : $ext;
        $name = bin2hex(random_bytes(16)) . '.' . $ext;

        if (!copy($tmp, $dir . $name)) {
            throw new \RuntimeException('Gagal menyimpan berkas unggahan.');
        }

        return $name;
    }
}

if (!function_exists('is_valid_uploaded_file')) {
    /**
     * Memeriksa apakah UploadedFile valid (mengikuti perilaku FileRules::uploaded() CI4 saat ENVIRONMENT === 'testing').
     */
    function is_valid_uploaded_file(?UploadedFile $file): bool
    {
        if (!$file instanceof UploadedFile || $file->hasMoved()) {
            return false;
        }

        if (defined('ENVIRONMENT') && ENVIRONMENT === 'testing') {
            return $file->getError() === UPLOAD_ERR_OK && is_file($file->getTempName());
        }

        return $file->isValid();
    }
}

if (!function_exists('secure_store_image')) {
    /**
     * Menyimpan gambar unggahan (UploadedFile) secara aman. Lihat secure_image_process().
     *
     * @return string nama file yang tersimpan di $dir
     * @throws \RuntimeException jika file tidak valid
     */
    function secure_store_image(UploadedFile $file, string $dir): string
    {
        if (!is_valid_uploaded_file($file)) {
            throw new \RuntimeException('File unggahan tidak valid.');
        }

        return secure_image_process($file->getTempName(), $dir);
    }
}

if (!function_exists('safe_delete_upload')) {
    /**
     * Menghapus berkas unggahan lama dengan aman (hanya basename di dalam folder yang ditentukan).
     */
    function safe_delete_upload(string $dir, ?string $name): void
    {
        $name = trim((string) $name);
        if ($name === '') {
            return;
        }

        $path = rtrim($dir, '/\\') . DIRECTORY_SEPARATOR . basename($name);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
