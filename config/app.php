<?php
declare(strict_types=1);

return [
    'name' => getenv('APP_NAME') ?: 'Maison Europe',
    'timezone' => getenv('APP_TIMEZONE') ?: 'Asia/Ho_Chi_Minh',
    'currency' => getenv('APP_CURRENCY') ?: 'VND',
];
