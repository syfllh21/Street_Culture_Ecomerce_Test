<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUpsellingTables extends Migration
{
    public function up()
    {
        // 1. Buat tabel produk_upsell
        if (!$this->db->tableExists('produk_upsell')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'produk_id_asal' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'produk_id_tujuan' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'tingkatan_asal' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '30',
                    'default'    => 'reguler',
                ],
                'tingkatan_tujuan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '30',
                    'default'    => 'premium',
                ],
                'keunggulan_bahan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'selisih_harga' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'updated_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('produk_id_asal');
            $this->forge->addKey('produk_id_tujuan');
            $this->forge->createTable('produk_upsell', true);
        }

        // 2. Buat tabel upsell_log
        if (!$this->db->tableExists('upsell_log')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'pesanan_asal_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'pesanan_baru_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                ],
                'produk_upsell_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '30',
                    'default'    => 'offered', // offered, accepted, rejected
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'responded_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('pesanan_asal_id');
            $this->forge->addKey('pesanan_baru_id');
            $this->forge->addKey('produk_upsell_id');
            $this->forge->addKey('user_id');
            $this->forge->createTable('upsell_log', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('upsell_log')) {
            $this->forge->dropTable('upsell_log', true);
        }

        if ($this->db->tableExists('produk_upsell')) {
            $this->forge->dropTable('produk_upsell', true);
        }
    }
}

