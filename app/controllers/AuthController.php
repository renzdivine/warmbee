<?php
require_once __DIR__ . '/../models/CoManagerModel.php';
require_once __DIR__ . '/../models/UserModel.php';
class AuthController {
    private CoManagerModel $cms;
    private UserModel      $users;
    public function __construct() {
        $this->cms   = new CoManagerModel();
        $this->users = new UserModel();
    }
    public function login(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('welcome'); return; }
        $email    = trim($_POST['email']    ?? '');
        $password = trim($_POST['password'] ?? '');
        $role     = trim($_POST['role']     ?? 'manager');
        if ($role === 'manager') {
            $mgr = $this->cms->findByEmail($email);
            if (!$mgr) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Manager account not found.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'manager'];
                $this->redirect('welcome');
                return;
            }
            if (!password_verify($password, $mgr['cm_Password'] ?? '')) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Incorrect password.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'manager'];
                $this->redirect('welcome');
                return;
            }
            session_unset();
            session_regenerate_id(true);
            $_SESSION['cm_id']     = $mgr['cm_id'];
            $_SESSION['user_name'] = trim(($mgr['cm_FirstName'] ?? '') . ' ' . ($mgr['cm_LastName'] ?? ''));
            $_SESSION['user_role'] = 'manager';

            // Initialize sos_last_seen to current latest SOS so only future ones trigger the modal
            require_once __DIR__ . '/../models/AlertModel.php';
            $linkedElderIds = $this->cms->getLinkedElderIds($mgr['cm_id']);
            if (!empty($linkedElderIds)) {
                $alertModel = new AlertModel();
                $latestSos  = $alertModel->getLatestSosAfter($linkedElderIds[0], 0);
                $_SESSION['sos_last_seen'] = $latestSos ? (int)$latestSos['sos_id'] : 0;
            } else {
                $_SESSION['sos_last_seen'] = 0;
            }

            // Check if manager has a linked elder for role switching
            $linkedElderIds = $this->cms->getLinkedElderIds($mgr['cm_id']);
            if (!empty($linkedElderIds)) {
                $_SESSION['user_id'] = $linkedElderIds[0];
                // Check if elder is the same person (self-managed)
                $elderUser = $this->users->findById($linkedElderIds[0]);
                if ($elderUser) {
                    $mgrFullName   = trim(($mgr['cm_FirstName'] ?? '') . ' ' . ($mgr['cm_LastName'] ?? ''));
                    $elderFullName = trim(($elderUser['user_FirstName'] ?? '') . ' ' . ($elderUser['user_LastName'] ?? ''));
                    if ($mgrFullName === $elderFullName) {
                        $_SESSION['independent'] = true;
                    }
                }
            }

            $this->redirect('manager');
        } else {
            $user = $this->users->findByPairingCode($email);
            if (!$user) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Elder pairing code not found. Check your code and try again.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'elder'];
                $this->redirect('welcome');
                return;
            }
            $savedPin = $user['user_PIN'] ?? '';
            $isPinValid = password_verify($password, $savedPin) || (!$savedPin && $password === '1234');
            if (!$isPinValid) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Incorrect 4-digit PIN.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'elder'];
                $this->redirect('welcome');
                return;
            }
            session_unset();
            session_regenerate_id(true);
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_name'] = $user['user_FirstName'] . ' ' . $user['user_LastName'];
            $_SESSION['user_role'] = 'elder';

            // Check if elder has a linked manager for role switching
            $linkedCmId = $this->cms->getLinkedManagerId($user['user_id']);
            if ($linkedCmId) {
                $_SESSION['cm_id'] = $linkedCmId;
                // Check if manager is the same person (self-managed elder)
                $mgr = $this->cms->findById($linkedCmId);
                if ($mgr) {
                    $elderFullName = trim($user['user_FirstName'] . ' ' . $user['user_LastName']);
                    $mgrFullName   = trim(($mgr['cm_FirstName'] ?? '') . ' ' . ($mgr['cm_LastName'] ?? ''));
                    if ($elderFullName === $mgrFullName) {
                        $_SESSION['independent'] = true;
                    }
                }
            }

            $this->users->touchActivity($user['user_id']);
            $this->redirect('elder');
        }
    }
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('welcome'); return; }
        $role = trim($_POST['role'] ?? 'elder');
        if ($role === 'manager') {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName  = trim($_POST['last_name']  ?? '');
            $email     = trim($_POST['email']      ?? '');
            $password  = trim($_POST['password']   ?? '');
            $phone     = trim($_POST['phone']      ?? '');
            if ($this->cms->findByEmail($email)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email already registered.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            $cmId = $this->cms->create([
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => $email,
                'password'   => password_hash($password, PASSWORD_DEFAULT),
                'phone'      => $phone,
            ]);
            session_unset();
            session_regenerate_id(true);
            $_SESSION['cm_id']     = $cmId;
            $_SESSION['user_name'] = trim("{$firstName} {$lastName}");
            $_SESSION['user_role'] = 'manager';
            $this->redirect('manager');
        } else {
            $firstName = trim($_POST['first_name'] ?? '');
            $lastName  = trim($_POST['last_name']  ?? '');
            $phone     = trim($_POST['phone']      ?? '');
            $blood     = trim($_POST['blood_type'] ?? '');
            $pin       = trim($_POST['pin']        ?? '1234');
            $code      = 'WB-' . strtoupper(substr(md5(uniqid()), 0, 6));
            $userId = $this->users->create([
                'first_name'   => $firstName,
                'last_name'    => $lastName,
                'phone'        => $phone,
                'pin'          => password_hash($pin, PASSWORD_DEFAULT),
                'pairing_code' => $code,
                'blood_type'   => $blood,
            ]);

            $isIndependent = isset($_POST['independent_elder']);
            if ($isIndependent) {
                $indEmail = trim($_POST['independent_email'] ?? '');
                $indPass  = trim($_POST['independent_password'] ?? '');
                if ($indEmail && $indPass) {
                    // Create manager account
                    $cmId = $this->cms->create([
                        'first_name' => $firstName,
                        'last_name'  => $lastName,
                        'email'      => $indEmail,
                        'password'   => password_hash($indPass, PASSWORD_DEFAULT),
                        'phone'      => $phone,
                    ]);
                    // Link them
                    $this->cms->linkElder($cmId, $userId);
                    
                    // Log in as elder, but store cm_id for switching
                    session_unset();
                    session_regenerate_id(true);
                    $_SESSION['user_id']      = $userId;
                    $_SESSION['cm_id']        = $cmId; // Store linked manager ID
                    $_SESSION['user_name']    = trim("{$firstName} {$lastName}");
                    $_SESSION['user_role']    = 'elder';
                    $_SESSION['independent']  = true;
                    $this->redirect('elder');
                    return;
                }
            }

            session_unset();
            session_regenerate_id(true);
            $_SESSION['user_id']   = $userId;
            $_SESSION['user_name'] = "{$firstName} {$lastName}";
            $_SESSION['user_role'] = 'elder';
            $this->redirect('elder');
        }
    }
    public function switchRole(): void {
        if (!isset($_SESSION['independent']) || !$_SESSION['independent']) {
            // Server-side validation based on active session
            if (!isset($_SESSION['cm_id']) || !isset($_SESSION['user_id'])) {
                $this->redirect('welcome');
                return;
            }
        }

        $currentRole = $_SESSION['user_role'];
        if ($currentRole === 'elder') {
            $_SESSION['user_role'] = 'manager';
            // Initialize sos_last_seen so only future SOS alerts trigger the modal
            if (!isset($_SESSION['sos_last_seen'])) {
                require_once __DIR__ . '/../models/AlertModel.php';
                $linkedElderIds = $this->cms->getLinkedElderIds($_SESSION['cm_id'] ?? 0);
                if (!empty($linkedElderIds)) {
                    $alertModel = new AlertModel();
                    $latestSos  = $alertModel->getLatestSosAfter($linkedElderIds[0], 0);
                    $_SESSION['sos_last_seen'] = $latestSos ? (int)$latestSos['sos_id'] : 0;
                } else {
                    $_SESSION['sos_last_seen'] = 0;
                }
            }
            session_write_close();
            $this->redirect('manager');
        } else {
            $_SESSION['user_role'] = 'elder';
            session_write_close();
            $this->redirect('elder');
        }
    }
    public function logout(): void {
        session_destroy();
        $this->redirect('welcome');
    }
    private function redirect(string $page): void {
        header("Location: index.php?page={$page}");
        exit;
    }
}
