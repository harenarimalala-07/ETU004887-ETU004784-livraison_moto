<?php ob_start(); ?>
<h1>Coopérative de livraison à moto</h1>
<div class="menu">
  <a href="/tournees/nouveau">+ Saisir une tournée<small>Dates, recette, carburant</small></a>
  <a href="/tournees">Tournées<small>Liste de toutes les tournées</small></a>
  <a href="/jours">Motos et livreurs par jour<small>Km, recette, carburant</small></a>
  <a href="/benefices">Bénéfices<small>Par moto, par jour, tournées les plus rentables</small></a>
  <a href="/pannes">Pannes<small>Enregistrer et consulter</small></a>
  <a href="/disponibles">Motos disponibles<small>À une date donnée</small></a>
  <a href="/taux-pannes">Taux de pannes<small>Par mois et par moto</small></a>
  <a href="/salaires">Salaires journaliers<small>Par livreur</small></a>
  <a href="/parametres">Paramètres de salaire<small>Taux 8 % / 25 % et versement minimum</small></a>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
