<!-- views/client/inscription.php -->
<form method="POST" action="<?= BASE_URL ?>/index.php?controller=client&action=inscription"
      class="formulaire">

    <h2>Bienvenue au supermarché 2.0</h2>
    <h3 class="sous-titre">Inscription</h3>
    <p class="sous-titre">Veuillez saisir les informations vous concernant</p>

    <div class="champ">
        <label for="numero">Votre Numéro</label>
        <input type="text" id="numero"
               value="<?= $prochain_id ?>"
               readonly class="input-readonly">
    </div>

    <div class="champ">
        <label for="nom">Votre Nom <span class="obligatoire">*</span></label>
        <input type="text" id="nom" name="nom"
               value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>"
               required maxlength="100">
    </div>

    <div class="champ">
        <label for="prenom">Votre Prénom <span class="obligatoire">*</span></label>
        <input type="text" id="prenom" name="prenom"
               value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>"
               required maxlength="100">
    </div>

    <div class="champ">
        <label for="adresse">Votre Adresse</label>
        <input type="text" id="adresse" name="adresse"
               value="<?= htmlspecialchars($_POST['adresse'] ?? '') ?>"
               maxlength="255">
    </div>

    <div class="champ">
        <label for="ville">Votre Ville</label>
        <input type="text" id="ville" name="ville"
               value="<?= htmlspecialchars($_POST['ville'] ?? '') ?>"
               maxlength="100">
    </div>

    <div class="champ">
        <label for="code_postal">Votre Code Postal</label>
        <input type="text" id="code_postal" name="code_postal"
               value="<?= htmlspecialchars($_POST['code_postal'] ?? '') ?>"
               maxlength="10">
    </div>

    <div class="champ">
        <label for="mot_de_passe">Votre Mot de Passe <span class="obligatoire">*</span></label>
        <input type="password" id="mot_de_passe" name="mot_de_passe"
               required minlength="6">
    </div>

    <div class="champ">
        <label for="mot_de_passe_confirm">Confirmer MPD <span class="obligatoire">*</span></label>
        <input type="password" id="mot_de_passe_confirm" name="mot_de_passe_confirm"
               required minlength="6">
    </div>

    <div class="champ">
        <label for="date_naissance">Votre Date de Naissance</label>
        <input type="date" id="date_naissance" name="date_naissance"
               value="<?= htmlspecialchars($_POST['date_naissance'] ?? '') ?>">
    </div>

    <div class="champ">
        <label for="points">Vos Points</label>
        <input type="text" id="points" value="0" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label for="mot_magique">Votre Mot Magique <span class="obligatoire">*</span></label>
        <input type="text" id="mot_magique" name="mot_magique"
               value="<?= htmlspecialchars($_POST['mot_magique'] ?? '') ?>"
               required maxlength="100"
               placeholder="Choisissez un mot secret mémorable">
    </div>

    <div class="actions-form">
        <a href="<?= BASE_URL ?>/index.php?controller=accueil"
           class="btn btn-danger">Annuler</a>
        <button type="submit" class="btn btn-principal">Valider</button>
    </div>

</form>
