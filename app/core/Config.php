<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Configuration access.
 */
class Config
{
    private static array $items = [];

    public static function load(string $file): void
    {
        $path = dirname(__DIR__, 2) . '/config/' . $file . '.php';
        self::$items[$file] = require $path;
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $segments = explode('.', $key);
        $file = array_shift($segments);
        $value = self::$items[$file] ?? [];

        foreach ($segments as $segment) {
            if (!is_array($value) || !array_key_exists($segment, $value)) {
                return $default;
            }
            $value = $value[$segment];
        }
        return $value;
    }
}
