<?php
// ============================================================
//  models/ProduitModel.php
// ============================================================

class ProduitModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    /** Produits actifs d'une famille */
    public function findByFamille(int $idFamille): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM produit
             WHERE id_famille = ? AND actif = 1
             ORDER BY nom_produit'
        );
        $stmt->execute([$idFamille]);
        return $stmt->fetchAll();
    }

    /** Un produit avec son nom de famille */
    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT p.*, f.nom_famille
             FROM produit p
             JOIN famille f ON p.id_famille = f.id_famille
             WHERE p.id_produit = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Insère un nouveau produit */
    public function insert(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO produit (id_famille, nom_produit, prix_ht, tva, photo, stock)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['id_famille'],
            $data['nom_produit'],
            $data['prix_ht'],
            $data['tva'],
            $data['photo'] ?? 'default.jpg',
            $data['stock'] ?? 0,
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Met à jour le prix HT */
    public function updatePrix(int $id, float $prix): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE produit SET prix_ht = ? WHERE id_produit = ?'
        );
        return $stmt->execute([$prix, $id]);
    }

    /** Désactive un produit (soft delete) */
    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE produit SET actif = 0 WHERE id_produit = ?'
        );
        return $stmt->execute([$id]);
    }
}
