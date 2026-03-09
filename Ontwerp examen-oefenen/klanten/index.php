<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);
$pdo = getDb();
$stmt = $pdo->query('SELECT k.*, g.email, g.actief FROM klanten k JOIN gebruikers g ON k.user_id = g.id ORDER BY k.achternaam');
$klanten = $stmt->fetchAll();
$pageTitle = 'Klanten - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Klanten</h1>
    <table>
        <thead>
            <tr><th>Naam</th><th>E-mail</th><th>Telefoon</th><th>Punten</th><th>Actief</th><th>Acties</th></tr>
        </thead>
        <tbody>
            <?php foreach ($klanten as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['voornaam'] . ' ' . $k['achternaam']) ?></td>
                <td><?= htmlspecialchars($k['email']) ?></td>
                <td><?= htmlspecialchars($k['telefoon'] ?? '-') ?></td>
                <td><?= (int)$k['baraka_punten'] ?></td>
                <td><?= $k['actief'] ? 'Ja' : 'Nee' ?></td>
                <td>
                    <a href="detail.php?id=<?= (int)$k['id'] ?>" class="btn btn-small">Bekijken</a>
                    <?php if (isDirectie()): ?>
                    <a href="goedkeuren.php?id=<?= (int)$k['id'] ?>&actief=<?= $k['actief'] ? '0' : '1' ?>" class="btn btn-small"><?= $k['actief'] ? 'Blokkeren' : 'Goedkeuren' ?></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
