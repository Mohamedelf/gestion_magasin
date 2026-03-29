<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Vente extends Model
{
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO ventes (vendeur_id, client_id, date_vente, montant_total, statut)
             VALUES (:vendeur_id, :client_id, NOW(), :montant_total, :statut)'
        );
        $stmt->execute([
            'vendeur_id' => $data['vendeur_id'],
            'client_id' => $data['client_id'],
            'montant_total' => $data['montant_total'],
            'statut' => $data['statut'] ?? 'validee',
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function updateTotal(int $venteId, float $montantTotal): bool
    {
        $stmt = $this->db->prepare('UPDATE ventes SET montant_total = :montant_total WHERE id = :id');

        return $stmt->execute([
            'id' => $venteId,
            'montant_total' => $montantTotal,
        ]);
    }

    public function all(?array $user = null): array
    {
        $sql = 'SELECT v.*, u.nom AS vendeur_nom, c.nom AS client_nom
                FROM ventes v
                INNER JOIN utilisateurs u ON u.id = v.vendeur_id
                LEFT JOIN clients c ON c.id = v.client_id
                WHERE 1 = 1';
        $params = [];

        if ($user !== null && $user['role'] === 'vendeur') {
            $sql .= ' AND v.vendeur_id = :vendeur_id';
            $params['vendeur_id'] = (int) $user['id'];
        }

        $sql .= ' ORDER BY v.date_vente DESC, v.id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function find(int $id, ?array $user = null): ?array
    {
        $sql = 'SELECT v.*, u.nom AS vendeur_nom, c.nom AS client_nom, c.email AS client_email, c.telephone AS client_telephone, c.adresse AS client_adresse
                FROM ventes v
                INNER JOIN utilisateurs u ON u.id = v.vendeur_id
                LEFT JOIN clients c ON c.id = v.client_id
                WHERE v.id = :id';
        $params = ['id' => $id];

        if ($user !== null && $user['role'] === 'vendeur') {
            $sql .= ' AND v.vendeur_id = :vendeur_id';
            $params['vendeur_id'] = (int) $user['id'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $sale = $stmt->fetch();

        if (!$sale) {
            return null;
        }

        $lineStmt = $this->db->prepare(
            'SELECT lv.*, p.nom AS produit_nom
             FROM lignes_vente lv
             INNER JOIN produits p ON p.id = lv.produit_id
             WHERE lv.vente_id = :vente_id'
        );
        $lineStmt->execute(['vente_id' => $id]);
        $sale['lignes'] = $lineStmt->fetchAll();

        return $sale;
    }

    public function totalRevenue(?array $user = null): float
    {
        $sql = 'SELECT COALESCE(SUM(montant_total), 0) FROM ventes WHERE statut = "validee"';
        $params = [];

        if ($user !== null && $user['role'] === 'vendeur') {
            $sql .= ' AND vendeur_id = :vendeur_id';
            $params['vendeur_id'] = (int) $user['id'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (float) $stmt->fetchColumn();
    }

    public function count(?array $user = null): int
    {
        $sql = 'SELECT COUNT(*) FROM ventes';
        $params = [];

        if ($user !== null && $user['role'] === 'vendeur') {
            $sql .= ' WHERE vendeur_id = :vendeur_id';
            $params['vendeur_id'] = (int) $user['id'];
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }

    public function recent(?array $user = null, int $limit = 5): array
    {
        $limit = max(1, $limit);
        $sql = 'SELECT v.id, v.date_vente, v.montant_total, v.statut, u.nom AS vendeur_nom, c.nom AS client_nom
                FROM ventes v
                INNER JOIN utilisateurs u ON u.id = v.vendeur_id
                LEFT JOIN clients c ON c.id = v.client_id
                WHERE 1 = 1';
        $params = [];

        if ($user !== null && $user['role'] === 'vendeur') {
            $sql .= ' AND v.vendeur_id = :vendeur_id';
            $params['vendeur_id'] = (int) $user['id'];
        }

        $sql .= ' ORDER BY v.date_vente DESC, v.id DESC LIMIT ' . $limit;

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function cancel(int $saleId): bool
    {
        $stmt = $this->db->prepare('UPDATE ventes SET statut = "annulee" WHERE id = :id AND statut = "validee"');

        return $stmt->execute(['id' => $saleId]);
    }
}
