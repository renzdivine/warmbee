<?php $pageTitle = 'Profile'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'profile'; $managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name']); ?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">
        <div class="page-title-bar"><div class="h2">Manager Profile</div><div class="small text-muted mt-6">Caregiver settings and linked account</div></div>
        <div class="g2">
          <div class="card card-p">
            <form method="POST" action="index.php?page=manager&tab=profile" enctype="multipart/form-data">
              <input type="hidden" name="_action" value="update">
              <div style="text-align:center;margin-bottom:20px;">
                <?php if (!empty($manager['cm_PhotoURL'])): ?>
                <img src="<?= htmlspecialchars($manager['cm_PhotoURL']) ?>" class="img-zoom" style="width:80px;height:80px;border-radius:50%;object-fit:cover;margin:0 auto 14px;border:3px solid var(--brand);">
                <?php else: ?>
                <div style="width:80px;height:80px;border-radius:50%;background:var(--brand-ll);border:3px solid var(--brand);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                  <svg class="icon icon-xl" style="color:var(--brand)"><use href="#icon-user-circle"/></svg>
                </div>
                <?php endif; ?>
                <div style="margin-bottom:14px;display:flex;gap:8px;justify-content:center;flex-wrap:wrap;">
                  <label class="btn btn-sm btn-ghost" style="cursor:pointer;">
                    Upload Photo
                    <input type="file" name="profile_photo" accept="image/*" style="display:none;" onchange="this.form.submit()">
                  </label>
                  <?php if (!empty($manager['cm_PhotoURL'])): ?>
                  <button type="button" class="btn btn-sm btn-ghost" style="color:var(--red);border-color:var(--red-l);"
                    onclick="showConfirmModal('Remove Photo','Are you sure you want to remove your profile photo?',function(){document.getElementById('removePhotoFormMgr').submit();})">
                    Remove Photo
                  </button>
                  <?php endif; ?>
                </div>
                <div style="font-size:1.4rem;font-weight:900;"><?= $managerName ?></div>
                <div class="small text-muted mt-6">ID: <?= $manager['cm_id'] ?? $manager['id'] ?? 0 ?> · Manager</div>
              </div>
              <div class="form-group" style="display:flex;gap:12px;">
                <div style="flex:1;"><label class="form-label">First Name</label><input class="form-control" name="first_name" value="<?= htmlspecialchars($manager['first_name'] ?? '') ?>" required></div>
                <div style="flex:1;"><label class="form-label">Last Name</label><input class="form-control" name="last_name" value="<?= htmlspecialchars($manager['last_name'] ?? '') ?>" required></div>
              </div>
              <div class="form-group"><label class="form-label">Email Address</label><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($manager['email'] ?? '') ?>" required></div>
              <div class="form-group"><label class="form-label">Phone Number</label><input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($manager['phone'] ?? '') ?>"></div>
              <button type="submit" class="btn btn-brand" style="width:100%;">Save Changes</button>
            </form>
          </div>
          <div class="card card-p">
            <?php 
              $isIndependent = isset($_SESSION['independent']) && $_SESSION['independent'];
              $linkedTitle = $isIndependent ? 'Managed by the Elder' : 'Linked Elder Account';
            ?>
            <div class="h3 mb-14"><?= $linkedTitle ?></div>
            <?php if ($elder): ?>
            <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:16px;margin-bottom:14px;">
              <div class="small fw-800"><?= $isIndependent ? 'Managing:' : 'Linked to:' ?> <?= htmlspecialchars($elder['name']) ?></div>
              <div class="tiny text-muted mt-6">ID: <?= $elder['user_id'] ?? $elder['id'] ?? 0 ?></div>
              <div style="margin-top:10px;display:flex;gap:8px;">
                <?php if ($isIndependent): ?>
                  <span class="badge badge-brand">Self-Managed</span><span class="badge badge-neutral">Full Access</span>
                <?php else: ?>
                  <span class="badge badge-brand">Active Link</span><span class="badge badge-neutral">Full Access</span>
                <?php endif; ?>
              </div>
            </div>
            <?php if (!$isIndependent): ?>
            <form method="POST" action="index.php?page=manager&tab=profile" onsubmit="event.preventDefault(); showConfirmModal('Unlink Account', 'Are you sure you want to unlink this elder account?', () => this.submit());">
              <input type="hidden" name="_action" value="unlink_elder">
              <button type="submit" class="btn btn-outline" style="width:100%;color:var(--red);border-color:var(--red-l);">Unlink Account</button>
            </form>
            <?php endif; ?>
            <?php else: ?>
            <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:16px;margin-bottom:14px;">
              <div class="small text-muted">No elder account linked yet.</div>
            </div>
            <div class="h3 mb-10" style="margin-top:16px;">Link an Elder</div>
            <div class="tiny text-muted mb-10">Ask your elder for their WarmBee pairing code (e.g. WB-A3F2D1) and enter it below to connect.</div>
            <form method="POST" action="index.php?page=manager&tab=profile">
              <input type="hidden" name="_action" value="link_elder">
              <div class="form-group mb-14">
                <input class="form-control" type="text" name="pairing_code" placeholder="WB-XXXXXX" required style="font-family:'DM Mono',monospace;text-transform:uppercase;letter-spacing:2px;font-weight:700;">
              </div>
              <button type="submit" class="btn btn-brand" style="width:100%;">Connect Account</button>
            </form>
            <?php endif; ?>
          </div>
        </div>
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
<form id="removePhotoFormMgr" method="POST" action="index.php?page=manager&tab=profile" style="display:none;">
  <input type="hidden" name="_action" value="remove_photo">
</form>
<script src="assets/js/app.js?v=<?= time() ?>"></script>
<script>
function toggleMgrSidenav() { const n=document.getElementById('mgrSidenav'),o=document.getElementById('mgrSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
function showLogoutModal()  { document.getElementById('logoutModal').style.display='flex'; }
function closeLogoutModal() { document.getElementById('logoutModal').style.display='none'; }
document.getElementById('logoutModal').addEventListener('click',function(e){if(e.target===this)closeLogoutModal();});
</script>
</body></html>
