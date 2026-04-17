<?php $pageTitle = 'Dose Log'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'doselog'; $managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name']); ?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Dose Log</div><div class="small text-muted mt-6">Historical record of medications</div></div>
        <form method="GET" action="index.php" class="flex-between mb-14">
          <input type="hidden" name="page" value="manager">
          <input type="hidden" name="tab" value="doselog">
          <div class="small text-muted">Showing: <strong><?= date('M j, Y', strtotime($date)) ?></strong></div>
          <div class="flex-gap">
            <input class="form-control" type="date" name="date" value="<?= htmlspecialchars($date) ?>" style="padding:8px 12px;width:auto;">
            <button type="submit" class="btn btn-brand btn-sm">Filter</button>
          </div>
        </form>
        <?php if (empty($logs)): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-file-text"/></svg>
            <div class="h3">No records for this date</div>
          </div>
        <?php else: ?>
        <div class="table-wrap">
          <table>
            <thead><tr><th>Medicine</th><th>Scheduled</th><th>Status</th><th>Taken At</th><th>Alert Sent?</th></tr></thead>
            <tbody>
              <?php foreach ($logs as $log): 
                    $mName = $log['mdn_Name'] ?? $log['medicine_name'] ?? 'Unknown';
                    $mDosage = $log['mdn_Dosage'] ?? $log['dosage'] ?? '';
                    $mTime = $log['ms_ScheduledTime'] ?? $log['scheduled_at'] ?? '';
                    $mStatus = $log['dl_Status'] ?? $log['status'] ?? 'pending';
                    $mTaken = $log['dl_ActionTimestamp'] ?? $log['taken_at'] ?? null;
              ?>
              <tr>
                <td class="td-name"><?= htmlspecialchars($mName) ?> <span class="tiny text-muted"><?= htmlspecialchars($mDosage) ?></span></td>
                <td class="mono" style="font-size:0.75rem;"><?= !empty($mTime) ? date('g:i A', strtotime($mTime)) : '--:--' ?></td>
                <td>
                  <?php if ($mStatus === 'taken'): ?><span class="badge badge-brand">Taken</span>
                  <?php elseif ($mStatus === 'missed'): ?><span class="badge badge-red">Missed</span>
                  <?php else: ?><span class="badge badge-neutral">Pending</span><?php endif; ?>
                </td>
                <td class="mono" style="font-size:0.75rem;color:var(--muted);"><?= $mTaken ? date('g:i A', strtotime($mTaken)) : '—' ?></td>
                <td><?= $mStatus === 'missed' ? '<span class="badge badge-red">Sent</span>' : '<span class="badge badge-neutral">No</span>' ?></td>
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
<script src="assets/javascript/app.js"></script>
<script>
function toggleMgrSidenav() { const n=document.getElementById('mgrSidenav'),o=document.getElementById('mgrSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
</script>
</body></html>
