<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);

$pdo = getDb();
$achievements = $pdo->query('SELECT * FROM baraka_achievements ORDER BY type, naam')->fetchAll();

$pageTitle = 'Baraka Rewards beheer';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Baraka Rewards beheer</h1>
    <p><a href="toevoegen.php" class="btn btn-primary">Achievement toevoegen</a></p>
    <table>
        <thead>
            <tr><th>Naam</th><th>Type</th><th>Mijlpaal</th><th>Beloning</th><th>Actief</th><th>Acties</th></tr>
        </thead>
        <tbody>
            <?php foreach ($achievements as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['naam']) ?></td>
                <td><?= htmlspecialchars($a['type']) ?></td>
                <td><?= htmlspecialchars($a['mijlpaal_type'] ?? '-') ?><?= $a['mijlpaal_waarde'] ? ' ' . $a['mijlpaal_waarde'] : '' ?></td>
                <td><?= $a['beloning_waarde'] ? '€' . number_format($a['beloning_waarde'], 2) : htmlspecialchars($a['beloning_omschrijving'] ?? '-') ?></td>
                <td><?= $a['actief'] ? 'Ja' : 'Nee' ?></td>
                <td><a href="bewerken.php?id=<?= (int)$a['id'] ?>" class="btn btn-small">Bewerken</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
