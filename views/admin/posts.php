<section class="admin-shell">
    <aside class="admin-menu">
        <a href="<?= h(url_for('admin')) ?>">Обзор</a>
        <a class="active" href="<?= h(url_for('admin/posts')) ?>">Материалы</a>
        <a href="<?= h(url_for('admin/messages')) ?>">Заявки</a>
        <a href="<?= h(url_for('admin/settings')) ?>">Настройки</a>
    </aside>

    <div class="admin-content">
        <div class="section-head section-head-row">
            <div>
                <p class="eyebrow">CMS</p>
                <h1>Материалы</h1>
            </div>
            <a class="button" href="<?= h(url_for('admin/post/new')) ?>">Добавить</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Обложка</th>
                        <th>Название</th>
                        <th>Рубрика</th>
                        <th>Статус</th>
                        <th>Дата</th>
                        <th class="actions-cell">Действия</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($posts as $post): ?>
                    <tr>
                        <td class="cover-cell">
                            <img class="table-cover" src="<?= h($post['cover_url']) ?>" alt="">
                        </td>
                        <td>
                            <strong><?= h($post['title']) ?></strong>
                            <span class="row-note"><?= h($post['slug']) ?></span>
                        </td>
                        <td><?= h($post['category_title']) ?></td>
                        <td><span class="status status-<?= h($post['status']) ?>"><?= h($post['status']) ?></span></td>
                        <td><?= h(format_date($post['published_at'])) ?></td>
                        <td class="actions-cell">
                            <a class="icon-button" href="<?= h(url_for('admin/post/edit', ['id' => $post['id']])) ?>" title="Редактировать" aria-label="Редактировать">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 17.2V20h2.8L18.1 9.7l-2.8-2.8L5 17.2zM20.3 7.5c.4-.4.4-1 0-1.4l-2.4-2.4a1 1 0 0 0-1.4 0l-1.9 1.9 3.8 3.8 1.9-1.9z"></path></svg>
                            </a>
                            <form action="<?= h(url_for('admin/post/delete')) ?>" method="post">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= h($post['id']) ?>">
                                <button class="icon-button danger" type="submit" data-confirm="Удалить материал?" title="Удалить" aria-label="Удалить">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 19c0 1.1.9 2 2 2h8a2 2 0 0 0 2-2V7H6v12zM8 4l1-1h6l1 1h4v2H4V4h4z"></path></svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
