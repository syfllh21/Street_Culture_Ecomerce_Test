<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PesananModel;
use App\Models\ProdukModel;
use App\Models\TransaksiPembayaranModel;
use App\Libraries\MidtransService;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentCallbackController extends BaseController
{
    protected PesananModel $pesananModel;
    protected ProdukModel $produkModel;
    protected TransaksiPembayaranModel $transaksiModel;
    protected MidtransService $midtransService;
    protected $db;

    public function __construct()
    {
        $this->pesananModel    = new PesananModel();
        $this->produkModel     = new ProdukModel();
        $this->transaksiModel  = new TransaksiPembayaranModel();
        $this->midtransService = new MidtransService();
        $this->db              = \Config\Database::connect();
    }

    /**
     * Webhook Notification Receiver dari Midtrans API
     * POST /api/payment/notification
     */
    public function notification(): ResponseInterface
    {
        $payload = null;
        try {
            $payload = $this->request->getJSON(true);
        } catch (\Throwable $e) {
            $rawInput = file_get_contents('php://input');
            $payload = json_decode($rawInput, true);
        }

        if (empty($payload)) {
            $rawInput = file_get_contents('php://input');
            $payload = json_decode($rawInput, true);
        }

        if (empty($payload)) {
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Empty notification payload'
            ])->setStatusCode(400);
        }

        $orderId           = (string) ($payload['order_id'] ?? '');
        $statusCode        = (string) ($payload['status_code'] ?? '');
        $grossAmount       = (string) ($payload['gross_amount'] ?? '');
        $signatureKey      = (string) ($payload['signature_key'] ?? '');
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? ''));
        $fraudStatus       = strtolower((string) ($payload['fraud_status'] ?? 'accept'));
        $paymentType       = (string) ($payload['payment_type'] ?? 'midtrans');
        $transactionId     = (string) ($payload['transaction_id'] ?? '');
        $settlementTime    = $payload['settlement_time'] ?? date('Y-m-d H:i:s');

        // 1. Verifikasi Signature Key SHA512 (Wajib tanpa bypass)
        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            log_message('warning', "Midtrans Webhook: Missing signature parameters for Order ID {$orderId}");
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Missing required signature parameters'
            ])->setStatusCode(403);
        }

        $isValidSignature = $this->midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey);
        if (!$isValidSignature) {
            log_message('warning', "Midtrans Webhook: Invalid Signature for Order ID {$orderId}");
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Invalid signature key'
            ])->setStatusCode(403);
        }

        // 2. Temukan pesanan terkait di database berdasarkan midtrans_order_id resmi
        $pesanan = $this->pesananModel->where('midtrans_order_id', $orderId)->first();

        if (!$pesanan && preg_match('/^SC-(\d+)-/i', $orderId, $matches)) {
            $candidate = $this->pesananModel->find((int) $matches[1]);
            if ($candidate && ($candidate['midtrans_order_id'] ?? '') === $orderId) {
                $pesanan = $candidate;
            }
        }

        if (!$pesanan) {
            log_message('error', "Midtrans Webhook: Order not found for Order ID {$orderId}");
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => "Order {$orderId} not found"
            ])->setStatusCode(404);
        }

        // Pastikan nominal pembayaran cocok dengan total pesanan
        if (abs((float) $grossAmount - (float) $pesanan['total']) > 0.01) {
            log_message('warning', "Midtrans Webhook: Gross amount mismatch for Order ID {$orderId}");
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Gross amount mismatch'
            ])->setStatusCode(400);
        }

        $pesananId     = (int) $pesanan['id'];
        $currentStatus = strtolower((string) ($pesanan['status'] ?? 'pending'));

        // 3. Audit Log ke tabel transaksi_pembayaran
        $this->transaksiModel->insert([
            'pesanan_id'              => $pesananId,
            'midtrans_order_id'       => $orderId,
            'midtrans_transaction_id' => $transactionId,
            'payment_type'            => $paymentType,
            'gross_amount'            => (float) $grossAmount,
            'transaction_status'      => $transactionStatus,
            'settlement_time'         => $settlementTime ? date('Y-m-d H:i:s', strtotime($settlementTime)) : null,
            'raw_response'            => json_encode($payload),
            'created_at'              => date('Y-m-d H:i:s')
        ]);

        // 4. Penanganan Status Transaksi secara atomik dengan penguncian baris (SELECT ... FOR UPDATE)
        $paidStatuses = ['lunas', 'proses', 'dikirim', 'selesai'];
        $this->db->transBegin();

        try {
            $lockedOrder = $this->db->query(
                'SELECT id, status, stock_restored FROM pesanan WHERE id = ? FOR UPDATE',
                [$pesananId]
            )->getRowArray();

            if (!$lockedOrder) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => "Order {$orderId} not found"
                ])->setStatusCode(404);
            }

            $lockedStatus = strtolower((string) ($lockedOrder['status'] ?? 'pending'));

            // Idempotensi (AC-05): Jangan ubah status bila pesanan sudah lunas / diproses / dikirim / selesai
            if (in_array($lockedStatus, $paidStatuses, true)) {
                $this->db->transCommit();
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Order already processed as paid (idempotent)'
                ]);
            }

            $now = date('Y-m-d H:i:s');

            if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
                // AC-02: Pembayaran Lunas
                $this->db->table('pesanan')->where('id', $pesananId)->update([
                    'status'     => 'lunas',
                    'updated_at' => $now
                ]);
            } elseif ($transactionStatus === 'pending') {
                // AC-03: Tetap pending
                if ($lockedStatus !== 'dibatalkan') {
                    $this->db->table('pesanan')->where('id', $pesananId)->update([
                        'status'     => 'pending',
                        'updated_at' => $now
                    ]);
                }
            } elseif (in_array($transactionStatus, ['cancel', 'expire', 'deny'], true)) {
                // AC-04: Dibatalkan & Restock idempoten (klaim stock_restored = 1 tepat satu kali)
                $this->db->query(
                    "UPDATE pesanan SET status = 'dibatalkan', stock_restored = 1, updated_at = ? WHERE id = ? AND stock_restored = 0 AND status NOT IN ('lunas','proses','dikirim','selesai','dibatalkan')",
                    [$now, $pesananId]
                );

                if ($this->db->affectedRows() > 0) {
                    $this->pesananModel->restockByPesananId($pesananId);
                }
            }

            if ($this->db->transStatus() === false) {
                $this->db->transRollback();
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Database transaction failed during status update'
                ])->setStatusCode(500);
            }

            $this->db->transCommit();
        } catch (\Throwable $e) {
            $this->db->transRollback();
            log_message('error', "Midtrans Webhook transaction error for order {$pesananId}: " . $e->getMessage());
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => 'Database transaction failed during status update'
            ])->setStatusCode(500);
        }

        return $this->response->setJSON([
            'status'             => 'success',
            'message'            => 'Notification processed successfully',
            'pesanan_id'         => $pesananId,
            'transaction_status' => $transactionStatus
        ]);
    }

    /**
     * Endpoint Sinkronisasi Status Pembayaran dari Frontend Snap JS atau Redirect Browser
     * GET/POST /payment/finish
     * Wajib login dan HANYA mempercayai status resmi dari API Midtrans (Transaction::status).
     */
    public function finish(): ResponseInterface
    {
        $isAjaxOrPost = $this->request->isAJAX() || strtolower($this->request->getMethod()) === 'post';

        // 1. Wajib login
        $userId = (int) session()->get('user_id');
        if (!session()->get('isLoggedIn') || $userId <= 0) {
            if ($isAjaxOrPost) {
                return $this->response->setJSON([
                    'success'      => false,
                    'status'       => 'unauthorized',
                    'message'      => 'Silakan login terlebih dahulu.',
                    'redirect_url' => base_url('login')
                ])->setStatusCode(401);
            }
            return redirect()->to(base_url('login'))->with('error', 'Silakan login terlebih dahulu.');
        }

        // 1b. Batasi frekuensi sinkronisasi (setiap pemanggilan dapat memicu panggilan API Midtrans)
        $throttler = \Config\Services::throttler();
        if ($throttler->check('payment_finish_' . $userId, 20, 60) === false) {
            if ($isAjaxOrPost) {
                return $this->response->setJSON([
                    'success'      => false,
                    'status'       => 'too_many_requests',
                    'message'      => 'Terlalu banyak permintaan. Coba lagi sebentar lagi.',
                    'redirect_url' => base_url('dashboard/riwayat')
                ])->setStatusCode(429);
            }
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Terlalu banyak permintaan. Coba lagi sebentar lagi.');
        }

        // 2. Ambil hanya identifier order (order_id / pesanan_id); jangan percaya status dari klien
        $payload = [];
        try {
            $json = $this->request->getJSON(true);
            if (is_array($json)) {
                $payload = $json;
            }
        } catch (\Throwable $e) {}

        if (empty($payload)) {
            $rawInput = file_get_contents('php://input');
            $decoded  = json_decode($rawInput, true);
            if (is_array($decoded)) {
                $payload = $decoded;
            }
        }

        $orderId        = ltrim(trim((string) ($payload['order_id'] ?? $this->request->getPost('order_id') ?? $this->request->getGet('order_id') ?? '')), '#');
        $pesananIdInput = (int) ($payload['pesanan_id'] ?? $this->request->getPost('pesanan_id') ?? $this->request->getGet('pesanan_id') ?? 0);

        // 3. Temukan pesanan terkait di database
        $pesanan = null;
        if ($orderId !== '') {
            $pesanan = $this->pesananModel->where('midtrans_order_id', $orderId)->first();
        }
        if (!$pesanan && $orderId !== '' && preg_match('/^SC-(\d+)-/i', $orderId, $matches)) {
            $candidate = $this->pesananModel->find((int) $matches[1]);
            if ($candidate && ($candidate['midtrans_order_id'] ?? '') === $orderId) {
                $pesanan = $candidate;
            }
        }
        if (!$pesanan && $pesananIdInput > 0) {
            $pesanan = $this->pesananModel->find($pesananIdInput);
        }

        if (!$pesanan) {
            if ($isAjaxOrPost) {
                return $this->response->setJSON([
                    'success'      => false,
                    'status'       => 'error',
                    'message'      => 'Pesanan tidak ditemukan.',
                    'redirect_url' => base_url('dashboard/riwayat')
                ])->setStatusCode(404);
            }
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        // 4. Verifikasi kepemilikan pesanan
        if ((int) ($pesanan['user_id'] ?? 0) !== $userId) {
            if ($isAjaxOrPost) {
                return $this->response->setJSON([
                    'success'      => false,
                    'status'       => 'forbidden',
                    'message'      => 'Anda tidak memiliki akses ke pesanan ini.',
                    'redirect_url' => base_url('dashboard/riwayat')
                ])->setStatusCode(403);
            }
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $pesananId     = (int) $pesanan['id'];
        $currentStatus = strtolower((string) ($pesanan['status'] ?? 'pending'));
        $paidStatuses  = ['lunas', 'proses', 'dikirim', 'selesai'];
        $isPaid        = in_array($currentStatus, $paidStatuses, true);

        // 5. Sinkronisasi status HANYA dari API resmi Midtrans (jika belum berstatus lunas/selesai)
        if (!$isPaid && !empty($pesanan['midtrans_order_id'])) {
            try {
                $statusResult = $this->midtransService->getStatus($pesanan['midtrans_order_id']);
                $st = is_object($statusResult) ? (array) $statusResult : (is_array($statusResult) ? $statusResult : []);

                $apiOrderId       = (string) ($st['order_id'] ?? '');
                $apiStatus        = strtolower((string) ($st['transaction_status'] ?? ''));
                $apiFraudStatus   = strtolower((string) ($st['fraud_status'] ?? 'accept'));
                $apiGrossAmount   = (float) ($st['gross_amount'] ?? 0);
                $apiPaymentType   = (string) ($st['payment_type'] ?? 'midtrans');
                $apiTransactionId = (string) ($st['transaction_id'] ?? '');
                $apiSettleTime    = !empty($st['settlement_time']) ? date('Y-m-d H:i:s', strtotime((string) $st['settlement_time'])) : date('Y-m-d H:i:s');

                $orderMatches  = ($apiOrderId === (string) $pesanan['midtrans_order_id']);
                $amountMatches = (abs($apiGrossAmount - (float) $pesanan['total']) <= 0.01);

                if ($orderMatches && $amountMatches && ($apiStatus === 'settlement' || ($apiStatus === 'capture' && $apiFraudStatus === 'accept'))) {
                    $this->db->transStart();
                    $this->pesananModel->update($pesananId, [
                        'status'     => 'lunas',
                        'updated_at' => date('Y-m-d H:i:s')
                    ]);

                    $existingTx = $this->transaksiModel
                        ->where('pesanan_id', $pesananId)
                        ->where('transaction_status', $apiStatus)
                        ->first();
                    if (!$existingTx) {
                        $this->transaksiModel->insert([
                            'pesanan_id'              => $pesananId,
                            'midtrans_order_id'       => $apiOrderId,
                            'midtrans_transaction_id' => $apiTransactionId,
                            'payment_type'            => $apiPaymentType,
                            'gross_amount'            => $apiGrossAmount,
                            'transaction_status'      => $apiStatus,
                            'settlement_time'         => $apiSettleTime,
                            'raw_response'            => json_encode($st),
                            'created_at'              => date('Y-m-d H:i:s')
                        ]);
                    }
                    $this->db->transComplete();

                    if ($this->db->transStatus() !== false) {
                        $isPaid        = true;
                        $currentStatus = 'lunas';
                    }
                }
            } catch (\Throwable $e) {
                log_message('warning', "Midtrans finish sync failed for order {$pesananId}: " . $e->getMessage());
            }
        }

        $redirectUrl = $isPaid
            ? base_url('order/success/' . $pesananId)
            : base_url('dashboard/riwayat?status=' . ($currentStatus ?: 'pending'));

        if ($isAjaxOrPost) {
            return $this->response->setJSON([
                'success'      => $isPaid,
                'status'       => $isPaid ? 'success' : ($currentStatus ?: 'pending'),
                'pesanan_id'   => $pesananId,
                'redirect_url' => $redirectUrl,
                'message'      => $isPaid ? 'Pembayaran berhasil diverifikasi melalui Midtrans (Lunas).' : 'Pembayaran belum terverifikasi lunas. Status saat ini: ' . strtoupper($currentStatus) . '.'
            ]);
        }

        return redirect()->to($redirectUrl);
    }
}
