<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$id = (int)($_GET['id'] ?? 0);
if (!$id) { $_SESSION['flash_error'] = 'Bestelling niet gevonden.'; redirect('/bestellingen/'); }

$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM bestellingen WHERE id = ?');
$stmt->execute([$id]);
$bestelling = $stmt->fetch();
if (!$bestelling || $bestelling['status'] === 'geannuleerd') { $_SESSION['flash_error'] = 'Bestelling niet gevonden.'; redirect('/bestellingen/'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $status = $_POST['status'] ?? '';
    if (in_array($status, BESTELSTATUS, true) && $status !== 'geannuleerd') {
        $pdo->prepare('UPDATE bestellingen SET status = ? WHERE id = ?')->execute([$status, $id]);
        $_SESSION['flash_success'] = 'Status bijgewerkt.';
        redirect('/bestellingen/');
    }
}

$pageTitle = 'Status wijzigen - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Status: <?= htmlspecialchars($bestelling['bestelnummer']) ?></h1>
    <form method="post" class="form-card" style="max-width: 320px;">
        <label>Nieuwe status <select name="status" required>
            <?php foreach (BESTELSTATUS as $s): if ($s === 'geannuleerd') continue; ?>
                <option value="<?= $s ?>" <?= $bestelling['status'] === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
            <?php endforeach; ?>
        </select></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/bestellingen/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
