<?php ?>
<script>
(function() {
  const sosOverlay = document.createElement('div');
  sosOverlay.id = 'sosOverlay';
  sosOverlay.style.cssText = 'display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);align-items:center;justify-content:center;';
  sosOverlay.innerHTML = `
    <div style="background:#fff;border-radius:24px;padding:28px;max-width:520px;width:95%;text-align:center;box-shadow:0 24px 80px rgba(239,68,68,0.4);border:3px solid #EF4444;animation:slideUpFade 0.2s ease;max-height:92vh;overflow-y:auto;">
      <div id="sosPulseRing" style="width:72px;height:72px;border-radius:50%;background:#EF4444;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;animation:sosPulse2 0.7s ease-in-out infinite alternate;box-shadow:0 0 0 0 rgba(239,68,68,0.5);">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div style="font-size:1.6rem;font-weight:900;color:#EF4444;margin-bottom:6px;letter-spacing:-0.5px;">⚠️ SOS ALERT!</div>
      <div id="sosAlertName" style="font-size:1rem;font-weight:700;color:#1A1208;margin-bottom:2px;"></div>
      <div id="sosAlertTime" style="font-size:0.82rem;color:#78716C;font-weight:600;margin-bottom:4px;"></div>
      <div id="sosAlertGps"  style="font-size:0.78rem;color:#78716C;font-weight:600;margin-bottom:12px;"></div>

      <!-- Leaflet Map -->
      <div id="sosMapContainer" style="width:100%;height:260px;border-radius:14px;overflow:hidden;border:2px solid #fecaca;margin-bottom:14px;display:none;">
        <div id="sosLeafletMap" style="width:100%;height:100%;"></div>
      </div>
      <div id="sosMapStatus" style="font-size:0.8rem;color:#78716C;margin-bottom:10px;display:none;"></div>
      <div id="sosRouteInfo" style="display:none;background:#fff7ed;border:1.5px solid #fed7aa;border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:0.85rem;font-weight:700;color:#9a3412;"></div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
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
  // ── Leaflet SOS Map ────────────────────────────────────────────────────────
  let sosMap = null;
  let sosElderMarker = null;
  let sosMgrMarker = null;
  let sosRouteLine = null;
  const HONEY = '#D4A017'; // honey/amber theme color for the route line

  function ensureLeafletLoaded(cb) {
    if (window.L) { cb(); return; }
    const link = document.createElement('link');
    link.rel = 'stylesheet';
    link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
    document.head.appendChild(link);
    const script = document.createElement('script');
    script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
    script.onload = cb;
    document.head.appendChild(script);
  }

  function initSosMap(elderLat, elderLon) {
    const container = document.getElementById('sosMapContainer');
    const status    = document.getElementById('sosMapStatus');
    const routeInfo = document.getElementById('sosRouteInfo');
    container.style.display = 'block';
    status.style.display    = 'block';
    status.textContent      = 'Loading map…';

    ensureLeafletLoaded(function() {
      // Destroy old map instance if it exists
      if (sosMap) { sosMap.remove(); sosMap = null; sosElderMarker = null; sosMgrMarker = null; sosRouteLine = null; }

      sosMap = L.map('sosLeafletMap').setView([elderLat, elderLon], 14);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap'
      }).addTo(sosMap);

      // Elder marker (red)
      const elderIcon = L.divIcon({
        html: `<div style="width:36px;height:36px;border-radius:50%;background:#EF4444;border:3px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(239,68,68,0.6);">
                 <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
               </div>`,
        className: '',
        iconSize: [36, 36],
        iconAnchor: [18, 18]
      });
      sosElderMarker = L.marker([elderLat, elderLon], { icon: elderIcon })
        .addTo(sosMap)
        .bindPopup('<b>🚨 Elder Location</b>');

      status.textContent = 'Getting your location…';

      // Get manager's location
      if (!navigator.geolocation) {
        status.textContent = 'Geolocation not available. Showing elder location only.';
        return;
      }
      navigator.geolocation.getCurrentPosition(
        function(pos) {
          const mgrLat = pos.coords.latitude;
          const mgrLon = pos.coords.longitude;

          // Manager marker (honey)
          const mgrIcon = L.divIcon({
            html: `<div style="width:36px;height:36px;border-radius:50%;background:${HONEY};border:3px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(212,160,23,0.6);">
                     <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                   </div>`,
            className: '',
            iconSize: [36, 36],
            iconAnchor: [18, 18]
          });
          sosMgrMarker = L.marker([mgrLat, mgrLon], { icon: mgrIcon })
            .addTo(sosMap)
            .bindPopup('<b>📍 Your Location</b>');

          // Fit map to show both markers
          sosMap.fitBounds([[elderLat, elderLon], [mgrLat, mgrLon]], { padding: [40, 40] });
          status.textContent = 'Calculating route…';

          // Fetch route from OSRM (Model logic from the module)
          const url = `https://router.project-osrm.org/route/v1/driving/${mgrLon},${mgrLat};${elderLon},${elderLat}?overview=full&geometries=geojson`;
          fetch(url)
            .then(r => r.json())
            .then(data => {
              if (!data.routes || !data.routes[0]) {
                // Fallback: draw straight line
                sosRouteLine = L.polyline([[mgrLat, mgrLon], [elderLat, elderLon]], {
                  color: HONEY, weight: 5, opacity: 0.9, dashArray: '8,6'
                }).addTo(sosMap);
                status.textContent = 'Route unavailable — showing direct line.';
                return;
              }
              const route = data.routes[0];
              // OSRM gives [lon, lat] — Leaflet needs [lat, lon] (from module)
              const routeCoords = route.geometry.coordinates.map(c => [c[1], c[0]]);
              const distKm      = (route.distance / 1000).toFixed(2);
              const etaMin      = Math.ceil(route.duration / 60);

              sosRouteLine = L.polyline(routeCoords, {
                color: HONEY, weight: 5, opacity: 0.95
              }).addTo(sosMap);

              sosMap.fitBounds(sosRouteLine.getBounds(), { padding: [40, 40] });
              status.style.display = 'none';
              routeInfo.style.display = 'block';
              routeInfo.innerHTML = `🛣️ <b>${distKm} km</b> away &nbsp;·&nbsp; ⏱️ ~<b>${etaMin} min</b> by road`;
            })
            .catch(() => {
              // Fallback straight line
              sosRouteLine = L.polyline([[mgrLat, mgrLon], [elderLat, elderLon]], {
                color: HONEY, weight: 5, opacity: 0.9, dashArray: '8,6'
              }).addTo(sosMap);
              status.textContent = 'Route service unavailable — showing direct line.';
            });
        },
        function() {
          status.textContent = 'Location access denied. Showing elder location only.';
          sosMap.setView([elderLat, elderLon], 15);
        },
        { timeout: 8000, enableHighAccuracy: true }
      );
    });
  }
  // ── End Leaflet SOS Map ────────────────────────────────────────────────────

  function dismissSosOverlay() {
    sosOverlay.style.display = 'none';
    if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; sosAudio = null; }
    // Clean up map so it reinitialises fresh on next SOS
    if (sosMap) { sosMap.remove(); sosMap = null; sosElderMarker = null; sosMgrMarker = null; sosRouteLine = null; }
    document.getElementById('sosMapContainer').style.display = 'none';
    document.getElementById('sosMapStatus').style.display    = 'none';
    document.getElementById('sosRouteInfo').style.display    = 'none';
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

      // Only show the overlay once per SOS event (avoid re-initialising map on every poll)
      const alreadyOpen = sosOverlay.style.display === 'flex';

      document.getElementById('sosAlertName').textContent = '🚨 ' + (data.name || 'Your Elder') + ' triggered an SOS!';
      document.getElementById('sosAlertTime').textContent = 'Triggered at ' + (data.time || '');
      const lat = parseFloat(data.lat), lon = parseFloat(data.lon);
      if (lat && lon) {
        document.getElementById('sosAlertGps').textContent = `GPS: ${lat.toFixed(5)}, ${lon.toFixed(5)}`;
      } else {
        document.getElementById('sosAlertGps').textContent = 'GPS location unavailable';
      }

      sosOverlay.style.display = 'flex';
      if (!sosAudio) { sosAudio = new Audio('assets/sounds/SOS_sound.mp3'); sosAudio.loop = true; sosAudio.play().catch(() => {}); }

      // Initialise the Leaflet map only on first open (not on every 3-second poll)
      if (!alreadyOpen && lat && lon) {
        // Reset route info for new SOS
        document.getElementById('sosRouteInfo').style.display = 'none';
        document.getElementById('sosMapStatus').style.display = 'none';
        initSosMap(lat, lon);
      }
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
