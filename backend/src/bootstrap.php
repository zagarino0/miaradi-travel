<?php
declare(strict_types=1);

/**
 * Shared backend bootstrap.
 * Production secrets must be provided through the hosting environment,
 * not committed to the repository.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    $isHttps = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'httponly' => true,
        'secure' => $isHttps,
        'samesite' => 'Lax',
        'path' => '/',
    ]);
    session_start();
}

header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('X-Frame-Options: DENY');

function app_env(string $name, ?string $default = null): ?string
{
    $value = getenv($name);

    if ($value !== false) {
        return $value;
    }

   $configFile = dirname(__DIR__, 2) . '/miaradi-local-config.php';

    if (is_file($configFile)) {
        $config = require $configFile;

        if (is_array($config) && array_key_exists($name, $config)) {
            return (string) $config[$name];
        }
    }

    // OVH production/test setup can keep mail and API credentials out of the
    // repository while retaining the existing DB config file in the site root.
    $privateConfig = dirname(__DIR__, 3) . '/miaradi-local-config.php';
    if (is_file($privateConfig)) {
        $config = require $privateConfig;
        if (is_array($config) && array_key_exists($name, $config)) {
            return (string) $config[$name];
        }
    }

    return $default;
}

function database_connection(): PDO
{
    static $pdo = null;

    if ($pdo instanceof PDO) {
        return $pdo;
    }

    $host = app_env('DB_HOST');
    $name = app_env('DB_NAME');
    $user = app_env('DB_USER');
    $password = app_env('DB_PASSWORD');
    $port = app_env('DB_PORT', '3306');

    if (!$host || !$name || !$user || $password === null) {
        throw new RuntimeException('Database configuration is incomplete.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4',
        $host,
        $port,
        $name
    );

    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    return $pdo;
}
