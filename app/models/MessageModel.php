<?php
require_once __DIR__ . '/../../config/Database.php';
class MessageModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->migrate();
    }
    private function migrate(): void {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM `tbl_affirmationmessage` LIKE 'apm_id'");
            if ($stmt->rowCount() === 0) {
                $this->db->exec("ALTER TABLE `tbl_affirmationmessage` ADD COLUMN `apm_id` int(11) DEFAULT NULL");
            }
            $stmt2 = $this->db->query("SHOW COLUMNS FROM `tbl_affirmationmessage` LIKE 'am_ReadAt'");
            if ($stmt2->rowCount() === 0) {
                $this->db->exec("ALTER TABLE `tbl_affirmationmessage` ADD COLUMN `am_ReadAt` datetime DEFAULT NULL");
            }
        } catch (PDOException $e) {}
    }
    public function getForUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             LEFT JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ?
             ORDER BY a.am_DateAdded DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function getActiveForHome(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name,
                    apt.apm_DateTime as appointment_time
             FROM tbl_affirmationmessage a
             LEFT JOIN tbl_comanager c ON a.cm_id = c.cm_id
             LEFT JOIN tbl_appointment apt ON a.apm_id = apt.apm_id
             WHERE a.user_id = ? 
               AND (
                 (a.apm_id IS NULL AND a.am_DateAdded >= ?)
                 OR (a.apm_id IS NOT NULL AND apt.apm_DateTime >= ?)
               )
             ORDER BY a.am_DateAdded DESC'
        );
        $now = date('Y-m-d H:i:s');
        $oneDayAgo = date('Y-m-d H:i:s', strtotime('-24 hours'));
        $stmt->execute([$userId, $oneDayAgo, $now]);
        return $stmt->fetchAll();
    }
    public function getForUserToday(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             LEFT JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ? AND a.am_DisplayDate = ?
             ORDER BY a.am_DateAdded DESC'
        );
        $stmt->execute([$userId, date('Y-m-d')]);
        return $stmt->fetchAll();
    }
    public function getForDate(int $userId, string $date): array|false {
        $stmt = $this->db->prepare(
            'SELECT a.*, CONCAT(c.cm_FirstName, \' \', c.cm_LastName) AS sender_name
             FROM tbl_affirmationmessage a
             LEFT JOIN tbl_comanager c ON a.cm_id = c.cm_id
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
             LEFT JOIN tbl_comanager c ON a.cm_id = c.cm_id
             WHERE a.user_id = ? AND a.am_DisplayDate = ?
             ORDER BY a.am_DateAdded DESC LIMIT 1'
        );
        $stmt->execute([$userId, date('Y-m-d')]);
        return $stmt->fetch();
    }
    public function getSentByManager(int $cmId, int $userId = 0): array {
        if ($userId > 0) {
            $stmt = $this->db->prepare(
                'SELECT a.*, u.user_FirstName, u.user_LastName
                 FROM tbl_affirmationmessage a
                 JOIN tbl_user u ON a.user_id = u.user_id
                 WHERE a.cm_id = ? AND a.user_id = ?
                 ORDER BY a.am_DateAdded DESC'
            );
            $stmt->execute([$cmId, $userId]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT a.*, u.user_FirstName, u.user_LastName
                 FROM tbl_affirmationmessage a
                 JOIN tbl_user u ON a.user_id = u.user_id
                 WHERE a.cm_id = ?
                 ORDER BY a.am_DateAdded DESC'
            );
            $stmt->execute([$cmId]);
        }
        return $stmt->fetchAll();
    }
    public function send(int $cmId, int $userId, string $body, string $displayDate, ?int $apmId = null): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_affirmationmessage (user_id, cm_id, am_MessageContent, am_DisplayDate, apm_id)
             VALUES (?, ?, ?, ?, ?)'
        );
        $stmt->execute([$userId, $cmId, $body, $displayDate, $apmId]);
        return (int) $this->db->lastInsertId();
    }
    public function markRead(int $id): bool {
        $stmt = $this->db->prepare('UPDATE tbl_affirmationmessage SET am_IsRead = 1, am_ReadAt = NOW() WHERE am_id = ?');
        return $stmt->execute([$id]);
    }
    public function markAllRead(int $userId): bool {
        $stmt = $this->db->prepare('UPDATE tbl_affirmationmessage SET am_IsRead = 1, am_ReadAt = NOW() WHERE user_id = ? AND am_IsRead = 0');
        return $stmt->execute([$userId]);
    }
    public function update(int $id, string $body): bool {
        $stmt = $this->db->prepare('UPDATE tbl_affirmationmessage SET am_MessageContent = ? WHERE am_id = ?');
        return $stmt->execute([$body, $id]);
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM tbl_affirmationmessage WHERE am_id = ?');
        return $stmt->execute([$id]);
    }
    public function getLinkedManagerIds(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT cm_id FROM tbl_eldercomanagerlink WHERE user_id = ?'
        );
        $stmt->execute([$userId]);
        return array_column($stmt->fetchAll(), 'cm_id');
    }
}