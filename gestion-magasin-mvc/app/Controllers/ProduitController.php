<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Auth;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Helpers\Upload;
use App\Models\Produit;
use App\Models\Stock;
use App\Models\Utilisateur;
use RuntimeException;

class ProduitController extends Controller
{
    private Produit $produitModel;
    private Stock $stockModel;
    private Utilisateur $utilisateurModel;

    public function __construct()
    {
        $this->produitModel = new Produit();
        $this->stockModel = new Stock();
        $this->utilisateurModel = new Utilisateur();
    }

    public function index(): void
    {
        Auth::requireLogin();

        $filters = [
            'q' => trim((string) ($_GET['q'] ?? '')),
            'categorie' => trim((string) ($_GET['categorie'] ?? '')),
            'fournisseur_id' => trim((string) ($_GET['fournisseur_id'] ?? '')),
        ];

        $this->render('produits/index', [
            'produits' => $this->produitModel->all($filters, Auth::user()),
            'filters' => $filters,
            'categories' => $this->produitModel->getCategories(),
            'fournisseurs' => $this->utilisateurModel->getSuppliers(),
        ]);
    }

    public function create(array $data = []): void
    {
        Auth::requireRole(['admin']);

        $this->render('produits/create', [
            'errors' => $data['errors'] ?? [],
            'old' => $data['old'] ?? [],
            'fournisseurs' => $this->utilisateurModel->getSuppliers(),
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('produits');
        }

        $data = $this->sanitizeProductData($_POST);
        $errors = $this->validateProductData($data);

        if ($errors !== []) {
            $this->create(['errors' => $errors, 'old' => $data]);
            return;
        }

        try {
            $data['image'] = Upload::saveImage($_FILES['image'] ?? []);
            $produitId = $this->produitModel->create($data);
            $this->stockModel->createForProduct($produitId, (int) $data['quantite'], (int) $data['seuil_alerte']);

            Flash::set('success', 'Produit ajouté avec succès.');
            $this->redirect('produits');
        } catch (\Throwable $e) {
            $errors['global'] = $e->getMessage();
            $this->create(['errors' => $errors, 'old' => $data]);
        }
    }

    public function edit(int $id, array $data = []): void
    {
        Auth::requireRole(['admin']);

        $produit = $this->produitModel->find($id);
        if (!$produit) {
            Flash::set('error', 'Produit introuvable.');
            $this->redirect('produits');
        }

        $this->render('produits/edit', [
            'produit' => $produit,
            'errors' => $data['errors'] ?? [],
            'old' => $data['old'] ?? $produit,
            'fournisseurs' => $this->utilisateurModel->getSuppliers(),
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('produits');
        }

        $produit = $this->produitModel->find($id);
        if (!$produit) {
            Flash::set('error', 'Produit introuvable.');
            $this->redirect('produits');
        }

        $data = $this->sanitizeProductData($_POST);
        $errors = $this->validateProductData($data);

        if ($errors !== []) {
            $this->edit($id, ['errors' => $errors, 'old' => array_merge($produit, $data)]);
            return;
        }

        try {
            $uploaded = Upload::saveImage($_FILES['image'] ?? []);
            $data['image'] = $uploaded ?: $produit['image'];

            if ($uploaded && !empty($produit['image'])) {
                Upload::delete($produit['image']);
            }

            $this->produitModel->update($id, $data);
            $this->stockModel->updateForProduct($id, (int) $data['quantite'], (int) $data['seuil_alerte']);

            Flash::set('success', 'Produit mis à jour avec succès.');
            $this->redirect('produits');
        } catch (\Throwable $e) {
            $errors['global'] = $e->getMessage();
            $this->edit($id, ['errors' => $errors, 'old' => array_merge($produit, $data)]);
        }
    }

    public function delete(int $id): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('produits');
        }

        $produit = $this->produitModel->find($id);
        if (!$produit) {
            Flash::set('error', 'Produit introuvable.');
            $this->redirect('produits');
        }

        $this->produitModel->deactivate($id);
        Flash::set('success', 'Produit supprimé (désactivé) avec succès.');
        $this->redirect('produits');
    }

    private function sanitizeProductData(array $input): array
    {
        return [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'description' => trim((string) ($input['description'] ?? '')),
            'categorie' => trim((string) ($input['categorie'] ?? '')),
            'prix_achat' => (float) ($input['prix_achat'] ?? 0),
            'prix_vente' => (float) ($input['prix_vente'] ?? 0),
            'fournisseur_id' => (int) ($input['fournisseur_id'] ?? 0),
            'quantite' => (int) ($input['quantite'] ?? 0),
            'seuil_alerte' => (int) ($input['seuil_alerte'] ?? 0),
        ];
    }

    private function validateProductData(array $data): array
    {
        $errors = [];

        if ($data['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        if ($data['categorie'] === '') {
            $errors['categorie'] = 'La catégorie est obligatoire.';
        }

        if ($data['prix_achat'] < 0) {
            $errors['prix_achat'] = 'Le prix d\'achat doit être positif.';
        }

        if ($data['prix_vente'] <= 0) {
            $errors['prix_vente'] = 'Le prix de vente doit être supérieur à 0.';
        }

        if ($data['fournisseur_id'] <= 0) {
            $errors['fournisseur_id'] = 'Veuillez choisir un fournisseur.';
        }

        if ($data['quantite'] < 0) {
            $errors['quantite'] = 'La quantité initiale doit être positive ou nulle.';
        }

        if ($data['seuil_alerte'] < 0) {
            $errors['seuil_alerte'] = 'Le seuil d\'alerte doit être positif ou nul.';
        }

        if ($data['prix_vente'] < $data['prix_achat']) {
            $errors['prix_vente'] = 'Le prix de vente ne peut pas être inférieur au prix d\'achat.';
        }

        return $errors;
    }
}
