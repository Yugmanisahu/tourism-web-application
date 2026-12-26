<?php
declare(strict_types=1);

/**
 * Returns a shared PDO database connection using prepared statements and exceptions.
 */
function get_db(): PDO
{
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $configPath = __DIR__ . '/config.php';
    $config = file_exists($configPath)
        ? require $configPath
        : require __DIR__ . '/config.example.php';

    $host = getenv('DB_HOST') ?: $config['db_host'];
    $port = getenv('DB_PORT') ?: (string) $config['db_port'];
    $name = getenv('DB_NAME') ?: $config['db_name'];
    $user = getenv('DB_USER') ?: $config['db_user'];
    $pass = getenv('DB_PASS') !== false ? getenv('DB_PASS') : $config['db_pass'];

    $dsn = sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $host, $port, $name);
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}

function app_config(): array
{
    static $cfg = null;
    if (is_array($cfg)) {
        return $cfg;
    }
    $configPath = __DIR__ . '/config.php';
    $cfg = file_exists($configPath)
        ? require $configPath
        : require __DIR__ . '/config.example.php';
    return $cfg;
}
