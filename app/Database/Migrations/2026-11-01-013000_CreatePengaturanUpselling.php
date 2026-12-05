<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengaturanUpselling extends Migration
{
    public function up()
    {
        // 1. Perbarui kolom kategori_bahan pada tabel produk agar menyertakan 'Eksklusif'
        if ($this->db->tableExists('produk')) {
            try {
                $this->db->query("ALTER TABLE `produk` MODIFY COLUMN `kategori_bahan` ENUM('Tipis', 'Sedang', 'Tebal', 'Eksklusif') NOT NULL DEFAULT 'Sedang'");
            } catch (\Throwable $e) {
                // Log atau abaikan jika sudah termodifikasi
            }
        }

        // 2. Buat tabel pengaturan_upselling jika belum ada
        if (!$this->db->tableExists('pengaturan_upselling')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'persentase_kenaikan' => [
                    'type'       => 'INT',
                    'constraint' => 5,
                    'default'    => 30,
                ],
                'upgrade_tipis' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'Sedang',
                ],
                'upgrade_sedang' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'Tebal',
                ],
                'upgrade_tebal' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'Eksklusif',
                ],
                'upgrade_eksklusif' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'Eksklusif',
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->createTable('pengaturan_upselling', true);

            // Masukkan data pengaturan awal (default)
            $this->db->table('pengaturan_upselling')->insert([
                'persentase_kenaikan' => 30,
                'upgrade_tipis'       => 'Sedang',
                'upgrade_sedang'      => 'Tebal',
                'upgrade_tebal'       => 'Eksklusif',
                'upgrade_eksklusif'   => 'Eksklusif',
                'updated_at'          => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('pengaturan_upselling')) {
            $this->forge->dropTable('pengaturan_upselling', true);
        }
    }
}

