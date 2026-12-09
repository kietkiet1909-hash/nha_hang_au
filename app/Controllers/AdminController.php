<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\Auth;
use App\Middleware\Csrf;
use App\Models\MenuModel;
use App\Models\ReservationModel;
use Throwable;

final class AdminController extends Controller
{
    public function dashboard(): void
    {
        Auth::requireAdmin();
        $counts = (new ReservationModel(db()))->countByStatus();
        $this->view('admin/dashboard', [
            'pageTitle' => __('admin.dashboard'),
            'counts' => array_column($counts, 'total', 'status'),
            'recent' => (new ReservationModel(db()))->latest(5),
            'menuCount' => (new MenuModel(db()))->countAvailable(),
        ]);
    }

    public function menu(): void
    {
        Auth::requireAdmin();
        $model = new MenuModel(db());
        $edit = isset($_GET['edit']) ? $model->find((int) $_GET['edit']) : null;
        if ($edit) {
            $edit['translations'] = $model->translations((int) $edit['id']);
        }
        $categories = $model->adminCategories();
        $this->view('admin/menu', [
            'pageTitle' => __('admin.menu_management'),
            'items' => $model->adminList(),
            'categories' => $categories,
            'editItem' => $edit,
        ]);
    }

    public function saveMenu(): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT) ?: null;
        $category = filter_var($_POST['category_id'] ?? null, FILTER_VALIDATE_INT);
        $name = trim((string) ($_POST['name'] ?? ''));
        $description = trim((string) ($_POST['description'] ?? ''));
        $price = filter_var($_POST['price'] ?? null, FILTER_VALIDATE_INT);
        $rawTranslations = $_POST['translation'] ?? [];
        $rawTranslations = is_array($rawTranslations) ? $rawTranslations : [];
        $translations = [];
        foreach (['en', 'ja'] as $language) {
            $values = $rawTranslations[$language] ?? [];
            $values = is_array($values) ? $values : [];
            $translations[$language] = [
                'name' => trim(is_string($values['name'] ?? null) ? $values['name'] : ''),
                'description' => trim(is_string($values['description'] ?? null) ? $values['description'] : ''),
            ];
        }
        if ($category === false || $category < 1 || $name === '' || mb_strlen($name) > 160
            || mb_strlen($description) > 1000 || $price === false || $price < 0 || $price > 100000000) {
            flash('error', __('admin.invalid_menu_item'));
            $this->redirect('/admin/menu');
        }
        foreach ($translations as $translation) {
            if (mb_strlen($translation['name']) > 160 || mb_strlen($translation['description']) > 1000) {
                flash('error', __('admin.invalid_menu_item'));
                $this->redirect('/admin/menu');
            }
        }
        try {
            (new MenuModel(db()))->save($id, [
                'category_id' => $category, 'name' => $name, 'description' => $description,
                'price' => $price, 'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'is_available' => isset($_POST['is_available']) ? 1 : 0, 'translations' => $translations,
            ]);
            flash('success', __('admin.menu_saved'));
        } catch (Throwable $exception) {
            error_log('Menu save failed: ' . $exception->getMessage());
            flash('error', __('common.generic_error'));
        }
        $this->redirect('/admin/menu');
    }

    public function deleteMenu(): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if ($id === false || $id < 1) {
            flash('error', __('admin.invalid_menu_item'));
            $this->redirect('/admin/menu');
        }
        try {
            if ((new MenuModel(db()))->delete($id)) {
                flash('success', __('admin.menu_deleted'));
            } else {
                flash('error', __('admin.invalid_menu_item'));
            }
        } catch (Throwable $exception) {
            error_log('Menu delete failed: ' . $exception->getMessage());
            flash('error', __('admin.menu_delete_error'));
        }
        $this->redirect('/admin/menu');
    }

    public function reservations(): void
    {
        Auth::requireAdmin();
        $rawSearch = $_GET['q'] ?? '';
        $search = mb_substr(trim(is_string($rawSearch) ? $rawSearch : ''), 0, 100);
        $rawStatus = $_GET['status'] ?? '';
        $status = is_string($rawStatus) ? $rawStatus : '';
        if (!in_array($status, ['', 'pending', 'confirmed', 'completed', 'cancelled'], true)) {
            $status = '';
        }
        $rawPage = $_GET['page'] ?? 1;
        $page = filter_var(is_scalar($rawPage) ? $rawPage : 1, FILTER_VALIDATE_INT);
        $page = $page === false ? 1 : max(1, $page);
        $result = (new ReservationModel(db()))->paginateAdmin($page, $search, $status);
        $page = $result['page'];
        $this->view('admin/reservations', [
            'pageTitle' => __('admin.reservations'),
            'reservations' => $result['rows'],
            'search' => $search,
            'selectedStatus' => $status,
            'page' => $page,
            'totalPages' => $result['total_pages'],
        ]);
    }

    public function updateReservation(): void
    {
        Auth::requireAdmin();
        Csrf::verify();
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $status = (string) ($_POST['status'] ?? '');
        if ($id === false || $id < 1 || !in_array($status, ['confirmed', 'completed', 'cancelled'], true)) {
            flash('error', __('admin.invalid_reservation'));
            $this->redirect('/admin/reservations');
        }
        if ((new ReservationModel(db()))->updateStatus($id, $status)) {
            flash('success', __('admin.reservation_updated'));
        } else {
            flash('error', __('admin.invalid_reservation'));
        }
        $this->redirect('/admin/reservations');
    }
}
