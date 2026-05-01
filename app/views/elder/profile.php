<?php $pageTitle = 'Profile'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'profile'; $elderName = htmlspecialchars($elder['name'] ?? 'Elder'); ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active">
        <div style="font-family:'Nunito',sans-serif;font-size:1.5rem;font-weight:900;color:var(--ink);margin-bottom:20px;display:flex;align-items:center;gap:8px;">
          <svg class="icon icon-lg"><use href="#icon-user"/></svg> Profile
        </div>
        <div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);margin-bottom:20px;font-weight:600;">Your personal info and pairing code</div>
        <div class="e-card e-card-p" style="margin-bottom:20px;">
          <div style="text-align:center;margin-bottom:14px;">
            <form method="POST" action="index.php?page=elder&tab=profile" enctype="multipart/form-data">
              <input type="hidden" name="_action" value="update_photo">
              <?php if (!empty($elder['user_PhotoURL'])): ?>
              <img src="<?= htmlspecialchars($elder['user_PhotoURL']) ?>" class="img-zoom" style="width:120px;height:120px;border-radius:50%;object-fit:cover;margin:0 auto;border:3px solid var(--brand);">
              <?php else: ?>
              <div style="width:120px;height:120px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;margin:0 auto;">
                <svg class="icon icon-xl" style="color:var(--bee-d)"><use href="#icon-user-circle"/></svg>
              </div>
              <?php endif; ?>
              <div style="margin-top:10px;">
                <label class="btn btn-sm btn-ghost" style="cursor:pointer;font-family:'Nunito',sans-serif;">
                  Upload Photo
                  <input type="file" name="profile_photo" accept="image/*" style="display:none;" onchange="this.form.submit()">
                </label>
              </div>
              <?php if (!empty($elder['user_PhotoURL'])): ?>
              <div style="margin-top:6px;">
                <button type="button" class="btn btn-sm btn-ghost" style="color:var(--red);border-color:var(--red-l);font-family:'Nunito',sans-serif;"
                  onclick="showConfirmModal('Remove Photo','Are you sure you want to remove your profile photo?',function(){document.getElementById('removePhotoFormElder').submit();})">
                  Remove Photo
                </button>
              </div>
              <?php endif; ?>
            </form>
            <form id="removePhotoFormElder" method="POST" action="index.php?page=elder&tab=profile" style="display:none;">
              <input type="hidden" name="_action" value="remove_photo">
            </form>
          </div>
          <div class="e-profile-name"><?= $elderName ?></div>
          <div class="e-profile-detail">Elder · ID: USR-<?= str_pad($elder['id'] ?? 0, 3, '0', STR_PAD_LEFT) ?></div>
          <div style="margin-top:20px;">
            <form method="POST" action="index.php?page=elder&tab=profile">
              <input type="hidden" name="_action" value="update_info">
              <div class="e-info-row">
                <span class="e-info-label"><svg class="icon icon-sm"><use href="#icon-user"/></svg> First Name</span>
                <input class="form-control" name="first_name" value="<?= htmlspecialchars($elder['first_name'] ?? '') ?>" style="max-width:200px;padding:6px 12px;">
              </div>
              <div class="e-info-row">
                <span class="e-info-label"><svg class="icon icon-sm"><use href="#icon-user"/></svg> Last Name</span>
                <input class="form-control" name="last_name" value="<?= htmlspecialchars($elder['last_name'] ?? '') ?>" style="max-width:200px;padding:6px 12px;">
              </div>
              <div class="e-info-row">
                <span class="e-info-label"><svg class="icon icon-sm"><use href="#icon-phone"/></svg> Phone</span>
                <input class="form-control" name="phone" value="<?= htmlspecialchars($elder['phone'] ?? '') ?>" style="max-width:200px;padding:6px 12px;">
              </div>
              <div class="e-info-row">
                <span class="e-info-label"><svg class="icon icon-sm"><use href="#icon-droplet"/></svg> Blood Type</span>
                <select class="form-control" name="blood_type" style="max-width:200px;padding:6px 12px;">
                  <option value="">— Select —</option>
                  <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
                  <option value="<?= $bt ?>" <?= ($elder['blood_type'] ?? '') === $bt ? 'selected' : '' ?>><?= $bt ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="e-info-row" style="border-bottom:none;">
                <span class="e-info-label"><svg class="icon icon-sm"><use href="#icon-alert-triangle"/></svg> Allergies</span>
                <input class="form-control" name="allergies" value="<?= htmlspecialchars($elder['allergies'] ?? '') ?>" placeholder="e.g. Penicillin, Peanuts" style="max-width:200px;padding:6px 12px;">
              </div>
              <button type="submit" class="btn btn-brand" style="width:100%;margin-top:16px;">Save Changes</button>
            </form>
          </div>
        </div>
        <div class="e-card e-card-p" style="margin-bottom:20px;">
          <div style="font-family:'Nunito',sans-serif;font-size:1.1rem;font-weight:800;margin-bottom:8px;display:flex;align-items:center;gap:8px;">
            <svg class="icon icon-sm"><use href="#icon-link"/></svg> My Pairing Code
          </div>
          <div style="text-align:center;margin-bottom:12px;">
            <img src="index.php?page=api&action=qr&code=<?= urlencode($elder['pairing_code'] ?? '') ?>"
                 alt="QR Code for <?= htmlspecialchars($elder['pairing_code'] ?? '') ?>"
                 style="width:160px;height:160px;border-radius:12px;border:3px solid var(--bee-l);background:#fff;padding:6px;">
          </div>
          <div class="e-pair-code"><?= htmlspecialchars($elder['pairing_code'] ?? 'WB-??????') ?></div>
          <div style="font-family:'Nunito',sans-serif;font-size:0.9rem;color:var(--muted);text-align:center;font-weight:600;">Share this with your family to link accounts!</div>
        </div>
        <?php if (!empty($messages)): ?>
        <div style="font-family:'Nunito',sans-serif;font-size:1.2rem;font-weight:800;margin-bottom:14px;display:flex;align-items:center;gap:8px;">
          <svg class="icon"><use href="#icon-mail"/></svg> Messages from Family
        </div>
        <div class="e-card" style="margin-bottom:20px;">
          <?php
            // Get currently linked manager ids for this elder
            require_once BASE_PATH . '/app/models/MessageModel.php';
            $msgModel = new MessageModel();
            $linkedMgrIds = $msgModel->getLinkedManagerIds((int)($elder['id'] ?? $elder['user_id'] ?? 0));
            foreach ($messages as $i => $msg):
                $body      = $msg['am_MessageContent'] ?? $msg['body'] ?? '';
                $sender    = $msg['sender_name'] ?? 'Family';
                $createdAt = $msg['am_DateAdded'] ?? $msg['created_at'] ?? '';
                $msgCmId   = $msg['cm_id'] ?? null;
                $isUnlinked = ($msgCmId === null || !in_array($msgCmId, $linkedMgrIds));
          ?>
          <div style="padding:16px 20px;<?= $i < count($messages)-1 ? 'border-bottom:2px solid var(--rule);' : '' ?><?= (!$isUnlinked && $i===0) ? 'background:var(--brand-lll);border-left:3px solid var(--brand);' : '' ?><?= $isUnlinked ? 'opacity:0.4;filter:grayscale(1);' : '' ?>">
            <div style="font-family:'Nunito',sans-serif;font-weight:700;color:var(--ink);line-height:1.6;">"<?= htmlspecialchars($body) ?>"</div>
            <div style="font-family:'Nunito',sans-serif;font-size:0.85rem;color:var(--muted);margin-top:6px;">— <?= htmlspecialchars($sender) ?> · <?= !empty($createdAt) ? date('M j', strtotime($createdAt)) : '' ?></div>
          </div>
          <?php endforeach; ?>
        </div>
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
