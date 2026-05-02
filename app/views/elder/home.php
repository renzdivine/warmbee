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
            <div class="e-xp-bar-wrap"><div class="e-xp-bar" style="width:<?= min(100, ((int)($elder['honey_drops'] ?? 0) / 1000) * 100) ?>%;"></div></div>
            <div class="e-level-label">
              <span><svg class="icon icon-sm"><use href="#icon-star"/></svg> Explorer Bee</span>
              <span style="display:flex;align-items:center;gap:4px;"><?= (int)($elder['honey_drops'] ?? 0) ?> / 1000 Honey Drops <svg class="icon icon-sm"><use href="#icon-droplet"/></svg></span>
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
          <?php if (($s['missed'] ?? 0) > 0): ?>
          <div class="e-stat" style="border-color:#FCA5A5;background:var(--red-l);">
            <div class="e-stat-icon" style="color:var(--red)"><svg class="icon icon-lg"><use href="#icon-alert-triangle"/></svg></div>
            <div class="e-stat-num" style="color:var(--red);"><?= (int)($s['missed'] ?? 0) ?></div>
            <div class="e-stat-label" style="color:var(--red);">Missed</div>
          </div>
          <?php endif; ?>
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
          $hasTakenDose = (int)($stats['taken'] ?? 0) > 0;
          $msgModelHome = new MessageModel();
          $linkedMgrIdsHome = $msgModelHome->getLinkedManagerIds((int)($elder['user_id'] ?? 0));
          if (!$isIndependent && !empty($home_messages)): 
              foreach ($home_messages as $msg):
                  $msgBody   = $msg['am_MessageContent'] ?? $msg['body'] ?? '';
                  $msgSender = $msg['sender_name'] ?? 'Family';
                  $msgCmId   = $msg['cm_id'] ?? null;
                  $isApt     = !empty($msg['apm_id']);
                  if ($isApt || $hasTakenDose):
                      $msgUnlinked = ($msgCmId !== 0 && !in_array($msgCmId, $linkedMgrIdsHome));
        ?>
        <div class="e-affirmation-bubble" style="margin-bottom:12px; <?= $msgUnlinked ? 'opacity:0.4;filter:grayscale(1);' : '' ?> <?= $isApt ? 'border-left:4px solid var(--brand); background:var(--brand-l);' : '' ?>">
          <div class="e-aff-tag" style="<?= $isApt ? 'color:var(--brand);' : '' ?>">
            <svg class="icon icon-sm"><use href="#icon-<?= $isApt ? 'calendar' : 'mail' ?>"/></svg> 
            <?= $isApt ? 'Appointment Reminder' : 'Message from your family' ?>
          </div>
          <div class="e-aff-text" style="<?= $isApt ? 'color:var(--ink); font-weight:800;' : '' ?>">"<?= htmlspecialchars($msgBody) ?>"</div>
          <div class="e-aff-from">— <?= htmlspecialchars($msgSender) ?></div>
        </div>
        <?php 
                  endif;
              endforeach;
          endif; 
        ?>
        <?php if (!empty($upcoming_appointments)): ?>
        <div style="font-family:'Nunito',sans-serif;font-size:1.2rem;font-weight:800;color:var(--ink);margin-bottom:14px;display:flex;align-items:center;gap:8px;">
          <svg class="icon"><use href="#icon-calendar"/></svg> Your Upcoming Appointments
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:24px;">
          <?php foreach ($upcoming_appointments as $apt): ?>
          <div class="e-card" style="padding:16px;display:flex;align-items:center;gap:16px;border-left:4px solid var(--amber);">
            <div style="background:var(--amber-l);color:var(--amber);padding:10px;border-radius:12px;text-align:center;min-width:64px;">
              <div style="font-size:0.75rem;font-weight:800;text-transform:uppercase;"><?= date('M', strtotime($apt['apm_DateTime'])) ?></div>
              <div style="font-size:1.2rem;font-weight:900;line-height:1;"><?= date('d', strtotime($apt['apm_DateTime'])) ?></div>
            </div>
            <div style="flex:1;">
              <div style="font-size:1.05rem;font-weight:800;color:var(--ink);"><?= htmlspecialchars($apt['apm_DoctorName']) ?></div>
              <div style="font-size:0.85rem;font-weight:700;color:var(--muted);margin-top:2px;">
                <svg class="icon icon-sm" style="margin-right:2px;"><use href="#icon-clock"/></svg> <?= date('g:i A', strtotime($apt['apm_DateTime'])) ?>
                <?php if (!empty($apt['apm_Location'])): ?>
                • <svg class="icon icon-sm" style="margin-right:2px;"><use href="#icon-map-pin"/></svg> <?= htmlspecialchars($apt['apt_Location'] ?? $apt['apm_Location']) ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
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
          foreach ($today_logs as $l) { $logMap[$l['medicine_id']] = $l; }
          foreach ($medicines as $m):
            $mId   = $m['mdn_id'] ?? $m['id'] ?? 0;
            $msId  = $m['ms_id'] ?? 0;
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
            $cardClass = $status === 'taken' ? 'done' : ($status === 'missed' ? 'later' : ($isDue ? 'due' : 'later'));
          ?>
          <div class="e-med-card <?= $cardClass ?>"
               <?php if ($status !== 'taken'): ?> onclick="confirmTake(<?= $msId ?>, <?= $log ? ($log['id'] ?? 0) : 0 ?>, '<?= htmlspecialchars($mName) ?>')" <?php endif; ?> style="cursor:<?= $status !== 'taken' ? 'pointer' : 'default' ?>;">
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
          <input type="hidden" name="lat" id="sosLat">
          <input type="hidden" name="lon" id="sosLon">
          <button type="button" class="e-sos-btn" onclick="openSosModal()">
            <svg class="icon icon-lg"><use href="#icon-alert-triangle"/></svg> Emergency SOS
          </button>
        </form>
        <div class="e-sos-note">Sends alert to all family members + captures your GPS location</div>
        <form id="takeDoseForm" method="POST" action="index.php?page=elder&action=take_dose" style="display:none;">
          <input type="hidden" name="log_id" id="takeDoseLogId">
          <input type="hidden" name="ms_id" id="takeDoseMsId">
        </form>
      </div>
    </div>
  </div>
</div>
<div id="medAlarmModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:24px;padding:36px 28px;max-width:360px;width:92%;box-shadow:0 24px 80px rgba(245,158,11,0.3);text-align:center;animation:slideUpFade 0.2s ease;border:3px solid var(--amber);">
    <div style="width:80px;height:80px;border-radius:50%;background:var(--amber);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;animation:medPulse 0.8s ease-in-out infinite alternate;box-shadow:0 0 0 0 rgba(245,158,11,0.6);">
      <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
        <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
      </svg>
    </div>
    <div style="font-size:1.6rem;font-weight:900;color:var(--amber);margin-bottom:8px;letter-spacing:-0.5px;">MEDICINE TIME!</div>
    <div style="font-size:1.1rem;color:var(--ink);font-weight:800;margin-bottom:6px;">Time to take:</div>
    <div id="medAlarmName" style="font-size:1.4rem;color:var(--brand);font-weight:900;margin-bottom:20px;"></div>
    <div style="display:flex;gap:10px;margin-bottom:10px;">
      <button onclick="snoozeMedAlarm()" style="flex:1;padding:14px;border-radius:14px;border:2px solid var(--rule);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--muted);cursor:pointer;">Snooze</button>
      <button onclick="takeMedAlarm()" style="flex:2;padding:14px;border-radius:14px;border:none;background:var(--brand);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:#fff;cursor:pointer;">Take Now</button>
    </div>
    <button onclick="promptMissDose()" style="width:100%;padding:12px;border-radius:14px;border:none;background:rgba(239,68,68,0.1);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--red);cursor:pointer;">I can't take it right now</button>
  </div>
</div>
<div id="missReasonModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:24px;padding:36px 28px;max-width:360px;width:92%;box-shadow:0 24px 80px rgba(0,0,0,0.3);text-align:center;animation:slideUpFade 0.2s ease;">
    <div style="font-size:1.4rem;font-weight:900;color:var(--ink);margin-bottom:12px;">Why are you skipping?</div>
    <div style="font-size:0.95rem;color:var(--muted);font-weight:600;margin-bottom:20px;">Please let your family know why you can't take this medicine.</div>
    <select id="missReasonInput" style="width:100%;padding:14px;border-radius:12px;border:2px solid var(--rule);font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;color:var(--ink);margin-bottom:20px;outline:none;">
      <option value="I ran out of medicine">I ran out of medicine</option>
      <option value="It makes me feel sick">It makes me feel sick</option>
      <option value="I already took it earlier">I already took it earlier</option>
      <option value="I'm away from home">I'm away from home</option>
      <option value="Other">Other</option>
    </select>
    <div style="display:flex;gap:10px;">
      <button onclick="cancelMissPrompt()" style="flex:1;padding:14px;border-radius:14px;border:2px solid var(--rule);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--muted);cursor:pointer;">Back</button>
      <button onclick="submitMissDose()" style="flex:2;padding:14px;border-radius:14px;border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:#fff;cursor:pointer;">Submit Skip</button>
    </div>
  </div>
</div>
<div id="affirmationModal" style="display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.6);backdrop-filter:blur(10px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:28px;padding:40px 28px;max-width:360px;width:92%;box-shadow:0 24px 80px rgba(245,158,11,0.35);text-align:center;animation:slideUpFade 0.3s ease;border:3px solid var(--bee);">
    <div style="font-size:3rem;margin-bottom:12px;animation:floatBobSlow 1.5s ease-in-out infinite alternate;">🌸</div>
    <div style="font-family:'Nunito',sans-serif;font-size:1.35rem;font-weight:900;color:var(--brand);margin-bottom:6px;">A message for you! 💌</div>
    <div id="affirmationBody" style="font-size:1.05rem;font-weight:700;color:var(--ink);margin:16px 0;line-height:1.6;font-style:italic;"></div>
    <div id="affirmationSender" style="font-size:0.85rem;font-weight:700;color:var(--brand);margin-bottom:24px;"></div>
    <button onclick="document.getElementById('affirmationModal').style.display='none'" style="width:100%;padding:14px;border-radius:14px;border:none;background:var(--brand);font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;font-weight:800;color:#fff;cursor:pointer;">Thank you! 🍯</button>
  </div>
</div>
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
    <div id="sosLocationStatus" style="font-size:0.82rem;color:var(--muted);margin-bottom:4px;font-weight:600;display:flex;align-items:center;gap:4px;justify-content:center;"><svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> Getting your location...</div>
    <div id="sosLocationDisplay" style="font-size:0.78rem;color:var(--brand);margin-bottom:20px;font-weight:700;font-family:'DM Mono',monospace;min-height:18px;"></div>
    <button onclick="cancelSos()" style="width:100%;padding:14px;border-radius:14px;border:2px solid var(--rule);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--muted);cursor:pointer;">Stop Alarm</button>
  </div>
</div>
<style>
@keyframes sosPulse { from { box-shadow: 0 0 0 0 rgba(239,68,68,0.7); } to { box-shadow: 0 0 0 20px rgba(239,68,68,0); } }
@keyframes medPulse { from { box-shadow: 0 0 0 0 rgba(245,158,11,0.7); } to { box-shadow: 0 0 0 20px rgba(245,158,11,0); } }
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
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
(function() {
  function updateGreeting() {
    const h = new Date().getHours();
    let greeting;
    if (h >= 5 && h < 12) greeting = 'Good morning';
    else if (h >= 12 && h < 17) greeting = 'Good afternoon';
    else if (h >= 17 && h < 21) greeting = 'Good evening';
    else greeting = 'Good night';
    const el = document.getElementById('greetingText');
    if (el) el.textContent = greeting + ',';
  }
  updateGreeting();
  setInterval(updateGreeting, 60000);
})();
let sosAudio = null;
function sendSosAlert(lat, lon) {
  document.getElementById('sosLat').value = lat ?? '';
  document.getElementById('sosLon').value = lon ?? '';
  const form = document.getElementById('sosForm');
  const data = new FormData(form);
  data.append('ajax', '1');
  fetch(form.action, { method: 'POST', body: data })
    .then(res => res.json())
    .then(res => { if (typeof showToast === 'function') showToast('error', 'Emergency SOS sent! Family alerted!'); })
    .catch(() => {});
}
window.openSosModal = function() {
  const sosModal = document.getElementById('sosModal');
  if (!sosModal) return;
  sosModal.style.display = 'flex';
  const locStat = document.getElementById('sosLocationStatus');
  const locDisplay = document.getElementById('sosLocationDisplay');
  if (locStat) locStat.innerHTML = '<svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> Getting your location...';
  if (locDisplay) locDisplay.textContent = '';
  if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; }
  sosAudio = new Audio('assets/sounds/SOS_sound.mp3');
  sosAudio.loop = true;
  sosAudio.volume = 0.8;
  sosAudio.play().catch(err => { console.warn('Could not play SOS audio:', err); });
  if (navigator.vibrate) { navigator.vibrate([500, 200, 500, 200, 500, 200, 500]); }
  let alertSent = false;
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      function(pos) {
        if (alertSent) return; alertSent = true;
        const lat = pos.coords.latitude.toFixed(6);
        const lon = pos.coords.longitude.toFixed(6);
        if (locStat) { locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--green)"><use href="#icon-check-circle"/></svg> Location captured — family notified!'; }
        if (locDisplay) locDisplay.textContent = lat + ', ' + lon;
        sendSosAlert(lat, lon);
      },
      function(err) {
        if (alertSent) return; alertSent = true;
        if (locStat) { locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg> Location unavailable — alert sent anyway!'; }
        if (locDisplay) locDisplay.textContent = 'Enable location for better accuracy';
        sendSosAlert(null, null);
      },
      { timeout: 2500, enableHighAccuracy: true }
    );
    setTimeout(function() {
      if (!alertSent) {
        alertSent = true;
        if (locStat) locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg> Location timeout — alert sent anyway!';
        if (locDisplay) locDisplay.textContent = 'Enable location for better accuracy';
        sendSosAlert(null, null);
      }
    }, 2500);
  } else {
    if (locStat) { locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg> GPS not supported — alert sent!'; }
    sendSosAlert(null, null);
  }
};
window.cancelSos = function() {
  const sosModal = document.getElementById('sosModal');
  if (sosModal) sosModal.style.display = 'none';
  try { if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; sosAudio = null; } } catch (e) { console.warn('Error stopping SOS audio:', e); }
  if (navigator.vibrate) navigator.vibrate(0);
  fetch('index.php?page=elder&action=cancel_sos', { method: 'POST' }).catch(err => console.warn('Error cancelling SOS:', err));
};
const medSchedule = [
<?php
foreach ($medicines as $m) {
    $msId   = $m['ms_id'] ?? 0;
    $mId    = $m['mdn_id'] ?? $m['id'] ?? 0;
    $mName2 = $m['mdn_Name'] ?? $m['name'] ?? '';
    $mTime  = $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '';
    $log    = $logMap[$mId] ?? null;
    $logStatus = $log ? ($log['dl_Status'] ?? $log['status'] ?? 'pending') : 'pending';
    $logId     = $log ? ($log['dl_id'] ?? $log['id'] ?? 0) : 0;
    if ($mTime) {
        $snoozeUntil = $log['dl_SnoozeUntil'] ?? $log['snooze_until'] ?? '';
        echo "{id: {$msId}, msId: {$msId}, logId: {$logId}, status: '{$logStatus}', snoozeUntil: '{$snoozeUntil}', name: '".addslashes($mName2)."', time: '{$mTime}'},\n";
    }
}
?>
];
let medAlarmAudio = null;
let currentMedAlarmLogId = null;
let currentMedAlarmMsId = null;
let triggeredAlarms = new Set();
function checkMedAlarms() {
    const now = new Date();
    const nowMinutes = now.getHours() * 60 + now.getMinutes();
    medSchedule.forEach(med => {
        if (triggeredAlarms.has(med.id)) return;
        let shouldTrigger = false;
        if (med.status === 'snoozed' && med.snoozeUntil) {
            const snoozeTime = new Date(med.snoozeUntil);
            if (now >= snoozeTime) { shouldTrigger = true; }
        } else if (med.status === 'pending') {
            const timeStr = med.time.trim();
            let schedMinutes = 0;
            if (timeStr) {
                const parts = timeStr.split(':');
                if (parts.length >= 2) { schedMinutes = parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10); }
            }
            const diff = nowMinutes - schedMinutes;
            if (diff >= 0 && diff <= 60) { shouldTrigger = true; }
        }
        if (shouldTrigger) { triggerMedAlarm(med); }
    });
}
function triggerMedAlarm(med) {
    triggeredAlarms.add(med.id);
    currentMedAlarmLogId = med.logId;
    currentMedAlarmMsId = med.msId;
    const modal = document.getElementById('medAlarmModal');
    const nameElement = document.getElementById('medAlarmName');
    if (nameElement) nameElement.textContent = med.name || 'Medicine';
    if (modal) { modal.style.display = 'flex'; setTimeout(() => { if (modal.style.display !== 'flex') { modal.style.display = 'flex'; } }, 100); }
    if (medAlarmAudio) { medAlarmAudio.pause(); medAlarmAudio.currentTime = 0; }
    medAlarmAudio = new Audio('assets/sounds/SOS_sound.mp3');
    medAlarmAudio.volume = 0.6;
    medAlarmAudio.loop = true;
    medAlarmAudio.play().catch(err => { console.warn('Could not play medication alarm audio:', err); });
    if (navigator.vibrate) { navigator.vibrate([200, 100, 200, 100, 200]); }
}
function stopMedAudio() {
    try { if (medAlarmAudio) { medAlarmAudio.pause(); medAlarmAudio.currentTime = 0; medAlarmAudio = null; } } catch (e) { console.warn('Error stopping medication audio:', e); }
    if (navigator.vibrate) { navigator.vibrate(0); }
}
window.confirmTake = function(msId, logId, name) {
    currentMedAlarmMsId = msId;
    currentMedAlarmLogId = logId;
    const medModal = document.getElementById('medAlarmModal');
    const nameElement = document.getElementById('medAlarmName');
    if (nameElement) nameElement.textContent = name || 'Medicine';
    if (medModal) { medModal.style.display = 'flex'; }
    if (!medAlarmAudio) { medAlarmAudio = new Audio('assets/sounds/SOS_sound.mp3'); medAlarmAudio.volume = 0.6; medAlarmAudio.loop = true; }
    medAlarmAudio.play().catch(err => { console.warn('Could not play medication alarm:', err); });
    if (navigator.vibrate) navigator.vibrate([100, 50, 100]);
};
window.takeMedAlarm = function() {
    stopMedAudio();
    const modal = document.getElementById('medAlarmModal');
    if (modal) modal.style.display = 'none';
    if (currentMedAlarmLogId !== null || currentMedAlarmMsId !== null) {
        const formData = new FormData();
        formData.append('log_id', currentMedAlarmLogId || 0);
        formData.append('ms_id', currentMedAlarmMsId || 0);
        formData.append('ajax', '1');
        fetch('index.php?page=elder&action=take_dose', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                medSchedule.forEach(med => { if (med.msId === currentMedAlarmMsId) med.status = 'taken'; });
                if (typeof showToast === 'function') showToast('success', '✅ Medicine taken! +10 Honey Drops');
                if (data.first_dose && data.affirmation) {
                    const affModal = document.getElementById('affirmationModal');
                    const bodyEl = document.getElementById('affirmationBody');
                    const senderEl = document.getElementById('affirmationSender');
                    if (bodyEl) bodyEl.textContent = '"' + data.affirmation.body + '"';
                    if (senderEl) senderEl.textContent = '— ' + data.affirmation.sender;
                    if (affModal) affModal.style.display = 'flex';
                    document.querySelector('#affirmationModal button').addEventListener('click', () => window.location.reload(), { once: true });
                } else { setTimeout(() => window.location.reload(), 1500); }
            }
        })
        .catch(err => { console.error('Error taking dose:', err); if (modal) modal.style.display = 'none'; });
    }
};
window.snoozeMedAlarm = function() {
    stopMedAudio();
    const modal = document.getElementById('medAlarmModal');
    if (modal) modal.style.display = 'none';
    if (currentMedAlarmLogId !== null || currentMedAlarmMsId !== null) {
        const formData = new FormData();
        formData.append('log_id', currentMedAlarmLogId || 0);
        formData.append('ms_id', currentMedAlarmMsId || 0);
        formData.append('ajax', '1');
        fetch('index.php?page=elder&action=snooze_dose', { method: 'POST', body: formData })
        .then(res => {
            if (res.ok) {
                medSchedule.forEach(med => { if (med.msId === currentMedAlarmMsId) { med.status = 'snoozed'; med.snoozeUntil = new Date(Date.now() + 5 * 60000).toISOString(); } });
                if (typeof showToast === 'function') showToast('info', 'Alarm snoozed for 5 minutes.');
                triggeredAlarms.delete(currentMedAlarmMsId);
            }
        })
        .catch(err => { console.error('Error snoozing dose:', err); if (modal) modal.style.display = 'none'; });
    }
};
window.promptMissDose = function() {
    stopMedAudio();
    const medModal = document.getElementById('medAlarmModal');
    const missModal = document.getElementById('missReasonModal');
    if (medModal) medModal.style.display = 'none';
    if (missModal) missModal.style.display = 'flex';
};
window.submitMissDose = function() {
    const missModal = document.getElementById('missReasonModal');
    if (currentMedAlarmLogId !== null || currentMedAlarmMsId !== null) {
        const reasonSelect = document.getElementById('missReasonInput');
        const reason = reasonSelect ? reasonSelect.value : '';
        const formData = new FormData();
        formData.append('log_id', currentMedAlarmLogId || 0);
        formData.append('ms_id', currentMedAlarmMsId || 0);
        formData.append('reason', reason);
        formData.append('ajax', '1');
        fetch('index.php?page=elder&action=miss_dose', { method: 'POST', body: formData })
        .then(res => {
            if (res.ok) {
                medSchedule.forEach(med => { if (med.msId === currentMedAlarmMsId) { med.status = 'missed'; } });
                if (missModal) missModal.style.display = 'none';
                if (typeof showToast === 'function') showToast('error', 'Dose marked as missed.');
                setTimeout(() => window.location.reload(), 1500);
            }
        })
        .catch(err => { console.error('Error marking dose as missed:', err); if (missModal) missModal.style.display = 'none'; });
    }
};
window.cancelMissPrompt = function() {
    const medModal = document.getElementById('medAlarmModal');
    const missModal = document.getElementById('missReasonModal');
    if (missModal) missModal.style.display = 'none';
    if (medModal) medModal.style.display = 'flex';
    if (medAlarmAudio) { medAlarmAudio.play().catch(err => { console.warn('Could not resume medication alarm:', err); }); }
};
try { if (medSchedule && medSchedule.length > 0) { checkMedAlarms(); window._medAlarmInterval = setInterval(checkMedAlarms, 5000); } } catch (e) { console.warn('Error initializing medication alarms:', e); }
</script></body></html>
