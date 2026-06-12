<?php $pageTitle = 'Appointments'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'appointments';
$managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');
$elderFull   = $elder ? trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')) : 'No Elder Linked';
$elderName   = htmlspecialchars($elderFull);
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
        </div>

        <?php if (!$elder): ?>
          <div class="flex-between mb-14">
            <div class="small text-muted">0 Upcoming · 0 Past</div>
            <button class="btn btn-brand" disabled style="opacity:0.4;cursor:not-allowed;pointer-events:none;">
              <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Appointment
            </button>
          </div>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-stethoscope"/></svg>
            <div class="h3">No appointments yet</div>
            <div class="small text-muted mt-6">
              <a href="index.php?page=manager&tab=profile" style="color:var(--brand);text-decoration:underline;text-underline-offset:3px;font-weight:700;">Link an elder</a> to schedule appointments here.
            </div>
          </div>
        <?php else: ?>

        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($upcoming) ?> Upcoming · <?= count($past) ?> Past</div>
          <button class="btn btn-brand" onclick="document.getElementById('addApptModal').classList.remove('hidden')">
            <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Appointment
          </button>
        </div>

        <?php if (empty($upcoming)): ?>
          <div class="card card-p" style="text-align:center;padding:40px;margin-bottom:18px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-calendar"/></svg>
            <div class="h3" style="margin-bottom:6px;">No upcoming appointments</div>
            <div class="small text-muted">Add one using the button above.</div>
          </div>
        <?php else: ?>

        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px;">
          <?php foreach ($upcoming as $a):
            $dt       = strtotime($a['apm_DateTime']);
            $today    = strtotime('today');
            $tomorrow = strtotime('tomorrow');
            $diffDays = (int)(($dt - $today) / 86400);

            if ($dt >= $today && $dt < $tomorrow) {
              $accentBg = '#fef2f2'; $accentBorder = '#ef4444'; $accentText = '#dc2626'; $timeColor = '#dc2626';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#dc2626;background:#fef2f2;border:1.5px solid #ef444440;padding:3px 10px;border-radius:var(--r-pill);">Today</span>';
              $topBar = '<div style="height:3px;background:linear-gradient(90deg,#ef4444,#f87171);"></div>';
            } elseif ($dt >= $tomorrow && $dt < $tomorrow + 86400) {
              $accentBg = '#F3F0FF'; $accentBorder = '#8B5CF6'; $accentText = '#6D28D9'; $timeColor = '#6D28D9';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#6D28D9;background:#F3F0FF;border:1.5px solid #8B5CF640;padding:3px 10px;border-radius:var(--r-pill);">Tomorrow</span>';
              $topBar = '<div style="height:3px;background:linear-gradient(90deg,#8B5CF6,#A78BFA);"></div>';
            } elseif ($diffDays <= 7) {
              $accentBg = '#eff6ff'; $accentBorder = '#3b82f6'; $accentText = '#1d4ed8'; $timeColor = 'var(--brand)';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#1d4ed8;background:#dbeafe;border:1.5px solid #3b82f640;padding:3px 10px;border-radius:var(--r-pill);">In '.$diffDays.' day'.($diffDays!==1?'s':'').'</span>';
              $topBar = '';
            } else {
              $accentBg = 'var(--canvas-2)'; $accentBorder = 'var(--rule-2)'; $accentText = 'var(--muted)'; $timeColor = 'var(--brand)';
              $badge = '';
              $topBar = '';
            }
          ?>
          <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);transition:box-shadow 0.2s;"
               onmouseenter="this.style.boxShadow='var(--shadow-sm)'" onmouseleave="this.style.boxShadow='var(--shadow-xs)'">
            <?= $topBar ?>
            <div style="display:flex;align-items:center;gap:16px;padding:16px 20px;">
              <!-- Date block -->
              <div style="background:<?= $accentBg ?>;border:1.5px solid <?= $accentBorder ?>30;border-radius:12px;padding:10px 14px;text-align:center;min-width:58px;flex-shrink:0;">
                <div style="font-size:0.65rem;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;color:<?= $accentText ?>;"><?= date('M', $dt) ?></div>
                <div style="font-size:1.8rem;font-weight:900;line-height:1;color:<?= $accentText ?>;font-family:'DM Mono',monospace;"><?= date('j', $dt) ?></div>
                <div style="font-size:0.62rem;font-weight:700;color:<?= $accentText ?>;margin-top:2px;opacity:0.75;"><?= date('Y', $dt) ?></div>
              </div>
              <!-- Info -->
              <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px;flex-wrap:wrap;">
                  <div style="font-size:1rem;font-weight:800;color:var(--ink);"><?= htmlspecialchars($a['apm_DoctorName']) ?></div>
                  <?= $badge ?>
                </div>
                <div style="font-size:0.82rem;font-weight:700;color:<?= $timeColor ?>;"><?= date('g:i A', $dt) ?></div>
                <?php if ($a['apm_Location']): ?>
                <div style="font-size:0.78rem;color:var(--muted);margin-top:3px;display:flex;align-items:center;gap:4px;">
                  <svg class="icon icon-sm" style="flex-shrink:0;color:var(--muted-2);"><use href="#icon-map-pin"/></svg>
                  <?= htmlspecialchars($a['apm_Location']) ?>
                </div>
                <?php endif; ?>
                <?php if ($a['apm_ClinicalNotes']): ?>
                <div style="font-size:0.75rem;color:var(--muted);margin-top:4px;font-style:italic;"><?= htmlspecialchars($a['apm_ClinicalNotes']) ?></div>
                <?php endif; ?>
              </div>
              <!-- Actions -->
              <div style="display:flex;gap:6px;align-items:center;flex-shrink:0;">
                <button class="btn btn-icon-hover btn-sm" onclick='openEditApptModal(<?= json_encode([
                  "id"       => $a["apm_id"],
                  "doctor"   => $a["apm_DoctorName"],
                  "date"     => date("Y-m-d", $dt),
                  "time"     => date("H:i", $dt),
                  "location" => $a["apm_Location"],
                  "notes"    => $a["apm_ClinicalNotes"],
                ], JSON_HEX_APOS) ?>)'>
                  <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
                </button>
                <form method="POST" action="index.php?page=manager&tab=appointments" onsubmit="event.preventDefault(); showConfirmModal('Remove Appointment', 'Delete this appointment?', () => this.submit());">
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="id" value="<?= $a['apm_id'] ?>">
                  <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                    <svg class="icon icon-sm"><use href="#icon-trash"/></svg><span>Remove</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php if (!empty($past)): ?>
        <div class="flex-between mb-14">
          <div class="h3" style="display:flex;align-items:center;gap:6px;">
            <svg class="icon icon-sm" style="color:var(--muted);"><use href="#icon-file-text"/></svg>
            Past Visits
          </div>
          <span class="badge badge-neutral"><?= count($past) ?> records</span>
        </div>
        <div style="display:flex;flex-direction:column;gap:12px;">
          <?php foreach ($past as $i => $a):
            $dt = strtotime($a['apm_DateTime']);
          ?>
          <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);">
            <div style="display:flex;align-items:center;gap:16px;padding:16px 20px;">
              <div style="background:var(--canvas-2);border:1.5px solid var(--rule);border-radius:12px;padding:10px 14px;text-align:center;min-width:58px;flex-shrink:0;opacity:0.5;">
                <div style="font-size:0.65rem;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;color:var(--muted);"><?= date('M', $dt) ?></div>
                <div style="font-size:1.8rem;font-weight:900;line-height:1;color:var(--ink-2);font-family:'DM Mono',monospace;"><?= date('j', $dt) ?></div>
                <div style="font-size:0.62rem;font-weight:700;color:var(--muted);margin-top:2px;"><?= date('Y', $dt) ?></div>
              </div>
              <div style="flex:1;min-width:0;opacity:0.5;">
                <div style="font-size:1rem;font-weight:800;color:var(--ink);margin-bottom:5px;"><?= htmlspecialchars($a['apm_DoctorName']) ?></div>
                <div style="font-size:0.82rem;font-weight:700;color:var(--muted);"><?= date('g:i A', $dt) ?></div>
                <?php if ($a['apm_Location']): ?>
                <div style="font-size:0.78rem;color:var(--muted);margin-top:3px;display:flex;align-items:center;gap:4px;">
                  <svg class="icon icon-sm" style="flex-shrink:0;color:var(--muted-2);"><use href="#icon-map-pin"/></svg>
                  <?= htmlspecialchars($a['apm_Location']) ?>
                </div>
                <?php endif; ?>
                <?php if ($a['apm_ClinicalNotes']): ?>
                <div style="font-size:0.75rem;color:var(--muted);margin-top:4px;font-style:italic;"><?= htmlspecialchars($a['apm_ClinicalNotes']) ?></div>
                <?php endif; ?>
              </div>
              <div style="flex-shrink:0;">
                <form method="POST" action="index.php?page=manager&tab=appointments" onsubmit="event.preventDefault(); showConfirmModal('Delete Record', 'Delete this past appointment record?', () => this.submit());">
                  <input type="hidden" name="_action" value="delete">
                  <input type="hidden" name="id" value="<?= $a['apm_id'] ?>">
                  <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                    <svg class="icon icon-sm"><use href="#icon-trash"/></svg><span>Remove</span>
                  </button>
                </form>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="overlay hidden" id="addApptModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Add Appointment</span>
      <button type="button" class="modal-close" onclick="document.getElementById('addApptModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=appointments" data-guard>
      <input type="hidden" name="_action" value="add">
      <input type="hidden" name="datetime" id="addApptCombined">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor Name <span class="req">*</span></label><input class="form-control" name="doctor_name" placeholder="e.g., Dr. Maria Santos" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Date <span class="req">*</span></label><input class="form-control" type="date" id="addApptDate" required></div>
          <div class="form-group"><label class="form-label">Time <span class="req">*</span></label><input class="form-control" type="time" id="addApptTime" required></div>
        </div>
        <div class="form-group"><label class="form-label">Location / Clinic <span class="req">*</span></label><input class="form-control" name="location" placeholder="e.g., Heart Center, Cebu City" required></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="4" placeholder="e.g., Bring previous lab results" style="min-height:90px;"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addApptModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Appointment</button>
      </div>
    </form>
  </div>
</div>

<div class="overlay hidden" id="editApptModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Appointment</span>
      <button type="button" class="modal-close" onclick="document.getElementById('editApptModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=appointments" data-guard>
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id" id="editApptId">
      <input type="hidden" name="datetime" id="editApptCombined">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor Name <span class="req">*</span></label><input class="form-control" name="doctor_name" id="editApptDoctor" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Date <span class="req">*</span></label><input class="form-control" type="date" id="editApptDate" required></div>
          <div class="form-group"><label class="form-label">Time <span class="req">*</span></label><input class="form-control" type="time" id="editApptTime" required></div>
        </div>
        <div class="form-group"><label class="form-label">Location / Clinic <span class="req">*</span></label><input class="form-control" name="location" id="editApptLocation" required></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Notes</label><textarea class="form-control" name="notes" id="editApptNotes" rows="4" style="min-height:90px;"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editApptModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
document.querySelectorAll('#addApptModal form, #editApptModal form').forEach(form => {
  form.addEventListener('submit', function() {
    const isAdd = this.closest('#addApptModal');
    const dateEl = isAdd ? document.getElementById('addApptDate') : document.getElementById('editApptDate');
    const timeEl = isAdd ? document.getElementById('addApptTime') : document.getElementById('editApptTime');
    const combEl = isAdd ? document.getElementById('addApptCombined') : document.getElementById('editApptCombined');
    if (dateEl.value && timeEl.value) combEl.value = dateEl.value + 'T' + timeEl.value;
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
</script></body></html>
