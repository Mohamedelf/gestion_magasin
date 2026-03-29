<?php

declare(strict_types=1);

namespace App\Core;

use App\Helpers\Auth;
use App\Helpers\Flash;

abstract class Controller
{
    protected function render(string $view, array $data = []): void
    {
        $viewPath = BASE_PATH . '/app/Views/' . $view . '.php';

        if (!file_exists($viewPath)) {
            http_response_code(404);
            require BASE_PATH . '/app/Views/errors/404.php';
            exit;
        }

        extract($data);
        $authUser = Auth::user();
        $flashSuccess = Flash::get('success');
        $flashError = Flash::get('error');

        require BASE_PATH . '/app/Views/layouts/header.php';
        require $viewPath;
        require BASE_PATH . '/app/Views/layouts/footer.php';
    }

    protected function redirect(string $route, array $params = []): void
    {
        header('Location: ' . url($route, $params));
        exit;
    }

    protected function redirectBack(string $fallbackRoute = 'dashboard'): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? url($fallbackRoute);
        header('Location: ' . $referer);
        exit;
    }
}
