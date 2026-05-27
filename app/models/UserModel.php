<?php
require_once __DIR__ . '/../../config/Database.php';
class UserModel {
    private PDO $db;
    public function __construct() {
        $this->db = Database::getInstance();
    }
    public function findById(int $id): array|false {
        $stmt = $this->db->prepare('SELECT * FROM tbl_user WHERE user_id = ? LIMIT 1');
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
    public function findByPairingCode(string $code): array|false {
        $stmt = $this->db->prepare('SELECT * FROM tbl_user WHERE user_PairingCode = ? LIMIT 1');
        $stmt->execute([$code]);
        return $stmt->fetch();
    }
    public function findByEmail(string $email): array|false {
        $stmt = $this->db->prepare('SELECT * FROM tbl_user WHERE user_Email = ? LIMIT 1');
        $stmt->execute([$email]);
        return $stmt->fetch();
    }
    public function getAll(): array {
        return $this->db->query('SELECT * FROM tbl_user ORDER BY user_DateAdded DESC')->fetchAll();
    }
    public function create(array $d): int {
        $stmt = $this->db->prepare(
            'INSERT INTO tbl_user (user_FirstName, user_LastName, user_Email, user_Password, user_PhoneNumber,
                                   user_PIN, user_PairingCode, user_BloodType, user_Allergies)
             VALUES (:fn, :ln, :email, :pass, :phone, :pin, :pair, :blood, :allergy)'
        );
        $stmt->execute([
            ':fn'     => $d['first_name'],
            ':ln'     => $d['last_name'],
            ':email'  => $d['email']       ?? null,
            ':pass'   => $d['password']    ?? null,
            ':phone'  => $d['phone']       ?? null,
            ':pin'    => $d['pin']         ?? null,
            ':pair'   => $d['pairing_code'],
            ':blood'  => $d['blood_type']  ?? null,
            ':allergy'=> $d['allergies']   ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }
    public function update(int $id, array $d): bool {
        $fields = [];
        $params = [':id' => $id];
        
        $mapping = [
            'first_name' => 'user_FirstName',
            'last_name'  => 'user_LastName',
            'phone'      => 'user_PhoneNumber',
            'photo_url'  => 'user_PhotoURL',
            'blood_type' => 'user_BloodType',
            'allergies'  => 'user_Allergies',
            'date_of_birth'  => 'user_DateOfBirth',
            'medical_notes'  => 'user_MedicalNotes',
            'honey_drops'=> 'user_HoneyDrops'
        ];

        foreach ($mapping as $key => $col) {
            if (array_key_exists($key, $d)) {
                $fields[] = "$col = :$key";
                $params[":$key"] = $d[$key];
            }
        }

        if (empty($fields)) return false;

        $sql = "UPDATE tbl_user SET " . implode(', ', $fields) . " WHERE user_id = :id";
        return $this->db->prepare($sql)->execute($params);
    }
    public function touchActivity(int $id): void {
        $this->db->prepare('UPDATE tbl_user SET user_LastAppActivity = NOW() WHERE user_id = ?')
                 ->execute([$id]);
    }
    public function updatePassword(int $id, string $hash): bool {
        return $this->db->prepare('UPDATE tbl_user SET user_PIN = ? WHERE user_id = ?')
                        ->execute([$hash, $id]);
    }
    public function getLinkedElder(int $cmId): array|false {
        $stmt = $this->db->prepare(
            'SELECT u.* FROM tbl_user u
             JOIN tbl_eldercomanagerlink l ON u.user_id = l.user_id
             WHERE l.cm_id = ? LIMIT 1'
        );
        $stmt->execute([$cmId]);
        return $stmt->fetch();
    }
    public function getAllLinkedElders(int $cmId): array {
        $stmt = $this->db->prepare(
            'SELECT u.* FROM tbl_user u
             JOIN tbl_eldercomanagerlink l ON u.user_id = l.user_id
             WHERE l.cm_id = ?
             ORDER BY u.user_id ASC'
        );
        $stmt->execute([$cmId]);
        return $stmt->fetchAll();
    }
}