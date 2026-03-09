<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$pdo = getDb();
$stmt = $pdo->query('SELECT * FROM leveranciers ORDER BY bedrijfsnaam');
$leveranciers = $stmt->fetchAll();

$pageTitle = 'Leveranciers - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="toolbar">
        <h1>Leveranciers</h1>
        <?php if (isDirectie()): ?><a href="toevoegen.php" class="btn btn-primary">Leverancier toevoegen</a><?php endif; ?>
    </div>
    <table>
        <thead>
            <tr>
                <th>Bedrijfsnaam</th>
                <th>Type</th>
                <th>Contactpersoon</th>
                <th>E-mail</th>
                <th>Telefoon</th>
                <th>Locatie</th>
                <?php if (isDirectie()): ?><th>Acties</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($leveranciers as $l): ?>
            <tr>
                <td><?= htmlspecialchars($l['bedrijfsnaam']) ?></td>
                <td><?= htmlspecialchars(LEVERANCIER_TYPEN[$l['type']] ?? $l['type']) ?></td>
                <td><?= htmlspecialchars($l['contactpersoon'] ?? '-') ?></td>
                <td><a href="mailto:<?= htmlspecialchars($l['email']) ?>"><?= htmlspecialchars($l['email']) ?></a></td>
                <td><?= htmlspecialchars($l['telefoon'] ?? '-') ?></td>
                <td><?= htmlspecialchars($l['locatie'] ?? '-') ?></td>
                <?php if (isDirectie()): ?>
                <td class="actions">
                    <a href="bewerken.php?id=<?= (int)$l['id'] ?>" class="btn btn-small btn-outline">Bewerken</a>
                    <a href="verwijderen.php?id=<?= (int)$l['id'] ?>" class="btn btn-small btn-danger" onclick="return confirm('Leverancier verwijderen?');">Verwijderen</a>
                </td>
                <?php endif; ?>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
