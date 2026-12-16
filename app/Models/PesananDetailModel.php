<?php

namespace App\Models;

use CodeIgniter\Model;

class PesananDetailModel extends Model
{
    protected $table = 'pesanan_detail';
    protected $primaryKey = 'id';
    protected $allowedFields = ['pesanan_id', 'produk_id', 'produk_name', 'gambar', 'harga', 'qty', 'size', 'bundle_components'];
}