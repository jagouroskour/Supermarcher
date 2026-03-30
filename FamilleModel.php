<?php
// ============================================================
//  models/FamilleModel.php
// ============================================================

class FamilleModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getInstance();
    }

    public function findAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM famille ORDER BY nom_famille');
        return $stmt->fetchAll();
    }

    public function findById(int $id): array|false
    {
        $stmt = $this->db->prepare('SELECT * FROM famille WHERE id_famille = ?');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}
