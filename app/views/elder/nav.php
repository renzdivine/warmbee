<div class="elder-topnav">
  <button onclick="toggleElderSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <div class="elder-logo-sm" style="margin-left:12px;"><img src="assets/images/logo/final_logo.jpg" width="42" height="42" alt="WarmBee Logo" style="border-radius:50%;object-fit:cover;width:42px;height:42px;"></div>
  <span class="elder-brand-name" style="margin-left:10px;">Warm<span class="bee">Bee</span></span>
  <div style="width:1.5px;height:28px;background:var(--rule);margin:0 8px;"></div>
  <span class="badge" style="background:var(--bee-ll);color:var(--bee-dd);font-size:0.75rem;"><svg class="icon icon-sm"><use href="#icon-star"/></svg> Explorer Bee</span>
  <div style="margin-left:auto;display:flex;align-items:center;gap:16px;">
    <div class="elder-time-text" id="elderClock">12:00 PM</div>
    <?php if (isset($_SESSION['cm_id']) || (isset($_SESSION['independent']) && $_SESSION['independent'])): ?>
    <a href="index.php?page=auth&action=switchRole" class="btn btn-brand btn-sm" style="background:var(--brand-l);color:var(--brand-dd);border:1.5px solid var(--brand);box-shadow:var(--shadow-sm);">
      <svg class="icon icon-sm"><use href="#icon-shield"/></svg> Manage Myself
    </a>
    <?php endif; ?>
    <a href="index.php?page=auth&action=logout" class="btn btn-ghost btn-sm" style="margin-right:8px;" onclick="event.preventDefault();showLogoutModal();">
      <svg class="icon icon-sm"><use href="#icon-logout"/></svg> Log Out
    </a>
  </div>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--bee) 0%,var(--amber) 100%);"></div>
