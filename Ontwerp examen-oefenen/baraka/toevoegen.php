<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$pdo = getDb();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $naam = trim($_POST['naam'] ?? '');
    $beschrijving = trim($_POST['beschrijving'] ?? '');
    $type = $_POST['type'] ?? '';
    $mijlpaal_type = trim($_POST['mijlpaal_type'] ?? '');
    $mijlpaal_waarde = (int)($_POST['mijlpaal_waarde'] ?? 0);
    $beloning_waarde = str_replace(',', '.', $_POST['beloning_waarde'] ?? '0');
    $beloning_omschrijving = trim($_POST['beloning_omschrijving'] ?? '');
    if (!$naam) $errors[] = 'Naam verplicht.';
    if (!in_array($type, ['badge', 'korting', 'gratis_product', 'bonusbundel'], true)) $errors[] = 'Type verplicht.';
    if (empty($errors)) {
        $pdo->prepare('INSERT INTO baraka_achievements (naam, beschrijving, type, mijlpaal_type, mijlpaal_waarde, beloning_waarde, beloning_omschrijving) VALUES (?,?,?,?,?,?,?)')->execute([$naam, $beschrijving ?: null, $type, $mijlpaal_type ?: null, $mijlpaal_waarde ?: null, $beloning_waarde ?: null, $beloning_omschrijving ?: null]);
        $_SESSION['flash_success'] = 'Achievement toegevoegd.';
        redirect('/baraka/');
    }
}
$pageTitle = 'Achievement toevoegen';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Achievement toevoegen</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 480px;">
        <label>Naam <input type="text" name="naam" value="<?= htmlspecialchars($_POST['naam'] ?? '') ?>" required></label>
        <label>Beschrijving <textarea name="beschrijving" rows="2"><?= htmlspecialchars($_POST['beschrijving'] ?? '') ?></textarea></label>
        <label>Type <select name="type" required>
            <option value="badge">Badge</option>
            <option value="korting">Korting</option>
            <option value="gratis_product">Gratis product</option>
            <option value="bonusbundel">Bonusbundel</option>
        </select></label>
        <label>Mijlpaal type <input type="text" name="mijlpaal_type" placeholder="bijv. aantal_bestellingen"></label>
        <label>Mijlpaal waarde <input type="number" name="mijlpaal_waarde" min="0"></label>
        <label>Beloning waarde <input type="text" name="beloning_waarde" placeholder="bijv. 10 voor 10%"></label>
        <label>Beloning omschrijving <input type="text" name="beloning_omschrijving"></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/baraka/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
