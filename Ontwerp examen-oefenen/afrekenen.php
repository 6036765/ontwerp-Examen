<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);

$klantId = getGebruiker()['klant_id'];
$pdo = getDb();

$stmt = $pdo->prepare('SELECT w.aantal, w.product_id, p.productnaam, p.prijs, p.voorraad, p.productstatus FROM winkelmand w JOIN producten p ON w.product_id = p.id WHERE w.klant_id = ?');
$stmt->execute([$klantId]);
$items = $stmt->fetchAll();

$adressen = $pdo->prepare('SELECT * FROM bezorgadressen WHERE klant_id = ? ORDER BY is_standaard DESC');
$adressen->execute([$klantId]);
$adressen = $adressen->fetchAll();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $bezorgadres_id = (int)($_POST['bezorgadres_id'] ?? 0);
    $bezorgdatum = trim($_POST['bezorgdatum'] ?? '');
    $bezorgtijdvak = trim($_POST['bezorgtijdvak'] ?? '');

    $totaal = 0;
    $regels = [];
    foreach ($items as $i) {
        if ($i['productstatus'] !== 'beschikbaar' || $i['voorraad'] < $i['aantal']) {
            $errors[] = $i['productnaam'] . ' is niet (meer) beschikbaar in deze hoeveelheid.';
        } else {
            $regels[] = $i;
            $totaal += $i['prijs'] * $i['aantal'];
        }
    }
    if (empty($regels)) $errors[] = 'Geen geldige producten in winkelmand.';
    if (!$bezorgadres_id) $errors[] = 'Selecteer een bezorgadres.';
    if (!$bezorgdatum) $errors[] = 'Kies een bezorgdatum.';

    if (empty($errors)) {
        $bestelnummer = 'HH' . date('Ymd') . '-' . str_pad((string)(time() % 10000), 4, '0', STR_PAD_LEFT);
        $pdo->beginTransaction();
        try {
            $stmt = $pdo->prepare('INSERT INTO bestellingen (bestelnummer, klant_id, bezorgadres_id, bezorgdatum, bezorgtijdvak, totaalprijs, status) VALUES (?, ?, ?, ?, ?, ?, ?)');
            $stmt->execute([$bestelnummer, $klantId, $bezorgadres_id, $bezorgdatum, $bezorgtijdvak ?: null, $totaal, 'nieuw']);
            $bestellingId = (int)$pdo->lastInsertId();
            $insRegel = $pdo->prepare('INSERT INTO bestelregels (bestelling_id, product_id, aantal, eenheidsprijs, totaalregel) VALUES (?, ?, ?, ?, ?)');
            foreach ($regels as $r) {
                $regelTotaal = $r['prijs'] * $r['aantal'];
                $insRegel->execute([$bestellingId, $r['product_id'], $r['aantal'], $r['prijs'], $regelTotaal]);
                $pdo->prepare('UPDATE producten SET voorraad = voorraad - ? WHERE id = ?')->execute([$r['aantal'], $r['product_id']]);
            }
            $pdo->prepare('DELETE FROM winkelmand WHERE klant_id = ?')->execute([$klantId]);
            $punten = (int)floor($totaal * PUNTEN_PER_EURO);
            $pdo->prepare('UPDATE klanten SET baraka_punten = baraka_punten + ? WHERE id = ?')->execute([$punten, $klantId]);
            $pdo->prepare('INSERT INTO baraka_punten_transacties (klant_id, punten, type, bestelling_id, beschrijving) VALUES (?, ?, ?, ?, ?)')->execute([$klantId, $punten, 'verdiend', $bestellingId, 'Bestelling ' . $bestelnummer]);
            $pdo->commit();
            $_SESSION['flash_success'] = 'Bestelling ' . $bestelnummer . ' geplaatst. U ontvangt een bevestiging.';
            redirect('/mijn-bestellingen.php');
        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = 'Fout bij plaatsen bestelling. Probeer opnieuw.';
        }
    }
}

$totaal = 0;
foreach ($items as $i) {
    if ($i['productstatus'] === 'beschikbaar' && $i['voorraad'] >= $i['aantal']) {
        $totaal += $i['prijs'] * $i['aantal'];
    }
}

$pageTitle = 'Afrekenen';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>Afrekenen</h1>
    <?php foreach ($errors as $e): ?><p class="alert alert-error"><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
    <?php if (empty($items)): ?>
        <p>Winkelmand is leeg. <a href="<?= BASE_PATH ?>/winkel/">Naar winkel</a></p>
    <?php else: ?>
    <p><strong>Totaal: € <?= number_format($totaal, 2, ',', '.') ?></strong></p>
    <form method="post" class="form-card" style="max-width: 480px;">
        <label>Bezorgadres <select name="bezorgadres_id" required>
            <option value="">Kies adres</option>
            <?php foreach ($adressen as $a): ?>
                <option value="<?= (int)$a['id'] ?>" <?= ($_POST['bezorgadres_id'] ?? '') == $a['id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($a['straat'] . ' ' . $a['huisnummer'] . ', ' . $a['postcode'] . ' ' . $a['plaats']) ?><?= $a['is_standaard'] ? ' (standaard)' : '' ?>
                </option>
            <?php endforeach; ?>
        </select></label>
        <?php if (empty($adressen)): ?><p class="alert alert-error">Voeg eerst een bezorgadres toe in <a href="<?= BASE_PATH ?>/mijn-profiel.php">Mijn profiel</a>.</p><?php endif; ?>
        <label>Bezorgdatum <input type="date" name="bezorgdatum" value="<?= htmlspecialchars($_POST['bezorgdatum'] ?? '') ?>" min="<?= date('Y-m-d', strtotime('+1 day')) ?>" required></label>
        <label>Tijdvak <select name="bezorgtijdvak">
            <option value="09:00-12:00">09:00-12:00</option>
            <option value="12:00-15:00">12:00-15:00</option>
            <option value="15:00-18:00">15:00-18:00</option>
        </select></label>
        <button type="submit" class="btn btn-primary">Bestelling plaatsen</button>
        <a href="<?= BASE_PATH ?>/winkelmand.php" class="btn btn-outline">Terug</a>
    </form>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
