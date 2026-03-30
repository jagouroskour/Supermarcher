<?php
// ============================================================
//  controllers/ClientController.php
// ============================================================

class ClientController extends Controller
{
    private ClientModel $clientModel;

    public function __construct()
    {
        $this->clientModel = new ClientModel();
    }

    // ----------------------------------------------------------
    //  Inscription
    // ----------------------------------------------------------
    public function inscription(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->enregistrer();
            return;
        }

        $this->render('client/inscription', [
            'titre'       => 'Inscription',
            'prochain_id' => $this->clientModel->getNextId(),
        ]);
    }

    private function enregistrer(): void
    {
        $nom        = $this->clean($_POST['nom']               ?? '');
        $prenom     = $this->clean($_POST['prenom']            ?? '');
        $adresse    = $this->clean($_POST['adresse']           ?? '');
        $ville      = $this->clean($_POST['ville']             ?? '');
        $cp         = $this->clean($_POST['code_postal']       ?? '');
        $mdp        = $_POST['mot_de_passe']                   ?? '';
        $mdpConfirm = $_POST['mot_de_passe_confirm']           ?? '';
        $ddn        = $this->clean($_POST['date_naissance']    ?? '');
        $magique    = $this->clean($_POST['mot_magique']       ?? '');

        if ($nom === '' || $prenom === '' || $mdp === '' || $magique === '') {
            $_SESSION['erreur'] = 'Nom, prénom, mot de passe et mot magique sont obligatoires.';
            $this->redirect('index.php?controller=client&action=inscription');
        }

        if ($mdp !== $mdpConfirm) {
            $_SESSION['erreur'] = 'Les mots de passe ne correspondent pas.';
            $this->redirect('index.php?controller=client&action=inscription');
        }

        if (strlen($mdp) < 6) {
            $_SESSION['erreur'] = 'Le mot de passe doit contenir au moins 6 caractères.';
            $this->redirect('index.php?controller=client&action=inscription');
        }

        if ($this->clientModel->findByNom($nom)) {
            $_SESSION['erreur'] = 'Ce nom est déjà utilisé.';
            $this->redirect('index.php?controller=client&action=inscription');
        }

        $hash = password_hash($mdp . PEPPER, PASSWORD_DEFAULT);

        $id = $this->clientModel->insert([
            'nom'            => $nom,
            'prenom'         => $prenom,
            'adresse'        => $adresse,
            'ville'          => $ville,
            'code_postal'    => $cp,
            'date_naissance' => $ddn ?: null,
            'mot_de_passe'   => $hash,
            'mot_magique'    => $magique,
        ]);

        $_SESSION['succes'] = "Inscription réussie ! Votre numéro client est : {$id}";
        $this->redirect('index.php?controller=client&action=login');
    }

    // ----------------------------------------------------------
    //  Login — 2 étapes avec mot magique
    // ----------------------------------------------------------
    public function login(): void
    {
        if (!empty($_SESSION[SESSION_CLIENT])) {
            $this->redirect('index.php?controller=client&action=compte');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nom = $this->clean($_POST['nom'] ?? '');
            $mdp = $_POST['mot_de_passe'] ?? '';

            $client = $this->clientModel->findByNom($nom);

            if ($client && password_verify($mdp . PEPPER, $client['mot_de_passe'])) {

                // Étape 1 : credentials OK → afficher le mot magique
                if (empty($_POST['mot_magique'])) {
                    $this->render('client/login', [
                        'titre'      => 'Connexion',
                        'nom'        => $nom,
                        'mot_magique'=> $client['mot_magique'],
                        'etape2'     => true,
                    ]);
                    return;
                }

                // Étape 2 : vérification du mot magique
                if ($this->clean($_POST['mot_magique']) !== $client['mot_magique']) {
                    $_SESSION['erreur'] = 'Mot magique incorrect.';
                    $this->redirect('index.php?controller=client&action=login');
                }

                // Connexion réussie
                $_SESSION[SESSION_CLIENT] = [
                    'id_client' => $client['id_client'],
                    'nom'       => $client['nom'],
                    'prenom'    => $client['prenom'],
                    'points'    => $client['points'],
                ];

                // Lier la commande en cours au client
                if (!empty($_SESSION['commande_id'])) {
                    (new FactureModel())->setClient(
                        (int) $_SESSION['commande_id'],
                        (int) $client['id_client']
                    );
                }

                $_SESSION['succes'] = 'Bienvenue, ' . htmlspecialchars($client['prenom']) . ' !';
                $this->redirect('index.php?controller=accueil');

            } else {
                $_SESSION['erreur'] = 'Nom ou mot de passe incorrect.';
            }
        }

        $this->render('client/login', [
            'titre'  => 'Connexion',
            'etape2' => false,
        ]);
    }

    // ----------------------------------------------------------
    //  Mon compte
    // ----------------------------------------------------------
    public function compte(): void
    {
        $this->requireClient();
        $idClient = (int) $_SESSION[SESSION_CLIENT]['id_client'];
        $client   = $this->clientModel->findById($idClient);

        $this->render('client/compte', [
            'titre'  => 'Mon compte',
            'client' => $client,
        ]);
    }

    // ----------------------------------------------------------
    //  Modifier son compte
    // ----------------------------------------------------------
    public function modifier(): void
    {
        $this->requireClient();
        $idClient = (int) $_SESSION[SESSION_CLIENT]['id_client'];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nom        = $this->clean($_POST['nom']               ?? '');
            $prenom     = $this->clean($_POST['prenom']            ?? '');
            $adresse    = $this->clean($_POST['adresse']           ?? '');
            $ville      = $this->clean($_POST['ville']             ?? '');
            $cp         = $this->clean($_POST['code_postal']       ?? '');
            $mdp        = $_POST['mot_de_passe']                   ?? '';
            $mdpConfirm = $_POST['mot_de_passe_confirm']           ?? '';
            $ddn        = $this->clean($_POST['date_naissance']    ?? '');
            $magique    = $this->clean($_POST['mot_magique']       ?? '');

            if ($nom === '' || $prenom === '') {
                $_SESSION['erreur'] = 'Nom et prénom sont obligatoires.';
                $this->redirect('index.php?controller=client&action=modifier');
            }

            if ($mdp !== '' && $mdp !== $mdpConfirm) {
                $_SESSION['erreur'] = 'Les mots de passe ne correspondent pas.';
                $this->redirect('index.php?controller=client&action=modifier');
            }

            if ($mdp === '') {
                $current = $this->clientModel->findById($idClient);
                $hash    = $current['mot_de_passe'];
            } else {
                if (strlen($mdp) < 6) {
                    $_SESSION['erreur'] = 'Le mot de passe doit contenir au moins 6 caractères.';
                    $this->redirect('index.php?controller=client&action=modifier');
                }
                $hash = password_hash($mdp . PEPPER, PASSWORD_DEFAULT);
            }

            $this->clientModel->update($idClient, [
                'nom'            => $nom,
                'prenom'         => $prenom,
                'adresse'        => $adresse,
                'ville'          => $ville,
                'code_postal'    => $cp,
                'date_naissance' => $ddn ?: null,
                'mot_de_passe'   => $hash,
                'mot_magique'    => $magique,
            ]);

            $_SESSION[SESSION_CLIENT]['nom']    = $nom;
            $_SESSION[SESSION_CLIENT]['prenom'] = $prenom;

            $_SESSION['succes'] = 'Vos informations ont été mises à jour.';
            $this->redirect('index.php?controller=client&action=compte');
        }

        $client = $this->clientModel->findById($idClient);
        $this->render('client/modifier', [
            'titre'  => 'Modifier mon compte',
            'client' => $client,
        ]);
    }

    // ----------------------------------------------------------
    //  Déconnexion
    // ----------------------------------------------------------
    public function logout(): void
    {
        unset($_SESSION[SESSION_CLIENT]);
        $_SESSION['succes'] = 'Vous êtes déconnecté.';
        $this->redirect('index.php?controller=accueil');
    }
}
