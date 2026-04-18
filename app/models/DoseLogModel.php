<?php
require_once __DIR__ . '/../../config/Database.php';
class DoseLogModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function getByUserAndDate(int $userId, string $date): array {
        $stmt = $this->db->prepare(
            'SELECT dl.*, m.mdn_Name, m.mdn_Dosage, ms.ms_ScheduledTime
             FROM tbl_doselog dl
             JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id
             JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
             WHERE dl.user_id = ? AND dl.dl_ScheduledDate = ?
             ORDER BY ms.ms_ScheduledTime ASC'
        );
        $stmt->execute([$userId, $date]);
        return $stmt->fetchAll();
    }
    public function getRecentByUser(int $userId, int $limit = 10): array {
        $stmt = $this->db->prepare(
            'SELECT dl.*, m.mdn_Name, m.mdn_Dosage, ms.ms_ScheduledTime
             FROM tbl_doselog dl
             JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id
             JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
             WHERE dl.user_id = ?
             ORDER BY dl.dl_ScheduledDate DESC, ms.ms_ScheduledTime DESC
             LIMIT ?'
        );
        $stmt->execute([$userId, $limit]);
        return $stmt->fetchAll();
    }
    public function create(int $userId, int $msId, string $date): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_doselog (ms_id, user_id, dl_ScheduledDate, dl_Status)
             VALUES (?, ?, ?, "pending")'
        );
        $stmt->execute([$msId, $userId, $date]);
        return (int) $this->db->lastInsertId();
    }
    public function markTaken(int $id): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_doselog SET dl_Status = "taken", dl_ActionTimestamp = NOW() WHERE dl_id = ?'
        );
        return $stmt->execute([$id]);
    }
    public function markMissed(int $id): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_doselog SET dl_Status = "missed", dl_ActionTimestamp = NOW() WHERE dl_id = ?'
        );
        return $stmt->execute([$id]);
    }
    public function getTodayStats(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT
               SUM(dl_Status = "taken")   AS taken,
               SUM(dl_Status = "missed")  AS missed,
               SUM(dl_Status = "pending") AS pending
             FROM tbl_doselog
             WHERE user_id = ? AND dl_ScheduledDate = CURDATE()'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch() ?: ['taken' => 0, 'missed' => 0, 'pending' => 0];
    }
    public function getAdherencePercent(int $userId, int $days = 30): float {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) AS total, SUM(dl_Status = "taken") AS taken
             FROM tbl_doselog
             WHERE user_id = ? AND dl_ScheduledDate >= DATE_SUB(CURDATE(), INTERVAL ? DAY)'
        );
        $stmt->execute([$userId, $days]);
        $row = $stmt->fetch();
        if (!$row || $row['total'] == 0) return 0.0;
        return round(($row['taken'] / $row['total']) * 100, 1);
    }
    public function getMissedAlerts(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, dl.dl_ScheduledDate, m.mdn_Name
             FROM tbl_misseddosealert a
             JOIN tbl_doselog dl ON a.dl_id = dl.dl_id
             JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id
             JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
             WHERE a.user_id = ?
             ORDER BY a.mds_AlertSentAt DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function createMissedAlert(int $dlId, int $userId): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_misseddosealert (dl_id, user_id) VALUES (?, ?)'
        );
        $stmt->execute([$dlId, $userId]);
        return (int) $this->db->lastInsertId();
    }
    public function acknowledgeMissedAlert(int $id): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_misseddosealert SET mds_Acknowledged = 1 WHERE mds_id = ?'
        );
        return $stmt->execute([$id]);
    }
}