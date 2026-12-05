<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPerformanceIndexes extends Migration
{
    public function up()
    {
        // 1. Index pada tabel produk (nama_produk) untuk optimasi pencarian katalog
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_produk_nama ON produk (nama_produk)");

        // 2. Index pada tabel pesanan (user_id, status, tanggal) untuk optimasi query dashboard & riwayat
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_pesanan_user ON pesanan (user_id)");
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_pesanan_status ON pesanan (status)");
        $this->db->query("CREATE INDEX IF NOT EXISTS idx_pesanan_tanggal ON pesanan (tanggal)");
    }

    public function down()
    {
        $this->db->query("DROP INDEX IF EXISTS idx_produk_nama ON produk");
        $this->db->query("DROP INDEX IF EXISTS idx_pesanan_user ON pesanan");
        $this->db->query("DROP INDEX IF EXISTS idx_pesanan_status ON pesanan");
        $this->db->query("DROP INDEX IF EXISTS idx_pesanan_tanggal ON pesanan");
    }
}

