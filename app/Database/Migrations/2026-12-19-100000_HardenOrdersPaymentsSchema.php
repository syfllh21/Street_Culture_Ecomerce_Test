<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Hasil review 18 Desember 2026 (D-01, F-02, F-09, N-02, N-03):
 * - pesanan.payment_flag            : penanda pembayaran yang perlu ditinjau admin (dana masuk ke pesanan batal, refund, chargeback)
 * - users.password_changed_at       : sesi yang dibuat sebelum waktu ini dianggap kedaluwarsa
 * - users.totp_secret -> VARCHAR(255): menampung secret TOTP terenkripsi
 * - index/unique: midtrans_order_id, created_at, produk_id, log transaksi, ulasan, pasangan bundle
 *
 * Idempoten: aman dijalankan ulang, dan data ganda dibersihkan sebelum unique key dibuat.
 */
class HardenOrdersPaymentsSchema extends Migration
{
    public function up()
    {
        $this->addColumns();
        $this->dedupeExistingRows();
        $this->addIndexes();
    }

    public function down()
    {
        foreach ([
            ['pesanan', 'uk_pesanan_midtrans_order'],
            ['pesanan', 'idx_pesanan_created'],
            ['pesanan_detail', 'idx_detail_produk'],
            ['transaksi_pembayaran', 'uk_transaksi_order_status'],
            ['ulasan', 'uk_ulasan_per_pesanan'],
            ['produk_bundle', 'uk_bundle_pair'],
        ] as [$table, $index]) {
            if ($this->indexExists($table, $index)) {
                $this->db->query("ALTER TABLE `{$table}` DROP INDEX `{$index}`");
            }
        }

        if ($this->columnExists('pesanan', 'payment_flag')) {
            $this->forge->dropColumn('pesanan', 'payment_flag');
        }
        if ($this->columnExists('users', 'password_changed_at')) {
            $this->forge->dropColumn('users', 'password_changed_at');
        }
    }

    private function addColumns(): void
    {
        if ($this->db->tableExists('pesanan') && !$this->columnExists('pesanan', 'payment_flag')) {
            $this->forge->addColumn('pesanan', [
                'payment_flag' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 40,
                    'null'       => true,
                    'after'      => $this->columnExists('pesanan', 'stock_restored') ? 'stock_restored' : 'status',
                ],
            ]);
        }

        if ($this->db->tableExists('users')) {
            if (!$this->columnExists('users', 'password_changed_at')) {
                $this->forge->addColumn('users', [
                    'password_changed_at' => [
                        'type'  => 'DATETIME',
                        'null'  => true,
                        'after' => $this->columnExists('users', 'totp_enabled') ? 'totp_enabled' : 'role',
                    ],
                ]);
            }

            if ($this->columnExists('users', 'totp_secret')) {
                $this->db->query('ALTER TABLE `users` MODIFY `totp_secret` VARCHAR(255) DEFAULT NULL');
            }
        }
    }

    /**
     * Buang baris ganda (simpan yang paling awal) supaya unique key bisa dibuat pada data lama.
     */
    private function dedupeExistingRows(): void
    {
        if ($this->db->tableExists('transaksi_pembayaran')) {
            $this->db->query(
                'DELETE t1 FROM transaksi_pembayaran t1
                 JOIN transaksi_pembayaran t2
                   ON t1.midtrans_order_id = t2.midtrans_order_id
                  AND t1.transaction_status = t2.transaction_status
                  AND t1.id > t2.id'
            );
        }

        if ($this->db->tableExists('ulasan')) {
            $this->db->query(
                'DELETE u1 FROM ulasan u1
                 JOIN ulasan u2
                   ON u1.pesanan_id = u2.pesanan_id
                  AND u1.produk_id = u2.produk_id
                  AND u1.user_id = u2.user_id
                  AND u1.id > u2.id'
            );
        }

        if ($this->db->tableExists('produk_bundle')) {
            $this->db->query(
                'DELETE b1 FROM produk_bundle b1
                 JOIN produk_bundle b2
                   ON b1.main_product_id = b2.main_product_id
                  AND b1.bundle_product_id = b2.bundle_product_id
                  AND b1.id > b2.id'
            );
        }

        if ($this->db->tableExists('pesanan')) {
            // Order ID Midtrans kosong tidak boleh bentrok pada unique key
            $this->db->query("UPDATE pesanan SET midtrans_order_id = NULL WHERE midtrans_order_id = ''");
        }
    }

    private function addIndexes(): void
    {
        $this->addIndex('pesanan', 'idx_pesanan_created', 'KEY `idx_pesanan_created` (`created_at`)');
        $this->addIndex('pesanan_detail', 'idx_detail_produk', 'KEY `idx_detail_produk` (`produk_id`)');

        if (!$this->hasDuplicates('pesanan', 'midtrans_order_id')) {
            $this->addIndex('pesanan', 'uk_pesanan_midtrans_order', 'UNIQUE KEY `uk_pesanan_midtrans_order` (`midtrans_order_id`)');
        } else {
            log_message('warning', 'Unique midtrans_order_id pada pesanan dilewati: masih ada order ID ganda, bereskan manual.');
        }

        $this->addIndex(
            'transaksi_pembayaran',
            'uk_transaksi_order_status',
            'UNIQUE KEY `uk_transaksi_order_status` (`midtrans_order_id`, `transaction_status`)'
        );
        $this->addIndex(
            'ulasan',
            'uk_ulasan_per_pesanan',
            'UNIQUE KEY `uk_ulasan_per_pesanan` (`pesanan_id`, `produk_id`, `user_id`)'
        );
        $this->addIndex(
            'produk_bundle',
            'uk_bundle_pair',
            'UNIQUE KEY `uk_bundle_pair` (`main_product_id`, `bundle_product_id`)'
        );
    }

    private function addIndex(string $table, string $name, string $definition): void
    {
        if ($this->db->tableExists($table) && !$this->indexExists($table, $name)) {
            $this->db->query("ALTER TABLE `{$table}` ADD {$definition}");
        }
    }

    private function hasDuplicates(string $table, string $column): bool
    {
        $row = $this->db->query(
            "SELECT 1 FROM `{$table}` WHERE `{$column}` IS NOT NULL GROUP BY `{$column}` HAVING COUNT(*) > 1 LIMIT 1"
        )->getRowArray();

        return !empty($row);
    }

    private function columnExists(string $table, string $column): bool
    {
        return in_array(strtolower($column), array_map('strtolower', $this->db->getFieldNames($table)), true);
    }

    private function indexExists(string $table, string $index): bool
    {
        $rows = $this->db->query("SHOW INDEX FROM `{$table}` WHERE Key_name = ?", [$index])->getResultArray();

        return !empty($rows);
    }
}
