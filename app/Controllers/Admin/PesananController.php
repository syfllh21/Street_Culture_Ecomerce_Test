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

                $orderId = (int) $row['id'];
                $result[] = [
                    'no' => $no++,
                    'id_pemesanan' => 'ORD' . str_pad((string) $orderId, 3, '0', STR_PAD_LEFT),
                    'nama_pelanggan' => esc($row['nama_pelanggan'] ?? 'Pelanggan Umum'),
                    'tanggal' => date('d-m-Y', strtotime($row['tanggal'])),
                    'total_pembayaran' => 'Rp ' . number_format($row['total'], 0, ',', '.'),
                    'status' => $statusBadge,
                    'raw_status' => esc($statusRaw),
                    'nomor_resi' => esc($row['nomor_resi'] ?? ''),
                    'aksi' => '
                        <div class="btn-group">
                            <button class="btn btn-dark btn-sm btnDetail" data-id="' . $orderId . '" title="Detail & Update">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            <button class="btn btn-warning btn-sm btnQuickSync" data-id="' . $orderId . '" title="Sinkronisasi Gateway"><i class="bi bi-arrow-repeat"></i></button>
                            <button class="btn btn-outline-danger btn-sm btnDelete" data-id="' . $orderId . '" title="Hapus">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                    '
                ];
            }

            return $this->response->setJSON(['data' => $result]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['error' => safe_error_message($e)])->setStatusCode(500);
        }
    }

    /**
     * Validasi aturan transisi status & nomor resi yang konsisten untuk store() dan updateStatus()
     * (KEPUTUSAN-RESI-01 & AC-03).
     */
    private function validateOrderTransition(array $oldPesanan, string $requestedStatus, string $nomorResi): array
    {
        $validStatuses = ['pending', 'lunas', 'proses', 'dikirim', 'selesai', 'dibatalkan'];
        $oldStatus = strtolower((string) ($oldPesanan['status'] ?? 'pending'));
        $newStatus = $requestedStatus !== '' ? strtolower($requestedStatus) : $oldStatus;

        if (!in_array($newStatus, $validStatuses, true)) {
            return ['ok' => false, 'code' => 400, 'msg' => 'Status pesanan tidak valid.'];
        }

        // Validasi Nomor Resi jika diisi (minimal 6 karakter alfanumerik)
        if ($nomorResi !== '' && $nomorResi !== '-') {
            if (strlen($nomorResi) < 6) {
                return ['ok' => false, 'code' => 400, 'msg' => 'Nomor resi pengiriman minimal 6 karakter alfanumerik.'];
            }

            // AC-03: Jika admin menginput resi pada pesanan lunas/proses, otomatis berpindah menjadi 'dikirim'
            if (in_array($oldStatus, ['lunas', 'proses'], true) && $newStatus !== 'selesai') {
                $newStatus = 'dikirim';
            }
        }

        $effectiveResi = ($nomorResi !== '' && $nomorResi !== '-')
            ? $nomorResi
            : (string) ($oldPesanan['nomor_resi'] ?? '-');

        // Validasi Status 'dikirim' wajib menyertakan nomor resi
        if ($newStatus === 'dikirim' && ($effectiveResi === '' || $effectiveResi === '-')) {
            return ['ok' => false, 'code' => 400, 'msg' => 'Pesanan berstatus Dikirim wajib menyertakan nomor resi ekspedisi J&T.'];
        }

        // Tidak boleh mundur dari selesai
        if ($oldStatus === 'selesai' && $newStatus !== 'selesai') {
            return ['ok' => false, 'code' => 400, 'msg' => 'Pesanan yang sudah Selesai tidak dapat diubah kembali statusnya.'];
        }

        // Pesanan yang sudah dibatalkan (dan stoknya dikembalikan) tidak dapat dibuka kembali secara manual
        if ($oldStatus === 'dibatalkan' && $newStatus !== 'dibatalkan') {
            return ['ok' => false, 'code' => 400, 'msg' => 'Pesanan yang sudah dibatalkan tidak dapat diubah kembali statusnya.'];
        }

        // [KEPUTUSAN-RESI-01] Pembatalan ('dibatalkan') hanya boleh terjadi saat status masih 'pending'
        if ($newStatus === 'dibatalkan' && !in_array($oldStatus, ['pending', 'dibatalkan'], true)) {
            return ['ok' => false, 'code' => 400, 'msg' => 'Pesanan yang sudah lunas, diproses, dikirim, atau selesai tidak dapat dibatalkan.'];
        }

        return [
            'ok'             => true,
            'new_status'     => $newStatus,
            'effective_resi' => $effectiveResi !== '' ? $effectiveResi : '-',
        ];
    }

    /**
     * Terapkan pembaruan status pesanan secara transaksional, termasuk restock idempoten saat dibatalkan.
     */
    private function applyStatusUpdate(int $id, string $newStatus, string $effectiveResi): bool
    {
        $db = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->transBegin();
        try {
            $locked = $db->query(
                'SELECT id, status, stock_restored FROM pesanan WHERE id = ? FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$locked) {
                $db->transRollback();
                return false;
            }

            if ($newStatus === 'dibatalkan') {
                $db->query(
                    "UPDATE pesanan SET status = 'dibatalkan', nomor_resi = ?, stock_restored = 1, updated_at = ? WHERE id = ? AND stock_restored = 0 AND status NOT IN ('lunas','proses','dikirim','selesai','dibatalkan')",
                    [$effectiveResi, $now, $id]
                );

                if ($db->affectedRows() > 0) {
                    $this->model->restockByPesananId($id);
                } else {
                    // Tetap perbarui resi/timestamp bila pesanan memang sudah dibatalkan sebelumnya
                    $db->table('pesanan')->where('id', $id)->update([
                        'nomor_resi' => $effectiveResi,
                        'updated_at' => $now,
                    ]);
                }
            } else {
                $db->table('pesanan')->where('id', $id)->update([
                    'status'     => $newStatus,
                    'nomor_resi' => $effectiveResi,
                    'updated_at' => $now,
                ]);
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return false;
            }

            $db->transCommit();

            audit_log('pesanan.ubah_status', 'pesanan', $id, [
                'status' => $locked['status'] ?? null,
            ], [
                'status'     => $newStatus,
                'nomor_resi' => $effectiveResi,
            ]);

            return true;
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', "Gagal memperbarui status pesanan #{$id}: " . $e->getMessage());
            return false;
        }
    }

    // ================= STORE / UPDATE (KEPUTUSAN-RESI-01 & AC-03) =================
    public function store()
    {
        try {
            $id = (int) $this->request->getPost('id');
            $status = strtolower(trim((string) ($this->request->getPost('status') ?? '')));
            $nomorResi = trim((string) ($this->request->getPost('nomor_resi') ?? ''));

            // LOGIKA UPDATE (Jika ID ada — tidak pernah jatuh ke pembuatan pesanan baru)
            if ($id > 0) {
                $oldPesanan = $this->model->find($id);
                if (!$oldPesanan) {
                    return $this->response->setJSON(['status' => 'error', 'msg' => ['Data pesanan tidak ditemukan.']])->setStatusCode(404);
                }

                $check = $this->validateOrderTransition($oldPesanan, $status, $nomorResi);
                if (!$check['ok']) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg'    => [$check['msg']]
                    ])->setStatusCode($check['code']);
                }

                if (!$this->applyStatusUpdate($id, $check['new_status'], $check['effective_resi'])) {
                    return $this->response->setJSON([
                        'status' => 'error',
                        'msg'    => ['Gagal memperbarui data pesanan di database.']
                    ])->setStatusCode(500);
                }

                return $this->response->setJSON([
                    'status' => 'ok',
                    'msg'    => 'Pesanan ORD' . str_pad((string) $id, 3, '0', STR_PAD_LEFT) . ' berhasil diperbarui ke status ' . strtoupper($check['new_status']) . '.'
                ]);
            }

            // LOGIKA TAMBAH BARU (Jika ID kosong)
            $rules = [
                'tanggal' => 'required',
                'total'   => 'required|numeric',
                'status'  => 'required|in_list[pending,lunas,proses,dikirim,selesai,dibatalkan]'
            ];

            if (!$this->validate($rules)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => $this->validator->getErrors()
                ])->setStatusCode(422);
            }

            $this->model->save([
                'tanggal'        => $this->request->getPost('tanggal'),
                'total'          => $this->request->getPost('total'),
                'status'         => $status ?: 'pending',
                'stock_restored' => ($status === 'dibatalkan') ? 1 : 0,
                'nama_pelanggan' => 'Admin Input',
                'nomor_resi'     => $nomorResi ?: '-'
            ]);

            audit_log('pesanan.tambah_manual', 'pesanan', $this->model->getInsertID(), null, [
                'tanggal' => $this->request->getPost('tanggal'),
                'total'   => $this->request->getPost('total'),
                'status'  => $status ?: 'pending',
            ]);

            return $this->response->setJSON(['status' => 'ok', 'msg' => 'Pesanan baru berhasil disimpan']);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => [safe_error_message($e)]])->setStatusCode(500);
        }
    }

    // ================= QUICK UPDATE STATUS (ROUTE: admin/pesanan/updateStatus) =================
    public function updateStatus()
    {
        try {
            $id = (int) $this->request->getPost('id');
            $status = strtolower(trim((string) ($this->request->getPost('status') ?? '')));
            $resi = trim((string) ($this->request->getPost('nomor_resi') ?? ''));

            if ($id <= 0 || $status === '') {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Parameter tidak lengkap'])->setStatusCode(400);
            }

            $pesanan = $this->model->find($id);
            if (!$pesanan) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Pesanan tidak ditemukan'])->setStatusCode(404);
            }

            $check = $this->validateOrderTransition($pesanan, $status, $resi);
            if (!$check['ok']) {
                return $this->response->setJSON(['status' => 'error', 'msg' => $check['msg']])->setStatusCode($check['code']);
            }

            if (!$this->applyStatusUpdate($id, $check['new_status'], $check['effective_resi'])) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal memperbarui status pesanan.'])->setStatusCode(500);
            }

            return $this->response->setJSON([
                'status' => 'ok',
                'msg'    => 'Status pesanan #ORD' . str_pad((string) $id, 3, '0', STR_PAD_LEFT) . ' berhasil diubah menjadi ' . strtoupper($check['new_status'])
            ]);
        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => safe_error_message($e)])->setStatusCode(500);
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
                if (str_contains($e->getMessage(), "Transaction doesn't exist") || str_contains($e->getMessage(), '404')) {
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
                        'msg'    => safe_error_message($e)
                    ])->setStatusCode(502);
                }
            }

            $apiOrderId        = (string) ($rawStatus['order_id'] ?? '');
            $transactionStatus = strtolower((string) ($rawStatus['transaction_status'] ?? 'pending'));
            $fraudStatus       = strtolower((string) ($rawStatus['fraud_status'] ?? 'accept'));
            $grossAmount       = (float) ($rawStatus['gross_amount'] ?? 0);
            $paymentType       = (string) ($rawStatus['payment_type'] ?? 'midtrans');
            $transactionId     = (string) ($rawStatus['transaction_id'] ?? '');

            if ($apiOrderId !== '' && $apiOrderId !== $orderId) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Order ID dari Midtrans tidak cocok dengan pesanan.'
                ])->setStatusCode(502);
            }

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

            $db = \Config\Database::connect();
            $paidStatuses = ['lunas', 'proses', 'dikirim', 'selesai'];
            $newStatus = $pesanan['status'];

            $db->transBegin();
            try {
                $lockedPesanan = $db->query(
                    'SELECT id, status, total, stock_restored FROM pesanan WHERE id = ? FOR UPDATE',
                    [(int) $id]
                )->getRowArray();

                if (!$lockedPesanan) {
                    $db->transRollback();
                    return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan'])->setStatusCode(404);
                }

                $currentStatus = strtolower((string) ($lockedPesanan['status'] ?? 'pending'));
                $newStatus     = $currentStatus;
                $now           = date('Y-m-d H:i:s');

                if (in_array($currentStatus, $paidStatuses, true)) {
                    $newStatus = $currentStatus;
                } elseif ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                    if (abs($grossAmount - (float) $lockedPesanan['total']) > 0.01) {
                        $db->transRollback();
                        return $this->response->setJSON([
                            'status' => 'error',
                            'msg'    => 'Nominal pembayaran di Midtrans tidak cocok dengan total pesanan.'
                        ])->setStatusCode(400);
                    }
                    $newStatus = 'lunas';
                    $db->table('pesanan')->where('id', (int) $id)->update([
                        'status'     => 'lunas',
                        'updated_at' => $now
                    ]);
                } elseif ($transactionStatus === 'pending' && $currentStatus !== 'dibatalkan') {
                    $newStatus = 'pending';
                    $db->table('pesanan')->where('id', (int) $id)->update([
                        'status'     => 'pending',
                        'updated_at' => $now
                    ]);
                } elseif (in_array($transactionStatus, ['cancel', 'expire', 'deny'], true)) {
                    $newStatus = 'dibatalkan';
                    $db->query(
                        "UPDATE pesanan SET status = 'dibatalkan', stock_restored = 1, updated_at = ? WHERE id = ? AND stock_restored = 0 AND status NOT IN ('lunas','proses','dikirim','selesai','dibatalkan')",
                        [$now, (int) $id]
                    );
                    if ($db->affectedRows() > 0) {
                        $this->model->restockByPesananId((int) $id);
                    }
                }

                if ($db->transStatus() === false) {
                    $db->transRollback();
                    return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal memperbarui status pesanan di database.'])->setStatusCode(500);
                }

                $db->transCommit();

                audit_log('pesanan.sync_payment', 'pesanan', (int) $id, [
                    'status' => $currentStatus,
                ], [
                    'status'             => $newStatus,
                    'transaction_status' => $transactionStatus,
                ]);
            } catch (\Throwable $txErr) {
                $db->transRollback();
                throw $txErr;
            }

            return $this->response->setJSON([
                'status'             => 'ok',
                'msg'                => "Sinkronisasi berhasil! Status Midtrans: " . strtoupper($transactionStatus) . ". Status pesanan kini: " . strtoupper($newStatus) . ".",
                'new_status'         => $newStatus,
                'transaction_status' => $transactionStatus
            ]);

        } catch (\Exception $e) {
            return $this->response->setJSON(['status' => 'error', 'msg' => safe_error_message($e)])->setStatusCode(500);
        }
    }

    // ================= DELETE =================
    public function delete($idParam = null)
    {
        $id = $this->request->getPost('id') ?? $idParam;
        if (!$id) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'ID pesanan tidak disertakan.'])->setStatusCode(400);
        }

        $order = $this->model->find($id);
        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan atau sudah dihapus.'])->setStatusCode(404);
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
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal menghapus pesanan dari database.'])->setStatusCode(500);
            }

            audit_log('pesanan.hapus', 'pesanan', $id, [
                'status' => $order['status'] ?? null,
                'total'  => $order['total'] ?? null,
            ], null);

            return $this->response->setJSON(['status' => 'ok', 'msg' => 'Pesanan dan seluruh data terkait berhasil dihapus.']);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setJSON(['status' => 'error', 'msg' => safe_error_message($e)])->setStatusCode(500);
        }
    }
}