<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Menyalin aset demo katalog (Database/seed_assets/uploads) ke public/uploads
 * setelah clone baru. Berkas yang sudah ada tidak ditimpa.
 */
class RestoreDemoAssets extends BaseCommand
{
    protected $group       = 'Street Culture';
    protected $name        = 'app:restore-demo-assets';
    protected $description = 'Menyalin gambar demo produk & bundle ke public/uploads (tidak menimpa berkas yang sudah ada).';
    protected $usage       = 'app:restore-demo-assets';

    public function run(array $params)
    {
        $source = ROOTPATH . 'Database' . DIRECTORY_SEPARATOR . 'seed_assets' . DIRECTORY_SEPARATOR . 'uploads';
        $target = FCPATH . 'uploads';

        if (!is_dir($source)) {
            CLI::error('Folder aset demo tidak ditemukan: ' . $source);
            return EXIT_ERROR;
        }

        $copied  = 0;
        $skipped = 0;

        foreach (['produk', 'bundle'] as $sub) {
            $srcDir = $source . DIRECTORY_SEPARATOR . $sub;
            $dstDir = $target . DIRECTORY_SEPARATOR . $sub;

            if (!is_dir($srcDir)) {
                continue;
            }
            if (!is_dir($dstDir) && !mkdir($dstDir, 0755, true) && !is_dir($dstDir)) {
                CLI::error('Gagal membuat folder: ' . $dstDir);
                return EXIT_ERROR;
            }

            foreach (glob($srcDir . DIRECTORY_SEPARATOR . '*.{png,jpg,jpeg,webp}', GLOB_BRACE) ?: [] as $file) {
                $dest = $dstDir . DIRECTORY_SEPARATOR . basename($file);
                if (is_file($dest)) {
                    $skipped++;
                    continue;
                }
                copy($file, $dest);
                $copied++;
            }
        }

        CLI::write("Selesai. Disalin: {$copied} berkas, dilewati (sudah ada): {$skipped} berkas.", 'green');

        return EXIT_SUCCESS;
    }
}

