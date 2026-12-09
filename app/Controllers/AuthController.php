<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\Csrf;
use App\Models\UserModel;
use Throwable;

final class AuthController extends Controller
{
    public function loginForm(): void
    {
        $this->view('auth/login', ['pageTitle' => __('auth.login_title')]);
    }

    public function login(): void
    {
        Csrf::verify();
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $users = new UserModel(db());
        $failures = $users->loginFailures($email);
        $user = $failures < 8 ? $users->findByEmail($email) : null;

        if (!$user || $user['status'] !== 'active' || !password_verify($password, $user['password_hash'])) {
            $users->recordLoginFailure($email);
            flash('error', __('auth.invalid_credentials'));
            $this->redirect('/login');
        }

        $users->clearLoginFailures($email);
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'language' => $user['language'],
        ];
        if (empty($_SESSION['language_explicit']) && array_key_exists($user['language'], \getAvailableLanguages())) {
            \setLanguage($user['language']);
        }
        flash('success', __('auth.welcome_back'));
        $this->redirect($user['role'] === 'admin' ? '/admin' : '/account');
    }

    public function registerForm(): void
    {
        $this->view('auth/register', ['pageTitle' => __('auth.register_title')]);
    }

    public function register(): void
    {
        Csrf::verify();
        $name = trim((string) ($_POST['name'] ?? ''));
        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');
        $confirmation = (string) ($_POST['password_confirmation'] ?? '');
        $error = null;
        if (mb_strlen($name) < 2 || mb_strlen($name) > 120) {
            $error = __('auth.invalid_name');
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 190) {
            $error = __('auth.invalid_email');
        } elseif (strlen($password) < 10 || strlen($password) > 72) {
            $error = __('auth.password_length');
        } elseif ($password !== $confirmation) {
            $error = __('auth.password_mismatch');
        } else {
            try {
                $users = new UserModel(db());
                if ($users->emailExists($email)) {
                    $error = __('auth.email_taken');
                } else {
                    $id = $users->create($name, $email, $password);
                    session_regenerate_id(true);
                    $_SESSION['user'] = [
                        'id' => $id, 'name' => $name, 'email' => mb_strtolower($email),
                        'role' => 'customer', 'language' => getCurrentLanguage(),
                    ];
                    flash('success', __('auth.register_success'));
                    $this->redirect('/account');
                }
            } catch (Throwable $exception) {
                error_log('Registration failed: ' . $exception->getMessage());
                $error = __('common.generic_error');
            }
        }
        $this->view('auth/register', ['pageTitle' => __('auth.register_title'), 'formError' => $error]);
    }

    public function logout(): void
    {
        Csrf::verify();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $params['path'], '', $params['secure'], $params['httponly']);
        }
        session_destroy();
        redirect_to('/');
    }

    public function forgotForm(): void
    {
        $this->view('auth/forgot', ['pageTitle' => __('auth.forgot_title')]);
    }

    public function forgot(): void
    {
        Csrf::verify();
        $email = trim((string) ($_POST['email'] ?? ''));
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $user = (new UserModel(db()))->findByEmail($email);
            if ($user && $user['status'] === 'active') {
                $token = bin2hex(random_bytes(32));
                $statement = db()->prepare(
                    'INSERT INTO password_resets (user_id, token_hash, expires_at)
                     VALUES (:user_id, :token_hash, DATE_ADD(NOW(), INTERVAL 30 MINUTE))'
                );
                $statement->execute([':user_id' => $user['id'], ':token_hash' => hash('sha256', $token)]);
                if (APP_ENV === 'development') {
                    $directory = ROOT_PATH . '/storage/logs';
                    if (!is_dir($directory) && !mkdir($directory, 0700, true) && !is_dir($directory)) {
                        throw new \RuntimeException('Cannot create reset-link log directory.');
                    }
                    $link = url('reset-password') . '?token=' . rawurlencode($token);
                    file_put_contents($directory . '/reset-links.log', date(DATE_ATOM) . ' ' . $link . PHP_EOL, FILE_APPEND | LOCK_EX);
                }
            }
        }
        flash('success', __('auth.reset_request_sent'));
        $this->redirect('/forgot-password');
    }

    public function resetForm(): void
    {
        $this->view('auth/reset', ['pageTitle' => __('auth.reset_title'), 'token' => (string) ($_GET['token'] ?? '')]);
    }

    public function reset(): void
    {
        Csrf::verify();
        $token = (string) ($_POST['token'] ?? '');
        $password = (string) ($_POST['password'] ?? '');
        if (strlen($token) !== 64 || strlen($password) < 10 || strlen($password) > 72
            || $password !== (string) ($_POST['password_confirmation'] ?? '')) {
            flash('error', __('auth.reset_invalid'));
            $this->redirect('/forgot-password');
        }
        $connection = db();
        $connection->beginTransaction();
        try {
            $statement = $connection->prepare(
                'SELECT id, user_id FROM password_resets
                 WHERE token_hash = :token_hash AND expires_at > NOW() AND used_at IS NULL
                 LIMIT 1 FOR UPDATE'
            );
            $statement->execute([':token_hash' => hash('sha256', $token)]);
            $reset = $statement->fetch();
            if (!$reset) {
                $connection->rollBack();
                flash('error', __('auth.reset_invalid'));
                $this->redirect('/forgot-password');
            }
            (new UserModel($connection))->updatePassword((int) $reset['user_id'], $password);
            $consume = $connection->prepare('UPDATE password_resets SET used_at = NOW() WHERE id = :id AND used_at IS NULL');
            $consume->execute([':id' => $reset['id']]);
            if ($consume->rowCount() !== 1) {
                throw new \RuntimeException('Password reset token was already consumed.');
            }
            $connection->commit();
        } catch (\Throwable $exception) {
            if ($connection->inTransaction()) {
                $connection->rollBack();
            }
            error_log('Password reset failed: ' . $exception->getMessage());
            flash('error', __('common.generic_error'));
            $this->redirect('/forgot-password');
        }
        flash('success', __('auth.password_reset_success'));
        $this->redirect('/login');
    }
}
