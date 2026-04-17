<?php $pageTitle = 'Notifications'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'notifications'; ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">
        <div style="font-family:'Nunito',sans-serif;font-size:1.5rem;font-weight:900;color:var(--ink);margin-bottom:6px;display:flex;align-items:center;gap:8px;">
          <svg class="icon icon-lg"><use href="#icon-bell"/></svg> Notifications
          <?php if ($unread > 0): ?><span class="badge badge-red"><?= $unread ?> new</span><?php endif; ?>
        </div>
        <div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);margin-bottom:20px;font-weight:600;">Alerts and family messages</div>
        <?php if ($unread > 0): ?>
        <form method="POST" action="index.php?page=elder&tab=notifications" style="margin-bottom:14px;">
          <input type="hidden" name="alert_id" value="0">
          <button type="submit" class="btn btn-ghost btn-sm">Mark all as read</button>
        </form>
        <?php endif; ?>
        <?php 
          $alerts = [];
          if (!empty($sos_alerts)) {
              foreach($sos_alerts as $s) {
                  $alerts[] = [
                      'id' => 0,
                      'type' => 'sos',
                      'is_read' => 1,
                      'title' => 'SOS Alert Logged',
                      'body' => 'Your emergency alert was sent to family.',
                      'created_at' => $s['sos_TriggeredAt'] ?? date('Y-m-d H:i')
                  ];
              }
          }
          if (!empty($missed_alerts)) {
              foreach($missed_alerts as $m) {
                  $alerts[] = [
                      'id' => $m['mds_id'] ?? 0,
                      'type' => 'missed',
                      'is_read' => $m['mds_Acknowledged'] ?? 1,
                      'title' => 'Missed Dose',
                      'body' => 'You missed taking ' . ($m['mdn_Name'] ?? 'a medicine') . '.',
                      'created_at' => $m['mds_AlertSentAt'] ?? date('Y-m-d H:i')
                  ];
              }
          }
          usort($alerts, fn($a, $b) => strtotime($b['created_at']) <=> strtotime($a['created_at']));
        ?>
        <?php if (empty($alerts)): ?>
          <div class="e-card e-card-p" style="text-align:center;padding:40px;">
            <svg class="icon icon-xl" style="color:var(--green);margin-bottom:12px;"><use href="#icon-check-circle"/></svg>
            <div style="font-family:'Nunito';font-size:1rem;font-weight:700;">All clear! No notifications.</div>
          </div>
        <?php else: ?>
        <?php
        $typeMap = [
          'sos'       => ['bg' => 'var(--red-l)',    'border' => '#FCA5A5', 'icon' => 'icon-alert-triangle', 'title' => 'var(--red)'],
          'missed'    => ['bg' => 'var(--red-l)',    'border' => '#FCA5A5', 'icon' => 'icon-frown',          'title' => 'var(--red)'],
          'low_stock' => ['bg' => 'var(--amber-l)',  'border' => '#FCD34D', 'icon' => 'icon-alert-triangle', 'title' => '#7D4E00'],
          'info'      => ['bg' => 'var(--blue-l)',   'border' => '#93C5FD', 'icon' => 'icon-calendar',       'title' => 'var(--blue)'],
          'success'   => ['bg' => 'var(--brand-ll)', 'border' => 'var(--brand-l)', 'icon' => 'icon-star',   'title' => 'var(--brand-dd)'],
        ];
        ?>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <?php foreach ($alerts as $a):
            $s = $typeMap[$a['type']] ?? $typeMap['info'];
          ?>
          <div style="display:flex;align-items:flex-start;gap:14px;padding:18px 20px;background:<?= $s['bg'] ?>;border:2px solid <?= $s['border'] ?>;border-radius:var(--r-xl);opacity:<?= $a['is_read'] ? '0.65' : '1' ?>;transition:opacity 0.2s;">
            <div style="flex-shrink:0;line-height:1;color:<?= $s['title'] ?>"><svg class="icon icon-xl"><use href="#<?= $s['icon'] ?>"/></svg></div>
            <div style="flex:1;">
              <div style="font-family:'Nunito',sans-serif;font-size:1.1rem;font-weight:800;color:<?= $s['title'] ?>;margin-bottom:4px;"><?= htmlspecialchars($a['title']) ?></div>
              <div style="font-family:'Nunito',sans-serif;font-size:0.95rem;color:var(--ink-3);font-weight:600;line-height:1.5;"><?= htmlspecialchars($a['body']) ?></div>
              <div style="font-family:'Nunito',sans-serif;font-size:0.85rem;color:var(--muted);font-weight:600;margin-top:6px;"><?= date('M j, g:i A', strtotime($a['created_at'])) ?></div>
            </div>
            <?php if (!$a['is_read']): ?>
            <form method="POST" action="index.php?page=elder&tab=notifications">
              <input type="hidden" name="alert_id" value="<?= $a['id'] ?>">
              <button type="submit" style="flex-shrink:0;background:transparent;border:none;cursor:pointer;color:var(--muted);padding:4px;" title="Dismiss">
                <svg class="icon"><use href="#icon-x-circle"/></svg>
              </button>
            </form>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<script src="assets/javascript/app.js"></script>
<script>
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
</script>
</body></html>
