<?php

namespace App\Models;

use CodeIgniter\Model;

class ProdukModel extends Model
{
    protected $table = 'produk';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'nama_produk',
        'harga',
        'stok',
        'id_kategori',
        'gambar',
        'deskripsi',
        'sizes',
    ];

    protected $useTimestamps = false;
    // karena DB sudah auto timestamp

    // ================= JOIN PRODUK + KATEGORI =================
    public function getProdukKategori()
    {
        return $this->db->table('produk')
            ->join('kategori', 'kategori.id = produk.id_kategori')
            ->select('produk.*, kategori.nama_kategori')
            ->get()
            ->getResultArray();
    }
}