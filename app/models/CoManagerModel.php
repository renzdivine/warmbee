<?php

class CoManagerModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare('SELECT * FROM tbl_caregiver WHERE cm_Email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM tbl_caregiver WHERE cm_id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function create(array $d): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_caregiver (cm_FirstName, cm_MiddleName, cm_LastName, cm_Email, cm_Password, cm_PhoneNumber)
             VALUES (:fn, :mn, :ln, :email, :password, :phone)'
        );
        $stmt->execute([
            ':fn'       => $d['first_name'],
            ':mn'       => $d['middle_name'] ?? null,
            ':ln'       => $d['last_name'],
            ':email'    => $d['email'],
            ':password' => $d['password'],
            ':phone'    => $d['phone'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }
    public function update(int $id, array $d): bool {
        $updateFields = 'cm_FirstName = :fn, cm_MiddleName = :mn, cm_LastName = :ln, cm_Email = :email, cm_PhoneNumber = :phone';
        $params = [':fn' => $d['first_name'], ':mn' => $d['middle_name'] ?? null, ':ln' => $d['last_name'], ':email' => $d['email'], ':phone' => $d['phone'], ':id' => $id];
        if (array_key_exists('photo_url', $d)) {
            $updateFields .= ', cm_PhotoURL = :photo';
            $params[':photo'] = $d['photo_url'];
        }
        $stmt = $this->db->prepare(
            'UPDATE tbl_caregiver SET ' . $updateFields . ' WHERE cm_id = :id'
        );
        return $stmt->execute($params);
    }
    public function updatePassword(int $id, string $hashedPassword): bool {
        $stmt = $this->db->prepare('UPDATE tbl_caregiver SET cm_Password = ? WHERE cm_id = ?');
        return $stmt->execute([$hashedPassword, $id]);
    }
    public function linkElder(int $cmId, int $userId): void {
        $stmt = $this->db->prepare(
            'INSERT IGNORE INTO tbl_eldercomanagerlink (user_id, cm_id, lnk_Status) VALUES (?, ?, "pending")'
        );
        $stmt->execute([$userId, $cmId]);
    }
    public function isAlreadyLinked(int $cmId, int $userId): bool {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM tbl_eldercomanagerlink WHERE cm_id = ? AND user_id = ? AND lnk_Status IN ("active","pending")');
        $stmt->execute([$cmId, $userId]);
        return (int)$stmt->fetchColumn() > 0;
    }
    public function getPendingRequests(int $userId): array {
        $stmt = $this->db->prepare(
            'SELECT l.lnk_id, l.cm_id, l.lnk_LinkedAt, c.cm_FirstName, c.cm_LastName, c.cm_Email, c.cm_PhotoURL
             FROM tbl_eldercomanagerlink l
             JOIN tbl_caregiver c ON l.cm_id = c.cm_id
             WHERE l.user_id = ? AND l.lnk_Status = "pending"
             ORDER BY l.lnk_LinkedAt DESC'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }
    public function acceptLink(int $lnkId, int $userId): bool {
        $stmt = $this->db->prepare('UPDATE tbl_eldercomanagerlink SET lnk_Status = "active" WHERE lnk_id = ? AND user_id = ?');
        return $stmt->execute([$lnkId, $userId]);
    }
    public function denyLink(int $lnkId, int $userId): bool {
        $stmt = $this->db->prepare('DELETE FROM tbl_eldercomanagerlink WHERE lnk_id = ? AND user_id = ? AND lnk_Status = "pending"');
        return $stmt->execute([$lnkId, $userId]);
    }
    public function unlinkElder(int $cmId, int $userId): void {
        $stmt = $this->db->prepare('DELETE FROM tbl_eldercomanagerlink WHERE cm_id = ? AND user_id = ?');
        $stmt->execute([$cmId, $userId]);
    }
    public function getLinkedElderIds(int $cmId): array {
        try {
            $stmt = $this->db->prepare('SELECT user_id FROM tbl_eldercomanagerlink WHERE cm_id = ? AND lnk_Status = "active"');
            $stmt->execute([$cmId]);
            return array_column($stmt->fetchAll(), 'user_id');
        } catch (\PDOException $e) {
            $stmt = $this->db->prepare('SELECT user_id FROM tbl_eldercomanagerlink WHERE cm_id = ?');
            $stmt->execute([$cmId]);
            return array_column($stmt->fetchAll(), 'user_id');
        }
    }
    public function getLinkedManagerId(int $userId): int|false {
        try {
            $stmt = $this->db->prepare('SELECT cm_id FROM tbl_eldercomanagerlink WHERE user_id = ? AND lnk_Status = "active" LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch();
            return $row ? (int)$row['cm_id'] : false;
        } catch (\PDOException $e) {
            $stmt = $this->db->prepare('SELECT cm_id FROM tbl_eldercomanagerlink WHERE user_id = ? LIMIT 1');
            $stmt->execute([$userId]);
            $row = $stmt->fetch();
            return $row ? (int)$row['cm_id'] : false;
        }
    }
    public function getLinkedManagers(int $userId): array {
        // Try with lnk_Status filter first, fall back to without if column doesn't exist
        try {
            $stmt = $this->db->prepare(
                'SELECT c.* FROM tbl_caregiver c
                 JOIN tbl_eldercomanagerlink l ON c.cm_id = l.cm_id
                 WHERE l.user_id = ? AND l.lnk_Status = "active"
                 ORDER BY c.cm_id ASC'
            );
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (\PDOException $e) {
            // Fallback if lnk_Status column doesn't exist yet
            $stmt = $this->db->prepare(
                'SELECT c.* FROM tbl_caregiver c
                 JOIN tbl_eldercomanagerlink l ON c.cm_id = l.cm_id
                 WHERE l.user_id = ?
                 ORDER BY c.cm_id ASC'
            );
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        }
    }
    public function set2faSecret(int $id, string $secret): void {
        $this->db->prepare('UPDATE tbl_caregiver SET cm_2fa_secret = ?, cm_2fa_enabled = 1 WHERE cm_id = ?')
                 ->execute([$secret, $id]);
    }
    public function disable2fa(int $id): void {
        $this->db->prepare('UPDATE tbl_caregiver SET cm_2fa_secret = NULL, cm_2fa_enabled = 0 WHERE cm_id = ?')
                 ->execute([$id]);
    }
    public function get2faSecret(int $id): ?string {
        $stmt = $this->db->prepare('SELECT cm_2fa_secret FROM tbl_caregiver WHERE cm_id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row ? ($row['cm_2fa_secret'] ?? null) : null;
    }
    public function is2faEnabled(int $id): bool {
        $stmt = $this->db->prepare('SELECT cm_2fa_enabled FROM tbl_caregiver WHERE cm_id = ? LIMIT 1');
        $stmt->execute([$id]);
        $row = $stmt->fetch();
        return $row && (bool)$row['cm_2fa_enabled'];
    }
}
