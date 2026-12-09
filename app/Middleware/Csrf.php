<?php
declare(strict_types=1);

namespace App\Middleware;

final class Csrf
{
    public static function token(): string
    {
        if (!isset($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function verify(): void
    {
        $submitted = (string) ($_POST['_csrf'] ?? '');
        if ($submitted === '' || !hash_equals(self::token(), $submitted)) {
            http_response_code(419);
            render('errors/419', ['pageTitle' => __('errors.session_expired')]);
            exit;
        }
    }
}
