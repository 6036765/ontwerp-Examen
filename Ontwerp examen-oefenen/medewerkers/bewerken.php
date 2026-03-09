<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$id = (int)($_GET['id'] ?? 0);
if (!$id) redirect('/medewerkers/');
$pdo = getDb();
$stmt = $pdo->prepare('SELECT * FROM gebruikers WHERE id = ? AND rol IN ("directie", "medewerker")');
$stmt->execute([$id]);
$m = $stmt->fetch();
if (!$m) redirect('/medewerkers/');
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $rol = $_POST['rol'] ?? '';
    $actief = isset($_POST['actief']) ? 1 : 0;
    $nieuw_wachtwoord = $_POST['nieuw_wachtwoord'] ?? '';
    if (!in_array($rol, ['directie', 'medewerker'], true)) $errors[] = 'Selecteer rol.';
    if ($nieuw_wachtwoord && strlen($nieuw_wachtwoord) < 8) $errors[] = 'Nieuw wachtwoord min. 8 tekens.';
    if (empty($errors)) {
        if ($nieuw_wachtwoord) {
            $hash = password_hash($nieuw_wachtwoord, PASSWORD_DEFAULT);
            $pdo->prepare('UPDATE gebruikers SET rol=?, actief=?, wachtwoord_hash=? WHERE id=?')->execute([$rol, $actief, $hash, $id]);
        } else {
            $pdo->prepare('UPDATE gebruikers SET rol=?, actief=? WHERE id=?')->execute([$rol, $actief, $id]);
        }
        $_SESSION['flash_success'] = 'Medewerker bijgewerkt.';
        redirect('/medewerkers/');
    }
} else { $_POST = $m; $_POST['actief'] = $m['actief'] ? '1' : ''; }
$pageTitle = 'Medewerker bewerken';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Medewerker bewerken</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <form method="post" class="form-card" style="max-width: 400px;">
        <p><strong>E-mail:</strong> <?= htmlspecialchars($m['email']) ?></p>
        <label>Rol <select name="rol" required>
            <option value="medewerker" <?= ($_POST['rol'] ?? '') === 'medewerker' ? 'selected' : '' ?>>Medewerker</option>
            <option value="directie" <?= ($_POST['rol'] ?? '') === 'directie' ? 'selected' : '' ?>>Directie</option>
        </select></label>
        <label><input type="checkbox" name="actief" value="1" <?= !empty($_POST['actief']) ? 'checked' : '' ?>> Actief</label>
        <label>Nieuw wachtwoord (laat leeg om niet te wijzigen) <input type="password" name="nieuw_wachtwoord" minlength="8"></label>
        <button type="submit" class="btn btn-primary">Opslaan</button>
        <a href="<?= BASE_PATH ?>/medewerkers/" class="btn btn-outline">Annuleren</a>
    </form>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
