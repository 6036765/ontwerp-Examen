<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisInloggen();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $huidig = $_POST['huidig_wachtwoord'] ?? '';
    $nieuw = $_POST['nieuw_wachtwoord'] ?? '';
    $nieuw2 = $_POST['nieuw_wachtwoord2'] ?? '';
    if (!$huidig || !$nieuw || !$nieuw2) $errors[] = 'Vul alle velden in.';
    if (strlen($nieuw) < 8) $errors[] = 'Nieuw wachtwoord min. 8 tekens.';
    if ($nieuw !== $nieuw2) $errors[] = 'Nieuwe wachtwoorden komen niet overeen.';
    if (empty($errors)) {
        $pdo = getDb();
        $stmt = $pdo->prepare('SELECT wachtwoord_hash FROM gebruikers WHERE id = ?');
        $stmt->execute([$_SESSION['gebruiker_id']]);
        $row = $stmt->fetch();
        if (!$row || !password_verify($huidig, $row['wachtwoord_hash'])) $errors[] = 'Huidig wachtwoord onjuist.';
        else {
            $hash = password_hash($nieuw, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE gebruikers SET wachtwoord_hash = ? WHERE id = ?')->execute([$hash, $_SESSION['gebruiker_id']]);
            $_SESSION['flash_success'] = 'Wachtwoord gewijzigd.';
            redirect('/index.php');
        }
    }
}
$pageTitle = 'Wachtwoord wijzigen';
require __DIR__ . '/includes/header.php';
?>
<div class="container form-page">
    <h1>Wachtwoord wijzigen</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card">
        <label>Huidig wachtwoord <input type="password" name="huidig_wachtwoord" required></label>
        <label>Nieuw wachtwoord <input type="password" name="nieuw_wachtwoord" minlength="8" required></label>
        <label>Nieuw wachtwoord herhalen <input type="password" name="nieuw_wachtwoord2" required></label>
        <button type="submit" class="btn btn-primary">Wijzigen</button>
        <a href="<?= BASE_PATH ?>/index.php" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
