</main>

<footer class="site-footer">
    <div>
        <strong><?= h($settings['site_name'] ?? 'MonoFrame') ?></strong>
        <span><?= h($settings['site_tagline'] ?? '') ?></span>
    </div>
    <a href="mailto:<?= h($settings['contact_email'] ?? '') ?>"><?= h($settings['contact_email'] ?? '') ?></a>
</footer>

<script type="module" src="<?= h(asset_path('js/app.js')) ?>"></script>
</body>
</html>
