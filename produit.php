<!-- views/vente/produit.php -->
<div class="listbox-section">

    <h2>Bienvenue au supermarché 2.0</h2>
    <p class="sous-titre">Choix du produit — <?= htmlspecialchars($famille['nom_famille']) ?></p>

    <form method="POST" action="<?= BASE_URL ?>/index.php?controller=vente&action=quantite">
        <input type="hidden" name="id_famille" value="<?= $famille['id_famille'] ?>">

        <select name="id_produit" size="7" required>
            <?php foreach ($produits as $p): ?>
                <option value="<?= $p['id_produit'] ?>">
                    <?= htmlspecialchars($p['nom_produit']) ?>
                    — <?= number_format((float)$p['prix_ht'], 2, ',', ' ') ?> € HT
                </option>
            <?php endforeach; ?>
            <?php if (empty($produits)): ?>
                <option disabled>Aucun produit dans cette famille</option>
            <?php endif; ?>
        </select>

        <div class="actions-listbox">
            <a href="<?= BASE_URL ?>/index.php?controller=vente&action=famille"
               class="btn btn-secondaire">Retour</a>
            <button type="submit" class="btn btn-principal">Valider</button>
            <a href="<?= BASE_URL ?>/index.php?controller=accueil"
               class="btn btn-danger">Annuler</a>
        </div>
    </form>

</div>
