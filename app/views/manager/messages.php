<?php $pageTitle = 'Messages'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'messages'; $managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name']); $elderName = $elder ? htmlspecialchars($elder['name'] ?? 'Elder') : 'Elder'; ?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Messages</div></div>
        <?php if (!$elder): ?>
          <div class="card card-p" style="text-align:center;padding:48px;">
            <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-mail"/></svg>
            <div class="h3">No messages yet</div>
            <div class="small text-muted mt-6">
              <a href="index.php?page=manager&tab=profile" style="color:var(--brand);text-decoration:underline;text-underline-offset:3px;font-weight:700;">Link an elder</a> to send them messages here.
            </div>
          </div>
        <?php else: ?>
        <div class="card card-p" style="margin-bottom:20px;">
          <div class="h3 mb-14" style="display:flex;align-items:center;gap:8px;"><svg class="icon icon-sm" style="color:var(--brand-dd)"><use href="#icon-mail"/></svg> Send a Message</div>
          <form method="POST" action="index.php?page=manager&tab=messages" data-guard>
            <div class="form-group"><label class="form-label">Message Content <span class="req">*</span></label><textarea class="form-control" name="body" id="msgBody" rows="4" placeholder="e.g., You are doing amazing today, keep it up!" required></textarea></div>
            <div class="form-group"><label class="form-label">From</label><input class="form-control" name="sender_label" value="<?= htmlspecialchars($manager['name'] ?? '') ?>"></div>
            <button type="submit" class="btn btn-brand" style="width:100%;display:flex;align-items:center;justify-content:center;gap:6px;"><svg class="icon icon-sm"><use href="#icon-mail"/></svg> Send to <?= $elderName ?></button>
          </form>
        </div>
        <div class="card">
          <div class="card-header"><span class="card-header-title">Sent Messages</span><span class="badge badge-brand"><?= count($messages) ?> sent</span></div>
          <div style="padding:0;">
            <?php if (empty($messages)): ?>
              <div class="small text-muted" style="padding:24px;text-align:center;">No messages sent yet.</div>
            <?php else:
              $linkedElderUserId = $elder['user_id'] ?? null;
              $today = date('Y-m-d');
              foreach ($messages as $i => $msg):
                  $isRead    = $msg['am_IsRead'] ?? $msg['is_read'] ?? 0;
                  $createdAt = $msg['am_DateAdded'] ?? $msg['created_at'] ?? '';
                  $body      = $msg['am_MessageContent'] ?? $msg['body'] ?? '';
                  $sender    = $msg['sender_name'] ?? $managerName;
                  $msgUserId = $msg['user_id'] ?? null;
                  $displayDate = $msg['am_DisplayDate'] ?? $msg['display_date'] ?? $today;
                  $isUnlinked = ($linkedElderUserId === null || $msgUserId != $linkedElderUserId);
                  $isExpired  = ($displayDate < $today);
                  $isDimmed   = $isUnlinked || $isExpired || $isRead;
            ?>
            <div style="padding:16px 20px;<?= $i < count($messages)-1 ? 'border-bottom:1.5px solid var(--rule);' : '' ?><?= (!$isDimmed && $i === 0) ? 'background:var(--brand-lll);border-left:3px solid var(--brand);' : '' ?><?= $isDimmed ? 'opacity:0.4;filter:grayscale(1);' : '' ?>">
              <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:6px;">
                <div style="display:flex;align-items:center;gap:6px;">
                  <span class="badge <?= $isRead ? 'badge-neutral' : 'badge-brand' ?>"><?= $isRead ? 'Read' : 'Unread' ?></span>
                  <?php if ($isExpired): ?>
                    <span class="badge badge-neutral" style="font-size:0.65rem;">Expired</span>
                  <?php elseif ($isUnlinked): ?>
                    <span class="badge badge-neutral" style="font-size:0.65rem;">Unlinked</span>
                  <?php endif; ?>
                </div>
                <?php if (!$isDimmed): ?>
                <div style="display:flex;gap:6px;align-items:center;">
                  <button class="btn btn-icon-hover btn-sm" onclick='openEditMsgModal(<?= json_encode(["id"=>$msg["am_id"], "body"=>$body], JSON_HEX_APOS) ?>)'>
                    <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
                  </button>
                  <form method="POST" action="index.php?page=manager&tab=messages" onsubmit="event.preventDefault(); showConfirmModal('Remove Message', 'Delete this message?', () => this.submit());">
                    <input type="hidden" name="_action" value="delete">
                    <input type="hidden" name="id" value="<?= $msg['am_id'] ?>">
                    <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                      <svg class="icon icon-sm"><use href="#icon-trash"/></svg><span>Remove</span>
                    </button>
                  </form>
                </div>
                <?php endif; ?>
              </div>
              <div class="small fw-700" style="color:var(--ink);line-height:1.6;">"<?= htmlspecialchars($body) ?>"</div>
              <div style="display:flex;justify-content:space-between;align-items:center;margin-top:6px;">
                <div class="tiny text-muted">— <?= htmlspecialchars($sender) ?></div>
                <span class="tiny text-muted mono"><?= !empty($createdAt) ? date('M j, g:i A', strtotime($createdAt)) : '' ?></span>
              </div>
            </div>
            <?php endforeach; endif; ?>
          </div>
        </div>
        <?php endif; /* end if (!$elder) else */ ?>
      </div>
    </div>
  </div>
</div>
<div class="overlay hidden" id="editMsgModal">
  <div class="modal">
    <form method="POST" action="index.php?page=manager&tab=messages">
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id" id="editMsgId">
      <div class="modal-header">
        <span class="modal-title">Edit Message</span>
        <button type="button" class="modal-close" onclick="document.getElementById('editMsgModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
      </div>
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Message Content <span class="req">*</span></label><textarea class="form-control" name="body" id="editMsgBody" rows="4" required></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editMsgModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>
<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
function openEditMsgModal(m) {
  document.getElementById('editMsgId').value = m.id;
  document.getElementById('editMsgBody').value = m.body;
  document.getElementById('editMsgModal').classList.remove('hidden');
}
</script></body></html>
