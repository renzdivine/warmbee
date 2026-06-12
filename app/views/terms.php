<?php $pageTitle = 'Terms & Privacy'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terms of Service & Privacy Policy – WarmBee</title>
  <link rel="icon" type="image/png" href="assets/images/logo/final_logo_round.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&family=DM+Mono:wght@500&display=swap" rel="stylesheet">
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:#F8FAFC;color:#1E293B;min-height:100vh;-webkit-font-smoothing:antialiased}
    .top-bar{position:sticky;top:0;z-index:100;background:rgba(255,255,255,0.92);backdrop-filter:blur(12px);border-bottom:1px solid #E2E8F0;padding:14px 24px;display:flex;align-items:center;gap:12px}
    .top-bar a{text-decoration:none;display:flex;align-items:center;gap:6px;font-size:0.82rem;font-weight:700;color:#64748B;transition:color 0.15s}
    .top-bar a:hover{color:#2E9AB8}
    .top-bar .brand{font-size:1.1rem;font-weight:900;color:#1E293B;margin-left:auto;letter-spacing:-0.3px}
    .top-bar .brand span{color:#D4A017}
</style>
</head>
<body>
<style>
    /* Tab navigation */
    .tab-nav{display:flex;gap:0;background:#fff;border-radius:14px;border:1.5px solid #E2E8F0;overflow:hidden;margin-bottom:32px;box-shadow:0 2px 8px rgba(0,0,0,0.04)}
    .tab-btn{flex:1;padding:14px 20px;font-size:0.85rem;font-weight:700;color:#64748B;background:transparent;border:none;cursor:pointer;transition:all 0.2s;text-align:center;font-family:inherit}
    .tab-btn.active{background:#2E9AB8;color:#fff}
    .tab-btn:not(.active):hover{background:#F1F5F9}

    /* Content */
    .wrap{max-width:720px;margin:0 auto;padding:32px 24px 80px}
    .section{display:none;animation:fadeIn 0.3s ease}
    .section.active{display:block}
    @keyframes fadeIn{from{opacity:0;transform:translateY(10px)}to{opacity:1;transform:translateY(0)}}

    .hero-badge{display:inline-flex;align-items:center;gap:6px;background:#EFF6FF;border:1.5px solid #BFDBFE;border-radius:100px;padding:6px 16px;font-size:0.68rem;font-weight:800;color:#1D4ED8;letter-spacing:1.5px;text-transform:uppercase;margin-bottom:16px}
    h1{font-size:1.8rem;font-weight:900;color:#0F172A;letter-spacing:-0.5px;margin-bottom:8px;line-height:1.2}
    .subtitle{font-size:0.88rem;color:#64748B;font-weight:500;margin-bottom:32px;line-height:1.6}
    .last-updated{font-size:0.72rem;color:#94A3B8;font-weight:600;margin-bottom:24px}

    h2{font-size:1.15rem;font-weight:800;color:#0F172A;margin:28px 0 12px;padding-top:20px;border-top:1px solid #F1F5F9;letter-spacing:-0.3px}
    h2:first-of-type{border-top:none;margin-top:0;padding-top:0}
    h3{font-size:0.95rem;font-weight:700;color:#334155;margin:18px 0 8px}
    p{font-size:0.88rem;color:#475569;line-height:1.8;margin-bottom:14px;font-weight:500}
    ul{margin:8px 0 16px 20px}
    ul li{font-size:0.85rem;color:#475569;line-height:1.8;margin-bottom:6px;font-weight:500}
    ul li strong{color:#1E293B;font-weight:700}

    .highlight-box{background:#F0FDF4;border:1.5px solid #BBF7D0;border-radius:14px;padding:16px 20px;margin:16px 0;font-size:0.85rem;color:#166534;font-weight:600;line-height:1.7}
    .warn-box{background:#FEF2F2;border:1.5px solid #FECACA;border-radius:14px;padding:16px 20px;margin:16px 0;font-size:0.85rem;color:#991B1B;font-weight:600;line-height:1.7}

    .footer{text-align:center;padding:24px;font-size:0.72rem;color:#94A3B8;font-weight:500;border-top:1px solid #E2E8F0;margin-top:40px}
    .footer strong{color:#475569}

    @media(max-width:600px){
      .wrap{padding:20px 16px 60px}
      h1{font-size:1.4rem}
      .tab-nav{border-radius:12px}
      .tab-btn{padding:12px 14px;font-size:0.8rem}
    }
</style>

<!-- Top Bar -->
<div class="top-bar">
  <a href="javascript:void(0)" onclick="goBack()">
    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="15 18 9 12 15 6"/></svg>
    Back
  </a>
  <div class="brand">Warm<span>Bee</span></div>
</div>

<div class="wrap">
  <!-- Tab Navigation -->
  <div class="tab-nav">
    <button class="tab-btn active" onclick="switchTab('terms',this)" id="tabTerms">Terms of Service</button>
    <button class="tab-btn" onclick="switchTab('privacy',this)" id="tabPrivacy">Privacy Policy</button>
  </div>

  <!-- TERMS OF SERVICE -->
  <div class="section active" id="sec-terms">
    <div class="hero-badge">Legal Agreement</div>
    <h1>Terms of Service</h1>
    <div class="last-updated">Last updated: May 28, 2026</div>
    <p class="subtitle">By creating an account or using WarmBee, you agree to these terms. Please read them carefully.</p>

    <h2>1. Acceptance of Terms</h2>
    <p>By accessing or using the WarmBee platform ("Service"), you agree to be bound by these Terms of Service. If you do not agree, do not use the Service.</p>

    <h2>2. Description of Service</h2>
    <p>WarmBee is a medication management platform that connects family caregivers with elderly patients. The Service provides:</p>
    <ul>
      <li><strong>Medicine scheduling</strong> and dose tracking</li>
      <li><strong>Emergency SOS alerts</strong> with GPS location sharing</li>
      <li><strong>Appointment management</strong> and reminders</li>
      <li><strong>Affirmation messages</strong> between caregivers and elders</li>
      <li><strong>Medical ID</strong> accessible via QR code for first responders</li>
    </ul>

    <h2>3. Account Registration</h2>
    <p>You must provide accurate information when creating an account. You are responsible for maintaining the security of your account credentials. You must be at least 18 years old to create a Caregiver account.</p>

    <h2>4. User Responsibilities</h2>
    <ul>
      <li>Provide accurate medical information for the safety of the elder</li>
      <li>Do not misuse the Emergency SOS feature</li>
      <li>Keep your login credentials secure</li>
      <li>Ensure the elder has consented to being monitored through the platform</li>
    </ul>

    <h2>5. Medical Disclaimer</h2>
    <div class="warn-box">WarmBee is NOT a substitute for professional medical advice, diagnosis, or treatment. Always consult a qualified healthcare provider for medical decisions. In a medical emergency, call 911 immediately.</div>

    <h2>6. Data & Privacy</h2>
    <p>Your use of the Service is also governed by our Privacy Policy. By using WarmBee, you consent to the collection and use of your data as described therein.</p>

    <h2>7. Limitation of Liability</h2>
    <p>WarmBee is provided "as is" without warranties. We are not liable for missed doses, delayed alerts, or any health outcomes resulting from use of the platform. The Service is a tool to assist — not replace — human caregiving.</p>

    <h2>8. Termination</h2>
    <p>We reserve the right to suspend or terminate accounts that violate these terms or misuse the platform. You may delete your account at any time by contacting support.</p>

    <h2>9. Changes to Terms</h2>
    <p>We may update these terms from time to time. Continued use of the Service after changes constitutes acceptance of the new terms.</p>

    <div class="highlight-box">By creating an account, you confirm that you have read, understood, and agree to these Terms of Service.</div>
  </div>

  <!-- PRIVACY POLICY -->
  <div class="section" id="sec-privacy">
    <div class="hero-badge">Data Protection</div>
    <h1>Privacy Policy</h1>
    <div class="last-updated">Last updated: May 28, 2026</div>
    <p class="subtitle">This policy explains how WarmBee collects, uses, and protects your personal information.</p>

    <h2>1. Information We Collect</h2>
    <h3>Account Information</h3>
    <ul>
      <li>Name, email address, phone number</li>
      <li>Profile photo (optional)</li>
      <li>Account type (Caregiver or Elder)</li>
    </ul>
    <h3>Health Information</h3>
    <ul>
      <li>Blood type, allergies, medical notes</li>
      <li>Medication names, dosages, and schedules</li>
      <li>Dose history (taken, missed, snoozed)</li>
      <li>Appointment records</li>
    </ul>
    <h3>Location Data</h3>
    <ul>
      <li>GPS coordinates when SOS is triggered</li>
      <li>Background location (if enabled in settings)</li>
    </ul>
    <h3>Device & Usage Data</h3>
    <ul>
      <li>Browser type, device information</li>
      <li>App preferences (dark mode, font size, sound settings)</li>
    </ul>

    <h2>2. How We Use Your Information</h2>
    <ul>
      <li><strong>Medication management:</strong> To schedule reminders and track doses</li>
      <li><strong>Emergency alerts:</strong> To notify caregivers and share location during SOS</li>
      <li><strong>Medical ID:</strong> To display critical health info to first responders via QR code</li>
      <li><strong>Communication:</strong> To deliver affirmation messages between caregivers and elders</li>
      <li><strong>Service improvement:</strong> To maintain and improve the platform</li>
    </ul>

    <h2>3. Data Sharing</h2>
    <p>We do NOT sell your personal data. Your information is shared only with:</p>
    <ul>
      <li><strong>Linked caregivers:</strong> Caregivers you've connected with can see your health data, medication status, and location during emergencies</li>
      <li><strong>First responders:</strong> Only via the Medical ID QR code (name, blood type, allergies, emergency contacts)</li>
    </ul>

    <h2>4. Data Security</h2>
    <div class="highlight-box">We use password hashing, CSRF protection, session management, and HTTPS encryption to protect your data. However, no system is 100% secure — use strong passwords and enable 2FA.</div>

    <h2>5. Data Retention</h2>
    <p>Your data is retained as long as your account is active. Dose history is kept for tracking purposes. You may request deletion of your account and associated data at any time.</p>

    <h2>6. Your Rights</h2>
    <ul>
      <li><strong>Access:</strong> View all data we hold about you</li>
      <li><strong>Correction:</strong> Update inaccurate information via your profile</li>
      <li><strong>Deletion:</strong> Request account and data deletion</li>
      <li><strong>Withdraw consent:</strong> Disable location sharing or unlink accounts at any time</li>
    </ul>

    <h2>7. Cookies & Local Storage</h2>
    <p>We use browser local storage to save your preferences (theme, font size, sound settings). We use session cookies for authentication. No third-party tracking cookies are used.</p>

    <h2>8. Children's Privacy</h2>
    <p>WarmBee is designed for adult caregivers and elderly patients. We do not knowingly collect data from children under 13.</p>

    <h2>9. Changes to This Policy</h2>
    <p>We may update this policy periodically. We will notify users of significant changes through the platform.</p>

    <h2>10. Contact</h2>
    <p>For privacy concerns or data requests, contact us through the WarmBee platform or email the development team.</p>

    <div class="highlight-box">By using WarmBee, you acknowledge that you have read and understood this Privacy Policy and consent to the collection and use of your information as described.</div>
  </div>

  <div class="footer">
    <strong>WarmBee</strong> — Smart Medication Management Platform<br>
    © 2026 BSIT-2A. All rights reserved.
  </div>
</div>

<script>
function switchTab(tab, btn) {
  document.querySelectorAll('.tab-btn').forEach(function(b) { b.classList.remove('active'); });
  document.querySelectorAll('.section').forEach(function(s) { s.classList.remove('active'); });
  btn.classList.add('active');
  document.getElementById('sec-' + tab).classList.add('active');
  window.scrollTo({ top: 0, behavior: 'smooth' });
}
function goBack() {
  if (window.history.length > 1) window.history.back();
  else window.location.href = 'index.php';
}
// Handle hash links (e.g., ?page=terms#privacy)
if (window.location.hash === '#privacy') {
  document.getElementById('tabPrivacy').click();
}
</script>
</body>
</html>
