<?php ob_start(); ?>
<h1>Paramètres de salaire</h1>
<p>Une modification ajoute une nouvelle ligne valable à partir d'une date : les anciennes valeurs sont conservées, donc les salaires déjà calculés ne changent pas.</p>
<?php if (!empty($ok)): ?><p class="ok">Paramètre enregistré.</p><?php endif; ?>
<?php if (!empty($error)): ?><p class="err"><?= h($error) ?></p><?php endif; ?>
<div class="cols">
  <div>
    <h2>Pourcentages</h2>
    <form method="post" action="/parametres/taux">
      <label>Taux bas (%) – versement &lt; minimum</label>
      <input type="number" name="taux_bas" min="0" max="100" step="any" value="8" required>
      <label>Taux haut (%) – versement ≥ minimum</label>
      <input type="number" name="taux_haut" min="0" max="100" step="any" value="25" required>
      <label>Valable à partir du</label>
      <input type="date" name="date_debut_validite" value="<?= date('Y-m-d') ?>" required>
      <p><button>Ajouter</button></p>
    </form>
    <?= table_html(['date_debut_validite' => 'Depuis le', 'taux_bas' => 'Taux bas (%)', 'taux_haut' => 'Taux haut (%)'], $taux) ?>
  </div>
  <div>
    <h2>Versement minimum par moto</h2>
    <form method="post" action="/parametres/minimum">
      <label>Moto</label>
      <select name="moto_id" required>
        <?php foreach ($motos as $m): ?><option value="<?= $m['id_moto'] ?>"><?= h($m['immatriculation']) ?></option><?php endforeach; ?>
      </select>
      <label>Montant minimum (Ar)</label>
      <input type="number" name="montant" min="0" step="any" required>
      <label>Valable à partir du</label>
      <input type="date" name="date_debut_validite" value="<?= date('Y-m-d') ?>" required>
      <p><button>Ajouter</button></p>
    </form>
    <?= table_html(['immatriculation' => 'Moto', 'montant' => 'Minimum (Ar)', 'date_debut_validite' => 'Depuis le'], $minimums) ?>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__ . '/layout.php'; ?>
