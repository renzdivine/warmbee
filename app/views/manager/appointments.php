<?php $pageTitle = 'Appointments'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'appointments';
$managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');
$elderFull   = $elder ? trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')) : 'No Elder Linked';
$elderName   = htmlspecialchars($elderFull);

// Calendar data
$calMonth = isset($_GET['cal_m']) ? (int)$_GET['cal_m'] : (int)date('n');
$calYear  = isset($_GET['cal_y']) ? (int)$_GET['cal_y'] : (int)date('Y');
if ($calMonth < 1)  { $calMonth = 12; $calYear--; }
if ($calMonth > 12) { $calMonth = 1;  $calYear++; }
$firstDow    = (int)date('w', mktime(0,0,0,$calMonth,1,$calYear));
$daysInMonth = (int)date('t', mktime(0,0,0,$calMonth,1,$calYear));
$monthLabel  = date('F Y', mktime(0,0,0,$calMonth,1,$calYear));
$prevM = $calMonth - 1; $prevY = $calYear;
$nextM = $calMonth + 1; $nextY = $calYear;
if ($prevM < 1)  { $prevM = 12; $prevY--; }
if ($nextM > 12) { $nextM = 1;  $nextY++; }

// Map appointments to days — track upcoming vs past separately
$apptDays = [];
$upcomingIds = array_column($upcoming ?? [], 'apm_id');
$allAppts = array_merge($upcoming ?? [], $past ?? []);
foreach ($allAppts as $a) {
    $dt = $a['apm_DateTime'] ?? '';
    if ($dt) {
        $aMonth = (int)date('n', strtotime($dt));
        $aYear  = (int)date('Y', strtotime($dt));
        $aDay   = (int)date('j', strtotime($dt));
        if ($aMonth === $calMonth && $aYear === $calYear) {
            $isUpcoming = in_array($a['apm_id'], $upcomingIds);
            if (!isset($apptDays[$aDay])) $apptDays[$aDay] = ['has_upcoming' => false, 'has_past' => false, 'items' => []];
            if ($isUpcoming) $apptDays[$aDay]['has_upcoming'] = true;
            else             $apptDays[$aDay]['has_past']     = true;
            $apptDays[$aDay]['items'][] = [
                'doctor'   => $a['apm_DoctorName'] ?? '',
                'time'     => date('g:i A', strtotime($dt)),
                'location' => $a['apm_Location'] ?? '',
                'status'   => $isUpcoming ? 'upcoming' : 'done',
            ];
        }
    }
}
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
          <div class="h2">Appointments</div>
          <div class="small text-muted mt-6">Manage upcoming doctor visits for <?= $elderName ?></div>
        </div>
        <?php if (!$elder): ?>
          <div class="alert alert-warn mb-14">
            <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-alert-triangle"/></svg>
            <div>No elder linked to your account. Link an elder first to manage appointments.</div>
          </div>
        <?php else: ?>

        <!-- Calendar Grid -->
        <div class="card" style="margin-bottom:20px;overflow:hidden;">
          <div style="display:flex;align-items:center;justify-content:space-between;padding:18px 24px;background:linear-gradient(135deg, var(--brand) 0%, var(--brand-dd) 100%);color:#fff;">
            <a href="index.php?page=manager&tab=appointments&cal_m=<?= $prevM ?>&cal_y=<?= $prevY ?>" style="color:#fff;text-decoration:none;padding:6px 12px;border-radius:var(--r-md);background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);font-weight:700;font-size:0.85rem;transition:background 0.2s;">&larr; Prev</a>
            <div style="text-align:center;">
              <div style="font-size:1.2rem;font-weight:900;letter-spacing:-0.3px;"><?= $monthLabel ?></div>
              <div style="font-size:0.68rem;opacity:0.7;font-weight:600;"><?= count($upcoming ?? []) ?> upcoming</div>
            </div>
            <a href="index.php?page=manager&tab=appointments&cal_m=<?= $nextM ?>&cal_y=<?= $nextY ?>" style="color:#fff;text-decoration:none;padding:6px 12px;border-radius:var(--r-md);background:rgba(255,255,255,0.15);border:1px solid rgba(255,255,255,0.2);font-weight:700;font-size:0.85rem;transition:background 0.2s;">Next &rarr;</a>
          </div>
          <div style="padding:12px 16px;">
            <div class="cal-grid">
              <?php foreach (['Sun','Mon','Tue','Wed','Thu','Fri','Sat'] as $d): ?>
                <div class="cal-head"><?= $d ?></div>
              <?php endforeach; ?>
              <?php for ($i = 0; $i < $firstDow; $i++): ?>
                <div class="cal-day cal-empty"></div>
              <?php endfor; ?>
              <?php for ($day = 1; $day <= $daysInMonth; $day++):
                $isToday = ($day === (int)date('j') && $calMonth === (int)date('n') && $calYear === (int)date('Y'));
                $hasAppt = isset($apptDays[$day]);
                $cls = 'cal-day';
                if ($isToday)  $cls .= ' cal-today';
                if ($hasAppt)  $cls .= ' cal-has-appt';
                $dotHtml = '';
                $tooltip = '';
                if ($hasAppt) {
                  if ($apptDays[$day]['has_upcoming']) {
                    $dotHtml = '<span class="cal-dot" style="background:var(--green);" title="Upcoming appointment"></span>';
                  } elseif ($apptDays[$day]['has_past']) {
                    $dotHtml = '<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--green)" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;bottom:3px;right:3px;" title="Completed appointment"><polyline points="20 6 9 17 4 12"/></svg>';
                  }
                  $tooltipLines = [];
                  foreach ($apptDays[$day]['items'] as $item) {
                    $statusLabel = $item['status'] === 'upcoming' ? '🟢' : '✓';
                    $line = $statusLabel . ' ' . $item['time'] . ' - ' . $item['doctor'];
                    if ($item['location']) $line .= ' @ ' . $item['location'];
                    $tooltipLines[] = $line;
                  }
                  $tooltip = implode("\n", $tooltipLines);
                }
              ?>
                <div class="<?= $cls ?>" <?php if ($tooltip): ?>data-tooltip="<?= htmlspecialchars($tooltip) ?>"<?php endif; ?>>
                  <span class="cal-day-num"><?= $day ?></span>
                  <?= $dotHtml ?>
                </div>
              <?php endfor; ?>
            </div>
          </div>
        </div>

        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($upcoming) ?> upcoming · <?= count($past) ?> past</div>
          <button class="btn btn-brand" onclick="document.getElementById('addApptModal').classList.remove('hidden')">
            <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Appointment
          </button>
        </div>
        <?php if (empty($upcoming)): ?>
          <div class="card card-p" style="text-align:center;padding:32px;margin-bottom:18px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:10px;"><use href="#icon-calendar"/></svg>
            <div class="small text-muted">No upcoming appointments.</div>
          </div>
        <?php else: ?>
        <?php foreach ($upcoming as $a): ?>
        <div class="appt-item" style="margin-bottom:12px;">
          <div class="appt-date">
            <div class="appt-month"><?= date('M', strtotime($a['apm_DateTime'])) ?></div>
            <div class="appt-day"><?= date('j', strtotime($a['apm_DateTime'])) ?></div>
          </div>
          <div style="flex:1;">
            <div class="h3"><?= htmlspecialchars($a['apm_DoctorName']) ?></div>
            <div class="small text-muted"><?= date('g:i A', strtotime($a['apm_DateTime'])) ?></div>
            <?php if ($a['apm_Location']): ?><div class="tiny text-muted mt-6"><svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> <?= htmlspecialchars($a['apm_Location']) ?></div><?php endif; ?>
            <?php if ($a['apm_ClinicalNotes']): ?><div class="tiny text-muted mt-6" style="font-style:italic;"><?= htmlspecialchars($a['apm_ClinicalNotes']) ?></div><?php endif; ?>
          </div>
          <div style="display:flex;gap:6px;align-items:center;">
            <button class="btn btn-icon-hover btn-sm" onclick='openEditApptModal(<?= json_encode([
              "id"       => $a["apm_id"],
              "doctor"   => $a["apm_DoctorName"],
              "date"     => date("Y-m-d", strtotime($a["apm_DateTime"])),
              "time"     => date("H:i", strtotime($a["apm_DateTime"])),
              "location" => $a["apm_Location"],
              "notes"    => $a["apm_ClinicalNotes"],
            ], JSON_HEX_APOS) ?>)'>
              <svg class="icon icon-sm"><use href="#icon-edit"/></svg>
              <span>Edit</span>
            </button>
            <form method="POST" action="index.php?page=manager&tab=appointments" onsubmit="event.preventDefault(); showConfirmModal('Remove Appointment', 'Delete this appointment?', () => this.submit());">
              <input type="hidden" name="_action" value="delete">
              <input type="hidden" name="id" value="<?= $a['apm_id'] ?>">
              <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                <svg class="icon icon-sm"><use href="#icon-trash"/></svg>
                <span>Remove</span>
              </button>
            </form>
          </div>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
        <?php if (!empty($past)): ?>
        <div class="divider" style="margin:24px 0;"></div>
        <div class="flex-between mb-14"><div class="h3">Past Appointments &amp; Notes</div><span class="badge badge-neutral"><?= count($past) ?> records</span></div>
        <div class="card">
          <div style="padding:0;">
            <?php foreach ($past as $i => $a): ?>
            <div style="display:flex;align-items:flex-start;gap:14px;padding:14px 20px;<?= $i < count($past)-1 ? 'border-bottom:1.5px solid var(--rule);' : '' ?>">
              <div style="background:var(--canvas-2);color:var(--muted);border-radius:var(--r-md);padding:8px 12px;text-align:center;flex-shrink:0;min-width:52px;">
                <div class="tiny fw-800" style="text-transform:uppercase;"><?= date('M', strtotime($a['apm_DateTime'])) ?></div>
                <div style="font-size:1.3rem;font-weight:900;line-height:1;font-family:'DM Mono',monospace;"><?= date('j', strtotime($a['apm_DateTime'])) ?></div>
              </div>
              <div style="flex:1;">
                <div class="small fw-700"><?= htmlspecialchars($a['apm_DoctorName']) ?></div>
                <div class="tiny text-muted mt-6"><?= date('g:i A', strtotime($a['apm_DateTime'])) ?><?= $a['apm_Location'] ? ' · ' . htmlspecialchars($a['apm_Location']) : '' ?></div>
                <?php if ($a['apm_ClinicalNotes']): ?>
                <div class="tiny text-muted mt-6" style="font-style:italic;">Notes: <?= htmlspecialchars($a['apm_ClinicalNotes']) ?></div>
                <?php endif; ?>
              </div>
              <div style="display:flex;align-items:center;gap:8px;">
                <span class="badge badge-neutral">Done</span>
                <form method="POST" action="index.php?page=manager&tab=appointments" onsubmit="event.preventDefault(); showConfirmModal('Delete Record', 'Delete this past appointment record?', () => this.submit());">
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="id" value="<?= $a['apm_id'] ?>">
                  <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                    <svg class="icon icon-sm"><use href="#icon-trash"/></svg>
                  </button>
                </form>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<!-- Add Appointment Modal -->
<div class="overlay hidden" id="addApptModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Add Appointment</span>
      <button class="modal-close" onclick="document.getElementById('addApptModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=appointments">
      <input type="hidden" name="_action" value="add">
      <input type="hidden" name="datetime" id="addApptCombined">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor Name</label><input class="form-control" name="doctor_name" placeholder="e.g., Dr. Maria Santos" required></div>
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Date</label>
            <input class="form-control" type="date" id="addApptDate" required>
          </div>
          <div class="form-group">
            <label class="form-label">Time</label>
            <input class="form-control" type="time" id="addApptTime" required>
          </div>
        </div>
        <div class="form-group"><label class="form-label">Location / Clinic</label><input class="form-control" name="location" placeholder="e.g., Heart Center, Cebu City"></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Clinical Notes (optional)</label><textarea class="form-control" name="notes" rows="3" placeholder="Any notes about the appointment..."></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addApptModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Appointment</button>
      </div>
    </form>
  </div>
</div>

<!-- Edit Appointment Modal -->
<div class="overlay hidden" id="editApptModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Appointment</span>
      <button class="modal-close" onclick="document.getElementById('editApptModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=appointments">
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id" id="editApptId">
      <input type="hidden" name="datetime" id="editApptCombined">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor Name</label><input class="form-control" name="doctor_name" id="editApptDoctor" required></div>
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Date</label>
            <input class="form-control" type="date" id="editApptDate" required>
          </div>
          <div class="form-group">
            <label class="form-label">Time</label>
            <input class="form-control" type="time" id="editApptTime" required>
          </div>
        </div>
        <div class="form-group"><label class="form-label">Location / Clinic</label><input class="form-control" name="location" id="editApptLocation"></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Clinical Notes</label><textarea class="form-control" name="notes" id="editApptNotes" rows="3"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editApptModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>

<style>
[data-tooltip] { position: relative; cursor: pointer; }
[data-tooltip]:hover::after {
  content: attr(data-tooltip);
  position: absolute;
  bottom: calc(100% + 8px);
  left: 50%;
  transform: translateX(-50%);
  background: rgba(15,25,35,0.95);
  color: #fff;
  padding: 8px 12px;
  border-radius: 8px;
  font-size: 0.75rem;
  font-weight: 600;
  white-space: pre-line;
  z-index: 1000;
  box-shadow: 0 4px 12px rgba(0,0,0,0.25);
  pointer-events: none;
  min-width: 180px;
  text-align: left;
  line-height: 1.6;
}
[data-tooltip]:hover::before {
  content: '';
  position: absolute;
  bottom: calc(100% + 2px);
  left: 50%;
  transform: translateX(-50%);
  border: 6px solid transparent;
  border-top-color: rgba(15,25,35,0.95);
  z-index: 1000;
  pointer-events: none;
}
</style>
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
// Combine separate date+time into hidden datetime field before submit
document.querySelectorAll('#addApptModal form, #editApptModal form').forEach(form => {
  form.addEventListener('submit', function(e) {
    const isAdd = this.closest('#addApptModal');
    const dateEl = isAdd ? document.getElementById('addApptDate') : document.getElementById('editApptDate');
    const timeEl = isAdd ? document.getElementById('addApptTime') : document.getElementById('editApptTime');
    const combEl = isAdd ? document.getElementById('addApptCombined') : document.getElementById('editApptCombined');
    if (dateEl.value && timeEl.value) {
      combEl.value = dateEl.value + 'T' + timeEl.value;
    }
  });
});

function openEditApptModal(a) {
  document.getElementById('editApptId').value       = a.id;
  document.getElementById('editApptDoctor').value   = a.doctor;
  document.getElementById('editApptDate').value     = a.date || '';
  document.getElementById('editApptTime').value     = a.time || '';
  document.getElementById('editApptLocation').value = a.location || '';
  document.getElementById('editApptNotes').value    = a.notes || '';
  document.getElementById('editApptModal').classList.remove('hidden');
}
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
</script>
</body></html>
