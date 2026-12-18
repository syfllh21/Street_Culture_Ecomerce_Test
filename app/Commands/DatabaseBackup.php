<?php

namespace App\Commands;

use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;
use Config\Database;

class DatabaseBackup extends BaseCommand
{
    /**
     * The Command's Group
     *
     * @var string
     */
    protected $group = 'Database';

    /**
     * The Command's Name
     *
     * @var string
     */
    protected $name = 'db:backup';

    /**
     * The Command's Description
     *
     * @var string
     */
    protected $description = 'Melakukan pencadangan (backup) database MySQL ke folder writable/backups/ dengan rotasi 30 hari.';

    /**
     * The Command's Usage
     *
     * @var string
     */
    protected $usage = 'db:backup [options]';

    /**
     * Actually run the command.
     *
     * @param array $params
     */
    public function run(array $params)
    {
        CLI::write('=== Pencadangan Basis Data Street Culture ===', 'yellow');

        $backupDir = WRITEPATH . 'backups' . DIRECTORY_SEPARATOR;
        if (!is_dir($backupDir)) {
            mkdir($backupDir, 0755, true);
        }

        // Amankan folder backup dari akses langsung web browser (KNF-02 / KNF-03)
        $htaccessPath = $backupDir . '.htaccess';
        if (!file_exists($htaccessPath)) {
            file_put_contents($htaccessPath, "Deny from all\n");
        }
        $indexHtml = $backupDir . 'index.html';
        if (!file_exists($indexHtml)) {
            file_put_contents($indexHtml, "<!DOCTYPE html><html><head><title>403 Forbidden</title></head><body>Directory access is forbidden.</body></html>");
        }

        $db = Database::connect();
        $dbName = $db->database;
        $username = $db->username ?: 'root';
        $password = $db->password ?: '';
        $hostname = $db->hostname ?: 'localhost';
        $port = $db->port ?: 3306;

        $filename = 'backup_sc_' . date('Y-m-d_His') . '.sql';
        $filePath = $backupDir . $filename;

        CLI::write("Target Database : {$dbName}");
        CLI::write("Lokasi Berkas   : {$filePath}");

        // Cek apakah mysqldump tersedia
        $mysqldumpPath = $this->findMysqldump();
        $success = false;

        if ($mysqldumpPath) {
            CLI::write("Menggunakan mysqldump binary: {$mysqldumpPath}", 'cyan');

            // Password TIDAK dikirim sebagai argumen (-p...) karena terlihat di daftar proses (ps / Task Manager).
            // Gunakan file opsi sementara (--defaults-extra-file) yang langsung dihapus setelah dump selesai.
            $cnfPath = null;
            $authOpt = '';
            if (!empty($password)) {
                $cnfPath = tempnam(sys_get_temp_dir(), 'scdb');
                if ($cnfPath !== false) {
                    @chmod($cnfPath, 0600);
                    file_put_contents($cnfPath, "[client]\npassword=\"" . addcslashes((string) $password, "\\\"") . "\"\n");
                    $authOpt = ' --defaults-extra-file=' . escapeshellarg($cnfPath);
                }
            }

            // --defaults-extra-file wajib menjadi opsi pertama setelah nama program
            $cmd = escapeshellarg($mysqldumpPath) . $authOpt . " -h " . escapeshellarg($hostname) . " -P " . escapeshellarg((string)$port) . " -u " . escapeshellarg($username) . " " . escapeshellarg($dbName) . " > " . escapeshellarg($filePath);

            try {
                system($cmd, $returnVar);
            } finally {
                if ($cnfPath && is_file($cnfPath)) {
                    @unlink($cnfPath);
                }
            }
            if ($returnVar === 0 && file_exists($filePath) && filesize($filePath) > 0) {
                $success = true;
            }
        }

        // Jika mysqldump tidak ada atau gagal, gunakan PHP dumper fallback
        if (!$success) {
            CLI::write("Menjalankan PHP Database Dumper bawaan...", 'cyan');
            $success = $this->exportViaPhp($db, $filePath);
        }

        if ($success && file_exists($filePath)) {
            $sizeKb = round(filesize($filePath) / 1024, 2);
            CLI::write("✓ Backup berhasil dibuat: {$filename} ({$sizeKb} KB)", 'green');

            // Rotasi backup (hapus berkas > 30 hari)
            $this->applyRotationPolicy($backupDir, 30);
        } else {
            CLI::error("✗ Gagal melakukan pencadangan database.");
        }
    }

    /**
     * Mencari binary mysqldump pada sistem operasi
     */
    protected function findMysqldump(): ?string
    {
        // 1. Cek direktori standar XAMPP
        $knownPaths = [
            'D:\\xmapp\\mysql\\bin\\mysqldump.exe',
            'C:\\xampp\\mysql\\bin\\mysqldump.exe',
            'D:\\xampp\\mysql\\bin\\mysqldump.exe',
        ];

        foreach ($knownPaths as $path) {
            if (file_exists($path)) {
                return $path;
            }
        }

        // 2. Cek apakah ada di PATH
        $isWindows = strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
        $checkCmd = $isWindows ? 'where mysqldump 2>nul' : 'which mysqldump 2>/dev/null';
        $out = trim(shell_exec($checkCmd) ?? '');
        if (!empty($out) && file_exists($out)) {
            return $out;
        }

        return null;
    }

    /**
     * Fallback exporter menggunakan query PHP
     */
    protected function exportViaPhp($db, string $filePath): bool
    {
        try {
            $handle = fopen($filePath, 'w+');
            if (!$handle) {
                return false;
            }

            fwrite($handle, "-- Street Culture E-Commerce Database Backup\n");
            fwrite($handle, "-- Generated: " . date('Y-m-d H:i:s') . "\n");
            fwrite($handle, "-- Database: {$db->database}\n\n");
            fwrite($handle, "SET FOREIGN_KEY_CHECKS=0;\n");
            fwrite($handle, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n");

            $tables = $db->listTables();
            foreach ($tables as $table) {
                fwrite($handle, "-- --------------------------------------------------------\n");
                fwrite($handle, "-- Table structure for table `{$table}`\n");
                fwrite($handle, "-- --------------------------------------------------------\n\n");

                fwrite($handle, "DROP TABLE IF EXISTS `{$table}`;\n");
                $createRow = $db->query("SHOW CREATE TABLE `{$table}`")->getRowArray();
                $createSql = $createRow['Create Table'] ?? '';
                fwrite($handle, $createSql . ";\n\n");

                // Data dump
                $rows = $db->table($table)->get()->getResultArray();
                if (!empty($rows)) {
                    fwrite($handle, "-- Dumping data for table `{$table}`\n\n");
                    foreach ($rows as $row) {
                        $fields = [];
                        $values = [];
                        foreach ($row as $k => $v) {
                            $fields[] = "`" . $k . "`";
                            $values[] = ($v === null) ? 'NULL' : $db->escape($v);
                        }
                        $insertSql = "INSERT INTO `{$table}` (" . implode(', ', $fields) . ") VALUES (" . implode(', ', $values) . ");\n";
                        fwrite($handle, $insertSql);
                    }
                    fwrite($handle, "\n");
                }
            }

            fwrite($handle, "SET FOREIGN_KEY_CHECKS=1;\n");
            fclose($handle);
            return true;
        } catch (\Throwable $e) {
            CLI::error("Export PHP Error: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Menghapus file cadangan yang lebih tua dari batas hari yang ditentukan
     */
    protected function applyRotationPolicy(string $backupDir, int $daysLimit = 30)
    {
        $cutoffTime = time() - ($daysLimit * 86400);
        $files = glob($backupDir . 'backup_sc_*.sql');
        $deletedCount = 0;

        if ($files) {
            foreach ($files as $file) {
                if (filemtime($file) < $cutoffTime) {
                    @unlink($file);
                    $deletedCount++;
                }
            }
        }

        if ($deletedCount > 0) {
            CLI::write("Rotasi Pemeliharaan: Dihapus {$deletedCount} berkas cadangan kadaluarsa (> {$daysLimit} hari).", 'yellow');
        }
    }
}

