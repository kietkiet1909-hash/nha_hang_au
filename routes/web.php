<?php
declare(strict_types=1);

use App\Controllers\AccountController;
use App\Controllers\AdminController;
use App\Controllers\AuthController;
use App\Controllers\ReservationController;
use App\Controllers\SiteController;
use App\Core\Router;

return static function (Router $router): void {
    $router->get('/', [SiteController::class, 'home']);
    $router->get('/menu', [SiteController::class, 'menu']);
    $router->get('/about', [SiteController::class, 'about']);
    $router->get('/contact', [SiteController::class, 'contact']);
    $router->get('/login', [AuthController::class, 'loginForm']);
    $router->post('/login', [AuthController::class, 'login']);
    $router->get('/register', [AuthController::class, 'registerForm']);
    $router->post('/register', [AuthController::class, 'register']);
    $router->post('/logout', [AuthController::class, 'logout']);
    $router->get('/forgot-password', [AuthController::class, 'forgotForm']);
    $router->post('/forgot-password', [AuthController::class, 'forgot']);
    $router->get('/reset-password', [AuthController::class, 'resetForm']);
    $router->post('/reset-password', [AuthController::class, 'reset']);
    $router->get('/reservations/new', [ReservationController::class, 'form']);
    $router->post('/reservations', [ReservationController::class, 'create']);
    $router->get('/account', [AccountController::class, 'profile']);
    $router->post('/account', [AccountController::class, 'update']);
    $router->post('/account/password', [AccountController::class, 'changePassword']);
    $router->get('/admin', [AdminController::class, 'dashboard']);
    $router->get('/admin/menu', [AdminController::class, 'menu']);
    $router->post('/admin/menu/save', [AdminController::class, 'saveMenu']);
    $router->post('/admin/menu/delete', [AdminController::class, 'deleteMenu']);
    $router->get('/admin/reservations', [AdminController::class, 'reservations']);
    $router->post('/admin/reservations/status', [AdminController::class, 'updateReservation']);
    $router->get('/health', [SiteController::class, 'health']);
};
