<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);

$id = (int)($_GET['id'] ?? 0);
$klantId = getGebruiker()['klant_id'];
if ($id) {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT id FROM bestellingen WHERE id = ? AND klant_id = ? AND status IN (?, ?)');
    $stmt->execute([$id, $klantId, 'nieuw', 'in_behandeling']);
    if ($stmt->fetch()) {
        $pdo->prepare('UPDATE bestellingen SET status = ? WHERE id = ?')->execute(['geannuleerd', $id]);
        $_SESSION['flash_success'] = 'Bestelling geannuleerd.';
    }
}
redirect('/mijn-bestellingen.php');
