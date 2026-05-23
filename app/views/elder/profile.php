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

        <!-- Profile Hero Banner -->
        <div class="e-card" style="margin-bottom:20px;background:linear-gradient(135deg,var(--bee) 0%,var(--bee-d) 100%);border-radius:var(--r-xl);padding:24px 28px;display:flex;align-items:center;gap:20px;box-shadow:0 8px 28px rgba(212,160,23,0.25);overflow:hidden;position:relative;">
          <!-- Avatar (clickable) -->
          <div style="flex-shrink:0;position:relative;cursor:pointer;" onclick="document.getElementById('editElderPersonalModal').classList.remove('hidden')" title="Click to edit profile">
            <?php if (!empty($elder['user_PhotoURL'])): ?>
              <img id="elderHeaderAvatar" src="<?= htmlspecialchars($elder['user_PhotoURL']) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:block;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php else: ?>
              <div id="elderHeaderInitials" style="width:80px;height:80px;border-radius:50%;background:rgba(255,255,255,0.2);border:3px solid rgba(255,255,255,0.5);display:flex;align-items:center;justify-content:center;font-size:1.8rem;font-weight:900;color:#fff;">
                <?= strtoupper(substr($elder['first_name'] ?? 'E', 0, 1) . substr($elder['last_name'] ?? '', 0, 1)) ?>
              </div>
              <img id="elderHeaderAvatar" src="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid rgba(255,255,255,0.6);display:none;box-shadow:0 4px 16px rgba(0,0,0,0.2);">
            <?php endif; ?>
            <div style="position:absolute;bottom:0;right:0;width:26px;height:26px;border-radius:50%;background:rgba(255,255,255,0.9);border:2px solid rgba(255,255,255,0.6);display:flex;align-items:center;justify-content:center;box-shadow:0 2px 6px rgba(0,0,0,0.15);">
              <svg class="icon icon-sm" style="color:var(--bee-d);width:13px;height:13px;"><use href="#icon-camera"/></svg>
            </div>
          </div>
          <!-- Name + meta -->
          <div style="flex:1;min-width:0;position:relative;z-index:1;">
            <div style="font-family:'Nunito',sans-serif;font-size:1.4rem;font-weight:900;color:#fff;letter-spacing:-0.3px;margin-bottom:5px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;"><?= $elderName ?></div>
            <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-bottom:6px;">
              <span style="font-family:'Nunito',sans-serif;font-size:0.78rem;color:rgba(255,255,255,0.7);font-weight:600;">USR-<?= str_pad($elder['id'] ?? 0, 3, '0', STR_PAD_LEFT) ?></span>
              <?php if (!empty($elder['blood_type'])): ?><span class="badge" style="background:rgba(255,255,255,0.2);color:#fff;border:1px solid rgba(255,255,255,0.35);font-size:0.68rem;"><?= htmlspecialchars($elder['blood_type']) ?></span><?php endif; ?>
              <?php if (!empty($elder['allergies'])): ?><span class="badge" style="background:rgba(255,255,255,0.15);color:#fff;border:1px solid rgba(255,255,255,0.25);font-size:0.62rem;"><svg class="icon icon-sm" style="width:10px;height:10px;stroke-width:3;"><use href="#icon-alert-triangle"/></svg> <?= htmlspecialchars($elder['allergies']) ?></span><?php endif; ?>
            </div>
            <?php if (!empty($elder['user_DateAdded'] ?? $elder['date_added'] ?? '')): ?>
            <div style="font-size:0.72rem;color:rgba(255,255,255,0.55);font-weight:600;display:flex;align-items:center;gap:5px;">
              <svg class="icon icon-sm" style="width:11px;height:11px;opacity:0.55;"><use href="#icon-calendar"/></svg>
              Member since <?= date('F Y', strtotime($elder['user_DateAdded'] ?? $elder['date_added'])) ?>
            </div>
            <?php endif; ?>
          </div>
        </div>

        <form id="removePhotoFormElder" method="POST" action="index.php?page=elder&tab=profile" style="display:none;">
          <input type="hidden" name="_action" value="remove_photo">
        </form>

        <!-- Main 2-column grid -->
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:20px;align-items:start;">

          <!-- LEFT COLUMN -->
          <div style="display:flex;flex-direction:column;gap:20px;">

            <!-- Personal Info -->
            <div class="e-card e-card-p">
              <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
                <div style="width:34px;height:34px;border-radius:10px;background:var(--bee-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--bee-d);"><use href="#icon-user"/></svg></div>
                <div style="flex:1;"><div style="font-family:'Nunito',sans-serif;font-size:0.95rem;font-weight:800;color:var(--ink);">Personal Information</div><div class="tiny text-muted">Your basic details</div></div>
                <button type="button" class="btn btn-icon-hover btn-sm" onclick="document.getElementById('editElderPersonalModal').classList.remove('hidden')">
                  <svg class="icon icon-sm"><use href="#icon-edit"/></svg><span>Edit</span>
                </button>
              </div>
              <div style="display:flex;flex-direction:column;gap:12px;">
                <div style="display:flex;gap:12px;">
                  <div style="flex:1;"><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">First Name</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($elder['first_name'] ?? '—') ?></div></div>
                  <div style="flex:1;"><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Last Name</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($elder['last_name'] ?? '—') ?></div></div>
                </div>
                <div><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Phone Number</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($elder['phone'] ?? '') ?: '—' ?></div></div>
                <div style="display:flex;gap:12px;">
                  <div style="flex:1;"><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Blood Type</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($elder['blood_type'] ?? '') ?: '—' ?></div></div>
                  <div style="flex:1;"><div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:3px;">Allergies</div><div class="small fw-700" style="color:var(--ink);"><?= htmlspecialchars($elder['allergies'] ?? '') ?: '—' ?></div></div>
                </div>
              </div>
            </div>

            <!-- Change Password -->
            <div class="e-card e-card-p">
              <div style="display:flex;align-items:center;gap:10px;margin-bottom:18px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
                <div style="width:34px;height:34px;border-radius:10px;background:rgba(239,68,68,0.1);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--red);"><use href="#icon-lock"/></svg></div>
                <div><div style="font-family:'Nunito',sans-serif;font-size:0.95rem;font-weight:800;color:var(--ink);">Change Password</div><div class="tiny text-muted">Update your login credentials</div></div>
              </div>
              <form method="POST" action="index.php?page=elder&tab=profile" data-guard>
                <input type="hidden" name="_action" value="change_password">
                <div class="form-group"><label class="form-label">Current Password <span class="req">*</span></label>
                  <div style="position:relative;"><input class="form-control" type="password" name="current_password" id="epw_current" placeholder="Your current password" required style="padding-right:42px;">
                    <button type="button" onclick="toggleElderPw('epw_current',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;"><svg class="icon icon-sm"><use href="#icon-eye"/></svg></button>
                  </div>
                </div>
                <div class="form-group"><label class="form-label">New Password <span class="req">*</span></label>
                  <div style="position:relative;"><input class="form-control" type="password" name="new_password" id="epw_new" placeholder="At least 8 characters" minlength="8" required style="padding-right:42px;">
                    <button type="button" onclick="toggleElderPw('epw_new',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;"><svg class="icon icon-sm"><use href="#icon-eye"/></svg></button>
                  </div>
                </div>
                <div class="form-group" style="margin-bottom:16px;"><label class="form-label">Confirm New Password <span class="req">*</span></label>
                  <div style="position:relative;"><input class="form-control" type="password" name="confirm_password" id="epw_confirm" placeholder="Repeat new password" required style="padding-right:42px;">
                    <button type="button" onclick="toggleElderPw('epw_confirm',this)" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--muted);padding:4px;display:flex;align-items:center;"><svg class="icon icon-sm"><use href="#icon-eye"/></svg></button>
                  </div>
                </div>
                <button type="submit" class="btn btn-brand" style="width:100%;">Update Password</button>
              </form>
            </div>

          </div><!-- end left column -->

          <!-- RIGHT COLUMN -->
          <div style="display:flex;flex-direction:column;gap:20px;">

            <!-- Connect Code -->
            <div class="e-card e-card-p">
              <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
                <div style="width:34px;height:34px;border-radius:10px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-link"/></svg></div>
                <div><div style="font-family:'Nunito',sans-serif;font-size:0.95rem;font-weight:800;color:var(--ink);">My Connect Code</div><div class="tiny text-muted">Share with family to link accounts</div></div>
              </div>
              <div style="display:flex;flex-direction:column;align-items:center;gap:12px;">
                <div style="padding:10px;background:#fff;border-radius:14px;border:1.5px solid var(--bee-l);box-shadow:0 2px 8px rgba(0,0,0,0.06);">
                  <img src="index.php?page=api&action=qr&code=<?= urlencode($elder['pairing_code'] ?? '') ?>" alt="QR Code" style="width:160px;height:160px;border-radius:8px;display:block;">
                </div>
                <div style="text-align:center;">
                  <div class="tiny text-muted fw-700" style="text-transform:uppercase;letter-spacing:0.5px;margin-bottom:6px;">Your Code</div>
                  <div class="e-pair-code" id="pairCodeText" style="font-size:1.1rem;margin-bottom:10px;"><?= htmlspecialchars($elder['pairing_code'] ?? 'WB-??????') ?></div>
                  <button type="button" id="copyCodeBtn" onclick="copyPairCode()" title="Copy code"
                    style="background:var(--canvas-2);border:1.5px solid var(--rule);border-radius:8px;cursor:pointer;color:var(--muted);padding:6px 12px;display:inline-flex;align-items:center;gap:5px;font-family:'Nunito',sans-serif;font-size:0.78rem;font-weight:700;transition:background 0.15s,color 0.15s;"
                    onmouseenter="this.style.background='var(--brand-ll)';this.style.color='var(--brand-dd)';this.style.borderColor='var(--brand-l)'"
                    onmouseleave="this.style.background='var(--canvas-2)';this.style.color='var(--muted)';this.style.borderColor='var(--rule)'">
                    <svg class="icon icon-sm" id="copyCodeIcon"><use href="#icon-copy"/></svg>
                    <span id="copyCodeLabel">Copy Code</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- Location Sharing -->
            <div class="e-card e-card-p" id="locationCard">
              <div style="display:flex;align-items:center;gap:10px;margin-bottom:14px;padding-bottom:14px;border-bottom:1.5px solid var(--rule);">
                <div style="width:34px;height:34px;border-radius:10px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-map-pin"/></svg>
                </div>
                <div style="flex:1;">
                  <div style="font-family:'Nunito',sans-serif;font-size:0.95rem;font-weight:800;color:var(--ink);">Location Sharing</div>
                  <div class="tiny text-muted">Used when you send an SOS alert</div>
                </div>
                <span id="locBadge" class="badge badge-neutral" style="font-size:0.65rem;flex-shrink:0;">Off</span>
              </div>
              <div id="locStatusBox" style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:12px 14px;margin-bottom:12px;display:flex;align-items:center;gap:10px;">
                <svg class="icon icon-sm" style="color:var(--muted-2);flex-shrink:0;"><use href="#icon-map-pin"/></svg>
                <div class="tiny text-muted" id="locStatusText">Location sharing is off. Enable it so your family can see where you are during an emergency.</div>
              </div>
              <button type="button" id="locToggleBtn" onclick="toggleLocationSharing()"
                style="width:100%;padding:10px;border-radius:10px;border:none;background:var(--brand);color:#fff;font-family:'Nunito',sans-serif;font-size:0.88rem;font-weight:800;cursor:pointer;display:flex;align-items:center;justify-content:center;gap:8px;transition:background 0.15s;">
                <svg class="icon icon-sm"><use href="#icon-map-pin"/></svg>
                <span id="locToggleLabel">Enable Location</span>
              </button>
            </div>

            <!-- My Family -->
            <div class="e-card">
              <div style="padding:16px 18px;border-bottom:1.5px solid var(--rule);display:flex;align-items:center;gap:10px;">
                <div style="width:34px;height:34px;border-radius:10px;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg class="icon icon-sm" style="color:var(--brand);"><use href="#icon-heart"/></svg></div>
                <div><div class="small fw-800">My Family</div><div class="tiny text-muted">Caregivers linked to your account</div></div>
              </div>
              <div style="padding:16px 18px;">
                <?php if (!empty($linked_managers)): ?>
                <?php foreach ($linked_managers as $mgr):
                  $mgrFirst = $mgr['cm_FirstName'] ?? '';
                  $mgrLast  = $mgr['cm_LastName']  ?? '';
                  $mgrName  = trim($mgrFirst . ' ' . $mgrLast) ?: 'Caregiver';
                  $mgrEmail = $mgr['cm_Email']       ?? '';
                  $mgrPhone = $mgr['cm_PhoneNumber'] ?? '';
                  $mgrPhoto = $mgr['cm_PhotoURL']    ?? '';
                  $initials = strtoupper(substr($mgrFirst, 0, 1) . substr($mgrLast, 0, 1));
                ?>
                <div style="display:flex;align-items:center;gap:12px;background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:12px 14px;margin-bottom:10px;">
                  <?php if (!empty($mgrPhoto)): ?>
                    <img src="<?= htmlspecialchars($mgrPhoto) ?>" style="width:42px;height:42px;border-radius:50%;object-fit:cover;border:2px solid var(--brand-l);flex-shrink:0;">
                  <?php else: ?>
                    <div style="width:42px;height:42px;border-radius:50%;background:var(--brand-ll);border:2px solid var(--brand-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-weight:900;font-size:0.9rem;color:var(--brand-dd);"><?= $initials ?: '?' ?></div>
                  <?php endif; ?>
                  <div style="flex:1;min-width:0;">
                    <div class="small fw-800" style="color:var(--ink);"><?= htmlspecialchars($mgrName) ?></div>
                    <div class="tiny text-muted" style="margin-top:2px;">
                      <?php if (!empty($mgrEmail)): ?><?= htmlspecialchars($mgrEmail) ?><?php endif; ?>
                      <?php if (!empty($mgrPhone)): ?> · <?= htmlspecialchars($mgrPhone) ?><?php endif; ?>
                    </div>
                  </div>
                  <span class="badge badge-brand" style="font-size:0.6rem;flex-shrink:0;">Caregiver</span>
                </div>
                <?php endforeach; ?>
                <?php else: ?>
                <div style="background:var(--canvas);border:1.5px solid var(--rule);border-radius:var(--r-lg);padding:20px;text-align:center;">
                  <svg class="icon icon-lg" style="color:var(--muted-2);margin-bottom:6px;"><use href="#icon-heart"/></svg>
                  <div class="small text-muted">No family linked yet.</div>
                  <div class="tiny text-muted" style="margin-top:4px;">Share your connect code with a caregiver to link accounts.</div>
                </div>
                <?php endif; ?>
              </div>
            </div>

          </div><!-- end right column -->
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
        <div class="form-group" style="text-align:center;padding-bottom:16px;margin-bottom:4px;border-bottom:1.5px solid var(--rule);">
          <div style="position:relative;width:80px;margin:0 auto 10px;">
            <?php if (!empty($elder['user_PhotoURL'])): ?>
              <img id="elderPhotoPreview" src="<?= htmlspecialchars($elder['user_PhotoURL']) ?>" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--bee);display:block;">
            <?php else: ?>
              <div id="elderPhotoPlaceholder" style="width:80px;height:80px;border-radius:50%;background:var(--bee-ll);border:3px solid var(--bee);display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:900;color:var(--bee-d);">
                <?= strtoupper(substr($elder['first_name'] ?? 'E', 0, 1) . substr($elder['last_name'] ?? '', 0, 1)) ?>
              </div>
              <img id="elderPhotoPreview" src="" style="width:80px;height:80px;border-radius:50%;object-fit:cover;border:3px solid var(--bee);display:none;">
            <?php endif; ?>
          </div>
          <div style="display:flex;gap:8px;justify-content:center;">
            <label class="btn btn-sm btn-ghost" style="cursor:pointer;">
              <svg class="icon icon-sm"><use href="#icon-camera"/></svg> Change Photo
              <input type="file" name="profile_photo" accept="image/*" style="display:none;" onchange="previewElderPhoto(this)">
            </label>
            <?php if (!empty($elder['user_PhotoURL'])): ?>
            <button type="button" class="btn btn-sm btn-ghost" style="color:var(--red);border-color:var(--red-l);" onclick="document.getElementById('editElderPersonalModal').classList.add('hidden');showConfirmModal('Remove Photo','Remove your profile photo?',function(){document.getElementById('removePhotoFormElder').submit();})">
              <svg class="icon icon-sm"><use href="#icon-trash"/></svg> Remove
            </button>
            <?php endif; ?>
          </div>
        </div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group"><label class="form-label">First Name <span class="req">*</span></label><input class="form-control" name="first_name" value="<?= htmlspecialchars($elder['first_name'] ?? '') ?>" required></div>
          <div class="form-group"><label class="form-label">Last Name <span class="req">*</span></label><input class="form-control" name="last_name" value="<?= htmlspecialchars($elder['last_name'] ?? '') ?>" required></div>
        </div>
        <div class="form-group"><label class="form-label">Phone Number</label><input class="form-control" type="tel" name="phone" value="<?= htmlspecialchars($elder['phone'] ?? '') ?>" placeholder="e.g. 09XX-XXX-XXXX"></div>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;">
          <div class="form-group">
            <label class="form-label">Blood Type</label>
            <select class="form-control" name="blood_type">
              <option value="">— Select —</option>
              <?php foreach (['A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
              <option value="<?= $bt ?>" <?= ($elder['blood_type'] ?? '') === $bt ? 'selected' : '' ?>><?= $bt ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group" style="margin-bottom:0;"><label class="form-label">Allergies</label><input class="form-control" name="allergies" value="<?= htmlspecialchars($elder['allergies'] ?? '') ?>" placeholder="e.g. Penicillin, Peanuts"></div>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-ghost" onclick="document.getElementById('editElderPersonalModal').classList.add('hidden')">Cancel</button>
        <button type="submit" class="btn btn-brand">Save Changes</button>
      </div>
    </form>
  </div>
</div>

<script src="assets/js/app.js?v=<?= time() ?>"></script>
<script>
function copyPairCode() {
  const code = document.getElementById('pairCodeText')?.textContent?.trim();
  if (!code) return;
  navigator.clipboard.writeText(code).then(() => {
    const icon  = document.getElementById('copyCodeIcon');
    const label = document.getElementById('copyCodeLabel');
    const btn   = document.getElementById('copyCodeBtn');
    if (icon)  icon.querySelector('use').setAttribute('href', '#icon-check');
    if (label) label.textContent = 'Copied!';
    if (btn)   { btn.style.background = 'var(--brand-ll)'; btn.style.color = 'var(--brand-dd)'; btn.style.borderColor = 'var(--brand-l)'; }
    setTimeout(() => {
      if (icon)  icon.querySelector('use').setAttribute('href', '#icon-copy');
      if (label) label.textContent = 'Copy Code';
      if (btn)   { btn.style.background = 'var(--canvas-2)'; btn.style.color = 'var(--muted)'; btn.style.borderColor = 'var(--rule)'; }
    }, 2000);
  }).catch(() => showToast('error', 'Could not copy. Please copy manually.'));
}
function previewElderPhoto(input) {
  if (!input.files || !input.files[0]) return;
  const reader = new FileReader();
  reader.onload = function(e) {
    // Update modal preview
    const preview     = document.getElementById('elderPhotoPreview');
    const placeholder = document.getElementById('elderPhotoPlaceholder');
    if (preview)     { preview.src = e.target.result; preview.style.display = 'block'; }
    if (placeholder) placeholder.style.display = 'none';
    // Update header avatar in real time
    const headerAvatar   = document.getElementById('elderHeaderAvatar');
    const headerInitials = document.getElementById('elderHeaderInitials');
    if (headerAvatar)   { headerAvatar.src = e.target.result; headerAvatar.style.display = 'block'; }
    if (headerInitials) headerInitials.style.display = 'none';
  };
  reader.readAsDataURL(input.files[0]);
}
function toggleElderPw(id, btn) {
  const input = document.getElementById(id);
  const icon  = btn.querySelector('use');
  if (!input || !icon) return;
  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  icon.setAttribute('href', isHidden ? '#icon-eye-off' : '#icon-eye');
}

// ── Location Sharing ──────────────────────────────────────────────────────
let locWatchId = null;

function applyLocUI(enabled, lat, lon) {
  const badge      = document.getElementById('locBadge');
  const statusBox  = document.getElementById('locStatusBox');
  const statusText = document.getElementById('locStatusText');
  const toggleBtn  = document.getElementById('locToggleBtn');
  const toggleLbl  = document.getElementById('locToggleLabel');
  if (!badge) return;

  if (enabled && lat && lon) {
    badge.textContent = 'On';
    badge.className   = 'badge badge-brand';
    badge.style.background = '#dcfce7';
    badge.style.color      = '#16a34a';
    badge.style.border     = '1.5px solid #bbf7d0';
    statusBox.style.background   = '#f0fdf4';
    statusBox.style.borderColor  = '#bbf7d0';
    statusText.innerHTML = `<svg class="icon icon-sm" style="color:#16a34a;flex-shrink:0;"><use href="#icon-check-circle"/></svg>
      <span style="color:#15803d;">Location active · <b>${parseFloat(lat).toFixed(4)}, ${parseFloat(lon).toFixed(4)}</b></span>`;
    toggleBtn.style.background = '#dc2626';
    toggleLbl.textContent = 'Disable Location';
  } else if (enabled) {
    badge.textContent = 'Getting…';
    badge.className   = 'badge';
    statusText.textContent = 'Acquiring your location…';
    toggleBtn.style.background = '#dc2626';
    toggleLbl.textContent = 'Disable Location';
  } else {
    badge.textContent = 'Off';
    badge.className   = 'badge badge-neutral';
    badge.style.background = '';
    badge.style.color      = '';
    badge.style.border     = '';
    statusBox.style.background  = '';
    statusBox.style.borderColor = '';
    statusText.textContent = 'Location sharing is off. Enable it so your family can see where you are during an emergency.';
    toggleBtn.style.background = 'var(--brand)';
    toggleLbl.textContent = 'Enable Location';
  }
}

function toggleLocationSharing() {
  const enabled = localStorage.getItem('wb_loc_enabled') === '1';
  if (enabled) {
    // Disable
    localStorage.setItem('wb_loc_enabled', '0');
    localStorage.removeItem('wb_loc_lat');
    localStorage.removeItem('wb_loc_lon');
    if (locWatchId !== null) { navigator.geolocation.clearWatch(locWatchId); locWatchId = null; }
    applyLocUI(false, null, null);
    if (typeof showToast === 'function') showToast('info', 'Location sharing disabled.');
  } else {
    // Enable — request permission
    if (!navigator.geolocation) {
      if (typeof showToast === 'function') showToast('error', 'Geolocation is not supported by your browser.');
      return;
    }
    localStorage.setItem('wb_loc_enabled', '1');
    applyLocUI(true, null, null);
    startLocationWatch();
    if (typeof showToast === 'function') showToast('success', 'Location sharing enabled.');
  }
}

function startLocationWatch() {
  if (locWatchId !== null) return;
  locWatchId = navigator.geolocation.watchPosition(
    function(pos) {
      const lat = pos.coords.latitude.toFixed(6);
      const lon = pos.coords.longitude.toFixed(6);
      localStorage.setItem('wb_loc_lat', lat);
      localStorage.setItem('wb_loc_lon', lon);
      applyLocUI(true, lat, lon);
    },
    function(err) {
      localStorage.setItem('wb_loc_enabled', '0');
      localStorage.removeItem('wb_loc_lat');
      localStorage.removeItem('wb_loc_lon');
      applyLocUI(false, null, null);
      if (typeof showToast === 'function') showToast('error', 'Location access denied. Please allow location in your browser settings.');
    },
    { enableHighAccuracy: true, maximumAge: 30000, timeout: 10000 }
  );
}

// Init on page load
(function() {
  const enabled = localStorage.getItem('wb_loc_enabled') === '1';
  const lat     = localStorage.getItem('wb_loc_lat');
  const lon     = localStorage.getItem('wb_loc_lon');
  applyLocUI(enabled, lat, lon);
  if (enabled) startLocationWatch();
})();
</script>
</body></html>