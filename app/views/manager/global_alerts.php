<?php ?>
<script>
(function() {
  const sosOverlay = document.createElement('div');
  sosOverlay.id = 'sosOverlay';
  sosOverlay.style.cssText = 'display:none;position:fixed;inset:0;z-index:10001;background:rgba(0,0,0,0.75);backdrop-filter:blur(8px);align-items:center;justify-content:center;';
  sosOverlay.innerHTML = `
    <div style="background:var(--surface);border-radius:24px;padding:28px;max-width:520px;width:95%;text-align:center;box-shadow:0 24px 80px rgba(239,68,68,0.4);border:3px solid #EF4444;animation:slideUpFade 0.2s ease;max-height:92vh;overflow-y:auto;">
      <div id="sosPulseRing" style="width:72px;height:72px;border-radius:50%;background:#EF4444;display:flex;align-items:center;justify-content:center;margin:0 auto 14px;animation:sosPulse2 0.7s ease-in-out infinite alternate;box-shadow:0 0 0 0 rgba(239,68,68,0.5);">
        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
          <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
        </svg>
      </div>
      <div style="font-size:1.6rem;font-weight:900;color:#EF4444;margin-bottom:6px;letter-spacing:-0.5px;display:flex;align-items:center;justify-content:center;gap:8px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
        <span>YOUR ELDER NEEDS HELP!</span>
      </div>
      <div id="sosAlertName" style="font-size:1.05rem;font-weight:800;color:var(--ink);margin-bottom:2px;"></div>
      <div id="sosAlertTime" style="font-size:0.82rem;color:var(--muted);font-weight:600;margin-bottom:4px;"></div>
      <div id="sosAlertGps"  style="font-size:0.78rem;color:var(--muted);font-weight:600;margin-bottom:12px;"></div>

      <!-- Leaflet Map -->
      <div id="sosMapContainer" style="width:100%;height:260px;border-radius:14px;overflow:hidden;border:2px solid #fecaca;margin-bottom:14px;display:none;">
        <div id="sosLeafletMap" style="width:100%;height:100%;"></div>
      </div>
      <div id="sosMapStatus" style="font-size:0.8rem;color:var(--muted);margin-bottom:10px;display:none;"></div>
      <div id="sosRouteInfo" style="display:none;background:var(--amber-l);border:1.5px solid var(--amber);border-radius:10px;padding:10px 14px;margin-bottom:14px;font-size:0.85rem;font-weight:700;color:var(--ink);"></div>

      <div style="display:flex;gap:10px;flex-wrap:wrap;">
        <button onclick="acknowledgeSos()" style="flex:1;min-width:120px;padding:13px;border-radius:14px;border:none;background:#16a34a;font-weight:700;font-size:0.9rem;color:#fff;cursor:pointer;box-shadow:0 4px 12px rgba(22,163,74,0.3);">✓ Acknowledge</button>
        <button onclick="openDismissReason()" style="flex:1;min-width:120px;padding:13px;border-radius:14px;border:2px solid var(--rule);background:var(--surface);font-weight:700;font-size:0.9rem;color:var(--muted);cursor:pointer;">Dismiss</button>
      </div>
      <div id="sosDismissReasonBox" style="display:none;margin-top:12px;">
        <textarea id="sosDismissReasonInput" placeholder="Please provide a reason for dismissing this alert..." style="width:100%;min-height:70px;border:2px solid var(--rule);border-radius:12px;padding:12px;font-size:0.85rem;font-family:inherit;resize:none;"></textarea>
        <div id="sosDismissError" style="display:none;color:#EF4444;font-size:0.78rem;font-weight:700;margin-top:6px;">A reason is required to dismiss.</div>
        <button onclick="submitDismissReason()" style="width:100%;margin-top:8px;padding:12px;border-radius:12px;border:none;background:#6B7280;font-weight:700;font-size:0.85rem;color:#fff;cursor:pointer;">Confirm Dismiss</button>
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

  // Don't show cached count immediately — wait for fresh API data
  // This prevents stale badge after acknowledging notifications

  const mgrSidenav = document.getElementById('mgrSidenav');
  if (mgrSidenav) {
    const navObserver = new MutationObserver(() => {
      const stored = parseInt(localStorage.getItem('wb_notif_count') || '0', 10);
      applyBadgeCount(stored);
    });
    navObserver.observe(mgrSidenav, { attributes: true, attributeFilter: ['class'] });
  }
  let lastNotifCount = parseInt(localStorage.getItem('wb_notif_count') || '0', 10);
  async function updateNotifBadge() {
    try {
      const res = await fetch('index.php?page=api&action=notif_count');
      if (!res.ok) return;
      const data = await res.json();
      const count = data.count || 0;
      if (count > lastNotifCount && lastNotifCount >= 0) {
        var nc = new Audio('assets/sounds/notif_chime.wav');
        nc.volume = getNotifVolume();
        nc.play().catch(function(){});
        if (navigator.vibrate) navigator.vibrate([200, 100, 200]);
        var iconBadge = document.getElementById('missedDoseBadge');
        var labelBadge = document.getElementById('missedDoseBadgeLabel');
        [iconBadge, labelBadge].forEach(function(b) {
          if (b && b.style.display !== 'none') {
            b.style.animation = 'none'; b.offsetTop;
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
  let sosMap = null;
  let sosElderMarker = null;
  let sosMgrMarker = null;
  let sosRouteLine = null;
  const HONEY = '#D4A017';

  function ensureLeafletLoaded(cb) {
    if (window.L) { cb(); return; }
    const link = document.createElement('link');
    link.rel = 'stylesheet'; link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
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
      if (sosMap) { sosMap.remove(); sosMap = null; sosElderMarker = null; sosMgrMarker = null; sosRouteLine = null; }
      sosMap = L.map('sosLeafletMap').setView([elderLat, elderLon], 14);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(sosMap);

      const elderIcon = L.divIcon({
        html: '<div style="width:36px;height:36px;border-radius:50%;background:#EF4444;border:3px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(239,68,68,0.6);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>',
        className: '', iconSize: [36, 36], iconAnchor: [18, 18]
      });
      sosElderMarker = L.marker([elderLat, elderLon], { icon: elderIcon }).addTo(sosMap).bindPopup('<b style="color:#EF4444;">Elder Location</b>');
      status.textContent = 'Getting your location…';

      if (!navigator.geolocation) { status.textContent = 'Geolocation not available.'; return; }
      navigator.geolocation.getCurrentPosition(function(pos) {
        const mgrLat = pos.coords.latitude, mgrLon = pos.coords.longitude;
        const mgrIcon = L.divIcon({
          html: '<div style="width:36px;height:36px;border-radius:50%;background:' + HONEY + ';border:3px solid #fff;display:flex;align-items:center;justify-content:center;box-shadow:0 2px 8px rgba(212,160,23,0.6);"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg></div>',
          className: '', iconSize: [36, 36], iconAnchor: [18, 18]
        });
        sosMgrMarker = L.marker([mgrLat, mgrLon], { icon: mgrIcon }).addTo(sosMap).bindPopup('<b style="color:#D4A017;">Your Location</b>');
        sosMap.fitBounds([[elderLat, elderLon], [mgrLat, mgrLon]], { padding: [40, 40] });
        status.textContent = 'Calculating route…';

        fetch('https://router.project-osrm.org/route/v1/driving/' + mgrLon + ',' + mgrLat + ';' + elderLon + ',' + elderLat + '?overview=full&geometries=geojson')
          .then(function(r) { return r.json(); })
          .then(function(data) {
            if (!data.routes || !data.routes[0]) {
              sosRouteLine = L.polyline([[mgrLat, mgrLon], [elderLat, elderLon]], { color: HONEY, weight: 5, opacity: 0.9, dashArray: '8,6' }).addTo(sosMap);
              status.textContent = 'Route unavailable — showing direct line.'; return;
            }
            var route = data.routes[0];
            var routeCoords = route.geometry.coordinates.map(function(c) { return [c[1], c[0]]; });
            var distKm = (route.distance / 1000).toFixed(2);
            var etaMin = Math.ceil(route.duration / 60);
            sosRouteLine = L.polyline(routeCoords, { color: HONEY, weight: 5, opacity: 0.95 }).addTo(sosMap);
            sosMap.fitBounds(sosRouteLine.getBounds(), { padding: [40, 40] });
            status.style.display = 'none';
            routeInfo.style.display = 'block';
            routeInfo.innerHTML = '<b>' + distKm + ' km</b> away · ~<b>' + etaMin + ' min</b> by road';
          })
          .catch(function() {
            sosRouteLine = L.polyline([[mgrLat, mgrLon], [elderLat, elderLon]], { color: HONEY, weight: 5, opacity: 0.9, dashArray: '8,6' }).addTo(sosMap);
            status.textContent = 'Route service unavailable.';
          });
      }, function() {
        status.textContent = 'Location access denied. Showing elder location only.';
        sosMap.setView([elderLat, elderLon], 15);
      }, { timeout: 8000, enableHighAccuracy: true });
    });
  }

  function dismissSosOverlay() {
    sosOverlay.style.display = 'none';
    if (sosAudio) { sosAudio.pause(); sosAudio.currentTime = 0; sosAudio = null; }
    if (sosMap) { sosMap.remove(); sosMap = null; sosElderMarker = null; sosMgrMarker = null; sosRouteLine = null; }
    document.getElementById('sosMapContainer').style.display = 'none';
    document.getElementById('sosMapStatus').style.display    = 'none';
    document.getElementById('sosRouteInfo').style.display    = 'none';
    // Persist dismissed SOS ID in localStorage so it survives re-login
    if (window._currentSosId) {
      var dismissed = JSON.parse(localStorage.getItem('wb_dismissed_sos') || '[]');
      if (dismissed.indexOf(window._currentSosId) === -1) dismissed.push(window._currentSosId);
      // Keep only last 20 dismissed IDs
      if (dismissed.length > 20) dismissed = dismissed.slice(-20);
      localStorage.setItem('wb_dismissed_sos', JSON.stringify(dismissed));
    }
    fetch('index.php?page=api&action=sos_check&dismiss=1').catch(function(){});
  }
  window.dismissSosOverlay = dismissSosOverlay;
  function confirmDismissSos() {
    // Dismiss directly — the SOS overlay has high z-index that blocks confirm modals
    dismissSosOverlay();
    if (typeof showToast === 'function') showToast('info', 'SOS alert dismissed.');
  }
  window.confirmDismissSos = confirmDismissSos;
  function acknowledgeSos() {
    dismissSosOverlay();
    if (typeof showToast === 'function') showToast('success', 'SOS acknowledged. Please check on your elder.');
  }
  window.acknowledgeSos = acknowledgeSos;
  function openDismissReason() {
    document.getElementById('sosDismissReasonBox').style.display = 'block';
    document.getElementById('sosDismissReasonInput').focus();
  }
  window.openDismissReason = openDismissReason;
  function submitDismissReason() {
    var reason = document.getElementById('sosDismissReasonInput').value.trim();
    var errEl = document.getElementById('sosDismissError');
    if (!reason) {
      errEl.style.display = 'block';
      document.getElementById('sosDismissReasonInput').style.borderColor = '#EF4444';
      return;
    }
    errEl.style.display = 'none';
    document.getElementById('sosDismissReasonInput').style.borderColor = 'var(--rule)';
    // Send reason to server
    var fd = new FormData();
    fd.append('reason', reason);
    fd.append('sos_id', window._currentSosId || '');
    fetch('index.php?page=api&action=sos_dismiss_reason', { method: 'POST', body: fd }).catch(function(){});
    dismissSosOverlay();
    if (typeof showToast === 'function') showToast('info', 'SOS dismissed with reason.');
    // Reset
    document.getElementById('sosDismissReasonBox').style.display = 'none';
    document.getElementById('sosDismissReasonInput').value = '';
  }
  window.submitDismissReason = submitDismissReason;
  function getSosVolume() {
    var vol = parseFloat(localStorage.getItem('warmbee_sos_vol') || '90') / 100;
    if (isNaN(vol) || vol < 0) vol = 0;
    if (vol > 1) vol = 1;
    return vol;
  }
  function getNotifVolume() {
    var vol = parseFloat(localStorage.getItem('warmbee_sos_vol') || '90') / 100 * 0.6;
    if (isNaN(vol) || vol < 0) vol = 0;
    if (vol > 1) vol = 1;
    return vol;
  }

  function dismissMissedOverlay() { missedOverlay.style.display = 'none'; }
  window.dismissMissedOverlay = dismissMissedOverlay;

  sosOverlay.addEventListener('click', function(e) { if (e.target === sosOverlay) dismissSosOverlay(); });
  missedOverlay.addEventListener('click', function(e) { if (e.target === missedOverlay) dismissMissedOverlay(); });
  function updateSosDots(activeElderIds) {
    var dots = document.querySelectorAll('[data-sos-elder]');
    dots.forEach(function(dot) {
      var eid = parseInt(dot.getAttribute('data-sos-elder'), 10);
      dot.style.display = activeElderIds.includes(eid) ? 'inline-flex' : 'none';
    });
    var mainDot = document.getElementById('elderSwitcherSosDot');
    if (mainDot) {
      mainDot.style.display = activeElderIds.length > 0 ? 'block' : 'none';
    }
  }
  async function checkSos() {
    try {
      const res = await fetch('index.php?page=api&action=sos_check');
      if (!res.ok) return;
      const data = await res.json();

      if (data.all_active_sos) updateSosDots(data.all_active_sos);

      if (data.cancelled) {
        dismissSosOverlay();
        if (typeof showToast === 'function') showToast('success', 'SOS cancelled by elder — alarm stopped.');
        return;
      }
      if (!data.sos) return;
      // Check if this SOS was already dismissed (persisted in localStorage)
      var sosId = data.sos_id || 0;
      var dismissedSos = JSON.parse(localStorage.getItem('wb_dismissed_sos') || '[]');
      if (sosId && dismissedSos.indexOf(sosId) !== -1) return;
      window._currentSosId = sosId;

      const alreadyOpen = sosOverlay.style.display === 'flex';
      document.getElementById('sosAlertName').textContent = (data.name || 'Your Elder') + ' triggered an SOS!';
      document.getElementById('sosAlertTime').textContent = 'Triggered at ' + (data.time || '');
      const lat = parseFloat(data.lat), lon = parseFloat(data.lon);
      if (lat && lon) {
        document.getElementById('sosAlertGps').textContent = 'GPS: ' + lat.toFixed(5) + ', ' + lon.toFixed(5);
      } else {
        document.getElementById('sosAlertGps').textContent = 'GPS location unavailable';
      }
      sosOverlay.style.display = 'flex';
      if (!sosAudio) {
        sosAudio = new Audio('assets/sounds/' + (localStorage.getItem('warmbee_sos_sound') || 'sos_sos') + '.wav');
        sosAudio.loop = true;
        sosAudio.volume = getSosVolume();
        sosAudio.play().catch(function(){});
        if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500]);
      }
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
        if (timeEl) { var sp = timeEl.querySelector('span'); if (sp) sp.textContent = 'Scheduled ' + (data.latest.time || ''); }
        missedOverlay.style.display = 'flex';
        if (typeof showToast === 'function') showToast('error', 'Missed dose: ' + data.latest.medicine + ' at ' + data.latest.time);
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
