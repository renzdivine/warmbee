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
      <div style="font-size:1.6rem;font-weight:900;color:#EF4444;margin-bottom:6px;letter-spacing:-0.5px;display:flex;align-items:center;justify-content:center;gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>SOS ALERT!</span>
      </div>
      <div id="sosAlertName" style="font-size:1.05rem;font-weight:800;color:#1A1208;margin-bottom:2px;"></div>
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
    <div style="background:#fff;border-radius:var(--r-xl);max-width:440px;width:94%;box-shadow:0 24px 80px rgba(239,68,68,0.2);overflow:hidden;animation:slideUpFade 0.2s ease;border:2px solid var(--red-l);">
      <div style="background:linear-gradient(135deg,#EF4444 0%,#DC2626 100%);padding:24px 28px;text-align:center;">
        <div style="font-size:0.75rem;font-weight:800;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,0.7);margin-bottom:5px;">Alert</div>
        <div style="font-size:1.5rem;font-weight:900;color:#fff;letter-spacing:-0.3px;">Missed Medicine</div>
      </div>
      <div style="padding:28px;">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
          <div style="width:56px;height:56px;border-radius:14px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;border:2px solid rgba(239,68,68,0.2);">
            <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
          </div>
          <div style="flex:1;min-width:0;">
            <div id="missedAlertMedicine" style="font-size:1.15rem;font-weight:900;color:var(--ink);margin-bottom:3px;"></div>
            <div id="missedAlertElder" style="font-size:0.85rem;color:var(--muted);font-weight:600;"></div>
            <div id="missedAlertTime" style="font-size:0.78rem;color:var(--muted-2);font-weight:600;margin-top:3px;display:flex;align-items:center;gap:4px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><span></span></div>
          </div>
        </div>
        <button onclick="dismissMissedOverlay()" style="width:100%;padding:15px;border-radius:var(--r-md);background:var(--red);color:#fff;font-weight:800;font-size:0.95rem;border:none;cursor:pointer;box-shadow:0 4px 16px rgba(239,68,68,0.3);transition:transform 0.1s;" onmousedown="this.style.transform='scale(0.97)'" onmouseup="this.style.transform='scale(1)'">Acknowledge</button>
      </div>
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
      if (iconBadge)  { iconBadge.textContent  = count; iconBadge.style.display  = isCollapsed ? 'flex' : 'none'; iconBadge.style.alignItems = 'center'; iconBadge.style.justifyContent = 'center'; }
      if (labelBadge) { labelBadge.textContent = count; labelBadge.style.display = isCollapsed ? 'none'   : 'inline-flex'; }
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
  let lastNotifCount = parseInt(localStorage.getItem('wb_notif_count') || '0', 10);
  async function updateNotifBadge() {
    try {
      const res = await fetch('index.php?page=api&action=notif_count');
      if (!res.ok) return;
      const data = await res.json();
      const count = data.count || 0;
      // Play chime + vibrate + pulse badge if count increased (new notification)
      if (count > lastNotifCount && lastNotifCount >= 0) {
        var nc = new Audio('assets/sounds/notif_chime.wav');
        nc.volume = 0.5;
        nc.play().catch(function(){});
        if (navigator.vibrate) navigator.vibrate([200, 100, 200]);
        // Pulse the badge
        var iconBadge = document.getElementById('missedDoseBadge');
        var labelBadge = document.getElementById('missedDoseBadgeLabel');
        [iconBadge, labelBadge].forEach(function(b) {
          if (b && b.style.display !== 'none') {
            b.style.animation = 'none';
            b.offsetTop;
            b.style.animation = 'notifPulse 0.6s ease';
          }
        });
      }
      lastNotifCount = count;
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
        .bindPopup('<div style="display:flex;align-items:center;gap:6px;color:#EF4444;font-weight:700;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg> Elder Location</div>');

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
            .bindPopup('<div style="display:flex;align-items:center;gap:6px;color:#D4A017;font-weight:700;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/></svg> Your Location</div>');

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
              routeInfo.innerHTML = `
                <div style="display:inline-flex;align-items:center;gap:4px;vertical-align:middle;margin-right:12px;">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M9 3v18"/><path d="M15 3v18"/></svg>
                  <b>${distKm} km</b> away
                </div>
                <div style="display:inline-flex;align-items:center;gap:4px;vertical-align:middle;">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                  ~<b>${etaMin} min</b> by road
                </div>`;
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
      var notifSound = new Audio('assets/sounds/notif_chime.wav');
      notifSound.volume = 0.5;
      notifSound.play().catch(function(){});
      if (navigator.vibrate) navigator.vibrate([200, 100, 200]);
    } catch(e) {}
  }
  sosOverlay.addEventListener('click', function(e) { if (e.target === sosOverlay) dismissSosOverlay(); });
  missedOverlay.addEventListener('click', function(e) { if (e.target === missedOverlay) dismissMissedOverlay(); });

  // ── Cross-Elder SOS Popup ───────────────────────────────────────────────
  const crossSosOverlay = document.createElement('div');
  crossSosOverlay.id = 'crossElderSosOverlay';
  crossSosOverlay.style.cssText = 'display:none;position:fixed;inset:0;z-index:10002;background:rgba(0,0,0,0.7);backdrop-filter:blur(6px);align-items:center;justify-content:center;padding:20px;';
  crossSosOverlay.innerHTML = `
    <div style="background:#fff;border-radius:22px;padding:28px 24px;max-width:380px;width:95%;text-align:center;box-shadow:0 20px 60px rgba(239,68,68,0.35);border:3px solid #EF4444;animation:slideUpFade 0.2s ease;">
      <div style="width:64px;height:64px;border-radius:50%;background:#EF4444;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;animation:sosPulse2 0.7s ease-in-out infinite alternate;">
        <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div style="font-size:1.3rem;font-weight:900;color:#EF4444;margin-bottom:6px;display:flex;align-items:center;justify-content:center;gap:6px;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>SOS ALERT</span>
      </div>
      <div id="crossSosElderName" style="font-size:1.05rem;font-weight:800;color:#1A1208;margin-bottom:4px;"></div>
      <div id="crossSosTime" style="font-size:0.85rem;color:#78716C;font-weight:600;margin-bottom:6px;"></div>
      <div style="font-size:0.82rem;color:#78716C;margin-bottom:18px;">You are currently viewing a different elder.<br>Switch now to see full emergency details.</div>
      <div style="display:flex;gap:10px;">
        <button onclick="dismissCrossSos()" style="flex:1;padding:13px;border-radius:14px;border:2px solid #E7E5E4;background:transparent;font-weight:700;font-size:0.88rem;color:#78716C;cursor:pointer;">Dismiss</button>
        <button id="crossSosSwitchBtn" onclick="switchToCrossSosElder()" style="flex:1.3;padding:13px;border-radius:14px;border:none;background:#EF4444;color:#fff;font-weight:800;font-size:0.88rem;cursor:pointer;transition:transform 0.1s;" onmousedown="this.style.transform='scale(0.97)'" onmouseup="this.style.transform='scale(1)'">Switch & View</button>
      </div>
    </div>`;
  document.body.appendChild(crossSosOverlay);
  crossSosOverlay.addEventListener('click', function(e) { if (e.target === crossSosOverlay) dismissCrossSos(); });

  let crossSosElderId = 0;
  let crossSosDismissedIds = {};
  function dismissCrossSos() {
    crossSosOverlay.style.display = 'none';
    if (crossSosElderId) crossSosDismissedIds[crossSosElderId] = true;
  }
  window.dismissCrossSos = dismissCrossSos;
  function switchToCrossSosElder() {
    if (crossSosElderId) {
      window.location.href = 'index.php?page=manager&elder_id=' + crossSosElderId;
    }
  }
  window.switchToCrossSosElder = switchToCrossSosElder;

  // Update SOS dots on the elder switcher
  function updateSosDots(activeElderIds) {
    const dots = document.querySelectorAll('[data-sos-elder]');
    dots.forEach(dot => {
      const eid = parseInt(dot.getAttribute('data-sos-elder'), 10);
      dot.style.display = activeElderIds.includes(eid) ? 'inline-flex' : 'none';
    });
    // Main switcher SOS dot (show if any non-selected elder has SOS)
    const mainDot = document.getElementById('elderSwitcherSosDot');
    if (mainDot) {
      const selectedId = parseInt(localStorage.getItem('wb_selected_elder') || '0', 10);
      const hasOtherSos = activeElderIds.some(id => id !== selectedId);
      mainDot.style.display = hasOtherSos ? 'block' : 'none';
    }
  }

  async function checkSos() {
    try {
      const res = await fetch('index.php?page=api&action=sos_check');
      if (!res.ok) return;
      const data = await res.json();

      // Update SOS dots on switcher
      if (data.all_active_sos) updateSosDots(data.all_active_sos);

      if (data.cancelled) { dismissSosOverlay(); if (typeof showToast === 'function') { showToast('success', 'SOS cancelled by elder — alarm stopped.'); } return; }
      if (!data.sos) return;

      const sosElderId = data.elder_id || 0;
      const selectedElderId = data.selected_elder_id || 0;
      const isCrossElder = sosElderId > 0 && selectedElderId > 0 && sosElderId !== selectedElderId;

      if (isCrossElder && !crossSosDismissedIds[sosElderId]) {
        // Show cross-elder SOS popup
        crossSosElderId = sosElderId;
        document.getElementById('crossSosElderName').textContent = (data.name || 'Another Elder') + ' triggered an SOS!';
        document.getElementById('crossSosTime').textContent = 'Triggered at ' + (data.time || '');
        document.getElementById('crossSosSwitchBtn').textContent = 'Switch to ' + (data.name || 'Elder');
        crossSosOverlay.style.display = 'flex';
        if (!sosAudio) { sosAudio = new Audio('assets/sounds/' + (localStorage.getItem('warmbee_sos_sound') || 'sos_sos') + '.wav'); sosAudio.loop = true; sosAudio.play().catch(() => {}); if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500]); }
        return;
      }

      if (isCrossElder) return; // Already dismissed this cross-elder SOS

      // Normal SOS for selected elder
      const alreadyOpen = sosOverlay.style.display === 'flex';
      document.getElementById('sosAlertName').textContent = (data.name || 'Your Elder') + ' triggered an SOS!';
      document.getElementById('sosAlertTime').textContent = 'Triggered at ' + (data.time || '');
      const lat = parseFloat(data.lat), lon = parseFloat(data.lon);
      if (lat && lon) {
        document.getElementById('sosAlertGps').textContent = `GPS: ${lat.toFixed(5)}, ${lon.toFixed(5)}`;
      } else {
        document.getElementById('sosAlertGps').textContent = 'GPS location unavailable';
      }
      sosOverlay.style.display = 'flex';
      if (!sosAudio) { sosAudio = new Audio('assets/sounds/' + (localStorage.getItem('warmbee_sos_sound') || 'sos_sos') + '.wav'); sosAudio.loop = true; sosAudio.play().catch(() => {}); if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500]); }
      if (!alreadyOpen && lat && lon) {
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
      updateNotifBadge();
      if (data.latest && data.latest.id > lastSeenAlertId) {
        document.getElementById('missedAlertElder').textContent = 'For: ' + (data.latest.elder || 'Elder');
        document.getElementById('missedAlertMedicine').textContent = data.latest.medicine || 'Medicine';
        var timeEl = document.getElementById('missedAlertTime');
        if (timeEl) { var sp = timeEl.querySelector('span'); if (sp) sp.textContent = 'Scheduled ' + (data.latest.time || ''); else timeEl.textContent = 'Scheduled ' + (data.latest.time || ''); }
        missedOverlay.style.display = 'flex';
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
