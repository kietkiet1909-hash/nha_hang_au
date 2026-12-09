<?php
declare(strict_types=1);

function getAvailableLanguages(): array
{
    return ['vi' => 'Tiếng Việt', 'en' => 'English', 'ja' => '日本語'];
}

function getCurrentLanguage(): string
{
    return (string) ($_SESSION['lang'] ?? 'vi');
}

function setLanguage(string $lang, bool $explicit = false): void
{
    if (!array_key_exists($lang, getAvailableLanguages())) {
        $lang = 'vi';
    }
    $_SESSION['lang'] = $lang;
    setcookie('site_lang', $lang, [
        'expires' => time() + 60 * 60 * 24 * 365,
        'path' => BASE_URL !== '' ? BASE_URL . '/' : '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    if ($explicit) {
        setcookie('site_lang_explicit', '1', [
            'expires' => time() + 60 * 60 * 24 * 365,
            'path' => BASE_URL !== '' ? BASE_URL . '/' : '/',
            'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
    }
}

function resolve_language(): string
{
    if (isset($_GET['lang']) && array_key_exists((string) $_GET['lang'], getAvailableLanguages())) {
        $_SESSION['language_explicit'] = true;
        return (string) $_GET['lang'];
    }
    if (!empty($_SESSION['language_explicit']) && isset($_SESSION['lang'])) {
        return (string) $_SESSION['lang'];
    }
    if (($_COOKIE['site_lang_explicit'] ?? '') === '1' && isset($_COOKIE['site_lang'])
        && array_key_exists($_COOKIE['site_lang'], getAvailableLanguages())) {
        $_SESSION['language_explicit'] = true;
        return (string) $_COOKIE['site_lang'];
    }
    if (isset($_SESSION['user']['language']) && array_key_exists($_SESSION['user']['language'], getAvailableLanguages())) {
        return $_SESSION['user']['language'];
    }
    if (isset($_COOKIE['site_lang']) && array_key_exists($_COOKIE['site_lang'], getAvailableLanguages())) {
        return $_COOKIE['site_lang'];
    }
    $browser = strtolower(substr((string) ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''), 0, 2));
    return array_key_exists($browser, getAvailableLanguages()) ? $browser : 'vi';
}

function translations(string $lang): array
{
    static $cache = [];
    if (!isset($cache[$lang])) {
        $file = ROOT_PATH . '/languages/' . $lang . '.php';
        $cache[$lang] = is_file($file) ? require $file : [];
    }
    return $cache[$lang];
}

function __(string $key, array $params = []): string
{
    $value = translations(getCurrentLanguage())[$key] ?? translations('vi')[$key] ?? $key;
    foreach ($params as $name => $replacement) {
        $value = str_replace(':' . $name, htmlspecialchars((string) $replacement, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'), $value);
    }
    return $value;
}

function js_translations(): array
{
    return translations(getCurrentLanguage());
}
