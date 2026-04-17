<?php $pageTitle = 'Schedules'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'schedules'; $managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name']); ?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Medication Schedules</div><div class="small text-muted mt-6">View and edit routine timings</div></div>
        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($medicines) ?> active schedules</div>
        </div>
        <?php if (empty($medicines)): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-clock"/></svg>
            <div class="h3">No schedules yet</div>
            <div class="small text-muted mt-6"><a href="index.php?page=manager&tab=medicines" style="color:var(--brand);">Add medicines first</a> to see schedules here.</div>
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
          <div style="background:<?= $isLow ? 'var(--bee-lll)' : 'var(--surface)' ?>;border:1.5px solid <?= $isLow ? 'var(--bee-l)' : 'var(--rule)' ?>;border-radius:var(--r-lg);padding:18px 20px;display:flex;align-items:center;gap:16px;box-shadow:var(--shadow-xs);">
            <div style="background:<?= $isLow ? 'var(--amber-l)' : 'var(--brand-ll)' ?>;border-radius:var(--r-md);padding:10px 14px;text-align:center;min-width:80px;flex-shrink:0;">
              <div class="tiny fw-800" style="color:<?= $isLow ? 'var(--amber)' : 'var(--brand-dd)' ?>;text-transform:uppercase;"><?= !empty($schedTime) ? date('g:i A', strtotime($schedTime)) : '--:--' ?></div>
              <div class="small fw-800" style="color:<?= $isLow ? 'var(--amber)' : 'var(--brand-dd)' ?>;margin-top:2px;"><?= htmlspecialchars($freq) ?></div>
            </div>
            <div style="flex:1;">
              <div class="small fw-800"><?= htmlspecialchars($name) ?> <?= htmlspecialchars($dosage) ?></div>
              <div class="tiny text-muted mt-6">Stock: <?= $stock ?> remaining<?= $isLow ? ' · ⚠ Low stock' : '' ?></div>
            </div>
            <?php if ($isLow): ?><span class="badge badge-amber">Stock Low</span><?php else: ?><span class="badge badge-brand">Active</span><?php endif; ?>
            <a href="index.php?page=manager&tab=medicines" class="btn btn-ghost btn-sm">Edit</a>
          </div>
          <?php endforeach; ?>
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
