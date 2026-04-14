<div id="managerApp" style="display:none;">
  <!-- Top Nav -->
  <nav class="mgr-topnav">
    <button onclick="toggleMgrSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule-2);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;transition:background 0.18s ease,border-color 0.18s ease;" onmouseover="this.style.background='var(--brand-lll)';this.style.borderColor='var(--brand)'" onmouseout="this.style.background='var(--surface)';this.style.borderColor='var(--rule-2)'" aria-label="Toggle sidebar">
      <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><line x1="4" y1="7" x2="20" y2="7"/><line x1="4" y1="12" x2="20" y2="12"/><line x1="4" y1="17" x2="20" y2="17"/></svg>
    </button>
    <div style="display:flex;align-items:center;gap:12px;margin-left:12px;">
      <div class="nav-logo"><svg width="22" height="22" viewBox="0 0 64 64"><use href="#beepill-logo"/></svg></div>
      <span class="warmbee-brand-name">Warm<span class="bee">Bee</span></span>
    </div>
    <div style="width:1.5px;height:28px;background:var(--rule-2);margin:0 8px;"></div>
    <div style="margin-left:auto;display:flex;align-items:center;gap:10px;">
      <button onclick="mgrNav(document.querySelector('.m-nav-item[data-page=profile]'),'profile')" style="display:flex;align-items:center;gap:10px;background:transparent;border:none;cursor:pointer;padding:6px 10px;border-radius:var(--r-pill);transition:background 0.18s ease;" onmouseover="this.style.background='var(--bee-lll)'" onmouseout="this.style.background='transparent'">
        <div style="width:36px;height:36px;border-radius:50%;background:linear-gradient(135deg,var(--brand-dd),var(--bee));display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.75rem;font-weight:800;color:#fff;box-shadow:0 2px 8px rgba(245,200,66,0.4);">MR</div>
        <span style="font-family:'Plus Jakarta Sans',sans-serif;font-size:0.85rem;font-weight:700;color:var(--ink);">Maria Santos</span>
      </button>
    </div>
  </nav>
  <div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--bee) 100%);"></div>

  <!-- Shell -->
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>

    <!-- Sidebar -->
    <nav class="mgr-sidenav" id="mgrSidenav">
      <div class="mgr-nav-items">
        <button class="m-nav-item active" data-page="dashboard" onclick="mgrNav(this,'dashboard')" aria-label="Dashboard">
          <div class="m-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="7" height="9" x="3" y="3" rx="1"/><rect width="7" height="5" x="14" y="3" rx="1"/><rect width="7" height="9" x="14" y="12" rx="1"/><rect width="7" height="5" x="3" y="16" rx="1"/></svg></div>
          <div class="m-nav-label">Dashboard</div>
        </button>
        <button class="m-nav-item" data-page="medicines" onclick="mgrNav(this,'medicines')" aria-label="Medicines">
          <div class="m-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div>
          <div class="m-nav-label">Medicines</div>
        </button>
        <button class="m-nav-item" data-page="alerts" onclick="mgrNav(this,'alerts')" aria-label="Alerts">
          <div class="m-nav-icon" style="position:relative;">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
            <span style="position:absolute;top:-4px;right:-4px;background:var(--red);color:#fff;border-radius:50%;width:18px;height:18px;font-size:0.65rem;font-weight:800;display:flex;align-items:center;justify-content:center;border:2px solid var(--surface);">3</span>
          </div>
          <div class="m-nav-label">Alerts</div>
          <span class="m-nav-badge">3</span>
        </button>
        <button class="m-nav-item" data-page="appointments" onclick="mgrNav(this,'appointments')" aria-label="Appointments">
          <div class="m-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/><path d="M8 14h.01M12 14h.01M16 14h.01"/></svg></div>
          <div class="m-nav-label">Appointments</div>
        </button>
        <button class="m-nav-item" data-page="profile" onclick="mgrNav(this,'profile')" aria-label="Elder Profile">
          <div class="m-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
          <div class="m-nav-label">Elder Profile</div>
        </button>
        <button class="m-nav-item" data-page="affirmations" onclick="mgrNav(this,'affirmations')" aria-label="Affirmations">
          <div class="m-nav-icon"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg></div>
          <div class="m-nav-label">Affirmations</div>
        </button>
      </div>
      <div class="mgr-sidenav-footer">
        <button onclick="doLogout()" style="display:flex;align-items:center;gap:12px;padding:14px 16px;width:100%;border:2px solid var(--rule-2);border-radius:var(--r-xl);background:transparent;cursor:pointer;font-family:'Plus Jakarta Sans',sans-serif;transition:background 0.2s ease,border-color 0.2s ease;" onmouseover="this.style.background='var(--red-l)';this.style.borderColor='var(--red)'" onmouseout="this.style.background='transparent';this.style.borderColor='var(--rule-2)'">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" x2="9" y1="12" y2="12"/></svg>
          <span class="mgr-logout-label" style="font-size:1rem;font-weight:700;color:var(--red);">Log Out</span>
        </button>
      </div>
    </nav>

    <!-- Main content -->
    <div class="mgr-main">
      <div class="page-wrap">
        <?php include __DIR__ . '/manager/dashboard.php'; ?>
        <?php include __DIR__ . '/manager/medicines.php'; ?>
        <?php include __DIR__ . '/manager/alerts.php'; ?>
        <?php include __DIR__ . '/manager/appointments.php'; ?>
        <?php include __DIR__ . '/manager/profile.php'; ?>
        <?php include __DIR__ . '/manager/affirmations.php'; ?>
      </div>
    </div>
  </div>
</div>
