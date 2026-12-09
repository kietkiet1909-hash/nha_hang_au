<?php
$homeViewData = get_defined_vars();
$featuredDishes = is_array($homeViewData['featured'] ?? null) ? $homeViewData['featured'] : [];
?>
<section class="hero">
    <div class="hero-image" role="img" aria-label="<?= e(__('home.headline')) ?>"></div>
    <div class="container hero-content">
        <p class="eyebrow"><?= e(__('home.eyebrow')) ?></p>
        <h1><?= e(__('home.headline')) ?></h1>
        <p class="hero-intro"><?= e(__('home.intro')) ?></p>
        <div class="hero-actions">
            <a class="button button-gold" href="<?= e(url('/reservations/new')) ?>"><?= e(__('common.reserve_now')) ?> <span aria-hidden="true">↗</span></a>
            <a class="text-link text-link-light" href="<?= e(url('/menu')) ?>"><?= e(__('common.view_menu')) ?> <span aria-hidden="true">→</span></a>
        </div>
    </div>
    <div class="hero-caption"><?= e(__('common.address')) ?></div>
</section>
<section class="intro-section section-pad">
    <div class="container intro-layout">
        <div class="section-kicker"><span>01</span><span><?= e(__('common.from')) ?></span></div>
        <div><h2><?= e(__('home.season_title')) ?></h2><p class="lead"><?= e(__('home.season_body')) ?></p>
            <a class="text-link" href="<?= e(url('/about')) ?>"><?= e(__('common.learn_more')) ?> <span aria-hidden="true">→</span></a>
        </div>
        <div class="intro-image" role="img" aria-label="<?= e(__('home.craft_title')) ?>"></div>
    </div>
</section>
<section class="feature-band">
    <div class="container feature-grid">
        <article><span class="feature-number">01</span><h2><?= e(__('home.season_title')) ?></h2><p><?= e(__('home.season_body')) ?></p></article>
        <article><span class="feature-number">02</span><h2><?= e(__('home.craft_title')) ?></h2><p><?= e(__('home.craft_body')) ?></p></article>
        <article><span class="feature-number">03</span><h2><?= e(__('home.table_title')) ?></h2><p><?= e(__('home.table_body')) ?></p></article>
    </div>
</section>
<section class="section-pad menu-preview">
    <div class="container">
        <div class="section-heading">
            <div><p class="eyebrow eyebrow-dark"><?= e(__('common.featured')) ?></p><h2><?= e(__('site.menu_title')) ?></h2></div>
            <a class="text-link" href="<?= e(url('/menu')) ?>"><?= e(__('common.read_more')) ?> <span aria-hidden="true">→</span></a>
        </div>
        <?php if ($featuredDishes): ?>
            <div class="menu-grid">
                <?php foreach ($featuredDishes as $item): ?>
                    <article class="dish-card">
                        <div class="dish-image" aria-hidden="true"><span>ME</span></div>
                        <div class="dish-card-body"><p class="dish-category"><?= e($item['category_name']) ?></p>
                            <h3><?= e($item['name']) ?></h3><p><?= e($item['description']) ?></p>
                            <strong class="dish-price" data-money="<?= e($item['price']) ?>"><?= e(number_format((float) $item['price'], 0, ',', '.')) ?> ₫</strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="empty-state"><p><?= e(__('common.empty_menu')) ?></p></div>
        <?php endif; ?>
    </div>
</section>
<section class="reservation-cta">
    <div class="container cta-inner"><div><p class="eyebrow"><?= e(__('home.table_title')) ?></p><h2><?= e(__('reservation.title')) ?></h2></div>
        <a class="button button-gold" href="<?= e(url('/reservations/new')) ?>"><?= e(__('common.reserve_now')) ?> <span aria-hidden="true">↗</span></a>
    </div>
</section>
