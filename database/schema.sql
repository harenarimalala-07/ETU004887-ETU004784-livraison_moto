-- Schéma SQLite - Livraison moto (converti depuis Oracle)
CREATE TABLE motos (
  id_moto INTEGER PRIMARY KEY AUTOINCREMENT,
  immatriculation TEXT NOT NULL UNIQUE
);
CREATE TABLE livreurs (
  id_livreur INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  prenom TEXT NOT NULL
);
CREATE TABLE depots (
  id_depot INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL,
  adresse TEXT
);
CREATE TABLE zones (
  id_zone INTEGER PRIMARY KEY AUTOINCREMENT,
  nom TEXT NOT NULL
);
-- distance ALLER (sens unique) connue à l'avance
CREATE TABLE distances (
  depot_id INTEGER NOT NULL REFERENCES depots(id_depot),
  zone_id  INTEGER NOT NULL REFERENCES zones(id_zone),
  distance_km REAL NOT NULL CHECK (distance_km > 0),
  PRIMARY KEY (depot_id, zone_id)
);
CREATE TABLE tournees (
  id_tournee INTEGER PRIMARY KEY AUTOINCREMENT,
  moto_id    INTEGER NOT NULL REFERENCES motos(id_moto),
  livreur_id INTEGER NOT NULL REFERENCES livreurs(id_livreur),
  depot_id   INTEGER NOT NULL,
  zone_id    INTEGER NOT NULL,
  date_debut TEXT NOT NULL,            -- 'YYYY-MM-DD HH:MM'
  date_fin   TEXT NOT NULL,
  recette    REAL NOT NULL DEFAULT 0 CHECK (recette >= 0),
  carburant  REAL NOT NULL DEFAULT 0 CHECK (carburant >= 0),
  FOREIGN KEY (depot_id, zone_id) REFERENCES distances(depot_id, zone_id),
  CHECK (date_fin >= date_debut)
);
CREATE TABLE pannes (
  id_panne INTEGER PRIMARY KEY AUTOINCREMENT,
  moto_id INTEGER NOT NULL REFERENCES motos(id_moto),
  date_debut TEXT NOT NULL,            -- 'YYYY-MM-DD'
  date_fin   TEXT,                     -- NULL = toujours en panne
  CHECK (date_fin IS NULL OR date_fin >= date_debut)
);
-- Taux de salaire historisés : on AJOUTE une ligne, on ne modifie jamais l'ancienne
CREATE TABLE parametre_salaires (
  id_parametre INTEGER PRIMARY KEY AUTOINCREMENT,
  taux_bas  REAL NOT NULL CHECK (taux_bas  BETWEEN 0 AND 100),
  taux_haut REAL NOT NULL CHECK (taux_haut BETWEEN 0 AND 100),
  date_debut_validite TEXT NOT NULL
);
-- Versement minimum PAR MOTO, historisé lui aussi
CREATE TABLE versements_minimum (
  id_versement_min INTEGER PRIMARY KEY AUTOINCREMENT,
  moto_id INTEGER NOT NULL REFERENCES motos(id_moto),
  montant REAL NOT NULL CHECK (montant >= 0),
  date_debut_validite TEXT NOT NULL
);
