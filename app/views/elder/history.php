<?php $pageTitle = 'History'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'history'; ?>
<?php
  $totalDays   = 0;
  $perfectDays = 0;
  $missedDays  = 0;
  $totalTaken  = 0;
  $totalMissed = 0;
  foreach ($dates as $d => $day) {
      if (empty($day['logs'])) continue;
      $totalDays++;
      $t = count(array_filter($day['logs'], fn($l) => ($l['dl_Status'] ?? '') === 'taken'));
      $ms = count(array_filter($day['logs'], fn($l) => ($l['dl_Status'] ?? '') === 'missed'));
      $totalTaken  += $t;
      $totalMissed += $ms;
      if ($t === count($day['logs'])) $perfectDays++;
      if ($ms > 0 && $t === 0) $missedDays++;
  }
  $adherencePct = ($totalTaken + $totalMissed) > 0
    ? round(($totalTaken / ($totalTaken + $totalMissed)) * 100)
    : 100;
?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
          <div style="font-family:'Nunito',sans-serif;font-size:1.5rem;font-weight:900;color:var(--ink);display:flex;align-items:center;gap:8px;">
            <svg class="icon icon-lg" style="color:var(--brand)"><use href="#icon-calendar"/></svg>
            My Calendar
          </div>
          <div style="font-family:'Nunito',sans-serif;font-size:1rem;font-weight:800;color:var(--muted);"><?= date('F Y') ?></div>
        </div>
        <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-bottom:20px;">
          <div style="background:var(--green-l);border:1.5px solid var(--green);border-radius:14px;padding:14px 10px;text-align:center;">
            <div style="font-size:1.8rem;font-weight:900;color:var(--green);line-height:1;"><?= $perfectDays ?></div>
            <div style="font-size:0.72rem;font-weight:800;color:var(--green);margin-top:3px;">PERFECT DAYS</div>
          </div>
          <div style="background:rgba(245,158,11,0.1);border:1.5px solid var(--amber);border-radius:14px;padding:14px 10px;text-align:center;">
            <div style="font-size:1.8rem;font-weight:900;color:var(--amber);line-height:1;"><?= $adherencePct ?>%</div>
            <div style="font-size:0.72rem;font-weight:800;color:var(--amber);margin-top:3px;">ADHERENCE</div>
          </div>
          <div style="background:rgba(239,68,68,0.08);border:1.5px solid var(--red);border-radius:14px;padding:14px 10px;text-align:center;">
            <div style="font-size:1.8rem;font-weight:900;color:var(--red);line-height:1;"><?= $totalMissed ?></div>
            <div style="font-size:0.72rem;font-weight:800;color:var(--red);margin-top:3px;">MISSED DOSES</div>
          </div>
        </div>
        <div style="display:flex;gap:14px;margin-bottom:16px;flex-wrap:wrap;align-items:center;">
          <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.8rem;font-weight:700;color:var(--muted);">
            <div style="width:10px;height:10px;border-radius:50%;background:var(--green);"></div> All Taken
          </div>
          <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.8rem;font-weight:700;color:var(--muted);">
            <div style="width:10px;height:10px;border-radius:50%;background:var(--amber);"></div> Partial
          </div>
          <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.8rem;font-weight:700;color:var(--muted);">
            <div style="width:10px;height:10px;border-radius:50%;background:var(--red);"></div> All Missed
          </div>
          <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.8rem;font-weight:700;color:var(--muted);">
            <div style="width:10px;height:10px;border-radius:3px;background:var(--canvas-2);border:1.5px solid var(--rule);"></div> No Meds
          </div>
          <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.8rem;font-weight:700;color:var(--brand);">
            <div style="width:10px;height:10px;border-radius:3px;border:2.5px solid var(--brand);"></div> Today
          </div>
        </div>
        <div class="e-card" style="padding:16px 12px;">
          <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;margin-bottom:8px;text-align:center;">
            <?php foreach (['S','M','T','W','T','F','S'] as $dh): ?>
            <div style="font-family:'Nunito',sans-serif;font-size:0.75rem;font-weight:900;color:var(--muted);padding:4px 0;"><?= $dh ?></div>
            <?php endforeach; ?>
          </div>
          <div style="display:grid;grid-template-columns:repeat(7,1fr);gap:6px;">
            <?php
              $firstDayOfMonth = (int)date('w', strtotime(date('Y-m-01')));
              for ($i = 0; $i < $firstDayOfMonth; $i++) { echo '<div style="aspect-ratio:1/1;"></div>'; }
              foreach ($dates as $d => $day):
                $dayLogs  = $day['logs'];
                $isToday  = $day['date'] === date('Y-m-d');
                $isFuture = $day['date'] > date('Y-m-d');
                $dayNum   = date('j', strtotime($d));
                $bg     = 'var(--canvas-2)';
                $color  = 'var(--muted)';
                $border = '1.5px solid var(--rule)';
                $dot    = '';
                if (!$isFuture && !empty($dayLogs)) {
                    $uniqueLogs = [];
                    $priority = ['taken' => 1, 'snoozed' => 2, 'missed' => 3, 'pending' => 4];
                    usort($dayLogs, function($a, $b) use ($priority) {
                        $pA = $priority[$a['dl_Status'] ?? 'pending'] ?? 5;
                        $pB = $priority[$b['dl_Status'] ?? 'pending'] ?? 5;
                        return $pA <=> $pB;
                    });
                    foreach ($dayLogs as $l) { $msId = $l['ms_id'] ?? 0; if (!isset($uniqueLogs[$msId])) { $uniqueLogs[$msId] = $l; } }
                    $total  = count($uniqueLogs);
                    $taken  = count(array_filter($uniqueLogs, fn($l) => ($l['dl_Status'] ?? '') === 'taken'));
                    $missed = count(array_filter($uniqueLogs, fn($l) => ($l['dl_Status'] ?? '') === 'missed'));
                    if ($taken === $total && $total > 0) {
                        $bg = 'var(--green-l)'; $color = 'var(--green)';
                        $border = '1.5px solid var(--green)';
                        $dot = '<div style="width:5px;height:5px;border-radius:50%;background:var(--green);margin:0 auto;margin-top:2px;"></div>';
                    } elseif ($missed > 0 && $taken === 0) {
                        $bg = 'rgba(239,68,68,0.1)'; $color = 'var(--red)';
                        $border = '1.5px solid var(--red)';
                        $dot = '<div style="width:5px;height:5px;border-radius:50%;background:var(--red);margin:0 auto;margin-top:2px;"></div>';
                    } else {
                        $bg = 'rgba(245,158,11,0.1)'; $color = 'var(--amber)';
                        $border = '1.5px solid var(--amber)';
                        $dot = '<div style="width:5px;height:5px;border-radius:50%;background:var(--amber);margin:0 auto;margin-top:2px;"></div>';
                    }
                }
                if ($isFuture) { $bg = 'transparent'; $color = 'var(--muted-2)'; $border = '1.5px solid var(--canvas-2)'; }
                $todayStyle = $isToday ? 'box-shadow:0 0 0 2.5px var(--brand);' : '';
                $cursor = (!$isFuture && !empty($dayLogs)) ? 'cursor:pointer;' : '';
                $onclick = (!$isFuture && !empty($dayLogs)) ? "onclick=\"showDayDetails('{$d}')\"" : '';
            ?>
            <div <?= $onclick ?>
                 style="aspect-ratio:1/1;background:<?= $bg ?>;border:<?= $border ?>;border-radius:10px;display:flex;flex-direction:column;align-items:center;justify-content:center;font-family:'Nunito',sans-serif;font-weight:900;font-size:0.95rem;color:<?= $color ?>;<?= $todayStyle ?><?= $cursor ?>transition:transform 0.1s ease;"
                 <?= (!$isFuture && !empty($dayLogs)) ? 'onmouseenter="this.style.transform=\'scale(1.08)\'" onmouseleave="this.style.transform=\'scale(1)\'"' : '' ?>>
              <?= $dayNum ?>
              <?= $dot ?>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <style>
        #detailsContent::-webkit-scrollbar { width: 6px; }
        #detailsContent::-webkit-scrollbar-track { background: transparent; }
        #detailsContent::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
        #detailsContent::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
        </style>
        <div id="dayDetailsModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.6);backdrop-filter:blur(10px);align-items:center;justify-content:center;" onclick="if(event.target===this)this.style.display='none'">
          <div style="background:#fff;border-radius:24px;padding:32px 28px;width:92%;max-width:440px;max-height:80vh;display:flex;flex-direction:column;box-shadow:0 24px 80px rgba(0,0,0,0.3);animation:slideUpFade 0.2s ease;">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;flex-shrink:0;">
              <div id="detailsTitle" style="font-size:1.4rem;font-weight:900;color:var(--ink);font-family:'Nunito',sans-serif;"></div>
              <div onclick="document.getElementById('dayDetailsModal').style.display='none'" style="cursor:pointer;width:36px;height:36px;border-radius:50%;background:#f3f4f6;border:1.5px solid #d1d5db;display:flex;align-items:center;justify-content:center;transition:all 0.2s;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#4b5563" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6L6 18M6 6l12 12"/></svg>
              </div>
            </div>
            <div id="detailsContent" style="display:flex;flex-direction:column;gap:10px;overflow-y:auto;overflow-x:hidden;padding-right:8px;flex:1;"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<div id="logoutModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.5);backdrop-filter:blur(4px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:24px;padding:32px;max-width:320px;width:90%;box-shadow:0 24px 48px rgba(0,0,0,0.2);text-align:center;animation:slideUpFade 0.2s ease;">
    <div style="width:64px;height:64px;border-radius:50%;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
      <svg class="icon" style="color:var(--red);width:32px;height:32px;"><use href="#icon-log-out"/></svg>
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
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
const logsData = <?= json_encode($dates, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
window.logsDataGlobal = logsData;
function showDayDetails(dateKey) {
    const day = logsData[dateKey];
    if (!day || !day.logs || day.logs.length === 0) return;
    const d = new Date(day.date + 'T00:00:00');
    document.getElementById('detailsTitle').textContent = d.toLocaleDateString('en-US', {weekday:'long', month:'long', day:'numeric'});
    const container = document.getElementById('detailsContent');
    container.innerHTML = '';
    const uniqueLogs = [];
    const seenMsId = {};
    const priority = { 'taken': 1, 'snoozed': 2, 'missed': 3, 'pending': 4 };
    const sortedLogs = [...day.logs].sort((a, b) => {
        const pA = priority[a.dl_Status || 'pending'] || 5;
        const pB = priority[b.dl_Status || 'pending'] || 5;
        return pA - pB;
    });
    sortedLogs.forEach(log => { if (!seenMsId[log.ms_id]) { uniqueLogs.push(log); seenMsId[log.ms_id] = true; } });
    const total  = uniqueLogs.length;
    const taken  = uniqueLogs.filter(l => l.dl_Status === 'taken').length;
    const missed = uniqueLogs.filter(l => l.dl_Status === 'missed').length;
    let summaryColor = '#6b7280', summaryBg = '#f3f4f6', summaryText = 'No data';
    if (taken === total && total > 0) { summaryColor='var(--green)'; summaryBg='var(--green-l)'; summaryText = '🌟 Perfect day!'; }
    else if (missed === total && total > 0) { summaryColor='var(--red)';   summaryBg='rgba(239,68,68,0.1)'; summaryText = 'All doses missed'; }
    else if (total > 0) { summaryColor='var(--amber)'; summaryBg='rgba(245,158,11,0.1)'; summaryText = `${taken} of ${total} taken`; }
    container.innerHTML += `<div style="background:${summaryBg};border-radius:12px;padding:12px 16px;font-weight:800;color:${summaryColor};font-family:'Nunito',sans-serif;text-align:center;font-size:1rem;">${summaryText}</div>`;
    uniqueLogs.sort((a,b) => (a.ms_ScheduledTime || '').localeCompare(b.ms_ScheduledTime || '')).forEach(log => {
        const status = log.dl_Status || 'pending';
        let color='#6b7280', bg='#f3f4f6', icon='⏰';
        if (status==='taken') { color='var(--green)'; bg='var(--green-l)'; icon='✅'; }
        if (status==='missed') { color='var(--red)'; bg='rgba(239,68,68,0.1)'; icon='❌'; }
        if (status==='snoozed') { color='var(--amber)'; bg='rgba(245,158,11,0.1)'; icon='😴'; }
        const time = log.ms_ScheduledTime ? log.ms_ScheduledTime.substring(0,5) : '';
        const timeFmt = time ? (() => { const [h,m]=time.split(':'); const n=parseInt(h); return `${n>12?n-12:n||12}:${m} ${n>=12?'PM':'AM'}`; })() : '';
        let html = `
          <div style="background:${bg};border-radius:12px;padding:14px 16px;display:flex;align-items:center;gap:12px;">
            <div style="font-size:1.4rem;line-height:1;">${icon}</div>
            <div style="flex:1;">
              <div style="font-weight:800;color:var(--ink);font-family:'Nunito',sans-serif;">${log.mdn_Name || 'Medicine'}</div>
              ${log.mdn_Dosage ? `<div style="font-size:0.78rem;font-weight:600;color:var(--muted);margin-top:1px;">${log.mdn_Dosage}</div>` : ''}
              ${timeFmt ? `<div style="font-size:0.78rem;font-weight:700;color:${color};margin-top:2px;">⏱ Scheduled ${timeFmt}</div>` : ''}
              ${log.dl_MissReason ? `<div style="font-size:0.78rem;font-weight:600;color:var(--red);margin-top:4px;padding:4px 8px;background:rgba(239,68,68,0.08);border-radius:6px;">Reason: ${log.dl_MissReason}</div>` : ''}
            </div>
            <div style="font-size:0.78rem;font-weight:800;color:${color};text-transform:uppercase;letter-spacing:0.5px;">${status}</div>
          </div>`;
        container.innerHTML += html;
    });
    document.getElementById('dayDetailsModal').style.display = 'flex';
}
</script></body></html>
