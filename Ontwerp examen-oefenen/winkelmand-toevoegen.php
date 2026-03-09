<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);
$klantId = getGebruiker()['klant_id'];
if (!$klantId) redirect('/index.php');
$product_id = (int)($_POST['product_id'] ?? 0);
$aantal = max(1, (int)($_POST['aantal'] ?? 1));
if ($product_id) {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id FROM winkelmand WHERE klant_id = ? AND product_id = ?');
    $stmt->execute([$klantId, $product_id]);
    if ($stmt->fetch()) {
        $pdo->prepare('UPDATE winkelmand SET aantal = aantal + ? WHERE klant_id = ? AND product_id = ?')->execute([$aantal, $klantId, $product_id]);
    } else {
        $pdo->prepare('INSERT INTO winkelmand (klant_id, product_id, aantal) VALUES (?, ?, ?)')->execute([$klantId, $product_id, $aantal]);
    }
    $_SESSION['flash_success'] = 'Toegevoegd aan winkelmand.';
}
redirect('/winkelmand.php');
