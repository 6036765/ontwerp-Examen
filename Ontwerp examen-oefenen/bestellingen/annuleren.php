<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo = getDb();
    $stmt = $pdo->prepare('UPDATE bestellingen SET status = ? WHERE id = ? AND status NOT IN (?, ?)');
    $stmt->execute(['geannuleerd', $id, 'verzonden', 'geleverd']);
    if ($stmt->rowCount()) $_SESSION['flash_success'] = 'Bestelling geannuleerd.';
    else $_SESSION['flash_error'] = 'Bestelling kon niet worden geannuleerd.';
}
redirect('/bestellingen/');
