<?php
$flashMessage = take_flash();
$currentUri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$query = $_GET;
unset($query['lang']);
$languageUrl = static function (string $language) use ($currentUri, $query): string {
    return $currentUri . '?' . http_build_query($query + ['lang' => $language]);
};
$dictionary = json_encode(js_translations(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
?>
<!DOCTYPE html>
<html lang="<?= e(getCurrentLanguage()) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($description ?? __('site.home_description')) ?>">
    <meta name="theme-color" content="#17251f">
    <meta property="og:title" content="<?= e($pageTitle ?? __('site.brand')) ?>">
    <meta property="og:description" content="<?= e($description ?? __('site.home_description')) ?>">
    <meta property="og:type" content="website">
    <?php foreach (getAvailableLanguages() as $code => $_languageName): ?>
        <link rel="alternate" hreflang="<?= e($code) ?>" href="<?= e($languageUrl($code)) ?>">
    <?php endforeach; ?>
    <title><?= e($pageTitle ?? __('site.brand')) ?> · <?= e(__('site.brand')) ?></title>
    <link rel="icon" href="<?= e(asset('images/favicon.svg')) ?>" type="image/svg+xml">
    <link rel="stylesheet" href="<?= e(asset('css/variables.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/responsive.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/admin.css')) ?>">
</head>
<body data-base-url="<?= e(BASE_URL) ?>" data-locale="<?= e(getCurrentLanguage()) ?>">
<a class="skip-link" href="#main-content"><?= e(__('common.skip_content')) ?></a>
<header class="site-header">
    <div class="topline">
        <div class="container topline-inner">
            <span><?= e(__('common.hours')) ?></span>
            <a href="tel:+842438256622"><?= e(__('common.phone')) ?></a>
        </div>
    </div>
    <div class="container nav-wrap">
        <a class="brand" href="<?= e(url('/')) ?>" aria-label="<?= e(__('site.brand')) ?> — <?= e(__('nav.home')) ?>">
            <span class="brand-mark" aria-hidden="true">M<span>E</span></span>
            <span class="brand-copy"><strong><?= e(__('site.brand')) ?></strong><small><?= e(__('site.tagline')) ?></small></span>
        </a>
        <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav" aria-label="<?= e(__('nav.menu')) ?>">
            <span></span><span></span><span></span>
        </button>
        <nav class="primary-nav" id="primary-nav" aria-label="<?= e(__('nav.home')) ?>">
            <a href="<?= e(url('/')) ?>"><?= e(__('nav.home')) ?></a>
            <a href="<?= e(url('/menu')) ?>"><?= e(__('nav.menu')) ?></a>
            <a href="<?= e(url('/about')) ?>"><?= e(__('nav.about')) ?></a>
            <a href="<?= e(url('/contact')) ?>"><?= e(__('nav.contact')) ?></a>
            <?php if (current_user()): ?>
                <a href="<?= e(url('/account')) ?>"><?= e(__('nav.account')) ?></a>
                <?php if (is_admin()): ?><a href="<?= e(url('/admin')) ?>"><?= e(__('nav.admin')) ?></a><?php endif; ?>
                <form class="nav-logout" method="post" action="<?= e(url('/logout')) ?>">
                    <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
                    <button class="nav-link" type="submit"><?= e(__('nav.logout')) ?></button>
                </form>
            <?php else: ?>
                <a href="<?= e(url('/login')) ?>"><?= e(__('nav.login')) ?></a>
            <?php endif; ?>
            <a class="button button-small button-dark nav-reserve" href="<?= e(url('/reservations/new')) ?>"><?= e(__('nav.reserve')) ?></a>
            <label class="sr-only" for="language-select"><?= e(__('nav.language')) ?></label>
            <select id="language-select" class="language-select" aria-label="<?= e(__('nav.language')) ?>">
                <?php foreach (getAvailableLanguages() as $code => $name): ?>
                    <option value="<?= e($languageUrl($code)) ?>" <?= getCurrentLanguage() === $code ? 'selected' : '' ?>><?= e($name) ?></option>
                <?php endforeach; ?>
            </select>
        </nav>
    </div>
</header>

<main id="main-content">
    <?php if ($flashMessage): ?>
        <div class="container flash-wrap">
            <div class="flash flash-<?= e($flashMessage['type']) ?>" role="status" aria-live="polite">
                <span><?= e($flashMessage['message']) ?></span>
                <button class="flash-close" type="button" aria-label="<?= e(__('common.cancel')) ?>">×</button>
            </div>
        </div>
    <?php endif; ?>
    <?php if (!empty($formError)): ?>
        <div class="container flash-wrap"><div class="flash flash-error" role="alert"><?= e($formError) ?></div></div>
    <?php endif; ?>
