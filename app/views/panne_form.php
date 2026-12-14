<h1>Saisir une panne</h1>
<?php include __DIR__ . '/_messages.php'; ?>
<form class="f" method="post" action="/pannes">
 <label>Moto</label>
 <select name="moto_id" required>
  <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>"><?= htmlspecialchars($m['immatriculation']) ?></option><?php endforeach; ?>
 </select>
 <label>Début de la panne</label><input type="date" name="date_debut" required>
 <label>Fin de la panne</label><input type="date" name="date_fin" required>
 <br><button>Enregistrer</button>
</form>
