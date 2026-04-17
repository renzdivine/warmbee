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
      <div class="elder-page active">
        <div style="font-family:'Nunito',sans-serif;font-size:1.5rem;font-weight:900;color:var(--ink);margin-bottom:6px;display:flex;align-items:center;gap:8px;">
          <svg class="icon icon-lg"><use href="#icon-calendar"/></svg> My Appointments
        </div>
        <div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);margin-bottom:20px;font-weight:600;">Your upcoming doctor visits</div>
        <?php if (empty($upcoming)): ?>
          <div class="e-card e-card-p" style="text-align:center;padding:40px;margin-bottom:20px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-calendar"/></svg>
            <div style="font-family:'Nunito';font-weight:700;color:var(--muted);">No upcoming appointments.</div>
          </div>
        <?php else: foreach ($upcoming as $a): 
            $apptDate = $a['apm_DateTime'] ?? $a['appointment_date'] ?? '';
            $doctorName = $a['apm_DoctorName'] ?? $a['doctor_name'] ?? 'Doctor';
            $location = $a['apm_Location'] ?? $a['location'] ?? '';
            $specialty = $a['specialty'] ?? '';
        ?>
        <div class="e-appt-item">
          <div class="e-appt-date">
            <div class="e-appt-month"><?= !empty($apptDate) ? date('M', strtotime($apptDate)) : '' ?></div>
            <div class="e-appt-day"><?= !empty($apptDate) ? date('j', strtotime($apptDate)) : '' ?></div>
          </div>
          <div style="flex:1;">
            <div class="e-appt-name"><?= htmlspecialchars($doctorName) ?></div>
            <div class="e-appt-detail"><?= !empty($specialty) ? htmlspecialchars($specialty) . ' · ' : '' ?><?= !empty($apptDate) ? date('g:i A', strtotime($apptDate)) : '' ?></div>
            <?php if ($location): ?><div class="e-appt-detail"><svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> <?= htmlspecialchars($location) ?></div><?php endif; ?>
          </div>
        </div>
        <?php endforeach; endif; ?>
        <?php if (!empty($past)): ?>
        <div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);margin:24px 0 14px;font-weight:700;display:flex;align-items:center;gap:6px;">
          <svg class="icon icon-sm"><use href="#icon-file-text"/></svg> Doctor's Notes from Past Visits
        </div>
        <div class="e-card">
          <?php foreach ($past as $i => $a): 
                $apptDate = $a['apm_DateTime'] ?? $a['appointment_date'] ?? '';
                $doctorName = $a['apm_DoctorName'] ?? $a['doctor_name'] ?? 'Doctor';
                $notes = $a['apm_ClinicalNotes'] ?? $a['notes'] ?? '';
          ?>
          <div style="padding:16px 20px;<?= $i < count($past)-1 ? 'border-bottom:2px solid var(--rule);' : '' ?>">
            <div style="font-family:'Nunito',sans-serif;font-weight:800;margin-bottom:4px;"><?= htmlspecialchars($doctorName) ?> — <?= !empty($apptDate) ? date('F j', strtotime($apptDate)) : '' ?></div>
            <?php if ($notes): ?><div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);"><?= htmlspecialchars($notes) ?></div><?php endif; ?>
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
function toggleElderSidenav() { const n=document.getElementById('elderSidenav'),o=document.getElementById('elderSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeElderSidenav() { document.getElementById('elderSidenav')?.classList.remove('open'); document.getElementById('elderSideOverlay')?.classList.remove('active'); }
</script>
</body></html>
