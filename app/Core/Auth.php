<?php
namespace App\Core;

/**
 * Clase Auth
 * ---------------------------------------
 * Maneja login, logout y sesión
 */
class Auth
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function attempt(string $username, string $password): bool
    {
        self::start();

        $config = require __DIR__ . '/../config/config.php';
        $users  = $config['users'] ?? [];

        if (!isset($users[$username])) {
            return false;
        }

        if ($users[$username]['password'] !== $password) {
            return false;
        }

        $_SESSION['user'] = [
            'username' => $username,
            'role'     => $users[$username]['role'],
        ];

        return true;
    }

    public static function check(): bool
    {
        self::start();
        return isset($_SESSION['user']);
    }

    public static function user(): ?array
    {
        self::start();
        return $_SESSION['user'] ?? null;
    }

    public static function logout(): void
    {
        self::start();
        session_destroy();
    }
}
