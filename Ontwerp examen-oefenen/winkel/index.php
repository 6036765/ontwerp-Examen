<?php
require_once __DIR__ . '/../includes/bootstrap.php';

$pdo = getDb();
$where = ['p.productstatus = ?', 'p.voorraad > 0'];
$params = ['beschikbaar'];
if (!empty($_GET['categorie_id'])) { $where[] = 'p.categorie_id = ?'; $params[] = $_GET['categorie_id']; }
if (!empty($_GET['herkomst'])) { $where[] = 'p.herkomst_regio = ?'; $params[] = $_GET['herkomst']; }
if (!empty($_GET['halal'])) { $where[] = 'p.halal_gecertificeerd = 1'; }
if (!empty($_GET['aanbieding'])) { $where[] = 'p.is_aanbieding = 1'; }

$sql = 'SELECT p.*, c.naam AS categorie_naam FROM producten p LEFT JOIN categorieen c ON p.categorie_id = c.id WHERE ' . implode(' AND ', $where) . ' ORDER BY p.productnaam';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$producten = $stmt->fetchAll();
$categorieen = $pdo->query('SELECT id, naam FROM categorieen ORDER BY naam')->fetchAll();

$pageTitle = 'Winkel - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Winkel</h1>
    <form method="get" class="filters">
        <label>Categorie <select name="categorie_id">
            <option value="">Alle</option>
            <?php foreach ($categorieen as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($_GET['categorie_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['naam']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Regio <select name="herkomst">
            <option value="">Alle</option>
            <option value="Afrika">Afrika</option>
            <option value="Azie">Azie</option>
        </select></label>
        <label><input type="checkbox" name="halal" value="1"> Halal</label>
        <label><input type="checkbox" name="aanbieding" value="1"> Aanbieding</label>
        <button type="submit" class="btn btn-primary">Filter</button>
    </form>
    <div class="product-grid">
        <?php foreach ($producten as $p): ?>
        <div class="product-card">
            <div class="body">
                <h3><?= htmlspecialchars($p['productnaam']) ?></h3>
                <p class="price">€ <?= number_format($p['prijs'], 2, ',', '.') ?></p>
                <?php if ($p['halal_gecertificeerd']): ?><span class="badge">Halal</span><?php endif; ?>
                <?php if (isKlant() && getGebruiker()['actief']): ?>
                <form method="post" action="<?= BASE_PATH ?>/winkelmand-toevoegen.php">
                    <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                    <input type="number" name="aantal" min="1" value="1" style="width:50px">
                    <button type="submit" class="btn btn-primary btn-small">In winkelmand</button>
                </form>
                <?php else: ?>
                <p class="small">Log in om te bestellen.</p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
