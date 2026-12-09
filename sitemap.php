<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Content-Type: application/xml; charset=utf-8');
$host = $_SERVER['HTTP_HOST'] ?? '';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
if (preg_match('/^[a-zA-Z0-9.-]+(?::[0-9]{1,5})?$/', $host) !== 1) {
    http_response_code(400);
    exit;
}
$origin = $scheme . '://' . $host . BASE_URL;
$routes = ['/', '/menu', '/about', '/contact', '/reservations/new'];
echo '<?xml version="1.0" encoding="UTF-8"?>' . PHP_EOL;
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">' . PHP_EOL;
foreach ($routes as $route) {
    $localized = [];
    foreach (getAvailableLanguages() as $language => $_name) {
        $localized[$language] = $origin . $route . '?lang=' . rawurlencode($language);
    }
    foreach (getAvailableLanguages() as $language => $_name) {
        $loc = $localized[$language];
        echo '  <url><loc>' . htmlspecialchars($loc, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>';
        foreach (getAvailableLanguages() as $alternate => $_alternateName) {
            $href = htmlspecialchars($localized[$alternate], ENT_XML1 | ENT_QUOTES, 'UTF-8');
            echo '<xhtml:link rel="alternate" hreflang="' . $alternate . '" href="' . $href . '"/>';
        }
        echo '<xhtml:link rel="alternate" hreflang="x-default" href="' . htmlspecialchars($origin . $route, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '"/>';
        echo '</url>' . PHP_EOL;
    }
}
echo '</urlset>' . PHP_EOL;
