<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$product_id = (int)($_GET['product_id'] ?? 0);
if (!$product_id) { $_SESSION['flash_error'] = 'Product niet gevonden.'; redirect('/producten/'); }

$pdo = getDb();
$stmt = $pdo->prepare('SELECT productnaam, productnummer FROM producten WHERE id = ?');
$stmt->execute([$product_id]);
$product = $stmt->fetch();
if (!$product) { $_SESSION['flash_error'] = 'Product niet gevonden.'; redirect('/producten/'); }

$stmt = $pdo->prepare('SELECT lp.*, l.bedrijfsnaam, l.type FROM leverancier_product lp JOIN leveranciers l ON lp.leverancier_id = l.id WHERE lp.product_id = ? ORDER BY l.bedrijfsnaam');
$stmt->execute([$product_id]);
$koppelingen = $stmt->fetchAll();

$pageTitle = 'Leveranciers koppelen - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Leveranciers voor: <?= htmlspecialchars($product['productnaam']) ?> (<?= htmlspecialchars($product['productnummer']) ?>)</h1>
    <p><a href="<?= BASE_PATH ?>/producten/" class="btn btn-outline">← Terug naar producten</a></p>
    <table>
        <thead>
            <tr><th>Leverancier</th><th>Type</th><th>Inkoopprijs</th><th>Levertijd (dagen)</th><th>Halal certificering</th></tr>
        </thead>
        <tbody>
            <?php foreach ($koppelingen as $k): ?>
            <tr>
                <td><?= htmlspecialchars($k['bedrijfsnaam']) ?></td>
                <td><?= htmlspecialchars(LEVERANCIER_TYPEN[$k['type']] ?? $k['type']) ?></td>
                <td><?= $k['inkoopprijs'] !== null ? '€ ' . number_format($k['inkoopprijs'], 2, ',', '.') : '-' ?></td>
                <td><?= $k['levertijd_dagen'] !== null ? $k['levertijd_dagen'] : '-' ?></td>
                <td><?= htmlspecialchars($k['halal_certificering_opt'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <?php if (empty($koppelingen)): ?><p>Nog geen leveranciers gekoppeld.</p><?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
