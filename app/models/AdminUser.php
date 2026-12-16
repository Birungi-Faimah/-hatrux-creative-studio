<?php
declare(strict_types=1);

namespace App\Models;

use App\Core\Database;
use App\Core\Session;
use Throwable;

/**
 * Admin users and session-based authentication.
 */
class AdminUser
{
    public static function attempt(string $email, string $password): bool
    {
        try {
            $user = Database::instance()->fetchOne(
                'SELECT * FROM admin_users WHERE email = :email AND is_active = 1 LIMIT 1',
                ['email' => strtolower(trim($email))]
            );
        } catch (Throwable) {
            return false;
        }

        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }

        Session::regenerate();
        Session::set('admin_id', (int) $user['id']);
        Session::set('admin_name', $user['name']);
        Session::set('admin_email', $user['email']);
        return true;
    }

    public static function check(): bool
    {
        return (bool) Session::get('admin_id');
    }

    public static function id(): ?int
    {
        $id = Session::get('admin_id');
        return $id ? (int) $id : null;
    }

    public static function name(): string
    {
        return (string) Session::get('admin_name', 'Admin');
    }

    public static function logout(): void
    {
        Session::forget('admin_id');
        Session::forget('admin_name');
        Session::forget('admin_email');
        Session::regenerate();
    }
}
