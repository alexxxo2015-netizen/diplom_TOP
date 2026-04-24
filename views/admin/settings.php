<section class="admin-shell">
    <aside class="admin-menu">
        <a href="<?= h(url_for('admin')) ?>">Обзор</a>
        <a href="<?= h(url_for('admin/posts')) ?>">Материалы</a>
        <a href="<?= h(url_for('admin/messages')) ?>">Заявки</a>
        <a class="active" href="<?= h(url_for('admin/settings')) ?>">Настройки</a>
    </aside>

    <div class="admin-content">
        <div class="section-head">
            <p class="eyebrow">CMS</p>
            <h1>Настройки сайта</h1>
        </div>

        <form class="editor-form" method="post" action="<?= h(url_for('admin/settings')) ?>">
            <?= csrf_field() ?>
            <div class="form-grid">
                <label>
                    <span>Название</span>
                    <input type="text" name="site_name" value="<?= h($settingsForm['site_name'] ?? '') ?>">
                </label>
                <label>
                    <span>Почта</span>
                    <input type="email" name="contact_email" value="<?= h($settingsForm['contact_email'] ?? '') ?>">
                </label>
                <label>
                    <span>Телефон</span>
                    <input type="text" name="contact_phone" value="<?= h($settingsForm['contact_phone'] ?? '') ?>">
                </label>
                <label>
                    <span>Время работы</span>
                    <input type="text" name="office_hours" value="<?= h($settingsForm['office_hours'] ?? '') ?>">
                </label>
                <label class="wide">
                    <span>Подзаголовок</span>
                    <textarea name="site_tagline" rows="3"><?= h($settingsForm['site_tagline'] ?? '') ?></textarea>
                </label>
                <label class="wide">
                    <span>Строка в hero</span>
                    <input type="text" name="hero_note" value="<?= h($settingsForm['hero_note'] ?? '') ?>">
                </label>
            </div>
            <div class="form-actions">
                <button class="button" type="submit">Сохранить</button>
            </div>
        </form>
    </div>
</section>
