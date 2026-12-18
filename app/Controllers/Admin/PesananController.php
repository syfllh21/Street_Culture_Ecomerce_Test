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

    /** Alasan penolakan terakhir dari applyStatusUpdate (mis. status berubah saat form dibuka). */
    private ?string $statusConflict = null;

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

                $flagLabel = $this->paymentFlagLabel($row['payment_flag'] ?? null);
                if ($flagLabel !== null) {
                    $statusBadge .= '<br><span class="badge bg-danger mt-1" title="Perlu ditinjau admin"><i class="bi bi-exclamation-triangle"></i> ' . esc($flagLabel) . '</span>';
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
     * Label penanda pembayaran yang perlu ditinjau admin (payment_flag).
     */
    private function paymentFlagLabel(?string $flag): ?string
    {
        return match ($flag) {
            PesananModel::FLAG_PAID_AFTER_CANCEL => 'Dana masuk, pesanan batal - refund',
            PesananModel::FLAG_REFUND            => 'Refund dari gateway',
            PesananModel::FLAG_CHARGEBACK        => 'Chargeback',
            PesananModel::FLAG_CHALLENGE         => 'Fraud challenge',
            PesananModel::FLAG_VOIDED_AFTER_PAID => 'Dibatalkan gateway setelah lunas',
            default                              => null,
        };
    }

    /**
     * Peta transisi status yang diizinkan (dipakai saat validasi dan sekali lagi setelah baris dikunci).
     */
    private function transitionAllowed(string $old, string $new): bool
    {
        $map = [
            'pending'    => ['pending', 'lunas', 'dibatalkan'],
            'lunas'      => ['lunas', 'proses', 'dikirim', 'selesai'],
            'proses'     => ['proses', 'dikirim', 'selesai'],
            'dikirim'    => ['dikirim', 'selesai'],
            'selesai'    => ['selesai'],
            'dibatalkan' => ['dibatalkan'],
        ];

        return in_array($new, $map[$old] ?? [], true);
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
            if (strlen($nomorResi) < 6 || strlen($nomorResi) > 50 || !preg_match('/^[A-Za-z0-9\-]+$/', $nomorResi)) {
                return ['ok' => false, 'code' => 400, 'msg' => 'Nomor resi harus 6-50 karakter huruf, angka, atau tanda hubung.'];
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

        if (!$this->transitionAllowed($oldStatus, $newStatus)) {
            return [
                'ok'   => false,
                'code' => 400,
                'msg'  => 'Perubahan status dari ' . strtoupper($oldStatus) . ' ke ' . strtoupper($newStatus) . ' tidak diizinkan. Ikuti urutan: Pending > Lunas > Proses > Dikirim > Selesai.',
            ];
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
        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');

        $db->transBegin();
        try {
            $locked = $db->query(
                'SELECT id, status, stock_restored, midtrans_order_id FROM pesanan WHERE id = ? FOR UPDATE',
                [$id]
            )->getRowArray();

            if (!$locked) {
                $db->transRollback();
                return false;
            }

            // Validasi ulang setelah baris dikunci: webhook / admin lain mungkin mengubah status sejak detail dibuka
            $lockedStatus = strtolower((string) ($locked['status'] ?? 'pending'));
            if (!$this->transitionAllowed($lockedStatus, $newStatus)) {
                $db->transRollback();
                $this->statusConflict = 'Status pesanan sudah berubah menjadi ' . strtoupper($lockedStatus) . ' sejak halaman dibuka. Muat ulang lalu coba lagi.';
                return false;
            }

            $cancelledNow = false;
            if ($newStatus === 'dibatalkan') {
                $cancelledNow = $this->model->cancelAndRestock($id, $effectiveResi);
                if (!$cancelledNow) {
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

            // Setelah commit: tutup tagihan di Midtrans supaya Snap token / VA lama tidak bisa dibayar lagi (F-02)
            if ($cancelledNow && !empty($locked['midtrans_order_id'])) {
                (new MidtransService())->cancel((string) $locked['midtrans_order_id']);
            }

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
                        'msg'    => [$this->statusConflict ?? 'Gagal memperbarui data pesanan di database.']
                    ])->setStatusCode($this->statusConflict ? 409 : 500);
                }

                return $this->response->setJSON([
                    'status' => 'ok',
                    'msg'    => 'Pesanan ORD' . str_pad((string) $id, 3, '0', STR_PAD_LEFT) . ' berhasil diperbarui ke status ' . strtoupper($check['new_status']) . '.'
                ]);
            }

            // Pesanan hanya dibuat lewat checkout pelanggan; input manual ditutup karena menembus omzet tanpa item/pembayaran (F-16)
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => ['Pesanan baru hanya dapat dibuat melalui checkout pelanggan.']
            ])->setStatusCode(400);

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
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => $this->statusConflict ?? 'Gagal memperbarui status pesanan.'
                ])->setStatusCode($this->statusConflict ? 409 : 500);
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
            'payment_flag'        => $this->paymentFlagLabel($data['payment_flag'] ?? null),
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

            if ($apiOrderId !== '' && $apiOrderId !== $orderId) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Order ID dari Midtrans tidak cocok dengan pesanan.'
                ])->setStatusCode(502);
            }

            if (abs($grossAmount - (float) $pesanan['total']) > 0.01) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Nominal pembayaran di Midtrans tidak cocok dengan total pesanan.'
                ])->setStatusCode(400);
            }

            // Log sekali per (order_id, status) dengan settlement_time dari Midtrans, bukan waktu klik sinkronisasi
            (new TransaksiPembayaranModel())->logGatewayStatus((int) $id, $orderId, $rawStatus);

            // Aturan yang sama dengan webhook: pesanan batal tidak dihidupkan lagi oleh pembayaran terlambat
            $oldStatus = strtolower((string) ($pesanan['status'] ?? 'pending'));
            $result    = $this->model->applyGatewayStatus((int) $id, $transactionStatus, $fraudStatus);

            if ($result['outcome'] === 'not_found') {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan'])->setStatusCode(404);
            }
            if ($result['outcome'] === 'error') {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal memperbarui status pesanan di database.'])->setStatusCode(500);
            }

            $newStatus = (string) ($result['status'] ?? $oldStatus);

            audit_log('pesanan.sync_payment', 'pesanan', (int) $id, [
                'status' => $oldStatus,
            ], [
                'status'             => $newStatus,
                'transaction_status' => $transactionStatus,
                'payment_flag'       => $result['flag'],
            ]);

            $msg = "Sinkronisasi berhasil! Status Midtrans: " . strtoupper($transactionStatus) . ". Status pesanan kini: " . strtoupper($newStatus) . ".";
            if ($result['outcome'] === 'needs_review') {
                $msg .= ' PERHATIAN: ' . ($this->paymentFlagLabel($result['flag']) ?? 'pembayaran perlu ditinjau') . '. Tangani lewat dashboard Midtrans.';
            }

            return $this->response->setJSON([
                'status'             => 'ok',
                'msg'                => $msg,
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
        $id = (int) ($this->request->getPost('id') ?? $idParam);
        if ($id <= 0) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'ID pesanan tidak disertakan.'])->setStatusCode(400);
        }

        $order = $this->model->find($id);
        if (!$order) {
            return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan atau sudah dihapus.'])->setStatusCode(404);
        }

        // F-15: pesanan yang sudah dibayar adalah catatan keuangan; hanya pending/dibatalkan tanpa dana masuk yang boleh dihapus
        $status = strtolower((string) ($order['status'] ?? 'pending'));
        if (!in_array($status, ['pending', 'dibatalkan'], true)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Pesanan yang sudah dibayar tidak boleh dihapus karena merupakan catatan keuangan.'
            ])->setStatusCode(400);
        }
        if (!empty($order['payment_flag'])) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Pesanan ini punya pembayaran yang perlu ditinjau (refund/chargeback). Selesaikan dulu sebelum menghapus.'
            ])->setStatusCode(400);
        }

        $db = \Config\Database::connect();
        try {
            $db->transStart();

            // Pesanan pending yang dihapus harus mengembalikan stok yang ditahannya
            $cancelledNow = $this->model->cancelAndRestock($id);

            if ($db->tableExists('ulasan')) {
                $db->table('ulasan')->where('pesanan_id', $id)->delete();
            }
            if ($db->tableExists('pesanan_detail')) {
                $db->table('pesanan_detail')->where('pesanan_id', $id)->delete();
            }
            if ($db->tableExists('transaksi_pembayaran')) {
                $db->table('transaksi_pembayaran')->where('pesanan_id', $id)->delete();
            }

            $this->model->delete($id);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Gagal menghapus pesanan dari database.'])->setStatusCode(500);
            }

            if ($cancelledNow && !empty($order['midtrans_order_id'])) {
                (new MidtransService())->cancel((string) $order['midtrans_order_id']);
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
