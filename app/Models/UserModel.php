<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;

    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $allowedFields = [
        'name',
        'email',
        'password',
        'role',
        'status',
        'totp_secret',
        'password_changed_at',
        'totp_enabled',
        'created_at',
        'updated_at'
    ];
}