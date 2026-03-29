<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Helpers\Auth;
use App\Helpers\Csrf;
use App\Helpers\Flash;
use App\Models\Utilisateur;

class UtilisateurController extends Controller
{
    private Utilisateur $utilisateurModel;

    public function __construct()
    {
        $this->utilisateurModel = new Utilisateur();
    }

    public function index(): void
    {
        Auth::requireRole(['admin']);

        $role = trim((string) ($_GET['role'] ?? ''));

        $this->render('utilisateurs/index', [
            'utilisateurs' => $this->utilisateurModel->all($role !== '' ? $role : null),
            'roleActuel' => $role,
        ]);
    }

    public function create(array $data = []): void
    {
        Auth::requireRole(['admin']);

        $this->render('utilisateurs/create', [
            'errors' => $data['errors'] ?? [],
            'old' => $data['old'] ?? [],
        ]);
    }

    public function store(): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('utilisateurs');
        }

        $data = $this->sanitize($_POST);
        $errors = $this->validate($data);

        if ($this->utilisateurModel->existsByEmail($data['email'])) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }

        if ($errors !== []) {
            $this->create(['errors' => $errors, 'old' => $data]);
            return;
        }

        $this->utilisateurModel->create($data);
        Flash::set('success', 'Utilisateur ajouté avec succès.');
        $this->redirect('utilisateurs');
    }

    public function edit(int $id, array $data = []): void
    {
        Auth::requireRole(['admin']);

        $utilisateur = $this->utilisateurModel->find($id);
        if (!$utilisateur) {
            Flash::set('error', 'Utilisateur introuvable.');
            $this->redirect('utilisateurs');
        }

        $this->render('utilisateurs/edit', [
            'utilisateur' => $utilisateur,
            'errors' => $data['errors'] ?? [],
            'old' => $data['old'] ?? $utilisateur,
        ]);
    }

    public function update(int $id): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('utilisateurs');
        }

        $utilisateur = $this->utilisateurModel->find($id);
        if (!$utilisateur) {
            Flash::set('error', 'Utilisateur introuvable.');
            $this->redirect('utilisateurs');
        }

        $data = $this->sanitize($_POST);
        $errors = $this->validate($data, false);

        if ($this->utilisateurModel->existsByEmail($data['email'], $id)) {
            $errors['email'] = 'Cet email est déjà utilisé.';
        }

        if ($errors !== []) {
            $this->edit($id, ['errors' => $errors, 'old' => array_merge($utilisateur, $data)]);
            return;
        }

        $this->utilisateurModel->update($id, $data);
        Flash::set('success', 'Utilisateur mis à jour avec succès.');
        $this->redirect('utilisateurs');
    }

    public function delete(int $id): void
    {
        Auth::requireRole(['admin']);

        if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Jeton CSRF invalide.');
            $this->redirect('utilisateurs');
        }

        if ((int) Auth::id() === $id) {
            Flash::set('error', 'Vous ne pouvez pas désactiver votre propre compte.');
            $this->redirect('utilisateurs');
        }

        $utilisateur = $this->utilisateurModel->find($id);
        if (!$utilisateur) {
            Flash::set('error', 'Utilisateur introuvable.');
            $this->redirect('utilisateurs');
        }

        $this->utilisateurModel->deactivate($id);
        Flash::set('success', 'Utilisateur désactivé avec succès.');
        $this->redirect('utilisateurs');
    }

    private function sanitize(array $input): array
    {
        return [
            'nom' => trim((string) ($input['nom'] ?? '')),
            'email' => trim((string) ($input['email'] ?? '')),
            'mot_de_passe' => (string) ($input['mot_de_passe'] ?? ''),
            'role' => trim((string) ($input['role'] ?? '')),
            'telephone' => trim((string) ($input['telephone'] ?? '')),
            'adresse' => trim((string) ($input['adresse'] ?? '')),
        ];
    }

    private function validate(array $data, bool $passwordRequired = true): array
    {
        $errors = [];

        if ($data['nom'] === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        }

        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email invalide.';
        }

        if (!in_array($data['role'], ['admin', 'vendeur', 'fournisseur'], true)) {
            $errors['role'] = 'Rôle invalide.';
        }

        if ($passwordRequired && strlen($data['mot_de_passe']) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if (!$passwordRequired && $data['mot_de_passe'] !== '' && strlen($data['mot_de_passe']) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        return $errors;
    }
}
