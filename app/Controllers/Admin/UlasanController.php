<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UlasanModel;
use App\Models\ProdukModel;
use App\Models\UserModel;

class UlasanController extends BaseController
{
    protected $ulasanModel;
    protected $produkModel;
    protected $userModel;

    public function __construct()
    {
        $this->ulasanModel = new UlasanModel();
        $this->produkModel = new ProdukModel();
        $this->userModel   = new UserModel();
    }

    public function index()
    {
        return view('admin/ulasan/index', [
            'title' => 'Ulasan & Testimoni'
        ]);
    }

    public function getData()
    {
        try {
            $ulasan = $this->ulasanModel
                ->select('ulasan.*, produk.nama_produk, produk.gambar as produk_gambar, users.name as user_name, users.email as user_email')
                ->join('produk', 'produk.id = ulasan.produk_id', 'left')
                ->join('users', 'users.id = ulasan.user_id', 'left')
                ->orderBy('ulasan.created_at', 'DESC')
                ->findAll();

            $data = [];
            $no = 1;

            foreach ($ulasan as $u) {
                // Render rating bintang
                $stars = '';
                for ($s = 1; $s <= 5; $s++) {
                    if ($s <= (int)$u['rating']) {
                        $stars .= '<i class="bi bi-star-fill text-warning"></i>';
                    } else {
                        $stars .= '<i class="bi bi-star text-muted"></i>';
                    }
                }
                $ratingInt = (int) $u['rating'];
                $produkIdInt = (int) $u['produk_id'];
                $ulasanIdInt = (int) $u['id'];
                $userIdInt = (int) $u['user_id'];
                $stars .= ' <span class="fw-bold font-monospace ms-1">(' . $ratingInt . '/5)</span>';

                $img = !empty($u['produk_gambar']) ? base_url('uploads/produk/' . basename((string) $u['produk_gambar'])) : base_url('assets/img/brand-link1.png');
                $produkHtml = '
                    <div class="d-flex align-items-center gap-2">
                        <img src="' . esc($img) . '" style="width:36px; height:36px; object-fit:cover;" class="border" onerror="this.src=\'' . esc(base_url('assets/img/brand-link1.png')) . '\'">
                        <div>
                            <span class="fw-bold text-dark d-block small">' . esc($u['nama_produk'] ?: 'Produk #' . $produkIdInt) . '</span>
                            <span class="text-secondary font-monospace" style="font-size:10px;">ID: ' . $produkIdInt . '</span>
                        </div>
                    </div>
                ';

                $pelangganHtml = '
                    <div>
                        <span class="fw-bold text-dark d-block small">' . esc($u['user_name'] ?: 'User #' . $userIdInt) . '</span>
                        <span class="text-secondary small font-monospace">' . esc($u['user_email'] ?: '-') . '</span>
                    </div>
                ';

                $data[] = [
                    'no'        => $no++,
                    'produk'    => $produkHtml,
                    'pelanggan' => $pelangganHtml,
                    'rating'    => $stars,
                    'komentar'  => '<div class="small text-secondary" style="max-width:320px; line-height:1.4;">"' . esc($u['komentar']) . '"</div>',
                    'tanggal'   => '<span class="small font-monospace text-secondary">' . date('d/m/Y H:i', strtotime($u['created_at'])) . '</span>',
                    'aksi'      => '
                        <button type="button" class="btn btn-outline-danger btn-sm btnHapusUlasan py-1 px-2" data-id="' . $ulasanIdInt . '" title="Hapus Ulasan (Spam/Pelecehan)">
                            <i class="bi bi-trash"></i> Hapus
                        </button>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => safe_error_message($e)])->setStatusCode(500);
        }
    }

    public function delete($idParam = null)
    {
        $id = $this->request->getPost('id') ?? $idParam;
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'ID ulasan tidak ditemukan.'])->setStatusCode(400);
        }

        try {
            $ulasanLama = $this->ulasanModel->find($id);
            $this->ulasanModel->delete($id);
            audit_log('ulasan.hapus', 'ulasan', $id, $ulasanLama ? [
                'produk_id' => $ulasanLama['produk_id'] ?? null,
                'user_id'   => $ulasanLama['user_id'] ?? null,
                'rating'    => $ulasanLama['rating'] ?? null,
            ] : null, null);
            return $this->response->setJSON(['status' => 'success', 'msg' => 'Ulasan berhasil dihapus.']);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => safe_error_message($e)])->setStatusCode(500);
        }
    }
}

