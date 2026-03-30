<?php
// ============================================================
//  models/ClientModel.php
// ============================================================

class ClientModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM client WHERE id_client = ? AND actif = 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /** Recherche par nom pour l'authentification */
    public function findByNom(string $nom): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM client WHERE nom = ? AND actif = 1'
        );
        $stmt->execute([$nom]);
        return $stmt->fetch();
    }

    /** Insère un client, retourne son id */
    public function insert(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO client
                (nom, prenom, adresse, ville, code_postal,
                 date_naissance, mot_de_passe, mot_magique, points)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 0)'
        );
        $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['adresse'],
            $data['ville'],
            $data['code_postal'],
            $data['date_naissance'],
            $data['mot_de_passe'],
            $data['mot_magique'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    /** Met à jour les infos d'un client */
    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE client
             SET nom=?, prenom=?, adresse=?, ville=?, code_postal=?,
                 date_naissance=?, mot_de_passe=?, mot_magique=?
             WHERE id_client=?'
        );
        return $stmt->execute([
            $data['nom'],
            $data['prenom'],
            $data['adresse'],
            $data['ville'],
            $data['code_postal'],
            $data['date_naissance'],
            $data['mot_de_passe'],
            $data['mot_magique'],
            $id,
        ]);
    }

    /** Ajoute des points de fidélité */
    public function addPoints(int $id, int $points): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE client SET points = points + ? WHERE id_client = ?'
        );
        return $stmt->execute([$points, $id]);
    }

    /** Prochain numéro client pour affichage (non-critique) */
    public function getNextId(): int
    {
        $stmt = $this->db->query('SELECT COALESCE(MAX(id_client), 0) + 1 FROM client');
        return (int) $stmt->fetchColumn();
    }
}
