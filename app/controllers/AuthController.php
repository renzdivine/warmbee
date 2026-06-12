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
        if (empty($email) || empty($password)) {
            $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email and password are required.', 'tab' => 'signin', 'email' => $email];
            $this->redirect('welcome');
            return;
        }
        $mgr = $this->cms->findByEmail($email);
        if ($mgr) {
            // Rate limiting for manager accounts
            if (!empty($mgr['cm_LockedUntil']) && strtotime($mgr['cm_LockedUntil']) > time()) {
                $unlockTime = date('g:i A', strtotime($mgr['cm_LockedUntil']));
                $_SESSION['flash'] = ['type' => 'error', 'msg' => "Account locked. Try again after {$unlockTime}.", 'tab' => 'signin', 'email' => $email];
                $this->redirect('welcome'); return;
            }
            if (!password_verify($password, $mgr['cm_Password'] ?? '')) {
                $db = \Database::getInstance();
                $db->prepare('UPDATE tbl_caregiver SET cm_FailedAttempts = COALESCE(cm_FailedAttempts, 0) + 1 WHERE cm_id = ?')->execute([$mgr['cm_id']]);
                $attempts = (int)($mgr['cm_FailedAttempts'] ?? 0) + 1;
                if ($attempts >= 5) {
                    $db->prepare('UPDATE tbl_caregiver SET cm_LockedUntil = DATE_ADD(NOW(), INTERVAL 15 MINUTE) WHERE cm_id = ?')->execute([$mgr['cm_id']]);
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Too many failed attempts. Account locked for 15 minutes.', 'tab' => 'signin', 'email' => $email];
                } else {
                    $remaining = 5 - $attempts;
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Incorrect password. {$remaining} attempt(s) remaining.", 'tab' => 'signin', 'email' => $email];
                }
                $this->redirect('welcome'); return;
            }
            // Reset failed attempts on successful login
            $db = \Database::getInstance();
            $db->prepare('UPDATE tbl_caregiver SET cm_FailedAttempts = 0, cm_LockedUntil = NULL WHERE cm_id = ?')->execute([$mgr['cm_id']]);
            if (!empty($mgr['cm_2fa_enabled'])) {
                session_unset(); session_regenerate_id(true);
                $_SESSION['2fa_pending_cm_id'] = (int) $mgr['cm_id'];
                $this->redirect('2fa'); return;
            }
            $this->completeMgrLogin($mgr);
            return;
        }
        $user = $this->users->findByEmail($email);
        if ($user) {
            // Rate limiting: check if account is locked
            if ($this->users->isLocked($user)) {
                $unlockTime = date('g:i A', strtotime($user['user_LockedUntil']));
                $_SESSION['flash'] = ['type' => 'error', 'msg' => "Account locked due to too many failed attempts. Try again after {$unlockTime}.", 'tab' => 'signin', 'email' => $email];
                $this->redirect('welcome'); return;
            }
            if (!password_verify($password, $user['user_Password'] ?? '')) {
                // Increment failed attempts
                $this->users->incrementFailedAttempts($user['user_id']);
                $attempts = $this->users->getFailedAttempts($user['user_id']);
                if ($attempts >= 5) {
                    $this->users->lockAccount($user['user_id'], 15);
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Too many failed attempts. Account locked for 15 minutes.', 'tab' => 'signin', 'email' => $email];
                } else {
                    $remaining = 5 - $attempts;
                    $_SESSION['flash'] = ['type' => 'error', 'msg' => "Incorrect PIN. {$remaining} attempt(s) remaining.", 'tab' => 'signin', 'email' => $email];
                }
                $this->redirect('welcome'); return;
            }
            // Successful login — reset failed attempts
            $this->users->resetFailedAttempts($user['user_id']);
            session_unset(); session_regenerate_id(true);
            $_SESSION['user_id']   = $user['user_id'];
            $_SESSION['user_name'] = $user['user_FirstName'] . ' ' . $user['user_LastName'];
            $_SESSION['user_role'] = 'elder';
            if (!empty($user['user_SelfManaged'])) { $_SESSION['self_managed'] = true; }
            $linkedCmId = $this->cms->getLinkedManagerId($user['user_id']);
            if ($linkedCmId) {
                $_SESSION['cm_id'] = $linkedCmId;
                $mgr2 = $this->cms->findById($linkedCmId);
                if ($mgr2) {
                    $elderFullName = trim($user['user_FirstName'] . ' ' . $user['user_LastName']);
                    $mgrFullName   = trim(($mgr2['cm_FirstName'] ?? '') . ' ' . ($mgr2['cm_LastName'] ?? ''));
                    if ($elderFullName === $mgrFullName) { $_SESSION['independent'] = true; }
                }
            }
            $this->users->touchActivity($user['user_id']);
            $this->redirect('elder');
            return;
        }
        $_SESSION['flash'] = ['type' => 'error', 'msg' => 'No account found with that email.', 'tab' => 'signin', 'email' => $email];
        $this->redirect('welcome');
    }
    private function completeMgrLogin(array $mgr): void {
        // Cleanup expired email tokens (housekeeping)
        try { \Database::getInstance()->exec("DELETE FROM tbl_email_tokens WHERE et_ExpiresAt < DATE_SUB(NOW(), INTERVAL 24 HOUR)"); } catch (\Exception $e) {}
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
            $firstName  = ucwords(strtolower(trim($_POST['first_name'] ?? '')));
            $middleName = ucwords(strtolower(trim($_POST['middle_name'] ?? '')));
            $lastName   = ucwords(strtolower(trim($_POST['last_name']  ?? '')));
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
            // DON'T create account yet — store registration data in session, send verification email first
            $token = bin2hex(random_bytes(32));
            $db = \Database::getInstance();
            $db->prepare('INSERT INTO tbl_email_tokens (et_Email, et_Token, et_Purpose, et_ExpiresAt) VALUES (?, ?, "register", DATE_ADD(NOW(), INTERVAL 15 MINUTE))')
               ->execute([$email, $token]);
            // Store registration data in session for later creation
            $_SESSION['pending_register'] = [
                'role' => 'manager',
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'phone' => $phone,
                'token' => $token,
            ];
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'];
            $baseUrl = $scheme . '://' . $host;
            sendVerificationEmail($email, $token, 'register', $baseUrl);
            $_SESSION['reg_email_token'] = $token;
            $_SESSION['reg_email'] = $email;
            $this->redirect('auth&action=verify_wait');
        } else {
            $firstName  = ucwords(strtolower(trim($_POST['first_name'] ?? '')));
            $middleName = ucwords(strtolower(trim($_POST['middle_name'] ?? '')));
            $lastName  = ucwords(strtolower(trim($_POST['last_name']  ?? '')));
            $email     = trim($_POST['email'] ?? '');
            $pin       = trim($_POST['password'] ?? '');
            $phone     = trim($_POST['phone'] ?? '');
            $blood     = trim($_POST['blood_type'] ?? '');
            if (empty($firstName) || empty($lastName) || empty($email) || empty($pin)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'First Name, Last Name, Email, and PIN are required.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Please enter a valid email address.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if (!preg_match('/^\d{4}$/', $pin)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'PIN must be exactly 4 digits.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            if ($this->users->findByEmail($email) || $this->cms->findByEmail($email)) {
                $_SESSION['flash'] = ['type' => 'error', 'msg' => 'Email already registered.', 'tab' => 'signup'];
                $this->redirect('welcome');
                return;
            }
            // DON'T create account yet — store registration data in session, send verification email first
            $code = 'WB-' . strtoupper(substr(md5(uniqid()), 0, 6));
            $token = bin2hex(random_bytes(32));
            $db = \Database::getInstance();
            $db->prepare('INSERT INTO tbl_email_tokens (et_Email, et_Token, et_Purpose, et_ExpiresAt) VALUES (?, ?, "register", DATE_ADD(NOW(), INTERVAL 15 MINUTE))')
               ->execute([$email, $token]);
            $_SESSION['pending_register'] = [
                'role' => 'elder',
                'first_name' => $firstName,
                'middle_name' => $middleName,
                'last_name' => $lastName,
                'email' => $email,
                'password' => password_hash($pin, PASSWORD_DEFAULT),
                'phone' => $phone,
                'pairing_code' => $code,
                'blood_type' => $blood,
                'self_managed' => !empty($_POST['self_managed']) ? 1 : 0,
                'token' => $token,
            ];
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'];
            $baseUrl = $scheme . '://' . $host . dirname($_SERVER['SCRIPT_NAME']);
            sendVerificationEmail($email, $token, 'register', $baseUrl);
            $_SESSION['reg_email_token'] = $token;
            $_SESSION['reg_email'] = $email;
            $this->redirect('auth&action=verify_wait');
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
            $email = trim($_POST['email'] ?? '');
            $mgr = $this->cms->findByEmail($email);
            $user = $this->users->findByEmail($email);
            if (!$mgr && !$user) { $_SESSION['forgot_error'] = 'No account found with that email address.'; $this->redirect('forgot'); return; }
            // Generate verification token
            $token = bin2hex(random_bytes(32));
            $db = \Database::getInstance();
            // Expire old tokens for this email
            $db->prepare('UPDATE tbl_email_tokens SET et_Status = "expired" WHERE et_Email = ? AND et_Status = "pending"')->execute([$email]);
            // Create new token (15 min expiry)
            $db->prepare('INSERT INTO tbl_email_tokens (et_Email, et_Token, et_Purpose, et_ExpiresAt) VALUES (?, ?, "forgot", DATE_ADD(NOW(), INTERVAL 15 MINUTE))')
               ->execute([$email, $token]);
            // Send verification email
            $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
            $host   = $_SERVER['HTTP_HOST'];
            $baseUrl = $scheme . '://' . $host . dirname($_SERVER['SCRIPT_NAME']);
            sendVerificationEmail($email, $token, 'forgot', $baseUrl);
            // Store in session for the waiting page and step2
            session_regenerate_id(true);
            $_SESSION['forgot_email_token'] = $token;
            $_SESSION['forgot_email'] = $email;
            if ($mgr) {
                $_SESSION['forgot_pending_cm_id'] = (int) $mgr['cm_id'];
                $_SESSION['forgot_account_type'] = 'manager';
                $_SESSION['forgot_has_2fa'] = !empty($mgr['cm_2fa_enabled']) && !empty($mgr['cm_2fa_secret']);
                if (!$_SESSION['forgot_has_2fa']) {
                    $google2fa = new \PragmaRX\Google2FA\Google2FA();
                    $secret = $google2fa->generateSecretKey();
                    $_SESSION['forgot_setup_secret'] = $secret;
                    $_SESSION['forgot_setup_email'] = $email;
                }
            } else {
                $_SESSION['forgot_pending_user_id'] = (int) $user['user_id'];
                $_SESSION['forgot_account_type'] = 'elder';
                $_SESSION['forgot_has_2fa'] = false;
                // Elders don't have 2FA — skip directly to password reset after email verification
            }
            $this->redirect('forgot&step=waiting'); return;
        }
        $error = $_SESSION['forgot_error'] ?? null; unset($_SESSION['forgot_error']);
        require __DIR__ . '/../views/auth/forgot_step1.php';
    }
    public function forgotWaiting(): void {
        $token = $_SESSION['forgot_email_token'] ?? null;
        $email = $_SESSION['forgot_email'] ?? '';
        if (!$token) { $this->redirect('forgot'); return; }
        $purpose = 'forgot';
        require __DIR__ . '/../views/auth/email_waiting.php';
    }
    public function forgotStep2(): void {
        $accountType = $_SESSION['forgot_account_type'] ?? 'manager';
        // Elder accounts skip 2FA — go directly to reset
        if ($accountType === 'elder') {
            $userId = $_SESSION['forgot_pending_user_id'] ?? null;
            if (!$userId) { $this->redirect('forgot'); return; }
            $_SESSION['forgot_verified_user_id'] = $userId;
            unset($_SESSION['forgot_pending_user_id']);
            $this->redirect('forgot&step=reset'); return;
        }
        $pendingId = $_SESSION['forgot_pending_cm_id'] ?? null;
        if (!$pendingId) { $this->redirect('forgot'); return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $otp = trim(str_replace(' ', '', $_POST['otp'] ?? ''));
            $mgr = $this->cms->findById((int) $pendingId);
            if (!$mgr) { $this->redirect('forgot'); return; }
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            // Determine which secret to verify against
            $has2fa = !empty($_SESSION['forgot_has_2fa']);
            $secret = $has2fa ? ($mgr['cm_2fa_secret'] ?? '') : ($_SESSION['forgot_setup_secret'] ?? '');
            $valid = $google2fa->verifyKey($secret, $otp);
            if (!$valid) { $_SESSION['forgot_otp_error'] = 'Invalid code. Please try again.'; $this->redirect('forgot&step=verify'); return; }
            // If this was a new 2FA setup, enable it now
            if (!$has2fa && !empty($_SESSION['forgot_setup_secret'])) {
                $this->cms->set2faSecret((int) $pendingId, $_SESSION['forgot_setup_secret']);
            }
            $_SESSION['forgot_verified_cm_id'] = (int) $pendingId;
            unset($_SESSION['forgot_pending_cm_id'], $_SESSION['forgot_otp_error'], $_SESSION['forgot_setup_secret'], $_SESSION['forgot_setup_email'], $_SESSION['forgot_has_2fa']);
            $this->redirect('forgot&step=reset'); return;
        }
        $error = $_SESSION['forgot_otp_error'] ?? null; unset($_SESSION['forgot_otp_error']);
        // Prepare QR code data for the view
        $mgr = $this->cms->findById((int) $pendingId);
        $has2fa = !empty($_SESSION['forgot_has_2fa']);
        $setupSecret = $has2fa ? null : ($_SESSION['forgot_setup_secret'] ?? null);
        $qrDataUri = null;
        if ($setupSecret && $mgr) {
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            $otpAuthUrl = $google2fa->getQRCodeUrl('WarmBee', $mgr['cm_Email'] ?? '', $setupSecret);
            $renderer = new \BaconQrCode\Renderer\ImageRenderer(new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200), new \BaconQrCode\Renderer\Image\SvgImageBackEnd());
            $writer = new \BaconQrCode\Writer($renderer);
            $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($writer->writeString($otpAuthUrl));
        }
        require __DIR__ . '/../views/auth/forgot_step2.php';
    }
    public function forgotStep3(): void {
        $verifiedCmId = $_SESSION['forgot_verified_cm_id'] ?? null;
        $verifiedUserId = $_SESSION['forgot_verified_user_id'] ?? null;
        $accountType = $_SESSION['forgot_account_type'] ?? 'manager';
        if (!$verifiedCmId && !$verifiedUserId) { $this->redirect('forgot'); return; }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $password = trim($_POST['password'] ?? ''); $confirm  = trim($_POST['confirm']  ?? '');
            if ($accountType === 'elder') {
                // Elder uses 4-digit PIN
                if (!preg_match('/^\d{4}$/', $password)) { $_SESSION['forgot_reset_error'] = 'PIN must be exactly 4 digits.'; $this->redirect('forgot&step=reset'); return; }
                if ($password !== $confirm) { $_SESSION['forgot_reset_error'] = 'PINs do not match.'; $this->redirect('forgot&step=reset'); return; }
                $this->users->updatePassword((int) $verifiedUserId, password_hash($password, PASSWORD_DEFAULT));
                unset($_SESSION['forgot_verified_user_id'], $_SESSION['forgot_reset_error'], $_SESSION['forgot_account_type']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'PIN updated! You can now log in.', 'tab' => 'signin'];
            } else {
                // Manager uses 8+ char password
                if (strlen($password) < 8) { $_SESSION['forgot_reset_error'] = 'Password must be at least 8 characters.'; $this->redirect('forgot&step=reset'); return; }
                if ($password !== $confirm) { $_SESSION['forgot_reset_error'] = 'Passwords do not match.'; $this->redirect('forgot&step=reset'); return; }
                $this->cms->updatePassword((int) $verifiedCmId, password_hash($password, PASSWORD_DEFAULT));
                unset($_SESSION['forgot_verified_cm_id'], $_SESSION['forgot_reset_error'], $_SESSION['forgot_account_type']);
                $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Password updated! You can now log in.', 'tab' => 'signin'];
            }
            $this->redirect('welcome'); return;
        }
        $error = $_SESSION['forgot_reset_error'] ?? null; unset($_SESSION['forgot_reset_error']);
        $isElder = ($accountType === 'elder');
        require __DIR__ . '/../views/auth/forgot_step3.php';
    }
    private function redirect(string $page): void { header("Location: index.php?page={$page}"); exit; }
}
