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

        // 1. Verifikasi Signature Key SHA512 (Kecuali mock simulator mode lokal)
        $isMock = str_starts_with($orderId, 'MOCK-') || str_starts_with($signatureKey, 'MOCK-');
        if (!$isMock) {
            $isValidSignature = $this->midtransService->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey);
            if (!$isValidSignature) {
                log_message('warning', "Midtrans Webhook: Invalid Signature for Order ID {$orderId}");
                return $this->response->setJSON([
                    'status'  => 'error',
                    'message' => 'Invalid signature key'
                ])->setStatusCode(403);
            }
        }

        // 2. Temukan pesanan terkait di database
        $pesanan = null;
        if (preg_match('/^SC-(\d+)-/i', $orderId, $matches)) {
            $pesananId = (int) $matches[1];
            $pesanan = $this->pesananModel->find($pesananId);
        }

        if (!$pesanan) {
            $pesanan = $this->pesananModel->where('midtrans_order_id', $orderId)->first();
        }

        if (!$pesanan) {
            log_message('error', "Midtrans Webhook: Order not found for Order ID {$orderId}");
            return $this->response->setJSON([
                'status'  => 'error',
                'message' => "Order {$orderId} not found"
            ])->setStatusCode(404);
        }

        $pesananId = (int) $pesanan['id'];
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

        // 4. Idempotensi (AC-05): Jika pesanan sudah berstatus 'lunas', kembalikan 200 OK
        if ($currentStatus === 'lunas' && in_array($transactionStatus, ['settlement', 'capture'])) {
            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Order already processed as lunas (idempotent)'
            ]);
        }

        // 5. Penanganan Status Transaksi
        $this->db->transStart();

        if ($transactionStatus === 'settlement' || ($transactionStatus === 'capture' && $fraudStatus === 'accept')) {
            // AC-02: Pembayaran Lunas
            $this->pesananModel->update($pesananId, [
                'status'     => 'lunas',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } elseif ($transactionStatus === 'pending') {
            // AC-03: Tetap pending
            $this->pesananModel->update($pesananId, [
                'status'     => 'pending',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        } elseif (in_array($transactionStatus, ['cancel', 'expire', 'deny'])) {
            // AC-04: Dibatalkan & Restock Stok Produk
            $this->pesananModel->update($pesananId, [
                'status'     => 'dibatalkan',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Kembalikan stok produk yang sebelumnya dikurangi
            $detailPesanan = $this->db->table('pesanan_detail')
                ->where('pesanan_id', $pesananId)
                ->get()->getResultArray();

            foreach ($detailPesanan as $dp) {
                $produk = $this->produkModel->where('nama_produk', $dp['produk_name'])->first();
                if ($produk) {
                    $stokKembali = (int) $produk['stok'] + (int) $dp['qty'];
                    $this->produkModel->update($produk['id'], ['stok' => $stokKembali]);
                }
            }
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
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
     * Endpoint Callback Selesai Pembayaran dari Frontend Snap JS atau Redirect Browser
     * GET/POST /payment/finish
     */
    public function finish(): ResponseInterface
    {
        // 1. Ambil payload JSON atau POST/GET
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

        $orderId           = (string) ($payload['order_id'] ?? $this->request->getPost('order_id') ?? $this->request->getGet('order_id') ?? '');
        $transactionStatus = strtolower((string) ($payload['transaction_status'] ?? $this->request->getPost('transaction_status') ?? $this->request->getGet('transaction_status') ?? ''));
        $statusCode        = (string) ($payload['status_code'] ?? $this->request->getPost('status_code') ?? $this->request->getGet('status_code') ?? '');
        $fraudStatus       = strtolower((string) ($payload['fraud_status'] ?? $this->request->getPost('fraud_status') ?? $this->request->getGet('fraud_status') ?? 'accept'));
        $paymentType       = (string) ($payload['payment_type'] ?? $this->request->getPost('payment_type') ?? $this->request->getGet('payment_type') ?? 'midtrans');
        $transactionId     = (string) ($payload['transaction_id'] ?? $this->request->getPost('transaction_id') ?? $this->request->getGet('transaction_id') ?? '');
        $grossAmount       = (string) ($payload['gross_amount'] ?? $this->request->getPost('gross_amount') ?? $this->request->getGet('gross_amount') ?? '');

        // Bersihkan order_id jika berawalan '#'
        $orderIdClean = ltrim($orderId, '#');

        // 2. Temukan pesanan terkait di database
        $pesanan = null;

        // Coba pola SC-{id}-{timestamp}
        if (preg_match('/^SC-(\d+)-/i', $orderIdClean, $matches)) {
            $pesanan = $this->pesananModel->find((int) $matches[1]);
        }

        // Coba via midtrans_order_id di tabel pesanan
        if (!$pesanan && !empty($orderId)) {
            $pesanan = $this->pesananModel->where('midtrans_order_id', $orderId)
                ->orWhere('midtrans_order_id', $orderIdClean)
                ->first();
        }

        // Coba via pesanan_id eksplisit dari payload frontend
        $pesananIdInput = (int) ($payload['pesanan_id'] ?? $this->request->getPost('pesanan_id') ?? $this->request->getGet('pesanan_id') ?? 0);
        if (!$pesanan && $pesananIdInput > 0) {
            $pesanan = $this->pesananModel->find($pesananIdInput);
        }

        if (!$pesanan) {
            if ($this->request->isAJAX() || $this->request->getMethod() === 'post') {
                return $this->response->setJSON([
                    'success'      => false,
                    'status'       => 'error',
                    'message'      => 'Pesanan tidak ditemukan untuk Order ID: ' . esc($orderId),
                    'redirect_url' => base_url('dashboard/riwayat')
                ])->setStatusCode(404);
            }
            return redirect()->to(base_url('dashboard/riwayat'))->with('error', 'Pesanan tidak ditemukan.');
        }

        $pesananId = (int) $pesanan['id'];

        // 3. Evaluasi status transaksi
        $isSuccess = in_array($transactionStatus, ['settlement', 'capture'])
            || $statusCode === '200'
            || ($fraudStatus === 'accept' && !empty($transactionStatus) && !in_array($transactionStatus, ['deny', 'cancel', 'expire']));

        // Coba cek status resmi ke API Midtrans jika bukan mock token
        if (!empty($pesanan['midtrans_order_id']) && !str_starts_with($pesanan['midtrans_order_id'], 'MOCK-')) {
            try {
                $statusResult = $this->midtransService->getStatus($pesanan['midtrans_order_id']);
                if ($statusResult) {
                    $st = is_object($statusResult) ? (array) $statusResult : $statusResult;
                    $apiStatus = strtolower((string) ($st['transaction_status'] ?? ''));
                    if (in_array($apiStatus, ['settlement', 'capture'])) {
                        $isSuccess         = true;
                        $transactionStatus = $apiStatus;
                        $paymentType       = (string) ($st['payment_type'] ?? $paymentType);
                        $transactionId     = (string) ($st['transaction_id'] ?? $transactionId);
                    }
                }
            } catch (\Throwable $e) {
                // Abaikan jika pengecekan API offline/gagal
            }
        }

        // 4. Update status pesanan di database
        if ($isSuccess) {
            $this->pesananModel->update($pesananId, [
                'status'     => 'lunas',
                'updated_at' => date('Y-m-d H:i:s')
            ]);

            // Audit log tabel transaksi_pembayaran jika belum tercatat
            $existingTx = $this->transaksiModel->where('pesanan_id', $pesananId)->first();
            if (!$existingTx) {
                $this->transaksiModel->insert([
                    'pesanan_id'              => $pesananId,
                    'midtrans_order_id'       => $orderId ?: ($pesanan['midtrans_order_id'] ?? ''),
                    'midtrans_transaction_id' => $transactionId ?: ('TX-' . time()),
                    'payment_type'            => $paymentType ?: 'midtrans',
                    'gross_amount'            => (float) ($grossAmount ?: $pesanan['total']),
                    'transaction_status'      => $transactionStatus ?: 'settlement',
                    'settlement_time'         => date('Y-m-d H:i:s'),
                    'raw_response'            => json_encode($payload),
                    'created_at'              => date('Y-m-d H:i:s')
                ]);
            }
        } elseif ($transactionStatus === 'pending') {
            $this->pesananModel->update($pesananId, [
                'status'     => 'pending',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }

        $redirectUrl = $isSuccess
            ? base_url('order/success/' . $pesananId)
            : base_url('dashboard/riwayat?status=' . ($transactionStatus ?: 'pending'));

        if ($this->request->isAJAX() || $this->request->getMethod() === 'post') {
            return $this->response->setJSON([
                'success'      => $isSuccess,
                'status'       => $isSuccess ? 'success' : 'pending',
                'pesanan_id'   => $pesananId,
                'redirect_url' => $redirectUrl,
                'message'      => $isSuccess ? 'Pembayaran berhasil diverifikasi (Lunas).' : 'Pembayaran masih pending.'
            ]);
        }

        return redirect()->to($redirectUrl);
    }
}
