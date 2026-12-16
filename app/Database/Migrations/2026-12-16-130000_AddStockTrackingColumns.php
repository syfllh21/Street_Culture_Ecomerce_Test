<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStockTrackingColumns extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('pesanan_detail')) {
            $fields = $this->db->getFieldNames('pesanan_detail');
            $cols   = [];

            if (!in_array('produk_id', $fields, true)) {
                $cols['produk_id'] = [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => true,
                    'after'      => 'pesanan_id',
                ];
            }

            if (!in_array('bundle_components', $fields, true)) {
                $cols['bundle_components'] = [
                    'type' => 'TEXT',
                    'null' => true,
                    'after' => 'size',
                ];
            }

            if (!empty($cols)) {
                $this->forge->addColumn('pesanan_detail', $cols);
            }
        }

        if ($this->db->tableExists('pesanan')) {
            $fields = $this->db->getFieldNames('pesanan');
            if (!in_array('stock_restored', $fields, true)) {
                $this->forge->addColumn('pesanan', [
                    'stock_restored' => [
                        'type'       => 'TINYINT',
                        'constraint' => 1,
                        'default'    => 0,
                        'null'       => false,
                        'after'      => 'status',
                    ],
                ]);
                // Tandai pesanan lama yang sudah dibatalkan agar tidak direstock ulang
                $this->db->query("UPDATE pesanan SET stock_restored = 1 WHERE status = 'dibatalkan'");
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('pesanan_detail')) {
            $fields = $this->db->getFieldNames('pesanan_detail');
            $drop   = array_values(array_intersect(['produk_id', 'bundle_components'], $fields));
            if (!empty($drop)) {
                $this->forge->dropColumn('pesanan_detail', $drop);
            }
        }

        if ($this->db->tableExists('pesanan')) {
            $fields = $this->db->getFieldNames('pesanan');
            if (in_array('stock_restored', $fields, true)) {
                $this->forge->dropColumn('pesanan', 'stock_restored');
            }
        }
    }
}
