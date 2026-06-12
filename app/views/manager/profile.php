<?php $pageTitle = 'Profile'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'profile'; $managerName = htmlspecialchars($manager['name'] ?? $_SESSION['user_name']); ?>
<?php
  $setupSecret = $twofa_setup_secret ?? null;
  $qrDataUri   = null;
  if ($setupSecret) {
      $google2fa = new \PragmaRX\Google2FA\Google2FA();
      $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode(
          (new \BaconQrCode\Writer(new \BaconQrCode\Renderer\ImageRenderer(
              new \BaconQrCode\Renderer\RendererStyle\RendererStyle(190),
              new \BaconQrCode\Renderer\Image\SvgImageBackEnd()
          )))->writeString($google2fa->getQRCodeUrl('WarmBee', $manager['email'] ?? 'user', $setupSecret))
      );
  }
?>
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active">

        <div class="page-title-bar"><div class="h2">Profile</div></div>

        <!-- Profile Banner -->
        <div class="elder-banner" style="margin-bottom:20px;flex-direction:row;justify-content:flex-start;align-items:center;text-align:left;padding:22px 24px;gap:18px;">
          <div style="position:relative;flex-shrink:0;cursor:pointer;" onclick="document.getElementById('editPersonalModal').classList.remove('hidden')" title="Click to edit profile">
            <?php if (!empty($manager['cm_PhotoURL'])): ?>
              <img id="mgrHeaderAvatar" src="<?= htmlspecialchars($manager['cm_PhotoURL']) ?>" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:block;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php else: ?>
              <div id="mgrHeaderInitials" style="width:68px;height:68px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.5);display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:900;color:#fff;">
                <?= strtoupper(substr($manager['first_name'] ?? 'M', 0, 1) . substr($manager['last_name'] ?? '', 0, 1)) ?>
              </div>
              <img id="mgrHeaderAvatar" src="" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:none;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php endif; ?>
            <div style="position:absolute;bottom:0;right:0;width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,0.9);border:2px solid rgba(255,255,255,0.6);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,0.15);">
              <svg class="icon icon-sm" style="color:var(--brand);width:12px;height:12px;"><use href="#icon-camera"/></svg>
            </div>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:1.25rem;font-weight:900;color:#fff;letter-spacing:-0.3px;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $managerName ?></div>
            <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;border:1px solid rgba(255,255,255,0.35);font-size:0.72rem;padding:3px 10px;">Caregiver</span>
          </div>
          <button type="button" class="btn btn-icon-hover" onclick="document.getElementById('editPersonalModal').classList.remove('hidden')"
            style="--btn-bg:rgba(255,255,255,0.15);--btn-color:#fff;border:1.5px solid rgba(255,255,255,0.35);backdrop-filter:blur(4px);position:relative;z-index:2;">
            <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
          </button>
        </div>

        <!-- Full-width grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;align-items:stretch;">

          <!-- Personal Info -->
          <div class="card">
            <div class="card-header">
              <span class="card-header-title">Personal Information</span>
            </div>
            <div style="padding:14px 20px;display:flex;flex-direction:column;gap:0;">
              <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                <div class="tiny text-muted fw-700" style="min-width:100px;">First Name</div>
                <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($manager['first_name'] ?? '—') ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                <div class="tiny text-muted fw-700" style="min-width:100px;">Middle Name</div>
                <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($manager['middle_name'] ?? $manager['cm_MiddleName'] ?? '') ?: '—' ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                <div class="tiny text-muted fw-700" style="min-width:100px;">Last Name</div>
                <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($manager['last_name'] ?? '—') ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                <div class="tiny text-muted fw-700" style="min-width:100px;">Email</div>
                <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($manager['email'] ?? '—') ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                <div class="tiny text-muted fw-700" style="min-width:100px;">Phone</div>
                <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($manager['phone'] ?? '—') ?: '—' ?></div>
              </div>
              <div style="display:flex;align-items:center;gap:12px;padding:9px 0;">
                <div class="tiny text-muted fw-700" style="min-width:100px;">Joined</div>
                <div class="small fw-700" style="color:var(--ink);flex:1;"><?= !empty($manager['cm_DateAdded']) ? date('F j, Y', strtotime($manager['cm_DateAdded'])) : '—' ?></div>
              </div>
            </div>
          </div>

          <!-- Linked Elders -->
          <div class="card" style="display:flex;flex-direction:column;">
            <div class="card-header">
              <span class="card-header-title">Linked Elder<?= count($all_elders) > 1 ? 's' : '' ?></span>
              <span class="badge badge-brand"><?= count($all_elders) ?></span>
            </div>
            <div style="padding:16px 20px;">
              <?php if (!empty($all_elders)): ?>
              <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;">
                <?php foreach ($all_elders as $e): ?>
                <div style="display:flex;align-items:center;gap:12px;background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:10px 14px;">
                  <div style="width:36px;height:36px;border-radius:50%;background:var(--bee-ll);border:2px solid var(--bee);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:900;font-size:0.85rem;color:var(--bee-d);"><?= strtoupper(substr($e['name'] ?? '?', 0, 1)) ?></div>
                  <div style="flex:1;min-width:0;"><div class="small fw-800" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($e['name']) ?></div><span class="badge badge-brand" style="font-size:0.58rem;margin-top:2px;display:inline-flex;">Active</span></div>
                  <form method="POST" action="index.php?page=manager&tab=profile" onsubmit="event.preventDefault(); showConfirmModal('Unlink Account', 'Unlink <?= htmlspecialchars(addslashes($e['name'])) ?>?', () => this.submit());" style="margin:0;">
                    <input type="hidden" name="_action" value="unlink_elder"><input type="hidden" name="unlink_elder_id" value="<?= $e['user_id'] ?? $e['id'] ?? 0 ?>">
                    <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);"><svg class="icon icon-sm"><use href="#icon-unlink"/></svg><span>Unlink</span></button>
                  </form>
                </div>
                <?php endforeach; ?>
              </div>
              <?php else: ?>
              <div style="text-align:center;padding:16px 0;margin-bottom:16px;">
                <svg class="icon icon-lg" style="color:var(--muted-2);margin-bottom:6px;"><use href="#icon-link"/></svg>
                <div class="small text-muted">No elder linked yet.</div>
              </div>
              <?php endif; ?>
              <div style="border-top:1.5px solid var(--rule);padding-top:14px;">
                <form method="POST" action="index.php?page=manager&tab=profile" id="linkElderForm">
                  <input type="hidden" name="_action" value="link_elder">
                  <div style="display:flex;gap:8px;margin-bottom:10px;">
                    <input class="form-control" type="text" name="pairing_code" id="pairingCodeInput" placeholder="WB-XXXXXX" required style="font-family:'DM Mono',monospace;text-transform:uppercase;letter-spacing:2px;font-weight:700;flex:1;">
                    <button type="button" class="btn btn-ghost" onclick="openQrScanner()" style="flex-shrink:0;"><svg class="icon icon-sm"><use href="#icon-camera"/></svg></button>
                  </div>
                  <button type="submit" class="btn btn-brand" style="width:100%;"><svg class="icon icon-sm"><use href="#icon-link"/></svg> Link Elder</button>
                </form>
              </div>
            </div>
          </div>

        </div>

    </div>
  </div>
</div>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<form id="removePhotoFormMgr" method="POST" action="index.php?page=manager&tab=profile" style="display:none;"><input type="hidden" name="_action" value="remove_photo"></form>

<!-- 2FA Modal -->
<div id="twoFaModal" style="display:none;position:fixed;inset:0;z-index:10002;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:20px;max-width:420px;width:100%;box-shadow:0 24px 60px rgba(0,0,0,0.2);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
      <div style="display:flex;align-items:center;gap:10px;">
        <div style="width:28px;height:28px;border-radius:8px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-shield"/></svg></div>
        <div style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Set Up Login Verification</div>
      </div>
      <button onclick="close2faModal()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div style="padding:20px 24px;">
      <div style="font-size:0.82rem;color:var(--muted);margin-bottom:16px;">Scan the QR code with your authenticator app</div>
    <?php if (!empty($setupSecret) && !empty($qrDataUri)): ?>
    <div style="text-align:center;margin-bottom:18px;">
      <div style="display:inline-block;padding:10px;background:#fff;border-radius:12px;border:2px solid var(--rule);box-shadow:0 2px 8px rgba(0,0,0,0.06);"><img src="<?= $qrDataUri ?>" width="190" height="190" alt="2FA QR Code" style="display:block;"></div>
      <div style="margin-top:10px;font-size:0.72rem;color:var(--muted);">Can't scan? Enter this key manually:</div>
      <div style="font-family:'DM Mono',monospace;font-size:0.78rem;font-weight:700;color:var(--ink);letter-spacing:2px;margin-top:4px;word-break:break-all;padding:0 8px;"><?= htmlspecialchars(chunk_split($setupSecret, 4, ' ')) ?></div>
    </div>
    <form method="POST" action="index.php?page=manager&tab=profile" id="twoFaConfirmForm">
      <input type="hidden" name="_action" value="2fa_confirm">
      <label class="form-label">Enter the 6-digit code to confirm</label>
      <input class="form-control" type="text" name="otp" id="twoFaOtpInput" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="text-align:center;font-size:1.4rem;font-family:'DM Mono',monospace;letter-spacing:6px;font-weight:700;">
      <div style="display:flex;gap:10px;margin-top:16px;">
        <button type="button" class="btn btn-ghost" style="flex:1;" onclick="cancel2faSetup()">Cancel</button>
        <button type="submit" class="btn btn-brand" style="flex:2;">Confirm &amp; Turn On</button>
      </div>
    </form>
    <form method="POST" action="index.php?page=manager&tab=profile" id="twoFaCancelForm" style="display:none;">
      <input type="hidden" name="_action" value="2fa_disable">
    </form>
    <?php else: ?>
    <div style="text-align:center;padding:8px 0 16px;"><div style="font-size:0.88rem;color:var(--muted);margin-bottom:16px;">Click below to generate your QR code.</div>
    <form method="POST" action="index.php?page=manager&tab=profile"><input type="hidden" name="_action" value="2fa_setup"><button type="submit" class="btn btn-brand" style="width:100%;">Generate QR Code</button></form></div>
    <?php endif; ?>
    </div>
  </div>
</div>

<!-- QR Scanner Modal -->
<div id="qrScanModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:20px;max-width:380px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,0.3);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
      <div style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Scan Elder's QR Code</div>
      <button onclick="closeQrScanner()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div style="padding:16px;text-align:center;">
      <div id="qrReaderContainer" style="width:100%;border-radius:12px;overflow:hidden;margin-bottom:14px;min-height:280px;background:#000;"></div>
      <div id="qrStatus" style="font-size:0.85rem;color:var(--muted);font-weight:600;">Initializing camera...</div>
      <div style="display:flex;gap:8px;margin-top:12px;">
        <button onclick="importQrPhoto()" class="btn btn-ghost btn-sm" style="flex:1;">
          <svg class="icon icon-sm"><use href="#icon-camera"/></svg> Import Photo
        </button>
        <button onclick="manualCodeEntry()" class="btn btn-ghost btn-sm" style="flex:1;">
          <svg class="icon icon-sm"><use href="#icon-edit"/></svg> Enter Code
        </button>
      </div>
      <input type="file" id="qrPhotoInput" accept="image/*" style="display:none;" onchange="scanQrFromFile(this)">
    </div>
  </div>
</div>

<!-- QR Confirm Modal -->
<div id="qrConfirmModal" style="display:none;position:fixed;inset:0;z-index:10001;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:20px;max-width:380px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,0.25);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
      <div style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Link this Elder?</div>
      <button onclick="dismissQrConfirm()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div style="padding:16px 20px;">
      <div style="display:flex;align-items:center;gap:14px;margin-bottom:16px;"><div id="qcAvatar"></div><div><div id="qcName" style="font-size:1.05rem;font-weight:900;color:var(--ink);"></div><div id="qcCode" style="font-size:0.78rem;color:var(--muted);font-family:'DM Mono',monospace;font-weight:700;margin-top:3px;"></div></div></div>
      <div style="border:1.5px solid var(--rule);border-radius:var(--r-lg);overflow:hidden;">
        <div style="display:flex;gap:10px;padding:10px 14px;border-bottom:1.5px solid var(--rule);"><span class="tiny fw-700 text-muted" style="min-width:80px;">Phone</span><span id="qcPhone" class="small fw-700" style="color:var(--ink);"></span></div>
        <div style="display:flex;gap:10px;padding:10px 14px;border-bottom:1.5px solid var(--rule);"><span class="tiny fw-700 text-muted" style="min-width:80px;">Blood Type</span><span id="qcBlood" class="small fw-700" style="color:var(--ink);"></span></div>
        <div style="display:flex;gap:10px;padding:10px 14px;"><span class="tiny fw-700 text-muted" style="min-width:80px;">Allergies</span><span id="qcAllergy" class="small fw-700" style="color:var(--ink);"></span></div>
      </div>
    </div>
    <div style="padding:14px 20px;border-top:1.5px solid var(--rule);display:flex;gap:10px;justify-content:flex-end;">
      <button onclick="dismissQrConfirm()" class="btn btn-ghost">Cancel</button>
      <button onclick="confirmQrLink()" class="btn btn-brand">Link Elder</button>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/logout_modal.php'; ?>

<!-- Edit Personal Info Modal -->
<div class="overlay hidden" id="editPersonalModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Personal Information</span>
      <button class="modal-close" onclick="document.getElementById('editPersonalModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=profile" enctype="multipart/form-data" data-guard>
      <input type="hidden" name="_action" value="update">
      <div class="modal-body">
        <!-- Photo upload -->
        <div class="form-group" style="text-align:center;">
          <label class="form-label">Photo</label>
          <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
            <div style="position:relative;width:96px;height:96px;">
              <img id="mgrPhotoPreview" src="<?= htmlspecialchars($manager['cm_PhotoURL'] ?? '') ?>" style="width:96px;height:96px;border-radius:50%;object-fit:cover;display:<?= !empty($manager['cm_PhotoURL']) ? 'block' : 'none' ?>;border:2px solid var(--brand-l);cursor:pointer;" onclick="document.getElementById('mgrPhotoInput').click()">
              <label id="mgrPhotoPlaceholder" style="width:96px;height:96px;border-radius:50%;background:var(--canvas-2);display:<?= empty($manager['cm_PhotoURL']) ? 'flex' : 'none' ?>;align-items:center;justify-content:center;color:var(--muted);border:2px dashed var(--rule-2);cursor:pointer;" for="mgrPhotoInput">
                <svg class="icon" style="width:28px;height:28px;"><use href="#icon-camera"/></svg>
              </label>
              <button type="button" id="mgrPhotoRemoveBtn" style="display:<?= !empty($manager['cm_PhotoURL']) ? 'flex' : 'none' ?>;position:absolute;top:2px;right:2px;width:22px;height:22px;border-radius:50%;background:var(--red);color:#fff;border:2px solid var(--surface);align-items:center;justify-content:center;cursor:pointer;padding:0;box-shadow:0 2px 6px rgba(0,0,0,0.2);transition:transform 0.15s,box-shadow 0.15s;" onmouseenter="this.style.transform='scale(1.3)';this.style.boxShadow='0 4px 12px rgba(239,68,68,0.4)'" onmouseleave="this.style.transform='scale(1)';this.style.boxShadow='0 2px 6px rgba(0,0,0,0.2)'" onclick="event.stopPropagation();showConfirmModal('Remove Photo','Remove your profile photo?',function(){document.getElementById('removePhotoFormMgr').submit();})">
                <svg style="width:10px;height:10px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </button>
              <input type="file" name="profile_photo" accept="image/*" id="mgrPhotoInput" style="display:none;" onchange="(function(el){if(!el.files||!el.files[0])return;var r=new FileReader();r.onload=function(e){var p=document.getElementById('mgrPhotoPreview');var h=document.getElementById('mgrPhotoPlaceholder');var x=document.getElementById('mgrPhotoRemoveBtn');p.src=e.target.result;p.style.display='block';h.style.display='none';x.style.display='flex';};r.readAsDataURL(el.files[0]);})(this)">
            </div>
          </div>
        </div>

        <div style="height:1px;background:var(--rule);margin:4px 0 20px;"></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group"><label class="form-label">First Name <span class="req">*</span></label><input class="form-control" name="first_name" value="<?= htmlspecialchars($manager['first_name'] ?? '') ?>" required></div>
          <div class="form-group"><label class="form-label">Last Name <span class="req">*</span></label><input class="form-control" name="last_name" value="<?= htmlspecialchars($manager['last_name'] ?? '') ?>" required></div>
        </div>
        <div class="form-group"><label class="form-label">Middle Name</label><input class="form-control" name="middle_name" value="<?= htmlspecialchars($manager['middle_name'] ?? $manager['cm_MiddleName'] ?? '') ?>" placeholder="Optional"></div>
        <div class="form-group"><label class="form-label">Email Address <span class="req">*</span></label><input class="form-control" type="email" name="email" value="<?= htmlspecialchars($manager['email'] ?? '') ?>" required></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Phone Number</label><input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($manager['phone'] ?? '') ?>" placeholder="e.g. 09XX-XXX-XXXX"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editPersonalModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
var html5QrScanner = null, scannedCode = null;

function loadQrLibrary(callback) {
  if (typeof Html5Qrcode !== 'undefined') { callback(); return; }
  var script = document.createElement('script');
  script.src = 'https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js';
  script.onload = callback;
  script.onerror = function() {
    showToast('error', 'QR scanner library failed to load. Please check your internet connection.');
  };
  document.head.appendChild(script);
}

function openQrScanner() {
  document.getElementById('qrScanModal').style.display = 'flex';
  document.getElementById('qrStatus').textContent = 'Loading scanner...';

  loadQrLibrary(function() {
    document.getElementById('qrStatus').textContent = 'Initializing camera...';

    var container = document.getElementById('qrReaderContainer');
    if (html5QrScanner) {
      try { html5QrScanner.stop(); } catch(e) {}
      html5QrScanner = null;
    }
    container.innerHTML = '';

    try {
      html5QrScanner = new Html5Qrcode('qrReaderContainer');
      html5QrScanner.start(
        { facingMode: 'environment' },
        { fps: 10, qrbox: { width: 200, height: 200 } },
        function(decodedText) {
          processQrResult(decodedText.trim());
        },
        function() {}
      ).then(function() {
        document.getElementById('qrStatus').textContent = "Point camera at the elder's QR code";
      }).catch(function(err) {
        var msg = String(err);
        if (msg.indexOf('NotAllowedError') !== -1) {
          document.getElementById('qrStatus').textContent = 'Camera permission denied. Please allow camera access.';
        } else if (msg.indexOf('NotFoundError') !== -1) {
          document.getElementById('qrStatus').textContent = 'No camera found on this device.';
        } else {
          document.getElementById('qrStatus').textContent = 'Camera error. Try "Enter code manually" below.';
        }
      });
    } catch(e) {
      document.getElementById('qrStatus').textContent = 'Scanner error: ' + e.message;
    }
  });
}

function processQrResult(raw) {
  var pairingCode = null;
  if (raw.toUpperCase().startsWith('WB-')) {
    pairingCode = raw.toUpperCase();
  } else {
    try {
      var url = new URL(raw);
      var param = url.searchParams.get('code');
      if (param && param.toUpperCase().startsWith('WB-')) {
        pairingCode = param.toUpperCase();
      }
    } catch (_) {}
  }
  if (pairingCode) {
    closeQrScanner();
    lookupElder(pairingCode);
  }
}

function manualCodeEntry() {
  closeQrScanner();
  var code = prompt('Enter the pairing code (e.g., WB-MS1234):');
  if (code && code.trim()) {
    lookupElder(code.trim().toUpperCase());
  }
}

function closeQrScanner() {
  if (html5QrScanner) {
    try {
      html5QrScanner.stop().catch(function() {});
    } catch(e) {}
    html5QrScanner = null;
  }
  var modal = document.getElementById('qrScanModal');
  if (modal) modal.style.display = 'none';
  // Clear the container to remove any leftover video elements
  var container = document.getElementById('qrReaderContainer');
  if (container) setTimeout(function() { container.innerHTML = ''; }, 300);
}

function lookupElder(code) {
  fetch('index.php?page=api&action=elder_lookup&code=' + encodeURIComponent(code))
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (!data.found) { showToast('error', 'No elder found with that code.'); return; }
      scannedCode = data.code;
      document.getElementById('qcName').textContent    = data.name       || '—';
      document.getElementById('qcCode').textContent    = data.code       || '—';
      document.getElementById('qcPhone').textContent   = data.phone      || '—';
      document.getElementById('qcBlood').textContent   = data.blood_type || '—';
      document.getElementById('qcAllergy').textContent = data.allergies  || '—';
      var av = document.getElementById('qcAvatar');
      if (data.photo) {
        av.innerHTML = '<img src="' + data.photo + '" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);">';
      } else {
        av.innerHTML = '<div style="width:60px;height:60px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--bee-d)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>';
      }
      document.getElementById('qrConfirmModal').style.display = 'flex';
    }).catch(function() { showToast('error', 'Failed to look up elder.'); });
}

function dismissQrConfirm() { document.getElementById('qrConfirmModal').style.display = 'none'; scannedCode = null; }
function confirmQrLink() {
  if (!scannedCode) return;
  document.getElementById('pairingCodeInput').value = scannedCode;
  document.getElementById('qrConfirmModal').style.display = 'none';
  document.getElementById('linkElderForm').submit();
}

var qrScanEl = document.getElementById('qrScanModal');
var qrConfirmEl = document.getElementById('qrConfirmModal');
if (qrScanEl) qrScanEl.addEventListener('click', function(e) { if (e.target === this) closeQrScanner(); });
if (qrConfirmEl) qrConfirmEl.addEventListener('click', function(e) { if (e.target === this) dismissQrConfirm(); });

function importQrPhoto() {
  document.getElementById('qrPhotoInput').click();
}

function scanQrFromFile(input) {
  if (!input.files || !input.files[0]) return;
  loadQrLibrary(function() {
    var scanner = new Html5Qrcode('qrReaderContainer');
    scanner.scanFile(input.files[0], true)
      .then(function(decodedText) {
        processQrResult(decodedText.trim());
      })
      .catch(function() {
        showToast('error', 'No QR code found in the image. Try another photo.');
      });
    input.value = '';
  });
}

function open2faModal()  { var m = document.getElementById('twoFaModal'); if (m) m.style.display = 'flex'; }
function close2faModal() { var m = document.getElementById('twoFaModal'); if (m) m.style.display = 'none'; }
function cancel2faSetup() { var f = document.getElementById('twoFaCancelForm'); if (f) f.submit(); }
var twoFaModalEl = document.getElementById('twoFaModal');
if (twoFaModalEl) twoFaModalEl.addEventListener('click', function(e) { if (e.target === this) close2faModal(); });
<?php if (!empty($setupSecret) && !empty($qrDataUri)): ?>document.addEventListener('DOMContentLoaded', open2faModal);<?php endif; ?>

const otpIn = document.getElementById('twoFaOtpInput');
if (otpIn) otpIn.addEventListener('input', function() { this.value = this.value.replace(/\D/g, '').slice(0, 6); });

function togglePw(id, btn) {
  const input = document.getElementById(id);
  const icon  = btn.querySelector('use');
  if (!input || !icon) return;
  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  icon.setAttribute('href', isHidden ? '#icon-eye-off' : '#icon-eye');
}
</script>
</body></html>