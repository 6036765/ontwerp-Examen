<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);

$id = (int)($_GET['id'] ?? 0);
$klantId = getGebruiker()['klant_id'];
if (!$id) redirect('/mijn-bestellingen.php');
$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM bestellingen WHERE id = ? AND klant_id = ?');
$stmt->execute([$id, $klantId]);
$bestelling = $stmt->fetch();
if (!$bestelling) redirect('/mijn-bestellingen.php');

$stmt = $pdo->prepare('SELECT br.*, p.productnaam, p.productnummer FROM bestelregels br JOIN producten p ON br.product_id = p.id WHERE br.bestelling_id = ?');
$stmt->execute([$id]);
$regels = $stmt->fetchAll();

$pageTitle = 'Bestelling ' . $bestelling['bestelnummer'];
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>Bestelling <?= htmlspecialchars($bestelling['bestelnummer']) ?></h1>
    <p><a href="<?= BASE_PATH ?>/mijn-bestellingen.php" class="btn btn-outline">Terug</a></p>
    <p><strong>Status:</strong> <?= ucfirst(str_replace('_', ' ', $bestelling['status'])) ?></p>
    <p><strong>Besteldatum:</strong> <?= date('d-m-Y H:i', strtotime($bestelling['besteldatum'])) ?></p>
    <p><strong>Bezorgdatum:</strong> <?= $bestelling['bezorgdatum'] ? date('d-m-Y', strtotime($bestelling['bezorgdatum'])) : '-' ?></p>
    <table>
        <thead><tr><th>Product</th><th>Aantal</th><th>Prijs</th><th>Totaal</th></tr></thead>
        <tbody>
            <?php foreach ($regels as $r): ?>
            <tr>
                <td><?= htmlspecialchars($r['productnaam']) ?></td>
                <td><?= (int)$r['aantal'] ?></td>
                <td>€ <?= number_format($r['eenheidsprijs'], 2, ',', '.') ?></td>
                <td>€ <?= number_format($r['totaalregel'], 2, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row"><td colspan="3">Totaal</td><td>€ <?= number_format($bestelling['totaalprijs'], 2, ',', '.') ?></td></tr>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
