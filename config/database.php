<?php
declare(strict_types=1);

return [
    'host' => getenv('DB_HOST') ?: '127.0.0.1',
    'port' => getenv('DB_PORT') ?: '3307',
    'database' => getenv('DB_NAME') ?: 'maison_europe',
    'username' => getenv('DB_USER') ?: 'root',
];
