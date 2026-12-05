<?php

namespace Config;

use CodeIgniter\Config\Filters as BaseFilters;
use CodeIgniter\Filters\Cors;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\ForceHTTPS;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\PageCache;
use CodeIgniter\Filters\PerformanceMetrics;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseFilters
{
    public array $aliases = [
        'csrf' => CSRF::class,
        'toolbar' => DebugToolbar::class,
        'honeypot' => Honeypot::class,
        'invalidchars' => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'cors' => Cors::class,
        'forcehttps' => ForceHTTPS::class,
        'pagecache' => PageCache::class,
        'performance' => PerformanceMetrics::class,

        // 🔐 CUSTOM AUTH FILTER
        'auth' => \App\Filters\AuthFilter::class,
    ];

    public array $required = [
        'before' => [
            // ⚠️ Aktifkan hanya jika sudah pakai HTTPS di production
            // 'forcehttps',

            'pagecache',
        ],
        'after' => [
            'pagecache',
            'performance',
            'toolbar',
        ],
    ];

    public array $globals = [
        'before' => [
            'csrf' => [
                'except' => [
                    'api/payment/notification',
                    'api/payment/notification/*',
                    'payment/finish',
                    'payment/finish/*',
                ],
            ],
        ],
        'after' => [
            // 'secureheaders',
        ],
    ];

    public array $methods = [];

    public array $filters = [

        /*
        |--------------------------------------------------------------------------
        | USER HARUS LOGIN
        |--------------------------------------------------------------------------
        */
        'auth' => [
            'before' => [
                'account',
                'account/*',
                'buy',
                'buy/*',
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | ADMIN ONLY
        |--------------------------------------------------------------------------
        */
        'auth:admin' => [
            'before' => [
                'admin',
                'admin/*',
            ],
        ],

        /*
        |--------------------------------------------------------------------------
        | OWNER ONLY
        |--------------------------------------------------------------------------
        */
        'auth:owner' => [
            'before' => [
                'owner',
                'owner/*',
            ],
        ],

    ];
}