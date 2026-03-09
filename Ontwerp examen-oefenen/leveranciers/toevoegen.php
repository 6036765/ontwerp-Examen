<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);

$pdo = getDb();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['type'] ?? '';
    $bedrijfsnaam = trim($_POST['bedrijfsnaam'] ?? '');
    $contactpersoon = trim($_POST['contactpersoon'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $telefoon = trim($_POST['telefoon'] ?? '');
    $locatie = trim($_POST['locatie'] ?? '');
    if (!in_array($type, array_keys(LEVERANCIER_TYPEN), true)) $errors[] = 'Selecteer een type.';
    if (!$bedrijfsnaam) $errors[] = 'Bedrijfsnaam is verplicht.';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geldig e-mailadres is verplicht.';
    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO leveranciers (type, bedrijfsnaam, contactpersoon, email, telefoon, locatie) VALUES (?, ?, ?, ?, ?, ?)');
        $stmt->execute([$type, $bedrijfsnaam, $contactpersoon ?: null, $email, $telefoon ?: null, $locatie ?: null]);
        $_SESSION['flash_success'] = 'Leverancier toegevoegd.';
        redirect('/leveranciers/');
    }
}

$pageTitle = 'Leverancier toevoegen - ' . APP_NAME;
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Leverancier toevoegen</h1>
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
        <label>Locatie (stad/land) <input type="text" name="locatie" value="<?= htmlspecialchars($_POST['locatie'] ?? '') ?>" placeholder="bijv. Amsterdam, Nederland"></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/leveranciers/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
