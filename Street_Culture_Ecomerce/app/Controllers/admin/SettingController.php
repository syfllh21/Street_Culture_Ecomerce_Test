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
        $bg = $this->setting->where('parameter', 'site_background')->first();
        return view('admin/settings/index', [
            'title' => 'Pengaturan Website',
            'background' => $bg['nilai'] ?? 'default_bg.jpg'
        ]);
    }

    public function updateBackground()
    {
        $file = $this->request->getFile('bg_image');

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Ambil data lama untuk dihapus filenya
            $oldData = $this->setting->where('parameter', 'site_background')->first();
            if ($oldData['nilai'] != 'default_bg.jpg' && file_exists('uploads/bg/' . $oldData['nilai'])) {
                unlink('uploads/bg/' . $oldData['nilai']);
            }

            $newName = $file->getRandomName();
            $file->move('uploads/bg/', $newName);

            $this->setting->where('parameter', 'site_background')
                ->set(['nilai' => $newName])
                ->update();

            return redirect()->back()->with('success', 'Background website berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Gagal mengunggah gambar.');
    }
}