<?php

class DoseLogModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function getByUserAndDate(int $userId, string $date): array {
        $stmt = $this->db->prepare(
            'SELECT dl.*, m.mdn_id, m.mdn_Name, m.mdn_Dosage, ms.ms_ScheduledTime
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
            'SELECT dl.*, m.mdn_id, m.mdn_Name, m.mdn_Dosage, ms.ms_ScheduledTime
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
    public function markMissed(int $id, ?string $reason = null): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_doselog SET dl_Status = "missed", dl_ActionTimestamp = NOW(), dl_MissReason = ? WHERE dl_id = ?'
        );
        return $stmt->execute([$reason, $id]);
    }
    public function markSnoozed(int $id, int $minutes): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_doselog SET dl_Status = "snoozed", dl_ActionTimestamp = NOW(), dl_SnoozeUntil = DATE_ADD(NOW(), INTERVAL ? MINUTE) WHERE dl_id = ?'
        );
        return $stmt->execute([$minutes, $id]);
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
    public function getTakenDoses(int $userId, int $days = 30): array {
        $stmt = $this->db->prepare(
            'SELECT dl.*, m.mdn_id, m.mdn_Name, m.mdn_Dosage, ms.ms_ScheduledTime
             FROM tbl_doselog dl
             JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id
             JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
             WHERE dl.user_id = ? AND dl.dl_Status = "taken"
               AND dl.dl_ScheduledDate >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
             ORDER BY dl.dl_ScheduledDate DESC, ms.ms_ScheduledTime DESC'
        );
        $stmt->execute([$userId, $days]);
        return $stmt->fetchAll();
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
    public function sweepOverdueDoses(int $minutesAllowed = 30): int {
        $todayDateStr = date('Y-m-d');
        $count = 0;
        $stmt = $this->db->prepare("
            SELECT dl.dl_id, dl.user_id 
            FROM tbl_doselog dl
            JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id
            WHERE dl.dl_Status IN ('pending', 'snoozed')
              AND (
                dl.dl_ScheduledDate < ? 
                OR (
                   dl.dl_ScheduledDate = ? 
                   AND (
                      (dl.dl_Status = 'pending' AND ms.ms_ScheduledTime < TIME(DATE_SUB(NOW(), INTERVAL ? MINUTE)))
                      OR 
                      (dl.dl_Status = 'snoozed' AND dl.dl_SnoozeUntil IS NOT NULL AND dl.dl_SnoozeUntil < NOW())
                   )
                )
              )
        ");
        $stmt->execute([$todayDateStr, $todayDateStr, $minutesAllowed]);
        $overdue = $stmt->fetchAll();
        foreach ($overdue as $row) {
            $this->markMissed((int)$row['dl_id']);
            $this->createMissedAlert((int)$row['dl_id'], (int)$row['user_id']);
            $count++;
        }
        $stmt2 = $this->db->prepare("
            SELECT ms.ms_id, ms.ms_DaysOfWeek, m.user_id, ms.ms_ScheduledTime
            FROM tbl_medicationschedule ms
            JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
            LEFT JOIN tbl_doselog dl ON dl.ms_id = ms.ms_id AND dl.dl_ScheduledDate = ?
            WHERE ms.ms_IsActive = 1
              AND ms.ms_ScheduledTime < TIME(DATE_SUB(NOW(), INTERVAL ? MINUTE))
              AND dl.dl_id IS NULL
              AND NOT (DATE(m.mdn_DateAdded) = ? AND TIME(m.mdn_DateAdded) > ms.ms_ScheduledTime)
        ");
        $stmt2->execute([$todayDateStr, $minutesAllowed, $todayDateStr]);
        $missing = $stmt2->fetchAll();
        $todayStr = date('D');
        foreach ($missing as $row) {
            $days = array_map('trim', explode(',', $row['ms_DaysOfWeek']));
            if (in_array($todayStr, $days) || in_array('Everyday', $days)) {
                $dlId = $this->create((int)$row['user_id'], (int)$row['ms_id'], date('Y-m-d'));
                $this->markMissed($dlId);
                $this->createMissedAlert($dlId, (int)$row['user_id']);
                $count++;
            }
        }
        // Backfill: only run once per session to avoid flooding
        $backfillKey = 'wb_backfill_' . date('Y-m-d');
        if (!empty($_SESSION[$backfillKey])) {
            return $count;
        }
        $_SESSION[$backfillKey] = true;

        $lookbackDays = 7; // Only look back 7 days, not 90
        $stmtBackfill = $this->db->prepare("
            SELECT ms.ms_id, ms.ms_DaysOfWeek, m.user_id, ms.ms_ScheduledTime,
                   DATE(m.mdn_DateAdded) AS med_added_date
            FROM tbl_medicationschedule ms
            JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
            WHERE ms.ms_IsActive = 1
        ");
        $stmtBackfill->execute();
        $schedules = $stmtBackfill->fetchAll();
        $msIds = array_column($schedules, 'ms_id');
        if (!empty($msIds)) {
            $startDate = date('Y-m-d', strtotime("-{$lookbackDays} days"));
            $yesterday = date('Y-m-d', strtotime('-1 day'));
            $placeholders = implode(',', array_fill(0, count($msIds), '?'));
            $stmtExisting = $this->db->prepare("
                SELECT ms_id, dl_ScheduledDate
                FROM tbl_doselog
                WHERE ms_id IN ({$placeholders})
                  AND dl_ScheduledDate >= ?
                  AND dl_ScheduledDate <= ?
            ");
            $params = array_merge($msIds, [$startDate, $yesterday]);
            $stmtExisting->execute($params);
            $existingLogs = $stmtExisting->fetchAll();
            $existingSet = [];
            foreach ($existingLogs as $log) {
                $existingSet[$log['ms_id'] . '|' . $log['dl_ScheduledDate']] = true;
            }
            $dayMap = ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'];

            foreach ($schedules as $sched) {
                $msId     = (int)$sched['ms_id'];
                $userId   = (int)$sched['user_id'];
                $schedDays = array_map('trim', explode(',', $sched['ms_DaysOfWeek']));
                $hasEveryday = in_array('Everyday', $schedDays);
                $medAddedDate = $sched['med_added_date'] ?? $startDate;
                $medAddedTime = $sched['ms_ScheduledTime'] ?? '00:00:00';
                $floorDate = max($startDate, $medAddedDate);
                // If medicine was added on floorDate after the scheduled time, start from next day
                if ($floorDate === $medAddedDate && isset($sched['ms_ScheduledTime'])) {
                    $addedDt = new \DateTime($medAddedDate);
                    $schedTimeParts = explode(':', $sched['ms_ScheduledTime']);
                    $schedHour = (int)($schedTimeParts[0] ?? 0);
                    $schedMin  = (int)($schedTimeParts[1] ?? 0);
                    // Check if mdn_DateAdded time is after the scheduled time
                    $rawAdded = $this->db->prepare("SELECT mdn_DateAdded FROM tbl_medication WHERE mdn_id = (SELECT mdn_id FROM tbl_medicationschedule WHERE ms_id = ? LIMIT 1) LIMIT 1");
                    $rawAdded->execute([$msId]);
                    $addedRow = $rawAdded->fetch();
                    if ($addedRow && $addedRow['mdn_DateAdded']) {
                        $addedTime = new \DateTime($addedRow['mdn_DateAdded']);
                        $schedDt = new \DateTime($medAddedDate . ' ' . $sched['ms_ScheduledTime']);
                        if ($addedTime > $schedDt) {
                            $floorDate = (new \DateTime($medAddedDate))->modify('+1 day')->format('Y-m-d');
                        }
                    }
                }
                $current = new \DateTime($floorDate);
                $end     = new \DateTime($yesterday);

                while ($current <= $end) {
                    $dateStr = $current->format('Y-m-d');
                    $dayName = $current->format('D');

                    if ($hasEveryday || in_array($dayName, $schedDays)) {
                        $key = $msId . '|' . $dateStr;
                        if (!isset($existingSet[$key])) {
                            $dlId = $this->create($userId, $msId, $dateStr);
                            $this->markMissed($dlId);
                            $this->createMissedAlert($dlId, $userId);
                            $existingSet[$key] = true;
                            $count++;
                        }
                    }
                    $current->modify('+1 day');
                }
            }
        }

        return $count;
    }
}