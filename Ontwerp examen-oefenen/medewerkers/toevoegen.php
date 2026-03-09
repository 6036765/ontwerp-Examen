<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $wachtwoord = $_POST['wachtwoord'] ?? '';
    $rol = $_POST['rol'] ?? '';
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Geldig e-mail verplicht.';
    if (strlen($wachtwoord) < 8) $errors[] = 'Wachtwoord min. 8 tekens.';
    if (!in_array($rol, ['directie', 'medewerker'], true)) $errors[] = 'Selecteer rol.';
    if (empty($errors)) {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id FROM gebruikers WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) $errors[] = 'E-mail bestaat al.';
        else {
            $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);
            $pdo->prepare('INSERT INTO gebruikers (email, wachtwoord_hash, rol, actief) VALUES (?, ?, ?, 1)')->execute([$email, $hash, $rol]);
            $_SESSION['flash_success'] = 'Medewerker toegevoegd.';
            redirect('/medewerkers/');
        }
    }
}
$pageTitle = 'Medewerker toevoegen';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Medewerker toevoegen</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 400px;">
        <label>E-mail <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></label>
        <label>Wachtwoord <input type="password" name="wachtwoord" minlength="8" required></label>
        <label>Rol <select name="rol" required>
            <option value="medewerker">Medewerker</option>
            <option value="directie">Directie</option>
        </select></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/medewerkers/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
