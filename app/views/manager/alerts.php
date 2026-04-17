<?php $pageTitle = 'Alerts'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'alerts';
$managerName = htmlspecialchars($manager['cm_FullName'] ?? $_SESSION['user_name'] ?? 'Manager');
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
          <?php if ($unackedCount > 0): ?>
          <form method="POST" action="index.php?page=manager&tab=alerts" style="display:inline;">
            <input type="hidden" name="_action" value="ack_all">
            <button type="submit" class="btn btn-ghost btn-sm">Mark all read</button>
          </form>
          <?php endif; ?>
        </div>
        <?php if ($totalCount === 0): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--green);margin-bottom:12px;"><use href="#icon-check-circle"/></svg>
            <div class="h3">All clear!</div>
            <div class="small text-muted mt-6">No alerts for <?= $elderName ?> at this time.</div>
          </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <?php foreach ($sosAlerts as $sos): ?>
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
              <?php if ($sos['sos_EmergencyServicesCalled']): ?>
                <div class="tiny mt-6"><span class="badge badge-red">Emergency services called</span></div>
              <?php endif; ?>
            </div>
            <span class="badge badge-neutral">Logged</span>
          </div>
          <?php endforeach; ?>
          <?php foreach ($missedAlerts as $a): ?>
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
                · Alert sent: <?= date('g:i A', strtotime($a['mds_AlertSentAt'])) ?>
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
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<script src="assets/javascript/app.js"></script>
<script>
function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav'), overlay = document.getElementById('mgrSideOverlay');
  if (window.innerWidth <= 900) { const o = !nav.classList.contains('open'); nav.classList.toggle('open', o); if(overlay) overlay.classList.toggle('active', o); }
  else nav.classList.toggle('collapsed');
}
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type, flash.dataset.msg);
</script>
</body></html>
