<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class Midtrans extends BaseConfig
{
    /**
     * Midtrans Server Key
     */
    public string $serverKey = '';

    /**
     * Midtrans Client Key
     */
    public string $clientKey = '';

    /**
     * Environment Production or Sandbox
     */
    public bool $isProduction = false;

    /**
     * Set sanitization on
     */
    public bool $isSanitized = true;

    /**
     * Set 3DS transaction for credit card to true
     */
    public bool $is3ds = true;

    public function __construct()
    {
        parent::__construct();

        $this->serverKey    = env('MIDTRANS_SERVER_KEY', 'SB-Mid-server-xW1iGZ3K7V0w9Y8z-DEFAULT');
        $this->clientKey    = env('MIDTRANS_CLIENT_KEY', 'SB-Mid-client-aB2cD3eF4g5h6i7j-DEFAULT');
        $this->isProduction = (bool) env('MIDTRANS_IS_PRODUCTION', false);
        $this->isSanitized  = (bool) env('MIDTRANS_IS_SANITIZED', true);
        $this->is3ds        = (bool) env('MIDTRANS_IS_3DS', true);
    }
}

