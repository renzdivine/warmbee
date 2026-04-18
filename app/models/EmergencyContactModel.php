<?php
require_once __DIR__ . '/../../config/Database.php';
class EmergencyContactModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function getByUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_emergencycontact WHERE user_id = ? ORDER BY ec_id ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function create(int $userId, array $d): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_emergencycontact (user_id, ec_ContactName, ec_Relationship, ec_PhoneNumber)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $d['name'], $d['relationship'], $d['phone']]);
        return (int) $this->db->lastInsertId();
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM tbl_emergencycontact WHERE ec_id = ?');
        return $stmt->execute([$id]);
    }
}