<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Header keamanan tambahan (S-04) di luar yang sudah diberikan filter bawaan `secureheaders`
 * (X-Frame-Options, X-Content-Type-Options, dll.).
 */
class SecurityHeaders implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        // tidak digunakan
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->setHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=(self), usb=()');
        $response->setHeader('Cross-Origin-Opener-Policy', 'same-origin-allow-popups');

        // HSTS hanya bila koneksi sudah HTTPS (jangan dikirim lewat HTTP biasa).
        if (ENVIRONMENT === 'production' && $request->getUri()->getScheme() === 'https') {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}

