<?php

/**
 * Helper respons JSON & penanganan exception yang aman.
 * Dimuat otomatis oleh BaseController (lihat $helpers).
 */

if (!function_exists('safe_error_message')) {
    /**
     * Mencatat detail exception ke log server dan mengembalikan pesan generik
     * agar detail internal (nama tabel, kolom, SQL, path) tidak bocor ke klien.
     */
    function safe_error_message(\Throwable $e, string $generic = 'Terjadi kesalahan pada server. Silakan coba lagi.'): string
    {
        log_message('error', get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());

        return $generic;
    }
}

if (!function_exists('json_error')) {
    /**
     * Respons error JSON dengan kode status HTTP yang benar.
     * Menyertakan kunci `message` dan `msg` agar kompatibel dengan seluruh handler JS yang ada.
     */
    function json_error(int $code, string $message, ?\Throwable $e = null, array $extra = [])
    {
        if ($e !== null) {
            log_message('error', get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
        }

        return service('response')
            ->setStatusCode($code)
            ->setJSON(array_merge([
                'status'  => 'error',
                'message' => $message,
                'msg'     => $message,
            ], $extra));
    }
}

if (!function_exists('json_validation_error')) {
    /**
     * Respons validasi gagal: HTTP 422, `msg` berisi daftar error (array) dan `message` berisi error pertama.
     *
     * @param array<string, string>|list<string> $errors
     */
    function json_validation_error(array $errors)
    {
        $first = $errors === [] ? 'Data tidak valid.' : (string) reset($errors);

        return service('response')
            ->setStatusCode(422)
            ->setJSON([
                'status'  => 'error',
                'message' => $first,
                'msg'     => $errors,
            ]);
    }
}

