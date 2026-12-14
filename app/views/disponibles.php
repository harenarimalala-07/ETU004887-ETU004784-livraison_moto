<?php ob_start(); ?>
<h1>Motos disponibles</h1>
<form method="get" action="/disponibles">
  <label for="date">Date</label>
  <input type="date" id="date" name="date" value="<?= h($date) ?>" required>
  <button>Afficher</button>
</form>
<h2>Motos disponibles le <?= h($date) ?></h2>
<?= table_html(['id_moto' => 'N°', 'immatriculation' => 'Moto'], $motos) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
