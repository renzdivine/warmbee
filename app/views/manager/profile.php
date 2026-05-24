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

        <!-- Profile Hero Banner -->
        <div class="elder-banner" style="margin-bottom:20px;flex-direction:row;justify-content:flex-start;align-items:center;text-align:left;padding:24px 28px;gap:20px;">
          <!-- Avatar (clickable) -->
          <div style="position:relative;flex-shrink:0;cursor:pointer;" onclick="document.getElementById('editPersonalModal').classList.remove('hidden')" title="Click to edit profile">
            <?php if (!empty($manager['cm_PhotoURL'])): ?>
              <img id="mgrHeaderAvatar" src="<?= htmlspecialchars($manager['cm_PhotoURL']) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:block;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php else: ?>
              <div id="mgrHeaderInitials" style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.5);display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:900;color:#fff;">
                <?= strtoupper(substr($manager['first_name'] ?? 'M', 0, 1) . substr($manager['last_name'] ?? '', 0, 1)) ?>
              </div>
              <img id="mgrHeaderAvatar" src="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:none;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php endif; ?>
            <div style="position:absolute;bottom:0;right:0;width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,0.9);border:2px solid rgba(255,255,255,0.6);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,0.15);">
              <svg class="icon icon-sm" style="color:var(--brand);width:13px;height:13px;"><use href="#icon-camera"/></svg>
            </div>
          </div>
          <!-- Name + meta -->
          <div style="flex:1;min-width:0;">
            <div style="font-size:1.4rem;font-weight:900;color:#fff;letter-spacing:-0.3px;margin-bottom:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $managerName ?></div>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
              <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;border:1px solid rgba(255,255,255,0.35);">Caregiver</span>
              <?php if (!empty($manager['cm_DateAdded'])): ?>
              <span style="font-size:0.75rem;color:rgba(255,255,255,0.65);font-weight:600;">Member since <?= date('F Y', strtotime($manager['cm_DateAdded'])) ?></span>
              <?php endif; ?>
            </div>
          </div>
          <button type="button" class="btn btn-sm" onclick="document.getElementById('editPersonalModal').classList.remove('hidden')"
            style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.35);color:#fff;flex-shrink:0;font-size:0.8rem;font-weight:700;backdrop-filter:blur(4px);position:relative;z-index:2;">
            <svg class="icon icon-sm"><use href="#icon-edit"/></svg> Edit Profile
          </button>
        </div>

        <!-- 2×2 grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">

          <!-- TOP-LEFT: Personal Info -->
          <div class="card card-p">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
              <div style="width:34px;height:34px;border-radius:10px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-user"/></svg></div>
              <div style="flex:1;"><div class="small fw-800">Personal Information</div><div class="tiny text-muted">Your name, email, and phone</div></div>
            </div>
            <div style="display:flex;flex-direction:column;gap:12px;">
              <div style="display:flex;gap:12px;">
                <div style="flex:1;"><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">First Name</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($manager['first_name'] ?? '—') ?></div></div>
                <div style="flex:1;"><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Last Name</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($manager['last_name'] ?? '—') ?></div></div>
              </div>
              <div><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Email Address</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($manager['email'] ?? '—') ?></div></div>
              <div><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Phone Number</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($manager['phone'] ?? '—') ?: '—' ?></div></div>
            </div>
          </div>

          <!-- TOP-RIGHT: Linked Elders -->
          <div class="card card-p">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
              <div style="width:34px;height:34px;border-radius:10px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--bee-d);"><use href="#icon-link"/></svg></div>
              <div style="flex:1;min-width:0;"><div class="small fw-800">Linked Elder<?= count($all_elders) > 1 ? 's' : '' ?></div><div class="tiny text-muted">Connected elder profiles</div></div>
            </div>
            <?php if (!empty($all_elders)): ?>
            <div style="display:flex;flex-direction:column;gap:10px;margin-bottom:16px;">
              <?php foreach ($all_elders as $e): ?>
              <div style="display:flex;align-items:center;gap:12px;background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:10px 14px;">
                <div style="width:38px;height:38px;border-radius:50%;background:var(--bee-ll);border:2px solid var(--bee);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:900;font-size:0.9rem;color:var(--bee-d);"><?= strtoupper(substr($e['name'] ?? '?', 0, 1)) ?></div>
                <div style="flex:1;min-width:0;"><div class="small fw-800" style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= htmlspecialchars($e['name']) ?></div><span class="badge badge-brand" style="font-size:0.6rem;margin-top:3px;display:inline-flex;">Active Link</span></div>
                <form method="POST" action="index.php?page=manager&tab=profile" onsubmit="event.preventDefault(); showConfirmModal('Unlink Account', 'Unlink <?= htmlspecialchars(addslashes($e['name'])) ?>?', () => this.submit());" style="margin:0;">
                  <input type="hidden" name="_action" value="unlink_elder"><input type="hidden" name="unlink_elder_id" value="<?= $e['user_id'] ?? $e['id'] ?? 0 ?>">
                  <button type="submit" class="btn btn-icon-hover btn-sm" style="--btn-bg:var(--red-l);--btn-color:var(--red);"><svg class="icon icon-sm"><use href="#icon-unlink"/></svg><span>Unlink</span></button>
                </form>
              </div>
              <?php endforeach; ?>
            </div>
            <?php else: ?>
            <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:14px 16px;margin-bottom:16px;text-align:center;">
              <svg class="icon icon-lg" style="color:var(--muted-2);margin-bottom:6px;"><use href="#icon-link"/></svg>
              <div class="small text-muted">No elder account linked yet.</div>
            </div>
            <?php endif; ?>
            <div style="border-top:1.5px solid var(--rule);padding-top:14px;">
              <div class="tiny text-muted fw-700" style="text-align:center;text-transform:uppercase;letter-spacing:0.5px;margin-bottom:10px;">Link Another Elder</div>
              <form method="POST" action="index.php?page=manager&tab=profile" id="linkElderForm">
                <input type="hidden" name="_action" value="link_elder">
                <div style="display:flex;gap:8px;margin-bottom:10px;">
                  <input class="form-control" type="text" name="pairing_code" id="pairingCodeInput" placeholder="WB-XXXXXX" required style="font-family:'DM Mono',monospace;text-transform:uppercase;letter-spacing:2px;font-weight:700;flex:1;">
                  <button type="button" class="btn btn-ghost" onclick="openQrScanner()" style="flex-shrink:0;"><svg class="icon icon-sm"><use href="#icon-camera"/></svg> Scan QR</button>
                </div>
                <button type="submit" class="btn btn-brand" style="width:100%;"><svg class="icon icon-sm"><use href="#icon-link"/></svg> Connect Account</button>
              </form>
            </div>
          </div>

          <!-- BOTTOM-LEFT: Change Password -->
          <div class="card card-p">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
              <div style="width:34px;height:34px;border-radius:10px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--red);"><use href="#icon-lock"/></svg></div>
              <div><div class="small fw-800">Change Password</div><div class="tiny text-muted">Update your login credentials</div></div>
            </div>
            <form method="POST" action="index.php?page=manager&tab=profile" data-guard>
              <input type="hidden" name="_action" value="change_password">
              <div class="form-group"><label class="form-label">Current Password <span class="req">*</span></label>
                <div style="position:relative;"><input class="form-control" type="password" name="current_password" id="pw_current" placeholder="Your current password" required style="padding-right:42px;">
                  <button type="button" onclick="togglePw('pw_current',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;"><svg class="icon icon-sm"><use href="#icon-eye"/></svg></button>
                </div>
              </div>
              <div class="form-group"><label class="form-label">New Password <span class="req">*</span></label>
                <div style="position:relative;"><input class="form-control" type="password" name="new_password" id="pw_new" placeholder="At least 8 characters" minlength="8" required style="padding-right:42px;">
                  <button type="button" onclick="togglePw('pw_new',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;"><svg class="icon icon-sm"><use href="#icon-eye"/></svg></button>
                </div>
              </div>
              <div class="form-group" style="margin-bottom:16px;"><label class="form-label">Confirm New Password <span class="req">*</span></label>
                <div style="position:relative;"><input class="form-control" type="password" name="confirm_password" id="pw_confirm" placeholder="Repeat new password" required style="padding-right:42px;">
                  <button type="button" onclick="togglePw('pw_confirm',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;"><svg class="icon icon-sm"><use href="#icon-eye"/></svg></button>
                </div>
              </div>
              <button type="submit" class="btn btn-brand" style="width:100%;">Update Password</button>
            </form>
          </div>

          <!-- BOTTOM-RIGHT: Login Verification (2FA) -->
          <?php
            $google2fa = new \PragmaRX\Google2FA\Google2FA();
            $appName = 'WarmBee'; $userEmail = htmlspecialchars($manager['email'] ?? '');
            $setupSecret = $twofa_setup_secret ?? null; $qrDataUri = null;
            if ($setupSecret) {
                $otpAuthUrl = $google2fa->getQRCodeUrl($appName, $userEmail, $setupSecret);
                $renderer = new \BaconQrCode\Renderer\ImageRenderer(new \BaconQrCode\Renderer\RendererStyle\RendererStyle(200), new \BaconQrCode\Renderer\Image\SvgImageBackEnd());
                $writer = new \BaconQrCode\Writer($renderer);
                $qrSvg = $writer->writeString($otpAuthUrl);
                $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);
            }
          ?>
          <div class="card card-p">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
              <div style="width:34px;height:34px;border-radius:10px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-shield"/></svg></div>
              <div style="flex:1;min-width:0;"><div class="small fw-800">Login Verification</div><div class="tiny text-muted">Two-factor authentication (2FA)</div></div>
              <?php if ($twofa_enabled): ?><span class="badge badge-brand" style="font-size:0.65rem;flex-shrink:0;">On</span><?php else: ?><span class="badge badge-neutral" style="font-size:0.65rem;flex-shrink:0;">Off</span><?php endif; ?>
            </div>
            <?php if ($twofa_enabled && !$setupSecret): ?>
            <div style="background:var(--brand-lll);border:1.5px solid var(--brand-l);border-radius:var(--r-lg);padding:12px 14px;margin-bottom:14px;display:flex;align-items:center;gap:10px;">
              <svg class="icon icon-sm" style="color:var(--brand);flex-shrink:0;"><use href="#icon-shield"/></svg>
              <div><div class="tiny fw-800" style="color:var(--brand-dd);">Login verification is active.</div><div class="tiny text-muted" style="margin-top:2px;">A 6-digit code from your authenticator app is required on every login.</div></div>
            </div>
            <form method="POST" action="index.php?page=manager&tab=profile" onsubmit="event.preventDefault(); showConfirmModal('Turn Off Login Verification','This will remove the extra login step. Are you sure?', () => this.submit());">
              <input type="hidden" name="_action" value="2fa_disable"><button type="submit" class="btn btn-sm btn-ghost" style="width:100%;color:var(--red);border-color:var(--red-l);">Turn Off</button>
            </form>
            <?php elseif ($setupSecret && $qrDataUri): ?>
            <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:12px 14px;margin-bottom:14px;"><div class="tiny text-muted">Set up your authenticator app to add an extra layer of security.</div></div>
            <button type="button" class="btn btn-brand" style="width:100%;" onclick="open2faModal()"><svg class="icon icon-sm"><use href="#icon-shield"/></svg> Complete Setup</button>
            <?php else: ?>
            <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:12px 14px;margin-bottom:12px;display:flex;align-items:center;gap:10px;">
              <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-shield"/></svg>
              <div class="tiny text-muted" style="line-height:1.5;">Require a 6-digit code from your authenticator app every time you log in. Works with Google Authenticator, Authy &amp; more.</div>
            </div>
            <form method="POST" action="index.php?page=manager&tab=profile"><input type="hidden" name="_action" value="2fa_setup"><button type="submit" class="btn btn-brand" style="width:100%;"><svg class="icon icon-sm"><use href="#icon-shield"/></svg> Turn On Verification</button></form>
            <?php endif; ?>
          </div>

        </div><!-- end 2×2 grid -->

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
    <?php if ($setupSecret && $qrDataUri): ?>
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
  <div style="background:#fff;border-radius:20px;max-width:360px;width:100%;box-shadow:0 20px 60px rgba(0,0,0,0.3);animation:slideUpFade 0.2s ease;overflow:hidden;">
    <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
      <div style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Scan Elder's QR Code</div>
      <button onclick="closeQrScanner()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button>
    </div>
    <div style="padding:16px;text-align:center;">
      <div style="position:relative;border-radius:12px;overflow:hidden;background:#000;margin-bottom:14px;"><video id="qrVideo" style="width:100%;display:block;" autoplay playsinline></video><div style="position:absolute;inset:0;border:3px solid var(--brand);border-radius:12px;pointer-events:none;"></div></div>
      <div id="qrStatus" style="font-size:0.85rem;color:var(--muted);font-weight:600;">Point camera at the elder's QR code</div>
      <canvas id="qrCanvas" style="display:none;"></canvas>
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
        <div class="form-group" style="text-align:center;padding-bottom:16px;margin-bottom:4px;border-bottom:1.5px solid var(--rule);">
          <div style="position:relative;width:80px;margin:0 auto 10px;">
            <?php if (!empty($manager['cm_PhotoURL'])): ?>
              <img id="mgrPhotoPreview" src="<?= htmlspecialchars($manager['cm_PhotoURL']) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);display:block;">
            <?php else: ?>
              <div id="mgrPhotoPlaceholder" style="width:80px;height:80px;border-radius:50%;background:var(--brand-ll);border:3px solid var(--brand);display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:900;color:var(--brand);">
                <?= strtoupper(substr($manager['first_name'] ?? 'M', 0, 1) . substr($manager['last_name'] ?? '', 0, 1)) ?>
              </div>
              <img id="mgrPhotoPreview" src="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);display:none;">
            <?php endif; ?>
          </div>
          <div style="display:flex;gap:8px;justify-content:center;">
            <label class="btn btn-sm btn-ghost" style="cursor:pointer;">
              <svg class="icon icon-sm"><use href="#icon-camera"/></svg> Change Photo
              <input type="file" name="profile_photo" accept="image/*" id="mgrPhotoInput" style="display:none;" onchange="previewMgrPhoto(this)">
            </label>
            <?php if (!empty($manager['cm_PhotoURL'])): ?>
            <button type="button" class="btn btn-sm btn-ghost" style="color:var(--red);border-color:var(--red-l);" onclick="document.getElementById('editPersonalModal').classList.add('hidden');showConfirmModal('Remove Photo','Remove your profile photo?',function(){document.getElementById('removePhotoFormMgr').submit();})">
              <svg class="icon icon-sm"><use href="#icon-trash"/></svg> Remove
            </button>
            <?php endif; ?>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group"><label class="form-label">First Name <span class="req">*</span></label><input class="form-control" name="first_name" value="<?= htmlspecialchars($manager['first_name'] ?? '') ?>" required></div>
          <div class="form-group"><label class="form-label">Last Name <span class="req">*</span></label><input class="form-control" name="last_name" value="<?= htmlspecialchars($manager['last_name'] ?? '') ?>" required></div>
        </div>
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

<script src="https://cdn.jsdelivr.net/npm/jsqr@1.4.0/dist/jsQR.min.js"></script>
<script src="assets/js/app.js?v=<?= time() ?>"></script>
<script>
let qrStream = null, qrInterval = null, scannedCode = null;
function openQrScanner() {
  document.getElementById('qrScanModal').style.display = 'flex';
  document.getElementById('qrStatus').textContent = "Point camera at the elder's QR code";
  navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } }).then(function(s) {
    qrStream = s;
    const v = document.getElementById('qrVideo');
    v.srcObject = s; v.play();
    qrInterval = setInterval(scanFrame, 300);
  }).catch(function() {
    document.getElementById('qrStatus').textContent = 'Camera access denied. Please enter the code manually.';
  });
}
function scanFrame() {
  const v = document.getElementById('qrVideo'), c = document.getElementById('qrCanvas');
  if (v.readyState !== v.HAVE_ENOUGH_DATA) return;
  c.width = v.videoWidth; c.height = v.videoHeight;
  const ctx = c.getContext('2d'); ctx.drawImage(v, 0, 0, c.width, c.height);
  const img = ctx.getImageData(0, 0, c.width, c.height);
  const code = jsQR(img.data, img.width, img.height);
  if (!code || !code.data) return;
  const raw = code.data.trim();
  let pairingCode = null;
  // Handle both formats:
  // 1. Full URL: http://host/index.php?page=medical_id&code=WB-XXXXXX
  // 2. Plain code: WB-XXXXXX
  if (raw.toUpperCase().startsWith('WB-')) {
    pairingCode = raw.toUpperCase();
  } else {
    try {
      const url = new URL(raw);
      const param = url.searchParams.get('code');
      if (param && param.toUpperCase().startsWith('WB-')) {
        pairingCode = param.toUpperCase();
      }
    } catch (_) {}
  }
  if (pairingCode) { closeQrScanner(); lookupElder(pairingCode); }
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
      document.getElementById('qcName').textContent    = data.name       || '—';
      document.getElementById('qcCode').textContent    = data.code       || '—';
      document.getElementById('qcPhone').textContent   = data.phone      || '—';
      document.getElementById('qcBlood').textContent   = data.blood_type || '—';
      document.getElementById('qcAllergy').textContent = data.allergies  || '—';
      const av = document.getElementById('qcAvatar');
      if (data.photo) {
        av.innerHTML = `<img src="${data.photo}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:3px solid var(--brand);">`;
      } else {
        av.innerHTML = `<div style="width:60px;height:60px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="var(--bee-d)" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>`;
      }
      document.getElementById('qrConfirmModal').style.display = 'flex';
    }).catch(() => showToast('error', 'Failed to look up elder.'));
}
function dismissQrConfirm() { document.getElementById('qrConfirmModal').style.display = 'none'; scannedCode = null; }
function confirmQrLink() {
  if (!scannedCode) return;
  document.getElementById('pairingCodeInput').value = scannedCode;
  document.getElementById('qrConfirmModal').style.display = 'none';
  document.getElementById('linkElderForm').submit();
}
document.getElementById('qrScanModal').addEventListener('click',    function(e) { if (e.target === this) closeQrScanner(); });
document.getElementById('qrConfirmModal').addEventListener('click', function(e) { if (e.target === this) dismissQrConfirm(); });

function open2faModal()  { document.getElementById('twoFaModal').style.display = 'flex'; }
function close2faModal() { document.getElementById('twoFaModal').style.display = 'none'; }
function cancel2faSetup() { document.getElementById('twoFaCancelForm').submit(); }
document.getElementById('twoFaModal').addEventListener('click', function(e) { if (e.target === this) close2faModal(); });
<?php if ($setupSecret && $qrDataUri): ?>document.addEventListener('DOMContentLoaded', open2faModal);<?php endif; ?>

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
function previewMgrPhoto(input) {
  if (!input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    // Update modal preview
    const preview     = document.getElementById('mgrPhotoPreview');
    const placeholder = document.getElementById('mgrPhotoPlaceholder');
    if (preview)     { preview.src = e.target.result; preview.style.display = 'block'; }
    if (placeholder) placeholder.style.display = 'none';
    // Update header avatar in real time
    const headerAvatar   = document.getElementById('mgrHeaderAvatar');
    const headerInitials = document.getElementById('mgrHeaderInitials');
    if (headerAvatar)   { headerAvatar.src = e.target.result; headerAvatar.style.display = 'block'; }
    if (headerInitials) headerInitials.style.display = 'none';
  };
  reader.readAsDataURL(input.files[0]);
}
</script>
</body></html>