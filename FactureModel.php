<?php
// ============================================================
//  models/FactureModel.php
//  Table : commande + ligne_commande
// ============================================================

class FactureModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Crée une nouvelle commande (statut en_cours), retourne l'id */
    public function creerFacture(?int $idClient): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO commande (id_client, statut) VALUES (?, "en_cours")'
        );
        $stmt->execute([$idClient]);
        return (int) $this->db->lastInsertId();
    }

    /**
     * Ajoute une ligne à la commande.
     * On stocke aussi nom_produit et tva (table dénormalisée).
     * total_ht est une colonne GENERATED (quantite * prix_ht_unit), pas à insérer.
     */
    public function ajouterLigne(
        int    $idCommande,
        int    $idProduit,
        string $nomProduit,
        int    $quantite,
        float  $prixHtUnit,
        float  $tva
    ): bool {
        $stmt = $this->db->prepare(
            'INSERT INTO ligne_commande
                (id_commande, id_produit, nom_produit, quantite, prix_ht_unit, tva)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        return $stmt->execute([
            $idCommande, $idProduit, $nomProduit, $quantite, $prixHtUnit, $tva
        ]);
    }

    /** Toutes les lignes d'une commande */
    public function getLignes(int $idCommande): array
    {
        $stmt = $this->db->prepare(
            'SELECT id_ligne, id_produit, nom_produit, quantite,
                    prix_ht_unit, tva, total_ht
             FROM ligne_commande
             WHERE id_commande = ?
             ORDER BY id_ligne'
        );
        $stmt->execute([$idCommande]);
        return $stmt->fetchAll();
    }

    /** Infos d'une commande avec client */
    public function getFacture(int $idCommande): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT c.*, cl.nom, cl.prenom, cl.points
             FROM commande c
             LEFT JOIN client cl ON c.id_client = cl.id_client
             WHERE c.id_commande = ?'
        );
        $stmt->execute([$idCommande]);
        return $stmt->fetch();
    }

    /** Supprime une ligne */
    public function supprimerLigne(int $idLigne): bool
    {
        $stmt = $this->db->prepare(
            'DELETE FROM ligne_commande WHERE id_ligne = ?'
        );
        return $stmt->execute([$idLigne]);
    }

    /** Annule (supprime) toute la commande et ses lignes */
    public function supprimerFacture(int $idCommande): bool
    {
        // Les lignes sont supprimées en cascade (ON DELETE CASCADE)
        $stmt = $this->db->prepare(
            'DELETE FROM commande WHERE id_commande = ?'
        );
        return $stmt->execute([$idCommande]);
    }

    /** Lie la commande à un client (après connexion en cours de commande) */
    public function setClient(int $idCommande, int $idClient): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE commande SET id_client = ? WHERE id_commande = ?'
        );
        return $stmt->execute([$idClient, $idCommande]);
    }

    /** Valide la commande : calcule et enregistre les totaux + points */
    public function validerCommande(int $idCommande): bool
    {
        $lignes   = $this->getLignes($idCommande);
        $totalHt  = 0.0;
        $totalTtc = 0.0;

        foreach ($lignes as $l) {
            $ht        = (float) $l['total_ht'];
            $totalHt  += $ht;
            $totalTtc += $ht * (1 + (float) $l['tva'] / 100);
        }

        $points = (int) round($totalTtc);

        $stmt = $this->db->prepare(
            'UPDATE commande
             SET statut = "validee",
                 total_ht = ?,
                 total_ttc = ?,
                 points_gagnes = ?
             WHERE id_commande = ?'
        );
        return $stmt->execute([
            round($totalHt, 2),
            round($totalTtc, 2),
            $points,
            $idCommande,
        ]);
    }
}
