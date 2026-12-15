<!-- Page qui affiche si une tournee a ete enregistre ou non,affiche la nouvelle liste des tournees -->
<?php ob_start(); ?>

<h1>Tournées</h1>
<?php if (!empty($ok)): ?><p class="ok">Tournée enregistrée.</p><?php endif; ?>
<p><a href="/tournees/nouveau">+ Saisir une tournée</a></p>
<!-- generation de la table html -->
<?= table_html([
    'id_tournee' => 'N°', 'immatriculation' => 'Moto', 'livreur' => 'Livreur',
    'depot' => 'Dépôt', 'zone' => 'Zone', 'distance_km' => 'Distance (km)',
    'date_debut' => 'Début', 'date_fin' => 'Fin', 'recette' => 'Recette', 'carburant' => 'Carburant',
], $lignes) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>

