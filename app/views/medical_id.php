<?php
$firstName    = htmlspecialchars($elder['user_FirstName'] ?? '');
$lastName     = htmlspecialchars($elder['user_LastName']  ?? '');
$fullName     = trim($firstName . ' ' . $lastName) ?: 'Unknown';
$blood        = htmlspecialchars($elder['user_BloodType'] ?? '—');
$allergies    = htmlspecialchars($elder['user_Allergies'] ?? 'None on record');
$phone        = htmlspecialchars($elder['user_PhoneNumber'] ?? '—');
$photo        = $elder['user_PhotoURL'] ?? '';
$code         = htmlspecialchars($elder['user_PairingCode'] ?? '');
$allergyList  = array_filter(array_map('trim', explode(',', $elder['user_Allergies'] ?? '')));
$dob          = $elder['user_DateOfBirth'] ?? null;
$medNotes     = htmlspecialchars($elder['user_MedicalNotes'] ?? '');
$age          = $dob ? (int)date_diff(date_create($dob), date_create('today'))->y : null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $elder ? "Medical ID · {$fullName}" : 'Not Found' ?> – WarmBee</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/png" href="assets/images/logo/final_logo_round.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800;900&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
    :root {
      --red: #EF4444; --red-d: #B91C1C; --red-l: #FEE2E2;
      --amber: #F59E0B; --amber-l: #FEF3C7;
      --green: #22C55E; --green-l: #DCFCE7;
      --brand: #2DD4BF; --brand-l: #CCFBF1;
      --ink: #1A1208; --muted: #78716C;
      --rule: #E7E5E4; --surface: #fff; --canvas: #FAFAF9;
    }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background: #0f0a0a;
      color: var(--ink);
      min-height: 100vh;
      padding-bottom: 48px;
    }

    /* ── HERO HEADER ── */
    .hero {
      background: linear-gradient(145deg, #7f1d1d 0%, #991b1b 40%, #EF4444 100%);
      padding: 28px 20px 56px;
      text-align: center;
      position: relative;
      overflow: hidden;
    }
    .hero::before {
      content: '';
      position: absolute; inset: 0;
      background: radial-gradient(ellipse at 50% 0%, rgba(255,255,255,0.12) 0%, transparent 65%);
    }
    .hero-pulse {
      width: 88px; height: 88px; border-radius: 50%;
      background: rgba(255,255,255,0.15);
      border: 2.5px solid rgba(255,255,255,0.4);
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 16px;
      animation: pulse 1.8s ease-in-out infinite;
      position: relative; z-index: 1;
    }
    @keyframes pulse {
      0%, 100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.4); }
      50%       { box-shadow: 0 0 0 16px rgba(255,255,255,0); }
    }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 6px;
      background: rgba(255,255,255,0.18); border: 1.5px solid rgba(255,255,255,0.3);
      border-radius: 999px; padding: 4px 14px;
      font-size: 0.68rem; font-weight: 800; color: #fff; letter-spacing: 1.8px;
      text-transform: uppercase; margin-bottom: 10px; position: relative; z-index: 1;
    }
    .hero-title { font-size: 1.7rem; font-weight: 900; color: #fff; letter-spacing: -0.5px; position: relative; z-index: 1; }
    .hero-sub   { font-size: 0.82rem; color: rgba(255,255,255,0.7); font-weight: 600; margin-top: 4px; position: relative; z-index: 1; }

    /* ── 911 CALL BUTTON ── */
    .call-911 {
      display: flex; align-items: center; justify-content: center; gap: 10px;
      background: #fff; color: var(--red-d);
      border-radius: 16px; padding: 16px 24px;
      text-decoration: none; font-size: 1.1rem; font-weight: 900;
      margin: -28px 16px 0; position: relative; z-index: 10;
      box-shadow: 0 8px 32px rgba(0,0,0,0.35);
      transition: transform 0.15s, box-shadow 0.15s;
    }
    .call-911:hover { transform: translateY(-2px); box-shadow: 0 12px 40px rgba(0,0,0,0.4); }
    .call-911-icon {
      width: 40px; height: 40px; border-radius: 10px;
      background: var(--red-l); display: flex; align-items: center; justify-content: center;
    }

    /* ── CARDS ── */
    .wrap { padding: 16px; margin-top: 16px; display: flex; flex-direction: column; gap: 14px; }
    .card {
      background: var(--surface); border-radius: 20px;
      border: 1.5px solid var(--rule);
      box-shadow: 0 2px 16px rgba(0,0,0,0.07);
      overflow: hidden;
    }
    .card-title {
      font-size: 0.68rem; font-weight: 800; text-transform: uppercase;
      letter-spacing: 1.2px; color: var(--muted);
      padding: 14px 18px 10px; border-bottom: 1.5px solid var(--rule);
      display: flex; align-items: center; gap: 8px;
    }

    /* ── PERSON ── */
    .person-row {
      display: flex; align-items: center; gap: 16px; padding: 18px;
    }
    .avatar {
      width: 76px; height: 76px; border-radius: 50%; object-fit: cover;
      border: 3px solid var(--red); flex-shrink: 0;
    }
    .avatar-ph {
      width: 76px; height: 76px; border-radius: 50%; flex-shrink: 0;
      background: var(--red-l); border: 3px solid var(--red);
      display: flex; align-items: center; justify-content: center;
    }
    .person-name { font-size: 1.35rem; font-weight: 900; color: var(--ink); line-height: 1.2; }
    .person-phone {
      display: inline-flex; align-items: center; gap: 6px;
      margin-top: 6px; background: var(--green-l); border-radius: 999px;
      padding: 4px 12px; font-size: 0.82rem; font-weight: 700; color: #166534;
      text-decoration: none;
    }
    .person-code { font-size: 0.7rem; color: var(--muted); font-family: 'DM Mono', monospace; margin-top: 6px; }

    /* ── BLOOD TYPE ── */
    .blood-row { display: flex; align-items: center; gap: 18px; padding: 18px; }
    .blood-badge {
      width: 84px; height: 84px; border-radius: 20px;
      background: linear-gradient(135deg, var(--red-d), var(--red));
      display: flex; align-items: center; justify-content: center;
      font-size: 2.2rem; font-weight: 900; color: #fff;
      box-shadow: 0 8px 24px rgba(239,68,68,0.4); flex-shrink: 0;
    }
    .blood-label { font-size: 0.7rem; font-weight: 800; color: var(--muted); text-transform: uppercase; letter-spacing: 1px; }
    .blood-value { font-size: 2rem; font-weight: 900; color: var(--ink); line-height: 1.1; margin-top: 2px; }

    /* ── ALLERGY PILLS ── */
    .allergy-wrap { padding: 10px 18px 18px; display: flex; flex-wrap: wrap; gap: 8px; }
    .allergy-pill {
      display: inline-flex; align-items: center; gap: 6px;
      background: var(--amber-l); border: 1.5px solid var(--amber);
      border-radius: 999px; padding: 6px 14px;
      font-size: 0.84rem; font-weight: 700; color: #92400E;
    }

    /* ── EC ROWS ── */
    .ec-row {
      display: flex; align-items: center; gap: 14px;
      padding: 14px 18px; border-bottom: 1.5px solid var(--rule);
    }
    .ec-row:last-child { border-bottom: none; }
    .ec-icon {
      width: 42px; height: 42px; border-radius: 12px;
      background: var(--red-l); display: flex; align-items: center;
      justify-content: center; flex-shrink: 0;
    }
    .ec-name { font-size: 0.95rem; font-weight: 800; color: var(--ink); }
    .ec-rel  { font-size: 0.78rem; color: var(--muted); font-weight: 600; margin-top: 2px; }
    .ec-call {
      margin-left: auto;
      display: flex; align-items: center; gap: 6px;
      background: var(--green); color: #fff;
      border-radius: 12px; padding: 10px 16px;
      text-decoration: none; font-size: 0.85rem; font-weight: 800;
      transition: opacity 0.15s; flex-shrink: 0;
    }
    .ec-call:hover { opacity: 0.85; }

    /* ── FOOTER ── */
    .footer {
      text-align: center; padding: 20px 20px 0;
      font-size: 0.75rem; color: #a8a29e; font-weight: 600; line-height: 1.8;
    }
    .footer strong { color: #fff; }
    .footer .warn { color: #fca5a5; font-weight: 700; }

    /* ── NOT FOUND ── */
    .nf-wrap { max-width: 380px; margin: 60px auto 0; text-align: center; padding: 0 24px; }
    .nf-icon {
      width: 80px; height: 80px; border-radius: 50%; background: var(--red-l);
      display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;
    }
    .nf-title { font-size: 1.4rem; font-weight: 900; color: #fff; margin-bottom: 8px; }
    .nf-sub   { font-size: 0.9rem; color: #a8a29e; font-weight: 600; line-height: 1.7; }
  </style>
</head>
<body>

<?php if (!$elder): ?>

<div class="hero">
  <div class="hero-badge"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" style="margin-right:4px;vertical-align:-1px;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>WarmBee Medical ID</div>
  <div class="hero-title">Profile Not Found</div>
  <div class="hero-sub">Invalid or unregistered QR code</div>
</div>
<div class="nf-wrap">
  <div class="nf-icon">
    <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
  </div>
  <div class="nf-title">Medical ID Not Found</div>
  <div class="nf-sub">
    The QR code does not match any registered elder in WarmBee.
    <?php if ($code): ?><br><br>Code scanned: <strong style="color:#fff"><?= $code ?></strong><?php endif; ?>
    <br><br>Please call emergency services directly.
  </div>
  <a href="tel:911" style="display:inline-flex;align-items:center;gap:8px;margin-top:24px;background:var(--red);color:#fff;border-radius:14px;padding:14px 28px;font-weight:900;font-size:1rem;text-decoration:none;">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="margin-right:2px;vertical-align:-2px;"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg> Call 911
  </a>
</div>

<?php else: ?>

<!-- HERO -->
<div class="hero">
  <div class="hero-pulse">
    <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <path d="M22 12h-4l-3 9L9 3l-3 9H2"/>
    </svg>
  </div>
  <div class="hero-badge"><svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round" style="margin-right:4px;vertical-align:-1px;"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>WarmBee Medical ID</div>
  <div class="hero-title">First Responder Profile</div>
  <div class="hero-sub">Scan provided by WarmBee · Emergency use only</div>
</div>

<!-- 911 CTA -->
<a href="tel:911" class="call-911">
  <div class="call-911-icon">
    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round">
      <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/>
    </svg>
  </div>
  <span>Call Emergency Services (911)</span>
</a>

<div class="wrap">

  <!-- Person Card -->
  <div class="card">
    <div class="card-title">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
      Patient
    </div>
    <div class="person-row">
      <?php if (!empty($photo)): ?>
        <img src="<?= htmlspecialchars($photo) ?>" class="avatar" alt="<?= $fullName ?>">
      <?php else: ?>
        <div class="avatar-ph">
          <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
      <?php endif; ?>
      <div>
        <div class="person-name"><?= $fullName ?></div>
        <?php if ($phone !== '—'): ?>
          <a href="tel:<?= htmlspecialchars($elder['user_PhoneNumber'] ?? '') ?>" class="person-phone">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            <?= $phone ?>
          </a>
        <?php endif; ?>
        <div class="person-code"><?= $code ?></div>
      </div>
    </div>
  </div>

  <!-- Blood Type & Allergies -->
  <div class="card">
    <div class="card-title">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M12 2L4.5 20.29l.71.71L12 18l6.79 3 .71-.71z"/></svg>
      Critical Medical Info
    </div>
    <div class="blood-row">
      <div class="blood-badge"><?= $blood !== '—' ? $blood : '?' ?></div>
      <div>
        <div class="blood-label">Blood Type</div>
        <div class="blood-value"><?= $blood ?></div>
        <?php if ($blood === '—'): ?>
          <div style="font-size:0.75rem;color:var(--muted);margin-top:4px;font-weight:600;">Not recorded</div>
        <?php endif; ?>
      </div>
    </div>
    <div style="padding:0 18px 6px;">
      <div style="font-size:0.68rem;font-weight:800;text-transform:uppercase;letter-spacing:1px;color:var(--muted);margin-bottom:10px;display:flex;align-items:center;gap:6px;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" style="vertical-align:-1px;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Known Allergies</div>
      <div class="allergy-wrap" style="padding:0 0 12px;">
        <?php if (!empty($allergyList)): foreach ($allergyList as $a): ?>
          <span class="allergy-pill">
            <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <?= htmlspecialchars($a) ?>
          </span>
        <?php endforeach; else: ?>
          <span style="font-size:0.85rem;color:var(--muted);font-weight:600;">None on record</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Medical Info (DOB + Notes) -->
  <?php if ($age !== null || !empty($medNotes)): ?>
  <div class="card">
    <div class="card-title">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/><rect x="8" y="2" width="8" height="4" rx="1" ry="1"/></svg>
      Medical Information
    </div>
    <div style="padding:14px 18px;">
      <?php if ($age !== null): ?>
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:<?= !empty($medNotes) ? '12px' : '0' ?>;">
        <div style="font-size:0.75rem;font-weight:700;color:var(--muted);min-width:80px;">Age</div>
        <div style="font-size:0.9rem;font-weight:700;color:var(--ink);"><?= $age ?> years old (<?= date('M j, Y', strtotime($dob)) ?>)</div>
      </div>
      <?php endif; ?>
      <?php if (!empty($medNotes)): ?>
      <div style="display:flex;align-items:flex-start;gap:10px;">
        <div style="font-size:0.75rem;font-weight:700;color:var(--muted);min-width:80px;padding-top:2px;">Notes</div>
        <div style="font-size:0.9rem;font-weight:700;color:var(--ink);line-height:1.5;"><?= nl2br($medNotes) ?></div>
      </div>
      <?php endif; ?>
    </div>
  </div>
  <?php endif; ?>

  <!-- Emergency Contacts -->
  <div class="card">
    <div class="card-title">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
      Emergency Contacts
    </div>
    <?php if (empty($emergencyContacts)): ?>
      <div style="padding:20px;font-size:0.85rem;color:var(--muted);font-weight:600;text-align:center;">
        No emergency contacts on file.
      </div>
    <?php else: foreach ($emergencyContacts as $ec): ?>
      <div class="ec-row">
        <div class="ec-icon">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div style="flex:1;">
          <div class="ec-name"><?= htmlspecialchars($ec['ec_ContactName'] ?? '') ?></div>
          <div class="ec-rel"><?= htmlspecialchars($ec['ec_Relationship'] ?? '') ?></div>
        </div>
        <?php if (!empty($ec['ec_PhoneNumber'])): ?>
          <a href="tel:<?= htmlspecialchars($ec['ec_PhoneNumber']) ?>" class="ec-call">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            Call
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>

</div>

<div class="footer">
  Powered by <strong>WarmBee</strong> — Family Caregiving Platform<br>
  <span class="warn">In an emergency, always call 911 first.</span>
</div>

<?php endif; ?>
</body>
</html>