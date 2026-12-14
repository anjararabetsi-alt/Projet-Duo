<h1><?= htmlspecialchars($title) ?></h1>
<?= $filter ?>
<table>
 <tr><?php foreach ($cols as $label): ?><th><?= htmlspecialchars($label) ?></th><?php endforeach; ?></tr>
 <?php if (!$rows): ?><tr><td colspan="<?= count($cols) ?>">Aucune donnée.</td></tr><?php endif; ?>
 <?php foreach ($rows as $r): ?>
 <tr><?php foreach ($cols as $k => $_): ?><td><?= htmlspecialchars((string)($r[$k] ?? '')) ?></td><?php endforeach; ?></tr>
 <?php endforeach; ?>
</table>
