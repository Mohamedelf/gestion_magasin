<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Auth;
use App\Models\Produit;
use App\Models\Utilisateur;
use App\Models\Vente;

class DashboardController extends Controller
{
    public function index(): void
    {
        Auth::requireLogin();

        $user = Auth::user();
        $produitModel = new Produit();
        $venteModel = new Vente();
        $utilisateurModel = new Utilisateur();

        $stats = [
            'totalProduits' => $produitModel->count($user),
            'stockFaible' => $produitModel->countLowStock($user),
            'totalVentes' => $user['role'] === 'fournisseur' ? 0 : $venteModel->count($user),
            'chiffreAffaires' => $user['role'] === 'fournisseur' ? 0 : $venteModel->totalRevenue($user),
            'totalUtilisateurs' => $user['role'] === 'admin' ? $utilisateurModel->countByRole() : null,
        ];

        $this->render('dashboard/index', [
            'stats' => $stats,
            'ventesRecentes' => $user['role'] === 'fournisseur' ? [] : $venteModel->recent($user, 6),
            'stocksFaibles' => $produitModel->lowStockItems($user),
        ]);
    }
}
