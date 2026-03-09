<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$id = (int)($_GET['id'] ?? 0);
if (!$id) {
    $_SESSION['flash_error'] = 'Bestelling niet gevonden.';
    redirect('/bestellingen/');
}

$pdo = getDb();
$stmt = $pdo->prepare('SELECT b.*, k.voornaam, k.achternaam, k.telefoon FROM bestellingen b JOIN klanten k ON b.klant_id = k.id WHERE b.id = ?');
$stmt->execute([$id]);
$bestelling = $stmt->fetch();
if (!$bestelling) {
    $_SESSION['flash_error'] = 'Bestelling niet gevonden.';
    redirect('/bestellingen/');
}

$stmt = $pdo->prepare('SELECT br.*, p.productnaam, p.productnummer FROM bestelregels br JOIN producten p ON br.product_id = p.id WHERE br.bestelling_id = ?');
$stmt->execute([$id]);
$regels = $stmt->fetchAll();

$pageTitle = 'Bestelling ' . $bestelling['bestelnummer'];
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Bestelling <?= htmlspecialchars($bestelling['bestelnummer']) ?></h1>
    <p><a href="<?= BASE_PATH ?>/bestellingen/" class="btn btn-outline">Terug</a></p>
    <div class="card" style="max-width: 500px;">
        <p><strong>Status:</strong> <?= ucfirst(str_replace('_', ' ', $bestelling['status'])) ?></p>
        <p><strong>Besteldatum:</strong> <?= date('d-m-Y H:i', strtotime($bestelling['besteldatum'])) ?></p>
        <p><strong>Bezorgdatum:</strong> <?= $bestelling['bezorgdatum'] ? date('d-m-Y', strtotime($bestelling['bezorgdatum'])) : '-' ?></p>
        <p><strong>Klant:</strong> <?= htmlspecialchars($bestelling['voornaam'] . ' ' . $bestelling['achternaam']) ?></p>
        <p><strong>Telefoon:</strong> <?= htmlspecialchars($bestelling['telefoon'] ?? '-') ?></p>
    </div>
    <h2>Bestelde producten</h2>
    <table>
        <thead>
            <tr><th>Product</th><th>Aantal</th><th>Prijs</th><th>Totaal</th></tr>
        </thead>
        <tbody>
            <?php foreach ($regels as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['productnaam']) ?> (<?= htmlspecialchars($r['productnummer']) ?>)</td>
                <td><?= (int)$r['aantal'] ?></td>
                <td>€ <?= number_format($r['eenheidsprijs'], 2, ',', '.') ?></td>
                <td>€ <?= number_format($r['totaalregel'], 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row">
                <td colspan="3">Totaal</td>
                <td>€ <?= number_format($bestelling['totaalprijs'], 2, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
