<?php
namespace App\Models;

use PDO;

/** Toutes les requêtes d'affichage (lecture seule). */
class RapportModel
{
    public function __construct(private PDO $db) {}

    private function all(string $sql, array $params = []): array
    {
        $st = $this->db->prepare($sql);
        $st->execute($params);
        return $st->fetchAll();
    }

    /** 1. Liste par jour : moto, livreur, km (aller + retour), recette, carburant */
    public function parJour(): array
    {
        return $this->all(<<<'SQL'
SELECT date(t.date_debut) AS jour,
       m.immatriculation,
       l.nom || ' ' || l.prenom AS livreur,
       SUM(2 * d.distance_km) AS km,
       SUM(t.recette) AS recette,
       SUM(t.carburant) AS carburant
FROM tournees t
JOIN motos m     ON m.id_moto = t.moto_id
JOIN livreurs l  ON l.id_livreur = t.livreur_id
JOIN distances d ON d.depot_id = t.depot_id AND d.zone_id = t.zone_id
GROUP BY jour, m.id_moto, l.id_livreur
ORDER BY jour, m.immatriculation
SQL);
    }

    /** 2. Bénéfice total par moto */
    public function beneficeParMoto(): array
    {
        return $this->all(<<<'SQL'
SELECT m.immatriculation,
       COALESCE(SUM(t.recette - t.carburant), 0) AS benefice
FROM motos m
LEFT JOIN tournees t ON t.moto_id = m.id_moto
GROUP BY m.id_moto
ORDER BY benefice DESC
SQL);
    }

    /** 3. Bénéfice total par jour */
    public function beneficeParJour(): array
    {
        return $this->all(<<<'SQL'
SELECT date(date_debut) AS jour,
       SUM(recette) AS recette,
       SUM(carburant) AS carburant,
       SUM(recette - carburant) AS benefice
FROM tournees
GROUP BY jour
ORDER BY jour
SQL);
    }

    /** 4. Tournées classées par rentabilité dans chaque jour (rang 1 = la plus rentable) */
    public function tourneesRentables(): array
    {
        return $this->all(<<<'SQL'
SELECT date(t.date_debut) AS jour,
       RANK() OVER (PARTITION BY date(t.date_debut)
                    ORDER BY t.recette - t.carburant DESC) AS rang,
       t.id_tournee,
       m.immatriculation,
       d.nom AS depot,
       z.nom AS zone,
       t.recette - t.carburant AS benefice
FROM tournees t
JOIN motos m   ON m.id_moto = t.moto_id
JOIN depots d  ON d.id_depot = t.depot_id
JOIN zones z   ON z.id_zone = t.zone_id
ORDER BY jour, rang, t.id_tournee
SQL);
    }

    /** 5. Motos disponibles (pas en panne) à une date YYYY-MM-DD */
    public function motosDisponibles(string $date): array
    {
        return $this->all(<<<'SQL'
SELECT m.id_moto, m.immatriculation
FROM motos m
WHERE NOT EXISTS (
    SELECT 1 FROM pannes p
    WHERE p.moto_id = m.id_moto
      AND :date >= p.date_debut
      AND (p.date_fin IS NULL OR :date <= p.date_fin)
)
ORDER BY m.immatriculation
SQL, ['date' => $date]);
    }

    /** 6. Taux de pannes par mois et par moto (25 jours de travail par mois) */
    public function tauxPannes(): array
    {
        return $this->all(<<<'SQL'
WITH RECURSIVE bornes AS (
    SELECT MIN(date_debut) AS mini,
           MAX(MAX(COALESCE(date_fin, date_debut)),
               COALESCE((SELECT MAX(date(date_debut)) FROM tournees), date_debut)) AS maxi
    FROM pannes
),
mois(debut) AS (
    SELECT date(mini, 'start of month') FROM bornes WHERE mini IS NOT NULL
    UNION ALL
    SELECT date(debut, '+1 month') FROM mois, bornes
    WHERE date(debut, '+1 month') <= maxi
),
chev AS (  -- jours de panne de chaque panne dans chaque mois
    SELECT mo.debut AS debut, p.moto_id AS moto_id,
           MAX(0,
               julianday(MIN(COALESCE(p.date_fin, date(mo.debut,'+1 month','-1 day')),
                             date(mo.debut,'+1 month','-1 day')))
             - julianday(MAX(p.date_debut, mo.debut)) + 1) AS jours
    FROM mois mo JOIN pannes p
)
SELECT strftime('%Y-%m', c.debut) AS mois,
       m.immatriculation,
       SUM(c.jours) AS jours_panne,
       ROUND(MIN(100.0, 100.0 * SUM(c.jours) / 25), 2) AS taux_panne
FROM chev c
JOIN motos m ON m.id_moto = c.moto_id
GROUP BY mois, m.id_moto
HAVING jours_panne > 0
ORDER BY mois, m.immatriculation
SQL);
    }

    /**
     * 7. Salaire journalier de chaque livreur.
     * Versement = total des recettes de la moto ce jour-là.
     * Le taux et le minimum utilisés sont ceux EN VIGUEUR ce jour-là,
     * donc modifier les taux plus tard ne change pas les anciens salaires.
     */
    public function salaires(): array
    {
        return $this->all(<<<'SQL'
WITH versements AS (
    SELECT date(date_debut) AS jour, moto_id, livreur_id, SUM(recette) AS versement
    FROM tournees
    GROUP BY jour, moto_id, livreur_id
),
detail AS (
    SELECT v.jour, v.livreur_id, v.moto_id, v.versement,
           COALESCE((SELECT montant FROM versements_minimum
                     WHERE moto_id = v.moto_id AND date_debut_validite <= v.jour
                     ORDER BY date_debut_validite DESC, id_versement_min DESC LIMIT 1), 0) AS minimum,
           (SELECT id_parametre FROM parametre_salaires
            WHERE date_debut_validite <= v.jour
            ORDER BY date_debut_validite DESC, id_parametre DESC LIMIT 1) AS param_id
    FROM versements v
)
SELECT d.jour,
       l.nom || ' ' || l.prenom AS livreur,
       m.immatriculation,
       d.versement,
       d.minimum,
       CASE WHEN d.versement >= d.minimum THEN p.taux_haut ELSE p.taux_bas END AS taux,
       ROUND(d.versement * CASE WHEN d.versement >= d.minimum THEN p.taux_haut ELSE p.taux_bas END / 100.0, 2) AS salaire
FROM detail d
JOIN livreurs l ON l.id_livreur = d.livreur_id
JOIN motos m    ON m.id_moto = d.moto_id
LEFT JOIN parametre_salaires p ON p.id_parametre = d.param_id
ORDER BY d.jour, livreur
SQL);
    }
}
