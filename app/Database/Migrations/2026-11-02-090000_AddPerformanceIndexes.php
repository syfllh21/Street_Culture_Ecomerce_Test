<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPerformanceIndexes extends Migration
{
    /** @var array<int, array{0: string, 1: string, 2: string}> tabel, nama index, kolom */
    private array $indexes = [
        ['produk', 'idx_produk_nama', 'nama_produk'],
        ['pesanan', 'idx_pesanan_user', 'user_id'],
        ['pesanan', 'idx_pesanan_status', 'status'],
        ['pesanan', 'idx_pesanan_tanggal', 'tanggal'],
    ];

    public function up()
    {
        // `CREATE INDEX IF NOT EXISTS` hanya ada di MariaDB; cek manual agar jalan di MySQL 8 juga.
        foreach ($this->indexes as [$table, $name, $column]) {
            if ($this->db->tableExists($table) && !$this->indexExists($table, $name)) {
                $this->db->query("CREATE INDEX {$name} ON {$table} ({$column})");
            }
        }
    }

    public function down()
    {
        foreach ($this->indexes as [$table, $name]) {
            if ($this->db->tableExists($table) && $this->indexExists($table, $name)) {
                $this->db->query("DROP INDEX {$name} ON {$table}");
            }
        }
    }

    private function indexExists(string $table, string $index): bool
    {
        return !empty($this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$index])->getResultArray());
    }
}
