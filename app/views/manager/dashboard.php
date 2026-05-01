<?php $pageTitle = 'Manager Dashboard'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = $tab ?? 'dashboard';
$elderFull   = $elder ? trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')) : 'No Elder Linked';
$elderName   = htmlspecialchars($elderFull);
$managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');
?>
<div id="managerApp" style="display:block;">
  <div class="mgr-topnav">
    <button onclick="toggleMgrSidenav()" style="display:flex;align-items:center;justify-content:center;width:40px;height:40px;border-radius:12px;border:1.5px solid var(--rule);background:var(--surface);color:var(--muted);cursor:pointer;flex-shrink:0;margin-left:16px;">
      <svg class="icon icon-sm"><use href="#icon-menu"/></svg>
    </button>
    <div class="nav-logo" style="margin-left:12px;"><img src="assets/images/logo/final_logo.jpg" width="42" height="42" alt="WarmBee Logo" style="border-radius:50%;object-fit:cover;width:42px;height:42px;"></div>
    <span class="warmbee-brand-name" style="margin-left:10px;">Warm<span class="bee">Bee</span></span>
    <div style="width:1.5px;height:28px;background:var(--rule);margin:0 8px;"></div>
    <span class="badge badge-brand" style="font-size:0.7rem;">Manager</span>
    <div style="margin-left:auto;display:flex;align-items:center;gap:14px;padding-right:8px;">
      <span style="font-size:0.9rem;font-weight:700;color:var(--ink);"><?= $managerName ?></span>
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
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <nav class="mgr-sidenav" id="mgrSidenav">
      <div class="mgr-nav-items">
        <?php
        $navItems = [
          'dashboard'    => ['icon' => 'icon-home',          'label' => 'Dashboard'],
          'medicines'    => ['icon' => 'icon-pill',          'label' => 'Medicines'],
          'schedules'    => ['icon' => 'icon-clock',         'label' => 'Schedules'],
          'doselog'      => ['icon' => 'icon-file-text',     'label' => 'Dose Log'],
          'alerts'       => ['icon' => 'icon-alert-triangle','label' => 'Alerts'],
          'appointments' => ['icon' => 'icon-calendar',      'label' => 'Appointments'],
          'messages'     => ['icon' => 'icon-mail',          'label' => 'Messages'],
          'profile'      => ['icon' => 'icon-user',          'label' => 'Profile'],
        ];
        foreach ($navItems as $key => $item):
        ?>
        <a href="index.php?page=manager&tab=<?= $key ?>" class="m-nav-item <?= $activeTab === $key ? 'active' : '' ?>" style="text-decoration:none;">
          <div class="m-nav-icon"><svg class="icon icon-sm"><use href="#<?= $item['icon'] ?>"/></svg></div>
          <div class="m-nav-label"><?= $item['label'] ?></div>
        </a>
        <?php endforeach; ?>
      </div>
    </nav>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?>
        <div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div>
      <?php endif; ?>
      <?php
      $elderBlood  = !empty($elder['user_BloodType']) ? htmlspecialchars($elder['user_BloodType']) : (!empty($elder['blood_type']) ? htmlspecialchars($elder['blood_type']) : '—');
      $lowStock    = $low_stock    ?? [];
      $nextAppt    = $next_appt   ?? null;
      $todayLogs   = $today_logs  ?? [];
      $recentLogs  = $recent      ?? [];
      ?>
      <div class="page active">
        <div class="page-title-bar">
          <div class="h2">Dashboard</div>
          <div class="small text-muted mt-6">Overview for <?= $elderName ?></div>
        </div>
        <?php if ($elder): ?>
        <div class="elder-banner" onclick="openElderModal()" style="cursor:pointer;" title="View elder details">
          <div class="elder-av">
            <?php 
              $isIndependent = isset($_SESSION['independent']) && $_SESSION['independent'];
              $photo = $elder['photo_url'] ?? $elder['user_PhotoURL'] ?? '';
              if (!empty($photo)): 
            ?>
              <img src="<?= htmlspecialchars($photo) ?>" class="img-zoom" style="width:50px;height:50px;border-radius:50%;object-fit:cover;border:2px solid rgba(255,255,255,0.4);">
            <?php else: ?>
              <svg class="icon icon-lg"><use href="#icon-user-circle"/></svg>
            <?php endif; ?>
          </div>
          <div style="position:relative;z-index:1;">
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:4px;">
              <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;opacity:0.7;"><?= $isIndependent ? 'Managing Yourself' : "You're caring for" ?></div>
              <?php if ($isIndependent): ?><span class="independent-badge">Self-Managed</span><?php endif; ?>
            </div>
            <div style="font-size:1.3rem;font-weight:900;letter-spacing:-0.3px;"><?= $elderName ?></div>
            <div style="font-size:0.75rem;opacity:0.75;margin-top:3px;">Blood: <?= $elderBlood ?></div>
          </div>
          <div style="margin-left:auto;display:flex;align-items:center;gap:10px;position:relative;z-index:1;flex-wrap:wrap;">
            <div style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-lg);padding:10px 16px;text-align:center;min-width:80px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= $adherence ?>%</div>
              <div style="font-size:0.62rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:3px;text-transform:uppercase;">Consistency</div>
            </div>
            <div style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-lg);padding:10px 16px;text-align:center;min-width:80px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= count($lowStock) ?></div>
              <div style="font-size:0.62rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:3px;text-transform:uppercase;">Low Stock</div>
            </div>
            <div style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-lg);padding:10px 16px;text-align:center;min-width:80px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= $nextAppt ? date('M j', strtotime($nextAppt['apm_DateTime'])) : '—' ?></div>
              <div style="font-size:0.62rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:3px;text-transform:uppercase;">Next Appt</div>
            </div>
          </div>
        </div>
        <?php endif; ?>
        <?php if (!empty($lowStock)): foreach ($lowStock as $ls): ?>
        <div class="alert alert-warn mb-14">
          <svg class="icon icon-sm" style="flex-shrink:0;margin-top:2px;"><use href="#icon-alert-triangle"/></svg>
          <div><strong>Low Stock Alert:</strong> <?= htmlspecialchars($ls['mdn_Name']) ?> <?= htmlspecialchars($ls['mdn_Dosage']) ?> has only <?= (int)$ls['mdn_StockCount'] ?> tablets remaining.</div>
        </div>
        <?php endforeach; endif; ?>
        <div class="g2">
          <div class="card">
            <div class="card-header">
              <span class="card-header-title">Recent Activity</span>
              <a href="index.php?page=manager&tab=doselog" class="btn btn-ghost btn-sm">View all</a>
            </div>
            <div style="padding:0 20px;">
              <?php if (empty($recentLogs)): ?>
                <div class="small text-muted" style="padding:16px 0;">No recent activity.</div>
              <?php else: foreach ($recentLogs as $log): ?>
                <?php $dot = ($log['dl_Status'] ?? '') === 'taken' ? 'var(--brand)' : (($log['dl_Status'] ?? '') === 'missed' ? 'var(--red)' : 'var(--muted-2)'); ?>
                <div class="log-row">
                  <div class="log-dot" style="background:<?= $dot ?>"></div>
                  <div style="flex:1;">
                    <div class="small fw-700"><?= htmlspecialchars($log['mdn_Name'] ?? 'Medicine') ?> — <?= ucfirst($log['dl_Status'] ?? 'pending') ?></div>
                    <div class="tiny text-muted"><?= date('M j · g:i A', strtotime($log['dl_ScheduledDate'] ?? 'now')) ?></div>
                  </div>
                  <span class="log-time"><?= date('M j', strtotime($log['dl_ScheduledDate'] ?? 'now')) ?></span>
                </div>
              <?php endforeach; endif; ?>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <span class="card-header-title">Today's Dose Summary</span>
              <span class="badge badge-brand"><?= date('M j, Y') ?></span>
            </div>
            <div style="padding:14px 20px;">
              <?php
              $taken   = array_filter($todayLogs, fn($l) => ($l['dl_Status'] ?? '') === 'taken');
              $missed  = array_filter($todayLogs, fn($l) => ($l['dl_Status'] ?? '') === 'missed');
              $pending = array_filter($todayLogs, fn($l) => ($l['dl_Status'] ?? '') === 'pending');
              ?>
              <div style="display:flex;gap:12px;flex-wrap:wrap;">
                <div style="flex:1;min-width:80px;background:var(--brand-lll);border:1.5px solid var(--brand-l);border-radius:var(--r-lg);padding:16px;text-align:center;">
                  <div style="font-size:2rem;font-weight:900;color:var(--brand);"><?= count($taken) ?></div>
                  <div class="tiny fw-700 text-muted">Taken</div>
                </div>
                <div style="flex:1;min-width:80px;background:var(--red-l);border:1.5px solid #FCA5A5;border-radius:var(--r-lg);padding:16px;text-align:center;">
                  <div style="font-size:2rem;font-weight:900;color:var(--red);"><?= count($missed) ?></div>
                  <div class="tiny fw-700 text-muted">Missed</div>
                </div>
                <div style="flex:1;min-width:80px;background:var(--canvas-2);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:16px;text-align:center;">
                  <div style="font-size:2rem;font-weight:900;color:var(--muted);"><?= count($pending) ?></div>
                  <div class="tiny fw-700 text-muted">Pending</div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php if (!empty($todayLogs)): ?>
        <div class="card mt-18">
          <div class="card-header">
            <span class="card-header-title">Today's Dose Log</span>
            <span class="badge badge-brand"><?= date('M j, Y') ?></span>
          </div>
          <div class="table-wrap" style="border-radius:0;border:none;">
            <table>
              <thead><tr><th>Medicine</th><th>Scheduled</th><th>Status</th><th>Taken At</th></tr></thead>
              <tbody>
                <?php foreach ($todayLogs as $log): ?>
                <tr>
                  <td class="td-name"><?= htmlspecialchars($log['mdn_Name'] ?? '—') ?> <span class="tiny text-muted"><?= htmlspecialchars($log['mdn_Dosage'] ?? '') ?></span></td>
                  <td class="text-muted"><?= $log['ms_ScheduledTime'] ?? '—' ?></td>
                  <td>
                    <?php if (($log['dl_Status'] ?? '') === 'taken'): ?>
                      <span class="badge badge-brand">Taken</span>
                    <?php elseif (($log['dl_Status'] ?? '') === 'missed'): ?>
                      <span class="badge badge-red">Missed</span>
                    <?php else: ?>
                      <span class="badge badge-neutral">Pending</span>
                    <?php endif; ?>
                  </td>
                  <td class="mono" style="font-size:0.75rem;color:var(--muted);">
                    <?= $log['dl_ActionTimestamp'] ? date('g:i A', strtotime($log['dl_ActionTimestamp'])) : '—' ?>
                  </td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>

<!-- Elder Info Modal -->
<div id="elderInfoModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(26,18,8,0.45);backdrop-filter:blur(6px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:32px 28px;max-width:420px;width:92%;box-shadow:0 20px 60px rgba(26,18,8,0.2);animation:slideUpFade 0.2s ease;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;">
      <div style="font-size:1.1rem;font-weight:900;color:var(--ink);">Elder Profile</div>
      <button onclick="closeElderModal()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
      <div id="eim-avatar"></div>
      <div>
        <div id="eim-name" style="font-size:1.25rem;font-weight:900;color:var(--ink);"></div>
        <div id="eim-id" style="font-size:0.8rem;color:var(--muted);font-weight:600;margin-top:3px;"></div>
      </div>
    </div>
    <div style="display:flex;flex-direction:column;gap:0;border:1.5px solid var(--rule);border-radius:var(--r-lg);overflow:hidden;">
      <div style="display:flex;align-items:center;gap:12px;padding:13px 16px;border-bottom:1.5px solid var(--rule);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="2" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07A19.5 19.5 0 0 1 4.69 12 19.79 19.79 0 0 1 1.61 3.18 2 2 0 0 1 3.6 1h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L7.91 8.6a16 16 0 0 0 6 6l.96-.96a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
        <span style="font-size:0.8rem;font-weight:700;color:var(--muted);min-width:80px;">Phone</span>
        <span id="eim-phone" style="font-size:0.9rem;font-weight:700;color:var(--ink);"></span>
      </div>
      <div style="display:flex;align-items:center;gap:12px;padding:13px 16px;border-bottom:1.5px solid var(--rule);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="2" stroke-linecap="round"><path d="M12 22s-8-4.5-8-11.8A8 8 0 0 1 12 2a8 8 0 0 1 8 8.2c0 7.3-8 11.8-8 11.8z"/><circle cx="12" cy="10" r="3"/></svg>
        <span style="font-size:0.8rem;font-weight:700;color:var(--muted);min-width:80px;">Blood Type</span>
        <span id="eim-blood" style="font-size:0.9rem;font-weight:700;color:var(--ink);"></span>
      </div>
      <div style="display:flex;align-items:center;gap:12px;padding:13px 16px;border-bottom:1.5px solid var(--rule);">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="2" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span style="font-size:0.8rem;font-weight:700;color:var(--muted);min-width:80px;">Allergies</span>
        <span id="eim-allergy" style="font-size:0.9rem;font-weight:700;color:var(--ink);"></span>
      </div>
      <div style="display:flex;align-items:center;gap:12px;padding:13px 16px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="var(--muted)" stroke-width="2" stroke-linecap="round"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
        <span style="font-size:0.8rem;font-weight:700;color:var(--muted);min-width:80px;">Pairing Code</span>
        <span id="eim-pair" style="font-size:0.9rem;font-weight:800;color:var(--ink);font-family:'DM Mono',monospace;letter-spacing:1px;"></span>
      </div>
    </div>
    <button onclick="closeElderModal()" class="btn btn-brand" style="width:100%;margin-top:20px;">Close</button>
  </div>
</div>

<div id="logoutModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(26,18,8,0.45);backdrop-filter:blur(6px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:32px 28px;max-width:360px;width:90%;box-shadow:0 20px 60px rgba(26,18,8,0.2);text-align:center;animation:slideUpFade 0.2s ease;">
    <div style="width:56px;height:56px;border-radius:50%;background:var(--red-l);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
      <svg class="icon" style="color:var(--red);width:28px;height:28px;"><use href="#icon-logout"/></svg>
    </div>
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
<?php
$elderPhone    = htmlspecialchars($elder['phone']        ?? $elder['user_PhoneNumber'] ?? '—');
$elderBloodJs  = htmlspecialchars($elder['blood_type']   ?? $elder['user_BloodType']   ?? '—');
$elderAllergy  = htmlspecialchars($elder['allergies']    ?? $elder['user_Allergies']   ?? '—');
$elderPair     = htmlspecialchars($elder['pairing_code'] ?? $elder['user_PairingCode'] ?? '—');
$elderPhoto    = htmlspecialchars($elder['photo_url']    ?? $elder['user_PhotoURL']    ?? '');
$elderIdNum    = (int)($elder['user_id'] ?? $elder['id'] ?? 0);
?>
const elderInfo = {
  name:    <?= json_encode($elderFull) ?>,
  id:      <?= json_encode('USR-' . str_pad($elderIdNum, 3, '0', STR_PAD_LEFT)) ?>,
  phone:   <?= json_encode($elderPhone) ?>,
  blood:   <?= json_encode($elderBloodJs) ?>,
  allergy: <?= json_encode($elderAllergy) ?>,
  pair:    <?= json_encode($elderPair) ?>,
  photo:   <?= json_encode($elderPhoto) ?>,
};
function openElderModal() {
  const m = document.getElementById('elderInfoModal');
  document.getElementById('eim-name').textContent  = elderInfo.name;
  document.getElementById('eim-id').textContent    = elderInfo.id;
  document.getElementById('eim-phone').textContent = elderInfo.phone || '—';
  document.getElementById('eim-blood').textContent = elderInfo.blood || '—';
  document.getElementById('eim-allergy').textContent = elderInfo.allergy || '—';
  document.getElementById('eim-pair').textContent  = elderInfo.pair || '—';
  const av = document.getElementById('eim-avatar');
  if (elderInfo.photo) {
    av.innerHTML = `<img src="${elderInfo.photo}" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);">`;
  } else {
    av.innerHTML = `<div style="width:72px;height:72px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;"><svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="var(--bee-d)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>`;
  }
  m.style.display = 'flex';
}
function closeElderModal() {
  document.getElementById('elderInfoModal').style.display = 'none';
}
document.getElementById('elderInfoModal').addEventListener('click', function(e) {
  if (e.target === this) closeElderModal();
});
function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav');
  const overlay = document.getElementById('mgrSideOverlay');
  if (!nav) return;
  if (window.innerWidth <= 900) {
    const open = !nav.classList.contains('open');
    nav.classList.toggle('open', open);
    if (overlay) overlay.classList.toggle('active', open);
  } else {
    nav.classList.toggle('collapsed');
  }
}
function closeMgrSidenav() {
  const nav = document.getElementById('mgrSidenav');
  const overlay = document.getElementById('mgrSideOverlay');
  if (nav) nav.classList.remove('open');
  if (overlay) overlay.classList.remove('active');
}
const flash = document.getElementById('serverFlash');
if (flash) showToast(flash.dataset.type, flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display = 'flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display = 'none'; }
document.getElementById('logoutModal').addEventListener('click', function(e) { if (e.target === this) closeLogoutModal(); });
</script>
</body>
</html>
