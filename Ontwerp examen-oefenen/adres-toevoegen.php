<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);
$klantId = getGebruiker()['klant_id'];
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $straat = trim($_POST['straat'] ?? '');
    $huisnummer = trim($_POST['huisnummer'] ?? '');
    $postcode = trim($_POST['postcode'] ?? '');
    $plaats = trim($_POST['plaats'] ?? '');
    $land = trim($_POST['land'] ?? 'Nederland');
    $is_standaard = isset($_POST['is_standaard']) ? 1 : 0;
    if (!$straat || !$huisnummer || !$postcode || !$plaats) $errors[] = 'Vul alle velden in.';
    if (empty($errors)) {
        if ($is_standaard) getDb()->prepare('UPDATE bezorgadressen SET is_standaard = 0 WHERE klant_id = ?')->execute([$klantId]);
        getDb()->prepare('INSERT INTO bezorgadressen (klant_id, straat, huisnummer, toevoeging, postcode, plaats, land, is_standaard) VALUES (?,?,?,?,?,?,?,?)')->execute([$klantId, $straat, $huisnummer, trim($_POST['toevoeging'] ?? ''), $postcode, $plaats, $land, $is_standaard]);
        $_SESSION['flash_success'] = 'Adres toegevoegd.';
        redirect('/mijn-profiel.php');
    }
}
$pageTitle = 'Adres toevoegen';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>Bezorgadres toevoegen</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 400px;">
        <label>Straat <input type="text" name="straat" value="<?= htmlspecialchars($_POST['straat'] ?? '') ?>" required></label>
        <label>Huisnummer <input type="text" name="huisnummer" value="<?= htmlspecialchars($_POST['huisnummer'] ?? '') ?>" required></label>
        <label>Toevoeging <input type="text" name="toevoeging"></label>
        <label>Postcode <input type="text" name="postcode" value="<?= htmlspecialchars($_POST['postcode'] ?? '') ?>" required></label>
        <label>Plaats <input type="text" name="plaats" value="<?= htmlspecialchars($_POST['plaats'] ?? '') ?>" required></label>
        <label>Land <input type="text" name="land" value="<?= htmlspecialchars($_POST['land'] ?? 'Nederland') ?>"></label>
        <label><input type="checkbox" name="is_standaard" value="1"> Standaard adres</label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/mijn-profiel.php" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
