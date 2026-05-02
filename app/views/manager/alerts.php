<?php $pageTitle = 'Alerts'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'alerts';
$managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');
$elderFull   = $elder ? trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')) : 'No Elder Linked';
$elderName   = htmlspecialchars($elderFull);
$missedAlerts = $missed_alerts ?? [];
$sosAlerts    = $sos_alerts    ?? [];
$totalCount   = count($missedAlerts) + count($sosAlerts);
$unackedCount = count(array_filter($missedAlerts, fn($a) => !($a['mds_Acknowledged'] ?? false)));
?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar">
          <div class="h2">Alerts</div>
          <div class="small text-muted mt-6">Emergency SOS, Missed Doses &amp; Low Stock Notifications</div>
        </div>
        <?php if (!$elder): ?>
          <div class="alert alert-warn mb-14">
            <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-alert-triangle"/></svg>
            <div>No elder linked to your account. Link an elder first to view alerts.</div>
          </div>
        <?php else: ?>
        <div class="flex-between mb-14">
          <div style="display:flex;align-items:center;gap:10px;">
            <div class="small text-muted"><?= $totalCount ?> alerts</div>
            <?php if ($unackedCount > 0): ?>
              <span class="badge badge-red"><?= $unackedCount ?> unacknowledged</span>
            <?php endif; ?>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <?php if ($unackedCount > 0): ?>
            <form method="POST" action="index.php?page=manager&tab=alerts" style="display:inline;">
              <input type="hidden" name="_action" value="ack_all">
              <button type="submit" class="btn btn-ghost btn-sm">Mark all read</button>
            </form>
            <?php endif; ?>
            <?php if ($totalCount > 0): ?>
            <form method="POST" action="index.php?page=manager&tab=alerts" style="display:inline;"
              onsubmit="event.preventDefault(); showConfirmModal('Clear All Alerts', 'This will permanently delete all alerts. This cannot be undone.', () => this.submit());">
              <input type="hidden" name="_action" value="delete_all">
              <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red);border-color:var(--red-l);">
                <svg class="icon icon-sm"><use href="#icon-trash"/></svg> Clear All
              </button>
            </form>
            <?php endif; ?>
          </div>
        </div>
        <?php if ($totalCount === 0): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--green);margin-bottom:12px;"><use href="#icon-check-circle"/></svg>
            <div class="h3">All clear!</div>
            <div class="small text-muted mt-6">No alerts for <?= $elderName ?> at this time.</div>
          </div>
        <?php else: ?>
        <?php
          $allAlerts = [];
          foreach ($sosAlerts as $s) { $allAlerts[] = ['type' => 'sos', 'timestamp' => $s['sos_TriggeredAt'], 'data' => $s]; }
          foreach ($missedAlerts as $a) { $allAlerts[] = ['type' => 'missed', 'timestamp' => $a['mds_AlertSentAt'], 'data' => $a]; }
          usort($allAlerts, fn($x, $y) => strtotime($y['timestamp']) - strtotime($x['timestamp']));
        ?>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <?php foreach ($allAlerts as $item): ?>
          <?php if ($item['type'] === 'sos'): $sos = $item['data']; ?>
          <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--red-l);border:1.5px solid #FCA5A5;border-radius:var(--r-lg);">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <svg class="icon icon-sm" style="color:#fff"><use href="#icon-alert-triangle"/></svg>
            </div>
            <div style="flex:1;">
              <div class="small fw-800" style="color:var(--red);">🚨 SOS Emergency Alert</div>
              <div class="small text-muted mt-6">
                Triggered: <?= date('M j, Y g:i A', strtotime($sos['sos_TriggeredAt'])) ?>
                <?php if ($sos['sos_GpsLatitude'] && $sos['sos_GpsLongitude']): ?>
                  · <a href="https://maps.google.com/?q=<?= $sos['sos_GpsLatitude'] ?>,<?= $sos['sos_GpsLongitude'] ?>" target="_blank" style="color:var(--blue);">View GPS Location</a>
                <?php endif; ?>
              </div>
              <?php if (!empty($sos['sos_EmergencyServicesCalled'])): ?>
                <div class="tiny mt-6"><span class="badge badge-red">Emergency services called</span></div>
              <?php endif; ?>
            </div>
            <span class="badge badge-neutral">Logged</span>
          </div>
          <?php elseif ($item['type'] === 'missed'): $a = $item['data']; ?>
          <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:<?= $a['mds_Acknowledged'] ? 'var(--canvas)' : 'var(--red-l)' ?>;border:1.5px solid <?= $a['mds_Acknowledged'] ? 'var(--rule)' : '#FCA5A5' ?>;border-radius:var(--r-lg);opacity:<?= $a['mds_Acknowledged'] ? '0.7' : '1' ?>;">
            <div style="width:40px;height:40px;border-radius:50%;background:<?= $a['mds_Acknowledged'] ? 'var(--muted-2)' : 'var(--red)' ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
              <svg class="icon icon-sm" style="color:#fff"><use href="#icon-x-circle"/></svg>
            </div>
            <div style="flex:1;">
              <div class="small fw-800" style="color:<?= $a['mds_Acknowledged'] ? 'var(--muted)' : 'var(--red)' ?>;">
                Missed Dose — <?= htmlspecialchars($a['mdn_Name'] ?? 'Medicine') ?>
              </div>
              <div class="small text-muted mt-6">
                Scheduled: <?= date('M j, Y', strtotime($a['dl_ScheduledDate'])) ?>
                at <?= isset($a['ms_ScheduledTime']) ? date('g:i A', strtotime($a['ms_ScheduledTime'])) : '—' ?>
                · Alert: <?= date('g:i A', strtotime($a['mds_AlertSentAt'])) ?>
              </div>
              <div class="tiny mt-6">
                <?php if ($a['mds_Acknowledged']): ?>
                  <span class="badge badge-neutral">Acknowledged</span>
                <?php else: ?>
                  <span class="badge badge-red">Unacknowledged</span>
                <?php endif; ?>
              </div>
            </div>
            <?php if (!$a['mds_Acknowledged']): ?>
            <form method="POST" action="index.php?page=manager&tab=alerts">
              <input type="hidden" name="_action" value="ack">
              <input type="hidden" name="id" value="<?= $a['mds_id'] ?>">
              <button type="submit" class="btn btn-sm" style="background:var(--red);color:#fff;">ACK</button>
            </form>
            <?php else: ?>
              <span class="badge badge-neutral">Done</span>
            <?php endif; ?>
          </div>
          <?php endif; ?>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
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
function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav'), overlay = document.getElementById('mgrSideOverlay');
  if (window.innerWidth <= 900) { const o = !nav.classList.contains('open'); nav.classList.toggle('open', o); if(overlay) overlay.classList.toggle('active', o); }
  else nav.classList.toggle('collapsed');
}
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type, flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
</script></body></html>
