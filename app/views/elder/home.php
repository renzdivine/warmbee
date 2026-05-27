<?php $pageTitle = 'Home'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'home'; $elderName = htmlspecialchars($elder['name'] ?? 'Elder'); ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">

        <div class="page-title-bar"><div class="h2">Home</div></div>

        <?php
          $totalToday  = ($stats['taken'] ?? 0) + ($stats['pending'] ?? 0) + ($stats['missed'] ?? 0);
          $takenToday  = (int)($stats['taken'] ?? 0);
          $missedToday = (int)($stats['missed'] ?? 0);
          $nextAppt    = !empty($upcoming_appointments) ? $upcoming_appointments[0] : null;
          $lowStock    = $low_stock ?? [];
          $logMap      = [];
          foreach ($today_logs as $l) { $logMap[$l['medicine_id']] = $l; }
        ?>

        <!-- Greeting Banner — amber/bee gradient with manager-style stats -->
        <div class="e-greeting" style="margin-bottom:20px;display:flex;align-items:center;gap:20px;padding:24px 28px;flex-wrap:wrap;">
          <!-- Left: greeting + name -->
          <div style="flex:1;min-width:0;position:relative;z-index:1;">
            <div class="e-greeting-hello" id="greetingText">Good morning,</div>
            <div class="e-greeting-name"><?= $elderName ?> <svg class="icon icon-lg"><use href="#icon-flower"/></svg></div>
          </div>
          <!-- Right: Stats row — same as manager banner -->
          <div style="display:flex;align-items:center;gap:1px;flex-shrink:0;position:relative;z-index:1;background:rgba(255,255,255,0.12);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-xl);overflow:hidden;">
            <div style="padding:12px 18px;text-align:center;min-width:80px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= $takenToday ?> <span style="font-size:0.85rem;font-weight:700;color:rgba(255,255,255,0.65);">/ <?= $totalToday ?></span></div>
              <div style="font-size:0.58rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:4px;text-transform:uppercase;letter-spacing:0.5px;">Taken Today</div>
            </div>
            <div style="width:1px;height:36px;background:rgba(255,255,255,0.2);flex-shrink:0;"></div>
            <div style="padding:12px 18px;text-align:center;min-width:72px;">
              <div style="font-size:1.4rem;font-weight:900;color:<?= $missedToday > 0 ? 'rgba(255,180,180,1)' : '#fff' ?>;line-height:1;"><?= $missedToday ?></div>
              <div style="font-size:0.58rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:4px;text-transform:uppercase;letter-spacing:0.5px;">Missed Today</div>
            </div>
            <div style="width:1px;height:36px;background:rgba(255,255,255,0.2);flex-shrink:0;"></div>
            <div style="padding:12px 18px;text-align:center;min-width:72px;">
              <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;"><?= $adherence ?? 0 ?>%</div>
              <div style="font-size:0.58rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:4px;text-transform:uppercase;letter-spacing:0.5px;">Doses On Time</div>
            </div>
          </div>
        </div>

        <!-- 2-column layout: Today's Medicines | Next Appointment + SOS -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">

          <!-- LEFT: Today's Medicines with tap-to-take -->
          <div class="card">
            <div class="card-header">
              <span class="card-header-title">Today's Medicines</span>
              <span class="badge badge-brand"><?= date('M j') ?></span>
            </div>
            <?php if (empty($medicines)): ?>
            <div style="padding:24px 20px;text-align:center;">
              <svg class="icon icon-xl" style="color:var(--muted-2);margin-bottom:8px;"><use href="#icon-pill"/></svg>
              <div class="small text-muted">No medicines scheduled today.</div>
            </div>
            <?php else: ?>
            <div style="padding:0 20px 8px;">
              <!-- Progress bar -->
              <div style="margin:12px 0 14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                  <span class="tiny fw-700" style="color:var(--muted);">Progress</span>
                  <span class="tiny fw-800" style="color:var(--bee-d);"><?= $totalToday > 0 ? round(($takenToday/$totalToday)*100) : 0 ?>%</span>
                </div>
                <div style="height:8px;background:var(--canvas-2);border-radius:var(--r-pill);overflow:hidden;">
                  <div style="height:100%;background:var(--bee);border-radius:var(--r-pill);width:<?= $totalToday > 0 ? round(($takenToday/$totalToday)*100) : 0 ?>%;transition:width 0.6s ease;"></div>
                </div>
              </div>
              <!-- Medicine rows -->
              <?php foreach ($medicines as $m):
                $mId    = $m['mdn_id'] ?? $m['id'] ?? 0;
                $msId   = $m['ms_id'] ?? 0;
                $mName  = $m['mdn_Name'] ?? $m['name'] ?? '';
                $mDose  = $m['mdn_Dosage'] ?? $m['dosage'] ?? '';
                $mTime  = $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '';
                $mPhoto = $m['mdn_PhotoURL'] ?? $m['photo_url'] ?? '';
                $log    = $logMap[$mId] ?? null;
                $st     = $log ? ($log['dl_Status'] ?? $log['status'] ?? 'pending') : 'pending';
                $isDue  = false;
                if ($st === 'pending' && !empty($mTime) && strlen($mTime) >= 5) {
                    $schedMinutes = (int)substr($mTime, 0, 2) * 60 + (int)substr($mTime, 3, 2);
                    $nowMinutes   = (int)date('H') * 60 + (int)date('i');
                    $isDue = ($nowMinutes >= $schedMinutes - 15 && $nowMinutes <= $schedMinutes + 60);
                }
                $dotColor = $st === 'taken' ? 'var(--bee)' : ($st === 'missed' ? 'var(--red)' : ($isDue ? 'var(--amber)' : 'var(--muted-2)'));
                $rowOpacity = $st === 'missed' ? '0.55' : '1';
              ?>
              <div class="log-row" style="opacity:<?= $rowOpacity ?>;<?= ($st !== 'taken') ? 'cursor:pointer;' : '' ?>"
                   <?php if ($st !== 'taken'): ?>onclick="confirmTake(<?= $msId ?>, <?= $log ? ($log['id'] ?? 0) : 0 ?>, '<?= htmlspecialchars($mName) ?>')"<?php endif; ?>>
                <?php if (!empty($mPhoto)): ?>
                  <img src="<?= htmlspecialchars($mPhoto) ?>" style="width:32px;height:32px;border-radius:8px;object-fit:cover;border:1.5px solid var(--rule);flex-shrink:0;">
                <?php else: ?>
                  <div style="width:32px;height:32px;border-radius:8px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--bee-d);"><use href="#icon-pill"/></svg></div>
                <?php endif; ?>
                <div style="flex:1;min-width:0;">
                  <div class="small fw-700" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($mName) ?> <span class="tiny text-muted"><?= htmlspecialchars($mDose) ?></span></div>
                  <div class="tiny text-muted"><?= !empty($mTime) ? date('g:i A', strtotime($mTime)) : '—' ?></div>
                </div>
                <?php if ($st === 'taken'): ?>
                  <span class="badge" style="background:var(--bee-ll);color:var(--bee-d);font-size:0.6rem;flex-shrink:0;">Taken</span>
                <?php elseif ($st === 'missed'): ?>
                  <span class="badge badge-red" style="font-size:0.6rem;flex-shrink:0;">Missed</span>
                <?php elseif ($isDue): ?>
                  <span class="badge" style="background:var(--amber-l);color:var(--amber);font-size:0.6rem;flex-shrink:0;">Due Now</span>
                <?php else: ?>
                  <span class="badge badge-neutral" style="font-size:0.6rem;flex-shrink:0;">Pending</span>
                <?php endif; ?>
              </div>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>

          <!-- RIGHT: Next Appointment + Emergency SOS -->
          <div style="display:flex;flex-direction:column;gap:20px;">

            <!-- Next Appointment -->
            <div class="card">
              <div class="card-header">
                <span class="card-header-title">Next Appointment</span>
                <a href="index.php?page=elder&tab=appointments" class="btn btn-ghost btn-sm">View all</a>
              </div>
              <div style="padding:12px 20px 16px;">
                <?php if (!$nextAppt): ?>
                <div style="padding:16px 0;text-align:center;">
                  <svg class="icon icon-lg" style="color:var(--muted-2);margin-bottom:6px;"><use href="#icon-stethoscope"/></svg>
                  <div class="small text-muted">No upcoming appointments.</div>
                </div>
                <?php else:
                  $apptDt  = strtotime($nextAppt['apm_DateTime']);
                  $aptDiff = (int)(($apptDt - strtotime('today')) / 86400);
                  if (date('Y-m-d', $apptDt) === date('Y-m-d'))                                        { $urgColor = 'var(--red)';   $urgLabel = 'Today'; }
                  elseif (date('Y-m-d', $apptDt) === date('Y-m-d', strtotime('tomorrow')))             { $urgColor = 'var(--amber)'; $urgLabel = 'Tomorrow'; }
                  elseif ($aptDiff <= 7)                                                               { $urgColor = 'var(--bee-d)'; $urgLabel = "In {$aptDiff} days"; }
                  else                                                                                 { $urgColor = 'var(--muted)'; $urgLabel = date('M j', $apptDt); }
                ?>
                <div style="display:flex;gap:14px;align-items:center;">
                  <div style="background:var(--canvas-2);border:2px solid var(--rule);border-radius:12px;padding:8px 12px;text-align:center;min-width:54px;flex-shrink:0;">
                    <div style="font-size:0.65rem;font-weight:800;text-transform:uppercase;color:var(--muted);letter-spacing:0.5px;"><?= date('M', $apptDt) ?></div>
                    <div style="font-size:1.5rem;font-weight:900;color:var(--ink);line-height:1.1;font-family:'DM Mono',monospace;"><?= date('d', $apptDt) ?></div>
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

            <!-- Low Stock -->
            <div class="card">
              <div class="card-header">
                <span class="card-header-title">Low Stock</span>
              </div>
              <div style="padding:0 20px 8px;">
                <?php if (empty($lowStock)): ?>
                <div style="padding:16px 0;text-align:center;">
                  <svg class="icon icon-lg" style="color:var(--bee);margin-bottom:6px;"><use href="#icon-check-circle"/></svg>
                  <div class="small text-muted">All medicines are well stocked.</div>
                </div>
                <?php else: foreach ($lowStock as $med):
                  $medPhoto = $med['mdn_PhotoURL'] ?? $med['photo_url'] ?? '';
                  $medStock = (int)($med['mdn_StockCount'] ?? $med['stock'] ?? 0);
                  $stockColor = $medStock <= 5 ? 'var(--red)' : 'var(--amber)';
                  $stockBg    = $medStock <= 5 ? 'var(--red-l)' : 'var(--amber-l)';
                ?>
                <div style="display:flex;align-items:center;gap:12px;padding:10px 0;border-bottom:1.5px solid var(--rule);">
                  <?php if (!empty($medPhoto)): ?>
                  <img src="<?= htmlspecialchars($medPhoto) ?>" style="width:34px;height:34px;border-radius:8px;object-fit:cover;border:1.5px solid var(--rule);flex-shrink:0;">
                  <?php else: ?>
                  <div style="width:34px;height:34px;border-radius:8px;background:var(--amber-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--amber);"><use href="#icon-pill"/></svg></div>
                  <?php endif; ?>
                  <div style="flex:1;min-width:0;">
                    <div class="small fw-700" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($med['mdn_Name'] ?? $med['name'] ?? '—') ?></div>
                    <div class="tiny text-muted"><?= htmlspecialchars($med['mdn_Dosage'] ?? $med['dosage'] ?? '') ?></div>
                  </div>
                  <span class="badge" style="background:<?= $stockBg ?>;color:<?= $stockColor ?>;font-size:0.65rem;flex-shrink:0;"><?= $medStock ?> left</span>
                </div>
                <?php endforeach; endif; ?>
              </div>
            </div>

          </div><!-- end right column -->
        </div><!-- end 2-col grid -->

        <!-- Emergency SOS — full-width banner, single instance -->
        <div style="margin-top:40px;display:flex;align-items:center;gap:12px;margin-bottom:12px;">
          <div style="flex:1;height:2px;background:linear-gradient(90deg,var(--red-l),transparent);border-radius:2px;"></div>
          <span style="font-size:0.72rem;font-weight:800;color:var(--red);text-transform:uppercase;letter-spacing:1px;white-space:nowrap;display:flex;align-items:center;gap:5px;">
            <svg class="icon icon-sm" style="color:var(--red);width:13px;height:13px;"><use href="#icon-alert-triangle"/></svg>
            Emergency
          </span>
          <div style="flex:1;height:2px;background:linear-gradient(90deg,transparent,var(--red-l));border-radius:2px;"></div>
        </div>
        <form method="POST" action="index.php?page=elder&action=sos" id="sosForm">
          <input type="hidden" name="lat" id="sosLat">
          <input type="hidden" name="lon" id="sosLon">
          <button type="button" onclick="openSosModal()"
            style="width:100%;background:linear-gradient(135deg,var(--red) 0%,#b91c1c 100%);border:none;border-radius:var(--r-xl);padding:22px 28px;display:flex;align-items:center;gap:20px;box-shadow:0 8px 28px rgba(239,68,68,0.3);cursor:pointer;position:relative;overflow:hidden;transition:box-shadow 0.2s,transform 0.15s;text-align:left;"
            onmouseenter="this.style.boxShadow='0 12px 36px rgba(239,68,68,0.45)';this.style.transform='translateY(-2px)'"
            onmouseleave="this.style.boxShadow='0 8px 28px rgba(239,68,68,0.3)';this.style.transform='translateY(0)'">
            <!-- Pulsing icon -->
            <div style="flex-shrink:0;width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.5);display:flex;align-items:center;justify-content:center;animation:sosBtnPulse 1.8s ease-in-out infinite;">
              <svg class="icon" style="color:#fff;width:28px;height:28px;"><use href="#icon-alert-triangle"/></svg>
            </div>
            <!-- Text -->
            <div style="flex:1;min-width:0;position:relative;z-index:1;">
              <div style="font-size:1.15rem;font-weight:900;color:#fff;margin-bottom:3px;letter-spacing:-0.2px;">Emergency SOS</div>
              <div style="font-size:0.8rem;color:rgba(255,255,255,0.75);font-weight:600;">Tap to alert all family members + capture GPS location</div>
            </div>
            <!-- Arrow -->
            <div style="flex-shrink:0;position:relative;z-index:1;">
              <svg class="icon" style="color:rgba(255,255,255,0.7);width:24px;height:24px;"><use href="#icon-chevron-right"/></svg>
            </div>
            <!-- Decorative circle -->
            <div style="position:absolute;right:-30px;top:-30px;width:140px;height:140px;border-radius:50%;background:rgba(255,255,255,0.06);pointer-events:none;"></div>
          </button>
        </form>

        <style>
        @keyframes sosBtnPulse {
          0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
          50%       { box-shadow: 0 0 0 8px rgba(255,255,255,0); }
        }
        </style>

      </div>
    </div>
  </div>
</div>

<!-- Medicine Alarm Modal -->
<div id="medAlarmModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:var(--r-xl);padding:0;max-width:440px;width:94%;box-shadow:0 24px 80px rgba(245,158,11,0.3);overflow:hidden;animation:slideUpFade 0.2s ease;border:2px solid var(--bee-l);">
    <!-- Header -->
    <div style="background:linear-gradient(135deg,var(--bee) 0%,var(--bee-d) 100%);padding:24px 28px;text-align:center;">
      <div style="font-size:0.75rem;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,0.7);margin-bottom:5px;">Medicine Reminder</div>
      <div style="font-size:1.5rem;font-weight:900;color:#fff;letter-spacing:-0.3px;">Time to take your medicine</div>
    </div>
    <!-- Body -->
    <div style="padding:28px;">
      <!-- Medicine photo + info -->
      <div style="display:flex;align-items:center;gap:18px;margin-bottom:24px;">
        <div id="medAlarmPhotoWrap" style="flex-shrink:0;">
          <img id="medAlarmPhoto" src="" style="display:none;width:80px;height:80px;border-radius:16px;object-fit:cover;border:2.5px solid var(--bee-l);">
          <div id="medAlarmPhotoPlaceholder" style="width:80px;height:80px;border-radius:16px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;border:2.5px solid var(--bee-l);">
            <svg class="icon" style="width:36px;height:36px;color:var(--bee-d);"><use href="#icon-pill"/></svg>
          </div>
        </div>
        <div style="flex:1;min-width:0;">
          <div id="medAlarmName" style="font-size:1.25rem;font-weight:900;color:var(--ink);margin-bottom:4px;"></div>
          <div id="medAlarmDosage" style="font-size:0.9rem;color:var(--muted);font-weight:600;"></div>
          <div id="medAlarmTime" style="font-size:0.8rem;color:var(--muted-2);font-weight:600;margin-top:5px;display:flex;align-items:center;gap:5px;"><svg class="icon icon-sm" style="width:13px;height:13px;"><use href="#icon-clock"/></svg><span id="medAlarmTimeText"></span></div>
        </div>
      </div>
      <!-- Actions -->
      <div style="display:flex;gap:12px;margin-bottom:12px;">
        <button onclick="snoozeMedAlarm()" style="flex:1;padding:15px;border-radius:var(--r-md);border:1.5px solid var(--rule);background:var(--surface);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--muted);cursor:pointer;transition:background 0.15s;" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background='var(--surface)'">Snooze</button>
        <button onclick="takeMedAlarm()" style="flex:2;padding:15px;border-radius:var(--r-md);border:none;background:var(--bee);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:800;color:#fff;cursor:pointer;box-shadow:0 4px 16px rgba(212,160,23,0.35);transition:transform 0.1s;" onmousedown="this.style.transform='scale(0.97)'" onmouseup="this.style.transform='scale(1)'">Take Now</button>
      </div>
      <button onclick="promptMissDose()" style="width:100%;padding:13px;border-radius:var(--r-md);border:none;background:var(--red-l);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.88rem;font-weight:700;color:var(--red);cursor:pointer;">I can't take it right now</button>
    </div>
    <!-- Footer countdown -->
    <div style="padding:12px 28px;background:var(--canvas-2);border-top:1px solid var(--rule);text-align:center;">
      <span style="font-size:0.75rem;color:var(--muted-2);font-weight:600;">Auto-snooze in <span id="medAlarmCountdown" style="font-weight:800;color:var(--muted);">6:00</span></span>
    </div>
  </div>
</div>

<!-- Skip Reason Modal -->
<div id="missReasonModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:var(--r-xl);max-width:400px;width:92%;box-shadow:0 24px 80px rgba(0,0,0,0.3);overflow:hidden;animation:slideUpFade 0.2s ease;">
    <!-- Header -->
    <div style="background:var(--red-l);padding:20px 24px;border-bottom:1px solid rgba(239,68,68,0.15);">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:40px;height:40px;border-radius:12px;background:rgba(239,68,68,0.12);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--red);"><use href="#icon-alert-triangle"/></svg></div>
        <div>
          <div style="font-size:1rem;font-weight:800;color:var(--ink);">Skipping Medicine</div>
          <div style="font-size:0.78rem;color:var(--muted);font-weight:600;">Let your family know why</div>
        </div>
      </div>
    </div>
    <!-- Body -->
    <div style="padding:24px;">
      <label style="font-size:0.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:8px;display:block;">Reason</label>
      <select id="missReasonInput" style="width:100%;padding:12px 14px;border-radius:var(--r-md);border:1.5px solid var(--rule-2);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.9rem;color:var(--ink);margin-bottom:20px;outline:none;cursor:pointer;">
        <option value="I ran out of medicine">I ran out of medicine</option>
        <option value="It makes me feel sick">It makes me feel sick</option>
        <option value="I already took it earlier">I already took it earlier</option>
        <option value="I'm away from home">I'm away from home</option>
        <option value="Other">Other</option>
      </select>
      <div style="display:flex;gap:10px;">
        <button onclick="cancelMissPrompt()" style="flex:1;padding:13px;border-radius:var(--r-md);border:1.5px solid var(--rule);background:var(--surface);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.88rem;font-weight:700;color:var(--muted);cursor:pointer;">Back</button>
        <button onclick="submitMissDose()" style="flex:2;padding:13px;border-radius:var(--r-md);border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.88rem;font-weight:800;color:#fff;cursor:pointer;">Skip Medicine</button>
      </div>
    </div>
  </div>
</div>

<!-- Affirmation Modal -->
<div id="affirmationModal" style="display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.6);backdrop-filter:blur(10px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:28px;padding:40px 28px;max-width:360px;width:92%;box-shadow:0 24px 80px rgba(245,158,11,0.35);text-align:center;animation:slideUpFade 0.3s ease;border:3px solid var(--bee);">
    <div style="margin-bottom:12px;display:flex;justify-content:center;">
      <svg class="icon icon-xl" style="color:var(--brand);animation:floatBobSlow 1.5s ease-in-out infinite alternate;width:56px;height:56px;"><use href="#icon-flower"/></svg>
    </div>
    <div style="font-family:'Nunito',sans-serif;font-size:1.35rem;font-weight:900;color:var(--brand);margin-bottom:6px;display:flex;align-items:center;gap:6px;justify-content:center;">
      <svg class="icon" style="color:var(--brand);"><use href="#icon-mail"/></svg> A message for you!
    </div>
    <div id="affirmationBody" style="font-size:1.05rem;font-weight:700;color:var(--ink);margin:16px 0;line-height:1.6;font-style:italic;"></div>
    <div id="affirmationSender" style="font-size:0.85rem;font-weight:700;color:var(--brand);margin-bottom:24px;"></div>
    <button onclick="document.getElementById('affirmationModal').style.display='none'" style="width:100%;padding:14px;border-radius:14px;border:none;background:var(--brand);font-family:'Plus Jakarta Sans',sans-serif;font-size:1rem;font-weight:800;color:#fff;cursor:pointer;">Thank you!</button>
  </div>
</div>

<!-- SOS Countdown Modal (10 sec before alarm) -->
<div id="sosCountdownModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:var(--r-xl);max-width:380px;width:92%;box-shadow:0 24px 80px rgba(239,68,68,0.2);overflow:hidden;animation:slideUpFade 0.2s ease;text-align:center;">
    <div style="background:linear-gradient(135deg,#EF4444 0%,#B91C1C 100%);padding:28px;position:relative;overflow:hidden;">
      <div style="position:absolute;right:-20px;top:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>
      <div style="font-size:0.75rem;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,0.7);margin-bottom:8px;">Emergency SOS</div>
      <div style="font-size:3rem;font-weight:900;color:#fff;line-height:1;" id="sosCountdownNum">10</div>
      <div style="font-size:0.82rem;color:rgba(255,255,255,0.7);font-weight:600;margin-top:8px;">Sending alert in...</div>
    </div>
    <div style="padding:24px;">
      <div style="font-size:0.85rem;color:var(--muted);font-weight:600;margin-bottom:18px;">Tap cancel if this was accidental</div>
      <button onclick="cancelSosCountdown()" style="width:100%;padding:15px;border-radius:var(--r-md);border:1.5px solid var(--rule);background:var(--surface);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:800;color:var(--ink);cursor:pointer;">Cancel</button>
    </div>
  </div>
</div>

<!-- Emergency SOS Modal -->
<div id="sosModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:var(--r-xl);max-width:440px;width:94%;box-shadow:0 24px 80px rgba(239,68,68,0.3);overflow:hidden;animation:slideUpFade 0.2s ease;border:2px solid rgba(239,68,68,0.3);">
    <!-- Header -->
    <div style="background:linear-gradient(135deg,#EF4444 0%,#B91C1C 100%);padding:24px 28px;text-align:center;position:relative;overflow:hidden;">
      <div style="position:absolute;right:-20px;top:-20px;width:100px;height:100px;border-radius:50%;background:rgba(255,255,255,0.06);"></div>
      <div style="width:56px;height:56px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.4);display:flex;align-items:center;justify-content:center;margin:0 auto 12px;animation:sosPulse 1s ease-in-out infinite;">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
      </div>
      <div style="font-size:1.4rem;font-weight:900;color:#fff;letter-spacing:-0.3px;">Emergency SOS Active</div>
      <div style="font-size:0.78rem;color:rgba(255,255,255,0.7);font-weight:600;margin-top:4px;">Alarm sounding — family is being alerted</div>
    </div>
    <!-- Body -->
    <div style="padding:24px 28px;">
      <!-- Location status -->
      <div style="background:var(--canvas-2);border:1.5px solid var(--rule);border-radius:var(--r-md);padding:14px 16px;margin-bottom:12px;">
        <div id="sosLocationStatus" style="font-size:0.82rem;color:var(--muted);font-weight:600;display:flex;align-items:center;gap:6px;"><svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> Getting your location...</div>
        <div id="sosLocationDisplay" style="font-size:0.82rem;color:var(--green);font-weight:700;font-family:'DM Mono',monospace;margin-top:4px;min-height:16px;"></div>
      </div>
      <!-- Map -->
      <div id="sosElderMapWrap" style="display:none;width:100%;height:180px;border-radius:var(--r-md);overflow:hidden;border:1.5px solid var(--rule);margin-bottom:16px;">
        <div id="sosElderMap" style="width:100%;height:100%;"></div>
      </div>
      <!-- Stop button -->
      <button onclick="cancelSos()" style="width:100%;padding:15px;border-radius:var(--r-md);border:1.5px solid var(--rule);background:var(--surface);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.95rem;font-weight:700;color:var(--muted);cursor:pointer;transition:background 0.15s;" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background='var(--surface)'">Stop Alarm</button>
    </div>
  </div>
</div>

<style>
@keyframes sosPulse { from { box-shadow: 0 0 0 0 rgba(255,255,255,0.5); } to { box-shadow: 0 0 0 14px rgba(255,255,255,0); } }
@keyframes medPulse { from { box-shadow: 0 0 0 0 rgba(245,158,11,0.7); } to { box-shadow: 0 0 0 20px rgba(245,158,11,0); } }
</style>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
(function() {
  function updateGreeting() {
    const h = new Date().getHours();
    let greeting;
    if (h >= 5 && h < 12) greeting = 'Good morning';
    else if (h >= 12 && h < 17) greeting = 'Good afternoon';
    else if (h >= 17 && h < 21) greeting = 'Good evening';
    else greeting = 'Good night';
    const el = document.getElementById('greetingText');
    if (el) el.textContent = greeting + ',';
  }
  updateGreeting();
  setInterval(updateGreeting, 60000);
})();

let sosAudio = null;
var sosCountdownTimer = null;
function sendSosAlert(lat, lon) {
  document.getElementById('sosLat').value = lat ?? '';
  document.getElementById('sosLon').value = lon ?? '';
  const form = document.getElementById('sosForm');
  const data = new FormData(form);
  data.append('ajax', '1');
  fetch(form.action, { method: 'POST', body: data })
    .then(res => res.json())
    .then(() => { if (typeof showToast === 'function') showToast('error', 'Emergency SOS sent! Family alerted!'); })
    .catch(() => {});
}

// Step 1: Show countdown
window.openSosModal = function() {
  var countdownModal = document.getElementById('sosCountdownModal');
  if (!countdownModal) return;
  countdownModal.style.display = 'flex';
  var seconds = 10;
  var numEl = document.getElementById('sosCountdownNum');
  if (numEl) numEl.textContent = seconds;
  if (navigator.vibrate) navigator.vibrate([100]);
  sosCountdownTimer = setInterval(function() {
    seconds--;
    if (numEl) numEl.textContent = seconds;
    if (navigator.vibrate) navigator.vibrate([50]);
    if (seconds <= 0) {
      clearInterval(sosCountdownTimer); sosCountdownTimer = null;
      countdownModal.style.display = 'none';
      triggerSosAlarm();
    }
  }, 1000);
};

window.cancelSosCountdown = function() {
  if (sosCountdownTimer) { clearInterval(sosCountdownTimer); sosCountdownTimer = null; }
  document.getElementById('sosCountdownModal').style.display = 'none';
  if (navigator.vibrate) navigator.vibrate(0);
  if (typeof showToast === 'function') showToast('info', 'SOS cancelled.');
};

// Step 2: Actually trigger the alarm
function triggerSosAlarm() {
  const sosModal = document.getElementById('sosModal');
  if (!sosModal) return;
  sosModal.style.display = 'flex';
  const locStat    = document.getElementById('sosLocationStatus');
  const locDisplay = document.getElementById('sosLocationDisplay');
  if (locStat)    locStat.innerHTML = '<svg class="icon icon-sm"><use href="#icon-map-pin"/></svg> Getting your location...';
  if (locDisplay) locDisplay.textContent = '';
  if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; }
  var sosSoundKey = localStorage.getItem('warmbee_sos_sound') || 'sos_sos';
  sosAudio = new Audio('assets/sounds/' + sosSoundKey + '.wav');
  sosAudio.loop = true; sosAudio.volume = 0.8;
  sosAudio.play().catch(() => {});
  if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500, 200, 500]);

  // Check if location sharing is pre-enabled (from profile page toggle)
  const locEnabled = localStorage.getItem('wb_loc_enabled') === '1';
  const storedLat  = localStorage.getItem('wb_loc_lat');
  const storedLon  = localStorage.getItem('wb_loc_lon');

  if (locEnabled && storedLat && storedLon) {
    // Use pre-stored location immediately
    if (locStat)    locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--green)"><use href="#icon-check-circle"/></svg> Location captured — family notified!';
    if (locDisplay) locDisplay.textContent = storedLat + ', ' + storedLon;
    sendSosAlert(storedLat, storedLon);
    showElderSosMap(parseFloat(storedLat), parseFloat(storedLon));
    return;
  }

  // No pre-stored location — send SOS immediately without coords, then try to update with location
  // Step 1: Send alert right away so family is notified instantly
  sendSosAlert(null, null);
  if (locStat) locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg> Alert sent! Trying to get location...';

  // Step 2: Try to get location and update the SOS record if successful
  if (!navigator.geolocation) {
    if (locStat) locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg> GPS not supported on this device.';
    if (locDisplay) locDisplay.textContent = 'Enable location sharing in Profile for better accuracy';
    return;
  }

  navigator.geolocation.getCurrentPosition(
    function(pos) {
      const lat = pos.coords.latitude.toFixed(6);
      const lon = pos.coords.longitude.toFixed(6);
      if (locStat)    locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--green)"><use href="#icon-check-circle"/></svg> Location captured — updating family!';
      if (locDisplay) locDisplay.textContent = lat + ', ' + lon;
      showElderSosMap(parseFloat(lat), parseFloat(lon));
      // Update the SOS record with the now-available location
      sendSosAlert(lat, lon);
    },
    function() {
      if (locStat)    locStat.innerHTML = '<svg class="icon icon-sm" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg> Location unavailable. Enable location sharing in Profile.';
      if (locDisplay) locDisplay.textContent = 'Go to Profile → Enable Location for GPS tracking';
    },
    { timeout: 8000, enableHighAccuracy: true, maximumAge: 0 }
  );
};
window.cancelSos = function() {
  const sosModal = document.getElementById('sosModal');
  if (sosModal) sosModal.style.display = 'none';
  try { if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; sosAudio = null; } } catch (e) {}
  if (navigator.vibrate) navigator.vibrate(0);
  fetch('index.php?page=elder&action=cancel_sos', { method: 'POST' }).catch(() => {});
  // Clean up map
  if (window._elderSosMap) { window._elderSosMap.remove(); window._elderSosMap = null; }
  document.getElementById('sosElderMapWrap').style.display = 'none';
};

// Show elder's location on a mini map
var _leafletLoaded = false;
function showElderSosMap(lat, lon) {
  var wrap = document.getElementById('sosElderMapWrap');
  if (!wrap) return;
  wrap.style.display = 'block';
  function initMap() {
    if (window._elderSosMap) { window._elderSosMap.remove(); window._elderSosMap = null; }
    var map = L.map('sosElderMap', { zoomControl: false, attributionControl: false }).setView([lat, lon], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    var icon = L.divIcon({
      html: '<div style="width:32px;height:32px;border-radius:50%;background:#EF4444;border:3px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(239,68,68,0.5);"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/></svg></div>',
      className: '', iconSize: [32, 32], iconAnchor: [16, 16]
    });
    L.marker([lat, lon], { icon: icon }).addTo(map);
    window._elderSosMap = map;
  }
  if (window.L) { initMap(); return; }
  if (_leafletLoaded) { setTimeout(initMap, 500); return; }
  _leafletLoaded = true;
  var link = document.createElement('link'); link.rel = 'stylesheet'; link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css'; document.head.appendChild(link);
  var script = document.createElement('script'); script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js'; script.onload = initMap; document.head.appendChild(script);
}

const medSchedule = [
<?php
foreach ($medicines as $m) {
    $msId2     = $m['ms_id'] ?? 0;
    $mId2      = $m['mdn_id'] ?? $m['id'] ?? 0;
    $mName2    = $m['mdn_Name'] ?? $m['name'] ?? '';
    $mDose2    = $m['mdn_Dosage'] ?? $m['dosage'] ?? '';
    $mPhoto2   = $m['mdn_PhotoURL'] ?? $m['photo_url'] ?? '';
    $mTime2    = $m['ms_ScheduledTime'] ?? $m['scheduled_time'] ?? '';
    $log2      = $logMap[$mId2] ?? null;
    $logStatus = $log2 ? ($log2['dl_Status'] ?? $log2['status'] ?? 'pending') : 'pending';
    $logId     = $log2 ? ($log2['dl_id'] ?? $log2['id'] ?? 0) : 0;
    $snoozeUntil = $log2['dl_SnoozeUntil'] ?? $log2['snooze_until'] ?? '';
    if ($mTime2) {
        echo "{id:{$msId2},msId:{$msId2},logId:{$logId},status:'{$logStatus}',snoozeUntil:'{$snoozeUntil}',name:'".addslashes($mName2)."',dosage:'".addslashes($mDose2)."',photo:'".addslashes($mPhoto2)."',time:'{$mTime2}'},\n";
    }
}
?>
];

let medAlarmAudio = null, currentMedAlarmLogId = null, currentMedAlarmMsId = null;
const _storedAlarms = sessionStorage.getItem('triggeredAlarms');
let triggeredAlarms = new Set(_storedAlarms ? JSON.parse(_storedAlarms) : []);
function _saveTriggeredAlarms() { sessionStorage.setItem('triggeredAlarms', JSON.stringify([...triggeredAlarms])); }

function checkMedAlarms() {
  const now = new Date(), nowMinutes = now.getHours() * 60 + now.getMinutes();
  medSchedule.forEach(med => {
    if (med.status === 'taken' || med.status === 'missed') return;
    if (triggeredAlarms.has(med.id)) return;
    let shouldTrigger = false;
    if (med.status === 'snoozed' && med.snoozeUntil) {
      if (now >= new Date(med.snoozeUntil)) shouldTrigger = true;
    } else if (med.status === 'pending' && med.time) {
      const parts = med.time.split(':');
      if (parts.length >= 2) {
        const schedMinutes = parseInt(parts[0], 10) * 60 + parseInt(parts[1], 10);
        const diff = nowMinutes - schedMinutes;
        if (diff >= 0 && diff <= 30) shouldTrigger = true;
      }
    }
    if (shouldTrigger) triggerMedAlarm(med);
  });
}

function triggerMedAlarm(med) {
  triggeredAlarms.add(med.id); _saveTriggeredAlarms();
  currentMedAlarmLogId = med.logId; currentMedAlarmMsId = med.msId;
  const modal = document.getElementById('medAlarmModal');
  const nameEl = document.getElementById('medAlarmName');
  const dosageEl = document.getElementById('medAlarmDosage');
  const timeTextEl = document.getElementById('medAlarmTimeText');
  const photoEl = document.getElementById('medAlarmPhoto');
  const photoPlaceholder = document.getElementById('medAlarmPhotoPlaceholder');
  if (nameEl) nameEl.textContent = med.name || 'Medicine';
  if (dosageEl) dosageEl.textContent = med.dosage || '';
  if (timeTextEl && med.time) {
    var t = med.time.split(':'); var h = parseInt(t[0]); var ampm = h >= 12 ? 'PM' : 'AM';
    timeTextEl.textContent = ((h%12)||12) + ':' + t[1] + ' ' + ampm;
  }
  if (med.photo && photoEl) {
    photoEl.src = med.photo;
    photoEl.style.display = 'block';
    if (photoPlaceholder) photoPlaceholder.style.display = 'none';
  } else {
    if (photoEl) photoEl.style.display = 'none';
    if (photoPlaceholder) photoPlaceholder.style.display = 'flex';
  }
  if (modal) modal.style.display = 'flex';
  if (medAlarmAudio) { medAlarmAudio.pause(); medAlarmAudio.currentTime = 0; }
  var medSoundKey = localStorage.getItem('warmbee_med_sound') || 'medicine_warm_chime';
  medAlarmAudio = new Audio('assets/sounds/' + medSoundKey + '.wav');
  medAlarmAudio.volume = 0.7; medAlarmAudio.loop = true;
  medAlarmAudio.play().catch(() => {});
  if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500]);
  startAutoSnooze();
}

// Auto-snooze after 6 minutes
var autoSnoozeTimer = null, autoSnoozeCountdown = null;
function startAutoSnooze() {
  clearAutoSnooze();
  var seconds = 360; // 6 minutes
  var countdownEl = document.getElementById('medAlarmCountdown');
  autoSnoozeCountdown = setInterval(function() {
    seconds--;
    if (countdownEl) {
      var m = Math.floor(seconds / 60), s = seconds % 60;
      countdownEl.textContent = m + ':' + (s < 10 ? '0' : '') + s;
    }
    if (seconds <= 0) { clearAutoSnooze(); snoozeMedAlarm(); }
  }, 1000);
}
function clearAutoSnooze() {
  if (autoSnoozeCountdown) { clearInterval(autoSnoozeCountdown); autoSnoozeCountdown = null; }
  var countdownEl = document.getElementById('medAlarmCountdown');
  if (countdownEl) countdownEl.textContent = '6:00';
}
function stopMedAudio() {
  try { if (medAlarmAudio) { medAlarmAudio.pause(); medAlarmAudio.currentTime = 0; medAlarmAudio = null; } } catch (e) {}
  clearAutoSnooze();
  if (navigator.vibrate) navigator.vibrate(0);
}

window.confirmTake = function(msId, logId, name) {
  currentMedAlarmMsId = msId; currentMedAlarmLogId = logId;
  showConfirmModal('Take Medicine', 'Mark ' + (name || 'this medicine') + ' as taken?', function() {
    var formData = new FormData();
    formData.append('log_id', logId || 0);
    formData.append('ms_id', msId || 0);
    formData.append('ajax', '1');
    fetch('index.php?page=elder&action=take_dose', { method: 'POST', body: formData })
      .then(function(res) { return res.json(); })
      .then(function(data) {
        if (data.success) {
          medSchedule.forEach(function(med) { if (med.msId === msId) med.status = 'taken'; });
          triggeredAlarms.delete(msId); _saveTriggeredAlarms();
          if (typeof showToast === 'function') showToast('success', 'Medicine taken! Well done!');
          if (data.first_dose && data.affirmation) {
            var affModal = document.getElementById('affirmationModal');
            var bodyEl = document.getElementById('affirmationBody');
            var senderEl = document.getElementById('affirmationSender');
            if (bodyEl) bodyEl.textContent = '"' + data.affirmation.body + '"';
            if (senderEl) senderEl.textContent = '— ' + data.affirmation.sender;
            if (affModal) affModal.style.display = 'flex';
          } else { setTimeout(function() { window.location.reload(); }, 1500); }
        }
      }).catch(function() {});
  });
};
window.takeMedAlarm = function() {
  stopMedAudio();
  const modal = document.getElementById('medAlarmModal');
  if (modal) modal.style.display = 'none';
  const formData = new FormData();
  formData.append('log_id', currentMedAlarmLogId || 0);
  formData.append('ms_id', currentMedAlarmMsId || 0);
  formData.append('ajax', '1');
  fetch('index.php?page=elder&action=take_dose', { method: 'POST', body: formData })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        medSchedule.forEach(med => { if (med.msId === currentMedAlarmMsId) med.status = 'taken'; });
        triggeredAlarms.delete(currentMedAlarmMsId); _saveTriggeredAlarms();
        if (typeof showToast === 'function') showToast('success', 'Medicine taken! Well done!');
        if (data.first_dose && data.affirmation) {
          const affModal = document.getElementById('affirmationModal');
          const bodyEl   = document.getElementById('affirmationBody');
          const senderEl = document.getElementById('affirmationSender');
          if (bodyEl)   bodyEl.textContent   = '"' + data.affirmation.body + '"';
          if (senderEl) senderEl.textContent = '— ' + data.affirmation.sender;
          if (affModal) affModal.style.display = 'flex';
          document.querySelector('#affirmationModal button').addEventListener('click', () => window.location.reload(), { once: true });
        } else { setTimeout(() => window.location.reload(), 1500); }
      }
    }).catch(() => { if (modal) modal.style.display = 'none'; });
};
window.snoozeMedAlarm = function() {
  stopMedAudio();
  const modal = document.getElementById('medAlarmModal');
  if (modal) modal.style.display = 'none';
  const formData = new FormData();
  formData.append('log_id', currentMedAlarmLogId || 0);
  formData.append('ms_id', currentMedAlarmMsId || 0);
  formData.append('ajax', '1');
  fetch('index.php?page=elder&action=snooze_dose', { method: 'POST', body: formData })
    .then(res => {
      if (res.ok) {
        medSchedule.forEach(med => { if (med.msId === currentMedAlarmMsId) { med.status = 'snoozed'; med.snoozeUntil = new Date(Date.now() + 5*60000).toISOString(); } });
        if (typeof showToast === 'function') showToast('info', 'Alarm snoozed for 5 minutes.');
        triggeredAlarms.delete(currentMedAlarmMsId); _saveTriggeredAlarms();
      }
    }).catch(() => {});
};
window.promptMissDose = function() {
  stopMedAudio();
  document.getElementById('medAlarmModal').style.display  = 'none';
  document.getElementById('missReasonModal').style.display = 'flex';
};
window.submitMissDose = function() {
  const missModal = document.getElementById('missReasonModal');
  const reason    = document.getElementById('missReasonInput')?.value || '';
  const formData  = new FormData();
  formData.append('log_id', currentMedAlarmLogId || 0);
  formData.append('ms_id',  currentMedAlarmMsId  || 0);
  formData.append('reason', reason);
  formData.append('ajax',   '1');
  fetch('index.php?page=elder&action=miss_dose', { method: 'POST', body: formData })
    .then(res => {
      if (res.ok) {
        medSchedule.forEach(med => { if (med.msId === currentMedAlarmMsId) med.status = 'missed'; });
        triggeredAlarms.add(currentMedAlarmMsId); _saveTriggeredAlarms();
        if (missModal) missModal.style.display = 'none';
        if (typeof showToast === 'function') showToast('error', 'Dose marked as missed.');
        setTimeout(() => window.location.reload(), 1500);
      }
    }).catch(() => { if (missModal) missModal.style.display = 'none'; });
};
window.cancelMissPrompt = function() {
  document.getElementById('missReasonModal').style.display = 'none';
  document.getElementById('medAlarmModal').style.display   = 'flex';
  if (medAlarmAudio) medAlarmAudio.play().catch(() => {});
};

try {
  if (medSchedule && medSchedule.length > 0) {
    checkMedAlarms();
    window._medAlarmInterval = setInterval(checkMedAlarms, 5000);
  }
} catch (e) {}

// Clear triggered alarms at midnight
(function() {
  const now = new Date();
  const msUntilMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 0, 5).getTime() - now.getTime();
  setTimeout(() => { sessionStorage.removeItem('triggeredAlarms'); triggeredAlarms.clear(); }, msUntilMidnight);
})();
</script>
</body></html>