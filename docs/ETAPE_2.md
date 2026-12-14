# Étape 2 — Jeu de données de test

Le script `insert_data.sql` charge un jeu de données cohérent dans la base créée avec `create_tables.sql`.

## Contenu vérifié

- 4 motos et 4 livreurs.
- 2 dépôts : Analakely et Anosy.
- 4 zones : Analakely, Ivandry, Ambohijatovo et Andohalo.
- 8 distances (chaque dépôt est relié aux 4 zones).
- 23 tournées réparties sur octobre et novembre 2026.
- Plusieurs tournées sont enregistrées pour une même journée.
- Le livreur 1 utilise la moto 1 le 5 octobre et la moto 3 le 6 octobre.
- Une panne de la moto 4 du 30 octobre au 3 novembre chevauche deux mois.
- Une deuxième panne est enregistrée pour la moto 2 du 15 au 17 novembre.
- Les taux de salaire et les versements minimums par moto sont historisés.

## Exécution

Depuis la racine du projet :

```bash
php database/init.php
```

Cette commande recrée `database/app.sqlite`, crée les tables puis exécute `insert_data.sql`. Elle efface donc les données précédentes de cette base.

Pour charger uniquement les données dans une base déjà créée, exécuter :

```bash
sqlite3 database/app.sqlite < insert_data.sql
```

Le script commence par vider les tables afin de recharger exactement le même jeu de données. Il faut donc l'utiliser comme script de réinitialisation des données de démonstration.
