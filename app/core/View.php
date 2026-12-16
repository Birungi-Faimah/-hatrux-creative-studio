<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Renders PHP view templates into the layout.
 */
class View
{
    private static array $shared = [];

    public static function share(string $key, mixed $value): void
    {
        self::$shared[$key] = $value;
    }

    public static function render(string $template, array $data = [], string $layout = 'layouts/app'): void
    {
        $content = self::capture($template, $data);
        echo self::capture($layout, array_merge($data, ['content' => $content]));
    }

    public static function capture(string $template, array $data = []): string
    {
        $file = dirname(__DIR__) . '/views/' . $template . '.php';
        if (!is_file($file)) {
            throw new \RuntimeException("View not found: {$template}");
        }
        extract(array_merge(self::$shared, $data), EXTR_SKIP);
        ob_start();
        require $file;
        return (string) ob_get_clean();
    }
}
