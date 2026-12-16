<?php
declare(strict_types=1);

namespace App\Core;

/**
 * Base controller with shared view helpers.
 */
abstract class Controller
{
    protected function view(string $template, array $data = [], string $layout = 'layouts/app'): void
    {
        View::render($template, $data, $layout);
    }

    protected function json(array $payload, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        exit;
    }
}
