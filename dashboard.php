<!-- views/admin/dashboard.php -->
<section class="page-admin">

    <h2>Bienvenue au supermarché 2.0</h2>
    <h3>Gestion de la base de données</h3>

    <p class="admin-bienvenue">
        Connecté en tant que : <strong><?= htmlspecialchars($admin['nom_utilisateur']) ?></strong>
        &nbsp;|&nbsp; Rôle : <strong><?= htmlspecialchars($admin['role']) ?></strong>
    </p>

    <nav class="menu-admin">

        <?php if (in_array($admin['role'], ['update_prix', 'super_admin'])): ?>
            <a href="<?= BASE_URL ?>/index.php?controller=admin&action=updatePrix"
               class="btn btn-admin">
                Mettre à jour les prix
            </a>
        <?php endif; ?>

        <?php if (in_array($admin['role'], ['new_prod', 'super_admin'])): ?>
            <a href="<?= BASE_URL ?>/index.php?controller=admin&action=nouveauProduit"
               class="btn btn-admin">
                Enregistrer un nouveau produit
            </a>
        <?php endif; ?>

        <?php if (in_array($admin['role'], ['delete_prod', 'super_admin'])): ?>
            <a href="<?= BASE_URL ?>/index.php?controller=admin&action=supprimerProduit"
               class="btn btn-admin">
                Supprimer un produit
            </a>
        <?php endif; ?>

        <a href="<?= BASE_URL ?>/index.php?controller=admin&action=logout"
           class="btn btn-danger">
            Déconnexion
        </a>

    </nav>

</section>
