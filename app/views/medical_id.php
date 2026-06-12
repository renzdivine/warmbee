<?php
$firstName    = htmlspecialchars($elder['user_FirstName'] ?? '');
$lastName     = htmlspecialchars($elder['user_LastName']  ?? '');
$fullName     = trim($firstName . ' ' . $lastName) ?: 'Unknown';
$blood        = htmlspecialchars($elder['user_BloodType'] ?? '');
$allergies    = htmlspecialchars($elder['user_Allergies'] ?? '');
$phone        = htmlspecialchars($elder['user_PhoneNumber'] ?? '');
$photo        = $elder['user_PhotoURL'] ?? '';
$code         = htmlspecialchars($elder['user_PairingCode'] ?? '');
$allergyList  = array_filter(array_map('trim', explode(',', $elder['user_Allergies'] ?? '')));
$dob          = $elder['user_DateOfBirth'] ?? null;
$medNotes     = htmlspecialchars($elder['user_MedicalNotes'] ?? '');
$age          = $dob ? (int)date_diff(date_create($dob), date_create('today'))->y : null;
$caregivers   = $linkedCaregivers ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
  <title><?= $elder ? "Medical ID · {$fullName}" : 'Not Found' ?> – WarmBee</title>
  <meta name="robots" content="noindex, nofollow">
  <link rel="icon" type="image/png" href="assets/images/logo/final_logo_round.png">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
</head>
<body>
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
</style>
<style>
body{font-family:'Inter',sans-serif;background:#F1F5F9;color:#1E293B;min-height:100vh;-webkit-font-smoothing:antialiased}

/* Back button */
.back-float{position:fixed;top:16px;left:16px;z-index:100;display:flex;align-items:center;gap:6px;background:rgba(255,255,255,0.92);backdrop-filter:blur(12px);-webkit-backdrop-filter:blur(12px);border:1px solid rgba(0,0,0,0.08);border-radius:100px;padding:10px 18px 10px 14px;font-size:0.8rem;font-weight:700;color:#334155;text-decoration:none;box-shadow:0 4px 20px rgba(0,0,0,0.08);transition:all 0.2s}
.back-float:active{transform:scale(0.95)}

/* Hero header */
.med-hero{background:linear-gradient(165deg,#1E293B 0%,#334155 50%,#475569 100%);padding:56px 24px 88px;text-align:center;position:relative;overflow:hidden}
.med-hero::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(circle at 30% 20%,rgba(239,68,68,0.08) 0%,transparent 50%),radial-gradient(circle at 70% 80%,rgba(59,130,246,0.06) 0%,transparent 50%)}
.med-hero::after{content:'';position:absolute;bottom:0;left:0;right:0;height:40px;background:#F1F5F9;border-radius:40px 40px 0 0}
.hero-icon{width:64px;height:64px;border-radius:20px;background:rgba(239,68,68,0.15);border:1.5px solid rgba(239,68,68,0.3);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;position:relative;z-index:1}
.hero-tag{display:inline-flex;align-items:center;gap:6px;background:rgba(239,68,68,0.12);border:1px solid rgba(239,68,68,0.25);border-radius:100px;padding:5px 14px;font-size:0.6rem;font-weight:800;color:#FCA5A5;letter-spacing:2.5px;text-transform:uppercase;margin-bottom:14px;position:relative;z-index:1}
.hero-h1{font-size:1.5rem;font-weight:900;color:#fff;letter-spacing:-0.5px;position:relative;z-index:1;line-height:1.3}
.hero-sub{font-size:0.75rem;color:rgba(255,255,255,0.5);font-weight:500;margin-top:8px;position:relative;z-index:1}

/* 911 button */
.sos-btn{display:flex;align-items:center;gap:14px;background:#fff;border:1.5px solid #FEE2E2;border-radius:20px;padding:18px 24px;margin:-44px 20px 24px;position:relative;z-index:10;text-decoration:none;box-shadow:0 10px 40px rgba(239,68,68,0.12),0 2px 8px rgba(0,0,0,0.04);transition:all 0.2s;max-width:480px;margin-left:auto;margin-right:auto}
.sos-btn:active{transform:scale(0.98);box-shadow:0 4px 20px rgba(239,68,68,0.15)}
.sos-icon{width:52px;height:52px;border-radius:16px;background:linear-gradient(135deg,#EF4444,#DC2626);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 4px 12px rgba(239,68,68,0.3)}
.sos-text{font-size:1rem;font-weight:800;color:#991B1B}
.sos-sub{font-size:0.72rem;color:#94A3B8;font-weight:500;margin-top:2px}
</style>
<style>
/* Content area */
.med-content{max-width:480px;margin:0 auto;padding:8px 16px 60px}

/* Patient card - hero style */
.patient-card{background:#fff;border-radius:24px;padding:28px 24px;text-align:center;border:1px solid #E2E8F0;box-shadow:0 4px 24px rgba(0,0,0,0.04);margin-bottom:16px;position:relative;overflow:hidden}
.patient-card::before{content:'';position:absolute;top:0;left:0;right:0;height:4px;background:linear-gradient(90deg,#EF4444,#F97316,#EAB308)}
.patient-avatar{width:88px;height:88px;border-radius:50%;object-fit:cover;border:4px solid #fff;box-shadow:0 8px 24px rgba(0,0,0,0.12);margin:0 auto 16px;display:block}
.patient-avatar-ph{width:88px;height:88px;border-radius:50%;background:linear-gradient(135deg,#FEE2E2,#FECACA);border:4px solid #fff;box-shadow:0 8px 24px rgba(0,0,0,0.12);margin:0 auto 16px;display:flex;align-items:center;justify-content:center}
.patient-name{font-size:1.4rem;font-weight:900;color:#0F172A;letter-spacing:-0.5px;margin-bottom:4px}
.patient-id{font-family:'DM Mono',monospace;font-size:0.72rem;color:#94A3B8;font-weight:500;margin-bottom:14px}
.patient-phone-btn{display:inline-flex;align-items:center;gap:8px;background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:12px;padding:10px 20px;font-size:0.85rem;font-weight:700;color:#166534;text-decoration:none;transition:all 0.15s}
.patient-phone-btn:active{background:#DCFCE7;transform:scale(0.97)}

/* Info cards */
.info-card{background:#fff;border-radius:20px;border:1px solid #E2E8F0;box-shadow:0 2px 12px rgba(0,0,0,0.03);margin-bottom:16px;overflow:hidden}
.info-header{display:flex;align-items:center;gap:10px;padding:16px 20px;border-bottom:1px solid #F1F5F9}
.info-header-icon{width:32px;height:32px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0}
.info-header-text{font-size:0.7rem;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:#64748B}

/* Blood type */
.blood-section{display:flex;align-items:center;gap:20px;padding:20px}
.blood-circle{width:80px;height:80px;border-radius:50%;background:linear-gradient(135deg,#DC2626,#EF4444);display:flex;align-items:center;justify-content:center;flex-shrink:0;box-shadow:0 8px 24px rgba(239,68,68,0.25)}
.blood-circle span{font-size:1.5rem;font-weight:900;color:#fff}
.blood-details h3{font-size:0.68rem;font-weight:700;color:#94A3B8;text-transform:uppercase;letter-spacing:1px;margin-bottom:4px}
.blood-details p{font-size:1.8rem;font-weight:900;color:#0F172A;line-height:1}

/* Allergies */
.allergy-section{padding:16px 20px}
.allergy-chips{display:flex;flex-wrap:wrap;gap:8px}
.allergy-chip{display:inline-flex;align-items:center;gap:6px;background:#FFFBEB;border:1.5px solid #FDE68A;border-radius:10px;padding:8px 14px;font-size:0.8rem;font-weight:700;color:#92400E}
.allergy-none{font-size:0.85rem;color:#94A3B8;font-weight:500;font-style:italic}

/* Caregiver rows */
.cg-row{display:flex;align-items:center;gap:14px;padding:16px 20px;border-bottom:1px solid #F8FAFC;transition:background 0.15s}
.cg-row:last-child{border-bottom:none}
.cg-avatar{width:44px;height:44px;border-radius:14px;background:linear-gradient(135deg,#DBEAFE,#BFDBFE);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.cg-info{flex:1;min-width:0}
.cg-name{font-size:0.9rem;font-weight:700;color:#1E293B}
.cg-role{font-size:0.7rem;color:#94A3B8;font-weight:600;margin-top:2px}
.cg-call{display:flex;align-items:center;gap:6px;background:#22C55E;color:#fff;border-radius:12px;padding:10px 18px;text-decoration:none;font-size:0.8rem;font-weight:700;flex-shrink:0;transition:all 0.15s}
.cg-call:active{transform:scale(0.95);background:#16A34A}

/* Footer */
.med-footer{text-align:center;padding:8px 20px 32px;max-width:480px;margin:0 auto}
.med-footer p{font-size:0.7rem;color:#94A3B8;font-weight:500;line-height:1.8}
.med-footer strong{color:#475569}
.med-footer .warn{display:inline-flex;align-items:center;gap:4px;color:#EF4444;font-weight:700;margin-top:6px}

/* Not found */
.nf-page{display:flex;flex-direction:column;align-items:center;justify-content:center;min-height:60vh;padding:40px 24px;text-align:center}
.nf-icon{width:80px;height:80px;border-radius:50%;background:#FEE2E2;display:flex;align-items:center;justify-content:center;margin-bottom:24px}
.nf-h{font-size:1.3rem;font-weight:900;color:#1E293B;margin-bottom:8px}
.nf-p{font-size:0.88rem;color:#64748B;font-weight:500;line-height:1.7;max-width:300px}

/* Mobile */
@media(max-width:400px){
  .med-hero{padding:48px 16px 72px}
  .hero-h1{font-size:1.3rem}
  .sos-btn{margin:-40px 12px 20px;padding:16px 18px;gap:12px}
  .sos-icon{width:44px;height:44px;border-radius:12px}
  .sos-text{font-size:0.9rem}
  .patient-card{padding:24px 18px}
  .patient-name{font-size:1.2rem}
  .patient-avatar,.patient-avatar-ph{width:76px;height:76px}
  .blood-section{flex-direction:column;text-align:center;gap:14px}
  .blood-circle{width:68px;height:68px}
  .blood-circle span{font-size:1.3rem}
  .blood-details p{font-size:1.5rem}
  .cg-row{flex-wrap:wrap;gap:10px}
  .cg-call{width:100%;justify-content:center;margin-top:4px}
  .back-float{top:12px;left:12px;padding:8px 14px 8px 10px;font-size:0.75rem}
}
</style>

<!-- Back Button -->
<a href="javascript:void(0)" onclick="goBack()" class="back-float">
  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
  Back
</a>

<?php if (!$elder): ?>

<div class="med-hero">
  <div class="hero-icon"><svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
  <div class="hero-tag">Medical ID</div>
  <div class="hero-h1">Profile Not Found</div>
  <div class="hero-sub">Invalid or unregistered QR code</div>
</div>
<div class="nf-page">
  <div class="nf-icon"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg></div>
  <div class="nf-h">Medical ID Not Found</div>
  <div class="nf-p">
    The QR code does not match any registered patient.
    <?php if ($code): ?><br><br>Code: <strong><?= $code ?></strong><?php endif; ?>
  </div>
  <a href="tel:911" style="display:inline-flex;align-items:center;gap:8px;margin-top:28px;background:#EF4444;color:#fff;border-radius:14px;padding:14px 28px;font-weight:800;font-size:0.95rem;text-decoration:none;box-shadow:0 4px 16px rgba(239,68,68,0.3);">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
    Call 911
  </a>
</div>

<?php else: ?>

<!-- Hero -->
<div class="med-hero">
  <div class="hero-icon">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#F87171" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>
  </div>
  <div class="hero-tag">Emergency Medical ID</div>
  <div class="hero-h1">First Responder Profile</div>
  <div class="hero-sub">Provided by WarmBee · For emergency use only</div>
</div>

<!-- 911 -->
<a href="tel:911" class="sos-btn">
  <div class="sos-icon"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg></div>
  <div>
    <div class="sos-text">Call Emergency Services</div>
    <div class="sos-sub">Tap to dial 911 immediately</div>
  </div>
</a>

<div class="med-content">

  <!-- Patient Card -->
  <div class="patient-card">
    <?php if (!empty($photo)): ?>
      <img src="<?= htmlspecialchars($photo) ?>" class="patient-avatar" alt="<?= $fullName ?>">
    <?php else: ?>
      <div class="patient-avatar-ph"><svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="1.8" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
    <?php endif; ?>
    <div class="patient-name"><?= $fullName ?></div>
    <div class="patient-id"><?= $code ?><?= $age !== null ? " · {$age} yrs old" : '' ?></div>
    <?php if (!empty($phone)): ?>
      <a href="tel:<?= htmlspecialchars($elder['user_PhoneNumber'] ?? '') ?>" class="patient-phone-btn">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
        <?= $phone ?>
      </a>
    <?php endif; ?>
  </div>

  <!-- Blood Type & Allergies -->
  <div class="info-card">
    <div class="info-header">
      <div class="info-header-icon" style="background:#FEE2E2;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#EF4444" stroke-width="2.5" stroke-linecap="round"><path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/></svg></div>
      <span class="info-header-text">Critical Medical Info</span>
    </div>
    <div class="blood-section">
      <div class="blood-circle"><span><?= !empty($blood) ? $blood : '?' ?></span></div>
      <div class="blood-details">
        <h3>Blood Type</h3>
        <p><?= !empty($blood) ? $blood : 'Not recorded' ?></p>
      </div>
    </div>
    <div style="height:1px;background:#F1F5F9;margin:0 20px;"></div>
    <div class="allergy-section">
      <div class="info-header-text" style="margin-bottom:10px;display:flex;align-items:center;gap:6px;">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        Allergies
      </div>
      <div class="allergy-chips">
        <?php if (!empty($allergyList)): foreach ($allergyList as $a): ?>
          <span class="allergy-chip">
            <svg width="10" height="10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
            <?= htmlspecialchars($a) ?>
          </span>
        <?php endforeach; else: ?>
          <span class="allergy-none">None on record</span>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Connected Caregivers -->
  <div class="info-card">
    <div class="info-header">
      <div class="info-header-icon" style="background:#DBEAFE;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2.5" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
      <span class="info-header-text">Connected Caregivers</span>
    </div>
    <?php if (empty($caregivers)): ?>
      <div style="padding:28px 20px;text-align:center;">
        <div style="font-size:0.85rem;color:#94A3B8;font-weight:500;">No caregivers linked</div>
      </div>
    <?php else: foreach ($caregivers as $cg): ?>
      <div class="cg-row">
        <div class="cg-avatar">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#3B82F6" stroke-width="2" stroke-linecap="round"><path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
        </div>
        <div class="cg-info">
          <div class="cg-name"><?= htmlspecialchars(trim(($cg['cm_FirstName'] ?? '') . ' ' . ($cg['cm_LastName'] ?? ''))) ?></div>
          <div class="cg-role">Caregiver</div>
        </div>
        <?php if (!empty($cg['cm_PhoneNumber'])): ?>
          <a href="tel:<?= htmlspecialchars($cg['cm_PhoneNumber']) ?>" class="cg-call">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07A19.5 19.5 0 014.69 12 19.79 19.79 0 011.61 3.18 2 2 0 013.6 1h3a2 2 0 012 1.72c.127.96.361 1.903.7 2.81a2 2 0 01-.45 2.11L7.91 8.6a16 16 0 006 6l.96-.96a2 2 0 012.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0122 16.92z"/></svg>
            Call
          </a>
        <?php endif; ?>
      </div>
    <?php endforeach; endif; ?>
  </div>

  <?php if (!empty($medNotes)): ?>
  <!-- Medical Notes -->
  <div class="info-card">
    <div class="info-header">
      <div class="info-header-icon" style="background:#F0FDF4;"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#22C55E" stroke-width="2.5" stroke-linecap="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" x2="8" y1="13" y2="13"/><line x1="16" x2="8" y1="17" y2="17"/></svg></div>
      <span class="info-header-text">Medical Notes</span>
    </div>
    <div style="padding:16px 20px;font-size:0.88rem;color:#475569;font-weight:500;line-height:1.7;">
      <?= nl2br($medNotes) ?>
    </div>
  </div>
  <?php endif; ?>

</div>

<!-- Footer -->
<div class="med-footer">
  <p>Powered by <strong>WarmBee</strong> — Smart Medication Management</p>
  <p class="warn">
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
    In an emergency, always call 911 first.
  </p>
</div>

<?php endif; ?>

<script>
function goBack() {
  if (window.history.length > 1) {
    window.history.back();
  } else {
    window.close();
    setTimeout(function() { window.location.href = 'index.php'; }, 100);
  }
}
</script>
</body>
</html>
