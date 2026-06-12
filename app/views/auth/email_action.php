<?php $pageTitle = 'Email Verification'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $actionResult === 'confirmed' ? 'Verified' : ($actionResult === 'denied' ? 'Denied' : 'Error') ?> – WarmBee</title>
  <link rel="icon" type="image/png" href="assets/images/logo/final_logo_round.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
  <style>
    *{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:linear-gradient(145deg,#F4F9FF 0%,#E6F0FA 50%,#F5F8FF 100%);min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
    .card{background:#fff;border-radius:24px;padding:40px 32px;max-width:400px;width:100%;text-align:center;box-shadow:0 20px 60px rgba(0,0,0,0.08);border:1px solid #E2E8F0}
    .icon-wrap{width:80px;height:80px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 20px}
    .icon-success{background:#F0FDF4;border:2px solid #BBF7D0}
    .icon-denied{background:#FEF2F2;border:2px solid #FECACA}
    .icon-error{background:#FEF3C7;border:2px solid #FDE68A}
    h1{font-size:1.3rem;font-weight:900;color:#0F172A;margin-bottom:8px}
    p{font-size:0.88rem;color:#64748B;line-height:1.6;margin-bottom:24px}
    .btn{display:inline-flex;align-items:center;gap:8px;padding:14px 28px;border-radius:14px;font-weight:800;font-size:0.9rem;text-decoration:none;transition:all 0.15s}
    .btn-brand{background:#2E9AB8;color:#fff;box-shadow:0 4px 14px rgba(46,154,184,0.3)}
    .btn-brand:active{transform:scale(0.97)}
    @media(max-width:400px){.card{padding:28px 20px}h1{font-size:1.1rem}}
  </style>
</head>
<body>
<div class="card">
  <?php if ($actionResult === 'confirmed'): ?>
    <div class="icon-wrap icon-success"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/></svg></div>
    <h1>Identity Confirmed!</h1>
    <p>You've verified your identity. You can now close this tab and return to WarmBee — the app will continue automatically.</p>
    <a href="javascript:void(0)" onclick="window.close(); setTimeout(function(){window.location.href='index.php?page=welcome#login';},200);" class="btn btn-brand">Close Tab</a>
  <?php elseif ($actionResult === 'denied'): ?>
    <div class="icon-wrap icon-denied"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
    <h1>Request Denied</h1>
    <p>This request has been marked as unauthorized. If someone is trying to access your account, please change your password immediately.</p>
    <a href="javascript:void(0)" onclick="window.close(); setTimeout(function(){window.location.href='index.php?page=welcome#login';},200);" class="btn btn-brand">Close Tab</a>
  <?php else: ?>
    <div class="icon-wrap icon-error"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg></div>
    <h1>Link Expired or Invalid</h1>
    <p>This verification link has expired or has already been used. Please request a new one from the app.</p>
    <a href="index.php?page=welcome#login" class="btn btn-brand">Go to WarmBee</a>
  <?php endif; ?>
</div>
</body>
</html>
