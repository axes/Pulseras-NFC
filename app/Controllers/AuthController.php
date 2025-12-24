<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Auth;

/**
 * AuthController
 * ---------------------------------------
 * Login / Logout
 */
class AuthController extends Controller
{
    public function showLogin(): void
    {
        $this->render('auth/login', [
            'title' => 'Login',
            'error' => null,
        ]);
    }

    public function login(): void
    {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        if (Auth::attempt($username, $password)) {
            header('Location: ./');
            exit;
        }

        $this->render('auth/login', [
            'title' => 'Login',
            'error' => 'Credenciales inválidas',
        ]);
    }

    public function logout(): void
    {
        Auth::logout();
        header('Location: login');
        exit;
    }
}
