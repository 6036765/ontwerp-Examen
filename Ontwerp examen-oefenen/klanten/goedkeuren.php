<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);

$id = (int)($_GET['id'] ?? 0);
$actief = (int)($_GET['actief'] ?? 0);
if ($id) {
    $pdo = getDb();
    $stmt = $pdo->prepare('SELECT user_id FROM klanten WHERE id = ?');
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if ($row) {
        $pdo->prepare('UPDATE gebruikers SET actief = ? WHERE id = ?')->execute([$actief, $row['user_id']]);
        $_SESSION['flash_success'] = $actief ? 'Klant goedgekeurd.' : 'Klant geblokkeerd.';
    }
}
redirect('/klanten/');
