<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\DiskonModel;
use App\Models\ProdukModel;

class DiskonController extends BaseController
{
    protected $diskonModel;
    protected $produkModel;

    public function __construct()
    {
        $this->diskonModel = new DiskonModel();
        $this->produkModel = new ProdukModel();
    }

    public function index()
    {
        $produkList = $this->produkModel
            ->select('id, nama_produk, harga, stok')
            ->orderBy('nama_produk', 'ASC')
            ->findAll();

        return view('admin/diskon/index', [
            'title'      => 'Diskon Produk',
            'produkList' => $produkList
        ]);
    }

    public function getData()
    {
        try {
            $diskonList = $this->diskonModel->orderBy('id', 'DESC')->findAll();
            $today = date('Y-m-d');
            $data = [];
            $no = 1;

            foreach ($diskonList as $d) {
                // Formatting diskon label
                if ($d['tipe_diskon'] === 'persen') {
                    $nilaiBadge = '<span class="badge bg-dark text-white rounded-0 px-2 py-1 font-monospace" style="letter-spacing:1px;">POTONGAN ' . $d['nilai_diskon'] . '%</span>';
                } else {
                    $nilaiBadge = '<span class="badge bg-dark text-white rounded-0 px-2 py-1 font-monospace" style="letter-spacing:1px;">HEMAT Rp ' . number_format($d['nilai_diskon'], 0, ',', '.') . '</span>';
                }

                // Produk terhubung
                $produkItems = $this->diskonModel->getProdukByDiskonId((int) $d['id']);
                $produkHtml = '';
                if (!empty($produkItems)) {
                    foreach ($produkItems as $p) {
                        $produkHtml .= '<span class="badge bg-light text-dark border border-secondary rounded-0 me-1 mb-1">' . esc($p['nama_produk']) . '</span>';
                    }
                } else {
                    $produkHtml = '<span class="text-muted small">Tidak ada produk</span>';
                }

                // Periode
                $periode = date('d M Y', strtotime($d['tanggal_mulai'])) . ' &mdash; ' . date('d M Y', strtotime($d['tanggal_selesai']));

                // Status promo
                if ((int) $d['is_active'] === 0) {
                    $statusBadge = '<span class="badge bg-secondary rounded-0">Nonaktif</span>';
                } elseif ($today > $d['tanggal_selesai']) {
                    $statusBadge = '<span class="badge bg-danger rounded-0">Kadaluwarsa</span>';
                } elseif ($today < $d['tanggal_mulai']) {
                    $statusBadge = '<span class="badge bg-warning text-dark rounded-0">Mendatang</span>';
                } else {
                    $statusBadge = '<span class="badge bg-success rounded-0">Aktif</span>';
                }

                $toggleIcon = (int) $d['is_active'] === 1 ? 'bi-toggle-on text-success' : 'bi-toggle-off text-muted';
                $toggleTitle = (int) $d['is_active'] === 1 ? 'Nonaktifkan Promo' : 'Aktifkan Promo';

                $data[] = [
                    'no'               => $no++,
                    'nama_promo'       => '<span class="fw-bold text-dark">' . esc($d['nama_promo']) . '</span>',
                    'nilai_diskon'     => $nilaiBadge,
                    'produk_terhubung' => $produkHtml,
                    'periode'          => '<span class="small font-monospace">' . $periode . '</span>',
                    'status'           => $statusBadge,
                    'aksi'             => '
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-dark btnToggleDiskon" data-id="' . $d['id'] . '" title="' . $toggleTitle . '">
                                <i class="bi ' . $toggleIcon . ' fs-6"></i>
                            </button>
                            <button class="btn btn-outline-danger btnDeleteDiskon" data-id="' . $d['id'] . '" data-nama="' . esc($d['nama_promo']) . '" title="Hapus Promo">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $data]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 500, 'msg' => $e->getMessage()])->setStatusCode(500);
        }
    }

    public function store()
    {
        $rules = [
            'nama_promo' => [
                'rules'  => 'required|min_length[3]|max_length[100]',
                'errors' => [
                    'required'   => 'Nama promo wajib diisi.',
                    'min_length' => 'Nama promo minimal 3 karakter.',
                    'max_length' => 'Nama promo maksimal 100 karakter.'
                ]
            ],
            'tipe_diskon' => [
                'rules'  => 'required|in_list[persen,nominal]',
                'errors' => [
                    'required' => 'Pilih tipe diskon (persen atau nominal).',
                    'in_list'  => 'Tipe diskon harus persen atau nominal.'
                ]
            ],
            'nilai_diskon' => [
                'rules'  => 'required|numeric|greater_than[0]',
                'errors' => [
                    'required'     => 'Nilai diskon wajib diisi.',
                    'numeric'      => 'Nilai diskon harus berupa angka.',
                    'greater_than' => 'Nilai diskon harus lebih besar dari 0.'
                ]
            ],
            'tanggal_mulai' => [
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'   => 'Tanggal mulai promosi wajib diisi.',
                    'valid_date' => 'Format tanggal mulai tidak valid.'
                ]
            ],
            'tanggal_selesai' => [
                'rules'  => 'required|valid_date',
                'errors' => [
                    'required'   => 'Tanggal selesai promosi wajib diisi.',
                    'valid_date' => 'Format tanggal selesai tidak valid.'
                ]
            ],
        ];

        if (!$this->validate($rules)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => $this->validator->getErrors()
            ]);
        }

        $tipe = $this->request->getPost('tipe_diskon');
        $nilai = (int) $this->request->getPost('nilai_diskon');
        $tglMulai = $this->request->getPost('tanggal_mulai');
        $tglSelesai = $this->request->getPost('tanggal_selesai');
        $produkIds = $this->request->getPost('produk_ids');

        // Validasi kustom rentang tanggal
        if ($tglSelesai < $tglMulai) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => ['tanggal_selesai' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.']
            ]);
        }

        // Validasi kustom persentase
        if ($tipe === 'persen' && $nilai > 100) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => ['nilai_diskon' => 'Diskon persentase tidak boleh lebih dari 100%.']
            ]);
        }

        // Validasi pemilihan produk target
        if (empty($produkIds) || !is_array($produkIds)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => ['produk_ids' => 'Pilih minimal satu produk untuk program promosi ini.']
            ]);
        }

        $editId = $this->request->getPost('id') ? (int) $this->request->getPost('id') : null;
        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            // Validasi overlap: satu produk tidak boleh memiliki lebih dari 1 diskon aktif pada periode bertabrakan
            $conflicts = $this->diskonModel->checkOverlap($produkIds, $tglMulai, $tglSelesai, $editId);
            if (!empty($conflicts)) {
                $db->transRollback();
                $conflictDetails = array_unique(array_map(function ($c) {
                    return esc($c['nama_produk']) . " (terdaftar di promo '" . esc($c['nama_promo']) . "' periode " . date('d/m/Y', strtotime($c['tanggal_mulai'])) . " s.d. " . date('d/m/Y', strtotime($c['tanggal_selesai'])) . ")";
                }, $conflicts));

                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => "Gagal menyimpan promo: Produk ini sudah memiliki diskon aktif dalam periode tersebut. (" . implode(', ', $conflictDetails) . ")"
                ]);
            }

            $dataPayload = [
                'nama_promo'      => trim($this->request->getPost('nama_promo')),
                'tipe_diskon'     => $tipe,
                'nilai_diskon'    => $nilai,
                'tanggal_mulai'   => $tglMulai,
                'tanggal_selesai' => $tglSelesai,
                'is_active'       => 1
            ];

            if ($editId) {
                $this->diskonModel->update($editId, $dataPayload);
                $diskonId = $editId;
            } else {
                $diskonId = $this->diskonModel->insert($dataPayload);
            }

            $this->diskonModel->syncProduk($diskonId, $produkIds);

            $db->transCommit();

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Program promo diskon berhasil disimpan dan dihubungkan ke produk.'
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Gagal menyimpan promo: ' . $e->getMessage()
            ]);
        }
    }

    public function toggle($id = null)
    {
        $id = $id ?: $this->request->getPost('id');
        $diskon = $this->diskonModel->find($id);

        if (!$diskon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Promo diskon tidak ditemukan.'], 404);
        }

        $db = \Config\Database::connect();
        $db->transBegin();

        try {
            $newStatus = (int) $diskon['is_active'] === 1 ? 0 : 1;

            // Jika hendak mengaktifkan promo, periksa apakah produk terkait sudah memiliki promo aktif lain yang bertabrakan
            if ($newStatus === 1) {
                $linkedProducts = $this->diskonModel->getProdukByDiskonId((int) $id);
                $linkedProductIds = array_column($linkedProducts, 'id');

                $conflicts = $this->diskonModel->checkOverlap(
                    $linkedProductIds,
                    $diskon['tanggal_mulai'],
                    $diskon['tanggal_selesai'],
                    (int) $id
                );

                if (!empty($conflicts)) {
                    $db->transRollback();
                    $conflictDetails = array_unique(array_map(function ($c) {
                        return esc($c['nama_produk']) . " (terdaftar di promo '" . esc($c['nama_promo']) . "' periode " . date('d/m/Y', strtotime($c['tanggal_mulai'])) . " s.d. " . date('d/m/Y', strtotime($c['tanggal_selesai'])) . ")";
                    }, $conflicts));

                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "Gagal menyimpan promo: Produk ini sudah memiliki diskon aktif dalam periode tersebut. (" . implode(', ', $conflictDetails) . ")"
                    ]);
                }
            }

            $this->diskonModel->update($id, ['is_active' => $newStatus]);
            $db->transCommit();

            $statusLabel = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => "Program promo berhasil {$statusLabel}."
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal mengubah status promo: ' . $e->getMessage()], 500);
        }
    }

    public function delete($id = null)
    {
        $id = $id ?: $this->request->getPost('id');
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID promo tidak ditemukan.'], 400);
        }

        $diskon = $this->diskonModel->find($id);
        if (!$diskon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Promo diskon tidak ditemukan.'], 404);
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            // Hapus relasi ke diskon_produk
            if ($db->tableExists('diskon_produk')) {
                $db->table('diskon_produk')->where('diskon_id', $id)->delete();
            }

            $this->diskonModel->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus program promo dari database.'], 500);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Program promo diskon berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
        }
    }
}
