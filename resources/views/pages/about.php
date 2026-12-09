<section class="page-hero page-hero-compact"><div class="container"><p class="eyebrow"><?= e(__('site.tagline')) ?></p><h1><?= e(__('about.title')) ?></h1></div></section>
<section class="section-pad"><div class="container story-layout">
    <div class="story-image" role="img" aria-label="<?= e(__('about.title')) ?>"></div>
    <div class="story-copy"><p class="eyebrow eyebrow-dark"><?= e(__('common.from')) ?></p><h2><?= e(__('about.values_title')) ?></h2>
        <p class="lead"><?= e(__('about.body')) ?></p><a class="button button-dark" href="<?= e(url('/reservations/new')) ?>"><?= e(__('common.reserve_now')) ?></a>
    </div>
</div></section>
