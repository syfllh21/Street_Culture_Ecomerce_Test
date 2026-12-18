<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PengaturanUpsellingModel;

class UpsellingController extends BaseController
{
    protected $upsellingModel;

    public function __construct()
    {
        $this->upsellingModel = new PengaturanUpsellingModel();
    }

    /**
     * Halaman Control Panel Algoritma Upselling Otomatis
     */
    public function index()
    {
        $settings = $this->upsellingModel->getSettings();

        return view('admin/upselling/index', [
            'title'    => 'Kelola Upselling',
            'settings' => $settings,
        ]);
    }

    /**
     * Simpan Perubahan Parameter Algoritma Upselling
     */
    public function save()
    {
        $rules = [
            'persentase_kenaikan' => [
                'rules'  => 'required|numeric|greater_than_equal_to[0]|less_than_equal_to[500]',
                'errors' => [
                    'required'              => 'Persentase kenaikan maksimal (%) wajib diisi.',
                    'numeric'               => 'Persentase harus berupa angka.',
                    'greater_than_equal_to' => 'Persentase minimal 0%.',
                    'less_than_equal_to'    => 'Persentase maksimal 500%.',
                ],
            ],
            'upgrade_tipis' => [
                'rules'  => 'required|in_list[Tipis,Sedang,Tebal,Eksklusif]',
                'errors' => [
                    'required' => 'Target bahan dari Tipis wajib dipilih.',
                    'in_list'  => 'Pilihan bahan tidak valid.',
                ],
            ],
            'upgrade_sedang' => [
                'rules'  => 'required|in_list[Tipis,Sedang,Tebal,Eksklusif]',
                'errors' => [
                    'required' => 'Target bahan dari Sedang wajib dipilih.',
                    'in_list'  => 'Pilihan bahan tidak valid.',
                ],
            ],
            'upgrade_tebal' => [
                'rules'  => 'required|in_list[Tipis,Sedang,Tebal,Eksklusif]',
                'errors' => [
                    'required' => 'Target bahan dari Tebal wajib dipilih.',
                    'in_list'  => 'Pilihan bahan tidak valid.',
                ],
            ],
            'upgrade_eksklusif' => [
                'rules'  => 'required|in_list[Tipis,Sedang,Tebal,Eksklusif]',
                'errors' => [
                    'required' => 'Target bahan dari Eksklusif wajib dipilih.',
                    'in_list'  => 'Pilihan bahan tidak valid.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'persentase_kenaikan' => (int) $this->request->getPost('persentase_kenaikan'),
            'upgrade_tipis'       => $this->request->getPost('upgrade_tipis'),
            'upgrade_sedang'      => $this->request->getPost('upgrade_sedang'),
            'upgrade_tebal'       => $this->request->getPost('upgrade_tebal'),
            'upgrade_eksklusif'   => $this->request->getPost('upgrade_eksklusif'),
        ];

        $sebelum = $this->upsellingModel->getSettings();
        $this->upsellingModel->saveSettings($payload);
        audit_log('upselling.simpan', 'pengaturan_upselling', 1, $sebelum, $payload);

        return redirect()->to(base_url('admin/upselling'))->with('success', 'Pengaturan parameter algoritma upselling berhasil disimpan.');
    }
}

