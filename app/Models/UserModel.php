<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'totp_secret',
        'totp_enabled',
        'created_at',
        'updated_at'
    ];
}