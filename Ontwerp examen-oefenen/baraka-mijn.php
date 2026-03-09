<?php
require_once __DIR__ . '/includes/bootstrap.php';
vereisRol(ROL_KLANT);

$klantId = getGebruiker()['klant_id'];
$pdo = getDb();
$stmt = $pdo->prepare('SELECT baraka_punten FROM klanten WHERE id = ?');
$stmt->execute([$klantId]);
$punten = (int)($stmt->fetchColumn() ?: 0);

$stmt = $pdo->prepare('SELECT kb.*, ba.naam, ba.beschrijving, ba.type FROM klant_badges kb JOIN baraka_achievements ba ON kb.achievement_id = ba.id WHERE kb.klant_id = ? ORDER BY kb.behaald_op DESC');
$stmt->execute([$klantId]);
$badges = $stmt->fetchAll();

$stmt = $pdo->prepare('SELECT * FROM baraka_achievements WHERE actief = 1 AND type != "badge" ORDER BY naam');
$stmt->execute();
$beschikbare_beloningen = $stmt->fetchAll();

$pageTitle = 'Baraka Rewards';
require __DIR__ . '/includes/header.php';
?>
<div class="container">
    <h1>Baraka Rewards</h1>
    <div class="card">
        <h2>Uw punten</h2>
        <p class="big"><?= $punten ?></p>
        <p>Verdien punten bij elke bestelling (<?= PUNTEN_PER_EURO ?> punt per euro).</p>
    </div>
    <h2>Behaalde badges</h2>
    <?php if (empty($badges)): ?>
        <p>Nog geen badges behaald. Plaats bestellingen om badges te verdienen!</p>
    <?php else: ?>
    <div class="card-grid">
        <?php foreach ($badges as $b): ?>
        <div class="card">
            <h3><?= htmlspecialchars($b['naam']) ?></h3>
            <p><?= htmlspecialchars($b['beschrijving'] ?? '') ?></p>
            <p class="small">Behaald op <?= date('d-m-Y', strtotime($b['behaald_op'])) ?></p>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <h2>Beschikbare beloningen</h2>
    <p>Bij bepaalde mijlpalen ontgrendelt u beloningen zoals korting of gratis producten.</p>
    <ul>
        <?php foreach ($beschikbare_beloningen as $r): ?>
        <li><strong><?= htmlspecialchars($r['naam']) ?></strong>: <?= htmlspecialchars($r['beschrijving'] ?? $r['beloning_omschrijving'] ?? '') ?></li>
        <?php endforeach; ?>
    </ul>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
