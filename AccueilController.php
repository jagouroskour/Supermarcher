<?php
// ============================================================
//  controllers/AccueilController.php
//  Gère la page d'accueil (menu principal des maquettes)
// ============================================================

require_once __DIR__ . '/Controller.php';

class AccueilController extends Controller
{
    /**
     * GET  index.php  ou  index.php?controller=accueil
     * Affiche la page d'accueil avec les 4 boutons :
     *   - Passer une commande
     *   - Accéder à votre compte
     *   - Inscription carte fidélité
     *   - Gestion de la base de données
     */
    public function index(): void
    {
        $this->render('accueil', [
            'titre'           => 'Page d\'accueil',
            'client_connecte' => $_SESSION[SESSION_CLIENT] ?? null,
        ]);
    }
}
