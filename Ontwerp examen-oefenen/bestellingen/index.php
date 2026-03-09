<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$pdo = getDb();
$where = ['1=1'];
$params = [];
if (!empty($_GET['status'])) {
    $where[] = 'b.status = ?';
    $params[] = $_GET['status'];
}
if (!empty($_GET['datum'])) {
    $where[] = 'DATE(b.besteldatum) = ?';
    $params[] = $_GET['datum'];
}
$sql = 'SELECT b.*, k.voornaam, k.achternaam FROM bestellingen b JOIN klanten k ON b.klant_id = k.id WHERE ' . implode(' AND ', $where) . ' ORDER BY b.besteldatum DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bestellingen = $stmt->fetchAll();

$pageTitle = 'Bestellingen - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="toolbar">
        <h1>Bestellingen</h1>
    </div>
    <form method="get" class="filters">
        <label>Status <select name="status">
            <option value="">— Alle —</option>
            <?php foreach (BESTELSTATUS as $s): ?>
                <option value="<?= $s ?>" <?= ($_GET['status'] ?? '') === $s ? 'selected' : '' ?>><?= ucfirst(str_replace('_', ' ', $s)) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Datum <input type="date" name="datum" value="<?= htmlspecialchars($_GET['datum'] ?? '') ?>"></label>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Bestelnummer</th>
                <th>Datum</th>
                <th>Klant</th>
                <th>Bezorgdatum</th>
                <th>Totaal</th>
                <th>Status</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($bestellingen as $b): ?>
            <tr>
                <td><?= htmlspecialchars($b['bestelnummer']) ?></td>
                <td><?= date('d-m-Y H:i', strtotime($b['besteldatum'])) ?></td>
                <td><?= htmlspecialchars($b['voornaam'] . ' ' . $b['achternaam']) ?></td>
                <td><?= $b['bezorgdatum'] ? date('d-m-Y', strtotime($b['bezorgdatum'])) : '-' ?></td>
                <td>€ <?= number_format($b['totaalprijs'], 2, ',', '.') ?></td>
                <td><?= ucfirst(str_replace('_', ' ', $b['status'])) ?></td>
                <td class="actions">
                    <a href="detail.php?id=<?= (int)$b['id'] ?>" class="btn btn-small">Bekijken</a>
                    <?php if ($b['status'] !== 'geannuleerd' && $b['status'] !== 'geleverd'): ?>
                    <a href="status.php?id=<?= (int)$b['id'] ?>" class="btn btn-small btn-outline">Status</a>
                    <a href="annuleren.php?id=<?= (int)$b['id'] ?>" class="btn btn-small btn-danger" onclick="return confirm('Bestelling annuleren?');">Annuleren</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
