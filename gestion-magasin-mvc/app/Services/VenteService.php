<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Client;
use App\Models\LigneVente;
use App\Models\Produit;
use App\Models\Stock;
use App\Models\Vente;
use Config\Database;
use RuntimeException;
use Throwable;

class VenteService
{
    private \PDO $db;
    private Vente $venteModel;
    private LigneVente $ligneVenteModel;
    private Stock $stockModel;
    private Produit $produitModel;
    private Client $clientModel;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->venteModel = new Vente();
        $this->ligneVenteModel = new LigneVente();
        $this->stockModel = new Stock();
        $this->produitModel = new Produit();
        $this->clientModel = new Client();
    }

    public function enregistrerVente(int $vendeurId, ?int $clientId, array $nouveauClient, array $lignes): int
    {
        if ($lignes === []) {
            throw new RuntimeException('Le panier est vide.');
        }

        $this->db->beginTransaction();

        try {
            $clientIdFinal = $this->resolveClientId($clientId, $nouveauClient);

            $venteId = $this->venteModel->create([
                'vendeur_id' => $vendeurId,
                'client_id' => $clientIdFinal,
                'montant_total' => 0,
                'statut' => 'validee',
            ]);

            $montantTotal = 0.0;

            foreach ($lignes as $ligne) {
                $produitId = (int) ($ligne['produit_id'] ?? 0);
                $quantite = (int) ($ligne['quantite'] ?? 0);

                if ($produitId <= 0 || $quantite <= 0) {
                    throw new RuntimeException('Chaque ligne doit contenir un produit valide et une quantité positive.');
                }

                $produit = $this->produitModel->find($produitId);
                if (!$produit || (int) $produit['actif'] === 0) {
                    throw new RuntimeException('Un produit du panier est introuvable ou inactif.');
                }

                $stock = $this->stockModel->getByProduitForUpdate($produitId);
                if (!$stock || (int) $stock['quantite'] < $quantite) {
                    throw new RuntimeException('Stock insuffisant pour le produit : ' . $produit['nom']);
                }

                $prixUnitaire = (float) $produit['prix_vente'];
                $sousTotal = $prixUnitaire * $quantite;

                $this->ligneVenteModel->create([
                    'vente_id' => $venteId,
                    'produit_id' => $produitId,
                    'quantite' => $quantite,
                    'prix_unitaire' => $prixUnitaire,
                    'sous_total' => $sousTotal,
                ]);

                $this->stockModel->decrement($produitId, $quantite);
                $montantTotal += $sousTotal;
            }

            $this->venteModel->updateTotal($venteId, $montantTotal);
            $this->db->commit();

            return $venteId;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function annulerVente(int $venteId): void
    {
        $vente = $this->venteModel->find($venteId);

        if (!$vente) {
            throw new RuntimeException('Vente introuvable.');
        }

        if ($vente['statut'] === 'annulee') {
            throw new RuntimeException('Cette vente est déjà annulée.');
        }

        $this->db->beginTransaction();

        try {
            foreach ($vente['lignes'] as $ligne) {
                $this->stockModel->increment((int) $ligne['produit_id'], (int) $ligne['quantite']);
            }

            $this->venteModel->cancel($venteId);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    private function resolveClientId(?int $clientId, array $nouveauClient): ?int
    {
        $nom = trim((string) ($nouveauClient['nom'] ?? ''));
        $email = trim((string) ($nouveauClient['email'] ?? ''));
        $telephone = trim((string) ($nouveauClient['telephone'] ?? ''));
        $adresse = trim((string) ($nouveauClient['adresse'] ?? ''));

        if ($nom !== '') {
            return $this->clientModel->create([
                'nom' => $nom,
                'email' => $email,
                'telephone' => $telephone,
                'adresse' => $adresse,
            ]);
        }

        return $clientId ?: null;
    }
}
