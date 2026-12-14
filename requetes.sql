-- ============================================================
-- PROJET LIVRAISON MOTO - ETAPE 4
-- Requetes SQL : benefices et rentabilite
-- SGBD : SQLite
-- Benefice = recette - carburant
-- La distance en base est une distance aller ; les kilometres
-- effectues correspondent donc a l'aller-retour (2 x distance).
-- ============================================================

-- 1. Liste par jour des motos et du livreur correspondant,
--    avec les kilometres effectues, le montant recette et le carburant.
SELECT
    date(t.date_debut) AS jour,
    m.immatriculation AS moto,
    l.nom || ' ' || l.prenom AS livreur,
    SUM(2 * d.distance_km) AS kilometres_effectues,
    SUM(t.recette) AS montant_recette,
    SUM(t.carburant) AS montant_carburant
FROM tournees t
JOIN motos m
    ON m.id_moto = t.moto_id
JOIN livreurs l
    ON l.id_livreur = t.livreur_id
JOIN distances d
    ON d.depot_id = t.depot_id
   AND d.zone_id = t.zone_id
GROUP BY
    date(t.date_debut),
    m.id_moto,
    l.id_livreur
ORDER BY
    jour,
    moto;

-- 2. Total du montant benefice par moto.
--    Benefice = total recette - total carburant.
SELECT
    m.immatriculation AS moto,
    COALESCE(SUM(t.recette - t.carburant), 0) AS benefice_total
FROM motos m
LEFT JOIN tournees t
    ON t.moto_id = m.id_moto
GROUP BY
    m.id_moto,
    m.immatriculation
ORDER BY
    benefice_total DESC,
    moto;

-- 3. Total du montant benefice par jour.
SELECT
    date(t.date_debut) AS jour,
    SUM(t.recette) AS total_recette,
    SUM(t.carburant) AS total_carburant,
    SUM(t.recette - t.carburant) AS benefice_total
FROM tournees t
GROUP BY
    date(t.date_debut)
ORDER BY
    jour;

-- 4. Tournees les plus rentables par jour.
--    Le rang 1 correspond au benefice le plus eleve de la journee.
--    RANK conserve le meme rang en cas d'egalite de benefice.
SELECT
    date(t.date_debut) AS jour,
    RANK() OVER (
        PARTITION BY date(t.date_debut)
        ORDER BY (t.recette - t.carburant) DESC
    ) AS rang_rentabilite,
    t.id_tournee,
    m.immatriculation AS moto,
    l.nom || ' ' || l.prenom AS livreur,
    dep.nom AS depot,
    z.nom AS zone,
    t.recette AS montant_recette,
    t.carburant AS montant_carburant,
    (t.recette - t.carburant) AS benefice
FROM tournees t
JOIN motos m
    ON m.id_moto = t.moto_id
JOIN livreurs l
    ON l.id_livreur = t.livreur_id
JOIN depots dep
    ON dep.id_depot = t.depot_id
JOIN zones z
    ON z.id_zone = t.zone_id
ORDER BY
    jour,
    rang_rentabilite,
    t.id_tournee;
