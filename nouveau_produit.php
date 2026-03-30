<!-- views/admin/nouveau_produit.php -->
<section class="page-admin">

    <h2>Gestion de la base de données</h2>
    <h3>Enregistrer un nouveau produit</h3>

    <form method="POST"
          action="<?= BASE_URL ?>/index.php?controller=admin&action=saveNouveauProduit"
          enctype="multipart/form-data"
          class="formulaire">

        <div class="form-group">
            <label for="id_famille">Famille <span class="obligatoire">*</span></label>
            <select name="id_famille" id="id_famille" required>
                <option value="">-- Choisir une famille --</option>
                <?php foreach ($familles as $f): ?>
                    <option value="<?= $f['id_famille'] ?>">
                        <?= htmlspecialchars($f['nom_famille']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label for="nom_produit">Nom du produit <span class="obligatoire">*</span></label>
            <input type="text" id="nom_produit" name="nom_produit"
                   value="<?= htmlspecialchars($_POST['nom_produit'] ?? '') ?>"
                   required maxlength="100">
        </div>

        <div class="form-group">
            <label for="prix_ht">Prix HT (€) <span class="obligatoire">*</span></label>
            <input type="number" id="prix_ht" name="prix_ht"
                   value="<?= htmlspecialchars($_POST['prix_ht'] ?? '') ?>"
                   step="0.01" min="0.01" required>
        </div>

        <div class="form-group">
            <label for="tva">Taux TVA (%)</label>
            <select name="tva" id="tva">
                <option value="5.5"
                    <?= (($_POST['tva'] ?? '5.5') == '5.5') ? 'selected' : '' ?>>
                    5,5 % (alimentation, surgelés, fruits &amp; légumes)
                </option>
                <option value="20"
                    <?= (($_POST['tva'] ?? '') == '20') ? 'selected' : '' ?>>
                    20 % (hygiène, alcool, sodas)
                </option>
            </select>
        </div>

        <div class="form-group">
            <label for="stock">Stock initial</label>
            <input type="number" id="stock" name="stock"
                   value="<?= htmlspecialchars($_POST['stock'] ?? '0') ?>"
                   min="0">
        </div>

        <div class="form-group">
            <label for="photo_fichier">Photo du produit</label>
            <input type="file" id="photo_fichier" name="photo_fichier"
                   accept="image/*">
            <small>Formats acceptés : JPG, PNG, GIF, WEBP. Laisser vide pour photo par défaut.</small>
        </div>

        <div class="btn-group">
            <a href="<?= BASE_URL ?>/index.php?controller=admin&action=dashboard"
               class="btn btn-danger">Annuler</a>
            <button type="submit" class="btn btn-admin">Enregistrer</button>
        </div>

    </form>

</section>
