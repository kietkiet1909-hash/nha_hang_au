0<?php
$menuViewData = get_defined_vars();
$menuEditItem = is_array($menuViewData['editItem'] ?? null) ? $menuViewData['editItem'] : null;
$menuCategories = is_array($menuViewData['categories'] ?? null) ? $menuViewData['categories'] : [];
$menuItems = is_array($menuViewData['items'] ?? null) ? $menuViewData['items'] : [];
?>
<section class="page-hero page-hero-compact admin-hero"><div class="container"><p class="eyebrow"><?= e(__('site.brand')) ?></p><h1><?= e(__('admin.menu_management')) ?></h1>
    <nav class="admin-nav"><a href="<?= e(url('/admin')) ?>"><?= e(__('admin.dashboard')) ?></a><a class="active" href="<?= e(url('/admin/menu')) ?>"><?= e(__('admin.menu_management')) ?></a><a href="<?= e(url('/admin/reservations')) ?>"><?= e(__('admin.reservations')) ?></a></nav>
</div></section>
<section class="section-pad"><div class="container admin-layout">
    <form class="form-card admin-form" method="post" action="<?= e(url('/admin/menu/save')) ?>">
        <h2><?= e($menuEditItem ? __('admin.manage_menu') : __('admin.add_menu')) ?></h2>
        <input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>">
        <input type="hidden" name="id" value="<?= e($menuEditItem['id'] ?? '') ?>">
        <label><?= e(__('admin.item_name')) ?><input name="name" required maxlength="160" value="<?= e($menuEditItem['name'] ?? '') ?>"></label>
        <label><?= e(__('admin.category')) ?><select name="category_id" required>
            <?php foreach ($menuCategories as $category): ?><option value="<?= e($category['id']) ?>" <?= (int) ($menuEditItem['category_id'] ?? 0) === (int) $category['id'] ? 'selected' : '' ?>><?= e($category['name']) ?></option><?php endforeach; ?>
        </select></label>
        <label><?= e(__('admin.description')) ?><textarea name="description" rows="4" maxlength="1000"><?= e($menuEditItem['description'] ?? '') ?></textarea></label>
        <label><?= e(__('admin.price')) ?><input type="number" name="price" min="0" max="100000000" step="1000" required value="<?= e($menuEditItem['price'] ?? '') ?>"></label>
        <details class="translation-fields"><summary><?= e(__('admin.translations')) ?></summary>
            <?php foreach (['en' => __('admin.english'), 'ja' => __('admin.japanese')] as $language => $label): ?>
                <fieldset><legend><?= e($label) ?></legend>
                    <label><?= e(__('admin.translated_name')) ?><input name="translation[<?= e($language) ?>][name]" maxlength="160" value="<?= e($menuEditItem['translations'][$language]['name'] ?? '') ?>"></label>
                    <label><?= e(__('admin.translated_description')) ?><textarea name="translation[<?= e($language) ?>][description]" rows="3" maxlength="1000"><?= e($menuEditItem['translations'][$language]['description'] ?? '') ?></textarea></label>
                </fieldset>
            <?php endforeach; ?>
        </details>
        <label class="checkbox-label"><input type="checkbox" name="is_featured" value="1" <?= !empty($menuEditItem['is_featured']) ? 'checked' : '' ?>> <?= e(__('admin.featured')) ?></label>
        <label class="checkbox-label"><input type="checkbox" name="is_available" value="1" <?= !isset($menuEditItem['is_available']) || $menuEditItem['is_available'] ? 'checked' : '' ?>> <?= e(__('admin.available')) ?></label>
        <div class="form-actions"><button class="button button-dark" type="submit"><?= e(__('common.save')) ?></button><?php if ($menuEditItem): ?><a class="button button-outline" href="<?= e(url('/admin/menu')) ?>"><?= e(__('common.cancel')) ?></a><?php endif; ?></div>
    </form>
    <div class="admin-content"><h2><?= e(__('admin.menu_management')) ?></h2>
        <div class="table-wrap"><table><thead><tr><th><?= e(__('admin.item_name')) ?></th><th><?= e(__('admin.category')) ?></th><th><?= e(__('admin.price')) ?></th><th><?= e(__('admin.available')) ?></th><th><?= e(__('common.actions')) ?></th></tr></thead><tbody>
            <?php foreach ($menuItems as $item): ?><tr><td><?= e($item['name']) ?></td><td><?= e($item['category_name']) ?></td><td data-money="<?= e($item['price']) ?>"><?= e(number_format((float) $item['price'], 0, ',', '.')) ?> ₫</td>
                <td><?= $item['is_available'] ? e(__('admin.available')) : e(__('admin.cancelled')) ?></td>
                <td class="table-actions"><a class="text-link" href="<?= e(url('/admin/menu')) ?>?edit=<?= e($item['id']) ?>"><?= e(__('common.edit')) ?></a>
                    <form method="post" action="<?= e(url('/admin/menu/delete')) ?>" data-confirm-delete><input type="hidden" name="_csrf" value="<?= e(\App\Middleware\Csrf::token()) ?>"><input type="hidden" name="id" value="<?= e($item['id']) ?>"><button class="text-button text-danger" type="submit"><?= e(__('common.delete')) ?></button></form>
                </td></tr><?php endforeach; ?>
        </tbody></table></div>
    </div>
</div></section>
