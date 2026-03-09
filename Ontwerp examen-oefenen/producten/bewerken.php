<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$id = (int)($_GET['id'] ?? 0);
if (!$id) { $_SESSION['flash_error'] = 'Product niet gevonden.'; redirect('/producten/'); }

$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM producten WHERE id = ?');
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) { $_SESSION['flash_error'] = 'Product niet gevonden.'; redirect('/producten/'); }

$categorieen = $pdo->query('SELECT id, naam FROM categorieen ORDER BY naam')->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productnaam = trim($_POST['productnaam'] ?? '');
    $categorie_id = (int)($_POST['categorie_id'] ?? 0);
    $herkomst_regio = $_POST['herkomst_regio'] ?? '';
    $prijs = str_replace(',', '.', $_POST['prijs'] ?? '0');
    $voorraad = (int)($_POST['voorraad'] ?? 0);
    $halal = isset($_POST['halal_gecertificeerd']) ? 1 : 0;
    $status = $_POST['productstatus'] ?? 'beschikbaar';
    $allergenen_info = trim($_POST['allergenen_info'] ?? '');
    $beschrijving = trim($_POST['beschrijving'] ?? '');
    $is_aanbieding = isset($_POST['is_aanbieding']) ? 1 : 0;

    if (!$productnaam) $errors[] = 'Productnaam is verplicht.';
    if (!$categorie_id) $errors[] = 'Selecteer een categorie.';
    if (!in_array($herkomst_regio, ['Afrika', 'Azie'], true)) $errors[] = 'Selecteer herkomst.';
    if ($prijs <= 0) $errors[] = 'Prijs moet groter dan 0 zijn.';

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE producten SET productnaam=?, categorie_id=?, herkomst_regio=?, prijs=?, voorraad=?, halal_gecertificeerd=?, productstatus=?, allergenen_info=?, beschrijving=?, is_aanbieding=? WHERE id=?');
        $stmt->execute([$productnaam, $categorie_id, $herkomst_regio, $prijs, $voorraad, $halal, $status, $allergenen_info ?: null, $beschrijving ?: null, $is_aanbieding, $id]);
        $_SESSION['flash_success'] = 'Product bijgewerkt.';
        redirect('/producten/');
    }
} else {
    $_POST = $product;
    $_POST['halal_gecertificeerd'] = $product['halal_gecertificeerd'] ? '1' : '';
    $_POST['is_aanbieding'] = $product['is_aanbieding'] ? '1' : '';
}

$pageTitle = 'Product bewerken - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Product bewerken</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 560px;">
        <p><strong>Productnummer:</strong> <?= htmlspecialchars($product['productnummer']) ?></p>
        <label>Productnaam <input type="text" name="productnaam" value="<?= htmlspecialchars($_POST['productnaam'] ?? '') ?>" required></label>
        <label>Categorie <select name="categorie_id" required>
            <?php foreach ($categorieen as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($_POST['categorie_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['naam']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Herkomst <select name="herkomst_regio" required>
            <option value="Afrika" <?= ($_POST['herkomst_regio'] ?? '') === 'Afrika' ? 'selected' : '' ?>>Afrika</option>
            <option value="Azie" <?= ($_POST['herkomst_regio'] ?? '') === 'Azie' ? 'selected' : '' ?>>Azië</option>
        </select></label>
        <label>Prijs (€) <input type="text" name="prijs" value="<?= htmlspecialchars($_POST['prijs'] ?? '') ?>" required></label>
        <label>Voorraad <input type="number" name="voorraad" min="0" value="<?= (int)($_POST['voorraad'] ?? 0) ?>"></label>
        <label>Allergenen <input type="text" name="allergenen_info" value="<?= htmlspecialchars($_POST['allergenen_info'] ?? '') ?>"></label>
        <label>Productstatus <select name="productstatus">
            <option value="beschikbaar" <?= ($_POST['productstatus'] ?? '') === 'beschikbaar' ? 'selected' : '' ?>>Beschikbaar</option>
            <option value="uitverkocht" <?= ($_POST['productstatus'] ?? '') === 'uitverkocht' ? 'selected' : '' ?>>Uitverkocht</option>
            <option value="tijdelijk_niet_leverbaar" <?= ($_POST['productstatus'] ?? '') === 'tijdelijk_niet_leverbaar' ? 'selected' : '' ?>>Tijdelijk niet leverbaar</option>
        </select></label>
        <label><input type="checkbox" name="halal_gecertificeerd" value="1" <?= !empty($_POST['halal_gecertificeerd']) ? 'checked' : '' ?>> Halal gecertificeerd</label>
        <label><input type="checkbox" name="is_aanbieding" value="1" <?= !empty($_POST['is_aanbieding']) ? 'checked' : '' ?>> Aanbieding</label>
        <label>Beschrijving <textarea name="beschrijving" rows="2"><?= htmlspecialchars($_POST['beschrijving'] ?? '') ?></textarea></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/producten/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
