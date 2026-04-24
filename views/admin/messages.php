<section class="admin-shell">
    <aside class="admin-menu">
        <a href="<?= h(url_for('admin')) ?>">Обзор</a>
        <a href="<?= h(url_for('admin/posts')) ?>">Материалы</a>
        <a class="active" href="<?= h(url_for('admin/messages')) ?>">Заявки</a>
        <a href="<?= h(url_for('admin/settings')) ?>">Настройки</a>
    </aside>

    <div class="admin-content">
        <div class="section-head">
            <p class="eyebrow">CMS</p>
            <h1>Заявки и сообщения</h1>
        </div>

        <div class="message-list">
            <?php foreach ($messages as $message): ?>
                <article class="message-item">
                    <div class="message-head">
                        <div>
                            <span class="status status-<?= h($message['status']) ?>"><?= h($message['status']) ?></span>
                            <h2><?= h($message['topic']) ?></h2>
                        </div>
                        <span class="meta-line"><?= h(format_date($message['created_at'])) ?></span>
                    </div>
                    <p><?= h($message['body']) ?></p>
                    <div class="message-meta">
                        <span><?= h($message['name']) ?></span>
                        <a href="mailto:<?= h($message['email']) ?>"><?= h($message['email']) ?></a>
                    </div>
                    <div class="inline-actions">
                        <form action="<?= h(url_for('admin/message/status')) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= h($message['id']) ?>">
                            <input type="hidden" name="status" value="read">
                            <button class="button button-small button-ghost" type="submit">Прочитано</button>
                        </form>
                        <form action="<?= h(url_for('admin/message/status')) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= h($message['id']) ?>">
                            <input type="hidden" name="status" value="archived">
                            <button class="button button-small button-ghost" type="submit">В архив</button>
                        </form>
                        <form action="<?= h(url_for('admin/message/delete')) ?>" method="post">
                            <?= csrf_field() ?>
                            <input type="hidden" name="id" value="<?= h($message['id']) ?>">
                            <button class="button button-small danger-fill" type="submit" data-confirm="Удалить обращение?">Удалить</button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
            <?php if (!$messages): ?>
                <div class="empty-state">
                    <h2>Сообщений пока нет</h2>
                    <p>Новые обращения из формы контактов появятся здесь.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
