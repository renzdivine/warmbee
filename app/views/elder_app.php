<div id="elderApp">
  <!-- Top Nav -->
  <div class="elder-topnav">
    <button onclick="toggleElderSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule-2);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;transition:background 0.18s ease,border-color 0.18s ease;" onmouseover="this.style.background='var(--bee-lll)';this.style.borderColor='var(--bee)'" onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--rule-2)'" aria-label="Toggle sidebar">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
    </button>
    <div class="elder-logo-sm" style="margin-left:12px;"><svg width="26" height="26" viewBox="0 0 64 64"><use href="#beepill-logo"/></svg></div>
    <span class="elder-brand-name">Warm<span class="bee">Bee</span></span>
    <div style="width:1.5px;height:28px;background:var(--rule-2);margin:0 8px;"></div>
    <div style="margin-left:auto;display:flex;align-items:center;gap:16px;">
      <div class="elder-time-text" id="elderClock">12:00 PM</div>
      <div style="width:1.5px;height:28px;background:var(--rule-2);"></div>
      <button onclick="elderNavById('ep-profile')" style="display:flex;align-items:center;gap:10px;background:transparent;border:none;cursor:pointer;padding:6px 10px;border-radius:var(--r-pill);transition:background 0.18s ease;" onmouseover="this.style.background='var(--bee-lll)'" onmouseout="this.style.background='transparent'">
        <div style="width:36px;height:36px;border-radius:50%;background:var(--bee-ll);border:2px solid var(--bee);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--bee-dd)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--ink);">Rosa Dela Cruz</span>
      </button>
    </div>
  </div>
  <div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--bee) 100%);"></div>

  <!-- Shell -->
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>

    <!-- Sidebar -->
    <nav class="elder-sidenav" id="elderSidenav">
      <div class="elder-nav-items">
        <button class="e-nav-item active" onclick="elderNav(this,'ep-home')" aria-label="Home">
          <div class="e-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></div>
          <div class="e-nav-label">Home</div>
        </button>
        <button class="e-nav-item" onclick="elderNav(this,'ep-calendar')" aria-label="History">
          <div class="e-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
          <div class="e-nav-label">History</div>
        </button>
        <button class="e-nav-item" onclick="elderNav(this,'ep-appointments')" aria-label="Appointments">
          <div class="e-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M8 14h.01M12 14h.01M16 14h.01"/></svg></div>
          <div class="e-nav-label">Appointments</div>
        </button>
        <button class="e-nav-item" onclick="elderNav(this,'ep-notifications');clearElderNotifBadge()" aria-label="Notifications" style="position:relative">
          <div class="e-nav-icon" style="position:relative;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            <span id="elderNotifBadge" style="position:absolute;top:-4px;right:-4px;background:var(--red);color:#fff;border-radius:50%;width:18px;height:18px;font-size:0.65rem;font-weight:800;display:flex;align-items:center;justify-content:center;border:2px solid var(--surface);">3</span>
          </div>
          <div class="e-nav-label">Notifications</div>
        </button>
      </div>
      <div class="elder-sidenav-footer">
        <button onclick="doLogout()" style="display:flex;align-items:center;gap:12px;padding:14px 16px;width:100%;border:2px solid var(--rule-2);border-radius:var(--r-xl);background:transparent;cursor:pointer;font-family:'Plus Jakarta Sans',sans-serif;transition:background 0.2s ease,border-color 0.2s ease;" onmouseover="this.style.background='var(--red-l)';this.style.borderColor='var(--red)'" onmouseout="this.style.background='transparent';this.style.borderColor='var(--rule-2)'">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
          <span class="elder-logout-label" style="font-size:1rem;font-weight:700;color:var(--red);">Log Out</span>
        </button>
      </div>
    </nav>

    <!-- Main content -->
    <div class="elder-main">
      <?php include __DIR__ . '/elder/home.php'; ?>
      <?php include __DIR__ . '/elder/history.php'; ?>
      <?php include __DIR__ . '/elder/appointments.php'; ?>
      <?php include __DIR__ . '/elder/profile.php'; ?>
      <?php include __DIR__ . '/elder/notifications.php'; ?>
    </div>
  </div>
</div>
