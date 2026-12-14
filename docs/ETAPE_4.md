# Étape 4 — Requêtes : bénéfices et rentabilité

Le livrable de cette étape est le fichier `requetes.sql`, placé à la racine du projet. Il contient les quatre requêtes numérotées conformément au sujet.

| N° | Requête | Résultat |
|---|---|---|
| 1 | Liste par jour des motos et du livreur correspondant | Jour, moto, livreur, kilomètres effectués, recette et carburant |
| 2 | Bénéfice total par moto | Somme de `recette - carburant` pour chaque moto |
| 3 | Bénéfice total par jour | Recette totale, carburant total et bénéfice journalier |
| 4 | Tournées les plus rentables par jour | Classement des tournées de chaque jour selon `recette - carburant` |

## Précision sur les kilomètres

Dans la table `distances`, la distance enregistrée entre un dépôt et une zone représente l'aller simple. La requête 1 calcule donc les kilomètres effectués pour une tournée avec `2 * distance_km` (aller-retour).

## Exécution avec SQLite

Depuis la racine du projet, après avoir initialisé la base :

```bash
php database/init.php
sqlite3 database/app.sqlite
```

Dans l'invite `sqlite>` :

```sql
.read requetes.sql
```

Les quatre résultats s'affichent successivement. Pour quitter SQLite :

```sql
.quit
```

Les requêtes sont également reprises dans `app/Models/RapportModel.php` pour alimenter les pages de l'application.
