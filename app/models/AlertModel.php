<?php
require_once __DIR__ . '/../../config/Database.php';
class AlertModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function getSosAlerts(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_sosalert WHERE user_id = ? ORDER BY sos_TriggeredAt DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function getMissedAlerts(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT a.*, dl.dl_ScheduledDate, m.mdn_Name, ms.ms_ScheduledTime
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
    public function countUnacknowledgedMissed(int $userId): int {
        $stmt = $this->db->prepare(
            'SELECT COUNT(*) FROM tbl_misseddosealert WHERE user_id = ? AND mds_Acknowledged = 0'
        );
        $stmt->execute([$userId]);
        return (int) $stmt->fetchColumn();
    }
    public function createSos(int $userId, ?float $lat, ?float $lon): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_sosalert (user_id, sos_TriggeredAt, sos_GpsLatitude, sos_GpsLongitude)
             VALUES (?, NOW(), ?, ?)'
        );
        $stmt->execute([$userId, $lat, $lon]);
        return (int) $this->db->lastInsertId();
    }
    public function createMissedAlert(int $dlId, int $userId): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_misseddosealert (dl_id, user_id) VALUES (?, ?)'
        );
        $stmt->execute([$dlId, $userId]);
        return (int) $this->db->lastInsertId();
    }
    public function acknowledgeMissed(int $id): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_misseddosealert SET mds_Acknowledged = 1 WHERE mds_id = ?'
        );
        return $stmt->execute([$id]);
    }
    public function acknowledgeAllMissed(int $userId): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_misseddosealert SET mds_Acknowledged = 1 WHERE user_id = ?'
        );
        return $stmt->execute([$userId]);
    }
    public function getLatestSosAfter(int $userId, int $afterId): array|false {
        $stmt = $this->db->prepare(
            'SELECT sos_id, sos_TriggeredAt, sos_GpsLatitude, sos_GpsLongitude, sos_CancelledAt
             FROM tbl_sosalert WHERE user_id = ? AND sos_id > ?
             ORDER BY sos_id DESC LIMIT 1'
        );
        $stmt->execute([$userId, $afterId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function getLatestSos(int $userId): array|false {
        $stmt = $this->db->prepare(
            'SELECT sos_id, sos_TriggeredAt, sos_GpsLatitude, sos_GpsLongitude, sos_CancelledAt
             FROM tbl_sosalert WHERE user_id = ?
             ORDER BY sos_id DESC LIMIT 1'
        );
        $stmt->execute([$userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function cancelLatestSos(int $userId): void {
        $this->db->prepare(
            'UPDATE tbl_sosalert SET sos_CancelledAt = NOW()
             WHERE user_id = ? AND sos_CancelledAt IS NULL
             ORDER BY sos_id DESC LIMIT 1'
        )->execute([$userId]);
    }

    public function updateSosLocation(int $sosId, float $lat, float $lon): void {
        $this->db->prepare(
            'UPDATE tbl_sosalert SET sos_GpsLatitude = ?, sos_GpsLongitude = ? WHERE sos_id = ?'
        )->execute([$lat, $lon, $sosId]);
    }
    public function deleteAllByUser(int $userId): void {
        $this->db->prepare('DELETE FROM tbl_misseddosealert WHERE user_id = ?')->execute([$userId]);
        $this->db->prepare('DELETE FROM tbl_sosalert WHERE user_id = ?')->execute([$userId]);
    }}