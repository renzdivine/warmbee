<?php
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/MedicineModel.php';
require_once __DIR__ . '/../models/DoseLogModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/AlertModel.php';
require_once __DIR__ . '/../models/MessageModel.php';
require_once __DIR__ . '/../models/EmergencyContactModel.php';
require_once __DIR__ . '/../models/CoManagerModel.php';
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
    private CoManagerModel        $managers;
    public function __construct() {
        $this->userId       = (int) ($_SESSION['user_id'] ?? 0);
        $this->users        = new UserModel();
        $this->medicines    = new MedicineModel();
        $this->doseLogs     = new DoseLogModel();
        $this->appointments = new AppointmentModel();
        $this->alerts       = new AlertModel();
        $this->messages     = new MessageModel();
        $this->contacts     = new EmergencyContactModel();
        $this->managers     = new CoManagerModel();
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
        $first = ucwords(strtolower(trim($raw['user_FirstName']  ?? $raw['first_name']  ?? '')));
        $last  = ucwords(strtolower(trim($raw['user_LastName']   ?? $raw['last_name']   ?? '')));
        return array_merge($raw, [
            'id'           => $raw['user_id']        ?? $raw['id']          ?? 0,
            'name'         => trim($first . ' ' . $last),
            'first_name'   => $first,
            'last_name'    => $last,
            'phone'        => $raw['user_PhoneNumber'] ?? $raw['phone']        ?? '',
            'pairing_code' => $raw['user_PairingCode'] ?? $raw['pairing_code'] ?? '',
            'blood_type'   => $raw['user_BloodType']   ?? $raw['blood_type']   ?? '',
            'allergies'    => $raw['user_Allergies']   ?? $raw['allergies']    ?? '',
            'date_of_birth'=> $raw['user_DateOfBirth'] ?? $raw['date_of_birth'] ?? '',
            'medical_notes'=> $raw['user_MedicalNotes']?? $raw['medical_notes'] ?? '',
            'photo_url'    => $raw['user_PhotoURL']    ?? $raw['photo_url']    ?? '',
            'honey_drops'  => (int)($raw['user_HoneyDrops'] ?? $raw['honey_drops'] ?? 0),
        ]);
    }
    public function home(): void {
        $rawMedicines = $this->medicines->getAllByUser($this->userId);
        $rawLogs      = $this->doseLogs->getByUserAndDate($this->userId, date('Y-m-d'));
        $homeMessages = $this->messages->getActiveForHome($this->userId);
        $medicines = $this->normalizeMedicines($rawMedicines);
        $todayLogs = $this->normalizeLogs($rawLogs);
        $todayStr = date('D');
        $todayMedicines = [];
        foreach ($medicines as $m) {
            $days = array_map('trim', explode(',', $m['days_of_week']));
            if (in_array($todayStr, $days) || in_array('Everyday', $days) || empty($m['days_of_week'])) {
                $todayMedicines[] = $m;
            }
        }
        $taken = 0; $missed = 0; $pending = 0;
        $logMap = [];
        foreach ($todayLogs as $l) { $logMap[$l['ms_id']] = $l; }
        foreach ($todayMedicines as $m) {
            $log = $logMap[$m['ms_id']] ?? null;
            $status = $log ? $log['status'] : 'pending';
            if ($status === 'taken') $taken++;
            elseif ($status === 'missed') $missed++;
            else $pending++;
        }
        $stats = ['taken' => $taken, 'missed' => $missed, 'pending' => $pending];
        $data = [
            'elder'         => $this->elder,
            'medicines'     => $todayMedicines,
            'today_logs'    => $todayLogs,
            'stats'         => $stats,
            'adherence'     => $this->doseLogs->getAdherencePercent($this->userId),
            'streak'        => $this->calculateStreak(),
            'home_messages' => $homeMessages,
            'low_stock'     => $this->medicines->getLowStock($this->userId),
            'upcoming_appointments' => $this->appointments->getUpcoming($this->userId),
            'unconfirmed_appts' => $this->appointments->getRecentUnconfirmed($this->userId),
            'tab'           => 'home',
        ];
        $this->render('elder/home', $data);
    }
    private function normalizeMedicines(array $rawMeds): array {
        return array_map(function($m) {
            return [
                'id'             => $m['mdn_id'] ?? $m['id'] ?? 0,
                'ms_id'          => $m['ms_id'] ?? 0,
                'name'           => ucwords(strtolower(trim($m['mdn_Name'] ?? $m['name'] ?? ''))),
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
                'ms_id'               => $l['ms_id'] ?? 0,
                'status'              => $l['dl_Status'] ?? $l['status'] ?? 'pending',
                'scheduled_date'      => $l['dl_ScheduledDate'] ?? $l['scheduled_date'] ?? '',
                'action_timestamp'    => $l['dl_ActionTimestamp'] ?? $l['action_timestamp'] ?? null,
                'snooze_until'        => $l['dl_SnoozeUntil'] ?? $l['snooze_until'] ?? null,
            ];
        }, $rawLogs);
    }
    public function takeDose(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dlId = (int) ($_POST['log_id'] ?? $_POST['dl_id'] ?? 0);
            $msId = (int) ($_POST['ms_id'] ?? 0);
            if ($dlId === 0 && $msId > 0) {
                $logs = $this->doseLogs->getByUserAndDate($this->userId, date('Y-m-d'));
                foreach ($logs as $l) {
                    if (($l['ms_id'] ?? 0) == $msId) {
                        $dlId = (int)($l['dl_id'] ?? $l['id'] ?? 0);
                        break;
                    }
                }
                if ($dlId === 0) { $dlId = $this->doseLogs->create($this->userId, $msId, date('Y-m-d')); }
            }
            if ($dlId) {
                $db = Database::getInstance();
                // Verify this dose belongs to the current user
                $ownerCheck = $db->prepare('SELECT dl_Status FROM tbl_doselog WHERE dl_id = ? AND user_id = ?');
                $ownerCheck->execute([$dlId, $this->userId]);
                $status = $ownerCheck->fetchColumn();
                if ($status === false) { $status = 'taken'; } // Not found or not owned — treat as already taken
                $firstDose = false;
                if ($status !== 'taken') {
                    $this->doseLogs->markTaken($dlId);
                    $medRow = $db->prepare(
                        'SELECT m.mdn_id, m.mdn_StockCount
                         FROM tbl_doselog dl
                         JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id
                         JOIN tbl_medication m ON ms.mdn_id = m.mdn_id
                         WHERE dl.dl_id = ? LIMIT 1'
                    );
                    $medRow->execute([$dlId]);
                    $med = $medRow->fetch();
                    if ($med && (int)$med['mdn_StockCount'] > 0) {
                        $this->medicines->updateStock((int)$med['mdn_id'], (int)$med['mdn_StockCount'] - 1);
                    }
                    $allTodayLogs = $this->doseLogs->getByUserAndDate($this->userId, date('Y-m-d'));
                    $takenCount = 0;
                    foreach ($allTodayLogs as $l) {
                        $s = $l['dl_Status'] ?? $l['status'] ?? '';
                        if ($s === 'taken') $takenCount++;
                    }
                    if ($takenCount === 1) { $firstDose = true; }
                    $currentDrops = (int) ($this->elder['honey_drops'] ?? 0);
                    $this->users->update($this->userId, ['honey_drops' => $currentDrops + 10]);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Great job! Medicine marked as taken! +10 Honey Drops'];
                } else { $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Medicine was already marked as taken.']; }
                if (isset($_POST['ajax'])) {
                    $affirmation = null;
                    if ($firstDose) {
                        $latestMsg = $this->messages->getLatestForUser($this->userId);
                        if ($latestMsg) {
                            $msgId   = $latestMsg['am_id'] ?? 0;
                            $today   = date('Y-m-d');
                            $shownKey = 'aff_shown_' . $this->userId;
                            $alreadyShown = isset($_SESSION[$shownKey]) && $_SESSION[$shownKey]['msg_id'] === $msgId && $_SESSION[$shownKey]['date'] === $today;
                            if (!$alreadyShown) {
                                $affirmation = [ 'body' => $latestMsg['am_MessageContent'] ?? '', 'sender' => $latestMsg['sender_name'] ?? 'Family' ];
                                $_SESSION[$shownKey] = ['msg_id' => $msgId, 'date' => $today];
                            }
                        }
                    }
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'first_dose' => $firstDose, 'affirmation' => $affirmation]);
                    exit;
                }
            }
        }
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true, 'first_dose' => false, 'affirmation' => null]);
            exit;
        }
        $this->redirectTab('home');
    }
    public function snoozeDose(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dlId = (int) ($_POST['log_id'] ?? 0);
            $msId = (int) ($_POST['ms_id'] ?? 0);
            if ($dlId === 0 && $msId > 0) {
                $logs = $this->doseLogs->getByUserAndDate($this->userId, date('Y-m-d'));
                foreach ($logs as $l) {
                    if (($l['ms_id'] ?? 0) == $msId) {
                        $dlId = (int)($l['dl_id'] ?? $l['id'] ?? 0);
                        break;
                    }
                }
                if ($dlId === 0) { $dlId = $this->doseLogs->create($this->userId, $msId, date('Y-m-d')); }
            }
            if ($dlId) {
                $this->doseLogs->markSnoozed($dlId, 5);
                $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Alarm snoozed for 5 minutes.'];
            }
        }
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        $this->redirectTab('home');
    }
    public function missDose(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $dlId = (int) ($_POST['log_id'] ?? 0);
            $msId = (int) ($_POST['ms_id'] ?? 0);
            $reason = trim($_POST['reason'] ?? '');
            if ($dlId === 0 && $msId > 0) {
                $logs = $this->doseLogs->getByUserAndDate($this->userId, date('Y-m-d'));
                foreach ($logs as $l) {
                    if (($l['ms_id'] ?? 0) == $msId) {
                        $dlId = (int)($l['dl_id'] ?? $l['id'] ?? 0);
                        break;
                    }
                }
                if ($dlId === 0) { $dlId = $this->doseLogs->create($this->userId, $msId, date('Y-m-d')); }
            }
            if ($dlId) {
                $stmt = Database::getInstance()->prepare('SELECT dl_Status FROM tbl_doselog WHERE dl_id = ?');
                $stmt->execute([$dlId]);
                $status = $stmt->fetchColumn();
                if ($status !== 'taken' && $status !== 'missed') {
                    $this->doseLogs->markMissed($dlId, $reason ?: null);
                    $this->doseLogs->createMissedAlert($dlId, $this->userId);
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Dose marked as missed. Family has been notified.'];
                } else { $_SESSION['flash'] = ['type' => 'info', 'msg' => 'Medicine was already logged.']; }
            }
        }
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        $this->redirectTab('home');
    }
    public function sos(): void {
        $lat = $_POST['lat'] ?? null;
        $lon = $_POST['lon'] ?? null;
        $latVal = ($lat !== null && $lat !== '') ? (float)$lat : null;
        $lonVal = ($lon !== null && $lon !== '') ? (float)$lon : null;
        if ($latVal !== null && $lonVal !== null) {
            $latest = $this->alerts->getLatestSos($this->userId);
            if ($latest && empty($latest['sos_CancelledAt'])
                && empty($latest['sos_GpsLatitude'])
                && strtotime($latest['sos_TriggeredAt']) >= time() - 30
            ) {
                $this->alerts->updateSosLocation((int)$latest['sos_id'], $latVal, $lonVal);
                if (isset($_POST['ajax'])) {
                    header('Content-Type: application/json');
                    echo json_encode(['success' => true, 'updated' => true]);
                    exit;
                }
                $this->redirectTab('home');
                return;
            }
        }

        $this->alerts->createSos($this->userId, $latVal, $lonVal);

        // Send SOS email to all linked caregivers (runs immediately on SOS creation)
        try {
            $linkedManagers = $this->managers->getLinkedManagers($this->userId);
            if (!empty($linkedManagers)) {
                require_once __DIR__ . '/../../config/mail.php';
                $elderName = trim(($this->elder['first_name'] ?? '') . ' ' . ($this->elder['last_name'] ?? ''));
                $gpsText = ($latVal && $lonVal) ? "GPS: {$latVal}, {$lonVal}" : 'GPS location being acquired...';
                $mapLink = ($latVal && $lonVal) ? "https://maps.google.com/?q={$latVal},{$lonVal}" : '';
                $time = date('g:i A, M j');
                foreach ($linkedManagers as $mgr) {
                    $mgrEmail = $mgr['cm_Email'] ?? '';
                    if (!$mgrEmail || !filter_var($mgrEmail, FILTER_VALIDATE_EMAIL)) continue;
                    $subject = 'EMERGENCY SOS — ' . $elderName . ' needs help!';
                    $body = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>'
                        . '<body style="margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:#F0F4F8;">'
                        . '<table width="100%" cellpadding="0" cellspacing="0" style="background:#F0F4F8;padding:40px 20px;">'
                        . '<tr><td align="center">'
                        . '<table width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.08);">'
                        // Header — red gradient
                        . '<tr><td style="background:linear-gradient(135deg,#EF4444 0%,#B91C1C 100%);padding:36px 32px;text-align:center;">'
                        . '<div style="font-size:28px;font-weight:900;color:#ffffff;letter-spacing:-0.5px;">⚠️ EMERGENCY SOS</div>'
                        . '<div style="font-size:13px;color:rgba(255,255,255,0.8);margin-top:8px;font-weight:600;">' . htmlspecialchars($elderName) . ' triggered an SOS alert</div>'
                        . '</td></tr>'
                        // Body
                        . '<tr><td style="padding:32px;">'
                        // Alert icon
                        . '<div style="text-align:center;margin-bottom:24px;">'
                        . '<div style="width:64px;height:64px;border-radius:50%;background:#FEF2F2;border:2px solid #FECACA;display:inline-block;line-height:64px;text-align:center;">'
                        . '<img src="https://img.icons8.com/ios-filled/50/DC2626/alarm.png" width="28" height="28" alt="" style="vertical-align:middle;">'
                        . '</div>'
                        . '</div>'
                        // Info rows
                        . '<div style="background:#F8FAFC;border:1.5px solid #E2E8F0;border-radius:14px;padding:20px;margin-bottom:24px;">'
                        . '<div style="display:flex;margin-bottom:12px;"><span style="font-size:13px;font-weight:700;color:#64748B;min-width:80px;">Time</span><span style="font-size:14px;font-weight:700;color:#1E293B;">' . $time . '</span></div>'
                        . '<div style="height:1px;background:#E2E8F0;margin:0 0 12px;"></div>'
                        . '<div style="display:flex;"><span style="font-size:13px;font-weight:700;color:#64748B;min-width:80px;">Location</span><span style="font-size:14px;font-weight:700;color:#1E293B;">' . $gpsText . '</span></div>'
                        . '</div>'
                        // Map button
                        . ($mapLink ? '<div style="text-align:center;margin-bottom:24px;"><table cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;width:280px;"><tr><td align="center" bgcolor="#EF4444" style="background:#EF4444;border-radius:14px;padding:0;"><a href="' . $mapLink . '" style="display:block;padding:16px 0;width:280px;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Arial,sans-serif;font-size:15px;font-weight:800;color:#ffffff;text-decoration:none;border-radius:14px;text-align:center;"><img src="https://warmbee.bsit2a.com/assets/images/location.png" width="16" height="16" alt="" style="vertical-align:middle;margin-right:6px;">View Location on Map</a></td></tr></table></div>' : '')
                        // Warning
                        . '<div style="background:#FEF2F2;border:1.5px solid #FECACA;border-radius:12px;padding:14px 18px;margin-bottom:16px;">'
                        . '<p style="margin:0;font-size:13px;color:#991B1B;line-height:1.6;font-weight:600;">Please check on <strong>' . htmlspecialchars($elderName) . '</strong> immediately. If you cannot reach them, consider calling emergency services.</p>'
                        . '</div>'
                        // Open app button
                        . '<div style="text-align:center;"><table cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;width:280px;"><tr><td align="center" bgcolor="#1E293B" style="background:#1E293B;border-radius:14px;padding:0;"><a href="https://warmbee.bsit2a.com" style="display:block;padding:14px 0;width:280px;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Arial,sans-serif;font-size:14px;font-weight:700;color:#ffffff;text-decoration:none;border-radius:14px;text-align:center;">Open WarmBee for Live Updates</a></td></tr></table></div>'
                        . '</td></tr>'
                        // Footer
                        . '<tr><td style="padding:20px 32px 28px;background:#F8FAFC;border-top:1px solid #E2E8F0;text-align:center;">'
                        . '<p style="margin:0 0 4px;font-size:12px;color:#94A3B8;">This is an automated emergency alert from <strong style="color:#64748B;">WarmBee</strong>.</p>'
                        . '<p style="margin:0;font-size:12px;color:#CBD5E1;">Do not reply to this email.</p>'
                        . '</td></tr>'
                        . '</table>'
                        . '</td></tr></table>'
                        . '</body></html>';
                    smtpSendEmail($mgrEmail, $subject, $body);
                }
            }
        } catch (\Exception $e) {
            // Don't let email failure block the SOS alert
        }

        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Emergency SOS sent! Family has been alerted!'];
        if (isset($_POST['ajax'])) {
            header('Content-Type: application/json');
            echo json_encode(['success' => true]);
            exit;
        }
        $this->redirectTab('home');
    }
    public function cancelSos(): void {
        $this->alerts->cancelLatestSos($this->userId);
        header('Content-Type: application/json');
        echo json_encode(['cancelled' => true]);
        exit;
    }
    public function history(): void {
        $dates = [];
        $daysInMonth = (int)date('t');
        $currentMonth = date('Y-m');
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $d = $currentMonth . '-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT);
            $dates[$d] = [ 'date' => $d, 'logs' => $this->doseLogs->getByUserAndDate($this->userId, $d) ];
        }
        $data = [ 'elder' => $this->elder, 'dates' => $dates, 'tab' => 'history' ];
        $this->render('elder/history', $data);
    }
    public function schedules(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            $photoUrl = null;
            if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
                $ext = validate_image_upload($_FILES['photo']);
                if ($ext) {
                    $filename = uniqid('med_') . '.' . $ext;
                    $target = __DIR__ . '/../../public/assets/images/' . $filename;
                    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) { $photoUrl = 'assets/images/' . $filename; }
                }
            }
            if ($action === 'add_med') {
                $name   = ucwords(strtolower(trim($_POST['name'] ?? '')));
                $dosage = trim($_POST['dosage'] ?? '');
                if (empty($name) || empty($dosage)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Medicine name and dosage are required.'];
                    header('Location: index.php?page=elder&tab=schedules');
                    exit;
                }
                $this->medicines->create([
                    'user_id'        => $this->userId,
                    'name'           => $name,
                    'dosage'         => $dosage,
                    'scheduled_time' => trim($_POST['scheduled_time'] ?? '08:00:00'),
                    'days_of_week'   => trim($_POST['days_of_week']   ?? 'Mon,Tue,Wed,Thu,Fri,Sat,Sun'),
                    'stock'          => (int) ($_POST['stock']        ?? 0),
                    'photo_url'      => $photoUrl,
                    'notes'          => trim($_POST['notes']          ?? ''),
                    'is_active'      => (int) ($_POST['is_active']    ?? 1),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Medicine added!'];
            }
            if ($action === 'edit_med') {
                $med = $this->medicines->findById((int) $_POST['id']);
                if (!$med || (int)($med['user_id'] ?? 0) !== $this->userId) {
                    header('Location: index.php?page=elder&tab=schedules'); exit;
                }
                $name   = ucwords(strtolower(trim($_POST['name'] ?? '')));
                $dosage = trim($_POST['dosage'] ?? '');
                if (empty($name) || empty($dosage)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Medicine name and dosage cannot be empty.'];
                    header('Location: index.php?page=elder&tab=schedules');
                    exit;
                }
                $updateData = [
                    'name'           => $name,
                    'dosage'         => $dosage,
                    'scheduled_time' => trim($_POST['scheduled_time'] ?? ''),
                    'days_of_week'   => trim($_POST['days_of_week']   ?? ''),
                    'stock'          => (int) ($_POST['stock']        ?? 0),
                    'is_active'      => (int) ($_POST['is_active']    ?? 1),
                    'ms_id'          => (int) ($_POST['ms_id']        ?? 0),
                    'notes'          => trim($_POST['notes']          ?? ''),
                ];
                if ($photoUrl) $updateData['photo_url'] = $photoUrl;
                $this->medicines->update((int) $_POST['id'], $updateData);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Medicine updated!'];
            }
            if ($action === 'delete_med') {
                $med = $this->medicines->findById((int) $_POST['id']);
                if ($med && (int)($med['user_id'] ?? 0) === $this->userId) {
                    $this->medicines->delete((int) $_POST['id']);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Medicine removed.'];
                }
            }
            if ($action === 'add_apt') {
                $docName  = ucwords(strtolower(trim($_POST['doctor_name'] ?? '')));
                $location = trim($_POST['location'] ?? '');
                $datetime = trim($_POST['datetime'] ?? '');
                if (empty($docName) || empty($location) || empty($datetime)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Doctor name, location, and date/time are required.'];
                    header('Location: index.php?page=elder&tab=schedules');
                    exit;
                }
                $this->appointments->create([
                    'user_id'     => $this->userId,
                    'cm_id'       => null,
                    'doctor_name' => $docName,
                    'location'    => $location,
                    'datetime'    => $datetime,
                    'notes'       => trim($_POST['notes']       ?? ''),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment saved!'];
            }
            if ($action === 'edit_apt') {
                $appt = $this->appointments->findById((int) $_POST['id']);
                if (!$appt || (int)($appt['user_id'] ?? 0) !== $this->userId) {
                    header('Location: index.php?page=elder&tab=appointments'); exit;
                }
                $docName  = ucwords(strtolower(trim($_POST['doctor_name'] ?? '')));
                $location = trim($_POST['location'] ?? '');
                $datetime = trim($_POST['datetime'] ?? '');
                if (empty($docName) || empty($location) || empty($datetime)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Doctor name, location, and date/time cannot be empty.'];
                    header('Location: index.php?page=elder&tab=schedules');
                    exit;
                }
                $this->appointments->update((int) $_POST['id'], [
                    'doctor_name' => $docName,
                    'location'    => $location,
                    'datetime'    => $datetime,
                    'notes'       => trim($_POST['notes']       ?? ''),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment updated!'];
            }
            if ($action === 'delete_apt') {
                $appt = $this->appointments->findById((int) $_POST['id']);
                if ($appt && (int)($appt['user_id'] ?? 0) === $this->userId) {
                    $this->appointments->delete((int) $_POST['id']);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment removed.'];
                }
            }
            if ($action === 'add_msg') {
                $body = trim($_POST['body'] ?? '');
                if (empty($body)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Message content is required.'];
                    header('Location: index.php?page=elder&tab=schedules');
                    exit;
                }
                $this->messages->send(0, $this->userId, $body, trim($_POST['display_date'] ?? date('Y-m-d')));
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Message added!'];
            }
            if ($action === 'edit_msg') {
                $body = trim($_POST['body'] ?? '');
                if (empty($body)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Message content cannot be empty.'];
                    header('Location: index.php?page=elder&tab=schedules');
                    exit;
                }
                $this->messages->update((int) $_POST['id'], $body);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Message updated!'];
            }
            if ($action === 'delete_msg') {
                $this->messages->delete((int) $_POST['id']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Message removed.'];
            }
            header('Location: index.php?page=elder&tab=schedules');
            exit;
        }
        $rawMeds = $this->medicines->getAllByUser($this->userId);
        $appointments = $this->appointments->getUpcoming($this->userId);
        $messages = $this->messages->getForUserToday($this->userId);
        $data = [
            'elder'        => $this->elder,
            'medicines'    => $this->normalizeMedicines($rawMeds),
            'appointments' => $appointments,
            'messages'     => $messages,
            'tab'          => 'schedules',
        ];
        $this->render('elder/schedules', $data);
    }
    public function appointments(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            if ($action === 'add_apt') {
                $docName  = ucwords(strtolower(trim($_POST['doctor_name'] ?? '')));
                $location = trim($_POST['location'] ?? '');
                $datetime = trim($_POST['datetime'] ?? '');
                if (empty($docName) || empty($location) || empty($datetime)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Doctor name, location, and date/time are required.'];
                } else {
                    $this->appointments->create([
                        'user_id'     => $this->userId,
                        'cm_id'       => null,
                        'doctor_name' => $docName,
                        'location'    => $location,
                        'datetime'    => $datetime,
                        'notes'       => trim($_POST['notes'] ?? ''),
                    ]);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment saved!'];
                }
            }
            if ($action === 'edit_apt') {
                $appt = $this->appointments->findById((int) $_POST['id']);
                if ($appt && (int)($appt['user_id'] ?? 0) === $this->userId) {
                    $docName  = ucwords(strtolower(trim($_POST['doctor_name'] ?? '')));
                    $location = trim($_POST['location'] ?? '');
                    $datetime = trim($_POST['datetime'] ?? '');
                    if (!empty($docName) && !empty($location) && !empty($datetime)) {
                        $this->appointments->update((int) $_POST['id'], [
                            'doctor_name' => $docName,
                            'location'    => $location,
                            'datetime'    => $datetime,
                            'notes'       => trim($_POST['notes'] ?? ''),
                        ]);
                        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment updated!'];
                    }
                }
            }
            if ($action === 'delete_apt') {
                $appt = $this->appointments->findById((int) $_POST['id']);
                if ($appt && (int)($appt['user_id'] ?? 0) === $this->userId) {
                    $this->appointments->delete((int) $_POST['id']);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment removed.'];
                }
            }
            header('Location: index.php?page=elder&tab=appointments');
            exit;
        }
        $data = [
            'elder'    => $this->elder,
            'upcoming' => $this->appointments->getUpcoming($this->userId),
            'past'     => $this->appointments->getPast($this->userId),
            'tab'      => 'appointments',
        ];
        $this->render('elder/appointments', $data);
    }
    public function calendar(): void {
        $calMonth = isset($_GET['cal_m']) ? (int)$_GET['cal_m'] : (int)date('n');
        $calYear  = isset($_GET['cal_y']) ? (int)$_GET['cal_y'] : (int)date('Y');
        if ($calMonth < 1)  { $calMonth = 12; $calYear--; }
        if ($calMonth > 12) { $calMonth = 1;  $calYear++; }
        $daysInMonth = (int)date('t', mktime(0, 0, 0, $calMonth, 1, $calYear));
        $dates = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $d = sprintf('%04d-%02d-%02d', $calYear, $calMonth, $i);
            $dates[$d] = ['date' => $d, 'logs' => $this->doseLogs->getByUserAndDate($this->userId, $d)];
        }
        $appointments = $this->appointments->getByMonth($this->userId, $calYear, $calMonth);
        $data = [
            'elder'        => $this->elder,
            'dates'        => $dates,
            'appointments' => $appointments,
            'cal_month'    => $calMonth,
            'cal_year'     => $calYear,
            'tab'          => 'calendar',
        ];
        $this->render('elder/calendar', $data);
    }
    public function notifications(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            $redirect = $_POST['_redirect'] ?? '';
            if ($action === 'clear_all') {
                $this->alerts->deleteAllByUser($this->userId);
                $_SESSION['dismissed_low_stock'] = [];
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'All notifications cleared.'];
            } else {
                $id = $_POST['alert_id'] ?? '';
                $type = $_POST['type'] ?? '';
                if ($id && strpos($id, 'ls_') === 0) {
                    $medId = (int)substr($id, 3);
                    $_SESSION['dismissed_low_stock'][$medId] = true;
                } elseif ((int)$id > 0) {
                    if ($type === 'message') {
                        $this->messages->markRead((int)$id);
                    } else {
                        $this->alerts->acknowledgeMissed((int)$id);
                    }
                } else {
                    $this->alerts->acknowledgeAllMissed($this->userId);
                    $this->messages->markAllRead($this->userId);
                    foreach ($this->medicines->getLowStock($this->userId) as $m) {
                        $_SESSION['dismissed_low_stock'][(int)($m['mdn_id'] ?? 0)] = true;
                    }
                }
            }
            if ($redirect && strpos($redirect, 'index.php') === 0) {
                header("Location: {$redirect}");
                exit;
            }
            $this->redirectTab('notifications');
            return;
        }
        $takenToday = $this->doseLogs->getTakenDoses($this->userId, 30);
        $data = [
            'elder'          => $this->elder,
            'missed_alerts'  => $this->alerts->getMissedAlerts($this->userId),
            'sos_alerts'     => $this->alerts->getSosAlerts($this->userId),
            'unread'         => $this->alerts->countUnacknowledgedMissed($this->userId),
            'home_messages'  => $this->messages->getActiveForHome($this->userId),
            'low_stock'      => $this->medicines->getLowStock($this->userId),
            'upcoming_appts' => $this->appointments->getUpcoming($this->userId),
            'taken_today'    => array_values($takenToday),
            'tab'            => 'notifications',
        ];
        $this->render('elder/notification', $data);
    }
    public function profile(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? 'update';
            if ($action === 'add_contact') {
                $name         = ucwords(strtolower(trim($_POST['ec_name'] ?? '')));
                $relationship = ucwords(strtolower(trim($_POST['ec_relationship'] ?? '')));
                $phone        = trim($_POST['ec_phone'] ?? '');
                if (empty($name) || empty($relationship) || empty($phone)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Contact name, relationship, and phone number are required.'];
                    $this->redirectTab('profile');
                    return;
                }
                $this->contacts->create($this->userId, [
                    'name'         => $name,
                    'relationship' => $relationship,
                    'phone'        => $phone,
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
                    if (validate_image_upload($_FILES['profile_photo'])) {
                        $base64 = $this->resizeAndEncodeImage($_FILES['profile_photo']['tmp_name'], 400);
                        if ($base64) {
                            $this->users->update($this->userId, ['photo_url' => $base64]);
                            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Profile photo updated!'];
                        } else { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Failed to process image.']; }
                    } else { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid image file. Use JPG, PNG, GIF, or WebP.']; }
                }
            } elseif ($action === 'update_info') {
                $firstName    = ucwords(strtolower(trim($_POST['first_name'] ?? '')));
                $middleName   = ucwords(strtolower(trim($_POST['middle_name'] ?? '')));
                $lastName     = ucwords(strtolower(trim($_POST['last_name']  ?? '')));
                $phone        = trim($_POST['phone']          ?? '');
                $bloodType    = trim($_POST['blood_type']     ?? '');
                $allergies    = trim($_POST['allergies']      ?? '');
                $dateOfBirth  = trim($_POST['date_of_birth']  ?? '');
                $medicalNotes = trim($_POST['medical_notes']  ?? '');
                if (empty($firstName) || empty($lastName) || empty($phone)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'First Name, Last Name, and Phone Number are required.'];
                    $this->redirectTab('profile');
                    return;
                }
                if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
                    if (validate_image_upload($_FILES['profile_photo'])) {
                        $base64 = $this->resizeAndEncodeImage($_FILES['profile_photo']['tmp_name'], 400);
                        if ($base64) $this->users->update($this->userId, ['photo_url' => $base64]);
                    }
                }
                $this->users->update($this->userId, [
                    'first_name'    => $firstName,
                    'middle_name'   => $middleName,
                    'last_name'     => $lastName,
                    'phone'         => $phone,
                    'blood_type'    => $bloodType,
                    'allergies'     => $allergies,
                    'date_of_birth' => $dateOfBirth ?: null,
                    'medical_notes' => $medicalNotes,
                ]);
                $_SESSION['user_name'] = trim($firstName . ' ' . $lastName);
                $_SESSION['flash']     = ['type' => 'success', 'msg' => 'Profile updated!'];
            }
            $this->redirectTab('profile');
            return;
        }
        $data = [
            'elder'           => $this->normalizeElder($this->users->findById($this->userId) ?: []),
            'messages'        => $this->messages->getForUserToday($this->userId),
            'contacts'        => $this->contacts->getByUser($this->userId),
            'linked_managers' => $this->managers->getLinkedManagers($this->userId),
            'tab'             => 'profile',
        ];
        $this->render('elder/profile', $data);
    }
    public function settings(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            if ($action === 'change_password') {
                $raw     = $this->users->findById($this->userId);
                $current = trim($_POST['current_password'] ?? '');
                $newPw   = trim($_POST['new_password']     ?? '');
                $confirm = trim($_POST['confirm_password'] ?? '');
                $hash    = $raw['user_Password'] ?? '';
                if (!password_verify($current, $hash)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Current PIN is incorrect.'];
                } elseif (!preg_match('/^\d{4}$/', $newPw)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'New PIN must be exactly 4 digits.'];
                } elseif ($newPw !== $confirm) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'PINs do not match.'];
                } else {
                    $this->users->updatePassword($this->userId, password_hash($newPw, PASSWORD_DEFAULT));
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'PIN updated successfully.'];
                }
                $this->redirectTab('settings');
                return;
            }
            if ($action === 'delete_account') {
                // Delete all linked data and the account (CASCADE handles related records)
                $db = \Database::getInstance();
                $db->prepare('DELETE FROM tbl_eldercomanagerlink WHERE user_id = ?')->execute([$this->userId]);
                $db->prepare('DELETE FROM tbl_user WHERE user_id = ?')->execute([$this->userId]);
                session_destroy();
                header('Location: index.php?page=welcome'); exit;
            }
            $this->redirectTab('settings');
            return;
        }
        $data = [
            'elder' => $this->elder,
            'tab'   => 'settings',
        ];
        $this->render('elder/settings', $data);
    }
    private function calculateStreak(): int {
        // Optimized: single query instead of 365 individual queries
        $stmt = Database::getInstance()->prepare(
            "SELECT dl_ScheduledDate, MIN(dl_Status) as worst_status
             FROM tbl_doselog
             WHERE user_id = ? AND dl_ScheduledDate <= CURDATE()
             GROUP BY dl_ScheduledDate
             ORDER BY dl_ScheduledDate DESC
             LIMIT 60"
        );
        $stmt->execute([$this->userId]);
        $days = $stmt->fetchAll();
        $streak = 0;
        foreach ($days as $day) {
            if ($day['worst_status'] === 'missed') break;
            if ($day['worst_status'] === 'taken') $streak++;
            else break;
        }
        return $streak;
    }
    private function render(string $view, array $data = []): void {
        $data['self_managed'] = !empty($_SESSION['self_managed']);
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
        if (!function_exists('imagecreatefromjpeg')) {
            $size = filesize($tmpPath);
            if ($size > 500000) return null;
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
        if ($origW <= $maxWidth) { $newW = $origW; $newH = $origH; }
        else { $newW = $maxWidth; $newH = (int)(($maxWidth / $origW) * $origH); }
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
