<?php $pageTitle = 'Home'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'home'; $elderName = htmlspecialchars($elder['name'] ?? 'Elder'); ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">
        <div class="e-greeting">
          <div style="flex:1;position:relative;z-index:1;">
            <div class="e-greeting-hello" id="greetingText">Good evening,</div>
            <div class="e-greeting-name"><?= $elderName ?> <svg class="icon icon-lg"><use href="#icon-flower"/></svg></div>
            <div class="e-greeting-mission"><svg class="icon icon-sm"><use href="#icon-sparkles"/></svg> Today's Mission: Stay Healthy!</div>
            <div class="e-xp-bar-wrap"><div class="e-xp-bar" style="width:<?= min(100, $adherence ?? 0) ?>%;"></div></div>
            <div class="e-level-label">
              <span><svg class="icon icon-sm"><use href="#icon-star"/></svg> Explorer Bee</span>
              <span style="display:flex;align-items:center;gap:4px;"><?= (int)(($adherence ?? 0) * 10) ?> / 1000 Honey Drops <svg class="icon icon-sm"><use href="#icon-droplet"/></svg></span>
            </div>
          </div>
          <div style="position:absolute;right:20px;bottom:20px;z-index:1;animation:floatBobSlow 2s ease-in-out infinite alternate;">
            <img src="assets/images/logo/final_logo_no_background.png" width="90" height="90" alt="WarmBee Logo">
          </div>
        </div>
        <?php $s = $stats; ?>
        <div class="e-stat-row">
          <div class="e-stat">
            <div class="e-stat-icon" style="color:var(--brand)"><svg class="icon icon-lg"><use href="#icon-check-circle"/></svg></div>
            <div class="e-stat-num" style="color:var(--brand);"><?= (int)($s['taken'] ?? 0) ?></div>
            <div class="e-stat-label">Taken Today</div>
          </div>
          <div class="e-stat">
            <div class="e-stat-icon" style="color:var(--amber)"><svg class="icon icon-lg"><use href="#icon-pill"/></svg></div>
            <div class="e-stat-num" style="color:var(--amber);"><?= (int)($s['pending'] ?? 0) ?></div>
            <div class="e-stat-label">Still Needed</div>
          </div>
          <div class="e-stat streak">
            <div class="e-stat-icon"><svg class="icon icon-lg"><use href="#icon-flame"/></svg></div>
            <div class="e-stat-num"><?= (int)($streak ?? 0) ?></div>
            <div class="e-stat-label">Day Streak!</div>
          </div>
          <div class="e-stat">
            <div class="e-stat-icon" style="color:var(--bee)"><svg class="icon icon-lg"><use href="#icon-star"/></svg></div>
            <div class="e-stat-num" style="color:var(--bee);"><?= $adherence ?? 0 ?>%</div>
            <div class="e-stat-label">Consistency</div>
          </div>
        </div>
        <?php 
          $isIndependent = isset($_SESSION['independent']) && $_SESSION['independent'];
          if (!$isIndependent && $latest_msg): 
              $msgBody   = $latest_msg['am_MessageContent'] ?? $latest_msg['body'] ?? '';
              $msgSender = $latest_msg['sender_name'] ?? 'Family';
              $msgCmId   = $latest_msg['cm_id'] ?? null;
              // Check if the sender is still linked
              require_once BASE_PATH . '/app/models/MessageModel.php';
              $msgModelHome = new MessageModel();
              $linkedMgrIdsHome = $msgModelHome->getLinkedManagerIds((int)($elder['user_id'] ?? 0));
              $msgUnlinked = ($msgCmId === null || !in_array($msgCmId, $linkedMgrIdsHome));
        ?>
        <div class="e-affirmation-bubble" <?= $msgUnlinked ? 'style="opacity:0.4;filter:grayscale(1);"' : '' ?>>
          <div class="e-aff-tag"><svg class="icon icon-sm"><use href="#icon-mail"/></svg> Message from your family</div>
          <div class="e-aff-text">"<?= htmlspecialchars($msgBody) ?>"</div>
          <div class="e-aff-from">— <?= htmlspecialchars($msgSender) ?></div>
        </div>
        <?php endif; ?>
        <div style="font-family:'Nunito',sans-serif;font-size:1.2rem;font-weight:800;color:var(--ink);margin-bottom:14px;display:flex;align-items:center;gap:8px;">
          <svg class="icon"><use href="#icon-pill"/></svg> Today's Medicine Quests
          <span style="font-size:0.75rem;font-weight:700;color:var(--muted);background:var(--canvas-2);padding:4px 10px;border-radius:var(--r-pill);"><?= count($medicines) ?> Total</span>
        </div>
        <?php if (empty($medicines)): ?>
          <div class="e-card e-card-p" style="text-align:center;padding:40px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-pill"/></svg>
            <div style="font-family:'Nunito';font-size:1rem;font-weight:700;color:var(--muted);">No medicines scheduled yet. Your caregiver will add them.</div>
          </div>
        <?php else: ?>
        <div class="e-med-grid">
          <?php
          $logMap = [];
          foreach ($today_logs as $l) {
              $logMap[$l['mdn_id'] ?? $l['medicine_id']] = $l;
          }
          foreach ($medicines as $m):
            $mId   = $m['mdn_id'] ?? $m['id'] ?? 0;
            $mName = $m['mdn_Name'] ?? $m['name'] ?? '';
            $mTime = $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '';
            $log   = $logMap[$mId] ?? null;
            $status = $log ? ($log['dl_Status'] ?? $log['status'] ?? 'pending') : 'pending';
            $isDue = false;
            if ($status === 'pending' && !empty($mTime) && strlen($mTime) >= 5) {
                $schedMinutes = (int)substr($mTime, 0, 2) * 60 + (int)substr($mTime, 3, 2);
                $nowMinutes   = (int)date('H') * 60 + (int)date('i');
                $isDue = ($nowMinutes >= $schedMinutes - 15 && $nowMinutes <= $schedMinutes + 60);
            }
            $cardClass = $status === 'taken' ? 'done' : ($isDue ? 'due' : ($status === 'missed' ? 'later' : 'later'));
          ?>
          <div class="e-med-card <?= $cardClass ?>"
               <?php if ($log && $status === 'pending'): ?> onclick="confirmTake(<?= $mId ?>, <?= $log['dl_id'] ?? $log['id'] ?? 0 ?>, '<?= htmlspecialchars($mName) ?>')" <?php endif; ?>>
            <div class="e-med-card-badge <?= $cardClass ?>">
              <?php if ($status === 'taken'): ?><svg class="icon icon-sm"><use href="#icon-check-circle"/></svg> Done
              <?php elseif ($isDue): ?><svg class="icon icon-sm"><use href="#icon-zap"/></svg> TAP TO TAKE
              <?php else: ?><svg class="icon icon-sm"><use href="#icon-clock"/></svg> <?= ucfirst($status) ?><?php endif; ?>
            </div>
            <div class="e-med-card-icon" style="color:var(--brand)">
              <?php if (!empty($m['photo_url'])): ?>
                <img src="<?= htmlspecialchars($m['photo_url']) ?>" class="img-zoom" style="width:48px;height:48px;border-radius:12px;object-fit:cover;border:1.5px solid var(--rule);">
              <?php else: ?>
                <svg width="48" height="48"><use href="#icon-pill"/></svg>
              <?php endif; ?>
            </div>
            <div class="e-med-card-name"><?= htmlspecialchars($mName) ?></div>
            <div class="e-med-card-time"><svg class="icon icon-sm"><use href="#icon-clock"/></svg> <?= !empty($mTime) ? date('g:i A', strtotime($mTime)) : 'No time' ?></div>
            <div class="e-med-card-reward">Reward: +10 <svg class="icon icon-sm"><use href="#icon-droplet"/></svg></div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <form method="POST" action="index.php?page=elder&action=sos" id="sosForm">
          <button type="button" class="e-sos-btn" onclick="openSosModal()">
            <svg class="icon icon-lg"><use href="#icon-alert-triangle"/></svg> Emergency SOS
          </button>
        </form>
        <div class="e-sos-note">Sends alert to all family members + captures your GPS location</div>
        <form id="takeDoseForm" method="POST" action="index.php?page=elder&action=take_dose" style="display:none;">
          <input type="hidden" name="log_id" id="takeDoseLogId">
        </form>
      </div>
    </div>
  </div>
</div>
<!-- SOS Modal -->
<div id="sosModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:24px;padding:36px 28px;max-width:360px;width:92%;box-shadow:0 24px 80px rgba(239,68,68,0.3);text-align:center;animation:slideUpFade 0.2s ease;border:3px solid var(--red);">
    <div id="sosPulse" style="width:80px;height:80px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;animation:sosPulse 0.8s ease-in-out infinite alternate;box-shadow:0 0 0 0 rgba(239,68,68,0.6);">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/>
        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
      </svg>
    </div>
    <div style="font-size:1.6rem;font-weight:900;color:var(--red);margin-bottom:8px;letter-spacing:-0.5px;">EMERGENCY SOS</div>
    <div style="font-size:0.95rem;color:var(--ink);font-weight:600;margin-bottom:6px;">Alarm is sounding to alert people nearby.</div>
    <div style="font-size:0.85rem;color:var(--muted);margin-bottom:28px;">Your family has been notified with your location.</div>
    <button onclick="cancelSos()" style="width:100%;padding:14px;border-radius:14px;border:2px solid var(--rule);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--muted);cursor:pointer;">Stop Alarm</button>
  </div>
</div>
<style>
@keyframes sosPulse {
  from { box-shadow: 0 0 0 0 rgba(239,68,68,0.7); }
  to   { box-shadow: 0 0 0 20px rgba(239,68,68,0); }
}
</style>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<div id="logoutModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(26,18,8,0.45);backdrop-filter:blur(6px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:32px 28px;max-width:360px;width:90%;box-shadow:0 20px 60px rgba(26,18,8,0.2);text-align:center;animation:slideUpFade 0.2s ease;">
    <div style="width:56px;height:56px;border-radius:50%;background:var(--red-l);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;"><svg class="icon" style="color:var(--red);width:28px;height:28px;"><use href="#icon-logout"/></svg></div>
    <div style="font-size:1.15rem;font-weight:800;color:var(--ink);margin-bottom:8px;">Log Out?</div>
    <div style="font-size:0.88rem;color:var(--muted);margin-bottom:24px;">Are you sure you want to log out of WarmBee?</div>
    <div style="display:flex;gap:10px;">
      <button onclick="closeLogoutModal()" style="flex:1;padding:12px;border-radius:12px;border:2px solid var(--rule);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.9rem;font-weight:700;color:var(--muted);cursor:pointer;">No, Stay</button>
      <a href="index.php?page=auth&action=logout" style="flex:1;padding:12px;border-radius:12px;border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.9rem;font-weight:700;color:#fff;cursor:pointer;text-decoration:none;display:flex;align-items:center;justify-content:center;">Yes, Log Out</a>
    </div>
  </div>
</div>
<script src="assets/js/app.js?v=<?= time() ?>"></script>
<script>
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
function confirmTake(medId, logId, name) {
  showConfirmModal('Mark as Taken', 'Mark "' + name + '" as taken?', () => {
    document.getElementById('takeDoseLogId').value = logId;
    document.getElementById('takeDoseForm').submit();
  }, false);
}
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});

// Client-side greeting based on actual local time
(function() {
  function updateGreeting() {
    const h = new Date().getHours();
    let greeting;
    if (h >= 5 && h < 12)       greeting = 'Good morning';
    else if (h >= 12 && h < 17)  greeting = 'Good afternoon';
    else if (h >= 17 && h < 21)  greeting = 'Good evening';
    else                          greeting = 'Good night';
    
    const el = document.getElementById('greetingText');
    if (el) el.textContent = greeting + ',';
  }
  updateGreeting();
  setInterval(updateGreeting, 60000); // Check every minute
})();

// SOS Modal
let sosAudio = null;
function openSosModal() {
  document.getElementById('sosModal').style.display = 'flex';
  sosAudio = new Audio('assets/sounds/SOS_sound.mp3');
  sosAudio.loop = true;
  sosAudio.play().catch(() => {});
  if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500, 200, 500]);
  // Send alert in background — modal stays open, alarm keeps playing
  const form = document.getElementById('sosForm');
  const data = new FormData(form);
  fetch(form.action, { method: 'POST', body: data }).catch(() => {});
}
function cancelSos() {
  document.getElementById('sosModal').style.display = 'none';
  if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; sosAudio = null; }
  if (navigator.vibrate) navigator.vibrate(0);
}
</script>
</body></html>
