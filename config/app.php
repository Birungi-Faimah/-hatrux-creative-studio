<?php
/**
 * Application configuration.
 */

return [
    'name'     => 'Hatimuh',
    'tagline'  => 'Where you look like a queen, and your party becomes unforgettable.',
    'url'      => rtrim(getenv('APP_URL') ?: 'http://localhost/hatimuh', '/'),
    'env'      => getenv('APP_ENV') ?: 'production',
    'debug'    => filter_var(getenv('APP_DEBUG') ?: 'false', FILTER_VALIDATE_BOOLEAN),

    'contact'  => [
        'phone'   => '+255 000 000 000',
        'email'   => 'hello@hatimuh.co.tz',
        'address' => 'Dar es Salaam, Tanzania',
        'whatsapp'=> '255000000000',
        'hours'   => 'Mon – Sat · 08:00 – 20:00',
    ],

    'social'   => [
        'instagram' => 'https://instagram.com/hatimuh',
        'facebook'  => 'https://facebook.com/hatimuh',
        'tiktok'    => 'https://tiktok.com/@hatimuh',
        'youtube'   => 'https://youtube.com/@hatimuh',
    ],

    'paths'    => [
        'uploads' => dirname(__DIR__) . '/public/uploads',
        'views'   => dirname(__DIR__) . '/app/views',
        'storage'=> dirname(__DIR__) . '/storage',
    ],
];
