<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Menambahkan:
 * 1. Tabel `password_resets` untuk alur lupa/reset password sekali pakai berbatas waktu 1 jam (S-05b).
 * 2. Kolom `totp_secret` & `totp_enabled` pada `users` untuk 2FA TOTP admin/owner (S-12).
 */
class AddPasswordResetsAndTotp extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('password_resets')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'BIGINT',
                    'constraint'     => 20,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'email' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 100,
                ],
                'token_hash' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 64,
                ],
                'expires_at' => [
                    'type' => 'DATETIME',
                ],
                'used_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('email');
            $this->forge->addUniqueKey('token_hash');
            $this->forge->createTable('password_resets', true);
        }

        if ($this->db->tableExists('users')) {
            $fields = array_map('strtolower', $this->db->getFieldNames('users'));

            if (!in_array('totp_secret', $fields, true)) {
                $this->forge->addColumn('users', [
                    'totp_secret' => [
                        'type'       => 'VARCHAR',
                        'constraint' => 64,
                        'null'       => true,
                        'after'      => in_array('status', $fields, true) ? 'status' : 'role',
                    ],
                ]);
            }

            if (!in_array('totp_enabled', $fields, true)) {
                $this->forge->addColumn('users', [
                    'totp_enabled' => [
                        'type'       => 'TINYINT',
                        'constraint' => 1,
                        'default'    => 0,
                        'null'       => false,
                        'after'      => 'totp_secret',
                    ],
                ]);
            }
        }
    }

    public function down()
    {
        if ($this->db->tableExists('password_resets')) {
            $this->forge->dropTable('password_resets', true);
        }

        if ($this->db->tableExists('users')) {
            $fields = array_map('strtolower', $this->db->getFieldNames('users'));
            if (in_array('totp_enabled', $fields, true)) {
                $this->forge->dropColumn('users', 'totp_enabled');
            }
            if (in_array('totp_secret', $fields, true)) {
                $this->forge->dropColumn('users', 'totp_secret');
            }
        }
    }
}

