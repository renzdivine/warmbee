<?php
require_once __DIR__ . '/../models/CoManagerModel.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/MedicineModel.php';
require_once __DIR__ . '/../models/DoseLogModel.php';
require_once __DIR__ . '/../models/AppointmentModel.php';
require_once __DIR__ . '/../models/AlertModel.php';
require_once __DIR__ . '/../models/MessageModel.php';
class ManagerController {
    private int   $cmId;
    private array $manager;
    private ?array $elder;
    private array $allElders;
    private CoManagerModel   $cms;
    private UserModel        $users;
    private MedicineModel    $medicines;
    private DoseLogModel     $doseLogs;
    private AppointmentModel $appointments;
    private AlertModel       $alerts;
    private MessageModel     $messages;
    public function __construct() {
        $this->cmId         = (int) $_SESSION['cm_id'];
        $this->cms          = new CoManagerModel();
        $this->users        = new UserModel();
        $this->medicines    = new MedicineModel();
        $this->doseLogs     = new DoseLogModel();
        $this->appointments = new AppointmentModel();
        $this->alerts       = new AlertModel();
        $this->messages     = new MessageModel();
        $this->manager = $this->normalizeManager($this->cms->findById($this->cmId) ?: []);
        $allElders = $this->users->getAllLinkedElders($this->cmId);
        $this->allElders = array_map([$this, 'normalizeElderData'], $allElders);
        if (isset($_GET['elder_id'])) { $_SESSION['mgr_selected_elder_id'] = (int) $_GET['elder_id']; }
        $selectedElderId = (int) ($_SESSION['mgr_selected_elder_id'] ?? 0);
        $this->elder = null;
        foreach ($this->allElders as $e) {
            $eId = $e['user_id'] ?? $e['id'] ?? 0;
            if ($eId === $selectedElderId) { $this->elder = $e; break; }
        }
        if ($this->elder === null && !empty($this->allElders)) {
            $this->elder = $this->allElders[0];
            $_SESSION['mgr_selected_elder_id'] = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        }
    }
    private function normalizeManager(array $raw): array {
        $first  = ucwords(strtolower(trim($raw['cm_FirstName'] ?? '')));
        $middle = ucwords(strtolower(trim($raw['cm_MiddleName'] ?? '')));
        $last   = ucwords(strtolower(trim($raw['cm_LastName']  ?? '')));
        return array_merge($raw, [
            'id'          => $raw['cm_id']          ?? $raw['id']         ?? 0,
            'first_name'  => $first,
            'middle_name' => $middle,
            'last_name'   => $last,
            'name'        => trim("{$first} {$last}"),
            'full_name'   => trim("{$first}" . ($middle ? " {$middle}" : "") . " {$last}"),
            'email'       => $raw['cm_Email']        ?? $raw['email']      ?? '',
            'phone'       => $raw['cm_PhoneNumber']  ?? $raw['phone']      ?? '',
            'photo_url'   => $raw['cm_PhotoURL']    ?? $raw['photo_url']   ?? '',
        ]);
    }
    private function normalizeElderData(?array $raw): ?array {
        if (!$raw) return null;
        $first  = ucwords(strtolower(trim($raw['user_FirstName'] ?? $raw['first_name'] ?? '')));
        $middle = ucwords(strtolower(trim($raw['user_MiddleName'] ?? $raw['middle_name'] ?? '')));
        $last   = ucwords(strtolower(trim($raw['user_LastName']  ?? $raw['last_name']  ?? '')));
        return array_merge($raw, [
            'id'           => $raw['user_id']         ?? $raw['id']          ?? 0,
            'name'         => trim($first . ' ' . $last),
            'full_name'    => trim($first . ($middle ? ' ' . $middle : '') . ' ' . $last),
            'first_name'   => $first,
            'middle_name'  => $middle,
            'last_name'    => $last,
            'phone'        => $raw['user_PhoneNumber']  ?? $raw['phone']        ?? '',
            'pairing_code' => $raw['user_PairingCode']  ?? $raw['pairing_code'] ?? '',
            'blood_type'   => $raw['user_BloodType']    ?? $raw['blood_type']   ?? '',
            'photo_url'    => $raw['user_PhotoURL']     ?? $raw['photo_url']    ?? '',
        ]);
    }
    public function dashboard(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        $allAlerts = [];
        if (count($this->allElders) > 1) {
            foreach ($this->allElders as $e) {
                $eId = $e['user_id'] ?? $e['id'] ?? 0;
                if ($eId) {
                    $eAlerts = $this->alerts->getMissedAlerts($eId);
                    foreach ($eAlerts as $a) { $a['elder_id'] = $eId; $a['elder_name'] = $e['name']; $allAlerts[] = $a; }
                }
            }
        } else if ($elderId) { $allAlerts = $this->alerts->getMissedAlerts($elderId); }
        $data = [
            'manager'   => $this->manager,
            'elder'     => $this->elder,
            'all_elders'=> $this->allElders,
            'today_logs'=> $elderId ? $this->doseLogs->getByUserAndDate($elderId, date('Y-m-d')) : [],
            'recent'    => $elderId ? $this->doseLogs->getRecentByUser($elderId, 4) : [],
            'adherence' => $elderId ? $this->doseLogs->getAdherencePercent($elderId) : 0,
            'low_stock' => $elderId ? $this->medicines->getLowStock($elderId) : [],
            'next_appt' => $elderId ? ($this->appointments->getUpcoming($elderId)[0] ?? null) : null,
            'missed_alerts' => $allAlerts,
            'tab'       => 'dashboard',
        ];
        $this->render('manager/dashboard', $data);
    }
    public function medicines(): void {
        $elderId = $this->elder['user_id'] ?? 0;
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
            if ($action === 'add' && $elderId) {
                $name   = ucwords(strtolower(trim($_POST['name'] ?? '')));
                $dosage = trim($_POST['dosage'] ?? '');
                if (empty($name) || empty($dosage)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Medicine name and dosage are required.'];
                    $this->redirectTab('medicines');
                    return;
                }
                $this->medicines->create([
                    'user_id'        => $elderId,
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
            if ($action === 'edit') {
                $med = $this->medicines->findById((int) $_POST['id']);
                if (!$med || (int)($med['user_id'] ?? 0) !== $elderId) { $this->redirectTab('medicines'); return; }
                $name   = ucwords(strtolower(trim($_POST['name'] ?? '')));
                $dosage = trim($_POST['dosage'] ?? '');
                if (empty($name) || empty($dosage)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Medicine name and dosage cannot be empty.'];
                    $this->redirectTab('medicines');
                    return;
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
                if ($photoUrl) { $updateData['photo_url'] = $photoUrl; }
                elseif (!empty($_POST['remove_photo']) && $_POST['remove_photo'] === '1') { $updateData['photo_url'] = null; }
                if (!empty($_POST['expected_updated_at'])) { $updateData['expected_updated_at'] = $_POST['expected_updated_at']; }
                $result = $this->medicines->update((int) $_POST['id'], $updateData);
                if ($result === 'conflict') {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'This medicine was modified by another caregiver. Please refresh and try again.'];
                } else {
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Medicine updated!'];
                }
            }
            if ($action === 'delete') {
                $med = $this->medicines->findById((int) $_POST['id']);
                if ($med && (int)($med['user_id'] ?? 0) === $elderId) {
                    $this->medicines->delete((int) $_POST['id']);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Medicine removed.'];
                }
            }
            $this->redirectTab('medicines');
            return;
        }
        $data = [
            'manager'   => $this->manager,
            'elder'     => $this->elder,
            'all_elders'=> $this->allElders,
            'medicines' => $elderId ? $this->medicines->getAllByUser($elderId) : [],
            'low_stock' => $elderId ? $this->medicines->getLowStock($elderId) : [],
            'tab'       => 'medicines',
        ];
        $this->render('manager/medicines', $data);
    }
    public function schedules(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        $data = [
            'manager'    => $this->manager,
            'elder'      => $this->elder,
            'all_elders' => $this->allElders,
            'medicines'  => $elderId ? $this->medicines->getAllByUser($elderId) : [],
            'tab'        => 'schedules',
        ];
        $this->render('manager/schedules', $data);
    }
    public function doselog(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        $dates = [];
        if ($elderId) {
            $daysInMonth = (int)date('t');
            $currentMonth = date('Y-m');
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $d = $currentMonth . '-' . str_pad((string)$i, 2, '0', STR_PAD_LEFT);
                $dates[$d] = [ 'date' => $d, 'logs' => $this->doseLogs->getByUserAndDate($elderId, $d) ];
            }
        }
        $data = [
            'manager'    => $this->manager,
            'elder'      => $this->elder,
            'all_elders' => $this->allElders,
            'dates'      => $dates,
            'tab'        => 'doselog',
        ];
        $this->render('manager/doselog', $data);
    }
    public function alerts(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            $redirect = $_POST['_redirect'] ?? '';
            $id = $_POST['id'] ?? '';
            if ($action === 'ack') {
                if (is_string($id) && strpos($id, 'ls_') === 0) {
                    $medId = (int)substr($id, 3);
                    $_SESSION['dismissed_low_stock_mgr'][$medId] = true;
                } else {
                    // Try marking as missed dose alert first
                    $this->alerts->acknowledgeMissed((int)$id);
                    // Also try marking as affirmation message (thank-you / missed-appt)
                    $db = \Database::getInstance();
                    $db->prepare('UPDATE tbl_affirmationmessage SET am_IsRead = 1, am_ReadAt = NOW() WHERE am_id = ? AND am_IsRead = 0')
                       ->execute([(int)$id]);
                }
            }
            if ($action === 'ack_all') {
                $this->alerts->acknowledgeAllMissed($elderId);
                foreach ($this->medicines->getLowStock($elderId) as $m) {
                    $_SESSION['dismissed_low_stock_mgr'][(int)($m['mdn_id'] ?? 0)] = true;
                }
                // Also mark thank-you and missed-appt notifications as read
                $db = \Database::getInstance();
                $db->prepare(
                    "UPDATE tbl_affirmationmessage SET am_IsRead = 1, am_ReadAt = NOW()
                     WHERE cm_id = ? AND am_IsRead = 0
                     AND (am_MessageContent LIKE '%said \"Thank you!\" for your message%'
                          OR am_MessageContent LIKE '%did not attend their appointment%')"
                )->execute([$this->cmId]);
            }
            if ($action === 'delete_all') {
                $this->alerts->deleteAllByUser($elderId);
                $_SESSION['dismissed_low_stock_mgr'] = [];
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'All alerts cleared.'];
            }
            if ($redirect && strpos($redirect, 'index.php') === 0) {
                header("Location: {$redirect}");
                exit;
            }
            $this->redirectTab('alerts');
            return;
        }
        $takenToday = $elderId ? $this->doseLogs->getTakenDoses($elderId, 30) : [];
        $mgrRaw       = $this->cms->findById($this->cmId) ?: [];
        $twoFaEnabled = !empty($mgrRaw['cm_2fa_enabled']);
        // Get thank-you messages from elders (messages with 💛 pattern sent back)
        $thankYouMessages = [];
        $missedApptMessages = [];
        if ($elderId) {
            $db = \Database::getInstance();
            $stmt = $db->prepare(
                "SELECT am_id, am_MessageContent, am_DateAdded, am_IsRead, user_id
                 FROM tbl_affirmationmessage
                 WHERE cm_id = ? AND am_MessageContent LIKE '%said \"Thank you!\" for your message%'
                 AND am_DateAdded >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                 ORDER BY am_DateAdded DESC"
            );
            $stmt->execute([$this->cmId]);
            $thankYouMessages = $stmt->fetchAll();
            $stmt3 = $db->prepare(
                "SELECT am_id, am_MessageContent, am_DateAdded, am_IsRead, user_id
                 FROM tbl_affirmationmessage
                 WHERE cm_id = ? AND am_MessageContent LIKE '%did not attend their appointment%'
                 AND am_DateAdded >= DATE_SUB(NOW(), INTERVAL 7 DAY)
                 ORDER BY am_DateAdded DESC"
            );
            $stmt3->execute([$this->cmId]);
            $missedApptMessages = $stmt3->fetchAll();
        }
        $data = [
            'manager'        => $this->manager,
            'elder'          => $this->elder,
            'all_elders'     => $this->allElders,
            'missed_alerts'  => $elderId ? $this->alerts->getMissedAlerts($elderId) : [],
            'sos_alerts'     => $elderId ? $this->alerts->getSosAlerts($elderId) : [],
            'low_stock'      => $elderId ? $this->medicines->getLowStock($elderId) : [],
            'upcoming_appts' => $elderId ? $this->appointments->getUpcoming($elderId) : [],
            'taken_today'    => $takenToday,
            'twofa_enabled'  => $twoFaEnabled,
            'thank_you_msgs' => $thankYouMessages,
            'missed_appt_msgs' => $missedApptMessages,
            'tab'            => 'alerts',
        ];
        $this->render('manager/alerts', $data);
    }
    public function appointments(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            if ($action === 'add' && $elderId) {
                $docName  = ucwords(strtolower(trim($_POST['doctor_name'] ?? '')));
                $location = trim($_POST['location'] ?? '');
                $datetime = trim($_POST['datetime'] ?? '');
                if (empty($docName) || empty($location) || empty($datetime)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Doctor name, location, and date/time are required.'];
                    $this->redirectTab('appointments');
                    return;
                }
                $this->appointments->create([
                    'user_id'     => $elderId,
                    'cm_id'       => $this->cmId,
                    'doctor_name' => $docName,
                    'location'    => $location,
                    'datetime'    => $datetime,
                    'notes'       => trim($_POST['notes']       ?? ''),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment saved!'];
            }
            if ($action === 'edit') {
                $appt = $this->appointments->findById((int) $_POST['id']);
                if (!$appt || (int)($appt['user_id'] ?? 0) !== $elderId) { $this->redirectTab('appointments'); return; }
                $docName  = ucwords(strtolower(trim($_POST['doctor_name'] ?? '')));
                $location = trim($_POST['location'] ?? '');
                $datetime = trim($_POST['datetime'] ?? '');
                if (empty($docName) || empty($location) || empty($datetime)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Doctor name, location, and date/time cannot be empty.'];
                    $this->redirectTab('appointments');
                    return;
                }
                $this->appointments->update((int) $_POST['id'], [
                    'doctor_name' => $docName,
                    'location'    => $location,
                    'datetime'    => $datetime,
                    'notes'       => trim($_POST['notes']       ?? ''),
                ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment updated!'];
            }
            if ($action === 'delete') {
                $appt = $this->appointments->findById((int) $_POST['id']);
                if ($appt && (int)($appt['user_id'] ?? 0) === $elderId) {
                    $this->appointments->delete((int) $_POST['id']);
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Appointment removed.'];
                }
            }
            $this->redirectTab('appointments');
            return;
        }
        $data = [
            'manager'    => $this->manager,
            'elder'      => $this->elder,
            'all_elders' => $this->allElders,
            'upcoming'   => $elderId ? $this->appointments->getUpcoming($elderId) : [],
            'past'       => $elderId ? $this->appointments->getPast($elderId) : [],
            'tab'        => 'appointments',
        ];
        $this->render('manager/appointments', $data);
    }
    public function calendar(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        $calMonth = isset($_GET['cal_m']) ? (int)$_GET['cal_m'] : (int)date('n');
        $calYear  = isset($_GET['cal_y']) ? (int)$_GET['cal_y'] : (int)date('Y');
        if ($calMonth < 1)  { $calMonth = 12; $calYear--; }
        if ($calMonth > 12) { $calMonth = 1;  $calYear++; }
        $daysInMonth = (int)date('t', mktime(0, 0, 0, $calMonth, 1, $calYear));
        $dates = [];
        if ($elderId) {
            for ($i = 1; $i <= $daysInMonth; $i++) {
                $d = sprintf('%04d-%02d-%02d', $calYear, $calMonth, $i);
                $dates[$d] = ['date' => $d, 'logs' => $this->doseLogs->getByUserAndDate($elderId, $d)];
            }
        }
        $appointments = $elderId ? $this->appointments->getByMonth($elderId, $calYear, $calMonth) : [];
        $data = [
            'manager'      => $this->manager,
            'elder'        => $this->elder,
            'all_elders'   => $this->allElders,
            'dates'        => $dates,
            'appointments' => $appointments,
            'cal_month'    => $calMonth,
            'cal_year'     => $calYear,
            'tab'          => 'calendar',
        ];
        $this->render('manager/calendar', $data);
    }
    public function messages(): void {
        $elderId = $this->elder['user_id'] ?? $this->elder['id'] ?? 0;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            if ($action === 'edit') { $this->messages->update((int)$_POST['id'], trim($_POST['body'] ?? '')); $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Message updated!']; }
            elseif ($action === 'delete') { $this->messages->delete((int)$_POST['id']); $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Message deleted.']; }
            else {
                $body = trim($_POST['body'] ?? ''); $date = trim($_POST['display_date'] ?? date('Y-m-d'));
                if ($body && $elderId) { $this->messages->send($this->cmId, $elderId, $body, $date); $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Message sent successfully!']; }
            }
            $this->redirectTab('messages');
            return;
        }
        $data = [
            'manager'    => $this->manager,
            'elder'      => $this->elder,
            'all_elders' => $this->allElders,
            'messages'   => $elderId ? array_values(array_filter($this->messages->getSentByManager($this->cmId, $elderId), function($m) {
                return strpos($m['am_MessageContent'] ?? '', 'said "Thank you!" for your message') === false
                    && strpos($m['am_MessageContent'] ?? '', 'did not attend their appointment') === false;
            })) : [],
            'tab'        => 'messages',
        ];
        $this->render('manager/messages', $data);
    }
    public function profile(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? 'update';
            if ($action === 'link_elder') {
                $code  = strtoupper(trim($_POST['pairing_code'] ?? ''));
                $elder = $this->users->findByPairingCode($code);
                if (!$elder) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Pairing code not found. Ask your elder for their WB-XXXXXX code.']; }
                elseif ($this->cms->isAlreadyLinked($this->cmId, (int)$elder['user_id'])) { $_SESSION['flash'] = ['type' => 'warn', 'msg' => 'This elder is already linked to your account.']; }
                else { $this->cms->linkElder($this->cmId, $elder['user_id']); $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Link request sent! Waiting for elder to accept.']; }
                $this->redirectTab('profile'); return;
            }
            if ($action === 'unlink_elder') {
                $unlinkId = (int) ($_POST['unlink_elder_id'] ?? 0);
                if ($unlinkId) { $this->cms->unlinkElder($this->cmId, $unlinkId); $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Elder account unlinked.']; }
                $this->redirectTab('profile'); return;
            }
            if ($action === 'remove_photo') {
                $this->cms->update($this->cmId, [ 'first_name' => $this->manager['first_name'], 'last_name'  => $this->manager['last_name'], 'email' => $this->manager['email'], 'phone' => $this->manager['phone'], 'photo_url'  => null ]);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Profile photo removed.'];
                $this->redirectTab('profile'); return;
            }
            if ($action === '2fa_setup') {
                $google2fa = new \PragmaRX\Google2FA\Google2FA();
                $secret    = $google2fa->generateSecretKey();
                $_SESSION['2fa_setup_secret'] = $secret;
                $this->redirectTab('profile'); return;
            }
            if ($action === '2fa_confirm') {
                $secret = $_SESSION['2fa_setup_secret'] ?? ''; $otp = trim(str_replace(' ', '', $_POST['otp'] ?? ''));
                if (!$secret) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Setup session expired. Please try again.']; $this->redirectTab('profile'); return; }
                $google2fa = new \PragmaRX\Google2FA\Google2FA();
                if (!$google2fa->verifyKey($secret, $otp)) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid code. Please scan the QR again and try.']; $this->redirectTab('profile'); return; }
                $this->cms->set2faSecret($this->cmId, $secret); unset($_SESSION['2fa_setup_secret']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => '2FA enabled successfully!'];
                $this->redirectTab('profile'); return;
            }
            if ($action === '2fa_disable') {
                $this->cms->disable2fa($this->cmId); unset($_SESSION['2fa_setup_secret']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Two-factor authentication disabled.'];
                $this->redirectTab('profile'); return;
            }
            if ($action === 'change_password') {
                $mgrRaw  = $this->cms->findById($this->cmId) ?: [];
                $current = trim($_POST['current_password'] ?? '');
                $newPw   = trim($_POST['new_password']     ?? '');
                $confirm = trim($_POST['confirm_password'] ?? '');
                $hash    = $mgrRaw['cm_Password'] ?? $mgrRaw['password'] ?? '';
                if (!password_verify($current, $hash)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Current password is incorrect.'];
                } elseif (strlen($newPw) < 8) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'New password must be at least 8 characters.'];
                } elseif ($newPw !== $confirm) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Passwords do not match.'];
                } else {
                    $this->cms->updatePassword($this->cmId, password_hash($newPw, PASSWORD_DEFAULT));
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password updated successfully.'];
                }
                $this->redirectTab('profile'); return;
            }
            $firstName  = ucwords(strtolower(trim($_POST['first_name'] ?? '')));
            $middleName = ucwords(strtolower(trim($_POST['middle_name'] ?? '')));
            $lastName  = ucwords(strtolower(trim($_POST['last_name']  ?? '')));
            $email     = trim($_POST['email'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            if (empty($firstName) || empty($lastName) || empty($email)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'First Name, Last Name, and Email are required.'];
                $this->redirectTab('profile');
                return;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please enter a valid email address.'];
                $this->redirectTab('profile');
                return;
            }
            $updateData = [ 'first_name' => $firstName, 'middle_name' => $middleName, 'last_name' => $lastName, 'email' => $email, 'phone' => $phone ];
            if (isset($_FILES['profile_photo']) && $_FILES['profile_photo']['error'] === UPLOAD_ERR_OK) {
                if (validate_image_upload($_FILES['profile_photo'])) {
                    $base64 = $this->resizeAndEncodeImage($_FILES['profile_photo']['tmp_name'], 400);
                    if ($base64) $updateData['photo_url'] = $base64;
                }
            }
            $this->cms->update($this->cmId, $updateData);
            $_SESSION['user_name'] = trim("{$firstName} {$lastName}");
            $_SESSION['flash']     = ['type' => 'success', 'msg' => 'Profile updated!'];
            $this->redirectTab('profile'); return;
        }
        $mgrRaw = $this->cms->findById($this->cmId) ?: [];
        $data = [
            'manager'            => $this->normalizeManager($mgrRaw),
            'elder'              => $this->elder,
            'all_elders'         => $this->allElders,
            'tab'                => 'profile',
            'twofa_enabled'      => !empty($mgrRaw['cm_2fa_enabled']),
            'twofa_setup_secret' => $_SESSION['2fa_setup_secret'] ?? null,
        ];
        $this->render('manager/profile', $data);
    }
    public function settings(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['_action'] ?? '';
            if ($action === 'change_password') {
                $mgrRaw  = $this->cms->findById($this->cmId) ?: [];
                $current = trim($_POST['current_password'] ?? '');
                $newPw   = trim($_POST['new_password']     ?? '');
                $confirm = trim($_POST['confirm_password'] ?? '');
                $hash    = $mgrRaw['cm_Password'] ?? '';
                if (!password_verify($current, $hash)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Current password is incorrect.'];
                } elseif (strlen($newPw) < 8) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'New password must be at least 8 characters.'];
                } elseif ($newPw !== $confirm) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Passwords do not match.'];
                } else {
                    $this->cms->updatePassword($this->cmId, password_hash($newPw, PASSWORD_DEFAULT));
                    $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password updated successfully.'];
                }
                $this->redirectTab('settings'); return;
            }
            if ($action === '2fa_setup') {
                $google2fa = new \PragmaRX\Google2FA\Google2FA();
                $secret    = $google2fa->generateSecretKey();
                $_SESSION['2fa_setup_secret'] = $secret;
                $this->redirectTab('settings'); return;
            }
            if ($action === '2fa_confirm') {
                $secret = $_SESSION['2fa_setup_secret'] ?? ''; $otp = trim(str_replace(' ', '', $_POST['otp'] ?? ''));
                if (!$secret) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Setup session expired.']; $this->redirectTab('settings'); return; }
                $google2fa = new \PragmaRX\Google2FA\Google2FA();
                if (!$google2fa->verifyKey($secret, $otp)) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Invalid code.']; $this->redirectTab('settings'); return; }
                $this->cms->set2faSecret($this->cmId, $secret); unset($_SESSION['2fa_setup_secret']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => '2FA enabled successfully.'];
                $this->redirectTab('settings'); return;
            }
            if ($action === '2fa_disable') {
                $this->cms->disable2fa($this->cmId); unset($_SESSION['2fa_setup_secret']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Two-factor authentication disabled.'];
                $this->redirectTab('settings'); return;
            }
            if ($action === 'delete_account') {
                // Delete all linked data and the account
                $db = \Database::getInstance();
                $db->prepare('DELETE FROM tbl_eldercomanagerlink WHERE cm_id = ?')->execute([$this->cmId]);
                $db->prepare('DELETE FROM tbl_caregiver WHERE cm_id = ?')->execute([$this->cmId]);
                session_destroy();
                header('Location: index.php?page=welcome'); exit;
            }
            $this->redirectTab('settings'); return;
        }
        $mgrRaw = $this->cms->findById($this->cmId) ?: [];
        $data = [
            'manager'            => $this->manager,
            'elder'              => $this->elder,
            'all_elders'         => $this->allElders,
            'tab'                => 'settings',
            'twofa_enabled'      => !empty($mgrRaw['cm_2fa_enabled']),
            'twofa_setup_secret' => $_SESSION['2fa_setup_secret'] ?? null,
        ];
        $this->render('manager/settings', $data);
    }
    private function render(string $view, array $data = []): void {
        extract($data);
        $flash = $_SESSION['flash'] ?? null; $_SESSION['flash'] = null;
        require __DIR__ . "/../views/{$view}.php";
    }
    private function redirectTab(string $tab): void {
        $elderId = (int) ($_GET['elder_id'] ?? $_POST['elder_id'] ?? 0);
        $url = "index.php?page=manager&tab={$tab}";
        if ($elderId) $url .= "&elder_id={$elderId}";
        header("Location: {$url}"); exit;
    }
    private function resizeAndEncodeImage(string $tmpPath, int $maxWidth = 400): ?string {
        $mime = mime_content_type($tmpPath);
        if (!function_exists('imagecreatefromjpeg')) {
            $size = filesize($tmpPath); if ($size > 500000) return null;
            $data = file_get_contents($tmpPath); return 'data:' . $mime . ';base64,' . base64_encode($data);
        }
        $img = match($mime) {
            'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($tmpPath), 'image/png' => @imagecreatefrompng($tmpPath), 'image/gif' => @imagecreatefromgif($tmpPath), 'image/webp' => @imagecreatefromwebp($tmpPath), default => false,
        };
        if (!$img) return null;
        $origW = imagesx($img); $origH = imagesy($img);
        if ($origW <= $maxWidth) { $newW = $origW; $newH = $origH; }
        else { $newW = $maxWidth; $newH = (int)(($maxWidth / $origW) * $origH); }
        $resized = imagecreatetruecolor($newW, $newH);
        imagealphablending($resized, false); imagesavealpha($resized, true);
        imagecopyresampled($resized, $img, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
        ob_start(); imagejpeg($resized, null, 85); $data = ob_get_clean();
        imagedestroy($img); imagedestroy($resized);
        return 'data:image/jpeg;base64,' . base64_encode($data);
    }
}
