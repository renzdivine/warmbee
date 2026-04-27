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

// Sidenav state persistence — apply collapsed state before paint to avoid flash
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

    var pill = document.createElement('div');
    pill.className = pillClass;
    pill.style.transition = 'none';

    var prevTop = sessionStorage.getItem(storageKey + '_top');
    var prevH   = sessionStorage.getItem(storageKey + '_h');
    var hasSlide = prevTop !== null && prevTop !== String(active.offsetTop);

    // Start at old position if sliding, else start at current
    pill.style.top    = hasSlide ? prevTop + 'px' : active.offsetTop + 'px';
    pill.style.height = hasSlide ? (prevH || active.offsetHeight) + 'px' : active.offsetHeight + 'px';
    list.insertBefore(pill, list.firstChild);

    requestAnimationFrame(function() {
      requestAnimationFrame(function() {
        pill.style.transition = '';
        pill.classList.add('ready'); // fade in
        if (hasSlide) {
          pill.style.top    = active.offsetTop + 'px';
          pill.style.height = active.offsetHeight + 'px';
        }
      });
    });

    // Save current position
    sessionStorage.setItem(storageKey + '_top', active.offsetTop);
    sessionStorage.setItem(storageKey + '_h',   active.offsetHeight);

    // On click, save clicked item's position
    list.querySelectorAll(itemSelector).forEach(function(item) {
      item.addEventListener('click', function() {
        sessionStorage.setItem(storageKey + '_top', item.offsetTop);
        sessionStorage.setItem(storageKey + '_h',   item.offsetHeight);
      });
    });
  }

  function applyNavState() {
    var mgr = document.getElementById('mgrSidenav');
    var eld = document.getElementById('elderSidenav');
    if (window.innerWidth > 900) {
      if (mgr && localStorage.getItem('mgrNavCollapsed') === '1') mgr.classList.add('collapsed');
      if (eld && localStorage.getItem('eldNavCollapsed') === '1') eld.classList.add('collapsed');
    }
    requestAnimationFrame(function() {
      requestAnimationFrame(function() {
        var s = document.getElementById('nav-init');
        if (s) s.remove();
        // Init sliding pills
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
})();function toggleMgrSidenav() {
  const nav = document.getElementById('mgrSidenav');
  const overlay = document.getElementById('mgrSideOverlay');
  if (!nav) return;
  if (window.innerWidth <= 900) {
    const open = !nav.classList.contains('open');
    nav.classList.toggle('open', open);
    if (overlay) overlay.classList.toggle('active', open);
  } else {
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

// Lightbox logic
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

  // Elder clock — live update
  function updateElderClock() {
    const el = document.getElementById('elderClock');
    if (!el) return;
    const now = new Date();
    let h = now.getHours();
    const m = now.getMinutes().toString().padStart(2, '0');
    const ampm = h >= 12 ? 'PM' : 'AM';
    h = h % 12 || 12;
    el.textContent = h + ':' + m + ' ' + ampm;
  }
  updateElderClock();
  setInterval(updateElderClock, 1000);
});

let confirmCallback = null;
function showConfirmModal(title, text, callback, isDestructive = true) {
    let modal = document.getElementById('globalConfirmModal');
    if (!modal) {
        const modalHtml = `
          <div id="globalConfirmModal" style="display:none;position:fixed;inset:0;z-index:10000;background:rgba(26,18,8,0.45);backdrop-filter:blur(6px);align-items:center;justify-content:center;">
            <div style="background:#fff;border-radius:20px;padding:32px 28px;max-width:360px;width:90%;box-shadow:0 20px 60px rgba(26,18,8,0.2);text-align:center;animation:slideUpFade 0.2s ease;">
              <div id="confirmModalIconWrap" style="width:56px;height:56px;border-radius:50%;background:var(--red-l);display:flex;align-items:center;justify-content:center;margin:0 auto 16px;">
                <svg id="confirmModalIcon" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="var(--red)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"></svg>
              </div>
              <div id="confirmModalTitle" style="font-size:1.15rem;font-weight:800;color:var(--ink);margin-bottom:8px;">Are you sure?</div>
              <div id="confirmModalText" style="font-size:0.88rem;color:var(--muted);margin-bottom:24px;">This action cannot be undone.</div>
              <div style="display:flex;gap:10px;">
                <button onclick="document.getElementById('globalConfirmModal').style.display='none'" style="flex:1;padding:12px;border-radius:12px;border:2px solid var(--rule);background:transparent;font-family:'Plus Jakarta Sans',sans-serif;font-size:0.9rem;font-weight:700;color:var(--muted);cursor:pointer;">Cancel</button>
                <button id="confirmModalYes" style="flex:1;padding:12px;border-radius:12px;border:none;background:var(--red);font-family:'Plus Jakarta Sans',sans-serif;font-size:0.9rem;font-weight:700;color:#fff;cursor:pointer;">Confirm</button>
              </div>
            </div>
          </div>
        `;
        document.body.insertAdjacentHTML('beforeend', modalHtml);
        modal = document.getElementById('globalConfirmModal');
        
        document.getElementById('confirmModalYes').addEventListener('click', function() {
            modal.style.display = 'none';
            if (confirmCallback) confirmCallback();
        });
    }

    document.getElementById('confirmModalTitle').textContent = title || 'Confirm';
    document.getElementById('confirmModalText').textContent = text || 'Are you sure you want to proceed?';
    
    const iconWrap = document.getElementById('confirmModalIconWrap');
    const icon = document.getElementById('confirmModalIcon');
    const yesBtn = document.getElementById('confirmModalYes');
    
    if (isDestructive) {
        iconWrap.style.background = 'var(--red-l)';
        icon.setAttribute('stroke', 'var(--red)');
        icon.innerHTML = '<path d="M3 6h18"></path><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path><line x1="10" y1="11" x2="10" y2="17"></line><line x1="14" y1="11" x2="14" y2="17"></line>';
        yesBtn.style.background = 'var(--red)';
    } else {
        iconWrap.style.background = 'var(--brand-ll)';
        icon.setAttribute('stroke', 'var(--brand-dd)');
        icon.innerHTML = '<polyline points="20 6 9 17 4 12"></polyline>';
        yesBtn.style.background = 'var(--brand)';
    }
    
    confirmCallback = callback;
    modal.style.display = 'flex';
}

// Smooth nav link transitions — fade out before navigating
document.addEventListener('DOMContentLoaded', function() {
  document.querySelectorAll('.m-nav-item, .e-nav-item').forEach(function(link) {
    link.addEventListener('click', function(e) {
      var href = this.getAttribute('href');
      if (!href || href.startsWith('#')) return;
      e.preventDefault();
      document.body.style.transition = 'opacity 0.15s ease';
      document.body.style.opacity = '0';
      setTimeout(function() { window.location.href = href; }, 150);
    });
  });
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

// Password visibility toggle — no dynamic injection, all fields hardcoded in HTML