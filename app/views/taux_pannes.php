<?php ob_start(); ?>
<h1>Taux de pannes par mois</h1>
<p>Taux = jours de panne ÷ 25 jours de travail par mois (plafonné à 100 %).</p>
<?= table_html([
    'mois' => 'Mois', 'immatriculation' => 'Moto',
    'jours_panne' => 'Jours de panne', 'taux_panne' => 'Taux de panne (%)',
], $lignes) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
