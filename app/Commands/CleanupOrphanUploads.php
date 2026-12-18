<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/**
 * Memindai dan (opsional) menghapus berkas unggahan yatim di `public/uploads/{produk,bundle,bg}`
 * yang tidak lagi direferensikan oleh tabel `produk`, `produk_bundle`, atau `settings` (S-06).
 *
 * Default berjalan dalam mode dry-run (tidak menghapus apa pun).
 * Jalankan dengan `--delete` untuk benar-benar menghapus berkas yatim.
 */
class CleanupOrphanUploads extends BaseCommand
{
    protected $group       = 'App';
    protected $name        = 'app:cleanup-uploads';
    protected $description = 'Deteksi dan bersihkan berkas gambar yatim di public/uploads/{produk,bundle,bg}.';
    protected $usage       = 'app:cleanup-uploads [--delete]';
    protected $options     = [
        '--delete' => 'Benar-benar hapus berkas yatim (tanpa opsi ini hanya dry-run / laporan).',
    ];

    public function run(array $params)
    {
        $doDelete = CLI::getOption('delete') !== null || in_array('--delete', $params, true);
        $db       = \Config\Database::connect();

        $referenced = [
            'produk' => $this->collectProdukFiles($db),
            'bundle' => $this->collectBundleFiles($db),
            'bg'     => $this->collectBgFiles($db),
        ];

        $protected = ['index.html', '.htaccess', 'default.png', 'default.jpg', 'default.webp'];
        $totalOrphans = 0;
        $totalBytes   = 0;
        $deleted      = 0;

        foreach ($referenced as $subdir => $usedMap) {
            $dir = rtrim(FCPATH, '/\\') . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . $subdir;
            if (!is_dir($dir)) {
                continue;
            }

            $items = scandir($dir);
            if ($items === false) {
                continue;
            }

            foreach ($items as $name) {
                if ($name === '.' || $name === '..' || in_array(strtolower($name), $protected, true)) {
                    continue;
                }

                $full = $dir . DIRECTORY_SEPARATOR . $name;
                if (!is_file($full)) {
                    continue;
                }

                if (!isset($usedMap[strtolower($name)])) {
                    $size = (int) (filesize($full) ?: 0);
                    $totalOrphans++;
                    $totalBytes += $size;

                    if ($doDelete) {
                        if (@unlink($full)) {
                            $deleted++;
                            CLI::write("  [HAPUS] uploads/{$subdir}/{$name} (" . number_format($size) . " B)", 'yellow');
                        } else {
                            CLI::error("  [GAGAL] uploads/{$subdir}/{$name}");
                        }
                    } else {
                        CLI::write("  [YATIM] uploads/{$subdir}/{$name} (" . number_format($size) . " B)", 'white');
                    }
                }
            }
        }

        $mb = number_format($totalBytes / (1024 * 1024), 2);
        if ($totalOrphans === 0) {
            CLI::write('Tidak ada berkas unggahan yatim yang ditemukan.', 'green');
            return;
        }

        if ($doDelete) {
            CLI::write("Selesai: {$deleted}/{$totalOrphans} berkas yatim dihapus ({$mb} MB dibebaskan).", 'green');
        } else {
            CLI::write("Dry-run: ditemukan {$totalOrphans} berkas yatim ({$mb} MB). Jalankan `php spark app:cleanup-uploads --delete` untuk menghapus.", 'cyan');
        }
    }

    /** @return array<string, bool> */
    private function collectProdukFiles($db): array
    {
        $used = [];
        if (!$db->tableExists('produk')) {
            return $used;
        }

        $rows = $db->table('produk')->select('gambar, foto_belakang, foto_detail')->get()->getResultArray();
        foreach ($rows as $row) {
            foreach (['gambar', 'foto_belakang', 'foto_detail'] as $col) {
                foreach ($this->extractFilenames($row[$col] ?? null) as $file) {
                    $used[strtolower($file)] = true;
                }
            }
        }

        return $used;
    }

    /** @return array<string, bool> */
    private function collectBundleFiles($db): array
    {
        $used = [];
        if (!$db->tableExists('produk_bundle')) {
            return $used;
        }

        $rows = $db->table('produk_bundle')->select('bundle_image')->get()->getResultArray();
        foreach ($rows as $row) {
            foreach ($this->extractFilenames($row['bundle_image'] ?? null) as $file) {
                $used[strtolower($file)] = true;
            }
        }

        return $used;
    }

    /** @return array<string, bool> */
    private function collectBgFiles($db): array
    {
        $used = [];
        if (!$db->tableExists('settings')) {
            return $used;
        }

        $rows = $db->table('settings')->select('nilai')->get()->getResultArray();
        foreach ($rows as $row) {
            foreach ($this->extractFilenames($row['nilai'] ?? null) as $file) {
                $used[strtolower($file)] = true;
            }
        }

        return $used;
    }

    /** @return list<string> */
    private function extractFilenames($raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }

        $trimmed = trim($raw);
        if (str_starts_with($trimmed, '[')) {
            $decoded = json_decode($trimmed, true);
            if (is_array($decoded)) {
                $files = [];
                foreach ($decoded as $item) {
                    if (is_string($item) && trim($item) !== '') {
                        $files[] = basename(trim($item));
                    }
                }
                return $files;
            }
        }

        return [basename($trimmed)];
    }
}
