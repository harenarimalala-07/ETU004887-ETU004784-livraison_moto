USE livraison_moto;
-- Donnees de test du projet Livraison moto (MySQL 8.0+)
-- A executer apres create_tables.sql.
-- Le script vide les anciennes donnees avant de charger ce jeu de test.

SET FOREIGN_KEY_CHECKS=0;

DELETE FROM tournees;
DELETE FROM pannes;
DELETE FROM distances;
DELETE FROM versements_minimum;
DELETE FROM parametre_salaires;
DELETE FROM motos;
DELETE FROM livreurs;
DELETE FROM depots;
DELETE FROM zones;

-- 1. Au moins 4 motos
INSERT INTO motos (id_moto, immatriculation) VALUES
 (1, '1234 TAA'),
 (2, '5678 TAB'),
 (3, '9012 TAC'),
 (4, '3456 TAD');

-- 2. Au moins 4 livreurs
INSERT INTO livreurs (id_livreur, nom, prenom) VALUES
 (1, 'Rakoto', 'Jean'),
 (2, 'Rabe', 'Paul'),
 (3, 'Razanakoto', 'Marie'),
 (4, 'Andria', 'Hery');

-- 3. Deux depots et quatre zones de livraison
INSERT INTO depots (id_depot, nom, adresse) VALUES
 (1, 'Depot Analakely', 'Analakely, Antananarivo'),
 (2, 'Depot Anosy', 'Anosy, Antananarivo');

INSERT INTO zones (id_zone, nom) VALUES
 (1, 'Analakely'),
 (2, 'Ivandry'),
 (3, 'Ambohijatovo'),
 (4, 'Andohalo');

-- Distances aller simple (km) pour chaque couple depot-zone
INSERT INTO distances (depot_id, zone_id, distance_km) VALUES
 (1, 1, 1.5), (1, 2, 8.0), (1, 3, 3.5), (1, 4, 5.0),
 (2, 1, 3.0), (2, 2, 9.5), (2, 3, 2.5), (2, 4, 4.0);

-- 4. Tournees sur deux mois (octobre et novembre 2026).
-- Plusieurs tournees sont enregistrees pour une meme journee.
-- Le livreur 1 utilise la moto 1 le 05/10 puis la moto 3 le 06/10.
INSERT INTO tournees
 (id_tournee, moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant)
VALUES
 -- 05 octobre : plusieurs tournees le meme jour
 (1, 1, 1, 1, 1, '2026-10-05 08:00', '2026-10-05 09:00', 45000, 4500),
 (2, 1, 1, 1, 2, '2026-10-05 10:00', '2026-10-05 12:00', 80000, 9000),
 (3, 2, 2, 2, 3, '2026-10-05 08:30', '2026-10-05 10:00', 55000, 6000),
 (4, 3, 3, 1, 4, '2026-10-05 09:00', '2026-10-05 11:00', 60000, 7000),

 -- 06 octobre : le livreur 1 change de moto entre deux jours
 (5, 3, 1, 2, 2, '2026-10-06 08:00', '2026-10-06 10:00', 90000, 10000),
 (6, 2, 2, 1, 3, '2026-10-06 08:30', '2026-10-06 10:00', 50000, 5500),
 (7, 4, 4, 2, 1, '2026-10-06 09:00', '2026-10-06 10:30', 65000, 7000),

 -- 15 octobre
 (8, 1, 1, 1, 4, '2026-10-15 08:00', '2026-10-15 10:00', 70000, 8000),
 (9, 2, 2, 2, 2, '2026-10-15 08:30', '2026-10-15 11:00', 95000, 11000),
 (10, 3, 3, 1, 1, '2026-10-15 09:00', '2026-10-15 10:00', 40000, 4000),

 -- 28 octobre : moto 4 utilisee avant sa panne
 (11, 4, 4, 2, 4, '2026-10-28 08:00', '2026-10-28 10:00', 75000, 8500),
 (12, 1, 1, 1, 2, '2026-10-28 09:00', '2026-10-28 11:00', 85000, 9500),

 -- Novembre : plusieurs tournees par jour
 (13, 1, 1, 1, 1, '2026-11-04 08:00', '2026-11-04 09:00', 50000, 5000),
 (14, 4, 4, 2, 3, '2026-11-04 08:30', '2026-11-04 10:00', 60000, 6500),
 (15, 3, 3, 1, 2, '2026-11-04 09:00', '2026-11-04 11:00', 100000, 12000),

 (16, 2, 2, 2, 1, '2026-11-10 08:00', '2026-11-10 09:30', 55000, 6000),
 (17, 1, 1, 1, 4, '2026-11-10 09:00', '2026-11-10 11:00', 80000, 9000),
 (18, 3, 3, 2, 2, '2026-11-10 09:30', '2026-11-10 12:00', 110000, 13000),

 -- La moto 2 est en panne du 15 au 17 novembre : aucune tournee avec cette moto
 (19, 1, 1, 1, 3, '2026-11-15 08:00', '2026-11-15 09:30', 65000, 7000),
 (20, 4, 4, 2, 4, '2026-11-15 09:00', '2026-11-15 11:00', 70000, 8000),

 (21, 2, 2, 1, 2, '2026-11-20 08:00', '2026-11-20 10:00', 90000, 10000),
 (22, 3, 3, 2, 3, '2026-11-20 08:30', '2026-11-20 10:00', 60000, 6500),
 (23, 1, 1, 1, 1, '2026-11-20 09:00', '2026-11-20 10:00', 48000, 5000);

-- 5. Pannes, dont une panne de la moto 4 chevauche octobre et novembre
INSERT INTO pannes (id_panne, moto_id, date_debut, date_fin) VALUES
 (1, 4, '2026-10-30', '2026-11-03'),
 (2, 2, '2026-11-15', '2026-11-17');

-- 6. Parametres de salaire historises
INSERT INTO parametre_salaires (id_parametre, taux_bas, taux_haut, date_debut_validite) VALUES
 (1, 8, 25, '2026-10-01'),
 (2, 8, 25, '2026-11-01');

-- Versement minimum par moto, avec une valeur initiale et une evolution en novembre
INSERT INTO versements_minimum (id_versement_min, moto_id, montant, date_debut_validite) VALUES
 (1, 1, 100000, '2026-10-01'),
 (2, 2, 80000,  '2026-10-01'),
 (3, 3, 100000, '2026-10-01'),
 (4, 4, 90000,  '2026-10-01'),
 (5, 1, 110000, '2026-11-01'),
 (6, 2, 85000,  '2026-11-01'),
 (7, 3, 105000, '2026-11-01'),
 (8, 4, 95000,  '2026-11-01');

SET FOREIGN_KEY_CHECKS=1;
