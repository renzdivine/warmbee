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
        if (empty($email) || empty($password)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'All fields are required.', 'tab' => 'signin', 'email' => $email, 'login_role' => $role];
            $this->redirect('welcome');
            return;
        }
        if ($role === 'manager') {
            $mgr = $this->cms->findByEmail($email);
            if (!$mgr) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Manager account not found.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'manager']; $this->redirect('welcome'); return; }
            if (!password_verify($password, $mgr['cm_Password'] ?? '')) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Incorrect password.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'manager']; $this->redirect('welcome'); return; }
            if (!empty($mgr['cm_2fa_enabled'])) { session_unset(); session_regenerate_id(true); $_SESSION['2fa_pending_cm_id'] = (int) $mgr['cm_id']; $this->redirect('2fa'); return; }
            $this->completeMgrLogin($mgr);
        } else {
            $user = $this->users->findByPairingCode($email);
            if (!$user) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Elder pairing code not found. Check your code and try again.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'elder']; $this->redirect('welcome'); return; }
            $savedPin = $user['user_PIN'] ?? '';
            $isPinValid = password_verify($password, $savedPin) || (!$savedPin && $password === '1234');
            if (!$isPinValid) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Incorrect 4-digit PIN.', 'tab' => 'signin', 'email' => $email, 'login_role' => 'elder']; $this->redirect('welcome'); return; }
            session_unset(); session_regenerate_id(true);
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_name'] = $user['user_FirstName'] . ' ' . $user['user_LastName'];
            $_SESSION['user_role'] = 'elder';
            $linkedCmId = $this->cms->getLinkedManagerId($user['user_id']);
            if ($linkedCmId) {
                $_SESSION['cm_id'] = $linkedCmId;
                $mgr = $this->cms->findById($linkedCmId);
                if ($mgr) {
                    $elderFullName = trim($user['user_FirstName'] . ' ' . $user['user_LastName']);
                    $mgrFullName   = trim(($mgr['cm_FirstName'] ?? '') . ' ' . ($mgr['cm_LastName'] ?? ''));
                    if ($elderFullName === $mgrFullName) { $_SESSION['independent'] = true; }
                }
            }
            $this->users->touchActivity($user['user_id']);
            $this->redirect('elder');
        }
    }
    private function completeMgrLogin(array $mgr): void {
        session_unset(); session_regenerate_id(true);
        $_SESSION['cm_id']     = $mgr['cm_id'];
        $_SESSION['user_name'] = trim(($mgr['cm_FirstName'] ?? '') . ' ' . ($mgr['cm_LastName'] ?? ''));
        $_SESSION['user_role'] = 'manager';
        require_once __DIR__ . '/../models/AlertModel.php';
        $linkedElderIds = $this->cms->getLinkedElderIds($mgr['cm_id']);
        if (!empty($linkedElderIds)) {
            $alertModel = new AlertModel();
            $latestSos  = $alertModel->getLatestSosAfter($linkedElderIds[0], 0);
            $_SESSION['sos_last_seen'] = $latestSos ? (int)$latestSos['sos_id'] : 0;
        } else { $_SESSION['sos_last_seen'] = 0; }
        $linkedElderIds = $this->cms->getLinkedElderIds($mgr['cm_id']);
        if (!empty($linkedElderIds)) {
            $_SESSION['user_id'] = $linkedElderIds[0];
            $elderUser = $this->users->findById($linkedElderIds[0]);
            if ($elderUser) {
                $mgrFullName   = trim(($mgr['cm_FirstName'] ?? '') . ' ' . ($mgr['cm_LastName'] ?? ''));
                $elderFullName = trim(($elderUser['user_FirstName'] ?? '') . ' ' . ($elderUser['user_LastName'] ?? ''));
                if ($mgrFullName === $elderFullName) { $_SESSION['independent'] = true; }
            }
        }
        $this->redirect('manager');
    }
    public function twoFactorVerify(): void {
        $pendingId = $_SESSION['2fa_pending_cm_id'] ?? null;
        if (!$pendingId) { $this->redirect('welcome'); return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = trim(str_replace(' ', '', $_POST['otp'] ?? ''));
            $mgr = $this->cms->findById((int) $pendingId);
            if (!$mgr) { $this->redirect('welcome'); return; }
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            $valid = $google2fa->verifyKey($mgr['cm_2fa_secret'] ?? '', $otp);
            if (!$valid) { $_SESSION['2fa_error'] = 'Invalid code. Please try again.'; $this->redirect('2fa'); return; }
            unset($_SESSION['2fa_pending_cm_id'], $_SESSION['2fa_error']);
            $this->completeMgrLogin($mgr);
            return;
        }
        $error = $_SESSION['2fa_error'] ?? null; unset($_SESSION['2fa_error']);
        require __DIR__ . '/../views/auth/2fa_verify.php';
    }
    public function register(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('welcome'); return; }
        $role = trim($_POST['role'] ?? 'elder');
        if ($role === 'manager') {
            $firstName = ucwords(strtolower(trim($_POST['first_name'] ?? '')));
            $lastName  = ucwords(strtolower(trim($_POST['last_name']  ?? '')));
            $email     = trim($_POST['email'] ?? '');
            $password  = trim($_POST['password'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            if (empty($firstName) || empty($lastName) || empty($email) || empty($password)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'All fields (First Name, Last Name, Email, Password) are required.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please enter a valid email address.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if (strlen($password) < 8) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Password must be at least 8 characters.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if ($this->cms->findByEmail($email)) { $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email already registered.', 'tab' => 'signup']; $this->redirect('welcome'); return; }
            $cmId = $this->cms->create([ 'first_name' => $firstName, 'last_name' => $lastName, 'email' => $email, 'password' => password_hash($password, PASSWORD_DEFAULT), 'phone' => $phone, ]);
            session_unset(); session_regenerate_id(true);
            $_SESSION['cm_id']     = $cmId;
            $_SESSION['user_name'] = trim("{$firstName} {$lastName}");
            $_SESSION['user_role'] = 'manager';
            $this->redirect('manager');
        } else {
            $firstName = ucwords(strtolower(trim($_POST['first_name'] ?? '')));
            $lastName  = ucwords(strtolower(trim($_POST['last_name']  ?? '')));
            $phone     = trim($_POST['phone'] ?? '');
            $blood     = trim($_POST['blood_type'] ?? '');
            $pin       = trim($_POST['pin'] ?? '1234');
            if (empty($firstName) || empty($lastName)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'First Name and Last Name are required.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if (!preg_match('/^\d{4}$/', $pin)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'PIN must be exactly 4 digits.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            $code = 'WB-' . strtoupper(substr(md5(uniqid()), 0, 6));
            $userId = $this->users->create([ 'first_name' => $firstName, 'last_name' => $lastName, 'phone' => $phone, 'pin' => password_hash($pin, PASSWORD_DEFAULT), 'pairing_code' => $code, 'blood_type' => $blood, ]);
            $isIndependent = isset($_POST['independent_elder']);
            if ($isIndependent) {
                $indEmail = trim($_POST['independent_email'] ?? '');
                $indPass  = trim($_POST['independent_password'] ?? '');
                if (empty($indEmail) || empty($indPass)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Independent caregiver Email and Password are required.', 'tab' => 'signup'];
                    $this->redirect('welcome');
                    return;
                }
                if (!filter_var($indEmail, FILTER_VALIDATE_EMAIL)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please enter a valid caregiver email address.', 'tab' => 'signup'];
                    $this->redirect('welcome');
                    return;
                }
                if (strlen($indPass) < 8) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Caregiver password must be at least 8 characters.', 'tab' => 'signup'];
                    $this->redirect('welcome');
                    return;
                }
                if ($this->cms->findByEmail($indEmail)) {
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Caregiver email already registered.', 'tab' => 'signup'];
                    $this->redirect('welcome');
                    return;
                }
                $cmId = $this->cms->create([ 'first_name' => $firstName, 'last_name' => $lastName, 'email' => $indEmail, 'password' => password_hash($indPass, PASSWORD_DEFAULT), 'phone' => $phone, ]);
                $this->cms->linkElder($cmId, $userId);
                session_unset(); session_regenerate_id(true);
                $_SESSION['user_id']      = $userId;
                $_SESSION['cm_id']        = $cmId;
                $_SESSION['user_name']    = trim("{$firstName} {$lastName}");
                $_SESSION['user_role']    = 'elder';
                $_SESSION['independent']  = true;
                $this->redirect('elder'); return;
            }
            session_unset(); session_regenerate_id(true);
            $_SESSION['user_id']   = $userId;
            $_SESSION['user_name'] = trim("{$firstName} {$lastName}");
            $_SESSION['user_role'] = 'elder';
            $this->redirect('elder');
        }
    }
    public function switchRole(): void {
        if (!isset($_SESSION['independent']) || !$_SESSION['independent']) { if (!isset($_SESSION['cm_id']) || !isset($_SESSION['user_id'])) { $this->redirect('welcome'); return; } }
        $currentRole = $_SESSION['user_role'];
        if ($currentRole === 'elder') {
            $_SESSION['user_role'] = 'manager';
            if (!isset($_SESSION['sos_last_seen'])) {
                require_once __DIR__ . '/../models/AlertModel.php';
                $linkedElderIds = $this->cms->getLinkedElderIds($_SESSION['cm_id'] ?? 0);
                if (!empty($linkedElderIds)) {
                    $alertModel = new AlertModel();
                    $latestSos  = $alertModel->getLatestSosAfter($linkedElderIds[0], 0);
                    $_SESSION['sos_last_seen'] = $latestSos ? (int)$latestSos['sos_id'] : 0;
                } else { $_SESSION['sos_last_seen'] = 0; }
            }
            session_write_close(); $this->redirect('manager');
        } else { $_SESSION['user_role'] = 'elder'; session_write_close(); $this->redirect('elder'); }
    }
    public function logout(): void { session_destroy(); $this->redirect('welcome'); }
    public function forgotStep1(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $email = trim($_POST['email'] ?? ''); $mgr = $this->cms->findByEmail($email);
            if (!$mgr) { $_SESSION['forgot_error'] = 'No account found with that email address.'; $this->redirect('forgot'); return; }
            if (empty($mgr['cm_2fa_enabled']) || empty($mgr['cm_2fa_secret'])) { $_SESSION['forgot_error'] = 'This account does not have 2FA enabled. Please contact your system administrator to reset your password.'; $this->redirect('forgot'); return; }
            session_regenerate_id(true); $_SESSION['forgot_pending_cm_id'] = (int) $mgr['cm_id']; $this->redirect('forgot&step=verify'); return;
        }
        $error = $_SESSION['forgot_error'] ?? null; unset($_SESSION['forgot_error']);
        require __DIR__ . '/../views/auth/forgot_step1.php';
    }
    public function forgotStep2(): void {
        $pendingId = $_SESSION['forgot_pending_cm_id'] ?? null;
        if (!$pendingId) { $this->redirect('forgot'); return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = trim(str_replace(' ', '', $_POST['otp'] ?? '')); $mgr = $this->cms->findById((int) $pendingId);
            if (!$mgr) { $this->redirect('forgot'); return; }
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            $valid = $google2fa->verifyKey($mgr['cm_2fa_secret'] ?? '', $otp);
            if (!$valid) { $_SESSION['forgot_otp_error'] = 'Invalid code. Please try again.'; $this->redirect('forgot&step=verify'); return; }
            $_SESSION['forgot_verified_cm_id'] = (int) $pendingId;
            unset($_SESSION['forgot_pending_cm_id'], $_SESSION['forgot_otp_error']);
            $this->redirect('forgot&step=reset'); return;
        }
        $error = $_SESSION['forgot_otp_error'] ?? null; unset($_SESSION['forgot_otp_error']);
        require __DIR__ . '/../views/auth/forgot_step2.php';
    }
    public function forgotStep3(): void {
        $verifiedId = $_SESSION['forgot_verified_cm_id'] ?? null;
        if (!$verifiedId) { $this->redirect('forgot'); return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = trim($_POST['password'] ?? ''); $confirm  = trim($_POST['confirm']  ?? '');
            if (strlen($password) < 8) { $_SESSION['forgot_reset_error'] = 'Password must be at least 8 characters.'; $this->redirect('forgot&step=reset'); return; }
            if ($password !== $confirm) { $_SESSION['forgot_reset_error'] = 'Passwords do not match.'; $this->redirect('forgot&step=reset'); return; }
            $this->cms->updatePassword((int) $verifiedId, password_hash($password, PASSWORD_DEFAULT));
            unset($_SESSION['forgot_verified_cm_id'], $_SESSION['forgot_reset_error']);
            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password updated! You can now log in.', 'tab' => 'signin'];
            $this->redirect('welcome'); return;
        }
        $error = $_SESSION['forgot_reset_error'] ?? null; unset($_SESSION['forgot_reset_error']);
        require __DIR__ . '/../views/auth/forgot_step3.php';
    }
    private function redirect(string $page): void { header("Location: index.php?page={$page}"); exit; }
}
