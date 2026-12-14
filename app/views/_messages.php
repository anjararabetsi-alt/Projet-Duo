<?php if (!empty($ok)): ?><div class="ok">Enregistré avec succès.</div><?php endif; ?>
<?php if (!empty($errors)): ?><div class="err"><?php foreach ($errors as $e): ?><div><?= htmlspecialchars($e) ?></div><?php endforeach; ?></div><?php endif; ?>
