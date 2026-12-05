<?php

namespace App\Models;

use CodeIgniter\Model;

class BundleModel extends Model
{
    protected $table = 'produk_bundle';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'main_product_id',
        'bundle_product_id',
        'bundle_image', // Sesuai screenshot database
        'keterangan_bundle'
    ];
    protected $useTimestamps = true;
}