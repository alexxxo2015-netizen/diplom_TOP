<?php
declare(strict_types=1);

// Экранирует значение перед выводом в HTML.
function h(mixed $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

// Собирает внутреннюю ссылку на страницу приложения.
function url_for(string $page = 'home', array $params = []): string
{
    if ($page !== 'home') {
        $params = array_merge(['page' => $page], $params);
    }

    $query = http_build_query($params);
    return 'index.php' . ($query !== '' ? '?' . $query : '');
}

// Возвращает путь к статическому ресурсу внутри папки public/assets.
function asset_path(string $path): string
{
    return 'assets/' . ltrim($path, '/');
}

// Выполняет HTTP-редирект и завершает текущий запрос.
function redirect_to(string $url): never
{
    header('Location: ' . $url);
    exit;
}

// Создает и хранит CSRF-токен в сессии.
function csrf_token(): string
{
    if (empty($_SESSION['_csrf'])) {
        $_SESSION['_csrf'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['_csrf'];
}

// Возвращает скрытое поле формы с CSRF-токеном.
function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . h(csrf_token()) . '">';
}

// Проверяет, что POST-запрос пришел с корректным CSRF-токеном.
function verify_csrf(): void
{
    $postedToken = (string)($_POST['_csrf'] ?? '');
    if ($postedToken === '' || !hash_equals(csrf_token(), $postedToken)) {
        http_response_code(419);
        throw new RuntimeException('CSRF token mismatch');
    }
}

// Ограничивает обработчик только POST-запросами.
function require_post(): void
{
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
        http_response_code(405);
        throw new RuntimeException('Method not allowed');
    }
}

// Сохраняет одноразовое уведомление до следующего ответа пользователю.
function set_flash(string $type, string $message): void
{
    $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
}

// Возвращает flash-сообщения и сразу очищает их из сессии.
function consume_flash(): array
{
    $flash = $_SESSION['_flash'] ?? [];
    unset($_SESSION['_flash']);
    return $flash;
}

// Приводит дату к краткому виду для шаблонов.
function format_date(?string $date): string
{
    if (!$date) {
        return '';
    }

    $timestamp = strtotime($date);
    if (!$timestamp) {
        return h($date);
    }

    return date('d.m.Y', $timestamp);
}

// Примерно оценивает время чтения статьи по количеству слов.
function reading_minutes(string $body): int
{
    $words = preg_split('/\s+/u', trim(strip_tags($body))) ?: [];
    return max(1, (int)ceil(count(array_filter($words)) / 180));
}

// Обрезает длинный текст для краткого описания.
function excerpt_text(string $text, int $limit = 170): string
{
    $clean = trim(preg_replace('/\s+/u', ' ', strip_tags($text)) ?? '');
    if (mb_strlen($clean) <= $limit) {
        return $clean;
    }

    return rtrim(mb_substr($clean, 0, $limit - 1)) . '...';
}

// Создает человекочитаемый slug из заголовка на латинице.
function slugify(string $text): string
{
    $map = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e',
        'ж' => 'zh', 'з' => 'z', 'и' => 'i', 'й' => 'y', 'к' => 'k', 'л' => 'l', 'м' => 'm',
        'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r', 'с' => 's', 'т' => 't', 'у' => 'u',
        'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];

    $text = strtr(mb_strtolower($text), $map);
    $text = preg_replace('/[^a-z0-9]+/u', '-', $text) ?? '';
    $text = trim($text, '-');

    return $text !== '' ? $text : 'material-' . bin2hex(random_bytes(3));
}

// Приводит значение из формы к формату datetime для SQLite.
function normalize_datetime(?string $value): string
{
    $value = trim((string)$value);
    if ($value === '') {
        return date('Y-m-d H:i:s');
    }

    $timestamp = strtotime(str_replace('T', ' ', $value));
    return $timestamp ? date('Y-m-d H:i:s', $timestamp) : date('Y-m-d H:i:s');
}

// Преобразует дату из БД в формат datetime-local для формы.
function datetime_local_value(?string $value): string
{
    $timestamp = $value ? strtotime($value) : false;
    return $timestamp ? date('Y-m-d\TH:i', $timestamp) : date('Y-m-d\TH:i');
}

// Нормализует публичный относительный путь независимо от слешей ОС.
function normalize_public_relative_path(string $path): string
{
    return ltrim(str_replace('\\', '/', $path), '/');
}

// Проверяет, что файл относится к локальным пользовательским загрузкам.
function is_local_upload_path(string $path): bool
{
    return str_starts_with(normalize_public_relative_path($path), 'uploads/');
}

// Переводит код ошибки PHP-загрузки в понятное сообщение для CMS.
function upload_error_message(int $error): string
{
    return match ($error) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Файл слишком большой. Допустимый размер - до 5 МБ.',
        UPLOAD_ERR_PARTIAL => 'Файл загружен не полностью. Повторите попытку.',
        UPLOAD_ERR_NO_TMP_DIR => 'На сервере не настроена временная папка для загрузки.',
        UPLOAD_ERR_CANT_WRITE => 'Сервер не смог сохранить файл на диск.',
        UPLOAD_ERR_EXTENSION => 'Загрузка файла остановлена настройками PHP.',
        default => 'Не удалось загрузить изображение.',
    };
}

// Валидирует загруженный файл: размер, тип и наличие временного файла.
function validate_uploaded_image(?array $file): ?string
{
    if (!$file || !isset($file['error'])) {
        return null;
    }

    $error = (int)$file['error'];
    if ($error === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($error !== UPLOAD_ERR_OK) {
        return upload_error_message($error);
    }

    $size = (int)($file['size'] ?? 0);
    if ($size <= 0) {
        return 'Файл пустой. Загрузите изображение снова.';
    }

    if ($size > 5 * 1024 * 1024) {
        return 'Файл слишком большой. Допустимый размер - до 5 МБ.';
    }

    if (!is_uploaded_file((string)($file['tmp_name'] ?? ''))) {
        return 'Сервер не получил временный файл загрузки.';
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string)$file['tmp_name']);
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];

    if (!isset($allowed[$mime])) {
        return 'Допустимы только JPG, PNG, WEBP и GIF.';
    }

    return null;
}

// Сохраняет изображение в public/uploads и возвращает относительный путь.
function store_uploaded_image(?array $file, string $directory = 'posts'): array
{
    $validationError = validate_uploaded_image($file);
    if ($validationError !== null) {
        return ['ok' => false, 'error' => $validationError, 'path' => null];
    }

    if (!$file || (int)($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
        return ['ok' => true, 'error' => '', 'path' => null];
    }

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file((string)$file['tmp_name']);
    $extensions = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
        'image/gif' => 'gif',
    ];
    $extension = $extensions[$mime];

    $targetDirectory = PUBLIC_PATH . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . trim($directory, '\\/');
    if (!is_dir($targetDirectory)) {
        mkdir($targetDirectory, 0775, true);
    }

    $fileName = date('YmdHis') . '-' . bin2hex(random_bytes(8)) . '.' . $extension;
    $destination = $targetDirectory . DIRECTORY_SEPARATOR . $fileName;

    if (!move_uploaded_file((string)$file['tmp_name'], $destination)) {
        return ['ok' => false, 'error' => 'Сервер не смог сохранить изображение.', 'path' => null];
    }

    return ['ok' => true, 'error' => '', 'path' => 'uploads/' . trim($directory, '\\/') . '/' . $fileName];
}

// Удаляет только те файлы, которые лежат внутри безопасной папки uploads.
function delete_uploaded_image(string $path): void
{
    if (!is_local_upload_path($path)) {
        return;
    }

    $uploadsRoot = realpath(PUBLIC_PATH . DIRECTORY_SEPARATOR . 'uploads');
    $relativePath = normalize_public_relative_path($path);
    $absolutePath = PUBLIC_PATH . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
    $resolvedPath = realpath($absolutePath);

    if (!$uploadsRoot || !$resolvedPath || !is_file($resolvedPath)) {
        return;
    }

    if (!str_starts_with($resolvedPath, $uploadsRoot)) {
        return;
    }

    unlink($resolvedPath);
}
