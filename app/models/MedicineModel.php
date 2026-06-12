<?php

class MedicineModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->migrate();
    }
    private function migrate(): void {
        try {
            $check = $this->db->query("SHOW COLUMNS FROM `tbl_medication` LIKE 'mdn_Notes'");
            if ($check->rowCount() === 0) {
                $this->db->exec("ALTER TABLE `tbl_medication` ADD COLUMN `mdn_Notes` VARCHAR(500) DEFAULT NULL");
            }
        } catch (\PDOException $e) {}
    }
    public function getAllByUser(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT m.*, ms.ms_id, ms.ms_ScheduledTime, ms.ms_DaysOfWeek, ms.ms_IsActive
             FROM tbl_medication m
             LEFT JOIN tbl_medicationschedule ms ON ms.mdn_id = m.mdn_id
             WHERE m.user_id = ?
             ORDER BY ms.ms_ScheduledTime ASC, m.mdn_id DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare(
            'SELECT m.*, ms.ms_id, ms.ms_ScheduledTime, ms.ms_DaysOfWeek, ms.ms_IsActive
             FROM tbl_medication m
             LEFT JOIN tbl_medicationschedule ms ON ms.mdn_id = m.mdn_id
             WHERE m.mdn_id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create(array $d): int {
        $this->db->beginTransaction();
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_medication (user_id, mdn_Name, mdn_Dosage, mdn_StockCount, mdn_PhotoURL, mdn_Notes)
             VALUES (:uid, :name, :dosage, :stock, :photo, :notes)'
        );
        $stmt->execute([':uid' => $d['user_id'], ':name' => $d['name'],
                         ':dosage' => $d['dosage'] ?? '', ':stock' => $d['stock'] ?? 0,
                         ':photo' => $d['photo_url'] ?? null,
                         ':notes' => $d['notes'] ?? null]);
        $mdnId = (int) $this->db->lastInsertId();
        $stmt2 = $this->db->prepare(
            'INSERT INTO tbl_medicationschedule (mdn_id, ms_ScheduledTime, ms_DaysOfWeek, ms_IsActive)
             VALUES (?, ?, ?, ?)'
        );
        $stmt2->execute([$mdnId, $d['scheduled_time'], $d['days_of_week'] ?? 'Mon,Tue,Wed,Thu,Fri,Sat,Sun', $d['is_active'] ?? 1]);
        $this->db->commit();
        return $mdnId;
    }
    public function update(int $id, array $d): bool|string {
        // Concurrent edit check
        if (!empty($d['expected_updated_at'])) {
            $stmt = $this->db->prepare('SELECT mdn_UpdatedAt FROM tbl_medication WHERE mdn_id = ?');
            $stmt->execute([$id]);
            $current = $stmt->fetchColumn();
            if ($current && $current !== $d['expected_updated_at']) {
                return 'conflict'; // Another user modified this medicine
            }
        }
        $updateFields = 'mdn_Name = :name, mdn_Dosage = :dosage, mdn_StockCount = :stock, mdn_Notes = :notes';
        $params = [':name' => $d['name'], ':dosage' => $d['dosage'] ?? '', ':stock' => $d['stock'],
                   ':notes' => $d['notes'] ?? null, ':id' => $id];
        if (array_key_exists('photo_url', $d)) {
            $updateFields .= ', mdn_PhotoURL = :photo';
            $params[':photo'] = $d['photo_url'];
        }
        $stmt = $this->db->prepare(
            'UPDATE tbl_medication
             SET ' . $updateFields . '
             WHERE mdn_id = :id'
        );
        $ok = $stmt->execute($params);
        if (!empty($d['ms_id'])) {
            $stmt2 = $this->db->prepare(
                'UPDATE tbl_medicationschedule
                 SET ms_ScheduledTime = :time, ms_DaysOfWeek = :days, ms_IsActive = :active
                 WHERE ms_id = :msid'
            );
            $stmt2->execute([':time' => $d['scheduled_time'], ':days' => $d['days_of_week'],
                              ':active' => $d['is_active'] ?? 1, ':msid' => $d['ms_id']]);
            $todayStr  = date('D');
            $todayDate = date('Y-m-d');
            $newDays   = array_map('trim', explode(',', $d['days_of_week'] ?? ''));
            $isActive  = (int)($d['is_active'] ?? 1);
            $todayInSchedule = in_array($todayStr, $newDays) || in_array('Everyday', $newDays);

            if (!$todayInSchedule || !$isActive) {
                $stmtDel = $this->db->prepare(
                    "DELETE FROM tbl_doselog
                     WHERE ms_id = ? AND dl_ScheduledDate = ? AND dl_Status IN ('pending', 'snoozed')"
                );
                $stmtDel->execute([(int)$d['ms_id'], $todayDate]);
            }
            if ($todayInSchedule && $isActive) {
                $stmtCheck = $this->db->prepare(
                    'SELECT dl_id FROM tbl_doselog WHERE ms_id = ? AND dl_ScheduledDate = ? LIMIT 1'
                );
                $stmtCheck->execute([(int)$d['ms_id'], $todayDate]);
                if (!$stmtCheck->fetch()) {
                    $stmtUser = $this->db->prepare('SELECT user_id FROM tbl_medication WHERE mdn_id = ? LIMIT 1');
                    $stmtUser->execute([$id]);
                    $medRow = $stmtUser->fetch();
                    if ($medRow) {
                        $stmtCreate = $this->db->prepare(
                            'INSERT INTO tbl_doselog (ms_id, user_id, dl_ScheduledDate, dl_Status) VALUES (?, ?, ?, "pending")'
                        );
                        $stmtCreate->execute([(int)$d['ms_id'], (int)$medRow['user_id'], $todayDate]);
                    }
                }
            }
        }
        return $ok;
    }
    public function updateStock(int $id, int $stock): bool {
        $stmt = $this->db->prepare('UPDATE tbl_medication SET mdn_StockCount = ? WHERE mdn_id = ?');
        return $stmt->execute([$stock, $id]);
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM tbl_medication WHERE mdn_id = ?');
        return $stmt->execute([$id]);
    }
    public function getLowStock(int $userId, int $threshold = 10): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_medication WHERE user_id = ? AND mdn_StockCount <= ?'
        );
        $stmt->execute([$userId, $threshold]);
        return $stmt->fetchAll();
    }
}