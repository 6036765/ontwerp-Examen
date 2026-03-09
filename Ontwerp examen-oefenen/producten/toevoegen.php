<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE, ROL_MEDEWERKER);

$pdo = getDb();
$categorieen = $pdo->query('SELECT id, naam FROM categorieen ORDER BY naam')->fetchAll();
$leveranciers = $pdo->query('SELECT id, bedrijfsnaam FROM leveranciers WHERE actief = 1 ORDER BY bedrijfsnaam')->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productnummer = trim($_POST['productnummer'] ?? '');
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

    if (!$productnummer) $errors[] = 'Productnummer is verplicht.';
    if (!$productnaam) $errors[] = 'Productnaam is verplicht.';
    if (!$categorie_id) $errors[] = 'Selecteer een categorie.';
    if (!in_array($herkomst_regio, ['Afrika', 'Azie'], true)) $errors[] = 'Selecteer herkomst.';
    if ($prijs <= 0) $errors[] = 'Prijs moet groter dan 0 zijn.';
    if (!in_array($status, ['beschikbaar', 'uitverkocht', 'tijdelijk_niet_leverbaar'], true)) $status = 'beschikbaar';

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id FROM producten WHERE productnummer = ?');
        $stmt->execute([$productnummer]);
        if ($stmt->fetch()) $errors[] = 'Productnummer bestaat al.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO producten (productnummer, productnaam, categorie_id, herkomst_regio, prijs, voorraad, halal_gecertificeerd, productstatus, allergenen_info, beschrijving, is_aanbieding) VALUES (?,?,?,?,?,?,?,?,?,?,?)');
        $stmt->execute([$productnummer, $productnaam, $categorie_id, $herkomst_regio, $prijs, $voorraad, $halal, $status, $allergenen_info ?: null, $beschrijving ?: null, $is_aanbieding]);
        $productId = (int)$pdo->lastInsertId();
        $levId = (int)($_POST['leverancier_id'] ?? 0);
        if ($levId) {
            $inkoop = str_replace(',', '.', $_POST['inkoopprijs'] ?? '0');
            $levertijd = (int)($_POST['levertijd_dagen'] ?? 0);
            $pdo->prepare('INSERT INTO leverancier_product (leverancier_id, product_id, inkoopprijs, levertijd_dagen) VALUES (?,?,?,?)')->execute([$levId, $productId, $inkoop ?: null, $levertijd ?: null]);
        }
        $_SESSION['flash_success'] = 'Product toegevoegd.';
        redirect('/producten/');
    }
}

$pageTitle = 'Product toevoegen';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Product toevoegen</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 560px;">
        <label>Productnummer <input type="text" name="productnummer" value="<?= htmlspecialchars($_POST['productnummer'] ?? '') ?>" required></label>
        <label>Productnaam <input type="text" name="productnaam" value="<?= htmlspecialchars($_POST['productnaam'] ?? '') ?>" required></label>
        <label>Categorie <select name="categorie_id" required>
            <option value="">Kies</option>
            <?php foreach ($categorieen as $c): ?>
                <option value="<?= $c['id'] ?>" <?= ($_POST['categorie_id'] ?? '') == $c['id'] ? 'selected' : '' ?>><?= htmlspecialchars($c['naam']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Herkomst <select name="herkomst_regio" required>
            <option value="Afrika" <?= ($_POST['herkomst_regio'] ?? '') === 'Afrika' ? 'selected' : '' ?>>Afrika</option>
            <option value="Azie" <?= ($_POST['herkomst_regio'] ?? '') === 'Azie' ? 'selected' : '' ?>>Azie</option>
        </select></label>
        <label>Prijs (eur) <input type="text" name="prijs" value="<?= htmlspecialchars($_POST['prijs'] ?? '') ?>" required></label>
        <label>Voorraad <input type="number" name="voorraad" min="0" value="<?= (int)($_POST['voorraad'] ?? 0) ?>"></label>
        <label>Allergenen <input type="text" name="allergenen_info" value="<?= htmlspecialchars($_POST['allergenen_info'] ?? '') ?>"></label>
        <label>Status <select name="productstatus">
            <option value="beschikbaar">Beschikbaar</option>
            <option value="uitverkocht">Uitverkocht</option>
            <option value="tijdelijk_niet_leverbaar">Tijdelijk niet leverbaar</option>
        </select></label>
        <label><input type="checkbox" name="halal_gecertificeerd" value="1"> Halal</label>
        <label><input type="checkbox" name="is_aanbieding" value="1"> Aanbieding</label>
        <label>Beschrijving <textarea name="beschrijving" rows="2"><?= htmlspecialchars($_POST['beschrijving'] ?? '') ?></textarea></label>
        <label>Leverancier <select name="leverancier_id">
            <option value="">Geen</option>
            <?php foreach ($leveranciers as $l): ?>
                <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['bedrijfsnaam']) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Inkoopprijs <input type="text" name="inkoopprijs"></label>
        <label>Levertijd (dagen) <input type="number" name="levertijd_dagen" min="0"></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/producten/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
