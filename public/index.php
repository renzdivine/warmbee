<?php
session_start();
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/Database.php';
require_once BASE_PATH . '/vendor/autoload.php';
$page   = $_GET['page']   ?? 'welcome';
$tab    = $_GET['tab']    ?? null;
$action = $_GET['action'] ?? 'index';
$isLoggedIn = isset($_SESSION['user_role']);
$userRole   = $_SESSION['user_role'] ?? null;
if (!$isLoggedIn && !in_array($page, ['welcome', 'auth', '2fa', 'forgot'])) {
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
        if (($_SESSION['user_role'] ?? '') !== 'manager') {
            header('Location: index.php?page=welcome'); exit;
        }
        require_once BASE_PATH . '/app/controllers/ManagerController.php';
        $ctrl = new ManagerController();
        match ($tab) {
            'medicines'    => $ctrl->medicines(),
            'schedules'    => $ctrl->schedules(),
            'doselog'      => $ctrl->doselog(),
            'alerts'       => $ctrl->alerts(),
            'appointments' => $ctrl->appointments(),
            'messages'     => $ctrl->messages(),
            'profile'      => $ctrl->profile(),
            default        => $ctrl->dashboard(),
        };
    })(),
    'api' => (function () use ($action) {
        if ($action === 'qr') {
            $code = strtoupper(trim($_GET['code'] ?? ''));
            if (!$code) { http_response_code(400); exit; }
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(
                new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200),
                new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
            );
            $writer = new \BaconQrCode\Writer($renderer);
            header('Content-Type: image/svg+xml');
            header('Cache-Control: public, max-age=86400');
            echo $writer->writeString($code);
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
        header('Content-Type: application/json');
        if ($action === 'sos_check') {
            if (($_SESSION['user_role'] ?? '') !== 'manager') {
                echo json_encode(['sos' => false]); exit;
            }
            require_once BASE_PATH . '/app/models/CoManagerModel.php';
            require_once BASE_PATH . '/app/models/UserModel.php';
            require_once BASE_PATH . '/app/models/AlertModel.php';
            $cmId   = (int) ($_SESSION['cm_id'] ?? 0);
            $users  = new UserModel();
            $alerts = new AlertModel();
            $elder  = $users->getLinkedElder($cmId);
            if (!$elder) { echo json_encode(['sos' => false]); exit; }
            $elderId  = (int) $elder['user_id'];
            $lastSeen = (int) ($_SESSION['sos_last_seen'] ?? 0);
            $sos = $alerts->getLatestSosAfter($elderId, $lastSeen);
            if ($sos) {
                $_SESSION['sos_last_seen'] = (int) $sos['sos_id'];
                $elderName = trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? ''));
                echo json_encode([
                    'sos'  => true,
                    'name' => $elderName,
                    'time' => date('g:i A', strtotime($sos['sos_TriggeredAt'])),
                    'lat'  => $sos['sos_GpsLatitude'],
                    'lon'  => $sos['sos_GpsLongitude'],
                ]);
            } else {
                echo json_encode(['sos' => false]);
            }
        }
        exit;
    })(),
    'elder' => (function () use ($tab, $action) {
        if (($_SESSION['user_role'] ?? '') !== 'elder') {
            header('Location: index.php?page=welcome'); exit;
        }
        require_once BASE_PATH . '/app/controllers/ElderController.php';
        $ctrl = new ElderController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'take_dose') {
            $ctrl->takeDose(); return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $action === 'sos') {
            $ctrl->sos(); return;
        }
        match ($tab) {
            'history'       => $ctrl->history(),
            'appointments'  => $ctrl->appointments(),
            'notifications' => $ctrl->notifications(),
            'profile'       => $ctrl->profile(),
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
    default => (function () {
        $flash             = $_SESSION['flash'] ?? null;
        $_SESSION['flash'] = null;
        require BASE_PATH . '/app/views/welcome.php';
    })(),
};