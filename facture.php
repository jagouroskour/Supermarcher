<!-- views/vente/facture.php -->
<section class="page-facture">

    <h2>Bienvenue au supermarché 2.0</h2>
    <h3>Facture :</h3>

    <div class="facture-wrapper">

        <!-- En-tête -->
        <div class="facture-entete">
            <div class="facture-meta">
                <p><strong>Numéro facture :</strong> <?= $idCommande ?></p>
                <p><strong>Numéro client :</strong>
                    <?= !empty($facture['id_client']) ? htmlspecialchars($facture['id_client']) : '—' ?></p>
                <p><strong>Points client :</strong>
                    <?= !empty($facture['points']) ? htmlspecialchars($facture['points']) : '0' ?></p>
                <p><strong>Date facture :</strong>
                    <?= !empty($facture['date_commande'])
                        ? date('d/m/Y', strtotime($facture['date_commande']))
                        : date('d/m/Y') ?></p>
            </div>
            <div class="facture-shop">
                <strong><?= SHOP_NAME ?></strong><br>
                <?= SHOP_ADDR ?><br>
                <?= SHOP_CP ?> <?= SHOP_VILLE ?>
            </div>
        </div>

        <!-- Tableau des lignes -->
        <table class="table-facture">
            <thead>
                <tr>
                    <th>Nom du produit</th>
                    <th>Quantité</th>
                    <th>Prix HT unitaire</th>
                    <th>Prix Total HT</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($lignes)): ?>
                    <tr>
                        <td colspan="5" class="text-center">Aucun produit dans la commande.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($lignes as $ligne): ?>
                        <tr>
                            <td><?= htmlspecialchars($ligne['nom_produit']) ?></td>
                            <td><?= $ligne['quantite'] ?></td>
                            <td><?= number_format((float)$ligne['prix_ht_unit'], 2, ',', ' ') ?> €</td>
                            <td><?= number_format((float)$ligne['total_ht'], 2, ',', ' ') ?> €</td>
                            <td>
                                <form method="POST"
                                      action="<?= BASE_URL ?>/index.php?controller=vente&action=annulerProduit"
                                      onsubmit="return confirm('Supprimer ce produit ?')">
                                    <input type="hidden" name="id_ligne" value="<?= $ligne['id_ligne'] ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Annuler</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>

        <!-- Totaux -->
        <div class="facture-totaux">
            <table>
                <tr>
                    <td>Total Hors taxes</td>
                    <td><?= number_format($totalHt, 2, ',', ' ') ?> €</td>
                </tr>
                <tr>
                    <td>T V A</td>
                    <td><?= number_format($totalTva, 2, ',', ' ') ?> €</td>
                </tr>
                <tr class="total-ttc">
                    <td><strong>Total TTC</strong></td>
                    <td><strong><?= number_format($totalTtc, 2, ',', ' ') ?> €</strong></td>
                </tr>
            </table>
        </div>

        <p class="facture-merci">
            Le supermarché Trouvetout vous remercie et vous souhaite bonne journée
        </p>

        <!-- Boutons d'action -->
        <div class="facture-actions">

            <a href="<?= BASE_URL ?>/index.php?controller=vente&action=produit&id_famille=<?= $idFamille ?>"
               class="btn btn-secondaire">Autre Produit</a>

            <a href="<?= BASE_URL ?>/index.php?controller=vente&action=famille"
               class="btn btn-secondaire">Autre Famille</a>

            <form method="POST"
                  action="<?= BASE_URL ?>/index.php?controller=vente&action=annulerCommande"
                  style="display:inline"
                  onsubmit="return confirm('Annuler toute la commande ?')">
                <button type="submit" class="btn btn-danger">Annuler la commande</button>
            </form>

            <?php if (!empty($lignes)): ?>
                <form method="POST"
                      action="<?= BASE_URL ?>/index.php?controller=vente&action=valider"
                      style="display:inline">
                    <button type="submit" class="btn btn-principal">Valider</button>
                </form>

                <a href="javascript:window.print()" class="btn btn-admin">Imprimer</a>
            <?php endif; ?>

        </div>

    </div>

</section>
