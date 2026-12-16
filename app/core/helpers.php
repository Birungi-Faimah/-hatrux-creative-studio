<?php
declare(strict_types=1);

/**
 * Global helper functions.
 */

use App\Core\Config;
use App\Core\Csrf;
use App\Core\Session;

/** Read a config value by dot path. */
function config(string $key, mixed $default = null): mixed
{
    return Config::get($key, $default);
}

/** Escape for safe HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Build an application URL. */
function url(string $path = ''): string
{
    $base = (string) Config::get('app.url', '');
    return $base . '/' . ltrim($path, '/');
}

/** Build a URL for a public asset. */
function asset(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

/** Redirect and stop. */
function redirect(string $path): never
{
    $target = str_starts_with($path, 'http') ? $path : url($path);
    header('Location: ' . $target, true, 302);
    exit;
}

/** Old form input value (for re-rendering after validation errors). */
function old(string $key, mixed $default = ''): mixed
{
    return Session::old($key, $default);
}

/** CSRF hidden input field. */
function csrf_field(): string
{
    return '<input type="hidden" name="_token" value="' . e(Csrf::token()) . '">';
}

/** Render a flash message. */
function flash(string $key): ?string
{
    return Session::pullFlash($key);
}

/** Trim + uppercase first letter helper. */
function str_title(?string $value): string
{
    return ucwords(trim((string) $value));
}
