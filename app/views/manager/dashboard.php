<?php $pageTitle = 'Home'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php
$activeTab   = $tab ?? 'dashboard';
$elderFull   = $elder ? trim(($elder['user_FirstName'] ?? $elder['first_name'] ?? '') . ' ' . ($elder['user_LastName'] ?? $elder['last_name'] ?? '')) : 'No Elder Linked';
$elderName   = htmlspecialchars($elderFull);
$managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name'] ?? 'Manager');
?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <?php
        $elderBlood  = !empty($elder['user_BloodType']) ? htmlspecialchars($elder['user_BloodType']) : (!empty($elder['blood_type']) ? htmlspecialchars($elder['blood_type']) : '—');
        $lowStock    = $low_stock   ?? [];
        $nextAppt    = $next_appt  ?? null;
        $todayLogs   = $today_logs ?? [];
        $recentLogs  = $recent     ?? [];
        $takenCount  = count(array_filter($todayLogs, fn($l) => ($l['dl_Status'] ?? '') === 'taken'));
        $missedCount = count(array_filter($todayLogs, fn($l) => ($l['dl_Status'] ?? '') === 'missed'));
        $totalToday  = count($todayLogs);
        $photo = $elder['photo_url'] ?? $elder['user_PhotoURL'] ?? '';
      ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Home</div></div>

        <!-- Elder Banner — photo + name + all stats inside -->
        <div class="elder-banner" onclick="openElderModal()" style="cursor:pointer;margin-bottom:20px;padding:28px 32px;flex-wrap:wrap;gap:24px;" title="View elder details">

          <!-- Left: Photo + Name -->
          <div style="display:flex;align-items:center;gap:18px;flex:1;min-width:0;position:relative;z-index:1;">
            <div style="flex-shrink:0;">
              <?php if (!empty($photo)): ?>
                <img src="<?= htmlspecialchars($photo) ?>" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.5);box-shadow:0 4px 20px rgba(0,0,0,0.18);">
              <?php else: ?>
                <div style="width:72px;height:72px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.4);display:flex;align-items:center;justify-content:center;">
                  <svg class="icon" style="color:#fff;width:36px;height:36px;"><use href="#icon-user-circle"/></svg>
                </div>
              <?php endif; ?>
            </div>
            <div style="min-width:0;">
              <div style="font-size:0.63rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,0.6);margin-bottom:3px;">You're caring for</div>
              <div style="font-size:1.45rem;font-weight:900;color:#fff;letter-spacing:-0.3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;line-height:1.15;"><?= $elderName ?></div>
              <div style="display:flex;align-items:center;gap:8px;margin-top:6px;flex-wrap:wrap;">
                <?php if ($elderBlood !== '—'): ?>
                <span style="background:rgba(255,255,255,0.18);border:1px solid rgba(255,255,255,0.3);border-radius:var(--r-pill);padding:2px 10px;font-size:0.7rem;font-weight:800;color:#fff;"><?= $elderBlood ?></span>
                <?php endif; ?>
                <span style="font-size:0.7rem;color:rgba(255,255,255,0.6);font-weight:600;">Tap to view full profile</span>
              </div>
            </div>
          </div>

          <!-- Right: Stats row -->
          <div style="display:flex;align-items:center;gap:1px;flex-shrink:0;position:relative;z-index:1;background:rgba(255,255,255,0.12);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-xl);overflow:hidden;">
            <div style="padding:14px 22px;text-align:center;min-width:90px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= $takenCount ?> <span style="font-size:0.85rem;font-weight:700;color:rgba(255,255,255,0.65);">/ <?= $totalToday ?></span></div>
              <div style="font-size:0.6rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:4px;text-transform:uppercase;letter-spacing:0.5px;">Taken Today</div>
            </div>
            <div style="width:1px;height:40px;background:rgba(255,255,255,0.2);flex-shrink:0;"></div>
            <div style="padding:14px 22px;text-align:center;min-width:90px;">
              <div style="font-size:1.4rem;font-weight:900;color:<?= $missedCount > 0 ? 'rgba(255,180,180,1)' : '#fff' ?>;line-height:1;"><?= $missedCount ?></div>
              <div style="font-size:0.6rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:4px;text-transform:uppercase;letter-spacing:0.5px;">Missed Today</div>
            </div>
            <div style="width:1px;height:40px;background:rgba(255,255,255,0.2);flex-shrink:0;"></div>
            <div style="padding:14px 22px;text-align:center;min-width:90px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= $adherence ?>%</div>
              <div style="font-size:0.6rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:4px;text-transform:uppercase;letter-spacing:0.5px;">Doses On Time</div>
            </div>
          </div>

        </div>

        <!-- Two-column: Today's Medicines + Low Stock + Next Appointment -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

          <!-- Today's Medicines -->
          <div class="card">
            <div class="card-header">
              <span class="card-header-title">Today's Medicines</span>
              <span class="badge badge-brand"><?= date('M j') ?></span>
            </div>
            <?php if (empty($todayLogs)): ?>
            <div style="padding:24px 20px;text-align:center;">
              <svg class="icon icon-xl" style="color:var(--muted-2);margin-bottom:8px;"><use href="#icon-pill"/></svg>
              <div class="small text-muted">No medicines scheduled today.</div>
            </div>
            <?php else: ?>
            <div style="padding:0 20px 8px;">
              <div style="margin:12px 0 14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                  <span class="tiny fw-700" style="color:var(--muted);">Progress</span>
                  <span class="tiny fw-800" style="color:var(--brand);"><?= $totalToday > 0 ? round(($takenCount/$totalToday)*100) : 0 ?>%</span>
                </div>
                <div style="height:8px;background:var(--canvas-2);border-radius:var(--r-pill);overflow:hidden;">
                  <div style="height:100%;background:var(--brand);border-radius:var(--r-pill);width:<?= $totalToday > 0 ? round(($takenCount/$totalToday)*100) : 0 ?>%;transition:width 0.6s ease;"></div>
                </div>
              </div>
              <?php foreach ($todayLogs as $log): ?>
              <?php
                $st = $log['dl_Status'] ?? 'pending';
                $dotColor = $st === 'taken' ? 'var(--brand)' : ($st === 'missed' ? 'var(--red)' : 'var(--muted-2)');
              ?>
              <div class="log-row" style="opacity:<?= $st === 'missed' ? '0.55' : '1' ?>;">
                <div class="log-dot" style="background:<?= $dotColor ?>;flex-shrink:0;"></div>
                <div style="flex:1;min-width:0;">
                  <div class="small fw-700" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($log['mdn_Name'] ?? '—') ?> <span class="tiny text-muted"><?= htmlspecialchars($log['mdn_Dosage'] ?? '') ?></span></div>
                  <div class="tiny text-muted"><?= !empty($log['ms_ScheduledTime']) ? date('g:i A', strtotime($log['ms_ScheduledTime'])) : '—' ?></div>
                </div>
                <?php if ($st === 'taken'): ?><span class="badge badge-brand" style="font-size:0.6rem;flex-shrink:0;">Taken</span>
                <?php elseif ($st === 'missed'): ?><span class="badge badge-red" style="font-size:0.6rem;flex-shrink:0;">Missed</span>
                <?php else: ?>
                <button type="button" class="btn btn-sm" style="background:var(--green-l);color:var(--green);border:1.5px solid var(--green);font-size:0.6rem;padding:4px 10px;flex-shrink:0;" onclick="mgrMarkTaken(<?= (int)($log['dl_id'] ?? 0) ?>, <?= (int)($log['ms_id'] ?? 0) ?>, <?= (int)($elder['user_id'] ?? 0) ?>, this)">
                  <svg class="icon icon-sm" style="width:12px;height:12px;"><use href="#icon-check"/></svg> Take
                </button>
                <?php endif; ?>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>

          <!-- Right column: Low Stock + Next Appointment stacked -->
          <div style="display:flex;flex-direction:column;gap:20px;">

            <!-- Low Stock -->
            <div class="card">
              <div class="card-header">
                <span class="card-header-title">Low Stock</span>
                <a href="index.php?page=manager&tab=medicines" class="btn btn-ghost btn-sm">Manage</a>
              </div>
              <div style="padding:0 20px 8px;">
                <?php if (empty($lowStock)): ?>
                <div style="padding:16px 0;text-align:center;">
                  <svg class="icon icon-lg" style="color:var(--brand);margin-bottom:6px;"><use href="#icon-check-circle"/></svg>
                  <div class="small text-muted">All medicines are well stocked.</div>
                </div>
                <?php else: foreach ($lowStock as $med): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1.5px solid var(--rule);">
                  <?php $medPhoto = $med['mdn_PhotoURL'] ?? $med['photo_url'] ?? ''; ?>
                  <?php if (!empty($medPhoto)): ?>
                  <img src="<?= htmlspecialchars($medPhoto) ?>" style="width:34px;height:34px;border-radius:8px;object-fit:cover;border:1.5px solid var(--rule);flex-shrink:0;">
                  <?php else: ?>
                  <div style="width:34px;height:34px;border-radius:8px;background:var(--amber-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--amber);"><use href="#icon-pill"/></svg></div>
                  <?php endif; ?>
                  <div style="flex:1;min-width:0;">
                    <div class="small fw-700" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($med['mdn_Name'] ?? $med['name'] ?? '—') ?></div>
                    <div class="tiny text-muted"><?= htmlspecialchars($med['mdn_Dosage'] ?? $med['dosage'] ?? '') ?></div>
                  </div>
                  <span class="badge" style="background:var(--amber-l);color:var(--amber);font-size:0.65rem;flex-shrink:0;"><?= (int)($med['mdn_StockCount'] ?? $med['stock'] ?? 0) ?> left</span>
                </div>
                <?php endforeach; endif; ?>
              </div>
            </div>

            <!-- Next Appointment -->
            <div class="card">
              <div class="card-header">
                <span class="card-header-title">Next Appointment</span>
                <a href="index.php?page=manager&tab=appointments" class="btn btn-ghost btn-sm">View all</a>
              </div>
              <div style="padding:12px 20px 16px;">
                <?php if (!$nextAppt): ?>
                <div style="padding:16px 0;text-align:center;">
                  <svg class="icon icon-lg" style="color:var(--muted-2);margin-bottom:6px;"><use href="#icon-stethoscope"/></svg>
                  <div class="small text-muted">No upcoming appointments.</div>
                </div>
                <?php else:
                  $apptDt   = strtotime($nextAppt['apm_DateTime']);
                  $diff     = $apptDt - time();
                  $days     = (int)floor($diff / 86400);
                  if (date('Y-m-d', $apptDt) === date('Y-m-d'))           { $urgColor = 'var(--red)';   $urgLabel = 'Today'; }
                  elseif (date('Y-m-d', $apptDt) === date('Y-m-d', strtotime('tomorrow'))) { $urgColor = 'var(--amber)'; $urgLabel = 'Tomorrow'; }
                  elseif ($days <= 7)                                       { $urgColor = 'var(--brand)'; $urgLabel = "In {$days} days"; }
                  else                                                      { $urgColor = 'var(--muted)'; $urgLabel = date('M j', $apptDt); }
                ?>
                <div style="display:flex;gap:14px;align-items:center;">
                  <div style="background:var(--canvas-2);border:2px solid var(--rule);border-radius:12px;padding:8px 12px;text-align:center;min-width:54px;flex-shrink:0;">
                    <div style="font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--muted);letter-spacing:0.5px;"><?= date('M', $apptDt) ?></div>
                    <div style="font-size:1.5rem;font-weight:900;color:var(--ink);line-height:1.1;"><?= date('d', $apptDt) ?></div>
                    <div style="font-size:0.6rem;font-weight:800;color:<?= $urgColor ?>;margin-top:2px;"><?= $urgLabel ?></div>
                  </div>
                  <div style="flex:1;min-width:0;display:flex;flex-direction:column;justify-content:center;gap:4px;">
                    <div class="small fw-800" style="color:var(--ink);"><?= htmlspecialchars($nextAppt['apm_DoctorName'] ?? '—') ?></div>
                    <div class="tiny text-muted" style="display:flex;align-items:center;gap:4px;"><svg class="icon icon-sm"><use href="#icon-clock"/></svg> <?= date('g:i A', $apptDt) ?></div>
                    <?php if (!empty($nextAppt['apm_Location'])): ?>
                    <div class="tiny text-muted" style="display:flex;align-items:center;gap:4px;"><svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> <?= htmlspecialchars($nextAppt['apm_Location']) ?></div>
                    <?php endif; ?>
                  </div>
                </div>
                <?php endif; ?>
              </div>
            </div>

          </div><!-- end right column -->
        </div><!-- end main grid -->
      </div>
    </div>
  </div>
</div>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>

<!-- Elder Info Modal -->
<div id="elderInfoModal" style="display:none;position:fixed;inset:0;z-index:9999;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:20px;max-width:420px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,0.2);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <!-- Header -->
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
      <div style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Elder Profile</div>
      <button onclick="closeElderModal()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <!-- Body -->
    <div style="padding:16px 20px;">
      <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px;">
        <div id="eim-avatar"></div>
        <div><div id="eim-name" style="font-size:1.1rem;font-weight:900;color:var(--ink);"></div><div id="eim-id" style="font-size:0.8rem;color:var(--muted);font-weight:600;margin-top:3px;"></div></div>
      </div>
      <div style="border:1.5px solid var(--rule);border-radius:var(--r-lg);overflow:hidden;">
        <div style="display:flex;align-items:center;gap:12px;padding:11px 14px;border-bottom:1.5px solid var(--rule);">
          <svg class="icon icon-sm" style="color:var(--muted);flex-shrink:0;"><use href="#icon-phone"/></svg>
          <span class="tiny fw-700 text-muted" style="min-width:80px;">Phone</span>
          <span id="eim-phone" class="small fw-700" style="color:var(--ink);"></span>
        </div>
        <div style="display:flex;align-items:center;gap:12px;padding:11px 14px;border-bottom:1.5px solid var(--rule);">
          <svg class="icon icon-sm" style="color:var(--muted);flex-shrink:0;"><use href="#icon-droplet"/></svg>
          <span class="tiny fw-700 text-muted" style="min-width:80px;">Blood Type</span>
          <span id="eim-blood" class="small fw-700" style="color:var(--ink);"></span>
        </div>
        <div style="display:flex;align-items:center;gap:12px;padding:11px 14px;border-bottom:1.5px solid var(--rule);">
          <svg class="icon icon-sm" style="color:var(--muted);flex-shrink:0;"><use href="#icon-alert-triangle"/></svg>
          <span class="tiny fw-700 text-muted" style="min-width:80px;">Allergies</span>
          <span id="eim-allergy" class="small fw-700" style="color:var(--ink);"></span>
        </div>
        <div style="display:flex;align-items:center;gap:12px;padding:11px 14px;">
          <svg class="icon icon-sm" style="color:var(--muted);flex-shrink:0;"><use href="#icon-link"/></svg>
          <span class="tiny fw-700 text-muted" style="min-width:80px;">Connect Code</span>
          <span id="eim-pair" class="small fw-800" style="color:var(--ink);font-family:'DM Mono',monospace;letter-spacing:1px;"></span>
        </div>
      </div>
    </div>
    <!-- Footer -->
    <div style="padding:14px 20px;border-top:1.5px solid var(--rule);display:flex;justify-content:flex-end;">
      <button onclick="closeElderModal()" class="btn btn-brand">Close</button>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
<?php
$elderPhone   = htmlspecialchars($elder['phone']        ?? $elder['user_PhoneNumber'] ?? '—');
$elderBloodJs = htmlspecialchars($elder['blood_type']   ?? $elder['user_BloodType']   ?? '—');
$elderAllergy = htmlspecialchars($elder['allergies']    ?? $elder['user_Allergies']   ?? '—');
$elderPair    = htmlspecialchars($elder['pairing_code'] ?? $elder['user_PairingCode'] ?? '—');
$elderPhoto   = htmlspecialchars($elder['photo_url']    ?? $elder['user_PhotoURL']    ?? '');
$elderIdNum   = (int)($elder['user_id'] ?? $elder['id'] ?? 0);
?>
const elderInfo = {
  name:    <?= json_encode($elderFull) ?>,
  id:      <?= json_encode('Elder') ?>,
  phone:   <?= json_encode($elderPhone) ?>,
  blood:   <?= json_encode($elderBloodJs) ?>,
  allergy: <?= json_encode($elderAllergy) ?>,
  pair:    <?= json_encode($elderPair) ?>,
  photo:   <?= json_encode($elderPhoto) ?>,
};
function openElderModal() {
  document.getElementById('eim-name').textContent    = elderInfo.name;
  document.getElementById('eim-id').textContent      = elderInfo.id;
  document.getElementById('eim-phone').textContent   = elderInfo.phone  || '—';
  document.getElementById('eim-blood').textContent   = elderInfo.blood  || '—';
  document.getElementById('eim-allergy').textContent = elderInfo.allergy || '—';
  document.getElementById('eim-pair').textContent    = elderInfo.pair   || '—';
  const av = document.getElementById('eim-avatar');
  if (elderInfo.photo) {
    av.innerHTML = `<img src="${elderInfo.photo}" style="width:72px;height:72px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);">`;
  } else {
    av.innerHTML = `<div style="width:72px;height:72px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;"><svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="var(--bee-d)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>`;
  }
  document.getElementById('elderInfoModal').style.display = 'flex';
}
function closeElderModal() { document.getElementById('elderInfoModal').style.display = 'none'; }
document.getElementById('elderInfoModal').addEventListener('click', function(e) { if (e.target === this) closeElderModal(); });
let lastActivityHash = '';
function updateRecentActivity() {
  fetch('index.php?page=api&action=recent_activity')
    .then(res => res.json())
    .then(data => {
      if (!data.logs || !data.logs.length) return;
      const hash = JSON.stringify(data.logs);
      if (hash === lastActivityHash) return;
      lastActivityHash = hash;
      const cards = document.querySelectorAll('.card');
      let contentDiv = null;
      for (const card of cards) {
        const title = card.querySelector('.card-header-title');
        if (title && title.textContent.includes('Recent Activity')) {
          contentDiv = card.querySelector('div[style*="padding:0 20px"]');
          break;
        }
      }
      if (!contentDiv) return;
      contentDiv.innerHTML = data.logs.map(log => {
        const dotColor = log.dot === 'taken' ? 'var(--brand)' : (log.dot === 'missed' ? 'var(--red)' : 'var(--muted-2)');
        return `<div class="log-row"><div class="log-dot" style="background:${dotColor};flex-shrink:0;"></div><div style="flex:1;min-width:0;"><div class="small fw-700" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${log.medicine} — ${log.status}</div><div class="tiny text-muted">${log.date} · ${log.time}</div></div><span class="log-time" style="flex-shrink:0;">${log.date}</span></div>`;
      }).join('');
    })
    .catch(() => {});
}
setInterval(updateRecentActivity, 10000);
updateRecentActivity();

function mgrMarkTaken(dlId, msId, userId, btn) {
  btn.disabled = true;
  btn.innerHTML = '...';
  var fd = new FormData();
  fd.append('dl_id', dlId);
  fd.append('ms_id', msId);
  fd.append('user_id', userId);
  fetch('index.php?page=api&action=mark_taken_by_manager', { method: 'POST', body: fd })
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.success && data.marked) {
        btn.outerHTML = '<span class="badge badge-brand" style="font-size:0.6rem;flex-shrink:0;">Taken</span>';
        if (typeof showToast === 'function') showToast('success', 'Marked as taken!');
      } else if (data.success && !data.marked) {
        btn.outerHTML = '<span class="badge badge-brand" style="font-size:0.6rem;flex-shrink:0;">Taken</span>';
        if (typeof showToast === 'function') showToast('info', 'Already marked as taken.');
      } else {
        btn.disabled = false;
        btn.innerHTML = '<svg class="icon icon-sm" style="width:12px;height:12px;"><use href="#icon-check"/></svg> Take';
        if (typeof showToast === 'function') showToast('error', data.msg || 'Failed to mark as taken.');
      }
    }).catch(function() {
      btn.disabled = false;
      btn.innerHTML = '<svg class="icon icon-sm" style="width:12px;height:12px;"><use href="#icon-check"/></svg> Take';
    });
}
</script>
</body></html>
