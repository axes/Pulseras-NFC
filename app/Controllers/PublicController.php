<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\FichaModel;
use App\Models\VisitLogModel;

/**
 * PublicController
 * ---------------------------------------
 * Vista pública accesible vía QR / NFC
 */
class PublicController extends Controller
{
    public function show(string $id): void
    {


        $fichaModel = new FichaModel();
        $ficha = $fichaModel->find($id);
  

        if (!$ficha) {
            http_response_code(404);
            echo 'Ficha no encontrada';
            return;
        }

        // Registrar visita
        $visitModel = new VisitLogModel();
        $visitModel->log([
            'ficha_id'   => $id,
            'ip'         => $_SERVER['REMOTE_ADDR'] ?? null,
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            'referer'    => $_SERVER['HTTP_REFERER'] ?? null,
            'is_mobile'  => preg_match('/mobile/i', $_SERVER['HTTP_USER_AGENT'] ?? '') ? 1 : 0,
        ]);

        $this->render('public/show', [
            'title' => 'Ficha de emergencia',
            'ficha' => $ficha,
        ]);
    }
}
