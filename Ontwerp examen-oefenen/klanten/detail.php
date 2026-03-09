<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$id = (int)($_GET['id'] ?? 0);
if (!$id) { $_SESSION['flash_error'] = 'Klant niet gevonden.'; redirect('/klanten/'); }

$pdo = getDb();
$stmt = $pdo->prepare('SELECT k.*, g.email, g.actief FROM klanten k JOIN gebruikers g ON k.user_id = g.id WHERE k.id = ?');
$stmt->execute([$id]);
$klant = $stmt->fetch();
if (!$klant) { $_SESSION['flash_error'] = 'Klant niet gevonden.'; redirect('/klanten/'); }

$adressen = $pdo->prepare('SELECT * FROM bezorgadressen WHERE klant_id = ?');
$adressen->execute([$id]);
$adressen = $adressen->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM bestellingen WHERE klant_id = ? ORDER BY besteldatum DESC LIMIT 10');
$stmt->execute([$id]);
$bestellingen = $stmt->fetchAll();

$pageTitle = 'Klant - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1><?= htmlspecialchars($klant['voornaam'] . ' ' . $klant['achternaam']) ?></h1>
    <p><a href="<?= BASE_PATH ?>/klanten/" class="btn btn-outline">Terug</a></p>
    <div class="card">
        <p><strong>E-mail:</strong> <?= htmlspecialchars($klant['email']) ?></p>
        <p><strong>Telefoon:</strong> <?= htmlspecialchars($klant['telefoon'] ?? '-') ?></p>
        <p><strong>Dieetwensen:</strong> <?= htmlspecialchars($klant['dieetwensen'] ?? '-') ?></p>
        <p><strong>Allergenen:</strong> <?= htmlspecialchars($klant['allergenen'] ?? '-') ?></p>
        <p><strong>Religie:</strong> <?= htmlspecialchars($klant['religie'] ?? '-') ?></p>
        <p><strong>Baraka punten:</strong> <?= (int)$klant['baraka_punten'] ?></p>
        <p><strong>Account actief:</strong> <?= $klant['actief'] ? 'Ja' : 'Nee' ?></p>
    </div>
    <h2>Bezorgadressen</h2>
    <ul>
        <?php foreach ($adressen as $a): ?>
        <li><?= htmlspecialchars($a['straat'] . ' ' . $a['huisnummer'] . ', ' . $a['postcode'] . ' ' . $a['plaats']) ?></li>
        <?php endforeach; ?>
    </ul>
    <h2>Laatste bestellingen</h2>
    <table>
        <thead><tr><th>Bestelnummer</th><th>Datum</th><th>Totaal</th><th>Status</th></tr></thead>
        <tbody>
            <?php foreach ($bestellingen as $b): ?>
            <tr>
                <td><a href="<?= BASE_PATH ?>/bestellingen/detail.php?id=<?= (int)$b['id'] ?>"><?= htmlspecialchars($b['bestelnummer']) ?></a></td>
                <td><?= date('d-m-Y', strtotime($b['besteldatum'])) ?></td>
                <td>€ <?= number_format($b['totaalprijs'], 2, ',', '.') ?></td>
                <td><?= $b['status'] ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
