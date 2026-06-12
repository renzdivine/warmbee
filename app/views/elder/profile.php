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

        <div class="page-title-bar"><div class="h2">Profile</div></div>

        <!-- Profile Banner -->
        <div class="elder-banner" style="margin-bottom:20px;flex-direction:row;justify-content:flex-start;align-items:center;text-align:left;padding:22px 24px;gap:18px;background:linear-gradient(135deg,var(--bee) 0%,var(--bee-d) 100%);box-shadow:0 8px 28px rgba(212,160,23,0.25);">
          <div style="position:relative;flex-shrink:0;cursor:pointer;" onclick="document.getElementById('editElderPersonalModal').classList.remove('hidden')" title="Click to edit profile">
            <?php if (!empty($elder['user_PhotoURL'])): ?>
              <img id="elderHeaderAvatar" src="<?= htmlspecialchars($elder['user_PhotoURL']) ?>" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:block;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php else: ?>
              <div id="elderHeaderInitials" style="width:68px;height:68px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.5);display:flex;align-items:center;justify-content:center;font-size:1.5rem;font-weight:900;color:#fff;">
                <?= strtoupper(substr($elder['first_name'] ?? 'E', 0, 1) . substr($elder['last_name'] ?? '', 0, 1)) ?>
              </div>
              <img id="elderHeaderAvatar" src="" style="width:68px;height:68px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:none;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php endif; ?>
            <div style="position:absolute;bottom:0;right:0;width:24px;height:24px;border-radius:50%;background:rgba(255,255,255,0.9);border:2px solid rgba(255,255,255,0.6);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,0.15);">
              <svg class="icon icon-sm" style="color:var(--bee-d);width:12px;height:12px;"><use href="#icon-camera"/></svg>
            </div>
          </div>
          <div style="flex:1;min-width:0;">
            <div style="font-size:1.25rem;font-weight:900;color:#fff;letter-spacing:-0.3px;margin-bottom:4px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $elderName ?></div>
            <span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;border:1px solid rgba(255,255,255,0.35);font-size:0.72rem;padding:3px 10px;">Elder</span>
          </div>
          <button type="button" class="btn btn-icon-hover" onclick="document.getElementById('editElderPersonalModal').classList.remove('hidden')"
            style="--btn-bg:rgba(255,255,255,0.15);--btn-color:#fff;border:1.5px solid rgba(255,255,255,0.35);backdrop-filter:blur(4px);position:relative;z-index:2;">
            <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
          </button>
        </div>

        <form id="removePhotoFormElder" method="POST" action="index.php?page=elder&tab=profile" style="display:none;">
          <input type="hidden" name="_action" value="remove_photo">
        </form>

        <!-- Main grid -->
        <div style="display:grid;grid-template-columns:<?= !empty($self_managed) ? '1fr' : '1fr 1fr' ?>;gap:16px;align-items:start;">

          <!-- LEFT COLUMN: Personal Info -->
          <div class="card">
              <div class="card-header">
                <span class="card-header-title">Personal Information</span>
              </div>
              <div style="padding:14px 20px;display:flex;flex-direction:column;gap:0;">
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">First Name</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['first_name'] ?? '—') ?></div>
                </div>
                <?php if (!empty($elder['user_MiddleName'])): ?>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Middle Name</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['user_MiddleName']) ?></div>
                </div>
                <?php endif; ?>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Last Name</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['last_name'] ?? '—') ?></div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Phone</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['phone'] ?? '') ?: '—' ?></div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Blood Type</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['blood_type'] ?? '') ?: '—' ?></div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Allergies</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['allergies'] ?? '') ?: '—' ?></div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Date of Birth</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= !empty($elder['date_of_birth']) ? date('F j, Y', strtotime($elder['date_of_birth'])) : '—' ?></div>
                </div>
                <div style="display:flex;align-items:flex-start;gap:12px;padding:9px 0;border-bottom:1px solid var(--rule);">
                  <div class="tiny text-muted fw-700" style="min-width:100px;padding-top:2px;">Medical Notes</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= htmlspecialchars($elder['medical_notes'] ?? '') ?: '—' ?></div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;padding:9px 0;">
                  <div class="tiny text-muted fw-700" style="min-width:100px;">Joined</div>
                  <div class="small fw-700" style="color:var(--ink);flex:1;"><?= !empty($elder['user_DateAdded']) ? date('F j, Y', strtotime($elder['user_DateAdded'])) : '—' ?></div>
                </div>
              </div>
            </div>

          <?php if (empty($self_managed)): ?>
          <!-- RIGHT COLUMN: Connect Code + Linked Caregiver -->
          <div class="card" style="display:flex;flex-direction:column;">
              <div class="card-header">
                <span class="card-header-title">Connect Code</span>
              </div>
              <div style="padding:14px 20px;display:flex;flex-direction:column;align-items:center;gap:10px;flex:1;justify-content:center;">
                <div style="padding:6px;background:var(--surface);border-radius:10px;border:1.5px solid var(--rule);">
                  <img src="index.php?page=api&action=qr&code=<?= urlencode($elder['pairing_code'] ?? '') ?>" alt="QR Code" style="width:130px;height:130px;border-radius:4px;display:block;">
                </div>
                <div style="text-align:center;">
                  <div id="pairCodeText" onclick="copyPairCode()" style="font-family:'DM Mono',monospace;font-size:1rem;font-weight:700;letter-spacing:3px;color:var(--ink);cursor:pointer;padding:8px 14px;background:var(--canvas-2);border:1.5px dashed var(--bee-l);border-radius:8px;display:inline-block;transition:background 0.15s,border-color 0.15s;" onmouseenter="this.style.background='var(--bee-lll)';this.style.borderColor='var(--bee)'" onmouseleave="this.style.background='var(--canvas-2)';this.style.borderColor='var(--bee-l)'"><?= htmlspecialchars($elder['pairing_code'] ?? 'WB-??????') ?></div>
                  <div class="tiny text-muted" style="margin-top:4px;display:flex;align-items:center;justify-content:center;gap:4px;">
                    <svg class="icon icon-sm" style="width:11px;height:11px;"><use href="#icon-copy"/></svg> Click to copy
                  </div>
                </div>
              </div>

              <!-- Separator -->
              <div style="height:1px;background:var(--rule);margin:0 20px;"></div>

              <!-- Linked Caregiver section -->
              <div style="padding:12px 20px;">
                <div style="font-size:0.82rem;font-weight:800;color:var(--ink);margin-bottom:10px;">Linked Caregiver</div>
                <?php if (!empty($linked_managers)): ?>
                <?php foreach ($linked_managers as $mgr):
                  $mgrFirst = $mgr['cm_FirstName'] ?? '';
                  $mgrLast  = $mgr['cm_LastName']  ?? '';
                  $mgrName  = trim($mgrFirst . ' ' . $mgrLast) ?: 'Caregiver';
                  $mgrPhone = $mgr['cm_PhoneNumber'] ?? '';
                  $mgrPhoto = $mgr['cm_PhotoURL']    ?? '';
                  $initials = strtoupper(substr($mgrFirst, 0, 1) . substr($mgrLast, 0, 1));
                ?>
                <div style="display:flex;align-items:center;gap:12px;background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:10px 14px;margin-bottom:8px;">
                  <?php if (!empty($mgrPhoto)): ?>
                    <img src="<?= htmlspecialchars($mgrPhoto) ?>" style="width:36px;height:36px;border-radius:50%;object-fit:cover;border:2px solid var(--brand-l);flex-shrink:0;">
                  <?php else: ?>
                    <div style="width:36px;height:36px;border-radius:50%;background:var(--brand-ll);border:2px solid var(--brand-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:900;font-size:0.8rem;color:var(--brand-dd);"><?= $initials ?: '?' ?></div>
                  <?php endif; ?>
                  <div style="flex:1;min-width:0;">
                    <div class="small fw-800" style="color:var(--ink);"><?= htmlspecialchars($mgrName) ?></div>
                    <div class="tiny text-muted"><?= htmlspecialchars($mgrPhone) ?></div>
                  </div>
                  <span class="badge badge-brand" style="font-size:0.55rem;flex-shrink:0;">Caregiver</span>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div style="text-align:center;padding:10px 0;">
                  <div class="tiny text-muted">No caregiver linked yet. Share your code above.</div>
                </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endif; ?>
          </div>


      </div>
    </div>
  </div>
</div>

<div id="toast"><span id="toastIcon"></span><span id="toastMsg"></span></div>
<?php require __DIR__ . '/../partials/logout_modal.php'; ?>

<!-- Edit Personal Info Modal -->
<div class="overlay hidden" id="editElderPersonalModal">
  <div class="modal">
    <div class="modal-header">
      <span class="modal-title">Edit Personal Information</span>
      <button class="modal-close" onclick="document.getElementById('editElderPersonalModal').classList.add('hidden')"><svg class="icon icon-sm"><use href="#icon-x"/></svg></button>
    </div>
    <form method="POST" action="index.php?page=elder&tab=profile" enctype="multipart/form-data" data-guard>
      <input type="hidden" name="_action" value="update_info">
      <div class="modal-body">
        <!-- Photo -->
        <div class="form-group" style="text-align:center;">
          <label class="form-label">Photo</label>
          <div style="display:flex;flex-direction:column;align-items:center;gap:10px;">
            <div style="position:relative;width:96px;height:96px;">
              <img id="elderPhotoPreview" src="<?= htmlspecialchars($elder['user_PhotoURL'] ?? '') ?>" style="width:96px;height:96px;border-radius:50%;object-fit:cover;display:<?= !empty($elder['user_PhotoURL']) ? 'block' : 'none' ?>;border:2px solid var(--bee);cursor:pointer;" onclick="document.getElementById('elderPhotoInput').click()">
              <label id="elderPhotoPlaceholder" style="width:96px;height:96px;border-radius:50%;background:var(--canvas-2);display:<?= empty($elder['user_PhotoURL']) ? 'flex' : 'none' ?>;align-items:center;justify-content:center;color:var(--muted);border:2px dashed var(--rule-2);cursor:pointer;" for="elderPhotoInput">
                <svg class="icon" style="width:28px;height:28px;"><use href="#icon-camera"/></svg>
              </label>
              <button type="button" id="elderPhotoRemoveBtn" style="display:<?= !empty($elder['user_PhotoURL']) ? 'flex' : 'none' ?>;position:absolute;top:2px;right:2px;width:22px;height:22px;border-radius:50%;background:var(--red);color:#fff;border:2px solid var(--surface);align-items:center;justify-content:center;cursor:pointer;padding:0;box-shadow:0 2px 6px rgba(0,0,0,0.2);transition:transform 0.15s,box-shadow 0.15s;" onmouseenter="this.style.transform='scale(1.3)';this.style.boxShadow='0 4px 12px rgba(239,68,68,0.4)'" onmouseleave="this.style.transform='scale(1)';this.style.boxShadow='0 2px 6px rgba(0,0,0,0.2)'" onclick="event.stopPropagation();showConfirmModal('Remove Photo','Remove your profile photo?',function(){document.getElementById('removePhotoFormElder').submit();})">
                <svg style="width:10px;height:10px;" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
              </button>
              <input type="file" name="profile_photo" accept="image/*" id="elderPhotoInput" style="display:none;" onchange="(function(el){if(!el.files||!el.files[0])return;var r=new FileReader();r.onload=function(e){var p=document.getElementById('elderPhotoPreview');var h=document.getElementById('elderPhotoPlaceholder');var x=document.getElementById('elderPhotoRemoveBtn');p.src=e.target.result;p.style.display='block';h.style.display='none';x.style.display='flex';};r.readAsDataURL(el.files[0]);})(this)">
            </div>
          </div>
        </div>

        <div style="height:1px;background:var(--rule);margin:4px 0 20px;"></div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group"><label class="form-label">First Name <span class="req">*</span></label><input class="form-control" name="first_name" value="<?= htmlspecialchars($elder['first_name'] ?? '') ?>" required></div>
          <div class="form-group"><label class="form-label">Last Name <span class="req">*</span></label><input class="form-control" name="last_name" value="<?= htmlspecialchars($elder['last_name'] ?? '') ?>" required></div>
        </div>
        <div class="form-group"><label class="form-label">Middle Name <span style="font-weight:500;color:var(--muted);">(Optional)</span></label><input class="form-control" name="middle_name" value="<?= htmlspecialchars($elder['user_MiddleName'] ?? '') ?>" placeholder="e.g., Cruz"></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group"><label class="form-label">Phone Number</label><input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($elder['phone'] ?? '') ?>" placeholder="e.g. 09XX-XXX-XXXX"></div>
          <div class="form-group">
            <label class="form-label">Blood Type</label>
            <select class="form-control" name="blood_type" style="<?= empty($elder['blood_type']) ? 'color:#9CA3AF;' : '' ?>" onchange="this.style.color=''">
              <option value="" disabled <?= empty($elder['blood_type']) ? 'selected' : '' ?> hidden>Select Blood Type</option>
              <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
              <option value="<?= $bt ?>" <?= ($elder['blood_type'] ?? '') === $bt ? 'selected' : '' ?>><?= $bt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Allergies</label><textarea class="form-control" name="allergies" rows="2" placeholder="e.g. Penicillin, Peanuts" style="resize:none;min-height:56px;"><?= htmlspecialchars($elder['allergies'] ?? '') ?></textarea></div>
        <div class="form-group"><label class="form-label">Date of Birth</label><input class="form-control" type="date" name="date_of_birth" value="<?= htmlspecialchars($elder['date_of_birth'] ?? '') ?>"></div>
        <div class="form-group" style="margin-bottom:0;"><label class="form-label">Medical Notes</label><textarea class="form-control" name="medical_notes" rows="2" placeholder="e.g. Diabetic, Has pacemaker" style="resize:none;min-height:56px;"><?= htmlspecialchars($elder['medical_notes'] ?? '') ?></textarea></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editElderPersonalModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
function copyPairCode() {
  var codeEl = document.getElementById('pairCodeText');
  if (!codeEl) return;
  var code = codeEl.textContent.trim();
  if (!code) return;

  // Try modern clipboard API first, fallback to execCommand
  function onSuccess() {
    if (typeof showToast === 'function') showToast('success', 'Pairing code copied!');
    codeEl.style.background = 'var(--bee-l)';
    codeEl.style.borderColor = 'var(--bee)';
    setTimeout(function() {
      codeEl.style.background = 'var(--canvas-2)';
      codeEl.style.borderColor = 'var(--bee-l)';
    }, 1500);
  }

  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(code).then(onSuccess).catch(function() {
      // Fallback for clipboard API failure
      fallbackCopy(code, onSuccess);
    });
  } else {
    fallbackCopy(code, onSuccess);
  }
}

function fallbackCopy(text, callback) {
  var textarea = document.createElement('textarea');
  textarea.value = text;
  textarea.style.position = 'fixed';
  textarea.style.left = '-9999px';
  textarea.style.top = '-9999px';
  document.body.appendChild(textarea);
  textarea.focus();
  textarea.select();
  try {
    document.execCommand('copy');
    if (callback) callback();
  } catch (e) {
    if (typeof showToast === 'function') showToast('error', 'Could not copy. Please copy manually: ' + text);
  }
  document.body.removeChild(textarea);
}
function previewElderPhoto(input) {
  if (!input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    const preview     = document.getElementById('elderPhotoPreview');
    const placeholder = document.getElementById('elderPhotoPlaceholder');
    if (preview)     { preview.src = e.target.result; preview.style.display = 'block'; }
    if (placeholder) placeholder.style.display = 'none';
    const headerAvatar   = document.getElementById('elderHeaderAvatar');
    const headerInitials = document.getElementById('elderHeaderInitials');
    if (headerAvatar)   { headerAvatar.src = e.target.result; headerAvatar.style.display = 'block'; }
    if (headerInitials) headerInitials.style.display = 'none';
  };
  reader.readAsDataURL(input.files[0]);
}
</script>
</body></html>