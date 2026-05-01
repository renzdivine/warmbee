<?php
require_once __DIR__ . '/../../config/Database.php';
class MessageModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function getForUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ?
             ORDER BY a.am_DateAdded DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    /** Only returns messages whose display date is today — used on the elder side. */
    public function getForUserToday(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ? AND a.am_DisplayDate = CURDATE()
             ORDER BY a.am_DateAdded DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function getForDate(int $userId, string $date): array|false {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ? AND a.am_DisplayDate = ?
             ORDER BY a.am_DateAdded DESC'
        );
        $stmt->execute([$userId, $date]);
        return $stmt->fetchAll();
    }
    public function getLatestForUser(int $userId): array|false {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ? AND a.am_DisplayDate = CURDATE()
             ORDER BY a.am_DateAdded DESC LIMIT 1'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch();
    }
    public function getSentByManager(int $cmId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, u.user_FirstName, u.user_LastName
             FROM tbl_affirmationmessage a
             JOIN tbl_user u ON a.user_id = u.user_id
             WHERE a.cm_id = ?
             ORDER BY a.am_DateAdded DESC'
        );
        $stmt->execute([$cmId]);
        return $stmt->fetchAll();
    }
    public function send(int $cmId, int $userId, string $body, string $displayDate): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_affirmationmessage (user_id, cm_id, am_MessageContent, am_DisplayDate)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $cmId, $body, $displayDate]);
        return (int) $this->db->lastInsertId();
    }
    public function markRead(int $id): bool {
        $stmt = $this->db->prepare('UPDATE tbl_affirmationmessage SET am_IsRead = 1 WHERE am_id = ?');
        return $stmt->execute([$id]);
    }
    public function update(int $id, string $body): bool {
        $stmt = $this->db->prepare('UPDATE tbl_affirmationmessage SET am_MessageContent = ? WHERE am_id = ?');
        return $stmt->execute([$body, $id]);
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM tbl_affirmationmessage WHERE am_id = ?');
        return $stmt->execute([$id]);
    }

    /**
     * Returns the set of cm_ids currently linked to a given elder.
     * Used to determine if a message is from an active (linked) manager.
     */
    public function getLinkedManagerIds(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT cm_id FROM tbl_eldercomanagerlink WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return array_column($stmt->fetchAll(), 'cm_id');
    }
}