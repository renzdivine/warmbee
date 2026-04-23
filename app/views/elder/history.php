<?php $pageTitle = 'History'; ?>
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
          <svg class="icon icon-lg"><use href="#icon-file-text"/></svg> History
        </div>
        <div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);margin-bottom:20px;font-weight:600;">Your medication intake records</div>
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
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
</script>
</body></html>
