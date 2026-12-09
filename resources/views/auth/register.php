<section class="section-pad auth-section"><div class="container auth-container">
    <div class="auth-aside"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('auth.register_title')) ?></h1><p><?= e(__('site.tagline')) ?></p></div>
    <form class="form-card auth-card" method="post" action="<?= e(url('/register')) ?>">
        <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <label><?= e(__('auth.name')) ?><input name="name" autocomplete="name" required minlength="2" maxlength="120" value="<?= e($_POST['name'] ?? '') ?>"></label>
        <label><?= e(__('auth.email')) ?><input type="email" name="email" autocomplete="email" required maxlength="190" value="<?= e($_POST['email'] ?? '') ?>"></label>
        <label><?= e(__('auth.password')) ?><span class="password-wrap"><input type="password" name="password" autocomplete="new-password" minlength="10" maxlength="72" required><button class="password-toggle" type="button" aria-label="<?= e(__('auth.show_password')) ?>" aria-pressed="false">◉</button></span></label>
        <label><?= e(__('auth.password_confirmation')) ?><input type="password" name="password_confirmation" autocomplete="new-password" minlength="10" maxlength="72" required></label>
        <button class="button button-dark button-wide" type="submit"><?= e(__('auth.register_button')) ?></button>
        <p class="auth-footnote"><?= e(__('auth.has_account')) ?> <a href="<?= e(url('/login')) ?>"><?= e(__('auth.login_button')) ?></a></p>
    </form>
</div></section>
