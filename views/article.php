<article class="article-page">
    <header class="article-header">
        <p class="eyebrow"><?= h($post['category_title']) ?></p>
        <h1><?= h($post['title']) ?></h1>
        <p><?= h($post['excerpt']) ?></p>
        <div class="meta-line"><?= h(format_date($post['published_at'])) ?> · <?= h(reading_minutes($post['body'])) ?> мин чтения</div>
    </header>

    <img class="article-cover" src="<?= h($post['cover_url']) ?>" alt="">

    <div class="article-body">
        <?php foreach (preg_split('/\R{2,}/u', trim($post['body'])) as $paragraph): ?>
            <p><?= nl2br(h($paragraph)) ?></p>
        <?php endforeach; ?>
    </div>
</article>

<section class="content-section">
    <div class="section-head">
        <p class="eyebrow">Еще</p>
        <h2>Свежие публикации</h2>
    </div>
    <div class="article-grid">
        <?php foreach ($relatedPosts as $related): ?>
            <?php if ($related['id'] === $post['id']) { continue; } ?>
            <article class="article-card">
                <a href="<?= h(url_for('article', ['slug' => $related['slug']])) ?>">
                    <img src="<?= h($related['cover_url']) ?>" alt="">
                </a>
                <div class="article-card-body">
                    <span class="pill"><?= h($related['category_title']) ?></span>
                    <h3><a href="<?= h(url_for('article', ['slug' => $related['slug']])) ?>"><?= h($related['title']) ?></a></h3>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
