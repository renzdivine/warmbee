<div class="elder-topnav">
  <button onclick="toggleElderSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <div class="elder-logo-sm" style="margin-left:12px;"><img src="assets/images/logo/final_logo.jpg" width="42" height="42" alt="WarmBee Logo" style="border-radius:22%;object-fit:cover;width:42px;height:42px;"></div>
  <span class="elder-brand-name" style="margin-left:10px;">Warm<span class="bee">Bee</span></span>
  <div style="width:1.5px;height:28px;background:var(--rule);margin:0 8px;"></div>
  <span class="badge" style="background:var(--bee-ll);color:var(--bee-dd);font-size:0.75rem;"><svg class="icon icon-sm"><use href="#icon-star"/></svg> Explorer Bee</span>
  <div style="margin-left:auto;display:flex;align-items:center;gap:16px;">
    <div class="elder-time-text" id="elderClock" style="display:flex;align-items:center;gap:5px;">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
      <span id="elderClockText">--:-- --</span>
    </div>
    <a href="index.php?page=auth&action=logout" class="btn btn-ghost btn-sm" style="margin-right:8px;" onclick="event.preventDefault();showLogoutModal();">
      <svg class="icon icon-sm"><use href="#icon-logout"/></svg> Log Out
    </a>
  </div>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--bee) 0%,var(--amber) 100%);"></div>
