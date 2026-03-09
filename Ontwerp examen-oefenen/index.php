<?php
require_once __DIR__ . '/includes/bootstrap.php';

if (!isIngelogd()) {
    redirect('/winkel/');
}

$pdo = getDb();
$pageTitle = 'Dashboard - ' . APP_NAME;

if (isDirectie()) {
    $stmt = $pdo->query('SELECT COUNT(*) FROM bestellingen WHERE status != "geannuleerd" AND DATE(besteldatum) = CURDATE()');
    $bestellingen_vandaag = $stmt->fetchColumn();
    $stmt = $pdo->query('SELECT COUNT(*) FROM klanten');
    $aantal_klanten = $stmt->fetchColumn();
    $stmt = $pdo->query('SELECT COALESCE(SUM(totaalprijs), 0) FROM bestellingen WHERE status NOT IN ("geannuleerd") AND MONTH(besteldatum) = MONTH(CURDATE())');
    $omzet_maand = $stmt->fetchColumn();
} elseif (isMedewerker()) {
    $stmt = $pdo->query('SELECT COUNT(*) FROM bestellingen WHERE status = "nieuw"');
    $nieuwe_bestellingen = $stmt->fetchColumn();
    $stmt = $pdo->query('SELECT COUNT(*) FROM producten WHERE voorraad < 10 AND productstatus = "beschikbaar"');
    $lage_voorraad = $stmt->fetchColumn();
} else {
    $klantId = getGebruiker()['klant_id'];
    $stmt = $pdo->prepare('SELECT baraka_punten FROM klanten WHERE id = ?');
    $stmt->execute([$klantId]);
    $baraka_punten = $stmt->fetchColumn() ?: 0;
    $stmt = $pdo->prepare('SELECT COUNT(*) FROM bestellingen WHERE klant_id = ? AND status NOT IN ("geannuleerd")');
    $stmt->execute([$klantId]);
    $mijn_bestellingen = $stmt->fetchColumn();
}

require __DIR__ . '/includes/header.php';
?>

<div class="container dashboard">
    <?php if (isDirectie()): ?>
        <h1>Directie Dashboard</h1>
        <div class="card-grid">
            <div class="card"><h3>Bestellingen vandaag</h3><p class="big"><?= (int)$bestellingen_vandaag ?></p></div>
            <div class="card"><h3>Klanten</h3><p class="big"><?= (int)$aantal_klanten ?></p></div>
            <div class="card"><h3>Omzet deze maand</h3><p class="big">€ <?= number_format($omzet_maand, 2, ',', '.') ?></p></div>
        </div>
        <p><a href="<?= BASE_PATH ?>/rapportages/" class="btn btn-primary">Rapportages bekijken</a></p>
    <?php elseif (isMedewerker()): ?>
        <h1>Medewerker Dashboard</h1>
        <div class="card-grid">
            <div class="card"><h3>Nieuwe bestellingen</h3><p class="big"><?= (int)$nieuwe_bestellingen ?></p><a href="<?= BASE_PATH ?>/bestellingen/">Bekijken</a></div>
            <div class="card"><h3>Lage voorraad (&lt;10)</h3><p class="big"><?= (int)$lage_voorraad ?></p><a href="<?= BASE_PATH ?>/producten/">Producten</a></div>
        </div>
    <?php else: ?>
        <h1>Welkom bij <?= APP_NAME ?></h1>
        <div class="card-grid">
            <div class="card"><h3>Baraka punten</h3><p class="big"><?= (int)$baraka_punten ?></p><a href="<?= BASE_PATH ?>/baraka-mijn.php">Rewards bekijken</a></div>
            <div class="card"><h3>Mijn bestellingen</h3><p class="big"><?= (int)$mijn_bestellingen ?></p><a href="<?= BASE_PATH ?>/mijn-bestellingen.php">Bekijken</a></div>
        </div>
        <p><a href="<?= BASE_PATH ?>/winkel/" class="btn btn-primary">Boodschappen doen</a></p>
    <?php endif; ?>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
