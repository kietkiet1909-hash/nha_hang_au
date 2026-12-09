<section class="section-pad auth-section"><div class="container auth-container">
    <div class="auth-aside"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('auth.login_title')) ?></h1><p><?= e(__('site.tagline')) ?></p></div>
    <form class="form-card auth-card" method="post" action="<?= e(url('/login')) ?>">
        <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <label><?= e(__('auth.email')) ?><input type="email" name="email" autocomplete="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label><?= e(__('auth.password')) ?><span class="password-wrap"><input type="password" name="password" autocomplete="current-password" required><button class="password-toggle" type="button" aria-label="<?= e(__('auth.show_password')) ?>" aria-pressed="false">◉</button></span></label>
        <a class="form-help" href="<?= e(url('/forgot-password')) ?>"><?= e(__('auth.forgot_link')) ?></a>
        <button class="button button-dark button-wide" type="submit"><?= e(__('auth.login_button')) ?></button>
        <p class="auth-footnote"><?= e(__('auth.no_account')) ?> <a href="<?= e(url('/register')) ?>"><?= e(__('auth.register_button')) ?></a></p>
    </form>
</div></section>
