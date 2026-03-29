<?php

declare(strict_types=1);

namespace App\Helpers;

use App\Models\Utilisateur;

class Auth
{
    public static function attempt(string $email, string $password): bool
    {
        $userModel = new Utilisateur();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['mot_de_passe'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['user'] = [
            'id' => (int) $user['id'],
            'nom' => $user['nom'],
            'email' => $user['email'],
            'role' => $user['role'],
        ];

        return true;
    }

    public static function user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function id(): ?int
    {
        return self::user()['id'] ?? null;
    }

    public static function role(): ?string
    {
        return self::user()['role'] ?? null;
    }

    public static function logout(): void
    {
        unset($_SESSION['user']);
        session_regenerate_id(true);
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            Flash::set('error', 'Veuillez vous connecter.');
            header('Location: ' . url('login'));
            exit;
        }
    }

    public static function requireRole(array $roles): void
    {
        self::requireLogin();

        if (!in_array((string) self::role(), $roles, true)) {
            http_response_code(403);
            require BASE_PATH . '/app/Views/errors/403.php';
            exit;
        }
    }
}
