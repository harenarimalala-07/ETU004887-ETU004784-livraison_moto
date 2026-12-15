-- Schema MySQL 8.0+ : Livraison moto
CREATE DATABASE IF NOT EXISTS livraison_moto CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE livraison_moto;
SET FOREIGN_KEY_CHECKS=0;
DROP TABLE IF EXISTS versements_minimum, parametre_salaires, pannes, tournees, distances, zones, depots, livreurs, motos;
SET FOREIGN_KEY_CHECKS=1;
CREATE TABLE motos (id_moto INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, immatriculation VARCHAR(30) NOT NULL UNIQUE) ENGINE=InnoDB;
CREATE TABLE livreurs (id_livreur INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL) ENGINE=InnoDB;
CREATE TABLE depots (id_depot INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(120) NOT NULL, adresse VARCHAR(255)) ENGINE=InnoDB;
CREATE TABLE zones (id_zone INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nom VARCHAR(120) NOT NULL) ENGINE=InnoDB;
CREATE TABLE distances (depot_id INT UNSIGNED NOT NULL, zone_id INT UNSIGNED NOT NULL, distance_km DECIMAL(8,2) NOT NULL CHECK(distance_km>0), PRIMARY KEY(depot_id,zone_id), FOREIGN KEY(depot_id) REFERENCES depots(id_depot), FOREIGN KEY(zone_id) REFERENCES zones(id_zone)) ENGINE=InnoDB;
CREATE TABLE tournees (id_tournee INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, moto_id INT UNSIGNED NOT NULL, livreur_id INT UNSIGNED NOT NULL, depot_id INT UNSIGNED NOT NULL, zone_id INT UNSIGNED NOT NULL, date_debut DATETIME NOT NULL, date_fin DATETIME NOT NULL, recette DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK(recette>=0), carburant DECIMAL(12,2) NOT NULL DEFAULT 0 CHECK(carburant>=0), CHECK(date_fin>date_debut), FOREIGN KEY(moto_id) REFERENCES motos(id_moto), FOREIGN KEY(livreur_id) REFERENCES livreurs(id_livreur), FOREIGN KEY(depot_id,zone_id) REFERENCES distances(depot_id,zone_id), INDEX idx_tournee_livreur_dates(livreur_id,date_debut,date_fin), INDEX idx_tournee_date(date_debut)) ENGINE=InnoDB;
CREATE TABLE pannes (id_panne INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, moto_id INT UNSIGNED NOT NULL, date_debut DATE NOT NULL, date_fin DATE NULL, CHECK(date_fin IS NULL OR date_fin>=date_debut), FOREIGN KEY(moto_id) REFERENCES motos(id_moto), INDEX idx_pannes_moto_dates(moto_id,date_debut,date_fin)) ENGINE=InnoDB;
CREATE TABLE parametre_salaires (id_parametre INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, taux_bas DECIMAL(5,2) NOT NULL CHECK(taux_bas BETWEEN 0 AND 100), taux_haut DECIMAL(5,2) NOT NULL CHECK(taux_haut BETWEEN 0 AND 100), date_debut_validite DATE NOT NULL) ENGINE=InnoDB;
CREATE TABLE versements_minimum (id_versement_min INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, moto_id INT UNSIGNED NOT NULL, montant DECIMAL(12,2) NOT NULL CHECK(montant>=0), date_debut_validite DATE NOT NULL, FOREIGN KEY(moto_id) REFERENCES motos(id_moto), INDEX idx_minimum_moto_date(moto_id,date_debut_validite)) ENGINE=InnoDB;
