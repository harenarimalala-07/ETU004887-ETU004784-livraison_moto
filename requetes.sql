-- Requetes MySQL 8.0+ : Projet Livraison moto
USE livraison_moto;
-- 1, 1.a, 1.b, 1.c : liste par jour, moto, livreur, km A/R, recette, carburant
SELECT DATE(t.date_debut) AS jour, m.immatriculation,
 CONCAT(l.nom,' ',l.prenom) AS livreur, SUM(2*d.distance_km) AS kilometres_effectues,
 SUM(t.recette) AS montant_recette, SUM(t.carburant) AS montant_carburant
FROM tournees t JOIN motos m ON m.id_moto=t.moto_id JOIN livreurs l ON l.id_livreur=t.livreur_id
JOIN distances d ON d.depot_id=t.depot_id AND d.zone_id=t.zone_id
GROUP BY DATE(t.date_debut),m.id_moto,l.id_livreur ORDER BY jour,m.immatriculation;
-- 2. Benefice total par moto
SELECT m.immatriculation,COALESCE(SUM(t.recette-t.carburant),0) AS benefice_total
FROM motos m LEFT JOIN tournees t ON t.moto_id=m.id_moto GROUP BY m.id_moto,m.immatriculation ORDER BY benefice_total DESC;
-- 3. Benefice total par jour
SELECT DATE(date_debut) AS jour,SUM(recette) AS recette,SUM(carburant) AS carburant,SUM(recette-carburant) AS benefice
FROM tournees GROUP BY DATE(date_debut) ORDER BY jour;
-- 4. Tournees les plus rentables par jour
SELECT DATE(t.date_debut) AS jour,RANK() OVER(PARTITION BY DATE(t.date_debut) ORDER BY t.recette-t.carburant DESC) AS rang,
 t.id_tournee,m.immatriculation,d.nom AS depot,z.nom AS zone,t.recette-t.carburant AS benefice
FROM tournees t JOIN motos m ON m.id_moto=t.moto_id JOIN depots d ON d.id_depot=t.depot_id JOIN zones z ON z.id_zone=t.zone_id ORDER BY jour,rang,t.id_tournee;
-- 5. Motos disponibles a la date indiquee
SET @date_recherche='2026-11-16';
SELECT m.id_moto,m.immatriculation FROM motos m WHERE NOT EXISTS(SELECT 1 FROM pannes p WHERE p.moto_id=m.id_moto AND @date_recherche>=p.date_debut AND (p.date_fin IS NULL OR @date_recherche<=p.date_fin)) ORDER BY m.immatriculation;
-- 6. Taux de pannes par mois et moto, base 25 jours, panne repartie entre mois
WITH RECURSIVE jours_panne(moto_id,jour,fin) AS (
 SELECT moto_id,date_debut,COALESCE(date_fin,CURDATE()) FROM pannes
 UNION ALL SELECT moto_id,DATE_ADD(jour,INTERVAL 1 DAY),fin FROM jours_panne WHERE jour<fin
), comptage AS (
 SELECT moto_id,DATE_FORMAT(jour,'%Y-%m') AS mois,COUNT(DISTINCT jour) AS jours_panne
 FROM jours_panne GROUP BY moto_id,DATE_FORMAT(jour,'%Y-%m')
)
SELECT c.mois,m.immatriculation,c.jours_panne,ROUND(LEAST(100,100*c.jours_panne/25),2) AS taux_panne
FROM comptage c JOIN motos m ON m.id_moto=c.moto_id ORDER BY c.mois,m.immatriculation;
