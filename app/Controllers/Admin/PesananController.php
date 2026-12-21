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
                $metodeRaw = PesananModel::normalizePaymentMethod($row['metode_pembayaran'] ?? null);
                $nomorResi = !empty($row['nomor_resi']) && $row['nomor_resi'] !== '-' ? esc($row['nomor_resi']) : null;

                // Badge metode pembayaran: QRIS DANA (amber lembut) vs Midtrans (biru/cyan lembut)
                if ($metodeRaw === PesananModel::METHOD_QRIS_DANA) {
                    $metodeBadge = '<span class="badge" style="background-color:#fef3c7;color:#92400e;border:1px solid #fcd34d;"><i class="bi bi-qr-code-scan me-1"></i>QRIS DANA</span>';
                } else {
                    $metodeBadge = '<span class="badge" style="background-color:#e0f2fe;color:#075985;border:1px solid #7dd3fc;"><i class="bi bi-credit-card-2-front me-1"></i>Midtrans</span>';
                }

                // Badge status yang komprehensif & informatif sesuai siklus hidup pesanan
                switch ($statusRaw) {
                    case 'menunggu_verifikasi':
                        $statusBadge = '<span class="badge" style="background-color:#fef3c7;color:#92400e;border:1px solid #f59e0b;"><i class="bi bi-hourglass-split"></i> Menunggu Verifikasi</span>';
                        break;
                    case 'ditolak':
                        $statusBadge = '<span class="badge bg-danger text-white"><i class="bi bi-exclamation-octagon"></i> Bukti Ditolak</span>';
                        break;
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

                if ($metodeRaw === PesananModel::METHOD_QRIS_DANA) {
                    $verifyBtnClass = ($statusRaw === 'menunggu_verifikasi') ? 'btn-warning text-dark' : 'btn-outline-dark';
                    $paymentActionBtn = '<button class="btn ' . $verifyBtnClass . ' btn-sm btnVerifikasiQris" data-id="' . $orderId . '" title="Lihat Bukti &amp; Verifikasi QRIS"><i class="bi bi-file-earmark-check"></i></button>';
                } else {
                    $paymentActionBtn = '<button class="btn btn-warning btn-sm btnQuickSync" data-id="' . $orderId . '" title="Sinkronisasi Status Midtrans"><i class="bi bi-arrow-repeat"></i></button>';
                }

                $result[] = [
                    'no' => $no++,
                    'id_pemesanan' => 'ORD' . str_pad((string) $orderId, 3, '0', STR_PAD_LEFT),
                    'nama_pelanggan' => esc($row['nama_pelanggan'] ?? 'Pelanggan Umum'),
                    'metode_pembayaran' => $metodeBadge,
                    'raw_metode' => esc($metodeRaw),
                    'tanggal' => date('d-m-Y', strtotime($row['tanggal'])),
                    'total_pembayaran' => 'Rp ' . number_format($row['total'], 0, ',', '.'),
                    'status' => $statusBadge,
                    'raw_status' => esc($statusRaw),
                    'nomor_resi' => esc($row['nomor_resi'] ?? ''),
                    'aksi' => '
                        <div class="btn-group">
                            <button class="btn btn-dark btn-sm btnDetail" data-id="' . $orderId . '" title="Detail &amp; Update">
                                <i class="bi bi-pencil-square"></i>
                            </button>
                            ' . $paymentActionBtn . '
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
            'pending'             => ['pending', 'lunas', 'dibatalkan'],
            'menunggu_verifikasi' => ['menunggu_verifikasi', 'lunas', 'ditolak', 'dibatalkan'],
            'ditolak'             => ['ditolak', 'dibatalkan'],
            'lunas'               => ['lunas', 'proses', 'dikirim', 'selesai'],
            'proses'              => ['proses', 'dikirim', 'selesai'],
            'dikirim'             => ['dikirim', 'selesai'],
            'selesai'             => ['selesai'],
            'dibatalkan'          => ['dibatalkan'],
        ];

        return in_array($new, $map[$old] ?? [], true);
    }

    /**
     * Validasi aturan transisi status & nomor resi yang konsisten untuk store() dan updateStatus()
     * (KEPUTUSAN-RESI-01 & AC-03).
     */
    private function validateOrderTransition(array $oldPesanan, string $requestedStatus, string $nomorResi): array
    {
        $validStatuses = ['pending', 'menunggu_verifikasi', 'ditolak', 'lunas', 'proses', 'dikirim', 'selesai', 'dibatalkan'];
        $oldStatus = strtolower((string) ($oldPesanan['status'] ?? 'pending'));
        $newStatus = $requestedStatus !== '' ? strtolower($requestedStatus) : $oldStatus;

        if (!in_array($newStatus, $validStatuses, true)) {
            return ['ok' => false, 'code' => 400, 'msg' => 'Status pesanan tidak valid.'];
        }

        // Guard pemenuhan: selama belum Lunas (pending / menunggu_verifikasi / ditolak), tidak boleh input resi J&T
        if ($nomorResi !== '' && $nomorResi !== '-' && !in_array($oldStatus, PesananModel::PAID_STATUSES, true)) {
            return [
                'ok'   => false,
                'code' => 400,
                'msg'  => 'Nomor resi J&T Express hanya dapat diinput setelah pembayaran berstatus Lunas.',
            ];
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

        // [KEPUTUSAN-RESI-01] Pembatalan ('dibatalkan') hanya boleh terjadi saat belum dibayar (pending/menunggu_verifikasi/ditolak)
        if ($newStatus === 'dibatalkan' && !in_array($oldStatus, ['pending', 'menunggu_verifikasi', 'ditolak', 'dibatalkan'], true)) {
            return ['ok' => false, 'code' => 400, 'msg' => 'Pesanan yang sudah lunas, diproses, dikirim, atau selesai tidak dapat dibatalkan.'];
        }

        if (!$this->transitionAllowed($oldStatus, $newStatus)) {
            return [
                'ok'   => false,
                'code' => 400,
                'msg'  => 'Perubahan status dari ' . strtoupper($oldStatus) . ' ke ' . strtoupper($newStatus) . ' tidak diizinkan. Pastikan pembayaran sudah Lunas sebelum mengubah ke Diproses, Dikirim, atau Selesai.',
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
                'SELECT id, status, stock_restored, midtrans_order_id, verified_at FROM pesanan WHERE id = ? FOR UPDATE',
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
                $updateData = [
                    'status'     => $newStatus,
                    'nomor_resi' => $effectiveResi,
                    'updated_at' => $now,
                ];
                if ($newStatus === 'lunas' && empty($locked['verified_at'])) {
                    $updateData['verified_at'] = $now;
                }
                $db->table('pesanan')->where('id', $id)->update($updateData);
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
        $metode = PesananModel::normalizePaymentMethod($data['metode_pembayaran'] ?? null);
        $buktiFile = basename(trim((string) ($data['bukti_pembayaran'] ?? '')));
        $hasBukti = $buktiFile !== '' && $this->resolveBuktiPath($buktiFile) !== null;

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
            'metode_pembayaran'   => $metode,
            'metode_label'        => PesananModel::paymentMethodLabel($metode),
            'status_raw'          => strtolower((string) ($data['status'] ?? 'pending')),
            'nomor_resi'          => (string) ($data['nomor_resi'] ?? ''),
            'midtrans_order_id'   => (string) ($data['midtrans_order_id'] ?? '-'),
            'payment_flag'        => $this->paymentFlagLabel($data['payment_flag'] ?? null),
            'bukti_pembayaran'    => $buktiFile,
            'has_bukti'           => $hasBukti,
            'bukti_url'           => $hasBukti ? base_url('admin/pesanan/bukti/' . (int) $data['id']) : '',
            'catatan_verifikasi'  => (string) ($data['catatan_verifikasi'] ?? ''),
            'verified_at'         => !empty($data['verified_at']) ? date('d-m-Y H:i', strtotime((string) $data['verified_at'])) : '',
            'items'               => $items
        ];

        return $this->response->setJSON($result);
    }

    // ================= LIHAT BUKTI PEMBAYARAN QRIS (AUTH:ADMIN) =================
    public function lihatBukti($id)
    {
        $pesanan = $this->model->find((int) $id);
        if (!$pesanan) {
            return $this->response->setStatusCode(404)->setBody('Pesanan tidak ditemukan.');
        }

        $fileName = basename(trim((string) ($pesanan['bukti_pembayaran'] ?? '')));
        $fullPath = $fileName !== '' ? $this->resolveBuktiPath($fileName) : null;
        if ($fullPath === null) {
            return $this->response->setStatusCode(404)->setBody('Bukti pembayaran tidak ditemukan.');
        }

        $info = @getimagesize($fullPath);
        $mime = is_array($info) && !empty($info['mime']) ? (string) $info['mime'] : 'application/octet-stream';

        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setHeader('Cache-Control', 'private, no-store, max-age=0')
            ->setHeader('X-Content-Type-Options', 'nosniff')
            ->setBody((string) file_get_contents($fullPath));
    }

    // ================= VERIFIKASI BUKTI QRIS DANA (SETUJUI / TOLAK) =================
    public function verifikasiQris($id)
    {
        $orderId = (int) $id;
        $aksi    = strtolower(trim((string) ($this->request->getPost('aksi') ?? '')));
        $catatan = trim((string) ($this->request->getPost('catatan_verifikasi') ?? ''));

        if (!in_array($aksi, ['setujui', 'tolak'], true)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Aksi verifikasi tidak valid. Gunakan setujui atau tolak.',
            ])->setStatusCode(422);
        }

        if ($aksi === 'tolak') {
            if (mb_strlen($catatan) < 3) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Catatan alasan penolakan wajib diisi minimal 3 karakter (mis. Nominal tidak sesuai atau gambar buram).',
                ])->setStatusCode(422);
            }
            if (mb_strlen($catatan) > 500) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Catatan penolakan maksimal 500 karakter.',
                ])->setStatusCode(422);
            }
        }

        $db  = \Config\Database::connect();
        $now = date('Y-m-d H:i:s');
        $db->transBegin();

        try {
            $locked = $db->query(
                'SELECT id, status, metode_pembayaran, bukti_pembayaran, verified_at FROM pesanan WHERE id = ? FOR UPDATE',
                [$orderId]
            )->getRowArray();

            if (!$locked) {
                $db->transRollback();
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Data pesanan tidak ditemukan.',
                ])->setStatusCode(404);
            }

            if (PesananModel::normalizePaymentMethod($locked['metode_pembayaran'] ?? null) !== PesananModel::METHOD_QRIS_DANA) {
                $db->transRollback();
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Verifikasi manual hanya berlaku untuk pesanan dengan metode pembayaran QRIS DANA.',
                ])->setStatusCode(400);
            }

            $curStatus = strtolower((string) ($locked['status'] ?? 'pending'));
            if (in_array($curStatus, PesananModel::PAID_STATUSES, true)) {
                $db->transRollback();
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Pesanan ini sudah berstatus Lunas atau sedang diproses dan tidak dapat diverifikasi ulang.',
                ])->setStatusCode(409);
            }

            if ($curStatus === 'dibatalkan') {
                $db->transRollback();
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Pesanan yang sudah dibatalkan tidak dapat diverifikasi.',
                ])->setStatusCode(409);
            }

            $buktiFile = basename(trim((string) ($locked['bukti_pembayaran'] ?? '')));
            $hasBukti  = $buktiFile !== '' && $this->resolveBuktiPath($buktiFile) !== null;

            if ($curStatus !== 'menunggu_verifikasi' || !$hasBukti) {
                $db->transRollback();
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Pesanan belum memiliki bukti pembayaran baru dengan status Menunggu Verifikasi.',
                ])->setStatusCode(409);
            }

            if ($aksi === 'setujui') {
                // Jangan ubah stok produk (stok sudah dikurangi sekali saat checkout)
                $db->table('pesanan')->where('id', $orderId)->update([
                    'status'             => 'lunas',
                    'verified_at'        => $now,
                    'catatan_verifikasi' => null,
                    'updated_at'         => $now,
                ]);
                $newStatus = 'lunas';
                $msg       = 'Pembayaran QRIS DANA untuk pesanan ORD' . str_pad((string) $orderId, 3, '0', STR_PAD_LEFT) . ' disetujui. Status kini LUNAS.';
                $auditKey  = 'pesanan.verifikasi_qris_setujui';
                $after     = ['status' => 'lunas', 'verified_at' => $now];
            } else {
                // Tolak bukti: ubah status ke 'ditolak', simpan catatan agar pelanggan unggah ulang (stok tetap ditahan)
                $db->table('pesanan')->where('id', $orderId)->update([
                    'status'             => 'ditolak',
                    'catatan_verifikasi' => $catatan,
                    'verified_at'        => null,
                    'updated_at'         => $now,
                ]);
                $newStatus = 'ditolak';
                $msg       = 'Bukti pembayaran QRIS DANA ditolak. Catatan penolakan telah dikirim ke halaman pesanan pelanggan untuk unggah ulang.';
                $auditKey  = 'pesanan.verifikasi_qris_tolak';
                $after     = ['status' => 'ditolak', 'catatan_verifikasi' => $catatan];
            }

            if ($db->transStatus() === false) {
                $db->transRollback();
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Gagal menyimpan hasil verifikasi di database.',
                ])->setStatusCode(500);
            }

            $db->transCommit();

            audit_log($auditKey, 'pesanan', $orderId, ['status' => $curStatus], $after);

            return $this->response->setJSON([
                'status'     => 'ok',
                'new_status' => $newStatus,
                'msg'        => $msg,
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            log_message('error', "Gagal verifikasi QRIS pesanan #{$orderId}: " . $e->getMessage());
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => safe_error_message($e),
            ])->setStatusCode(500);
        }
    }

    /**
     * Cari file fisik bukti pembayaran di uploads/bukti_pembayaran/ (fallback uploads/bukti/).
     */
    private function resolveBuktiPath(string $fileName): ?string
    {
        $clean = basename(trim($fileName));
        if ($clean === '') {
            return null;
        }

        foreach ([FCPATH . 'uploads/bukti_pembayaran/', FCPATH . 'uploads/bukti/'] as $dir) {
            $candidate = $dir . $clean;
            if (is_file($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    // ================= SYNC GATEWAY PAYMENT (T08-09) =================
    public function syncPayment($id)
    {
        try {
            $pesanan = $this->model->find($id);
            if (!$pesanan) {
                return $this->response->setJSON(['status' => 'error', 'msg' => 'Data pesanan tidak ditemukan'])->setStatusCode(404);
            }

            if (PesananModel::normalizePaymentMethod($pesanan['metode_pembayaran'] ?? null) === PesananModel::METHOD_QRIS_DANA) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'msg'    => 'Pesanan ini menggunakan metode QRIS DANA (verifikasi manual), bukan Midtrans.'
                ])->setStatusCode(400);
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

        // F-15: pesanan yang sudah dibayar atau sedang diverifikasi tidak boleh dihapus sembarangan; hanya pending/ditolak/dibatalkan tanpa dana masuk
        $status = strtolower((string) ($order['status'] ?? 'pending'));
        if (!in_array($status, ['pending', 'ditolak', 'dibatalkan'], true)) {
            return $this->response->setJSON([
                'status' => 'error',
                'msg'    => 'Pesanan yang sudah dibayar atau sedang menunggu verifikasi tidak boleh dihapus.'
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

            if (!empty($order['bukti_pembayaran'])) {
                safe_delete_upload(FCPATH . 'uploads/bukti_pembayaran/', (string) $order['bukti_pembayaran']);
                safe_delete_upload(FCPATH . 'uploads/bukti/', (string) $order['bukti_pembayaran']);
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
