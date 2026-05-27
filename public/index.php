<?php
date_default_timezone_set('Asia/Manila');
session_start();

// ── CSRF Token ──
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Helper: generate hidden CSRF input for forms
function csrf_field(): string {
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($_SESSION['csrf_token']) . '">';
}

// Helper: validate CSRF token on POST requests
function csrf_verify(): bool {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') return true;
    $token = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
    return hash_equals($_SESSION['csrf_token'] ?? '', $token);
}

// Helper: validate uploaded file MIME type
function validate_image_upload(array $file, int $maxSize = 5242880): ?string {
    if ($file['error'] !== UPLOAD_ERR_OK) return null;
    if ($file['size'] > $maxSize) return null;
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/avif'];
    $mime = mime_content_type($file['tmp_name']);
    if (!in_array($mime, $allowedMimes, true)) return null;
    $allowedExts = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExts, true)) return null;
    return $ext;
}

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/Database.php';
require_once BASE_PATH . '/vendor/autoload.php';
$page   = $_GET['page']   ?? 'welcome';
$tab    = $_GET['tab']    ?? null;
$action = $_GET['action'] ?? 'index';
$isLoggedIn = isset($_SESSION['user_role']);
$userRole   = $_SESSION['user_role'] ?? null;

// ── CSRF verification for all POST requests (except API/AJAX) ──
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $page !== 'api') {
    if (!csrf_verify()) {
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Session expired. Please try again.'];
        header('Location: ' . $_SERVER['REQUEST_URI']);
        exit;
    }
}

if (!$isLoggedIn && !in_array($page, ['welcome', 'auth', '2fa', 'forgot', 'medical_id', 'api'])) {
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
            'login'      => $ctrl->login(),
            'register'   => $ctrl->register(),
            'logout'     => $ctrl->logout(),
            'switchRole' => $ctrl->switchRole(),
            default      => header('Location: index.php?page=welcome'),
        };
    })(),
    'manager' => (function () use ($tab) {
        // Allow access if user has cm_id (auto-switch role if needed)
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
            // 2FA unprotected
            $mgr = $cms->findById($cmId);
            if (empty($mgr['cm_2fa_enabled'])) $count++;
            if ($selectedElderId) {
                // Unacknowledged missed doses
                $count += $alerts->countUnacknowledgedMissed($selectedElderId);
                // Low stock (not dismissed)
                $lowStockMeds = $meds->getLowStock($selectedElderId);
                foreach ($lowStockMeds as $lm) {
                    $lmId = (int)($lm['mdn_id'] ?? 0);
                    if (empty($_SESSION['dismissed_low_stock_mgr'][$lmId])) $count++;
                }
                // Upcoming appointments within 3 days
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
                echo json_encode(['sos' => false]); exit;
            }

            $selectedElderId = (int) ($_SESSION['mgr_selected_elder_id'] ?? 0);
            if (!$selectedElderId && !empty($elders)) { $selectedElderId = (int) $elders[0]['user_id']; }

            $allSos = [];
            $allActiveSosElders = [];
            foreach ($elders as $elder) {
                $elderId = (int) $elder['user_id'];
                $latestSos = $alerts->getLatestSos($elderId);
                if ($latestSos) {
                    $latestSos['elder_name'] = trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? ''));
                    $latestSos['elder_id'] = $elderId;
                    $allSos[] = $latestSos;
                    if (empty($latestSos['sos_CancelledAt'])) {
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
            ) {
                $_SESSION['sos_showing_id'] = (int) $latest['sos_id'];
                echo json_encode([
                    'sos'  => true,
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
        exit;
    })(),
    'elder' => (function () use ($tab, $action) {
        // Allow access if user has user_id (auto-switch role if needed)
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
            'verify' => $ctrl->forgotStep2(),
            'reset'  => $ctrl->forgotStep3(),
            default  => $ctrl->forgotStep1(),
        };
    })(),
    'medical_id' => (function () {
        // Public QR Medical ID — no login required
        $code = strtoupper(trim($_GET['code'] ?? ''));
        require_once BASE_PATH . '/app/models/UserModel.php';
        require_once BASE_PATH . '/app/models/EmergencyContactModel.php';
        $users    = new UserModel();
        $contacts = new EmergencyContactModel();
        $elder    = $code ? $users->findByPairingCode($code) : null;
        $emergencyContacts = $elder ? $contacts->getByUser((int)$elder['user_id']) : [];
        require BASE_PATH . '/app/views/medical_id.php';
    })(),
    default => (function () {
        $flash             = $_SESSION['flash'] ?? null;
        $_SESSION['flash'] = null;
        require BASE_PATH . '/app/views/welcome.php';
    })(),
};