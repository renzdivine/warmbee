<?php $pageTitle = 'Appointments'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'appointments'; ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">

        <div class="page-title-bar">
          <div class="h2">Appointments</div>
        </div>

        <?php if (empty($upcoming)): ?>
          <?php if (!empty($self_managed)): ?>
          <div class="flex-between mb-14">
            <div class="small text-muted">0 Upcoming</div>
            <button class="btn" style="background:var(--bee);color:#fff;" onclick="document.getElementById('addApptModalElder').classList.remove('hidden')"><svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Appointment</button>
          </div>
          <?php endif; ?>
          <div class="card card-p" style="text-align:center;padding:40px;margin-bottom:20px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-stethoscope"/></svg>
            <div class="h3" style="margin-bottom:6px;">No upcoming appointments</div>
            <div class="small text-muted"><?= !empty($self_managed) ? 'Add an appointment to get started.' : 'Your caregiver will add them here.' ?></div>
          </div>
        <?php else: ?>
        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($upcoming) ?> Upcoming</div>
          <?php if (!empty($self_managed)): ?>
          <button class="btn" style="background:var(--bee);color:#fff;" onclick="document.getElementById('addApptModalElder').classList.remove('hidden')"><svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Appointment</button>
          <?php endif; ?>
        </div>

        <div style="display:flex;flex-direction:column;gap:12px;margin-bottom:28px;">
          <?php foreach ($upcoming as $a):
            $apptDate   = $a['apm_DateTime'] ?? '';
            $doctorName = $a['apm_DoctorName'] ?? 'Doctor';
            $location   = $a['apm_Location'] ?? '';
            $notes      = $a['apm_ClinicalNotes'] ?? '';
            $dt         = $apptDate ? strtotime($apptDate) : 0;
            $today      = strtotime('today');
            $tomorrow   = strtotime('tomorrow');
            $diffDays   = $dt ? (int)(($dt - $today) / 86400) : 99;

            if ($dt && $dt >= $today && $dt < $tomorrow) {
              $accentBg = '#fef2f2'; $accentBorder = '#ef4444'; $accentText = '#dc2626'; $timeColor = '#dc2626';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#dc2626;background:#fef2f2;border:1.5px solid #ef444440;padding:3px 10px;border-radius:99px;">Today</span>';
              $topBar = '<div style="height:3px;background:linear-gradient(90deg,#ef4444,#f87171);"></div>';
            } elseif ($dt && $dt >= $tomorrow && $dt < $tomorrow + 86400) {
              $accentBg = '#F3F0FF'; $accentBorder = '#8B5CF6'; $accentText = '#6D28D9'; $timeColor = '#6D28D9';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#6D28D9;background:#F3F0FF;border:1.5px solid #8B5CF640;padding:3px 10px;border-radius:99px;">Tomorrow</span>';
              $topBar = '<div style="height:3px;background:linear-gradient(90deg,#8B5CF6,#A78BFA);"></div>';
            } elseif ($diffDays <= 7) {
              $accentBg = '#eff6ff'; $accentBorder = '#3b82f6'; $accentText = '#1d4ed8'; $timeColor = 'var(--brand)';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#1d4ed8;background:#dbeafe;border:1.5px solid #3b82f640;padding:3px 10px;border-radius:99px;">In '.$diffDays.' day'.($diffDays!==1?'s':'').'</span>';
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
            <div style="display:flex;align-items:center;gap:14px;padding:16px 18px;">
              <div style="background:<?= $accentBg ?>;border:1.5px solid <?= $accentBorder ?>30;border-radius:12px;padding:10px 12px;text-align:center;min-width:56px;flex-shrink:0;">
                <div style="font-size:0.62rem;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;color:<?= $accentText ?>;"><?= $dt ? date('M', $dt) : '' ?></div>
                <div style="font-size:1.8rem;font-weight:900;line-height:1;color:<?= $accentText ?>;font-family:'DM Mono',monospace;"><?= $dt ? date('j', $dt) : '' ?></div>
                <div style="font-size:0.62rem;font-weight:700;color:<?= $accentText ?>;margin-top:2px;opacity:0.75;"><?= $dt ? date('Y', $dt) : '' ?></div>
              </div>
              <div style="flex:1;min-width:0;">
                <div style="display:flex;align-items:center;gap:8px;margin-bottom:5px;flex-wrap:wrap;">
                  <div style="font-size:1rem;font-weight:800;color:var(--ink);"><?= htmlspecialchars($doctorName) ?></div>
                  <?= $badge ?>
                </div>
                <div style="font-size:0.82rem;font-weight:700;color:<?= $timeColor ?>;"><?= $dt ? date('g:i A', $dt) : '' ?></div>
                <?php if ($location): ?>
                <div style="font-size:0.78rem;color:var(--muted);margin-top:3px;display:flex;align-items:center;gap:4px;">
                  <svg class="icon icon-sm" style="flex-shrink:0;color:var(--muted-2);"><use href="#icon-map-pin"/></svg>
                  <?= htmlspecialchars($location) ?>
                </div>
                <?php endif; ?>
                <?php if ($notes): ?>
                <div style="font-size:0.75rem;color:var(--muted);margin-top:4px;font-style:italic;"><?= htmlspecialchars($notes) ?></div>
                <?php endif; ?>
              </div>
              <?php if (!empty($self_managed)): ?>
              <div style="display:flex;gap:6px;align-items:center;flex-shrink:0;">
                <button class="btn btn-icon-hover btn-sm" onclick='openEditApptElder(<?= json_encode(["id"=>$a["apm_id"],"doctor"=>$doctorName,"date"=>$dt?date("Y-m-d",$dt):"","time"=>$dt?date("H:i",$dt):"","location"=>$location,"notes"=>$notes], JSON_HEX_APOS) ?>)'>
                  <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
                </button>
                <form method="POST" action="index.php?page=elder&tab=appointments" style="display:inline;" onsubmit="event.preventDefault(); showConfirmModal('Remove Appointment', 'Delete this appointment?', () => this.submit());">
                  <input type="hidden" name="_action" value="delete_apt">
                  <input type="hidden" name="id" value="<?= $a['apm_id'] ?>">
                  <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                    <svg class="icon icon-sm"><use href="#icon-trash"/></svg><span>Remove</span>
                  </button>
                </form>
              </div>
              <?php endif; ?>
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
            $apptDate   = $a['apm_DateTime'] ?? '';
            $doctorName = $a['apm_DoctorName'] ?? 'Doctor';
            $notes      = $a['apm_ClinicalNotes'] ?? '';
            $dt         = $apptDate ? strtotime($apptDate) : 0;
          ?>
          <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);">
            <div style="display:flex;align-items:center;gap:16px;padding:16px 18px;">
              <div style="background:var(--canvas-2);border:1.5px solid var(--rule);border-radius:12px;padding:10px 12px;text-align:center;min-width:56px;flex-shrink:0;opacity:0.5;">
                <div style="font-size:0.62rem;font-weight:800;text-transform:uppercase;letter-spacing:0.8px;color:var(--muted);"><?= $dt ? date('M', $dt) : '' ?></div>
                <div style="font-size:1.8rem;font-weight:900;line-height:1;color:var(--ink-2);font-family:'DM Mono',monospace;"><?= $dt ? date('j', $dt) : '' ?></div>
                <div style="font-size:0.62rem;font-weight:700;color:var(--muted);margin-top:2px;"><?= $dt ? date('Y', $dt) : '' ?></div>
              </div>
              <div style="flex:1;min-width:0;opacity:0.5;">
                <div style="font-size:1rem;font-weight:800;color:var(--ink);margin-bottom:5px;"><?= htmlspecialchars($doctorName) ?></div>
                <div style="font-size:0.82rem;font-weight:700;color:var(--muted);"><?= $dt ? date('g:i A', $dt) : '' ?></div>
                <?php if (!empty($a['apm_Location'])): ?>
                <div style="font-size:0.78rem;color:var(--muted);margin-top:3px;display:flex;align-items:center;gap:4px;">
                  <svg class="icon icon-sm" style="flex-shrink:0;color:var(--muted-2);"><use href="#icon-map-pin"/></svg>
                  <?= htmlspecialchars($a['apm_Location']) ?>
                </div>
                <?php endif; ?>
                <?php if ($notes): ?>
                <div style="font-size:0.75rem;color:var(--muted);margin-top:4px;font-style:italic;"><?= htmlspecialchars($notes) ?></div>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>

      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>

<?php if (!empty($self_managed)): ?>
<!-- Add Appointment Modal for self-managed elders -->
<div class="overlay hidden" id="addApptModalElder">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Add Appointment</span>
      <button type="button" class="modal-close" onclick="document.getElementById('addApptModalElder').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=appointments" data-guard>
      <input type="hidden" name="_action" value="add_apt">
      <input type="hidden" name="datetime" id="addApptCombinedElder">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor Name <span class="req">*</span></label><input class="form-control" name="doctor_name" placeholder="e.g., Dr. Maria Santos" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Date <span class="req">*</span></label><input class="form-control" type="date" id="addApptDateElder" required></div>
          <div class="form-group"><label class="form-label">Time <span class="req">*</span></label><input class="form-control" type="time" id="addApptTimeElder" required></div>
        </div>
        <div class="form-group"><label class="form-label">Location / Clinic <span class="req">*</span></label><input class="form-control" name="location" placeholder="e.g., Heart Center, Cebu City" required></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="3" placeholder="e.g., Bring previous lab results"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addApptModalElder').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn" style="background:var(--bee);color:#fff;">Save Appointment</button>
      </div>
    </form>
  </div>
</div>
<!-- Edit Appointment Modal -->
<div class="overlay hidden" id="editApptModalElder">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Appointment</span>
      <button type="button" class="modal-close" onclick="document.getElementById('editApptModalElder').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=appointments" data-guard>
      <input type="hidden" name="_action" value="edit_apt">
      <input type="hidden" name="id" id="editApptIdElder">
      <input type="hidden" name="datetime" id="editApptCombinedElder">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor Name <span class="req">*</span></label><input class="form-control" name="doctor_name" id="editApptDoctorElder" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Date <span class="req">*</span></label><input class="form-control" type="date" id="editApptDateElder" required></div>
          <div class="form-group"><label class="form-label">Time <span class="req">*</span></label><input class="form-control" type="time" id="editApptTimeElder" required></div>
        </div>
        <div class="form-group"><label class="form-label">Location / Clinic <span class="req">*</span></label><input class="form-control" name="location" id="editApptLocationElder" required></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Notes</label><textarea class="form-control" name="notes" id="editApptNotesElder" rows="3"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editApptModalElder').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn" style="background:var(--bee);color:#fff;">Save Changes</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
<?php if (!empty($self_managed)): ?>
document.querySelector('#addApptModalElder form')?.addEventListener('submit', function() {
  var d = document.getElementById('addApptDateElder').value;
  var t = document.getElementById('addApptTimeElder').value;
  if (d && t) document.getElementById('addApptCombinedElder').value = d + 'T' + t;
});
document.querySelector('#editApptModalElder form')?.addEventListener('submit', function() {
  var d = document.getElementById('editApptDateElder').value;
  var t = document.getElementById('editApptTimeElder').value;
  if (d && t) document.getElementById('editApptCombinedElder').value = d + 'T' + t;
});
function openEditApptElder(a) {
  document.getElementById('editApptIdElder').value = a.id;
  document.getElementById('editApptDoctorElder').value = a.doctor;
  document.getElementById('editApptDateElder').value = a.date || '';
  document.getElementById('editApptTimeElder').value = a.time || '';
  document.getElementById('editApptLocationElder').value = a.location || '';
  document.getElementById('editApptNotesElder').value = a.notes || '';
  document.getElementById('editApptModalElder').classList.remove('hidden');
}
<?php endif; ?>
</script>
</body></html>
