# Règles de gestion — Livraison moto

1. Une tournée est effectuée par un seul livreur et une seule moto.
2. Une tournée possède une date/heure de début et une date/heure de fin ; la fin ne peut pas précéder le début.
3. Un livreur peut utiliser une moto différente d'un jour à l'autre.
4. La moto et le livreur restent les mêmes pendant toute une tournée : aucun changement en cours de tournée.
5. Une tournée part d'un dépôt et dessert une zone.
6. La distance aller est définie à l'avance pour chaque couple (dépôt, zone).
7. Une moto peut avoir plusieurs périodes de panne. Une panne possède une date de début et une date de fin ; une date de fin NULL signifie que la panne est toujours en cours.
8. Les taux de salaire (8 % et 25 %) sont historisés : une nouvelle valeur est ajoutée avec sa date de début de validité.
9. Le versement minimum est défini par moto et historisé avec une date de début de validité.
10. La recette et le coût de carburant d'une tournée ne peuvent pas être négatifs.

## Limite à connaître

Le schéma actuel enregistre la moto et le livreur directement dans chaque tournée. Il permet donc de conserver la moto utilisée pendant une tournée. En revanche, il ne contient pas encore de table d'affectation journalière et ne vérifie pas automatiquement qu'un livreur ne change pas de moto entre deux tournées du même jour. Cette règle devra être contrôlée dans la logique applicative si elle est exigée strictement.
