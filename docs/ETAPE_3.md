# Étape 3 — Formulaire de saisie des tournées

## Champs du formulaire

La page `/tournees/nouveau` permet de saisir :
- la moto et le livreur ;
- le dépôt de départ et la zone de livraison ;
- la date et l'heure de début (`date_debut`) ;
- la date et l'heure de fin (`date_fin`) ;
- la recette encaissée (frais de livraison) ;
- le montant du carburant.

Les dates sont saisies avec `datetime-local`, donc la date et l'heure sont demandées ensemble.

## Contrôles réalisés

1. Les sélections (moto, livreur, dépôt et zone) sont obligatoires.
2. Les deux dates/heures doivent être valides.
3. La fin doit être strictement postérieure au début.
4. La recette et le carburant doivent être numériques et positifs ou nuls.
5. Le système recherche une autre tournée du même livreur dont la période chevauche la nouvelle tournée avec une moto différente. Si elle existe, l'enregistrement est refusé.
6. La base SQLite possède également une contrainte `CHECK (date_fin > date_debut)`.

Une tournée est enregistrée avec une seule moto. Le contrôle des chevauchements empêche donc qu'un même livreur soit affecté à deux motos différentes pendant des périodes qui se recouvrent. Deux tournées qui se suivent sans chevauchement sont acceptées.

## Fichiers modifiés

- `app/views/tournee_form.php` : formulaire de saisie avec dates et heures.
- `app/Controllers/TourneeController.php` : validation des données envoyées.
- `app/Models/TourneeModel.php` : recherche des tournées qui chevauchent la période avec une autre moto.
- `database/schema.sql` et `create_tables.sql` : contrainte de fin strictement postérieure au début.

## Lancer et tester

Depuis la racine du projet :

```bash
php database/init.php
php -S localhost:8000 -t public
```

Ouvrir `http://localhost:8000`, se connecter, puis aller dans **Tournées → Saisir une tournée**.

Pour tester le contrôle de changement de moto, choisir un livreur ayant déjà une tournée, saisir une nouvelle période qui chevauche cette tournée et sélectionner une autre moto. Le formulaire doit afficher un message d'erreur et ne pas enregistrer la tournée.

Attention : `php database/init.php` recrée la base de démonstration et efface les modifications faites directement dans `database/app.sqlite`.
