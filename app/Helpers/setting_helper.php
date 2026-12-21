<?php

use App\Models\SettingModel;

if (!function_exists('get_bg')) {
    function get_bg(): string
    {
        $model = new SettingModel();
        $data = $model->where('parameter', 'site_background')->first();
        return (string) ($data['nilai'] ?? 'default_bg.jpg');
    }
}

if (!function_exists('get_qris_image_filename')) {
    /**
     * Mengembalikan nama file gambar QRIS DANA kustom dari tabel settings (kosong jika memakai default).
     */
    function get_qris_image_filename(): string
    {
        try {
            $model = new SettingModel();
            $data  = $model->where('parameter', 'qris_dana_image')->first();
            $file  = basename(trim((string) ($data['nilai'] ?? '')));
            if ($file !== '' && is_file(FCPATH . 'uploads/qris/' . $file)) {
                return $file;
            }
        } catch (\Throwable $e) {
            // fallback ke default jika tabel settings belum siap
        }

        return '';
    }
}

if (!function_exists('get_qris_image_url')) {
    /**
     * Mengembalikan URL gambar QRIS DANA toko (upload Admin di uploads/qris/ atau fallback default).
     */
    function get_qris_image_url(): string
    {
        $custom = get_qris_image_filename();
        if ($custom !== '') {
            $path = FCPATH . 'uploads/qris/' . $custom;
            $ver  = is_file($path) ? ('?v=' . filemtime($path)) : '';
            return base_url('uploads/qris/' . rawurlencode($custom)) . $ver;
        }

        $defaultPath = FCPATH . 'assets/img/qris-dana-default.jpg';
        $ver         = is_file($defaultPath) ? ('?v=' . filemtime($defaultPath)) : '';
        return base_url('assets/img/qris-dana-default.jpg') . $ver;
    }
}
