-- ============================================================
--  supermarche_autodrive_FINAL.sql
--  Base de données complète avec mots de passe hachés
--  Supermarché AutoDrive 2.0
-- ============================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET NAMES utf8mb4;

-- Supprime et recrée la base
DROP DATABASE IF EXISTS `supermarche_autodrive`;
CREATE DATABASE `supermarche_autodrive`
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE `supermarche_autodrive`;

-- ============================================================
--  TABLE : famille
-- ============================================================
CREATE TABLE `famille` (
  `id_famille` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_famille` varchar(50) NOT NULL,
  `description` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id_famille`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `famille` (`id_famille`, `nom_famille`, `description`) VALUES
(1, 'Boissons',         'Eaux, sodas, jus de fruits, alcools'),
(2, 'Hygiène',          'Savons, shampooings, dentifrices, déodorants'),
(3, 'Viandes',          'Bœuf, porc, volailles, charcuterie'),
(4, 'Épicerie',         'Conserves, pâtes, riz, condiments'),
(5, 'Surgelés',         'Plats préparés, légumes, glaces'),
(6, 'Fruits & Légumes', 'Produits frais de saison'),
(7, 'Produits laitiers','Yaourts, fromages, beurre, crème');

-- ============================================================
--  TABLE : produit
-- ============================================================
CREATE TABLE `produit` (
  `id_produit` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_famille` int(10) UNSIGNED NOT NULL,
  `nom_produit` varchar(100) NOT NULL,
  `prix_ht` decimal(8,2) NOT NULL,
  `tva` decimal(5,2) NOT NULL DEFAULT 5.50,
  `stock` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `photo` varchar(200) DEFAULT 'default.jpg',
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_produit`),
  KEY `fk_produit_famille` (`id_famille`),
  CONSTRAINT `fk_produit_famille` FOREIGN KEY (`id_famille`) REFERENCES `famille` (`id_famille`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `produit` (`id_produit`, `id_famille`, `nom_produit`, `prix_ht`, `tva`, `stock`, `photo`, `actif`) VALUES
(1,  1, 'Eau minérale 1,5L',        0.42,  5.50, 500, 'default.jpg', 1),
(2,  1, 'Eau de vie Calvados',      12.50, 20.00,  80, 'default.jpg', 1),
(3,  1, 'Inca Cola 33cl',            0.75, 20.00, 300, 'default.jpg', 1),
(4,  1, 'Jus d\'Orange 1L',          1.20,  5.50, 200, 'default.jpg', 1),
(5,  1, 'Coca-Cola 1,5L',            1.60, 20.00, 250, 'default.jpg', 1),
(6,  1, 'Bière blonde 50cl',         1.10, 20.00, 180, 'default.jpg', 1),
(7,  1, 'Vin rouge Bordeaux 75cl',   5.80, 20.00,  90, 'default.jpg', 1),
(8,  2, 'Shampoing doux 250ml',      2.80, 20.00, 150, 'default.jpg', 1),
(9,  2, 'Dentifrice menthe 75ml',    1.50, 20.00, 200, 'default.jpg', 1),
(10, 2, 'Savon liquide 500ml',       1.90, 20.00, 180, 'default.jpg', 1),
(11, 2, 'Déodorant spray 150ml',     2.40, 20.00, 120, 'default.jpg', 1),
(12, 2, 'Gel douche 400ml',          2.20, 20.00, 160, 'default.jpg', 1),
(13, 3, 'Steak haché 5% 500g',       4.20,  5.50,  60, 'default.jpg', 1),
(14, 3, 'Escalope de poulet 1kg',    5.80,  5.50,  45, 'default.jpg', 1),
(15, 3, 'Côtes de porc x4',          6.50,  5.50,  40, 'default.jpg', 1),
(16, 3, 'Jambon blanc 6 tranches',   2.90,  5.50,  80, 'default.jpg', 1),
(17, 3, 'Saucisses de Toulouse x6',  3.40,  5.50,  70, 'default.jpg', 1),
(18, 4, 'Pâtes spaghetti 500g',      0.90,  5.50, 400, 'default.jpg', 1),
(19, 4, 'Riz basmati 1kg',           1.60,  5.50, 300, 'default.jpg', 1),
(20, 4, 'Tomates pelées 400g',       0.75,  5.50, 350, 'default.jpg', 1),
(21, 4, 'Huile d\'olive 75cl',       3.80,  5.50, 120, 'default.jpg', 1),
(22, 4, 'Moutarde de Dijon 200g',    1.10,  5.50, 200, 'default.jpg', 1),
(23, 5, 'Pizza margherita 400g',     2.80,  5.50,  80, 'default.jpg', 1),
(24, 5, 'Haricots verts 1kg',        1.50,  5.50, 100, 'default.jpg', 1),
(25, 5, 'Glace vanille 1L',          3.20,  5.50,  60, 'default.jpg', 1),
(26, 5, 'Frites 1kg',                1.80,  5.50, 120, 'default.jpg', 1),
(27, 6, 'Pommes golden 1kg',         1.90,  5.50, 150, 'default.jpg', 1),
(28, 6, 'Bananes 1kg',               1.40,  5.50, 180, 'default.jpg', 1),
(29, 6, 'Tomates cerises 250g',      1.50,  5.50, 100, 'default.jpg', 1),
(30, 6, 'Salade iceberg',            0.85,  5.50, 120, 'default.jpg', 1),
(31, 7, 'Yaourt nature x8',          1.60,  5.50, 200, 'default.jpg', 1),
(32, 7, 'Beurre doux 250g',          1.80,  5.50, 150, 'default.jpg', 1),
(33, 7, 'Fromage emmental 300g',     2.60,  5.50, 100, 'default.jpg', 1),
(34, 7, 'Crème fraîche 20cl',        0.95,  5.50, 180, 'default.jpg', 1),
(35, 7, 'Lait demi-écrémé 1L',       0.85,  5.50, 300, 'default.jpg', 1);

-- ============================================================
--  TABLE : client
--  Mots de passe : Prénom + "2024" (ex: Marie2024)
-- ============================================================
CREATE TABLE `client` (
  `id_client` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom` varchar(50) NOT NULL,
  `prenom` varchar(50) NOT NULL,
  `adresse` varchar(150) DEFAULT NULL,
  `ville` varchar(80) DEFAULT NULL,
  `code_postal` varchar(10) DEFAULT NULL,
  `date_naissance` date DEFAULT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `mot_magique` varchar(100) NOT NULL,
  `points` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `date_inscription` datetime NOT NULL DEFAULT current_timestamp(),
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_client`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `client` (`id_client`, `nom`, `prenom`, `adresse`, `ville`, `code_postal`, `date_naissance`, `mot_de_passe`, `mot_magique`, `points`) VALUES
(1, 'Dupont',  'Marie',  '12 rue des Lilas',       'Paris',     '75011', '1985-03-14', '$2y$10$6TKk7ji8Lg6.bLw0hals3.HiIqhu9HuFeXqkCWhPXdSKLr5XLOoue', 'soleil',    120),
(2, 'Martin',  'Jean',   '5 avenue Victor Hugo',   'Lyon',      '69003', '1978-07-22', '$2y$10$VHCU1hJtFYZsodFh.wzyqOEff6K568b7FuzBNQLLimNRMtMr/JY9G',  'montagne',   85),
(3, 'Bernard', 'Sophie', '3 chemin des Acacias',   'Bondy',     '93140', '1992-11-05', '$2y$10$k1CzgW7xTVMjHM7OKvBGCeUVo.QUJL8uRBnqjtljNYGyPzDgUuyqm', 'papillon',  200),
(4, 'Lefevre', 'Pierre', '8 boulevard Gambetta',   'Marseille', '13001', '1969-01-30', '$2y$10$cCprcjB5OjIXch3qMkBmwe1KwWClUeYXnCMEvZ6dILK8f12w/6Pk2',  'oceane',     50),
(5, 'Moreau',  'Alice',  '21 rue de la Paix',      'Toulouse',  '31000', '2000-06-18', '$2y$10$PZ5BtejL7tBa8Q0r4xQbHOzpUaVML4oD3jsI61QntqV6TBOTwS/Zm',  'etoile',    310);

-- ============================================================
--  TABLE : commande
-- ============================================================
CREATE TABLE `commande` (
  `id_commande` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_client` int(10) UNSIGNED DEFAULT NULL,
  `date_commande` datetime NOT NULL DEFAULT current_timestamp(),
  `total_ht` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_ttc` decimal(10,2) NOT NULL DEFAULT 0.00,
  `points_gagnes` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `statut` enum('en_cours','validee','annulee') NOT NULL DEFAULT 'en_cours',
  PRIMARY KEY (`id_commande`),
  KEY `fk_commande_client` (`id_client`),
  CONSTRAINT `fk_commande_client` FOREIGN KEY (`id_client`) REFERENCES `client` (`id_client`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `commande` (`id_commande`, `id_client`, `date_commande`, `total_ht`, `total_ttc`, `points_gagnes`, `statut`) VALUES
(1, 1, '2025-01-10 10:23:00',  8.57,  9.03,  9, 'validee'),
(2, 2, '2025-01-12 14:05:00', 15.20, 16.10, 16, 'validee'),
(3, 3, '2025-01-15 09:45:00', 22.80, 24.00, 24, 'validee'),
(4, 1, '2025-01-20 16:30:00',  5.30,  5.59,  6, 'validee'),
(5, NULL,'2025-01-22 11:10:00', 3.15,  3.32,  0, 'validee');

-- ============================================================
--  TABLE : ligne_commande
-- ============================================================
CREATE TABLE `ligne_commande` (
  `id_ligne` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_commande` int(10) UNSIGNED NOT NULL,
  `id_produit` int(10) UNSIGNED NOT NULL,
  `nom_produit` varchar(100) NOT NULL,
  `quantite` int(10) UNSIGNED NOT NULL,
  `prix_ht_unit` decimal(8,2) NOT NULL,
  `tva` decimal(5,2) NOT NULL,
  `total_ht` decimal(10,2) GENERATED ALWAYS AS (`quantite` * `prix_ht_unit`) STORED,
  PRIMARY KEY (`id_ligne`),
  KEY `fk_ligne_commande` (`id_commande`),
  KEY `fk_ligne_produit` (`id_produit`),
  CONSTRAINT `fk_ligne_commande` FOREIGN KEY (`id_commande`) REFERENCES `commande` (`id_commande`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_ligne_produit` FOREIGN KEY (`id_produit`) REFERENCES `produit` (`id_produit`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `ligne_commande` (`id_ligne`, `id_commande`, `id_produit`, `nom_produit`, `quantite`, `prix_ht_unit`, `tva`) VALUES
(1,  1,  1, 'Eau minérale 1,5L',      3, 0.42,  5.50),
(2,  1,  4, 'Jus d\'Orange 1L',       2, 1.20,  5.50),
(3,  1,  9, 'Dentifrice menthe 75ml', 1, 1.50, 20.00),
(4,  2, 13, 'Steak haché 5% 500g',    2, 4.20,  5.50),
(5,  2, 18, 'Pâtes spaghetti 500g',   3, 0.90,  5.50),
(6,  2,  3, 'Inca Cola 33cl',         4, 0.75, 20.00),
(7,  3, 14, 'Escalope de poulet 1kg', 2, 5.80,  5.50),
(8,  3, 19, 'Riz basmati 1kg',        2, 1.60,  5.50),
(9,  3, 31, 'Yaourt nature x8',       1, 1.60,  5.50),
(10, 3,  7, 'Vin rouge Bordeaux 75cl',1, 5.80, 20.00),
(11, 4, 27, 'Pommes golden 1kg',      2, 1.90,  5.50),
(12, 4, 30, 'Salade iceberg',         1, 0.85,  5.50),
(13, 5,  1, 'Eau minérale 1,5L',      5, 0.42,  5.50),
(14, 5, 20, 'Tomates pelées 400g',    2, 0.75,  5.50);

-- ============================================================
--  TABLE : utilisateur_admin
--  Mots de passe : NomUtilisateur + "2024!" (ex: Justepris2024!)
-- ============================================================
CREATE TABLE `utilisateur_admin` (
  `id_admin` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
  `nom_utilisateur` varchar(50) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `mot_magique` varchar(100) NOT NULL,
  `role` enum('update_prix','new_prod','delete_prod','super_admin') NOT NULL,
  `actif` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_admin`),
  UNIQUE KEY `nom_utilisateur` (`nom_utilisateur`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `utilisateur_admin` (`id_admin`, `nom_utilisateur`, `mot_de_passe`, `mot_magique`, `role`) VALUES
(1, 'Justepris',   '$2y$10$ycHPrUTxdqhu.pdcnreGVeWEppLlVgK1Z4uVOt7jQ6leH9xOOt5bi', 'prix2024',    'update_prix'),
(2, 'Newprod',     '$2y$10$8WV9crJSKCMGJ9BH8VwcjOzKj.VSG6chWjam/PQ9REbTz8rgGbp8.', 'nouveau25',   'new_prod'),
(3, 'Suppression', '$2y$10$U3lcA4i5FjH4xVCqp8yDkOMfO.ORAQFT/FPR609WBubk0NAz9IkFG', 'delete2024',  'delete_prod'),
(4, 'SuperAdmin',  '$2y$10$uT/i0RIWzbqM.wEVRT4PEulFyD15m21HkN79dq4A56qT5pMo.rI9K', 'superSecret', 'super_admin');

-- ============================================================
--  VUES
-- ============================================================
CREATE VIEW `vue_factures` AS
SELECT
    c.id_commande,
    c.date_commande,
    COALESCE(CONCAT(cl.prenom, ' ', cl.nom), 'Client anonyme') AS client,
    cl.points,
    c.total_ht,
    c.total_ttc,
    c.points_gagnes,
    c.statut
FROM commande c
LEFT JOIN client cl ON cl.id_client = c.id_client
ORDER BY c.date_commande DESC;

CREATE VIEW `vue_produits` AS
SELECT
    p.id_produit,
    f.nom_famille,
    p.nom_produit,
    p.prix_ht,
    p.tva,
    ROUND(p.prix_ht * (1 + p.tva / 100), 2) AS prix_ttc,
    p.stock,
    p.photo,
    p.actif
FROM produit p
JOIN famille f ON f.id_famille = p.id_famille
ORDER BY f.nom_famille ASC, p.nom_produit ASC;

COMMIT;

-- ============================================================
--  RÉCAPITULATIF DES IDENTIFIANTS DE TEST
-- ============================================================
--  ADMINS :
--    Justepris   / Justepris2024!   / mot magique : prix2024
--    Newprod     / Newprod2024!     / mot magique : nouveau25
--    Suppression / Suppression2024! / mot magique : delete2024
--    SuperAdmin  / SuperAdmin2024!  / mot magique : superSecret
--
--  CLIENTS :
--    Dupont  (Marie)  / Marie2024   / mot magique : soleil
--    Martin  (Jean)   / Jean2024    / mot magique : montagne
--    Bernard (Sophie) / Sophie2024  / mot magique : papillon
--    Lefevre (Pierre) / Pierre2024  / mot magique : oceane
--    Moreau  (Alice)  / Alice2024   / mot magique : etoile
-- ============================================================
