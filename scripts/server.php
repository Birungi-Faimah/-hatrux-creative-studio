<?php
declare(strict_types=1);

/**
 * Router script for the PHP built-in web server (development fallback when
 * Apache/WampServer is not used).
 *
 *   php -S localhost:8000 -t public scripts/server.php
 */

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$file = realpath(__DIR__ . '/../public' . $path);

if ($path !== '/' && $file !== false && is_file($file) && str_starts_with($file, (string) realpath(__DIR__ . '/../public'))) {
    return false; // let the built-in server serve the static file
}

require __DIR__ . '/../public/index.php';
