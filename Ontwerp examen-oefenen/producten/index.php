<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$pdo = getDb();
$where = ['1=1'];
$params = [];
if (!empty($_GET['categorie_id'])) { $where[] = 'p.categorie_id = ?'; $params[] = $_GET['categorie_id']; }
if (!empty($_GET['herkomst'])) { $where[] = 'p.herkomst_regio = ?'; $params[] = $_GET['herkomst']; }
if (!empty($_GET['status'])) { $where[] = 'p.productstatus = ?'; $params[] = $_GET['status']; }
if (isset($_GET['aanbieding']) && $_GET['aanbieding'] !== '') { $where[] = 'p.is_aanbieding = ?'; $params[] = (int)$_GET['aanbieding']; }
$sql = 'SELECT p.*, c.naam AS categorie_naam FROM producten p LEFT JOIN categorieen c ON p.categorie_id = c.id WHERE ' . implode(' AND ', $where) . ' ORDER BY p.productnaam';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$producten = $stmt->fetchAll();

$categorieen = $pdo->query('SELECT id, naam FROM categorieen ORDER BY naam')->fetchAll();

$pageTitle = 'Producten - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <div class="toolbar">
        <h1>Producten</h1>
        <a href="toevoegen.php" class="btn btn-primary">Product toevoegen</a>
    </div>
    <form method="get" class="filters">
        <label>Categorie <select name="categorie_id">
            <option value="">— Alle —</option>
            <?php foreach ($categorieen as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($_GET['categorie_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['naam']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Regio <select name="herkomst">
            <option value="">— Alle —</option>
            <option value="Afrika" <?= ($_GET['herkomst'] ?? '') === 'Afrika' ? 'selected' : '' ?>>Afrika</option>
            <option value="Azie" <?= ($_GET['herkomst'] ?? '') === 'Azie' ? 'selected' : '' ?>>Azië</option>
        </select></label>
        <label>Status <select name="status">
            <option value="">— Alle —</option>
            <option value="beschikbaar" <?= ($_GET['status'] ?? '') === 'beschikbaar' ? 'selected' : '' ?>>Beschikbaar</option>
            <option value="uitverkocht" <?= ($_GET['status'] ?? '') === 'uitverkocht' ? 'selected' : '' ?>>Uitverkocht</option>
            <option value="tijdelijk_niet_leverbaar" <?= ($_GET['status'] ?? '') === 'tijdelijk_niet_leverbaar' ? 'selected' : '' ?>>Tijdelijk niet leverbaar</option>
        </select></label>
        <label>Aanbieding <select name="aanbieding">
            <option value="">— Alle —</option>
            <option value="1" <?= ($_GET['aanbieding'] ?? '') === '1' ? 'selected' : '' ?>>Ja</option>
            <option value="0" <?= ($_GET['aanbieding'] ?? '') === '0' ? 'selected' : '' ?>>Nee</option>
        </select></label>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    <table>
        <thead>
            <tr>
                <th>Productnr</th>
                <th>Naam</th>
                <th>Categorie</th>
                <th>Regio</th>
                <th>Prijs</th>
                <th>Voorraad</th>
                <th>Halal</th>
                <th>Status</th>
                <th>Acties</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($producten as $p): ?>
            <tr>
                <td><?= htmlspecialchars($p['productnummer']) ?></td>
                <td><?= htmlspecialchars($p['productnaam']) ?></td>
                <td><?= htmlspecialchars($p['categorie_naam'] ?? '-') ?></td>
                <td><?= htmlspecialchars($p['herkomst_regio']) ?></td>
                <td>€ <?= number_format($p['prijs'], 2, ',', '.') ?></td>
                <td><?= (int)$p['voorraad'] ?></td>
                <td><?= $p['halal_gecertificeerd'] ? 'Ja' : 'Nee' ?></td>
                <td><?= htmlspecialchars($p['productstatus']) ?></td>
                <td class="actions">
                    <a href="bewerken.php?id=<?= (int)$p['id'] ?>" class="btn btn-small">Bewerken</a>
                    <a href="leveranciers.php?product_id=<?= (int)$p['id'] ?>" class="btn btn-small btn-outline">Leveranciers</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
