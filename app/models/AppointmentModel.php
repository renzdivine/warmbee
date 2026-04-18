<?php
require_once __DIR__ . '/../../config/Database.php';
class AppointmentModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function getUpcoming(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_appointment
             WHERE user_id = ? AND apm_DateTime >= NOW()
             ORDER BY apm_DateTime ASC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function getPast(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_appointment
             WHERE user_id = ? AND apm_DateTime < NOW()
             ORDER BY apm_DateTime DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function getAll(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT * FROM tbl_appointment WHERE user_id = ? ORDER BY apm_DateTime DESC'
        );
        $stmt->execute([$userId]);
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
}