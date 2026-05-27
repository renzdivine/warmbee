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
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-pill"/></svg>
            <div class="h3">No medicines yet</div>
            <div class="small text-muted mt-6">Your caregiver will add medicines here.</div>
          </div>
        <?php else: ?>
        <?php $allDays = ['Mon','Tue','Wed','Thu','Fri','Sat','Sun']; ?>
        <div class="flex-between mb-14">
          <div class="small text-muted"><?= count($medicines) ?> Medicine<?= count($medicines) !== 1 ? 's' : '' ?></div>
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
              </tr>
            </thead>
            <tbody>
              <?php foreach ($medicines as $m):
                $stock      = (int)($m['mdn_StockCount'] ?? $m['stock'] ?? 0);
                $isActive   = (int)($m['ms_IsActive'] ?? $m['is_active'] ?? 1);
                $schedTime  = $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '';
                $name       = $m['mdn_Name'] ?? $m['name'] ?? 'Unknown';
                $dosage     = $m['mdn_Dosage'] ?? $m['dosage'] ?? '';
                $notes      = $m['mdn_Notes'] ?? $m['notes'] ?? '';
                $photo      = $m['mdn_PhotoURL'] ?? $m['photo_url'] ?? '';
                $daysStr    = $m['ms_DaysOfWeek'] ?? $m['days'] ?? 'Mon,Tue,Wed,Thu,Fri,Sat,Sun';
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
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
</body></html>
