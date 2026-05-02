<?php $pageTitle = 'Messages'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'messages'; $managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name']); $elderName = htmlspecialchars($elder['name'] ?? 'Elder'); ?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Daily Messages</div><div class="small text-muted mt-6">Send encouraging notes to <?= $elderName ?></div></div>
        <?php if (isset($_SESSION['independent']) && $_SESSION['independent']): ?>
        <div class="card card-p" style="text-align:center;padding:40px;">
          <svg class="icon icon-xl" style="color:var(--muted);margin-bottom:12px;"><use href="#icon-mail"/></svg>
          <div class="h3">You're managing your own account</div>
          <div class="small text-muted mt-6">Affirmation messages are sent by family members or caregivers. Since you manage your own medicines, this feature is not active.</div>
        </div>
        <?php else: ?>
        <div class="g2">
          <div class="card card-p">
            <div class="h3 mb-14" style="display:flex;align-items:center;gap:8px;"><svg class="icon icon-sm" style="color:var(--brand-dd)"><use href="#icon-mail"/></svg> Send a Message</div>
            <form method="POST" action="index.php?page=manager&tab=messages" data-guard>
              <div class="form-group"><label class="form-label">Message Content</label><textarea class="form-control" name="body" id="msgBody" rows="4" placeholder="You are doing amazing, Mama!" required></textarea></div>
              <div class="form-group"><label class="form-label">Sign as</label><input class="form-control" name="sender_label" value="<?= htmlspecialchars($manager['name'] ?? '') ?>"></div>
              <div style="margin-bottom:14px;">
                <div class="small text-muted fw-700" style="margin-bottom:6px;">Quick messages:</div>
                <div style="display:flex;gap:8px;flex-wrap:wrap;">
                  <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('msgBody').value='You are loved every single day. We are so proud of you!'">Loved every day</button>
                  <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('msgBody').value='Keep going! Your strength inspires us all.'">Keep going</button>
                  <button type="button" class="btn btn-ghost btn-sm" onclick="document.getElementById('msgBody').value='Good morning! Wishing you a healthy and happy day!'">Good morning</button>
                </div>
              </div>
              <button type="submit" class="btn btn-brand" style="width:100%;"><svg class="icon icon-sm"><use href="#icon-mail"/></svg> Send to <?= $elderName ?></button>
            </form>
          </div>
          <div class="card">
            <div class="card-header"><span class="card-header-title">Sent Messages</span><span class="badge badge-brand"><?= count($messages) ?> sent</span></div>
            <div style="padding:0;max-height:400px;overflow-y:auto;">
              <?php if (empty($messages)): ?>
                <div class="small text-muted" style="padding:24px;text-align:center;">No messages sent yet.</div>
              <?php else:
                $linkedElderUserId = $elder['user_id'] ?? null;
                $today = date('Y-m-d');
                foreach ($messages as $i => $msg):
                    $isRead    = $msg['am_IsRead'] ?? $msg['is_read'] ?? 0;
                    $createdAt = $msg['am_DateAdded'] ?? $msg['created_at'] ?? '';
                    $body      = $msg['am_MessageContent'] ?? $msg['body'] ?? '';
                    $sender    = $msg['sender_name'] ?? 'Family';
                    $msgUserId = $msg['user_id'] ?? null;
                    $displayDate = $msg['am_DisplayDate'] ?? $msg['display_date'] ?? $today;
                    $isUnlinked = ($linkedElderUserId === null || $msgUserId != $linkedElderUserId);
                    $isExpired  = ($displayDate < $today);
                    $isDimmed   = $isUnlinked || $isExpired;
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
                      <svg class="icon icon-sm"><use href="#icon-edit"/></svg>
                      <span>Edit</span>
                    </button>
                    <form method="POST" action="index.php?page=manager&tab=messages" onsubmit="event.preventDefault(); showConfirmModal('Remove Message', 'Delete this message?', () => this.submit());">
                      <input type="hidden" name="_action" value="delete">
                      <input type="hidden" name="id" value="<?= $msg['am_id'] ?>">
                      <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);">
                        <svg class="icon icon-sm"><use href="#icon-trash"/></svg>
                        <span>Remove</span>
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
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>
<div class="overlay hidden" id="editMsgModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Message</span>
      <button class="modal-close" onclick="document.getElementById('editMsgModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x-circle"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=messages" data-guard>
      <input type="hidden" name="_action" value="edit">
      <input type="hidden" name="id" id="editMsgId">
      <div class="modal-body">
        <div class="form-group"><label class="form-label">Message Content</label><textarea class="form-control" name="body" id="editMsgBody" rows="4" required></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editMsgModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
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
function toggleMgrSidenav() { const n=document.getElementById('mgrSidenav'),o=document.getElementById('mgrSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
function openEditMsgModal(m) {
  document.getElementById('editMsgId').value = m.id;
  document.getElementById('editMsgBody').value = m.body;
  document.getElementById('editMsgModal').classList.remove('hidden');
}
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
</script></body></html>
