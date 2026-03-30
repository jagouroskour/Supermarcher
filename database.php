<?php
// ============================================================
//  config/database.php
//  Connexion MySQL via PDO — Supermarché AutoDrive 2.0
// ============================================================

define('DB_HOST',    'localhost');
define('DB_NAME',    'supermarche_autodrive');
define('DB_USER',    'root');         // à changer en production
define('DB_PASS',    '');             // à changer en production
define('DB_CHARSET', 'utf8mb4');

class Database
{
    private static ?PDO $instance = null;

    // Empêche l'instanciation directe (pattern Singleton)
    private function __construct() {}
    private function __clone()      {}

    /**
     * Retourne l'unique instance PDO (Singleton).
     * Crée la connexion au premier appel, la réutilise ensuite.
     */
    public static function getInstance(): PDO
    {
        if (self::$instance === null) {
            $dsn = sprintf(
                'mysql:host=%s;dbname=%s;charset=%s',
                DB_HOST, DB_NAME, DB_CHARSET
            );

            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,   // lève des exceptions
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,         // tableaux associatifs
                PDO::ATTR_EMULATE_PREPARES   => false,                    // vraies requêtes préparées
            ];

            try {
                self::$instance = new PDO($dsn, DB_USER, DB_PASS, $options);
            } catch (PDOException $e) {
                // En production : logger l'erreur, ne jamais l'afficher
                error_log('Erreur BDD : ' . $e->getMessage());
                die('Connexion à la base de données impossible. Veuillez réessayer plus tard.');
            }
        }

        return self::$instance;
    }
}
