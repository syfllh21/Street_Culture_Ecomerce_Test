<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAuditLogAndUserStatus extends Migration
{
    public function up()
    {
        // 1. Tabel audit log aksi admin/owner (S-09)
        $this->db->query(
            "CREATE TABLE IF NOT EXISTS `audit_log` (
                `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
                `user_id` int(11) DEFAULT NULL,
                `role` varchar(20) DEFAULT NULL,
                `aksi` varchar(60) NOT NULL,
                `entitas` varchar(60) NOT NULL,
                `entitas_id` varchar(64) DEFAULT NULL,
                `sebelum` mediumtext DEFAULT NULL,
                `sesudah` mediumtext DEFAULT NULL,
                `ip` varchar(45) DEFAULT NULL,
                `waktu` datetime NOT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_audit_waktu` (`waktu`),
                KEY `idx_audit_user` (`user_id`),
                KEY `idx_audit_entitas` (`entitas`, `entitas_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci"
        );

        // 2. Kolom status akun (aktif / nonaktif) untuk suspend akun (S-12)
        if ($this->db->tableExists('users')) {
            $fields = $this->db->getFieldNames('users');
            if (!in_array('status', $fields, true)) {
                $this->db->query("ALTER TABLE `users` ADD COLUMN `status` ENUM('aktif','nonaktif') NOT NULL DEFAULT 'aktif' AFTER `role`");
            }
        }
    }

    public function down()
    {
        $this->db->query('DROP TABLE IF EXISTS `audit_log`');

        if ($this->db->tableExists('users')) {
            $fields = $this->db->getFieldNames('users');
            if (in_array('status', $fields, true)) {
                $this->db->query('ALTER TABLE `users` DROP COLUMN `status`');
            }
        }
    }
}

