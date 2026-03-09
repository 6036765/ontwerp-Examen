<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);
$klantId = getGebruiker()['klant_id'];
$pdo = getDb();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actie = $_POST['actie'] ?? '';
    $product_id = (int)($_POST['product_id'] ?? 0);
    if ($actie === 'update' && $product_id) {
        $aantal = max(0, (int)($_POST['aantal'] ?? 0));
        if ($aantal === 0) {
            $pdo->prepare('DELETE FROM winkelmand WHERE klant_id = ? AND product_id = ?')->execute([$klantId, $product_id]);
        } else {
            $pdo->prepare('UPDATE winkelmand SET aantal = ? WHERE klant_id = ? AND product_id = ?')->execute([$aantal, $klantId, $product_id]);
        }
        $_SESSION['flash_success'] = 'Winkelmand bijgewerkt.';
    } elseif ($actie === 'remove' && $product_id) {
        $pdo->prepare('DELETE FROM winkelmand WHERE klant_id = ? AND product_id = ?')->execute([$klantId, $product_id]);
        $_SESSION['flash_success'] = 'Product verwijderd.';
    }
    redirect('/winkelmand.php');
}
$stmt = $pdo->prepare('SELECT w.aantal, w.product_id, p.productnaam, p.productnummer, p.prijs, p.voorraad, p.productstatus FROM winkelmand w JOIN producten p ON w.product_id = p.id WHERE w.klant_id = ?');
$stmt->execute([$klantId]);
$items = $stmt->fetchAll();
$totaal = 0;
foreach ($items as $i) {
    if ($i['productstatus'] === 'beschikbaar' && $i['voorraad'] >= $i['aantal']) $totaal += $i['prijs'] * $i['aantal'];
}
$pageTitle = 'Winkelmand';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>Winkelmand</h1>
    <?php if (empty($items)): ?>
        <p>Winkelmand is leeg. <a href="<?= BASE_PATH ?>/winkel/">Naar winkel</a></p>
    <?php else: ?>
    <table class="cart-table">
        <thead><tr><th>Product</th><th>Prijs</th><th class="qty">Aantal</th><th>Totaal</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($items as $i): ?>
            <tr>
                <td><?= htmlspecialchars($i['productnaam']) ?></td>
                <td>€ <?= number_format($i['prijs'], 2, ',', '.') ?></td>
                <td>
                    <form method="post" style="display:inline;">
                        <input type="hidden" name="actie" value="update"><input type="hidden" name="product_id" value="<?= (int)$i['product_id'] ?>">
                        <input type="number" name="aantal" min="0" value="<?= (int)$i['aantal'] ?>" style="width:60px">
                        <button type="submit" class="btn btn-small">Update</button>
                    </form>
                </td>
                <td>€ <?= number_format($i['prijs'] * $i['aantal'], 2, ',', '.') ?></td>
                <td>
                    <form method="post" style="display:inline;" onsubmit="return confirm('Verwijderen?');">
                        <input type="hidden" name="actie" value="remove"><input type="hidden" name="product_id" value="<?= (int)$i['product_id'] ?>">
                        <button type="submit" class="btn btn-small btn-danger">Verwijder</button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
            <tr class="total-row"><td colspan="3">Totaal</td><td>€ <?= number_format($totaal, 2, ',', '.') ?></td><td></td></tr>
        </tbody>
    </table>
    <p><a href="<?= BASE_PATH ?>/afrekenen.php" class="btn btn-primary">Afrekenen</a> <a href="<?= BASE_PATH ?>/winkel/">Verder winkelen</a></p>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
