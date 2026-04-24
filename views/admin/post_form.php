<section class="admin-shell">
    <aside class="admin-menu">
        <a href="<?= h(url_for('admin')) ?>">Обзор</a>
        <a class="active" href="<?= h(url_for('admin/posts')) ?>">Материалы</a>
        <a href="<?= h(url_for('admin/messages')) ?>">Заявки</a>
        <a href="<?= h(url_for('admin/settings')) ?>">Настройки</a>
    </aside>

    <div class="admin-content">
        <div class="section-head">
            <p class="eyebrow"><?= $isEditing ? 'Редактирование' : 'Создание' ?></p>
            <h1><?= $isEditing ? 'Редактировать материал' : 'Новый материал' ?></h1>
        </div>

        <form class="editor-form" method="post" action="" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="existing_cover_url" value="<?= h($post['cover_url']) ?>">
            <div class="form-grid">
                <label class="wide">
                    <span>Название</span>
                    <input type="text" name="title" value="<?= h($post['title']) ?>" required>
                    <?php if (!empty($errors['title'])): ?><em><?= h($errors['title']) ?></em><?php endif; ?>
                </label>

                <label>
                    <span>URL-slug</span>
                    <input type="text" name="slug" value="<?= h($post['slug']) ?>" placeholder="auto-from-title">
                </label>

                <label>
                    <span>Рубрика</span>
                    <select name="category_id" required>
                        <option value="">Выберите</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= h($category['id']) ?>" <?= (int)$post['category_id'] === (int)$category['id'] ? 'selected' : '' ?>>
                                <?= h($category['title']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <?php if (!empty($errors['category_id'])): ?><em><?= h($errors['category_id']) ?></em><?php endif; ?>
                </label>

                <label>
                    <span>Статус</span>
                    <select name="status">
                        <option value="draft" <?= $post['status'] === 'draft' ? 'selected' : '' ?>>Черновик</option>
                        <option value="published" <?= $post['status'] === 'published' ? 'selected' : '' ?>>Опубликовано</option>
                    </select>
                    <?php if (!empty($errors['status'])): ?><em><?= h($errors['status']) ?></em><?php endif; ?>
                </label>

                <label>
                    <span>Дата публикации</span>
                    <input type="datetime-local" name="published_at" value="<?= h(datetime_local_value($post['published_at'])) ?>">
                </label>

                <label class="wide">
                    <span>Изображение обложки</span>
                    <input type="file" name="cover_file" accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif" data-image-input>
                    <small>Загрузите JPG, PNG, WEBP или GIF размером до 5 МБ.</small>
                    <?php if (!empty($errors['cover_url'])): ?><em><?= h($errors['cover_url']) ?></em><?php endif; ?>
                </label>

                <?php if (!empty($post['cover_url'])): ?>
                    <div class="wide cover-preview" data-image-preview-wrap>
                        <div class="cover-preview-head">
                            <span>Текущее изображение</span>
                            <small><?= h($post['cover_url']) ?></small>
                        </div>
                        <img src="<?= h($post['cover_url']) ?>" alt="Текущая обложка" data-image-preview>
                    </div>
                <?php else: ?>
                    <div class="wide cover-preview cover-preview-empty" data-image-preview-wrap>
                        <div class="cover-preview-head">
                            <span>Изображение еще не загружено</span>
                            <small>После выбора файла появится предварительный просмотр.</small>
                        </div>
                        <img src="" alt="Предпросмотр обложки" data-image-preview hidden>
                    </div>
                <?php endif; ?>

                <label class="wide">
                    <span>Краткое описание</span>
                    <textarea name="excerpt" rows="3" data-count="220" required><?= h($post['excerpt']) ?></textarea>
                    <small class="char-count"></small>
                    <?php if (!empty($errors['excerpt'])): ?><em><?= h($errors['excerpt']) ?></em><?php endif; ?>
                </label>

                <label class="wide">
                    <span>Текст</span>
                    <textarea name="body" rows="13" data-count="4000" required><?= h($post['body']) ?></textarea>
                    <small class="char-count"></small>
                    <?php if (!empty($errors['body'])): ?><em><?= h($errors['body']) ?></em><?php endif; ?>
                </label>

                <label class="checkbox-line wide">
                    <input type="checkbox" name="featured" value="1" <?= (int)$post['featured'] === 1 ? 'checked' : '' ?>>
                    <span>Показывать в фокусе на главной</span>
                </label>
            </div>

            <div class="form-actions">
                <button class="button" type="submit">Сохранить</button>
                <a class="button button-ghost" href="<?= h(url_for('admin/posts')) ?>">Отмена</a>
            </div>
        </form>
    </div>
</section>
