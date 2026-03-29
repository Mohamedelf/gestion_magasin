<?php

declare(strict_types=1);

session_start();

require __DIR__ . '/config/config.php';
require __DIR__ . '/config/Database.php';
require __DIR__ . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class): void {
    $prefixes = [
        'App\\' => __DIR__ . '/app/',
        'Config\\' => __DIR__ . '/config/',
    ];

    foreach ($prefixes as $prefix => $baseDir) {
        $length = strlen($prefix);

        if (strncmp($prefix, $class, $length) !== 0) {
            continue;
        }

        $relativeClass = substr($class, $length);
        $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';

        if (file_exists($file)) {
            require $file;
        }
    }
});

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ProduitController;
use App\Controllers\UtilisateurController;
use App\Controllers\VenteController;
use App\Helpers\Auth;
use App\Helpers\Flash;

$route = trim((string) ($_GET['route'] ?? 'dashboard'), '/');
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

try {
    switch ($route) {
        case 'login':
            $controller = new AuthController();
            if ($method === 'POST') {
                $controller->login();
            } else {
                $controller->showLogin();
            }
            break;

        case 'logout':
            $controller = new AuthController();
            $controller->logout();
            break;

        case 'dashboard':
            (new DashboardController())->index();
            break;

        case 'produits':
            (new ProduitController())->index();
            break;

        case 'produits/create':
            (new ProduitController())->create();
            break;

        case 'produits/store':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new ProduitController())->store();
            break;

        case 'produits/edit':
            (new ProduitController())->edit((int) ($_GET['id'] ?? 0));
            break;

        case 'produits/update':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new ProduitController())->update((int) ($_GET['id'] ?? 0));
            break;

        case 'produits/delete':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new ProduitController())->delete((int) ($_GET['id'] ?? 0));
            break;

        case 'utilisateurs':
            (new UtilisateurController())->index();
            break;

        case 'utilisateurs/create':
            (new UtilisateurController())->create();
            break;

        case 'utilisateurs/store':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new UtilisateurController())->store();
            break;

        case 'utilisateurs/edit':
            (new UtilisateurController())->edit((int) ($_GET['id'] ?? 0));
            break;

        case 'utilisateurs/update':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new UtilisateurController())->update((int) ($_GET['id'] ?? 0));
            break;

        case 'utilisateurs/delete':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new UtilisateurController())->delete((int) ($_GET['id'] ?? 0));
            break;

        case 'ventes':
            (new VenteController())->index();
            break;

        case 'ventes/create':
            (new VenteController())->create();
            break;

        case 'ventes/store':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new VenteController())->store();
            break;

        case 'ventes/show':
            (new VenteController())->show((int) ($_GET['id'] ?? 0));
            break;

        case 'ventes/cancel':
            if ($method !== 'POST') {
                throw new RuntimeException('Méthode non autorisée.');
            }
            (new VenteController())->cancel((int) ($_GET['id'] ?? 0));
            break;

        default:
            http_response_code(404);
            require __DIR__ . '/app/Views/errors/404.php';
            break;
    }
} catch (Throwable $e) {
    if (!headers_sent()) {
        http_response_code(500);
    }

    if (Auth::check()) {
        require __DIR__ . '/app/Views/layouts/header.php';
    }

    echo '<main class="container"><div class="alert alert-danger"><strong>Erreur :</strong> ' . e($e->getMessage()) . '</div></main>';

    if (Auth::check()) {
        require __DIR__ . '/app/Views/layouts/footer.php';
    }
}
