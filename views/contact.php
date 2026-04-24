<section class="page-hero compact">
    <p class="eyebrow">Связь</p>
    <h1>Предложить материал</h1>
    <p>Отправьте тему, объект или идею для публикации. Сообщение попадет в CMS и будет доступно редактору.</p>
</section>

<section class="contact-layout">
    <form class="panel-form" action="<?= h(url_for('contact')) ?>" method="post" novalidate>
        <?= csrf_field() ?>
        <label>
            <span>Имя</span>
            <input type="text" name="name" value="<?= h($old['name']) ?>" required>
            <?php if (!empty($errors['name'])): ?><em><?= h($errors['name']) ?></em><?php endif; ?>
        </label>
        <label>
            <span>Почта</span>
            <input type="email" name="email" value="<?= h($old['email']) ?>" required>
            <?php if (!empty($errors['email'])): ?><em><?= h($errors['email']) ?></em><?php endif; ?>
        </label>
        <label>
            <span>Тема</span>
            <input type="text" name="topic" value="<?= h($old['topic']) ?>" required>
            <?php if (!empty($errors['topic'])): ?><em><?= h($errors['topic']) ?></em><?php endif; ?>
        </label>
        <label>
            <span>Сообщение</span>
            <textarea name="body" rows="7" data-count="600" required><?= h($old['body']) ?></textarea>
            <small class="char-count"></small>
            <?php if (!empty($errors['body'])): ?><em><?= h($errors['body']) ?></em><?php endif; ?>
        </label>
        <button class="button" type="submit">Отправить</button>
    </form>

    <aside class="contact-panel">
        <div>
            <span class="eyebrow">Почта</span>
            <a href="mailto:<?= h($settings['contact_email'] ?? '') ?>"><?= h($settings['contact_email'] ?? '') ?></a>
        </div>
        <div>
            <span class="eyebrow">Телефон</span>
            <a href="tel:<?= h(preg_replace('/\D+/', '', $settings['contact_phone'] ?? '')) ?>"><?= h($settings['contact_phone'] ?? '') ?></a>
        </div>
        <div>
            <span class="eyebrow">Время</span>
            <p><?= h($settings['office_hours'] ?? '') ?></p>
        </div>
    </aside>
</section>
