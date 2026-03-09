<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);

$id = (int)($_GET['id'] ?? 0);
if (!$id) { $_SESSION['flash_error'] = 'Leverancier niet gevonden.'; redirect('/leveranciers/'); }

$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM leveranciers WHERE id = ?');
$stmt->execute([$id]);
$leverancier = $stmt->fetch();
if (!$leverancier) { $_SESSION['flash_error'] = 'Leverancier niet gevonden.'; redirect('/leveranciers/'); }

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $bedrijfsnaam = trim($_POST['bedrijfsnaam'] ?? '');
    $contactpersoon = trim($_POST['contactpersoon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefoon = trim($_POST['telefoon'] ?? '');
    $locatie = trim($_POST['locatie'] ?? '');
    $actief = isset($_POST['actief']) ? 1 : 0;
    if (!in_array($type, array_keys(LEVERANCIER_TYPEN), true)) $errors[] = 'Selecteer een type.';
    if (!$bedrijfsnaam) $errors[] = 'Bedrijfsnaam is verplicht.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geldig e-mailadres is verplicht.';
    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE leveranciers SET type=?, bedrijfsnaam=?, contactpersoon=?, email=?, telefoon=?, locatie=?, actief=? WHERE id=?');
        $stmt->execute([$type, $bedrijfsnaam, $contactpersoon ?: null, $email, $telefoon ?: null, $locatie ?: null, $actief, $id]);
        $_SESSION['flash_success'] = 'Leverancier bijgewerkt.';
        redirect('/leveranciers/');
    }
} else {
    $_POST = $leverancier;
    $_POST['actief'] = $leverancier['actief'] ? '1' : '';
}

$pageTitle = 'Leverancier bewerken - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Leverancier bewerken</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 500px;">
        <label>Type <select name="type" required>
            <?php foreach (LEVERANCIER_TYPEN as $k => $v): ?>
                <option value="<?= $k ?>" <?= ($_POST['type'] ?? '') === $k ? 'selected' : '' ?>><?= htmlspecialchars($v) ?></option>
            <?php endforeach; ?>
        </select></label>
        <label>Bedrijfsnaam <input type="text" name="bedrijfsnaam" value="<?= htmlspecialchars($_POST['bedrijfsnaam'] ?? '') ?>" required></label>
        <label>Contactpersoon <input type="text" name="contactpersoon" value="<?= htmlspecialchars($_POST['contactpersoon'] ?? '') ?>"></label>
        <label>E-mail <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></label>
        <label>Telefoon <input type="text" name="telefoon" value="<?= htmlspecialchars($_POST['telefoon'] ?? '') ?>"></label>
        <label>Locatie <input type="text" name="locatie" value="<?= htmlspecialchars($_POST['locatie'] ?? '') ?>"></label>
        <label><input type="checkbox" name="actief" value="1" <?= !empty($_POST['actief']) ? 'checked' : '' ?>> Actief</label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/leveranciers/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
