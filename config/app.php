<?php

declare(strict_types=1);

// Load .env file
$envFile = dirname(__DIR__) . '/.env';
if (file_exists($envFile)) {
    $dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
    $dotenv->load();
}

// Application constants
define('APP_NAME',    $_ENV['APP_NAME']    ?? 'MES Future Academy');
define('APP_URL',     rtrim($_ENV['APP_URL'] ?? 'http://localhost', '/'));
define('APP_ENV',     $_ENV['APP_ENV']     ?? 'production');
define('APP_DEBUG',   filter_var($_ENV['APP_DEBUG'] ?? false, FILTER_VALIDATE_BOOLEAN));

// Database constants
define('DB_DRIVER',      $_ENV['DB_DRIVER']      ?? 'mysql');
define('DB_SQLITE_PATH', $_ENV['DB_SQLITE_PATH'] ?? dirname(__DIR__) . '/database/mes.db');
define('DB_HOST',        $_ENV['DB_HOST']        ?? 'localhost');
define('DB_PORT',        $_ENV['DB_PORT']        ?? '3306');
define('DB_NAME',        $_ENV['DB_NAME']        ?? 'mes_future_academy');
define('DB_USER',        $_ENV['DB_USER']        ?? 'root');
define('DB_PASS',        $_ENV['DB_PASS']        ?? '');

// Google OAuth constants
define('GOOGLE_CLIENT_ID',     $_ENV['GOOGLE_CLIENT_ID']     ?? '');
define('GOOGLE_CLIENT_SECRET', $_ENV['GOOGLE_CLIENT_SECRET'] ?? '');

// Admin email(s) — comma-separated for multiple admins
define('ADMIN_EMAIL', $_ENV['ADMIN_EMAIL'] ?? '');

// Gemini API
define('GEMINI_API_KEY', $_ENV['GEMINI_API_KEY'] ?? '');

// Paths
define('ROOT_PATH',   dirname(__DIR__));
define('SRC_PATH',    ROOT_PATH . '/src');
define('VIEWS_PATH',  SRC_PATH . '/Views');
define('PUBLIC_PATH', ROOT_PATH . '/public');

// Error reporting
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
}

// Security headers
if (!headers_sent()) {
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
}

// Session configuration
$isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? 80) == 443);

ini_set('session.cookie_httponly', '1');
ini_set('session.use_strict_mode', '1');
ini_set('session.cookie_samesite', 'Lax');
ini_set('session.cookie_secure', $isHttps ? '1' : '0');
ini_set('session.gc_maxlifetime', '7200');

if (!session_id()) {
    session_start();
}
