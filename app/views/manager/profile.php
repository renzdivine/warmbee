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
            <div style="text-align:center;margin-bottom:20px;">
              <div style="width:80px;height:80px;border-radius:50%;background:var(--brand-ll);border:3px solid var(--brand);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
                <svg class="icon icon-xl" style="color:var(--brand)"><use href="#icon-user-circle"/></svg>
              </div>
              <div style="font-size:1.4rem;font-weight:900;"><?= $managerName ?></div>
              <div class="small text-muted mt-6">ID: MGR-<?= str_pad($manager['id'] ?? 0, 3, '0', STR_PAD_LEFT) ?> · Manager</div>
            </div>
            <form method="POST" action="index.php?page=manager&tab=profile">
              <div class="form-group"><label class="form-label">Full Name</label><input class="form-control" name="name" value="<?= $managerName ?>" required></div>
              <div class="form-group"><label class="form-label">Email Address</label><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($manager['email'] ?? '') ?>" required></div>
              <div class="form-group"><label class="form-label">Phone Number</label><input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($manager['phone'] ?? '') ?>"></div>
              <button type="submit" class="btn btn-brand" style="width:100%;">Save Changes</button>
            </form>
          </div>
          <div class="card card-p">
            <div class="h3 mb-14">Linked Elder Account</div>
            <?php if ($elder): ?>
            <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:16px;margin-bottom:14px;">
              <div class="small fw-800">Linked to: <?= htmlspecialchars($elder['name']) ?></div>
              <div class="tiny text-muted mt-6">ID: USR-<?= str_pad($elder['id'], 3, '0', STR_PAD_LEFT) ?></div>
              <div style="margin-top:10px;display:flex;gap:8px;"><span class="badge badge-brand">Active Link</span><span class="badge badge-neutral">Full Access</span></div>
            </div>
            <form method="POST" action="index.php?page=manager&tab=profile" onsubmit="return confirm('Are you sure you want to unlink this elder account?');">
              <input type="hidden" name="_action" value="unlink_elder">
              <button type="submit" class="btn btn-outline" style="width:100%;color:var(--red);border-color:var(--red-l);">Unlink Account</button>
            </form>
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
<script src="assets/javascript/app.js"></script>
<script>
function toggleMgrSidenav() { const n=document.getElementById('mgrSidenav'),o=document.getElementById('mgrSideOverlay'); if(window.innerWidth<=900){const op=!n.classList.contains('open');n.classList.toggle('open',op);if(o)o.classList.toggle('active',op);}else n.classList.toggle('collapsed'); }
function closeMgrSidenav() { document.getElementById('mgrSidenav')?.classList.remove('open'); document.getElementById('mgrSideOverlay')?.classList.remove('active'); }
const flash = document.getElementById('serverFlash'); if(flash) showToast(flash.dataset.type,flash.dataset.msg);
</script>
</body></html>
