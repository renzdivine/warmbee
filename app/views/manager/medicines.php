<?php $pageTitle = 'Medicines'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = 'medicines';
$managerName = htmlspecialchars($manager['cm_FullName'] ?? $_SESSION['user_name'] ?? 'Manager');
$elderFull   = $elder ? trim(($elder['user_FirstName'] ?? '') . ' ' . ($elder['user_LastName'] ?? '')) : 'No Elder Linked';
$elderName   = htmlspecialchars($elderFull);
?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?>
        <div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div>
      <?php endif; ?>
      <div class="page active">
        <div class="page-title-bar">
          <div class="h2">Medicines</div>
          <div class="small text-muted mt-6">Prescriptions &amp; Inventory for <?= $elderName ?></div>
        </div>
        <?php if (!$elder): ?>
          <div class="alert alert-warn mb-14">
            <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-alert-triangle"/></svg>
            <div>No elder is linked to your account yet. Link an elder first to manage medicines.</div>
          </div>
        <?php else: ?>
        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($medicines) ?> medicines registered</div>
          <button class="btn btn-brand" onclick="document.getElementById('addMedModal').classList.remove('hidden')">
            <svg class="icon icon-sm"><use href="#icon-plus"/></svg> Add Medicine
          </button>
        </div>
        <?php if (!empty($low_stock)): foreach ($low_stock as $ls): ?>
        <div class="alert alert-warn mb-14">
          <svg class="icon icon-sm" style="flex-shrink:0;"><use href="#icon-alert-triangle"/></svg>
          <div><strong><?= htmlspecialchars($ls['mdn_Name']) ?> <?= htmlspecialchars($ls['mdn_Dosage']) ?></strong> is critically low — only <strong><?= (int)$ls['mdn_StockCount'] ?></strong> remaining.</div>
        </div>
        <?php endforeach; endif; ?>
        <?php if (empty($medicines)): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-pill"/></svg>
            <div class="h3">No medicines yet</div>
            <div class="small text-muted mt-6">Add a medicine to get started tracking doses.</div>
          </div>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Medicine</th><th>Dosage</th><th>Scheduled Time</th><th>Days</th><th>Stock</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
              <?php foreach ($medicines as $m): ?>
              <tr>
                <td class="td-name"><?= htmlspecialchars($m['mdn_Name']) ?></td>
                <td class="mono" style="font-size:0.75rem;"><?= htmlspecialchars($m['mdn_Dosage']) ?></td>
                <td><?= $m['ms_ScheduledTime'] ? date('g:i A', strtotime($m['ms_ScheduledTime'])) : '—' ?></td>
                <td class="tiny text-muted"><?= htmlspecialchars($m['ms_DaysOfWeek'] ?? 'Daily') ?></td>
                <td>
                  <?php
                    $stock = (int)$m['mdn_StockCount'];
                    $stockPct = min(100, ($stock / 30) * 100);
                    $stockColor = $stock <= 10 ? 'var(--red)' : ($stock <= 15 ? 'var(--amber)' : 'var(--brand)');
                  ?>
                  <div class="small fw-700" style="color:<?= $stockColor ?>"><?= $stock ?></div>
                  <div class="stock-bar" style="width:70px;"><div class="stock-fill" style="width:<?= $stockPct ?>%;background:<?= $stockColor ?>;"></div></div>
                </td>
                <td>
                  <?php $isActive = ($m['ms_IsActive'] ?? 1); ?>
                  <span class="badge <?= $isActive ? 'badge-brand' : 'badge-neutral' ?>"><?= $isActive ? 'Active' : 'Inactive' ?></span>
                </td>
                <td>
                  <div class="flex-gap">
                    <button class="btn btn-ghost btn-sm" onclick='openEditMedModal(<?= json_encode([
                      "id"             => $m["mdn_id"],
                      "name"           => $m["mdn_Name"],
                      "dosage"         => $m["mdn_Dosage"],
                      "stock"          => $m["mdn_StockCount"],
                      "scheduled_time" => $m["ms_ScheduledTime"] ?? "08:00",
                      "ms_id"          => $m["ms_id"] ?? 0,
                      "days"           => $m["ms_DaysOfWeek"] ?? "Mon,Tue,Wed,Thu,Fri,Sat,Sun",
                      "is_active"      => $m["ms_IsActive"] ?? 1,
                    ], JSON_HEX_APOS) ?>)'>
                      <svg class="icon icon-sm"><use href="#icon-edit"/></svg> Edit
                    </button>
                    <form method="POST" action="index.php?page=manager&tab=medicines" style="display:inline;" onsubmit="return confirm('Delete this medicine and all its schedule/logs?');">
                      <input type="hidden" name="_action" value="delete">
                      <input type="hidden" name="id" value="<?= $m['mdn_id'] ?>">
                      <button type="submit" class="btn btn-sm" style="background:var(--red-l);color:var(--red);border:1.5px solid var(--red);">
                        <svg class="icon icon-sm"><use href="#icon-trash"/></svg> Remove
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
    <div class="modal-header">
      <span class="modal-title">Add Medicine</span>
      <button class="modal-close" onclick="document.getElementById('addMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=medicines">
      <input type="hidden" name="_action" value="add">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Medicine Name</label><input class="form-control" name="name" placeholder="e.g., Aspirin" required></div>
        <div class="form-group"><label class="form-label">Dosage</label><input class="form-control" name="dosage" placeholder="e.g., 100mg" required></div>
        <div class="form-group"><label class="form-label">Initial Stock Count</label><input class="form-control" type="number" name="stock" placeholder="30" min="0" required></div>
        <div class="form-group"><label class="form-label">Scheduled Time</label><input class="form-control" type="time" name="scheduled_time" value="08:00" required></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Days of Week</label>
          <select class="form-control" name="days_of_week">
            <option value="Mon,Tue,Wed,Thu,Fri,Sat,Sun">Daily (all 7 days)</option>
            <option value="Mon,Tue,Wed,Thu,Fri">Weekdays only</option>
            <option value="Sat,Sun">Weekends only</option>
          </select>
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
    <div class="modal-header">
      <span class="modal-title">Edit Medicine</span>
      <button class="modal-close" onclick="document.getElementById('editMedModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=medicines">
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id"    id="editMedId">
      <input type="hidden" name="ms_id" id="editMedMsId">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Medicine Name</label><input class="form-control" name="name" id="editMedName" required></div>
        <div class="form-group"><label class="form-label">Dosage</label><input class="form-control" name="dosage" id="editMedDosage" required></div>
        <div class="form-group"><label class="form-label">Stock Remaining</label><input class="form-control" type="number" name="stock" id="editMedStock" min="0" required></div>
        <div class="form-group"><label class="form-label">Scheduled Time</label><input class="form-control" type="time" name="scheduled_time" id="editMedTime" required></div>
        <div class="form-group"><label class="form-label">Days of Week</label>
          <select class="form-control" name="days_of_week" id="editMedDays">
            <option value="Mon,Tue,Wed,Thu,Fri,Sat,Sun">Daily (all 7 days)</option>
            <option value="Mon,Tue,Wed,Thu,Fri">Weekdays only</option>
            <option value="Sat,Sun">Weekends only</option>
          </select>
        </div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Status</label>
          <select class="form-control" name="is_active" id="editMedStatus">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
          </select>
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
<script src="assets/js/app.js"></script>
<script>
function openEditMedModal(m) {
  document.getElementById('editMedId').value      = m.id;
  document.getElementById('editMedMsId').value    = m.ms_id;
  document.getElementById('editMedName').value    = m.name;
  document.getElementById('editMedDosage').value  = m.dosage;
  document.getElementById('editMedStock').value   = m.stock;
  document.getElementById('editMedTime').value    = (m.scheduled_time || '08:00').substring(0,5);
  document.getElementById('editMedStatus').value  = m.is_active;
  // Match days dropdown
  const daysEl = document.getElementById('editMedDays');
  const days = m.days || 'Mon,Tue,Wed,Thu,Fri,Sat,Sun';
  for (let opt of daysEl.options) { if (opt.value === days) { opt.selected = true; break; } }
  document.getElementById('editMedModal').classList.remove('hidden');
}
function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav'), overlay = document.getElementById('mgrSideOverlay');
  if (window.innerWidth <= 900) { const o = !nav.classList.contains('open'); nav.classList.toggle('open', o); if(overlay) overlay.classList.toggle('active', o); }
  else nav.classList.toggle('collapsed');
}
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash');
if (flash) showToast(flash.dataset.type, flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
</script>
</body>
</html>
