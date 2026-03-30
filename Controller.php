<?php
// ============================================================
//  controllers/Controller.php
//  Classe parente — méthodes communes à tous les controllers
// ============================================================

class Controller
{
    /**
     * Charge et affiche un fichier de vue en lui injectant des données.
     *
     * Utilisation dans un controller enfant :
     *   $this->render('vente/famille', ['familles' => $familles]);
     *
     * @param string $vue   Chemin relatif dans /views/ sans .php
     *                      ex: 'vente/famille'  → views/vente/famille.php
     * @param array  $data  Variables à rendre disponibles dans la vue
     */
    protected function render(string $vue, array $data = []): void
    {
        // Extrait le tableau $data en variables locales
        // ['familles' => [...]]  devient  $familles = [...]
        extract($data);

        $fichier = VIEW_PATH . $vue . '.php';

        if (!file_exists($fichier)) {
            die("Vue introuvable : {$fichier}");
        }

        // Vues qui gèrent leur propre mise en page pleine largeur (hero etc.)
        $vues_pleine_largeur = ['accueil'];

        require_once VIEW_PATH . 'layout/header.php';

        if (!in_array($vue, $vues_pleine_largeur)) {
            echo '<div class="page-inner">';
        }

        // Messages flash
        if (!empty($_SESSION['succes'])) {
            echo '<div class="alert alert-succes">' . htmlspecialchars($_SESSION['succes']) . '</div>';
            unset($_SESSION['succes']);
        }
        if (!empty($_SESSION['erreur'])) {
            echo '<div class="alert alert-erreur">' . htmlspecialchars($_SESSION['erreur']) . '</div>';
            unset($_SESSION['erreur']);
        }

        require_once $fichier;

        if (!in_array($vue, $vues_pleine_largeur)) {
            echo '</div><!-- /.page-inner -->';
        }

        require_once VIEW_PATH . 'layout/footer.php';
    }

    /**
     * Redirige vers une URL et stoppe l'exécution.
     *
     * Utilisation :
     *   $this->redirect('index.php?controller=accueil');
     */
    protected function redirect(string $url): void
    {
        header('Location: ' . BASE_URL . '/' . $url);
        exit;
    }

    /**
     * Vérifie qu'un client est connecté.
     * Redirige vers la page de login si ce n'est pas le cas.
     */
    protected function requireClient(): void
    {
        if (empty($_SESSION[SESSION_CLIENT])) {
            $this->redirect('index.php?controller=client&action=login');
        }
    }

    /**
     * Vérifie qu'un administrateur est connecté.
     * Redirige vers la page de login admin si ce n'est pas le cas.
     */
    protected function requireAdmin(): void
    {
        if (empty($_SESSION[SESSION_ADMIN])) {
            $this->redirect('index.php?controller=admin&action=login');
        }
    }

    /**
     * Vérifie qu'un admin a bien le rôle requis.
     * Redirige avec un message d'erreur si le rôle ne correspond pas.
     *
     * @param string $role  'update_prix' | 'new_prod' | 'delete_prod' | 'super_admin'
     */
    protected function requireRole(string $role): void
    {
        $this->requireAdmin();
        $admin = $_SESSION[SESSION_ADMIN];

        if ($admin['role'] !== $role && $admin['role'] !== 'super_admin') {
            $_SESSION['erreur'] = "Vous n'avez pas les droits pour accéder à cette section.";
            $this->redirect('index.php?controller=admin&action=dashboard');
        }
    }

    /**
     * Nettoie et sécurise une chaîne provenant de l'utilisateur.
     */
    protected function clean(string $valeur): string
    {
        return htmlspecialchars(trim($valeur), ENT_QUOTES, 'UTF-8');
    }
}
