<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Models\VisitLogModel;
use App\Models\FichaModel;

/**
 * ReportController
 * ---------------------------------------
 * Reportes simples del sistema
 */
class ReportController extends Controller
{
    public function index(): void
    {
        Middleware::auth();

        $visitModel = new VisitLogModel();
        $fichaModel = new FichaModel();

        $this->render('reportes/index', [
            'title'       => 'Reportes',
            'totalFichas' => count($fichaModel->getAll()),
        ]);
    }

    public function export(): void
    {
        Middleware::auth();

        header('Content-Type: application/json');
        echo json_encode([
            'status' => 'ok',
            'message' => 'Exportación simulada (prototipo)',
        ]);
        exit;
    }

    public function visits(): void
    {
        Middleware::auth();

        $visitModel = new VisitLogModel();

        $visitas = $visitModel->latest(50);

        $this->render('reportes/visits', [
            'title'   => 'Detalle de visitas',
            'visitas' => $visitas,
        ]);
    }
}
