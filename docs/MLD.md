# Modèle logique de données (MLD)

Les clés primaires sont indiquées par **PK** et les clés étrangères par **FK**.

- **MOTOS** (**id_moto** PK, immatriculation UNIQUE NOT NULL)
- **LIVREURS** (**id_livreur** PK, nom NOT NULL, prenom NOT NULL)
- **DEPOTS** (**id_depot** PK, nom NOT NULL, adresse)
- **ZONES** (**id_zone** PK, nom NOT NULL)
- **DISTANCES** (**depot_id** PK/FK → DEPOTS.id_depot, **zone_id** PK/FK → ZONES.id_zone, distance_km NOT NULL CHECK > 0). La clé primaire est composée de (depot_id, zone_id).
- **TOURNEES** (**id_tournee** PK, moto_id FK → MOTOS.id_moto, livreur_id FK → LIVREURS.id_livreur, depot_id, zone_id, date_debut, date_fin, recette CHECK >= 0, carburant CHECK >= 0, FK (depot_id, zone_id) → DISTANCES(depot_id, zone_id), CHECK date_fin >= date_debut)
- **PANNES** (**id_panne** PK, moto_id FK → MOTOS.id_moto, date_debut, date_fin nullable, CHECK date_fin IS NULL OR date_fin >= date_debut)
- **PARAMETRE_SALAIRES** (**id_parametre** PK, taux_bas CHECK 0..100, taux_haut CHECK 0..100, date_debut_validite)
- **VERSEMENTS_MINIMUM** (**id_versement_min** PK, moto_id FK → MOTOS.id_moto, montant CHECK >= 0, date_debut_validite)

## Dépendances principales

- Une moto peut être associée à plusieurs tournées et plusieurs pannes.
- Un livreur peut effectuer plusieurs tournées.
- Un dépôt et une zone sont associés par DISTANCES ; chaque couple dépôt-zone possède une distance aller.
- Chaque tournée utilise un couple dépôt-zone défini dans DISTANCES.
- Les paramètres de salaire sont historisés globalement ; les versements minimums sont historisés par moto.
