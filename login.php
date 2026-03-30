<!-- views/admin/login.php -->
<section class="page-form">

    <h2>Bienvenue au supermarché 2.0</h2>
    <h3>Identification</h3>

    <form method="POST" action="<?= BASE_URL ?>/index.php?controller=admin&action=login"
          class="formulaire">

        <div class="form-group">
            <label for="nom_utilisateur">Votre nom d'utilisateur <span class="obligatoire">*</span></label>
            <input type="text" id="nom_utilisateur" name="nom_utilisateur"
                   value="<?= htmlspecialchars($nom ?? '') ?>"
                   required autofocus>
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Votre Mot de Passe <span class="obligatoire">*</span></label>
            <input type="password" id="mot_de_passe" name="mot_de_passe" required>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-admin">Valider</button>
            <a href="<?= BASE_URL ?>/index.php?controller=accueil"
               class="btn btn-danger">Annuler</a>
        </div>

        <!-- Étape 2 : mot magique affiché après vérification des credentials -->
        <?php if (!empty($etape2)): ?>
        <div class="mot-magique-section">
            <div class="form-group">
                <label for="mot_magique">Votre Mot Magique</label>
                <input type="text" id="mot_magique" name="mot_magique"
                       value="<?= htmlspecialchars($mot_magique ?? '') ?>"
                       readonly class="input-readonly input-magique">
            </div>
            <p class="info-magique">
                Le mot magique apparaît lorsque le nom et le mot de passe sont validés.
            </p>
        </div>
        <?php endif; ?>

    </form>

</section>
