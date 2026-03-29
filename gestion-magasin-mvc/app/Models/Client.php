<?php

declare(strict_types=1);

namespace App\Models;

use App\Core\Model;

class Client extends Model
{
    public function all(): array
    {
        $stmt = $this->db->query('SELECT * FROM clients ORDER BY nom');

        return $stmt->fetchAll();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare('INSERT INTO clients (nom, email, telephone, adresse) VALUES (:nom, :email, :telephone, :adresse)');
        $stmt->execute([
            'nom' => $data['nom'],
            'email' => $data['email'] ?: null,
            'telephone' => $data['telephone'] ?: null,
            'adresse' => $data['adresse'] ?: null,
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM clients WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }
}
