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
            <div class="tiny text-muted mb-10">Enter the elder's pairing code or scan their QR code to connect.</div>
            <form method="POST" action="index.php?page=manager&tab=profile" id="linkElderForm">
              <input type="hidden" name="_action" value="link_elder">
              <div class="form-group mb-10">
                <input class="form-control" type="text" name="pairing_code" id="pairingCodeInput" placeholder="WB-XXXXXX" required style="font-family:'DM Mono',monospace;text-transform:uppercase;letter-spacing:2px;font-weight:700;">
              </div>
              <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-brand" style="flex:1;">Connect Account</button>
                <button type="button" class="btn btn-ghost" onclick="openQrScanner()" style="flex:1;">
                  <svg class="icon icon-sm"><use href="#icon-camera"/></svg> Scan QR Code
                </button>
              </div>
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

<!-- QR Scanner Modal -->
<div id="qrScanModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.8);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:24px;max-width:360px;width:92%;box-shadow:0 20px 60px rgba(0,0,0,0.3);text-align:center;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
      <div style="font-size:1rem;font-weight:800;color:var(--ink);">Scan Elder's QR Code</div>
      <button onclick="closeQrScanner()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>
    <div style="position:relative;border-radius:12px;overflow:hidden;background:#000;margin-bottom:14px;">
      <video id="qrVideo" style="width:100%;display:block;" autoplay playsinline></video>
      <div style="position:absolute;inset:0;border:3px solid var(--brand);border-radius:12px;pointer-events:none;"></div>
    </div>
    <div id="qrStatus" style="font-size:0.85rem;color:var(--muted);font-weight:600;">Point camera at the elder's QR code</div>
    <canvas id="qrCanvas" style="display:none;"></canvas>
  </div>
</div>

<!-- Elder Confirm Modal (shown after QR scan) -->
<div id="qrConfirmModal" style="display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.7);backdrop-filter:blur(8px);align-items:center;justify-content:center;">
  <div style="background:#fff;border-radius:20px;padding:28px;max-width:380px;width:92%;box-shadow:0 20px 60px rgba(0,0,0,0.25);animation:slideUpFade 0.2s ease;">
    <div style="font-size:1.1rem;font-weight:900;color:var(--ink);margin-bottom:18px;text-align:center;">Link this Elder?</div>
    <div style="display:flex;align-items:center;gap:14px;margin-bottom:20px;">
      <div id="qcAvatar"></div>
      <div>
        <div id="qcName" style="font-size:1.1rem;font-weight:900;color:var(--ink);"></div>
        <div id="qcCode" style="font-size:0.78rem;color:var(--muted);font-family:'DM Mono',monospace;font-weight:700;margin-top:3px;"></div>
      </div>
    </div>
    <div style="border:1.5px solid var(--rule);border-radius:var(--r-lg);overflow:hidden;margin-bottom:20px;">
      <div style="display:flex;gap:10px;padding:11px 14px;border-bottom:1.5px solid var(--rule);">
        <span style="font-size:0.78rem;font-weight:700;color:var(--muted);min-width:80px;">Phone</span>
        <span id="qcPhone" style="font-size:0.85rem;font-weight:700;color:var(--ink);"></span>
      </div>
      <div style="display:flex;gap:10px;padding:11px 14px;border-bottom:1.5px solid var(--rule);">
        <span style="font-size:0.78rem;font-weight:700;color:var(--muted);min-width:80px;">Blood Type</span>
        <span id="qcBlood" style="font-size:0.85rem;font-weight:700;color:var(--ink);"></span>
      </div>
      <div style="display:flex;gap:10px;padding:11px 14px;">
        <span style="font-size:0.78rem;font-weight:700;color:var(--muted);min-width:80px;">Allergies</span>
        <span id="qcAllergy" style="font-size:0.85rem;font-weight:700;color:var(--ink);"></span>
      </div>
    </div>
    <div style="display:flex;gap:10px;">
      <button onclick="dismissQrConfirm()" style="flex:1;padding:13px;border-radius:12px;border:2px solid var(--rule);background:transparent;font-size:0.9rem;font-weight:700;color:var(--muted);cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg> Cancel
      </button>
      <button onclick="confirmQrLink()" style="flex:1;padding:13px;border-radius:12px;border:none;background:var(--brand);font-size:0.9rem;font-weight:700;color:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:6px;">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="20 6 9 17 4 12"/></svg> Link Elder
      </button>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script>
let qrStream = null, qrInterval = null, scannedCode = null;

function openQrScanner() {
  document.getElementById('qrScanModal').style.display = 'flex';
  document.getElementById('qrStatus').textContent = 'Point camera at the elder\'s QR code';
  navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
    .then(function(stream) {
      qrStream = stream;
      const video = document.getElementById('qrVideo');
      video.srcObject = stream;
      video.play();
      qrInterval = setInterval(scanFrame, 300);
    })
    .catch(function() {
      document.getElementById('qrStatus').textContent = 'Camera access denied. Please enter the code manually.';
    });
}

function scanFrame() {
  const video = document.getElementById('qrVideo');
  const canvas = document.getElementById('qrCanvas');
  if (video.readyState !== video.HAVE_ENOUGH_DATA) return;
  canvas.width  = video.videoWidth;
  canvas.height = video.videoHeight;
  const ctx = canvas.getContext('2d');
  ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
  const imageData = ctx.getImageData(0, 0, canvas.width, canvas.height);
  const code = jsQR(imageData.data, imageData.width, imageData.height);
  if (code && code.data.toUpperCase().startsWith('WB-')) {
    closeQrScanner();
    lookupElder(code.data.toUpperCase());
  }
}

function closeQrScanner() {
  clearInterval(qrInterval);
  if (qrStream) { qrStream.getTracks().forEach(t => t.stop()); qrStream = null; }
  document.getElementById('qrScanModal').style.display = 'none';
}

function lookupElder(code) {
  fetch('index.php?page=api&action=elder_lookup&code=' + encodeURIComponent(code))
    .then(r => r.json())
    .then(data => {
      if (!data.found) { showToast('error', 'No elder found with that QR code.'); return; }
      scannedCode = data.code;
      // Fill confirm modal
      document.getElementById('qcName').textContent    = data.name || '—';
      document.getElementById('qcCode').textContent    = data.code || '—';
      document.getElementById('qcPhone').textContent   = data.phone || '—';
      document.getElementById('qcBlood').textContent   = data.blood_type || '—';
      document.getElementById('qcAllergy').textContent = data.allergies || '—';
      const av = document.getElementById('qcAvatar');
      if (data.photo) {
        av.innerHTML = `<img src="${data.photo}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);">`;
      } else {
        av.innerHTML = `<div style="width:60px;height:60px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--bee-d)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>`;
      }
      document.getElementById('qrConfirmModal').style.display = 'flex';
    })
    .catch(() => showToast('error', 'Failed to look up elder.'));
}

function dismissQrConfirm() {
  document.getElementById('qrConfirmModal').style.display = 'none';
  scannedCode = null;
}

function confirmQrLink() {
  if (!scannedCode) return;
  document.getElementById('pairingCodeInput').value = scannedCode;
  document.getElementById('qrConfirmModal').style.display = 'none';
  document.getElementById('linkElderForm').submit();
}

document.getElementById('qrScanModal').addEventListener('click', function(e) { if (e.target === this) closeQrScanner(); });
document.getElementById('qrConfirmModal').addEventListener('click', function(e) { if (e.target === this) dismissQrConfirm(); });
</script>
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
