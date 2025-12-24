<?php

namespace App\Core;

class Router
{
    private array $routes = [
        'GET'  => [],
        'POST' => [],
    ];

    private array $paramRoutes = [
        'GET'  => [],
        'POST' => [],
    ];

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function getWithParam(string $path, array $handler): void
    {
        $this->paramRoutes['GET'][$path] = $handler;
    }

    public function postWithParam(string $path, array $handler): void
    {
        $this->paramRoutes['POST'][$path] = $handler;
    }

    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Base path automático (/pulseras_nfc/public)
        $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($basePath && str_starts_with($uri, $basePath)) {
            $uri = substr($uri, strlen($basePath));
        }

        // Normalizar
        $uri = '/' . ltrim($uri, '/');

        // 1️⃣ Rutas exactas
        if (isset($this->routes[$method][$uri])) {
            [$controller, $action] = $this->routes[$method][$uri];
            (new $controller())->$action();
            return;
        }

        // 2️⃣ Rutas con parámetro
        foreach ($this->paramRoutes[$method] as $route => $handler) {
            $pattern = '#^' . str_replace('{id}', '([^/]+)', $route) . '$#';

            if (preg_match($pattern, $uri, $matches)) {
                [$controller, $action] = $handler;
                (new $controller())->$action($matches[1]);
                return;
            }
        }

        http_response_code(404);
        $controller = new \App\Controllers\ErrorController();
        $controller->notFound();
        return;
    }
}
