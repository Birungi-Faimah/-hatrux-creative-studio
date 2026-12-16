<?php
declare(strict_types=1);

/**
 * Application bootstrap: autoloading, config, session, error handling.
 */

define('BASE_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $relative = substr($class, strlen($prefix));
    $file = BASE_PATH . '/app/' . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) {
        require $file;
    }
});

require BASE_PATH . '/app/core/helpers.php';

use App\Core\Config;
use App\Core\Session;

Config::load('app');
Config::load('database');

Session::start();

$debug = (bool) Config::get('debug', false);
ini_set('display_errors', $debug ? '1' : '0');
error_reporting($debug ? E_ALL : E_ALL & ~E_DEPRECATED & ~E_NOTICE);

date_default_timezone_set('Africa/Dar_es_Salaam');

/**
 * Log uncaught errors to storage/logs.
 */
set_exception_handler(static function (Throwable $e) use ($debug): void {
    $logDir = BASE_PATH . '/storage/logs';
    if (!is_dir($logDir)) {
        @mkdir($logDir, 0775, true);
    }
    $line = sprintf(
        "[%s] %s in %s:%d\n%s\n",
        date('Y-m-d H:i:s'),
        $e->getMessage(),
        $e->getFile(),
        $e->getLine(),
        $e->getTraceAsString()
    );
    @file_put_contents($logDir . '/app-' . date('Y-m-d') . '.log', $line, FILE_APPEND);

    http_response_code(500);
    if ($debug) {
        echo '<pre style="padding:2rem;font-family:monospace;white-space:pre-wrap">' . htmlspecialchars($line) . '</pre>';
        exit;
    }
    http_response_code(500);
    echo '<!doctype html><html><head><meta charset="utf-8"><title>Something went wrong</title></head>'
        . '<body style="font-family:system-ui;padding:3rem;text-align:center">'
        . '<h1>Something went wrong</h1><p>Please try again in a moment.</p>'
        . '<p><a href="/">Return home</a></p></body></html>';
    exit;
});
