<!-- views/vente/quantite.php -->
<div class="fiche-produit">

    <h2>Bienvenue au supermarché 2.0</h2>
    <p class="sous-titre">Choix de la quantité</p>

    <form method="POST" action="<?= BASE_URL ?>/index.php?controller=vente&action=ajouterPanier">
        <input type="hidden" name="id_produit" value="<?= $produit['id_produit'] ?>">
        <input type="hidden" name="id_famille" value="<?= $idFamille ?>">

        <div class="produit-photo">
            <?php
            $photo = $produit['photo'] ?? 'default.jpg';
            $src   = BASE_URL . '/public/img/' . htmlspecialchars($photo);
            ?>
            <img src="<?= $src ?>"
                 alt="<?= htmlspecialchars($produit['nom_produit']) ?>"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="photo-placeholder" style="display:none">PHOTO</div>
        </div>

        <h4><?= htmlspecialchars($produit['nom_produit']) ?></h4>
        <p class="produit-famille"><?= htmlspecialchars($produit['nom_famille']) ?></p>

        <div class="form-group">
            <label>Prix HT</label>
            <input type="text"
                   value="<?= number_format((float)$produit['prix_ht'], 2, ',', ' ') ?> €"
                   readonly class="input-readonly">
        </div>

        <div class="form-group">
            <label for="quantite">Quantité <span class="obligatoire">*</span></label>
            <input type="number"
                   id="quantite"
                   name="quantite"
                   min="1"
                   value="1"
                   class="input-quantite"
                   required
                   autofocus>
        </div>

        <div class="actions-listbox">
            <a href="<?= BASE_URL ?>/index.php?controller=vente&action=produit&id_famille=<?= $idFamille ?>"
               class="btn btn-secondaire">Retour</a>
            <button type="submit" class="btn btn-principal">Valider</button>
            <a href="<?= BASE_URL ?>/index.php?controller=accueil"
               class="btn btn-danger">Annuler</a>
        </div>

    </form>

</div>
