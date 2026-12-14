<?php
namespace App\Models;

use PDO;

class PanneModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(<<<'SQL'
SELECT p.id_panne, m.immatriculation, p.date_debut,
       COALESCE(p.date_fin, 'en cours') AS date_fin
FROM pannes p JOIN motos m ON m.id_moto = p.moto_id
ORDER BY p.date_debut DESC
SQL)->fetchAll();
    }

    public function motos(): array
    {
        return $this->db->query('SELECT id_moto, immatriculation FROM motos ORDER BY immatriculation')->fetchAll();
    }

    public function create(int $moto, string $debut, ?string $fin): void
    {
        $st = $this->db->prepare('INSERT INTO pannes (moto_id, date_debut, date_fin) VALUES (?, ?, ?)');
        $st->execute([$moto, $debut, $fin]);
    }
}
