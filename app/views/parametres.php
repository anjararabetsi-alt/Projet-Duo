<h1>Paramètres du salaire</h1>
<?php include __DIR__ . '/_messages.php'; ?>

<div class="card">
 <h2>Pourcentages du salaire</h2>
 <p>Chaque modification est ajoutée avec une date d'effet : les salaires des jours précédents ne changent pas.</p>
 <form class="f" method="post" action="/parametres/pourcentages">
  <label>Date d'effet</label><input type="date" name="date_effet" value="<?= date('Y-m-d') ?>" required>
  <label>% si versement ≥ minimum</label><input type="number" step="0.01" min="0" max="100" name="pct_haut" value="25" required>
  <label>% si versement &lt; minimum</label><input type="number" step="0.01" min="0" max="100" name="pct_bas" value="8" required>
  <br><button>Ajouter</button>
 </form>
 <h3>Historique</h3>
 <table><tr><th>Date d'effet</th><th>% haut</th><th>% bas</th></tr>
 <?php foreach ($configs as $c): ?><tr><td><?= $c['date_effet'] ?></td><td><?= $c['pct_haut'] ?></td><td><?= $c['pct_bas'] ?></td></tr><?php endforeach; ?></table>
</div>

<div class="card">
 <h2>Versement minimum par moto</h2>
 <table><tr><th>Moto</th><th>Versement minimum (Ar)</th></tr>
 <?php foreach ($motos as $m): ?><tr><td><?= htmlspecialchars($m['immatriculation']) ?></td><td><?= $m['versement_minimum'] ?></td></tr><?php endforeach; ?></table>
 <form class="f" method="post" action="/parametres/versement-minimum">
  <label>Moto</label>
  <select name="moto_id"><?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option><?php endforeach; ?></select>
  <label>Nouveau versement minimum (Ar)</label><input type="number" step="0.01" min="0" name="montant" required>
  <br><button>Modifier</button>
 </form>
</div>
