<section class="section-pad auth-section"><div class="container auth-container auth-container-single">
    <form class="form-card auth-card" method="post" action="<?= e(url('/reset-password')) ?>">
        <p class="eyebrow eyebrow-dark"><?= e(__('site.brand')) ?></p><h1><?= e(__('auth.reset_title')) ?></h1>
        <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <input type="hidden" name="token" value="<?= e($token ?? '') ?>">
        <label><?= e(__('auth.password')) ?><input type="password" name="password" autocomplete="new-password" minlength="10" maxlength="72" required></label>
        <label><?= e(__('auth.password_confirmation')) ?><input type="password" name="password_confirmation" autocomplete="new-password" minlength="10" maxlength="72" required></label>
        <button class="button button-dark button-wide" type="submit"><?= e(__('auth.reset_password')) ?></button>
    </form>
</div></section>
