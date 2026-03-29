<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Auth;
use App\Helpers\Csrf;
use App\Helpers\Flash;

class AuthController extends Controller
{
    public function showLogin(array $data = []): void
    {
        if (Auth::check()) {
            $this->redirect('dashboard');
        }

        $this->render('auth/login', [
            'errors' => $data['errors'] ?? [],
            'old' => $data['old'] ?? [],
        ]);
    }

    public function login(): void
    {
        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('login');
        }

        $email = trim((string) ($_POST['email'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $errors = [];
        if ($email === '') {
            $errors['email'] = 'L\'email est obligatoire.';
        }

        if ($password === '') {
            $errors['password'] = 'Le mot de passe est obligatoire.';
        }

        if ($errors !== []) {
            $this->showLogin([
                'errors' => $errors,
                'old' => ['email' => $email],
            ]);
            return;
        }

        if (!Auth::attempt($email, $password)) {
            $this->showLogin([
                'errors' => ['auth' => 'Identifiants invalides ou compte inactif.'],
                'old' => ['email' => $email],
            ]);
            return;
        }

        Flash::set('success', 'Connexion réussie.');
        $this->redirect('dashboard');
    }

    public function logout(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('dashboard');
        }

        Auth::logout();
        Flash::set('success', 'Déconnexion réussie.');
        $this->redirect('login');
    }
}
