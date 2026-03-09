<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('/baraka/');
$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM baraka_achievements WHERE id = ?');
$stmt->execute([$id]);
$a = $stmt->fetch();
if (!$a) redirect('/baraka/');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $naam = trim($_POST['naam'] ?? '');
    $beschrijving = trim($_POST['beschrijving'] ?? '');
    $type = $_POST['type'] ?? '';
    $mijlpaal_type = trim($_POST['mijlpaal_type'] ?? '');
    $mijlpaal_waarde = (int)($_POST['mijlpaal_waarde'] ?? 0);
    $beloning_waarde = str_replace(',', '.', $_POST['beloning_waarde'] ?? '0');
    $beloning_omschrijving = trim($_POST['beloning_omschrijving'] ?? '');
    $actief = isset($_POST['actief']) ? 1 : 0;
    if (!$naam) $errors[] = 'Naam verplicht.';
    if (empty($errors)) {
        $pdo->prepare('UPDATE baraka_achievements SET naam=?, beschrijving=?, type=?, mijlpaal_type=?, mijlpaal_waarde=?, beloning_waarde=?, beloning_omschrijving=?, actief=? WHERE id=?')->execute([$naam, $beschrijving ?: null, $type, $mijlpaal_type ?: null, $mijlpaal_waarde ?: null, $beloning_waarde ?: null, $beloning_omschrijving ?: null, $actief, $id]);
        $_SESSION['flash_success'] = 'Achievement bijgewerkt.';
        redirect('/baraka/');
    }
} else { $_POST = $a; $_POST['actief'] = $a['actief'] ? '1' : ''; }
$pageTitle = 'Achievement bewerken';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Achievement bewerken</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 480px;">
        <label>Naam <input type="text" name="naam" value="<?= htmlspecialchars($_POST['naam']) ?>" required></label>
        <label>Beschrijving <textarea name="beschrijving" rows="2"><?= htmlspecialchars($_POST['beschrijving'] ?? '') ?></textarea></label>
        <label>Type <select name="type" required>
            <option value="badge" <?= ($_POST['type'] ?? '') === 'badge' ? 'selected' : '' ?>>Badge</option>
            <option value="korting" <?= ($_POST['type'] ?? '') === 'korting' ? 'selected' : '' ?>>Korting</option>
            <option value="gratis_product" <?= ($_POST['type'] ?? '') === 'gratis_product' ? 'selected' : '' ?>>Gratis product</option>
            <option value="bonusbundel" <?= ($_POST['type'] ?? '') === 'bonusbundel' ? 'selected' : '' ?>>Bonusbundel</option>
        </select></label>
        <label>Mijlpaal type <input type="text" name="mijlpaal_type" value="<?= htmlspecialchars($_POST['mijlpaal_type'] ?? '') ?>"></label>
        <label>Mijlpaal waarde <input type="number" name="mijlpaal_waarde" min="0" value="<?= (int)($_POST['mijlpaal_waarde'] ?? 0) ?>"></label>
        <label>Beloning waarde <input type="text" name="beloning_waarde" value="<?= htmlspecialchars($_POST['beloning_waarde'] ?? '') ?>"></label>
        <label>Beloning omschrijving <input type="text" name="beloning_omschrijving" value="<?= htmlspecialchars($_POST['beloning_omschrijving'] ?? '') ?>"></label>
        <label><input type="checkbox" name="actief" value="1" <?= !empty($_POST['actief']) ? 'checked' : '' ?>> Actief</label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/baraka/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
