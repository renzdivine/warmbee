<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/MedicineModel.php';
require_once __DIR__ . '/../models/DoseLogModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/AlertModel.php';
require_once __DIR__ . '/../models/MessageModel.php';
require_once __DIR__ . '/../models/EmergencyContactModel.php';
class ElderController {
    private int   $userId;
    private array $elder;
    private UserModel             $users;
    private MedicineModel         $medicines;
    private DoseLogModel          $doseLogs;
    private AppointmentModel      $appointments;
    private AlertModel            $alerts;
    private MessageModel          $messages;
    private EmergencyContactModel $contacts;
    public function __construct() {
        $this->userId       = (int) ($_SESSION['user_id'] ?? 0);
        $this->users        = new UserModel();
        $this->medicines    = new MedicineModel();
        $this->doseLogs     = new DoseLogModel();
        $this->appointments = new AppointmentModel();
        $this->alerts       = new AlertModel();
        $this->messages     = new MessageModel();
        $this->contacts     = new EmergencyContactModel();
        $raw = $this->userId ? $this->users->findById($this->userId) : false;
        if (!$raw) {
            session_destroy();
            header('Location: index.php?page=welcome');
            exit;
        }
        $this->elder = $this->normalizeElder($raw);
        $this->users->touchActivity($this->userId);
    }
    private function normalizeElder(array $raw): array {
        $first = $raw['user_FirstName']  ?? $raw['first_name']  ?? '';
        $last  = $raw['user_LastName']   ?? $raw['last_name']   ?? '';
        return array_merge($raw, [
            'id'           => $raw['user_id']        ?? $raw['id']          ?? 0,
            'name'         => trim($first . ' ' . $last),
            'first_name'   => $first,
            'last_name'    => $last,
            'phone'        => $raw['user_PhoneNumber'] ?? $raw['phone']        ?? '',
            'pairing_code' => $raw['user_PairingCode'] ?? $raw['pairing_code'] ?? '',
            'blood_type'   => $raw['user_BloodType']   ?? $raw['blood_type']   ?? '',
            'allergies'    => $raw['user_Allergies']   ?? $raw['allergies']    ?? '',
            'photo_url'    => $raw['user_PhotoURL']    ?? $raw['photo_url']    ?? '',
        ]);
    }
    public function home(): void {
        $rawMedicines = $this->medicines->getAllByUser($this->userId);
        $rawLogs      = $this->doseLogs->getByUserAndDate($this->userId, date('Y-m-d'));
        $stats        = $this->doseLogs->getTodayStats($this->userId);
        $latestMsg    = $this->messages->getLatestForUser($this->userId);
        $medicines = $this->normalizeMedicines($rawMedicines);
        $todayLogs = $this->normalizeLogs($rawLogs);
        $data = [
            'elder'      => $this->elder,
            'medicines'  => $medicines,
            'today_logs' => $todayLogs,
            'stats'      => $stats,
            'adherence'  => $this->doseLogs->getAdherencePercent($this->userId),
            'streak'     => $this->calculateStreak(),
            'latest_msg' => $latestMsg,
            'tab'        => 'home',
        ];
        $this->render('elder/home', $data);
    }
    private function normalizeMedicines(array $rawMeds): array {
        return array_map(function($m) {
            return [
                'id'             => $m['mdn_id'] ?? $m['id'] ?? 0,
                'name'           => $m['mdn_Name'] ?? $m['name'] ?? '',
                'dosage'         => $m['mdn_Dosage'] ?? $m['dosage'] ?? '',
                'photo_url'      => $m['mdn_PhotoURL'] ?? $m['photo_url'] ?? '',
                'stock'          => $m['mdn_StockCount'] ?? $m['stock'] ?? 0,
                'scheduled_time' => $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '',
                'days_of_week'   => $m['ms_DaysOfWeek'] ?? $m['days_of_week'] ?? '',
                'is_active'      => $m['ms_IsActive'] ?? $m['is_active'] ?? 1,
            ];
        }, $rawMeds);
    }
    private function normalizeLogs(array $rawLogs): array {
        return array_map(function($l) {
            return [
                'id'                  => $l['dl_id'] ?? $l['id'] ?? 0,
                'medicine_id'         => $l['mdn_id'] ?? $l['medicine_id'] ?? 0,
                'status'              => $l['dl_Status'] ?? $l['status'] ?? 'pending',
                'scheduled_date'      => $l['dl_ScheduledDate'] ?? $l['scheduled_date'] ?? '',
                'action_timestamp'    => $l['dl_ActionTimestamp'] ?? $l['action_timestamp'] ?? null,
            ];
        }, $rawLogs);
    }
    public function takeDose(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dlId = (int) ($_POST['log_id'] ?? $_POST['dl_id'] ?? 0);
            if ($dlId) {
                $this->doseLogs->markTaken($dlId);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Great job! Medicine marked as taken! +10 🍯'];
            }
        }
        $this->redirectTab('home');
    }
    public function sos(): void {
        $lat = $_POST['lat'] ?? null;
        $lon = $_POST['lon'] ?? null;
        $this->alerts->createSos($this->userId, $lat ? (float)$lat : null, $lon ? (float)$lon : null);
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Emergency SOS sent! Family has been alerted!'];
        $this->redirectTab('home');
    }
    public function history(): void {
        $dates = [];
        for ($i = 0; $i < 7; $i++) {
            $d       = date('Y-m-d', strtotime("-{$i} days"));
            $dates[] = [
                'date' => $d,
                'logs' => $this->doseLogs->getByUserAndDate($this->userId, $d),
            ];
        }
        $data = [
            'elder' => $this->elder,
            'dates' => $dates,
            'tab'   => 'history',
        ];
        $this->render('elder/history', $data);
    }
    public function appointments(): void {
        $data = [
            'elder'    => $this->elder,
            'upcoming' => $this->appointments->getUpcoming($this->userId),
            'past'     => $this->appointments->getPast($this->userId),
            'tab'      => 'appointments',
        ];
        $this->render('elder/appointments', $data);
    }
    public function notifications(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            if ($action === 'clear_all') {
                $this->alerts->deleteAllByUser($this->userId);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'All notifications cleared.'];
            } else {
                $id = (int) ($_POST['alert_id'] ?? 0);
                if ($id) $this->alerts->acknowledgeMissed($id);
                else     $this->alerts->acknowledgeAllMissed($this->userId);
            }
            $this->redirectTab('notifications');
            return;
        }
        $data = [
            'elder'         => $this->elder,
            'missed_alerts' => $this->alerts->getMissedAlerts($this->userId),
            'sos_alerts'    => $this->alerts->getSosAlerts($this->userId),
            'unread'        => $this->alerts->countUnacknowledgedMissed($this->userId),
            'tab'           => 'notifications',
        ];
        $this->render('elder/notification', $data);
    }
    public function profile(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? 'update';
            if ($action === 'add_contact') {
                $this->contacts->create($this->userId, [
                    'name'         => trim($_POST['ec_name']         ?? ''),
                    'relationship' => trim($_POST['ec_relationship'] ?? ''),
                    'phone'        => trim($_POST['ec_phone']        ?? ''),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Emergency contact added!'];
            } elseif ($action === 'del_contact') {
                $this->contacts->delete((int) $_POST['ec_id']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Contact removed.'];
            } elseif ($action === 'remove_photo') {
                $this->users->update($this->userId, ['photo_url' => null]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Profile photo removed.'];
            } elseif ($action === 'update_photo') {
                if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
                    $base64 = $this->resizeAndEncodeImage($_FILES['profile_photo']['tmp_name'], 400);
                    if ($base64) {
                        $this->users->update($this->userId, ['photo_url' => $base64]);
                        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Profile photo updated!'];
                    } else {
                        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Failed to process image.'];
                    }
                }
            } elseif ($action === 'update_info') {
                $this->users->update($this->userId, [
                    'first_name' => trim($_POST['first_name'] ?? ''),
                    'last_name'  => trim($_POST['last_name']  ?? ''),
                    'phone'      => trim($_POST['phone']      ?? ''),
                    'blood_type' => trim($_POST['blood_type'] ?? ''),
                    'allergies'  => trim($_POST['allergies']  ?? ''),
                ]);
                $_SESSION['user_name'] = trim($_POST['first_name'] . ' ' . $_POST['last_name']);
                $_SESSION['flash']     = ['type' => 'success', 'msg' => 'Profile updated!'];
            }
            $this->redirectTab('profile');
            return;
        }
        $data = [
            'elder'    => $this->normalizeElder($this->users->findById($this->userId) ?: []),
            'messages' => $this->messages->getForUserToday($this->userId),
            'contacts' => $this->contacts->getByUser($this->userId),
            'tab'      => 'profile',
        ];
        $this->render('elder/profile', $data);
    }
    private function calculateStreak(): int {
        $streak = 0;
        for ($i = 0; $i <= 365; $i++) {
            $d    = date('Y-m-d', strtotime("-{$i} days"));
            $logs = $this->doseLogs->getByUserAndDate($this->userId, $d);
            if (empty($logs)) break;
            $missed = array_filter($logs, fn($l) => $l['dl_Status'] === 'missed');
            if (count($missed) > 0) break;
            $taken = array_filter($logs, fn($l) => $l['dl_Status'] === 'taken');
            if (count($taken) > 0) $streak++;
            else break;
        }
        return $streak;
    }
    private function render(string $view, array $data = []): void {
        extract($data);
        $flash             = $_SESSION['flash'] ?? null;
        $_SESSION['flash'] = null;
        require __DIR__ . "/../views/{$view}.php";
    }
    private function redirectTab(string $tab): void {
        header("Location: index.php?page=elder&tab={$tab}");
        exit;
    }
    private function resizeAndEncodeImage(string $tmpPath, int $maxWidth = 400): ?string {
        $mime = mime_content_type($tmpPath);
        // Fallback: if GD not available, encode raw but only if small enough
        if (!function_exists('imagecreatefromjpeg')) {
            $size = filesize($tmpPath);
            if ($size > 500000) return null; // reject files > 500KB without GD
            $data = file_get_contents($tmpPath);
            return 'data:' . $mime . ';base64,' . base64_encode($data);
        }
        $img = match($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($tmpPath),
            'image/png'  => @imagecreatefrompng($tmpPath),
            'image/gif'  => @imagecreatefromgif($tmpPath),
            'image/webp' => @imagecreatefromwebp($tmpPath),
            default => false,
        };
        if (!$img) return null;
        $origW = imagesx($img);
        $origH = imagesy($img);
        if ($origW <= $maxWidth) {
            $newW = $origW;
            $newH = $origH;
        } else {
            $newW = $maxWidth;
            $newH = (int)(($maxWidth / $origW) * $origH);
        }
        $resized = imagecreatetruecolor($newW, $newH);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        ob_start();
        imagejpeg($resized, null, 85);
        $data = ob_get_clean();
        imagedestroy($img);
        imagedestroy($resized);
        return 'data:image/jpeg;base64,' . base64_encode($data);
    }
}
