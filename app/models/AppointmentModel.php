<?php

class AppointmentModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
        $this->migrate();
    }
    private function migrate(): void {
        try {
            $stmt = $this->db->query("SHOW COLUMNS FROM `tbl_appointment` LIKE 'apm_Reminder1DaySent'");
            if ($stmt->rowCount() === 0) {
                $this->db->exec("ALTER TABLE `tbl_appointment` ADD COLUMN `apm_Reminder1DaySent` tinyint(1) DEFAULT 0");
                $this->db->exec("ALTER TABLE `tbl_appointment` ADD COLUMN `apm_Reminder1HourSent` tinyint(1) DEFAULT 0");
            }
            $stmt2 = $this->db->query("SHOW COLUMNS FROM `tbl_appointment` LIKE 'apm_Attended'");
            if ($stmt2->rowCount() === 0) {
                $this->db->exec("ALTER TABLE `tbl_appointment` ADD COLUMN `apm_Attended` enum('pending','yes','no') NOT NULL DEFAULT 'pending'");
            }
        } catch (PDOException $e) { }
    }
    public function getRecentUnconfirmed(int $userId): array {
        // Get appointments that ended 90 min ago but haven't been confirmed (within 48h window)
        $cutoff = date('Y-m-d H:i:s', strtotime('-90 minutes'));
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare(
            "SELECT * FROM tbl_appointment
             WHERE user_id = ? AND apm_DateTime <= ? AND apm_DateTime >= DATE_SUB(?, INTERVAL 48 HOUR)
             AND apm_Attended = 'pending'
             ORDER BY apm_DateTime DESC LIMIT 1"
        );
        $stmt->execute([$userId, $cutoff, $now]);
        return $stmt->fetchAll();
    }
    public function markAttended(int $id, string $status): bool {
        $stmt = $this->db->prepare("UPDATE tbl_appointment SET apm_Attended = ? WHERE apm_id = ?");
        return $stmt->execute([$status, $id]);
    }
    public function getUpcoming(int $userId): array {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_appointment
             WHERE user_id = ? AND apm_DateTime >= ?
             ORDER BY apm_DateTime ASC'
        );
        $stmt->execute([$userId, $now]);
        return $stmt->fetchAll();
    }
    public function getPast(int $userId): array {
        $now = date('Y-m-d H:i:s');
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_appointment
             WHERE user_id = ? AND apm_DateTime < ?
             ORDER BY apm_DateTime DESC'
        );
        $stmt->execute([$userId, $now]);
        return $stmt->fetchAll();
    }
    public function getAll(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_appointment WHERE user_id = ? ORDER BY apm_DateTime DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function getByMonth(int $userId, int $year, int $month): array {
        $start = sprintf('%04d-%02d-01', $year, $month);
        $end   = date('Y-m-t', mktime(0, 0, 0, $month, 1, $year));
        $stmt  = $this->db->prepare(
            'SELECT * FROM tbl_appointment
             WHERE user_id = ? AND DATE(apm_DateTime) BETWEEN ? AND ?
             ORDER BY apm_DateTime ASC'
        );
        $stmt->execute([$userId, $start, $end]);
        return $stmt->fetchAll();
    }
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM tbl_appointment WHERE apm_id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create(array $d): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_appointment (user_id, cm_id, apm_DoctorName, apm_Location, apm_DateTime, apm_ClinicalNotes)
             VALUES (:uid, :cmid, :doc, :loc, :dt, :notes)'
        );
        $stmt->execute([
            ':uid'   => $d['user_id'],
            ':cmid'  => $d['cm_id'],
            ':doc'   => $d['doctor_name'],
            ':loc'   => $d['location']       ?? '',
            ':dt'    => $d['datetime'],
            ':notes' => $d['notes']          ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }
    public function update(int $id, array $d): bool {
        $stmt = $this->db->prepare(
            'UPDATE tbl_appointment
             SET apm_DoctorName = :doc, apm_Location = :loc,
                 apm_DateTime = :dt, apm_ClinicalNotes = :notes
             WHERE apm_id = :id'
        );
        return $stmt->execute([
            ':doc'   => $d['doctor_name'],
            ':loc'   => $d['location'],
            ':dt'    => $d['datetime'],
            ':notes' => $d['notes'],
            ':id'    => $id,
        ]);
    }
    public function delete(int $id): bool {
        $stmt = $this->db->prepare('DELETE FROM tbl_appointment WHERE apm_id = ?');
        return $stmt->execute([$id]);
    }
    public function sweepReminders(): void {
        require_once __DIR__ . '/MessageModel.php';
        $messages = new MessageModel();
        $tomorrowDate = date('Y-m-d', strtotime('+1 day'));
        $stmt = $this->db->prepare(
            "SELECT * FROM tbl_appointment 
             WHERE apm_Reminder1DaySent = 0 
             AND DATE(apm_DateTime) = ?"
        );
        $stmt->execute([$tomorrowDate]);
        $oneDay = $stmt->fetchAll();
        foreach ($oneDay as $app) {
            $date = date('Y-m-d');
            $time = date('g:i A', strtotime($app['apm_DateTime']));
            $doc = $app['apm_DoctorName'];
            $body = "Reminder: You have an appointment with {$doc} tomorrow at {$time}.";
            $messages->send($app['cm_id'], $app['user_id'], $body, $date, $app['apm_id']);
            $this->db->prepare("UPDATE tbl_appointment SET apm_Reminder1DaySent = 1 WHERE apm_id = ?")->execute([$app['apm_id']]);
        }
        $now = date('Y-m-d H:i:s');
        $plus1 = date('Y-m-d H:i:s', strtotime('+1 hour'));
        $stmt = $this->db->prepare(
            "SELECT * FROM tbl_appointment 
             WHERE apm_Reminder1HourSent = 0 
             AND apm_DateTime >= ? AND apm_DateTime <= ?"
        );
        $stmt->execute([$now, $plus1]);
        $oneHour = $stmt->fetchAll();
        foreach ($oneHour as $app) {
            $date = date('Y-m-d');
            $time = date('g:i A', strtotime($app['apm_DateTime']));
            $doc = $app['apm_DoctorName'];
            $body = "Reminder: You have an appointment with {$doc} today at {$time}!";
            $messages->send($app['cm_id'], $app['user_id'], $body, $date, $app['apm_id']);
            $this->db->prepare("UPDATE tbl_appointment SET apm_Reminder1HourSent = 1 WHERE apm_id = ?")->execute([$app['apm_id']]);
        }
    }
}