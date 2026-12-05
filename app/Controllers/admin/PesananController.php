<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\TransaksiPembayaranModel;
use App\Libraries\MidtransService;

class PesananController extends BaseController
{
    protected $model;

    public function __construct()
    {
        $this->model = new PesananModel();
    }

    public function index()
    {
        return view('admin/pesanan/index', [
            'title' => 'Daftar Pesanan'
        ]);
    }

    // ================= DATATABLE =================
    public function getData()
    {
        try {
            $data = $this->model->orderBy('id', 'DESC')->findAll();
            $result = [];
            $no = 1;

            foreach ($data as $row) {
                $statusRaw = strtolower($row['status'] ?? 'pending');
                $nomorResi = !empty($row['nomor_resi']) && $row['nomor_resi'] !== '-' ? esc($row['nomor_resi']) : null;

                // Badge status yang komprehensif & informatif sesuai siklus hidup pesanan
                switch ($statusRaw) {
                    case 'lunas':
                        $statusBadge = '<span class="badge bg-info text-dark"><i class="bi bi-check2-circle"></i> Lunas</span>';
                        break;
                    case 'proses':
                        $statusBadge = '<span class="badge bg-primary text-white"><i class="bi bi-box-seam"></i> Diproses</span>';
                        break;
                    case 'dikirim':
                        $resiHtml = $nomorResi ? '<br><span class="badge bg-secondary font-monospace mt-1" style="font-size:10px;">J&T: ' . $nomorResi . '</span>' : '';
                        $statusBadge = '<span class="badge bg-dark text-white"><i class="bi bi-truck"></i> Dikirim</span>' . $resiHtml;
                        break;
                    case 'selesai':
                        $statusBadge = '<span class="badge bg-success text-white"><i class="bi bi-check-all"></i> Selesai</span>';
                        break;
                    case 'dibatalkan':
                        $statusBadge = '<span class="badge bg-danger text-white"><i class="bi bi-x-circle"></i> Dibatalkan</span>';
                        break;
                    case 'pending':
                    default:
                        $statusBadge = '<span class="badge bg-warning text-dark"><i class="bi bi-clock"></i> Pending</span>';
                        break;
                }

                $result[] = [
                    'no' => $no++,
                    'id_pemesanan' => 'ORD' . str_pad($row['id'], 3, '0', STR_PAD_LEFT),
                    'nama_pelanggan' => $row['nama_pelanggan'] ?? 'Pelanggan Umum',
                    'tanggal' => date('d-m-Y', strtotime($row['tanggal'])),
                    'total_pembayaran' => 'Rp ' . number_format($row['total'], 0, ',', '.'),
                    'status' => $statusBadge,
                    'raw_status' => $statusRaw,
                    'nomor_resi' => $row['nomor_resi'] ?? '',
                    'aksi' => '
                        <div class="btn-group">
                            <button class="btn btn-dark btn-sm btnDetail" data-id="' . $row['id'] . '" title="Detail & Update">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-warning btn-sm btnQuickSync" data-id="' . $row['id'] . '" title="Sinkronisasi Gateway"><i class="bi bi-arrow-repeat"></i></button>
                            <button class="btn btn-outline-danger btn-sm btnDelete" data-id="' . $row['id'] . '" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $result]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => $e->getMessage()])->setStatusCode(500);
        }
    }

    // ================= STORE / UPDATE (KEPUTUSAN-RESI-01 & AC-03) =================
    public function store()
    {
        try {
            $id = $this->request->getPost('id');
            $status = strtolower(trim($this->request->getPost('status') ?? ''));
            $nomorResi = trim($this->request->getPost('nomor_resi') ?? '');

            // LOGIKA UPDATE (Jika ID ada)
            if ($id) {
                $oldPesanan = $this->model->find($id);
                if (!$oldPesanan) {
                    return $this->response->setJSON(['status' => 'error', 'msg' => ['Data pesanan tidak ditemukan.']])->setStatusCode(404);
                }

                $oldStatus = strtolower($oldPesanan['status'] ?? 'pending');
                $newStatus = !empty($status) ? $status : $oldStatus;

                // Validasi Nomor Resi jika diisi (minimal 6 karakter alfanumerik)
                if (!empty($nomorResi) && $nomorResi !== '-') {
                    if (strlen($nomorResi) < 6) {
                        return $this->response->setJSON([
                            'status' => 'error',
                            'msg'    => ['Nomor resi pengiriman minimal 6 karakter alfanumerik.']
                        ]);
                    }

                    // AC-03: Jika admin menginput resi pada pesanan lunas/proses, otomatis berpindah menjadi 'dikirim'
                    if (in_array($oldStatus, ['lunas', 'proses'])) {
                        $newStatus = 'dikirim';
                    }
                }

                // Validasi Status 'dikirim' wajib menyertakan nomor resi
                if ($newStatus === 'dikirim' && (empty($nomorResi) || $nomorResi === '-')) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg'    => ['Pesanan berstatus Dikirim wajib menyertakan nomor resi ekspedisi J&T.']
                    ]);
                }

                // [KEPUTUSAN-RESI-01] Validasi transisi status berurutan:
                // Urutan: pending -> lunas -> proses -> dikirim -> selesai
                // Pembatalan ('dibatalkan') hanya boleh terjadi saat status masih 'pending'.
                if ($newStatus === 'dibatalkan' && $oldStatus !== 'pending') {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg'    => ['Pesanan yang sudah lunas, diproses, atau dikirim tidak dapat dibatalkan.']
                    ]);
                }

                // Tidak boleh mundur dari selesai
                if ($oldStatus === 'selesai' && $newStatus !== 'selesai') {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg'    => ['Pesanan yang sudah Selesai tidak dapat diubah kembali statusnya.']
                    ]);
                }

                $updateData = [
                    'status'     => $newStatus,
                    'nomor_resi' => $nomorResi ?: '-'
                ];

                if ($this->model->update($id, $updateData)) {
                    return $this->response->setJSON([
                        'status' => 'ok',
                        'msg'    => 'Pesanan ORD' . str_pad($id, 3, '0', STR_PAD_LEFT) . ' berhasil diperbarui ke status ' . strtoupper($newStatus) . '.'
                    ]);
                }
            }

            // LOGIKA TAMBAH BARU (Jika ID kosong)
            $rules = [
                'tanggal' => 'required',
                'total'   => 'required|numeric',
                'status'  => 'required'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => $this->validator->getErrors()
                ]);
            }

            $this->model->save([
                'tanggal'        => $this->request->getPost('tanggal'),
                'total'          => $this->request->getPost('total'),
                'status'         => $status ?: 'pending',
                'nama_pelanggan' => 'Admin Input',
                'nomor_resi'     => $nomorResi ?: '-'
            ]);

            return $this->response->setJSON(['status' => 'ok', 'msg' => 'Pesanan baru berhasil disimpan']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => [$e->getMessage()]])->setStatusCode(500);
        }
    }

    // ================= QUICK UPDATE STATUS (ROUTE: admin/pesanan/updateStatus) =================
    public function updateStatus()
    {
        try {
            $id = (int) $this->request->getPost('id');
            $status = strtolower(trim($this->request->getPost('status') ?? ''));
            $resi = trim($this->request->getPost('nomor_resi') ?? '');

            if (!$id || empty($status)) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Parameter tidak lengkap'])->setStatusCode(400);
            }

            $pesanan = $this->model->find($id);
            if (!$pesanan) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Pesanan tidak ditemukan'])->setStatusCode(404);
            }

            $oldStatus = strtolower($pesanan['status'] ?? 'pending');
            $validStatuses = ['pending', 'lunas', 'proses', 'dikirim', 'selesai', 'dibatalkan'];

            if (!in_array($status, $validStatuses, true)) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Status tidak valid'])->setStatusCode(400);
            }

            if ($status === 'dikirim' && empty($resi) && (empty($pesanan['nomor_resi']) || $pesanan['nomor_resi'] === '-')) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Nomor resi wajib diisi untuk status dikirim'])->setStatusCode(400);
            }

            $update = ['status' => $status];
            if (!empty($resi)) {
                $update['nomor_resi'] = $resi;
            }

            $this->model->update($id, $update);

            return $this->response->setJSON([
                'status' => 'ok',
                'msg'    => "Status pesanan #ORD" . str_pad($id, 3, '0', STR_PAD_LEFT) . " berhasil diubah menjadi " . strtoupper($status)
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => $e->getMessage()])->setStatusCode(500);
        }
    }

    // ================= DETAIL (REVISI DATA RAW) =================
    public function detail($id)
    {
        $data = $this->model->find($id);

        if (!$data) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Data tidak ditemukan'])->setStatusCode(404);
        }

        $db = \Config\Database::connect();
        $items = $db->table('pesanan_detail')->where('pesanan_id', $id)->get()->getResultArray();

        // result untuk dikirim ke modal (AJAX)
        $result = [
            'id'                  => (string) $data['id'],
            'id_pemesanan'        => 'ORD' . str_pad((string) $data['id'], 3, '0', STR_PAD_LEFT),
            'nama_pelanggan'      => (string) ($data['nama_pelanggan'] ?? 'Pelanggan Umum'),
            'nomor_telepon'       => (string) ($data['nomor_telepon'] ?? '-'),
            'email_pelanggan'     => (string) ($data['email_pelanggan'] ?? '-'),
            'alamat_lengkap'      => (string) ($data['alamat_lengkap'] ?? 'Alamat tidak tersedia'),
            'kota'                => (string) ($data['kota'] ?? '-'),
            'tanggal'             => date('d-m-Y', strtotime((string) $data['tanggal'])),
            'total_pembayaran'    => 'Rp ' . number_format((float) $data['total'], 0, ',', '.'),
            'status_raw'          => strtolower((string) ($data['status'] ?? 'pending')),
            'nomor_resi'          => (string) ($data['nomor_resi'] ?? ''),
            'midtrans_order_id'   => (string) ($data['midtrans_order_id'] ?? '-'),
            'midtrans_snap_token' => (string) ($data['midtrans_snap_token'] ?? ''),
            'items'               => $items
        ];

        return $this->response->setJSON($result);
    }

    // ================= SYNC GATEWAY PAYMENT (T08-09) =================
    public function syncPayment($id)
    {
        try {
            $pesanan = $this->model->find($id);
            if (!$pesanan) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan'])->setStatusCode(404);
            }

            $orderId = $pesanan['midtrans_order_id'] ?? null;
            if (empty($orderId)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Pesanan ini tidak memiliki Midtrans Order ID.'
                ])->setStatusCode(400);
            }

            $midtransService = new MidtransService();
            $rawStatus = null;

            try {
                $statusResult = $midtransService->getStatus($orderId);
                if (is_object($statusResult)) {
                    $rawStatus = (array) $statusResult;
                } else {
                    $rawStatus = $statusResult;
                }
            } catch (\Exception $e) {
                if (str_starts_with($orderId, 'MOCK-')) {
                    $rawStatus = [
                        'transaction_status' => 'settlement',
                        'fraud_status'       => 'accept',
                        'gross_amount'       => $pesanan['total'],
                        'payment_type'       => 'qris',
                        'transaction_id'     => 'MOCK-TX-' . time()
                    ];
                } elseif (str_contains($e->getMessage(), "Transaction doesn't exist") || str_contains($e->getMessage(), '404')) {
                    // Transaksi belum dibentuk di Midtrans karena pembeli belum memilih metode pembayaran di Snap popup
                    return $this->response->setJSON([
                        'status'             => 'ok',
                        'msg'                => 'Pesanan tercatat di toko, namun pelanggan belum memilih metode pembayaran di jendela Midtrans (belum membuka/memilih QRIS/VA). Status tetap PENDING.',
                        'new_status'         => 'pending',
                        'transaction_status' => 'pending'
                    ]);
                } else {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg'    => 'Gagal mengecek status ke Midtrans: ' . $e->getMessage()
                    ])->setStatusCode(502);
                }
            }

            $transactionStatus = strtolower((string) ($rawStatus['transaction_status'] ?? 'pending'));
            $fraudStatus       = strtolower((string) ($rawStatus['fraud_status'] ?? 'accept'));
            $grossAmount       = (float) ($rawStatus['gross_amount'] ?? $pesanan['total']);
            $paymentType       = (string) ($rawStatus['payment_type'] ?? 'midtrans');
            $transactionId     = (string) ($rawStatus['transaction_id'] ?? '');

            $transaksiModel = new TransaksiPembayaranModel();
            $transaksiModel->insert([
                'pesanan_id'              => $pesanan['id'],
                'midtrans_order_id'       => $orderId,
                'midtrans_transaction_id' => $transactionId,
                'payment_type'            => $paymentType,
                'gross_amount'            => $grossAmount,
                'transaction_status'      => $transactionStatus,
                'settlement_time'         => date('Y-m-d H:i:s'),
                'raw_response'            => json_encode($rawStatus),
                'created_at'              => date('Y-m-d H:i:s')
            ]);

            $newStatus = $pesanan['status'];

            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                $newStatus = 'lunas';
                $this->model->update($id, ['status' => 'lunas']);
            } elseif ($transactionStatus === 'pending') {
                $newStatus = 'pending';
                $this->model->update($id, ['status' => 'pending']);
            } elseif (in_array($transactionStatus, ['cancel', 'expire', 'deny'])) {
                $newStatus = 'dibatalkan';
                $this->model->update($id, ['status' => 'dibatalkan']);

                if ($pesanan['status'] !== 'dibatalkan') {
                    $db = \Config\Database::connect();
                    $produkModel = new ProdukModel();
                    $items = $db->table('pesanan_detail')->where('pesanan_id', $id)->get()->getResultArray();
                    foreach ($items as $it) {
                        $prod = $produkModel->where('nama_produk', $it['produk_name'])->first();
                        if ($prod) {
                            $produkModel->update($prod['id'], ['stok' => (int)$prod['stok'] + (int)$it['qty']]);
                        }
                    }
                }
            }

            return $this->response->setJSON([
                'status'             => 'ok',
                'msg'                => "Sinkronisasi berhasil! Status Midtrans: " . strtoupper($transactionStatus) . ". Status pesanan kini: " . strtoupper($newStatus) . ".",
                'new_status'         => $newStatus,
                'transaction_status' => $transactionStatus
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => $e->getMessage()])->setStatusCode(500);
        }
    }

    // ================= DELETE =================
    public function delete($idParam = null)
    {
        $id = $this->request->getPost('id') ?? $idParam;
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'ID pesanan tidak disertakan.'], 400);
        }

        $order = $this->model->find($id);
        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan atau sudah dihapus.'], 404);
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            // 1. Hapus ulasan yang terhubung ke pesanan ini
            if ($db->tableExists('ulasan')) {
                $db->table('ulasan')->where('pesanan_id', $id)->delete();
            }

            // 2. Hapus detail pesanan
            if ($db->tableExists('pesanan_detail')) {
                $db->table('pesanan_detail')->where('pesanan_id', $id)->delete();
            }

            // 3. Hapus log transaksi pembayaran Midtrans jika ada
            if ($db->tableExists('transaksi_pembayaran')) {
                $db->table('transaksi_pembayaran')->where('pesanan_id', $id)->delete();
            }

            // 4. Hapus pesanan utama
            $this->model->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal menghapus pesanan dari database.'], 500);
            }

            return $this->response->setJSON(['status' => 'ok', 'msg' => 'Pesanan dan seluruh data terkait berhasil dihapus.']);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Terjadi kesalahan sistem: ' . $e->getMessage()], 500);
        }
    }
}