<?php $pageTitle = 'Settings'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'settings'; ?>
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
<div id="managerApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="mgr-shell">
    <div class="mgr-side-overlay" id="mgrSideOverlay" onclick="closeMgrSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="mgr-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="page active" style="max-width:100%;">
        <div class="page-title-bar"><div class="h2">Settings</div></div>

        <!-- ═══ APPEARANCE ═══ -->
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Appearance</div>
        <div class="card" style="margin-bottom:10px;">
          <!-- Font Size -->
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--brand-lll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-text-size"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Font Size</div><div class="tiny text-muted">Adjust text size for better readability</div></div>
            <span id="fontPill" style="font-size:0.68rem;font-weight:800;border-radius:99px;padding:3px 10px;background:var(--brand-lll);color:var(--brand-d);border:1.5px solid rgba(46,154,184,0.4);">Medium</span>
          </div>
          <div style="padding:14px 18px 18px;background:var(--canvas-2);border-top:1px solid var(--rule);">
            <div style="position:relative;height:22px;margin-bottom:8px;">
              <span style="position:absolute;font-size:10px;color:var(--muted-2);font-weight:800;transform:translateX(-50%);left:calc(11px + (100% - 22px) * 0 / 4);">A</span>
              <span style="position:absolute;font-size:12px;color:var(--muted-2);font-weight:800;transform:translateX(-50%);left:calc(11px + (100% - 22px) * 1 / 4);">A</span>
              <span style="position:absolute;font-size:14px;color:var(--muted-2);font-weight:800;transform:translateX(-50%);left:calc(11px + (100% - 22px) * 2 / 4);">A</span>
              <span style="position:absolute;font-size:17px;color:var(--muted-2);font-weight:800;transform:translateX(-50%);left:calc(11px + (100% - 22px) * 3 / 4);">A</span>
              <span style="position:absolute;font-size:20px;color:var(--muted-2);font-weight:800;transform:translateX(-50%);left:calc(11px + (100% - 22px) * 4 / 4);">A</span>
            </div>
            <input type="range" min="1" max="5" step="1" value="2" id="fontSlider" style="width:100%;margin-bottom:14px;">
            <div style="background:var(--surface);border:1.5px solid var(--rule);border-radius:11px;padding:12px 14px;">
              <div id="fpTitle" style="font-weight:800;color:var(--ink);font-size:14px;">Medicine Reminder</div>
              <div id="fpSub" style="color:var(--muted);line-height:1.5;font-size:12px;margin-top:3px;">Take Metformin 500mg after breakfast. Tap to log your dose.</div>
            </div>
          </div>
        </div>
        <div class="card" style="margin-bottom:10px;">
          <!-- Dark Mode -->
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;border-bottom:1px solid var(--rule);">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--muted);"><use href="#icon-moon"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Dark Mode</div><div class="tiny text-muted">Switch to a darker interface theme</div></div>
            <label style="position:relative;width:44px;height:24px;flex-shrink:0;cursor:pointer;">
              <input type="checkbox" id="dmToggle" style="opacity:0;width:0;height:0;position:absolute;">
              <div style="position:absolute;inset:0;border-radius:99px;background:var(--rule-2);cursor:pointer;transition:background 0.2s;" id="dmTrack"></div>
              <div id="dmThumb" style="position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform 0.2s;"></div>
            </label>
          </div>
          <!-- High Contrast -->
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--muted);"><use href="#icon-eye"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">High Contrast</div><div class="tiny text-muted">Bolder borders for better visibility</div></div>
            <label style="position:relative;width:44px;height:24px;flex-shrink:0;cursor:pointer;">
              <input type="checkbox" id="contrastToggle" style="opacity:0;width:0;height:0;position:absolute;">
              <div style="position:absolute;inset:0;border-radius:99px;background:var(--rule-2);cursor:pointer;transition:background 0.2s;" id="contrastTrack"></div>
              <div id="contrastThumb" style="position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform 0.2s;"></div>
            </label>
          </div>
        </div>

        <!-- ═══ SECURITY ═══ -->
        <div id="security" class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Security</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;cursor:pointer;border-bottom:1px solid var(--rule);transition:background 0.12s;" onclick="<?php if ($twofa_enabled && !$setupSecret): ?>showConfirmModal('Turn Off 2FA','This will remove the extra login step. Are you sure?', function(){ document.getElementById('disable2faForm').submit(); })<?php else: ?>document.getElementById('setup2faForm').submit()<?php endif; ?>" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background=''">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--green-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--green);"><use href="#icon-shield"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Two-Factor Authentication</div><div class="tiny text-muted">Add an extra layer with an authenticator app</div></div>
            <span class="badge <?= $twofa_enabled ? 'badge-brand' : 'badge-neutral' ?>" style="font-size:0.65rem;"><?= $twofa_enabled ? 'On' : 'Off' ?></span>
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-chevron-right"/></svg>
          </div>
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;cursor:pointer;transition:background 0.12s;" onclick="document.getElementById('changePwModal').classList.remove('hidden')" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background=''">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--brand-lll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-lock"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Change Password</div><div class="tiny text-muted">Update your login credentials</div></div>
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-chevron-right"/></svg>
          </div>
        </div>
        <form id="setup2faForm" method="POST" action="index.php?page=manager&tab=settings" style="display:none;"><input type="hidden" name="_action" value="2fa_setup"></form>
        <form id="disable2faForm" method="POST" action="index.php?page=manager&tab=settings" style="display:none;"><input type="hidden" name="_action" value="2fa_disable"></form>

        <!-- ═══ EMERGENCY SOS ═══ -->
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Emergency SOS</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--red);"><use href="#icon-alert-triangle"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">SOS Alarm Sound</div><div class="tiny text-muted">Sound that plays when emergency SOS is triggered</div></div>
          </div>
          <div id="sosSoundList" style="padding:6px 0;">
            <div class="snd-row sel" onclick="selectSound('sos',this,'sos_sos')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">SOS Morse</span> <span class="snd-mood">Classic morse pattern</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('sos_sos')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
            <div class="snd-row" onclick="selectSound('sos',this,'sos_triple')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Triple Burst</span> <span class="snd-mood">Three rising bursts</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('sos_triple')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
            <div class="snd-row" onclick="selectSound('sos',this,'sos_rise')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Rising Siren</span> <span class="snd-mood">Smooth siren sweep</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('sos_rise')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
            <div class="snd-row" onclick="selectSound('sos',this,'sos_pulse')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Double Pulse</span> <span class="snd-mood">Steady double pulse</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('sos_pulse')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
          </div>
          <div style="display:flex;align-items:center;gap:10px;padding:12px 18px;border-top:1px solid var(--rule);background:var(--canvas-2);">
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-volume"/></svg>
            <input type="range" min="0" max="100" step="1" value="90" id="sosVol" style="flex:1;">
            <span id="sosVolVal" style="min-width:32px;text-align:right;font-size:0.72rem;font-weight:800;color:var(--muted);">90%</span>
          </div>
        </div>

        <!-- ═══ ACCOUNT ═══ -->
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Account</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;cursor:pointer;transition:background 0.12s;" onclick="showConfirmModal('Delete Account','Your profile, medicines, appointments, and elder links will be permanently deleted. There is no going back.', function(){ document.getElementById('deleteAccountForm').submit(); })" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background=''">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--red);"><use href="#icon-trash"/></svg></div>
            <div style="flex:1;"><div class="small fw-800" style="color:var(--red);">Delete Account</div><div class="tiny text-muted">Permanently remove your account and all data</div></div>
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-chevron-right"/></svg>
          </div>
        </div>
        <form id="deleteAccountForm" method="POST" action="index.php?page=manager&tab=settings" style="display:none;"><input type="hidden" name="_action" value="delete_account"></form>

      </div>
    </div>
  </div>
</div>

<!-- Change Password Modal -->
<div class="overlay hidden" id="changePwModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Change Password</span>
      <button class="modal-close" onclick="document.getElementById('changePwModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=settings" data-guard>
      <input type="hidden" name="_action" value="change_password">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Current Password <span class="req">*</span></label>
          <div style="position:relative;">
            <input class="form-control" type="password" name="current_password" id="mgrCurPw" placeholder="Your current password" required style="padding-right:42px;">
            <button type="button" tabindex="-1" onclick="togglePw('mgrCurPw',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;color:var(--muted-2);">
              <svg class="icon icon-sm"><use href="#icon-eye"/></svg>
            </button>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">New Password <span class="req">*</span></label>
          <div style="position:relative;">
            <input class="form-control" type="password" name="new_password" id="mgrNewPw" placeholder="At least 8 characters" minlength="8" required style="padding-right:42px;">
            <button type="button" tabindex="-1" onclick="togglePw('mgrNewPw',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;color:var(--muted-2);">
              <svg class="icon icon-sm"><use href="#icon-eye"/></svg>
            </button>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Confirm New Password <span class="req">*</span></label>
          <div style="position:relative;">
            <input class="form-control" type="password" name="confirm_password" id="mgrConfPw" placeholder="Repeat new password" required style="padding-right:42px;">
            <button type="button" tabindex="-1" onclick="togglePw('mgrConfPw',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;color:var(--muted-2);">
              <svg class="icon icon-sm"><use href="#icon-eye"/></svg>
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('changePwModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Update Password</button>
      </div>
    </form>
  </div>
</div>

<!-- 2FA Setup Modal -->
<?php if ($setupSecret && $qrDataUri): ?>
<div class="overlay" id="twoFaSetupModal" style="display:flex;opacity:1;pointer-events:all;">
  <div class="modal" style="max-width:420px;">
    <div class="modal-header">
      <span class="modal-title">Set Up Login Verification</span>
      <button class="modal-close" onclick="document.getElementById('disable2faForm').submit()"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=manager&tab=settings">
      <input type="hidden" name="_action" value="2fa_confirm">
      <div class="modal-body" style="text-align:center;">
        <div class="tiny text-muted" style="margin-bottom:14px;">Scan the QR code with your authenticator app</div>
        <div style="display:inline-block;padding:10px;background:#fff;border-radius:12px;border:2px solid var(--rule);box-shadow:0 2px 8px rgba(0,0,0,0.06);margin-bottom:14px;"><img src="<?= $qrDataUri ?>" width="180" height="180" alt="2FA QR Code" style="display:block;"></div>
        <div class="tiny text-muted" style="margin-bottom:4px;">Can't scan? Enter this key manually:</div>
        <div style="font-family:'DM Mono',monospace;font-size:0.78rem;font-weight:700;color:var(--ink);letter-spacing:2px;margin-bottom:16px;word-break:break-all;"><?= htmlspecialchars(chunk_split($setupSecret, 4, ' ')) ?></div>
        <div style="text-align:left;">
          <label class="form-label">Enter the 6-digit code to confirm</label>
          <input class="form-control" type="text" name="otp" placeholder="000000" maxlength="6" pattern="[0-9]{6}" inputmode="numeric" required style="text-align:center;font-size:1.3rem;font-family:'DM Mono',monospace;letter-spacing:6px;font-weight:700;">
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('disable2faForm').submit()">Cancel</button>
        <button type="submit" class="btn btn-brand">Confirm &amp; Turn On</button>
      </div>
    </form>
  </div>
</div>
<?php endif; ?>

<style>

.snd-row{display:flex;align-items:center;gap:12px;padding:11px 18px;cursor:pointer;transition:background 0.12s;position:relative;}
.snd-row:not(:last-child)::after{content:'';position:absolute;bottom:0;left:18px;right:18px;height:1px;background:var(--rule);}
.snd-row:hover{background:var(--canvas-2);}
.snd-row.sel{background:var(--brand-lll);border-left:3px solid var(--brand);padding-left:15px;}
.snd-row.sel:hover{background:var(--brand-lll);}
.snd-dot{width:18px;height:18px;border-radius:50%;border:2px solid var(--rule-2);flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:border-color 0.15s,background 0.15s;}
.snd-row.sel .snd-dot{border-color:var(--brand);background:var(--brand);}
.snd-dot::after{content:'';width:6px;height:6px;border-radius:50%;background:#fff;opacity:0;transition:opacity 0.15s;}
.snd-row.sel .snd-dot::after{opacity:1;}
.snd-mood{display:inline-block;margin-left:7px;font-size:0.62rem;font-weight:700;color:var(--muted-2);background:var(--canvas-2);border-radius:99px;padding:1px 7px;border:1px solid var(--rule);}
.snd-row.sel .small{color:var(--brand-d);}
.snd-play{width:30px;height:30px;border-radius:50%;border:1.5px solid var(--rule-2);background:transparent;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;color:var(--muted);transition:background 0.15s,border-color 0.15s,color 0.15s;padding:0 0 0 2px;}
.snd-play:hover{background:var(--brand);border-color:var(--brand);color:#fff;}

input[type=range]{-webkit-appearance:none;appearance:none;height:5px;border-radius:99px;background:var(--rule-2);outline:none;cursor:pointer;}
input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:22px;height:22px;border-radius:50%;background:var(--brand);border:3px solid var(--surface);box-shadow:0 2px 8px rgba(46,154,184,0.4);cursor:pointer;transition:transform 0.15s;}
input[type=range]::-webkit-slider-thumb:active{transform:scale(1.15);}
</style>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
function syncAllSettings(){
  var fd=new FormData();
  fd.append('dark',localStorage.getItem('warmbee_dark')||'0');
  fd.append('contrast',localStorage.getItem('warmbee_contrast')||'0');
  fd.append('font_scale',localStorage.getItem('warmbee_font_scale')||'3');
  fd.append('med_sound',localStorage.getItem('warmbee_med_sound')||'medicine_warm_chime');
  fd.append('med_vol',localStorage.getItem('warmbee_med_vol')||'70');
  fd.append('sos_sound',localStorage.getItem('warmbee_sos_sound')||'sos_sos');
  fd.append('sos_vol',localStorage.getItem('warmbee_sos_vol')||'90');
  fetch('index.php?page=api&action=sync_settings',{method:'POST',body:fd}).catch(function(){});
}
var scales=[{label:'Extra Small',title:'12px',sub:'10.5px',root:'11px'},{label:'Small',title:'13px',sub:'11px',root:'12px'},{label:'Medium',title:'14px',sub:'12px',root:'13px'},{label:'Large',title:'16px',sub:'13.5px',root:'14px'},{label:'Extra Large',title:'18.5px',sub:'15px',root:'15px'}];
var fontSlider=document.getElementById('fontSlider');
var savedFont=localStorage.getItem('warmbee_font_scale') || '2';
fontSlider.value=savedFont;
var si=scales[savedFont-1];document.getElementById('fpTitle').style.fontSize=si.title;document.getElementById('fpSub').style.fontSize=si.sub;document.getElementById('fontPill').textContent=si.label;document.documentElement.style.fontSize=si.root;
fontSlider.addEventListener('input',function(){var s=scales[this.value-1];document.getElementById('fpTitle').style.fontSize=s.title;document.getElementById('fpSub').style.fontSize=s.sub;document.getElementById('fontPill').textContent=s.label;document.documentElement.style.fontSize=s.root;localStorage.setItem('warmbee_font_scale',this.value);if(typeof repositionNavPills==='function')repositionNavPills();syncAllSettings();});
var dmToggle=document.getElementById('dmToggle'),dmTrack=document.getElementById('dmTrack'),dmThumb=document.getElementById('dmThumb');
function updateDm(){if(dmToggle.checked){dmTrack.style.background='var(--brand)';dmThumb.style.transform='translateX(20px)';}else{dmTrack.style.background='var(--rule-2)';dmThumb.style.transform='translateX(0)';}}
if(localStorage.getItem('warmbee_dark')==='1'){dmToggle.checked=true;document.documentElement.classList.add('dark');}
updateDm();
dmToggle.addEventListener('change',function(){document.documentElement.classList.toggle('dark',this.checked);localStorage.setItem('warmbee_dark',this.checked?'1':'0');updateDm();syncAllSettings();});
var ctToggle=document.getElementById('contrastToggle'),ctTrack=document.getElementById('contrastTrack'),ctThumb=document.getElementById('contrastThumb');
function updateCt(){if(ctToggle.checked){ctTrack.style.background='var(--brand)';ctThumb.style.transform='translateX(20px)';}else{ctTrack.style.background='var(--rule-2)';ctThumb.style.transform='translateX(0)';}}
if(localStorage.getItem('warmbee_contrast')==='1'){ctToggle.checked=true;document.documentElement.classList.add('high-contrast');}
updateCt();
ctToggle.addEventListener('change',function(){document.documentElement.classList.toggle('high-contrast',this.checked);localStorage.setItem('warmbee_contrast',this.checked?'1':'0');updateCt();syncAllSettings();});
document.getElementById('sosVol').addEventListener('input',function(){
  document.getElementById('sosVolVal').textContent=Math.round(this.value)+'%';
  localStorage.setItem('warmbee_sos_vol',this.value);
  // Real-time volume preview: start looping the current SOS sound while dragging
  var key = localStorage.getItem('warmbee_sos_sound') || 'sos_sos';
  if (!previewAudio || previewAudio.paused || previewAudio._volKey !== 'sos_'+key) {
    if (previewAudio) { previewAudio.pause(); previewAudio.currentTime = 0; }
    previewAudio = new Audio('assets/sounds/' + key + '.wav');
    previewAudio.loop = true;
    previewAudio._volKey = 'sos_'+key;
    previewAudio.play().catch(function(){});
  }
  previewAudio.volume = this.value / 100;
});
document.getElementById('sosVol').addEventListener('change',function(){
  // Stop preview after user releases slider
  if (previewAudio && previewAudio._volKey && previewAudio._volKey.startsWith('sos_')) {
    setTimeout(function(){ if(previewAudio){previewAudio.pause();previewAudio.currentTime=0;previewAudio=null;} }, 800);
  }
  syncAllSettings();
});
var savedSosVol=localStorage.getItem('warmbee_sos_vol');if(savedSosVol){document.getElementById('sosVol').value=savedSosVol;document.getElementById('sosVolVal').textContent=Math.round(savedSosVol)+'%';}
function selectSound(group,el,key){
  var id='sosSoundList';
  document.querySelectorAll('#'+id+' .snd-row').forEach(function(r){r.classList.remove('sel');});
  el.classList.add('sel');
  localStorage.setItem('warmbee_'+group+'_sound',key);
  playSound(key);
  syncAllSettings();
}
var savedSosSnd=localStorage.getItem('warmbee_sos_sound');
if(savedSosSnd){document.querySelectorAll('#sosSoundList .snd-row').forEach(function(r){r.classList.remove('sel');if(r.getAttribute('onclick')&&r.getAttribute('onclick').indexOf("'"+savedSosSnd+"'")>-1)r.classList.add('sel');});}
var previewAudio=null;
function playSound(key){
  if(previewAudio){previewAudio.pause();previewAudio.currentTime=0;}
  previewAudio=new Audio('assets/sounds/'+key+'.wav');
  previewAudio.volume = (parseFloat(localStorage.getItem('warmbee_sos_vol') || '90')) / 100;
  previewAudio.play().catch(function(){});
  setTimeout(function(){if(previewAudio){previewAudio.pause();previewAudio.currentTime=0;}},4000);
}
if (window.location.hash) {
  var target = document.querySelector(window.location.hash);
  if (target) { setTimeout(function(){ target.scrollIntoView({behavior:'smooth',block:'start'}); }, 300); }
}
function togglePw(id, btn) {
  var input = document.getElementById(id);
  var icon = btn.querySelector('use');
  if (!input || !icon) return;
  var isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  icon.setAttribute('href', isHidden ? '#icon-eye-off' : '#icon-eye');
}
</script>
</body></html>
