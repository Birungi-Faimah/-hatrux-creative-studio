<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use Throwable;

/**
 * Contact messages and newsletter subscribers.
 */
class Message
{
    public static function create(array $data): ?int
    {
        try {
            return Database::instance()->insert('messages', [
                'name'    => $data['name'],
                'email'   => $data['email'],
                'subject' => $data['subject'] ?? null,
                'body'    => $data['body'],
                'is_read' => 0,
            ]);
        } catch (Throwable $e) {
            self::log($e);
            return null;
        }
    }

    public static function all(): array
    {
        try {
            return Database::instance()->fetchAll('SELECT * FROM messages ORDER BY created_at DESC');
        } catch (Throwable $e) {
            self::log($e);
            return [];
        }
    }

    private static function log(Throwable $e): void
    {
        $dir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents($dir . '/db-' . date('Y-m-d') . '.log', '[' . date('H:i:s') . '] ' . $e->getMessage() . PHP_EOL, FILE_APPEND);
    }
}
