<!-- views/404.php -->
<?php
require_once VIEW_PATH . 'layout/header.php';
?>
<section class="erreur-404">
    <h2>Page introuvable</h2>
    <p>La page que vous recherchez n'existe pas.</p>
    <a href="<?= BASE_URL ?>/index.php" class="btn btn-principal">Retour à l'accueil</a>
</section>
<?php
require_once VIEW_PATH . 'layout/footer.php';
?>
