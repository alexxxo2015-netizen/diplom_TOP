<?php
declare(strict_types=1);

// Подключает инициализацию приложения: сессию, БД, настройки и функции.
require_once dirname(__DIR__) . '/app/bootstrap.php';

// Определяет текущую страницу по query-параметру `page`.
$page = trim((string)($_GET['page'] ?? 'home'));

try {
    // Передает управление центральному маршрутизатору.
    dispatch($page, $db, $settings);
} catch (Throwable $exception) {
    http_response_code(500);
    // На случай сбоя показывает безопасную страницу ошибки вместо падения приложения.
    render_view('error.php', [
        'pageTitle' => 'Ошибка',
        'message' => 'Сайт временно не может обработать запрос. Проверьте настройки PHP и SQLite.',
        'details' => getenv('APP_DEBUG') ? $exception->getMessage() : '',
    ]);
}
