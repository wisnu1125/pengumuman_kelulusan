<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;
use CodeIgniter\Filters\CSRF;
use CodeIgniter\Filters\DebugToolbar;
use CodeIgniter\Filters\Honeypot;
use CodeIgniter\Filters\InvalidChars;
use CodeIgniter\Filters\SecureHeaders;

class Filters extends BaseConfig
{
    public array $aliases = [
        'csrf'          => CSRF::class,
        'toolbar'       => DebugToolbar::class,
        'honeypot'      => Honeypot::class,
        'invalidchars'  => InvalidChars::class,
        'secureheaders' => SecureHeaders::class,
        'adminauth'     => \App\Filters\AdminAuthFilter::class,
        'siswaauth'     => \App\Filters\SiswaAuthFilter::class,
    ];

    public array $globals = [
        'before' => [
            // 'honeypot',
            // 'csrf',
            // 'invalidchars',
        ],
        'after' => [
            'toolbar',
            // 'honeypot',
            // 'secureheaders',
        ],
    ];

    public array $methods = [];

    public array $filters = [
        'adminauth' => [
            'before' => [
                'admin/dashboard',
                'admin/dashboard/*',
                'admin/siswa',
                'admin/siswa/*',
                'admin/keterangan',
                'admin/keterangan/*',
                'admin/excel',
                'admin/excel/*',
            ]
        ],
        'siswaauth' => [
            'before' => [
                'hasil',
            ]
        ],
    ];
}