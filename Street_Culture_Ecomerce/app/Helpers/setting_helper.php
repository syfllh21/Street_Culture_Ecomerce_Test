<?php

use App\Models\SettingModel;

function get_bg()
{
    $model = new SettingModel();
    $data = $model->where('parameter', 'site_background')->first();
    return $data['nilai'] ?? 'default_bg.jpg';
}