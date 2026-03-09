<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (isIngelogd()) {
    redirect('/index.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $wachtwoord = $_POST['wachtwoord'] ?? '';
    if (!$email || !$wachtwoord) {
        $error = 'Vul e-mail en wachtwoord in.';
    } else {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT id, email, wachtwoord_hash, rol, klant_id, actief FROM gebruikers WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $gebruiker = $stmt->fetch();
        if ($gebruiker && password_verify($wachtwoord, $gebruiker['wachtwoord_hash'])) {
            if (!$gebruiker['actief']) {
                $error = 'Dit account is gedeactiveerd. Neem contact op met de directie.';
            } else {
                $pdo->prepare('UPDATE gebruikers SET laatste_login = NOW() WHERE id = ?')->execute([$gebruiker['id']]);
                login($gebruiker);
                redirect('/index.php');
            }
        } else {
            $error = 'Ongeldige inloggegevens.';
        }
    }
}

$pageTitle = 'Inloggen - ' . APP_NAME;
require __DIR__ . '/includes/header.php';
?>
<div class="container form-page">
    <h1>Inloggen</h1>
    <?php if ($error): ?><p class="alert alert-error"><?= htmlspecialchars($error) ?></p><?php endif; ?>
    <form method="post" class="form-card">
        <label>E-mail <input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required autofocus></label>
        <label>Wachtwoord <input type="password" name="wachtwoord" required></label>
        <button type="submit" class="btn btn-primary">Inloggen</button>
    </form>
    <p><a href="<?= BASE_PATH ?>/registreren.php">Nog geen account? Registreren</a></p>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
