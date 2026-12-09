<?php
declare(strict_types=1);

$_SERVER['SCRIPT_NAME'] = '/nha-hang-au/index.php';
$_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'vi-VN,vi;q=0.9';
require dirname(__DIR__) . '/app/bootstrap.php';

$checks = 0;
$check = static function (bool $condition, string $message) use (&$checks): void {
    $checks++;
    if (!$condition) {
        throw new RuntimeException($message);
    }
};

$languages = getAvailableLanguages();
$check(array_keys($languages) === ['vi', 'en', 'ja'], 'Supported languages are not configured.');
$dictionaryKeys = [];
foreach (array_keys($languages) as $language) {
    $dictionaryKeys[$language] = array_keys(translations($language));
    sort($dictionaryKeys[$language]);
}
$check($dictionaryKeys['vi'] === $dictionaryKeys['en'] && $dictionaryKeys['vi'] === $dictionaryKeys['ja'], 'Translation dictionaries have inconsistent keys.');

setLanguage('en');
$check(str_contains(__('site.home_title'), 'Restaurant'), 'English translation did not load.');
setLanguage('ja');
$check(__('nav.menu') === 'メニュー', 'Japanese translation did not load.');
setLanguage('unsupported');
$check(getCurrentLanguage() === 'vi' && __('nav.menu') === 'Thực đơn', 'Unsupported language did not fall back to Vietnamese.');
$originalSession = $_SESSION;
$originalCookie = $_COOKIE;
$originalGet = $_GET;
$_SESSION = ['user' => ['language' => 'en']];
$_COOKIE = ['site_lang' => 'ja', 'site_lang_explicit' => '1'];
$_GET = [];
$check(resolve_language() === 'ja', 'An explicit device language did not take priority over the account language.');
$_COOKIE['site_lang_explicit'] = '';
$check(resolve_language() === 'en', 'Account language did not take priority over a non-explicit cookie.');
$_SESSION = $originalSession;
$_COOKIE = $originalCookie;
$_GET = $originalGet;

$safeText = __('common.copyright', ['year' => '<script>alert(1)</script>']);
$check(!str_contains($safeText, '<script>') && str_contains($safeText, '&lt;script&gt;'), 'Translation parameters are not HTML-escaped.');
$check(e('" onmouseover="alert(1)') === '&quot; onmouseover=&quot;alert(1)', 'HTML escaping helper failed.');
$check(password_verify('a-secure-demo-password', password_hash('a-secure-demo-password', PASSWORD_DEFAULT)), 'Password hash verification failed.');

$schema = file_get_contents(dirname(__DIR__) . '/database/database.sql');
$schemaTables = [];
foreach (['users', 'categories', 'category_translations', 'menu_items', 'menu_item_translations', 'reservations', 'login_attempts', 'password_resets'] as $table) {
    $check(preg_match('/CREATE TABLE IF NOT EXISTS ' . preg_quote($table, '/') . '\b/i', $schema) === 1, 'Missing database table: ' . $table);
    $schemaTables[$table] = true;
}
$modelTables = [];
foreach (glob(dirname(__DIR__) . '/app/Models/*.php') as $modelFile) {
    preg_match_all('/\b(?:FROM|JOIN|INTO)\s+([a-z_][a-z0-9_]*)/i', file_get_contents($modelFile), $matches);
    foreach ($matches[1] as $table) {
        $modelTables[$table] = true;
    }
}
$unknownTables = array_diff(array_keys($modelTables), array_keys($schemaTables));
$check($unknownTables === [], 'Model SQL references unknown tables: ' . implode(', ', $unknownTables));

$routeSource = file_get_contents(dirname(__DIR__) . '/routes/web.php');
preg_match_all("~->(?:get|post)\\('([^']+)'~", $routeSource, $routeMatches);
$routes = array_fill_keys($routeMatches[1], true);
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__) . '/resources/views')) as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    preg_match_all("~url\\('([^']+)'~", file_get_contents($file->getPathname()), $linkMatches);
    foreach ($linkMatches[1] as $path) {
        $check(isset($routes[$path]), 'View links to an unregistered route: ' . $path);
    }
}
$viewKeys = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator(dirname(__DIR__) . '/resources/views')) as $file) {
    if (!$file->isFile() || $file->getExtension() !== 'php') {
        continue;
    }
    preg_match_all('~__\(\s*[\'"]([^\'"]+)[\'"]~', file_get_contents($file->getPathname()), $matches);
    foreach ($matches[1] as $key) {
        if (!str_ends_with($key, '_')) {
            $viewKeys[$key] = true;
        }
    }
}
$missingViewKeys = array_diff(array_keys($viewKeys), array_keys(translations('vi')));
$check($missingViewKeys === [], 'View translation keys are missing: ' . implode(', ', $missingViewKeys));
foreach (['variables.css', 'style.css', 'components.css', 'responsive.css', 'admin.css'] as $stylesheet) {
    $check(is_file(dirname(__DIR__) . '/public/assets/css/' . $stylesheet), 'Missing stylesheet: ' . $stylesheet);
}
foreach (['main.js', 'auth.js', 'admin.js'] as $script) {
    $check(is_file(dirname(__DIR__) . '/public/assets/js/' . $script), 'Missing JavaScript file: ' . $script);
}

$viewCases = [
    'pages/home' => ['pageTitle' => __('site.home_title')],
    'pages/menu' => ['pageTitle' => __('site.menu_title')],
    'pages/about' => ['pageTitle' => __('site.about_title')],
    'pages/contact' => ['pageTitle' => __('site.contact_title')],
    'pages/reservation' => ['pageTitle' => __('reservation.page_title')],
    'auth/login' => ['pageTitle' => __('auth.login_title')],
    'auth/register' => ['pageTitle' => __('auth.register_title')],
    'auth/forgot' => ['pageTitle' => __('auth.forgot_title')],
    'auth/reset' => ['pageTitle' => __('auth.reset_title'), 'token' => str_repeat('a', 64)],
    'errors/404' => ['pageTitle' => __('errors.not_found_title')],
];
$_SESSION['user'] = [
    'id' => 1, 'name' => 'Quality Test', 'email' => 'quality@example.test',
    'role' => 'customer', 'language' => 'vi',
];
$viewCases['account/profile'] = ['pageTitle' => __('account.title')];
$viewCases['admin/menu'] = [
    'pageTitle' => __('admin.menu_management'),
];
$viewCases['admin/reservations'] = [
    'pageTitle' => __('admin.reservations'),
];
foreach ($viewCases as $view => $data) {
    ob_start();
    set_error_handler(static function (int $severity, string $message, string $file, int $line): never {
        throw new ErrorException($message, 0, $severity, $file, $line);
    }, E_WARNING | E_NOTICE);
    try {
        render($view, $data);
        $html = (string) ob_get_clean();
    } finally {
        restore_error_handler();
        if (ob_get_level() > 0) {
            ob_end_clean();
        }
    }
    $check(str_starts_with($html, '<!DOCTYPE html>'), 'View did not render a complete HTML document: ' . $view);
    $check(str_contains($html, '<meta name="viewport"'), 'View is missing responsive metadata: ' . $view);
}

fwrite(STDOUT, "Quality checks passed: {$checks}\n");
