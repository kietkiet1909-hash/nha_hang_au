<?php
$reservationViewData = get_defined_vars();
$reservationRows = is_array($reservationViewData['reservations'] ?? null) ? $reservationViewData['reservations'] : [];
$reservationSearch = is_string($reservationViewData['search'] ?? null) ? $reservationViewData['search'] : '';
$reservationStatusFilter = is_string($reservationViewData['selectedStatus'] ?? null) ? $reservationViewData['selectedStatus'] : '';
$reservationCurrentPage = max(1, (int) ($reservationViewData['page'] ?? 1));
$reservationTotalPages = max(1, (int) ($reservationViewData['totalPages'] ?? 1));
?>
<section class="page-hero page-hero-compact admin-hero"><div class="container"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('admin.reservations')) ?></h1>
    <nav class="admin-nav"><a href="<?= e(url('/admin')) ?>"><?= e(__('admin.dashboard')) ?></a><a href="<?= e(url('/admin/menu')) ?>"><?= e(__('admin.menu_management')) ?></a><a class="active" href="<?= e(url('/admin/reservations')) ?>"><?= e(__('admin.reservations')) ?></a></nav>
</div></section>
<section class="section-pad"><div class="container">
    <form class="reservation-filters" method="get" action="<?= e(url('/admin/reservations')) ?>">
        <label><?= e(__('common.search')) ?><input type="search" name="q" maxlength="100" value="<?= e($reservationSearch) ?>" placeholder="<?= e(__('admin.search_reservations')) ?>"></label>
        <label><?= e(__('admin.status')) ?><select name="status"><option value=""><?= e(__('common.all')) ?></option>
            <?php foreach (['pending', 'confirmed', 'completed', 'cancelled'] as $status): ?><option value="<?= e($status) ?>" <?= $reservationStatusFilter === $status ? 'selected' : '' ?>><?= e(__('admin.status_' . $status)) ?></option><?php endforeach; ?>
        </select></label>
        <button class="button button-dark" type="submit"><?= e(__('common.filter')) ?></button>
    </form>
    <?php if ($reservationRows): ?><div class="table-wrap"><table class="reservation-table"><thead><tr><th>#</th><th><?= e(__('admin.guest')) ?></th><th><?= e(__('admin.datetime')) ?></th><th><?= e(__('admin.guests')) ?></th><th><?= e(__('reservation.phone')) ?></th><th><?= e(__('admin.status')) ?></th><th><?= e(__('common.actions')) ?></th></tr></thead><tbody>
    <?php foreach ($reservationRows as $reservation): ?><tr><td><?= e($reservation['id']) ?></td><td><?= e($reservation['guest_name']) ?><small><?= e($reservation['guest_email']) ?></small><?php if ($reservation['notes']): ?><small><?= e($reservation['notes']) ?></small><?php endif; ?></td>
        <td><?= e($reservation['reservation_date']) ?><small><?= e(substr($reservation['reservation_time'], 0, 5)) ?></small></td><td><?= e($reservation['party_size']) ?></td><td><?= e($reservation['guest_phone']) ?></td>
        <td><span class="status status-<?= e($reservation['status']) ?>"><?= e(__('admin.status_' . $reservation['status'])) ?></span></td>
        <td><form class="inline-status-form" method="post" action="<?= e(url('/admin/reservations/status')) ?>"><input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>"><input type="hidden" name="id" value="<?= e($reservation['id']) ?>">
            <label class="sr-only" for="status-<?= e($reservation['id']) ?>"><?= e(__('admin.status')) ?></label><select id="status-<?= e($reservation['id']) ?>" name="status">
                <?php foreach (['confirmed', 'completed', 'cancelled'] as $status): ?><option value="<?= e($status) ?>" <?= $reservation['status'] === $status ? 'selected' : '' ?>><?= e(__('admin.status_' . $status)) ?></option><?php endforeach; ?>
            </select><button class="button button-small button-dark" type="submit"><?= e(__('admin.update_status')) ?></button>
        </form></td></tr><?php endforeach; ?>
    </tbody></table></div><?php else: ?><div class="empty-state"><h2><?= e(__('admin.no_reservations')) ?></h2></div><?php endif; ?>
    <?php if ($reservationTotalPages > 1): ?>
        <nav class="pagination" aria-label="<?= e(__('common.pagination')) ?>">
            <?php if ($reservationCurrentPage > 1): ?><a href="<?= e(url('/admin/reservations')) ?>?<?= e(http_build_query(['q' => $reservationSearch, 'status' => $reservationStatusFilter, 'page' => $reservationCurrentPage - 1])) ?>"><?= e(__('common.previous')) ?></a><?php endif; ?>
            <span><?= __('common.showing_page', ['page' => $reservationCurrentPage, 'pages' => $reservationTotalPages]) ?></span>
            <?php if ($reservationCurrentPage < $reservationTotalPages): ?><a href="<?= e(url('/admin/reservations')) ?>?<?= e(http_build_query(['q' => $reservationSearch, 'status' => $reservationStatusFilter, 'page' => $reservationCurrentPage + 1])) ?>"><?= e(__('common.next')) ?></a><?php endif; ?>
        </nav>
    <?php endif; ?>
</div></section>
