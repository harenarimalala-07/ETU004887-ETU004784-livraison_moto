<?php ob_start(); ?>
<h1>Salaire journalier des livreurs</h1>
<p>Versement = total des recettes de la moto pour la journée. Le taux haut s'applique si le versement ≥ minimum de la moto, sinon le taux bas.
Les taux et minimums utilisés sont ceux en vigueur le jour concerné.</p>
<?= table_html([
    'jour' => 'Jour', 'livreur' => 'Livreur', 'immatriculation' => 'Moto',
    'versement' => 'Versement (Ar)', 'minimum' => 'Minimum (Ar)', 'taux' => 'Taux (%)', 'salaire' => 'Salaire (Ar)',
], $lignes) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
