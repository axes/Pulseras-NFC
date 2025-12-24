<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;

/**
 * HomeController
 */
class HomeController extends Controller
{
    public function index(): void
    {
        Middleware::auth();

        $this->render('dashboard/index', [
            'title' => 'Inicio · Pulseras NFC',
        ]);
    }
}
