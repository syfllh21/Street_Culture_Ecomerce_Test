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
            $produkByDiskon = $this->diskonModel->getProdukByDiskonIds(array_map('intval', array_column($diskonList, 'id')));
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
                $produkItems = $produkByDiskon[(int) $d['id']] ?? [];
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
            return $this->response->setJSON(['status' => 500, 'msg' => safe_error_message($e)])->setStatusCode(500);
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
                'rules'  => 'required|is_natural_no_zero|less_than_equal_to[100000000]',
                'errors' => [
                    'required'           => 'Nilai diskon wajib diisi.',
                    'is_natural_no_zero' => 'Nilai diskon harus berupa bilangan bulat lebih besar dari 0.',
                    'less_than_equal_to' => 'Nilai diskon terlalu besar.'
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
            return json_validation_error($this->validator->getErrors());
        }

        $tipe = $this->request->getPost('tipe_diskon');
        $nilai = (int) $this->request->getPost('nilai_diskon');
        $tglMulai = $this->request->getPost('tanggal_mulai');
        $tglSelesai = $this->request->getPost('tanggal_selesai');
        $produkIds = $this->request->getPost('produk_ids');

        // Validasi kustom rentang tanggal
        if ($tglSelesai < $tglMulai) {
            return json_validation_error(['tanggal_selesai' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.']);
        }

        // Validasi kustom persentase
        if ($tipe === 'persen' && $nilai > 100) {
            return json_validation_error(['nilai_diskon' => 'Diskon persentase tidak boleh lebih dari 100%.']);
        }

        // Validasi pemilihan produk target: hanya ID produk yang benar-benar ada
        if (empty($produkIds) || !is_array($produkIds)) {
            return json_validation_error(['produk_ids' => 'Pilih minimal satu produk untuk program promosi ini.']);
        }
        $produkIds  = array_values(array_unique(array_filter(array_map('intval', $produkIds), static fn (int $id) => $id > 0)));
        $produkRows = $produkIds === [] ? [] : $this->produkModel->select('id, harga')->whereIn('id', $produkIds)->findAll();
        if ($produkIds === [] || count($produkRows) !== count($produkIds)) {
            return json_validation_error(['produk_ids' => 'Salah satu produk yang dipilih tidak ditemukan.']);
        }

        // Diskon nominal tidak boleh sama dengan / melebihi harga produk termurah yang dipilih
        if ($tipe === 'nominal' && $nilai >= (int) min(array_column($produkRows, 'harga'))) {
            return json_validation_error(['nilai_diskon' => 'Diskon nominal harus lebih kecil dari harga produk termurah yang dipilih.']);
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
                    return $c['nama_produk'] . " (terdaftar di promo '" . $c['nama_promo'] . "' periode " . date('d/m/Y', strtotime($c['tanggal_mulai'])) . " s.d. " . date('d/m/Y', strtotime($c['tanggal_selesai'])) . ")";
                }, $conflicts));

                return json_error(409, "Gagal menyimpan promo: Produk ini sudah memiliki diskon aktif dalam periode tersebut. (" . implode(', ', $conflictDetails) . ")");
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

            audit_log($editId ? 'diskon.ubah' : 'diskon.tambah', 'diskon', $diskonId, null, $dataPayload + ['produk_ids' => array_values($produkIds)]);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Program promo diskon berhasil disimpan dan dihubungkan ke produk.'
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return json_error(500, 'Gagal menyimpan promo. Silakan coba lagi.', $e);
        }
    }

    public function toggle($id = null)
    {
        $id = $id ?: $this->request->getPost('id');
        $diskon = $this->diskonModel->find($id);

        if (!$diskon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Promo diskon tidak ditemukan.'])->setStatusCode(404);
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
                        return $c['nama_produk'] . " (terdaftar di promo '" . $c['nama_promo'] . "' periode " . date('d/m/Y', strtotime($c['tanggal_mulai'])) . " s.d. " . date('d/m/Y', strtotime($c['tanggal_selesai'])) . ")";
                    }, $conflicts));

                    return $this->response->setJSON([
                        'status'  => 'error',
                        'message' => "Gagal menyimpan promo: Produk ini sudah memiliki diskon aktif dalam periode tersebut. (" . implode(', ', $conflictDetails) . ")"
                    ])->setStatusCode(409);
                }
            }

            $this->diskonModel->update($id, ['is_active' => $newStatus]);
            $db->transCommit();

            $statusLabel = $newStatus === 1 ? 'diaktifkan' : 'dinonaktifkan';
            audit_log('diskon.toggle', 'diskon', $id, ['is_active' => (int) $diskon['is_active']], ['is_active' => $newStatus]);
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => "Program promo berhasil {$statusLabel}."
            ]);
        } catch (\Exception $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => safe_error_message($e)])->setStatusCode(500);
        }
    }

    public function delete($id = null)
    {
        $id = $id ?: $this->request->getPost('id');
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'ID promo tidak ditemukan.'])->setStatusCode(400);
        }

        $diskon = $this->diskonModel->find($id);
        if (!$diskon) {
            return $this->response->setJSON(['status' => 'error', 'message' => 'Promo diskon tidak ditemukan.'])->setStatusCode(404);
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
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menghapus program promo dari database.'])->setStatusCode(500);
            }

            audit_log('diskon.hapus', 'diskon', $id, ['nama_promo' => $diskon['nama_promo'] ?? null], null);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Program promo diskon berhasil dihapus.'
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'message' => safe_error_message($e)])->setStatusCode(500);
        }
    }
}
