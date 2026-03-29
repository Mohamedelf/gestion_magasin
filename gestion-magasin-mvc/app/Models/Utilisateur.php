<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;
use PDO;

class Utilisateur extends Model
{
    public function all(?string $role = null, bool $includeInactive = false): array
    {
        $sql = 'SELECT id, nom, email, role, telephone, adresse, actif, created_at
                FROM utilisateurs';
        $conditions = [];
        $params = [];

        if (!$includeInactive) {
            $conditions[] = 'actif = 1';
        }

        if ($role !== null && $role !== '') {
            $conditions[] = 'role = :role';
            $params['role'] = $role;
        }

        if ($conditions !== []) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY FIELD(role, "admin", "vendeur", "fournisseur"), nom';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getSuppliers(): array
    {
        $stmt = $this->db->prepare('SELECT id, nom FROM utilisateurs WHERE role = :role AND actif = 1 ORDER BY nom');
        $stmt->execute(['role' => 'fournisseur']);

        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nom, email, role, telephone, adresse, actif, created_at FROM utilisateurs WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function findByEmail(string $email): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM utilisateurs WHERE email = :email AND actif = 1 LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch();

        return $user ?: null;
    }

    public function existsByEmail(string $email, ?int $exceptId = null): bool
    {
        $sql = 'SELECT COUNT(*) FROM utilisateurs WHERE email = :email';
        $params = ['email' => $email];

        if ($exceptId !== null) {
            $sql .= ' AND id != :id';
            $params['id'] = $exceptId;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn() > 0;
    }

    public function create(array $data): int
    {
        $sql = 'INSERT INTO utilisateurs (nom, email, mot_de_passe, role, telephone, adresse, actif)
                VALUES (:nom, :email, :mot_de_passe, :role, :telephone, :adresse, 1)';
        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'nom' => $data['nom'],
            'email' => $data['email'],
            'mot_de_passe' => password_hash($data['mot_de_passe'], PASSWORD_DEFAULT),
            'role' => $data['role'],
            'telephone' => $data['telephone'] ?: null,
            'adresse' => $data['adresse'] ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): bool
    {
        $fields = [
            'nom = :nom',
            'email = :email',
            'role = :role',
            'telephone = :telephone',
            'adresse = :adresse',
        ];
        $params = [
            'id' => $id,
            'nom' => $data['nom'],
            'email' => $data['email'],
            'role' => $data['role'],
            'telephone' => $data['telephone'] ?: null,
            'adresse' => $data['adresse'] ?: null,
        ];

        if (!empty($data['mot_de_passe'])) {
            $fields[] = 'mot_de_passe = :mot_de_passe';
            $params['mot_de_passe'] = password_hash($data['mot_de_passe'], PASSWORD_DEFAULT);
        }

        $sql = 'UPDATE utilisateurs SET ' . implode(', ', $fields) . ' WHERE id = :id';
        $stmt = $this->db->prepare($sql);

        return $stmt->execute($params);
    }

    public function deactivate(int $id): bool
    {
        $stmt = $this->db->prepare('UPDATE utilisateurs SET actif = 0 WHERE id = :id');

        return $stmt->execute(['id' => $id]);
    }

    public function countByRole(?string $role = null): int
    {
        $sql = 'SELECT COUNT(*) FROM utilisateurs WHERE actif = 1';
        $params = [];

        if ($role !== null) {
            $sql .= ' AND role = :role';
            $params['role'] = $role;
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return (int) $stmt->fetchColumn();
    }
}
