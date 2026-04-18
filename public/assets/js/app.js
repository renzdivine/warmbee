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
    setTimeout(() => showMedAlarm('Metformin 500mg', '1 tablet · Take with lunch 🍽️'), 2500);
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

function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav');
  const overlay = document.getElementById('mgrSideOverlay');
  if (!nav) return;
  if (window.innerWidth <= 900) {
    const open = !nav.classList.contains('open');
    nav.classList.toggle('open', open);
    if (overlay) overlay.classList.toggle('active', open);
  } else {
    nav.classList.toggle('collapsed');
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
    nav.classList.toggle('collapsed');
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

function updateElderClock() {
  const now = new Date(), h = now.getHours(), m = now.getMinutes();
  const el = document.getElementById('elderClock');
  if (el) el.textContent = `${h % 12 || 12}:${String(m).padStart(2, '0')} ${h >= 12 ? 'PM' : 'AM'}`;
}
updateElderClock();
setInterval(updateElderClock, 60000);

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
  showToast('success', 'Message sent to Rosa! 💌');
}

function elderSOS() {
  showToast('error', 'Emergency SOS sent! GPS Location captured. Family alerted!');
}

const elderNotifications = [
  { id: 1, type: 'warn', read: false, title: 'Low Stock — Metformin 500mg', body: 'Only 5 tablets left! Your family has been notified to refill.', time: '1 hour ago', svg: 'icon-alert-triangle' },
  { id: 2, type: 'info', read: false, title: 'Appointment Tomorrow — Apr 5', body: 'Dr. Maria Santos · Cardiologist · 10:00 AM · Heart Center', time: '3 hours ago', svg: 'icon-calendar' },
  { id: 3, type: 'brand', read: false, title: 'Family Message', body: '"You are loved every single day. We are so proud of you, Mama!"', time: '7:30 AM', svg: 'icon-mail' },
  { id: 4, type: 'green', read: true, title: 'Morning doses done!', body: 'Amlodipine and Vitamin D taken. Great job! +20 🍯 earned!', time: 'Yesterday', svg: 'icon-star' },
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

function showMedAlarm(medName, instruction) {
  const overlay = document.getElementById('medAlarm');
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

function alarmTook()   { dismissAlarm(); showToast('success', 'Metformin taken! +20 Honey Drops earned! Great job, Lola Rosa! 🌟'); }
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
});

function showToast(type, msg) {
  const t = document.getElementById('toast');
  document.getElementById('toastMsg').textContent = msg;
  const icons = {
    success: '<svg class="icon" style="color:#86EFAC"><use href="#icon-check-circle"/></svg>',
    error:   '<svg class="icon" style="color:#FCA5A5"><use href="#icon-x-circle"/></svg>',
    warn:    '<svg class="icon" style="color:#FCD34D"><use href="#icon-alert-triangle"/></svg>',
    brand:   '<svg class="icon" style="color:#93C5FD"><use href="#icon-star"/></svg>',
  };
  document.getElementById('toastIcon').innerHTML = icons[type] || icons.success;
  t.classList.add('show');
  clearTimeout(t._t);
  t._t = setTimeout(() => t.classList.remove('show'), 3500);
}


// Splash dismiss — only if splash element exists (welcome page only)
(function() {
  const splash = document.getElementById('splash');
  if (!splash) return;
  setTimeout(() => {
    splash.style.transition = 'opacity 0.6s ease';
    splash.style.opacity    = '0';
    setTimeout(() => {
      splash.style.display = 'none';
      const ws = document.getElementById('welcomeScreen');
      if (ws) ws.style.display = 'block';
    }, 600);
  }, 2500);
})();
