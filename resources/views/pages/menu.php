<?php
$menuPageData = get_defined_vars();
$menuPageCategories = is_array($menuPageData['categories'] ?? null) ? $menuPageData['categories'] : [];
$menuPageItems = is_array($menuPageData['items'] ?? null) ? $menuPageData['items'] : [];
$selectedMenuCategory = filter_var($menuPageData['selectedCategory'] ?? null, FILTER_VALIDATE_INT);
$selectedMenuCategory = $selectedMenuCategory === false ? null : $selectedMenuCategory;
?>
<section class="page-hero page-hero-compact">
    <div class="container"><p class="eyebrow"><?= e(__('common.from')) ?></p><h1><?= e(__('site.menu_title')) ?></h1><p><?= e(__('menu.note')) ?></p></div>
</section>
<section class="section-pad">
    <div class="container">
        <nav class="category-pills" aria-label="<?= e(__('common.category')) ?>">
            <a class="<?= $selectedMenuCategory === null ? 'active' : '' ?>" href="<?= e(url('/menu')) ?>"><?= e(__('common.all')) ?></a>
            <?php foreach ($menuPageCategories as $category): ?>
                <a class="<?= $selectedMenuCategory === (int) $category['id'] ? 'active' : '' ?>" href="<?= e(url('/menu')) ?>?category=<?= e($category['id']) ?>"><?= e($category['name']) ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if ($menuPageItems): ?>
            <div class="menu-grid menu-grid-full">
                <?php foreach ($menuPageItems as $item): ?>
                    <article class="dish-card">
                        <div class="dish-image" aria-hidden="true"><span>ME</span></div>
                        <div class="dish-card-body"><p class="dish-category"><?= e($item['category_name']) ?></p>
                            <h2><?= e($item['name']) ?></h2><p><?= e($item['description']) ?></p>
                            <strong class="dish-price" data-money="<?= e($item['price']) ?>"><?= e(number_format((float) $item['price'], 0, ',', '.')) ?> ₫</strong>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php else: ?><div class="empty-state"><h2><?= e(__('common.empty_menu')) ?></h2><a href="<?= e(url('/menu')) ?>"><?= e(__('common.all')) ?></a></div><?php endif; ?>
        <p class="menu-footnote"><?= e(__('menu.currency_note')) ?></p>
    </div>
</section>
