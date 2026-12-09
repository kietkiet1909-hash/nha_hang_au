<?php
declare(strict_types=1);

namespace App\Middleware;

final class Auth
{
    public static function requireUser(): void
    {
        if (current_user() === null) {
            flash('error', __('auth.login_required'));
            redirect_to('/login');
        }
    }

    public static function requireAdmin(): void
    {
        if (current_user() === null) {
            flash('error', __('auth.login_required'));
            redirect_to('/login');
        }
        if (!is_admin()) {
            http_response_code(403);
            render('errors/403', ['pageTitle' => __('errors.forbidden_title')]);
            exit;
        }
    }
}
