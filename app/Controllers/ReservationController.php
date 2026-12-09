<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Middleware\Csrf;
use App\Models\ReservationModel;
use App\Services\ReservationService;
use InvalidArgumentException;
use Throwable;

final class ReservationController extends Controller
{
    public function form(): void
    {
        $this->view('pages/reservation', ['pageTitle' => __('reservation.page_title')]);
    }

    public function create(): void
    {
        Csrf::verify();
        try {
            $id = (new ReservationService(new ReservationModel(db())))->book($_POST, current_user());
            flash('success', __('reservation.success', ['id' => $id]));
            $this->redirect('/');
        } catch (InvalidArgumentException $exception) {
            $this->view('pages/reservation', [
                'pageTitle' => __('reservation.page_title'),
                'formError' => $exception->getMessage(),
                'old' => $_POST,
            ]);
        } catch (Throwable $exception) {
            error_log('Reservation creation failed: ' . $exception->getMessage());
            $this->view('pages/reservation', [
                'pageTitle' => __('reservation.page_title'),
                'formError' => __('common.generic_error'),
                'old' => $_POST,
            ]);
        }
    }
}
