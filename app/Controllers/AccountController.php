<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\Auth;
use App\Middleware\Csrf;
use App\Models\UserModel;

final class AccountController extends Controller
{
    public function profile(): void
    {
        Auth::requireUser();
        $this->view('account/profile', ['pageTitle' => __('account.title')]);
    }

    public function update(): void
    {
        Auth::requireUser();
        Csrf::verify();
        $name = trim((string) ($_POST['name'] ?? ''));
        $language = (string) ($_POST['language'] ?? '');
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120 || !array_key_exists($language, \getAvailableLanguages())) {
            flash('error', __('account.invalid_profile'));
            $this->redirect('/account');
        }
        (new UserModel(db()))->updateProfile((int) current_user()['id'], $name, $language);
        $_SESSION['user']['name'] = $name;
        $_SESSION['user']['language'] = $language;
        $_SESSION['language_explicit'] = true;
        \setLanguage($language, true);
        flash('success', __('account.saved'));
        $this->redirect('/account');
    }

    public function changePassword(): void
    {
        Auth::requireUser();
        Csrf::verify();
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');
        $users = new UserModel(db());
        $user = $users->findByEmail((string) current_user()['email']);
        if (!$user || !password_verify($current, $user['password_hash']) || strlen($new) < 10
            || strlen($new) > 72 || $new !== $confirmation) {
            flash('error', __('account.password_change_error'));
            $this->redirect('/account');
        }
        $users->updatePassword((int) current_user()['id'], $new);
        session_regenerate_id(true);
        flash('success', __('account.password_changed'));
        $this->redirect('/account');
    }
}
