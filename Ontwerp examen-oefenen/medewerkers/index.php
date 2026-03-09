<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$pdo = getDb();
$stmt = $pdo->query('SELECT * FROM gebruikers WHERE rol IN ("directie", "medewerker") ORDER BY rol, email');
$medewerkers = $stmt->fetchAll();
$pageTitle = 'Medewerkers - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Medewerkers</h1>
    <p><a href="toevoegen.php" class="btn btn-primary">Medewerker toevoegen</a></p>
    <table>
        <thead><tr><th>E-mail</th><th>Rol</th><th>Actief</th><th>Laatste login</th><th>Acties</th></tr></thead>
        <tbody>
            <?php foreach ($medewerkers as $m): ?>
            <tr>
                <td><?= htmlspecialchars($m['email']) ?></td>
                <td><?= htmlspecialchars($m['rol']) ?></td>
                <td><?= $m['actief'] ? 'Ja' : 'Nee' ?></td>
                <td><?= $m['laatste_login'] ? date('d-m-Y H:i', strtotime($m['laatste_login'])) : '-' ?></td>
                <td>
                    <a href="bewerken.php?id=<?= (int)$m['id'] ?>" class="btn btn-small">Bewerken</a>
                    <?php if ($m['id'] != $_SESSION['gebruiker_id']): ?>
                    <a href="blokkeren.php?id=<?= (int)$m['id'] ?>&actief=<?= $m['actief'] ? '0' : '1' ?>" class="btn btn-small" onclick="return confirm('Zeker?');"><?= $m['actief'] ? 'Blokkeren' : 'Activeren' ?></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
