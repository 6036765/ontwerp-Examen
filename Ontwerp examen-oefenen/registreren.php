<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (isIngelogd()) {
    redirect('/index.php');
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $wachtwoord = $_POST['wachtwoord'] ?? '';
    $wachtwoord2 = $_POST['wachtwoord2'] ?? '';
    $voornaam = trim($_POST['voornaam'] ?? '');
    $achternaam = trim($_POST['achternaam'] ?? '');
    $telefoon = trim($_POST['telefoon'] ?? '');

    if (!$email) $errors[] = 'E-mail is verplicht.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Ongeldig e-mailadres.';
    if (strlen($wachtwoord) < 8) $errors[] = 'Wachtwoord moet minimaal 8 tekens zijn.';
    if ($wachtwoord !== $wachtwoord2) $errors[] = 'Wachtwoorden komen niet overeen.';
    if (!$voornaam || !$achternaam) $errors[] = 'Voornaam en achternaam zijn verplicht.';

    if (empty($errors)) {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id FROM gebruikers WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $errors[] = 'Dit e-mailadres is al geregistreerd.';
        } else {
            $pdo->beginTransaction();
            try {
                $hash = password_hash($wachtwoord, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('INSERT INTO gebruikers (email, wachtwoord_hash, rol, actief) VALUES (?, ?, ?, 0)');
                $stmt->execute([$email, $hash, ROL_KLANT]);
                $userId = (int) $pdo->lastInsertId();
                $stmt = $pdo->prepare('INSERT INTO klanten (user_id, voornaam, achternaam, telefoon) VALUES (?, ?, ?, ?)');
                $stmt->execute([$userId, $voornaam, $achternaam, $telefoon ?: null]);
                $pdo->prepare('UPDATE gebruikers SET klant_id = ? WHERE id = ?')->execute([$pdo->lastInsertId(), $userId]);
                $pdo->commit();
                $_SESSION['flash_success'] = 'Registratie gelukt. Na goedkeuring door de directie kunt u inloggen.';
                redirect('/login.php');
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Fout bij registreren. Probeer het opnieuw.';
            }
        }
    }
}

$pageTitle = 'Registreren - ' . APP_NAME;
require __DIR__ . '/includes/header.php';
?>
<div class="container form-page">
    <h1>Registreren</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card">
        <label>E-mail <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required></label>
        <label>Wachtwoord <input type="password" name="wachtwoord" minlength="8" required></label>
        <label>Wachtwoord herhalen <input type="password" name="wachtwoord2" required></label>
        <label>Voornaam <input type="text" name="voornaam" value="<?= htmlspecialchars($_POST['voornaam'] ?? '') ?>" required></label>
        <label>Achternaam <input type="text" name="achternaam" value="<?= htmlspecialchars($_POST['achternaam'] ?? '') ?>" required></label>
        <label>Telefoon <input type="tel" name="telefoon" value="<?= htmlspecialchars($_POST['telefoon'] ?? '') ?>"></label>
        <button type="submit" class="btn btn-primary">Registreren</button>
    </form>
    <p><a href="<?= BASE_PATH ?>/login.php">Al een account? Inloggen</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
