<?php
namespace App\Core;

/**
 * Controlador base
 * ---------------------------------------
 * Renderiza vistas usando un layout común
 */
class Controller
{
    protected function render(string $view, array $data = []): void
    {
        // Variables disponibles en la vista
        extract($data);

        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        if (!file_exists($viewFile)) {
            die("Vista no encontrada: {$view}");
        }

        // Captura el contenido de la vista
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        // Cargar layout principal
        require __DIR__ . '/../Views/layouts/main.php';
    }
}
