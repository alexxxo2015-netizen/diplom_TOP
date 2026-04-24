<section class="page-hero compact">
    <p class="eyebrow">Архив</p>
    <h1>Материалы</h1>
    <p>Публикации, фотоэссе и короткие исследования о городской среде.</p>
</section>

<section class="toolbar-section">
    <form class="filter-form" action="<?= h(url_for('catalog')) ?>" method="get">
        <input type="hidden" name="page" value="catalog">
        <label>
            <span>Поиск</span>
            <input type="search" name="q" value="<?= h($query) ?>" placeholder="Например, двор или свет">
        </label>
        <label>
            <span>Рубрика</span>
            <select name="category">
                <option value="">Все рубрики</option>
                <?php foreach ($categories as $category): ?>
                    <option value="<?= h($category['slug']) ?>" <?= $activeCategory === $category['slug'] ? 'selected' : '' ?>>
                        <?= h($category['title']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>
        <button class="button" type="submit">Показать</button>
    </form>
</section>

<section class="content-section">
    <?php if ($posts): ?>
        <div class="article-grid">
            <?php foreach ($posts as $post): ?>
                <article class="article-card">
                    <a href="<?= h(url_for('article', ['slug' => $post['slug']])) ?>">
                        <img src="<?= h($post['cover_url']) ?>" alt="">
                    </a>
                    <div class="article-card-body">
                        <span class="pill"><?= h($post['category_title']) ?></span>
                        <h2><a href="<?= h(url_for('article', ['slug' => $post['slug']])) ?>"><?= h($post['title']) ?></a></h2>
                        <p><?= h($post['excerpt']) ?></p>
                        <span class="meta-line"><?= h(format_date($post['published_at'])) ?> · <?= h(reading_minutes($post['body'])) ?> мин</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <h2>Материалы не найдены</h2>
            <p>Попробуйте изменить запрос или выбрать другую рубрику.</p>
        </div>
    <?php endif; ?>
</section>
