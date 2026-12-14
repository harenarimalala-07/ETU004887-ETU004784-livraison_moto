<?php ob_start(); ?>
<h1>Motos et livreurs par jour</h1>
<p>Kilomètres = aller + retour (2 × distance dépôt → zone).</p>
<?= table_html([
    'jour' => 'Jour', 'immatriculation' => 'Moto', 'livreur' => 'Livreur',
    'km' => 'Kilomètres effectués', 'recette' => 'Recette (Ar)', 'carburant' => 'Carburant (Ar)',
], $lignes) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
