<?php
if (!isset($pageTitle)) $pageTitle = APP_NAME;
$user = getGebruiker();
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= BASE_PATH ?>/assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a href="<?= BASE_PATH ?>/index.php" class="logo"><?= APP_NAME ?></a>
        <nav class="nav-main">
            <?php if (isIngelogd()): ?>
                <?php if (isDirectie()): ?>
                    <a href="<?= BASE_PATH ?>/index.php">Dashboard</a>
                    <a href="<?= BASE_PATH ?>/leveranciers/">Leveranciers</a>
                    <a href="<?= BASE_PATH ?>/producten/">Producten</a>
                    <a href="<?= BASE_PATH ?>/bestellingen/">Bestellingen</a>
                    <a href="<?= BASE_PATH ?>/klanten/">Klanten</a>
                    <a href="<?= BASE_PATH ?>/rapportages/">Rapportages</a>
                    <a href="<?= BASE_PATH ?>/baraka/">Baraka Rewards</a>
                    <a href="<?= BASE_PATH ?>/medewerkers/">Medewerkers</a>
                <?php elseif (isMedewerker()): ?>
                    <a href="<?= BASE_PATH ?>/index.php">Dashboard</a>
                    <a href="<?= BASE_PATH ?>/producten/">Producten</a>
                    <a href="<?= BASE_PATH ?>/bestellingen/">Bestellingen</a>
                    <a href="<?= BASE_PATH ?>/klanten/">Klanten</a>
                    <a href="<?= BASE_PATH ?>/leveranciers/">Leveranciers</a>
                <?php else: ?>
                    <a href="<?= BASE_PATH ?>/index.php">Home</a>
                    <a href="<?= BASE_PATH ?>/winkel/">Winkel</a>
                    <a href="<?= BASE_PATH ?>/winkelmand.php">Winkelmand</a>
                    <a href="<?= BASE_PATH ?>/mijn-bestellingen.php">Mijn bestellingen</a>
                    <a href="<?= BASE_PATH ?>/mijn-profiel.php">Mijn profiel</a>
                    <a href="<?= BASE_PATH ?>/baraka-mijn.php">Baraka Rewards</a>
                <?php endif; ?>
                <span class="user"><?= htmlspecialchars($user['email']) ?> (<?= $user['rol'] ?>)</span>
                <a href="<?= BASE_PATH ?>/wachtwoord-wijzigen.php" class="btn btn-outline">Wachtwoord</a>
                <a href="<?= BASE_PATH ?>/logout.php" class="btn btn-outline">Uitloggen</a>
            <?php else: ?>
                <a href="<?= BASE_PATH ?>/winkel/">Winkel</a>
                <a href="<?= BASE_PATH ?>/login.php">Inloggen</a>
                <a href="<?= BASE_PATH ?>/registreren.php">Registreren</a>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="main-content">
    <?php if ($msg = flash('flash_success')): ?>
        <div class="alert alert-success"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = flash('flash_error')): ?>
        <div class="alert alert-error"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>
