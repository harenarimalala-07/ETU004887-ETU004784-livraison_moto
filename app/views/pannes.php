<?php ob_start(); ?>
<h1>Pannes</h1>
<?php if (!empty($ok)): ?><p class="ok">Panne enregistrée.</p><?php endif; ?>
<?php if (!empty($error)): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
<h2>Signaler une panne</h2>
<form method="post" action="/pannes">
  <label>Moto</label>
  <select name="moto_id" required>
    <?php foreach ($motos as $m): ?><option value="<?= $m['id_moto'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach; ?>
  </select>
  <label>Début de la panne</label>
  <input type="date" name="date_debut" required>
  <label>Fin de la panne (vide = toujours en panne)</label>
  <input type="date" name="date_fin">
  <p><button>Enregistrer</button></p>
</form>
<h2>Historique</h2>
<?= table_html(['id_panne' => 'N°', 'immatriculation' => 'Moto', 'date_debut' => 'Début', 'date_fin' => 'Fin'], $lignes) ?>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
