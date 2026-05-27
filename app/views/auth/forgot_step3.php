<?php $pageTitle = 'Set New Password'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<style>
body { background: linear-gradient(145deg, #0F2235 0%, #1A3A55 40%, #0D2840 100%); min-height: 100vh; }
</style>
<div class="auth-bg-grid"></div>
<div class="auth-orb-1"></div>
<div class="auth-orb-2"></div>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;">
  <div class="auth-card" style="max-width:400px;width:100%;">
    <div class="auth-logo">
      <div class="auth-logo-icon">
        <img src="assets/images/logo/final_logo.jpg" width="48" height="48" alt="WarmBee Logo" style="border-radius:22%;object-fit:cover;width:48px;height:48px;">
      </div>
      <span class="auth-logo-name">Warm<span class="bee">Bee</span></span>
    </div>
    <div style="text-align:center;margin-bottom:24px;">
      <div style="width:56px;height:56px;border-radius:50%;background:#dcfce7;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
        <svg class="icon" style="color:#16a34a;width:28px;height:28px;"><use href="#icon-check-circle"/></svg>
      </div>
      <div style="font-size:1.15rem;font-weight:800;color:#fff;">Set New Password</div>
      <div style="font-size:0.85rem;color:rgba(255,255,255,0.5);margin-top:6px;">Identity verified. Choose a new password.</div>
    </div>
    <?php if (!empty($error)): ?>
    <div style="background:var(--red-l);border:1.5px solid var(--red);border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:0.85rem;font-weight:700;color:var(--red);text-align:center;">
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>
    <form method="POST" action="index.php?page=forgot&step=reset" autocomplete="off">
      <label class="auth-label">New Password</label>
      <div class="pw-wrap" style="position:relative;display:flex;align-items:center;width:100%;margin-bottom:14px;">
        <input class="auth-input" type="password" name="password" id="newPass" placeholder="Min. 8 characters" minlength="8" required style="padding-right:46px;flex:1;width:100%;margin-bottom:0;">
        <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
          <img src="assets/images/hide.png" alt="Show" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
        </button>
      </div>
      <label class="auth-label">Confirm New Password</label>
      <div class="pw-wrap" style="position:relative;display:flex;align-items:center;width:100%;">
        <input class="auth-input" type="password" name="confirm" id="confirmPass" placeholder="Re-enter password" required style="padding-right:46px;flex:1;width:100%;margin-bottom:0;">
        <button type="button" tabindex="-1" style="position:absolute;right:10px;background:transparent;border:none;cursor:pointer;padding:0;display:flex;align-items:center;opacity:0.6;" onclick="togglePasswordVisibility(this)">
          <img src="assets/images/hide.png" alt="Show" width="28" height="28" style="width:28px;height:28px;object-fit:contain;border-radius:50%;">
        </button>
      </div>
      <button type="submit" class="auth-btn" style="margin-top:20px;" onclick="return validateReset();">Save New Password</button>
    </form>
  </div>
</div>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
function validateReset() {
  const p = document.getElementById('newPass').value;
  const c = document.getElementById('confirmPass').value;
  if (p.length < 8) { showToast('error', 'Password must be at least 8 characters.'); return false; }
  if (p !== c)      { showToast('error', 'Passwords do not match.'); return false; }
  return true;
}
</script>
</body>
</html>
