<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);
$klantId = getGebruiker()['klant_id'];
$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM klanten WHERE id = ?');
$stmt->execute([$klantId]);
$klant = $stmt->fetch();
if (!$klant) redirect('/index.php');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $voornaam = trim($_POST['voornaam'] ?? '');
    $achternaam = trim($_POST['achternaam'] ?? '');
    $telefoon = trim($_POST['telefoon'] ?? '');
    $dieetwensen = trim($_POST['dieetwensen'] ?? '');
    $allergenen = trim($_POST['allergenen'] ?? '');
    $religie = trim($_POST['religie'] ?? '');
    $voorkeur_categorieen = trim($_POST['voorkeur_categorieen'] ?? '');
    if (!$voornaam || !$achternaam) $errors[] = 'Voornaam en achternaam verplicht.';
    if (empty($errors)) {
        $pdo->prepare('UPDATE klanten SET voornaam=?, achternaam=?, telefoon=?, dieetwensen=?, allergenen=?, religie=?, voorkeur_categorieen=? WHERE id=?')->execute([$voornaam, $achternaam, $telefoon ?: null, $dieetwensen ?: null, $allergenen ?: null, $religie ?: null, $voorkeur_categorieen ?: null, $klantId]);
        $_SESSION['flash_success'] = 'Profiel bijgewerkt.';
        redirect('/mijn-profiel.php');
    }
} else {
    $_POST = $klant;
}
$adressen = $pdo->prepare('SELECT * FROM bezorgadressen WHERE klant_id = ? ORDER BY is_standaard DESC');
$adressen->execute([$klantId]);
$adressen = $adressen->fetchAll();
$pageTitle = 'Mijn profiel';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>Mijn profiel</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 480px;">
        <label>Voornaam <input type="text" name="voornaam" value="<?= htmlspecialchars($_POST['voornaam'] ?? '') ?>" required></label>
        <label>Achternaam <input type="text" name="achternaam" value="<?= htmlspecialchars($_POST['achternaam'] ?? '') ?>" required></label>
        <label>Telefoon <input type="tel" name="telefoon" value="<?= htmlspecialchars($_POST['telefoon'] ?? '') ?>"></label>
        <label>Dieetwensen <input type="text" name="dieetwensen" value="<?= htmlspecialchars($_POST['dieetwensen'] ?? '') ?>"></label>
        <label>Allergenen <input type="text" name="allergenen" value="<?= htmlspecialchars($_POST['allergenen'] ?? '') ?>"></label>
        <label>Religie <select name="religie">
            <option value="">-</option>
            <option value="islam" <?= ($_POST['religie'] ?? '') === 'islam' ? 'selected' : '' ?>>Islam</option>
            <option value="jodendom" <?= ($_POST['religie'] ?? '') === 'jodendom' ? 'selected' : '' ?>>Jodendom</option>
            <option value="anders" <?= ($_POST['religie'] ?? '') === 'anders' ? 'selected' : '' ?>>Anders</option>
        </select></label>
        <label>Favoriete categorieen <input type="text" name="voorkeur_categorieen" value="<?= htmlspecialchars($_POST['voorkeur_categorieen'] ?? '') ?>"></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
    </form>
    <h2>Bezorgadressen</h2>
    <table>
        <thead><tr><th>Adres</th><th></th></tr></thead>
        <tbody>
            <?php foreach ($adressen as $a): ?>
            <tr>
                <td><?= htmlspecialchars($a['straat'] . ' ' . $a['huisnummer'] . ', ' . $a['postcode'] . ' ' . $a['plaats']) ?><?= $a['is_standaard'] ? ' (standaard)' : '' ?></td>
                <td><a href="adres-bewerken.php?id=<?= (int)$a['id'] ?>" class="btn btn-small">Bewerken</a></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="adres-toevoegen.php" class="btn btn-primary">Adres toevoegen</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
