<?php ?>
<script>
(function() {
  const sosOverlay = document.createElement('div');
  sosOverlay.id = 'sosOverlay';
  sosOverlay.style.cssText = 'display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);align-items:center;justify-content:center;';
  sosOverlay.innerHTML = `
    <div style="background:#fff;border-radius:24px;padding:36px 28px;max-width:380px;width:92%;text-align:center;box-shadow:0 24px 80px rgba(239,68,68,0.4);border:3px solid #EF4444;animation:slideUpFade 0.2s ease;">
      <div id="sosPulseRing" style="width:88px;height:88px;border-radius:50%;background:#EF4444;display:flex;align-items:center;justify-content:center;margin:0 auto 20px;animation:sosPulse2 0.7s ease-in-out infinite alternate;box-shadow:0 0 0 0 rgba(239,68,68,0.5);">
        <svg width="44" height="44" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div style="font-size:1.8rem;font-weight:900;color:#EF4444;margin-bottom:8px;letter-spacing:-0.5px;">⚠️ SOS ALERT!</div>
      <div id="sosAlertName" style="font-size:1.1rem;font-weight:700;color:#1A1208;margin-bottom:4px;"></div>
      <div id="sosAlertTime" style="font-size:0.85rem;color:#78716C;font-weight:600;margin-bottom:6px;"></div>
      <div id="sosAlertGps"  style="font-size:0.8rem;color:#78716C;font-weight:600;margin-bottom:24px;"></div>
      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <a id="sosMapLink" href="#" target="_blank" style="flex:1;min-width:120px;padding:13px;border-radius:14px;background:#EF4444;color:#fff;font-weight:800;font-size:0.9rem;text-decoration:none;display:flex;align-items:center;justify-content:center;gap:6px;">📍 View on Map</a>
        <button onclick="dismissSosOverlay()" style="flex:1;min-width:120px;padding:13px;border-radius:14px;border:2px solid #E7E5E4;background:transparent;font-weight:700;font-size:0.9rem;color:#78716C;cursor:pointer;">Dismiss</button>
      </div>
    </div>`;
  document.body.appendChild(sosOverlay);
  const missedOverlay = document.createElement('div');
  missedOverlay.id = 'missedOverlay';
  missedOverlay.style.cssText = 'display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.6);backdrop-filter:blur(8px);align-items:center;justify-content:center;';
  missedOverlay.innerHTML = `
    <div style="background:#fff;border-radius:24px;padding:36px 28px;max-width:360px;width:92%;text-align:center;box-shadow:0 24px 80px rgba(245,158,11,0.3);border:3px solid var(--amber);animation:slideUpFade 0.2s ease;">
      <div id="missedPulseRing" style="width:72px;height:72px;border-radius:50%;background:var(--amber);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;animation:missedPulse 1.2s infinite;box-shadow:0 0 0 0 rgba(245,158,11,0.4);">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
        </svg>
      </div>
      <div style="font-size:1.6rem;font-weight:900;color:var(--amber);margin-bottom:8px;letter-spacing:-0.5px;">Missed Medicine!</div>
      <div id="missedAlertElder" style="font-size:1rem;font-weight:700;color:var(--ink-2);margin-bottom:2px;"></div>
      <div id="missedAlertMedicine" style="font-size:1.2rem;font-weight:800;color:var(--ink);margin-bottom:4px;"></div>
      <div id="missedAlertTime" style="font-size:0.95rem;color:var(--muted);font-weight:700;margin-bottom:24px;"></div>
      <button onclick="dismissMissedOverlay()" style="width:100%;padding:14px;border-radius:14px;background:var(--amber);color:#fff;font-weight:800;font-size:1.05rem;border:none;cursor:pointer;transition:transform 0.1s;" onmousedown="this.style.transform='scale(0.97)'" onmouseup="this.style.transform='scale(1)'">Acknowledge</button>
    </div>`;
  document.body.appendChild(missedOverlay);
  const missedBadge = document.getElementById('missedDoseBadge');
  // Cache 2FA status in localStorage so it's consistent across all pages
  let twoFaUnprotected = localStorage.getItem('wb_2fa_unprotected') === '1' ? 1 : 0;

  // Show cached count immediately to prevent blink on page load
  const cachedCount = parseInt(localStorage.getItem('wb_notif_count') || '0', 10);

  function applyBadgeCount(count) {
    const iconBadge  = document.getElementById('missedDoseBadge');
    const labelBadge = document.getElementById('missedDoseBadgeLabel');
    const isCollapsed = document.getElementById('mgrSidenav')?.classList.contains('collapsed');
    if (count > 0) {
      if (iconBadge)  { iconBadge.textContent  = count; iconBadge.style.display  = isCollapsed ? 'inline' : 'none'; }
      if (labelBadge) { labelBadge.textContent = count; labelBadge.style.display = isCollapsed ? 'none'   : 'inline'; }
    } else {
      if (iconBadge)  iconBadge.style.display  = 'none';
      if (labelBadge) labelBadge.style.display = 'none';
    }
  }

  if (cachedCount > 0) applyBadgeCount(cachedCount);

  // Re-apply when nav collapses/expands
  const mgrSidenav = document.getElementById('mgrSidenav');
  if (mgrSidenav) {
    const navObserver = new MutationObserver(() => {
      const stored = parseInt(localStorage.getItem('wb_notif_count') || '0', 10);
      applyBadgeCount(stored);
    });
    navObserver.observe(mgrSidenav, { attributes: true, attributeFilter: ['class'] });
  }

  // Update badge from total notif count API
  async function updateNotifBadge() {
    try {
      const res = await fetch('index.php?page=api&action=notif_count');
      if (!res.ok) return;
      const data = await res.json();
      const count = data.count || 0;
      localStorage.setItem('wb_notif_count', String(count));
      applyBadgeCount(count);
    } catch (_) {}
  }
  let sosAudio = null;
  let missedAudioCtx = null;
  function dismissSosOverlay() {
    sosOverlay.style.display = 'none';
    if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; sosAudio = null; }
    fetch('index.php?page=api&action=sos_check&dismiss=1').catch(() => {});
  }
  window.dismissSosOverlay = dismissSosOverlay;
  function dismissMissedOverlay() { missedOverlay.style.display = 'none'; }
  window.dismissMissedOverlay = dismissMissedOverlay;
  function playMissedBeep() {
    try {
      if (!missedAudioCtx) missedAudioCtx = new (window.AudioContext || window.webkitAudioContext)();
      if (missedAudioCtx.state === 'suspended') missedAudioCtx.resume();
      const t = missedAudioCtx.currentTime;
      const osc = missedAudioCtx.createOscillator();
      const gain = missedAudioCtx.createGain();
      osc.type = 'sine';
      osc.frequency.setValueAtTime(600, t);
      osc.frequency.exponentialRampToValueAtTime(1200, t + 0.1);
      gain.gain.setValueAtTime(0, t);
      gain.gain.linearRampToValueAtTime(0.3, t + 0.05);
      gain.gain.exponentialRampToValueAtTime(0.01, t + 0.4);
      osc.connect(gain);
      gain.connect(missedAudioCtx.destination);
      osc.start(t);
      osc.stop(t + 0.5);
    } catch(e) {}
  }
  sosOverlay.addEventListener('click', function(e) { if (e.target === sosOverlay) dismissSosOverlay(); });
  missedOverlay.addEventListener('click', function(e) { if (e.target === missedOverlay) dismissMissedOverlay(); });
  async function checkSos() {
    try {
      const res = await fetch('index.php?page=api&action=sos_check');
      if (!res.ok) return;
      const data = await res.json();
      if (data.cancelled) { dismissSosOverlay(); if (typeof showToast === 'function') { showToast('success', 'SOS cancelled by elder — alarm stopped.'); } return; }
      if (!data.sos) return;
      document.getElementById('sosAlertName').textContent = '🚨 ' + (data.name || 'Your Elder') + ' triggered an SOS!';
      document.getElementById('sosAlertTime').textContent = 'Triggered at ' + (data.time || '');
      const lat = data.lat, lon = data.lon;
      if (lat && lon) {
        document.getElementById('sosAlertGps').textContent = `GPS: ${parseFloat(lat).toFixed(5)}, ${parseFloat(lon).toFixed(5)}`;
        document.getElementById('sosMapLink').href = `https://www.google.com/maps?q=${lat},${lon}`;
        document.getElementById('sosMapLink').style.display = 'flex';
      } else {
        document.getElementById('sosAlertGps').textContent = 'GPS location unavailable';
        document.getElementById('sosMapLink').style.display = 'none';
      }
      sosOverlay.style.display = 'flex';
      if (!sosAudio) { sosAudio = new Audio('assets/sounds/SOS_sound.mp3'); sosAudio.loop = true; sosAudio.play().catch(() => {}); }
    } catch (err) { console.error('SOS Poll Error:', err); }
  }
  let lastSeenAlertId = parseInt(localStorage.getItem('wb_lastSeenAlertId') || '0', 10);
  async function checkMissedDose() {
    try {
      const res = await fetch('index.php?page=api&action=missed_dose_check');
      if (!res.ok) return;
      const data = await res.json();
      // Update badge via dedicated count endpoint
      updateNotifBadge();
      // Show popup for new missed dose
      if (data.latest && data.latest.id > lastSeenAlertId) {
        document.getElementById('missedAlertElder').textContent = 'For: ' + (data.latest.elder || 'Elder');
        document.getElementById('missedAlertMedicine').textContent = data.latest.medicine || 'Medicine';
        document.getElementById('missedAlertTime').textContent = 'Scheduled for ' + (data.latest.time || '');
        missedOverlay.style.display = 'flex';
        playMissedBeep();
        if (typeof showToast === 'function') { showToast('error', `Missed dose: ${data.latest.medicine} at ${data.latest.time}`); }
        lastSeenAlertId = data.latest.id;
        localStorage.setItem('wb_lastSeenAlertId', lastSeenAlertId);
      }
    } catch (_) {}
  }
  checkSos();
  checkMissedDose();
  updateNotifBadge();
  setInterval(checkSos, 3000);
  setInterval(checkMissedDose, 60000);
  setInterval(updateNotifBadge, 60000);
})();
</script>
<style>
@keyframes sosPulse2 { from { box-shadow: 0 0 0 0 rgba(239,68,68,0.7); } to { box-shadow: 0 0 0 22px rgba(239,68,68,0); } }
@keyframes missedPulse { from { box-shadow: 0 0 0 0 rgba(245,158,11,0.6); } to { box-shadow: 0 0 0 16px rgba(245,158,11,0); } }
</style>
