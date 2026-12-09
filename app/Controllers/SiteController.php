<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\MenuModel;

final class SiteController extends Controller
{
    public function home(): void
    {
        $menu = new MenuModel(db());
        $this->view('pages/home', [
            'pageTitle' => __('site.home_title'),
            'description' => __('site.home_description'),
            'featured' => $menu->featured(),
        ]);
    }

    public function menu(): void
    {
        $menu = new MenuModel(db());
        $category = filter_input(INPUT_GET, 'category', FILTER_VALIDATE_INT) ?: null;
        $this->view('pages/menu', [
            'pageTitle' => __('site.menu_title'),
            'items' => $menu->list($category),
            'categories' => $menu->categories(),
            'selectedCategory' => $category,
        ]);
    }

    public function about(): void
    {
        $this->view('pages/about', ['pageTitle' => __('site.about_title')]);
    }

    public function contact(): void
    {
        $this->view('pages/contact', ['pageTitle' => __('site.contact_title')]);
    }

    public function health(): void
    {
        header('Content-Type: application/json; charset=utf-8');
        try {
            db()->query('SELECT 1');
            echo json_encode(['status' => 'ok', 'database' => 'connected'], JSON_THROW_ON_ERROR);
        } catch (\Throwable $exception) {
            error_log('Health check failed: ' . $exception->getMessage());
            http_response_code(503);
            echo json_encode(['status' => 'error'], JSON_THROW_ON_ERROR);
        }
    }
}
