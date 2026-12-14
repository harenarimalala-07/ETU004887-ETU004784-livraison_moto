<?php ob_start(); ?>
<h1>Bénéfices</h1>
<p>Bénéfice = recette − carburant.</p>
<div class="cols">
  <div>
    <h2>Total par moto</h2>
    <?= table_html(['immatriculation' => 'Moto', 'benefice' => 'Bénéfice (Ar)'], $parMoto) ?>
  </div>
  <div>
    <h2>Total par jour</h2>
    <?= table_html(['jour' => 'Jour', 'recette' => 'Recette', 'carburant' => 'Carburant', 'benefice' => 'Bénéfice (Ar)'], $parJour) ?>
  </div>
</div>
<h2>Tournées les plus rentables par jour</h2>
<p>Le rang 1 (en vert) est la tournée la plus rentable du jour.</p>
<?= table_html([
    'jour' => 'Jour', 'rang' => 'Rang', 'id_tournee' => 'Tournée n°', 'immatriculation' => 'Moto',
    'depot' => 'Dépôt', 'zone' => 'Zone', 'benefice' => 'Bénéfice (Ar)',
], $rentables, fn($r) => (int) $r['rang'] === 1) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
