<section class="hero">
    <div class="hero-copy">
        <p class="eyebrow"><?= h($settings['hero_note'] ?? '') ?></p>
        <h1><?= h($settings['site_name'] ?? 'MonoFrame') ?></h1>
        <p><?= h($settings['site_tagline'] ?? '') ?></p>
        <div class="hero-actions">
            <a class="button" href="<?= h(url_for('catalog')) ?>">Смотреть материалы</a>
            <a class="button button-ghost" href="<?= h(url_for('contact')) ?>">Связаться</a>
        </div>
    </div>
    <div class="hero-stage" data-three-city aria-label="Абстрактная трехмерная схема города">
        <div class="stage-fallback" aria-hidden="true">
            <span></span><span></span><span></span><span></span><span></span>
        </div>
    </div>
</section>

<section class="metric-strip" aria-label="Статистика проекта">
    <div>
        <strong><?= h($stats['published']) ?></strong>
        <span>опубликованных материала</span>
    </div>
    <div>
        <strong><?= h($stats['categories']) ?></strong>
        <span>редакционных рубрики</span>
    </div>
    <div>
        <strong><?= h(count($featuredPosts)) ?></strong>
        <span>материала в фокусе</span>
    </div>
</section>

<?php if ($featuredPosts): ?>
    <section class="content-section">
        <div class="section-head">
            <p class="eyebrow">В фокусе</p>
            <h2>Выбранные публикации</h2>
        </div>
        <div class="feature-grid">
            <?php foreach ($featuredPosts as $post): ?>
                <article class="article-card article-card-large">
                    <a href="<?= h(url_for('article', ['slug' => $post['slug']])) ?>">
                        <img src="<?= h($post['cover_url']) ?>" alt="">
                    </a>
                    <div class="article-card-body">
                        <span class="pill"><?= h($post['category_title']) ?></span>
                        <h3><a href="<?= h(url_for('article', ['slug' => $post['slug']])) ?>"><?= h($post['title']) ?></a></h3>
                        <p><?= h($post['excerpt']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>

<section class="content-section">
    <div class="section-head section-head-row">
        <div>
            <p class="eyebrow">Лента</p>
            <h2>Последние материалы</h2>
        </div>
        <a class="text-link" href="<?= h(url_for('catalog')) ?>">Все материалы</a>
    </div>
    <div class="article-grid">
        <?php foreach ($latestPosts as $post): ?>
            <article class="article-card">
                <a href="<?= h(url_for('article', ['slug' => $post['slug']])) ?>">
                    <img src="<?= h($post['cover_url']) ?>" alt="">
                </a>
                <div class="article-card-body">
                    <span class="pill"><?= h($post['category_title']) ?></span>
                    <h3><a href="<?= h(url_for('article', ['slug' => $post['slug']])) ?>"><?= h($post['title']) ?></a></h3>
                    <p><?= h($post['excerpt']) ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
