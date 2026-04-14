<div class="page" id="page-alerts">
  <div class="flex-between mb-14">
    <div class="small text-muted">5 alerts</div>
    <button class="btn btn-ghost btn-sm" onclick="showToast('success','All marked as read')">Mark all read</button>
  </div>
  <div style="display:flex;flex-direction:column;gap:10px;">
    <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--red-l);border:1.5px solid #FCA5A5;border-radius:var(--r-lg);">
      <div style="width:36px;height:36px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"/><line x1="12" x2="12" y1="8" y2="12"/><line x1="12" x2="12.01" y1="16" y2="16"/></svg></div>
      <div style="flex:1;"><div class="small fw-800" style="color:var(--red);">SOS Alert — March 29</div><div class="small text-muted mt-6">Rosa pressed the SOS button. GPS shared. Resolved by co-manager.</div></div>
      <span class="badge badge-brand">Resolved</span>
    </div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--amber-l);border:1.5px solid #FCD34D;border-radius:var(--r-lg);">
      <div style="width:36px;height:36px;border-radius:50%;background:var(--amber);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="m10.5 20.5 10-10a4.95 4.95 0 1 0-7-7l-10 10a4.95 4.95 0 1 0 7 7Z"/><path d="m8.5 8.5 7 7"/></svg></div>
      <div style="flex:1;"><div class="small fw-800" style="color:var(--amber);">Low Stock — Metformin 500mg</div><div class="small text-muted mt-6">Only 5 tablets remaining. Recommended threshold is 10+.</div></div>
      <button class="btn btn-sm" style="background:var(--amber);color:#fff;" onclick="showToast('success','Stock update noted')">Update</button>
    </div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--red-l);border:1.5px solid #FCA5A5;border-radius:var(--r-lg);">
      <div style="width:36px;height:36px;border-radius:50%;background:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="15" x2="9" y1="9" y2="15"/><line x1="9" x2="15" y1="9" y2="15"/></svg></div>
      <div style="flex:1;"><div class="small fw-800" style="color:var(--red);">Missed Dose — Metformin 500mg</div><div class="small text-muted mt-6">March 30 at 12:00 PM. Snoozed twice then expired.</div></div>
      <span class="badge badge-red">Missed</span>
    </div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--brand-ll);border:1.5px solid var(--brand);border-radius:var(--r-lg);">
      <div style="width:36px;height:36px;border-radius:50%;background:var(--brand);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg></div>
      <div style="flex:1;"><div class="small fw-800" style="color:var(--brand-dd);">All Morning Doses Completed</div><div class="small text-muted mt-6">Today at 9:10 AM. Both morning medicines taken.</div></div>
      <span class="badge badge-brand">Done</span>
    </div>
    <div style="display:flex;align-items:flex-start;gap:12px;padding:16px;background:var(--blue-l);border:1.5px solid #93C5FD;border-radius:var(--r-lg);">
      <div style="width:36px;height:36px;border-radius:50%;background:var(--blue);display:flex;align-items:center;justify-content:center;flex-shrink:0;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg></div>
      <div style="flex:1;"><div class="small fw-800" style="color:var(--blue);">Appointment Reminder — Apr 5</div><div class="small text-muted mt-6">Dr. Santos – Cardiologist · Tomorrow at 10:00 AM</div></div>
      <span class="badge badge-blue">Tomorrow</span>
    </div>
  </div>
</div>
