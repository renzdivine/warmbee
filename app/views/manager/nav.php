<div class="mgr-topnav">
  <button onclick="toggleMgrSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <div class="nav-logo" style="margin-left:12px;"><svg width="22" height="22" viewBox="0 0 64 64"><use href="#beepill-logo"/></svg></div>
  <span class="warmbee-brand-name" style="margin-left:10px;">Warm<span class="bee">Bee</span></span>
  <div style="width:1.5px;height:28px;background:var(--rule);margin:0 8px;"></div>
  <span class="badge badge-brand" style="font-size:0.7rem;">Manager</span>
  <div style="margin-left:auto;display:flex;align-items:center;gap:14px;padding-right:8px;">
    <span style="font-size:0.9rem;font-weight:700;color:var(--ink);"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
    <a href="index.php?page=auth&action=logout" class="btn btn-ghost btn-sm" onclick="return confirm('Are you sure you want to log out?');">
      <svg class="icon icon-sm"><use href="#icon-logout"/></svg> Log Out
    </a>
  </div>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--brand-dd) 100%);"></div>
