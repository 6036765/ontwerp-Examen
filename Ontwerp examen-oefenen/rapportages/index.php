<?php
require_once __DIR__ . '/../includes/bootstrap.php';
vereisRol(ROL_DIRECTIE);
$pdo = getDb();
$maand = $_GET['maand'] ?? date('Y-m');
$pageTitle = 'Rapportages';
require __DIR__ . '/../includes/header.php';
?>
<div class="container">
    <h1>Rapportages</h1>
    <form method="get"><label>Maand <input type="month" name="maand" value="<?= htmlspecialchars($maand) ?>"></label><button type="submit" class="btn btn-primary">Toon</button></form>

    <h2>Maandoverzicht per categorie</h2>
    <?php
    $stmt = $pdo->prepare('SELECT c.naam, COUNT(DISTINCT b.id) AS bestellingen, COALESCE(SUM(br.totaalregel), 0) AS omzet FROM categorieen c LEFT JOIN producten p ON p.categorie_id = c.id LEFT JOIN bestelregels br ON br.product_id = p.id LEFT JOIN bestellingen b ON br.bestelling_id = b.id AND b.status != "geannuleerd" AND DATE_FORMAT(b.besteldatum, "%Y-%m") = ? GROUP BY c.id');
    $stmt->execute([$maand]);
    $rows = $stmt->fetchAll();
    ?>
    <table><thead><tr><th>Categorie</th><th>Bestellingen</th><th>Omzet</th></tr></thead><tbody>
    <?php foreach ($rows as $r): ?><tr><td><?= htmlspecialchars($r['naam']) ?></td><td><?= (int)$r['bestellingen'] ?></td><td>€ <?= number_format($r['omzet'], 2, ',', '.') ?></td></tr><?php endforeach; ?>
    </tbody></table>

    <h2>Populairste producten</h2>
    <?php
    $stmt = $pdo->prepare('SELECT p.productnaam, SUM(br.aantal) AS totaal FROM bestelregels br JOIN producten p ON br.product_id = p.id JOIN bestellingen b ON br.bestelling_id = b.id AND b.status != "geannuleerd" AND DATE_FORMAT(b.besteldatum, "%Y-%m") = ? GROUP BY p.id ORDER BY totaal DESC LIMIT 10');
    $stmt->execute([$maand]);
    $pop = $stmt->fetchAll();
    ?>
    <table><thead><tr><th>Product</th><th>Verkocht</th></tr></thead><tbody>
    <?php foreach ($pop as $r): ?><tr><td><?= htmlspecialchars($r['productnaam']) ?></td><td><?= (int)$r['totaal'] ?></td></tr><?php endforeach; ?>
    </tbody></table>

    <h2>Dagoverzicht bestellingen</h2>
    <?php $dag = $_GET['dag'] ?? date('Y-m-d'); ?>
    <form method="get"><input type="hidden" name="maand" value="<?= $maand ?>"><label>Dag <input type="date" name="dag" value="<?= $dag ?>"></label><button type="submit" class="btn btn-primary">Toon</button></form>
    <?php
    $stmt = $pdo->prepare('SELECT b.bestelnummer, k.voornaam, k.achternaam, b.bezorgtijdvak, b.totaalprijs, b.status FROM bestellingen b JOIN klanten k ON b.klant_id = k.id WHERE DATE(b.bezorgdatum) = ? AND b.status NOT IN ("geannuleerd")');
    $stmt->execute([$dag]);
    $dagBest = $stmt->fetchAll();
    ?>
    <table><thead><tr><th>Bestelnummer</th><th>Klant</th><th>Tijdvak</th><th>Totaal</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($dagBest as $b): ?><tr><td><?= htmlspecialchars($b['bestelnummer']) ?></td><td><?= htmlspecialchars($b['voornaam'] . ' ' . $b['achternaam']) ?></td><td><?= htmlspecialchars($b['bezorgtijdvak'] ?? '-') ?></td><td>€ <?= number_format($b['totaalprijs'], 2, ',', '.') ?></td><td><?= $b['status'] ?></td></tr><?php endforeach; ?>
    </tbody></table>

    <h2>Voorraad</h2>
    <?php $stmt = $pdo->query('SELECT productnaam, productnummer, voorraad, productstatus FROM producten ORDER BY voorraad ASC'); $voor = $stmt->fetchAll(); ?>
    <table><thead><tr><th>Product</th><th>Voorraad</th><th>Status</th></tr></thead><tbody>
    <?php foreach ($voor as $r): ?><tr><td><?= htmlspecialchars($r['productnaam']) ?></td><td><?= (int)$r['voorraad'] ?></td><td><?= $r['productstatus'] ?></td></tr><?php endforeach; ?>
    </tbody></table>

    <h2>Terugkerende klanten</h2>
    <?php $stmt = $pdo->query('SELECT k.voornaam, k.achternaam, COUNT(b.id) AS bestellingen FROM klanten k JOIN bestellingen b ON b.klant_id = k.id AND b.status != "geannuleerd" GROUP BY k.id HAVING bestellingen >= 2 ORDER BY bestellingen DESC LIMIT 20'); $terug = $stmt->fetchAll(); ?>
    <table><thead><tr><th>Klant</th><th>Bestellingen</th></tr></thead><tbody>
    <?php foreach ($terug as $r): ?><tr><td><?= htmlspecialchars($r['voornaam'] . ' ' . $r['achternaam']) ?></td><td><?= (int)$r['bestellingen'] ?></td></tr><?php endforeach; ?>
    </tbody></table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
