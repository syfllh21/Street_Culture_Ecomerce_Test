<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class EnsureMissingCoreTablesAndColumns extends Migration
{
    public function up()
    {
        // 1. Pastikan kolom produk lengkap (bahan, kategori_bahan, tingkatan, sizes)
        if ($this->db->tableExists('produk')) {
            $fields = $this->db->getFieldNames('produk');
            $cols   = [];

            if (!in_array('bahan', $fields, true)) {
                $cols['bahan'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 150,
                    'null'       => true,
                    'after'      => 'deskripsi',
                ];
            }

            if (!in_array('kategori_bahan', $fields, true)) {
                $cols['kategori_bahan'] = [
                    'type'       => 'ENUM',
                    'constraint' => ['Tipis', 'Sedang', 'Tebal', 'Eksklusif'],
                    'default'    => 'Sedang',
                    'null'       => false,
                ];
            }

            if (!in_array('tingkatan', $fields, true)) {
                $cols['tingkatan'] = [
                    'type'       => 'ENUM',
                    'constraint' => ['reguler', 'premium', 'eksklusif'],
                    'default'    => 'reguler',
                    'null'       => false,
                ];
            }

            if (!in_array('sizes', $fields, true)) {
                $cols['sizes'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => 50,
                    'default'    => 'S,M,L,XL',
                    'null'       => false,
                ];
            }

            if (!empty($cols)) {
                $this->forge->addColumn('produk', $cols);
            }
        }

        // 2. Tabel diskon
        if (!$this->db->tableExists('diskon')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'auto_increment' => true,
                ],
                'nama_promo' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'tipe_diskon' => [
                    'type'       => 'ENUM',
                    'constraint' => ['persen', 'nominal'],
                    'default'    => 'persen',
                ],
                'nilai_diskon' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'tanggal_mulai' => [
                    'type' => 'DATE',
                ],
                'tanggal_selesai' => [
                    'type' => 'DATE',
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => true,
                ],
                'created_at' => [
                    'type' => 'TIMESTAMP',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->createTable('diskon', true);
            $this->db->query('ALTER TABLE `diskon` MODIFY COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
        }

        // 3. Tabel pivot diskon_produk
        if (!$this->db->tableExists('diskon_produk')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'auto_increment' => true,
                ],
                'diskon_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'produk_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('diskon_id');
            $this->forge->addKey('produk_id');
            $this->forge->addForeignKey('diskon_id', 'diskon', 'id', 'CASCADE', 'CASCADE', 'fk_dp_diskon');
            $this->forge->addForeignKey('produk_id', 'produk', 'id', 'CASCADE', 'CASCADE', 'fk_dp_produk');
            $this->forge->createTable('diskon_produk', true);
        }

        // 4. Tabel ulasan
        if (!$this->db->tableExists('ulasan')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'auto_increment' => true,
                ],
                'pesanan_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'produk_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'rating' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                ],
                'komentar' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'TIMESTAMP',
                    'null' => true,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('pesanan_id', false, false, 'idx_ulasan_pesanan');
            $this->forge->addKey('produk_id', false, false, 'idx_ulasan_produk');
            $this->forge->addKey('user_id', false, false, 'idx_ulasan_user');
            $this->forge->addForeignKey('pesanan_id', 'pesanan', 'id', '', 'CASCADE', 'ulasan_ibfk_1');
            $this->forge->addForeignKey('produk_id', 'produk', 'id', '', 'CASCADE', 'ulasan_ibfk_2');
            $this->forge->addForeignKey('user_id', 'users', 'id', '', 'CASCADE', 'ulasan_ibfk_3');
            $this->forge->createTable('ulasan', true);
            $this->db->query('ALTER TABLE `ulasan` MODIFY COLUMN `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP');
        }

        // 5. Pastikan tabel produk_upsell & upsell_log tersedia (masih direferensikan oleh Model & Controller)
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
                    'constraint' => 30,
                    'default'    => 'reguler',
                    'null'       => true,
                ],
                'tingkatan_tujuan' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'premium',
                    'null'       => true,
                ],
                'keunggulan_bahan' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'selisih_harga' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'default'    => 0,
                    'null'       => true,
                ],
                'is_active' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'default'    => 1,
                    'null'       => true,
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
            $this->forge->addKey('produk_id_asal', false, false, 'idx_pu_asal');
            $this->forge->addKey('produk_id_tujuan', false, false, 'idx_pu_tujuan');
            $this->forge->createTable('produk_upsell', true);
        }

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
                    'null'       => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 30,
                    'default'    => 'offered',
                    'null'       => true,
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
            $this->forge->addKey('pesanan_asal_id', false, false, 'idx_ul_asal');
            $this->forge->addKey('pesanan_baru_id', false, false, 'idx_ul_baru');
            $this->forge->addKey('user_id', false, false, 'idx_ul_user');
            $this->forge->createTable('upsell_log', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('ulasan')) {
            $this->forge->dropTable('ulasan', true);
        }
        if ($this->db->tableExists('diskon_produk')) {
            $this->forge->dropTable('diskon_produk', true);
        }
        if ($this->db->tableExists('diskon')) {
            $this->forge->dropTable('diskon', true);
        }
        if ($this->db->tableExists('produk')) {
            $fields = $this->db->getFieldNames('produk');
            $drop   = array_values(array_intersect(['bahan', 'tingkatan', 'sizes'], $fields));
            if (!empty($drop)) {
                $this->forge->dropColumn('produk', $drop);
            }
        }
    }
}

