<?php $pageTitle = 'Notifications'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab    = 'alerts';
$managerName  = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');
$elderFull    = $elder ? trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')) : 'No Elder Linked';
$elderName    = htmlspecialchars($elderFull);
$missedAlerts = $missed_alerts  ?? [];
$sosAlerts    = $sos_alerts     ?? [];
$lowStock     = $low_stock      ?? [];
$upcomingAppts= $upcoming_appts ?? []; 
$takenToday   = $taken_today    ?? [];
$twoFaEnabled = $twofa_enabled  ?? false;
$totalCount   = count($missedAlerts) + count($sosAlerts);
// Count all unread notifications from the full $allNotifs array (calculated after it's built)

$allNotifs = [];
if (!$twoFaEnabled) {
    $allNotifs[] = ['type'=>'security','timestamp'=>date('Y-m-d H:i:s'),'title'=>'Account Unprotected','body'=>'Login verification (2FA) is not enabled. Enable it to keep your account secure.','is_read'=>0,'id'=>0,'link'=>'index.php?page=manager&tab=settings#security','extra'=>''];
}
foreach ($sosAlerts as $s) {
    $allNotifs[] = ['type'=>'sos','timestamp'=>$s['sos_TriggeredAt'],'title'=>'Emergency Alert','body'=>'Triggered '.date('M j, Y',strtotime($s['sos_TriggeredAt'])).' at '.date('g:i A',strtotime($s['sos_TriggeredAt'])),'is_read'=>1,'id'=>0,'link'=>null,
        'extra'=>($s['sos_GpsLatitude']&&$s['sos_GpsLongitude'])?'<a href="https://maps.google.com/?q='.$s['sos_GpsLatitude'].','.$s['sos_GpsLongitude'].'" target="_blank" style="font-size:0.78rem;font-weight:700;color:var(--brand);display:inline-flex;align-items:center;gap:4px;text-decoration:none;margin-top:4px;"><svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> View GPS Location</a>':''];
}
foreach ($missedAlerts as $a) {
    $allNotifs[] = ['type'=>'missed','timestamp'=>$a['mds_AlertSentAt'],'title'=>'Missed Dose — '.htmlspecialchars($a['mdn_Name']??'Medicine'),'body'=>'Scheduled '.date('M j',strtotime($a['dl_ScheduledDate'])).' at '.(isset($a['ms_ScheduledTime'])?date('g:i A',strtotime($a['ms_ScheduledTime'])):'—'),'is_read'=>(int)($a['mds_Acknowledged']??0),'id'=>$a['mds_id']??0,'link'=>'index.php?page=manager&tab=medicines','extra'=>'','data'=>$a];
}
foreach ($lowStock as $m) {
    $medId = (int)($m['mdn_id'] ?? 0);
    $dismissed = !empty($_SESSION['dismissed_low_stock_mgr'][$medId]);
    $allNotifs[] = ['type'=>'low_stock','timestamp'=>date('Y-m-d H:i:s'),'title'=>'Low Stock — '.htmlspecialchars($m['mdn_Name']??'Medicine'),'body'=>'Only '.(int)$m['mdn_StockCount'].' '.htmlspecialchars($m['mdn_Dosage']??'').' remaining.','is_read'=>$dismissed?1:0,'id'=>'ls_'.$medId,'link'=>'index.php?page=manager&tab=medicines','extra'=>''];
}
foreach ($upcomingAppts as $a) {
    $dt = strtotime($a['apm_DateTime']);
    $diffDays = (int)(($dt - strtotime('today')) / 86400);
    if ($diffDays > 3) continue;
    $when = $diffDays===0?'Today':($diffDays===1?'Tomorrow':'In '.$diffDays.' days');
    $allNotifs[] = ['type'=>'appointment','timestamp'=>$a['apm_DateTime'],'title'=>'Appointment — '.htmlspecialchars($a['apm_DoctorName']),'body'=>$when.' · '.date('g:i A',$dt).($a['apm_Location']?' · '.htmlspecialchars($a['apm_Location']):''),'is_read'=>1,'id'=>0,'link'=>'index.php?page=manager&tab=appointments','extra'=>''];
}
foreach ($takenToday as $log) {
    $allNotifs[] = ['type'=>'taken','timestamp'=>$log['dl_ActionTimestamp']??date('Y-m-d H:i:s'),'title'=>'Medicine Taken — '.htmlspecialchars($log['mdn_Name']??'Medicine'),'body'=>'Taken '.($log['dl_ActionTimestamp']?date('M j',strtotime($log['dl_ActionTimestamp'])).' at '.date('g:i A',strtotime($log['dl_ActionTimestamp'])):'today'),'is_read'=>1,'id'=>0,'link'=>null,'extra'=>''];
}
foreach ($thank_you_msgs ?? [] as $ty) {
    $allNotifs[] = ['type'=>'thank_you','timestamp'=>$ty['am_DateAdded']??date('Y-m-d H:i:s'),'title'=>'Thank You Received','body'=>htmlspecialchars($ty['am_MessageContent']??''),'is_read'=>(int)($ty['am_IsRead']??0),'id'=>$ty['am_id']??0,'link'=>null,'extra'=>''];
}
foreach ($missed_appt_msgs ?? [] as $ma) {
    $allNotifs[] = ['type'=>'missed_appt','timestamp'=>$ma['am_DateAdded']??date('Y-m-d H:i:s'),'title'=>'Missed Appointment','body'=>htmlspecialchars($ma['am_MessageContent']??''),'is_read'=>(int)($ma['am_IsRead']??0),'id'=>$ma['am_id']??0,'link'=>'index.php?page=manager&tab=appointments','extra'=>''];
}

usort($allNotifs, function($x,$y){ if($x['is_read']!==$y['is_read']) return $x['is_read']-$y['is_read']; return strtotime($y['timestamp'])-strtotime($x['timestamp']); });
$unackedCount = count(array_filter($allNotifs, fn($n) => !$n['is_read']));
$typeConfig = [
    'security'    => ['icon'=>'icon-shield',         'iconBg'=>'#fef2f2', 'iconColor'=>'#dc2626', 'accent'=>'#dc2626'],
    'sos'         => ['icon'=>'icon-alert-triangle',  'iconBg'=>'#fef2f2', 'iconColor'=>'#dc2626', 'accent'=>'#dc2626'],
    'missed'      => ['icon'=>'icon-x-circle',        'iconBg'=>'#fef2f2', 'iconColor'=>'#ef4444', 'accent'=>'#ef4444'],
    'low_stock'   => ['icon'=>'icon-alert-triangle',  'iconBg'=>'#fffbeb', 'iconColor'=>'#d97706', 'accent'=>'#f59e0b'],
    'appointment' => ['icon'=>'icon-calendar',        'iconBg'=>'#eff6ff', 'iconColor'=>'#2563eb', 'accent'=>'#3b82f6'],
    'taken'       => ['icon'=>'icon-check-circle',    'iconBg'=>'#f0fdf4', 'iconColor'=>'#16a34a', 'accent'=>'#22c55e'],
    'thank_you'   => ['icon'=>'icon-heart',           'iconBg'=>'#fffbeb', 'iconColor'=>'#D4A017', 'accent'=>'#D4A017'],
    'missed_appt' => ['icon'=>'icon-calendar',        'iconBg'=>'#fef2f2', 'iconColor'=>'#dc2626', 'accent'=>'#dc2626'],
];
?>
<div id="managerApp" style="display:block;" data-twofa="<?= $twoFaEnabled ? '1' : '0' ?>">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Notifications</div></div>

        <?php if (!$elder && empty($allNotifs)): ?>
          <div style="text-align:center;padding:60px 24px;">
            <div style="width:80px;height:80px;border-radius:50%;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;margin:0 auto 20px;border:2px solid var(--rule);">
              <svg class="icon icon-xl" style="color:var(--muted-2);"><use href="#icon-bell"/></svg>
            </div>
            <div style="font-size:1.1rem;font-weight:800;color:var(--ink);margin-bottom:8px;">No Notifications</div>
            <div style="font-size:0.85rem;color:var(--muted);max-width:300px;margin:0 auto 24px;line-height:1.6;">Link an elder to receive medicine alerts, SOS notifications, and appointment reminders.</div>
            <a href="index.php?page=manager&tab=profile" class="btn btn-brand" style="opacity:0.85;"><svg class="icon icon-sm"><use href="#icon-link"/></svg> Link an Elder</a>
          </div>
        <?php else: ?>

        <div class="flex-between mb-14">
          <div style="display:flex;align-items:center;gap:10px;">
            <div class="small text-muted"><?= count($allNotifs) ?> notification<?= count($allNotifs)!==1?'s':'' ?></div>
            <?php if ($unackedCount > 0): ?><span class="badge badge-red"><?= $unackedCount ?> unread</span><?php endif; ?>
          </div>
          <?php if ($elder): ?>
          <div style="display:flex;gap:8px;align-items:center;">
            <?php if ($unackedCount > 1): ?>
            <form method="POST" action="index.php?page=manager&tab=alerts" style="display:inline;">
              <input type="hidden" name="_action" value="ack_all">
              <button type="submit" class="btn btn-ghost btn-sm">Mark all as read</button>
            </form>
            <?php endif; ?>
          </div>
          <?php endif; ?>
        </div>

        <?php if (empty($allNotifs)): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--green);margin-bottom:12px;"><use href="#icon-check-circle"/></svg>
            <div class="h3" style="margin-bottom:6px;">All clear</div>
            <div class="small text-muted">No notifications for <?= $elderName ?> at this time.</div>
          </div>
        <?php else: ?>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($allNotifs as $nIdx => $n):
            $cfg       = $typeConfig[$n['type']] ?? $typeConfig['appointment'];
            $isRead    = (bool)$n['is_read'];
            $iconBg    = $isRead ? 'var(--canvas-2)' : $cfg['iconBg'];
            $iconColor = $isRead ? 'var(--muted-2)'  : $cfg['iconColor'];
            $hasLink   = !empty($n['link']);
            $hasId     = !empty($n['id']);
            $notifKey  = $n['type'] . '_' . ($n['id'] ?: $nIdx) . '_' . substr(md5($n['timestamp'] ?? ''), 0, 6);
          ?>
          <?php if ($hasLink && $hasId && !$isRead): ?>
          <form method="POST" action="index.php?page=manager&tab=alerts" style="display:block;">
            <input type="hidden" name="_action" value="ack">
            <input type="hidden" name="id" value="<?= $n['id'] ?>">
            <input type="hidden" name="_redirect" value="<?= htmlspecialchars($n['link']) ?>">
            <button type="submit" style="all:unset;display:block;width:100%;cursor:pointer;">
          <?php elseif ($hasLink): ?>
          <a href="<?= htmlspecialchars($n['link']) ?>" style="text-decoration:none;display:block;">
          <?php else: ?>
          <div>
          <?php endif; ?>
          <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;<?= $isRead?'opacity:0.55;':'' ?><?= $hasLink?'transition:box-shadow 0.2s,transform 0.15s;cursor:pointer;':'box-shadow:var(--shadow-xs);' ?>"
               <?= $hasLink?"onmouseenter=\"this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(-1px)'\" onmouseleave=\"this.style.boxShadow='".($isRead?'none':'var(--shadow-xs)')."';this.style.transform='translateY(0)'\"":'' ?>>
            <div style="display:flex;align-items:flex-start;gap:14px;padding:16px 18px;">

              <!-- Icon -->
              <div style="width:40px;height:40px;border-radius:12px;background:<?= $iconBg ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg class="icon icon-sm" style="color:<?= $iconColor ?>;"><use href="#<?= $cfg['icon'] ?>"/></svg>
              </div>

              <!-- Content -->
              <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-bottom:3px;">
                  <span style="font-size:0.9rem;font-weight:800;color:<?= $isRead?'var(--muted)':'var(--ink)' ?>;"><?= $n['title'] ?></span>
                  <?php if (!$isRead): ?><span class="badge badge-red notif-new-badge" data-nkey="<?= $notifKey ?>" style="font-size:0.62rem;display:none;">New</span><?php endif; ?>
                </div>
                <div style="font-size:0.82rem;font-weight:600;color:var(--muted);line-height:1.5;"><?= $n['body'] ?></div>
                <?php if (!empty($n['extra'])): ?><?= $n['extra'] ?><?php endif; ?>
                <div style="font-size:0.72rem;color:var(--muted-2);margin-top:4px;"><?= !empty($n['timestamp'])?date('M j, g:i A',strtotime($n['timestamp'])):'' ?></div>
              </div>

              <!-- Right action -->
              <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:flex-end;justify-content:center;gap:6px;align-self:center;">
                <?php if (!$isRead && $hasId && !$hasLink): ?>
                <form method="POST" action="index.php?page=manager&tab=alerts" onclick="event.stopPropagation();">
                  <input type="hidden" name="_action" value="ack">
                  <input type="hidden" name="id" value="<?= $n['id'] ?>">
                  <button type="submit" class="btn btn-ghost btn-sm" style="font-size:0.72rem;padding:4px 10px;white-space:nowrap;">Mark read</button>
                </form>
                <?php elseif ($hasLink): ?>
                <svg class="icon icon-sm" style="color:var(--muted-2);display:block;"><use href="#icon-chevron-right"/></svg>
                <?php endif; ?>
              </div>

            </div>
          </div>
          <?php if ($hasLink && $hasId && !$isRead): ?>
            </button>
          </form>
          <?php elseif ($hasLink): ?>
          </a>
          <?php else: ?>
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
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
localStorage.setItem('wb_2fa_unprotected', '<?= $twoFaEnabled ? '0' : '1' ?>');
(function(){
  var seen = JSON.parse(localStorage.getItem('wb_seen_notifs') || '[]');
  var badges = document.querySelectorAll('.notif-new-badge');
  var newKeys = [];
  badges.forEach(function(b){
    var key = b.getAttribute('data-nkey');
    if (key && seen.indexOf(key) === -1) {
      b.style.display = 'inline-flex';
      newKeys.push(key);
    }
  });
  var allKeys = [];
  badges.forEach(function(b){ var k = b.getAttribute('data-nkey'); if(k) allKeys.push(k); });
  var updated = seen.concat(allKeys).filter(function(v,i,a){return a.indexOf(v)===i;});
  if(updated.length > 100) updated = updated.slice(-100);
  localStorage.setItem('wb_seen_notifs', JSON.stringify(updated));
})();
</script>
</body></html>
