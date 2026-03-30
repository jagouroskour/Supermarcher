<?php
// ============================================================
//  models/AdminModel.php
// ============================================================

class AdminModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findByNom(string $nomUtilisateur): array|false
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM utilisateur_admin
             WHERE nom_utilisateur = ? AND actif = 1'
        );
        $stmt->execute([$nomUtilisateur]);
        return $stmt->fetch();
    }
}
