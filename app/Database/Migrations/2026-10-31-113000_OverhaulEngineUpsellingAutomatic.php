<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class OverhaulEngineUpsellingAutomatic extends Migration
{
    public function up()
    {
        // 1. Drop tabel relasi upselling lama jika ada
        if ($this->db->tableExists('upsell_log')) {
            $this->forge->dropTable('upsell_log', true);
        }
        if ($this->db->tableExists('produk_upsell')) {
            $this->forge->dropTable('produk_upsell', true);
        }

        // 2. Perbarui skema tabel produk
        if ($this->db->tableExists('produk')) {
            $existingFields = $this->db->getFieldNames('produk');

            // Hapus foreign key & kolom upsell_product_id jika ada
            try {
                $this->db->query("ALTER TABLE `produk` DROP FOREIGN KEY `fk_produk_upsell_product`");
            } catch (\Throwable $e) {}

            if (in_array('upsell_product_id', $existingFields, true)) {
                $this->forge->dropColumn('produk', 'upsell_product_id');
            }

            // Hapus kualitas_bahan jika sebelumnya ada
            if (in_array('kualitas_bahan', $existingFields, true)) {
                $this->forge->dropColumn('produk', 'kualitas_bahan');
            }

            // Tambahkan kategori_bahan jika belum ada
            if (!in_array('kategori_bahan', $existingFields, true)) {
                $this->forge->addColumn('produk', [
                    'kategori_bahan' => [
                        'type'       => 'ENUM',
                        'constraint' => ['Tipis', 'Sedang', 'Tebal'],
                        'default'    => 'Sedang',
                        'null'       => false,
                        'after'      => 'bahan',
                    ]
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('produk')) {
            $existingFields = $this->db->getFieldNames('produk');
            if (in_array('kategori_bahan', $existingFields, true)) {
                $this->forge->dropColumn('produk', 'kategori_bahan');
            }
        }
    }
}

