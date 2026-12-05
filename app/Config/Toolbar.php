<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Debug\Toolbar\Collectors\Database;
use CodeIgniter\Debug\Toolbar\Collectors\Events;
use CodeIgniter\Debug\Toolbar\Collectors\Files;
use CodeIgniter\Debug\Toolbar\Collectors\Logs;
use CodeIgniter\Debug\Toolbar\Collectors\Routes;
use CodeIgniter\Debug\Toolbar\Collectors\Timers;
use CodeIgniter\Debug\Toolbar\Collectors\Views;

class Toolbar extends BaseConfig
{
    public array $collectors = [
        Timers::class,
        Database::class,
        Logs::class,
        Views::class,
        Files::class,
        Routes::class,
        Events::class,
    ];

    public bool $collectVarData = true;
    public int $maxHistory = 20;
    public string $viewsPath = SYSTEMPATH . 'Debug/Toolbar/Views/';
    public int $maxQueries = 100;

    /*
    |--------------------------------------------------------------------------
    | MATIKAN HOT RELOAD (PENYEBAB SSE ERROR)
    |--------------------------------------------------------------------------
    */
    public array $watchedDirectories = [];

    /*
    |--------------------------------------------------------------------------
    | OPTIONAL: Kalau mau BENAR-BENAR OFF watcher
    |--------------------------------------------------------------------------
    */
    public array $watchedExtensions = [];

    /*
    |--------------------------------------------------------------------------
    | WAJIB untuk AJAX agar toolbar tidak inject ke response JSON
    |--------------------------------------------------------------------------
    */
    public array $disableOnHeaders = [
        'X-Requested-With' => 'xmlhttprequest',
        'HX-Request' => 'true',
        'X-Up-Version' => null,
    ];
}