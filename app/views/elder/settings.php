<?php $pageTitle = 'Settings'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<?php $activeTab = 'settings'; ?>
<div id="elderApp" style="display:block;">
  <?php include __DIR__ . '/nav.php'; ?>
  <div class="elder-shell">
    <div class="elder-side-overlay" id="elderSideOverlay" onclick="closeElderSidenav()"></div>
    <?php include __DIR__ . '/sidenav.php'; ?>
    <div class="elder-main">
      <?php if (!empty($flash)): ?><div id="serverFlash" data-type="<?= $flash['type'] ?>" data-msg="<?= htmlspecialchars($flash['msg']) ?>"></div><?php endif; ?>
      <div class="elder-page active" style="max-width:100%;">
        <div class="page-title-bar"><div class="h2">Settings</div></div>

        <!-- ═══ APPEARANCE ═══ -->
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">Appearance</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--bee-d);"><use href="#icon-text-size"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Font Size</div><div class="tiny text-muted">Adjust text size for better readability</div></div>
            <span id="fontPill" style="font-size:0.68rem;font-weight:800;border-radius:99px;padding:3px 10px;background:var(--bee-ll);color:var(--bee-d);border:1.5px solid rgba(212,160,23,0.4);">Medium</span>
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
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;border-bottom:1px solid var(--rule);">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--canvas-2);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--muted);"><use href="#icon-moon"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Dark Mode</div><div class="tiny text-muted">Switch to a darker interface theme</div></div>
            <label style="position:relative;width:44px;height:24px;flex-shrink:0;cursor:pointer;">
              <input type="checkbox" id="dmToggle" style="opacity:0;width:0;height:0;position:absolute;">
              <div style="position:absolute;inset:0;border-radius:99px;background:var(--rule-2);cursor:pointer;transition:background 0.2s;" id="dmTrack"></div>
              <div id="dmThumb" style="position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform 0.2s;"></div>
            </label>
          </div>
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
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Security</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;cursor:pointer;transition:background 0.12s;" onclick="document.getElementById('changePwModal').classList.remove('hidden')" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background=''">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--bee-d);"><use href="#icon-lock"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Change PIN</div><div class="tiny text-muted">Update your 4-digit login PIN</div></div>
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-chevron-right"/></svg>
          </div>
        </div>

        <!-- ═══ LOCATION ═══ -->
        <?php if (empty($self_managed)): ?>
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Location</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;border-bottom:1px solid var(--rule);">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--green-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--green);"><use href="#icon-map-pin"/></svg></div>
            <div style="flex:1;">
              <div class="small fw-800">Location Sharing</div>
              <div class="tiny text-muted">Share GPS when SOS is triggered</div>
            </div>
            <span id="locBadge" class="badge badge-neutral" style="font-size:0.65rem;flex-shrink:0;">Off</span>
            <label style="position:relative;width:44px;height:24px;flex-shrink:0;cursor:pointer;">
              <input type="checkbox" id="locToggleCheckbox" style="opacity:0;width:0;height:0;position:absolute;" onchange="toggleLocationSharing()">
              <div style="position:absolute;inset:0;border-radius:99px;background:var(--rule-2);cursor:pointer;transition:background 0.2s;" id="locTrack"></div>
              <div id="locThumb" style="position:absolute;top:3px;left:3px;width:18px;height:18px;border-radius:50%;background:#fff;box-shadow:0 1px 4px rgba(0,0,0,0.3);transition:transform 0.2s;"></div>
            </label>
          </div>
          <div id="locDetailRow" style="display:none;padding:12px 18px;background:var(--canvas-2);">
            <div style="display:flex;align-items:center;gap:8px;">
              <svg class="icon icon-sm" style="color:var(--green);flex-shrink:0;"><use href="#icon-check-circle"/></svg>
              <span class="tiny fw-700" id="locCoords" style="color:var(--green);">Acquiring location...</span>
            </div>
          </div>
        </div>
        <?php endif; ?>

        <!-- ═══ MEDICINE ALARM ═══ -->
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Medicine Alarm</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--bee-d);"><use href="#icon-pill"/></svg></div>
            <div style="flex:1;"><div class="small fw-800">Alarm Sound</div><div class="tiny text-muted">Choose the sound for medicine reminders</div></div>
          </div>
          <div id="medSoundList" style="padding:6px 0;">
            <div class="snd-row sel" onclick="selectSound('med',this,'medicine_warm_chime')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Warm Chime</span> <span class="snd-mood">Ascending melody</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('medicine_warm_chime')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
            <div class="snd-row" onclick="selectSound('med',this,'medicine_alert_pulse')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Alert Pulse</span> <span class="snd-mood">Urgent repeating tone</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('medicine_alert_pulse')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
            <div class="snd-row" onclick="selectSound('med',this,'medicine_gentle_lullaby')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Gentle Lullaby</span> <span class="snd-mood">Slow flowing notes</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('medicine_gentle_lullaby')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
            <div class="snd-row" onclick="selectSound('med',this,'medicine_ding_ding')"><div class="snd-dot"></div><div style="flex:1;"><span class="small fw-800">Ding Ding</span> <span class="snd-mood">Bright paired chimes</span></div><button type="button" class="snd-play" onclick="event.stopPropagation();playSound('medicine_ding_ding')"><svg class="icon icon-sm"><use href="#icon-play"/></svg></button></div>
          </div>
          <div style="display:flex;align-items:center;gap:10px;padding:12px 18px;border-top:1px solid var(--rule);background:var(--canvas-2);">
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-volume"/></svg>
            <input type="range" min="0" max="100" step="1" value="70" id="medVol" style="flex:1;">
            <span id="medVolVal" style="min-width:32px;text-align:right;font-size:0.72rem;font-weight:800;color:var(--muted);">70%</span>
          </div>
        </div>

        <?php if (empty($self_managed)): ?>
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
        <?php endif; ?>

        <!-- ═══ ACCOUNT ═══ -->
        <div class="tiny fw-800 text-muted" style="text-transform:uppercase;letter-spacing:1px;margin:24px 0 8px;">Account</div>
        <div class="card" style="margin-bottom:10px;">
          <div style="display:flex;align-items:center;gap:13px;padding:14px 18px;cursor:pointer;transition:background 0.12s;" onclick="showConfirmModal('Delete Account','Your profile, medicines, appointments, and caregiver links will be permanently deleted. There is no going back.', function(){ document.getElementById('deleteElderAccountForm').submit(); })" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background=''">
            <div style="width:36px;height:36px;border-radius:10px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--red);"><use href="#icon-trash"/></svg></div>
            <div style="flex:1;"><div class="small fw-800" style="color:var(--red);">Delete Account</div><div class="tiny text-muted">Permanently remove your account and all data</div></div>
            <svg class="icon icon-sm" style="color:var(--muted-2);"><use href="#icon-chevron-right"/></svg>
          </div>
        </div>
        <form id="deleteElderAccountForm" method="POST" action="index.php?page=elder&tab=settings" style="display:none;"><input type="hidden" name="_action" value="delete_account"></form>

      </div>
    </div>
  </div>
</div>

<!-- Change PIN Modal -->
<div class="overlay hidden" id="changePwModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Change PIN</span>
      <button class="modal-close" onclick="document.getElementById('changePwModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=settings" data-guard>
      <input type="hidden" name="_action" value="change_password">
      <div class="modal-body">
        <div class="form-group">
          <label class="form-label">Current PIN <span class="req">*</span></label>
          <div style="position:relative;">
            <input class="form-control" type="password" name="current_password" id="eldCurPw" placeholder="Your current 4-digit PIN" maxlength="4" inputmode="numeric" required style="padding-right:42px;">
            <button type="button" tabindex="-1" onclick="togglePw('eldCurPw',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;color:var(--muted-2);">
              <svg class="icon icon-sm"><use href="#icon-eye"/></svg>
            </button>
          </div>
        </div>
        <div class="form-group">
          <label class="form-label">New PIN <span class="req">*</span></label>
          <div style="position:relative;">
            <input class="form-control" type="password" name="new_password" id="eldNewPw" placeholder="4-digit PIN" minlength="4" maxlength="4" pattern="\d{4}" inputmode="numeric" required style="padding-right:42px;">
            <button type="button" tabindex="-1" onclick="togglePw('eldNewPw',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;color:var(--muted-2);">
              <svg class="icon icon-sm"><use href="#icon-eye"/></svg>
            </button>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Confirm New PIN <span class="req">*</span></label>
          <div style="position:relative;">
            <input class="form-control" type="password" name="confirm_password" id="eldConfPw" placeholder="Repeat 4-digit PIN" maxlength="4" pattern="\d{4}" inputmode="numeric" required style="padding-right:42px;">
            <button type="button" tabindex="-1" onclick="togglePw('eldConfPw',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:transparent;border:none;cursor:pointer;padding:4px;display:flex;align-items:center;color:var(--muted-2);">
              <svg class="icon icon-sm"><use href="#icon-eye"/></svg>
            </button>
          </div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('changePwModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Update PIN</button>
      </div>
    </form>
  </div>
</div>

<style>
.snd-row{display:flex;align-items:center;gap:12px;padding:11px 18px;cursor:pointer;transition:background 0.12s;position:relative;}
.snd-row:not(:last-child)::after{content:'';position:absolute;bottom:0;left:18px;right:18px;height:1px;background:var(--rule);}
.snd-row:hover{background:var(--canvas-2);}
.snd-row.sel{background:var(--bee-ll);border-left:3px solid var(--bee-d);padding-left:15px;}
.snd-row.sel:hover{background:var(--bee-ll);}
.snd-dot{width:18px;height:18px;border-radius:50%;border:2px solid var(--rule-2);flex-shrink:0;display:flex;align-items:center;justify-content:center;transition:border-color 0.15s,background 0.15s;}
.snd-row.sel .snd-dot{border-color:var(--bee-d);background:var(--bee-d);}
.snd-dot::after{content:'';width:6px;height:6px;border-radius:50%;background:#fff;opacity:0;transition:opacity 0.15s;}
.snd-row.sel .snd-dot::after{opacity:1;}
.snd-mood{display:inline-block;margin-left:7px;font-size:0.62rem;font-weight:700;color:var(--muted-2);background:var(--canvas-2);border-radius:99px;padding:1px 7px;border:1px solid var(--rule);}
.snd-row.sel .small{color:var(--bee-d);}
.snd-play{width:30px;height:30px;border-radius:50%;border:1.5px solid var(--rule-2);background:transparent;display:flex;align-items:center;justify-content:center;cursor:pointer;flex-shrink:0;color:var(--muted);transition:background 0.15s,border-color 0.15s,color 0.15s;padding:0 0 0 2px;}
.snd-play:hover{background:var(--bee-d);border-color:var(--bee-d);color:#fff;}
input[type=range]{-webkit-appearance:none;appearance:none;height:5px;border-radius:99px;background:var(--rule-2);outline:none;cursor:pointer;}
input[type=range]::-webkit-slider-thumb{-webkit-appearance:none;width:22px;height:22px;border-radius:50%;background:var(--bee-d);border:3px solid var(--surface);box-shadow:0 2px 8px rgba(212,160,23,0.5);cursor:pointer;transition:transform 0.15s;}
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
  fd.append('loc_enabled',localStorage.getItem('wb_loc_enabled')||'1');
  fetch('index.php?page=api&action=sync_settings',{method:'POST',body:fd}).catch(function(){});
}
var scales=[{label:'Extra Small',title:'12px',sub:'10.5px',root:'11px'},{label:'Small',title:'13px',sub:'11px',root:'12px'},{label:'Medium',title:'14px',sub:'12px',root:'13px'},{label:'Large',title:'16px',sub:'13.5px',root:'14px'},{label:'Extra Large',title:'18.5px',sub:'15px',root:'15px'}];
var fontSlider=document.getElementById('fontSlider');
var savedFont=localStorage.getItem('warmbee_font_scale') || '2';
fontSlider.value=savedFont;
var si=scales[savedFont-1];document.getElementById('fpTitle').style.fontSize=si.title;document.getElementById('fpSub').style.fontSize=si.sub;document.getElementById('fontPill').textContent=si.label;document.documentElement.style.fontSize=si.root;
fontSlider.addEventListener('input',function(){var s=scales[this.value-1];document.getElementById('fpTitle').style.fontSize=s.title;document.getElementById('fpSub').style.fontSize=s.sub;document.getElementById('fontPill').textContent=s.label;document.documentElement.style.fontSize=s.root;localStorage.setItem('warmbee_font_scale',this.value);if(typeof repositionNavPills==='function')repositionNavPills();syncAllSettings();});
var dmToggle=document.getElementById('dmToggle'),dmTrack=document.getElementById('dmTrack'),dmThumb=document.getElementById('dmThumb');
function updateDm(){if(dmToggle.checked){dmTrack.style.background='var(--bee)';dmThumb.style.transform='translateX(20px)';}else{dmTrack.style.background='var(--rule-2)';dmThumb.style.transform='translateX(0)';}}
if(localStorage.getItem('warmbee_dark')==='1'){dmToggle.checked=true;document.documentElement.classList.add('dark');}
updateDm();
dmToggle.addEventListener('change',function(){document.documentElement.classList.toggle('dark',this.checked);localStorage.setItem('warmbee_dark',this.checked?'1':'0');updateDm();syncAllSettings();});
var ctToggle=document.getElementById('contrastToggle'),ctTrack=document.getElementById('contrastTrack'),ctThumb=document.getElementById('contrastThumb');
function updateCt(){if(ctToggle.checked){ctTrack.style.background='var(--bee)';ctThumb.style.transform='translateX(20px)';}else{ctTrack.style.background='var(--rule-2)';ctThumb.style.transform='translateX(0)';}}
if(localStorage.getItem('warmbee_contrast')==='1'){ctToggle.checked=true;document.documentElement.classList.add('high-contrast');}
updateCt();
ctToggle.addEventListener('change',function(){document.documentElement.classList.toggle('high-contrast',this.checked);localStorage.setItem('warmbee_contrast',this.checked?'1':'0');updateCt();syncAllSettings();});
document.getElementById('medVol').addEventListener('input',function(){
  document.getElementById('medVolVal').textContent=Math.round(this.value)+'%';
  localStorage.setItem('warmbee_med_vol',this.value);
  // Real-time volume preview: start looping the current med sound while dragging
  var key = localStorage.getItem('warmbee_med_sound') || 'medicine_warm_chime';
  if (!previewAudio || previewAudio.paused || previewAudio._volKey !== 'med_'+key) {
    if (previewAudio) { previewAudio.pause(); previewAudio.currentTime = 0; }
    previewAudio = new Audio('assets/sounds/' + key + '.wav');
    previewAudio.loop = true;
    previewAudio._volKey = 'med_'+key;
    previewAudio.play().catch(function(){});
  }
  previewAudio.volume = this.value / 100;
});
document.getElementById('medVol').addEventListener('change',function(){
  // Stop preview after user releases slider
  if (previewAudio && previewAudio._volKey && previewAudio._volKey.startsWith('med_')) {
    setTimeout(function(){ if(previewAudio){previewAudio.pause();previewAudio.currentTime=0;previewAudio=null;} }, 800);
  }
  syncAllSettings();
});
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
var savedMedVol=localStorage.getItem('warmbee_med_vol');if(savedMedVol){document.getElementById('medVol').value=savedMedVol;document.getElementById('medVolVal').textContent=Math.round(savedMedVol)+'%';}
var savedSosVol=localStorage.getItem('warmbee_sos_vol');if(savedSosVol){document.getElementById('sosVol').value=savedSosVol;document.getElementById('sosVolVal').textContent=Math.round(savedSosVol)+'%';}
function selectSound(group,el,key){
  var id=group==='med'?'medSoundList':'sosSoundList';
  document.querySelectorAll('#'+id+' .snd-row').forEach(function(r){r.classList.remove('sel');});
  el.classList.add('sel');
  localStorage.setItem('warmbee_'+group+'_sound',key);
  playSound(key);
  syncAllSettings();
}
var savedMedSnd=localStorage.getItem('warmbee_med_sound');
var savedSosSnd=localStorage.getItem('warmbee_sos_sound');
if(savedMedSnd){document.querySelectorAll('#medSoundList .snd-row').forEach(function(r){r.classList.remove('sel');if(r.getAttribute('onclick')&&r.getAttribute('onclick').indexOf("'"+savedMedSnd+"'")>-1)r.classList.add('sel');});}
if(savedSosSnd){document.querySelectorAll('#sosSoundList .snd-row').forEach(function(r){r.classList.remove('sel');if(r.getAttribute('onclick')&&r.getAttribute('onclick').indexOf("'"+savedSosSnd+"'")>-1)r.classList.add('sel');});}
var previewAudio=null;
function playSound(key, type){
  if(previewAudio){previewAudio.pause();previewAudio.currentTime=0;}
  previewAudio=new Audio('assets/sounds/'+key+'.wav');
  var vol = 0.6;
  if (type === 'med') vol = (parseFloat(localStorage.getItem('warmbee_med_vol') || '70')) / 100;
  else if (type === 'sos') vol = (parseFloat(localStorage.getItem('warmbee_sos_vol') || '90')) / 100;
  previewAudio.volume = vol;
  previewAudio.play().catch(function(){});
  setTimeout(function(){if(previewAudio){previewAudio.pause();previewAudio.currentTime=0;}},4000);
}
var locWatchId = null;
function applyLocUI(enabled, lat, lon) {
  var badge = document.getElementById('locBadge');
  var checkbox = document.getElementById('locToggleCheckbox');
  var track = document.getElementById('locTrack');
  var thumb = document.getElementById('locThumb');
  var detail = document.getElementById('locDetailRow');
  var coords = document.getElementById('locCoords');
  if (!badge || !checkbox) return;
  checkbox.checked = enabled;
  if (enabled) {
    track.style.background = 'var(--green)';
    thumb.style.transform = 'translateX(20px)';
    badge.textContent = 'On';
    badge.className = 'badge';
    badge.style.cssText = 'font-size:0.65rem;flex-shrink:0;background:#dcfce7;color:#16a34a;border:1px solid #bbf7d0;';
    detail.style.display = 'block';
    if (lat && lon) {
      coords.textContent = parseFloat(lat).toFixed(4) + ', ' + parseFloat(lon).toFixed(4);
      coords.style.color = 'var(--green)';
    } else {
      coords.textContent = 'Acquiring location...';
      coords.style.color = 'var(--muted)';
    }
  } else {
    track.style.background = 'var(--rule-2)';
    thumb.style.transform = 'translateX(0)';
    badge.textContent = 'Off';
    badge.className = 'badge badge-neutral';
    badge.style.cssText = 'font-size:0.65rem;flex-shrink:0;';
    detail.style.display = 'none';
  }
}
function toggleLocationSharing() {
  var enabled = localStorage.getItem('wb_loc_enabled') === '1';
  if (enabled) {
    localStorage.setItem('wb_loc_enabled', '0');
    localStorage.removeItem('wb_loc_lat');
    localStorage.removeItem('wb_loc_lon');
    if (locWatchId !== null) { navigator.geolocation.clearWatch(locWatchId); locWatchId = null; }
    applyLocUI(false, null, null);
    syncAllSettings();
    if (typeof showToast === 'function') showToast('info', 'Location sharing disabled.');
  } else {
    if (!navigator.geolocation) {
      if (typeof showToast === 'function') showToast('error', 'Geolocation is not supported by your browser.');
      document.getElementById('locToggleCheckbox').checked = false;
      return;
    }
    localStorage.setItem('wb_loc_enabled', '1');
    applyLocUI(true, null, null);
    startLocationWatch();
    syncAllSettings();
    if (typeof showToast === 'function') showToast('success', 'Location sharing enabled.');
  }
}
var locTimeoutId = null;
function startLocationWatch() {
  if (locWatchId !== null) return;
  // Safety net: if geolocation doesn't respond within 10s, show error
  locTimeoutId = setTimeout(function() {
    if (locWatchId !== null) {
      navigator.geolocation.clearWatch(locWatchId);
      locWatchId = null;
    }
    var lat = localStorage.getItem('wb_loc_lat');
    var lon = localStorage.getItem('wb_loc_lon');
    if (lat && lon) {
      // Already have cached coords — show them
      applyLocUI(true, lat, lon);
    } else {
      // No coords at all — show error and toggle off
      localStorage.setItem('wb_loc_enabled', '0');
      applyLocUI(false, null, null);
      var checkbox = document.getElementById('locToggleCheckbox');
      if (checkbox) checkbox.checked = false;
      if (typeof showToast === 'function') showToast('error', 'Location access denied. Please enable it in your device settings.');
    }
  }, 10000);
  locWatchId = navigator.geolocation.watchPosition(
    function(pos) {
      if (locTimeoutId) { clearTimeout(locTimeoutId); locTimeoutId = null; }
      var lat = pos.coords.latitude.toFixed(6);
      var lon = pos.coords.longitude.toFixed(6);
      localStorage.setItem('wb_loc_lat', lat);
      localStorage.setItem('wb_loc_lon', lon);
      applyLocUI(true, lat, lon);
    },
    function() {
      if (locTimeoutId) { clearTimeout(locTimeoutId); locTimeoutId = null; }
      localStorage.setItem('wb_loc_enabled', '0');
      localStorage.removeItem('wb_loc_lat');
      localStorage.removeItem('wb_loc_lon');
      applyLocUI(false, null, null);
      var checkbox = document.getElementById('locToggleCheckbox');
      if (checkbox) checkbox.checked = false;
      if (typeof showToast === 'function') showToast('error', 'Location access denied. Please enable it in your device settings.');
    },
    { enableHighAccuracy: true, maximumAge: 30000, timeout: 10000 }
  );
}
(function() {
  // Default location sharing to ON for new accounts
  if (localStorage.getItem('wb_loc_enabled') === null) {
    localStorage.setItem('wb_loc_enabled', '1');
    // Auto-start location watch for new accounts
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(pos) {
        localStorage.setItem('wb_loc_lat', pos.coords.latitude.toFixed(6));
        localStorage.setItem('wb_loc_lon', pos.coords.longitude.toFixed(6));
      }, function() {}, { enableHighAccuracy: true, timeout: 10000 });
    }
  }
  var enabled = localStorage.getItem('wb_loc_enabled') === '1';
  var lat = localStorage.getItem('wb_loc_lat');
  var lon = localStorage.getItem('wb_loc_lon');
  applyLocUI(enabled, lat, lon);
  if (enabled) startLocationWatch();
})();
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
