# Étape 1 — Conception et création de la base

| Tâche | Statut | Livrable / remarque |
|---|---|---|
| Règles de gestion listées | Terminé | `regles_gestion.md` |
| MCD dessiné | Terminé | `MCD_livraison.pdf` et `MCD_livraison.png` |
| MLD rédigé | Terminé | `MLD.md` |
| Tables motos, livreurs, dépôts, zones | Terminé | `create_tables.sql` |
| Distance par couple dépôt-zone | Terminé | Table `distances` |
| Table des tournées | Terminé | Table `tournees` |
| Table des pannes | Terminé | Table `pannes` |
| Paramètres de salaire historisés | Terminé | Tables `parametre_salaires` et `versements_minimum` |

**Attention :** le script correspond au schéma SQLite déjà utilisé par l'application. La règle d'affectation journalière du livreur à une moto est décrite, mais n'est pas encore contrôlée automatiquement par le schéma ou le code actuel.
