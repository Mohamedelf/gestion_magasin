<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Stock extends Model
{
    public function createForProduct(int $produitId, int $quantite, int $seuilAlerte): bool
    {
        $stmt = $this->db->prepare('INSERT INTO stocks (produit_id, quantite, seuil_alerte) VALUES (:produit_id, :quantite, :seuil_alerte)');

        return $stmt->execute([
            'produit_id' => $produitId,
            'quantite' => $quantite,
            'seuil_alerte' => $seuilAlerte,
        ]);
    }

    public function updateForProduct(int $produitId, int $quantite, int $seuilAlerte): bool
    {
        $stmt = $this->db->prepare('UPDATE stocks SET quantite = :quantite, seuil_alerte = :seuil_alerte WHERE produit_id = :produit_id');

        return $stmt->execute([
            'produit_id' => $produitId,
            'quantite' => $quantite,
            'seuil_alerte' => $seuilAlerte,
        ]);
    }

    public function getByProduitForUpdate(int $produitId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM stocks WHERE produit_id = :produit_id FOR UPDATE');
        $stmt->execute(['produit_id' => $produitId]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function increment(int $produitId, int $quantite): bool
    {
        $stmt = $this->db->prepare('UPDATE stocks SET quantite = quantite + :quantite WHERE produit_id = :produit_id');

        return $stmt->execute([
            'produit_id' => $produitId,
            'quantite' => $quantite,
        ]);
    }

    public function decrement(int $produitId, int $quantite): bool
    {
        $stmt = $this->db->prepare('UPDATE stocks SET quantite = quantite - :quantite WHERE produit_id = :produit_id');

        return $stmt->execute([
            'produit_id' => $produitId,
            'quantite' => $quantite,
        ]);
    }
}
