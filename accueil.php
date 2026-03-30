<!-- views/accueil.php -->

<!-- Section HERO pleine largeur -->
<div class="hero">
    <div class="hero-content">
        <h2 class="hero-titre">Bienvenue dans notre supermarché AutoDrive 2.0</h2>
        <p class="hero-sous-titre">Faites vos courses rapidement et facilement</p>
    </div>
</div>

<!-- Menu centré -->
<div class="page-inner">

<?php if (!empty($_SESSION['succes'])): ?>
    <div class="alert alert-succes"><?= htmlspecialchars($_SESSION['succes']) ?></div>
    <?php unset($_SESSION['succes']); ?>
<?php endif; ?>
<?php if (!empty($_SESSION['erreur'])): ?>
    <div class="alert alert-erreur"><?= htmlspecialchars($_SESSION['erreur']) ?></div>
    <?php unset($_SESSION['erreur']); ?>
<?php endif; ?>

<section class="accueil">
    <p class="sous-titre">Que souhaitez-vous faire ?</p>

    <nav class="menu-principal">

        <a href="<?= BASE_URL ?>/index.php?controller=vente&action=famille"
           class="btn btn-principal">
            🛒 Passer une commande
        </a>

        <?php if (!empty($client_connecte)): ?>
            <a href="<?= BASE_URL ?>/index.php?controller=client&action=compte"
               class="btn btn-secondaire">
                👤 Mon compte
            </a>
        <?php else: ?>
            <a href="<?= BASE_URL ?>/index.php?controller=client&action=login"
               class="btn btn-secondaire">
                🔑 Accéder à votre compte
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/index.php?controller=client&action=inscription"
           class="btn btn-secondaire">
            🎁 Inscrivez-vous et découvrez les avantages de la carte fidélité
        </a>

        <a href="<?= BASE_URL ?>/index.php?controller=admin&action=login"
           class="btn btn-admin">
            ⚙️ Gestion de la base de données
        </a>

    </nav>
</section>
</div><!-- /.page-inner -->
