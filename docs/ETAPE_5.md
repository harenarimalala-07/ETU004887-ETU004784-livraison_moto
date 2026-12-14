# Étape 5 — Pannes et disponibilité

## Fonctionnalités
- La page `/pannes` permet d'enregistrer une panne avec une moto, une date de début et une date de fin.
- Une date de fin vide signifie que la panne est toujours en cours.
- La page `/disponibles?date=YYYY-MM-DD` affiche les motos qui ne sont pas en panne à la date demandée.
- La page `/taux-pannes` calcule le taux par mois et par moto sur une base de 25 jours de travail.

## Calcul du taux
Taux de panne = (nombre de jours de panne pendant le mois / 25) × 100.
Le taux est plafonné à 100 %. Les deux dates de la panne sont incluses.
Une panne qui traverse deux mois est répartie entre les mois concernés. Exemple : du 30 octobre au 3 novembre représente 2 jours en octobre et 3 jours en novembre.

Les jours sont comptés une seule fois par moto et par date, même si deux périodes de panne se chevauchent.

## Vérification manuelle avec les données de démonstration
La moto `3456 TAD` (id 4) est en panne du 30/10/2026 au 03/11/2026 inclus :
- octobre : 2 jours, soit 2 / 25 × 100 = **8 %** ;
- novembre : 3 jours, soit 3 / 25 × 100 = **12 %**.

La moto `5678 TAB` (id 2) est en panne du 15/11/2026 au 17/11/2026 inclus :
- novembre : 3 jours, soit 3 / 25 × 100 = **12 %**.

Disponibilité :
- le 29/10/2026, la moto `3456 TAD` est disponible ;
- le 30/10/2026, elle n'est plus disponible ;
- le 04/11/2026, elle redevient disponible.

## Tester
À la racine du projet :
```bash
php database/init.php
php -S localhost:8000 -t public
```
Après connexion, ouvrir `/pannes`, `/disponibles?date=2026-10-30` et `/taux-pannes`.

Pour exécuter les requêtes dans SQLite :
```bash
sqlite3 database/app.sqlite
```
Puis tester par exemple :
```sql
SELECT m.immatriculation
FROM motos m
WHERE NOT EXISTS (
  SELECT 1 FROM pannes p
  WHERE p.moto_id = m.id_moto
    AND '2026-10-30' >= p.date_debut
    AND (p.date_fin IS NULL OR '2026-10-30' <= p.date_fin)
);
```
