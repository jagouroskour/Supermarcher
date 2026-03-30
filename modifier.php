<!-- views/client/modifier.php -->
<section class="page-form">

    <h2>Bienvenue au supermarché 2.0</h2>
    <h3>Modifier mes informations</h3>
    <p class="sous-titre">Veuillez modifier les informations vous concernant</p>

    <form method="POST" action="<?= BASE_URL ?>/index.php?controller=client&action=modifier"
          class="formulaire">

        <div class="form-group">
            <label>Votre Numéro</label>
            <input type="text" value="<?= $client['client_id'] ?>" readonly class="input-readonly">
        </div>

        <div class="form-group">
            <label for="nom">Votre Nom <span class="obligatoire">*</span></label>
            <input type="text" id="nom" name="nom"
                   value="<?= htmlspecialchars($client['nom']) ?>"
                   required maxlength="100">
        </div>

        <div class="form-group">
            <label for="prenom">Votre Prénom <span class="obligatoire">*</span></label>
            <input type="text" id="prenom" name="prenom"
                   value="<?= htmlspecialchars($client['prenom']) ?>"
                   required maxlength="100">
        </div>

        <div class="form-group">
            <label for="adresse">Votre Adresse</label>
            <input type="text" id="adresse" name="adresse"
                   value="<?= htmlspecialchars($client['adresse'] ?? '') ?>"
                   maxlength="255">
        </div>

        <div class="form-group">
            <label for="ville">Votre Ville</label>
            <input type="text" id="ville" name="ville"
                   value="<?= htmlspecialchars($client['ville'] ?? '') ?>"
                   maxlength="100">
        </div>

        <div class="form-group">
            <label for="code_postal">Votre Code Postal</label>
            <input type="text" id="code_postal" name="code_postal"
                   value="<?= htmlspecialchars($client['code_postal'] ?? '') ?>"
                   maxlength="10">
        </div>

        <div class="form-group">
            <label for="mot_de_passe">Nouveau Mot de Passe</label>
            <input type="password" id="mot_de_passe" name="mot_de_passe"
                   placeholder="Laisser vide pour ne pas changer">
        </div>

        <div class="form-group">
            <label for="mot_de_passe_confirm">Confirmer MPD</label>
            <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm"
                   placeholder="Confirmer le nouveau mot de passe">
        </div>

        <div class="form-group">
            <label for="date_naissance">Votre Date de Naissance</label>
            <input type="date" id="date_naissance" name="date_naissance"
                   value="<?= htmlspecialchars($client['date_naissance'] ?? '') ?>">
        </div>

        <div class="form-group">
            <label>Vos Points</label>
            <input type="text" value="<?= $client['points'] ?>" readonly class="input-readonly">
        </div>

        <div class="form-group">
            <label for="mot_magique">Votre Mot Magique <span class="obligatoire">*</span></label>
            <input type="text" id="mot_magique" name="mot_magique"
                   value="<?= htmlspecialchars($client['mot_magique'] ?? '') ?>"
                   required maxlength="100">
        </div>

        <div class="btn-group">
            <a href="<?= BASE_URL ?>/index.php?controller=client&action=compte"
               class="btn btn-danger">Annuler</a>
            <button type="submit" class="btn btn-principal">Valider</button>
        </div>

    </form>

</section>
