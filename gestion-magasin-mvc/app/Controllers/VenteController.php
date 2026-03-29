<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Auth;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Client;
use App\Models\Produit;
use App\Models\Vente;
use App\Services\VenteService;
use RuntimeException;

class VenteController extends Controller
{
    private Vente $venteModel;
    private Produit $produitModel;
    private Client $clientModel;
    private VenteService $venteService;

    public function __construct()
    {
        $this->venteModel = new Vente();
        $this->produitModel = new Produit();
        $this->clientModel = new Client();
        $this->venteService = new VenteService();
    }

    public function index(): void
    {
        Auth::requireRole(['admin', 'vendeur']);

        $this->render('ventes/index', [
            'ventes' => $this->venteModel->all(Auth::user()),
        ]);
    }

    public function create(array $data = []): void
    {
        Auth::requireRole(['admin', 'vendeur']);

        $this->render('ventes/create', [
            'produits' => $this->produitModel->forSale(),
            'clients' => $this->clientModel->all(),
            'errors' => $data['errors'] ?? [],
            'old' => $data['old'] ?? [],
            'oldProduits' => $data['oldProduits'] ?? [],
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin', 'vendeur']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('ventes');
        }

        $clientId = !empty($_POST['client_id']) ? (int) $_POST['client_id'] : null;
        $nouveauClient = [
            'nom' => trim((string) ($_POST['client_nom'] ?? '')),
            'email' => trim((string) ($_POST['client_email'] ?? '')),
            'telephone' => trim((string) ($_POST['client_telephone'] ?? '')),
            'adresse' => trim((string) ($_POST['client_adresse'] ?? '')),
        ];

        $lignes = $_POST['produits'] ?? [];
        $errors = [];

        if ($clientId === null && $nouveauClient['nom'] === '') {
            $errors['client'] = 'Sélectionnez un client existant ou créez-en un nouveau.';
        }

        if (!is_array($lignes) || $lignes === []) {
            $errors['produits'] = 'Ajoutez au moins un produit au panier.';
        }

        if ($errors !== []) {
            $this->create([
                'errors' => $errors,
                'old' => $_POST,
                'oldProduits' => is_array($lignes) ? $lignes : [],
            ]);
            return;
        }

        try {
            $venteId = $this->venteService->enregistrerVente(
                (int) Auth::id(),
                $clientId,
                $nouveauClient,
                $lignes
            );

            Flash::set('success', 'Vente enregistrée avec succès.');
            $this->redirect('ventes/show', ['id' => $venteId]);
        } catch (\Throwable $e) {
            $this->create([
                'errors' => ['global' => $e->getMessage()],
                'old' => $_POST,
                'oldProduits' => is_array($lignes) ? $lignes : [],
            ]);
        }
    }

    public function show(int $id): void
    {
        Auth::requireRole(['admin', 'vendeur']);

        $vente = $this->venteModel->find($id, Auth::user());

        if (!$vente) {
            Flash::set('error', 'Vente introuvable.');
            $this->redirect('ventes');
        }

        $this->render('ventes/show', ['vente' => $vente]);
    }

    public function cancel(int $id): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('ventes');
        }

        try {
            $this->venteService->annulerVente($id);
            Flash::set('success', 'Vente annulée et stock restauré.');
        } catch (\Throwable $e) {
            Flash::set('error', $e->getMessage());
        }

        $this->redirect('ventes/show', ['id' => $id]);
    }
}
