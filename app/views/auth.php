<div id="authScreen">
  <div class="auth-bg-grid"></div>
  <div class="auth-orb-1"></div>
  <div class="auth-orb-2"></div>
  <div class="auth-wrap">
    <div class="auth-card">
      <div class="auth-logo">
        <div class="auth-logo-icon">
          <svg width="26" height="26" viewBox="0 0 64 64"><use href="#beepill-logo"/></svg>
        </div>
        <span class="auth-logo-name">Warm<span class="bee">Bee</span></span>
      </div>
      <div class="auth-tagline">Medication management for families</div>

      <div class="auth-tabs">
        <button class="auth-tab active" onclick="switchAuthTab('login',this)">Sign In</button>
        <button class="auth-tab" onclick="switchAuthTab('signup',this)">Create Account</button>
      </div>

      <!-- LOGIN -->
      <div class="auth-section active" id="auth-login">
        <div class="form-group" style="margin-bottom:0">
          <label class="auth-label">Email Address</label>
          <input class="auth-input" type="email" placeholder="your@email.com">
        </div>
        <div class="form-group" style="margin-bottom:18px">
          <label class="auth-label">Password</label>
          <input class="auth-input" type="password" placeholder="••••••••">
        </div>
        <div style="font-size:.72rem;color:rgba(255,255,255,.32);margin-bottom:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;text-align:center;">Sign in as</div>
        <div class="auth-role-row">
          <div class="auth-role-btn selected" id="login-mgr-btn" onclick="selectLoginRole(this,'manager')">
            <div class="auth-role-icon">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="auth-role-label">Manager</div>
            <div class="auth-role-desc">Family caregiver</div>
          </div>
          <div class="auth-role-btn" id="login-eld-btn" onclick="selectLoginRole(this,'elder')">
            <div class="auth-role-icon">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/><path d="M21 21v-2a4 4 0 0 0-3-3.87"/></svg>
            </div>
            <div class="auth-role-label">Elder</div>
            <div class="auth-role-desc">Medicine taker</div>
          </div>
        </div>
        <button class="auth-btn" onclick="doLogin()">Sign In to WarmBee</button>
        <div class="auth-forgot" onclick="showToast('success','Password reset link sent!')">Forgot password?</div>
      </div>

      <!-- SIGNUP -->
      <div class="auth-section" id="auth-signup">
        <div class="auth-form-row">
          <div><label class="auth-label">First Name</label><input class="auth-input" type="text" placeholder="Maria"></div>
          <div><label class="auth-label">Last Name</label><input class="auth-input" type="text" placeholder="Santos"></div>
        </div>
        <label class="auth-label">Email Address</label>
        <input class="auth-input" type="email" placeholder="your@email.com">
        <label class="auth-label">Password</label>
        <input class="auth-input" type="password" placeholder="Min. 8 characters">
        <div style="font-size:.72rem;color:rgba(255,255,255,.38);margin-bottom:10px;font-weight:700;text-transform:uppercase;letter-spacing:.4px;">I am a</div>
        <div class="auth-role-row">
          <div class="auth-role-btn selected" id="signup-mgr-btn" onclick="selectSignupRole(this)">
            <div class="auth-role-icon">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="1.8" stroke-linecap="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/><line x1="12" x2="12" y1="12" y2="16"/><line x1="10" x2="14" y1="14" y2="14"/></svg>
            </div>
            <div class="auth-role-label">Manager</div>
            <div class="auth-role-desc">I manage care for a loved one</div>
          </div>
          <div class="auth-role-btn" id="signup-eld-btn" onclick="selectSignupRole(this)">
            <div class="auth-role-icon">
              <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--brand)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
            </div>
            <div class="auth-role-label">Elder</div>
            <div class="auth-role-desc">I take my own medicines</div>
          </div>
        </div>
        <button class="auth-btn" onclick="doLogin()">Create Account</button>
      </div>

    </div>
  </div>
</div>
