# Livraison moto – PHP Flight MVC + SQLite

## Lancer
    composer install            # si le dossier vendor/ manque
    php database/init.php       # (re)crée database/app.sqlite avec insert_data.sql
    php -S localhost:8000 -t public

Connexion : `admin` / `admin123`

## Structure
- `database/schema.sql`   : tables (équivalent SQLite de livraison.sql Oracle)
- `insert_data.sql`       : jeu de données de test (4 motos, 4 livreurs, 23 tournées, pannes...)
- `database/insert_data.sql` : copie du script de données
- `app/Models/RapportModel.php` : les 7 requêtes d'affichage
- `app/Models/*Model.php` : saisie (tournées, pannes, paramètres de salaire)
- `app/Controllers`, `app/views`, `app/config/routes.php`

## Pages
| URL | Demande du sujet |
|---|---|
| /tournees, /tournees/nouveau | saisie des tournées |
| /jours | liste par jour : moto, livreur, km, recette, carburant |
| /benefices | bénéfice par moto, par jour, tournées les plus rentables |
| /pannes | saisie des pannes |
| /disponibles?date=YYYY-MM-DD | motos disponibles à une date |
| /taux-pannes | taux de pannes par mois et par moto (25 j/mois) |
| /salaires | salaire journalier par livreur |
| /parametres | taux 8 %/25 % et versement minimum par moto (historisés) |

## Étape 1 — Conception et création de la base
- `docs/regles_gestion.md` : règles de gestion.
- `docs/MCD_livraison.pdf` / `docs/MCD_livraison.png` : modèle conceptuel de données.
- `docs/MLD.md` : modèle logique de données.
- `create_tables.sql` : script de création des tables SQLite (même schéma que `database/schema.sql`).
- `docs/ETAPE_1.md` : état des livrables de cette étape.

Pour créer la base de données de démonstration avec les données de test, utilisez `php database/init.php` comme indiqué plus haut. Attention : cette commande recrée la base `database/app.sqlite`.


## Étape 2 — Insertion des données de test
- `insert_data.sql` : données de test sur octobre et novembre 2026.
- `docs/ETAPE_2.md` : détail des cas de test et commandes d'exécution.
- `database/app.sqlite` : base SQLite initialisée avec ces données.


## Étape 3 — Formulaire et contrôles de saisie
- `docs/ETAPE_3.md` : description du formulaire et des contrôles.
- Le formulaire demande les dates et heures de début et de fin, la recette et le carburant.
- La fin doit être strictement postérieure au début.
- Une période chevauchant une autre tournée du même livreur avec une moto différente est refusée.


## Étape 4 — Requêtes : bénéfices et rentabilité
- `requetes.sql` : les quatre requêtes numérotées du sujet (liste journalière, bénéfice par moto, bénéfice par jour et classement des tournées par jour).
- `docs/ETAPE_4.md` : explication des requêtes et procédure d'exécution avec SQLite.
- Les kilomètres sont calculés en aller-retour, car `distances.distance_km` stocke la distance aller simple.


## Étape 5 — Pannes et disponibilité
- `/pannes` : saisie et historique des périodes de panne.
- `/disponibles?date=YYYY-MM-DD` : motos non en panne à la date choisie.
- `/taux-pannes` : taux mensuel par moto, sur 25 jours de travail.
- `docs/ETAPE_5.md` : explication du calcul et vérification manuelle du cas qui chevauche octobre et novembre.
- Les jours de début et de fin sont inclus dans la période de panne. Une panne traversant deux mois est ventilée entre ces mois.
