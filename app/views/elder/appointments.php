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
          <div class="h2" style="display:flex;align-items:center;gap:8px;"><svg class="icon icon-lg"><use href="#icon-stethoscope"/></svg> Appointments</div>
        </div>

        <?php if (empty($upcoming)): ?>
          <div class="card card-p" style="text-align:center;padding:40px;margin-bottom:20px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-stethoscope"/></svg>
            <div class="h3" style="margin-bottom:6px;">No upcoming appointments</div>
            <div class="small text-muted">Your caregiver will add them here.</div>
          </div>
        <?php else: ?>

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
              $accentBg = '#fffbeb'; $accentBorder = '#f59e0b'; $accentText = '#b45309'; $timeColor = '#b45309';
              $badge = '<span style="font-size:0.68rem;font-weight:800;color:#b45309;background:#fef3c7;border:1.5px solid #f59e0b40;padding:3px 10px;border-radius:99px;">Tomorrow</span>';
              $topBar = '<div style="height:3px;background:linear-gradient(90deg,#f59e0b,#fbbf24);"></div>';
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
          <div style="background:#fff;border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);transition:box-shadow 0.2s;"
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
          <div style="background:#fff;border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;box-shadow:var(--shadow-xs);">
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
<script src="assets/js/app.js?v=<?= time() ?>"></script>
</body></html>
