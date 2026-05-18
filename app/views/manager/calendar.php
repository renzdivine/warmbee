<?php $pageTitle = 'Calendar'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'calendar';
$managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');

$calMonth = $cal_month ?? (isset($_GET['cal_m']) ? (int)$_GET['cal_m'] : (int)date('n'));
$calYear  = $cal_year  ?? (isset($_GET['cal_y']) ? (int)$_GET['cal_y'] : (int)date('Y'));
if ($calMonth < 1)  { $calMonth = 12; $calYear--; }
if ($calMonth > 12) { $calMonth = 1;  $calYear++; }

$firstDow    = (int)date('w', mktime(0, 0, 0, $calMonth, 1, $calYear));
$daysInMonth = (int)date('t', mktime(0, 0, 0, $calMonth, 1, $calYear));
$monthLabel  = date('F Y', mktime(0, 0, 0, $calMonth, 1, $calYear));

$prevM = $calMonth - 1; $prevY = $calYear;
$nextM = $calMonth + 1; $nextY = $calYear;
if ($prevM < 1)  { $prevM = 12; $prevY--; }
if ($nextM > 12) { $nextM = 1;  $nextY++; }

// Build per-day dose status
$dayData = [];
foreach ($dates as $d => $day) {
    $dm = (int)date('n', strtotime($d));
    $dy = (int)date('Y', strtotime($d));
    $dd = (int)date('j', strtotime($d));
    if ($dm !== $calMonth || $dy !== $calYear) continue;
    $logs = $day['logs'];
    if (empty($logs)) { $dayData[$dd] = ['status' => 'none', 'logs' => []]; continue; }
    $unique = [];
    $pri    = ['taken' => 1, 'snoozed' => 2, 'missed' => 3, 'pending' => 4];
    usort($logs, fn($a, $b) => ($pri[$a['dl_Status'] ?? 'pending'] ?? 5) <=> ($pri[$b['dl_Status'] ?? 'pending'] ?? 5));
    foreach ($logs as $l) { $k = $l['ms_id'] ?? 0; if (!isset($unique[$k])) $unique[$k] = $l; }
    $total  = count($unique);
    $taken  = count(array_filter($unique, fn($l) => ($l['dl_Status'] ?? '') === 'taken'));
    $missed = count(array_filter($unique, fn($l) => ($l['dl_Status'] ?? '') === 'missed'));
    $status = ($taken === $total && $total > 0) ? 'green' : ($missed > 0 && $taken === 0 ? 'red' : 'amber');
    $dayData[$dd] = ['status' => $status, 'logs' => array_values($unique)];
}

// Build per-day appointment data
$apptByDay = [];
foreach ($appointments as $a) {
    $dt = $a['apm_DateTime'] ?? '';
    if (!$dt) continue;
    $am = (int)date('n', strtotime($dt));
    $ay = (int)date('Y', strtotime($dt));
    $ad = (int)date('j', strtotime($dt));
    if ($am !== $calMonth || $ay !== $calYear) continue;
    if (!isset($apptByDay[$ad])) $apptByDay[$ad] = [];
    $apptByDay[$ad][] = $a;
}

// Summary stats
$totalTaken = 0; $totalMissed = 0; $perfectDays = 0;
foreach ($dayData as $dd => $d) {
    if ($d['status'] === 'none') continue;
    $t  = count(array_filter($d['logs'], fn($l) => ($l['dl_Status'] ?? '') === 'taken'));
    $ms = count(array_filter($d['logs'], fn($l) => ($l['dl_Status'] ?? '') === 'missed'));
    $totalTaken  += $t;
    $totalMissed += $ms;
    if ($d['status'] === 'green') $perfectDays++;
}
$adherencePct = ($totalTaken + $totalMissed) > 0
    ? round($totalTaken / ($totalTaken + $totalMissed) * 100)
    : 100;
?>

<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">

      <?php if (!empty($flash)): ?>
        <div id="serverFlash"
             data-type="<?= htmlspecialchars($flash['type']) ?>"
             data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div>
      <?php endif; ?>

      <div class="page active">

        <?php if (!$elder): ?>
          <div class="page-title-bar"><div class="h2">Calendar</div></div>
          <div class="alert alert-warn mb-14">
            <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-alert-triangle"/></svg>
            <div>No elder linked to your account. Link an elder first to view the calendar.</div>
          </div>

        <?php else: ?>

          <!-- Page header -->
          <div style="margin-bottom:16px;">
            <div style="font-family:'Nunito',sans-serif;font-size:1.4rem;font-weight:900;color:var(--ink);display:flex;align-items:center;gap:8px;">
              <svg class="icon icon-lg" style="color:var(--brand);"><use href="#icon-calendar"/></svg>
              Calendar
            </div>
          </div>

          <!-- Month summary strip -->
          <?php /* stats moved into calendar header */ ?>

          <!-- Calendar card � new UI style -->
          <div style="background:#fff;border-radius:18px;overflow:hidden;box-shadow:0 2px 16px rgba(0,0,0,0.08);border:1.5px solid var(--rule);margin-bottom:16px;">

            <!-- Teal gradient header -->
            <div style="background:linear-gradient(135deg,#1a8a8a 0%,#0e6b7a 100%);color:#fff;">
              <!-- Nav row -->
              <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 24px 12px;">
                <a href="index.php?page=manager&tab=calendar&cal_m=<?= $prevM ?>&cal_y=<?= $prevY ?>"
                   style="color:#fff;text-decoration:none;padding:7px 18px;border-radius:20px;background:rgba(255,255,255,0.18);border:1.5px solid rgba(255,255,255,0.3);font-weight:700;font-size:0.85rem;transition:background 0.2s;"
                   onmouseenter="this.style.background='rgba(255,255,255,0.28)'" onmouseleave="this.style.background='rgba(255,255,255,0.18)'">&larr; Prev</a>
                <div style="text-align:center;">
                  <div style="font-size:1.25rem;font-weight:900;letter-spacing:-0.3px;font-family:'Nunito',sans-serif;"><?= $monthLabel ?></div>
                </div>
                <a href="index.php?page=manager&tab=calendar&cal_m=<?= $nextM ?>&cal_y=<?= $nextY ?>"
                   style="color:#fff;text-decoration:none;padding:7px 18px;border-radius:20px;background:rgba(255,255,255,0.18);border:1.5px solid rgba(255,255,255,0.3);font-weight:700;font-size:0.85rem;transition:background 0.2s;"
                   onmouseenter="this.style.background='rgba(255,255,255,0.28)'" onmouseleave="this.style.background='rgba(255,255,255,0.18)'">Next &rarr;</a>
              </div>
              <!-- Stats strip inside header -->
              <div style="display:flex;align-items:center;justify-content:center;gap:20px;padding:0 24px 16px;flex-wrap:wrap;">
                <div style="display:flex;align-items:center;gap:6px;font-family:'Nunito',sans-serif;font-size:0.78rem;font-weight:700;color:rgba(255,255,255,0.9);">
                  <div style="width:8px;height:8px;border-radius:50%;background:#6ee7b7;flex-shrink:0;"></div>
                  <?= $totalTaken ?> Medicine<?= $totalTaken !== 1 ? 's' : '' ?> Taken
                </div>
                <div style="width:1px;height:12px;background:rgba(255,255,255,0.25);flex-shrink:0;"></div>
                <div style="display:flex;align-items:center;gap:6px;font-family:'Nunito',sans-serif;font-size:0.78rem;font-weight:700;color:rgba(255,255,255,0.9);">
                  <div style="width:8px;height:8px;border-radius:50%;background:#fca5a5;flex-shrink:0;"></div>
                  <?= $totalMissed ?> Medicine<?= $totalMissed !== 1 ? 's' : '' ?> Missed
                </div>
                <div style="width:1px;height:12px;background:rgba(255,255,255,0.25);flex-shrink:0;"></div>
                <div style="display:flex;align-items:center;gap:6px;font-family:'Nunito',sans-serif;font-size:0.78rem;font-weight:700;color:rgba(255,255,255,0.9);">
                  <div style="width:8px;height:8px;border-radius:3px;background:#93c5fd;flex-shrink:0;"></div>
                  <?= count($appointments) ?> Appointment<?= count($appointments) !== 1 ? 's' : '' ?>
                </div>
              </div>
            </div>

            <!-- Day-of-week headers -->
            <div style="display:grid;grid-template-columns:repeat(7,1fr);background:#f8fafb;border-bottom:1.5px solid var(--rule);">
              <?php foreach (['SUN','MON','TUE','WED','THU','FRI','SAT'] as $dh): ?>
                <div style="padding:10px 0;text-align:center;font-family:'Nunito',sans-serif;font-size:0.72rem;font-weight:800;color:#6b7280;letter-spacing:0.5px;"><?= $dh ?></div>
              <?php endforeach; ?>
            </div>

            <!-- Day cells grid -->
            <div style="display:grid;grid-template-columns:repeat(7,1fr);background:#fff;">
              <?php
              // blank cells before first day
              for ($i = 0; $i < $firstDow; $i++):
              ?>
                <div style="min-height:72px;border-right:1px solid #f0f2f4;border-bottom:1px solid #f0f2f4;"></div>
              <?php endfor; ?>

              <?php for ($day = 1; $day <= $daysInMonth; $day++):
                $col      = ($firstDow + $day - 1) % 7; // 0=Sun � 6=Sat
                $isToday  = ($day === (int)date('j') && $calMonth === (int)date('n') && $calYear === (int)date('Y'));
                $isFuture = mktime(0,0,0,$calMonth,$day,$calYear) > mktime(0,0,0,(int)date('n'),(int)date('j'),(int)date('Y'));
                $ds       = $dayData[$day] ?? ['status' => 'none', 'logs' => []];
                $hasAppt  = isset($apptByDay[$day]);
                $clickable = (!$isFuture && ($ds['status'] !== 'none' || $hasAppt)) || $hasAppt;

                // Cell background & number style
                $cellBg    = '#fff';
                $numBg     = 'transparent';
                $numColor  = $isFuture ? '#c0c8d0' : '#1a2332';
                $numBorder = 'none';
                $numRadius = '8px';

                if ($isToday) {
                    $numBg     = 'rgba(26,138,138,0.1)';
                    $numColor  = '#0e6b7a';
                    $numBorder = '2px solid #1a8a8a';
                    $numRadius = '10px';
                }

                // Dots
                $dots = '';
                if (!$isFuture && $ds['status'] === 'green') $dots .= '<span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:var(--green);margin:0 2px;"></span>';
                if (!$isFuture && $ds['status'] === 'amber') $dots .= '<span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:var(--amber);margin:0 2px;"></span>';
                if (!$isFuture && $ds['status'] === 'red')   $dots .= '<span style="display:inline-block;width:9px;height:9px;border-radius:50%;background:var(--red);margin:0 2px;"></span>';
                if ($hasAppt)                                 $dots .= '<span style="display:inline-block;width:9px;height:9px;border-radius:3px;background:#3b82f6;margin:0 2px;"></span>';

                // Checkmark for all-taken day
                $check = '';
                if (!$isFuture && $ds['status'] === 'green') {
                    $check = '<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;bottom:6px;right:6px;"><polyline points="20 6 9 17 4 12"/></svg>';
                }

                $onclick = $clickable ? "onclick=\"openDay({$day})\"" : '';
                $cursor  = $clickable ? 'cursor:pointer;' : 'cursor:not-allowed;';
                $hover   = $clickable ? "onmouseenter=\"this.style.background='#f0fafa'\" onmouseleave=\"this.style.background='#fff'\"" : '';
              ?>
              <div <?= $onclick ?> <?= $hover ?>
                   style="min-height:72px;border-right:1px solid #f0f2f4;border-bottom:1px solid #f0f2f4;padding:8px 6px 6px 8px;position:relative;background:<?= $cellBg ?>;<?= $cursor ?>transition:background 0.15s;">
                <!-- Day number -->
                <div style="display:inline-flex;align-items:center;justify-content:center;width:36px;height:36px;border-radius:<?= $numRadius ?>;background:<?= $numBg ?>;border:<?= $numBorder ?>;font-family:'Nunito',sans-serif;font-weight:800;font-size:1rem;color:<?= $numColor ?>;">
                  <?= $day ?>
                </div>
                <!-- Dots row -->
                <?php if ($dots): ?>
                <div style="margin-top:6px;display:flex;align-items:center;flex-wrap:wrap;gap:1px;">
                  <?= $dots ?>
                </div>
                <?php endif; ?>
                <?= $check ?>
              </div>
              <?php endfor; ?>

              <?php
              // fill remaining cells in last row
              $totalCells = $firstDow + $daysInMonth;
              $remainder  = $totalCells % 7;
              if ($remainder > 0) {
                  for ($i = 0; $i < (7 - $remainder); $i++) {
                      echo '<div style="min-height:72px;border-right:1px solid #f0f2f4;border-bottom:1px solid #f0f2f4;background:#fafbfc;"></div>';
                  }
              }
              ?>
            </div>
          </div>

          <!-- Legend -->
          <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:8px;align-items:center;">
            <?php foreach ([
              ['var(--green)', 'All Taken'],
              ['var(--amber)', 'Partial'],
              ['var(--red)',   'All Missed'],
              ['#3b82f6',     'Appointment'],
            ] as [$dc, $dl]): ?>
            <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.78rem;font-weight:700;color:var(--muted);">
              <div style="width:9px;height:9px;border-radius:50%;background:<?= $dc ?>;flex-shrink:0;"></div>
              <?= $dl ?>
            </div>
            <?php endforeach; ?>
            <div style="display:flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.78rem;font-weight:700;color:#0e6b7a;">
              <div style="width:28px;height:18px;border-radius:5px;border:2px solid #1a8a8a;background:rgba(26,138,138,0.08);flex-shrink:0;"></div>
              Today
            </div>
          </div>

        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- DAY DETAIL MODAL -->
<div id="dayModal"
     style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;"
     onclick="if(event.target===this)this.style.display='none'">
  <div style="background:#fff;border-radius:20px;width:100%;max-width:480px;max-height:calc(100vh - 40px);display:flex;flex-direction:column;box-shadow:0 20px 60px rgba(0,0,0,0.25);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <!-- Header -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);flex-shrink:0;">
      <div>
        <div id="dayModalDayName" style="font-size:0.65rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:var(--muted);"></div>
        <div id="dayModalTitle" style="font-size:0.95rem;font-weight:700;color:var(--ink-3);margin-top:1px;"></div>
      </div>
      <button onclick="document.getElementById('dayModal').style.display='none'" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <!-- Body -->
    <div id="dayModalBody" style="overflow-y:auto;display:flex;flex-direction:column;gap:10px;flex:1;padding:16px 18px;"></div>
  </div>
</div>

<style>
#dayModalBody::-webkit-scrollbar { width: 5px; }
#dayModalBody::-webkit-scrollbar-track { background: transparent; }
#dayModalBody::-webkit-scrollbar-thumb { background: #d1d5db; border-radius: 4px; }
#dayModalBody::-webkit-scrollbar-thumb:hover { background: #9ca3af; }
</style>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= time() ?>"></script>
<script>
const CAL_LOGS  = <?= json_encode($dayData,   JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const CAL_APPTS = <?= json_encode($apptByDay, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
const CAL_MONTH = <?= $calMonth ?>;
const CAL_YEAR  = <?= $calYear ?>;
const MONTH_NAMES = ['','January','February','March','April','May','June','July','August','September','October','November','December'];
const DAY_NAMES   = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];

function openDay(day) {
  const date = new Date(CAL_YEAR, CAL_MONTH - 1, day);
  const dayName = DAY_NAMES[date.getDay()].toUpperCase();
  const dateLabel = MONTH_NAMES[CAL_MONTH] + ' ' + day + ', ' + CAL_YEAR;

  const dayNameEl = document.getElementById('dayModalDayName');
  const titleEl   = document.getElementById('dayModalTitle');
  if (dayNameEl) dayNameEl.textContent = dayName;
  if (titleEl)   titleEl.textContent   = dateLabel;

  const body  = document.getElementById('dayModalBody');
  body.innerHTML = '';

  const logs  = CAL_LOGS[day]  || { status: 'none', logs: [] };
  const appts = CAL_APPTS[day] || [];

  // -- Medicine section --------------------------------------
  if (logs.status !== 'none' && logs.logs.length > 0) {
    const total  = logs.logs.length;
    const taken  = logs.logs.filter(l => l.dl_Status === 'taken').length;
    const missed = logs.logs.filter(l => l.dl_Status === 'missed').length;

    // Summary banner
    let sc = '#6b7280', sb = '#f3f4f6', st = 'No data';
    if (taken === total && total > 0)       { sc = '#16a34a'; sb = '#f0fdf4'; st = 'All medicines taken'; }
    else if (missed === total && total > 0) { sc = '#dc2626'; sb = '#fef2f2'; st = 'All doses missed'; }
    else if (total > 0)                     { sc = '#d97706'; sb = '#fffbf0'; st = taken + ' of ' + total + ' medicines taken'; }

    body.innerHTML += `<div style="background:${sb};border-radius:10px;padding:10px 14px;font-weight:800;color:${sc};font-family:'Nunito',sans-serif;text-align:center;font-size:0.9rem;margin-bottom:4px;">${st}</div>`;

    // Ticket-style medicine cards
    [...logs.logs]
      .sort((a, b) => (a.ms_ScheduledTime || '').localeCompare(b.ms_ScheduledTime || ''))
      .forEach(l => {
        const s = l.dl_Status || 'pending';
        let borderColor = '#94a3b8', bgColor = '#f8fafc', statusLabel = 'Pending', statusColor = '#64748b';
        if (s === 'taken')   { borderColor = '#22c55e'; bgColor = '#f0fdf4'; statusLabel = 'Taken';   statusColor = '#16a34a'; }
        if (s === 'missed')  { borderColor = '#ef4444'; bgColor = '#fef2f2'; statusLabel = 'Missed';  statusColor = '#dc2626'; }
        if (s === 'snoozed') { borderColor = '#f59e0b'; bgColor = '#fffbf0'; statusLabel = 'Snoozed'; statusColor = '#d97706'; }

        const raw = l.ms_ScheduledTime ? l.ms_ScheduledTime.substring(0, 5) : '';
        const timeFmt = raw ? (() => { const [hr, mn] = raw.split(':'); const n = parseInt(hr); return `${n > 12 ? n - 12 : n || 12}:${mn} ${n >= 12 ? 'PM' : 'AM'}`; })() : '';

        body.innerHTML += `
          <div style="background:${bgColor};border-radius:12px;border:1.5px solid #e5e7eb;padding:14px 16px;display:flex;align-items:center;gap:12px;">
            <div style="width:4px;height:100%;min-height:40px;border-radius:2px;background:${borderColor};flex-shrink:0;align-self:stretch;"></div>
            <div style="flex:1;min-width:0;">
              <div style="font-weight:800;color:var(--ink);font-family:'Nunito',sans-serif;font-size:0.95rem;">${l.mdn_Name || 'Medicine'}</div>
              <div style="display:flex;align-items:center;gap:8px;margin-top:3px;flex-wrap:wrap;">
                ${timeFmt ? `<span style="font-size:0.75rem;color:${statusColor};font-weight:700;">${timeFmt}</span>` : ''}
                ${l.mdn_Dosage ? `<span style="font-size:0.75rem;color:#94a3b8;font-weight:600;">${l.mdn_Dosage}</span>` : ''}
              </div>
              ${l.dl_MissReason ? `<div style="font-size:0.72rem;color:var(--red);margin-top:5px;padding:3px 8px;background:rgba(239,68,68,0.08);border-radius:6px;display:inline-block;">Reason: ${l.dl_MissReason}</div>` : ''}
            </div>
            <span style="font-size:0.68rem;font-weight:800;color:${statusColor};text-transform:uppercase;letter-spacing:0.5px;flex-shrink:0;background:${bgColor};border:1.5px solid ${borderColor}50;padding:4px 10px;border-radius:8px;">${statusLabel}</span>
          </div>`;
      });
  }

  // -- Appointments section ----------------------------------
  if (appts.length > 0) {
    if (logs.status !== 'none' && logs.logs.length > 0) {
      body.innerHTML += `<div style="height:2px;background:#e2e8f0;border-radius:2px;margin:12px 0;"></div>`;
    }

    appts.forEach(a => {
      const dt      = a.apm_DateTime || '';
      const isPast  = dt && new Date(dt) < new Date();
      const time    = dt ? new Date(dt).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' }) : '';
      const borderC = isPast ? '#94a3b8' : '#3b82f6';
      const bgC     = isPast ? '#f8fafc'  : '#eff6ff';
      const labelC  = isPast ? '#64748b'  : '#2563eb';

      body.innerHTML += `
        <div style="background:${bgC};border-radius:12px;border:1.5px solid #e5e7eb;padding:14px 16px;display:flex;align-items:center;gap:12px;">
          <div style="width:4px;min-height:40px;border-radius:2px;background:${borderC};flex-shrink:0;align-self:stretch;"></div>
          <div style="flex:1;min-width:0;">
            <div style="font-weight:800;color:var(--ink);font-family:'Nunito',sans-serif;font-size:0.95rem;">${a.apm_DoctorName || 'Doctor'}</div>
            <div style="display:flex;align-items:center;gap:8px;margin-top:3px;flex-wrap:wrap;">
              ${time ? `<span style="font-size:0.75rem;color:${labelC};font-weight:700;">${time}</span>` : ''}
              ${a.apm_Location ? `<span style="font-size:0.75rem;color:#94a3b8;font-weight:600;">${a.apm_Location}</span>` : ''}
            </div>
            ${a.apm_ClinicalNotes ? `<div style="font-size:0.72rem;color:#94a3b8;font-style:italic;margin-top:4px;">${a.apm_ClinicalNotes}</div>` : ''}
          </div>
          <span style="font-size:0.68rem;font-weight:800;color:${labelC};text-transform:uppercase;letter-spacing:0.5px;flex-shrink:0;background:${bgC};border:1.5px solid ${borderC}50;padding:4px 10px;border-radius:8px;">${isPast ? 'Done' : 'Upcoming'}</span>
        </div>`;
    });

    body.innerHTML += `
      <a href="index.php?page=manager&tab=appointments"
         style="display:flex;align-items:center;justify-content:center;gap:6px;padding:11px;border-radius:10px;background:var(--brand);color:#fff;font-family:'Nunito',sans-serif;font-size:0.82rem;font-weight:700;text-decoration:none;margin-top:4px;">
        Manage Appointments
      </a>`;
  }

  if (body.innerHTML === '') {
    body.innerHTML = `<div style="text-align:center;color:var(--muted);padding:32px 24px;font-family:'Nunito',sans-serif;font-weight:700;font-size:0.9rem;">No data for this day.</div>`;
  }

  document.getElementById('dayModal').style.display = 'flex';
}
</script>
</body>
</html>
