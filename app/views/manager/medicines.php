<?php $pageTitle = 'Medicines'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'medicines';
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
          <div class="h2">Medicines</div>
        </div>
        <?php if (!$elder): ?>
          <div class="flex-between mb-14">
            <div class="small text-muted">0 Medicines</div>
            <button class="btn btn-brand" disabled style="opacity:0.4;cursor:not-allowed;pointer-events:none;"><svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Medicine</button>
          </div>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-pill"/></svg>
            <div class="h3">No medicines yet</div>
            <div class="small text-muted mt-6">
              <a href="index.php?page=manager&tab=profile" style="color:var(--brand);text-decoration:underline;text-underline-offset:3px;font-weight:700;">Link an elder</a> to add medicines here.
            </div>
          </div>
        <?php else: ?>
        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($medicines) ?> Medicine<?= count($medicines) !== 1 ? 's' : '' ?></div>
          <button class="btn btn-brand" onclick="document.getElementById('addMedModal').classList.remove('hidden')"><svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Medicine</button>
        </div>
        <?php if (empty($medicines)): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-pill"/></svg>
            <div class="h3">No medicines yet</div>
            <div class="small text-muted mt-6">Add a medicine to get started tracking doses.</div>
          </div>
        <?php else: ?>
        <?php $maxStock = max(1, max(array_column($medicines, 'mdn_StockCount') ?: [1])); ?>
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th style="text-align:left;padding-left:20px;">Medicine</th>
                <th style="text-align:center;">Schedule</th>
                <th style="text-align:center;">Days</th>
                <th style="text-align:center;">Stock</th>
                <th style="text-align:center;">Status</th>
                <th style="text-align:center;width:160px;">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($medicines as $m):
                $isActive  = (int)($m['ms_IsActive'] ?? 1);
                $stock     = (int)$m['mdn_StockCount'];
                $stockColor = $stock <= 10 ? 'var(--red)' : ($stock <= 15 ? 'var(--amber)' : 'var(--green)');
                $stockBg    = $stock <= 10 ? 'var(--red-l)' : ($stock <= 15 ? 'var(--amber-l)' : 'var(--green-l)');
                $rowOpacity = $isActive ? '1' : '0.45';
                $days = array_map('trim', explode(',', $m['ms_DaysOfWeek'] ?? ''));
                $allDays = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
              ?>
              <tr style="opacity:<?= $rowOpacity ?>;">
                <!-- Medicine: photo + name + dosage + notes merged -->
                <td style="text-align:left;padding:14px 20px;">
                  <div style="display:flex;align-items:center;gap:12px;">
                    <?php if (!empty($m['mdn_PhotoURL'])): ?>
                      <img src="<?= htmlspecialchars($m['mdn_PhotoURL']) ?>" class="img-zoom" style="width:44px;height:44px;border-radius:10px;object-fit:cover;border:1.5px solid var(--rule);flex-shrink:0;">
                    <?php else: ?>
                      <div style="width:44px;height:44px;border-radius:10px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;color:var(--muted);border:1.5px solid var(--rule);flex-shrink:0;">
                        <svg class="icon icon-sm"><use href="#icon-pill"/></svg>
                      </div>
                    <?php endif; ?>
                    <div>
                      <div style="font-weight:800;color:var(--ink);font-size:0.9rem;"><?= htmlspecialchars($m['mdn_Name']) ?></div>
                      <div style="font-size:0.75rem;color:var(--muted);font-weight:600;margin-top:1px;"><?= htmlspecialchars($m['mdn_Dosage']) ?></div>
                      <?php if (!empty($m['mdn_Notes'])): ?>
                      <div style="font-size:0.72rem;color:var(--muted-2);font-style:italic;margin-top:2px;"><?= htmlspecialchars($m['mdn_Notes']) ?></div>
                      <?php endif; ?>
                    </div>
                  </div>
                </td>

                <!-- Schedule time -->
                <td style="font-family:'DM Mono',monospace;font-size:0.85rem;font-weight:700;color:var(--brand);">
                  <?= $m['ms_ScheduledTime'] ? date('g:i A', strtotime($m['ms_ScheduledTime'])) : '—' ?>
                </td>

                <!-- Days: mini pill per day, active = filled -->
                <td>
                  <div style="display:flex;gap:3px;justify-content:center;flex-wrap:nowrap;">
                    <?php foreach ($allDays as $d):
                      $active = in_array($d, $days);
                    ?>
                    <span style="display:inline-flex;align-items:center;justify-content:center;width:26px;height:22px;border-radius:6px;font-size:0.62rem;font-weight:800;letter-spacing:0;
                      background:<?= $active ? 'var(--brand)' : 'var(--canvas-2)' ?>;
                      color:<?= $active ? '#fff' : 'var(--muted-2)' ?>;
                      border:1.5px solid <?= $active ? 'var(--brand)' : 'var(--rule)' ?>;">
                      <?= substr($d, 0, 1) ?>
                    </span>
                    <?php endforeach; ?>
                  </div>
                </td>

                <!-- Stock: pill badge -->
                <td>
                  <span style="display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:var(--r-pill);background:<?= $stockBg ?>;color:<?= $stockColor ?>;font-size:0.78rem;font-weight:800;border:1.5px solid <?= $stockColor ?>30;">
                    <svg class="icon icon-sm" style="width:12px;height:12px;stroke-width:3;"><use href="#icon-pill"/></svg>
                    <?= $stock ?>
                  </span>
                </td>

                <!-- Status -->
                <td>
                  <span class="badge <?= $isActive ? 'badge-brand' : 'badge-neutral' ?>"><?= $isActive ? 'Active' : 'Inactive' ?></span>
                </td>

                <!-- Actions -->
                <td>
                  <div style="display:flex;gap:6px;align-items:center;justify-content:center;white-space:nowrap;width:160px;">
                    <button class="btn btn-icon-hover btn-sm" onclick='openEditMedModal(<?= json_encode([
                      "id"             => $m["mdn_id"],
                      "name"           => $m["mdn_Name"],
                      "dosage"         => $m["mdn_Dosage"],
                      "stock"          => $m["mdn_StockCount"],
                      "scheduled_time" => $m["ms_ScheduledTime"] ?? "",
                      "ms_id"          => $m["ms_id"] ?? 0,
                      "days"           => $m["ms_DaysOfWeek"] ?? "Mon,Tue,Wed,Thu,Fri,Sat,Sun",
                      "is_active"      => $m["ms_IsActive"] ?? 1,
                      "photo"          => $m["mdn_PhotoURL"] ?? "",
                      "notes"          => $m["mdn_Notes"] ?? "",
                      "updated_at"     => $m["mdn_UpdatedAt"] ?? "",
                    ], JSON_HEX_APOS) ?>)'>
                      <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
                    </button>
                    <form method="POST" action="index.php?page=manager&tab=medicines" style="display:inline;" onsubmit="event.preventDefault(); showConfirmModal('Remove Medicine', 'Delete this medicine and all its schedule/logs?', () => this.submit());">
                      <input type="hidden" name="_action" value="delete">
                      <input type="hidden" name="id" value="<?= $m['mdn_id'] ?>">
                      <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                        <svg class="icon icon-sm"><use href="#icon-trash"/></svg><span>Remove</span>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
        <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div class="overlay hidden" id="addMedModal">
  <div class="modal">
    <form method="POST" action="index.php?page=manager&tab=medicines" enctype="multipart/form-data">
      <input type="hidden" name="_action" value="add">
      <div class="modal-header">
        <span class="modal-title">Add Medicine</span>
        <button type="button" class="modal-close" onclick="document.getElementById('addMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
      </div>
      <div class="modal-body">

        <!-- Photo upload -->
        <div class="form-group">
          <label class="form-label">Pill Photo</label>
          <div style="position:relative;">
            <img id="addMedPhotoPreview" src="" style="width:100%;height:100px;border-radius:14px;object-fit:cover;display:none;border:2px solid var(--brand-l);cursor:pointer;" onclick="document.getElementById('addMedPhotoInput').click()">
            <label id="addMedPhotoPlaceholder" style="width:100%;height:100px;border-radius:14px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;color:var(--muted);border:2px dashed var(--rule-2);cursor:pointer;" for="addMedPhotoInput">
              <svg class="icon" style="width:28px;height:28px;"><use href="#icon-camera"/></svg>
            </label>
            <button type="button" id="addMedPhotoRemoveBtn" style="display:none;position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:var(--red);color:#fff;border:2px solid var(--surface);align-items:center;justify-content:center;cursor:pointer;padding:0;box-shadow:0 2px 6px rgba(0,0,0,0.2);transition:transform 0.15s,box-shadow 0.15s;" onmouseenter="this.style.transform='scale(1.3)';this.style.boxShadow='0 4px 12px rgba(239,68,68,0.4)'" onmouseleave="this.style.transform='scale(1)';this.style.boxShadow='0 2px 6px rgba(0,0,0,0.2)'" onclick="event.stopPropagation();showConfirmModal('Remove Photo','Remove this photo?',function(){var p=document.getElementById('addMedPhotoPreview');var h=document.getElementById('addMedPhotoPlaceholder');var i=document.getElementById('addMedPhotoInput');var x=document.getElementById('addMedPhotoRemoveBtn');p.style.display='none';p.src='';h.style.display='flex';i.value='';x.style.display='none';})">
              <svg style="width:10px;height:10px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <input type="file" name="photo" accept="image/*" id="addMedPhotoInput" style="display:none;" onchange="(function(el){if(!el.files||!el.files[0])return;var r=new FileReader();r.onload=function(e){var p=document.getElementById('addMedPhotoPreview');var h=document.getElementById('addMedPhotoPlaceholder');var x=document.getElementById('addMedPhotoRemoveBtn');p.src=e.target.result;p.style.display='block';h.style.display='none';x.style.display='flex';};r.readAsDataURL(el.files[0]);})(this)">
          </div>
        </div>

        <div style="height:1px;background:var(--rule);margin:4px 0 20px;"></div>

        <!-- Name -->
        <div class="form-group">
          <label class="form-label">Medicine Name <span class="req">*</span></label>
          <input class="form-control" name="name" placeholder="e.g., Aspirin" required>
        </div>

        <!-- Dosage + Stock -->
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Dosage <span class="req">*</span></label>
            <input class="form-control" name="dosage" placeholder="e.g., 500mg" required>
          </div>
          <div class="form-group">
            <label class="form-label">Initial Stock <span class="req">*</span></label>
            <input class="form-control" type="number" name="stock" placeholder="e.g., 30" min="0" required>
          </div>
        </div>

        <!-- Time + Status -->
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Scheduled Time <span class="req">*</span></label>
            <input class="form-control" type="time" name="scheduled_time" required>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-control" name="is_active">
              <option value="1" selected>Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>

        <!-- Days -->
        <div class="form-group">
          <label class="form-label">Days of Week <span class="req">*</span></label>
          <input type="hidden" name="days_of_week" id="addDaysValue" value="Mon,Tue,Wed,Thu,Fri,Sat,Sun">
          <div class="day-picker" id="addDayPicker">
            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
            <button type="button" class="day-btn active" data-day="<?= $d ?>"><?= $d ?></button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Notes -->
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Notes</label>
          <textarea class="form-control" name="notes" rows="3" placeholder="e.g., Take after meals, for blood pressure" style="min-height:80px;"></textarea>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addMedModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Medicine</button>
      </div>
    </form>
  </div>
</div>
<div class="overlay hidden" id="editMedModal">
  <div class="modal">
    <form method="POST" action="index.php?page=manager&tab=medicines" enctype="multipart/form-data">
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id" id="editMedId">
      <input type="hidden" name="ms_id" id="editMedMsId">
      <input type="hidden" name="remove_photo" id="editMedRemovePhoto" value="0">
      <input type="hidden" name="expected_updated_at" id="editMedUpdatedAt" value="">
      <div class="modal-header">
        <span class="modal-title">Edit Medicine</span>
        <button type="button" class="modal-close" onclick="document.getElementById('editMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
      </div>
      <div class="modal-body">

        <!-- Photo upload -->
        <div class="form-group">
          <label class="form-label">Pill Photo</label>
          <div style="position:relative;">
            <img id="editMedPhotoPreview" src="" style="width:100%;height:100px;border-radius:14px;object-fit:cover;display:none;border:2px solid var(--brand-l);cursor:pointer;" onclick="document.getElementById('editMedPhotoInput').click()">
            <label id="editMedPhotoPlaceholder" style="width:100%;height:100px;border-radius:14px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;color:var(--muted);border:2px dashed var(--rule-2);cursor:pointer;" for="editMedPhotoInput">
              <svg class="icon" style="width:28px;height:28px;"><use href="#icon-camera"/></svg>
            </label>
            <button type="button" id="editMedPhotoRemoveBtn" style="display:none;position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:var(--red);color:#fff;border:2px solid var(--surface);align-items:center;justify-content:center;cursor:pointer;padding:0;box-shadow:0 2px 6px rgba(0,0,0,0.2);transition:transform 0.15s,box-shadow 0.15s;" onmouseenter="this.style.transform='scale(1.3)';this.style.boxShadow='0 4px 12px rgba(239,68,68,0.4)'" onmouseleave="this.style.transform='scale(1)';this.style.boxShadow='0 2px 6px rgba(0,0,0,0.2)'" onclick="event.stopPropagation();showConfirmModal('Remove Photo','Remove this photo?',function(){document.getElementById('editMedRemovePhoto').value='1';var p=document.getElementById('editMedPhotoPreview');var h=document.getElementById('editMedPhotoPlaceholder');var x=document.getElementById('editMedPhotoRemoveBtn');p.style.display='none';p.src='';h.style.display='flex';x.style.display='none';})">
              <svg style="width:10px;height:10px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            </button>
            <input type="file" name="photo" accept="image/*" id="editMedPhotoInput" style="display:none;" onchange="(function(el){if(!el.files||!el.files[0])return;var r=new FileReader();r.onload=function(e){var p=document.getElementById('editMedPhotoPreview');var h=document.getElementById('editMedPhotoPlaceholder');var x=document.getElementById('editMedPhotoRemoveBtn');p.src=e.target.result;p.style.display='block';h.style.display='none';x.style.display='flex';document.getElementById('editMedRemovePhoto').value='0';};r.readAsDataURL(el.files[0]);})(this)">
          </div>
        </div>

        <div style="height:1px;background:var(--rule);margin:4px 0 20px;"></div>

        <!-- Name -->
        <div class="form-group">
          <label class="form-label">Medicine Name <span class="req">*</span></label>
          <input class="form-control" name="name" id="editMedName" required>
        </div>

        <!-- Dosage + Stock -->
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Dosage <span class="req">*</span></label>
            <input class="form-control" name="dosage" id="editMedDosage" required>
          </div>
          <div class="form-group">
            <label class="form-label">Stock Remaining <span class="req">*</span></label>
            <input class="form-control" type="number" name="stock" id="editMedStock" min="0" required>
          </div>
        </div>

        <!-- Time + Status -->
        <div class="g2">
          <div class="form-group">
            <label class="form-label">Scheduled Time <span class="req">*</span></label>
            <input class="form-control" type="time" name="scheduled_time" id="editMedTime" required>
          </div>
          <div class="form-group">
            <label class="form-label">Status</label>
            <select class="form-control" name="is_active" id="editMedStatus">
              <option value="1">Active</option>
              <option value="0">Inactive</option>
            </select>
          </div>
        </div>

        <!-- Days -->
        <div class="form-group">
          <label class="form-label">Days of Week <span class="req">*</span></label>
          <input type="hidden" name="days_of_week" id="editDaysValue">
          <div class="day-picker" id="editDayPicker">
            <?php foreach (['Mon','Tue','Wed','Thu','Fri','Sat','Sun'] as $d): ?>
            <button type="button" class="day-btn" data-day="<?= $d ?>"><?= $d ?></button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Notes -->
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Notes</label>
          <textarea class="form-control" name="notes" id="editMedNotes" rows="3" placeholder="e.g., Take after meals, for blood pressure" style="min-height:80px;"></textarea>
        </div>

      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editMedModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
function openEditMedModal(m) {
  document.getElementById('editMedId').value      = m.id;
  document.getElementById('editMedMsId').value    = m.ms_id;
  document.getElementById('editMedName').value    = m.name;
  document.getElementById('editMedDosage').value  = m.dosage;
  document.getElementById('editMedStock').value   = m.stock;
  document.getElementById('editMedTime').value    = (m.scheduled_time || '08:00').substring(0,5);
  document.getElementById('editMedStatus').value  = m.is_active;
  document.getElementById('editMedNotes').value   = m.notes || '';
  document.getElementById('editMedRemovePhoto').value = '0';
  document.getElementById('editMedUpdatedAt').value = m.updated_at || '';
  const days = (m.days || 'Mon,Tue,Wed,Thu,Fri,Sat,Sun').split(',').map(d => d.trim());
  document.querySelectorAll('#editDayPicker .day-btn').forEach(btn => {
    btn.classList.toggle('active', days.includes(btn.dataset.day));
  });
  syncDayPicker('editDayPicker', 'editDaysValue');
  const photoPreview = document.getElementById('editMedPhotoPreview'), photoPlaceholder = document.getElementById('editMedPhotoPlaceholder'), photoInput = document.getElementById('editMedPhotoInput');
  const removeBtn = document.getElementById('editMedPhotoRemoveBtn');
  if (photoInput) photoInput.value = '';
  if (m.photo) { photoPreview.src = m.photo; photoPreview.style.display = 'block'; photoPlaceholder.style.display = 'none'; if (removeBtn) removeBtn.style.display = 'flex'; }
  else { photoPreview.style.display = 'none'; photoPreview.src = ''; photoPlaceholder.style.display = 'flex'; if (removeBtn) removeBtn.style.display = 'none'; }
  document.getElementById('editMedModal').classList.remove('hidden');
}
function removeMedPhoto() {
  document.getElementById('editMedRemovePhoto').value = '1';
  var preview = document.getElementById('editMedPhotoPreview');
  var placeholder = document.getElementById('editMedPhotoPlaceholder');
  var removeBtn = document.getElementById('editMedPhotoRemoveBtn');
  if (preview) { preview.style.display = 'none'; preview.src = ''; }
  if (placeholder) placeholder.style.display = 'flex';
  if (removeBtn) removeBtn.style.display = 'none';
}
function syncDayPicker(pickerId, hiddenId) {
  const active = [...document.querySelectorAll('#' + pickerId + ' .day-btn.active')]
    .map(b => b.dataset.day);
  document.getElementById(hiddenId).value = active.join(',');
}
function initDayPicker(pickerId, hiddenId) {
  document.querySelectorAll('#' + pickerId + ' .day-btn').forEach(btn => {
    btn.addEventListener('click', function() {
      this.classList.toggle('active');
      syncDayPicker(pickerId, hiddenId);
    });
  });
  syncDayPicker(pickerId, hiddenId);
}
initDayPicker('addDayPicker', 'addDaysValue');
initDayPicker('editDayPicker', 'editDaysValue');

// Validate days of week on medicine form submit
document.querySelectorAll('#addMedModal form, #editMedModal form').forEach(function(form) {
  form.addEventListener('submit', function(e) {
    var isAdd = this.closest('#addMedModal');
    var hiddenId = isAdd ? 'addDaysValue' : 'editDaysValue';
    var val = document.getElementById(hiddenId).value.trim();
    if (!val) {
      e.preventDefault();
      if (typeof showToast === 'function') showToast('error', 'Please select at least one day of the week.');
      return false;
    }
  });
});
</script></body></html>
