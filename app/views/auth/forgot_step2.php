<?php $pageTitle = 'Verify Identity'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<style>
body { background: linear-gradient(145deg, #F4F9FF 0%, #E6F0FA 50%, #F5F8FF 100%); min-height: 100vh; overflow-y: auto; }
</style>
<div class="auth-bg-grid"></div>
<div class="auth-orb-1"></div>
<div class="auth-orb-2"></div>
<a href="index.php?page=welcome#login" style="position:fixed;top:16px;left:16px;z-index:100;display:flex;align-items:center;gap:6px;background:rgba(255,255,255,0.9);backdrop-filter:blur(10px);border:1px solid #E2E8F0;border-radius:100px;padding:10px 18px 10px 14px;font-size:0.82rem;font-weight:700;color:#334155;text-decoration:none;box-shadow:0 2px 8px rgba(0,0,0,0.06);transition:background 0.15s;">
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
  Back to Login
</a>
<div class="auth-wrap">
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
      <?php if (!empty($setupSecret) && !empty($qrDataUri)): ?>
      <div style="font-size:1.15rem;font-weight:800;color:var(--bee);">Set Up 2FA to Continue</div>
      <div style="font-size:0.82rem;color:#64748B;margin-top:6px;">Scan this QR code with your authenticator app (Google Authenticator, Authy, etc.), then enter the 6-digit code below.</div>
      <div style="margin:18px auto;display:inline-block;padding:10px;background:#fff;border-radius:14px;border:2px solid var(--rule);">
        <img src="<?= $qrDataUri ?>" width="180" height="180" alt="2FA QR Code" style="display:block;border-radius:6px;">
      </div>
      <div style="font-size:0.88rem;color:#64748B;margin-top:12px;">Manual key:</div>
      <div style="font-family:'DM Mono',monospace;letter-spacing:3px;color:#0F172A;font-weight:800;font-size:1.1rem;margin-top:6px;word-break:break-all;"><?= htmlspecialchars(chunk_split($setupSecret, 4, ' ')) ?></div>
      <?php else: ?>
      <div style="font-size:1.15rem;font-weight:800;color:var(--bee);">Verify Your Identity</div>
      <div style="font-size:0.85rem;color:#64748B;margin-top:6px;">Enter the 6-digit code from your authenticator app.</div>
      <?php endif; ?>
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
