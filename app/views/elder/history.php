<?php $pageTitle = 'Quest History'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'history'; ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">
        <div style="font-family:'Nunito',sans-serif;font-size:1.5rem;font-weight:900;color:var(--ink);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
          <svg class="icon icon-lg"><use href="#icon-file-text"/></svg> Quest History
        </div>
        <?php if (empty($dates)): ?>
          <div class="e-card e-card-p" style="text-align:center;padding:40px;">
            <div style="font-family:'Nunito';font-weight:700;color:var(--muted);">No history yet!</div>
          </div>
        <?php else: ?>
        <?php foreach ($dates as $day):
          $dayLogs   = $day['logs'];
          $allTaken  = count($dayLogs) > 0 && count(array_filter($dayLogs, fn($l) => ($l['dl_Status'] ?? $l['status'] ?? '') !== 'taken')) === 0;
          $hasMissed = count(array_filter($dayLogs, fn($l) => ($l['dl_Status'] ?? $l['status'] ?? '') === 'missed')) > 0;
          $isToday   = $day['date'] === date('Y-m-d');
        ?>
        <div class="e-card" style="margin-bottom:16px;">
          <div class="e-card-header">
            <div class="e-card-title"><?= date('F j, Y', strtotime($day['date'])) ?></div>
            <?php if ($isToday): ?><span class="badge badge-brand">Today</span>
            <?php elseif ($allTaken): ?><span class="badge badge-green" style="background:var(--green-l);color:var(--green);">Perfect Day! <svg class="icon icon-sm"><use href="#icon-star"/></svg></span>
            <?php elseif ($hasMissed): ?><span class="badge badge-red">Missed Dose</span>
            <?php endif; ?>
          </div>
          <?php if (empty($dayLogs)): ?>
            <div class="e-card-p"><div class="e-history-time">No records for this day.</div></div>
          <?php else: ?>
          <div style="padding:0;">
            <?php foreach ($dayLogs as $i => $log): 
                  $mStatus = $log['dl_Status'] ?? $log['status'] ?? 'pending';
                  $mName = $log['mdn_Name'] ?? $log['medicine_name'] ?? 'Medicine';
                  $mDosage = $log['mdn_Dosage'] ?? $log['dosage'] ?? '';
                  $mTaken = $log['dl_ActionTimestamp'] ?? $log['taken_at'] ?? null;
            ?>
            <div class="e-history-row" <?= $i === count($dayLogs)-1 ? 'style="border-bottom:none;"' : '' ?>>
              <div class="e-history-dot" style="background:<?= $mStatus === 'taken' ? 'var(--brand)' : ($mStatus === 'missed' ? 'var(--red)' : 'var(--muted-2)') ?>;"></div>
              <div style="flex:1;">
                <div class="e-history-med" style="<?= $mStatus === 'missed' ? 'color:var(--red)' : '' ?>">
                  <svg class="icon icon-sm" style="color:<?= $mStatus === 'taken' ? 'var(--green)' : ($mStatus === 'missed' ? 'var(--red)' : 'var(--muted)') ?>">
                    <use href="#<?= $mStatus === 'taken' ? 'icon-check-circle' : ($mStatus === 'missed' ? 'icon-x-circle' : 'icon-clock') ?>"/>
                  </svg>
                  <?= htmlspecialchars($mName) ?> <?= htmlspecialchars($mDosage) ?>
                </div>
                <div class="e-history-time"><?= $mTaken ? date('g:i A', strtotime($mTaken)) . ' · ' . ucfirst($mStatus) : ucfirst($mStatus) ?></div>
              </div>
              <?php if ($mStatus === 'taken'): ?>
                <span style="font-size:1rem;font-weight:800;color:var(--bee);display:flex;align-items:center;gap:4px;">+10 <svg class="icon icon-sm"><use href="#icon-droplet"/></svg></span>
              <?php elseif ($mStatus === 'missed'): ?>
                <svg class="icon icon-lg" style="color:var(--muted)"><use href="#icon-frown"/></svg>
              <?php endif; ?>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>
        <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<script src="assets/javascript/app.js"></script>
<script>
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
</script>
</body></html>
