<?php
declare(strict_types=1);

/**
 * Database installer.
 *
 * Creates the `hatimuh` database, applies database/schema.sql and
 * database/seeds/seed.sql. Safe to run repeatedly.
 *
 * Usage:
 *   php scripts/setup-db.php
 *   php scripts/setup-db.php --fresh
 *   php scripts/setup-db.php --host=127.0.0.1 --port=3306 --user=root --pass=secret --name=hatimuh
 *
 * Defaults come from config/database.php (which honours DB_HOST, DB_PORT,
 * DB_NAME, DB_USER and DB_PASS environment variables).
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit("This script can only be run from the command line.\n");
}

$root = dirname(__DIR__);

/* --------------------------------------------------------------------- */
/* Options                                                                */
/* --------------------------------------------------------------------- */

$options = [];
foreach (array_slice($argv, 1) as $arg) {
    if ($arg === '--fresh') {
        $options['fresh'] = true;
        continue;
    }
    if ($arg === '--dry-run') {
        $options['dry-run'] = true;
        continue;
    }
    if (str_starts_with($arg, '--')) {
        $pair = substr($arg, 2);
        $pos = strpos($pair, '=');
        if ($pos === false) {
            $options[$pair] = true;
        } else {
            $options[substr($pair, 0, $pos)] = substr($pair, $pos + 1);
        }
    }
}

$config = require $root . '/config/database.php';

$host = (string) ($options['host'] ?? $config['host']);
$port = (string) ($options['port'] ?? $config['port']);
$name = (string) ($options['name'] ?? $config['name']);
$user = (string) ($options['user'] ?? $config['user']);
$pass = (string) ($options['pass'] ?? $config['pass']);

/* --------------------------------------------------------------------- */
/* Helpers                                                                */
/* --------------------------------------------------------------------- */

function out(string $message): void
{
    fwrite(STDOUT, $message . PHP_EOL);
}

/**
 * Split a SQL file into individual statements, ignoring separators that sit
 * inside quoted strings, backticks or comments.
 *
 * @return array<int, string>
 */
function splitStatements(string $sql): array
{
    $statements = [];
    $buffer = '';
    $length = strlen($sql);

    $inSingle = false;
    $inDouble = false;
    $inBacktick = false;
    $inLineComment = false;
    $inBlockComment = false;

    for ($i = 0; $i < $length; $i++) {
        $char = $sql[$i];
        $next = $i + 1 < $length ? $sql[$i + 1] : '';

        if ($inLineComment) {
            if ($char === "\n") {
                $inLineComment = false;
                $buffer .= $char;
            }
            continue;
        }

        if ($inBlockComment) {
            if ($char === '*' && $next === '/') {
                $inBlockComment = false;
                $i++;
            }
            continue;
        }

        if (!$inSingle && !$inDouble && !$inBacktick) {
            if ($char === '-' && $next === '-' && ($i + 2 >= $length || ctype_space($sql[$i + 2]))) {
                $inLineComment = true;
                $i++;
                continue;
            }
            if ($char === '#') {
                $inLineComment = true;
                continue;
            }
            if ($char === '/' && $next === '*') {
                $inBlockComment = true;
                $i++;
                continue;
            }
        }

        if ($char === '\\' && ($inSingle || $inDouble)) {
            $buffer .= $char . $next;
            $i++;
            continue;
        }

        if ($char === "'" && !$inDouble && !$inBacktick) {
            $inSingle = !$inSingle;
            $buffer .= $char;
            continue;
        }

        if ($char === '"' && !$inSingle && !$inBacktick) {
            $inDouble = !$inDouble;
            $buffer .= $char;
            continue;
        }

        if ($char === '`' && !$inSingle && !$inDouble) {
            $inBacktick = !$inBacktick;
            $buffer .= $char;
            continue;
        }

        if ($char === ';' && !$inSingle && !$inDouble && !$inBacktick) {
            $trimmed = trim($buffer);
            if ($trimmed !== '') {
                $statements[] = $trimmed;
            }
            $buffer = '';
            continue;
        }

        $buffer .= $char;
    }

    $trimmed = trim($buffer);
    if ($trimmed !== '') {
        $statements[] = $trimmed;
    }

    return $statements;
}

/**
 * Run every statement of a SQL file.
 */
function applyFile(PDO $pdo, string $file): int
{
    if (!is_file($file)) {
        throw new RuntimeException('SQL file not found: ' . $file);
    }

    $sql = (string) file_get_contents($file);
    $count = 0;

    foreach (splitStatements($sql) as $statement) {
        $pdo->exec($statement);
        $count++;
    }

    return $count;
}

/* --------------------------------------------------------------------- */
/* Run                                                                    */
/* --------------------------------------------------------------------- */

out('Hatimuh database setup');
out('-----------------------');
out("Host      : {$host}:{$port}");
out("Database  : {$name}");
out("User      : {$user}");
out('Password  : ' . ($pass === '' ? '(empty)' : '********'));
out('');

try {
    if (isset($options['dry-run'])) {
        foreach (['database/schema.sql', 'database/seeds/seed.sql'] as $file) {
            $statements = splitStatements((string) file_get_contents($root . '/' . $file));
            out($file . ': ' . count($statements) . ' statements');
            foreach ($statements as $statement) {
                out('  - ' . (strlen($statement) > 90 ? substr($statement, 0, 90) . '…' : $statement));
            }
        }
        exit(0);
    }

    $dsn = sprintf('mysql:host=%s;port=%s;charset=%s', $host, $port, $config['charset']);

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    $serverVersion = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
    out('Connected to MySQL ' . $serverVersion);
    out('');

    if (isset($options['fresh'])) {
        $pdo->exec("DROP DATABASE IF EXISTS `{$name}`");
        out("Dropped database `{$name}` (--fresh)");
    }

    $applied = applyFile($pdo, $root . '/database/schema.sql');
    out("Schema applied  : {$applied} statements");

    $seeded = applyFile($pdo, $root . '/database/seeds/seed.sql');
    out("Seed applied    : {$seeded} statements");
    out('');

    $tables = $pdo->query("SHOW TABLES FROM `{$name}`")->fetchAll(PDO::FETCH_COLUMN);

    out('Table row counts');
    out('----------------');
    foreach ($tables as $table) {
        $count = (int) $pdo->query("SELECT COUNT(*) FROM `{$table}`")->fetchColumn();
        out(sprintf('  %-14s %d', $table, $count));
    }
    out('');
    out('Done. Start the app and visit the site.');
} catch (PDOException $e) {
    out('');
    out('FAILED: ' . $e->getMessage());
    out('');
    out('Checklist:');
    out('  1. WampServer is running (tray icon green).');
    out('  2. MySQL service is on (WampServer tray > MySQL > Start).');
    out('  3. Credentials match: try --user=root --pass=(empty).');
    out('  4. Port is ' . $port . ' (WampServer tray > MySQL > Port).');
    exit(1);
} catch (Throwable $e) {
    out('');
    out('FAILED: ' . $e->getMessage());
    exit(1);
}
