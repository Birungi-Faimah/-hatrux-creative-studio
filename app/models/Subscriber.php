<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use Throwable;

/**
 * Newsletter subscribers.
 */
class Subscriber
{
    public static function subscribe(string $email): bool
    {
        try {
            $db = Database::instance();
            $exists = $db->fetchValue('SELECT id FROM subscribers WHERE email = :email', ['email' => $email]);
            if ($exists) {
                return true;
            }
            $db->insert('subscribers', ['email' => $email]);
            return true;
        } catch (Throwable $e) {
            $dir = dirname(__DIR__, 2) . '/storage/logs';
            if (!is_dir($dir)) {
                @mkdir($dir, 0775, true);
            }
            @file_put_contents($dir . '/db-' . date('Y-m-d') . '.log', '[' . date('H:i:s') . '] ' . $e->getMessage() . PHP_EOL, FILE_APPEND);
            return false;
        }
    }
}
