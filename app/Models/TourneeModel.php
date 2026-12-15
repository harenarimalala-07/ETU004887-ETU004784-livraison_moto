<?php
namespace App\Models;

use PDO;

class TourneeModel
{
    public function __construct(private PDO $db) {}

    public function findAll(): array
    {
        return $this->db->query(<<<'SQL'
SELECT t.id_tournee, m.immatriculation,
       CONCAT(l.nom, ' ', l.prenom) AS livreur,
       d.nom AS depot, z.nom AS zone, di.distance_km,
       t.date_debut, t.date_fin, t.recette, t.carburant
FROM tournees t
JOIN motos m      ON m.id_moto = t.moto_id
JOIN livreurs l   ON l.id_livreur = t.livreur_id
JOIN depots d     ON d.id_depot = t.depot_id
JOIN zones z      ON z.id_zone = t.zone_id
JOIN distances di ON di.depot_id = t.depot_id AND di.zone_id = t.zone_id
ORDER BY t.date_debut DESC
SQL)->fetchAll();
    }

    /** Listes pour les <select> du formulaire. */
    public function references(): array
    {
        return [
            'motos'    => $this->db->query('SELECT id_moto, immatriculation FROM motos ORDER BY immatriculation')->fetchAll(),
            'livreurs' => $this->db->query("SELECT id_livreur, CONCAT(nom, ' ', prenom) AS nom FROM livreurs ORDER BY nom")->fetchAll(),
            'depots'   => $this->db->query('SELECT id_depot, nom FROM depots ORDER BY nom')->fetchAll(),
            'zones'    => $this->db->query('SELECT id_zone, nom FROM zones ORDER BY nom')->fetchAll(),
        ];
    }

    /**
     * Vérifie qu'un livreur n'a pas une autre tournée qui chevauche
     * la période demandée avec une moto différente.
     */
    public function hasOverlappingTourWithDifferentMoto(
        int $livreur, int $moto, string $debut, string $fin
    ): bool {
        $st = $this->db->prepare(<<<'SQL'
SELECT COUNT(*)
FROM tournees
WHERE livreur_id = :livreur
  AND moto_id <> :moto
  AND date_debut < :fin
  AND date_fin > :debut
SQL);
        $st->execute([
            'livreur' => $livreur,
            'moto' => $moto,
            'debut' => $debut,
            'fin' => $fin,
        ]);
        return (int) $st->fetchColumn() > 0;
    }

    public function create(array $d): void
    {
        $st = $this->db->prepare(<<<'SQL'
INSERT INTO tournees (moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant)
VALUES (:moto, :livreur, :depot, :zone, :debut, :fin, :recette, :carburant)
SQL);
        $st->execute($d);
    }
}
