<?php

namespace App\Core;

/**
 * Middleware básico
 * ---------------------------------------
 * Protege rutas que requieren login
 */
class Middleware
{
    public static function auth(): void
    {
        if (!Auth::check()) {
            header('Location: login');
            exit;
        }
    }
}
