<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pageTitle) ?> | <?= h($settings['site_name'] ?? 'MonoFrame') ?></title>
    <meta name="description" content="<?= h($settings['site_tagline'] ?? '') ?>">
    <link rel="stylesheet" href="<?= h(asset_path('css/styles.css')) ?>">
</head>
<body class="<?= $isAdminPage ? 'is-admin-page' : 'is-public-page' ?>">
<header class="topbar">
    <a class="brand" href="<?= h(url_for()) ?>" aria-label="На главную">
        <span class="brand-mark"></span>
        <span><?= h($settings['site_name'] ?? 'MonoFrame') ?></span>
    </a>

    <nav class="main-nav" aria-label="Основная навигация">
        <a href="<?= h(url_for()) ?>">Главная</a>
        <a href="<?= h(url_for('catalog')) ?>">Материалы</a>
        <a href="<?= h(url_for('about')) ?>">О проекте</a>
        <a href="<?= h(url_for('contact')) ?>">Контакты</a>
    </nav>

    <div class="topbar-actions">
        <?php if ($currentUser): ?>
            <a class="text-link" href="<?= h(url_for('admin')) ?>">CMS</a>
            <form action="<?= h(url_for('admin/logout')) ?>" method="post">
                <?= csrf_field() ?>
                <button class="icon-button" type="submit" title="Выйти" aria-label="Выйти из CMS">
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 17l1.4-1.4-2.6-2.6H20v-2H8.8l2.6-2.6L10 7l-5 5 5 5z"></path>
                        <path d="M4 4h9v2H6v12h7v2H4V4z"></path>
                    </svg>
                </button>
            </form>
        <?php else: ?>
            <a class="outline-link" href="<?= h(url_for('admin/login')) ?>">CMS</a>
        <?php endif; ?>
    </div>
</header>

<?php if ($flash): ?>
    <div class="flash-stack" role="status" aria-live="polite">
        <?php foreach ($flash as $item): ?>
            <div class="flash flash-<?= h($item['type']) ?>"><?= h($item['message']) ?></div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main>
