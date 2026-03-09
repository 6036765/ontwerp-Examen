<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);

$id = (int)($_GET['id'] ?? 0);
if ($id) {
    getDb()->prepare('DELETE FROM leveranciers WHERE id = ?')->execute([$id]);
    $_SESSION['flash_success'] = 'Leverancier verwijderd.';
}
redirect('/leveranciers/');
