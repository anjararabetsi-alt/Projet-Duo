<h1>Saisir une tournée</h1>
<?php include __DIR__ . '/_messages.php'; ?>
<form class="f" method="post" action="/tournees">
 <label>Moto</label>
 <select name="moto_id" required>
  <?php foreach ($motos as $m): ?><option value="<?= $m['id'] ?>" <?= ($old['moto_id'] ?? '') == $m['id'] ? 'selected' : '' ?>><?= htmlspecialchars($m['immatriculation']) ?></option><?php endforeach; ?>
 </select>
 <label>Livreur</label>
 <select name="livreur_id" required>
  <?php foreach ($livreurs as $l): ?><option value="<?= $l['id'] ?>" <?= ($old['livreur_id'] ?? '') == $l['id'] ? 'selected' : '' ?>><?= htmlspecialchars($l['nom']) ?></option><?php endforeach; ?>
 </select>
 <label>Trajet (dépôt → zone)</label>
 <select name="trajet_id" required>
  <?php foreach ($trajets as $t): ?><option value="<?= $t['id'] ?>" <?= ($old['trajet_id'] ?? '') == $t['id'] ? 'selected' : '' ?>><?= htmlspecialchars("{$t['depot']} → {$t['zone']} ({$t['distance_km']} km)") ?></option><?php endforeach; ?>
 </select>
 <label>Date et heure de début</label>
 <input type="datetime-local" name="date_debut" value="<?= htmlspecialchars($old['date_debut'] ?? '') ?>" required>
 <label>Date et heure de fin</label>
 <input type="datetime-local" name="date_fin" value="<?= htmlspecialchars($old['date_fin'] ?? '') ?>" required>
 <label>Recette (frais de livraison encaissés, Ar)</label>
 <input type="number" step="0.01" min="0" name="recette" value="<?= htmlspecialchars($old['recette'] ?? '') ?>" required>
 <label>Montant du carburant (Ar)</label>
 <input type="number" step="0.01" min="0" name="carburant" value="<?= htmlspecialchars($old['carburant'] ?? '') ?>" required>
 <br><button>Enregistrer</button>
</form>
