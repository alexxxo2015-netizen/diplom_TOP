<?php
declare(strict_types=1);

// Подготавливает общие данные и подключает нужный шаблон страницы.
function render_view(string $template, array $data = []): void
{
    global $settings, $db;

    $pageTitle = $data['pageTitle'] ?? ($settings['site_name'] ?? 'MonoFrame');
    $flash = consume_flash();
    $isAdminPage = str_starts_with($template, 'admin/');
    $currentUser = current_user($db);

    extract($data, EXTR_SKIP);

    require VIEW_PATH . '/layout/header.php';
    require VIEW_PATH . '/' . $template;
    require VIEW_PATH . '/layout/footer.php';
}

// Центральный маршрутизатор: связывает параметр `page` с обработчиком запроса.
function dispatch(string $page, PDO $db, array $settings): void
{
    match ($page) {
        'home' => show_home($db),
        'catalog' => show_catalog($db),
        'article' => show_article($db),
        'about' => render_view('about.php', ['pageTitle' => 'О проекте']),
        'contact' => handle_contact($db),
        'admin/login' => handle_login($db),
        'admin/logout' => handle_logout(),
        'admin' => show_admin_dashboard($db),
        'admin/posts' => show_admin_posts($db),
        'admin/post/new' => handle_admin_post_form($db),
        'admin/post/edit' => handle_admin_post_form($db, (int)($_GET['id'] ?? 0)),
        'admin/post/delete' => handle_admin_post_delete($db),
        'admin/messages' => handle_admin_messages($db),
        'admin/message/status' => handle_admin_message_status($db),
        'admin/message/delete' => handle_admin_message_delete($db),
        'admin/settings' => handle_admin_settings($db),
        default => show_not_found(),
    };
}

// Отображает главную страницу.
function show_home(PDO $db): void
{
    render_view('home.php', [
        'pageTitle' => 'MonoFrame',
        'featuredPosts' => featured_posts($db),
        'latestPosts' => latest_posts($db, 4),
        'stats' => dashboard_stats($db),
    ]);
}

// Отображает каталог материалов с поиском и фильтрацией.
function show_catalog(PDO $db): void
{
    $query = trim((string)($_GET['q'] ?? ''));
    $categorySlug = trim((string)($_GET['category'] ?? ''));
    $categoryId = $categorySlug !== '' ? get_category_id_by_slug($db, $categorySlug) : null;

    render_view('catalog.php', [
        'pageTitle' => 'Материалы',
        'posts' => public_posts($db, $query, $categoryId),
        'categories' => all_categories($db),
        'query' => $query,
        'activeCategory' => $categorySlug,
    ]);
}

// Открывает страницу отдельной статьи.
function show_article(PDO $db): void
{
    $slug = trim((string)($_GET['slug'] ?? ''));
    $post = $slug !== '' ? find_post_by_slug($db, $slug) : null;

    if (!$post) {
        show_not_found();
        return;
    }

    render_view('article.php', [
        'pageTitle' => $post['title'],
        'post' => $post,
        'relatedPosts' => latest_posts($db, 3),
    ]);
}

// Обрабатывает страницу контактов и сохранение пользовательского сообщения.
function handle_contact(PDO $db): void
{
    $errors = [];
    $old = ['name' => '', 'email' => '', 'topic' => '', 'body' => ''];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        verify_csrf();
        $old = array_merge($old, $_POST);
        $result = store_message($db, $_POST);
        $errors = $result['errors'];

        if ($result['ok']) {
            set_flash('success', 'Сообщение отправлено. Редакция свяжется с вами.');
            redirect_to(url_for('contact'));
        }
    }

    render_view('contact.php', [
        'pageTitle' => 'Контакты',
        'errors' => $errors,
        'old' => $old,
    ]);
}

// Обрабатывает вход администратора в CMS.
function handle_login(PDO $db): void
{
    if (is_admin()) {
        redirect_to(url_for('admin'));
    }

    $error = '';
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        verify_csrf();
        if (attempt_login($db, (string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''))) {
            set_flash('success', 'Вы вошли в CMS.');
            redirect_to(url_for('admin'));
        }
        $error = 'Неверная почта или пароль.';
    }

    render_view('admin/login.php', [
        'pageTitle' => 'Вход в CMS',
        'error' => $error,
    ]);
}

// Завершает сеанс администратора.
function handle_logout(): void
{
    require_admin();
    require_post();
    verify_csrf();
    logout_user();
    set_flash('info', 'Сеанс завершен.');
    redirect_to(url_for('home'));
}

// Показывает обзорную страницу CMS со статистикой.
function show_admin_dashboard(PDO $db): void
{
    require_admin();

    render_view('admin/dashboard.php', [
        'pageTitle' => 'CMS',
        'stats' => dashboard_stats($db),
        'posts' => array_slice(admin_posts($db), 0, 5),
        'messages' => array_slice(admin_messages($db), 0, 5),
    ]);
}

// Показывает список материалов в CMS.
function show_admin_posts(PDO $db): void
{
    require_admin();
    render_view('admin/posts.php', [
        'pageTitle' => 'Материалы CMS',
        'posts' => admin_posts($db),
    ]);
}

// Создает или редактирует материал в административной панели.
function handle_admin_post_form(PDO $db, ?int $id = null): void
{
    require_admin();

    $existingPost = $id ? find_post_by_id($db, $id) : null;
    if ($id && !$existingPost) {
        show_not_found();
        return;
    }

    $errors = [];
    $old = $existingPost ?: [
        'title' => '',
        'slug' => '',
        'excerpt' => '',
        'body' => '',
        'category_id' => '',
        'cover_url' => '',
        'status' => 'draft',
        'featured' => 0,
        'published_at' => date('Y-m-d H:i:s'),
    ];

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        // При ошибке валидации сохраняет введенные значения, чтобы форма не очищалась.
        verify_csrf();
        $old = array_merge($old, $_POST);
        $old['cover_url'] = trim((string)($_POST['existing_cover_url'] ?? ($existingPost['cover_url'] ?? '')));
        $result = save_post($db, $_POST, $_FILES, $id, $existingPost);
        $errors = $result['errors'];

        if ($result['ok']) {
            set_flash('success', $id ? 'Материал обновлен.' : 'Материал создан.');
            redirect_to(url_for('admin/posts'));
        }
    }

    render_view('admin/post_form.php', [
        'pageTitle' => $id ? 'Редактирование' : 'Новый материал',
        'post' => $old,
        'errors' => $errors,
        'categories' => all_categories($db),
        'isEditing' => (bool)$id,
    ]);
}

// Удаляет материал из CMS.
function handle_admin_post_delete(PDO $db): void
{
    require_admin();
    require_post();
    verify_csrf();
    delete_post($db, (int)($_POST['id'] ?? 0));
    set_flash('info', 'Материал удален.');
    redirect_to(url_for('admin/posts'));
}

// Показывает список обращений из формы контактов.
function handle_admin_messages(PDO $db): void
{
    require_admin();
    render_view('admin/messages.php', [
        'pageTitle' => 'Заявки',
        'messages' => admin_messages($db),
    ]);
}

// Меняет статус выбранного обращения.
function handle_admin_message_status(PDO $db): void
{
    require_admin();
    require_post();
    verify_csrf();
    set_message_status($db, (int)($_POST['id'] ?? 0), (string)($_POST['status'] ?? 'read'));
    set_flash('success', 'Статус обращения обновлен.');
    redirect_to(url_for('admin/messages'));
}

// Удаляет обращение из CMS.
function handle_admin_message_delete(PDO $db): void
{
    require_admin();
    require_post();
    verify_csrf();
    delete_message($db, (int)($_POST['id'] ?? 0));
    set_flash('info', 'Обращение удалено.');
    redirect_to(url_for('admin/messages'));
}

// Сохраняет редактируемые текстовые настройки сайта.
function handle_admin_settings(PDO $db): void
{
    require_admin();
    global $settings;

    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
        verify_csrf();
        save_settings($db, $_POST);
        set_flash('success', 'Настройки сохранены.');
        redirect_to(url_for('admin/settings'));
    }

    render_view('admin/settings.php', [
        'pageTitle' => 'Настройки сайта',
        'settingsForm' => $settings,
    ]);
}

// Возвращает страницу 404 для отсутствующих маршрутов и материалов.
function show_not_found(): void
{
    http_response_code(404);
    render_view('error.php', [
        'pageTitle' => 'Страница не найдена',
        'message' => 'Такой страницы нет или материал снят с публикации.',
        'details' => '',
    ]);
}
