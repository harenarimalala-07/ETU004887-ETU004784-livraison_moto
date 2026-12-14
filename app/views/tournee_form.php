<?php ob_start();
$o = fn(string $k, $d = '') => $old[$k] ?? $d;
$sel = fn($a, $b) => (string) $a === (string) $b ? ' selected' : '';
?>
<h1>Saisir une tournée</h1>
<p>Un aller (dépôt → zone de livraison) puis le retour au dépôt. La distance est connue à l'avance selon le couple dépôt / zone.</p>
<?php if (!empty($error)): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
<form method="post" action="/tournees">
  <label>Moto</label>
  <select name="moto_id" required>
    <?php foreach ($motos as $m): ?><option value="<?= $m['id_moto'] ?>"<?= $sel($m['id_moto'], $o('moto')) ?>><?= h($m['immatriculation']) ?></option><?php endforeach; ?>
  </select>
  <label>Livreur</label>
  <select name="livreur_id" required>
    <?php foreach ($livreurs as $l): ?><option value="<?= $l['id_livreur'] ?>"<?= $sel($l['id_livreur'], $o('livreur')) ?>><?= h($l['nom']) ?></option><?php endforeach; ?>
  </select>
  <label>Dépôt de départ</label>
  <select name="depot_id" required>
    <?php foreach ($depots as $d): ?><option value="<?= $d['id_depot'] ?>"<?= $sel($d['id_depot'], $o('depot')) ?>><?= h($d['nom']) ?></option><?php endforeach; ?>
  </select>
  <label>Zone de livraison</label>
  <select name="zone_id" required>
    <?php foreach ($zones as $z): ?><option value="<?= $z['id_zone'] ?>"<?= $sel($z['id_zone'], $o('zone')) ?>><?= h($z['nom']) ?></option><?php endforeach; ?>
  </select>
  <label>Début de la tournée</label>
  <input type="datetime-local" name="date_debut" value="<?= h(str_replace(' ', 'T', $o('debut'))) ?>" required>
  <label>Fin de la tournée</label>
  <input type="datetime-local" name="date_fin" value="<?= h(str_replace(' ', 'T', $o('fin'))) ?>" required>
  <label>Recette (frais de livraison encaissés, Ar)</label>
  <input type="number" name="recette" min="0" step="any" value="<?= h($o('recette', 0)) ?>" required>
  <label>Carburant (Ar)</label>
  <input type="number" name="carburant" min="0" step="any" value="<?= h($o('carburant', 0)) ?>" required>
  <p><button>Enregistrer</button></p>
</form>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
