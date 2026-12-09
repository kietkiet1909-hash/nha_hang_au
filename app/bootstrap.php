<?php
declare(strict_types=1);

define('ROOT_PATH', dirname(__DIR__));

spl_autoload_register(static function (string $class): void {
    $prefix = 'App\\';
    if (str_starts_with($class, $prefix)) {
        $file = ROOT_PATH . '/app/' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
        if (is_file($file)) {
            require $file;
        }
    }
});

foreach ([ROOT_PATH . '/.env', ROOT_PATH . '/.env.local'] as $envFile) {
    if (!is_file($envFile) || !is_readable($envFile)) {
        continue;
    }
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [] as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#') || !str_contains($line, '=')) {
            continue;
        }
        [$key, $value] = explode('=', $line, 2);
        $key = trim($key);
        $value = trim(trim($value), "\"'");
        if (preg_match('/^[A-Z][A-Z0-9_]*$/', $key) === 1 && getenv($key) === false) {
            putenv($key . '=' . $value);
        }
    }
}

$base = rtrim((string) (getenv('APP_URL') ?: str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'))), '/');
define('BASE_URL', $base === '.' ? '' : $base);
define('APP_ENV', getenv('APP_ENV') ?: 'production');

date_default_timezone_set(getenv('APP_TIMEZONE') ?: 'Asia/Ho_Chi_Minh');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: strict-origin-when-cross-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');

if (session_status() !== PHP_SESSION_ACTIVE) {
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_name('bistro_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => BASE_URL !== '' ? BASE_URL . '/' : '/',
        'secure' => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require ROOT_PATH . '/app/Helpers/functions.php';
require ROOT_PATH . '/app/Helpers/i18n.php';

setLanguage(resolve_language(), !empty($_SESSION['language_explicit']));
