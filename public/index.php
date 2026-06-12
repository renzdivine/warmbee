<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>

<?php
date_default_timezone_set('Asia/Manila');
session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/database.php';
require_once BASE_PATH . '/vendor/autoload.php';
require_once BASE_PATH . '/app/models/UserModel.php';

// Helper: validate image upload (returns extension or false)
if (!function_exists('validate_image_upload')) {
    function validate_image_upload($file) {
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) return false;
        if ($file['size'] > $maxSize) return false;
        $mime = mime_content_type($file['tmp_name']);
        if (!isset($allowed[$mime])) return false;
        return $allowed[$mime];
    }
}

// Helper: send verification email
if (!function_exists('sendVerificationEmail')) {
    function sendVerificationEmail(string $email, string $token, string $purpose, string $baseUrl): bool {
        require_once BASE_PATH . '/config/mail.php';

        // Fix baseUrl — ensure it ends without trailing slash and points to the right place
        $baseUrl = rtrim($baseUrl, '/');
        // If baseUrl doesn't end with a path that has index.php, construct properly
        $confirmUrl = $baseUrl . '/index.php?page=api&action=email_confirm&token=' . urlencode($token);
        $denyUrl    = $baseUrl . '/index.php?page=api&action=email_deny&token=' . urlencode($token);
        $purposeText = $purpose === 'register' ? 'create a WarmBee account' : 'reset your WarmBee password';

        $subject = $purpose === 'register' ? 'Verify Your WarmBee Account' : 'WarmBee Password Reset Verification';

        $html = '<!DOCTYPE html><html><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0"></head>'
            . '<body style="margin:0;padding:0;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Helvetica,Arial,sans-serif;background:#F0F4F8;">'
            . '<table width="100%" cellpadding="0" cellspacing="0" style="background:#F0F4F8;padding:40px 20px;">'
            . '<tr><td align="center">'
            . '<table width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:20px;overflow:hidden;box-shadow:0 10px 40px rgba(0,0,0,0.08);">'
            // Header - teal gradient
            . '<tr><td style="background:linear-gradient(135deg,#2E9AB8 0%,#1F7A94 100%);padding:36px 32px;text-align:center;">'
            . '<div style="font-size:28px;font-weight:900;color:#ffffff;letter-spacing:-0.5px;">Warm<span style="color:#F5C842;">Bee</span></div>'
            . '<div style="font-size:11px;color:rgba(255,255,255,0.6);margin-top:6px;letter-spacing:1.5px;text-transform:uppercase;">Smart Medication Management</div>'
            . '</td></tr>'
            // Body
            . '<tr><td style="padding:40px 32px 32px;">'
            // Shield icon (CSS-only circle with lock symbol)
            . '<div style="text-align:center;margin-bottom:24px;">'
            . '<div style="width:64px;height:64px;border-radius:50%;background:#FFFBEB;border:2px solid #FCD34D;display:inline-block;line-height:64px;text-align:center;">'
            . '<img src="https://img.icons8.com/ios/50/D4A017/lock--v1.png" width="28" height="28" alt="" style="vertical-align:middle;">'
            . '</div>'
            . '</div>'
            // Title
            . '<h1 style="margin:0 0 12px;font-size:22px;font-weight:800;color:#0F172A;text-align:center;letter-spacing:-0.3px;">Verify your identity</h1>'
            . '<p style="margin:0 0 28px;font-size:15px;color:#64748B;line-height:1.6;text-align:center;">Someone is trying to <strong style="color:#1E293B;">' . $purposeText . '</strong> using this email address.</p>'
            // Divider
            . '<div style="height:1px;background:#E2E8F0;margin:0 0 28px;"></div>'
            // Question
            . '<p style="margin:0 0 24px;font-size:16px;font-weight:700;color:#1E293B;text-align:center;">Was this you?</p>'
            // Yes button
            . '<div style="text-align:center;margin-bottom:16px;">'
            . '<table cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;width:280px;"><tr>'
            . '<td align="center" bgcolor="#16A34A" style="background:#16A34A;border-radius:14px;padding:0;">'
            . '<a href="' . $confirmUrl . '" style="display:block;padding:18px 0;width:280px;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Arial,sans-serif;font-size:16px;font-weight:800;color:#ffffff;text-decoration:none;border-radius:14px;text-align:center;">Yes, it\'s me</a>'
            . '</td></tr></table>'
            . '</div>'
            // No button
            . '<div style="text-align:center;margin-bottom:28px;">'
            . '<table cellpadding="0" cellspacing="0" border="0" style="margin:0 auto;width:280px;"><tr>'
            . '<td align="center" bgcolor="#DC2626" style="background:#DC2626;border-radius:14px;padding:0;">'
            . '<a href="' . $denyUrl . '" style="display:block;padding:18px 0;width:280px;font-family:-apple-system,BlinkMacSystemFont,Segoe UI,Roboto,Arial,sans-serif;font-size:16px;font-weight:800;color:#ffffff;text-decoration:none;border-radius:14px;text-align:center;">No, it\'s not me</a>'
            . '</td></tr></table>'
            . '</div>'
            // Expiry note
            . '<div style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;padding:14px 18px;margin-bottom:16px;">'
            . '<p style="margin:0;font-size:13px;color:#64748B;line-height:1.5;">Link expires in <strong style="color:#1E293B;">15 minutes</strong></p>'
            . '</div>'
            // Warning box
            . '<div style="background:#FFFBEB;border:1.5px solid #FCD34D;border-radius:12px;padding:14px 18px;">'
            . '<p style="margin:0;font-size:13px;color:#92400E;line-height:1.6;">If you didn\'t request this, you can safely ignore this email. Your account remains secure.</p>'
            . '</div>'
            . '</td></tr>'
            // Footer
            . '<tr><td style="padding:20px 32px 28px;background:#F8FAFC;border-top:1px solid #E2E8F0;text-align:center;">'
            . '<p style="margin:0 0 4px;font-size:12px;color:#94A3B8;">This is an automated message from <strong style="color:#64748B;">WarmBee</strong>.</p>'
            . '<p style="margin:0;font-size:12px;color:#CBD5E1;">Please do not reply to this email.</p>'
            . '</td></tr>'
            . '</table>'
            . '</td></tr></table>'
            . '</body></html>';

        return smtpSendEmail($email, $subject, $html);
    }
}
$page   = $_GET['page']   ?? 'welcome';
$tab    = $_GET['tab']    ?? null;
$action = $_GET['action'] ?? 'index';
$isLoggedIn = isset($_SESSION['user_role']);
$userRole   = $_SESSION['user_role'] ?? null;

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// CSRF verification for POST requests (skip API and AJAX requests)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page !== 'api') {
    $isAjax = !empty($_POST['ajax']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest');
    if (!$isAjax) {
        $submittedToken = $_POST['_csrf'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'] ?? '', $submittedToken)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expired. Please try again.'];
            header('Location: ' . $_SERVER['REQUEST_URI']);
            exit;
        }
    }
}

if (!$isLoggedIn && !in_array($page, ['welcome', 'auth', '2fa', 'forgot', 'medical_id', 'api', 'terms'])) {
    header('Location: index.php?page=welcome');
    exit;
}
if ($isLoggedIn && $page === 'welcome') {
    header('Location: index.php?page=' . $userRole);
    exit;
}
match ($page) {
    'auth' => (function () use ($action) {
        require_once BASE_PATH . '/app/controllers/AuthController.php';
        $ctrl = new AuthController();
        match ($action) {
            'login'       => $ctrl->login(),
            'register'    => $ctrl->register(),
            'logout'      => $ctrl->logout(),
            'switchRole'  => $ctrl->switchRole(),
            'verify_wait' => (function () {
                $token = $_SESSION['reg_email_token'] ?? null;
                $email = $_SESSION['reg_email'] ?? '';
                if (!$token) { header('Location: index.php?page=welcome'); exit; }
                $purpose = 'register';
                require BASE_PATH . '/app/views/auth/email_waiting.php';
            })(),
            default       => header('Location: index.php?page=welcome'),
        };
    })(),
    'manager' => (function () use ($tab) {
        if (($_SESSION['user_role'] ?? '') !== 'manager') {
            if (!empty($_SESSION['cm_id'])) {
                $_SESSION['user_role'] = 'manager';
            } else {
                header('Location: index.php?page=welcome'); exit;
            }
        }
        require_once BASE_PATH . '/app/controllers/ManagerController.php';
        $ctrl = new ManagerController();
        match ($tab) {
            'medicines'    => $ctrl->medicines(),
            'schedules'    => $ctrl->schedules(),
            'doselog'      => $ctrl->doselog(),
            'alerts'       => $ctrl->alerts(),
            'appointments' => $ctrl->appointments(),
            'calendar'     => $ctrl->calendar(),
            'messages'     => $ctrl->messages(),
            'profile'      => $ctrl->profile(),
            'settings'     => $ctrl->settings(),
            default        => $ctrl->dashboard(),
        };
    })(),
    'api' => (function () use ($action) {
        if ($action === 'qr') {
            ob_clean();
            $code = strtoupper(trim($_GET['code'] ?? ''));
            if (!$code) { http_response_code(400); exit; }
            $scheme  = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host    = $_SERVER['HTTP_HOST'];
            $script  = $_SERVER['SCRIPT_NAME'];
            $medUrl  = $scheme . '://' . $host . $script
                       . '?page=medical_id&code=' . urlencode($code);
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(220),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
            );
            $writer = new \BaconQrCode\Writer($renderer);
            header('Content-Type: image/svg+xml');
            header('Cache-Control: no-store');
            echo $writer->writeString($medUrl);
            exit;
        }
        if ($action === 'link_status_check') {
            header('Content-Type: application/json');
            $cmId = (int) ($_SESSION['cm_id'] ?? 0);
            if (!$cmId) { echo json_encode(['active_count' => 0]); exit; }
            require_once BASE_PATH . '/app/models/CoManagerModel.php';
            $cms = new CoManagerModel();
            $activeIds = $cms->getLinkedElderIds($cmId);
            echo json_encode(['active_count' => count($activeIds)]);
            exit;
        }
        if ($action === 'accept_link' || $action === 'deny_link') {
            header('Content-Type: application/json');
            $lnkId = (int) ($_POST['lnk_id'] ?? 0);
            $userId = (int) ($_SESSION['user_id'] ?? 0);
            if (!$lnkId || !$userId) { echo json_encode(['success' => false]); exit; }
            require_once BASE_PATH . '/app/models/CoManagerModel.php';
            $cms = new CoManagerModel();
            if ($action === 'accept_link') {
                $cms->acceptLink($lnkId, $userId);
                echo json_encode(['success' => true, 'action' => 'accepted']);
            } else {
                $cms->denyLink($lnkId, $userId);
                echo json_encode(['success' => true, 'action' => 'denied']);
            }
            exit;
        }
        if ($action === 'pending_links') {
            header('Content-Type: application/json');
            $userId = (int) ($_SESSION['user_id'] ?? 0);
            if (!$userId) { echo json_encode(['requests' => []]); exit; }
            require_once BASE_PATH . '/app/models/CoManagerModel.php';
            $cms = new CoManagerModel();
            $pending = $cms->getPendingRequests($userId);
            echo json_encode(['requests' => $pending]);
            exit;
        }
        if ($action === 'server_time') {
            header('Content-Type: application/json');
            echo json_encode(['time' => time(), 'iso' => date('c')]);
            exit;
        }
        if ($action === 'mark_taken_by_manager') {
            header('Content-Type: application/json');
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') { echo json_encode(['success' => false]); exit; }
            $dlId = (int) ($_POST['dl_id'] ?? 0);
            $msId = (int) ($_POST['ms_id'] ?? 0);
            $userId = (int) ($_POST['user_id'] ?? 0);
            if (!$dlId && $msId && $userId) {
                require_once BASE_PATH . '/app/models/DoseLogModel.php';
                $doseLogs = new DoseLogModel();
                $logs = $doseLogs->getByUserAndDate($userId, date('Y-m-d'));
                foreach ($logs as $l) {
                    if (($l['ms_id'] ?? 0) == $msId) { $dlId = (int)($l['dl_id'] ?? 0); break; }
                }
                if (!$dlId) { $dlId = $doseLogs->create($userId, $msId, date('Y-m-d')); }
            }
            if ($dlId) {
                require_once BASE_PATH . '/app/models/DoseLogModel.php';
                require_once BASE_PATH . '/app/models/MedicineModel.php';
                if (!isset($doseLogs)) $doseLogs = new DoseLogModel();
                $meds = new MedicineModel();
                $db = Database::getInstance();
                $stmt = $db->prepare('SELECT dl_Status FROM tbl_doselog WHERE dl_id = ?');
                $stmt->execute([$dlId]);
                $status = $stmt->fetchColumn();
                if ($status !== 'taken') {
                    $doseLogs->markTaken($dlId);
                    $medRow = $db->prepare('SELECT m.mdn_id, m.mdn_StockCount FROM tbl_doselog dl JOIN tbl_medicationschedule ms ON dl.ms_id = ms.ms_id JOIN tbl_medication m ON ms.mdn_id = m.mdn_id WHERE dl.dl_id = ? LIMIT 1');
                    $medRow->execute([$dlId]);
                    $med = $medRow->fetch();
                    if ($med && (int)$med['mdn_StockCount'] > 0) {
                        $meds->updateStock((int)$med['mdn_id'], (int)$med['mdn_StockCount'] - 1);
                    }
                    echo json_encode(['success' => true, 'marked' => true]);
                } else {
                    echo json_encode(['success' => true, 'marked' => false, 'msg' => 'Already taken']);
                }
            } else {
                echo json_encode(['success' => false, 'msg' => 'Dose log not found']);
            }
            exit;
        }
        if ($action === 'mark_message_read') {
            header('Content-Type: application/json');
            if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false]); exit; }
            $msgId = (int) ($_POST['id'] ?? 0);
            if (!$msgId) { echo json_encode(['success' => false]); exit; }
            require_once BASE_PATH . '/app/models/MessageModel.php';
            $messages = new MessageModel();
            $messages->markRead($msgId);
            // If elder clicked "Thank you!", send a thank-you message back to caregiver's notifications
            $thankYou = (int) ($_POST['thank_you'] ?? 0);
            if ($thankYou && isset($_SESSION['user_id'])) {
                $db = Database::getInstance();
                // Get the original message to find the caregiver
                $stmt = $db->prepare('SELECT cm_id, user_id FROM tbl_affirmationmessage WHERE am_id = ? LIMIT 1');
                $stmt->execute([$msgId]);
                $origMsg = $stmt->fetch();
                if ($origMsg) {
                    $elderUserId = (int)$origMsg['user_id'];
                    $cmId = (int)$origMsg['cm_id'];
                    // Prevent duplicate thank-you for same message
                    $dupCheck = $db->prepare("SELECT COUNT(*) FROM tbl_affirmationmessage WHERE cm_id = ? AND user_id = ? AND am_MessageContent LIKE '%said \"Thank you!\" for your message%' AND am_DateAdded >= DATE_SUB(NOW(), INTERVAL 1 MINUTE)");
                    $dupCheck->execute([$cmId, $elderUserId]);
                    if ((int)$dupCheck->fetchColumn() === 0) {
                        // Get elder name
                        require_once BASE_PATH . '/app/models/UserModel.php';
                        $users = new UserModel();
                        $elderUser = $users->findById($elderUserId);
                        $elderName = $elderUser ? trim(($elderUser['user_FirstName'] ?? '') . ' ' . ($elderUser['user_LastName'] ?? '')) : 'Your elder';
                        $thankBody = $elderName . ' said "Thank you!" for your message';
                        $stmt2 = $db->prepare(
                            'INSERT INTO tbl_affirmationmessage (user_id, cm_id, am_MessageContent, am_DisplayDate, am_IsRead)
                             VALUES (?, ?, ?, ?, 0)'
                        );
                        $stmt2->execute([$elderUserId, $cmId, $thankBody, date('Y-m-d', strtotime('-1 day'))]);
                    }
                }
            }
            echo json_encode(['success' => true]);
            exit;
        }
        if ($action === 'confirm_appointment') {
            header('Content-Type: application/json');
            if (!isset($_SESSION['user_id'])) { echo json_encode(['success' => false]); exit; }
            $apptId = (int) ($_POST['id'] ?? 0);
            $attended = ($_POST['attended'] ?? '') === 'yes' ? 'yes' : 'no';
            if (!$apptId) { echo json_encode(['success' => false]); exit; }
            require_once BASE_PATH . '/app/models/AppointmentModel.php';
            $appointments = new AppointmentModel();
            $appointments->markAttended($apptId, $attended);
            // If elder didn't attend, notify the caregiver (only if linked to one)
            if ($attended === 'no' && isset($_SESSION['user_id'])) {
                $db = Database::getInstance();
                $stmt = $db->prepare('SELECT cm_id, user_id, apm_DoctorName FROM tbl_appointment WHERE apm_id = ? LIMIT 1');
                $stmt->execute([$apptId]);
                $appt = $stmt->fetch();
                if ($appt && (int)$appt['cm_id'] > 0) {
                    require_once BASE_PATH . '/app/models/UserModel.php';
                    require_once BASE_PATH . '/app/models/MessageModel.php';
                    $users = new UserModel();
                    $elderUser = $users->findById((int)$appt['user_id']);
                    $elderName = $elderUser ? trim(($elderUser['user_FirstName'] ?? '') . ' ' . ($elderUser['user_LastName'] ?? '')) : 'Your elder';
                    $doctorName = $appt['apm_DoctorName'] ?? 'the doctor';
                    $notifBody = $elderName . ' did not attend their appointment with ' . $doctorName . '. Please reschedule.';
                    // Insert as a notification for caregiver (yesterday's date so it won't pop on elder)
                    $stmt2 = $db->prepare(
                        'INSERT INTO tbl_affirmationmessage (user_id, cm_id, am_MessageContent, am_DisplayDate, am_IsRead)
                         VALUES (?, ?, ?, ?, 0)'
                    );
                    $stmt2->execute([(int)$appt['user_id'], (int)$appt['cm_id'], $notifBody, date('Y-m-d', strtotime('-1 day'))]);
                }
            }
            echo json_encode(['success' => true]);
            exit;
        }
        if ($action === 'check_new_messages') {
            header('Content-Type: application/json');
            $userId = (int) ($_SESSION['user_id'] ?? 0);
            if (!$userId || !isset($_SESSION['user_role'])) { echo json_encode(['messages' => []]); exit; }
            require_once BASE_PATH . '/app/models/MessageModel.php';
            $messages = new MessageModel();
            $allToday = $messages->getForUserToday($userId);
            $unread = [];
            foreach ($allToday as $m) {
                if (empty($m['am_IsRead'])) {
                    $unread[] = [
                        'id' => (int)($m['am_id'] ?? 0),
                        'body' => $m['am_MessageContent'] ?? '',
                        'sender' => $m['sender_name'] ?? 'Your Caregiver',
                    ];
                }
            }
            echo json_encode(['messages' => $unread]);
            exit;
        }
        if ($action === 'elder_lookup') {
            $code = strtoupper(trim($_GET['code'] ?? ''));
            if (!$code) { echo json_encode(['found' => false]); exit; }
            require_once BASE_PATH . '/app/models/UserModel.php';
            $users = new UserModel();
            $elder = $users->findByPairingCode($code);
            if (!$elder) { echo json_encode(['found' => false]); exit; }
            echo json_encode([
                'found'      => true,
                'name'       => trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')),
                'phone'      => $elder['user_PhoneNumber'] ?? '—',
                'blood_type' => $elder['user_BloodType']   ?? '—',
                'allergies'  => $elder['user_Allergies']   ?? '—',
                'code'       => $elder['user_PairingCode'] ?? $code,
                'photo'      => $elder['user_PhotoURL']    ?? '',
            ]);
            exit;
        }
        if ($action === 'missed_dose_check') {
            header('Content-Type: application/json');
            $cmId = (int) ($_SESSION['cm_id'] ?? 0);
            if (!$cmId) { echo json_encode(['count' => 0]); exit; }
            require_once BASE_PATH . '/app/models/UserModel.php';
            require_once BASE_PATH . '/app/models/AlertModel.php';
            require_once BASE_PATH . '/app/models/DoseLogModel.php';
            $users    = new UserModel();
            $alerts   = new AlertModel();
            $doseLogs = new DoseLogModel();
            $elders = $users->getAllLinkedElders($cmId);
            if (empty($elders)) { echo json_encode(['count' => 0]); exit; }
            $doseLogs->sweepOverdueDoses(30);
            require_once BASE_PATH . '/app/models/AppointmentModel.php';
            $appointmentModel = new AppointmentModel();
            $appointmentModel->sweepReminders();
            $selectedElderId = (int) ($_SESSION['mgr_selected_elder_id'] ?? 0);
            if (!$selectedElderId) { $selectedElderId = (int) $elders[0]['user_id']; }
            $totalCount = 0;
            $allMissed = [];
            foreach ($elders as $elder) {
                $elderId = (int) $elder['user_id'];
                if ($elderId !== $selectedElderId) continue;
                $totalCount += $alerts->countUnacknowledgedMissed($elderId);
                $missed = $alerts->getMissedAlerts($elderId);
                foreach ($missed as &$m) { $m['elder_name'] = trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')); }
                $allMissed = array_merge($allMissed, $missed);
            }
            usort($allMissed, function($a, $b) { return $b['mds_AlertSentAt'] <=> $a['mds_AlertSentAt']; });
            $latest = !empty($allMissed) ? $allMissed[0] : null;
            echo json_encode([
                'count'  => $totalCount,
                'latest' => $latest ? [
                    'id'       => $latest['mds_id'] ?? 0,
                    'elder'    => $latest['elder_name'] ?? 'Elder',
                    'medicine' => $latest['mdn_Name'] ?? '—',
                    'date'     => $latest['dl_ScheduledDate'] ?? '',
                    'time'     => isset($latest['ms_ScheduledTime']) ? date('g:i A', strtotime($latest['ms_ScheduledTime'])) : '—',
                ] : null,
            ]);
            exit;
        }
        if ($action === 'notif_count') {
            header('Content-Type: application/json');
            $cmId = (int) ($_SESSION['cm_id'] ?? 0);
            if (!$cmId) { echo json_encode(['count' => 0]); exit; }
            require_once BASE_PATH . '/app/models/UserModel.php';
            require_once BASE_PATH . '/app/models/AlertModel.php';
            require_once BASE_PATH . '/app/models/MedicineModel.php';
            require_once BASE_PATH . '/app/models/AppointmentModel.php';
            require_once BASE_PATH . '/app/models/CoManagerModel.php';
            $users    = new UserModel();
            $alerts   = new AlertModel();
            $meds     = new MedicineModel();
            $appts    = new AppointmentModel();
            $cms      = new CoManagerModel();
            $elders   = $users->getAllLinkedElders($cmId);
            $selectedElderId = (int) ($_SESSION['mgr_selected_elder_id'] ?? 0);
            if (!$selectedElderId && !empty($elders)) { $selectedElderId = (int) $elders[0]['user_id']; }
            $count = 0;
            $mgr = $cms->findById($cmId);
            if (empty($mgr['cm_2fa_enabled'])) $count++;
            if ($selectedElderId) {
                $count += $alerts->countUnacknowledgedMissed($selectedElderId);
                $lowStockMeds = $meds->getLowStock($selectedElderId);
                foreach ($lowStockMeds as $lm) {
                    $lmId = (int)($lm['mdn_id'] ?? 0);
                    if (empty($_SESSION['dismissed_low_stock_mgr'][$lmId])) $count++;
                }
                $upcoming = $appts->getUpcoming($selectedElderId);
                foreach ($upcoming as $a) {
                    $diff = (int)((strtotime($a['apm_DateTime']) - strtotime('today')) / 86400);
                    if ($diff >= 0 && $diff <= 3) $count++;
                }
            }
            echo json_encode(['count' => $count]);
            exit;
        }
        header('Content-Type: application/json');
        if ($action === 'sos_check') {
            $cmId = (int) ($_SESSION['cm_id'] ?? 0);
            if (!$cmId) { echo json_encode(['sos' => false]); exit; }
            require_once BASE_PATH . '/app/models/CoManagerModel.php';
            require_once BASE_PATH . '/app/models/UserModel.php';
            require_once BASE_PATH . '/app/models/AlertModel.php';
            $users  = new UserModel();
            $alerts = new AlertModel();
            $elders = $users->getAllLinkedElders($cmId);
            if (empty($elders)) { echo json_encode(['sos' => false]); exit; }
            
            $showingId = (int) ($_SESSION['sos_showing_id'] ?? 0);
            $dismissed = !empty($_GET['dismiss']);

            if ($dismissed && $showingId > 0) {
                $_SESSION['sos_dismissed_ids'][$showingId] = true;
                unset($_SESSION['sos_showing_id']);
                echo json_encode(['sos' => false, 'all_active_sos' => []]); exit;
            }

            $selectedElderId = (int) ($_SESSION['mgr_selected_elder_id'] ?? 0);
            if (!$selectedElderId && !empty($elders)) { $selectedElderId = (int) $elders[0]['user_id']; }

            $allSos = [];
            $allActiveSosElders = [];
            $dismissedIds = $_SESSION['sos_dismissed_ids'] ?? [];
            foreach ($elders as $elder) {
                $elderId = (int) $elder['user_id'];
                $latestSos = $alerts->getLatestSos($elderId);
                if ($latestSos) {
                    $latestSos['elder_name'] = trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? ''));
                    $latestSos['elder_id'] = $elderId;
                    $allSos[] = $latestSos;
                    if (empty($latestSos['sos_CancelledAt']) && empty($dismissedIds[(int)$latestSos['sos_id']])) {
                        $allActiveSosElders[] = $elderId;
                    }
                }
            }
            
            usort($allSos, function($a, $b) {
                return $b['sos_TriggeredAt'] <=> $a['sos_TriggeredAt'];
            });
            
            $latest = !empty($allSos) ? $allSos[0] : null;

            if ($showingId > 0 && $latest) {
                foreach ($allSos as $sos) {
                    if ((int)$sos['sos_id'] === $showingId && !empty($sos['sos_CancelledAt'])) {
                        unset($_SESSION['sos_showing_id']);
                        echo json_encode(['sos' => false, 'cancelled' => true, 'all_active_sos' => $allActiveSosElders]); exit;
                    }
                }
            }

            if ($latest
                && empty($latest['sos_CancelledAt'])
                && empty($_SESSION['sos_dismissed_ids'][(int)$latest['sos_id']])
                && (int)($latest['sos_id'] ?? 0) !== $showingId
                && strtotime($latest['sos_TriggeredAt']) >= time() - 3600
            ) {
                $_SESSION['sos_showing_id'] = (int) $latest['sos_id'];
                echo json_encode([
                    'sos'  => true,
                    'sos_id' => (int) $latest['sos_id'],
                    'name' => $latest['elder_name'],
                    'time' => date('g:i A', strtotime($latest['sos_TriggeredAt'])),
                    'lat'  => $latest['sos_GpsLatitude'],
                    'lon'  => $latest['sos_GpsLongitude'],
                    'elder_id' => (int) $latest['elder_id'],
                    'selected_elder_id' => $selectedElderId,
                    'all_active_sos' => $allActiveSosElders,
                ]);
                exit;
            }
            echo json_encode(['sos' => false, 'all_active_sos' => $allActiveSosElders]);
            exit;
        }
        if ($action === 'sos_dismiss_reason') {
            // Store dismiss reason (optional — just logs it, doesn't block dismiss)
            $sosId = (int) ($_POST['sos_id'] ?? 0);
            $reason = trim($_POST['reason'] ?? '');
            if ($sosId && $reason) {
                try {
                    $db = Database::getInstance();
                    // Try to add column if not exists (safe migration)
                    try { $db->exec("ALTER TABLE tbl_sos ADD COLUMN sos_DismissReason TEXT DEFAULT NULL"); } catch (\PDOException $e) {}
                    $db->prepare("UPDATE tbl_sos SET sos_DismissReason = ? WHERE sos_id = ?")->execute([$reason, $sosId]);
                } catch (\Exception $e) {}
            }
            echo json_encode(['success' => true]);
            exit;
        }
        if ($action === 'recent_activity') {
            header('Content-Type: application/json');
            $cmId = (int) ($_SESSION['cm_id'] ?? 0);
            if (!$cmId) { echo json_encode(['logs' => []]); exit; }
            require_once BASE_PATH . '/app/models/UserModel.php';
            require_once BASE_PATH . '/app/models/DoseLogModel.php';
            $users    = new UserModel();
            $doseLogs = new DoseLogModel();
            $elders = $users->getAllLinkedElders($cmId);
            if (empty($elders)) { echo json_encode(['logs' => []]); exit; }
            
            $selectedElderId = (int) ($_SESSION['mgr_selected_elder_id'] ?? 0);
            if (!$selectedElderId) {
                $selectedElderId = (int) $elders[0]['user_id'];
            }
            $elderId = $selectedElderId;
            $logs = $doseLogs->getRecentByUser($elderId, 4);
            
            $formatted = [];
            foreach ($logs as $log) {
                $dot = ($log['dl_Status'] ?? '') === 'taken' ? 'taken' : (($log['dl_Status'] ?? '') === 'missed' ? 'missed' : 'pending');
                $formatted[] = [
                    'id'       => (int) $log['dl_id'],
                    'medicine' => htmlspecialchars($log['mdn_Name'] ?? 'Medicine'),
                    'status'   => ucfirst($log['dl_Status'] ?? 'pending'),
                    'date'     => date('M j', strtotime($log['dl_ScheduledDate'] ?? 'now')),
                    'time'     => !empty($log['ms_ScheduledTime']) ? date('g:i A', strtotime($log['ms_ScheduledTime'])) : '—',
                    'dot'      => $dot,
                ];
            }
            echo json_encode(['logs' => $formatted]);
            exit;
        }
        // Email verification status check (polling)
        if ($action === 'email_verify_status') {
            header('Content-Type: application/json');
            $token = trim($_GET['token'] ?? '');
            if (!$token) { echo json_encode(['confirmed' => false]); exit; }
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT et_Status, et_Purpose FROM tbl_email_tokens WHERE et_Token = ? LIMIT 1');
            $stmt->execute([$token]);
            $row = $stmt->fetch();
            if (!$row) { echo json_encode(['confirmed' => false, 'error' => true]); exit; }

            // If registration confirmed and account not yet created, create it now
            if ($row['et_Status'] === 'confirmed' && $row['et_Purpose'] === 'register' && !empty($_SESSION['pending_register'])) {
                $reg = $_SESSION['pending_register'];
                if ($reg['token'] === $token) {
                    if ($reg['role'] === 'manager') {
                        require_once BASE_PATH . '/app/models/CoManagerModel.php';
                        $cms = new CoManagerModel();
                        if (!$cms->findByEmail($reg['email'])) {
                            $cms->create(['first_name' => $reg['first_name'], 'middle_name' => $reg['middle_name'] ?? '', 'last_name' => $reg['last_name'], 'email' => $reg['email'], 'password' => $reg['password'], 'phone' => $reg['phone']]);
                        }
                    } else {
                        require_once BASE_PATH . '/app/models/UserModel.php';
                        $users = new UserModel();
                        if (!$users->findByEmail($reg['email'])) {
                            $newUserId = $users->create(['first_name' => $reg['first_name'], 'middle_name' => $reg['middle_name'] ?? '', 'last_name' => $reg['last_name'], 'email' => $reg['email'], 'password' => $reg['password'], 'phone' => $reg['phone'], 'pin' => null, 'pairing_code' => $reg['pairing_code'], 'blood_type' => $reg['blood_type'] ?? null]);
                            // Set self-managed flag if checked
                            if (!empty($reg['self_managed']) && $newUserId) {
                                $db->prepare('UPDATE tbl_user SET user_SelfManaged = 1 WHERE user_id = ?')->execute([$newUserId]);
                            }
                        }
                    }
                    unset($_SESSION['pending_register']);
                }
            }

            echo json_encode([
                'confirmed' => $row['et_Status'] === 'confirmed',
                'denied'    => $row['et_Status'] === 'denied',
            ]);
            exit;
        }
        // Resend verification email
        if ($action === 'resend_email') {
            header('Content-Type: application/json');
            $token = trim($_GET['token'] ?? '');
            if (!$token) { echo json_encode(['success' => false]); exit; }
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT * FROM tbl_email_tokens WHERE et_Token = ? AND et_Status = "pending" LIMIT 1');
            $stmt->execute([$token]);
            $row = $stmt->fetch();
            if (!$row) { echo json_encode(['success' => false]); exit; }
            // Resend
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'];
            $baseUrl = $scheme . '://' . $host;
            sendVerificationEmail($row['et_Email'], $token, $row['et_Purpose'], $baseUrl);
            echo json_encode(['success' => true]);
            exit;
        }
        // Email action (user clicks confirm/deny in email)
        if ($action === 'email_confirm' || $action === 'email_deny') {
            $token = trim($_GET['token'] ?? '');
            $db = Database::getInstance();
            $stmt = $db->prepare('SELECT * FROM tbl_email_tokens WHERE et_Token = ? AND et_Status = "pending" AND et_ExpiresAt > NOW() LIMIT 1');
            $stmt->execute([$token]);
            $row = $stmt->fetch();
            if (!$row) {
                $actionResult = 'expired';
            } else {
                $newStatus = ($action === 'email_confirm') ? 'confirmed' : 'denied';
                $db->prepare('UPDATE tbl_email_tokens SET et_Status = ? WHERE et_id = ?')->execute([$newStatus, $row['et_id']]);
                $actionResult = $newStatus;
            }
            header('Content-Type: text/html; charset=UTF-8');
            require BASE_PATH . '/app/views/auth/email_action.php';
            exit;
        }
        if ($action === 'dark_mode' || $action === 'sync_settings') {
            header('Content-Type: application/json');
            $cmId = (int) ($_SESSION['cm_id'] ?? 0);
            $userId = (int) ($_SESSION['user_id'] ?? 0);
            $db = Database::getInstance();

            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                // Save all settings
                $settings = [
                    'dark'       => (int) ($_POST['dark'] ?? 0),
                    'contrast'   => (int) ($_POST['contrast'] ?? 0),
                    'font_scale' => (int) ($_POST['font_scale'] ?? 3),
                    'med_sound'  => trim($_POST['med_sound'] ?? 'medicine_warm_chime'),
                    'med_vol'    => (int) ($_POST['med_vol'] ?? 70),
                    'sos_sound'  => trim($_POST['sos_sound'] ?? 'sos_sos'),
                    'sos_vol'    => (int) ($_POST['sos_vol'] ?? 90),
                    'loc_enabled'=> (int) ($_POST['loc_enabled'] ?? 1),
                ];
                $json = json_encode($settings);
                $dark = $settings['dark'];

                if ($cmId) {
                    $db->prepare('UPDATE tbl_caregiver SET cm_DarkMode = ?, cm_Settings = ? WHERE cm_id = ?')->execute([$dark, $json, $cmId]);
                }
                if ($userId) {
                    $db->prepare('UPDATE tbl_user SET user_DarkMode = ?, user_Settings = ? WHERE user_id = ?')->execute([$dark, $json, $userId]);
                }
                $_SESSION['dark_mode'] = $dark;
                $_SESSION['user_settings'] = $settings;
                echo json_encode(['success' => true, 'settings' => $settings]);
                exit;
            } else {
                // GET: fetch current settings from DB
                $settings = ['dark'=>0,'contrast'=>0,'font_scale'=>3,'med_sound'=>'medicine_warm_chime','med_vol'=>70,'sos_sound'=>'sos_sos','sos_vol'=>90,'loc_enabled'=>1];
                $json = null;
                if ($cmId) {
                    $row = $db->prepare('SELECT cm_DarkMode, cm_Settings FROM tbl_caregiver WHERE cm_id = ?');
                    $row->execute([$cmId]);
                    $r = $row->fetch();
                    if ($r && $r['cm_Settings']) { $settings = array_merge($settings, json_decode($r['cm_Settings'], true) ?: []); }
                    elseif ($r) { $settings['dark'] = (int)($r['cm_DarkMode'] ?? 0); }
                } elseif ($userId) {
                    $row = $db->prepare('SELECT user_DarkMode, user_Settings FROM tbl_user WHERE user_id = ?');
                    $row->execute([$userId]);
                    $r = $row->fetch();
                    if ($r && $r['user_Settings']) { $settings = array_merge($settings, json_decode($r['user_Settings'], true) ?: []); }
                    elseif ($r) { $settings['dark'] = (int)($r['user_DarkMode'] ?? 0); }
                }
                $_SESSION['dark_mode'] = $settings['dark'];
                $_SESSION['user_settings'] = $settings;
                echo json_encode(['settings' => $settings]);
                exit;
            }
        }
        exit;
    })(),
    'elder' => (function () use ($tab, $action) {
        if (($_SESSION['user_role'] ?? '') !== 'elder') {
            if (!empty($_SESSION['user_id'])) {
                $_SESSION['user_role'] = 'elder';
            } else {
                header('Location: index.php?page=welcome'); exit;
            }
        }
        require_once BASE_PATH . '/app/controllers/ElderController.php';
        $ctrl = new ElderController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'take_dose') {
            $ctrl->takeDose(); return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'snooze_dose') {
            $ctrl->snoozeDose(); return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'miss_dose') {
            $ctrl->missDose(); return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'sos') {
            $ctrl->sos(); return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'cancel_sos') {
            $ctrl->cancelSos(); return;
        }
        match ($tab ?? 'home') {
            'history'       => $ctrl->history(),
            'schedules'     => $ctrl->schedules(),
            'appointments'  => $ctrl->appointments(),
            'calendar'      => $ctrl->calendar(),
            'notifications' => $ctrl->notifications(),
            'profile'       => $ctrl->profile(),
            'settings'      => $ctrl->settings(),
            default         => $ctrl->home(),
        };
    })(),
    '2fa' => (function () use ($action) {
        require_once BASE_PATH . '/app/controllers/AuthController.php';
        $ctrl = new AuthController();
        match ($action) {
            'verify' => $ctrl->twoFactorVerify(),
            default  => $ctrl->twoFactorVerify(),
        };
    })(),
    'forgot' => (function () {
        $step = $_GET['step'] ?? '1';
        require_once BASE_PATH . '/app/controllers/AuthController.php';
        $ctrl = new AuthController();
        match ($step) {
            'waiting' => $ctrl->forgotWaiting(),
            'verify'  => $ctrl->forgotStep2(),
            'reset'   => $ctrl->forgotStep3(),
            default   => $ctrl->forgotStep1(),
        };
    })(),
    'terms' => (function () {
        require BASE_PATH . '/app/views/terms.php';
    })(),
    default => (function () {
        $flash             = $_SESSION['flash'] ?? null;
        $_SESSION['flash'] = null;
        require BASE_PATH . '/app/views/welcome.php';
    })(),
};