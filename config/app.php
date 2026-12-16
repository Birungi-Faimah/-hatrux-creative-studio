<?php
/**
 * Application configuration.
 */

return [
    'name'     => 'Hatrux Creative Studio',
    'tagline'  => 'Capturing Vision. Building Brands. Creating Impact.',
    'url'      => rtrim(getenv('APP_URL') ?: 'http://localhost:8000', '/'),
    'env'      => getenv('APP_ENV') ?: 'production',
    'debug'    => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),

    'contact'  => [
        'phone'   => '+965 41131988',
        'email'   => 'hatruxstudio@gmail.com',
        'address' => 'Kampala, Uganda',
        'whatsapp'=> '96541131988',
        'hours'   => 'Mon – Sat · 08:00 – 20:00',
    ],

    'social'   => [
        'instagram' => 'https://instagram.com/hatrux.studio',
        'facebook'  => 'https://facebook.com/hatrux.studio',
        'tiktok'    => 'https://tiktok.com/@hatrux.studio',
        'youtube'   => 'https://youtube.com/@hatrux.studio',
    ],

    'paths'    => [
        'uploads' => dirname(__DIR__) . '/public/uploads',
        'views'   => dirname(__DIR__) . '/app/views',
        'storage'=> dirname(__DIR__) . '/storage',
    ],
];
