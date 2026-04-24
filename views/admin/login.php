<section class="auth-page">
    <form class="auth-card" action="<?= h(url_for('admin/login')) ?>" method="post">
        <?= csrf_field() ?>
        <p class="eyebrow">CMS</p>
        <h1>Вход редактора</h1>
        <?php if ($error): ?>
            <div class="form-error"><?= h($error) ?></div>
        <?php endif; ?>
        <label>
            <span>Почта</span>
            <input type="email" name="email" value="admin@monoframe.local" autocomplete="username" required>
        </label>
        <label>
            <span>Пароль</span>
            <input type="password" name="password" value="admin123" autocomplete="current-password" required>
        </label>
        <button class="button" type="submit">Войти</button>
        <p class="muted">Демо-доступ: admin@monoframe.local / admin123</p>
    </form>
</section>
