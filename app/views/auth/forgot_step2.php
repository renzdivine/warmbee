<?php $pageTitle = 'Verify Identity'; ?>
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
      <div style="width:56px;height:56px;border-radius:50%;background:var(--brand-ll);display:flex;align-items:center;justify-content:center;margin:0 auto 14px;">
        <svg class="icon" style="color:var(--bee);width:28px;height:28px;"><use href="#icon-shield"/></svg>
      </div>
      <div style="font-size:1.15rem;font-weight:800;color:var(--bee);">Verify Your Identity</div>
      <div style="font-size:0.85rem;color:rgba(255,255,255,0.5);margin-top:6px;">Enter the 6-digit code from your authenticator app.</div>
    </div>
    <?php if (!empty($error)): ?>
    <div style="background:var(--red-l);border:1.5px solid var(--red);border-radius:12px;padding:12px 16px;margin-bottom:16px;font-size:0.85rem;font-weight:700;color:var(--red);text-align:center;">
      <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>
    <form method="POST" action="index.php?page=forgot&step=verify" autocomplete="off">
      <label class="auth-label">Authentication Code</label>
      <input
        class="auth-input"
        type="text"
        name="otp"
        id="forgotOtp"
        placeholder="000000"
        maxlength="6"
        pattern="[0-9]{6}"
        inputmode="numeric"
        autofocus
        required
        style="text-align:center;font-size:1.6rem;font-family:'DM Mono',monospace;letter-spacing:6px;font-weight:700;">
      <button type="submit" class="auth-btn" style="margin-top:20px;">Verify Identity</button>
    </form>
    <div style="text-align:center;margin-top:16px;">
      <a href="index.php?page=forgot" style="font-size:0.82rem;color:rgba(255,255,255,0.4);text-decoration:none;font-weight:600;">← Back</a>
    </div>
  </div>
</div>
<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
const otpInput = document.getElementById('forgotOtp');
if (otpInput) {
  otpInput.addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '').slice(0, 6);
  });
}
</script>
</body>
</html>
