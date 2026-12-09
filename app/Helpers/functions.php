<?php
declare(strict_types=1);

use App\Core\Database;

function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    return BASE_URL . ($path === '' ? '/' : '/' . ltrim($path, '/'));
}

function asset(string $path): string
{
    return url('public/assets/' . ltrim($path, '/'));
}

function app_path(): string
{
    $uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    $base = BASE_URL;
    if ($base !== '' && str_starts_with($uriPath, $base)) {
        $uriPath = substr($uriPath, strlen($base)) ?: '/';
    }
    return '/' . trim($uriPath, '/');
}

function redirect_to(string $path): never
{
    header('Location: ' . url($path), true, 303);
    exit;
}

function render(string $template, array $data = []): void
{
    extract($data, EXTR_SKIP);
    $viewFile = ROOT_PATH . '/resources/views/' . $template . '.php';
    if (!is_file($viewFile)) {
        throw new RuntimeException('View not found: ' . $template);
    }
    require ROOT_PATH . '/resources/views/layouts/header.php';
    require $viewFile;
    require ROOT_PATH . '/resources/views/layouts/footer.php';
}

function db(): PDO
{
    return Database::connection();
}

function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

function take_flash(): ?array
{
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : null;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_admin(): bool
{
    return (current_user()['role'] ?? '') === 'admin';
}
