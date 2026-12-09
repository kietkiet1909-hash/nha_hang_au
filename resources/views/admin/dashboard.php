<?php
$dashboardData = get_defined_vars();
$dashboardCounts = is_array($dashboardData['counts'] ?? null) ? $dashboardData['counts'] : [];
$dashboardRecent = is_array($dashboardData['recent'] ?? null) ? $dashboardData['recent'] : [];
$dashboardMenuCount = (int) ($dashboardData['menuCount'] ?? 0);
?>
<section class="page-hero page-hero-compact admin-hero"><div class="container"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('admin.dashboard')) ?></h1>
    <nav class="admin-nav"><a class="active" href="<?= e(url('/admin')) ?>"><?= e(__('admin.dashboard')) ?></a><a href="<?= e(url('/admin/menu')) ?>"><?= e(__('admin.menu_management')) ?></a><a href="<?= e(url('/admin/reservations')) ?>"><?= e(__('admin.reservations')) ?></a></nav>
</div></section>
<section class="section-pad"><div class="container">
    <div class="stats-grid">
        <article class="stat-card"><span><?= e(__('admin.total_reservations')) ?></span><strong><?= e(array_sum($dashboardCounts)) ?></strong></article>
        <article class="stat-card"><span><?= e(__('admin.pending')) ?></span><strong><?= e($dashboardCounts['pending'] ?? 0) ?></strong></article>
        <article class="stat-card"><span><?= e(__('admin.confirmed')) ?></span><strong><?= e($dashboardCounts['confirmed'] ?? 0) ?></strong></article>
        <article class="stat-card"><span><?= e(__('admin.total_menu')) ?></span><strong><?= e($dashboardMenuCount) ?></strong></article>
    </div>
    <div class="section-heading admin-heading"><h2><?= e(__('admin.recent_reservations')) ?></h2><a class="text-link" href="<?= e(url('/admin/reservations')) ?>"><?= e(__('common.read_more')) ?> →</a></div>
    <?php if ($dashboardRecent): ?><div class="table-wrap"><table><thead><tr><th>#</th><th><?= e(__('admin.guest')) ?></th><th><?= e(__('admin.datetime')) ?></th><th><?= e(__('admin.guests')) ?></th><th><?= e(__('admin.status')) ?></th></tr></thead><tbody>
        <?php foreach ($dashboardRecent as $reservation): ?><tr><td><?= e($reservation['id']) ?></td><td><?= e($reservation['guest_name']) ?><small><?= e($reservation['guest_email']) ?></small></td>
            <td><?= e($reservation['reservation_date']) ?> <?= e(substr($reservation['reservation_time'], 0, 5)) ?></td><td><?= e($reservation['party_size']) ?></td>
            <td><span class="status status-<?= e($reservation['status']) ?>"><?= e(__('admin.status_' . $reservation['status'])) ?></span></td></tr><?php endforeach; ?>
    </tbody></table></div><?php else: ?><div class="empty-state"><p><?= e(__('admin.no_reservations')) ?></p></div><?php endif; ?>
</div></section>
