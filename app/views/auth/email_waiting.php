<?php $pageTitle = 'Verify Email'; ?>
<?php require __DIR__ . '/../partials/head.php'; ?>
<?php require __DIR__ . '/../partials/icons.php'; ?>
<style>
body { background: linear-gradient(145deg, #F4F9FF 0%, #E6F0FA 50%, #F5F8FF 100%); min-height: 100vh; margin: 0; display: flex; align-items: center; justify-content: center; }
@media (max-width: 600px) {
  .auth-card { padding: 28px 20px !important; max-width: 100% !important; }
}
</style>
<div class="auth-bg-grid"></div>
<div class="auth-orb-1"></div>
<div class="auth-orb-2"></div>
<a href="index.php?page=welcome#login" style="position:fixed;top:16px;left:16px;z-index:100;display:flex;align-items:center;gap:6px;background:rgba(255,255,255,0.9);backdrop-filter:blur(10px);border:1px solid #E2E8F0;border-radius:100px;padding:10px 18px 10px 14px;font-size:0.82rem;font-weight:700;color:#334155;text-decoration:none;box-shadow:0 2px 8px rgba(0,0,0,0.06);">
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
  Cancel
</a>
<div style="min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px;">
  <div class="auth-card" style="max-width:400px;width:100%;text-align:center;padding:40px 32px;">

    <!-- Logo -->
    <div class="auth-logo" style="margin-bottom:28px;">
      <span class="auth-logo-name">Warm<span class="bee">Bee</span></span>
    </div>

    <!-- Open envelope icon -->
    <div style="margin:0 auto 28px;">
      <div id="mailAnim" style="width:76px;height:76px;border-radius:50%;background:#FFFBEB;border:2px solid #F59E0B;display:flex;align-items:center;justify-content:center;margin:0 auto;animation:mailPulse 2.5s ease-in-out infinite;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#D97706" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
          <path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"/>
          <path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"/>
        </svg>
      </div>
    </div>

    <!-- Heading -->
    <div style="font-size:1.4rem;font-weight:800;color:#1E293B;margin-bottom:10px;">Check your email</div>
    <div style="font-size:0.85rem;color:#64748B;line-height:1.7;margin-bottom:32px;">
      We sent a verification link to<br>
      <strong style="color:#1E293B;"><?= htmlspecialchars($email ?? '') ?></strong>
    </div>

    <!-- Status indicator with pulsing dot -->
    <div id="waitStatus" style="display:flex;align-items:center;gap:10px;padding:14px 18px;background:#F8FAFC;border:1px solid #E2E8F0;border-radius:12px;margin-bottom:16px;">
      <div id="waitDot" style="width:9px;height:9px;border-radius:50%;background:#94A3B8;animation:dotPulse 2s ease-in-out infinite;flex-shrink:0;"></div>
      <span id="waitText" style="font-size:0.82rem;font-weight:600;color:#64748B;">Waiting for confirmation...</span>
    </div>

    <!-- Timer row — two-column: label left, countdown right -->
    <div id="timerRow" style="display:flex;align-items:center;justify-content:space-between;padding:13px 18px;background:#FFFBEB;border:1.5px solid #FCD34D;border-radius:12px;margin-bottom:20px;">
      <span style="font-size:0.75rem;font-weight:700;color:#92400E;text-transform:uppercase;letter-spacing:0.5px;">Link expires in</span>
      <span id="countdownTimer" style="font-size:1.05rem;font-weight:900;color:#D97706;font-family:'DM Mono',monospace;letter-spacing:1px;">15:00</span>
    </div>

    <!-- Hint box — subtle left-border note -->
    <div style="border-left:3px solid #CBD5E1;padding:12px 16px;text-align:left;margin-bottom:28px;border-radius:0 8px 8px 0;background:#F8FAFC;">
      <div style="display:flex;align-items:flex-start;gap:8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#94A3B8" stroke-width="2" stroke-linecap="round" style="flex-shrink:0;margin-top:2px;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="16" x2="12" y2="12"/><line x1="12" y1="8" x2="12.01" y2="8"/></svg>
        <span style="font-size:0.78rem;color:#475569;line-height:1.7;">
          Can't find the email? Check your <strong>Spam</strong> or <strong>Junk</strong> folder. It was sent from <strong style="color:#1E293B;">warmbee@bsit2a.com</strong>.
        </span>
      </div>
    </div>

    <!-- Divider -->
    <div style="border-top:1px solid #E2E8F0;margin-bottom:20px;"></div>

    <!-- Resend row -->
    <div style="font-size:0.82rem;color:#94A3B8;">
      Didn't get it?&nbsp; <button onclick="resendEmail()" id="resendBtn" style="background:none;border:none;color:#2E9AB8;font-weight:700;cursor:pointer;font-size:0.82rem;font-family:inherit;text-decoration:underline;text-underline-offset:3px;">Resend email</button>
    </div>

  </div>
</div>

<style>
@keyframes mailPulse {
  0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(245,158,11,0.12); }
  50% { transform: scale(1.03); box-shadow: 0 0 0 12px rgba(245,158,11,0); }
}
@keyframes dotPulse {
  0%, 100% { opacity: 0.4; transform: scale(1); }
  50% { opacity: 1; transform: scale(1.4); }
}
</style>

<script src="assets/js/app.js?v=<?= APP_VER ?>"></script>
<script>
var token = '<?= htmlspecialchars($token ?? '') ?>';
var purpose = '<?= htmlspecialchars($purpose ?? 'forgot') ?>';
var pollInterval = null;

function checkStatus() {
  fetch('index.php?page=api&action=email_verify_status&token=' + encodeURIComponent(token))
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.confirmed) {
        clearInterval(pollInterval);
        document.getElementById('waitDot').style.background = '#22C55E';
        document.getElementById('waitDot').style.animation = 'none';
        document.getElementById('waitText').textContent = 'Verified! Redirecting...';
        document.getElementById('waitText').style.color = '#16A34A';
        document.getElementById('mailAnim').style.background = '#F0FDF4';
        document.getElementById('mailAnim').style.borderColor = '#86EFAC';
        document.getElementById('mailAnim').querySelector('svg').style.stroke = '#16A34A';
        setTimeout(function() {
          if (purpose === 'register') {
            window.location.href = 'index.php?page=welcome#login';
          } else {
            window.location.href = 'index.php?page=forgot&step=verify';
          }
        }, 1500);
      } else if (data.denied) {
        clearInterval(pollInterval);
        document.getElementById('waitDot').style.background = '#EF4444';
        document.getElementById('waitDot').style.animation = 'none';
        document.getElementById('waitText').textContent = 'Request denied. Redirecting...';
        document.getElementById('waitText').style.color = '#EF4444';
        setTimeout(function() { window.location.href = 'index.php?page=welcome#login'; }, 2000);
      }
    }).catch(function() {});
}

function resendEmail() {
  var btn = document.getElementById('resendBtn');
  btn.textContent = 'Sending...';
  btn.disabled = true;
  btn.style.opacity = '0.5';
  btn.style.cursor = 'not-allowed';
  fetch('index.php?page=api&action=resend_email&token=' + encodeURIComponent(token))
    .then(function(r) { return r.json(); })
    .then(function(data) {
      if (data.success) {
        btn.textContent = 'Sent!';
        btn.style.color = '#16A34A';
        btn.style.opacity = '1';
        setTimeout(function() {
          btn.textContent = 'Resend email';
          btn.style.color = '#2E9AB8';
          btn.disabled = false;
          btn.style.cursor = 'pointer';
        }, 5000);
      } else {
        btn.textContent = 'Failed — try again';
        btn.style.color = '#EF4444';
        btn.style.opacity = '1';
        btn.disabled = false;
        btn.style.cursor = 'pointer';
      }
    }).catch(function() {
      btn.textContent = 'Resend email';
      btn.style.color = '#2E9AB8';
      btn.style.opacity = '1';
      btn.disabled = false;
      btn.style.cursor = 'pointer';
    });
}

pollInterval = setInterval(checkStatus, 3000);
checkStatus();

// Live countdown timer (15 minutes) — turns red under 1 minute
(function() {
  var totalSeconds = 15 * 60;
  var timerEl = document.getElementById('countdownTimer');
  var timerRow = document.getElementById('timerRow');
  function tick() {
    if (totalSeconds <= 0) {
      timerEl.textContent = 'Expired';
      timerEl.style.color = '#DC2626';
      timerRow.style.borderColor = '#FCA5A5';
      timerRow.style.background = '#FEF2F2';
      clearInterval(pollInterval);
      document.getElementById('waitDot').style.background = '#EF4444';
      document.getElementById('waitDot').style.animation = 'none';
      document.getElementById('waitText').textContent = 'Link expired — please resend.';
      document.getElementById('waitText').style.color = '#EF4444';
      return;
    }
    var m = Math.floor(totalSeconds / 60);
    var s = totalSeconds % 60;
    timerEl.textContent = m + ':' + (s < 10 ? '0' : '') + s;
    if (totalSeconds <= 60) {
      timerEl.style.color = '#DC2626';
      timerRow.style.borderColor = '#FCA5A5';
      timerRow.style.background = '#FEF2F2';
    }
    totalSeconds--;
  }
  tick();
  setInterval(tick, 1000);
})();
</script>
</body>
</html>
