<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use Throwable;

/**
 * Booking requests submitted from the booking form.
 */
class Booking
{
    public static function create(array $data): ?int
    {
        try {
            return Database::instance()->insert('bookings', [
                'name'       => $data['name'],
                'email'      => $data['email'],
                'phone'      => $data['phone'],
                'event_type' => $data['event_type'],
                'event_date' => $data['event_date'] ?: null,
                'location'   => $data['location'] ?? null,
                'message'    => $data['message'] ?? null,
                'status'     => 'new',
            ]);
        } catch (Throwable $e) {
            self::log($e);
            return null;
        }
    }

    public static function all(): array
    {
        try {
            return Database::instance()->fetchAll('SELECT * FROM bookings ORDER BY created_at DESC');
        } catch (Throwable $e) {
            self::log($e);
            return [];
        }
    }

    public static function find(int $id): ?array
    {
        try {
            return Database::instance()->fetchOne('SELECT * FROM bookings WHERE id = :id', ['id' => $id]);
        } catch (Throwable $e) {
            self::log($e);
            return null;
        }
    }

    public static function setStatus(int $id, string $status): bool
    {
        try {
            Database::instance()->update('bookings', ['status' => $status], 'id', $id);
            return true;
        } catch (Throwable $e) {
            self::log($e);
            return false;
        }
    }

    private static function log(Throwable $e): void
    {
        $dir = dirname(__DIR__, 2) . '/storage/logs';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
        @file_put_contents(
            $dir . '/db-' . date('Y-m-d') . '.log',
            '[' . date('H:i:s') . '] ' . $e->getMessage() . PHP_EOL,
            FILE_APPEND
        );
    }
}
