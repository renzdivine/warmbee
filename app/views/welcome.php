<?php $pageTitle = 'Welcome'; ?>
<?php require __DIR__ . '/partials/head.php'; ?>
<?php require __DIR__ . '/partials/icons.php'; ?>
<?php if (!empty($flash)): ?>
<div id="serverFlash"
  data-type="<?= $flash['type'] ?>"
  data-msg="<?= htmlspecialchars($flash['msg']) ?>"
  data-tab="<?= htmlspecialchars($flash['tab'] ?? 'signin') ?>"
  data-email="<?= htmlspecialchars($flash['email'] ?? '') ?>"
  data-login-role="<?= htmlspecialchars($flash['login_role'] ?? 'manager') ?>">
</div>
<?php endif; ?>
<div id="splash">
  <div class="splash-grid"></div>
  <div class="splash-orb-1"></div>
  <div class="splash-orb-2"></div>
  <div class="splash-logo-wrap">
    <img src="assets/images/logo/final_logo.jpg" width="56" height="56" alt="WarmBee Logo" style="border-radius:22%;object-fit:cover;width:80px;height:80px;">
  </div>
  <div class="splash-title">WarmBee</div>
  <div class="splash-sub">Caring for your loved ones, together</div>
  <div class="splash-tagline">Smart Medication Management</div>
  <div class="splash-dots">
    <div class="splash-dot"></div>
    <div class="splash-dot"></div>
    <div class="splash-dot"></div>
  </div>
</div>
<div id="welcomeScreen" style="display:none;">
  <div class="wl-bg-elements">
    <div class="wl-grid"></div>
    <div class="wl-blob-1"></div>
    <div class="wl-blob-2"></div>
  </div>
  <div class="wl-container">
    <header class="wl-header">
      <div class="wl-logo">
        <div class="wl-logo-icon">
          <img src="assets/images/logo/final_logo.jpg" width="40" height="40" alt="WarmBee Logo" style="border-radius:22%;object-fit:cover;width:40px;height:40px;">
        </div>
        WarmBee</span>
      </div>
      <button class="wl-btn-nav" onclick="showAuth('login')">Log In / Sign Up</button>
    </header>
    <div class="wl-top-grid">
      <div class="wl-hero-text">
        <h1 class="wl-hero-title">Your health is<br>our priority</h1>
        <p class="wl-hero-desc">Our platform connects family caregivers with elders, ensuring medicines are taken on time through smart schedules and loving daily reminders.</p>
        <button class="wl-hero-btn" onclick="showAuth('login')">
          Get Started
          <svg class="icon icon-sm"><use href="#icon-chevron-right"/></svg>
        </button>
      </div>
      <div class="wl-visual-area">
        <div class="wl-bg-grid-sm"></div>
        <div class="wl-bg-circle"></div>
        <img
          src="assets/images/filipino_doctor.jpg"
          class="wl-doc-img" alt="Doctor smiling"
          onerror="this.src='https://images.pexels.com/photos/5327585/pexels-photo-5327585.jpeg?auto=compress&cs=tinysrgb&w=800'">
        <div class="wl-glass wl-fc-1" onclick="showAuth('login')">
          <img src="assets/images/filipino_doctor.jpg" class="wl-fc-1-av" alt="Doctor"
            onerror="this.src='https://images.pexels.com/photos/5327585/pexels-photo-5327585.jpeg?auto=compress&cs=tinysrgb&w=150'">
          <div class="wl-fc-1-info">
            <h4>Dr. Maria Santos</h4>
            <p>Geriatrics Specialist</p>
            <div class="wl-fc-1-btn">View Profile</div>
          </div>
        </div>
        <div class="wl-glass wl-fc-2" onclick="showAuth('signup')">
          <div class="wl-fc-2-title">Connected Caregivers</div>
          <div class="wl-fc-2-row">
            <div class="wl-fc-2-avs">
              <img src="assets/images/caregiver_1.jpg" alt="User">
              <img src="assets/images/caregiver_2.avif" alt="User">
              <img src="assets/images/caregiver_3.webp" alt="User">
            </div>
            <div class="wl-fc-2-add">+</div>
          </div>
          <button class="wl-fc-2-btn">Link Family</button>
        </div>
      </div>
    </div>
    <div class="wl-bento-grid">
      <div class="wl-bento-col">
        <div class="wl-card wl-c-info" onclick="showAuth('login')">
          <h3 class="wl-c-title">Smart Scheduling Features</h3>
          <p>Easily manage complex prescriptions, dosages, and daily routines. Our system adapts to your loved one's needs, sending gentle alerts and tracking adherence over time.</p>
          <div class="wl-c-info-btns">
            <button class="wl-btn-outline"><svg class="icon icon-sm"><use href="#icon-search"/></svg> Details</button>
            <button class="wl-btn-green"><svg class="icon icon-sm"><use href="#icon-star"/></svg> Learn More</button>
          </div>
        </div>
        <div class="wl-card wl-c-stats" onclick="showAuth('login')">
          <div class="wl-stats-head">
            <h3 class="wl-c-title" style="margin:0;">Adherence Tracking</h3>
            <div class="wl-stats-toggle">
              <div class="wl-t-btn active">C</div>
              <div class="wl-t-btn">E</div>
            </div>
          </div>
          <div class="wl-stats-row">
            <div class="wl-s-box">
              <div class="wl-s-icon g"><svg class="icon icon-sm"><use href="#icon-check-circle"/></svg></div>
              <div><div class="wl-s-val">98%</div><div class="wl-s-lbl">Taken</div></div>
            </div>
            <div class="wl-s-box">
              <div class="wl-s-icon b"><svg class="icon icon-sm"><use href="#icon-alert-triangle"/></svg></div>
              <div><div class="wl-s-val">2</div><div class="wl-s-lbl">Alerts</div></div>
            </div>
          </div>
        </div>
        <div class="wl-card wl-c-form" onclick="showAuth('login')">
          <h3 class="wl-c-title">Quick Reminder Setup</h3>
          <div class="wl-f-row"><span>Medicine Name</span> <svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-pill"/></svg></div>
          <div class="wl-f-row">Select Time <span style="font-family:'DM Mono';">08:00 AM</span></div>
          <div class="wl-f-row">Dosage <span>1 tablet</span></div>
          <button class="wl-f-btn" onclick="event.stopPropagation();showAuth('login')">Set Daily Reminder</button>
          <div class="wl-f-footer">
            <div class="wl-ff-icon"><svg class="icon"><use href="#icon-bell"/></svg></div>
            <div class="wl-ff-text">Instant alerts sent directly to caregivers.</div>
          </div>
        </div>
      </div>
      <div class="wl-bento-col">
        <div class="wl-card wl-c-list" onclick="showAuth('login')">
          <h3 class="wl-c-title" style="margin-bottom:20px;">Active Patient Logs</h3>
          <div class="wl-l-item">
            <img src="assets/images/elder_photo_3.jpg" class="wl-l-av" alt="User">
            <div class="wl-l-info"><div class="wl-l-name">Lola Rosa Dela Cruz</div><div class="wl-l-sub">Status: Morning meds taken ✓</div></div>
            <div class="wl-l-radio"></div>
          </div>
          <div class="wl-l-item active">
            <img src="assets/images/elder_photo_1.jpg" class="wl-l-av" alt="User">
            <div class="wl-l-info"><div class="wl-l-name">Lolo Jose Macaraeg</div><div class="wl-l-sub">Alert: Metformin stock low ⚠</div></div>
            <div class="wl-l-radio"></div>
          </div>
          <div class="wl-l-item">
            <img src="assets/images/elder_photo_2.webp" class="wl-l-av" alt="User">
            <div class="wl-l-info"><div class="wl-l-name">Tita Flor Reyes</div><div class="wl-l-sub">Next dose: 8:00 PM</div></div>
            <div class="wl-l-radio"></div>
          </div>
        </div>
        <div class="wl-card wl-c-image" onclick="showAuth('signup')">
          <img src="assets/images/doctor&elder.png" class="wl-ci-img" alt="Caregiver"
               onerror="this.src='https://images.pexels.com/photos/5722158/pexels-photo-5722158.jpeg?auto=compress&cs=tinysrgb&w=600'">
          <div class="wl-ci-content">
            <h3 class="wl-ci-title">Peace of mind for the family</h3>
            <p class="wl-ci-desc">Whether you're down the street or across the country, WarmBee keeps you connected to your loved one's daily health routine.</p>
            <div class="wl-ci-prof">
              <img src="assets/images/profile.jpg" class="wl-ci-pav" alt="Profile">
              <div class="wl-ci-pinfo"><h5>Family Dashboard</h5><span>Real-time sync</span></div>
            </div>
            <button class="wl-ci-btn" onclick="event.stopPropagation();showAuth('signup')">Join Now</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="authScreen" style="display:none;">
  <div class="auth-bg-grid"></div>
  <div class="auth-orb-1"></div>
  <div class="auth-orb-2"></div>
  <div class="auth-wrap">
    <button onclick="backToWelcome()" class="auth-back-btn" title="Back to Home">
      <svg class="icon icon-sm"><use href="#icon-chevron-right"/></svg>
      <span>Back</span>
    </button>
    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">
          <img src="assets/images/logo/final_logo.jpg" width="48" height="48" alt="WarmBee Logo" style="border-radius:22%;object-fit:cover;width:48px;height:48px;">
        </div>
        <span class="auth-logo-name">Warm<span class="bee">Bee</span></span>
      </div>
      <div class="auth-tagline">Medication management for families</div>
      <div class="auth-tabs">
        <button class="auth-tab active" id="tab-signin" onclick="switchAuthTab('signin', this)" type="button">Sign In</button>
        <button class="auth-tab" id="tab-signup" onclick="switchAuthTab('signup', this)" type="button">Create Account</button>
      </div>
      <div class="auth-section active" id="auth-signin">
        <form method="POST" action="index.php?page=auth&action=login" id="loginForm">
          <input type="hidden" name="role" id="loginRoleInput" value="manager">
          <label class="auth-label">Email Address</label>
          <input class="auth-input" type="email" name="email" placeholder="your@email.com" autocomplete="off" required>
          <label class="auth-label" id="loginSecondLabel">Password</label>
          <div class="pw-wrap" style="position:relative;display:flex;align-items:center;width:100%;">
            <input class="auth-input" type="password" name="password" placeholder="••••••••" id="loginPasswordField" autocomplete="new-password" style="padding-right:46px;flex:1;width:100%;">
            <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
              <img src="assets/images/hide.png" alt="Show password" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
            </button>
          </div>
          <div class="auth-role-note" id="elderLoginNote" style="display:none;">
            <svg class="icon icon-sm" style="color:var(--bee)"></svg>
            Enter your WarmBee pairing code above (e.g. WB-XXXXXX)
          </div>
          <div style="font-size:.72rem;color:rgba(255,255,255,.32);margin-top:18px;margin-bottom:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;text-align:center;">Sign in as</div>
          <div class="auth-role-row">
            <div class="auth-role-btn selected" id="login-mgr-btn" onclick="selectLoginRole(this,'manager')">
              <div class="auth-role-icon"><svg class="icon icon-lg" style="color:var(--brand)"><use href="#icon-shield"/></svg></div>
              <div class="auth-role-label">Manager</div>
              <div class="auth-role-desc">Family caregiver</div>
            </div>
            <div class="auth-role-btn" id="login-eld-btn" onclick="selectLoginRole(this,'elder')">
              <div class="auth-role-icon"><svg class="icon icon-lg" style="color:var(--bee)"><use href="#icon-user-circle"/></svg></div>
              <div class="auth-role-label">Elder</div>
              <div class="auth-role-desc">Medicine taker</div>
            </div>
          </div>
          <button type="submit" class="auth-btn" id="signinBtn">Sign In to WarmBee</button>
          <div class="auth-forgot" id="forgotLink" onclick="openForgotModal()">Forgot your details? Change Password.</div>
        </form>
      </div>
      <div class="auth-section" id="auth-signup">
        <form method="POST" action="index.php?page=auth&action=register" id="signupForm">
          <input type="hidden" name="role" id="signupRoleInput" value="manager">
          <div class="auth-form-row">
            <div>
              <label class="auth-label">First Name</label>
              <input class="auth-input" type="text" name="first_name" placeholder="Maria" required>
            </div>
            <div>
              <label class="auth-label">Last Name</label>
              <input class="auth-input" type="text" name="last_name" placeholder="Santos" required>
            </div>
          </div>
          <label class="auth-label">Phone Number</label>
          <input class="auth-input" type="tel" name="phone" placeholder="+63 912 345 6789">
          <label class="auth-label" id="signupEmailLabel">Email Address</label>
          <input class="auth-input" type="email" name="email" placeholder="your@email.com" autocomplete="off" id="signupEmailField">
          <label class="auth-label" id="signupPassLabel">Password</label>
          <div class="pw-wrap" style="position:relative;display:flex;align-items:center;width:100%;">
            <input class="auth-input" type="password" name="password" placeholder="Min. 8 characters" id="signupPassField" minlength="8" autocomplete="new-password" style="padding-right:46px;flex:1;width:100%;">
            <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
              <img src="assets/images/hide.png" alt="Show password" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
            </button>
          </div>
          <label class="auth-label" id="signupConfirmPassLabel">Confirm Password</label>
          <div class="pw-wrap" style="position:relative;display:flex;align-items:center;width:100%;">
            <input class="auth-input" type="password" placeholder="Re-enter your password" id="signupConfirmPassField" autocomplete="new-password" style="padding-right:46px;flex:1;width:100%;">
            <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
              <img src="assets/images/hide.png" alt="Show password" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
            </button>
          </div>
          <label class="auth-label" id="signupPinLabel" style="display:none;">Create 4-Digit PIN</label>
          <div class="pw-wrap" style="position:relative;display:none;align-items:center;width:100%;" id="signupPinWrap">
            <input class="auth-input" type="password" name="pin" placeholder="Enter 4-digit PIN" id="signupPinField" maxlength="4" pattern="[0-9]*" inputmode="numeric" style="padding-right:46px;flex:1;width:100%;">
            <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
              <img src="assets/images/hide.png" alt="Show password" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
            </button>
          </div>
          <input type="hidden" name="name" id="signupFullName">
          <div style="font-size:.72rem;color:rgba(255,255,255,.38);margin-top:18px;margin-bottom:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;">I am a</div>
          <div class="auth-role-row">
            <div class="auth-role-btn selected" id="signup-mgr-btn" onclick="selectSignupRole(this,'manager')">
              <div class="auth-role-icon"><svg class="icon icon-lg" style="color:var(--brand)"><use href="#icon-shield"/></svg></div>
              <div class="auth-role-label">Manager</div>
              <div class="auth-role-desc">I manage care</div>
            </div>
            <div class="auth-role-btn" id="signup-eld-btn" onclick="selectSignupRole(this,'elder')">
              <div class="auth-role-icon"><svg class="icon icon-lg" style="color:var(--bee)"><use href="#icon-user-circle"/></svg></div>
              <div class="auth-role-label">Elder</div>
              <div class="auth-role-desc">I take medicines</div>
            </div>
          </div>

          <div id="independentOption" style="display:none;margin-top:16px;background:rgba(255,255,255,0.05);padding:14px;border-radius:12px;border:1px solid rgba(255,255,255,0.1);">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:12px;cursor:pointer;" onclick="toggleIndependentFields()">
              <input type="checkbox" id="indCheck" name="independent_elder" style="width:18px;height:18px;accent-color:var(--brand);">
              <label for="indCheck" style="font-size:0.85rem;color:rgba(255,255,255,0.9);font-weight:600;cursor:pointer;">I can manage my own medicines</label>
            </div>
            <div id="indFields" style="display:none;animation:fadeIn 0.3s ease;">
              <div style="font-size:0.75rem;color:rgba(255,255,255,0.5);margin-bottom:10px;line-height:1.4;">WarmBee will automatically create a paired Manager account so you can manage your own medicine schedule.</div>
              <label class="auth-label">Account Email</label>
              <input class="auth-input" type="email" name="independent_email" placeholder="your@email.com">
              <label class="auth-label">Account Password</label>
              <div class="pw-wrap" style="position:relative;display:flex;align-items:center;width:100%;">
                <input class="auth-input" type="password" name="independent_password" placeholder="Min. 8 characters" style="padding-right:46px;flex:1;width:100%;">
                <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
                  <img src="assets/images/hide.png" alt="Show password" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
                </button>
              </div>
            </div>
          </div>
          <button type="submit" class="auth-btn" id="signupBtn"
            onclick="return validateSignupForm();">
            Create Account
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<script src="assets/js/app.js?v=<?= time() ?>"></script>
<script>
function switchAuthTab(tab, btn) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.auth-section').forEach(s => s.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('auth-' + tab).classList.add('active');
}
function showAuth(tab) {
  document.getElementById('welcomeScreen').style.display = 'none';
  document.getElementById('authScreen').style.display   = 'block';
  if (tab === 'signup') {
    document.getElementById('tab-signup').click();
  } else {
    document.getElementById('tab-signin').click();
  }
}
function backToWelcome() {
  document.getElementById('authScreen').style.display   = 'none';
  document.getElementById('welcomeScreen').style.display = 'block';
}
function selectLoginRole(el, role) {
  loginRole = role;
  document.getElementById('loginRoleInput').value = role;
  document.getElementById('login-mgr-btn').classList.remove('selected');
  document.getElementById('login-eld-btn').classList.remove('selected');
  el.classList.add('selected');
  const emailInput = document.querySelector('[name="email"]');
  if (role === 'elder') {
    emailInput.type = 'text';
    emailInput.placeholder = 'Your WarmBee code (e.g. WB-A3F2D1)';
    emailInput.previousElementSibling.textContent = 'Pairing Code';
    const passInput = document.getElementById('loginPasswordField');
    passInput.style.display = 'block';
    passInput.setAttribute('maxlength', '4');
    passInput.setAttribute('pattern', '[0-9]*');
    passInput.setAttribute('inputmode', 'numeric');
    passInput.placeholder = '4-digit PIN (1234)';
    document.getElementById('loginSecondLabel').style.display = 'block';
    document.getElementById('loginSecondLabel').textContent = '4-Digit PIN';
    document.getElementById('elderLoginNote').style.display = 'flex';
    document.getElementById('signinBtn').textContent = 'Sign In as Elder';
    document.getElementById('forgotLink').style.display = 'none';
  } else {
    emailInput.type = 'email';
    emailInput.placeholder = 'your@email.com';
    emailInput.previousElementSibling.textContent = 'Email Address';
    const passInput = document.getElementById('loginPasswordField');
    passInput.style.display = 'block';
    passInput.removeAttribute('maxlength');
    passInput.removeAttribute('pattern');
    passInput.removeAttribute('inputmode');
    passInput.placeholder = '••••••••';
    document.getElementById('loginSecondLabel').style.display = 'block';
    document.getElementById('loginSecondLabel').textContent = 'Password';
    document.getElementById('elderLoginNote').style.display = 'none';
    document.getElementById('signinBtn').textContent = 'Sign In to WarmBee';
    document.getElementById('forgotLink').style.display = 'block';
  }
}
function validateSignupForm() {
  const role = document.getElementById('signupRoleInput').value;
  if (role === 'elder') {
    const emailField = document.getElementById('signupEmailField');
    const passField  = document.getElementById('signupPassField');
    emailField.required = false;
    passField.required  = false;
    const pinField = document.getElementById('signupPinField');
    pinField.required = true;
    if (!pinField.value || pinField.value.length !== 4) {
      showToast('error', 'Please enter a 4-digit PIN.');
      return false;
    }
  } else {
    const pass    = document.getElementById('signupPassField').value;
    const confirm = document.getElementById('signupConfirmPassField').value;
    if (pass !== confirm) {
      showToast('error', 'Passwords do not match.');
      document.getElementById('signupConfirmPassField').focus();
      return false;
    }
  }
  return true;
}
let signupRole = 'manager';
function pwFieldDisplay(id, show) {
  const el = document.getElementById(id);
  if (!el) return;
  const wrap = el.closest('.pw-wrap') || el;
  wrap.style.display = show ? 'flex' : 'none';
  el.required = show;
}function selectSignupRole(el, role) {
  signupRole = role;
  document.getElementById('signupRoleInput').value = role;
  document.getElementById('signup-mgr-btn').classList.remove('selected');
  document.getElementById('signup-eld-btn').classList.remove('selected');
  el.classList.add('selected');
  if (role === 'elder') {
    document.getElementById('signupEmailField').style.display = 'none';
    document.getElementById('signupEmailField').required = false;
    document.getElementById('signupEmailLabel').style.display = 'none';
    pwFieldDisplay('signupPassField', false);
    document.getElementById('signupPassLabel').style.display  = 'none';
    pwFieldDisplay('signupConfirmPassField', false);
    document.getElementById('signupConfirmPassLabel').style.display = 'none';
    pwFieldDisplay('signupPinField', true);
    document.getElementById('signupPinLabel').style.display = 'block';    document.getElementById('signupBtn').textContent = 'Create Elder Account';
    document.getElementById('independentOption').style.display = 'block';
  } else {
    document.getElementById('signupEmailField').style.display = 'block';
    document.getElementById('signupEmailField').required = true;
    document.getElementById('signupEmailLabel').style.display = 'block';
    pwFieldDisplay('signupPassField', true);
    document.getElementById('signupPassLabel').style.display  = 'block';
    pwFieldDisplay('signupConfirmPassField', true);
    document.getElementById('signupConfirmPassLabel').style.display = 'block';
    pwFieldDisplay('signupPinField', false);
    document.getElementById('signupPinLabel').style.display = 'none';
    document.getElementById('signupBtn').textContent = 'Create Account';
    document.getElementById('independentOption').style.display = 'none';
  }
}
function toggleIndependentFields() {
  const check = document.getElementById('indCheck');
  const fields = document.getElementById('indFields');
  if (event.target !== check) check.checked = !check.checked;
  fields.style.display = check.checked ? 'block' : 'none';
  document.getElementsByName('independent_email')[0].required = check.checked;
  document.getElementsByName('independent_password')[0].required = check.checked;
}

const serverFlash = document.getElementById('serverFlash');
if (serverFlash) {
  const splashEl2 = document.getElementById('splash');
  const wsEl      = document.getElementById('welcomeScreen');
  const asEl      = document.getElementById('authScreen');
  if (splashEl2) { splashEl2.style.opacity = '0'; splashEl2.style.display = 'none'; }
  if (wsEl)      wsEl.style.display = 'none';
  if (asEl)      asEl.style.display = 'block';

  const tab = serverFlash.dataset.tab || 'signin';
  if (tab === 'signup') {
    document.getElementById('tab-signup')?.click();
  } else {
    document.getElementById('tab-signin')?.click();
    const loginRole = serverFlash.dataset.loginRole || 'manager';
    const email     = serverFlash.dataset.email || '';
    const roleBtn   = loginRole === 'elder'
      ? document.getElementById('login-eld-btn')
      : document.getElementById('login-mgr-btn');
    if (roleBtn) selectLoginRole(roleBtn, loginRole);
    const emailInput = document.querySelector('#auth-signin [name="email"]');
    if (emailInput && email) emailInput.value = email;
  }

  setTimeout(() => showToast(serverFlash.dataset.type, serverFlash.dataset.msg), 300);
}

// Forgot password modal
function openForgotModal() {
  document.getElementById('forgotModal').style.display = 'flex';
}
function closeForgotModal() {
  document.getElementById('forgotModal').style.display = 'none';
}
document.getElementById('forgotModal').addEventListener('click', function(e) {
  if (e.target === this) closeForgotModal();
});
</script>

<!-- Forgot Password Modal -->
<div id="forgotModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(10,20,35,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:28px;max-width:380px;width:92%;box-shadow:0 24px 60px rgba(0,0,0,0.25);animation:slideUpFade 0.2s ease;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:36px;height:36px;border-radius:10px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;">
          <svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-shield"/></svg>
        </div>
        <div>
          <div style="font-size:1rem;font-weight:800;color:var(--ink);">Reset Password</div>
          <div style="font-size:0.75rem;color:var(--muted);">Manager accounts only</div>
        </div>
      </div>
      <button onclick="closeForgotModal()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <p style="font-size:0.85rem;color:var(--muted);margin-bottom:16px;line-height:1.5;">
      Enter your registered email. If your account has 2FA enabled, you'll be asked to verify your identity before resetting your password.
    </p>
    <form method="POST" action="index.php?page=forgot" onsubmit="closeForgotModal()">
      <label style="font-size:0.8rem;font-weight:700;color:var(--ink);display:block;margin-bottom:6px;">Email Address</label>
      <input type="email" name="email" placeholder="your@email.com" required
        style="width:100%;padding:10px 14px;border:1.5px solid var(--rule);border-radius:10px;font-size:0.9rem;font-family:inherit;outline:none;box-sizing:border-box;margin-bottom:14px;">
      <button type="submit" class="btn btn-brand" style="width:100%;">Continue</button>
    </form>
  </div>
</div>
</body>
</html>
