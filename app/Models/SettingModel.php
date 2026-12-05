<?php

namespace App\Models;

use CodeIgniter\Model;

class SettingModel extends Model
{
    protected $table = 'settings';
    protected $primaryKey = 'id';
    protected $allowedFields = ['parameter', 'nilai'];

    public function getSetting(string $key, $default = null)
    {
        $row = $this->where('parameter', $key)->first();
        return $row ? $row['nilai'] : $default;
    }

    public function setSetting(string $key, $value)
    {
        $row = $this->where('parameter', $key)->first();
        if ($row) {
            return $this->update($row['id'], ['nilai' => $value]);
        }
        return $this->insert(['parameter' => $key, 'nilai' => $value]);
    }
}
