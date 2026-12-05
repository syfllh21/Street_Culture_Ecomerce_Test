<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddProductMultiPhotos extends Migration
{
    public function up()
    {
        $fields = [
            'foto_belakang' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'gambar',
            ],
            'foto_detail' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
                'null'       => true,
                'after'      => 'foto_belakang',
            ],
        ];

        if ($this->db->tableExists('produk')) {
            $existingFields = $this->db->getFieldNames('produk');
            $fieldsToAdd = [];
            foreach ($fields as $colName => $def) {
                if (!in_array($colName, $existingFields, true)) {
                    $fieldsToAdd[$colName] = $def;
                }
            }
            if (!empty($fieldsToAdd)) {
                $this->forge->addColumn('produk', $fieldsToAdd);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('produk')) {
            $existingFields = $this->db->getFieldNames('produk');
            $colsToDrop = [];
            if (in_array('foto_belakang', $existingFields, true)) {
                $colsToDrop[] = 'foto_belakang';
            }
            if (in_array('foto_detail', $existingFields, true)) {
                $colsToDrop[] = 'foto_detail';
            }
            if (!empty($colsToDrop)) {
                $this->forge->dropColumn('produk', $colsToDrop);
            }
        }
    }
}
