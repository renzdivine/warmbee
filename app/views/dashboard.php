<div class="page active" id="page-dashboard">
  <div class="elder-banner">
    <div class="elder-av">
      <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="rgba(255,255,255,0.7)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
    </div>
    <div style="position:relative;z-index:1;">
      <div style="font-size:0.68rem;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;opacity:0.7;margin-bottom:4px;">You're caring for</div>
      <div style="font-size:1.3rem;font-weight:900;letter-spacing:-0.3px;">Rosa Dela Cruz</div>
      <div style="font-size:0.75rem;opacity:0.75;margin-top:3px;">Age 72 · Hypertension, Type 2 Diabetes · O+</div>
      <div style="font-size:0.7rem;opacity:0.7;margin-top:5px;display:flex;align-items:center;gap:5px;">
        <span style="width:7px;height:7px;border-radius:50%;background:#86EFAC;display:inline-block;box-shadow:0 0 6px rgba(134,239,172,0.8);flex-shrink:0;"></span>
        Online · app opened 5 minutes ago
      </div>
    </div>
    <div style="margin-left:auto;display:flex;align-items:center;gap:10px;position:relative;z-index:1;flex-wrap:wrap;">
      <div style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-lg);padding:10px 16px;text-align:center;min-width:80px;">
        <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;">95%</div>
        <div style="font-size:0.62rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:3px;text-transform:uppercase;letter-spacing:0.5px;">Consistency</div>
        <div style="font-size:0.6rem;color:rgba(255,255,255,0.55);margin-top:2px;">On track · This week</div>
      </div>
      <div style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-lg);padding:10px 16px;text-align:center;min-width:80px;">
        <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;">1</div>
        <div style="font-size:0.62rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:3px;text-transform:uppercase;letter-spacing:0.5px;">Low Stock</div>
        <div style="font-size:0.6rem;color:rgba(255,255,255,0.55);margin-top:2px;">Metformin — 5 left</div>
      </div>
      <div style="background:rgba(255,255,255,0.15);border:1.5px solid rgba(255,255,255,0.2);border-radius:var(--r-lg);padding:10px 16px;text-align:center;min-width:80px;">
        <div style="font-size:1.4rem;font-weight:900;color:#fff;line-height:1;">Apr 5</div>
        <div style="font-size:0.62rem;color:rgba(255,255,255,0.7);font-weight:700;margin-top:3px;text-transform:uppercase;letter-spacing:0.5px;">Next Appt</div>
        <div style="font-size:0.6rem;color:rgba(255,255,255,0.55);margin-top:2px;">Dr. Santos · 2 days</div>
      </div>
    </div>
  </div>

  <div class="alert alert-warn mb-14">
    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;margin-top:1px;"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>
    <div><strong>Low stock alert:</strong> Metformin 500mg has only 5 tablets remaining. Please refill soon.</div>
  </div>

  <div class="card">
    <div class="card-header">
      <span class="card-header-title">Recent Activity</span>
      <button class="btn btn-ghost btn-sm" onclick="mgrNav(document.querySelector('[data-page=alerts]'),'alerts')">All alerts</button>
    </div>
    <div style="padding:0 20px;">
      <div class="log-row"><div class="log-dot" style="background:var(--brand)"></div><div style="flex:1;"><div class="small fw-700">Vitamin D taken</div><div class="tiny text-muted">9:10 AM</div></div><span class="log-time">3h ago</span></div>
      <div class="log-row"><div class="log-dot" style="background:var(--brand)"></div><div style="flex:1;"><div class="small fw-700">Amlodipine taken</div><div class="tiny text-muted">8:03 AM</div></div><span class="log-time">4h ago</span></div>
      <div class="log-row"><div class="log-dot" style="background:var(--amber)"></div><div style="flex:1;"><div class="small fw-700">Low stock — Metformin</div><div class="tiny text-muted">Auto alert</div></div><span class="log-time">1h ago</span></div>
      <div class="log-row"><div class="log-dot" style="background:var(--blue)"></div><div style="flex:1;"><div class="small fw-700">Rosa opened the app</div><div class="tiny text-muted">Checked schedule</div></div><span class="log-time">5m ago</span></div>
    </div>
    <div class="card-footer"><div class="small text-muted">Last app activity: <strong style="color:var(--ink)">5 minutes ago</strong></div></div>
  </div>

  <div class="card mt-18">
    <div class="card-header"><span class="card-header-title">Today's Dose Log</span><span class="badge badge-brand">Apr 1, 2026</span></div>
    <table><thead><tr><th>Medicine</th><th>Scheduled</th><th>Status</th><th>Time</th><th>Notes</th></tr></thead>
    <tbody>
      <tr><td><div class="flex-gap"><div class="pill-thumb pt-blue" style="width:30px;height:30px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Amlodipine 5mg</span></div></td><td class="text-muted">8:00 AM</td><td><span class="badge badge-brand">Taken</span></td><td class="mono" style="font-size:0.75rem;color:var(--muted);">8:03 AM</td><td class="text-muted">On time</td></tr>
      <tr><td><div class="flex-gap"><div class="pill-thumb pt-brand" style="width:30px;height:30px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Vitamin D 1000IU</span></div></td><td class="text-muted">9:00 AM</td><td><span class="badge badge-brand">Taken</span></td><td class="mono" style="font-size:0.75rem;color:var(--muted);">9:10 AM</td><td class="text-muted">10 min late</td></tr>
      <tr><td><div class="flex-gap"><div class="pill-thumb pt-amber" style="width:30px;height:30px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Metformin 500mg</span></div></td><td class="text-muted">12:00 PM</td><td><span class="badge badge-amber">Snoozed</span></td><td class="mono" style="font-size:0.75rem;color:var(--amber);">Pending</td><td class="text-muted">Snoozed once</td></tr>
      <tr><td><div class="flex-gap"><div class="pill-thumb pt-red" style="width:30px;height:30px;"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div><span class="td-name">Losartan 50mg</span></div></td><td class="text-muted">8:00 PM</td><td><span class="badge badge-neutral">Later</span></td><td class="mono" style="font-size:0.75rem;color:var(--muted);">—</td><td class="text-muted">Not yet due</td></tr>
    </tbody></table>
  </div>
</div>
