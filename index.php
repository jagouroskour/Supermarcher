<?php
// ============================================================
//  index.php  —  Point d'entrée unique (Front Controller)
//  Supermarché AutoDrive 2.0  |  Architecture MVC
//
//  URL pattern :  index.php?controller=xxx&action=yyy
//  Exemple      :  index.php?controller=vente&action=famille
// ============================================================

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

// --- Autoloader léger : charge les classes à la demande ---
spl_autoload_register(function (string $classe): void {
    $chemins = [
        __DIR__ . '/controllers/' . $classe . '.php',
        __DIR__ . '/models/'      . $classe . '.php',
    ];
    foreach ($chemins as $fichier) {
        if (file_exists($fichier)) {
            require_once $fichier;
            return;
        }
    }
});

// --- Lecture des paramètres de routing --------------------
$controller = $_GET['controller'] ?? 'accueil';
$action     = $_GET['action']     ?? 'index';

// Nettoyage : lettres, chiffres et underscores seulement
$controller = preg_replace('/[^a-zA-Z0-9_]/', '', $controller);
$action     = preg_replace('/[^a-zA-Z0-9_]/', '', $action);

// --- Table de routage -------------------------------------
//  controller        => classe PHP          |  actions autorisées
$routes = [
    'accueil'  => 'AccueilController',
    'vente'    => 'VenteController',
    'client'   => 'ClientController',
    'admin'    => 'AdminController',
];

// --- Dispatch ---------------------------------------------
if (array_key_exists($controller, $routes)) {
    $classe = $routes[$controller];

    // L'autoloader va chercher controllers/AccueilController.php etc.
    if (class_exists($classe)) {
        $obj = new $classe();

        // Vérifie que la méthode (action) existe dans le controller
        if (method_exists($obj, $action)) {
            $obj->$action();
        } else {
            // Action inconnue → page 404
            require_once VIEW_PATH . '404.php';
        }
    } else {
        require_once VIEW_PATH . '404.php';
    }
} else {
    // Controller inconnu → page 404
    require_once VIEW_PATH . '404.php';
}
