<section class="page-hero page-hero-compact"><div class="container"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('account.title')) ?></h1></div></section>
<section class="section-pad"><div class="container account-grid">
    <form class="form-card" method="post" action="<?= e(url('/account')) ?>">
        <h2><?= e(__('account.profile')) ?></h2><input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <label><?= e(__('auth.name')) ?><input name="name" required minlength="2" maxlength="120" value="<?= e(current_user()['name']) ?>"></label>
        <label><?= e(__('auth.email')) ?><input value="<?= e(current_user()['email']) ?>" disabled readonly></label>
        <label><?= e(__('nav.language')) ?><select name="language">
            <?php foreach (getAvailableLanguages() as $code => $label): ?><option value="<?= e($code) ?>" <?= current_user()['language'] === $code ? 'selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
        </select></label>
        <p class="muted"><?= e(__('account.role')) ?>: <?= e(is_admin() ? __('account.admin') : __('account.customer')) ?></p>
        <button class="button button-dark" type="submit"><?= e(__('common.save')) ?></button>
    </form>
    <form class="form-card" method="post" action="<?= e(url('/account/password')) ?>">
        <h2><?= e(__('account.password_section')) ?></h2><input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <label><?= e(__('account.current_password')) ?><input type="password" name="current_password" autocomplete="current-password" required></label>
        <label><?= e(__('account.new_password')) ?><input type="password" name="password" autocomplete="new-password" minlength="10" maxlength="72" required></label>
        <label><?= e(__('auth.password_confirmation')) ?><input type="password" name="password_confirmation" autocomplete="new-password" minlength="10" maxlength="72" required></label>
        <button class="button button-dark" type="submit"><?= e(__('account.password_section')) ?></button>
    </form>
</div></section>
