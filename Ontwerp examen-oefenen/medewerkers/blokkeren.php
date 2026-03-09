<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$id = (int)($_GET['id'] ?? 0);
$actief = (int)($_GET['actief'] ?? 0);
if ($id && $id != $_SESSION['gebruiker_id']) {
    getDb()->prepare('UPDATE gebruikers SET actief = ? WHERE id = ?')->execute([$actief, $id]);
    $_SESSION['flash_success'] = $actief ? 'Medewerker geactiveerd.' : 'Medewerker geblokkeerd.';
}
redirect('/medewerkers/');
