<section class="admin-shell">
    <aside class="admin-menu">
        <a class="active" href="<?= h(url_for('admin')) ?>">Обзор</a>
        <a href="<?= h(url_for('admin/posts')) ?>">Материалы</a>
        <a href="<?= h(url_for('admin/messages')) ?>">Заявки</a>
        <a href="<?= h(url_for('admin/settings')) ?>">Настройки</a>
    </aside>

    <div class="admin-content">
        <div class="section-head section-head-row">
            <div>
                <p class="eyebrow">CMS</p>
                <h1>Панель управления</h1>
            </div>
            <a class="button" href="<?= h(url_for('admin/post/new')) ?>">Новый материал</a>
        </div>

        <div class="stat-grid">
            <div class="stat-card"><strong><?= h($stats['published']) ?></strong><span>опубликовано</span></div>
            <div class="stat-card"><strong><?= h($stats['drafts']) ?></strong><span>черновики</span></div>
            <div class="stat-card"><strong><?= h($stats['messages']) ?></strong><span>новые заявки</span></div>
            <div class="stat-card"><strong><?= h($stats['categories']) ?></strong><span>рубрики</span></div>
        </div>

        <div class="admin-columns">
            <section>
                <div class="section-head section-head-row">
                    <h2>Последние материалы</h2>
                    <a class="text-link" href="<?= h(url_for('admin/posts')) ?>">Открыть</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Название</th><th>Статус</th><th>Обновлено</th></tr></thead>
                        <tbody>
                        <?php foreach ($posts as $post): ?>
                            <tr>
                                <td><?= h($post['title']) ?></td>
                                <td><span class="status status-<?= h($post['status']) ?>"><?= h($post['status']) ?></span></td>
                                <td><?= h(format_date($post['updated_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>

            <section>
                <div class="section-head section-head-row">
                    <h2>Заявки</h2>
                    <a class="text-link" href="<?= h(url_for('admin/messages')) ?>">Открыть</a>
                </div>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Тема</th><th>Статус</th><th>Дата</th></tr></thead>
                        <tbody>
                        <?php foreach ($messages as $message): ?>
                            <tr>
                                <td><?= h($message['topic']) ?></td>
                                <td><span class="status status-<?= h($message['status']) ?>"><?= h($message['status']) ?></span></td>
                                <td><?= h(format_date($message['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        <?php if (!$messages): ?>
                            <tr><td colspan="3">Заявок пока нет.</td></tr>
                        <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</section>
