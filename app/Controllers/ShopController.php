<?php
namespace App\Controllers;

use App\Core\Controller;

/**
 * ShopController
 * ---------------------------------------
 * Tienda simulada (sin pagos reales)
 */
class ShopController extends Controller
{
    public function index(): void
    {
        $this->render('shop/index', [
            'title' => 'Tienda',
        ]);
    }

    public function checkout(): void
    {
        http_response_code(501);
        $this->render('errors/construction', [
            'title' => 'En construcción',
            'message' => 'El proceso de compra será implementado en una versión futura.',
        ]);
    }
}
