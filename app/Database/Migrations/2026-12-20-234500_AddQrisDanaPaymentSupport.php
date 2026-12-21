<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambahkan dukungan metode pembayaran QRIS DANA manual (unggah bukti + verifikasi Admin)
 * berdampingan dengan Payment Gateway Midtrans tanpa merusak data pesanan lama.
 *
 * Idempoten: aman dijalankan ulang di database baru maupun database eksisting.
 */
class AddQrisDanaPaymentSupport extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('pesanan')) {
            if (!$this->columnExists('pesanan', 'metode_pembayaran')) {
                $this->forge->addColumn('pesanan', [
                    'metode_pembayaran' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 30,
                        'null'       => false,
                        'default'    => 'midtrans',
                        'after'      => 'total',
                    ],
                ]);
            }

            if (!$this->columnExists('pesanan', 'bukti_pembayaran')) {
                $this->forge->addColumn('pesanan', [
                    'bukti_pembayaran' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 255,
                        'null'       => true,
                        'after'      => $this->columnExists('pesanan', 'payment_flag') ? 'payment_flag' : 'status',
                    ],
                ]);
            }

            if (!$this->columnExists('pesanan', 'catatan_verifikasi')) {
                $this->forge->addColumn('pesanan', [
                    'catatan_verifikasi' => [
                        'type'  => 'TEXT',
                        'null'  => true,
                        'after' => 'bukti_pembayaran',
                    ],
                ]);
            }

            if (!$this->columnExists('pesanan', 'verified_at')) {
                $this->forge->addColumn('pesanan', [
                    'verified_at' => [
                        'type'  => 'DATETIME',
                        'null'  => true,
                        'after' => 'catatan_verifikasi',
                    ],
                ]);
            }

            // Perluas ENUM status agar mendukung alur verifikasi QRIS DANA sambil mempertahankan seluruh status eksisting
            $this->db->query(
                "ALTER TABLE `pesanan` MODIFY `status` "
                . "ENUM('pending','menunggu_verifikasi','ditolak','lunas','proses','dikirim','selesai','dibatalkan') "
                . "NOT NULL DEFAULT 'pending'"
            );

            // Pastikan pesanan lama memiliki metode_pembayaran valid ('midtrans' sebagai default data historis)
            $this->db->query("UPDATE `pesanan` SET `metode_pembayaran` = 'midtrans' WHERE `metode_pembayaran` IS NULL OR `metode_pembayaran` = ''");

            if (!$this->indexExists('pesanan', 'idx_pesanan_metode')) {
                $this->db->query('ALTER TABLE `pesanan` ADD KEY `idx_pesanan_metode` (`metode_pembayaran`)');
            }
        }

        // Seed key pengaturan gambar QRIS DANA di tabel settings jika belum ada
        if ($this->db->tableExists('settings')) {
            $exists = $this->db->table('settings')->where('parameter', 'qris_dana_image')->get()->getRowArray();
            if (!$exists) {
                $this->db->table('settings')->insert([
                    'parameter' => 'qris_dana_image',
                    'nilai'     => '',
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('pesanan')) {
            if ($this->indexExists('pesanan', 'idx_pesanan_metode')) {
                $this->db->query('ALTER TABLE `pesanan` DROP INDEX `idx_pesanan_metode`');
            }

            // Normalisasi status khusus QRIS ke pending sebelum menyusutkan ENUM
            $this->db->query("UPDATE `pesanan` SET `status` = 'pending' WHERE `status` IN ('menunggu_verifikasi','ditolak')");
            $this->db->query(
                "ALTER TABLE `pesanan` MODIFY `status` "
                . "ENUM('pending','lunas','proses','dikirim','selesai','dibatalkan') "
                . "DEFAULT 'pending'"
            );

            foreach (['verified_at', 'catatan_verifikasi', 'metode_pembayaran'] as $col) {
                if ($this->columnExists('pesanan', $col)) {
                    $this->forge->dropColumn('pesanan', $col);
                }
            }
        }

        if ($this->db->tableExists('settings')) {
            $this->db->table('settings')->where('parameter', 'qris_dana_image')->delete();
        }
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

