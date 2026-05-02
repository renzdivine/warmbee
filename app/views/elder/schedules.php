<?php $pageTitle = 'My Routine'; ?>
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
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
          <div>
            <div style="font-family:'Nunito',sans-serif;font-size:1.6rem;font-weight:900;color:var(--ink);margin-bottom:4px;">My Routine</div>
            <div style="font-size:0.9rem;font-weight:600;color:var(--muted);">Everything you need today</div>
          </div>
        </div>
        <div style="margin-bottom:24px;">
          <div style="font-size:1.1rem;font-weight:800;color:var(--ink);margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:6px;">
              <svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-message-circle"/></svg> Messages
            </div>
            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('addMsgModal').classList.remove('hidden')">
              <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add
            </button>
          </div>
          <?php if (empty($messages)): ?>
            <div class="e-card e-card-p" style="text-align:center;padding:20px;">
              <div style="font-size:0.9rem;font-weight:600;color:var(--muted);">No messages today.</div>
            </div>
          <?php else: ?>
          <div style="display:flex;flex-direction:column;gap:10px;">
            <?php foreach ($messages as $msg): ?>
            <div style="background:var(--brand-ll);border:1.5px solid var(--brand-l);border-radius:16px;padding:16px;">
              <div style="font-size:1rem;font-weight:700;color:var(--ink);margin-bottom:4px;">"<?= htmlspecialchars($msg['am_MessageContent']) ?>"</div>
              <div style="font-size:0.8rem;font-weight:700;color:var(--brand);display:flex;justify-content:space-between;align-items:center;">
                <span>- <?= htmlspecialchars($msg['sender_name'] ?? 'Me') ?></span>
                <form method="POST" action="index.php?page=elder&tab=schedules" style="margin:0;" onsubmit="event.preventDefault(); showConfirmModal('Delete Message', 'Remove this message?', () => this.submit());">
                  <input type="hidden" name="_action" value="delete_msg">
                  <input type="hidden" name="id" value="<?= $msg['am_id'] ?>">
                  <button type="submit" class="btn btn-ghost btn-sm" style="padding:4px;color:var(--red);"><svg class="icon icon-sm"><use href="#icon-trash"/></svg></button>
                </form>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <div style="margin-bottom:24px;">
          <div style="font-size:1.1rem;font-weight:800;color:var(--ink);margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:6px;">
              <svg class="icon icon-sm" style="color:var(--amber);"><use href="#icon-calendar"/></svg> Upcoming Appointments
            </div>
            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('addAptModal').classList.remove('hidden')">
              <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add
            </button>
          </div>
          <?php if (empty($appointments)): ?>
            <div class="e-card e-card-p" style="text-align:center;padding:20px;">
              <div style="font-size:0.9rem;font-weight:600;color:var(--muted);">No upcoming appointments.</div>
            </div>
          <?php else: ?>
          <div style="display:flex;flex-direction:column;gap:10px;">
            <?php foreach ($appointments as $app): ?>
            <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;padding:16px;display:flex;align-items:center;gap:16px;">
              <div style="background:var(--amber-l);color:var(--amber);padding:10px;border-radius:12px;text-align:center;min-width:70px;">
                <div style="font-size:0.75rem;font-weight:800;text-transform:uppercase;"><?= date('M', strtotime($app['apm_DateTime'])) ?></div>
                <div style="font-size:1.2rem;font-weight:900;line-height:1;margin-top:2px;"><?= date('d', strtotime($app['apm_DateTime'])) ?></div>
              </div>
              <div style="flex:1;">
                <div style="font-size:1.05rem;font-weight:800;color:var(--ink);"><?= htmlspecialchars($app['apm_DoctorName']) ?></div>
                <div style="font-size:0.85rem;font-weight:700;color:var(--muted);margin-top:4px;">
                  <?= date('g:i A', strtotime($app['apm_DateTime'])) ?> 
                  <?php if (!empty($app['apm_Location'])): ?> • <?= htmlspecialchars($app['apm_Location']) ?><?php endif; ?>
                </div>
              </div>
              <form method="POST" action="index.php?page=elder&tab=schedules" style="margin:0;" onsubmit="event.preventDefault(); showConfirmModal('Delete Appointment', 'Remove this appointment?', () => this.submit());">
                <input type="hidden" name="_action" value="delete_apt">
                <input type="hidden" name="id" value="<?= $app['apm_id'] ?>">
                <button type="submit" class="btn btn-ghost btn-sm" style="padding:4px;color:var(--red);"><svg class="icon icon-sm"><use href="#icon-trash"/></svg></button>
              </form>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <div>
          <div style="font-size:1.1rem;font-weight:800;color:var(--ink);margin-bottom:12px;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:6px;">
              <svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-clock"/></svg> Medicine Schedule
            </div>
            <button class="btn btn-ghost btn-sm" onclick="document.getElementById('addMedModal').classList.remove('hidden')">
              <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add
            </button>
          </div>
          <?php if (empty($medicines)): ?>
            <div class="e-card e-card-p" style="text-align:center;padding:30px;">
              <div style="font-size:0.9rem;font-weight:600;color:var(--muted);">No medicines scheduled. Click "Add" above.</div>
            </div>
          <?php else: ?>
          <div style="display:flex;flex-direction:column;gap:12px;">
            <?php 
              foreach ($medicines as $m): 
              $stock = (int)($m['mdn_StockCount'] ?? $m['stock'] ?? 0);
              $isLow = $stock <= 10; 
              $schedTime = $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '';
              $freq = $m['ms_DaysOfWeek'] ?? $m['days'] ?? $m['frequency'] ?? 'Daily';
              $name = $m['mdn_Name'] ?? $m['name'] ?? 'Unknown';
              $dosage = $m['mdn_Dosage'] ?? $m['dosage'] ?? '';
            ?>
            <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;padding:16px;display:flex;align-items:center;gap:16px;box-shadow:var(--shadow-sm);">
              <div style="background:var(--brand-l);border-radius:12px;padding:10px 14px;text-align:center;min-width:80px;flex-shrink:0;">
                <div style="font-size:0.95rem;font-weight:900;color:var(--brand-dd);"><?= !empty($schedTime) ? date('g:i A', strtotime($schedTime)) : '--:--' ?></div>
                <div style="font-size:0.75rem;font-weight:700;color:var(--brand-dd);margin-top:2px;text-transform:uppercase;"><?= htmlspecialchars($freq) ?></div>
              </div>
              <div style="flex:1;">
                <div style="font-size:1.1rem;font-weight:800;color:var(--ink);"><?= htmlspecialchars($name) ?> <?= htmlspecialchars($dosage) ?></div>
                <div style="font-size:0.85rem;color:var(--muted);font-weight:600;margin-top:4px;">Stock: <?= $stock ?> remaining</div>
              </div>
              <button class="btn btn-ghost btn-sm" style="font-size:0.85rem;border:1.5px solid var(--rule);" onclick='openEditMedModal(<?= json_encode($m, JSON_HEX_APOS | JSON_HEX_QUOT) ?>)'>Edit</button>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<div class="overlay hidden" id="addAptModal" style="z-index:9999;">
  <div class="modal" style="border:3px solid var(--amber);">
    <div class="modal-header">
      <span class="modal-title">Add Appointment</span>
      <button class="modal-close" onclick="document.getElementById('addAptModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=schedules" data-guard>
      <input type="hidden" name="_action" value="add_apt">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Doctor / Title</label><input class="form-control" name="doctor_name" required></div>
        <div class="form-group"><label class="form-label">Date & Time</label><input class="form-control" type="datetime-local" name="datetime" required></div>
        <div class="form-group"><label class="form-label">Location</label><input class="form-control" name="location"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addAptModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save</button>
      </div>
    </form>
  </div>
</div>
<div class="overlay hidden" id="addMsgModal" style="z-index:9999;">
  <div class="modal" style="border:3px solid var(--brand);">
    <div class="modal-header">
      <span class="modal-title">Add Message</span>
      <button class="modal-close" onclick="document.getElementById('addMsgModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=schedules" data-guard>
      <input type="hidden" name="_action" value="add_msg">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Message Content</label><textarea class="form-control" name="body" rows="3" required></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addMsgModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save</button>
      </div>
    </form>
  </div>
</div>
<div class="overlay hidden" id="addMedModal" style="z-index:9999;">
  <div class="modal" style="border:3px solid var(--brand);">
    <div class="modal-header">
      <span class="modal-title">Add Medicine</span>
      <button class="modal-close" onclick="document.getElementById('addMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=schedules" enctype="multipart/form-data" data-guard>
      <input type="hidden" name="_action" value="add_med">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Medicine Name</label><input class="form-control" name="name" placeholder="e.g., Aspirin" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Dosage</label><input class="form-control" name="dosage" placeholder="e.g., 100mg" required></div>
          <div class="form-group"><label class="form-label">Initial Stock</label><input class="form-control" type="number" name="stock" placeholder="30" min="0" required></div>
        </div>
        <div class="form-group"><label class="form-label">Medicine Photo</label>
          <div style="display:flex;align-items:center;gap:12px;">
            <img id="addMedPhotoPreview" src="" style="width:40px;height:40px;flex-shrink:0;border-radius:8px;object-fit:cover;display:none;border:1px solid var(--rule);">
            <div id="addMedPhotoPlaceholder" style="width:40px;height:40px;flex-shrink:0;border-radius:8px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;color:var(--muted);border:1px solid var(--rule);"><svg class="icon icon-sm"><use href="#icon-pill"/></svg></div>
            <input class="form-control" type="file" name="photo" accept="image/*" id="addMedPhotoInput" style="flex:1;">
          </div>
        </div>
        <div class="g2" style="margin-bottom:0;">
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">Time to Take</label><input class="form-control" type="time" name="scheduled_time" value="08:00" required></div>
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">Days</label>
            <select class="form-control" name="days_of_week">
              <option value="Mon,Tue,Wed,Thu,Fri,Sat,Sun">Daily (all 7 days)</option>
              <option value="Mon,Tue,Wed,Thu,Fri">Weekdays only</option>
              <option value="Sat,Sun">Weekends only</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('addMedModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Medicine</button>
      </div>
    </form>
  </div>
</div>
<div class="overlay hidden" id="editMedModal" style="z-index:9999;">
  <div class="modal" style="border:3px solid var(--brand);">
    <div class="modal-header">
      <span class="modal-title">Edit Medicine</span>
      <button class="modal-close" onclick="document.getElementById('editMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=schedules" enctype="multipart/form-data" data-guard>
      <input type="hidden" name="_action" value="edit_med">
      <input type="hidden" name="id" id="edit_med_id">
      <input type="hidden" name="ms_id" id="edit_ms_id">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Medicine Name</label><input class="form-control" name="name" id="edit_med_name" required></div>
        <div class="g2">
          <div class="form-group"><label class="form-label">Dosage</label><input class="form-control" name="dosage" id="edit_med_dosage" required></div>
          <div class="form-group"><label class="form-label">Stock Remaining</label><input class="form-control" type="number" name="stock" id="edit_med_stock" min="0" required></div>
        </div>
        <div class="form-group"><label class="form-label">Update Photo (Optional)</label>
          <div style="display:flex;align-items:center;gap:12px;">
            <img id="editMedPhotoPreview" src="" style="width:40px;height:40px;flex-shrink:0;border-radius:8px;object-fit:cover;display:none;border:1px solid var(--rule);">
            <div id="editMedPhotoPlaceholder" style="width:40px;height:40px;flex-shrink:0;border-radius:8px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;color:var(--muted);border:1px solid var(--rule);"><svg class="icon icon-sm"><use href="#icon-pill"/></svg></div>
            <input class="form-control" type="file" name="photo" accept="image/*" id="editMedPhotoInput" style="flex:1;">
          </div>
        </div>
        <div class="g2" style="margin-bottom:0;">
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">Time to Take</label><input class="form-control" type="time" name="scheduled_time" id="edit_med_time" required></div>
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">Days</label>
            <select class="form-control" name="days_of_week" id="edit_med_days">
              <option value="Mon,Tue,Wed,Thu,Fri,Sat,Sun">Daily (all 7 days)</option>
              <option value="Mon,Tue,Wed,Thu,Fri">Weekdays only</option>
              <option value="Sat,Sun">Weekends only</option>
            </select>
          </div>
        </div>
      </div>
      <div class="modal-footer" style="display:flex;justify-content:space-between;">
        <button type="button" class="btn btn-ghost" style="color:var(--red);" onclick="deleteMed()">Delete</button>
        <div style="display:flex;gap:8px;">
          <button type="button" class="btn btn-ghost" onclick="document.getElementById('editMedModal').classList.add('hidden')">Cancel</button>
          <button type="submit" class="btn btn-brand">Save Changes</button>
        </div>
      </div>
    </form>
    <form id="deleteMedForm" method="POST" action="index.php?page=elder&tab=schedules" style="display:none;">
        <input type="hidden" name="_action" value="delete_med">
        <input type="hidden" name="id" id="delete_med_id">
    </form>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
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
function openEditMedModal(med) {
    document.getElementById('edit_med_id').value = med.mdn_id || med.id;
    document.getElementById('edit_ms_id').value = med.ms_id || '';
    document.getElementById('edit_med_name').value = med.mdn_Name || med.name;
    document.getElementById('edit_med_dosage').value = med.mdn_Dosage || med.dosage;
    document.getElementById('edit_med_stock').value = med.mdn_StockCount || med.stock;
    document.getElementById('edit_med_time').value = med.ms_ScheduledTime || med.scheduled_time || '08:00';
    document.getElementById('edit_med_days').value = med.ms_DaysOfWeek || med.days || 'Mon,Tue,Wed,Thu,Fri,Sat,Sun';
    const pre = document.getElementById('editMedPhotoPreview');
    const pho = document.getElementById('editMedPhotoPlaceholder');
    if(med.photo_url) { pre.src = med.photo_url; pre.style.display='block'; pho.style.display='none'; }
    else { pre.style.display='none'; pho.style.display='flex'; }
    document.getElementById('editMedModal').classList.remove('hidden');
}
function deleteMed() {
    const id = document.getElementById('edit_med_id').value;
    showConfirmModal('Delete Medicine', 'Are you sure you want to permanently delete this medicine?', () => {
        document.getElementById('delete_med_id').value = id;
        document.getElementById('deleteMedForm').submit();
    });
}
function setupInstantPreview(inputId, previewId, placeholderId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    input.addEventListener('change', function() {
        const preview = document.getElementById(previewId);
        const placeholder = document.getElementById(placeholderId);
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) { preview.src = e.target.result; preview.style.display = 'block'; placeholder.style.display = 'none'; };
            reader.readAsDataURL(this.files[0]);
        }
    });
}
setupInstantPreview('addMedPhotoInput', 'addMedPhotoPreview', 'addMedPhotoPlaceholder');
setupInstantPreview('editMedPhotoInput', 'editMedPhotoPreview', 'editMedPhotoPlaceholder');
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
</script></body></html>
