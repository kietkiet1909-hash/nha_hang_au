<section class="page-hero page-hero-compact"><div class="container"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('reservation.title')) ?></h1><p><?= e(__('reservation.subtitle')) ?></p></div></section>
<section class="section-pad form-section"><div class="container form-layout">
    <div class="form-aside"><h2><?= e(__('common.address')) ?></h2><p><?= e(__('common.hours')) ?></p><p><a href="tel:+842438256622"><?= e(__('common.phone')) ?></a></p><p class="muted"><?= e(__('reservation.hours_hint')) ?></p></div>
    <form class="form-card" method="post" action="<?= e(url('/reservations')) ?>" novalidate>
        <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <div class="form-grid">
            <label><?= e(__('reservation.name')) ?><input name="guest_name" autocomplete="name" required maxlength="120" value="<?= e($old['guest_name'] ?? (current_user()['name'] ?? '')) ?>"></label>
            <label><?= e(__('reservation.email')) ?><input type="email" name="guest_email" autocomplete="email" required maxlength="190" value="<?= e($old['guest_email'] ?? (current_user()['email'] ?? '')) ?>"></label>
            <label><?= e(__('reservation.phone')) ?><input type="tel" name="guest_phone" autocomplete="tel" required maxlength="30" pattern="[0-9+().\-\s]{7,30}" value="<?= e($old['guest_phone'] ?? '') ?>"></label>
            <label><?= e(__('reservation.party')) ?><select name="party_size" required>
                <?php for ($size = 1; $size <= 12; $size++): ?><option value="<?= $size ?>" <?= (int) ($old['party_size'] ?? 2) === $size ? 'selected' : '' ?>><?= $size ?></option><?php endfor; ?>
            </select></label>
            <label><?= e(__('reservation.date')) ?><input type="date" name="reservation_date" min="<?= e(date('Y-m-d')) ?>" required value="<?= e($old['reservation_date'] ?? '') ?>"></label>
            <label><?= e(__('reservation.time')) ?><input type="time" name="reservation_time" min="11:00" max="22:00" required value="<?= e($old['reservation_time'] ?? '') ?>"></label>
            <label class="full-field"><?= e(__('reservation.occasion')) ?><input name="occasion" maxlength="120" value="<?= e($old['occasion'] ?? '') ?>"></label>
            <label class="full-field"><?= e(__('reservation.notes')) ?><textarea name="notes" rows="4" maxlength="1000"><?= e($old['notes'] ?? '') ?></textarea></label>
        </div>
        <button class="button button-dark" type="submit"><?= e(__('reservation.submit')) ?> <span aria-hidden="true">↗</span></button>
    </form>
</div></section>
