<?php
// ============================================================
//  controllers/AdminController.php
// ============================================================

class AdminController extends Controller
{
    private AdminModel   $adminModel;
    private FamilleModel $familleModel;
    private ProduitModel $produitModel;

    public function __construct()
    {
        $this->adminModel   = new AdminModel();
        $this->familleModel = new FamilleModel();
        $this->produitModel = new ProduitModel();
    }

    // ----------------------------------------------------------
    //  Login admin
    // ----------------------------------------------------------
    public function login(): void
    {
        if (!empty($_SESSION[SESSION_ADMIN])) {
            $this->redirect('index.php?controller=admin&action=dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nom = $this->clean($_POST['nom_utilisateur'] ?? '');
            $mdp = $_POST['mot_de_passe'] ?? '';

            $admin = $this->adminModel->findByNom($nom);

            if ($admin && password_verify($mdp . PEPPER, $admin['mot_de_passe'])) {

                // Étape 1 : afficher le mot magique
                if (empty($_POST['mot_magique'])) {
                    $this->render('admin/login', [
                        'titre'       => 'Identification Admin',
                        'nom'         => $nom,
                        'mot_magique' => $admin['mot_magique'],
                        'etape2'      => true,
                    ]);
                    return;
                }

                // Étape 2 : vérification mot magique
                if ($this->clean($_POST['mot_magique']) !== $admin['mot_magique']) {
                    $_SESSION['erreur'] = 'Mot magique incorrect.';
                    $this->redirect('index.php?controller=admin&action=login');
                }

                $_SESSION[SESSION_ADMIN] = [
                    'id_admin'       => $admin['id_admin'],
                    'nom_utilisateur'=> $admin['nom_utilisateur'],
                    'role'           => $admin['role'],
                ];

                $this->redirect('index.php?controller=admin&action=dashboard');

            } else {
                $_SESSION['erreur'] = 'Identifiants incorrects.';
            }
        }

        $this->render('admin/login', [
            'titre'  => 'Identification Admin',
            'etape2' => false,
        ]);
    }

    // ----------------------------------------------------------
    //  Dashboard
    // ----------------------------------------------------------
    public function dashboard(): void
    {
        $this->requireAdmin();
        $this->render('admin/dashboard', [
            'titre' => 'Gestion de la base de données',
            'admin' => $_SESSION[SESSION_ADMIN],
        ]);
    }

    // ----------------------------------------------------------
    //  Mise à jour des prix (Mme Justepris)
    // ----------------------------------------------------------
    public function updatePrix(): void
    {
        $this->requireRole('update_prix');

        $idFamille = (int) ($_GET['id_famille'] ?? 0);
        $produits  = $idFamille > 0 ? $this->produitModel->findByFamille($idFamille) : [];

        $this->render('admin/update_prix', [
            'titre'     => 'Mise à jour des prix',
            'familles'  => $this->familleModel->findAll(),
            'produits'  => $produits,
            'idFamille' => $idFamille,
        ]);
    }

    public function saveUpdatePrix(): void
    {
        $this->requireRole('update_prix');

        $idProduit = (int) ($_POST['id_produit'] ?? 0);
        $prixHt    = (float) str_replace(',', '.', $_POST['prix_ht'] ?? '0');
        $idFamille = (int) ($_POST['id_famille'] ?? 0);

        if ($idProduit > 0 && $prixHt > 0) {
            $this->produitModel->updatePrix($idProduit, $prixHt);
            $_SESSION['succes'] = 'Prix mis à jour avec succès.';
        } else {
            $_SESSION['erreur'] = 'Données invalides.';
        }

        $this->redirect('index.php?controller=admin&action=updatePrix&id_famille=' . $idFamille);
    }

    // ----------------------------------------------------------
    //  Nouveau produit (M. Newprod)
    // ----------------------------------------------------------
    public function nouveauProduit(): void
    {
        $this->requireRole('new_prod');

        $this->render('admin/nouveau_produit', [
            'titre'    => 'Nouveau produit',
            'familles' => $this->familleModel->findAll(),
        ]);
    }

    public function saveNouveauProduit(): void
    {
        $this->requireRole('new_prod');

        $nom       = $this->clean($_POST['nom_produit'] ?? '');
        $prixHt    = (float) str_replace(',', '.', $_POST['prix_ht']  ?? '0');
        $tva       = (float) ($_POST['tva']             ?? TVA_REDUIT);
        $idFamille = (int) ($_POST['id_famille']        ?? 0);
        $stock     = (int) ($_POST['stock']             ?? 0);

        if ($nom === '' || $prixHt <= 0 || $idFamille === 0) {
            $_SESSION['erreur'] = 'Nom, prix et famille sont obligatoires.';
            $this->redirect('index.php?controller=admin&action=nouveauProduit');
        }

        $photo = 'default.jpg';

        // Upload d'image
        if (!empty($_FILES['photo_fichier']['name'])) {
            $ext     = strtolower(pathinfo($_FILES['photo_fichier']['name'], PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
            if (in_array($ext, $allowed)) {
                $nomFichier  = uniqid('prod_') . '.' . $ext;
                $destination = BASE_PATH . '/public/img/' . $nomFichier;
                if (move_uploaded_file($_FILES['photo_fichier']['tmp_name'], $destination)) {
                    $photo = $nomFichier;
                }
            }
        }

        $this->produitModel->insert([
            'id_famille'  => $idFamille,
            'nom_produit' => $nom,
            'prix_ht'     => $prixHt,
            'tva'         => $tva,
            'photo'       => $photo,
            'stock'       => $stock,
        ]);

        $_SESSION['succes'] = "Produit « {$nom} » ajouté avec succès.";
        $this->redirect('index.php?controller=admin&action=dashboard');
    }

    // ----------------------------------------------------------
    //  Supprimer un produit (M. Suppression)
    // ----------------------------------------------------------
    public function supprimerProduit(): void
    {
        $this->requireRole('delete_prod');

        $idFamille = (int) ($_GET['id_famille'] ?? 0);
        $produits  = $idFamille > 0 ? $this->produitModel->findByFamille($idFamille) : [];

        $this->render('admin/supprimer_produit', [
            'titre'     => 'Supprimer un produit',
            'familles'  => $this->familleModel->findAll(),
            'produits'  => $produits,
            'idFamille' => $idFamille,
        ]);
    }

    public function saveSupprimerProduit(): void
    {
        $this->requireRole('delete_prod');

        $idProduit = (int) ($_POST['id_produit'] ?? 0);
        $idFamille = (int) ($_POST['id_famille'] ?? 0);

        if ($idProduit > 0) {
            $this->produitModel->delete($idProduit);
            $_SESSION['succes'] = 'Produit désactivé avec succès.';
        } else {
            $_SESSION['erreur'] = 'Veuillez sélectionner un produit.';
        }

        $this->redirect('index.php?controller=admin&action=supprimerProduit&id_famille=' . $idFamille);
    }

    // ----------------------------------------------------------
    //  Déconnexion admin
    // ----------------------------------------------------------
    public function logout(): void
    {
        unset($_SESSION[SESSION_ADMIN]);
        $_SESSION['succes'] = 'Déconnexion effectuée.';
        $this->redirect('index.php?controller=accueil');
    }
}
