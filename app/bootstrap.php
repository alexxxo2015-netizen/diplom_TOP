<?php
declare(strict_types=1);

// Базовые пути проекта используются во всех слоях приложения.
define('BASE_PATH', dirname(__DIR__));
define('APP_PATH', __DIR__);
define('PUBLIC_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'public');
define('VIEW_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'views');
define('STORAGE_PATH', BASE_PATH . DIRECTORY_SEPARATOR . 'storage');

// Фиксирует часовой пояс и кодировку для корректной работы дат и кириллицы.
date_default_timezone_set('Asia/Yekaterinburg');
mb_internal_encoding('UTF-8');

if (session_status() !== PHP_SESSION_ACTIVE) {
    // Сессия нужна для авторизации администратора, flash-сообщений и CSRF-защиты.
    session_set_cookie_params([
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Подключает вспомогательные модули бэкенда.
require_once APP_PATH . '/helpers.php';
require_once APP_PATH . '/database.php';
require_once APP_PATH . '/auth.php';
require_once APP_PATH . '/content.php';
require_once APP_PATH . '/controllers.php';

// Инициализирует БД и подгружает настройки сайта для текущего запроса.
$db = open_database();
setup_database($db);
$settings = load_settings($db);
