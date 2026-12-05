<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaturanUpsellingModel extends Model
{
    protected $table            = 'pengaturan_upselling';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'persentase_kenaikan',
        'upgrade_tipis',
        'upgrade_sedang',
        'upgrade_tebal',
        'upgrade_eksklusif',
        'updated_at',
    ];

    /**
     * Mengambil baris konfigurasi upselling aktif
     */
    public function getSettings(): array
    {
        $setting = $this->first();
        if (!$setting) {
            return [
                'persentase_kenaikan'  => 30,
                'persentase_upselling' => 30,
                'upgrade_tipis'        => 'Sedang',
                'upgrade_sedang'       => 'Tebal',
                'upgrade_tebal'        => 'Eksklusif',
                'upgrade_eksklusif'    => 'Eksklusif',
            ];
        }
        // Sediakan alias persentase_upselling agar kompatibel
        $setting['persentase_upselling'] = (float) ($setting['persentase_kenaikan'] ?? 30);
        return $setting;
    }

    /**
     * Menyimpan / memperbarui konfigurasi upselling
     */
    public function saveSettings(array $data): bool
    {
        $existing = $this->first();
        $persen   = max(0, (int) ($data['persentase_kenaikan'] ?? $data['persentase_upselling'] ?? 30));
        $payload  = [
            'persentase_kenaikan' => $persen,
            'upgrade_tipis'       => $data['upgrade_tipis'] ?? 'Sedang',
            'upgrade_sedang'      => $data['upgrade_sedang'] ?? 'Tebal',
            'upgrade_tebal'       => $data['upgrade_tebal'] ?? 'Eksklusif',
            'upgrade_eksklusif'   => $data['upgrade_eksklusif'] ?? 'Eksklusif',
            'updated_at'          => date('Y-m-d H:i:s'),
        ];

        // Sinkronkan juga ke tabel settings (parameter: persentase_upselling)
        try {
            $settingModel = new \App\Models\SettingModel();
            $settingModel->setSetting('persentase_upselling', (string) $persen);
            $settingModel->setSetting('persentase_kenaikan', (string) $persen);
        } catch (\Throwable $e) {
            // Abaikan jika tabel settings tidak ada
        }

        if ($existing) {
            return (bool) $this->update($existing['id'], $payload);
        }

        return (bool) $this->insert($payload);
    }
}

