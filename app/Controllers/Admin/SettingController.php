<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController;
use App\Models\SettingModel;

class SettingController extends BaseController
{
    protected $setting;

    public function __construct()
    {
        $this->setting = new SettingModel();
    }

    public function index()
    {
        helper('setting');
        $bg = $this->setting->where('parameter', 'site_background')->first();
        return view('admin/settings/index', [
            'title'         => 'Pengaturan Website',
            'background'    => $bg['nilai'] ?? 'default_bg.jpg',
            'qrisImageUrl'  => get_qris_image_url(),
            'hasCustomQris' => get_qris_image_filename() !== '',
        ]);
    }

    public function updateQris()
    {
        $rules = [
            'qris_image' => [
                'rules'  => 'uploaded[qris_image]|is_image[qris_image]|mime_in[qris_image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[qris_image,jpg,jpeg,png,webp]|max_size[qris_image,4096]',
                'errors' => [
                    'uploaded' => 'File gambar QRIS DANA wajib dipilih.',
                    'is_image' => 'File QRIS DANA harus berupa gambar yang valid.',
                    'mime_in'  => 'Format gambar QRIS DANA harus JPG, JPEG, PNG, atau WEBP.',
                    'ext_in'   => 'Ekstensi gambar QRIS DANA harus jpg, jpeg, png, atau webp.',
                    'max_size' => 'Ukuran gambar QRIS DANA maksimal 4MB.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return redirect()->to(base_url('admin/settings'))->with('error_qris', reset($errors));
        }

        $file = $this->request->getFile('qris_image');
        if (is_valid_uploaded_file($file)) {
            $uploadDir = FCPATH . 'uploads/qris/';

            try {
                $newName = secure_store_image($file, $uploadDir);
            } catch (\RuntimeException $e) {
                log_message('warning', 'Upload gambar QRIS DANA ditolak: ' . $e->getMessage());
                return redirect()->to(base_url('admin/settings'))
                    ->with('error_qris', 'Gambar QRIS DANA tidak valid atau gagal diproses. Pastikan format JPG/PNG/WEBP yang benar.');
            }

            $oldData  = $this->setting->where('parameter', 'qris_dana_image')->first();
            $oldNilai = (string) ($oldData['nilai'] ?? '');

            if ($oldData) {
                $this->setting->where('parameter', 'qris_dana_image')
                    ->set(['nilai' => $newName])
                    ->update();
            } else {
                $this->setting->insert([
                    'parameter' => 'qris_dana_image',
                    'nilai'     => $newName,
                ]);
            }

            if ($oldNilai !== '' && basename($oldNilai) !== basename($newName)) {
                safe_delete_upload($uploadDir, $oldNilai);
            }

            audit_log('setting.qris_ubah', 'settings', 'qris_dana_image', ['nilai' => $oldNilai], ['nilai' => $newName]);

            return redirect()->to(base_url('admin/settings'))
                ->with('success_qris', 'Gambar QRIS DANA toko berhasil diperbarui!');
        }

        return redirect()->to(base_url('admin/settings'))->with('error_qris', 'Gagal mengunggah gambar QRIS DANA.');
    }

    public function updateBackground()
    {
        $rules = [
            'bg_image' => [
                'rules'  => 'uploaded[bg_image]|is_image[bg_image]|mime_in[bg_image,image/jpg,image/jpeg,image/png,image/webp]|ext_in[bg_image,jpg,jpeg,png,webp]|max_size[bg_image,4096]',
                'errors' => [
                    'uploaded' => 'File background wajib dipilih.',
                    'is_image' => 'File background harus berupa gambar.',
                    'mime_in'  => 'Format background harus JPG, JPEG, PNG, atau WEBP.',
                    'ext_in'   => 'Ekstensi file background harus jpg, jpeg, png, atau webp.',
                    'max_size' => 'Ukuran background maksimal 4MB.',
                ],
            ],
        ];

        if (!$this->validate($rules)) {
            $errors = $this->validator->getErrors();
            return redirect()->back()->with('error', reset($errors));
        }

        $file = $this->request->getFile('bg_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            $uploadDir = FCPATH . 'uploads/bg/';

            try {
                $newName = secure_store_image($file, $uploadDir);
            } catch (\RuntimeException $e) {
                log_message('warning', 'Upload background ditolak: ' . $e->getMessage());
                return redirect()->back()->with('error', 'Gambar background tidak valid atau gagal diproses. Pastikan format JPG/PNG/WEBP yang benar.');
            }

            // Ambil data lama untuk dihapus filenya (setelah berkas baru berhasil disimpan)
            $oldData = $this->setting->where('parameter', 'site_background')->first();
            $oldNilai = (string) ($oldData['nilai'] ?? '');
            if ($oldNilai !== '' && $oldNilai !== 'default_bg.jpg') {
                safe_delete_upload($uploadDir, $oldNilai);
            }

            if ($oldData) {
                $this->setting->where('parameter', 'site_background')
                    ->set(['nilai' => $newName])
                    ->update();
            } else {
                $this->setting->insert([
                    'parameter' => 'site_background',
                    'nilai'     => $newName,
                ]);
            }

            audit_log('setting.background_ubah', 'settings', 'site_background', ['nilai' => $oldNilai], ['nilai' => $newName]);

            return redirect()->back()->with('success', 'Background website berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
    }
}