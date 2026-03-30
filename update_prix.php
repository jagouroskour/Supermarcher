<!-- views/admin/update_prix.php -->
<section class="page-admin">

    <h2>Gestion de la base de données</h2>
    <h3>Mise à jour des prix</h3>

    <!-- Choix de la famille -->
    <form method="GET" action="<?= BASE_URL ?>/index.php" class="formulaire">
        <input type="hidden" name="controller" value="admin">
        <input type="hidden" name="action" value="updatePrix">

        <div class="form-group">
            <label for="id_famille">Sélectionner une famille :</label>
            <select name="id_famille" id="id_famille" class="listbox" size="5"
                    onchange="this.form.submit()">
                <option value="0">-- Choisir --</option>
                <?php foreach ($familles as $f): ?>
                    <option value="<?= $f['id_famille'] ?>"
                        <?= $f['id_famille'] == $idFamille ? 'selected' : '' ?>>
                        <?= htmlspecialchars($f['nom_famille']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
    </form>

    <?php if (!empty($produits)): ?>
        <table class="table-admin">
            <thead>
                <tr>
                    <th>Produit</th>
                    <th>Prix HT actuel</th>
                    <th>Nouveau Prix HT</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($produits as $p): ?>
                    <tr>
                        <td><?= htmlspecialchars($p['nom_produit']) ?></td>
                        <td><?= number_format((float)$p['prix_ht'], 2, ',', ' ') ?> €</td>
                        <td>
                            <form method="POST"
                                  action="<?= BASE_URL ?>/index.php?controller=admin&action=saveUpdatePrix">
                                <input type="hidden" name="id_produit" value="<?= $p['id_produit'] ?>">
                                <input type="hidden" name="id_famille" value="<?= $idFamille ?>">
                                <input type="number" name="prix_ht"
                                       value="<?= number_format((float)$p['prix_ht'], 2, '.', '') ?>"
                                       step="0.01" min="0.01"
                                       class="input-prix" required>
                        </td>
                        <td>
                                <button type="submit" class="btn btn-admin btn-sm">Mettre à jour</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php elseif ($idFamille > 0): ?>
        <p>Aucun produit actif dans cette famille.</p>
    <?php endif; ?>

    <div class="btn-group" style="margin-top:2rem">
        <a href="<?= BASE_URL ?>/index.php?controller=admin&action=dashboard"
           class="btn btn-secondaire">Retour au tableau de bord</a>
    </div>

</section>
