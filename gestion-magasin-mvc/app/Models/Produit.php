<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Produit extends Model
{
    public function all(array $filters = [], ?array $user = null, bool $includeInactive = false): array
    {
        $sql = 'SELECT p.*, s.quantite, s.seuil_alerte, u.nom AS fournisseur_nom
                FROM produits p
                INNER JOIN stocks s ON s.produit_id = p.id
                INNER JOIN utilisateurs u ON u.id = p.fournisseur_id
                WHERE 1 = 1';
        $params = [];

        if (!$includeInactive) {
            $sql .= ' AND p.actif = 1';
        }

        if (!empty($filters['q'])) {
            $sql .= ' AND (p.nom LIKE :q OR p.description LIKE :q)';
            $params['q'] = '%' . trim((string) $filters['q']) . '%';
        }

        if (!empty($filters['categorie'])) {
            $sql .= ' AND p.categorie = :categorie';
            $params['categorie'] = $filters['categorie'];
        }

        if (!empty($filters['fournisseur_id'])) {
            $sql .= ' AND p.fournisseur_id = :fournisseur_id';
            $params['fournisseur_id'] = (int) $filters['fournisseur_id'];
        }

        if ($user !== null && $user['role'] === 'fournisseur') {
            $sql .= ' AND p.fournisseur_id = :fournisseur_connecte';
            $params['fournisseur_connecte'] = (int) $user['id'];
        }

        $sql .= ' ORDER BY p.nom ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getCategories(): array
    {
        $stmt = $this->db->query('SELECT DISTINCT categorie FROM produits WHERE actif = 1 ORDER BY categorie');

        return array_column($stmt->fetchAll(), 'categorie');
    }

    public function forSale(): array
    {
        $sql = 'SELECT p.id, p.nom, p.prix_vente, s.quantite
                FROM produits p
                INNER JOIN stocks s ON s.produit_id = p.id
                WHERE p.actif = 1 AND s.quantite > 0
                ORDER BY p.nom';
        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $sql = 'SELECT p.*, s.quantite, s.seuil_alerte
                FROM produits p
                INNER JOIN stocks s ON s.produit_id = p.id
                WHERE p.id = :id
                LIMIT 1';
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);
        $product = $stmt->fetch();

        return $product ?: null;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO produits (nom, description, categorie, prix_achat, prix_vente, image, fournisseur_id, actif)
                VALUES (:nom, :description, :categorie, :prix_achat, :prix_vente, :image, :fournisseur_id, 1)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nom' => $data['nom'],
            'description' => $data['description'] ?: null,
            'categorie' => $data['categorie'],
            'prix_achat' => $data['prix_achat'],
            'prix_vente' => $data['prix_vente'],
            'image' => $data['image'] ?: null,
            'fournisseur_id' => (int) $data['fournisseur_id'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $sql = 'UPDATE produits
                SET nom = :nom,
                    description = :description,
                    categorie = :categorie,
                    prix_achat = :prix_achat,
                    prix_vente = :prix_vente,
                    image = :image,
                    fournisseur_id = :fournisseur_id
                WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'nom' => $data['nom'],
            'description' => $data['description'] ?: null,
            'categorie' => $data['categorie'],
            'prix_achat' => $data['prix_achat'],
            'prix_vente' => $data['prix_vente'],
            'image' => $data['image'] ?: null,
            'fournisseur_id' => (int) $data['fournisseur_id'],
        ]);
    }

    public function deactivate(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE produits SET actif = 0 WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function count(?array $user = null): int
    {
        $sql = 'SELECT COUNT(*) FROM produits WHERE actif = 1';
        $params = [];

        if ($user !== null && $user['role'] === 'fournisseur') {
            $sql .= ' AND fournisseur_id = :fournisseur_id';
            $params['fournisseur_id'] = (int) $user['id'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function countLowStock(?array $user = null): int
    {
        $sql = 'SELECT COUNT(*)
                FROM produits p
                INNER JOIN stocks s ON s.produit_id = p.id
                WHERE p.actif = 1 AND s.quantite <= s.seuil_alerte';
        $params = [];

        if ($user !== null && $user['role'] === 'fournisseur') {
            $sql .= ' AND p.fournisseur_id = :fournisseur_id';
            $params['fournisseur_id'] = (int) $user['id'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function lowStockItems(?array $user = null): array
    {
        $sql = 'SELECT p.nom, s.quantite, s.seuil_alerte
                FROM produits p
                INNER JOIN stocks s ON s.produit_id = p.id
                WHERE p.actif = 1 AND s.quantite <= s.seuil_alerte';
        $params = [];

        if ($user !== null && $user['role'] === 'fournisseur') {
            $sql .= ' AND p.fournisseur_id = :fournisseur_id';
            $params['fournisseur_id'] = (int) $user['id'];
        }

        $sql .= ' ORDER BY s.quantite ASC, p.nom ASC LIMIT 5';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }
}
