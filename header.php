<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titre ?? APP_NAME) ?> — <?= APP_NAME ?></title>
    <link rel="stylesheet" href="<?= BASE_URL ?>/public/css/style.css">
</head>
<body>

<header class="site-header">
    <div class="header-inner">

        <?php if (!empty($_SESSION[SESSION_CLIENT])): ?>
            <!-- Client connecté : titre centré avec infos à droite -->
            <div class="header-spacer"></div>
            <h1 class="site-title"><?= APP_NAME ?></h1>
            <div class="header-client">
                🛒 <strong><?= htmlspecialchars($_SESSION[SESSION_CLIENT]['prenom']) ?></strong>
                &nbsp;|&nbsp; ⭐ <?= $_SESSION[SESSION_CLIENT]['points'] ?> pts
                &nbsp;|&nbsp;
                <a href="<?= BASE_URL ?>/index.php?controller=client&action=logout">Déconnexion</a>
            </div>
        <?php else: ?>
            <!-- Pas connecté : titre centré seul -->
            <h1 class="site-title site-title-center"><?= APP_NAME ?></h1>
        <?php endif; ?>

    </div>
</header>

<main class="main-content">

<?php
// Les messages flash sont affichés par chaque vue via page-inner
// (stockés en session, récupérés au prochain rendu)
?>
