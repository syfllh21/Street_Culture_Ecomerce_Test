<?php

namespace App\Libraries;

use Config\Midtrans as MidtransConfig;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Exception;

class MidtransService
{
    protected MidtransConfig $config;

    public function __construct()
    {
        $this->config = config('Midtrans');

        if (!class_exists('Midtrans\Config')) {
            $midtransFile = ROOTPATH . 'vendor/midtrans/midtrans-php/Midtrans.php';
            if (file_exists($midtransFile)) {
                require_once $midtransFile;
            }
        }

        if (class_exists('Midtrans\Config')) {
            Config::$serverKey    = $this->config->serverKey;
            Config::$clientKey    = $this->config->clientKey;
            Config::$isProduction = $this->config->isProduction;
            Config::$isSanitized  = $this->config->isSanitized;
            Config::$is3ds        = $this->config->is3ds;
        }
    }

    public function getClientKey(): string
    {
        return $this->config->clientKey;
    }

    public function isProduction(): bool
    {
        return $this->config->isProduction;
    }

    public function getSnapUrl(): string
    {
        return $this->config->isProduction
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    /**
     * Request Snap Token ke Midtrans API
     *
     * @param array $params Format standar payload Midtrans Snap
     * @return string Snap Token
     * @throws Exception
     */
    public function getSnapToken(array $params): string
    {
        // Pastikan callback redirect URL selalu mengarah ke aplikasi lokal,
        // mencegah Midtrans jatuh tempo ke default https://example.com jika tidak diatur di dashboard
        if (!isset($params['callbacks']['finish'])) {
            $params['callbacks']['finish'] = base_url('dashboard/riwayat?status=success');
        }
        if (!isset($params['callbacks']['unfinish'])) {
            $params['callbacks']['unfinish'] = base_url('dashboard/riwayat?status=pending');
        }
        if (!isset($params['callbacks']['error'])) {
            $params['callbacks']['error'] = base_url('dashboard/riwayat?status=error');
        }

        if (empty($this->config->serverKey)) {
            throw new Exception('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        try {
            return Snap::getSnapToken($params);
        } catch (Exception $e) {
            log_message('error', 'Midtrans Snap Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Cek status pembayaran ke Midtrans API
     *
     * @param string $midtransOrderId
     * @return object|array
     * @throws Exception
     */
    public function getStatus(string $midtransOrderId)
    {
        if (empty($this->config->serverKey)) {
            throw new Exception('MIDTRANS_SERVER_KEY belum dikonfigurasi.');
        }

        try {
            return Transaction::status($midtransOrderId);
        } catch (Exception $e) {
            log_message('error', 'Midtrans Status Check Error: ' . $e->getMessage());
            throw $e;
        }
    }

    /**
     * Verifikasi Signature Key SHA512 dari Webhook Midtrans
     * Rumus: SHA512(order_id + status_code + gross_amount + ServerKey)
     */
    public function verifySignature(string $orderId, string $statusCode, string $grossAmount, string $signatureKey): bool
    {
        $serverKey = $this->config->serverKey;

        if ($serverKey === '' || $orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        // Normalisasi format gross_amount (misal 130000.00 atau 130000)
        $expectedSignature1 = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);
        
        // Coba juga dengan format amount integer jika ada desimal .00
        $amountInt = (string) ((int) $grossAmount);
        $expectedSignature2 = hash('sha512', $orderId . $statusCode . $amountInt . $serverKey);
        $expectedSignature3 = hash('sha512', $orderId . $statusCode . number_format((float)$grossAmount, 2, '.', '') . $serverKey);

        return hash_equals($expectedSignature1, $signatureKey)
            || hash_equals($expectedSignature2, $signatureKey)
            || hash_equals($expectedSignature3, $signatureKey);
    }
}
