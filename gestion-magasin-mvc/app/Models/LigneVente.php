<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class LigneVente extends Model
{
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO lignes_vente (vente_id, produit_id, quantite, prix_unitaire, sous_total)
             VALUES (:vente_id, :produit_id, :quantite, :prix_unitaire, :sous_total)'
        );
        $stmt->execute([
            'vente_id' => $data['vente_id'],
            'produit_id' => $data['produit_id'],
            'quantite' => $data['quantite'],
            'prix_unitaire' => $data['prix_unitaire'],
            'sous_total' => $data['sous_total'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function forSale(int $saleId): array
    {
        $stmt = $this->db->prepare(
            'SELECT lv.*, p.nom AS produit_nom
             FROM lignes_vente lv
             INNER JOIN produits p ON p.id = lv.produit_id
             WHERE lv.vente_id = :vente_id'
        );
        $stmt->execute(['vente_id' => $saleId]);

        return $stmt->fetchAll();
    }
}
