let loginRole = 'manager';

function showWelcome() {
  document.getElementById('welcomeScreen').style.display = 'block';
}

function showAuth() {
  document.getElementById('welcomeScreen').style.display = 'none';
  document.getElementById('authScreen').style.display = 'block';
}

function switchAuthTab(tab, btn) {
  document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.auth-section').forEach(s => s.classList.remove('active'));
  btn.classList.add('active');
  document.getElementById('auth-' + tab).classList.add('active');
}

function selectLoginRole(el, role) {
  loginRole = role;
  document.getElementById('login-mgr-btn').classList.remove('selected');
  document.getElementById('login-eld-btn').classList.remove('selected');
  el.classList.add('selected');
}

function selectSignupRole(el) {
  document.getElementById('signup-mgr-btn').classList.remove('selected');
  document.getElementById('signup-eld-btn').classList.remove('selected');
  el.classList.add('selected');
}

function doLogin() {
  document.getElementById('authScreen').style.display = 'none';
  if (loginRole === 'elder') {
    document.getElementById('elderApp').style.display = 'block';
    document.getElementById('managerApp').style.display = 'none';
    updateElderClock();
    renderElderNotifs();
    setTimeout(() => showMedAlarm('Metformin 500mg', '1 tablet · Take with lunch'), 2500);
  } else {
    document.getElementById('managerApp').style.display = 'block';
    document.getElementById('elderApp').style.display = 'none';
    mgrNav(document.querySelector('[data-page="dashboard"]'), 'dashboard');
  }
}

function doLogout() {
  document.getElementById('managerApp').style.display = 'none';
  document.getElementById('elderApp').style.display = 'none';
  loginRole = 'manager';
  document.getElementById('login-mgr-btn').classList.add('selected');
  document.getElementById('login-eld-btn').classList.remove('selected');
  showWelcome();
}

function mgrNav(el, pageId) {
  document.querySelectorAll('.m-nav-item').forEach(n => n.classList.remove('active'));
  if (el) el.classList.add('active');
  document.querySelectorAll('#managerApp .page').forEach(p => p.classList.remove('active'));
  const pg = document.getElementById('page-' + pageId);
  if (pg) pg.classList.add('active');
}

(function() {
  var style = document.createElement('style');
  style.id = 'nav-init';
  style.textContent = '#mgrSidenav, #elderSidenav { transition: none !important; }';
  document.head && document.head.appendChild(style);

  function initSlidingPill(listSelector, itemSelector, pillClass, storageKey) {
    var list = document.querySelector(listSelector);
    if (!list) return;
    var active = list.querySelector(itemSelector + '.active');
    if (!active) return;

    var prevTop = sessionStorage.getItem(storageKey + '_top');
    var prevH   = sessionStorage.getItem(storageKey + '_h');
    var activeTop = active.offsetTop;
    var activeH   = active.offsetHeight;
    var hasSlide  = prevTop !== null && Math.round(parseFloat(prevTop)) !== Math.round(activeTop);

    var pill = document.createElement('div');
    pill.className = pillClass + ' ready';
    pill.style.top    = activeTop + 'px';
    pill.style.height = activeH + 'px';

    if (hasSlide) {
      var fromTop = parseFloat(prevTop);
      var fromH   = parseFloat(prevH || activeH);
      pill.style.transition = 'none';
      pill.style.top    = fromTop + 'px';
      pill.style.height = fromH + 'px';
      list.insertBefore(pill, list.firstChild);
      pill.offsetTop;
      pill.style.transition = 'top 0.45s cubic-bezier(0.4, 0, 0.1, 1), height 0.45s cubic-bezier(0.4, 0, 0.1, 1)';
      pill.style.top    = activeTop + 'px';
      pill.style.height = activeH + 'px';
    } else {
      list.insertBefore(pill, list.firstChild);
    }
    list.querySelectorAll(itemSelector).forEach(function(item) {
      item.addEventListener('click', function() {
        sessionStorage.setItem(storageKey + '_top', active.offsetTop);
        sessionStorage.setItem(storageKey + '_h',   active.offsetHeight);
      });
    });
    sessionStorage.setItem(storageKey + '_top', activeTop);
    sessionStorage.setItem(storageKey + '_h',   activeH);
  }
  window.repositionNavPills = function() {
    setTimeout(function() {
      ['.mgr-nav-items', '.elder-nav-items'].forEach(function(sel) {
        var list = document.querySelector(sel);
        if (!list) return;
        var pill = list.querySelector('.mgr-nav-pill, .elder-nav-pill');
        var activeItem = list.querySelector('.m-nav-item.active, .e-nav-item.active');
        if (!pill || !activeItem) return;
        pill.style.transition = 'top 0.3s ease, height 0.3s ease';
        pill.style.top = activeItem.offsetTop + 'px';
        pill.style.height = activeItem.offsetHeight + 'px';
      });
    }, 50);
  };

  function applyNavState() {
    var mgr = document.getElementById('mgrSidenav');
    var eld = document.getElementById('elderSidenav');
    if (window.innerWidth > 900) {
      if (mgr && localStorage.getItem('mgrNavCollapsed') === '1') mgr.classList.add('collapsed');
      if (eld && localStorage.getItem('eldNavCollapsed') === '1') eld.classList.add('collapsed');
    }
    document.documentElement.classList.remove('mgr-pre-collapsed', 'eld-pre-collapsed');
    requestAnimationFrame(function() {
      requestAnimationFrame(function() {
        var s1 = document.getElementById('nav-init');
        var s2 = document.getElementById('nav-pre-style');
        if (s1) s1.remove();
        if (s2) s2.remove();
        initSlidingPill('.mgr-nav-items', '.m-nav-item', 'mgr-nav-pill', 'mgrPill');
        initSlidingPill('.elder-nav-items', '.e-nav-item', 'elder-nav-pill', 'eldPill');
      });
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', applyNavState);
  } else {
    applyNavState();
  }
})();

function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav');
  const overlay = document.getElementById('mgrSideOverlay');
  if (!nav) return;
  if (window.innerWidth <= 900) {
    const open = !nav.classList.contains('open');
    nav.classList.toggle('open', open);
    if (overlay) overlay.classList.toggle('active', open);
  } else {
    document.documentElement.classList.remove('mgr-pre-collapsed');
    const collapsed = nav.classList.toggle('collapsed');
    localStorage.setItem('mgrNavCollapsed', collapsed ? '1' : '0');
  }
}

function closeMgrSidenav() {
  const nav = document.getElementById('mgrSidenav');
  const overlay = document.getElementById('mgrSideOverlay');
  if (nav) nav.classList.remove('open');
  if (overlay) overlay.classList.remove('active');
}

function toggleElderSidenav() {
  const nav = document.getElementById('elderSidenav');
  const overlay = document.getElementById('elderSideOverlay');
  if (!nav) return;
  if (window.innerWidth <= 900) {
    const open = !nav.classList.contains('open');
    nav.classList.toggle('open', open);
    if (overlay) overlay.classList.toggle('active', open);
  } else {
    document.documentElement.classList.remove('eld-pre-collapsed');
    const collapsed = nav.classList.toggle('collapsed');
    localStorage.setItem('eldNavCollapsed', collapsed ? '1' : '0');
  }
}

function closeElderSidenav() {
  const nav = document.getElementById('elderSidenav');
  const overlay = document.getElementById('elderSideOverlay');
  if (nav) nav.classList.remove('open');
  if (overlay) overlay.classList.remove('active');
}

function elderNav(el, pageId) {
  document.querySelectorAll('.e-nav-item').forEach(n => n.classList.remove('active'));
  el.classList.add('active');
  document.querySelectorAll('.elder-page').forEach(p => p.classList.remove('active'));
  const pg = document.getElementById(pageId);
  if (pg) pg.classList.add('active');
}

function elderNavById(pageId) {
  document.querySelectorAll('.elder-page').forEach(p => p.classList.remove('active'));
  const pg = document.getElementById(pageId);
  if (pg) pg.classList.add('active');
}

window.addEventListener('resize', () => {
  if (window.innerWidth > 900) {
    closeElderSidenav();
    closeMgrSidenav();
  }
});

function formatLiveClock() {
  const now = new Date();
  const h = now.getHours(), m = now.getMinutes();
  const ampm = h >= 12 ? 'PM' : 'AM';
  const h12 = h % 12 || 12;
  const time = h12 + ':' + String(m).padStart(2, '0') + ' ' + ampm;
  const months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  const date = months[now.getMonth()] + ' ' + now.getDate() + ', ' + now.getFullYear();
  return date + ' · ' + time;
}

function updateAllClocks() {
  const text = formatLiveClock();
  const mgrEl = document.getElementById('mgrClockText');
  const eldEl = document.getElementById('elderClockText');
  if (mgrEl) mgrEl.textContent = text;
  if (eldEl) eldEl.textContent = text;
  const eldOld = document.getElementById('elderClock');
  if (eldOld && !eldEl) eldOld.textContent = text;
}
updateAllClocks();
setInterval(updateAllClocks, 1000);

function setAffirmation(text) {
  const el = document.getElementById('affirmationText');
  if (el) el.value = text;
}

function sendAffirmation() {
  const text = document.getElementById('affirmationText').value.trim();
  const from = document.getElementById('affirmationFrom').value.trim();
  if (!text) { showToast('warn', 'Please write a message first.'); return; }
  const et = document.getElementById('elderAffirmationText');
  const ef = document.getElementById('elderAffirmationFrom');
  if (et) et.textContent = '"' + text + '"';
  if (ef) ef.textContent = '— ' + (from || 'Your family');
  showToast('success', 'Message sent to Rosa!');
}

function elderSOS() {
  showToast('error', 'Emergency SOS sent! GPS Location captured. Family alerted!');
}

const elderNotifications = [
  { id: 1, type: 'warn', read: false, title: 'Low Stock — Metformin 500mg', body: 'Only 5 tablets left! Your family has been notified to refill.', time: '1 hour ago', svg: 'icon-alert-triangle' },
  { id: 2, type: 'info', read: false, title: 'Appointment Tomorrow — Apr 5', body: 'Dr. Maria Santos · Cardiologist · 10:00 AM · Heart Center', time: '3 hours ago', svg: 'icon-calendar' },
  { id: 3, type: 'brand', read: false, title: 'Family Message', body: '"You are loved every single day. We are so proud of you, Mama!"', time: '7:30 AM', svg: 'icon-mail' },
  { id: 4, type: 'green', read: true, title: 'Morning doses done!', body: 'Amlodipine and Vitamin D taken. Great job! +20 Honey Drops earned!', time: 'Yesterday', svg: 'icon-star' },
  { id: 5, type: 'red', read: true, title: 'Missed dose — Metformin', body: 'Alert Sent to family on Mar 30 at 12:00 PM', time: '2 days ago', svg: 'icon-frown' },
];

const notifColors = {
  warn:  { bg: 'var(--amber-l)', border: '#FCD34D', title: '#7D4E00' },
  info:  { bg: 'var(--blue-l)',  border: '#93C5FD', title: 'var(--blue)' },
  brand: { bg: 'var(--brand-ll)',border: 'var(--brand-l)', title: 'var(--brand-dd)' },
  green: { bg: 'var(--green-l)', border: '#6EE7B7', title: 'var(--green)' },
  red:   { bg: 'var(--red-l)',   border: '#FCA5A5', title: 'var(--red)' },
};

function renderElderNotifs() {
  const list = document.getElementById('elderNotifList');
  if (!list) return;
  list.innerHTML = elderNotifications.map(n => {
    const s = notifColors[n.type] || notifColors.info;
    return `<div style="display:flex;align-items:flex-start;gap:14px;padding:18px 20px;background:${s.bg};border:2px solid ${s.border};border-radius:var(--r-xl);opacity:${n.read ? '0.65' : '1'};transition:opacity 0.2s;">
      <div style="flex-shrink:0;line-height:1;color:${s.title}"><svg class="icon icon-xl"><use href="#${n.svg}"/></svg></div>
      <div style="flex:1;">
        <div style="font-family:'Nunito',sans-serif;font-size:1.1rem;font-weight:800;color:${s.title};margin-bottom:4px;">${n.title}</div>
        <div style="font-family:'Nunito',sans-serif;font-size:0.95rem;color:var(--ink-3);font-weight:600;line-height:1.5;">${n.body}</div>
        <div style="font-family:'Nunito',sans-serif;font-size:0.85rem;color:var(--muted);font-weight:600;margin-top:6px;">${n.time}</div>
      </div>
      ${!n.read ? `<button onclick="markElderNotifRead(${n.id})" style="flex-shrink:0;background:transparent;border:none;cursor:pointer;color:var(--muted);padding:4px;" title="Dismiss"><svg class="icon"><use href="#icon-x-circle"/></svg></button>` : ''}
    </div>`;
  }).join('');
}

function markElderNotifRead(id) {
  const n = elderNotifications.find(x => x.id === id);
  if (n) n.read = true;
  updateElderNotifBadge();
  renderElderNotifs();
}

function updateElderNotifBadge() {
  const count = elderNotifications.filter(n => !n.read).length;
  const badge = document.getElementById('elderNotifBadge');
  if (!badge) return;
  if (count > 0) { badge.textContent = count; badge.style.display = 'flex'; }
  else { badge.style.display = 'none'; }
}

function clearElderNotifBadge() {
  renderElderNotifs();
}

const ALARM_DURATION = 8 * 60;
let alarmTimer = null, alarmSecondsLeft = ALARM_DURATION;

function showMedAlarm(medName, instruction, medData) {
  if (typeof window.triggerMedAlarm === 'function' && medData) {
      window.triggerMedAlarm({id: medData.ms_id, msId: medData.ms_id, logId: medData.dl_id, name: medName});
      return;
  }
  const overlay = document.getElementById('medAlarm');
  if (!overlay) return;
  document.getElementById('alarmMedName').textContent = medName || 'Metformin 500mg';
  document.getElementById('alarmInstruction').textContent = instruction || '1 tablet · Take with lunch';
  overlay.classList.add('active');
  if (navigator.vibrate) navigator.vibrate([500, 200, 500, 200, 500]);
  startAlarmCountdown();
}

function startAlarmCountdown() {
  clearInterval(alarmTimer);
  alarmSecondsLeft = ALARM_DURATION;
  updateAlarmDisplay();
  alarmTimer = setInterval(() => {
    alarmSecondsLeft--;
    updateAlarmDisplay();
    if (alarmSecondsLeft <= 0) { clearInterval(alarmTimer); autoSnooze(); }
  }, 1000);
}

function updateAlarmDisplay() {
  const mins = Math.floor(alarmSecondsLeft / 60), secs = alarmSecondsLeft % 60;
  const cd = document.getElementById('alarmCountdown'), fill = document.getElementById('alarmProgressFill');
  if (cd) cd.textContent = `${mins}:${String(secs).padStart(2, '0')} remaining`;
  if (fill) fill.style.width = ((alarmSecondsLeft / ALARM_DURATION) * 100) + '%';
}

function dismissAlarm() {
  clearInterval(alarmTimer);
  document.getElementById('medAlarm').classList.remove('active');
}

function alarmTook()   { dismissAlarm(); showToast('success', 'Metformin taken! +20 Honey Drops earned! Great job, Lola Rosa!'); }
function alarmSnooze() { dismissAlarm(); showToast('warn', 'Snoozed 15 min. Family has been notified.'); }
function autoSnooze()  { dismissAlarm(); showToast('warn', 'No response — auto-snoozed. Family notified!'); }
function alarmSkip()   { dismissAlarm(); showToast('error', 'Dose skipped. Logged in History. Family notified.'); }

function openModal(id)  { document.getElementById(id).classList.remove('hidden'); }
function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.overlay').forEach(o => {
    o.addEventListener('click', function(e) {
      if (e.target === o) o.classList.add('hidden');
    });
  });
  document.addEventListener('click', function(e) {
    const closeBtn = e.target.closest('.modal-close');
    if (!closeBtn) return;
    if (closeBtn.getAttribute('onclick')) return;
    if (closeBtn.type === 'submit') return;
    const overlay = closeBtn.closest('.overlay');
    if (overlay) overlay.classList.add('hidden');
  });
});

function showToast(type, msg) {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  const icons = {
    success: '<svg class="icon" style="color:var(--green)"><use href="#icon-check-circle"/></svg>',
    error:   '<svg class="icon" style="color:var(--red)"><use href="#icon-alert-triangle"/></svg>',
    warn:    '<svg class="icon" style="color:var(--amber)"><use href="#icon-alert-triangle"/></svg>',
    info:    '<svg class="icon" style="color:var(--brand)"><use href="#icon-bell"/></svg>',
    brand:   '<svg class="icon" style="color:var(--brand)"><use href="#icon-star"/></svg>',
  };
  document.getElementById('toastIcon').innerHTML = icons[type] || icons.success;
  t.className = '';
  t.classList.add('toast-' + (type || 'success'));
  t.classList.add('show');
  clearTimeout(t._t);
  t._t = setTimeout(() => t.classList.remove('show'), 3500);
}

(function() {
  const splash = document.getElementById('splash');
  if (!splash) return;

  setTimeout(() => {
    splash.style.transition = 'opacity 0.6s ease';
    splash.style.opacity    = '0';
    setTimeout(() => {
      splash.style.display = 'none';
      const ws = document.getElementById('welcomeScreen');
      const as = document.getElementById('authScreen');
      if (ws && (!as || as.style.display === 'none')) {
        ws.style.display = 'block';
      }
    }, 600);
  }, 2500);
})();

document.addEventListener('DOMContentLoaded', () => {
  if (!document.getElementById('lightbox')) {
    const lb = document.createElement('div');
    lb.id = 'lightbox';
    lb.innerHTML = '<button class="lb-close" title="Close"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg></button><img src="" alt="Zoomed View">';
    lb.onclick = (e) => { if (e.target === lb || e.target.closest('.lb-close')) lb.classList.remove('active'); };
    document.body.appendChild(lb);
  }

  document.addEventListener('click', (e) => {
    const target = e.target.closest('.img-zoom');
    if (target) {
      e.stopPropagation();
      const img = target.tagName === 'IMG' ? target : target.querySelector('img');
      if (img && img.src) {
        const lb = document.getElementById('lightbox');
        lb.querySelector('img').src = img.src;
        lb.classList.add('active');
      }
    }
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const lb = document.getElementById('lightbox');
      if (lb) lb.classList.remove('active');
    }
  });
});

let confirmCallback = null;
function showConfirmModal(title, text, callback, isDestructive = true) {
    let modal = document.getElementById('globalConfirmModal');
    if (!modal) {
        const modalHtml = `
          <div id="globalConfirmModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(15,25,35,0.55);backdrop-filter:blur(4px);align-items:center;justify-content:center;padding:20px;">
            <div style="background:#fff;border-radius:20px;max-width:380px;width:100%;box-shadow:0 24px 60px rgba(0,0,0,0.2);animation:slideUpFade 0.2s ease;overflow:hidden;">
              <!-- Header -->
              <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 18px;background:var(--canvas-2);border-bottom:1.5px solid var(--rule);">
                <div id="confirmModalTitle" style="font-size:0.95rem;font-weight:700;color:var(--ink-3);">Are you sure?</div>
                <button onclick="document.getElementById('globalConfirmModal').style.display='none'" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:30px;height:30px;border-radius:6px;display:flex;align-items:center;justify-content:center;transition:background 0.15s,color 0.15s;" onmouseenter="this.style.background='var(--red-l)';this.style.color='var(--red)'" onmouseleave="this.style.background='transparent';this.style.color='var(--muted)'">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
              </div>
              <!-- Body -->
              <div style="padding:20px 20px 8px;display:flex;align-items:flex-start;gap:14px;">
                <div id="confirmModalIconWrap" style="width:48px;height:48px;border-radius:14px;background:var(--red-l);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                  <svg id="confirmModalIcon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/>
                  </svg>
                </div>
                <div id="confirmModalText" style="font-size:0.9rem;color:var(--muted);font-weight:600;line-height:1.5;padding-top:4px;">This action cannot be undone.</div>
              </div>
              <!-- Footer -->
              <div style="padding:14px 20px;border-top:1.5px solid var(--rule);display:flex;gap:10px;justify-content:flex-end;margin-top:12px;">
                <button onclick="document.getElementById('globalConfirmModal').style.display='none'" style="padding:9px 18px;border-radius:10px;border:1.5px solid var(--rule-2);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.85rem;font-weight:700;color:var(--muted);cursor:pointer;transition:background 0.15s;" onmouseenter="this.style.background='var(--canvas-2)'" onmouseleave="this.style.background='transparent'">Cancel</button>
                <button id="confirmModalYes" style="padding:9px 18px;border-radius:10px;border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.85rem;font-weight:700;color:#fff;cursor:pointer;display:flex;align-items:center;gap:6px;transition:background 0.15s;" onmouseenter="this.style.background='#dc2626'" onmouseleave="this.style.background='var(--red)'">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/><path d="M9 6V4a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2"/></svg>
                  Delete
                </button>
              </div>
            </div>
          </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        modal = document.getElementById('globalConfirmModal');
        modal.addEventListener('click', function(e) { if (e.target === modal) modal.style.display = 'none'; });
        document.getElementById('confirmModalYes').addEventListener('click', function() {
            modal.style.display = 'none';
            if (confirmCallback) confirmCallback();
        });
    }

    modal.style.display = 'flex';
    document.getElementById('confirmModalTitle').textContent = title;
    document.getElementById('confirmModalText').textContent = text;
    confirmCallback = callback;
}

var confirmTake = function() {};
var takeMedAlarm = function() {};
var snoozeMedAlarm = function() {};
var promptMissDose = function() {};
var cancelMissPrompt = function() {};
var submitMissDose = function() {};

function openSosModal() {
  const modal = document.getElementById('sosModal');
  if (modal) {
    modal.style.display = 'flex';
    getLocation();
  }
}

function getLocation() {
  if (navigator.geolocation) {
    navigator.geolocation.getCurrentPosition(
      (pos) => {
        const lat = pos.coords.latitude.toFixed(6);
        const lon = pos.coords.longitude.toFixed(6);
        document.getElementById('sosLat').value = lat;
        document.getElementById('sosLon').value = lon;
        const locDisplay = document.getElementById('sosLocationDisplay');
        const locStatus = document.getElementById('sosLocationStatus');
        if (locDisplay && locStatus) {
          locDisplay.textContent = lat + ', ' + lon;
          locStatus.textContent = 'GPS location captured';
        }
      },
      (err) => {
        const locStatus = document.getElementById('sosLocationStatus');
        if (locStatus) locStatus.textContent = 'Location unavailable (using server IP)';
      }
    );
  }
}

function cancelSos() {
  const modal = document.getElementById('sosModal');
  if (modal) modal.style.display = 'none';
  
  const sosId = document.getElementById('sosId')?.value;
  if (sosId) {
    fetch('index.php?page=elder&action=cancel_sos', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: 'sos_id=' + sosId
    });
  }
}

function showDayDetails(dateKey) {
  const logsData = window.logsDataGlobal;
  if (!logsData) return;
  
  const day = logsData[dateKey];
  if (!day || !day.logs || day.logs.length === 0) return;

  const d = new Date(day.date + 'T00:00:00');
  document.getElementById('detailsTitle').textContent = d.toLocaleDateString('en-US', {weekday:'long', month:'long', day:'numeric'});

  const container = document.getElementById('detailsContent');
  if (!container) return;
  
  container.innerHTML = '';
  day.logs.forEach(log => {
    const status = log.dl_Status || log.status || 'pending';
    const statusColor = status === 'taken' ? 'var(--green)' : (status === 'missed' ? 'var(--red)' : 'var(--amber)');
    const statusBg = status === 'taken' ? 'var(--green-l)' : (status === 'missed' ? 'rgba(239,68,68,0.1)' : 'rgba(245,158,11,0.1)');
    
    const statusIcon = status === 'taken' ? '<svg class="icon icon-lg" style="color:var(--green)"><use href="#icon-check-circle"/></svg>' : (status === 'missed' ? '<svg class="icon icon-lg" style="color:var(--red)"><use href="#icon-x-circle"/></svg>' : '<svg class="icon icon-lg" style="color:var(--amber)"><use href="#icon-clock"/></svg>');
    const logHTML = `
      <div style="display:flex;align-items:center;gap:12px;padding:16px;background:${statusBg};border-radius:12px;border-left:4px solid ${statusColor};">
        <div style="flex-shrink:0;line-height:1;">
          ${statusIcon}
        </div>
        <div style="flex:1;">
          <div style="font-weight:700;color:var(--ink);font-size:0.95rem;">${log.mdn_Name || 'Medicine'}</div>
          <div style="font-size:0.8rem;color:var(--muted);margin-top:2px;">
            ${log.ms_ScheduledTime || 'No time'} — ${log.mdn_Dosage || 'No dosage'}
          </div>
          ${log.dl_MissReason ? `<div style="font-size:0.75rem;color:${statusColor};margin-top:4px;font-weight:600;">Reason: ${log.dl_MissReason}</div>` : ''}
        </div>
        <div style="text-align:right;font-size:0.8rem;color:var(--muted);font-weight:600;">
          ${log.dl_ActionTimestamp ? new Date(log.dl_ActionTimestamp).toLocaleTimeString('en-US', {hour:'numeric', minute:'2-digit'}) : '—'}
        </div>
      </div>
    `;
    container.insertAdjacentHTML('beforeend', logHTML);
  });

  document.getElementById('dayDetailsModal').style.display = 'flex';
}

function requestNotificationPermission() {
  if (!('Notification' in window)) return;
  if (Notification.permission === 'granted') return;
  if (Notification.permission !== 'denied') {
    Notification.requestPermission();
  }
}

function sendNotification(title, options = {}) {
  if ('Notification' in window && Notification.permission === 'granted') {
    new Notification(title, {
      icon: 'assets/images/logo/final_logo.jpg',
      badge: 'assets/images/logo/final_logo.jpg',
      ...options
    });
  }
}

document.addEventListener('DOMContentLoaded', requestNotificationPermission);

let lastReminderTimestamps = {};

function checkUpcomingReminders() {
  if (document.getElementById('elderApp')?.style.display !== 'block') {
    return;
  }

  fetch('reminder_check.php')
    .then(res => res.json())
    .then(data => {
      if (!data.upcoming || data.upcoming.length === 0) return;

      data.upcoming.forEach(med => {
        const reminderId = 'med_' + med.ms_id;
        const lastTime = lastReminderTimestamps[reminderId] || 0;
        const now = Math.floor(Date.now() / 1000);

        if (now - lastTime > 300) {
          lastReminderTimestamps[reminderId] = now;

          const title = med.isOverdue ? 'OVERDUE: ' + med.name : 'Time to take ' + med.name;
          const options = {
            body: `${med.dosage || 'Take medicine'} — ${med.timeFormatted}`,
            tag: 'reminder_' + med.ms_id,
            badge: 'assets/images/logo/final_logo.jpg',
            icon: 'assets/images/logo/final_logo.jpg',
            requireInteraction: med.isOverdue,
          };

          sendNotification(title, options);

          if (med.isOverdue || med.minutesUntil <= 5) {
            showMedAlarm(med.name, med.dosage || '1 dose', med);
          }
        }
      });
    })
    .catch(err => console.log('Reminder check error:', err));
}

function startReminderPolling() {
  checkUpcomingReminders();
  setInterval(checkUpcomingReminders, 120000);
  setInterval(() => {
    const now = new Date();
    const minutePart = now.getMinutes();
    if (minutePart >= 55 || minutePart <= 5) {
      checkUpcomingReminders();
    }
  }, 30000);
}

document.addEventListener('DOMContentLoaded', () => {
  if (document.getElementById('elderApp')) {
    setTimeout(startReminderPolling, 1000);
  }
});

document.addEventListener('DOMContentLoaded', function() {
  var navLinks = document.querySelectorAll('.m-nav-item, .e-nav-item');
  if (navLinks && navLinks.length > 0) {
    navLinks.forEach(function(link) {
      if (link) {
        link.addEventListener('click', function(e) {
          var href = this.getAttribute('href');
          if (!href || href.startsWith('#')) return;
        });
      }
    });
  }
});

function togglePasswordVisibility(btn) {
  const wrap  = btn.closest('.pw-wrap');
  const input = wrap.querySelector('input');
  const img   = btn.querySelector('img');
  const isHidden = input.type === 'password';
  input.type = isHidden ? 'text' : 'password';
  img.src    = isHidden ? 'assets/images/visible.png' : 'assets/images/hide.png';
  img.alt    = isHidden ? 'Hide password' : 'Show password';
}

(function() {
  let formsDirty = false;
  let pendingNavHref = null;

  function getFormSnapshot(form) {
    const data = {};
    form.querySelectorAll('input, textarea, select').forEach(function(el) {
      if (el.type === 'hidden' || el.type === 'file' || el.type === 'submit') return;
      const key = el.name || el.id || Math.random();
      if (el.type === 'checkbox' || el.type === 'radio') {
        data[key] = el.checked;
      } else {
        data[key] = el.value;
      }
    });
    return JSON.stringify(data);
  }

  function initFormGuards() {
    var guardedForms = document.querySelectorAll('form[data-guard]');
    if (!guardedForms.length) return;

    guardedForms.forEach(function(form) {
      var snapshot = getFormSnapshot(form);
      form._guardSnapshot = snapshot;

      form.addEventListener('input', function() {
        formsDirty = getFormSnapshot(form) !== form._guardSnapshot;
      });
      form.addEventListener('change', function() {
        formsDirty = getFormSnapshot(form) !== form._guardSnapshot;
      });

      form.addEventListener('submit', function() {
        formsDirty = false;
      });
    });

    window.addEventListener('beforeunload', function(e) {
      if (formsDirty) {
        e.preventDefault();
        e.returnValue = '';
      }
    });
  }

  function getUnsavedModal() {
    var modal = document.getElementById('unsavedChangesModal');
    if (modal) return modal;
    modal = document.createElement('div');
    modal.id = 'unsavedChangesModal';
    modal.style.cssText = 'display:none;position:fixed;inset:0;z-index:10005;background:rgba(26,18,8,0.45);backdrop-filter:blur(6px);align-items:center;justify-content:center;';
    modal.innerHTML = '<div style="background:#fff;border-radius:20px;padding:32px 28px;max-width:380px;width:90%;box-shadow:0 20px 60px rgba(26,18,8,0.2);text-align:center;animation:slideUpFade 0.2s ease;">'
      + '<div style="width:56px;height:56px;border-radius:50%;background:rgba(245,158,11,0.12);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">'
      + '<svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#F59E0B" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>'
      + '</div>'
      + '<div style="font-size:1.15rem;font-weight:800;color:#1A1208;margin-bottom:8px;">Unsaved Changes</div>'
      + '<div style="font-size:0.88rem;color:#78716C;margin-bottom:24px;">You have unsaved changes. Are you sure you want to leave? Your changes will not be saved.</div>'
      + '<div style="display:flex;gap:10px;">'
      + '<button id="unsavedStayBtn" style="flex:1;padding:12px;border-radius:12px;border:2px solid #E7E5E4;background:transparent;font-family:inherit;font-size:0.9rem;font-weight:700;color:#78716C;cursor:pointer;">Stay</button>'
      + '<button id="unsavedLeaveBtn" style="flex:1;padding:12px;border-radius:12px;border:none;background:#F59E0B;font-family:inherit;font-size:0.9rem;font-weight:700;color:#fff;cursor:pointer;">Leave Page</button>'
      + '</div></div>';
    document.body.appendChild(modal);

    modal.addEventListener('click', function(e) {
      if (e.target === modal) hideUnsavedModal();
    });

    document.getElementById('unsavedStayBtn').addEventListener('click', function() {
      hideUnsavedModal();
    });

    document.getElementById('unsavedLeaveBtn').addEventListener('click', function() {
      formsDirty = false;
      hideUnsavedModal();
      if (pendingNavHref) {
        window.location.href = pendingNavHref;
      }
    });

    return modal;
  }

  function showUnsavedModal(href) {
    pendingNavHref = href;
    var modal = getUnsavedModal();
    modal.style.display = 'flex';
  }

  function hideUnsavedModal() {
    var modal = document.getElementById('unsavedChangesModal');
    if (modal) modal.style.display = 'none';
    pendingNavHref = null;
  }

  document.addEventListener('DOMContentLoaded', function() {
    initFormGuards();

    document.addEventListener('click', function(e) {
      if (!formsDirty) return;

      var link = e.target.closest('a[href]');
      if (!link) return;

      var href = link.getAttribute('href');
      if (!href || href === '#' || href.startsWith('javascript:')) return;

      if (href.includes('action=logout') || href.startsWith('http')) return;

      if (link.closest('.modal-close') || link.closest('[onclick*="closeModal"]')) return;

      e.preventDefault();
      e.stopPropagation();
      showUnsavedModal(href);
    }, true);
  });

  window.FormGuard = {
    isDirty: function() { return formsDirty; },
    clearDirty: function() { formsDirty = false; },
    markDirty: function() { formsDirty = true; }
  };
})();

function showLogoutModal() {
  const modal = document.getElementById('logoutModal');
  if (modal) modal.style.display = 'flex';
}

function closeLogoutModal() {
  const modal = document.getElementById('logoutModal');
  if (modal) modal.style.display = 'none';
}

document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('logoutModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === modal) closeLogoutModal();
    });
  }
});


// ===== RESPONSIVE TABLE: Collapsible Rows for Mobile =====
(function() {
  function initResponsiveTables() {
    if (window.innerWidth > 768) return;

    document.querySelectorAll('.table-wrap').forEach(function(wrap) {
      if (wrap.classList.contains('table-responsive-collapse')) return;
      
      var table = wrap.querySelector('table');
      if (!table) return;

      var headers = [];
      table.querySelectorAll('thead th').forEach(function(th) {
        headers.push(th.textContent.trim());
      });

      if (headers.length === 0) return;

      // Add responsive class
      wrap.classList.add('table-responsive-collapse');

      // Add data-label attributes to cells
      table.querySelectorAll('tbody tr').forEach(function(row) {
        var cells = row.querySelectorAll('td');
        cells.forEach(function(cell, idx) {
          if (headers[idx]) {
            cell.setAttribute('data-label', headers[idx]);
          }
          // Hide non-priority columns (keep first 3 visible, collapse rest)
          if (idx >= 3 && idx < cells.length - 1) {
            cell.classList.add('td-collapse');
          }
        });

        // Make row expandable
        row.style.cursor = 'pointer';
        row.addEventListener('click', function(e) {
          // Don't toggle if clicking a button or link
          if (e.target.closest('button, a, form, input, select')) return;
          this.classList.toggle('expanded');
        });
      });
    });
  }

  // Run on load and resize
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initResponsiveTables);
  } else {
    initResponsiveTables();
  }

  var resizeTimer;
  window.addEventListener('resize', function() {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
      document.querySelectorAll('.table-responsive-collapse').forEach(function(wrap) {
        if (window.innerWidth > 768) {
          wrap.classList.remove('table-responsive-collapse');
          wrap.querySelectorAll('td.td-collapse').forEach(function(td) {
            td.classList.remove('td-collapse');
          });
          wrap.querySelectorAll('tr.expanded').forEach(function(tr) {
            tr.classList.remove('expanded');
          });
        }
      });
      if (window.innerWidth <= 768) initResponsiveTables();
    }, 250);
  });
})();

// ===== QR SCANNER (Generic — used where no page-specific scanner exists) =====
function openGenericQrScanner(callback) {
  // Create scanner modal
  var existing = document.getElementById('qrScannerModal');
  if (existing) existing.remove();

  var modal = document.createElement('div');
  modal.id = 'qrScannerModal';
  modal.style.cssText = 'position:fixed;inset:0;z-index:10000;background:rgba(0,0,0,0.85);backdrop-filter:blur(8px);display:flex;align-items:center;justify-content:center;padding:20px;';
  modal.innerHTML = '<div style="background:var(--surface);border-radius:20px;max-width:420px;width:100%;overflow:hidden;box-shadow:0 24px 60px rgba(0,0,0,0.3);animation:slideUpFade 0.2s ease;">'
    + '<div style="display:flex;align-items:center;justify-content:space-between;padding:16px 20px;border-bottom:1.5px solid var(--rule);">'
    + '<div style="font-size:0.95rem;font-weight:700;color:var(--ink);">Scan QR Code</div>'
    + '<button onclick="closeGenericQrScanner()" style="background:transparent;border:none;cursor:pointer;color:var(--muted);width:32px;height:32px;border-radius:8px;display:flex;align-items:center;justify-content:center;" title="Close">'
    + '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>'
    + '</button></div>'
    + '<div style="padding:20px;text-align:center;">'
    + '<div id="qrScannerVideo" style="width:100%;aspect-ratio:1/1;background:#000;border-radius:14px;overflow:hidden;position:relative;">'
    + '<video id="qrVideo" style="width:100%;height:100%;object-fit:cover;" playsinline></video>'
    + '<div style="position:absolute;inset:20%;border:3px solid var(--brand);border-radius:12px;pointer-events:none;animation:sosBtnPulse 2s infinite;"></div>'
    + '</div>'
    + '<div id="qrScannerStatus" style="margin-top:14px;font-size:0.82rem;color:var(--muted);font-weight:600;">Point camera at a QR code...</div>'
    + '<div style="margin-top:14px;display:flex;gap:10px;">'
    + '<button onclick="closeGenericQrScanner()" class="btn btn-ghost" style="flex:1;">Cancel</button>'
    + '</div></div></div>';
  document.body.appendChild(modal);
  modal.addEventListener('click', function(e) { if (e.target === modal) closeGenericQrScanner(); });

  // Store callback
  window._qrScanCallback = callback;

  // Start camera
  startQrCamera();
}

function startQrCamera() {
  var video = document.getElementById('qrVideo');
  if (!video) return;

  navigator.mediaDevices.getUserMedia({ video: { facingMode: 'environment' } })
    .then(function(stream) {
      video.srcObject = stream;
      video.play();
      window._qrStream = stream;
      // Start scanning with BarcodeDetector if available, otherwise use interval-based canvas approach
      if ('BarcodeDetector' in window) {
        var detector = new BarcodeDetector({ formats: ['qr_code'] });
        window._qrScanInterval = setInterval(function() {
          if (video.readyState < 2) return;
          detector.detect(video).then(function(codes) {
            if (codes.length > 0) {
              handleQrResult(codes[0].rawValue);
            }
          }).catch(function() {});
        }, 300);
      } else {
        // Fallback: prompt user to enter code manually
        var status = document.getElementById('qrScannerStatus');
        if (status) status.innerHTML = 'Camera active. If scanning doesn\'t work, <a href="#" onclick="event.preventDefault();promptManualCode()" style="color:var(--brand);font-weight:700;">enter code manually</a>';
      }
    })
    .catch(function(err) {
      var status = document.getElementById('qrScannerStatus');
      if (status) status.innerHTML = 'Camera not available. <a href="#" onclick="event.preventDefault();promptManualCode()" style="color:var(--brand);font-weight:700;">Enter code manually</a>';
    });
}

function handleQrResult(value) {
  closeGenericQrScanner();
  if (window._qrScanCallback) {
    window._qrScanCallback(value);
  }
}

function promptManualCode() {
  closeGenericQrScanner();
  var code = prompt('Enter the pairing code (e.g., WB-MS1234):');
  if (code && code.trim()) {
    if (window._qrScanCallback) {
      window._qrScanCallback(code.trim());
    }
  }
}

function closeGenericQrScanner() {
  if (window._qrScanInterval) { clearInterval(window._qrScanInterval); window._qrScanInterval = null; }
  if (window._qrStream) {
    window._qrStream.getTracks().forEach(function(t) { t.stop(); });
    window._qrStream = null;
  }
  var modal = document.getElementById('qrScannerModal');
  if (modal) modal.remove();
}
