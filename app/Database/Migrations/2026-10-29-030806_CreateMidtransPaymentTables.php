<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateMidtransPaymentTables extends Migration
{
    public function up()
    {
        // 1. Tambah kolom midtrans_order_id & midtrans_snap_token ke tabel pesanan
        if ($this->db->tableExists('pesanan')) {
            $pesananFields = $this->db->getFieldNames('pesanan');
            $newCols = [];

            if (!in_array('midtrans_order_id', $pesananFields, true)) {
                $newCols['midtrans_order_id'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                    'null'       => true,
                    'after'      => 'total',
                ];
            }

            if (!in_array('midtrans_snap_token', $pesananFields, true)) {
                $newCols['midtrans_snap_token'] = [
                    'type'       => 'VARCHAR',
                    'constraint' => '255',
                    'null'       => true,
                    'after'      => 'midtrans_order_id',
                ];
            }

            if (!empty($newCols)) {
                $this->forge->addColumn('pesanan', $newCols);
            }
        }

        // 2. Buat tabel transaksi_pembayaran
        if (!$this->db->tableExists('transaksi_pembayaran')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 11,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'pesanan_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                ],
                'midtrans_order_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                    'null'       => true,
                ],
                'midtrans_transaction_id' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '100',
                    'null'       => true,
                ],
                'payment_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                    'null'       => true,
                ],
                'gross_amount' => [
                    'type'       => 'DECIMAL',
                    'constraint' => '12,2',
                    'default'    => 0.00,
                ],
                'transaction_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => '50',
                ],
                'settlement_time' => [
                    'type' => 'DATETIME',
                    'null' => true,
                ],
                'raw_response' => [
                    'type' => 'TEXT',
                    'null' => true,
                ],
                'created_at' => [
                    'type'    => 'DATETIME',
                    'null'    => true,
                ],
            ]);

            $this->forge->addKey('id', true);
            $this->forge->addKey('pesanan_id');
            $this->forge->addKey('midtrans_order_id');
            $this->forge->createTable('transaksi_pembayaran', true);
        }
    }

    public function down()
    {
        if ($this->db->tableExists('transaksi_pembayaran')) {
            $this->forge->dropTable('transaksi_pembayaran', true);
        }

        if ($this->db->tableExists('pesanan')) {
            $pesananFields = $this->db->getFieldNames('pesanan');
            $colsToDrop = [];
            if (in_array('midtrans_snap_token', $pesananFields, true)) {
                $colsToDrop[] = 'midtrans_snap_token';
            }
            if (in_array('midtrans_order_id', $pesananFields, true)) {
                $colsToDrop[] = 'midtrans_order_id';
            }
            if (!empty($colsToDrop)) {
                $this->forge->dropColumn('pesanan', $colsToDrop);
            }
        }
    }
}
