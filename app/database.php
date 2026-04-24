<?php
declare(strict_types=1);

// Открывает подключение к SQLite и включает строгий режим ошибок.
function open_database(): PDO
{
    if (!is_dir(STORAGE_PATH)) {
        mkdir(STORAGE_PATH, 0775, true);
    }

    $pdo = new PDO('sqlite:' . STORAGE_PATH . DIRECTORY_SEPARATOR . 'monoframe.sqlite');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');

    return $pdo;
}

// Создает таблицы приложения при первом запуске.
function setup_database(PDO $db): void
{
    $db->exec(
        "CREATE TABLE IF NOT EXISTS users (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL UNIQUE,
            password_hash TEXT NOT NULL,
            created_at TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS settings (
            key TEXT PRIMARY KEY,
            value TEXT NOT NULL
        );

        CREATE TABLE IF NOT EXISTS categories (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            sort_order INTEGER NOT NULL DEFAULT 0
        );

        CREATE TABLE IF NOT EXISTS posts (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            title TEXT NOT NULL,
            slug TEXT NOT NULL UNIQUE,
            excerpt TEXT NOT NULL,
            body TEXT NOT NULL,
            category_id INTEGER NOT NULL,
            cover_url TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'draft',
            featured INTEGER NOT NULL DEFAULT 0,
            published_at TEXT NOT NULL,
            created_at TEXT NOT NULL,
            updated_at TEXT NOT NULL,
            FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
        );

        CREATE TABLE IF NOT EXISTS messages (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL,
            email TEXT NOT NULL,
            topic TEXT NOT NULL,
            body TEXT NOT NULL,
            status TEXT NOT NULL DEFAULT 'new',
            created_at TEXT NOT NULL
        );"
    );

    seed_database($db);
}

// Проверяет, есть ли в таблице хотя бы одна запись.
function table_is_empty(PDO $db, string $table): bool
{
    $count = (int)$db->query("SELECT COUNT(*) FROM {$table}")->fetchColumn();
    return $count === 0;
}

// Заполняет новую базу демонстрационными данными для готового старта проекта.
function seed_database(PDO $db): void
{
    if (table_is_empty($db, 'users')) {
        $stmt = $db->prepare('INSERT INTO users (name, email, password_hash, created_at) VALUES (?, ?, ?, ?)');
        $stmt->execute([
            'Администратор',
            'admin@monoframe.local',
            password_hash('admin123', PASSWORD_DEFAULT),
            date('Y-m-d H:i:s'),
        ]);
    }

    if (table_is_empty($db, 'settings')) {
        $settings = [
            'site_name' => 'MonoFrame',
            'site_tagline' => 'Журнал о современной архитектуре и тихих городских сценариях.',
            'hero_note' => 'Архитектура, общественные пространства, визуальные исследования.',
            'contact_email' => 'editor@monoframe.local',
            'contact_phone' => '+7 900 000-00-00',
            'office_hours' => 'Пн-Пт, 10:00-18:00',
        ];
        $stmt = $db->prepare('INSERT INTO settings (key, value) VALUES (?, ?)');
        foreach ($settings as $key => $value) {
            $stmt->execute([$key, $value]);
        }
    }

    if (table_is_empty($db, 'categories')) {
        $categories = [
            ['Общественные пространства', 'public-spaces', 10],
            ['Жилье', 'housing', 20],
            ['Галерея', 'gallery', 30],
            ['Исследования', 'research', 40],
        ];
        $stmt = $db->prepare('INSERT INTO categories (title, slug, sort_order) VALUES (?, ?, ?)');
        foreach ($categories as $category) {
            $stmt->execute($category);
        }
    }

    if (table_is_empty($db, 'posts')) {
        $posts = [
            [
                'title' => 'Тихая площадь у воды',
                'slug' => 'quiet-water-square',
                'excerpt' => 'Как небольшая набережная превращается в точку притяжения без лишней визуальной нагрузки.',
                'body' => "Проект показывает, что городской центр может быть спокойным. Здесь нет перегруженных форм и случайного декора: главную роль играют пропорции, маршрут и открытая линия воды.\n\nПлощадь собрана вокруг длинной скамьи, низкой подсветки и ряда деревьев. Материалы выбраны сдержанно, чтобы человек видел не покрытие, а собственный сценарий движения.\n\nТакой подход особенно ценен для районов, где общественное пространство должно работать каждый день: утром как транзит, днем как место паузы, вечером как мягкий городской зал.",
                'category_slug' => 'public-spaces',
                'cover_url' => 'assets/images/covers/quiet-water-square.png',
                'status' => 'published',
                'featured' => 1,
                'published_at' => date('Y-m-d H:i:s', strtotime('-8 days')),
            ],
            [
                'title' => 'Дом с внутренним двором',
                'slug' => 'courtyard-housing',
                'excerpt' => 'Минималистичный жилой квартал, где двор становится продолжением квартиры.',
                'body' => "В этом квартале фасад не стремится быть громким. Его задача точнее: защитить приватность, сохранить ритм улицы и открыть двор для жителей.\n\nПервый этаж занят общими функциями: мастерскими, небольшой кофейней и комнатой для встреч. Благодаря этому граница между домом и городом становится живой, но не шумной.\n\nВнутренний двор решен как серия небольших зон. Он не имитирует парк, а предлагает понятную инфраструктуру для коротких встреч, детских игр и тихой работы на воздухе.",
                'category_slug' => 'housing',
                'cover_url' => 'assets/images/covers/courtyard-housing.png',
                'status' => 'published',
                'featured' => 1,
                'published_at' => date('Y-m-d H:i:s', strtotime('-14 days')),
            ],
            [
                'title' => 'Станция как городская комната',
                'slug' => 'station-as-room',
                'excerpt' => 'Транспортный узел может быть не только потоком, но и местом ожидания с человеческим масштабом.',
                'body' => "Станции часто проектируют как механизмы пропуска людей. Этот проект предлагает иной взгляд: транспортная инфраструктура становится комнатой, где есть свет, обзор и ясные точки ориентации.\n\nГлавный прием - крупный навес на тонких опорах. Он объединяет платформу, площадь и входы в соседние сервисы, не закрывая городскую перспективу.\n\nВ отделке использованы долговечные материалы: металл, бетон, стекло и дерево в местах касания. Получается строгая, но не холодная среда.",
                'category_slug' => 'research',
                'cover_url' => 'assets/images/covers/station-as-room.png',
                'status' => 'published',
                'featured' => 0,
                'published_at' => date('Y-m-d H:i:s', strtotime('-21 days')),
            ],
            [
                'title' => 'Галерея света и бетона',
                'slug' => 'light-and-concrete-gallery',
                'excerpt' => 'Фотоэссе о том, как естественный свет меняет восприятие тяжелых материалов.',
                'body' => "Бетон редко бывает одинаковым. Утром он выглядит почти бумажным, днем показывает массу, а вечером становится фоном для теней.\n\nСерия снимков собрана вокруг одной идеи: архитектуру стоит рассматривать не только как объект, но и как состояние. Свет меняет границы, глубину и даже ощущение температуры.\n\nМатериалы в этой галерее не спорят между собой. Они дают кадру дисциплину, а человеку - возможность увидеть пространство без визуального шума.",
                'category_slug' => 'gallery',
                'cover_url' => 'assets/images/covers/light-and-concrete-gallery.png',
                'status' => 'published',
                'featured' => 0,
                'published_at' => date('Y-m-d H:i:s', strtotime('-27 days')),
            ],
        ];

        // Сначала строит соответствие slug -> id, чтобы корректно связать статьи и рубрики.
        $categoryIds = [];
        foreach ($db->query('SELECT id, slug FROM categories') as $category) {
            $categoryIds[$category['slug']] = (int)$category['id'];
        }

        $stmt = $db->prepare(
            'INSERT INTO posts
                (title, slug, excerpt, body, category_id, cover_url, status, featured, published_at, created_at, updated_at)
             VALUES
                (:title, :slug, :excerpt, :body, :category_id, :cover_url, :status, :featured, :published_at, :created_at, :updated_at)'
        );

        // Затем добавляет стартовые публикации с уже подготовленными локальными обложками.
        foreach ($posts as $post) {
            $now = date('Y-m-d H:i:s');
            $stmt->execute([
                ':title' => $post['title'],
                ':slug' => $post['slug'],
                ':excerpt' => $post['excerpt'],
                ':body' => $post['body'],
                ':category_id' => $categoryIds[$post['category_slug']],
                ':cover_url' => $post['cover_url'],
                ':status' => $post['status'],
                ':featured' => $post['featured'],
                ':published_at' => $post['published_at'],
                ':created_at' => $now,
                ':updated_at' => $now,
            ]);
        }
    }
}
