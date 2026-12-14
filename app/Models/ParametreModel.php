<?php
namespace App\Models;

use PDO;

/** Taux de salaire et versements minimum : on ajoute des lignes datées, on n'écrase rien. */
class ParametreModel
{
    public function __construct(private PDO $db) {}

    public function taux(): array
    {
        return $this->db->query('SELECT * FROM parametre_salaires ORDER BY date_debut_validite DESC, id_parametre DESC')->fetchAll();
    }

    public function addTaux(float $bas, float $haut, string $date): void
    {
        $st = $this->db->prepare('INSERT INTO parametre_salaires (taux_bas, taux_haut, date_debut_validite) VALUES (?, ?, ?)');
        $st->execute([$bas, $haut, $date]);
    }

    public function minimums(): array
    {
        return $this->db->query(<<<'SQL'
SELECT m.immatriculation, v.montant, v.date_debut_validite
FROM versements_minimum v JOIN motos m ON m.id_moto = v.moto_id
ORDER BY m.immatriculation, v.date_debut_validite DESC, v.id_versement_min DESC
SQL)->fetchAll();
    }

    public function addMinimum(int $moto, float $montant, string $date): void
    {
        $st = $this->db->prepare('INSERT INTO versements_minimum (moto_id, montant, date_debut_validite) VALUES (?, ?, ?)');
        $st->execute([$moto, $montant, $date]);
    }

    public function motos(): array
    {
        return $this->db->query('SELECT id_moto, immatriculation FROM motos ORDER BY immatriculation')->fetchAll();
    }
}
