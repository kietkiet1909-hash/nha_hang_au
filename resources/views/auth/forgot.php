<section class="section-pad auth-section"><div class="container auth-container auth-container-single">
    <form class="form-card auth-card" method="post" action="<?= e(url('/forgot-password')) ?>">
        <p class="eyebrow eyebrow-dark"><?= e(__('site.brand')) ?></p><h1><?= e(__('auth.forgot_title')) ?></h1>
        <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <label><?= e(__('auth.email')) ?><input type="email" name="email" autocomplete="email" required maxlength="190"></label>
        <button class="button button-dark button-wide" type="submit"><?= e(__('auth.send_reset')) ?></button>
        <?php if (APP_ENV === 'development'): ?><p class="form-help"><?= e(__('auth.reset_dev_hint')) ?></p><?php endif; ?>
    </form>
</div></section>
