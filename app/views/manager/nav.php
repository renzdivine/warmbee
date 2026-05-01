<div class="mgr-topnav">
  <button onclick="toggleMgrSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
    <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
  </button>
  <div class="nav-logo" style="margin-left:12px;"><img src="assets/images/logo/final_logo.jpg" width="42" height="42" alt="WarmBee Logo" style="border-radius:50%;object-fit:cover;width:42px;height:42px;"></div>
  <span class="warmbee-brand-name" style="margin-left:10px;">Warm<span class="bee">Bee</span></span>
  <div style="width:1.5px;height:28px;background:var(--rule);margin:0 8px;"></div>
  <span class="badge badge-brand" style="font-size:0.7rem;">Manager</span>
  <?php
    $nav2faEnabled = false;
    if (!empty($_SESSION['cm_id'])) {
      require_once BASE_PATH . '/app/models/CoManagerModel.php';
      $navCms = new CoManagerModel();
      $nav2faEnabled = $navCms->is2faEnabled((int)$_SESSION['cm_id']);
    }
  ?>
  <?php if ($nav2faEnabled): ?>
    <span style="display:inline-flex;align-items:center;gap:3px;font-size:0.68rem;font-weight:800;color:#16a34a;background:#dcfce7;border:1.5px solid #bbf7d0;border-radius:20px;padding:2px 8px;">
      <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      Protected
    </span>
  <?php else: ?>
    <span style="display:inline-flex;align-items:center;gap:3px;font-size:0.68rem;font-weight:800;color:#dc2626;background:#fee2e2;border:1.5px solid #fecaca;border-radius:20px;padding:2px 8px;">
      <svg width="9" height="9" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
      Unprotected
    </span>
  <?php endif; ?>
  <div style="margin-left:auto;display:flex;align-items:center;gap:14px;padding-right:8px;">
    <span style="font-size:0.9rem;font-weight:700;color:var(--ink);"><?= htmlspecialchars($_SESSION['user_name'] ?? '') ?></span>
    <?php if (isset($_SESSION['user_id'])): ?>
    <a href="index.php?page=auth&action=switchRole" class="btn btn-brand btn-sm" style="background:var(--bee-ll);color:var(--bee-dd);border:1.5px solid var(--bee);box-shadow:var(--shadow-sm);">
      <svg class="icon icon-sm"><use href="#icon-user-circle"/></svg> Elder App
    </a>
    <?php endif; ?>
    <a href="index.php?page=auth&action=logout" class="btn btn-ghost btn-sm" onclick="event.preventDefault();showLogoutModal();">
      <svg class="icon icon-sm"><use href="#icon-logout"/></svg> Log Out
    </a>
  </div>
</div>
<div style="height:3px;background:linear-gradient(90deg,var(--brand) 0%,var(--brand-dd) 100%);"></div>

<!-- Manager SOS Alert Modal -->
<div id="mgrSosModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:24px;padding:36px 28px;max-width:380px;width:92%;box-shadow:0 24px 80px rgba(239,68,68,0.35);text-align:center;animation:slideUpFade 0.2s ease;border:3px solid var(--red);">
    <div style="width:80px;height:80px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;animation:sosMgrPulse 0.8s ease-in-out infinite alternate;box-shadow:0 0 0 0 rgba(239,68,68,0.6);">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
      </svg>
    </div>
    <div style="font-size:1.6rem;font-weight:900;color:var(--red);margin-bottom:6px;letter-spacing:-0.5px;">🚨 SOS ALERT</div>
    <div id="mgrSosName" style="font-size:1.1rem;font-weight:800;color:var(--ink);margin-bottom:6px;"></div>
    <div id="mgrSosTime" style="font-size:0.85rem;color:var(--muted);margin-bottom:6px;"></div>
    <div id="mgrSosGps" style="margin-bottom:24px;"></div>
    <button onclick="dismissMgrSos()" style="width:100%;padding:14px;border-radius:14px;border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:#fff;cursor:pointer;">Close</button>
  </div>
</div>
<style>
@keyframes sosMgrPulse {
  from { box-shadow: 0 0 0 0 rgba(239,68,68,0.7); }
  to   { box-shadow: 0 0 0 22px rgba(239,68,68,0); }
}
</style>
<script>
let mgrSosAudio = null;
function showMgrSosModal(data) {
  document.getElementById('mgrSosName').textContent = data.name + ' needs help!';
  document.getElementById('mgrSosTime').textContent = 'Triggered at ' + data.time;
  const gpsEl = document.getElementById('mgrSosGps');
  if (data.lat && data.lon) {
    gpsEl.innerHTML = '<a href="https://maps.google.com/?q=' + data.lat + ',' + data.lon + '" target="_blank" style="color:var(--blue);font-size:0.85rem;font-weight:700;">📍 View GPS Location</a>';
  } else {
    gpsEl.innerHTML = '<span style="font-size:0.85rem;color:var(--muted);">No GPS data</span>';
  }
  document.getElementById('mgrSosModal').style.display = 'flex';
  mgrSosAudio = new Audio('assets/sounds/SOS_sound.mp3');
  mgrSosAudio.loop = true;
  mgrSosAudio.play().catch(() => {});
  if (navigator.vibrate) navigator.vibrate([500,200,500,200,500,200,500]);
}
function dismissMgrSos() {
  document.getElementById('mgrSosModal').style.display = 'none';
  if (mgrSosAudio) { mgrSosAudio.pause(); mgrSosAudio.currentTime = 0; mgrSosAudio = null; }
  if (navigator.vibrate) navigator.vibrate(0);
}
// Start SOS polling 1 second after page load
setTimeout(function() {
  setInterval(function() {
    fetch('index.php?page=api&action=sos_check')
      .then(r => r.json())
      .then(data => { if (data.sos) showMgrSosModal(data); })
      .catch(() => {});
  }, 1000);
}, 1000);
</script>
