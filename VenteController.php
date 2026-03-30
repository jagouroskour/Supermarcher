<?php
// ============================================================
//  controllers/VenteController.php
//  Parcours d'achat : famille → produit → quantité → facture
// ============================================================

class VenteController extends Controller
{
    private FamilleModel $familleModel;
    private ProduitModel $produitModel;
    private FactureModel $factureModel;

    public function __construct()
    {
        $this->familleModel = new FamilleModel();
        $this->produitModel = new ProduitModel();
        $this->factureModel = new FactureModel();
    }

    // ----------------------------------------------------------
    //  ÉTAPE 1 : Choix de la famille
    // ----------------------------------------------------------
    public function famille(): void
    {
        $familles = $this->familleModel->findAll();
        $this->render('vente/famille', [
            'titre'    => 'Choix de la famille',
            'familles' => $familles,
        ]);
    }

    // ----------------------------------------------------------
    //  ÉTAPE 2 : Choix du produit
    // ----------------------------------------------------------
    public function produit(): void
    {
        $idFamille = (int) ($_POST['id_famille'] ?? $_GET['id_famille'] ?? 0);

        if ($idFamille === 0) {
            $this->redirect('index.php?controller=vente&action=famille');
        }

        $famille  = $this->familleModel->findById($idFamille);
        $produits = $this->produitModel->findByFamille($idFamille);

        if (!$famille) {
            $_SESSION['erreur'] = 'Famille introuvable.';
            $this->redirect('index.php?controller=vente&action=famille');
        }

        $this->render('vente/produit', [
            'titre'    => 'Choix du produit',
            'famille'  => $famille,
            'produits' => $produits,
        ]);
    }

    // ----------------------------------------------------------
    //  ÉTAPE 3 : Choix de la quantité
    // ----------------------------------------------------------
    public function quantite(): void
    {
        $idProduit = (int) ($_POST['id_produit'] ?? $_GET['id_produit'] ?? 0);
        $idFamille = (int) ($_POST['id_famille'] ?? $_GET['id_famille'] ?? 0);

        if ($idProduit === 0) {
            $this->redirect('index.php?controller=vente&action=famille');
        }

        $produit = $this->produitModel->findById($idProduit);

        if (!$produit) {
            $_SESSION['erreur'] = 'Produit introuvable.';
            $this->redirect('index.php?controller=vente&action=famille');
        }

        $this->render('vente/quantite', [
            'titre'     => 'Choix de la quantité',
            'produit'   => $produit,
            'idFamille' => $idFamille,
        ]);
    }

    // ----------------------------------------------------------
    //  ÉTAPE 4 : Ajout au panier
    // ----------------------------------------------------------
    public function ajouterPanier(): void
    {
        $idProduit = (int) ($_POST['id_produit'] ?? 0);
        $idFamille = (int) ($_POST['id_famille'] ?? 0);
        $quantite  = (int) ($_POST['quantite']   ?? 0);

        if ($idProduit === 0 || $quantite <= 0) {
            $_SESSION['erreur'] = 'Quantité invalide.';
            $this->redirect('index.php?controller=vente&action=famille');
        }

        $produit = $this->produitModel->findById($idProduit);
        if (!$produit) {
            $_SESSION['erreur'] = 'Produit introuvable.';
            $this->redirect('index.php?controller=vente&action=famille');
        }

        // Créer la commande si elle n'existe pas encore en session
        if (empty($_SESSION['commande_id'])) {
            $idClient = $_SESSION[SESSION_CLIENT]['id_client'] ?? null;
            $_SESSION['commande_id'] = $this->factureModel->creerFacture($idClient);
            $_SESSION['id_famille']  = $idFamille;
        }

        $idCommande = (int) $_SESSION['commande_id'];

        $this->factureModel->ajouterLigne(
            $idCommande,
            $idProduit,
            $produit['nom_produit'],
            $quantite,
            (float) $produit['prix_ht'],
            (float) $produit['tva']
        );

        $this->redirect('index.php?controller=vente&action=facture');
    }

    // ----------------------------------------------------------
    //  ÉTAPE 5 : Affichage de la facture en cours
    // ----------------------------------------------------------
    public function facture(): void
    {
        if (empty($_SESSION['commande_id'])) {
            $this->redirect('index.php?controller=vente&action=famille');
        }

        $idCommande = (int) $_SESSION['commande_id'];
        $lignes     = $this->factureModel->getLignes($idCommande);
        $facture    = $this->factureModel->getFacture($idCommande);

        // Calcul des totaux à partir des lignes
        $totalHt  = 0.0;
        $totalTva = 0.0;
        foreach ($lignes as $ligne) {
            $ht        = (float) $ligne['total_ht'];
            $tva       = $ht * ((float) $ligne['tva'] / 100);
            $totalHt  += $ht;
            $totalTva += $tva;
        }
        $totalTtc = $totalHt + $totalTva;

        $this->render('vente/facture', [
            'titre'      => 'Facture',
            'facture'    => $facture,
            'lignes'     => $lignes,
            'totalHt'    => $totalHt,
            'totalTva'   => $totalTva,
            'totalTtc'   => $totalTtc,
            'idFamille'  => $_SESSION['id_famille'] ?? 0,
            'idCommande' => $idCommande,
        ]);
    }

    // ----------------------------------------------------------
    //  Annuler un produit (une ligne)
    // ----------------------------------------------------------
    public function annulerProduit(): void
    {
        $idLigne = (int) ($_POST['id_ligne'] ?? 0);

        if ($idLigne > 0) {
            $this->factureModel->supprimerLigne($idLigne);
        }

        $this->redirect('index.php?controller=vente&action=facture');
    }

    // ----------------------------------------------------------
    //  Annuler toute la commande
    // ----------------------------------------------------------
    public function annulerCommande(): void
    {
        if (!empty($_SESSION['commande_id'])) {
            $this->factureModel->supprimerFacture((int) $_SESSION['commande_id']);
            unset($_SESSION['commande_id'], $_SESSION['id_famille']);
        }
        $this->redirect('index.php?controller=accueil');
    }

    // ----------------------------------------------------------
    //  Valider la commande
    // ----------------------------------------------------------
    public function valider(): void
    {
        if (empty($_SESSION['commande_id'])) {
            $this->redirect('index.php?controller=accueil');
        }

        $idCommande = (int) $_SESSION['commande_id'];
        $lignes     = $this->factureModel->getLignes($idCommande);

        if (empty($lignes)) {
            $_SESSION['erreur'] = 'Votre commande est vide.';
            $this->redirect('index.php?controller=vente&action=facture');
        }

        // Lier la commande au client connecté
        if (!empty($_SESSION[SESSION_CLIENT])) {
            $idClient = (int) $_SESSION[SESSION_CLIENT]['id_client'];
            $this->factureModel->setClient($idCommande, $idClient);
        }

        // Enregistre les totaux + statut "validee" + points
        $this->factureModel->validerCommande($idCommande);

        // Mettre à jour les points du client en DB et en session
        if (!empty($_SESSION[SESSION_CLIENT])) {
            $idClient = (int) $_SESSION[SESSION_CLIENT]['id_client'];
            $facture  = $this->factureModel->getFacture($idCommande);
            $points   = (int) ($facture['points_gagnes'] ?? 0);
            (new ClientModel())->addPoints($idClient, $points);
            $_SESSION[SESSION_CLIENT]['points'] += $points;
        }

        $_SESSION['succes'] = "Commande n°{$idCommande} validée ! Merci pour votre achat.";
        unset($_SESSION['commande_id'], $_SESSION['id_famille']);
        $this->redirect('index.php?controller=accueil');
    }
}
