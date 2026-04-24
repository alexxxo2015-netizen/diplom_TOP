<?php
declare(strict_types=1);

// Загружает текстовые настройки сайта в обычный ассоциативный массив.
function load_settings(PDO $db): array
{
    $settings = [];
    foreach ($db->query('SELECT key, value FROM settings') as $row) {
        $settings[$row['key']] = $row['value'];
    }

    return $settings;
}

// Сохраняет только разрешенные настройки, чтобы не принимать лишние поля из формы.
function save_settings(PDO $db, array $input): void
{
    $allowed = ['site_name', 'site_tagline', 'hero_note', 'contact_email', 'contact_phone', 'office_hours'];
    $stmt = $db->prepare(
        'INSERT INTO settings (key, value) VALUES (:key, :value)
         ON CONFLICT(key) DO UPDATE SET value = excluded.value'
    );

    foreach ($allowed as $key) {
        $stmt->execute([
            ':key' => $key,
            ':value' => trim((string)($input[$key] ?? '')),
        ]);
    }
}

// Возвращает список рубрик для публичной части и CMS.
function all_categories(PDO $db): array
{
    return $db
        ->query('SELECT * FROM categories ORDER BY sort_order ASC, title ASC')
        ->fetchAll();
}

// Ищет идентификатор рубрики по ее slug.
function get_category_id_by_slug(PDO $db, string $slug): ?int
{
    $stmt = $db->prepare('SELECT id FROM categories WHERE slug = ? LIMIT 1');
    $stmt->execute([$slug]);
    $id = $stmt->fetchColumn();

    return $id ? (int)$id : null;
}

// Собирает список опубликованных материалов с поиском и фильтром по рубрике.
function public_posts(PDO $db, string $query = '', ?int $categoryId = null): array
{
    $sql = "SELECT posts.*, categories.title AS category_title, categories.slug AS category_slug
            FROM posts
            JOIN categories ON categories.id = posts.category_id
            WHERE posts.status = 'published'";
    $params = [];

    if ($query !== '') {
        $sql .= ' AND (posts.title LIKE :query OR posts.excerpt LIKE :query OR posts.body LIKE :query)';
        $params[':query'] = '%' . $query . '%';
    }

    if ($categoryId) {
        $sql .= ' AND posts.category_id = :category_id';
        $params[':category_id'] = $categoryId;
    }

    $sql .= ' ORDER BY posts.published_at DESC';
    $stmt = $db->prepare($sql);
    $stmt->execute($params);

    return $stmt->fetchAll();
}

// Возвращает материалы, отмеченные для главного экрана.
function featured_posts(PDO $db, int $limit = 2): array
{
    $stmt = $db->prepare(
        "SELECT posts.*, categories.title AS category_title, categories.slug AS category_slug
         FROM posts
         JOIN categories ON categories.id = posts.category_id
         WHERE posts.status = 'published' AND posts.featured = 1
         ORDER BY posts.published_at DESC
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

// Возвращает последние опубликованные материалы в ленту.
function latest_posts(PDO $db, int $limit = 3): array
{
    $stmt = $db->prepare(
        "SELECT posts.*, categories.title AS category_title, categories.slug AS category_slug
         FROM posts
         JOIN categories ON categories.id = posts.category_id
         WHERE posts.status = 'published'
         ORDER BY posts.published_at DESC
         LIMIT :limit"
    );
    $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();

    return $stmt->fetchAll();
}

// Ищет опубликованную статью по slug для страницы материала.
function find_post_by_slug(PDO $db, string $slug): ?array
{
    $stmt = $db->prepare(
        "SELECT posts.*, categories.title AS category_title, categories.slug AS category_slug
         FROM posts
         JOIN categories ON categories.id = posts.category_id
         WHERE posts.slug = ? AND posts.status = 'published'
         LIMIT 1"
    );
    $stmt->execute([$slug]);
    $post = $stmt->fetch();

    return $post ?: null;
}

// Возвращает полный список материалов для административной панели.
function admin_posts(PDO $db): array
{
    return $db
        ->query(
            "SELECT posts.*, categories.title AS category_title
             FROM posts
             JOIN categories ON categories.id = posts.category_id
             ORDER BY posts.updated_at DESC"
        )
        ->fetchAll();
}

// Ищет запись по id для редактирования в CMS.
function find_post_by_id(PDO $db, int $id): ?array
{
    $stmt = $db->prepare('SELECT * FROM posts WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $post = $stmt->fetch();

    return $post ?: null;
}

// Подбирает уникальный slug, если базовый вариант уже занят.
function unique_post_slug(PDO $db, string $baseSlug, ?int $ignoreId = null): string
{
    $slug = $baseSlug;
    $suffix = 2;

    while (true) {
        $sql = 'SELECT id FROM posts WHERE slug = ?';
        $params = [$slug];

        if ($ignoreId) {
            $sql .= ' AND id != ?';
            $params[] = $ignoreId;
        }

        $stmt = $db->prepare($sql . ' LIMIT 1');
        $stmt->execute($params);

        if (!$stmt->fetch()) {
            return $slug;
        }

        $slug = $baseSlug . '-' . $suffix;
        $suffix++;
    }
}

// Выполняет серверную валидацию полей статьи и загружаемой обложки.
function validate_post(PDO $db, array $input, array $files = [], ?array $existingPost = null): array
{
    $errors = [];

    if (mb_strlen(trim((string)($input['title'] ?? ''))) < 3) {
        $errors['title'] = 'Укажите название не короче 3 символов.';
    }

    if (mb_strlen(trim((string)($input['excerpt'] ?? ''))) < 20) {
        $errors['excerpt'] = 'Добавьте краткое описание материала.';
    }

    if (mb_strlen(trim((string)($input['body'] ?? ''))) < 80) {
        $errors['body'] = 'Текст материала должен быть подробнее.';
    }

    $categoryId = (int)($input['category_id'] ?? 0);
    $stmt = $db->prepare('SELECT COUNT(*) FROM categories WHERE id = ?');
    $stmt->execute([$categoryId]);
    if ((int)$stmt->fetchColumn() === 0) {
        $errors['category_id'] = 'Выберите рубрику.';
    }

    $status = (string)($input['status'] ?? '');
    if (!in_array($status, ['draft', 'published'], true)) {
        $errors['status'] = 'Выберите статус публикации.';
    }

    $coverError = validate_uploaded_image($files['cover_file'] ?? null);
    if ($coverError !== null) {
        $errors['cover_url'] = $coverError;
    }

    $existingCover = trim((string)($input['existing_cover_url'] ?? ($existingPost['cover_url'] ?? '')));
    $hasUploadedCover = isset($files['cover_file']) && (int)($files['cover_file']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    if (!$hasUploadedCover && $existingCover === '') {
        $errors['cover_url'] = 'Загрузите изображение обложки.';
    }

    return $errors;
}

// Сохраняет новую статью или обновляет существующую запись вместе с обложкой.
function save_post(PDO $db, array $input, array $files = [], ?int $id = null, ?array $existingPost = null): array
{
    $errors = validate_post($db, $input, $files, $existingPost);
    if ($errors) {
        return ['ok' => false, 'errors' => $errors, 'id' => $id];
    }

    // Сначала сохраняет изображение, чтобы затем записать его путь в БД.
    $uploadResult = store_uploaded_image($files['cover_file'] ?? null, 'posts');
    if (!$uploadResult['ok']) {
        return ['ok' => false, 'errors' => ['cover_url' => $uploadResult['error']], 'id' => $id];
    }

    $title = trim((string)$input['title']);
    $baseSlug = slugify(trim((string)($input['slug'] ?? '')) ?: $title);
    $slug = unique_post_slug($db, $baseSlug, $id);
    $now = date('Y-m-d H:i:s');
    $coverUrl = trim((string)($input['existing_cover_url'] ?? ($existingPost['cover_url'] ?? '')));
    if (!empty($uploadResult['path'])) {
        $coverUrl = (string)$uploadResult['path'];
    }

    $data = [
        ':title' => $title,
        ':slug' => $slug,
        ':excerpt' => trim((string)$input['excerpt']),
        ':body' => trim((string)$input['body']),
        ':category_id' => (int)$input['category_id'],
        ':cover_url' => $coverUrl,
        ':status' => (string)$input['status'],
        ':featured' => isset($input['featured']) ? 1 : 0,
        ':published_at' => normalize_datetime((string)($input['published_at'] ?? '')),
        ':updated_at' => $now,
    ];

    if ($id) {
        // При обновлении оставляет старую обложку, если новая не была загружена.
        $data[':id'] = $id;
        $stmt = $db->prepare(
            'UPDATE posts
             SET title = :title, slug = :slug, excerpt = :excerpt, body = :body,
                 category_id = :category_id, cover_url = :cover_url, status = :status,
                 featured = :featured, published_at = :published_at, updated_at = :updated_at
             WHERE id = :id'
        );
        try {
            $stmt->execute($data);
        } catch (Throwable $exception) {
            if (!empty($uploadResult['path'])) {
                delete_uploaded_image((string)$uploadResult['path']);
            }
            throw $exception;
        }

        // После успешной замены удаляет предыдущий локальный файл обложки.
        if (!empty($uploadResult['path']) && $existingPost) {
            delete_uploaded_image((string)$existingPost['cover_url']);
        }

        return ['ok' => true, 'errors' => [], 'id' => $id];
    }

    // Для новой записи добавляет дату создания.
    $data[':created_at'] = $now;
    $stmt = $db->prepare(
        'INSERT INTO posts
            (title, slug, excerpt, body, category_id, cover_url, status, featured, published_at, created_at, updated_at)
         VALUES
            (:title, :slug, :excerpt, :body, :category_id, :cover_url, :status, :featured, :published_at, :created_at, :updated_at)'
    );
    try {
        $stmt->execute($data);
    } catch (Throwable $exception) {
        if (!empty($uploadResult['path'])) {
            delete_uploaded_image((string)$uploadResult['path']);
        }
        throw $exception;
    }

    return ['ok' => true, 'errors' => [], 'id' => (int)$db->lastInsertId()];
}

// Удаляет статью и при необходимости ее локальную обложку.
function delete_post(PDO $db, int $id): void
{
    $post = find_post_by_id($db, $id);
    $stmt = $db->prepare('DELETE FROM posts WHERE id = ?');
    $stmt->execute([$id]);

    if ($post) {
        delete_uploaded_image((string)$post['cover_url']);
    }
}

// Сохраняет обращение из публичной формы контактов.
function store_message(PDO $db, array $input): array
{
    $errors = [];
    $name = trim((string)($input['name'] ?? ''));
    $email = trim((string)($input['email'] ?? ''));
    $topic = trim((string)($input['topic'] ?? ''));
    $body = trim((string)($input['body'] ?? ''));

    if (mb_strlen($name) < 2) {
        $errors['name'] = 'Укажите имя.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Укажите корректную почту.';
    }
    if (mb_strlen($topic) < 4) {
        $errors['topic'] = 'Укажите тему обращения.';
    }
    if (mb_strlen($body) < 20) {
        $errors['body'] = 'Сообщение слишком короткое.';
    }

    if ($errors) {
        return ['ok' => false, 'errors' => $errors];
    }

    $stmt = $db->prepare(
        'INSERT INTO messages (name, email, topic, body, status, created_at)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$name, $email, $topic, $body, 'new', date('Y-m-d H:i:s')]);

    return ['ok' => true, 'errors' => []];
}

// Возвращает список заявок для административной панели.
function admin_messages(PDO $db): array
{
    return $db
        ->query('SELECT * FROM messages ORDER BY created_at DESC')
        ->fetchAll();
}

// Меняет статус заявки на новый, прочитанный или архивный.
function set_message_status(PDO $db, int $id, string $status): void
{
    if (!in_array($status, ['new', 'read', 'archived'], true)) {
        $status = 'read';
    }

    $stmt = $db->prepare('UPDATE messages SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
}

// Полностью удаляет заявку из базы.
function delete_message(PDO $db, int $id): void
{
    $stmt = $db->prepare('DELETE FROM messages WHERE id = ?');
    $stmt->execute([$id]);
}

// Считает ключевые показатели для виджетов CMS.
function dashboard_stats(PDO $db): array
{
    return [
        'published' => (int)$db->query("SELECT COUNT(*) FROM posts WHERE status = 'published'")->fetchColumn(),
        'drafts' => (int)$db->query("SELECT COUNT(*) FROM posts WHERE status = 'draft'")->fetchColumn(),
        'messages' => (int)$db->query("SELECT COUNT(*) FROM messages WHERE status = 'new'")->fetchColumn(),
        'categories' => (int)$db->query('SELECT COUNT(*) FROM categories')->fetchColumn(),
    ];
}
