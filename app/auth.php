<?php
declare(strict_types=1);

// Проверяет, вошел ли администратор в CMS.
function is_admin(): bool
{
    return isset($_SESSION['user_id']);
}

// Возвращает текущего администратора по данным сессии.
function current_user(PDO $db): ?array
{
    if (!is_admin()) {
        return null;
    }

    $stmt = $db->prepare('SELECT id, name, email, created_at FROM users WHERE id = ?');
    $stmt->execute([(int)$_SESSION['user_id']]);
    $user = $stmt->fetch();

    return $user ?: null;
}

// Проверяет логин и пароль и открывает администраторскую сессию.
function attempt_login(PDO $db, string $email, string $password): bool
{
    $stmt = $db->prepare('SELECT * FROM users WHERE email = ? LIMIT 1');
    $stmt->execute([trim(mb_strtolower($email))]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];

    return true;
}

// Завершает сессию администратора.
function logout_user(): void
{
    unset($_SESSION['user_id']);
    session_regenerate_id(true);
}

// Перенаправляет на страницу входа, если пользователь не авторизован.
function require_admin(): void
{
    if (!is_admin()) {
        set_flash('info', 'Войдите в CMS, чтобы продолжить.');
        redirect_to(url_for('admin/login'));
    }
}
