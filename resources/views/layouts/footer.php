</main>
<footer class="site-footer">
    <div class="container footer-grid">
        <div class="footer-brand">
            <a class="brand brand-light" href="<?= e(url('/')) ?>">
                <span class="brand-mark" aria-hidden="true">M<span>E</span></span>
                <span class="brand-copy"><strong><?= e(__('site.brand')) ?></strong><small><?= e(__('site.tagline')) ?></small></span>
            </a>
            <p><?= e(__('common.footer_note')) ?></p>
        </div>
        <div><h2><?= e(__('nav.contact')) ?></h2>
            <p><?= e(__('common.address')) ?></p><p><a href="tel:+842438256622"><?= e(__('common.phone')) ?></a></p>
            <p><?= e(__('common.hours')) ?></p>
        </div>
        <div><h2><?= e(__('nav.menu')) ?></h2>
            <p><a href="<?= e(url('/menu')) ?>"><?= e(__('common.view_menu')) ?></a></p>
            <p><a href="<?= e(url('/reservations/new')) ?>"><?= e(__('common.reserve_now')) ?></a></p>
        </div>
    </div>
    <div class="container footer-bottom">
        <span><?= __('common.copyright', ['year' => date('Y')]) ?></span>
        <a href="<?= e(url('/contact')) ?>"><?= e(__('nav.contact')) ?></a>
    </div>
</footer>
<script type="application/json" id="app-translations"><?= json_encode(js_translations(), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?></script>
<script src="<?= e(asset('js/main.js')) ?>" defer></script>
<script src="<?= e(asset('js/auth.js')) ?>" defer></script>
<script src="<?= e(asset('js/admin.js')) ?>" defer></script>
</body>
</html>
