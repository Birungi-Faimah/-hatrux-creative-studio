<?php
declare(strict_types=1);

/**
 * Password helper for the admin account.
 *
 * Prints a bcrypt hash for the given password and (optionally) stores it
 * against an admin account.
 *
 * Usage:
 *   php scripts/make-password.php "MyNewPassword"
 *   php scripts/make-password.php "MyNewPassword" --email=admin@hatimuh.co.tz --apply
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

$root = dirname(__DIR__);
$argv = $_SERVER['argv'] ?? [];

$password = $argv[1] ?? '';
$options = [];

foreach (array_slice($argv, 2) as $arg) {
    if (!str_starts_with($arg, '--')) {
        continue;
    }
    $pair = substr($arg, 2);
    $pos = strpos($pair, '=');
    if ($pos === false) {
        $options[$pair] = true;
    } else {
        $options[substr($pair, 0, $pos)] = substr($pair, $pos + 1);
    }
}

if ($password === '') {
    fwrite(STDERR, "Usage: php scripts/make-password.php \"your-password\" [--email=...] [--apply]\n");
    exit(1);
}

$hash = password_hash($password, PASSWORD_BCRYPT);

fwrite(STDOUT, "Password hash:\n{$hash}\n");

if (empty($options['apply'])) {
    fwrite(STDOUT, "\nRe-run with --apply (and --email=...) to save it to the database.\n");
    exit(0);
}

$email = (string) ($options['email'] ?? 'admin@hatimuh.co.tz');
$config = require $root . '/config/database.php';

$dsn = sprintf(
    'mysql:host=%s;port=%s;dbname=%s;charset=%s',
    $config['host'],
    $config['port'],
    $config['name'],
    $config['charset']
);

try {
    $pdo = new PDO($dsn, $config['user'], $config['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    ]);

    $stmt = $pdo->prepare('UPDATE admin_users SET password_hash = :hash WHERE email = :email');
    $stmt->execute(['hash' => $hash, 'email' => $email]);

    if ($stmt->rowCount() === 0) {
        $exists = $pdo->prepare('SELECT id FROM admin_users WHERE email = :email');
        $exists->execute(['email' => $email]);
        if ($exists->fetchColumn()) {
            fwrite(STDOUT, "\nPassword updated for {$email} (same password as before).\n");
            exit(0);
        }
        fwrite(STDERR, "\nNo admin user found with email {$email}.\n");
        exit(1);
    }

    fwrite(STDOUT, "\nPassword updated for {$email}.\n");
} catch (PDOException $e) {
    fwrite(STDERR, "\nFAILED: " . $e->getMessage() . "\n");
    exit(1);
}
