<?php $pageTitle = 'Notifications'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'notifications'; ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">

        <div class="page-title-bar">
          <div class="h2">Notifications</div>
        </div>

        <?php
        // Build unified notification list
        $allNotifs = [];

        // SOS alerts
        foreach ($sos_alerts ?? [] as $s) {
            $allNotifs[] = [
                'type'      => 'sos',
                'timestamp' => $s['sos_TriggeredAt'] ?? date('Y-m-d H:i:s'),
                'title'     => 'Emergency Alert Sent',
                'body'      => 'Sent ' . date('M j', strtotime($s['sos_TriggeredAt'] ?? 'now')) . ' at ' . date('g:i A', strtotime($s['sos_TriggeredAt'] ?? 'now')),
                'is_read'   => 1,
                'id'        => 0,
                'link'      => null,
            ];
        }

        // Missed dose alerts
        foreach ($missed_alerts ?? [] as $m) {
            $allNotifs[] = [
                'type'      => 'missed',
                'timestamp' => $m['mds_AlertSentAt'] ?? date('Y-m-d H:i:s'),
                'title'     => 'Missed Dose — ' . htmlspecialchars($m['mdn_Name'] ?? 'Medicine'),
                'body'      => 'Scheduled ' . date('M j', strtotime($m['dl_ScheduledDate'] ?? 'now'))
                               . (isset($m['ms_ScheduledTime']) ? ' at ' . date('g:i A', strtotime($m['ms_ScheduledTime'])) : ''),
                'is_read'   => (int)($m['mds_Acknowledged'] ?? 0),
                'id'        => $m['mds_id'] ?? 0,
                'link'      => 'index.php?page=elder&tab=schedules',
            ];
        }

        // Family messages (last 24h, non-appointment)
        $now = time();
        foreach ($home_messages ?? [] as $msg) {
            if (!empty($msg['apm_id'])) continue;
            $createdAt = $msg['am_DateAdded'] ?? $msg['created_at'] ?? '';
            if (!empty($createdAt) && ($now - strtotime($createdAt)) > 86400) continue;
            $allNotifs[] = [
                'type'      => 'message',
                'timestamp' => $createdAt,
                'title'     => 'Message from ' . htmlspecialchars($msg['sender_name'] ?? 'Family'),
                'body'      => htmlspecialchars($msg['am_MessageContent'] ?? $msg['body'] ?? ''),
                'is_read'   => (int)($msg['am_IsRead'] ?? 0),
                'id'        => $msg['am_id'] ?? 0,
                'link'      => null,
            ];
        }

        // Low stock warnings
        foreach ($low_stock ?? [] as $m) {
            $medId = (int)($m['mdn_id'] ?? 0);
            $dismissed = !empty($_SESSION['dismissed_low_stock'][$medId]);
            $allNotifs[] = [
                'type'      => 'low_stock',
                'timestamp' => date('Y-m-d H:i:s'),
                'title'     => 'Low Stock — ' . htmlspecialchars($m['mdn_Name'] ?? 'Medicine'),
                'body'      => 'Only ' . (int)$m['mdn_StockCount'] . ' ' . htmlspecialchars($m['mdn_Dosage'] ?? '') . ' remaining.',
                'is_read'   => $dismissed ? 1 : 0,
                'id'        => 'ls_' . $medId,
                'link'      => 'index.php?page=elder&tab=schedules',
            ];
        }

        // Upcoming appointments (next 3 days)
        foreach ($upcoming_appts ?? [] as $a) {
            $dt = strtotime($a['apm_DateTime']);
            $diffDays = (int)(($dt - strtotime('today')) / 86400);
            if ($diffDays > 3) continue;
            $when = $diffDays === 0 ? 'Today' : ($diffDays === 1 ? 'Tomorrow' : 'In ' . $diffDays . ' days');
            $allNotifs[] = [
                'type'      => 'appointment',
                'timestamp' => $a['apm_DateTime'],
                'title'     => 'Upcoming Appointment — ' . htmlspecialchars($a['apm_DoctorName']),
                'body'      => $when . ' · ' . date('g:i A', $dt) . ($a['apm_Location'] ? ' · ' . htmlspecialchars($a['apm_Location']) : ''),
                'is_read'   => 1,
                'id'        => 0,
                'link'      => 'index.php?page=elder&tab=appointments',
            ];
        }

        // Medicines taken today (positive reinforcement)
        foreach ($taken_today ?? [] as $log) {
            $allNotifs[] = [
                'type'      => 'taken',
                'timestamp' => $log['dl_ActionTimestamp'] ?? date('Y-m-d H:i:s'),
                'title'     => 'Medicine Taken — ' . htmlspecialchars($log['mdn_Name'] ?? 'Medicine'),
                'body'      => 'Taken ' . ($log['dl_ActionTimestamp'] ? date('M j', strtotime($log['dl_ActionTimestamp'])) . ' at ' . date('g:i A', strtotime($log['dl_ActionTimestamp'])) : 'today') . '. Great job!',
                'is_read'   => 1,
                'id'        => 0,
                'link'      => null,
            ];
        }

        usort($allNotifs, fn($a, $b) => strtotime($b['timestamp']) <=> strtotime($a['timestamp']));
        $totalUnread = count(array_filter($allNotifs, fn($a) => !$a['is_read']));

        $typeConfig = [
            'sos'         => ['icon' => 'icon-alert-triangle', 'iconBg' => 'var(--red-l)',    'iconColor' => 'var(--red)'],
            'missed'      => ['icon' => 'icon-x-circle',       'iconBg' => 'var(--red-l)',    'iconColor' => 'var(--red)'],
            'message'     => ['icon' => 'icon-mail',           'iconBg' => 'var(--bee-lll)','iconColor' => 'var(--bee-d)'],
            'low_stock'   => ['icon' => 'icon-alert-triangle', 'iconBg' => 'var(--amber-l)',  'iconColor' => 'var(--amber)'],
            'appointment' => ['icon' => 'icon-calendar',       'iconBg' => 'var(--bee-lll)','iconColor' => 'var(--bee-d)'],
            'taken'       => ['icon' => 'icon-check-circle',   'iconBg' => 'var(--green-l)',  'iconColor' => 'var(--green)'],
        ];
        ?>

        <div class="flex-between mb-14">
          <div style="display:flex;align-items:center;gap:10px;">
            <div class="small text-muted"><?= count($allNotifs) ?> notification<?= count($allNotifs)!==1?'s':'' ?></div>
            <?php if ($totalUnread > 0): ?><span class="badge badge-red"><?= $totalUnread ?> unread</span><?php endif; ?>
          </div>
          <div style="display:flex;gap:8px;align-items:center;">
            <?php if ($totalUnread > 0): ?>
            <form method="POST" action="index.php?page=elder&tab=notifications" style="display:inline;">
              <input type="hidden" name="alert_id" value="0">
              <button type="submit" class="btn btn-ghost btn-sm">Mark all as read</button>
            </form>
            <?php endif; ?>
            <?php if (!empty($allNotifs)): ?>
            <form method="POST" action="index.php?page=elder&tab=notifications" style="display:inline;"
              onsubmit="event.preventDefault(); showConfirmModal('Clear All Notifications', 'This will permanently delete all notifications. This cannot be undone.', () => this.submit());">
              <input type="hidden" name="_action" value="clear_all">
              <button type="submit" class="btn btn-ghost btn-sm" style="color:var(--red);border-color:var(--red-l);">
                <svg class="icon icon-sm"><use href="#icon-trash"/></svg> Clear All
              </button>
            </form>
            <?php endif; ?>
          </div>
        </div>

        <?php if (empty($allNotifs)): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--green);margin-bottom:12px;"><use href="#icon-check-circle"/></svg>
            <div class="h3" style="margin-bottom:6px;">All clear</div>
            <div class="small text-muted">No notifications right now.</div>
          </div>
        <?php else: ?>

        <div style="display:flex;flex-direction:column;gap:10px;">
          <?php foreach ($allNotifs as $n):
            $cfg       = $typeConfig[$n['type']] ?? $typeConfig['appointment'];
            $isRead    = (bool)$n['is_read'];
            $iconBg    = $isRead ? 'var(--canvas-2)' : $cfg['iconBg'];
            $iconColor = $isRead ? 'var(--muted)'    : $cfg['iconColor'];
            $hasLink   = !empty($n['link']);
            $hasId     = !empty($n['id']);
          ?>
          <?php if ($hasLink && $hasId && !$isRead): ?>
          <form method="POST" action="index.php?page=elder&tab=notifications" style="display:block;">
            <input type="hidden" name="alert_id" value="<?= $n['id'] ?>">
            <input type="hidden" name="type" value="<?= htmlspecialchars($n['type']) ?>">
            <input type="hidden" name="_redirect" value="<?= htmlspecialchars($n['link']) ?>">
            <button type="submit" style="all:unset;display:block;width:100%;cursor:pointer;">
          <?php elseif ($hasLink): ?>
          <a href="<?= htmlspecialchars($n['link']) ?>" style="text-decoration:none;display:block;">
          <?php else: ?>
          <div>
          <?php endif; ?>
          <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:16px;overflow:hidden;<?= $isRead ? 'opacity:0.55;' : 'box-shadow:var(--shadow-xs);' ?><?= $hasLink ? 'transition:box-shadow 0.2s,transform 0.15s;cursor:pointer;' : '' ?>"
               <?= $hasLink ? "onmouseenter=\"this.style.boxShadow='var(--shadow-sm)';this.style.transform='translateY(-1px)'\" onmouseleave=\"this.style.boxShadow='".($isRead?'none':'var(--shadow-xs)')."';this.style.transform='translateY(0)'\"" : '' ?>>
            <div style="display:flex;align-items:flex-start;gap:14px;padding:16px 18px;">
              <div style="width:40px;height:40px;border-radius:12px;background:<?= $iconBg ?>;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <svg class="icon icon-sm" style="color:<?= $iconColor ?>;"><use href="#<?= $cfg['icon'] ?>"/></svg>
              </div>
              <div style="flex:1;min-width:0;">
                <div style="font-size:0.9rem;font-weight:800;color:<?= $isRead ? 'var(--muted)' : 'var(--ink)' ?>;margin-bottom:3px;">
                  <?= $n['title'] ?>
                </div>
                <div style="font-size:0.82rem;font-weight:600;color:var(--muted);line-height:1.5;">
                  <?= $n['body'] ?>
                </div>
                <div style="font-size:0.72rem;color:var(--muted-2);margin-top:5px;">
                  <?= !empty($n['timestamp']) ? date('M j, g:i A', strtotime($n['timestamp'])) : '' ?>
                </div>
              </div>
              <div style="flex-shrink:0;display:flex;flex-direction:column;align-items:flex-end;justify-content:center;gap:6px;align-self:center;">
                <?php if (!$isRead && $hasId && !$hasLink): ?>
                <form method="POST" action="index.php?page=elder&tab=notifications" style="flex-shrink:0;">
                  <input type="hidden" name="alert_id" value="<?= $n['id'] ?>">
                  <input type="hidden" name="type" value="<?= htmlspecialchars($n['type']) ?>">
                  <button type="submit" class="btn btn-ghost btn-sm" style="font-size:0.72rem;padding:4px 10px;white-space:nowrap;">Mark read</button>
                </form>
                <?php elseif ($hasLink): ?>
                <svg class="icon icon-sm" style="color:var(--muted-2);display:block;"><use href="#icon-chevron-right"/></svg>
                <?php endif; ?>
              </div>
            </div>
          </div>
          <?php if ($hasLink && $hasId && !$isRead): ?>
            </button>
          </form>
          <?php elseif ($hasLink): ?>
          </a>
          <?php else: ?>
          </div>
          <?php endif; ?>
          <?php endforeach; ?>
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
