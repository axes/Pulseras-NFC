<?php
namespace App\Core;

/**
 * Loader simple de variables .env
 * ---------------------------------------
 * Prototipo académico (sin librerías externas)
 */
class Env
{
    public static function load(string $path): void
    {
        if (!file_exists($path)) {
            die('.env no encontrado en: ' . $path);
        }

        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        foreach ($lines as $line) {
            $line = trim($line);

            if ($line === '' || str_starts_with($line, '#')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $_ENV[trim($key)] = trim($value);
        }
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        return $_ENV[$key] ?? $default;
    }
}
