<?php
namespace App\Core;

use PDO;
use PDOException;

/**
 * Clase Database
 * ---------------------------------------
 * Centraliza conexión PDO usando .env
 * Seguro para repositorio público
 */
class Database
{
    private static ?PDO $pdo = null;

    public static function connection(): PDO
    {
        if (self::$pdo === null) {

            $host    = Env::get('DB_HOST');
            $db      = Env::get('DB_NAME');
            $user    = Env::get('DB_USER');
            $pass    = Env::get('DB_PASS');
            $charset = Env::get('DB_CHARSET', 'utf8mb4');

            $dsn = "mysql:host={$host};dbname={$db};charset={$charset}";

            try {
                self::$pdo = new PDO(
                    $dsn,
                    $user,
                    $pass,
                    [
                        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                // En prototipo mostramos el error
                die('Error DB: ' . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
