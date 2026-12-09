<?php
declare(strict_types=1);

require __DIR__ . '/app/bootstrap.php';

header('Content-Type: text/plain; charset=utf-8');
$prefix = rtrim(BASE_URL, '/');
echo "User-agent: *\n";
echo "Disallow: {$prefix}/admin\n";
echo "Disallow: {$prefix}/account\n";
echo "Disallow: {$prefix}/login\n";
echo "Disallow: {$prefix}/register\n";
$host = $_SERVER['HTTP_HOST'] ?? '';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
if (preg_match('/^[a-zA-Z0-9.-]+(?::[0-9]{1,5})?$/', $host) === 1) {
    echo 'Sitemap: ' . $scheme . '://' . $host . $prefix . "/sitemap.xml\n";
}
