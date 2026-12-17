<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class WidenPesananDetailSizeColumn extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('pesanan_detail')) {
            $this->forge->modifyColumn('pesanan_detail', [
                'size' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 255,
                    'null'       => true,
                ],
            ]);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('pesanan_detail')) {
            $this->forge->modifyColumn('pesanan_detail', [
                'size' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => true,
                ],
            ]);
        }
    }
}

