<section class="page-hero page-hero-compact"><div class="container"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('contact.title')) ?></h1><p><?= e(__('contact.body')) ?></p></div></section>
<section class="section-pad"><div class="container contact-grid">
    <article class="contact-card"><span class="contact-icon" aria-hidden="true">⌖</span><h2><?= e(__('nav.contact')) ?></h2><p><?= e(__('common.address')) ?></p><p><a href="tel:+842438256622"><?= e(__('common.phone')) ?></a></p></article>
    <article class="contact-card"><span class="contact-icon" aria-hidden="true">◷</span><h2><?= e(__('common.hours')) ?></h2><p><?= e(__('common.hours')) ?></p><a class="text-link" href="<?= e(url('/reservations/new')) ?>"><?= e(__('common.reserve_now')) ?> →</a></article>
</div></section>
