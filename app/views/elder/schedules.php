<?php $pageTitle = 'Medicines'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'schedules'; ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">
        <div class="page-title-bar">
          <div class="h2">Medicines</div>
        </div>

        <?php if (empty($medicines)): ?>
          <?php if (!empty($self_managed)): ?>
          <div class="flex-between mb-14">
            <div class="small text-muted">0 Medicines</div>
            <button class="btn" style="background:var(--bee);color:#fff;" onclick="document.getElementById('addMedModal').classList.remove('hidden')"><svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Medicine</button>
          </div>
          <?php endif; ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-pill"/></svg>
            <div class="h3">No medicines yet</div>
            <div class="small text-muted mt-6"><?= !empty($self_managed) ? 'Add a medicine to get started.' : 'Your caregiver will add medicines here.' ?></div>
          </div>
        <?php else: ?>
        <?php $allDays = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']; ?>
        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($medicines) ?> Medicine<?= count($medicines) !== 1 ? 's' : '' ?></div>
          <?php if (!empty($self_managed)): ?>
          <button class="btn" style="background:var(--bee);color:#fff;" onclick="document.getElementById('addMedModal').classList.remove('hidden')"><svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Medicine</button>
          <?php endif; ?>
        </div>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th style="text-align:left;padding-left:20px;">Medicine</th>
                <th style="text-align:center;">Schedule</th>
                <th style="text-align:center;">Days</th>
                <th style="text-align:center;">Stock</th>
                <th style="text-align:center;">Status</th>
                <?php if (!empty($self_managed)): ?><th style="text-align:center;width:140px;">Actions</th><?php endif; ?>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($medicines as $m):
                $stock      = (int)($m['stock'] ?? 0);
                $isActive   = (int)($m['is_active'] ?? 1);
                $schedTime  = $m['scheduled_time'] ?? '';
                $name       = $m['name'] ?? 'Unknown';
                $dosage     = $m['dosage'] ?? '';
                $notes      = $m['notes'] ?? '';
                $photo      = $m['photo_url'] ?? '';
                $daysStr    = $m['days_of_week'] ?? 'Mon,Tue,Wed,Thu,Fri,Sat,Sun';
                $days       = array_map('trim', explode(',', $daysStr));
                $stockColor = $stock <= 10 ? 'var(--red)' : ($stock <= 15 ? 'var(--amber)' : 'var(--green)');
                $stockBg    = $stock <= 10 ? 'var(--red-l)' : ($stock <= 15 ? 'var(--amber-l)' : 'var(--green-l)');
                $rowOpacity = $isActive ? '1' : '0.45';
              ?>
              <tr style="opacity:<?= $rowOpacity ?>;">
                <td style="text-align:left;padding:14px 20px;">
                  <div style="display:flex;align-items:center;gap:12px;">
                    <?php if (!empty($photo)): ?>
                      <img src="<?= htmlspecialchars($photo) ?>" class="img-zoom" style="width:44px;height:44px;border-radius:10px;object-fit:cover;border:1.5px solid var(--rule);flex-shrink:0;">
                    <?php else: ?>
                      <div style="width:44px;height:44px;border-radius:10px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;color:var(--bee-d);border:1.5px solid var(--bee-l);flex-shrink:0;">
                        <svg class="icon icon-sm"><use href="#icon-pill"/></svg>
                      </div>
                    <?php endif; ?>
                    <div>
                      <div style="font-weight:800;color:var(--ink);font-size:0.9rem;"><?= htmlspecialchars($name) ?></div>
                      <div style="font-size:0.75rem;color:var(--muted);font-weight:600;margin-top:1px;"><?= htmlspecialchars($dosage) ?></div>
                      <?php if (!empty($notes)): ?>
                      <div style="font-size:0.72rem;color:var(--muted-2);font-style:italic;margin-top:2px;"><?= htmlspecialchars($notes) ?></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>
                <td style="font-family:'DM Mono',monospace;font-size:0.85rem;font-weight:700;color:var(--bee-d);">
                  <?= !empty($schedTime) ? date('g:i A', strtotime($schedTime)) : '—' ?>
                </td>
                <td>
                  <div style="display:flex;gap:3px;justify-content:center;flex-wrap:nowrap;">
                    <?php foreach ($allDays as $d):
                      $active = in_array($d, $days);
                    ?>
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:22px;border-radius:6px;font-size:0.62rem;font-weight:800;
                      background:<?= $active ? 'var(--bee)' : 'var(--canvas-2)' ?>;
                      color:<?= $active ? '#fff' : 'var(--muted-2)' ?>;
                      border:1.5px solid <?= $active ? 'var(--bee)' : 'var(--rule)' ?>;">
                      <?= substr($d, 0, 1) ?>
                    </span>
                    <?php endforeach; ?>
                  </div>
                </td>
                <td>
                  <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:var(--r-pill);background:<?= $stockBg ?>;color:<?= $stockColor ?>;font-size:0.78rem;font-weight:800;border:1.5px solid <?= $stockColor ?>30;">
                    <svg class="icon icon-sm" style="width:12px;height:12px;stroke-width:3;"><use href="#icon-pill"/></svg>
                    <?= $stock ?>
                  </span>
                </td>
                <td>
                  <span class="badge <?= $isActive ? 'badge-brand' : 'badge-neutral' ?>"><?= $isActive ? 'Active' : 'Inactive' ?></span>
                </td>
                <?php if (!empty($self_managed)): ?>
                <td>
                  <div style="display:flex;gap:6px;align-items:center;justify-content:center;">
                    <button class="btn btn-icon-hover btn-sm" onclick='openEditMedModal(<?= json_encode([
                      "id" => $m["id"], "name" => $name, "dosage" => $dosage, "stock" => $stock,
                      "scheduled_time" => $schedTime, "ms_id" => $m["ms_id"] ?? 0,
                      "days" => $daysStr, "is_active" => $isActive, "photo" => $photo, "notes" => $notes,
                    ], JSON_HEX_APOS) ?>)'>
                      <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
                    </button>
                    <form method="POST" action="index.php?page=elder&tab=schedules" style="display:inline;" onsubmit="event.preventDefault(); showConfirmModal('Remove Medicine', 'Delete this medicine and all its schedule/logs?', () => this.submit());">
                      <input type="hidden" name="_action" value="delete_med">
                      <input type="hidden" name="id" value="<?= $m['id'] ?>">
                      <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                        <svg class="icon icon-sm"><use href="#icon-trash"/></svg><span>Remove</span>
                      </button>
                    </form>
                  </div>
                </td>
                <?php endif; ?>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>

<?php if (!empty($self_managed)): ?>
<!-- Add Medicine Modal -->
<div class="overlay hidden" id="addMedModal">
  <div class="modal">
    <form method="POST" action="index.php?page=elder&tab=schedules" enctype="multipart/form-data">
      <input type="hidden" name="_action" value="add_med">
      <div class="modal-header">
        <span class="modal-title">Add Medicine</span>
        <button type="button" class="modal-close" onclick="document.getElementById('addMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
      </div>
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Medicine Name <span class="req">*</span></label><input class="form-control" name="name" placeholder="e.g., Aspirin" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Dosage <span class="req">*</span></label><input class="form-control" name="dosage" placeholder="e.g., 500mg" required></div>
          <div class="form-group"><label class="form-label">Stock <span class="req">*</span></label><input class="form-control" type="number" name="stock" placeholder="e.g., 30" min="0" required></div>
        </div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Scheduled Time <span class="req">*</span></label><input class="form-control" type="time" name="scheduled_time" required></div>
          <div class="form-group"><label class="form-label">Status</label><select class="form-control" name="is_active"><option value="1" selected>Active</option><option value="0">Inactive</option></select></div>
        </div>
        <div class="form-group">
          <label class="form-label">Days of Week <span class="req">*</span></label>
          <input type="hidden" name="days_of_week" id="addDaysValue" value="Mon,Tue,Wed,Thu,Fri,Sat,Sun">
          <div class="day-picker" id="addDayPicker">
            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
            <button type="button" class="day-btn active" data-day="<?= $d ?>"><?= $d ?></button>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2" placeholder="e.g., Take after meals"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addMedModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn" style="background:var(--bee);color:#fff;">Save Medicine</button>
      </div>
    </form>
  </div>
</div>
<!-- Edit Medicine Modal -->
<div class="overlay hidden" id="editMedModal">
  <div class="modal">
    <form method="POST" action="index.php?page=elder&tab=schedules" enctype="multipart/form-data">
      <input type="hidden" name="_action" value="edit_med">
      <input type="hidden" name="id" id="editMedId">
      <input type="hidden" name="ms_id" id="editMedMsId">
      <div class="modal-header">
        <span class="modal-title">Edit Medicine</span>
        <button type="button" class="modal-close" onclick="document.getElementById('editMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
      </div>
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Medicine Name <span class="req">*</span></label><input class="form-control" name="name" id="editMedName" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Dosage <span class="req">*</span></label><input class="form-control" name="dosage" id="editMedDosage" required></div>
          <div class="form-group"><label class="form-label">Stock <span class="req">*</span></label><input class="form-control" type="number" name="stock" id="editMedStock" min="0" required></div>
        </div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Scheduled Time <span class="req">*</span></label><input class="form-control" type="time" name="scheduled_time" id="editMedTime" required></div>
          <div class="form-group"><label class="form-label">Status</label><select class="form-control" name="is_active" id="editMedStatus"><option value="1">Active</option><option value="0">Inactive</option></select></div>
        </div>
        <div class="form-group">
          <label class="form-label">Days of Week <span class="req">*</span></label>
          <input type="hidden" name="days_of_week" id="editDaysValue">
          <div class="day-picker" id="editDayPicker">
            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
            <button type="button" class="day-btn" data-day="<?= $d ?>"><?= $d ?></button>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Notes</label><textarea class="form-control" name="notes" id="editMedNotes" rows="2" placeholder="e.g., Take after meals"></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editMedModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn" style="background:var(--bee);color:#fff;">Save Changes</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<?php if (!empty($self_managed)): ?>
<script>
function openEditMedModal(m) {
  document.getElementById('editMedId').value = m.id;
  document.getElementById('editMedMsId').value = m.ms_id;
  document.getElementById('editMedName').value = m.name;
  document.getElementById('editMedDosage').value = m.dosage;
  document.getElementById('editMedStock').value = m.stock;
  document.getElementById('editMedTime').value = (m.scheduled_time || '08:00').substring(0,5);
  document.getElementById('editMedStatus').value = m.is_active;
  document.getElementById('editMedNotes').value = m.notes || '';
  var days = (m.days || 'Mon,Tue,Wed,Thu,Fri,Sat,Sun').split(',').map(function(d){return d.trim();});
  document.querySelectorAll('#editDayPicker .day-btn').forEach(function(btn){
    btn.classList.toggle('active', days.indexOf(btn.dataset.day) > -1);
  });
  syncDayPicker('editDayPicker','editDaysValue');
  document.getElementById('editMedModal').classList.remove('hidden');
}
function syncDayPicker(pickerId, hiddenId) {
  var active = [];
  document.querySelectorAll('#'+pickerId+' .day-btn.active').forEach(function(b){active.push(b.dataset.day);});
  document.getElementById(hiddenId).value = active.join(',');
}
function initDayPicker(pickerId, hiddenId) {
  document.querySelectorAll('#'+pickerId+' .day-btn').forEach(function(btn){
    btn.addEventListener('click', function(){this.classList.toggle('active');syncDayPicker(pickerId,hiddenId);});
  });
  syncDayPicker(pickerId, hiddenId);
}
initDayPicker('addDayPicker','addDaysValue');
initDayPicker('editDayPicker','editDaysValue');
</script>
<?php endif; ?>
</body></html>
