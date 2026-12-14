CREATE TABLE motos (
  id_moto         INT AUTO_INCREMENT PRIMARY KEY,
  immatriculation VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE livreurs (
  id_livreur INT AUTO_INCREMENT PRIMARY KEY,
  nom        VARCHAR(50) NOT NULL,
  prenom     VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE depots (
  id_depot INT AUTO_INCREMENT PRIMARY KEY,
  nom      VARCHAR(80) NOT NULL,
  adresse  VARCHAR(150)
) ENGINE=InnoDB;

CREATE TABLE zones (
  id_zone INT AUTO_INCREMENT PRIMARY KEY,
  nom     VARCHAR(80) NOT NULL
) ENGINE=InnoDB;

-- Distance ALLER (sens unique) connue à l'avance, selon dépôt et zone
CREATE TABLE distances (
  depot_id    INT NOT NULL,
  zone_id     INT NOT NULL,
  distance_km DECIMAL(6,2) NOT NULL,
  PRIMARY KEY (depot_id, zone_id),
  FOREIGN KEY (depot_id) REFERENCES depots(id_depot),
  FOREIGN KEY (zone_id)  REFERENCES zones(id_zone),
  CHECK (distance_km > 0)
) ENGINE=InnoDB;

-- Une tournée = un aller (dépôt -> zone) puis le retour au dépôt
CREATE TABLE tournees (
  id_tournee INT AUTO_INCREMENT PRIMARY KEY,
  moto_id    INT NOT NULL,
  livreur_id INT NOT NULL,
  depot_id   INT NOT NULL,
  zone_id    INT NOT NULL,
  date_debut DATETIME NOT NULL,
  date_fin   DATETIME NOT NULL,
  recette    DECIMAL(12,2) NOT NULL DEFAULT 0,   -- frais de livraison encaissés
  carburant  DECIMAL(12,2) NOT NULL DEFAULT 0,
  FOREIGN KEY (moto_id)    REFERENCES motos(id_moto),
  FOREIGN KEY (livreur_id) REFERENCES livreurs(id_livreur),
  FOREIGN KEY (depot_id, zone_id) REFERENCES distances(depot_id, zone_id),
  CHECK (date_fin >= date_debut),
  CHECK (recette >= 0),
  CHECK (carburant >= 0)
) ENGINE=InnoDB;

-- Périodes de panne (date_fin NULL = toujours en panne)
CREATE TABLE pannes (
  id_panne   INT AUTO_INCREMENT PRIMARY KEY,
  moto_id    INT NOT NULL,
  date_debut DATE NOT NULL,
  date_fin   DATE NULL,
  FOREIGN KEY (moto_id) REFERENCES motos(id_moto),
  CHECK (date_fin IS NULL OR date_fin >= date_debut)
) ENGINE=InnoDB;

-- Pourcentages de salaire (8 % / 25 %), historisés :
-- pour modifier, on AJOUTE une ligne, on ne change jamais l'ancienne.
CREATE TABLE parametre_salaires (
  id_parametre        INT AUTO_INCREMENT PRIMARY KEY,
  taux_bas            DECIMAL(5,2) NOT NULL,   -- versement < minimum
  taux_haut           DECIMAL(5,2) NOT NULL,   -- versement >= minimum
  date_debut_validite DATE NOT NULL,
  CHECK (taux_bas  BETWEEN 0 AND 100),
  CHECK (taux_haut BETWEEN 0 AND 100)
) ENGINE=InnoDB;

-- Versement minimum PAR MOTO, historisé lui aussi
CREATE TABLE versements_minimum (
  id_versement_min    INT AUTO_INCREMENT PRIMARY KEY,
  moto_id             INT NOT NULL,
  montant             DECIMAL(12,2) NOT NULL,
  date_debut_validite DATE NOT NULL,
  FOREIGN KEY (moto_id) REFERENCES motos(id_moto),
  CHECK (montant >= 0)
) ENGINE=InnoDB;

-- ------------------------------------------------------------
-- DONNÉES DE TEST
-- ------------------------------------------------------------
INSERT INTO motos (immatriculation) VALUES ('1234 TAA'), ('5678 TAB'), ('9012 TAC');

INSERT INTO livreurs (nom, prenom) VALUES
 ('Rakoto', 'Jean'), ('Rabe', 'Paul'), ('Razanakoto', 'Marie');

INSERT INTO depots (nom, adresse) VALUES
 ('Depot Analakely', 'Analakely'), ('Depot Anosy', 'Anosy');

INSERT INTO zones (nom) VALUES ('Ambohijatovo'), ('Andohalo'), ('Ankadifotsy');

INSERT INTO distances (depot_id, zone_id, distance_km) VALUES
 (1, 1, 3.5), (1, 2, 5), (1, 3, 7),
 (2, 1, 4),   (2, 2, 2.5), (2, 3, 6);

INSERT INTO tournees (moto_id, livreur_id, depot_id, zone_id, date_debut, date_fin, recette, carburant) VALUES
 (1, 1, 1, 1, '2026-12-01 08:00:00', '2026-12-01 10:00:00', 50000, 5000),
 (1, 1, 2, 2, '2026-12-01 14:00:00', '2026-12-01 16:00:00', 70000, 8000),
 (2, 2, 1, 3, '2026-12-01 09:00:00', '2026-12-01 11:00:00', 40000, 6000),
 (3, 3, 2, 1, '2026-12-02 08:00:00', '2026-12-02 10:00:00', 90000, 10000),
 (1, 2, 1, 2, '2026-12-02 08:30:00', '2026-12-02 11:00:00', 60000, 7000),
 (1, 1, 1, 3, '2026-12-03 08:00:00', '2026-12-03 10:30:00', 65000, 9000),
 (3, 3, 2, 3, '2026-12-03 09:00:00', '2026-12-03 12:00:00', 55000, 8000),
 (3, 3, 1, 2, '2026-12-03 14:00:00', '2026-12-03 16:00:00', 60000, 6000);

INSERT INTO pannes (moto_id, date_debut, date_fin) VALUES
 (2, '2026-12-03', '2026-12-05'),
 (3, '2026-12-06', NULL);

INSERT INTO parametre_salaires (taux_bas, taux_haut, date_debut_validite) VALUES (8, 25, '2026-12-01');

INSERT INTO versements_minimum (moto_id, montant, date_debut_validite) VALUES
 (1, 100000, '2026-12-01'),
 (2,  80000, '2026-12-01'),
 (3, 100000, '2026-12-01');