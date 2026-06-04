<?php

declare(strict_types=1);

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$config = require __DIR__ . '/../config.php';

function app_config(): array
{
    global $config;

    return $config;
}

function current_user(): ?array
{
    return $_SESSION['user'] ?? null;
}

function is_logged_in(): bool
{
    return current_user() !== null;
}

function login_user(string $username, string $password): bool
{
    $users = app_config()['users'];
    $username = strtolower(trim($username));

    if (!isset($users[$username])) {
        return false;
    }

    $user = $users[$username];

    if (!password_verify($password, $user['password_hash'])) {
        return false;
    }

    session_regenerate_id(true);
    $_SESSION['user'] = [
        'username' => $username,
        'name' => $user['name'],
        'roles' => $user['roles'],
    ];

    return true;
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: /index.php');
        exit;
    }
}

function user_has_role(array $allowedRoles): bool
{
    $user = current_user();

    if ($user === null) {
        return false;
    }

    return count(array_intersect($user['roles'], $allowedRoles)) > 0;
}

function visible_modules(): array
{
    return array_values(array_filter(
        app_config()['modules'],
        static fn (array $module): bool => user_has_role($module['roles'])
    ));
}

function find_module(string $id): ?array
{
    foreach (app_config()['modules'] as $module) {
        if ($module['id'] === $id) {
            return $module;
        }
    }

    return null;
}

function require_module_access(string $moduleId): array
{
    require_login();

    $module = find_module($moduleId);

    if ($module === null || !user_has_role($module['roles'])) {
        http_response_code(403);
        require __DIR__ . '/../includes/forbidden.php';
        exit;
    }

    return $module;
}

function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
