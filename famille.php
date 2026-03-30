<!-- views/vente/famille.php -->
<div class="listbox-section">

    <h2>Bienvenue au supermarché 2.0</h2>
    <p class="sous-titre">Choix de la famille de produits</p>

    <form method="POST" action="<?= BASE_URL ?>/index.php?controller=vente&action=produit">
        <select name="id_famille" size="7" required>
            <?php foreach ($familles as $f): ?>
                <option value="<?= $f['id_famille'] ?>">
                    <?= htmlspecialchars($f['nom_famille']) ?>
                </option>
            <?php endforeach; ?>
            <?php if (empty($familles)): ?>
                <option disabled>Aucune famille disponible</option>
            <?php endif; ?>
        </select>

        <div class="actions-listbox">
            <a href="<?= BASE_URL ?>/index.php?controller=accueil"
               class="btn btn-secondaire">Retour</a>
            <button type="submit" class="btn btn-principal">Valider</button>
            <a href="<?= BASE_URL ?>/index.php?controller=accueil"
               class="btn btn-danger">Annuler</a>
        </div>
    </form>

</div>
