<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Middleware;
use App\Core\Auth;
use App\Models\FichaModel;

/**
 * FichaController
 * ---------------------------------------
 * CRUD de fichas NFC
 */
class FichaController extends Controller
{
    private FichaModel $model;

    public function __construct()
    {
        $this->model = new FichaModel();
    }

    /**
     * Listado de fichas
     */
    public function index(): void
    {
        Middleware::auth();

        $user = Auth::user();

        if ($user['role'] === 'admin') {
            $fichas = $this->model->getAll();
        } else {
            $fichas = $this->model->getByTutor($user['username']);
        }

        $this->render('fichas/index', [
            'title'  => 'Fichas',
            'fichas' => $fichas,
        ]);
    }

    /**
     * Formulario crear
     */
    public function create(): void
    {
        Middleware::auth();

        $this->render('fichas/create', [
            'title' => 'Nueva ficha',
        ]);
    }

    /**
     * Guardar nueva ficha
     */
    public function store(): void
    {
        Middleware::auth();

        $user = Auth::user();

        $data = [
            'id'              => 'nfc_' . bin2hex(random_bytes(4)),
            'full_name'       => $_POST['full_name'] ?? '',
            'birthdate'       => $_POST['birthdate'] ?? null,
            'contact_name'    => $_POST['contact_name'] ?? '',
            'emergency_phone' => $_POST['emergency_phone'] ?? '',
            'relationship'    => $_POST['relationship'] ?? null,
            'allergies'       => $_POST['allergies'] ?? null,
            'notes'           => $_POST['notes'] ?? null,
            'tutor_username'  => $user['username'],
        ];

        $this->model->create($data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Ficha creada correctamente'
        ];


        header('Location: /pulseras_nfc/public/fichas');
        exit;
    }


    /**
     * Formulario editar
     */
    public function edit(string $id): void
    {
        Middleware::auth();

        $ficha = $this->model->find($id);

        if (!$ficha) {
            die('Ficha no encontrada');
        }

        $this->render('fichas/edit', [
            'title' => 'Editar ficha',
            'ficha' => $ficha,
        ]);
    }

    /**
     * Actualizar ficha
     */
    public function update(string $id): void
    {
        Middleware::auth();

        $user = Auth::user();

        $data = [
            'full_name'       => $_POST['full_name'] ?? '',
            'birthdate'       => $_POST['birthdate'] ?? null,
            'contact_name'    => $_POST['contact_name'] ?? '',
            'emergency_phone' => $_POST['emergency_phone'] ?? '',
            'relationship'    => $_POST['relationship'] ?? null,
            'allergies'       => $_POST['allergies'] ?? null,
            'notes'           => $_POST['notes'] ?? null,
            'tutor_username'  => $user['username'], // 👈 CLAVE
        ];

        $this->model->update($id, $data);

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'Ficha actualizada correctamente'
        ];

        header('Location: /pulseras_nfc/public/fichas');
        exit;
    }

    /**
     * Eliminar ficha
     */
    public function delete(string $id): void
    {
        Middleware::auth();

        $this->model->delete($id);

        header('Location: ../');
        exit;
    }
}
