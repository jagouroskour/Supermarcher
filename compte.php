<!-- views/client/compte.php -->
<div class="formulaire compte-infos">

    <h2>Bienvenue au supermarché 2.0</h2>
    <h3 class="sous-titre">Mon Compte</h3>

    <div class="champ">
        <label>Votre Numéro</label>
        <input type="text" value="<?= $client['id_client'] ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Votre Nom</label>
        <input type="text" value="<?= htmlspecialchars($client['nom']) ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Votre Prénom</label>
        <input type="text" value="<?= htmlspecialchars($client['prenom']) ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Votre Adresse</label>
        <input type="text" value="<?= htmlspecialchars($client['adresse'] ?? '') ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Votre Ville</label>
        <input type="text" value="<?= htmlspecialchars($client['ville'] ?? '') ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Votre Code Postal</label>
        <input type="text" value="<?= htmlspecialchars($client['code_postal'] ?? '') ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Votre Date de Naissance</label>
        <input type="text" value="<?= htmlspecialchars($client['date_naissance'] ?? '') ?>" readonly class="input-readonly">
    </div>

    <div class="champ">
        <label>Vos Points de Fidélité</label>
        <input type="text" value="<?= $client['points'] ?>" readonly class="input-readonly points-highlight">
    </div>

    <div class="champ">
        <label>Votre Mot Magique</label>
        <input type="text" value="<?= htmlspecialchars($client['mot_magique'] ?? '') ?>" readonly class="input-readonly">
    </div>

    <div class="actions-form">
        <a href="<?= BASE_URL ?>/index.php?controller=client&action=modifier"
           class="btn btn-principal">Modifier mes informations</a>
        <a href="<?= BASE_URL ?>/index.php?controller=accueil"
           class="btn btn-secondaire">Retour à l'accueil</a>
        <a href="<?= BASE_URL ?>/index.php?controller=client&action=logout"
           class="btn btn-danger">Déconnexion</a>
    </div>

</div>
