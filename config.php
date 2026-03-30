<?php
// ============================================================
//  config/config.php
//  Constantes globales — Supermarché AutoDrive 2.0
// ============================================================

// --- URLs & chemins ----------------------------------------
define('BASE_URL',   'http://localhost/supermarche');
define('BASE_PATH',  dirname(__DIR__));          // chemin absolu racine du projet
define('VIEW_PATH',  BASE_PATH . '/views/');
define('IMG_PATH',   BASE_URL  . '/public/img/');

// --- Application -------------------------------------------
define('APP_NAME',   'Supermarché AutoDrive 2.0');
define('SHOP_NAME',  'Supermarché TrouveTout');
define('SHOP_ADDR',  '15 place Jean Renoir');
define('SHOP_CP',    '93140');
define('SHOP_VILLE', 'BONDY');

// --- TVA (taux par défaut) ---------------------------------
define('TVA_NORMAL',  20.00);   // produits d'hygiène, boissons alcoolisées…
define('TVA_REDUIT',   5.50);   // alimentation, produits de base

// --- Session -----------------------------------------------
define('SESSION_CLIENT', 'client_connecte');
define('SESSION_ADMIN',  'admin_connecte');
define('SESSION_PANIER', 'panier');

// --- Sécurité ----------------------------------------------
define('PEPPER', 'SupermarcheAutoDrive2025!');  // à stocker hors du dépôt git en production

// --- Démarrage de session ----------------------------------
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
