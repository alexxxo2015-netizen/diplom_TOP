<section class="narrow-page">
    <p class="eyebrow"><?= http_response_code() === 404 ? '404' : 'Ошибка' ?></p>
    <h1><?= h($message) ?></h1>
    <?php if (!empty($details)): ?>
        <pre class="debug-box"><?= h($details) ?></pre>
    <?php endif; ?>
    <a class="button" href="<?= h(url_for()) ?>">На главную</a>
</section>
